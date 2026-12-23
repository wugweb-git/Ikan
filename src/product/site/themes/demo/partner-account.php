<?php
/**
 * Template Name: Partner Account Portal
 * Template Post Type: page
 * Description: Dedicated Sign In, Sign Up, and Account Management for iKAN Mental Health Clinicians & Therapists
 */

$is_logged_in = is_user_logged_in();
$current_user = $is_logged_in ? wp_get_current_user() : null;
$req_uri_path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$is_signup_mode = in_array( $req_uri_path, [ 'partner/signup', 'partner/register' ], true );
$force_auth_view = in_array( $req_uri_path, [ 'partner/login', 'partner/signup', 'partner/register' ], true ) || ! empty( $_GET['auth'] );

$partner_crm_status = '';
$partner_crm_category = '';
$partner_crm_app_id = '';
$partner_crm_city = '';
if ( $is_logged_in && $current_user && function_exists( 'FluentCrmApi' ) ) {
  try {
    $crm_contact = FluentCrmApi( 'contacts' )->getContact( $current_user->user_email );
    if ( $crm_contact ) {
      $cf = (array) $crm_contact->custom_fields();
      $partner_crm_status   = (string) ( $cf['partner_status'] ?? '' );
      $partner_crm_category = (string) ( $cf['partner_category'] ?? '' );
      $partner_crm_app_id   = (string) ( $cf['partner_application_id'] ?? '' );
      $partner_crm_city     = (string) ( $cf['partner_city'] ?? '' );
    }
  } catch ( Throwable $e ) {}
}

// Handle login POST if submitted directly
$login_error = '';
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['partner_login_nonce'] ) ) {
  if ( wp_verify_nonce( $_POST['partner_login_nonce'], 'partner_login_action' ) ) {
    $creds = [
      'user_login'    => sanitize_text_field( wp_unslash( $_POST['email'] ?? '' ) ),
      'user_password' => $_POST['password'] ?? '',
      'remember'      => ! empty( $_POST['remember'] ),
    ];
    $signon = wp_signon( $creds, is_ssl() );
    if ( is_wp_error( $signon ) ) {
      $login_error = $signon->get_error_message();
    } else {
      $phone = (string) get_user_meta( $signon->ID, 'phone', true );
      if ( function_exists( 'ikan_insert_fluentform_submission' ) ) {
        ikan_insert_fluentform_submission( 5, [
          'full_name'   => $signon->display_name ?: $signon->user_login,
          'email'       => $signon->user_email,
          'phone'       => $phone,
          'focus_areas' => 'Partner Sign In',
        ], home_url( '/partner/login/' ) );
      }
      if ( function_exists( 'ikan_record_lead_in_fluentcrm' ) ) {
        ikan_record_lead_in_fluentcrm( [
          'email'         => $signon->user_email,
          'name'          => $signon->display_name ?: $signon->user_login,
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

      $has_app = false;
      if ( function_exists( 'FluentCrmApi' ) ) {
        try {
          $c = FluentCrmApi( 'contacts' )->getContact( $signon->user_email );
          $has_app = $c && ! empty( $c->custom_fields()['partner_status'] );
        } catch ( Throwable $e ) {}
      }
      $partner_handle = sanitize_title( (string) get_user_meta( $signon->ID, 'ikan_partner_handle', true ) ?: ( current( explode( '@', $signon->user_email ) ) ?: $signon->user_nicename ) );
      wp_safe_redirect( $has_app ? home_url( '/partner/@' . $partner_handle . '/dashboard' ) : home_url( '/partner/onboarding/' ) );
      exit;
    }
  } else {
    $login_error = 'Security check failed. Please refresh and try again.';
  }
}

get_header(); ?>

<style>
  .ikan-partner-auth {
    min-height: calc(100vh - 112px);
    display: flex;
    align-items: center;
    padding: 48px 16px;
    background: var(--canvas);
    color: var(--ink);
    font-family: var(--font-sans);
  }
  .ikan-partner-auth__card {
    background: var(--surface, #ffffff);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 32px;
    box-shadow: 0 20px 45px rgba(21, 21, 21, 0.06);
    max-width: 440px;
    margin: 0 auto;
  }
  @media (min-width: 640px) {
    .ikan-partner-auth__card { padding: 40px; }
  }
  .ikan-partner-auth__input {
    width: 100%;
    padding: 11px 14px;
    border-radius: 12px;
    border: 1px solid var(--border);
    background: var(--card, #f7f9f7);
    color: var(--ink);
    font-size: 14px;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }
  .ikan-partner-auth__input:focus {
    outline: none;
    border-color: var(--ink);
    background: #ffffff;
  }
  .ikan-partner-auth__label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--muted-ink);
    margin-bottom: 6px;
  }
  .ikan-partner-auth__pill {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: var(--muted-ink);
  }
</style>

<main id="main-content" tabindex="-1" class="flex-1 w-full relative outline-none p-0" role="main" aria-label="Partner Account Portal">
  <div class="ikan2-theme ikan2-type accent-calm info-page site-page-below-nav ikan-partner-auth">

    <div class="site-container" style="width: 100%; max-width: 980px; margin: 0 auto;">

      <?php if ( $is_logged_in && ! $force_auth_view ) : ?>
        <!-- ── Logged In Clinician Account Dashboard ── -->
        <div class="rounded-3xl p-6 sm:p-10" style="background: var(--surface, #ffffff); border: 1px solid var(--border); box-shadow: 0 20px 45px rgba(21, 21, 21, 0.06);">
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pb-6 gap-4" style="border-bottom: 1px solid var(--border);">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-2xl flex items-center justify-center font-bold text-xl" style="background: rgba(101, 184, 176, 0.18); color: var(--brand-teal-ink); font-family: var(--font-display);">
                <?php echo esc_html( strtoupper( substr( $current_user->display_name ?: 'Clinician', 0, 1 ) ) ); ?>
              </div>
              <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold mb-1" style="background: rgba(101, 184, 176, 0.15); color: var(--brand-teal-ink); border: 1px solid rgba(101, 184, 176, 0.35);">
                  <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                  Verified Provider
                </div>
                <h1 class="text-2xl font-bold" style="font-family: var(--font-display); color: var(--ink);">
                  Welcome, <?php echo esc_html( $current_user->display_name ?: $current_user->user_email ); ?>
                </h1>
                <p class="text-xs mt-0.5" style="color: var(--muted-ink);">
                  Provider ID: #<?php echo esc_html( $current_user->ID ); ?> &bull; <?php echo esc_html( $current_user->user_email ); ?>
                </p>
              </div>
            </div>

            <a href="<?php echo esc_url( wp_logout_url( home_url( '/partner/login/' ) ) ); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold no-underline" style="background: var(--card); color: var(--ink); border: 1px solid var(--border);">
              <i data-lucide="log-out" class="w-4 h-4"></i>
              <span>Sign out</span>
            </a>
          </div>

          <!-- Quick Navigation Actions -->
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

          <!-- Practice Status Callout -->
          <?php if ( $partner_crm_status ) : ?>
            <div class="p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs" style="background: rgba(101, 184, 176, 0.12); border: 1px solid rgba(101, 184, 176, 0.35); color: var(--brand-teal-ink);">
              <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
                <span>
                  Application <strong><?php echo esc_html( $partner_crm_app_id ?: '#' . $current_user->ID ); ?></strong>
                  <?php if ( $partner_crm_category ) : ?>(<?php echo esc_html( ucwords( str_replace( '-', ' ', $partner_crm_category ) ) ); ?>)<?php endif; ?>
                  <?php if ( $partner_crm_city ) : ?> &bull; <?php echo esc_html( $partner_crm_city ); ?><?php endif; ?>
                  &mdash; Status: <strong class="uppercase"><?php echo esc_html( str_replace( '_', ' ', $partner_crm_status ) ); ?></strong>.
                  Updates are sent to <strong><?php echo esc_html( $current_user->user_email ); ?></strong>.
                </span>
              </div>
              <a href="mailto:partner@ikanhealth.in" class="font-semibold underline shrink-0 sm:ml-4" style="color: var(--brand-teal-ink);">Support</a>
            </div>
          <?php else : ?>
            <div class="p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs" style="background: #fffbeb; border: 1px solid #fde68a; color: #78350f;">
              <div class="flex items-center gap-2">
                <i data-lucide="clipboard-list" class="w-4 h-4 shrink-0"></i>
                <span>No partner application found for <strong><?php echo esc_html( $current_user->user_email ); ?></strong> yet.</span>
              </div>
              <a href="<?php echo esc_url( home_url( '/partner/onboarding/' ) ); ?>" class="font-semibold underline shrink-0 sm:ml-4" style="color: #78350f;">Complete Partner Profile &rarr;</a>
            </div>
          <?php endif; ?>

        </div>

      <?php elseif ( $is_signup_mode ) : ?>
        <!-- ── Partner Sign Up ONLY (No Sign In UI or Links) ── -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

          <div class="order-2 lg:order-1 lg:col-span-6 space-y-6">
            <p class="info-eyebrow" style="margin:0;">Partner with iKAN</p>

            <h1 class="info-title" style="margin:0;">
              Create your<br>
              <span style="color: var(--brand-teal-ink); font-style: italic;">Practitioner Account</span>
            </h1>

            <p class="info-subtitle" style="margin:0;">
              Create your partner account first, then complete your 11-step clinician onboarding profile for RCI/NMC verification and directory activation.
            </p>

            <div class="space-y-3 pt-2">
              <div class="ikan-partner-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>90% direct clinician payout &bull; ₹0 listing or onboarding fees</span>
              </div>
              <div class="ikan-partner-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Zero clinical interference &bull; Zero session surveillance</span>
              </div>
              <div class="ikan-partner-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Gale-Shapley preference matching to aligned clients</span>
              </div>
            </div>
          </div>

          <div class="order-1 lg:order-2 lg:col-span-6">
            <div class="ikan-partner-auth__card">
              <div id="partner-pane-signup">
                <div class="mb-5">
                  <h2 class="text-xl font-bold" style="font-family: var(--font-display); color: var(--ink);">Create Partner Account</h2>
                  <p class="text-xs mt-1" style="color: var(--muted-ink);">Set up your account to begin your 11-step clinician application</p>
                </div>

                <div id="partner-signup-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium" role="alert"></div>

                <form id="form-partner-signup" class="space-y-3.5" novalidate>
                  <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
                  <div>
                    <label for="partner-reg-name" class="ikan-partner-auth__label">Full Name *</label>
                    <input type="text" id="partner-reg-name" name="full_name" required placeholder="Dr. Priya Sharma" class="ikan-partner-auth__input">
                  </div>
                  <div>
                    <label for="partner-reg-email" class="ikan-partner-auth__label">Email Address *</label>
                    <input type="email" id="partner-reg-email" name="email" required placeholder="doctor@practice.com" class="ikan-partner-auth__input">
                  </div>
                  <div>
                    <label for="partner-reg-phone" class="ikan-partner-auth__label">Phone Number</label>
                    <input type="tel" id="partner-reg-phone" name="phone" placeholder="+91 98765 43210" class="ikan-partner-auth__input">
                  </div>
                  <div>
                    <label for="partner-reg-pass" class="ikan-partner-auth__label">Password * (min 8 chars)</label>
                    <input type="password" id="partner-reg-pass" name="password" required minlength="8" placeholder="••••••••••••" class="ikan-partner-auth__input">
                  </div>
                  <button type="submit" id="partner-reg-btn" class="info-button w-full justify-center" style="margin-top: 8px;">
                    <span>Create Account &amp; Continue Onboarding &rarr;</span>
                  </button>
                </form>

                <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'partner' ); ?>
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

              <div class="mt-6 pt-5 text-center" style="border-top: 1px solid var(--border);">
                <p class="text-xs" style="color: var(--muted-ink);">
                  Questions about onboarding?<br>
                  Contact <a href="mailto:partner@ikanhealth.in" class="font-semibold hover:underline" style="color: var(--brand-teal-ink);">partner@ikanhealth.in</a>
                </p>
              </div>
            </div>
          </div>

        </div>

      <?php else : ?>
        <!-- ── Partner Sign In ONLY (No Sign Up UI or Links) ── -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

          <div class="order-2 lg:order-1 lg:col-span-6 space-y-6">
            <p class="info-eyebrow" style="margin:0;">Provider Network Portal</p>

            <h1 class="info-title" style="margin:0;">
              Sign in to your<br>
              <span style="color: var(--brand-teal-ink); font-style: italic;">Practitioner Account</span>
            </h1>

            <p class="info-subtitle" style="margin:0;">
              Access your consultation appointments, pre-screened client intake context, daily payout statements, and practice schedule.
            </p>

            <div class="space-y-3 pt-2">
              <div class="ikan-partner-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Strict clinical confidentiality &bull; Zero session recording</span>
              </div>
              <div class="ikan-partner-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Direct daily settlement reports &bull; Fortnightly statements</span>
              </div>
              <div class="ikan-partner-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Autonomous scheduling &bull; 100% agency over client care</span>
              </div>
            </div>
          </div>

          <div class="order-1 lg:order-2 lg:col-span-6">
            <div class="ikan-partner-auth__card">
              <div id="partner-pane-signin">
                <div class="mb-5">
                  <h2 class="text-xl font-bold" style="font-family: var(--font-display); color: var(--ink);">Provider Sign In</h2>
                  <p class="text-xs mt-1" style="color: var(--muted-ink);">Enter your registered clinician credentials</p>
                </div>

                <?php if ( ! empty( $login_error ) ) : ?>
                  <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs mb-5 flex items-start gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                    <div><?php echo wp_kses_post( $login_error ); ?></div>
                  </div>
                <?php endif; ?>

                <form method="post" action="<?php echo esc_url( home_url( '/partner/login/' ) ); ?>" class="space-y-4">
                  <?php wp_nonce_field( 'partner_login_action', 'partner_login_nonce' ); ?>

                  <div>
                    <label for="partner-email" class="ikan-partner-auth__label">Registered Email</label>
                    <input type="email" id="partner-email" name="email" required placeholder="doctor@practice.com" class="ikan-partner-auth__input" />
                  </div>

                  <div>
                    <div class="flex items-center justify-between mb-1.5">
                      <label for="partner-password" class="ikan-partner-auth__label" style="margin-bottom:0;">Password</label>
                      <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="text-[11px] hover:underline" style="color: var(--brand-teal-ink);">Forgot password?</a>
                    </div>
                    <input type="password" id="partner-password" name="password" required placeholder="••••••••••••" class="ikan-partner-auth__input" />
                  </div>

                  <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="remember-me" name="remember" value="1" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <label for="remember-me" class="text-xs" style="color: var(--muted-ink);">Keep me signed in on this device</label>
                  </div>

                  <button type="submit" class="info-button w-full justify-center" style="margin-top: 8px;">
                    <span>Sign In</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                  </button>
                </form>

                <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'partner' ); ?>
              </div>

              <div class="mt-6 pt-5 text-center" style="border-top: 1px solid var(--border);">
                <p class="text-xs" style="color: var(--muted-ink);">
                  Need help accessing your provider account?<br>
                  Contact <a href="mailto:partner@ikanhealth.in" class="font-semibold hover:underline" style="color: var(--brand-teal-ink);">partner@ikanhealth.in</a>
                </p>
              </div>
            </div>
          </div>

        </div>
      <?php endif; ?>

    </div>

  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  if (window.lucide && lucide.createIcons) {
    lucide.createIcons();
  }
});
</script>

<?php get_footer(); ?>
