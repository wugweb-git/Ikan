<?php
/**
 * Template Name: Partner Account Portal
 * Template Post Type: page
 * Description: Dedicated Sign In and Account Management for iKAN Mental Health Clinicians & Therapists
 */

$assets = ikan_get_vite_assets();
$vite_js = $assets['js'] ?? '/assets/index-5S_-3E9M.js';
$vite_css = $assets['css'] ?? '/assets/index-ioCBHsFn.css';

$is_logged_in = is_user_logged_in();
$current_user = $is_logged_in ? wp_get_current_user() : null;
$req_uri_path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$force_auth_view = in_array( $req_uri_path, [ 'partner/join', 'partner/login', 'partner/signup', 'partner/register' ], true ) || ! empty( $_GET['auth'] );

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
      'user_login'    => sanitize_text_field( $_POST['email'] ?? '' ),
      'user_password' => $_POST['password'] ?? '',
      'remember'      => ! empty( $_POST['remember'] ),
    ];
    $signon = wp_signon( $creds, is_ssl() );
    if ( is_wp_error( $signon ) ) {
      $login_error = $signon->get_error_message();
    } else {
      wp_safe_redirect( home_url( '/partner/@' . $signon->user_nicename ) );
      exit;
    }
  } else {
    $login_error = 'Security check failed. Please refresh and try again.';
  }
}

get_header(); ?>

<main id="main-content" tabindex="-1" class="flex-1 w-full relative outline-none p-0" role="main" aria-label="Partner Account Portal">
  <div class="ikan2-theme info-page site-page-below-nav" style="min-height: calc(100vh - 112px); display: flex; align-items: center; padding: 48px 16px; background: var(--canvas); color: var(--foreground);">
    
    <div class="site-container" style="width: 100%; max-width: 980px; margin: 0 auto;">
      
      <?php if ( $is_logged_in && ! $force_auth_view ) : ?>
        <!-- ── Logged In Clinician Account Dashboard ── -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200/90 shadow-lg">
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pb-6 border-b border-gray-100 gap-4">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-2xl bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-xl" style="font-family: var(--font-display);">
                <?php echo esc_html( strtoupper( substr( $current_user->display_name ?: 'Clinician', 0, 1 ) ) ); ?>
              </div>
              <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-semibold mb-1">
                  <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                  Verified Provider
                </div>
                <h1 class="text-2xl font-bold text-gray-900" style="font-family: var(--font-display);">
                  Welcome, <?php echo esc_html( $current_user->display_name ?: $current_user->user_email ); ?>
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">
                  Provider ID: #<?php echo esc_html( $current_user->ID ); ?> &bull; <?php echo esc_html( $current_user->user_email ); ?>
                </p>
              </div>
            </div>

            <a href="<?php echo esc_url( wp_logout_url( home_url( '/partner/account/' ) ) ); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 bg-gray-50 hover:bg-gray-100 border border-gray-200 transition-colors">
              <i data-lucide="log-out" class="w-4 h-4"></i>
              <span>Sign out</span>
            </a>
          </div>

          <!-- Quick Navigation Actions -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 my-8">
            <a href="<?php echo esc_url( admin_url() ); ?>" class="p-5 rounded-2xl bg-gray-50 hover:bg-teal-50/50 border border-gray-200/80 hover:border-teal-300 transition-all group">
              <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center mb-3 group-hover:bg-teal-700 group-hover:text-white transition-colors">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
              </div>
              <h3 class="text-sm font-bold text-gray-900 group-hover:text-teal-900">Clinical Dashboard</h3>
              <p class="text-xs text-gray-500 mt-1">Manage consultation slots, view patient intake summaries, and clinical tools.</p>
            </a>

            <div class="p-5 rounded-2xl bg-gray-50 border border-gray-200/80">
              <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center mb-3">
                <i data-lucide="wallet" class="w-5 h-5"></i>
              </div>
              <h3 class="text-sm font-bold text-gray-900">Daily Settlements</h3>
              <p class="text-xs text-gray-500 mt-1">90% direct payouts reconciled to your registered bank account post session.</p>
            </div>

            <a href="<?php echo esc_url( home_url( '/partner/' ) ); ?>" class="p-5 rounded-2xl bg-gray-50 hover:bg-teal-50/50 border border-gray-200/80 hover:border-teal-300 transition-all group">
              <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center mb-3 group-hover:bg-purple-700 group-hover:text-white transition-colors">
                <i data-lucide="file-text" class="w-5 h-5"></i>
              </div>
              <h3 class="text-sm font-bold text-gray-900 group-hover:text-purple-900">Network Guidelines</h3>
              <p class="text-xs text-gray-500 mt-1">Review the Anti-Interference Charter and matching protocol handbook.</p>
            </a>
          </div>

          <!-- Practice Status Callout -->
          <?php if ( $partner_crm_status ) : ?>
            <div class="p-4 rounded-2xl bg-teal-50/70 border border-teal-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
              <div class="flex items-center gap-2 text-teal-900">
                <i data-lucide="check-circle" class="w-4 h-4 text-teal-700 shrink-0"></i>
                <span>
                  Application <strong><?php echo esc_html( $partner_crm_app_id ?: '#' . $current_user->ID ); ?></strong>
                  <?php if ( $partner_crm_category ) : ?>(<?php echo esc_html( ucwords( str_replace( '-', ' ', $partner_crm_category ) ) ); ?>)<?php endif; ?>
                  <?php if ( $partner_crm_city ) : ?> &bull; <?php echo esc_html( $partner_crm_city ); ?><?php endif; ?>
                  &mdash; Status: <strong class="uppercase"><?php echo esc_html( str_replace( '_', ' ', $partner_crm_status ) ); ?></strong>.
                  Updates are sent to <strong><?php echo esc_html( $current_user->user_email ); ?></strong>.
                </span>
              </div>
              <a href="mailto:partner@ikanhealth.in" class="text-teal-800 hover:text-teal-950 font-semibold underline shrink-0 sm:ml-4">Support</a>
            </div>
          <?php else : ?>
            <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
              <div class="flex items-center gap-2 text-amber-950">
                <i data-lucide="clipboard-list" class="w-4 h-4 text-amber-700 shrink-0"></i>
                <span>No partner application found for <strong><?php echo esc_html( $current_user->user_email ); ?></strong> yet.</span>
              </div>
              <a href="<?php echo esc_url( home_url( '/join/partner/basic-information' ) ); ?>" class="text-amber-900 hover:text-amber-950 font-semibold underline shrink-0 sm:ml-4">Complete Partner Profile &rarr;</a>
            </div>
          <?php endif; ?>

        </div>

      <?php else : ?>
        <!-- ── Provider Sign In Form ── -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          
          <!-- Left Column: Trust & Portal Context -->
          <div class="order-2 lg:order-1 lg:col-span-6 space-y-6">
            <p class="info-eyebrow" style="margin:0;">Provider Network Portal</p>

            <h1 class="info-title" style="margin:0;">
              Sign in to your<br>
              <span style="color: var(--brand-teal-ink); font-style: italic;">Practitioner Account</span>
            </h1>

            <p class="info-subtitle" style="margin:0;">
              Access your consultation appointments, pre-screened client intake context, daily payout statements, and practice schedule.
            </p>

            <div class="space-y-3 pt-2 text-xs text-gray-600">
              <div class="flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-teal-600 shrink-0"></i>
                <span>Strict clinical confidentiality &bull; Zero session recording</span>
              </div>
              <div class="flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-teal-600 shrink-0"></i>
                <span>Direct daily settlement reports &bull; Fortnightly statements</span>
              </div>
              <div class="flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-teal-600 shrink-0"></i>
                <span>Autonomous scheduling &bull; 100% agency over client care</span>
              </div>
            </div>

            <!-- New Partner Card -->
            <div class="p-5 rounded-2xl bg-white border border-gray-200/90 shadow-2xs mt-6">
              <h3 class="text-sm font-bold text-gray-900">Not yet an iKAN Provider?</h3>
              <p class="text-xs text-gray-600 mt-1 mb-3">Join verified therapists and psychologists across India. 90/10 split, zero listing fees.</p>
              <a href="<?php echo esc_url( home_url( '/join/partner/basic-information' ) ); ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-800 hover:text-teal-950 underline">
                <span>Apply to join the network &rarr;</span>
              </a>
            </div>
          </div>

          <!-- Right Column: Sign In Card -->
          <div class="order-1 lg:order-2 lg:col-span-6">
            <div class="rounded-3xl p-6 sm:p-8 md:p-10 max-w-md mx-auto" style="background: var(--card); border: 1px solid var(--border); box-shadow: 0 20px 45px rgba(21,21,21,0.06);">
              
              <div class="flex rounded-xl p-1 mb-5" role="tablist" style="background: var(--secondary);">
                <button type="button" id="partner-tab-signin" role="tab" aria-selected="true" onclick="switchPartnerTab('signin')" class="flex-1 py-2 px-3 rounded-lg text-xs font-semibold bg-white text-gray-900 shadow-xs transition-all">Sign In</button>
                <button type="button" id="partner-tab-signup" role="tab" aria-selected="false" onclick="switchPartnerTab('signup')" class="flex-1 py-2 px-3 rounded-lg text-xs font-semibold text-gray-500 hover:text-gray-900 transition-all">Create Account</button>
              </div>

              <div id="partner-pane-signin">
              <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-900" style="font-family: var(--font-display);">Provider Sign In</h2>
                <p class="text-xs text-gray-500 mt-1">Enter your registered clinician credentials</p>
              </div>

              <?php if ( ! empty( $login_error ) ) : ?>
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs mb-5 flex items-start gap-2">
                  <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5"></i>
                  <div><?php echo wp_kses_post( $login_error ); ?></div>
                </div>
              <?php endif; ?>

              <form method="post" action="<?php echo esc_url( home_url( '/partner/account/' ) ); ?>" class="space-y-4">
                <?php wp_nonce_field( 'partner_login_action', 'partner_login_nonce' ); ?>

                <div>
                  <label for="partner-email" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">Registered Email</label>
                  <input 
                    type="email" 
                    id="partner-email" 
                    name="email" 
                    required 
                    placeholder="doctor@practice.com" 
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-gray-900 focus:bg-white focus:outline-none transition-colors"
                  />
                </div>

                <div>
                  <div class="flex items-center justify-between mb-1.5">
                    <label for="partner-password" class="block text-xs font-bold uppercase tracking-wider text-gray-700">Password</label>
                    <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="text-[11px] text-teal-800 hover:underline">Forgot password?</a>
                  </div>
                  <input 
                    type="password" 
                    id="partner-password" 
                    name="password" 
                    required 
                    placeholder="••••••••••••" 
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-gray-900 focus:bg-white focus:outline-none transition-colors"
                  />
                </div>

                <div class="flex items-center gap-2 pt-1">
                  <input type="checkbox" id="remember-me" name="remember" value="1" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                  <label for="remember-me" class="text-xs text-gray-600">Keep me signed in on this device</label>
                </div>

                <button type="submit" class="info-button w-full justify-center mt-2">
                  <span>Sign In</span>
                  <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
              </form>

              <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'partner' ); ?>
              </div>

              <div id="partner-pane-signup" class="hidden">
                <div class="mb-5">
                  <h2 class="text-xl font-bold text-gray-900" style="font-family: var(--font-display);">Create Partner Account</h2>
                  <p class="text-xs text-gray-500 mt-1">Create your login first, then complete your 11-step clinician profile</p>
                </div>
                <div id="partner-signup-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium" role="alert"></div>
                <form id="form-partner-signup" class="space-y-3.5" novalidate>
                  <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
                  <div>
                    <label for="partner-reg-name" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Full Name *</label>
                    <input type="text" id="partner-reg-name" name="full_name" required placeholder="Dr. Priya Sharma" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-gray-900 focus:bg-white focus:outline-none">
                  </div>
                  <div>
                    <label for="partner-reg-email" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Email Address *</label>
                    <input type="email" id="partner-reg-email" name="email" required placeholder="doctor@practice.com" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-gray-900 focus:bg-white focus:outline-none">
                  </div>
                  <div>
                    <label for="partner-reg-phone" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" id="partner-reg-phone" name="phone" placeholder="+91 98765 43210" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-gray-900 focus:bg-white focus:outline-none">
                  </div>
                  <div>
                    <label for="partner-reg-pass" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Password * (min 8 chars)</label>
                    <input type="password" id="partner-reg-pass" name="password" required minlength="8" placeholder="••••••••••••" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-gray-900 focus:bg-white focus:outline-none">
                  </div>
                  <button type="submit" id="partner-reg-btn" class="info-button w-full justify-center">
                    <span>Create Account &amp; Continue Profile &rarr;</span>
                  </button>
                </form>
                <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'partner' ); ?>
              </div>

              <script>
              function switchPartnerTab(tab) {
                var sIn = document.getElementById('partner-pane-signin');
                var sUp = document.getElementById('partner-pane-signup');
                var bIn = document.getElementById('partner-tab-signin');
                var bUp = document.getElementById('partner-tab-signup');
                if (tab === 'signup') {
                  sIn.classList.add('hidden'); sUp.classList.remove('hidden');
                  bUp.setAttribute('aria-selected', 'true'); bIn.setAttribute('aria-selected', 'false');
                  bUp.className = 'flex-1 py-2 px-3 rounded-lg text-xs font-semibold bg-white text-gray-900 shadow-xs transition-all';
                  bIn.className = 'flex-1 py-2 px-3 rounded-lg text-xs font-semibold text-gray-500 hover:text-gray-900 transition-all';
                } else {
                  sUp.classList.add('hidden'); sIn.classList.remove('hidden');
                  bIn.setAttribute('aria-selected', 'true'); bUp.setAttribute('aria-selected', 'false');
                  bIn.className = 'flex-1 py-2 px-3 rounded-lg text-xs font-semibold bg-white text-gray-900 shadow-xs transition-all';
                  bUp.className = 'flex-1 py-2 px-3 rounded-lg text-xs font-semibold text-gray-500 hover:text-gray-900 transition-all';
                }
              }
              if (window.location.pathname.indexOf('/join') !== -1 || window.location.pathname.indexOf('/signup') !== -1 || window.location.search.indexOf('tab=signup') !== -1) {
                switchPartnerTab('signup');
              }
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
                      window.location.href = (data.data && data.data.redirect) ? data.data.redirect : '/join/partner/basic-information';
                    } else {
                      al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
                      al.textContent = (data && data.data && data.data.message) ? data.data.message : 'Unable to create account.';
                      btn.disabled = false; btn.textContent = 'Create Account & Continue Profile →';
                    }
                  } catch (err) {
                    al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
                    al.textContent = 'Network error. Please try again.';
                    btn.disabled = false; btn.textContent = 'Create Account & Continue Profile →';
                  }
                });
              })();
              </script>

              <div class="border-t border-gray-100 mt-6 pt-5 text-center">
                <p class="text-xs text-gray-500">
                  Need help accessing your provider account?<br>
                  Contact <a href="mailto:partner@ikanhealth.in" class="text-teal-800 font-semibold hover:underline">partner@ikanhealth.in</a>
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
