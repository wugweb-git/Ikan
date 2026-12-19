<?php
/**
 * Video and audio Resources in the schema graph, without a second source for either.
 *
 * Video: RankWeb owns VideoObject (its video module stores each item's videos in _rankweb_videos and prints
 * one node per video, and lists them in video-sitemap.xml). It finds videos in the post content only, and a
 * video Resource keeps its YouTube link in the `video_url` field, so here that link is handed to RankWeb's own
 * store after RankWeb has scanned the content (priority 21, after its 20). Nothing here prints a VideoObject.
 *
 * Audio: neither Rank Math nor RankWeb has an audio node, so an audio Resource (`medium` audio, `audio_url`)
 * gets one AudioObject in Rank Math's graph, tied to the page's Article.
 *
 * @package demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ikan_Media_Schema {

	public static function init() {
		add_action( 'wp_after_insert_post', array( __CLASS__, 'store_video' ), 21, 2 );
		add_filter( 'rank_math/json_ld', array( __CLASS__, 'audio_node' ), 30 );
	}

	/** Hands a video Resource's `video_url` to RankWeb's video store. */
	public static function store_video( $post_id, $post ) {
		if ( ! $post instanceof WP_Post || 'post' !== $post->post_type || 'publish' !== $post->post_status || wp_is_post_revision( $post ) ) {
			return;
		}
		self::sync_video( (int) $post_id );
	}

	/** Writes RankWeb's video meta for one post from its `video_url`; returns how many videos were stored. */
	public static function sync_video( int $post_id ): int {
		$url = trim( (string) get_post_meta( $post_id, 'video_url', true ) );
		if ( '' === $url || ! class_exists( 'RankWeb_Video' ) || ! function_exists( 'rankweb_video_fetch' ) || ! defined( 'RANKWEB_VIDEO_META' ) ) {
			return 0;
		}
		// A video the page links to rather than plays is not the page's video: no VideoObject, and out of
		// the video sitemap. See class-ikan-media-player.php.
		if ( class_exists( 'Ikan_Media_Player' ) && 'link' === Ikan_Media_Player::mode( $post_id ) ) {
			delete_post_meta( $post_id, RANKWEB_VIDEO_META );
			return 0;
		}
		$have = get_post_meta( $post_id, RANKWEB_VIDEO_META, true );
		$have = is_array( $have ) ? $have : array();
		$ids  = wp_list_pluck( $have, 'id' );
		foreach ( RankWeb_Video::find( $url ) as $v ) {
			if ( ! in_array( $v['id'], $ids, true ) ) {
				$have[] = array_merge( $v, rankweb_video_fetch( $v ) );
			}
		}
		// YouTube's oEmbed gives no upload date, which Google needs for a video result: the day the
		// video was published here stands in.
		foreach ( $have as $i => $v ) {
			if ( empty( $v['upload_date'] ) ) {
				$have[ $i ]['upload_date'] = get_the_date( 'Y-m-d', $post_id );
			}
		}
		if ( $have ) {
			update_post_meta( $post_id, RANKWEB_VIDEO_META, $have );
		}
		return count( $have );
	}

	/** One AudioObject for an audio Resource. */
	public static function audio_node( $data ) {
		if ( ! is_array( $data ) || ! is_singular( 'post' ) ) {
			return $data;
		}
		$id  = get_queried_object_id();
		$src = trim( (string) get_post_meta( $id, 'audio_url', true ) );
		if ( 'audio' !== get_post_meta( $id, 'medium', true ) || '' === $src ) {
			return $data;
		}
		$url     = get_permalink( $id );
		$minutes = (int) get_post_meta( $id, 'minutes', true );
		$is_file = (bool) preg_match( '/\.(mp3|m4a|ogg|wav)(\?|$)/i', $src );
		$node    = array(
			'@type'            => 'AudioObject',
			'@id'              => $url . '#audio',
			'name'             => wp_strip_all_tags( get_the_title( $id ) ),
			'description'      => wp_strip_all_tags( (string) get_the_excerpt( $id ) ),
			'uploadDate'       => get_the_date( 'c', $id ),
			'inLanguage'       => 'en-IN',
			'isPartOf'         => array( '@id' => $url . '#webpage' ),
			$is_file ? 'contentUrl' : 'embedUrl' => set_url_scheme( $src, 'https' ),
		);
		if ( $is_file ) {
			$node['encodingFormat'] = 'audio/mpeg';
		}
		if ( $minutes > 0 ) {
			$node['duration'] = 'PT' . $minutes . 'M';
		}
		$thumb = get_the_post_thumbnail_url( $id, 'full' );
		if ( $thumb ) {
			$node['thumbnailUrl'] = $thumb;
		}
		$data['ikanAudio'] = $node;
		return $data;
	}
}

Ikan_Media_Schema::init();
