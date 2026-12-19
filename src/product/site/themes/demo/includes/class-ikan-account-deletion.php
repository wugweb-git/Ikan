<?php
/**
 * Deleting an iKAN account here, in the main store.
 *
 * WordPress is where member data lives for good; Supabase is the buffer the app writes to first
 * (see class-ikan-interim-sync.php). When someone deletes their account in the app, the
 * ikan2-delete-account edge function calls this endpoint FIRST, with the person's own Supabase
 * access token, and only clears the buffer and the login once this has succeeded. So a deletion
 * never leaves the main copy behind.
 *
 *   POST /wp-json/ikan/v1/account/delete
 *   Authorization: Bearer <the person's Supabase access token>
 *
 * Who is being deleted comes from verifying that token with Supabase, never from the request
 * body, so nobody can delete someone else's data by naming them.
 *
 * What goes, matched by Supabase user id and by the account's email:
 *   - wp_ikan_assessment_results, wp_ikan_journals, wp_ikan_program_progress, wp_ikan_wellness_scores
 *   - Fluent Forms entries submitted with that email, with their details and meta
 *   - the FluentCRM contact with that email
 *   - the WordPress user linked to the account, ONLY if it is a plain member (subscriber).
 *     A staff account (administrator, editor, author...) that happens to be linked to an app
 *     account is kept and only unlinked: deleting an app account must never remove site access.
 *
 * A record of each deletion is kept with no personal data: a hash of the account id, the time
 * and how many rows went from each place.
 *
 * @package demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ikan_Account_Deletion {

	const TABLES = array( 'ikan_assessment_results', 'ikan_journals', 'ikan_program_progress', 'ikan_wellness_scores' );
	const LOG    = 'ikan_account_deletions';

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function routes() {
		register_rest_route(
			'ikan/v1',
			'/account/delete',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true', // the Supabase token is the check, in the callback
				'callback'            => array( __CLASS__, 'handle' ),
			)
		);
	}

	/** The account behind a Supabase access token, or null if the token is not valid. */
	private static function verify( string $token ): ?array {
		$res = wp_remote_get(
			Ikan_Interim_Sync::SUPABASE_URL . '/auth/v1/user',
			array(
				'timeout' => 15,
				'headers' => array(
					'apikey'        => Ikan_Interim_Sync::SUPABASE_KEY,
					'Authorization' => 'Bearer ' . $token,
				),
			)
		);
		if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
			return null;
		}
		$u = json_decode( wp_remote_retrieve_body( $res ), true );
		return ! empty( $u['id'] ) ? array( 'id' => (string) $u['id'], 'email' => strtolower( (string) ( $u['email'] ?? '' ) ) ) : null;
	}

	public static function handle( WP_REST_Request $req ) {
		$auth = (string) $req->get_header( 'authorization' );
		if ( ! preg_match( '/^Bearer\s+(\S+)$/i', $auth, $m ) ) {
			return new WP_Error( 'unauthorized', 'Sign in first.', array( 'status' => 401 ) );
		}
		$who = self::verify( $m[1] );
		if ( ! $who ) {
			return new WP_Error( 'unauthorized', 'Sign in again.', array( 'status' => 401 ) );
		}
		$done = self::delete( $who['id'], $who['email'] );
		$res  = rest_ensure_response( array( 'deleted' => true, 'removed' => $done ) );
		$res->header( 'Cache-Control', 'no-store' );
		return $res;
	}

	/** Remove everything held here for one account. Returns how much went from each place. */
	public static function delete( string $uid, string $email ): array {
		global $wpdb;
		$done = array();

		foreach ( self::TABLES as $t ) {
			$table = $wpdb->prefix . $t;
			if ( $email ) {
				$n = $wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE supabase_user_id = %s OR LOWER(user_email) = %s", $uid, $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			} else {
				$n = $wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE supabase_user_id = %s", $uid ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			}
			$done[ $t ] = (int) $n;
		}

		$done['form_entries'] = $email ? self::delete_form_entries( $email ) : 0;
		$done['crm_contact']  = $email ? self::delete_crm_contact( $email ) : 0;
		$done += self::delete_wp_user( $uid, $email );

		self::log( $uid, $done );
		return $done;
	}

	/** Fluent Forms entries whose submitted email is this one. */
	private static function delete_form_entries( string $email ): int {
		global $wpdb;
		$subs = $wpdb->prefix . 'fluentform_submissions';
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $subs ) ) !== $subs ) {
			return 0;
		}
		$like = '%' . $wpdb->esc_like( $email ) . '%';
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, response FROM {$subs} WHERE LOWER(response) LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$ids  = array();
		foreach ( $rows as $r ) {
			// Only entries where an email field holds exactly this address, not ones that mention it.
			$data = json_decode( (string) $r->response, true );
			array_walk_recursive(
				$data,
				function ( $v, $k ) use ( $email, $r, &$ids ) {
					if ( is_string( $v ) && false !== stripos( (string) $k, 'email' ) && strtolower( trim( $v ) ) === $email ) {
						$ids[ (int) $r->id ] = true;
					}
				}
			);
		}
		foreach ( array_keys( $ids ) as $id ) {
			$wpdb->delete( $wpdb->prefix . 'fluentform_entry_details', array( 'submission_id' => $id ) );
			$wpdb->delete( $wpdb->prefix . 'fluentform_submission_meta', array( 'response_id' => $id ) );
			$wpdb->delete( $subs, array( 'id' => $id ) );
		}
		return count( $ids );
	}

	/** The FluentCRM contact, through FluentCRM's own delete so its lists, tags and notes go too. */
	private static function delete_crm_contact( string $email ): int {
		if ( ! function_exists( 'FluentCrmApi' ) || ! class_exists( '\FluentCrm\App\Services\Helper' ) ) {
			return 0;
		}
		$contact = FluentCrmApi( 'contacts' )->getContact( $email );
		if ( ! $contact ) {
			return 0;
		}
		\FluentCrm\App\Services\Helper::deleteContacts( array( $contact->id ) );
		return 1;
	}

	/** The linked WordPress user: deleted if a plain member, unlinked otherwise. */
	private static function delete_wp_user( string $uid, string $email ): array {
		$users = get_users( array( 'meta_key' => '_ikan_supabase_user_id', 'meta_value' => $uid, 'fields' => 'all' ) );
		if ( ! $users && $email ) {
			$by_email = get_user_by( 'email', $email );
			$users    = $by_email ? array( $by_email ) : array();
		}
		$out = array( 'wp_user_deleted' => 0, 'wp_user_unlinked' => 0 );
		require_once ABSPATH . 'wp-admin/includes/user.php';
		foreach ( $users as $u ) {
			if ( array( 'subscriber' ) === array_values( (array) $u->roles ) ) {
				wp_delete_user( $u->ID );
				++$out['wp_user_deleted'];
			} else {
				delete_user_meta( $u->ID, '_ikan_supabase_user_id' );
				++$out['wp_user_unlinked'];
			}
		}
		return $out;
	}

	/** No personal data: a hash of the account id, the time and the counts. Last 500 kept. */
	private static function log( string $uid, array $done ) {
		$log   = (array) get_option( self::LOG, array() );
		$log[] = array( 'account' => hash( 'sha256', $uid ), 'at' => gmdate( 'c' ), 'removed' => $done );
		update_option( self::LOG, array_slice( $log, -500 ), false );
	}
}

Ikan_Account_Deletion::init();

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Delete everything held here for one app account (for a request made by email).
	 *
	 * ## OPTIONS
	 * <supabase_user_id>
	 * [--email=<email>]
	 */
	WP_CLI::add_command(
		'ikan-account delete',
		function ( $args, $assoc ) {
			$done = Ikan_Account_Deletion::delete( (string) $args[0], strtolower( (string) ( $assoc['email'] ?? '' ) ) );
			WP_CLI::success( wp_json_encode( $done ) );
		}
	);
}
