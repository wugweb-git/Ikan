<?php
/**
 * Partner (therapist) applications in FluentCRM.
 *
 * WordPress keeps every partner application; Supabase is only the buffer the form writes to first.
 *
 * Where a partner application ends up:
 *   - Supabase `ikan2_partner_applications` (+ the KV review copy) — written first by the form, via
 *     the make-server function; approval happens there and publishes the directory listing.
 *   - WordPress, by POST /wp-json/ikan/v1/partner-application right after, and by an hourly pull of
 *     that Supabase table (needs IKAN_SUPABASE_SERVICE_KEY in wp-config.php), which also brings
 *     approvals and rejections across:
 *       · table wp_ikan_partner_applications: every application, whole (answers JSON), with status;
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
	const TABLE      = 'ikan_partner_applications';
	const DB_VERSION = '1';
	const CRON       = 'ikan_pull_partner_applications';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_create_table' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_sync_fluent_form' ), 30 );
		add_action( self::CRON, array( __CLASS__, 'pull' ) );
		if ( ! wp_next_scheduled( self::CRON ) ) {
			wp_schedule_event( time() + 300, 'hourly', self::CRON );
		}
	}

	/** Keep Fluent Form 4's field definitions 1:1 with the 11-step /partner/onboarding/ wizard. */
	public static function maybe_sync_fluent_form() {
		if ( get_option( 'ikan_partner_ff_schema_v' ) === '4.0.0' ) {
			return;
		}
		if ( self::sync_fluent_form_schema() ) {
			update_option( 'ikan_partner_ff_schema_v', '4.0.0' );
		}
	}

	public static function sync_fluent_form_schema(): bool {
		if ( ! function_exists( 'wpFluent' ) ) {
			return false;
		}
		$defs = array(
			array( 'element' => 'section_break', 'name' => 'step_1_heading', 'label' => 'Step 1: Basic Information', 'description' => 'Identity, contact details, professional title, credentials, and practice location.' ),
			array( 'name' => 'full_name', 'label' => 'Full Name', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'Dr. / Ms. / Mr. Full Name', 'required' => true ),
			array( 'name' => 'email', 'label' => 'Email Address', 'element' => 'input_email', 'type' => 'email', 'placeholder' => 'doctor@practice.com', 'required' => true ),
			array( 'name' => 'phone', 'label' => 'Phone Number', 'element' => 'input_text', 'type' => 'tel', 'placeholder' => '+91 98765 43210', 'required' => true, 'help' => 'For our team only. Not shown publicly.' ),
			array( 'name' => 'professional_title', 'label' => 'Professional Title', 'element' => 'select', 'required' => true, 'placeholder' => 'Select professional title', 'options' => array( 'Clinical Psychologist', 'Counselling Psychologist', 'Psychiatrist', 'Psychotherapist', 'Counsellor', 'Other Mental Health Professional' ) ),
			array( 'name' => 'category', 'label' => 'Partner Category', 'element' => 'select', 'required' => true, 'placeholder' => 'Select partner category', 'options' => array( 'therapist', 'psychologist', 'psychiatrist', 'counselor' ) ),
			array( 'name' => 'credentials', 'label' => 'Credentials Summary', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'e.g. M.Phil Clinical Psychology, RCI Licensed' ),
			array( 'name' => 'city', 'label' => 'City', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'e.g. Bengaluru', 'required' => true ),
			array( 'name' => 'state', 'label' => 'State', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'e.g. Karnataka', 'required' => true ),
			array( 'name' => 'pincode', 'label' => 'PIN Code', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'e.g. 560008', 'required' => true ),

			array( 'element' => 'section_break', 'name' => 'step_2_heading', 'label' => 'Step 2: Qualifications & Verification', 'description' => 'Kept strictly confidential by our clinical credentialing board and never exposed publicly.' ),
			array( 'name' => 'highest_qualification', 'label' => 'Highest Qualification', 'element' => 'select', 'required' => true, 'placeholder' => 'Select qualification', 'options' => array( 'M.Phil Clinical Psychology', 'Psy.D Clinical Psychology', 'Ph.D Psychology', 'M.D. Psychiatry', 'M.A. / M.Sc. Applied Psychology', 'M.A. / M.Sc. Counselling Psychology', 'M.A. / M.Sc. Psychology', 'Other' ) ),
			array( 'name' => 'institution', 'label' => 'University / Awarding Institution', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'e.g. NIMHANS, CIP, TISS, Delhi University', 'required' => true ),
			array( 'name' => 'registration_body', 'label' => 'Registration Council / Body', 'element' => 'select', 'placeholder' => 'Select council (if applicable)', 'options' => array( 'Rehabilitation Council of India (RCI)', 'National Medical Commission (NMC)', 'State Medical Council', 'Indian Association of Clinical Psychologists (IACP)', 'Not Applicable' ) ),
			array( 'name' => 'registration_number', 'label' => 'License / Registration Number', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'e.g. CRR / MCI / SMC number' ),
			array( 'name' => 'supervised_hours', 'label' => 'Supervised Clinical Hours', 'element' => 'input_number', 'type' => 'number', 'placeholder' => 'e.g. 240' ),
			array( 'name' => 'document_urls', 'label' => 'Verification Document URLs', 'element' => 'textarea', 'placeholder' => 'URLs to degree and registration certificates (one per line)', 'help' => 'Degree certificate, registration certificate, or supporting PDFs/images.' ),

			array( 'element' => 'section_break', 'name' => 'step_3_heading', 'label' => 'Step 3: Practice Information', 'description' => 'Years of post-qualification practice, primary setting, and session formats.' ),
			array( 'name' => 'years_experience', 'label' => 'Years of Post-Qualification Practice', 'element' => 'select', 'required' => true, 'placeholder' => 'Select experience', 'options' => array( '0', '1-3', '4-7', '8-12', '12+' ) ),
			array( 'name' => 'practice_setting', 'label' => 'Primary Practice Setting', 'element' => 'select', 'placeholder' => 'Select practice setting', 'options' => array( 'Private Practice', 'Hospital / Clinic', 'Academic Institution', 'Tele-health Only' ) ),
			array( 'name' => 'session_modes', 'label' => 'Session Modes', 'element' => 'input_checkbox', 'options' => array( 'Online', 'In-Person', 'Hybrid' ) ),

			array( 'element' => 'section_break', 'name' => 'step_4_heading', 'label' => 'Step 4: Clinical Expertise', 'description' => 'Primary clinical areas treated (select all that apply).' ),
			array( 'name' => 'expertise', 'label' => 'Areas of Expertise', 'element' => 'input_checkbox', 'required' => true, 'options' => array( 'Anxiety & Panic', 'Depression & Mood', 'Workplace Burnout & Stress', 'Trauma & PTSD', 'OCD', 'Relationship & Marriage', 'Grief & Loss', 'ADHD & Neurodivergence', 'Sleep Disorders', 'LGBTQ+ Affirmative' ) ),

			array( 'element' => 'section_break', 'name' => 'step_5_heading', 'label' => 'Step 5: Client Preferences', 'description' => 'Client demographics and populations you work with.' ),
			array( 'name' => 'client_preferences', 'label' => 'Client Demographics Treated', 'element' => 'input_checkbox', 'required' => true, 'options' => array( 'Adults (18–64)', 'Young Adults (18–25)', 'Adolescents (13–17)', 'Couples', 'Corporate / Executives', 'Geriatric (65+)' ) ),

			array( 'element' => 'section_break', 'name' => 'step_6_heading', 'label' => 'Step 6: Therapy Style', 'description' => 'Therapeutic modalities, personal philosophy, and clinician biography.' ),
			array( 'name' => 'therapeutic_approaches', 'label' => 'Therapeutic Modalities', 'element' => 'input_checkbox', 'required' => true, 'options' => array( 'Cognitive Behavioural Therapy (CBT)', 'Acceptance & Commitment (ACT)', 'Mindfulness-Based (MBCT)', 'Psychodynamic Therapy', 'Compassion Focused', 'Humanistic / Person-Centered', 'EMDR', 'Schema Therapy' ) ),
			array( 'name' => 'therapeutic_philosophy', 'label' => 'Therapeutic Philosophy', 'element' => 'textarea', 'placeholder' => 'Describe how you approach sessions and build safety with clients...' ),
			array( 'name' => 'bio', 'label' => 'Public Clinician Bio', 'element' => 'textarea', 'required' => true, 'placeholder' => 'Short biography shown on your approved iKAN public profile...' ),

			array( 'element' => 'section_break', 'name' => 'step_7_heading', 'label' => 'Step 7: Cultural Competence', 'description' => 'Languages of clinical fluency and inclusive care notes.' ),
			array( 'name' => 'languages', 'label' => 'Languages of Clinical Fluency', 'element' => 'input_checkbox', 'required' => true, 'options' => array( 'English', 'Hindi', 'Bengali', 'Marathi', 'Tamil', 'Telugu', 'Kannada', 'Malayalam', 'Gujarati', 'Punjabi', 'Urdu' ) ),
			array( 'name' => 'cultural_competence', 'label' => 'Cultural Competence Notes', 'element' => 'textarea', 'placeholder' => 'Optional notes on culturally responsive, queer-affirmative, or community-specific practice...' ),

			array( 'element' => 'section_break', 'name' => 'step_8_heading', 'label' => 'Step 8: Availability & Fees', 'description' => 'Days available, weekly capacity for iKAN, and standard 50-minute session fee.' ),
			array( 'name' => 'availability_days', 'label' => 'Days Available', 'element' => 'input_checkbox', 'options' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ) ),
			array( 'name' => 'weekly_hours', 'label' => 'Weekly Availability (Hours/Week)', 'element' => 'select', 'placeholder' => 'Select weekly hours', 'options' => array( '4-8 hours / week', '8-15 hours / week', '15-25 hours / week', '25+ hours / week' ) ),
			array( 'name' => 'fee_individual', 'label' => 'Standard 50-Min Session Fee (INR)', 'element' => 'input_number', 'type' => 'number', 'required' => true, 'placeholder' => 'e.g. 1500' ),

			array( 'element' => 'section_break', 'name' => 'step_9_heading', 'label' => 'Step 9: Publications & Professional Contributions', 'description' => 'Optional research papers, talks, workshops, or book chapters.' ),
			array( 'name' => 'publications', 'label' => 'Publications, Research or Book Chapters', 'element' => 'textarea', 'placeholder' => 'List relevant publications, papers, or clinical talks...' ),

			array( 'element' => 'section_break', 'name' => 'step_10_heading', 'label' => 'Step 10: Media', 'description' => 'Headshot photo and optional introduction video for your public profile.' ),
			array( 'name' => 'headshot_url', 'label' => 'Headshot Photo URL', 'element' => 'input_url', 'type' => 'url', 'placeholder' => 'https://... (clear, well-lit headshot)' ),
			array( 'name' => 'video_intro_url', 'label' => 'Introductory Video URL', 'element' => 'input_url', 'type' => 'url', 'placeholder' => 'https://youtube.com/... or https://vimeo.com/...' ),

			array( 'element' => 'section_break', 'name' => 'step_11_heading', 'label' => 'Step 11: Consent & Review', 'description' => 'Application tracking ID and Partner Charter agreement.' ),
			array( 'name' => 'application_id', 'label' => 'Application ID', 'element' => 'input_text', 'type' => 'text', 'placeholder' => 'Auto-generated tracking ID' ),
			array( 'name' => 'consent_accepted', 'label' => 'Partner Charter & Consent', 'element' => 'input_checkbox', 'required' => true, 'options' => array( 'I confirm all submitted credentials are accurate and accept the iKAN Partner Charter.' ) ),
		);
		$fields = array();
		foreach ( $defs as $idx => $d ) {
			$uniq = 'el_' . substr( md5( 'ff4_' . $d['name'] ), 0, 13 );
			$el   = $d['element'];
			if ( 'section_break' === $el ) {
				$fields[] = array(
					'index'          => $idx,
					'element'        => 'section_break',
					'attributes'     => array( 'id' => $d['name'], 'class' => '' ),
					'settings'       => array(
						'label'              => $d['label'],
						'description'        => $d['description'] ?? '',
						'align'              => 'left',
						'conditional_logics' => array(),
					),
					'editor_options' => array(
						'title'      => $d['label'],
						'icon_class' => 'ff-edit-section',
						'template'   => 'sectionBreak',
					),
					'uniqElKey'      => $uniq,
				);
				continue;
			}

			$rules = array(
				'required' => array(
					'value'   => ! empty( $d['required'] ),
					'message' => 'This field is required',
				),
			);
			if ( 'input_email' === $el ) {
				$rules['email'] = array( 'value' => true, 'message' => 'This field must contain a valid email' );
			} elseif ( 'input_number' === $el ) {
				$rules['numeric'] = array( 'value' => true, 'message' => 'This field must contain a numeric value' );
			} elseif ( 'input_url' === $el ) {
				$rules['url'] = array( 'value' => true, 'message' => 'This field must contain a valid URL' );
			}

			$attrs    = array(
				'name'        => $d['name'],
				'value'       => ( 'input_checkbox' === $el ) ? array() : '',
				'id'          => '',
				'class'       => '',
				'placeholder' => $d['placeholder'] ?? $d['label'],
			);
			$settings = array(
				'label'              => $d['label'],
				'admin_field_label'  => $d['label'],
				'label_placement'    => '',
				'help_message'       => $d['help'] ?? '',
				'container_class'    => '',
				'validation_rules'   => $rules,
				'conditional_logics' => array(),
			);

			if ( 'textarea' === $el ) {
				$attrs['rows'] = 3;
				$tpl           = 'inputTextarea';
				$icon          = 'ff-edit-textarea';
			} elseif ( 'select' === $el ) {
				$settings['placeholder']       = $d['placeholder'] ?? 'Select an option';
				$settings['randomize_options'] = 'no';
				$settings['advanced_options']  = array_map(
					static fn( $o ) => array( 'label' => $o, 'value' => $o, 'calc_value' => '' ),
					$d['options'] ?? array()
				);
				$tpl  = 'select';
				$icon = 'ff-edit-dropdown';
			} elseif ( 'input_checkbox' === $el ) {
				$attrs['type']                 = 'checkbox';
				$settings['layout_class']      = '';
				$settings['randomize_options'] = 'no';
				$settings['advanced_options']  = array_map(
					static fn( $o ) => array( 'label' => $o, 'value' => $o, 'calc_value' => '' ),
					$d['options'] ?? array()
				);
				$tpl  = 'inputCheckable';
				$icon = 'ff-edit-checkbox-1';
			} else {
				$attrs['type'] = $d['type'] ?? 'text';
				$tpl           = 'inputText';
				$icon          = ( 'input_email' === $el ) ? 'ff-edit-email' : ( ( 'input_number' === $el ) ? 'ff-edit-numeric' : ( ( 'input_url' === $el ) ? 'ff-edit-website-url' : 'ff-edit-text' ) );
			}

			$fields[] = array(
				'index'          => $idx,
				'element'        => $el,
				'attributes'     => $attrs,
				'settings'       => $settings,
				'editor_options' => array(
					'title'      => $d['label'],
					'icon_class' => $icon,
					'template'   => $tpl,
				),
				'uniqElKey'      => $uniq,
			);
		}
		$schema = array(
			'fields'       => $fields,
			'submitButton' => array(
				'element'  => 'button',
				'settings' => array( 'button_ui' => array( 'text' => 'Submit Partner Application', 'type' => 'default' ) ),
			),
		);
		try {
			wpFluent()->table( 'fluentform_forms' )
				->where( 'id', self::FORM_ID )
				->update( array( 'form_fields' => wp_json_encode( $schema ), 'updated_at' => current_time( 'mysql' ) ) );
			return true;
		} catch ( Throwable $e ) {
			error_log( 'iKAN partner form schema sync: ' . $e->getMessage() );
			return false;
		}
	}

	public static function maybe_create_table() {
		if ( get_option( 'ikan_partner_applications_db' ) === self::DB_VERSION ) {
			return;
		}
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta(
			"CREATE TABLE {$wpdb->prefix}" . self::TABLE . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			application_id varchar(64) NOT NULL,
			created_at datetime NOT NULL,
			name varchar(191) NOT NULL DEFAULT '',
			email varchar(191) NOT NULL DEFAULT '',
			phone varchar(64) NOT NULL DEFAULT '',
			category varchar(64) NOT NULL DEFAULT '',
			credentials varchar(255) NOT NULL DEFAULT '',
			location varchar(191) NOT NULL DEFAULT '',
			pincode varchar(16) NOT NULL DEFAULT '',
			years_experience int(11) DEFAULT NULL,
			languages text,
			status varchar(32) NOT NULL DEFAULT 'pending_review',
			rejection_reason text,
			reviewed_at datetime DEFAULT NULL,
			answers longtext,
			source varchar(32) NOT NULL DEFAULT '',
			synced_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY application_id (application_id),
			KEY email (email),
			KEY status (status)
			) {$wpdb->get_charset_collate()};"
		);
		update_option( 'ikan_partner_applications_db', self::DB_VERSION );
	}

	/** Insert or update one application in WordPress's own table. Returns true if it was new. */
	public static function store( array $row ): bool {
		global $wpdb;
		self::maybe_create_table();
		$table = $wpdb->prefix . self::TABLE;
		$id    = (string) ( $row['application_id'] ?? '' );
		if ( '' === $id ) {
			$id = 'wp-' . md5( strtolower( (string) ( $row['email'] ?? '' ) ) . '|' . current_time( 'mysql' ) );
		}
		$langs = $row['languages'] ?? array();
		$data  = array(
			'application_id'   => $id,
			'created_at'       => self::mysql_time( $row['created_at'] ?? '' ),
			'name'             => sanitize_text_field( (string) ( $row['name'] ?? '' ) ),
			'email'            => strtolower( sanitize_email( (string) ( $row['email'] ?? '' ) ) ),
			'phone'            => sanitize_text_field( (string) ( $row['phone'] ?? '' ) ),
			'category'         => sanitize_text_field( (string) ( $row['category'] ?? '' ) ),
			'credentials'      => sanitize_text_field( (string) ( $row['credentials'] ?? '' ) ),
			'location'         => sanitize_text_field( (string) ( $row['location'] ?? '' ) ),
			'pincode'          => sanitize_text_field( (string) ( $row['pincode'] ?? '' ) ),
			'years_experience' => is_numeric( $row['years_experience'] ?? null ) ? (int) $row['years_experience'] : null,
			'languages'        => wp_json_encode( is_array( $langs ) ? array_values( $langs ) : array() ),
			'status'           => sanitize_key( (string) ( $row['status'] ?? 'pending_review' ) ),
			'rejection_reason' => isset( $row['rejection_reason'] ) ? sanitize_textarea_field( (string) $row['rejection_reason'] ) : null,
			'reviewed_at'      => ! empty( $row['reviewed_at'] ) ? self::mysql_time( $row['reviewed_at'] ) : null,
			'answers'          => wp_json_encode( $row['answers'] ?? array() ),
			'source'           => sanitize_key( (string) ( $row['source'] ?? '' ) ),
			'synced_at'        => current_time( 'mysql' ),
		);
		$exists = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE application_id = %s", $id ) );
		if ( $exists ) {
			$wpdb->update( $table, $data, array( 'id' => $exists ) );
			return false;
		}
		$wpdb->insert( $table, $data );
		return true;
	}

	private static function mysql_time( $t ): string {
		$ts = $t ? strtotime( (string) $t ) : false;
		return $ts ? get_date_from_gmt( gmdate( 'Y-m-d H:i:s', $ts ) ) : current_time( 'mysql' );
	}

	/**
	 * Bring Supabase's applications into WordPress: the table, and the FluentCRM contact for any
	 * application that is new here or whose status changed. Rows as Supabase returns them.
	 */
	public static function import( array $rows ): array {
		global $wpdb;
		$table = $wpdb->prefix . self::TABLE;
		self::maybe_create_table();
		$out = array( 'new' => 0, 'updated' => 0, 'crm' => 0 );
		foreach ( $rows as $r ) {
			if ( ! is_array( $r ) || empty( $r['application_id'] ) ) {
				continue;
			}
			$before = $wpdb->get_var( $wpdb->prepare( "SELECT status FROM {$table} WHERE application_id = %s", $r['application_id'] ) );
			$new    = self::store( $r );
			$new ? $out['new']++ : $out['updated']++;
			if ( $new || $before !== $r['status'] ) {
				$answers = is_array( $r['answers'] ?? null ) ? $r['answers'] : array();
				$answers['application_id'] = $r['application_id'];
				if ( empty( $answers['contact']['email'] ) ) {
					$answers['contact'] = array( 'email' => $r['email'] ?? '', 'phone' => $r['phone'] ?? '' );
				}
				if ( empty( $answers['profile']['name'] ) && ! empty( $r['name'] ) ) {
					$answers['profile']['name'] = $r['name'];
				}
				if ( ! is_wp_error( self::save( $answers, 'supabase', (string) $r['status'], false ) ) ) {
					$out['crm']++;
				}
			}
		}
		return $out;
	}

	/** Hourly: pull every application from Supabase. Needs IKAN_SUPABASE_SERVICE_KEY. */
	public static function pull(): array {
		if ( ! defined( 'IKAN_SUPABASE_SERVICE_KEY' ) || ! IKAN_SUPABASE_SERVICE_KEY ) {
			return array( 'error' => 'IKAN_SUPABASE_SERVICE_KEY is not set in wp-config.php' );
		}
		$res = wp_remote_get(
			Ikan_Interim_Sync::SUPABASE_URL . '/rest/v1/ikan2_partner_applications?select=*&order=created_at.asc',
			array(
				'timeout' => 20,
				'headers' => array(
					'apikey'        => IKAN_SUPABASE_SERVICE_KEY,
					'Authorization' => 'Bearer ' . IKAN_SUPABASE_SERVICE_KEY,
				),
			)
		);
		if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
			$msg = is_wp_error( $res ) ? $res->get_error_message() : 'HTTP ' . wp_remote_retrieve_response_code( $res );
			error_log( 'iKAN partner pull: ' . $msg );
			return array( 'error' => $msg );
		}
		$rows = json_decode( wp_remote_retrieve_body( $res ), true );
		$out  = self::import( is_array( $rows ) ? $rows : array() );
		update_option( 'ikan_partner_applications_pulled', array( 'at' => current_time( 'mysql' ) ) + $out, false );
		return $out;
	}

	/** Save one application everywhere WordPress keeps it. Returns what was saved, or WP_Error. */
	public static function save( array $data, string $source_url = '', string $status = 'pending_review', bool $store = true ) {
		$a = self::normalise( $data );
		if ( ! is_email( $a['email'] ) ) {
			return new WP_Error( 'invalid_email', 'Please provide a valid email address.', array( 'status' => 400 ) );
		}

		if ( $store ) {
			self::store(
				array(
					'application_id'   => $a['application_id'],
					'name'             => $a['name'],
					'email'            => $a['email'],
					'phone'            => $a['phone'],
					'category'         => $a['category'],
					'credentials'      => $a['credentials'],
					'location'         => $a['location'],
					'pincode'          => $a['pincode'],
					'years_experience' => $a['years_experience'],
					'languages'        => array_filter( array_map( 'trim', explode( ',', $a['languages'] ) ) ),
					'status'           => 'pending_review',
					'answers'          => $data,
					'source'           => sanitize_key( (string) ( $data['source'] ?? 'website' ) ),
				)
			);
		}
		$entry_id = self::save_form_entry( $a, $source_url );
		$contact  = self::save_contact( $a, $status );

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

		$extract_urls = static function ( $items ): array {
			$out = array();
			if ( ! is_array( $items ) ) {
				return $out;
			}
			foreach ( $items as $item ) {
				if ( is_string( $item ) && filter_var( $item, FILTER_VALIDATE_URL ) ) {
					$out[] = esc_url_raw( $item );
				} elseif ( is_array( $item ) && ! empty( $item['url'] ) ) {
					$lbl   = trim( (string) ( $item['kind'] ?? $item['name'] ?? '' ) );
					$u     = esc_url_raw( (string) $item['url'] );
					$out[] = $lbl ? ( $lbl . ': ' . $u ) : $u;
				}
			}
			return $out;
		};
		$doc_urls = array_merge(
			$extract_urls( $ver['documents'] ?? array() ),
			$extract_urls( $d['documents'] ?? array() ),
			$extract_urls( $ver['certifications'] ?? array() )
		);
		$headshot_raw = $profile['photoUrl'] ?? ( is_array( $profile['photo'] ?? null ) ? ( $profile['photo']['url'] ?? '' ) : ( $profile['photo'] ?? '' ) );
		if ( ! $headshot_raw ) {
			$headshot_raw = is_array( $profile['headshot'] ?? null ) ? ( $profile['headshot']['url'] ?? '' ) : ( is_array( $d['headshot'] ?? null ) ? ( $d['headshot']['url'] ?? '' ) : ( $d['headshot_url'] ?? '' ) );
		}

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
			'institution'         => $text( $ver['institution'] ?? $d['institution'] ?? '' ),
			'registration'        => $text( $ver['registration'] ?? $d['registration_body'] ?? '' ),
			'registration_number' => $text( $ver['registrationNumber'] ?? $d['registration_number'] ?? $d['license_number'] ?? '' ),
			'years_experience'    => is_numeric( $profile['yearsExperience'] ?? $d['years_experience'] ?? '' ) ? (int) ( $profile['yearsExperience'] ?? $d['years_experience'] ) : '',
			'practice_setting'    => $text( $details['practiceSetting'] ?? $d['practice_setting'] ?? '' ),
			'languages'           => sanitize_text_field( $list( $profile['languages'] ?? $d['languages'] ?? '' ) ),
			'expertise'           => sanitize_text_field( $list( $profile['expertises'] ?? $d['expertise'] ?? '' ) ),
			'client_preferences'  => sanitize_text_field( $list( $profile['clientPreferences'] ?? $d['clients'] ?? $d['client_preferences'] ?? '' ) ),
			'approaches'          => sanitize_text_field( $list( $profile['therapeuticApproaches'] ?? $d['modalities'] ?? '' ) ),
			'session_modes'       => sanitize_text_field( $list( $profile['sessionModes'] ?? '' ) ),
			'fee_individual'      => is_numeric( $fee ) ? (float) $fee : '',
			'bio'                 => sanitize_textarea_field( (string) ( $profile['bio'] ?? $d['bio'] ?? '' ) ),
			'philosophy'          => sanitize_textarea_field( (string) ( $profile['therapeuticPhilosophy'] ?? '' ) ),
			'cultural_competence' => sanitize_textarea_field( (string) ( $profile['culturalCompetence'] ?? $d['cultural_competence'] ?? '' ) ),
			'qualifications'      => is_array( $profile['qualifications'] ?? null ) ? array_map( 'sanitize_text_field', $profile['qualifications'] ) : array(),
			'certifications'      => is_array( $ver['certifications'] ?? null ) ? $ver['certifications'] : array(),
			'documents'           => is_array( $ver['documents'] ?? null ) ? count( $ver['documents'] ) : 0,
			'headshot_url'        => esc_url_raw( (string) $headshot_raw ),
			'document_urls'       => implode( "\n", array_unique( $doc_urls ) ),
			'days'                => sanitize_text_field( $list( $profile['availabilityPreferences']['daysAvailable'] ?? '' ) ),
			'weekly_hours'        => $text( $profile['availabilityPreferences']['weeklyHours'] ?? $d['weekly_hours'] ?? '' ),
			'publications'        => sanitize_textarea_field( (string) ( $profile['publications'] ?? $d['publications'] ?? '' ) ),
			'video'               => esc_url_raw( (string) ( $profile['videoIntroUrl'] ?? $d['video_url'] ?? '' ) ),
			'supervised_hours'    => $ver['supervisedHours'] ?? '',
			'consent_accepted'    => $text( $d['consent_accepted'] ?? ( ! empty( $d['consent'] ) ? 'yes' : '' ) ),
		);
	}

	private static function save_form_entry( array $a, string $source_url ): ?int {
		if ( 'supabase' === $source_url || ! function_exists( 'wpFluent' ) ) {
			return null;
		}
		self::maybe_sync_fluent_form();
		$flat = array(
			'full_name'              => $a['name'] ?? '',
			'email'                  => $a['email'] ?? '',
			'phone'                  => $a['phone'] ?? '',
			'professional_title'     => $a['title'] ?? '',
			'category'               => $a['category'] ?? '',
			'credentials'            => $a['credentials'] ?? '',
			'city'                   => $a['city'] ?? '',
			'state'                  => $a['state'] ?? '',
			'pincode'                => $a['pincode'] ?? '',
			'highest_qualification'  => $a['qualification'] ?? '',
			'institution'            => $a['institution'] ?? '',
			'registration_body'      => $a['registration'] ?? '',
			'registration_number'    => $a['registration_number'] ?? '',
			'supervised_hours'       => $a['supervised_hours'] ?? '',
			'document_urls'          => $a['document_urls'] ?? '',
			'years_experience'       => $a['years_experience'] ?? '',
			'practice_setting'       => $a['practice_setting'] ?? '',
			'session_modes'          => $a['session_modes'] ?? '',
			'expertise'              => $a['expertise'] ?? '',
			'client_preferences'     => $a['client_preferences'] ?? '',
			'therapeutic_approaches' => $a['approaches'] ?? '',
			'therapeutic_philosophy' => $a['philosophy'] ?? '',
			'bio'                    => $a['bio'] ?? '',
			'languages'              => $a['languages'] ?? '',
			'cultural_competence'    => $a['cultural_competence'] ?? '',
			'availability_days'      => $a['days'] ?? '',
			'weekly_hours'           => $a['weekly_hours'] ?? '',
			'fee_individual'         => $a['fee_individual'] ?? '',
			'publications'           => $a['publications'] ?? '',
			'headshot_url'           => $a['headshot_url'] ?? '',
			'video_intro_url'        => $a['video'] ?? '',
			'application_id'         => $a['application_id'] ?? '',
			'consent_accepted'       => $a['consent_accepted'] ?? '',
		);
		try {
			$now = current_time( 'mysql' );
			$submission_id = (int) wpFluent()->table( 'fluentform_submissions' )->insert(
				array(
					'form_id'    => self::FORM_ID,
					'response'   => wp_json_encode( $flat ),
					'source_url' => $source_url ?: home_url( '/partner/onboarding/' ),
					'status'     => 'unread',
					'created_at' => $now,
					'updated_at' => $now,
				)
			);
			if ( $submission_id > 0 ) {
				foreach ( $flat as $field_name => $field_val ) {
					if ( '' === $field_val || null === $field_val ) {
						continue;
					}
					wpFluent()->table( 'fluentform_entry_details' )->insert(
						array(
							'form_id'       => self::FORM_ID,
							'submission_id' => $submission_id,
							'field_name'    => $field_name,
							'field_value'   => (string) $field_val,
						)
					);
				}
			}
			return $submission_id;
		} catch ( Throwable $e ) {
			error_log( 'iKAN partner form entry: ' . $e->getMessage() );
			return null;
		}
	}

	private static function save_contact( array $a, string $review_status = 'pending_review' ) {
		if ( ! function_exists( 'FluentCrmApi' ) || ! class_exists( '\FluentCrm\App\Models\Lists' ) ) {
			return null;
		}
		try {
			$list = \FluentCrm\App\Models\Lists::firstOrCreate( array( 'slug' => self::LIST_SLUG ), array( 'title' => self::LIST_TITLE ) );
			$tags = array(
				self::tag( 'role-partner', 'Partner' ),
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

			$ctx    = function_exists( 'ikan_collect_attribution_context' ) ? ikan_collect_attribution_context( $a['email'], 'partner' ) : array( 'ip' => '', 'user_type' => 'partner', 'custom' => array() );
			$custom = array_filter(
				array_merge(
					$ctx['custom'] ?? array(),
					array(
						'user_type'                   => $ctx['user_type'] ?? 'partner',
						// Supabase's decision wins; otherwise a resubmission never moves someone already
						// approved back to "applied".
						'partner_status'              => in_array( $review_status, array( 'approved', 'rejected' ), true )
						? $review_status
						: ( in_array( $status, array( 'approved', 'active', 'in-review', 'rejected' ), true ) ? $status : 'applied' ),
					'partner_application_id'      => $a['application_id'],
					'partner_applied_at'          => current_time( 'Y-m-d' ),
					'partner_title'               => $a['title'],
					'partner_category'            => $a['category'],
					'partner_qualification'       => $a['qualification'],
					'partner_institution'         => $a['institution'],
					'partner_registration'        => $a['registration'],
					'partner_registration_number' => $a['registration_number'],
					'partner_years_experience'    => $a['years_experience'],
					'partner_practice_setting'    => $a['practice_setting'],
					'partner_languages'           => $a['languages'],
					'partner_expertise'           => $a['expertise'],
					'partner_clients'             => $a['client_preferences'],
					'partner_approaches'          => $a['approaches'],
					'partner_session_modes'       => $a['session_modes'],
					'partner_fee_individual'      => $a['fee_individual'],
					'partner_location'            => $a['location'],
					'partner_city'                => $a['city'],
					'partner_state'               => $a['state'],
					'partner_pincode'             => $a['pincode'],
					'partner_credentials'         => $a['credentials'],
					'partner_supervised_hours'    => $a['supervised_hours'],
					'partner_philosophy'          => $a['philosophy'],
					'partner_cultural_competence' => $a['cultural_competence'],
					'partner_availability_days'   => $a['days'],
					'partner_weekly_hours'        => $a['weekly_hours'],
					'partner_publications'        => $a['publications'],
					'partner_video_url'           => $a['video'],
					'partner_headshot_url'        => $a['headshot_url'] ?? '',
					'partner_document_urls'       => $a['document_urls'] ?? '',
					'partner_consent'             => $a['consent_accepted'] ?? '',
					'bio'                         => $a['bio'],
					)
				),
				static function ( $v ) {
					return null !== $v;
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
			if ( in_array( $review_status, array( 'approved', 'rejected' ), true ) ) {
				$contact->attachTags( array_filter( array( self::tag( 'partner-' . $review_status, 'partner:' . $review_status ) ) ) );
			}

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

Ikan_Partner_CRM::init();

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/** wp ikan-partners pull | wp ikan-partners import <file.json> */
	WP_CLI::add_command(
		'ikan-partners',
		function ( $args ) {
			if ( 'import' === ( $args[0] ?? '' ) && ! empty( $args[1] ) ) {
				$rows = json_decode( (string) file_get_contents( $args[1] ), true );
				WP_CLI::success( wp_json_encode( Ikan_Partner_CRM::import( is_array( $rows ) ? $rows : array() ) ) );
				return;
			}
			WP_CLI::success( wp_json_encode( Ikan_Partner_CRM::pull() ) );
		}
	);
}
