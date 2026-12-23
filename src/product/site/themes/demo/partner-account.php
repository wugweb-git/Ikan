<?php
/**
 * Template Name: Partner Account Portal
 * Template Post Type: page
 * Description: Dedicated Sign In (.org-login split layout), Sign Up (.org-login split layout), and Partner Dashboard
 */

$portal_session = function_exists( 'ikan_get_portal_session' ) ? ikan_get_portal_session( 'partner' ) : null;
$portal_contact = $portal_session ? ( $portal_session['contact'] ?? null ) : null;
$is_logged_in   = (bool) $portal_contact;
$req_uri_path   = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$is_signup_mode = in_array( $req_uri_path, [ 'partner/signup', 'partner/register' ], true );
$force_auth_view = in_array( $req_uri_path, [ 'partner/login', 'partner/signup', 'partner/register' ], true ) || ! empty( $_GET['auth'] );

$partner_crm_status = '';
$partner_crm_category = '';
$partner_crm_app_id = '';
$partner_crm_city = '';
if ( $is_logged_in && $portal_contact ) {
  $cf = (array) $portal_contact->custom_fields();
  $partner_crm_status   = (string) ( $cf['partner_status'] ?? '' );
  $partner_crm_category = (string) ( $cf['partner_category'] ?? '' );
  $partner_crm_app_id   = (string) ( $cf['partner_application_id'] ?? '' );
  $partner_crm_city     = (string) ( $cf['partner_city'] ?? '' );
}

// Handle login POST against FluentCRM (no wp_users)
$login_error = '';
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['partner_login_nonce'] ) ) {
  if ( wp_verify_nonce( $_POST['partner_login_nonce'], 'partner_login_action' ) ) {
    $email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $password = $_POST['password'] ?? '';
    $remember = ! empty( $_POST['remember'] );
    $contact  = function_exists( 'ikan_verify_portal_password' ) ? ikan_verify_portal_password( $email, $password ) : null;
    if ( ! $contact ) {
      $login_error = 'Invalid email or password. Please check your credentials and try again.';
    } else {
      $full_name = trim( $contact->full_name ?: ( $contact->first_name . ' ' . $contact->last_name ) ) ?: $email;
      $phone     = (string) $contact->phone;
      if ( function_exists( 'ikan_insert_fluentform_submission' ) ) {
        ikan_insert_fluentform_submission( 5, [
          'full_name'   => $full_name,
          'email'       => $email,
          'phone'       => $phone,
          'focus_areas' => 'Partner Sign In',
        ], home_url( '/partner/login/' ) );
      }
      if ( function_exists( 'ikan_record_lead_in_fluentcrm' ) ) {
        ikan_record_lead_in_fluentcrm( [
          'email'         => $email,
          'name'          => $full_name,
          'phone'         => $phone,
          'user_type'     => 'partner',
          'list_slug'     => 'partner-applicants',
          'list_title'    => 'Partner Applicants',
          'tag_slug'      => 'partner-signin',
          'tag_title'     => 'Partner Signed In',
          'custom_values' => [
            'auth_provider' => 'email',
            'last_seen_at'  => current_time( 'mysql' ),
          ],
        ] );
      }

      $cf      = (array) $contact->custom_fields();
      $has_app = ! empty( $cf['partner_status'] );
      $handle_meta = function_exists( 'ikan_get_crm_meta' ) ? ikan_get_crm_meta( $contact, 'ikan_partner_handle' ) : '';
      $partner_handle = sanitize_title( $handle_meta ?: ( current( explode( '@', $email ) ) ?: 'partner' ) );
      ikan_set_portal_session( $email, 'partner', $partner_handle, $remember );
      wp_safe_redirect( $has_app ? home_url( '/partner/@' . $partner_handle . '/dashboard' ) : home_url( '/partner/onboarding/' ) );
      exit;
    }
  } else {
    $login_error = 'Security check failed. Please refresh and try again.';
  }
}

if ( $is_logged_in && ! $force_auth_view ) :
  get_header(); ?>
  <main id="main-content" tabindex="-1" class="flex-1 w-full relative outline-none p-0" role="main" aria-label="Partner Account Dashboard">
    <div class="ikan2-theme ikan2-type accent-calm info-page site-page-below-nav" style="min-height: calc(100vh - 112px); display: flex; align-items: center; padding: 48px 16px; background: var(--canvas); color: var(--ink);">
      <div class="site-container" style="width: 100%; max-width: 980px; margin: 0 auto;">
        <div class="rounded-3xl p-6 sm:p-10" style="background: var(--surface, #ffffff); border: 1px solid var(--border); box-shadow: 0 20px 45px rgba(21, 21, 21, 0.06);">
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pb-6 gap-4" style="border-bottom: 1px solid var(--border);">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-2xl flex items-center justify-center font-bold text-xl" style="background: rgba(101, 184, 176, 0.18); color: var(--brand-teal-ink); font-family: var(--font-display);">
                <?php echo esc_html( strtoupper( substr( $portal_contact->full_name ?: $portal_contact->first_name ?: 'P', 0, 1 ) ) ); ?>
              </div>
              <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold mb-1" style="background: rgba(101, 184, 176, 0.15); color: var(--brand-teal-ink); border: 1px solid rgba(101, 184, 176, 0.35);">
                  <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                  Verified Provider
                </div>
                <h1 class="text-2xl font-bold" style="font-family: var(--font-display); color: var(--ink);">
                  Welcome, <?php echo esc_html( $portal_contact->full_name ?: $portal_contact->first_name ?: $portal_contact->email ); ?>
                </h1>
                <p class="text-xs mt-0.5" style="color: var(--muted-ink);">
                  CRM ID: #<?php echo esc_html( $portal_contact->id ); ?> &bull; <?php echo esc_html( $portal_contact->email ); ?>
                </p>
              </div>
            </div>

            <a href="<?php echo esc_url( add_query_arg( 'ikan_portal_logout', 'partner', home_url( '/' ) ) ); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold no-underline" style="background: var(--card); color: var(--ink); border: 1px solid var(--border);">
              <i data-lucide="log-out" class="w-4 h-4"></i>
              <span>Sign out</span>
            </a>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 my-8">
            <a href="<?php echo esc_url( admin_url() ); ?>" class="p-5 rounded-2xl no-underline transition-all" style="background: var(--card); border: 1px solid var(--border); color: var(--ink);">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background: rgba(101, 184, 176, 0.18); color: var(--brand-teal-ink);">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
              </div>
              <h3 class="text-sm font-bold" style="color: var(--ink);">Clinical Dashboard</h3>
              <p class="text-xs mt-1" style="color: var(--muted-ink);">Manage consultation slots, view patient intake summaries, and clinical tools.</p>
            </a>

            <div class="p-5 rounded-2xl" style="background: var(--card); border: 1px solid var(--border);">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background: rgba(245, 158, 11, 0.15); color: #92400e;">
                <i data-lucide="wallet" class="w-5 h-5"></i>
              </div>
              <h3 class="text-sm font-bold" style="color: var(--ink);">Daily Settlements</h3>
              <p class="text-xs mt-1" style="color: var(--muted-ink);">90% direct payouts reconciled to your registered bank account post session.</p>
            </div>

            <a href="<?php echo esc_url( home_url( '/partner/' ) ); ?>" class="p-5 rounded-2xl no-underline transition-all" style="background: var(--card); border: 1px solid var(--border); color: var(--ink);">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background: rgba(139, 92, 246, 0.15); color: #5b21b6;">
                <i data-lucide="file-text" class="w-5 h-5"></i>
              </div>
              <h3 class="text-sm font-bold" style="color: var(--ink);">Network Guidelines</h3>
              <p class="text-xs mt-1" style="color: var(--muted-ink);">Review the Anti-Interference Charter and matching protocol handbook.</p>
            </a>
          </div>

          <?php if ( $partner_crm_status ) : ?>
            <div class="p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs" style="background: rgba(101, 184, 176, 0.12); border: 1px solid rgba(101, 184, 176, 0.35); color: var(--brand-teal-ink);">
              <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
                <span>
                  Application <strong><?php echo esc_html( $partner_crm_app_id ?: '#' . $portal_contact->id ); ?></strong>
                  <?php if ( $partner_crm_category ) : ?>(<?php echo esc_html( ucwords( str_replace( '-', ' ', $partner_crm_category ) ) ); ?>)<?php endif; ?>
                  <?php if ( $partner_crm_city ) : ?> &bull; <?php echo esc_html( $partner_crm_city ); ?><?php endif; ?>
                  &mdash; Status: <strong class="uppercase"><?php echo esc_html( str_replace( '_', ' ', $partner_crm_status ) ); ?></strong>.
                  Updates are sent to <strong><?php echo esc_html( $portal_contact->email ); ?></strong>.
                </span>
              </div>
              <a href="mailto:partner@ikanhealth.in" class="font-semibold underline shrink-0 sm:ml-4" style="color: var(--brand-teal-ink);">Support</a>
            </div>
          <?php else : ?>
            <div class="p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs" style="background: #fffbeb; border: 1px solid #fde68a; color: #78350f;">
              <div class="flex items-center gap-2">
                <i data-lucide="clipboard-list" class="w-4 h-4 shrink-0"></i>
                <span>No partner application found for <strong><?php echo esc_html( $portal_contact->email ); ?></strong> yet.</span>
              </div>
              <a href="<?php echo esc_url( home_url( '/partner/onboarding/' ) ); ?>" class="font-semibold underline shrink-0 sm:ml-4" style="color: #78350f;">Complete Partner Profile &rarr;</a>
            </div>
          <?php endif; ?>

          <!-- Editable Partner Profile (syncs to FluentCRM & Fluent Forms Form 4) -->
          <div class="mt-8 pt-6" style="border-top: 1px solid var(--border);">
            <h2 class="text-base font-bold mb-1" style="font-family: var(--font-display); color: var(--ink);">Practitioner Profile</h2>
            <p class="text-xs mb-4" style="color: var(--muted-ink);">Updates sync directly to your FluentCRM partner record.</p>
            <div id="partner-profile-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium" role="alert"></div>
            <form id="form-partner-profile" class="grid grid-cols-1 sm:grid-cols-2 gap-4" novalidate>
              <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
              <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--muted-ink);">Full Name</label>
                <input type="text" name="full_name" value="<?php echo esc_attr( trim( $portal_contact->full_name ?: ( $portal_contact->first_name . ' ' . $portal_contact->last_name ) ) ); ?>" class="w-full px-3.5 py-2.5 rounded-xl border text-sm" style="background: var(--card); border-color: var(--border); color: var(--ink);">
              </div>
              <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--muted-ink);">Phone</label>
                <input type="tel" name="phone" value="<?php echo esc_attr( (string) $portal_contact->phone ); ?>" class="w-full px-3.5 py-2.5 rounded-xl border text-sm" style="background: var(--card); border-color: var(--border); color: var(--ink);">
              </div>
              <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--muted-ink);">City</label>
                <input type="text" name="partner_city" value="<?php echo esc_attr( $partner_crm_city ?: (string) ( $cf['partner_location'] ?? '' ) ); ?>" class="w-full px-3.5 py-2.5 rounded-xl border text-sm" style="background: var(--card); border-color: var(--border); color: var(--ink);">
              </div>
              <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--muted-ink);">Session Fee (INR)</label>
                <input type="number" name="partner_fee_individual" value="<?php echo esc_attr( (string) ( $cf['partner_fee_individual'] ?? '' ) ); ?>" class="w-full px-3.5 py-2.5 rounded-xl border text-sm" style="background: var(--card); border-color: var(--border); color: var(--ink);">
              </div>
              <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--muted-ink);">Languages</label>
                <input type="text" name="partner_languages" value="<?php echo esc_attr( (string) ( $cf['partner_languages'] ?? '' ) ); ?>" placeholder="English, Hindi" class="w-full px-3.5 py-2.5 rounded-xl border text-sm" style="background: var(--card); border-color: var(--border); color: var(--ink);">
              </div>
              <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--muted-ink);">Clinical Bio</label>
                <textarea name="bio" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border text-sm" style="background: var(--card); border-color: var(--border); color: var(--ink);"><?php echo esc_textarea( (string) ( $cf['bio'] ?? '' ) ); ?></textarea>
              </div>
              <div class="sm:col-span-2">
                <button type="submit" id="partner-profile-btn" class="info-button">Save Partner Profile</button>
              </div>
            </form>
            <script>
            (function(){
              var f = document.getElementById('form-partner-profile'), al = document.getElementById('partner-profile-alert'), btn = document.getElementById('partner-profile-btn');
              if (!f) return;
              f.addEventListener('submit', async function(e){
                e.preventDefault(); al.classList.add('hidden'); btn.disabled = true;
                var fd = new FormData(f); fd.append('action', 'ikan_portal_save_profile');
                try {
                  var r = await fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', { method: 'POST', body: fd });
                  var d = await r.json();
                  al.className = 'mb-4 p-3 rounded-xl text-xs font-medium ' + (d && d.success ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-red-50 border border-red-200 text-red-800');
                  al.textContent = (d && d.data && d.data.message) ? d.data.message : 'Saved.';
                } catch (err) {
                  al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800'; al.textContent = 'Network error.';
                }
                btn.disabled = false;
              });
            })();
            </script>
          </div>
        </div>
      </div>
    </div>
  </main>
  <script>document.addEventListener('DOMContentLoaded',function(){if(window.lucide&&lucide.createIcons){lucide.createIcons();}});</script>
  <?php get_footer();
  return;
endif;

// ── Split-Screen Partner Auth Layout (.org-login) ──────────────────────────
$assets   = ikan_get_vite_assets();
$vite_css = $assets['css'] ?? '';
$hero_img = 'https://images.unsplash.com/photo-1759951609703-f03171e6f66e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjYWxtJTIwc3Vuc2V0JTIwbGFrZSUyMG5hdHVyZSUyMG1pbmRmdWxuZXNzJTIwcGVhY2VmdWx8ZW58MXx8fHwxNzczNjY4MjU5fDA&ixlib=rb-4.1.0&q=80&w=1080';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap">
  <?php if ( $vite_css ) : ?>
    <link rel="stylesheet" crossorigin href="<?php echo esc_url( $vite_css ); ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/css/tailwind.css' ) ); ?>">
  <link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() ); ?>">
  <style>
    .ikan2-theme {
      --canvas: #f8f9fa;
      --foreground: #151515;
      --background: #ffffff;
      --muted-foreground: #717182;
      --border: rgba(0, 0, 0, 0.08);
      --font-display: 'Sora', system-ui, sans-serif;
      --font-sans: 'Manrope', 'Inter', system-ui, sans-serif;
      --brand-teal-ink: #0d9488;
    }
    body.ikan2-theme { margin: 0; padding: 0; background: var(--background); color: var(--foreground); font-family: var(--font-sans); }
    .ikan2-theme .org-login { display: grid; grid-template-columns: 1fr; min-height: 100svh; }
    @media (min-width: 900px) { .ikan2-theme .org-login { grid-template-columns: 45% 1fr; } }
    .ikan2-theme .org-login__art { display: none; position: relative; overflow: hidden; background: #151515; }
    @media (min-width: 900px) { .ikan2-theme .org-login__art { display: block; } }
    .ikan2-theme .org-login__art img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .ikan2-theme .org-login__scrim { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(21,21,21,0.45) 0%, rgba(21,21,21,0.72) 60%, rgba(21,21,21,0.90) 100%); }
    .ikan2-theme .org-login__words { position: absolute; inset: auto 0 0 0; padding: 48px 40px; color: #ffffff; }
    .ikan2-theme .org-login__words h2 { margin: 0 0 12px; max-width: 400px; font-family: var(--font-display); font-size: 30px; line-height: 1.18; font-weight: 600; color: #ffffff; }
    .ikan2-theme .org-login__words p { margin: 0; max-width: 380px; font-size: 15px; line-height: 1.55; opacity: 0.82; color: #ffffff; }
    .ikan2-theme .org-login__form { display: flex; flex-direction: column; gap: 24px; padding: 32px 24px 48px; background: var(--background); }
    @media (min-width: 900px) { .ikan2-theme .org-login__form { padding: 40px 48px; } }
    .ikan2-theme .org-brand { display: inline-flex; align-items: center; gap: 10px; font-family: var(--font-display); font-size: 18px; font-weight: 700; text-decoration: none; color: var(--foreground); }
    .ikan2-theme .org-brand img { width: 32px; height: 32px; border-radius: 8px; }
    .ikan2-theme .org-login__card { width: 100%; max-width: 400px; margin: auto; }
    .ikan2-theme .org-page__title { font-family: var(--font-display); font-size: 26px; line-height: 34px; font-weight: 700; letter-spacing: -0.02em; margin: 0; color: var(--foreground); }
    .ikan2-theme .org-page__lede { font-size: 14px; line-height: 22px; color: var(--muted-foreground); margin: 8px 0 22px; }
    .ikan2-theme .org-field { display: block; margin-bottom: 14px; }
    .ikan2-theme .org-field span { display: block; font-size: 12px; font-weight: 600; color: var(--foreground); margin-bottom: 6px; }
    .ikan2-theme .org-field input { width: 100%; height: 42px; padding: 0 14px; border: 1px solid rgba(0,0,0,0.14); border-radius: 12px; background: #f8f9fa; color: var(--foreground); font-size: 14px; font-family: var(--font-sans); box-sizing: border-box; }
    .ikan2-theme .org-field input:focus { outline: none; border-color: var(--foreground); background: #ffffff; }
    .ikan2-theme .org-button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 44px; padding: 0 20px; border: 0; border-radius: 9999px; background: var(--foreground); color: #ffffff; font-family: var(--font-sans); font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity 0.15s ease; }
    .ikan2-theme .org-button:hover { opacity: 0.9; }
    .ikan2-theme .org-login__help { margin: 22px 0 0; font-size: 13px; line-height: 20px; color: var(--muted-foreground); }
    .ikan2-theme .org-login__help a { color: var(--brand-teal-ink); font-weight: 600; }
  </style>
  <?php wp_head(); ?>
</head>
<body class="ikan2-theme">

<main id="main-content" class="ikan2-theme org-login" role="main" aria-label="Partner Authentication">
  <aside class="org-login__art" aria-hidden="true">
    <img src="<?php echo esc_url( $hero_img ); ?>" alt="Calm sunset lake">
    <div class="org-login__scrim"></div>
    <div class="org-login__words">
      <?php if ( $is_signup_mode ) : ?>
        <h2>Care and autonomy in practice. Built with clinicians.</h2>
        <p>90% direct clinician payout, ₹0 listing fees, zero session surveillance, and preference-aligned client matching.</p>
      <?php else : ?>
        <h2>Care and autonomy in practice. Built with clinicians.</h2>
        <p>Access your consultation schedule, client intake context, and daily settlement statements.</p>
      <?php endif; ?>
    </div>
  </aside>

  <div class="org-login__form">
    <a class="org-brand" href="<?php echo esc_url( home_url( '/partner/' ) ); ?>">
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ); ?>" alt="iKAN Health logo" width="32" height="32">
      <span>iKAN</span>
    </a>

    <div class="org-login__card">
      <?php if ( $is_signup_mode ) : ?>
        <div id="partner-pane-signup">
          <h1 class="org-page__title">Create partner account</h1>
          <p class="org-page__lede">Set up your account to begin your 11-step clinician onboarding profile.</p>

          <div id="partner-signup-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium" role="alert"></div>

          <form id="form-partner-signup" novalidate>
            <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
            <label class="org-field">
              <span>Full name *</span>
              <input type="text" id="partner-reg-name" name="full_name" required placeholder="Dr. Priya Sharma">
            </label>
            <label class="org-field">
              <span>Email address *</span>
              <input type="email" id="partner-reg-email" name="email" required placeholder="doctor@practice.com">
            </label>
            <label class="org-field">
              <span>Phone number</span>
              <input type="tel" id="partner-reg-phone" name="phone" placeholder="+91 98765 43210">
            </label>
            <label class="org-field">
              <span>Password * (min 8 chars)</span>
              <input type="password" id="partner-reg-pass" name="password" required minlength="8" placeholder="••••••••••••">
            </label>
            <button type="submit" id="partner-reg-btn" class="org-button" style="margin-top: 6px;">Create Account &amp; Continue Onboarding &rarr;</button>
          </form>

          <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'partner' ); ?>

          <p class="org-login__help">
            Questions about onboarding? Write to <a href="mailto:partner@ikanhealth.in">partner@ikanhealth.in</a>.
          </p>
        </div>

        <script>
        (function() {
          var f = document.getElementById('form-partner-signup');
          var al = document.getElementById('partner-signup-alert');
          var btn = document.getElementById('partner-reg-btn');
          if (!f) return;
          f.addEventListener('submit', async function(e) {
            e.preventDefault();
            al.classList.add('hidden');
            var fd = new FormData(f);
            fd.append('action', 'ikan_partner_register');
            btn.disabled = true; btn.textContent = 'Creating account...';
            try {
              var res = await fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', { method: 'POST', body: fd });
              var data = await res.json();
              if (data && data.success) {
                al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-900';
                al.textContent = data.data.message || 'Account created!';
                window.location.href = (data.data && data.data.redirect) ? data.data.redirect : '/partner/onboarding/';
              } else {
                al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
                al.textContent = (data && data.data && data.data.message) ? data.data.message : 'Unable to create account.';
                btn.disabled = false; btn.textContent = 'Create Account & Continue Onboarding →';
              }
            } catch (err) {
              al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
              al.textContent = 'Network error. Please try again.';
              btn.disabled = false; btn.textContent = 'Create Account & Continue Onboarding →';
            }
          });
        })();
        </script>

      <?php elseif ( ! empty( $_GET['forgot'] ) || ! empty( $_GET['reset_token'] ) ) : ?>
        <?php $portal_role = 'partner'; $login_url = home_url( '/partner/login/' ); include get_template_directory() . '/includes/portal-forgot-password.php'; ?>
      <?php else : ?>
        <div id="partner-pane-signin">
          <h1 class="org-page__title">Provider sign in</h1>
          <p class="org-page__lede">Enter your registered clinician credentials.</p>

          <?php if ( ! empty( $login_error ) ) : ?>
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs mb-4">
              <?php echo wp_kses_post( $login_error ); ?>
            </div>
          <?php endif; ?>

          <form method="post" action="<?php echo esc_url( home_url( '/partner/login/' ) ); ?>">
            <?php wp_nonce_field( 'partner_login_action', 'partner_login_nonce' ); ?>
            <label class="org-field">
              <span>Registered email</span>
              <input type="email" id="partner-email" name="email" required placeholder="doctor@practice.com">
            </label>
            <label class="org-field">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                <span style="margin-bottom:0;">Password</span>
                <a href="<?php echo esc_url( home_url( '/partner/login/?forgot=1' ) ); ?>" style="font-size:11px; color:var(--brand-teal-ink); text-decoration:none; font-weight:600;">Forgot password?</a>
              </div>
              <input type="password" id="partner-password" name="password" required placeholder="••••••••••••">
            </label>
            <label style="display:flex; align-items:center; gap:8px; font-size:12px; color:var(--muted-foreground); margin-bottom:16px; cursor:pointer;">
              <input type="checkbox" id="remember-me" name="remember" value="1">
              <span>Keep me signed in on this device</span>
            </label>
            <button type="submit" class="org-button">Sign in</button>
          </form>

          <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'partner' ); ?>

          <p class="org-login__help">
            Need help accessing your provider account? Write to <a href="mailto:partner@ikanhealth.in">partner@ikanhealth.in</a>.
          </p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php wp_footer(); ?>
</body>
</html>
