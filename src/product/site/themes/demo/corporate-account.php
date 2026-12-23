<?php
/**
 * Template Name: Corporate Account Portal
 * Template Post Type: page
 * Description: Dedicated Sign In and Sign Up for iKAN Workplace & Organisation Accounts
 */

$req_uri_path   = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$is_signup_mode = in_array( $req_uri_path, [ 'corporate/signup', 'corporate/register' ], true );

$login_error = '';
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['corporate_login_nonce'] ) ) {
  if ( wp_verify_nonce( $_POST['corporate_login_nonce'], 'corporate_login_action' ) ) {
    $creds = [
      'user_login'    => sanitize_text_field( wp_unslash( $_POST['email'] ?? '' ) ),
      'user_password' => $_POST['password'] ?? '',
      'remember'      => ! empty( $_POST['remember'] ),
    ];
    $signon = wp_signon( $creds, is_ssl() );
    if ( is_wp_error( $signon ) ) {
      $login_error = $signon->get_error_message();
    } else {
      $company   = (string) get_user_meta( $signon->ID, 'org_company', true );
      $team_size = (string) get_user_meta( $signon->ID, 'org_team_size', true );
      $org_form_id = ( function_exists( 'wpFluent' ) && wpFluent()->table( 'fluentform_forms' )->where( 'id', 6 )->first() ) ? 6 : 1;
      if ( function_exists( 'ikan_insert_fluentform_submission' ) ) {
        ikan_insert_fluentform_submission( $org_form_id, [
          'full_name'    => $signon->display_name ?: $signon->user_login,
          'email'        => $signon->user_email,
          'company_name' => $company,
          'team_size'    => $team_size,
          'message'      => 'Corporate Portal Sign In',
        ], home_url( '/corporate/login/' ) );
      }
      if ( function_exists( 'ikan_record_lead_in_fluentcrm' ) ) {
        ikan_record_lead_in_fluentcrm( [
          'email'         => $signon->user_email,
          'name'          => $signon->display_name ?: $signon->user_login,
          'user_type'     => 'org_user',
          'list_slug'     => 'org-leads',
          'list_title'    => 'Workplace & Org Leads',
          'tag_slug'      => 'org-signin',
          'tag_title'     => 'Org Signed In',
          'custom_values' => [
            'org_company'   => $company,
            'org_team_size' => $team_size,
            'auth_provider' => 'email',
            'last_seen_at'  => current_time( 'mysql' ),
          ],
        ] );
      }
      $company_slug = strtolower( trim( preg_replace( '/[^a-zA-Z0-9._-]+/', '-', $company ?: 'wugweb' ), '-' ) ) ?: 'wugweb';
      wp_safe_redirect( home_url( '/corporate/@' . $company_slug . '/dashboard' ) );
      exit;
    }
  } else {
    $login_error = 'Security check failed. Please refresh and try again.';
  }
}

get_header(); ?>

<style>
  .ikan-corp-auth {
    min-height: calc(100vh - 112px);
    display: flex;
    align-items: center;
    padding: 48px 16px;
    background: var(--canvas);
    color: var(--ink);
    font-family: var(--font-sans);
  }
  .ikan-corp-auth__card {
    background: var(--surface, #ffffff);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 32px;
    box-shadow: 0 20px 45px rgba(21, 21, 21, 0.06);
    max-width: 440px;
    margin: 0 auto;
  }
  @media (min-width: 640px) {
    .ikan-corp-auth__card { padding: 40px; }
  }
  .ikan-corp-auth__input {
    width: 100%;
    padding: 11px 14px;
    border-radius: 12px;
    border: 1px solid var(--border);
    background: var(--card, #f7f9f7);
    color: var(--ink);
    font-size: 14px;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }
  .ikan-corp-auth__input:focus {
    outline: none;
    border-color: var(--ink);
    background: #ffffff;
  }
  .ikan-corp-auth__label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--muted-ink);
    margin-bottom: 6px;
  }
  .ikan-corp-auth__pill {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: var(--muted-ink);
  }
</style>

<main id="main-content" tabindex="-1" class="flex-1 w-full relative outline-none p-0" role="main" aria-label="Corporate Account Portal">
  <div class="ikan2-theme ikan2-type accent-calm info-page site-page-below-nav ikan-corp-auth">

    <div class="site-container" style="width: 100%; max-width: 980px; margin: 0 auto;">

      <?php if ( $is_signup_mode ) : ?>
        <!-- ── Corporate Sign Up ONLY (No Sign In UI or Links) ── -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

          <div class="order-2 lg:order-1 lg:col-span-6 space-y-6">
            <p class="info-eyebrow" style="margin:0;">iKAN for Workplaces</p>

            <h1 class="info-title" style="margin:0;">
              Create your<br>
              <span style="color: var(--brand-teal-ink); font-style: italic;">Corporate Account</span>
            </h1>

            <p class="info-subtitle" style="margin:0;">
              Set up your organisation account to launch your employee wellbeing pilot and access anonymous cohort analytics.
            </p>

            <div class="space-y-3 pt-2">
              <div class="ikan-corp-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>75%+ voluntary employee adoption &bull; Zero surveillance</span>
              </div>
              <div class="ikan-corp-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Strict anonymity threshold (k &ge; 5) on all cohort insights</span>
              </div>
              <div class="ikan-corp-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Clinical-grade neurobehavioral programs &amp; therapy access</span>
              </div>
            </div>
          </div>

          <div class="order-1 lg:order-2 lg:col-span-6">
            <div class="ikan-corp-auth__card">
              <div id="corporate-pane-signup">
                <div class="mb-5">
                  <h2 class="text-xl font-bold" style="font-family: var(--font-display); color: var(--ink);">Create Corporate Account</h2>
                  <p class="text-xs mt-1" style="color: var(--muted-ink);">Provision your workplace portal in under a minute</p>
                </div>

                <div id="corp-signup-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium" role="alert"></div>

                <form id="form-corp-signup" class="space-y-3.5" novalidate>
                  <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
                  <div>
                    <label for="corp-reg-name" class="ikan-corp-auth__label">Full Name *</label>
                    <input type="text" id="corp-reg-name" name="full_name" required placeholder="Priya Sharma" class="ikan-corp-auth__input">
                  </div>
                  <div>
                    <label for="corp-reg-email" class="ikan-corp-auth__label">Work Email *</label>
                    <input type="email" id="corp-reg-email" name="email" required placeholder="priya@company.com" class="ikan-corp-auth__input">
                  </div>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label for="corp-reg-company" class="ikan-corp-auth__label">Organisation Name *</label>
                      <input type="text" id="corp-reg-company" name="company" required placeholder="Acme Pvt Ltd" class="ikan-corp-auth__input">
                    </div>
                    <div>
                      <label for="corp-reg-team" class="ikan-corp-auth__label">Team Size</label>
                      <select id="corp-reg-team" name="team_size" class="ikan-corp-auth__input">
                        <option value="1-50">1–50</option>
                        <option value="51-200" selected>51–200</option>
                        <option value="201-500">201–500</option>
                        <option value="500+">500+</option>
                      </select>
                    </div>
                  </div>
                  <div>
                    <label for="corp-reg-pass" class="ikan-corp-auth__label">Password * (min 8 chars)</label>
                    <input type="password" id="corp-reg-pass" name="password" required minlength="8" placeholder="••••••••••••" class="ikan-corp-auth__input">
                  </div>
                  <button type="submit" id="corp-reg-btn" class="info-button w-full justify-center" style="margin-top: 8px;">
                    <span>Create Account &amp; Open Portal &rarr;</span>
                  </button>
                </form>

                <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'org' ); ?>
              </div>

              <script>
              (function() {
                var f = document.getElementById('form-corp-signup');
                var al = document.getElementById('corp-signup-alert');
                var btn = document.getElementById('corp-reg-btn');
                if (!f) return;
                f.addEventListener('submit', async function(e) {
                  e.preventDefault();
                  al.classList.add('hidden');
                  var fd = new FormData(f);
                  fd.append('action', 'ikan_org_register');
                  btn.disabled = true; btn.textContent = 'Creating account...';
                  try {
                    var res = await fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', { method: 'POST', body: fd });
                    var data = await res.json();
                    if (data && data.success) {
                      al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-900';
                      al.textContent = data.data.message || 'Account created!';
                      window.location.href = (data.data && data.data.redirect) ? data.data.redirect : '/corporate/';
                    } else {
                      al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
                      al.textContent = (data && data.data && data.data.message) ? data.data.message : 'Unable to create account.';
                      btn.disabled = false; btn.textContent = 'Create Account & Open Portal →';
                    }
                  } catch (err) {
                    al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
                    al.textContent = 'Network error. Please try again.';
                    btn.disabled = false; btn.textContent = 'Create Account & Open Portal →';
                  }
                });
              })();
              </script>

              <div class="mt-6 pt-5 text-center" style="border-top: 1px solid var(--border);">
                <p class="text-xs" style="color: var(--muted-ink);">
                  Questions about workplace rollout?<br>
                  Contact <a href="mailto:hello@ikanhealth.in" class="font-semibold hover:underline" style="color: var(--brand-teal-ink);">hello@ikanhealth.in</a>
                </p>
              </div>
            </div>
          </div>

        </div>

      <?php else : ?>
        <!-- ── Corporate Sign In ONLY (No Sign Up UI or Links) ── -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

          <div class="order-2 lg:order-1 lg:col-span-6 space-y-6">
            <p class="info-eyebrow" style="margin:0;">Organisation Portal</p>

            <h1 class="info-title" style="margin:0;">
              Sign in to your<br>
              <span style="color: var(--brand-teal-ink); font-style: italic;">Corporate Portal</span>
            </h1>

            <p class="info-subtitle" style="margin:0;">
              Access aggregated workforce wellbeing insights, adoption metrics, program engagement, and team invite controls.
            </p>

            <div class="space-y-3 pt-2">
              <div class="ikan-corp-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Privacy-first cohort analytics &bull; Strict k &ge; 5 anonymity</span>
              </div>
              <div class="ikan-corp-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Real-time burnout exposure &amp; Equip program adoption</span>
              </div>
              <div class="ikan-corp-auth__pill">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: var(--brand-teal-ink);"></i>
                <span>Zero individual employee data ever exposed to HR</span>
              </div>
            </div>
          </div>

          <div class="order-1 lg:order-2 lg:col-span-6">
            <div class="ikan-corp-auth__card">
              <div id="corporate-pane-signin">
                <div class="mb-5">
                  <h2 class="text-xl font-bold" style="font-family: var(--font-display); color: var(--ink);">Corporate Sign In</h2>
                  <p class="text-xs mt-1" style="color: var(--muted-ink);">Enter your registered organisation credentials</p>
                </div>

                <?php if ( ! empty( $login_error ) ) : ?>
                  <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs mb-5 flex items-start gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                    <div><?php echo wp_kses_post( $login_error ); ?></div>
                  </div>
                <?php endif; ?>

                <form method="post" action="<?php echo esc_url( home_url( '/corporate/login/' ) ); ?>" class="space-y-4">
                  <?php wp_nonce_field( 'corporate_login_action', 'corporate_login_nonce' ); ?>

                  <div>
                    <label for="corp-email" class="ikan-corp-auth__label">Work Email</label>
                    <input type="email" id="corp-email" name="email" required placeholder="priya@company.com" class="ikan-corp-auth__input" />
                  </div>

                  <div>
                    <div class="flex items-center justify-between mb-1.5">
                      <label for="corp-password" class="ikan-corp-auth__label" style="margin-bottom:0;">Password</label>
                      <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="text-[11px] hover:underline" style="color: var(--brand-teal-ink);">Forgot password?</a>
                    </div>
                    <input type="password" id="corp-password" name="password" required placeholder="••••••••••••" class="ikan-corp-auth__input" />
                  </div>

                  <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="corp-remember-me" name="remember" value="1" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <label for="corp-remember-me" class="text-xs" style="color: var(--muted-ink);">Keep me signed in on this device</label>
                  </div>

                  <button type="submit" class="info-button w-full justify-center" style="margin-top: 8px;">
                    <span>Sign In to Portal</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                  </button>
                </form>

                <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'org' ); ?>
              </div>

              <div class="mt-6 pt-5 text-center" style="border-top: 1px solid var(--border);">
                <p class="text-xs" style="color: var(--muted-ink);">
                  Need help accessing your organisation portal?<br>
                  Contact <a href="mailto:hello@ikanhealth.in" class="font-semibold hover:underline" style="color: var(--brand-teal-ink);">hello@ikanhealth.in</a>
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
