<?php
/**
 * Page registry: one admin list of every public page on ikanhealth.in and app.ikanhealth.in.
 *
 * Each page is an `ikan_page` entry (WP Admin → Page registry) with SCF fields: address, site, title,
 * description and its length, focus keyphrase, Rank Math score, canonical, indexable, in sitemap.
 * The entries are a read-only mirror. Nothing is typed here; each value is edited where it lives:
 *   ikanhealth.in      Rank Math on the post or page (read on save and daily);
 *   app.ikanhealth.in  the ikan2 repo. Its build writes /registry.json (scripts/gen-sitemap.ts):
 *                      every page a signed-out visitor can load and whether it belongs in a sitemap.
 *                      Each listed page is fetched here for its title, description and canonical.
 *
 * The registry also serves https://ikanhealth.in/app-sitemap.xml (a Rank Math sitemap provider, so it
 * sits in sitemap_index.xml): the app pages that are in the sitemap and are their own canonical. A
 * sitemap may list another host's URLs because app.ikanhealth.in/robots.txt names this one.
 *
 * Refreshed daily, on each post or page save (that one entry), and with: wp ikan-registry sync
 *
 * @package demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ikan_Page_Registry {

	const TYPE  = 'ikan_page';
	const CRON  = 'ikan_page_registry_sync';
	const APP   = 'https://app.ikanhealth.in';
	const GROUP = 'group_ikan_page_registry';

	/** Field name => label. All stored as text; the list is a mirror, so none is editable. */
	const FIELDS = array(
		'registry_url'         => 'Address',
		'registry_site'        => 'Site',
		'registry_title'       => 'SEO title',
		'registry_description' => 'Meta description',
		'registry_desc_length' => 'Description length',
		'registry_keyphrase'   => 'Focus keyphrase',
		'registry_seo_score'   => 'Rank Math score',
		'registry_canonical'   => 'Canonical',
		'registry_indexable'   => 'Indexable',
		'registry_in_sitemap'  => 'In sitemap',
		'registry_source'      => 'Edit at',
		'registry_path'        => 'App route',
		'registry_repo'        => 'Route file (ikan2 repo)',
		'registry_mirrors'     => 'Same content as',
		'registry_synced'      => 'Last read',
	);

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_type' ) );
		add_action( 'acf/init', array( __CLASS__, 'register_fields' ) );
		add_action( 'init', array( __CLASS__, 'register_fields' ), 20 ); // If acf/init has already run.
		add_action( self::CRON, array( __CLASS__, 'sync' ) );
		add_action( 'init', array( __CLASS__, 'schedule' ) );
		add_action( 'wp_after_insert_post', array( __CLASS__, 'on_save' ), 30, 2 );
		add_filter( 'manage_' . self::TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::TYPE . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_filter( 'rank_math/sitemap/providers', array( __CLASS__, 'provider' ) );
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			WP_CLI::add_command(
				'ikan-registry sync',
				function () {
					$n = self::sync();
					WP_CLI::success( sprintf( '%d website and %d app pages in the registry', $n['website'], $n['app'] ) );
				}
			);
		}
	}

	public static function register_type() {
		register_post_type(
			self::TYPE,
			array(
				'labels'          => array(
					'name'          => 'Page registry',
					'singular_name' => 'Registry entry',
					'menu_name'     => 'Page registry',
					'all_items'     => 'All pages',
					'edit_item'     => 'Registry entry',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-index-card',
				'menu_position'   => 81,
				'supports'        => array( 'title' ),
				'capability_type' => 'page',
				'map_meta_cap'    => true,
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			)
		);
	}

	public static function register_fields() {
		static $done = false;
		if ( $done || ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}
		$done = true;
		$fields = array();
		foreach ( self::FIELDS as $name => $label ) {
			$fields[] = array(
				'key'      => 'field_' . $name,
				'label'    => $label,
				'name'     => $name,
				'type'     => 'registry_description' === $name ? 'textarea' : 'text',
				'rows'     => 3,
				'readonly' => 1,
			);
		}
		acf_add_local_field_group(
			array(
				'key'          => self::GROUP,
				'title'        => 'Page registry (read only: edit each value where "Edit at" says)',
				'fields'       => $fields,
				'location'     => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => self::TYPE ) ) ),
				'position'     => 'acf_after_title',
				'style'        => 'default',
				'instruction_placement' => 'label',
			)
		);
	}

	public static function schedule() {
		if ( ! wp_next_scheduled( self::CRON ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::CRON );
		}
	}

	/* ---------- Reading the two sites ---------- */

	/** One website post or page as a registry row, or null when it is not public. */
	private static function website_row( WP_Post $p ): ?array {
		if ( 'publish' !== $p->post_status || ! in_array( $p->post_type, array( 'post', 'page' ), true ) || post_password_required( $p ) ) {
			return null;
		}
		$url   = get_permalink( $p );
		$vars  = function ( $text ) use ( $p ) {
			return class_exists( '\RankMath\Helper' ) ? \RankMath\Helper::replace_vars( (string) $text, $p ) : (string) $text;
		};
		$title  = get_post_meta( $p->ID, 'rank_math_title', true );
		$title  = $title ? $vars( $title ) : get_the_title( $p );
		$desc   = wp_strip_all_tags( $vars( get_post_meta( $p->ID, 'rank_math_description', true ) ) );
		$robots = (array) get_post_meta( $p->ID, 'rank_math_robots', true );
		$canon  = get_post_meta( $p->ID, 'rank_math_canonical_url', true ) ?: $url;
		$index  = ! in_array( 'noindex', $robots, true ) && untrailingslashit( $canon ) === untrailingslashit( $url );
		return array(
			'registry_url'         => $url,
			'registry_site'        => 'website',
			'registry_title'       => html_entity_decode( $title, ENT_QUOTES ),
			'registry_description' => html_entity_decode( $desc, ENT_QUOTES ),
			'registry_keyphrase'   => (string) get_post_meta( $p->ID, 'rank_math_focus_keyword', true ),
			'registry_seo_score'   => (string) get_post_meta( $p->ID, 'rank_math_seo_score', true ),
			'registry_canonical'   => $canon,
			'registry_indexable'   => $index ? 'yes' : 'no',
			'registry_in_sitemap'  => $index ? 'yes' : 'no',
			'registry_source'      => 'WordPress ' . $p->post_type . ' #' . $p->ID . ' (Rank Math box)',
		);
	}

	/** The app's public pages, read from its /registry.json and each page's own head. Null if unreachable. */
	private static function app_rows(): ?array {
		$res = wp_remote_get( self::APP . '/registry.json', array( 'timeout' => 20 ) );
		$doc = is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );
		if ( empty( $doc['pages'] ) || ! is_array( $doc['pages'] ) ) {
			return null;
		}
		$rows = array();
		foreach ( $doc['pages'] as $page ) {
			$path = '/' . ltrim( (string) ( $page['path'] ?? '' ), '/' );
			$url  = self::APP . $path;
			$res  = wp_remote_get( $url, array( 'timeout' => 20 ) );
			if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
				continue;
			}
			$h     = wp_remote_retrieve_body( $res );
			$pick  = function ( $re ) use ( $h ) {
				return preg_match( $re, $h, $m ) ? html_entity_decode( $m[1], ENT_QUOTES ) : '';
			};
			/* The website page this app page mirrors. Its keyphrase and score stand for both, since
			 * the app copy hands its canonical to it. About, FAQ, Contact and the legal pages also
			 * take their content from it (includes/class-ikan-content.php). */
			$twin    = ! empty( $page['website'] ) ? get_page_by_path( trim( (string) $page['website'], '/' ) ) : null;
			$content = $twin && ( str_starts_with( $path, '/legal/' ) || in_array( $path, array( '/about', '/faq', '/contact' ), true ) );
			$canon = $pick( '~<link rel="canonical" href="([^"]*)"~' ) ?: $url;
			$index = false === stripos( $pick( '~<meta name="robots" content="([^"]*)"~' ), 'noindex' ) && untrailingslashit( $canon ) === untrailingslashit( $url );
			$rows[] = array(
				'registry_url'         => $url,
				'registry_site'        => 'app',
				'registry_title'       => $pick( '~<title>([^<]*)</title>~' ),
				'registry_description' => $pick( '~<meta name="description" content="([^"]*)"~' ),
				'registry_keyphrase'   => $twin ? (string) get_post_meta( $twin->ID, 'rank_math_focus_keyword', true ) : '',
				'registry_seo_score'   => $twin ? (string) get_post_meta( $twin->ID, 'rank_math_seo_score', true ) : '',
				'registry_canonical'   => $canon,
				'registry_indexable'   => $index ? 'yes' : 'no',
				'registry_in_sitemap'  => ( ! empty( $page['sitemap'] ) && $index ) ? 'yes' : 'no',
				'registry_source'      => $content ? 'WordPress page #' . $twin->ID . ' (content and SEO); layout in the ikan2 route file' : 'ikan2 repo, route file below',
				'registry_path'        => $path,
				'registry_repo'        => esc_url_raw( (string) ( $page['repo'] ?? '' ) ),
				'registry_mirrors'     => $twin ? get_permalink( $twin ) : '',
			);
		}
		return $rows;
	}

	/* ---------- Writing entries ---------- */

	/** Address => registry entry ID, for one site or all. */
	private static function existing( string $site = '' ): array {
		$args = array( 'post_type' => self::TYPE, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' );
		if ( $site ) {
			$args['meta_key']   = 'registry_site';
			$args['meta_value'] = $site;
		}
		$out = array();
		foreach ( get_posts( $args ) as $id ) {
			$out[ (string) get_post_meta( $id, 'registry_url', true ) ] = $id;
		}
		return $out;
	}

	private static function write( array $row, ?int $id ): int {
		$row['registry_desc_length'] = (string) mb_strlen( $row['registry_description'] );
		$row['registry_synced']      = current_time( 'Y-m-d H:i' );
		$title = wp_parse_url( $row['registry_url'], PHP_URL_HOST ) . wp_parse_url( $row['registry_url'], PHP_URL_PATH );
		$data  = array( 'post_type' => self::TYPE, 'post_status' => 'publish', 'post_title' => $title );
		$id    = $id ? wp_update_post( $data + array( 'ID' => $id ) ) : wp_insert_post( $data );
		foreach ( $row as $name => $value ) {
			update_post_meta( $id, $name, $value );
			update_post_meta( $id, '_' . $name, 'field_' . $name ); // SCF's pointer from value to field.
		}
		return (int) $id;
	}

	/** Rebuilds the registry from both sites. Returns the count per site. */
	public static function sync(): array {
		$count = array( 'website' => 0, 'app' => 0 );
		$sets  = array( 'website' => array() );
		foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'publish', 'numberposts' => -1 ) ) as $p ) {
			$row = self::website_row( $p );
			if ( $row ) {
				$sets['website'][] = $row;
			}
		}
		$app = self::app_rows();
		if ( null !== $app ) { // Unreachable app: keep its last entries rather than empty them.
			$sets['app'] = $app;
		}
		foreach ( $sets as $site => $rows ) {
			$have = self::existing( $site );
			foreach ( $rows as $row ) {
				self::write( $row, $have[ $row['registry_url'] ] ?? null );
				unset( $have[ $row['registry_url'] ] );
				++$count[ $site ];
			}
			foreach ( $have as $gone ) {
				wp_delete_post( $gone, true );
			}
		}
		if ( class_exists( '\RankMath\Sitemap\Cache' ) ) {
			\RankMath\Sitemap\Cache::invalidate_storage();
		}
		return $count;
	}

	/** Keeps a website page's entry current when it is saved, unpublished or trashed. */
	public static function on_save( $post_id, $post ) {
		if ( ! $post instanceof WP_Post || ! in_array( $post->post_type, array( 'post', 'page' ), true ) || wp_is_post_revision( $post ) || wp_is_post_autosave( $post ) ) {
			return;
		}
		$have = self::existing( 'website' );
		$row  = self::website_row( $post );
		$url  = $row ? $row['registry_url'] : null;
		// The entry under this post's address, or under the address it had (a changed slug).
		$id = $url && isset( $have[ $url ] ) ? $have[ $url ] : null;
		foreach ( $have as $addr => $eid ) {
			if ( str_ends_with( (string) get_post_meta( $eid, 'registry_source', true ), '#' . $post_id . ' (Rank Math box)' ) && $addr !== $url ) {
				wp_delete_post( $eid, true );
			}
		}
		if ( $row ) {
			self::write( $row, $id );
		}
	}

	/* ---------- Admin list ---------- */

	public static function columns( $cols ) {
		return array(
			'cb'                   => $cols['cb'],
			'title'                => 'Page',
			'registry_site'        => 'Site',
			'registry_desc_length' => 'Desc. length',
			'registry_keyphrase'   => 'Keyphrase',
			'registry_seo_score'   => 'Score',
			'registry_in_sitemap'  => 'In sitemap',
		);
	}

	public static function column( $col, $id ) {
		$v = (string) get_post_meta( $id, $col, true );
		if ( 'registry_desc_length' === $col && '' !== $v ) {
			$n = (int) $v;
			$v = $n . ( $n < 140 || $n > 160 ? ' ⚠' : '' );
		}
		echo esc_html( '' === $v ? '—' : $v );
	}

	/* ---------- app-sitemap.xml ---------- */

	public static function provider( $providers ) {
		if ( interface_exists( '\RankMath\Sitemap\Providers\Provider' ) && class_exists( 'Ikan_App_Sitemap_Provider' ) ) {
			$providers[] = new Ikan_App_Sitemap_Provider();
		}
		return $providers;
	}

	/** App entries that belong in the sitemap: address and last read date. */
	public static function app_sitemap_urls(): array {
		$out = array();
		foreach ( get_posts( array( 'post_type' => self::TYPE, 'numberposts' => -1, 'meta_query' => array( array( 'key' => 'registry_site', 'value' => 'app' ), array( 'key' => 'registry_in_sitemap', 'value' => 'yes' ) ) ) ) as $p ) {
			$out[] = array( 'loc' => get_post_meta( $p->ID, 'registry_url', true ), 'mod' => get_post_modified_time( 'c', true, $p ) );
		}
		return $out;
	}
}

if ( interface_exists( '\RankMath\Sitemap\Providers\Provider' ) ) {
	/** Rank Math sitemap type "app": https://ikanhealth.in/app-sitemap.xml. */
	class Ikan_App_Sitemap_Provider implements \RankMath\Sitemap\Providers\Provider {
		public function handles_type( $type ) {
			return 'app' === $type;
		}
		public function get_index_links( $max_entries ) {
			$urls = Ikan_Page_Registry::app_sitemap_urls();
			if ( ! $urls ) {
				return array();
			}
			return array( array( 'loc' => home_url( '/app-sitemap.xml' ), 'lastmod' => max( wp_list_pluck( $urls, 'mod' ) ) ) );
		}
		public function get_sitemap_links( $type, $max_entries, $current_page ) {
			return Ikan_Page_Registry::app_sitemap_urls();
		}
	}
}

Ikan_Page_Registry::init();
