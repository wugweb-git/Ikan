<?php
/**
 * The content both sites show, kept in this WordPress database and served to the app.
 *
 * WordPress is the source. app.ikanhealth.in fetches from the endpoints below when a page loads and
 * keeps a bundled copy (ikan2 src/lib/content/*.json, refreshed by its content-sync workflow) to fall
 * back on if this site cannot be reached.
 *
 *   About, FAQ, Contact  structured data in the page's `ikan_page_data` meta (JSON), edited in the
 *                        "Page content (shared with the app)" box on that page. The theme templates
 *                        render from it too, so the two sites cannot say different things.
 *                        Falls back to assets/pages.json.
 *   Legal pages          the page itself: title, excerpt (the subtitle) and content.
 *   Articles             the post: title, excerpt (the standfirst), `author` meta, content, featured image,
 *                        and its video or audio (`medium`, `video_url`/`audio_url`, `media_display`).
 *
 * Endpoints (public, cached 5 minutes):
 *   GET /wp-json/ikan/v1/app-content                      everything, for the app's backup copy
 *   GET /wp-json/ikan/v1/app-content/page/{about|faq|contact}
 *   GET /wp-json/ikan/v1/app-content/legal/{terms|privacy-policy|cancellation-policy|return-policy}
 *   GET /wp-json/ikan/v1/app-content/article/{slug}
 *
 * @package demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ikan_Content {

	const META = 'ikan_page_data';

	/** App key => this site's page slug. */
	const PAGES = array(
		'about'   => 'about-us',
		'faq'     => 'faq',
		'contact' => 'contact-us',
	);

	/** App legal slug => this site's page slug. */
	const LEGAL = array(
		'terms'               => 'terms-of-use',
		'privacy-policy'      => 'privacy-policy',
		'cancellation-policy' => 'cancellation-policy',
		'return-policy'       => 'return-policy',
	);

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_action( 'acf/init', array( __CLASS__, 'fields' ) );
		add_action( 'init', array( __CLASS__, 'fields' ), 20 );
		add_filter( 'acf/validate_value/name=' . self::META, array( __CLASS__, 'validate' ), 10, 2 );
	}

	/* ---------- Reading ---------- */

	/** Structured data for about, faq or contact: the page's meta, else the bundled file. */
	public static function page_data( string $key ): array {
		$page = isset( self::PAGES[ $key ] ) ? get_page_by_path( self::PAGES[ $key ] ) : null;
		if ( $page ) {
			$data = json_decode( (string) get_post_meta( $page->ID, self::META, true ), true );
			if ( is_array( $data ) && $data ) {
				return $data;
			}
		}
		static $file = null;
		if ( null === $file ) {
			$path = get_template_directory() . '/assets/pages.json';
			$file = file_exists( $path ) ? (array) json_decode( (string) file_get_contents( $path ), true ) : array();
		}
		return (array) ( $file[ $key ] ?? array() );
	}

	/** The page's modified time, for the app to tell versions apart. */
	private static function modified( string $slug, string $type = 'page' ): string {
		$p = get_page_by_path( $slug, OBJECT, $type );
		return $p ? get_post_modified_time( 'c', true, $p ) : '';
	}

	/** Post content as plain HTML: block comments out, nothing else changed. */
	public static function plain_html( string $content ): string {
		return trim( preg_replace( '/\n{3,}/', "\n\n", preg_replace( '/<!--\s*\/?wp:.*?-->\s*/s', '', $content ) ) );
	}

	public static function legal( string $slug ): ?array {
		$page = isset( self::LEGAL[ $slug ] ) ? get_page_by_path( self::LEGAL[ $slug ] ) : null;
		if ( ! $page || 'publish' !== $page->post_status ) {
			return null;
		}
		return array(
			'title'    => html_entity_decode( get_the_title( $page ), ENT_QUOTES ),
			'subtitle' => html_entity_decode( (string) $page->post_excerpt, ENT_QUOTES ),
			'html'     => self::plain_html( $page->post_content ),
			'url'      => get_permalink( $page ),
			'modified' => get_post_modified_time( 'c', true, $page ),
		);
	}

	public static function article( string $slug ): ?array {
		$post = get_page_by_path( sanitize_title( $slug ), OBJECT, 'post' );
		if ( ! $post || 'publish' !== $post->post_status ) {
			return null;
		}
		$thumb = get_post_thumbnail_id( $post );
		return array(
			'slug'        => $post->post_name,
			'title'       => html_entity_decode( get_the_title( $post ), ENT_QUOTES ),
			'author'      => (string) get_post_meta( $post->ID, 'author', true ),
			'description' => html_entity_decode( (string) $post->post_excerpt, ENT_QUOTES ),
			'html'        => self::plain_html( $post->post_content ),
			'cover'       => $thumb ? (string) wp_get_attachment_image_url( $thumb, 'full' ) : '',
			'cover_alt'   => $thumb ? (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) : '',
			'medium'      => (string) get_post_meta( $post->ID, 'medium', true ),
			'media_url'   => (string) get_post_meta( $post->ID, 'video' === get_post_meta( $post->ID, 'medium', true ) ? 'video_url' : 'audio_url', true ),
			'media_display' => class_exists( 'Ikan_Media_Player' ) ? Ikan_Media_Player::mode( $post->ID ) : 'embed',
			'url'         => get_permalink( $post ),
			'modified'    => get_post_modified_time( 'c', true, $post ),
		);
	}

	public static function bundle(): array {
		$out = array( 'source' => home_url( '/' ), 'generated' => gmdate( 'c' ), 'pages' => array(), 'legal' => array(), 'articles' => array() );
		foreach ( array_keys( self::PAGES ) as $key ) {
			$out['pages'][ $key ] = array( 'data' => self::page_data( $key ), 'modified' => self::modified( self::PAGES[ $key ] ) );
		}
		foreach ( array_keys( self::LEGAL ) as $slug ) {
			$out['legal'][ $slug ] = self::legal( $slug );
		}
		foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
			$a = self::article( get_post_field( 'post_name', $id ) );
			if ( $a ) {
				$out['articles'][ $a['slug'] ] = $a;
			}
		}
		return $out;
	}

	/* ---------- REST ---------- */

	public static function routes() {
		$open = array( 'methods' => 'GET', 'permission_callback' => '__return_true' );
		register_rest_route( 'ikan/v1', '/app-content', $open + array( 'callback' => function () {
			return self::respond( self::bundle() );
		} ) );
		register_rest_route( 'ikan/v1', '/app-content/(?P<kind>page|legal|article)/(?P<slug>[a-z0-9-]+)', $open + array( 'callback' => function ( WP_REST_Request $r ) {
			$slug = (string) $r['slug'];
			switch ( $r['kind'] ) {
				case 'page':
					$data = isset( self::PAGES[ $slug ] ) ? array( 'data' => self::page_data( $slug ), 'modified' => self::modified( self::PAGES[ $slug ] ) ) : null;
					break;
				case 'legal':
					$data = self::legal( $slug );
					break;
				default:
					$data = self::article( $slug );
			}
			return $data ? self::respond( $data ) : new WP_Error( 'not_found', 'Not found', array( 'status' => 404 ) );
		} ) );
	}

	private static function respond( $data ) {
		$res = rest_ensure_response( $data );
		$res->header( 'Cache-Control', 'public, max-age=300' );
		return $res;
	}

	/* ---------- Editing ---------- */

	/** The JSON box on About, FAQ and Contact. */
	public static function fields() {
		static $done = false;
		if ( $done || ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}
		$done      = true;
		$locations = array();
		foreach ( array( 'about-us.php', 'faq.php', 'contact-us.php' ) as $tpl ) {
			$locations[] = array( array( 'param' => 'page_template', 'operator' => '==', 'value' => $tpl ) );
		}
		acf_add_local_field_group(
			array(
				'key'      => 'group_ikan_page_data',
				'title'    => 'Page content (shared with the app)',
				'fields'   => array(
					array(
						'key'          => 'field_ikan_page_data',
						'label'        => 'Page data (JSON)',
						'name'         => self::META,
						'type'         => 'textarea',
						'rows'         => 24,
						'instructions' => 'Everything this page shows, on this site and in the app (app.ikanhealth.in). Keep the keys; change the text. The app picks changes up within 5 minutes.',
					),
				),
				'location' => $locations,
				'position' => 'normal',
			)
		);
	}

	public static function validate( $valid, $value ) {
		if ( true !== $valid || '' === trim( (string) $value ) ) {
			return $valid;
		}
		$data = json_decode( wp_unslash( (string) $value ), true );
		return is_array( $data ) && $data ? $valid : 'This is not valid JSON: ' . json_last_error_msg() . '. Nothing was saved.';
	}
}

Ikan_Content::init();
