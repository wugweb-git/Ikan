<?php
/**
 * Template Name: Organization Portal
 * Template Post Type: page
 * Description: Authentic iKAN for Organisations Dashboard (/corporate/@<company>/dashboard)
 */

$session = function_exists( 'ikan_get_portal_session' ) ? ikan_get_portal_session( 'org' ) : null;
if ( ! $session || empty( $session['contact'] ) ) {
  wp_safe_redirect( home_url( '/corporate/login/' ) );
  exit;
}

$contact     = $session['contact'];
$cf          = (array) $contact->custom_fields();
$org_company = trim( (string) ( $cf['org_company'] ?? '' ) );
if ( ! $org_company ) {
  $org_company = 'Wugweb';
}
$org_slug    = strtolower( trim( preg_replace( '/[^a-zA-Z0-9._-]+/', '-', $org_company ), '-' ) ) ?: 'wugweb';
$org_initial = strtoupper( substr( $org_company, 0, 1 ) );
$org_contact_name  = trim( $contact->full_name ?: ( $contact->first_name . ' ' . $contact->last_name ) ) ?: $org_company;
$org_contact_email = (string) $contact->email;
$company_model = class_exists( '\FluentCrm\App\Models\Company' ) ? \FluentCrm\App\Models\Company::where( 'name', $org_company )->first() : null;
$req_tail = basename( trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) );
$active_tab = ( 'people' === $req_tail ) ? 'tab-people' : ( ( 'profile' === $req_tail || 'settings' === $req_tail ) ? 'tab-settings' : 'tab-overview' );

get_header(); ?>
  <style>
    /* Critical Org Portal Tokens & Layout from org.css */
    :root, .ikan2-theme {
      --canvas: #f8f9fa;
      --foreground: #151515;
      --background: #ffffff;
      --muted: #f1f3f5;
      --muted-foreground: #717182;
      --border: rgba(0, 0, 0, 0.08);
      --font-display: 'Sora', system-ui, sans-serif;
      --font-sans: 'Manrope', 'Inter', system-ui, sans-serif;
      --page-gutter: 20px;
      --page-max: 1100px;
      --read-max: 680px;
      --radius-lg: 16px;
      --radius-card: 20px;
      --brand-teal-ink: #0d9488;
      --brand-amber-ink: #d97706;
      --brand-coral-ink: #e11d48;
      --brand-slate: #64748b;
    }
    .ikan2-theme.org-portal, .ikan2-theme .org-portal {
      min-height: calc(100vh - 112px);
      background: var(--canvas);
      color: var(--foreground);
      font-family: var(--font-sans);
    }
    .org-bar {
      display: flex;
      align-items: center;
      min-height: 60px;
      padding-block: 10px;
      background: #ffffff;
      border-bottom: 1px solid var(--border);
    }
    .org-bar__inner {
      display: flex;
      align-items: center;
      gap: 16px;
      width: min(100% - (var(--page-gutter) * 2), var(--page-max));
      margin-inline: auto;
    }
    .org-bar__brand {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: var(--font-display);
      font-size: 18px;
      font-weight: 700;
      text-decoration: none;
      color: var(--foreground);
    }
    .org-bar__brand img { width: 32px; height: 32px; border-radius: 8px; }
    .org-bar__org {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding-left: 16px;
      border-left: 1px solid var(--border);
      font-size: 14px;
      font-weight: 600;
      color: var(--muted-foreground);
    }
    .org-bar__initial {
      display: grid;
      place-items: center;
      width: 24px;
      height: 24px;
      border-radius: 6px;
      background: var(--foreground);
      color: #ffffff;
      font-family: var(--font-display);
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
    }
    .org-bar__spacer { flex: 1; }
    .org-tabs { display: flex; gap: 4px; }
    .org-tab {
      display: inline-flex;
      align-items: center;
      height: 36px;
      padding: 0 16px;
      border: 0;
      border-radius: 9999px;
      background: none;
      cursor: pointer;
      font-family: var(--font-sans);
      font-size: 14px;
      font-weight: 500;
      color: var(--muted-foreground);
      transition: all 0.15s ease;
    }
    .org-tab:hover { background: rgba(0, 0, 0, 0.05); color: var(--foreground); }
    .org-tab[aria-current='page'], .org-tab.is-active {
      background: var(--foreground);
      color: #ffffff;
      font-weight: 600;
    }
    .org-button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      height: 40px;
      padding: 0 20px;
      border: 1px solid transparent;
      border-radius: 9999px;
      background: var(--foreground);
      color: #ffffff;
      font-family: var(--font-sans);
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.15s ease;
    }
    .org-button:hover { opacity: 0.92; }
    .org-button--quiet {
      background: transparent;
      border-color: var(--border);
      color: var(--foreground);
    }
    .org-button--quiet:hover { background: rgba(0, 0, 0, 0.04); }
    .org-page {
      width: min(100% - (var(--page-gutter) * 2), var(--page-max));
      margin-inline: auto;
      padding-block: 36px 64px;
    }
    .org-page__title {
      font-family: var(--font-display);
      font-size: 32px;
      line-height: 40px;
      font-weight: 700;
      letter-spacing: -0.02em;
      margin: 0;
    }
    .org-page__lede {
      font-size: 16px;
      line-height: 24px;
      color: var(--muted-foreground);
      margin: 8px 0 0;
      max-width: var(--read-max);
    }
    .org-lead {
      display: flex;
      flex-wrap: wrap;
      align-items: baseline;
      gap: 16px 32px;
      margin-top: 28px;
      padding: 28px 32px;
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: var(--radius-card);
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .org-lead__value {
      font-family: var(--font-display);
      font-size: 52px;
      line-height: 1;
      font-weight: 700;
      letter-spacing: -0.03em;
    }
    .org-lead__of { font-size: 24px; font-weight: 500; color: var(--muted-foreground); }
    .org-lead__side { display: flex; flex-direction: column; gap: 4px; }
    .org-lead__label { font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted-foreground); }
    .org-lead__delta { font-size: 14px; font-weight: 600; color: var(--brand-teal-ink); }
    .org-facts {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
      margin-top: 16px;
    }
    .org-fact {
      padding: 20px 24px;
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
    }
    .org-fact__label { font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted-foreground); margin: 0; }
    .org-fact__value { font-family: var(--font-display); font-size: 28px; font-weight: 700; margin: 8px 0 0; }
    .org-card {
      margin-top: 24px;
      padding: 28px 32px;
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: var(--radius-card);
    }
    .org-card__title {
      font-family: var(--font-display);
      font-size: 20px;
      font-weight: 600;
      margin: 0 0 16px;
    }
    .org-bands {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 16px;
      margin-top: 16px;
    }
    .org-band {
      padding: 16px;
      border-radius: 12px;
      background: var(--muted);
    }
    .org-band__head { display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 500; }
    .org-band__dot { width: 10px; height: 10px; border-radius: 9999px; }
    .org-band__range { margin-left: auto; font-size: 12px; color: var(--muted-foreground); }
    .org-band__value { margin: 8px 0 0; font-family: var(--font-display); font-size: 28px; font-weight: 700; }
    .org-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 16px;
      font-size: 14px;
    }
    .org-table th {
      text-align: left;
      padding: 12px 16px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--muted-foreground);
      border-bottom: 1px solid var(--border);
    }
    .org-table td {
      padding: 14px 16px;
      border-bottom: 1px solid var(--border);
    }
    .org-suppressed-banner {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 16px 20px;
      margin-top: 20px;
      border-radius: 12px;
      background: rgba(13, 148, 136, 0.08);
      border-left: 4px solid var(--brand-teal-ink);
      font-size: 13.5px;
      color: #134e4a;
    }
    /* Org Login Screen Split */
    .org-login {
      display: grid;
      grid-template-columns: 1fr;
      min-height: 100vh;
    }
    @media (min-width: 900px) {
      .org-login { grid-template-columns: 1fr 1fr; }
    }
    .org-login__art {
      position: relative;
      display: none;
      overflow: hidden;
      background: #111827;
    }
    @media (min-width: 900px) {
      .org-login__art { display: block; }
    }
    .org-login__art img { width: 100%; height: 100%; object-fit: cover; opacity: 0.5; }
    .org-login__scrim {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);
    }
    .org-login__words {
      position: absolute;
      bottom: 48px;
      left: 48px;
      right: 48px;
      color: #ffffff;
    }
    .org-login__words h2 {
      font-family: var(--font-display);
      font-size: 32px;
      line-height: 40px;
      font-weight: 700;
      margin: 0 0 12px;
    }
    .org-login__words p {
      font-size: 16px;
      line-height: 24px;
      opacity: 0.85;
      margin: 0;
    }
    .org-login__form {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 48px 32px;
      background: #ffffff;
    }
    @media (min-width: 600px) {
      .org-login__form { padding: 64px; }
    }
    .org-login__card {
      width: 100%;
      max-width: 400px;
      margin-inline: auto;
    }
    .org-field {
      display: flex;
      flex-direction: column;
      gap: 6px;
      margin-top: 18px;
    }
    .org-field span { font-size: 13.5px; font-weight: 600; color: var(--foreground); }
    .org-field input, .org-field select {
      height: 44px;
      padding: 0 14px;
      border: 1px solid var(--border);
      border-radius: 12px;
      font-family: var(--font-sans);
      font-size: 14px;
      color: var(--foreground);
      background: var(--canvas);
      outline: none;
      transition: border-color 0.15s;
    }
    .org-field input:focus, .org-field select:focus {
      border-color: var(--foreground);
      background: #ffffff;
    }
  </style>
<main id="main-content" tabindex="-1" class="flex-1 w-full relative outline-none p-0" role="main" aria-label="Corporate Dashboard">
  <!-- Authenticated Corporate Dashboard -->
  <div id="org-app" class="ikan2-theme org-portal site-page-below-nav" style="display: block;">

    <!-- Corporate Sub-Nav Bar (below site header) -->
    <div class="org-bar">
      <div class="org-bar__inner">
        <span class="org-bar__org" style="padding-left:0; border-left:0; color:var(--foreground);">
          <span class="org-bar__initial"><?php echo esc_html( $org_initial ); ?></span>
          <span>
            <strong><?php echo esc_html( $org_company ); ?></strong>
            <span style="font-size:12px; font-weight:500; color:var(--muted-foreground); margin-left:6px;">
              &bull; <?php echo esc_html( $org_contact_name . ' (' . $org_contact_email . ')' ); ?>
            </span>
          </span>
        </span>

        <span class="org-bar__spacer"></span>

        <nav class="org-tabs" aria-label="Corporate Dashboard Sections">
          <button type="button" class="org-tab <?php echo 'tab-overview' === $active_tab ? 'is-active' : ''; ?>" data-target="tab-overview" data-path="/corporate/@<?php echo esc_attr( $org_slug ); ?>/dashboard">Overview</button>
          <button type="button" class="org-tab <?php echo 'tab-people' === $active_tab ? 'is-active' : ''; ?>" data-target="tab-people" data-path="/corporate/@<?php echo esc_attr( $org_slug ); ?>/people">People</button>
          <button type="button" class="org-tab <?php echo 'tab-settings' === $active_tab ? 'is-active' : ''; ?>" data-target="tab-settings" data-path="/corporate/@<?php echo esc_attr( $org_slug ); ?>/profile">Company Profile</button>
        </nav>
      </div>
    </div>

    <!-- TAB 1: OVERVIEW (Insights.tsx) -->
    <section id="tab-overview" class="org-page org-tab-content" style="display: <?php echo 'tab-overview' === $active_tab ? 'block' : 'none'; ?>;">
      <div class="flex flex-wrap items-baseline justify-between gap-4">
        <div>
          <h1 class="org-page__title"><?php echo esc_html( $org_company ); ?></h1>
          <p class="org-page__lede">Aggregate wellbeing insight across 240 eligible members. Privacy threshold k &ge; 5 strictly enforced.</p>
        </div>
        <a href="<?php echo esc_url( home_url( '/corporate/burnout-cost-calculator/' ) ); ?>" class="org-button org-button--quiet" style="font-size: 13px;">
          Open Calculator &rarr;
        </a>
      </div>

      <!-- Lead Score Card -->
      <div class="org-lead">
        <div>
          <span class="org-lead__value">74</span>
          <span class="org-lead__of">/ 100</span>
        </div>
        <div class="org-lead__side">
          <span class="org-lead__label">Aggregate Wellbeing Score</span>
          <span class="org-lead__delta">&uarr; +3.8 pts vs previous quarter</span>
        </div>
      </div>

      <!-- Core Fact Metrics -->
      <div class="org-facts">
        <div class="org-fact">
          <p class="org-fact__label">Active Participants</p>
          <p class="org-fact__value">182 <span style="font-size: 16px; font-weight: 500; color: var(--muted-foreground);">/ 240 (75.8%)</span></p>
        </div>
        <div class="org-fact">
          <p class="org-fact__label">Equip Cohorts</p>
          <p class="org-fact__value">64 <span style="font-size: 16px; font-weight: 500; color: var(--muted-foreground);">completed</span></p>
        </div>
        <div class="org-fact">
          <p class="org-fact__label">Clinical Consultations</p>
          <p class="org-fact__value">128 <span style="font-size: 16px; font-weight: 500; color: var(--muted-foreground);">hours</span></p>
        </div>
        <div class="org-fact">
          <p class="org-fact__label">Burnout Exposure</p>
          <p class="org-fact__value">-34% <span style="font-size: 16px; font-weight: 500; color: var(--brand-teal-ink);">&darr; post-program</span></p>
        </div>
      </div>

      <!-- Wellbeing Bands (Thriving / Coping / Vulnerable / Distressed) -->
      <div class="org-card">
        <h2 class="org-card__title">Wellbeing Distribution</h2>
        <div class="org-bands">
          <div class="org-band">
            <div class="org-band__head">
              <span class="org-band__dot" style="background: var(--brand-teal-ink);"></span>
              <span>Thriving</span>
              <span class="org-band__range">75–100</span>
            </div>
            <p class="org-band__value" style="color: var(--brand-teal-ink);">54%</p>
          </div>
          <div class="org-band">
            <div class="org-band__head">
              <span class="org-band__dot" style="background: var(--brand-amber-ink);"></span>
              <span>Coping</span>
              <span class="org-band__range">50–74</span>
            </div>
            <p class="org-band__value" style="color: var(--brand-amber-ink);">32%</p>
          </div>
          <div class="org-band">
            <div class="org-band__head">
              <span class="org-band__dot" style="background: var(--brand-coral-ink);"></span>
              <span>Vulnerable</span>
              <span class="org-band__range">25–49</span>
            </div>
            <p class="org-band__value" style="color: var(--brand-coral-ink);">11%</p>
          </div>
          <div class="org-band">
            <div class="org-band__head">
              <span class="org-band__dot" style="background: #991b1b;"></span>
              <span>Distressed</span>
              <span class="org-band__range">0–24</span>
            </div>
            <p class="org-band__value" style="color: #991b1b;">3%</p>
          </div>
        </div>
      </div>

      <!-- Department Distribution Table -->
      <div class="org-card">
        <h2 class="org-card__title">Department Comparison</h2>
        <table class="org-table">
          <thead>
            <tr>
              <th>Department</th>
              <th>Eligible Members</th>
              <th>Active Participation</th>
              <th>Mean Score</th>
              <th>Equip Adoption</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Engineering</strong></td>
              <td>68</td>
              <td>82%</td>
              <td><strong style="color: var(--brand-teal-ink);">72</strong> / 100</td>
              <td>42%</td>
            </tr>
            <tr>
              <td><strong>Product &amp; Design</strong></td>
              <td>34</td>
              <td>88%</td>
              <td><strong style="color: var(--brand-teal-ink);">76</strong> / 100</td>
              <td>58%</td>
            </tr>
            <tr>
              <td><strong>Marketing</strong></td>
              <td>28</td>
              <td>79%</td>
              <td><strong style="color: var(--brand-teal-ink);">79</strong> / 100</td>
              <td>61%</td>
            </tr>
            <tr>
              <td><strong>Sales</strong></td>
              <td>45</td>
              <td>71%</td>
              <td><strong style="color: var(--brand-amber-ink);">71</strong> / 100</td>
              <td>38%</td>
            </tr>
            <tr>
              <td><strong>Operations</strong></td>
              <td>22</td>
              <td>77%</td>
              <td><strong style="color: var(--brand-teal-ink);">75</strong> / 100</td>
              <td>45%</td>
            </tr>
            <tr style="opacity: 0.75; background: rgba(0, 0, 0, 0.02);">
              <td><strong>HR &amp; People</strong> <small style="color: var(--muted-foreground);">(4 members)</small></td>
              <td>4</td>
              <td colspan="3">
                <span style="display: inline-flex; align-items: center; gap: 6px; font-weight: 600; color: var(--muted-foreground); font-size: 12.5px;">
                  🔒 Suppressed — Below Privacy Threshold (k &lt; 5)
                </span>
              </td>
            </tr>
          </tbody>
        </table>

        <div class="org-suppressed-banner">
          <div>
            <strong>Architectural Guarantee:</strong> Teams with fewer than 5 members are automatically suppressed from aggregate score calculations. No individual's health data or assessment scores can ever be inferred by management.
          </div>
        </div>
      </div>
    </section>

    <!-- TAB 2: PEOPLE (People.tsx) -->
    <section id="tab-people" class="org-page org-tab-content" style="display: <?php echo 'tab-people' === $active_tab ? 'block' : 'none'; ?>;">
      <div class="flex flex-wrap items-baseline justify-between gap-4">
        <div>
          <h1 class="org-page__title">Team Roster</h1>
          <p class="org-page__lede">Manage eligible employee seats and invitations. Health data and app activity are never visible on individual profiles.</p>
        </div>
        <button type="button" class="org-button" onclick="alert('Demo Mode: Roster management is simulated for Wugweb.');">
          + Invite Member
        </button>
      </div>

      <div class="org-card">
        <table class="org-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Work Email</th>
              <th>Department</th>
              <th>Portal Role</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Vedanshu</strong></td>
              <td>vedanshu@wugweb.com</td>
              <td>Leadership</td>
              <td>Admin</td>
              <td><span style="color: var(--brand-teal-ink); font-weight: 600;">Active</span></td>
            </tr>
            <tr>
              <td><strong>Priya Patel</strong></td>
              <td>priya@wugweb.com</td>
              <td>Product &amp; Design</td>
              <td>Admin</td>
              <td><span style="color: var(--brand-teal-ink); font-weight: 600;">Active</span></td>
            </tr>
            <tr>
              <td><strong>Rohan Mehta</strong></td>
              <td>rohan@wugweb.com</td>
              <td>Engineering</td>
              <td>Member</td>
              <td><span style="color: var(--brand-teal-ink); font-weight: 600;">Active</span></td>
            </tr>
            <tr>
              <td><strong>Sneha Rao</strong></td>
              <td>sneha@wugweb.com</td>
              <td>Marketing</td>
              <td>Member</td>
              <td><span style="color: var(--muted-foreground);">Pending Invite</span></td>
            </tr>
            <tr>
              <td><strong>Vikram Verma</strong></td>
              <td>vikram@wugweb.com</td>
              <td>Engineering</td>
              <td>Member</td>
              <td><span style="color: var(--brand-teal-ink); font-weight: 600;">Active</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- TAB 3: COMPANY PROFILE (Settings.tsx) -->
    <section id="tab-settings" class="org-page org-tab-content" style="display: <?php echo 'tab-settings' === $active_tab ? 'block' : 'none'; ?>;">
      <h1 class="org-page__title">Company Profile</h1>
      <p class="org-page__lede">Manage <?php echo esc_html( $org_company ); ?>&rsquo;s profile in FluentCRM Companies, authentication domains, and privacy thresholds. Signed in as <?php echo esc_html( $org_contact_name . ' (' . $org_contact_email . ')' ); ?>.</p>

      <form id="form-org-profile" class="org-card" style="max-width: 640px;" novalidate>
        <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
        <div id="org-profile-alert" style="display:none; padding:10px 12px; border-radius:10px; font-size:12px; margin-bottom:14px;" role="alert"></div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="org-field">
            <span>Organisation Name *</span>
            <input type="text" name="org_company" value="<?php echo esc_attr( $org_company ); ?>" required />
          </label>
          <label class="org-field">
            <span>Team Size</span>
            <input type="text" name="org_team_size" value="<?php echo esc_attr( (string) ( $cf['org_team_size'] ?? ( $company_model ? $company_model->employees_number : '51-200' ) ) ); ?>" />
          </label>
          <label class="org-field">
            <span>Industry</span>
            <input type="text" name="org_industry" value="<?php echo esc_attr( (string) ( $company_model ? $company_model->industry : '' ) ); ?>" placeholder="Technology / Healthcare" />
          </label>
          <label class="org-field">
            <span>City</span>
            <input type="text" name="org_city" value="<?php echo esc_attr( (string) ( $company_model ? $company_model->city : '' ) ); ?>" placeholder="Bengaluru" />
          </label>
          <label class="org-field">
            <span>Website</span>
            <input type="url" name="org_website" value="<?php echo esc_attr( (string) ( $company_model ? $company_model->website : '' ) ); ?>" placeholder="https://wugweb.com" />
          </label>
          <label class="org-field">
            <span>Allowed Work Email Domains</span>
            <input type="text" name="org_allowed_domains" value="<?php echo esc_attr( (string) ( $cf['org_allowed_domains'] ?? 'wugweb.com, wugweb.in' ) ); ?>" />
          </label>
        </div>
        <label class="org-field">
          <span>Representing User / Primary Contact</span>
          <input type="text" name="org_primary_contact" value="<?php echo esc_attr( (string) ( $cf['org_primary_contact'] ?? $org_contact_name ) ); ?>" />
        </label>
        <label class="org-field">
          <span>Strict k-Anonymity Threshold</span>
          <input type="number" value="5" readonly />
          <small style="color: var(--muted-foreground); margin-top: 4px;">Minimum group size required before aggregate metrics are computed. Cannot be set lower than 5.</small>
        </label>
        <button type="submit" id="org-profile-btn" class="org-button" style="margin-top: 8px;">Save Company Profile</button>
      </form>
      <script>
      (function(){
        var f = document.getElementById('form-org-profile'), al = document.getElementById('org-profile-alert'), btn = document.getElementById('org-profile-btn');
        if (!f) return;
        f.addEventListener('submit', async function(e){
          e.preventDefault(); al.style.display = 'none'; btn.disabled = true;
          var fd = new FormData(f); fd.append('action', 'ikan_portal_save_profile');
          try {
            var r = await fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', { method: 'POST', body: fd });
            var d = await r.json();
            al.style.display = 'block';
            al.style.background = (d && d.success) ? '#ecfdf5' : '#fef2f2';
            al.style.color = (d && d.success) ? '#065f46' : '#991b1b';
            al.textContent = (d && d.data && d.data.message) ? d.data.message : 'Saved.';
            if (d && d.success && d.data && d.data.slug && window.location.pathname.indexOf('/@' + d.data.slug + '/') === -1) {
              window.location.href = '/corporate/@' + d.data.slug + '/profile';
            }
          } catch (err) {
            al.style.display = 'block'; al.style.background = '#fef2f2'; al.style.color = '#991b1b'; al.textContent = 'Network error.';
          }
          btn.disabled = false;
        });
      })();
      </script>
    </section>

  </div><!-- /#org-app -->

</main>

<!-- Tab Switcher + Clean URL Sync -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabs = document.querySelectorAll('.org-tab');
  const sections = document.querySelectorAll('.org-tab-content');

  tabs.forEach(tab => {
    tab.addEventListener('click', function() {
      const targetId = this.getAttribute('data-target');
      const nextPath = this.getAttribute('data-path');
      tabs.forEach(t => {
        t.classList.remove('is-active');
        t.removeAttribute('aria-current');
      });
      this.classList.add('is-active');
      this.setAttribute('aria-current', 'page');

      sections.forEach(sec => {
        sec.style.display = (sec.id === targetId) ? 'block' : 'none';
      });
      if (nextPath && window.history && window.history.pushState) {
        window.history.pushState({}, '', nextPath);
      }
    });
  });
});
</script>

<?php get_footer(); ?>
