<?php
/**
 * Partner (therapist) applications in FluentCRM.
 *
 * Where a partner application ends up:
 *   - Supabase `ikan2_partner_applications` (+ the KV review copy) — written first by the form, via
 *     the make-server function; approval happens there and publishes the directory listing.
 *   - WordPress, by POST /wp-json/ikan/v1/partner-application, right after:
 *       · Fluent Forms, form 4: the whole application as JSON, one entry per submission;
 *       · FluentCRM: one contact per applicant, with
 *           list  "Partner Applicants"
 *           tags  "partner:applied" and "partner:<category>" (e.g. partner:psychologist)
 *           custom fields, group "Partner Application" (see Ikan_FluentCRM_Fields): status,
 *             application id, title, category, qualification, registration body and number,
 *             experience, languages, expertise, approaches, session modes, fee, location, applied on
 *           note  the full application in readable form.
 *
 * Reviewing: change "Partner Status" on the contact (applied → in-review → approved / rejected →
 * active). The approve/reject buttons in the admin dashboard still act on Supabase; update the
 * contact's status there too until that dashboard writes back.
 *
 * Accepts the form's structured body ({ application_id, contact, verification, profile }) and the
 * old flat body ({ full_name, email, phone, ... }) from pages cached before the change.
 *
 * @package iKAN_Health
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ikan_Partner_CRM {

	const LIST_SLUG  = 'partner-applicants';
	const LIST_TITLE = 'Partner Applicants';
	const FORM_ID    = 4;

	/** Save one application everywhere WordPress keeps it. Returns what was saved, or WP_Error. */
	public static function save( array $data, string $source_url = '' ) {
		$a = self::normalise( $data );
		if ( ! is_email( $a['email'] ) ) {
			return new WP_Error( 'invalid_email', 'Please provide a valid email address.', array( 'status' => 400 ) );
		}

		$entry_id = self::save_form_entry( $data, $source_url );
		$contact  = self::save_contact( $a );

		return array(
			'email'          => $a['email'],
			'form_entry_id'  => $entry_id,
			'crm_contact_id' => $contact ? (int) $contact->id : null,
		);
	}

	/** Both body shapes, reduced to the fields the CRM keeps. */
	public static function normalise( array $d ): array {
		$nested  = isset( $d['profile'] ) && is_array( $d['profile'] );
		$profile = $nested ? $d['profile'] : array();
		$contact = $nested && isset( $d['contact'] ) && is_array( $d['contact'] ) ? $d['contact'] : $d;
		$ver     = $nested && isset( $d['verification'] ) && is_array( $d['verification'] ) ? $d['verification'] : array();
		$details = isset( $profile['details'] ) && is_array( $profile['details'] ) ? $profile['details'] : array();

		$list = static function ( $v ): string {
			if ( is_array( $v ) ) {
				return implode( ', ', array_filter( array_map( 'strval', $v ) ) );
			}
			return (string) $v;
		};
		$text = static function ( $v ): string {
			return sanitize_text_field( is_scalar( $v ) ? (string) $v : '' );
		};

		$name = $text( $profile['name'] ?? $d['full_name'] ?? $d['name'] ?? '' );
		if ( preg_match( '/\bundefined\b/i', $name ) ) {
			$name = ''; // the flat body sent "undefined undefined" until 11 Dec 2026
		}

		$location = $text( $profile['location'] ?? $d['location'] ?? '' );
		$city     = $text( $details['city'] ?? $d['city'] ?? '' );
		$state    = $text( $details['state'] ?? $d['state'] ?? '' );
		if ( ! $city && $location ) {
			$parts = array_map( 'trim', explode( ',', $location, 2 ) );
			$city  = $parts[0];
			$state = $state ?: ( $parts[1] ?? '' );
		}

		$fee = $profile['pricing']['individual'] ?? $d['session_fee'] ?? '';

		return array(
			'application_id'      => $text( $d['application_id'] ?? '' ),
			'name'                => $name,
			'email'               => strtolower( sanitize_email( $contact['email'] ?? $d['email'] ?? '' ) ),
			'phone'               => $text( $contact['phone'] ?? $d['phone'] ?? '' ),
			'city'                => $city,
			'state'               => $state,
			'pincode'             => $text( $details['pincode'] ?? $d['pincode'] ?? '' ),
			'location'            => $location ?: trim( $city . ( $state ? ', ' . $state : '' ) ),
			'title'               => $text( $details['professionalTitle'] ?? $d['professional_title'] ?? $d['category'] ?? '' ),
			'category'            => sanitize_title( $profile['category'] ?? '' ) ?: 'therapist',
			'credentials'         => $text( $profile['credentials'] ?? '' ),
			'qualification'       => $text( $ver['highestQualification'] ?? $d['highest_qualification'] ?? '' ),
			'registration'        => $text( $ver['registration'] ?? $d['registration_body'] ?? '' ),
			'registration_number' => $text( $ver['registrationNumber'] ?? $d['registration_number'] ?? $d['license_number'] ?? '' ),
			'years_experience'    => is_numeric( $profile['yearsExperience'] ?? $d['years_experience'] ?? '' ) ? (int) ( $profile['yearsExperience'] ?? $d['years_experience'] ) : '',
			'languages'           => sanitize_text_field( $list( $profile['languages'] ?? $d['languages'] ?? '' ) ),
			'expertise'           => sanitize_text_field( $list( $profile['expertises'] ?? $d['expertise'] ?? '' ) ),
			'approaches'          => sanitize_text_field( $list( $profile['therapeuticApproaches'] ?? $d['modalities'] ?? '' ) ),
			'session_modes'       => sanitize_text_field( $list( $profile['sessionModes'] ?? '' ) ),
			'fee_individual'      => is_numeric( $fee ) ? (float) $fee : '',
			'bio'                 => sanitize_textarea_field( (string) ( $profile['bio'] ?? $d['bio'] ?? '' ) ),
			'philosophy'          => sanitize_textarea_field( (string) ( $profile['therapeuticPhilosophy'] ?? '' ) ),
			'qualifications'      => is_array( $profile['qualifications'] ?? null ) ? array_map( 'sanitize_text_field', $profile['qualifications'] ) : array(),
			'certifications'      => is_array( $ver['certifications'] ?? null ) ? $ver['certifications'] : array(),
			'documents'           => is_array( $ver['documents'] ?? null ) ? count( $ver['documents'] ) : 0,
			'days'                => sanitize_text_field( $list( $profile['availabilityPreferences']['daysAvailable'] ?? '' ) ),
			'video'               => esc_url_raw( (string) ( $profile['videoIntroUrl'] ?? $d['video_url'] ?? '' ) ),
			'supervised_hours'    => $ver['supervisedHours'] ?? '',
		);
	}

	private static function save_form_entry( array $data, string $source_url ): ?int {
		if ( ! function_exists( 'wpFluent' ) ) {
			return null;
		}
		try {
			return (int) wpFluent()->table( 'fluentform_submissions' )->insert(
				array(
					'form_id'    => self::FORM_ID,
					'response'   => wp_json_encode( $data ),
					'source_url' => $source_url ?: home_url( '/join/partner/' ),
					'status'     => 'unread',
					'created_at' => current_time( 'mysql' ),
					'updated_at' => current_time( 'mysql' ),
				)
			);
		} catch ( Throwable $e ) {
			error_log( 'iKAN partner form entry: ' . $e->getMessage() );
			return null;
		}
	}

	private static function save_contact( array $a ) {
		if ( ! function_exists( 'FluentCrmApi' ) || ! class_exists( '\FluentCrm\App\Models\Lists' ) ) {
			return null;
		}
		try {
			$list = \FluentCrm\App\Models\Lists::firstOrCreate( array( 'slug' => self::LIST_SLUG ), array( 'title' => self::LIST_TITLE ) );
			$tags = array(
				self::tag( 'partner-applied', 'partner:applied' ),
				self::tag( 'partner-' . $a['category'], 'partner:' . $a['category'] ),
			);

			$prefix = '';
			$name   = $a['name'];
			if ( preg_match( '/^(Dr|Mr|Ms|Mrs|Prof)\.?\s+/i', $name, $m ) ) {
				$prefix = ucfirst( strtolower( $m[1] ) ) . '.';
				$name   = trim( substr( $name, strlen( $m[0] ) ) );
			}
			$parts = preg_split( '/\s+/', $name, 2 );

			$existing = FluentCrmApi( 'contacts' )->getContact( $a['email'] );
			$status   = $existing ? (string) ( $existing->custom_fields()['partner_status'] ?? '' ) : '';

			$custom = array_filter(
				array(
					// A resubmission never moves someone already approved back to "applied".
					'partner_status'              => in_array( $status, array( 'approved', 'active', 'in-review' ), true ) ? $status : 'applied',
					'partner_application_id'      => $a['application_id'],
					'partner_applied_at'          => current_time( 'Y-m-d' ),
					'partner_title'               => $a['title'],
					'partner_category'            => $a['category'],
					'partner_qualification'       => $a['qualification'],
					'partner_registration'        => $a['registration'],
					'partner_registration_number' => $a['registration_number'],
					'partner_years_experience'    => $a['years_experience'],
					'partner_languages'           => $a['languages'],
					'partner_expertise'           => $a['expertise'],
					'partner_approaches'          => $a['approaches'],
					'partner_session_modes'       => $a['session_modes'],
					'partner_fee_individual'      => $a['fee_individual'],
					'partner_location'            => $a['location'],
				),
				static function ( $v ) {
					return '' !== $v && null !== $v;
				}
			);

			$contact = Ikan_FluentCRM_Fields::sync_contact(
				$a['email'],
				$custom,
				array(
					'prefix'      => $prefix,
					'first_name'  => $parts[0] ?? '',
					'last_name'   => $parts[1] ?? '',
					'phone'       => $a['phone'],
					'city'        => $a['city'],
					'state'       => $a['state'],
					'postal_code' => $a['pincode'],
					'country'     => 'IN',
					'source'      => 'Partner application',
					'status'      => $existing ? $existing->status : 'subscribed',
				)
			);
			if ( ! $contact || empty( $contact->id ) ) {
				return null;
			}
			$contact->attachLists( array( $list->id ) );
			$contact->attachTags( array_filter( $tags ) );

			if ( function_exists( 'ikan_fluentcrm_add_note' ) ) {
				ikan_fluentcrm_add_note( $contact->id, 'Partner application' . ( $a['application_id'] ? ' ' . $a['application_id'] : '' ), self::note( $a ) );
			}
			return $contact;
		} catch ( Throwable $e ) {
			error_log( 'iKAN partner CRM contact: ' . $e->getMessage() );
			return null;
		}
	}

	private static function tag( string $slug, string $title ): ?int {
		$tag = \FluentCrm\App\Models\Tag::firstOrCreate( array( 'slug' => $slug ), array( 'title' => $title ) );
		return $tag ? (int) $tag->id : null;
	}

	/** The whole application, readable on the contact's page. */
	private static function note( array $a ): string {
		$rows = array(
			'Name'                => $a['name'],
			'Title'               => $a['title'],
			'Credentials'         => $a['credentials'],
			'Category'            => $a['category'],
			'Email'               => $a['email'],
			'Phone'               => $a['phone'],
			'Location'            => trim( $a['location'] . ( $a['pincode'] ? ' ' . $a['pincode'] : '' ) ),
			'Highest qualification' => $a['qualification'],
			'Degrees'             => implode( '; ', $a['qualifications'] ),
			'Registration'        => trim( $a['registration'] . ' ' . $a['registration_number'] ),
			'Supervised hours'    => (string) $a['supervised_hours'],
			'Certifications'      => (string) count( $a['certifications'] ),
			'Documents uploaded'  => (string) $a['documents'],
			'Experience'          => '' !== $a['years_experience'] ? $a['years_experience'] . ' years' : '',
			'Languages'           => $a['languages'],
			'Expertise'           => $a['expertise'],
			'Approaches'          => $a['approaches'],
			'Session modes'       => $a['session_modes'],
			'Days available'      => $a['days'],
			'Fee (individual)'    => '' !== $a['fee_individual'] ? '₹' . $a['fee_individual'] : '',
			'Intro video'         => $a['video'],
		);
		$out = '';
		foreach ( $rows as $k => $v ) {
			if ( '' !== trim( (string) $v ) && '0' !== (string) $v ) {
				$out .= '<strong>' . esc_html( $k ) . ':</strong> ' . esc_html( $v ) . '<br>';
			}
		}
		if ( $a['bio'] ) {
			$out .= '<br><strong>Bio</strong><br>' . nl2br( esc_html( $a['bio'] ) ) . '<br>';
		}
		if ( $a['philosophy'] ) {
			$out .= '<br><strong>Therapeutic philosophy</strong><br>' . nl2br( esc_html( $a['philosophy'] ) );
		}
		return $out;
	}

	/** At most 5 applications per hour from one IP: the route is public. */
	public static function within_rate_limit(): bool {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : 'unknown';
		$key = 'ikan_rl_partner_' . md5( $ip );
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			return false;
		}
		set_transient( $key, $n + 1, HOUR_IN_SECONDS );
		return true;
	}
}
