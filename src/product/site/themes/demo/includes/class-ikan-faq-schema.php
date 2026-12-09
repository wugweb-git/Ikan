<?php
/**
 * iKAN Health — FAQPage structured data for resource articles.
 *
 * Builds schema.org FAQPage from the article's own "Frequently asked questions"
 * section: each <h3> under that <h2> is a question, and the paragraphs under it,
 * as plain text, are its answer. The markup therefore always matches what the page
 * shows — the same rule the iKAN app uses (ikan2 src/routes/resources.$slug.tsx).
 *
 * Added to Rank Math's JSON-LD @graph when Rank Math is active; printed in wp_head
 * as a standalone script otherwise.
 *
 * @package iKAN_Health
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ikan_FAQ_Schema {

	public static function init() {
		add_filter( 'rank_math/json_ld', array( __CLASS__, 'add_to_rank_math' ), 30, 2 );
		add_action( 'wp_head', array( __CLASS__, 'print_without_rank_math' ), 30 );
	}

	/**
	 * Question/answer pairs from a post's FAQ section, or [] when it has none.
	 *
	 * @param string $html Post content.
	 * @return array<int, array<string, mixed>>
	 */
	public static function questions( $html ) {
		if ( ! is_string( $html ) || ! preg_match( '#<h2[^>]*>\s*Frequently asked questions\s*</h2>(.*?)(?=<h2|<section|$)#is', $html, $m ) ) {
			return array();
		}
		$text = static function ( $s ) {
			$s = preg_replace( '#<span class="sr-only">.*?</span>#is', '', $s );
			$s = wp_strip_all_tags( $s );
			$s = html_entity_decode( $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			$s = preg_replace( '/\s+/u', ' ', $s );
			return trim( preg_replace( '/\s+([.,;:?!])/u', '$1', $s ) );
		};
		$out = array();
		if ( preg_match_all( '#<h3[^>]*>(.*?)</h3>(.*?)(?=<h3|$)#is', $m[1], $qs, PREG_SET_ORDER ) ) {
			foreach ( $qs as $q ) {
				$name   = $text( $q[1] );
				$answer = $text( $q[2] );
				if ( '' !== $name && '' !== $answer ) {
					$out[] = array(
						'@type'          => 'Question',
						'name'           => $name,
						'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $answer ),
					);
				}
			}
		}
		return $out;
	}

	/** The FAQPage entity for the current singular post, or null. */
	private static function entity() {
		if ( ! is_singular( 'post' ) ) {
			return null;
		}
		$faq = self::questions( get_post_field( 'post_content', get_queried_object_id() ) );
		if ( ! $faq ) {
			return null;
		}
		return array(
			'@type'      => 'FAQPage',
			'@id'        => get_permalink( get_queried_object_id() ) . '#faq',
			'mainEntity' => $faq,
		);
	}

	public static function add_to_rank_math( $data, $jsonld = null ) {
		$faq = self::entity();
		if ( $faq ) {
			$data['ikanFaq'] = $faq;
		}
		return $data;
	}

	public static function print_without_rank_math() {
		if ( defined( 'RANK_MATH_VERSION' ) ) {
			return;
		}
		$faq = self::entity();
		if ( $faq ) {
			echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org' ) + $faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}
	}
}

Ikan_FAQ_Schema::init();
