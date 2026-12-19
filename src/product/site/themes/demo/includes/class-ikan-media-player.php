<?php
/**
 * The player at the top of a video or audio Resource: embedded, or a link out.
 *
 * A Resource keeps its media in `video_url` or `audio_url` (see ingest_resources.php), not in the post body,
 * so without this the page shows only the text. `media_display` chooses how the media appears:
 *   embed  the player sits in the page (YouTube via youtube-nocookie, Spotify's embed, an <audio> for a file);
 *   link   a thumbnail and a "Watch on YouTube" / "Listen on Spotify" link that opens the service.
 * Empty means embed. The app is the source: a Resource with `embeddable: false` in the app arrives here as
 * `link` (the sync, ~/ikan-wp5/parity.php), for an owner who has turned embedding off. A post written in
 * WordPress sets it in the "Video or audio" box in the editor sidebar.
 *
 * Schema follows the choice: a linked video is not on the page, so its VideoObject is withheld (Google
 * reads a VideoObject as a video the page plays). See class-ikan-media-schema.php for the rest.
 *
 * @package demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ikan_Media_Player {

	const META = 'media_display';

	public static function init() {
		add_filter( 'the_content', array( __CLASS__, 'prepend' ), 5 );
		add_action( 'init', array( __CLASS__, 'register_meta' ) );
		add_action( 'add_meta_boxes_post', array( __CLASS__, 'add_box' ) );
		add_action( 'save_post_post', array( __CLASS__, 'save_box' ), 10, 2 );
		add_filter( 'rank_math/json_ld', array( __CLASS__, 'drop_linked_video' ), 99 );
	}

	public static function register_meta() {
		register_post_meta(
			'post',
			self::META,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => array( __CLASS__, 'clean' ),
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	public static function clean( $value ): string {
		return in_array( $value, array( 'embed', 'link' ), true ) ? $value : '';
	}

	/** 'embed' or 'link' for a post. */
	public static function mode( int $post_id ): string {
		return 'link' === get_post_meta( $post_id, self::META, true ) ? 'link' : 'embed';
	}

	/** The post's media: [ kind, provider, id, url ], or null. */
	public static function media( int $post_id ): ?array {
		$medium = get_post_meta( $post_id, 'medium', true );
		$url    = trim( (string) get_post_meta( $post_id, 'video' === $medium ? 'video_url' : 'audio_url', true ) );
		if ( ! in_array( $medium, array( 'video', 'audio' ), true ) || '' === $url ) {
			return null;
		}
		if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([\w-]{11})~', $url, $m ) ) {
			return array( $medium, 'youtube', $m[1], $url );
		}
		if ( preg_match( '~open\.spotify\.com/(episode|show|track)/(\w+)~', $url, $m ) ) {
			return array( $medium, 'spotify', $m[1] . '/' . $m[2], $url );
		}
		if ( preg_match( '/\.(mp3|m4a|ogg|wav|mp4|webm)(\?|$)/i', $url ) ) {
			return array( $medium, 'file', '', set_url_scheme( $url, 'https' ) );
		}
		return array( $medium, 'other', '', $url );
	}

	/** Puts the player, or the link, above the text of the Resource being viewed. */
	public static function prepend( $content ) {
		if ( ! is_singular( 'post' ) || doing_filter( 'get_the_excerpt' ) || get_the_ID() !== get_queried_object_id() ) {
			return $content;
		}
		$id    = (int) get_the_ID();
		$media = self::media( $id );
		return $media ? self::html( $id, $media ) . $content : $content;
	}

	private static function html( int $post_id, array $media ): string {
		list( $kind, $provider, $ref, $url ) = $media;
		$title   = wp_strip_all_tags( get_the_title( $post_id ) );
		$minutes = (int) get_post_meta( $post_id, 'minutes', true );
		$figure  = 'margin:0 0 2rem;';
		$frame   = 'display:block;width:100%;border:0;border-radius:12px;';

		// A file is always played in the page; it is ours to play.
		if ( 'file' === $provider ) {
			$tag = 'video' === $kind
				? '<video controls preload="none" src="' . esc_url( $url ) . '" style="' . $frame . 'aspect-ratio:16/9;background:#000"></video>'
				: '<audio controls preload="none" src="' . esc_url( $url ) . '" style="width:100%"></audio>';
			return '<figure class="ikan-media" style="' . $figure . '">' . $tag . '</figure>';
		}

		if ( 'embed' === self::mode( $post_id ) && 'youtube' === $provider ) {
			return '<figure class="ikan-media" style="' . $figure . '"><iframe src="' . esc_url( 'https://www.youtube-nocookie.com/embed/' . $ref ) . '" title="' . esc_attr( $title ) . '" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="' . $frame . 'aspect-ratio:16/9"></iframe></figure>';
		}
		if ( 'embed' === self::mode( $post_id ) && 'spotify' === $provider ) {
			return '<figure class="ikan-media" style="' . $figure . '"><iframe src="' . esc_url( 'https://open.spotify.com/embed/' . $ref ) . '" title="' . esc_attr( $title ) . '" loading="lazy" allow="encrypted-media" style="' . $frame . 'height:232px"></iframe></figure>';
		}

		// Link out: a thumbnail and one clear link. Opens in a new tab and says so.
		$service = array( 'youtube' => 'YouTube', 'spotify' => 'Spotify' )[ $provider ] ?? wp_parse_url( $url, PHP_URL_HOST );
		$verb    = 'video' === $kind ? 'Watch' : 'Listen';
		$label   = sprintf( '%s on %s', $verb, $service );
		$thumb   = 'youtube' === $provider ? 'https://i.ytimg.com/vi/' . $ref . '/hqdefault.jpg' : (string) get_the_post_thumbnail_url( $post_id, 'large' );
		$length  = $minutes > 0 ? sprintf( ' · %d min', $minutes ) : '';
		$out     = '<figure class="ikan-media ikan-media--link" style="' . $figure . '"><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $label . ': ' . $title . ' (opens in a new tab)' ) . '" style="display:block;text-decoration:none;color:inherit">';
		if ( $thumb ) {
			$out .= '<img src="' . esc_url( $thumb ) . '" alt="" loading="lazy" decoding="async" width="480" height="360" style="display:block;width:100%;height:auto;aspect-ratio:16/9;object-fit:cover;border-radius:12px">';
		}
		$out .= '<span style="display:inline-block;margin-top:.75rem;font-weight:600;text-decoration:underline">' . esc_html( $label ) . ' <span aria-hidden="true">↗</span></span>';
		$out .= '</a><figcaption style="font-size:.875rem;opacity:.75;margin-top:.25rem">' . esc_html( $title . $length ) . '</figcaption></figure>';
		return $out;
	}

	/** Withholds the VideoObject of a video the page links to rather than plays. */
	public static function drop_linked_video( $data ) {
		if ( ! is_array( $data ) || ! is_singular( 'post' ) ) {
			return $data;
		}
		$id = get_queried_object_id();
		if ( 'link' !== self::mode( $id ) ) {
			return $data;
		}
		foreach ( $data as $key => $node ) {
			if ( is_array( $node ) && 'VideoObject' === ( $node['@type'] ?? '' ) ) {
				unset( $data[ $key ] );
			}
		}
		return $data;
	}

	public static function add_box() {
		add_meta_box( 'ikan-media-display', __( 'Video or audio', 'demo' ), array( __CLASS__, 'box' ), 'post', 'side' );
	}

	public static function box( WP_Post $post ) {
		$mode = self::mode( $post->ID );
		wp_nonce_field( 'ikan_media_display', 'ikan_media_display_nonce' );
		echo '<p>' . esc_html__( 'For a post with a video or audio link (video_url or audio_url).', 'demo' ) . '</p>';
		foreach ( array(
			'embed' => __( 'Embed it in the page', 'demo' ),
			'link'  => __( 'Link to it (when the owner has turned embedding off)', 'demo' ),
		) as $value => $text ) {
			printf(
				'<label style="display:block;margin:.25rem 0"><input type="radio" name="ikan_media_display" value="%s" %s> %s</label>',
				esc_attr( $value ),
				checked( $mode, $value, false ),
				esc_html( $text )
			);
		}
	}

	public static function save_box( $post_id, $post ) {
		if ( ! isset( $_POST['ikan_media_display_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ikan_media_display_nonce'] ) ), 'ikan_media_display' ) ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$value = self::clean( sanitize_text_field( wp_unslash( $_POST['ikan_media_display'] ?? '' ) ) );
		update_post_meta( $post_id, self::META, $value ?: 'embed' );
	}
}

Ikan_Media_Player::init();
