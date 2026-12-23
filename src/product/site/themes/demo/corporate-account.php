<?php
/**
 * Template Name: Corporate Account Portal
 * Template Post Type: page
 * Description: Dedicated Sign In and Sign Up for iKAN Workplace & Organisation Accounts (ikan2 .org-login split layout)
 */

$req_uri_path   = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$is_signup_mode = in_array( $req_uri_path, [ 'corporate/signup', 'corporate/register' ], true );

$login_error = '';
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['corporate_login_nonce'] ) ) {
  if ( wp_verify_nonce( $_POST['corporate_login_nonce'], 'corporate_login_action' ) ) {
    $email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $password = $_POST['password'] ?? '';
    $remember = ! empty( $_POST['remember'] );
    $contact  = function_exists( 'ikan_verify_portal_password' ) ? ikan_verify_portal_password( $email, $password ) : null;
    if ( ! $contact ) {
      $login_error = 'Invalid work email or password. Please try again.';
    } else {
      $cf        = (array) $contact->custom_fields();
      $company   = (string) ( $cf['org_company'] ?? '' );
      $team_size = (string) ( $cf['org_team_size'] ?? '' );
      $full_name = trim( $contact->full_name ?: ( $contact->first_name . ' ' . $contact->last_name ) ) ?: $email;
      $org_form_id = ( function_exists( 'wpFluent' ) && wpFluent()->table( 'fluentform_forms' )->where( 'id', 6 )->first() ) ? 6 : 1;
      if ( function_exists( 'ikan_insert_fluentform_submission' ) ) {
        ikan_insert_fluentform_submission( $org_form_id, [
          'full_name'    => $full_name,
          'email'        => $email,
          'company_name' => $company,
          'team_size'    => $team_size,
          'message'      => 'Corporate Portal Sign In',
        ], home_url( '/corporate/login/' ) );
      }
      if ( function_exists( 'ikan_record_lead_in_fluentcrm' ) ) {
        ikan_record_lead_in_fluentcrm( [
          'email'         => $email,
          'name'          => $full_name,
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
      ikan_set_portal_session( $email, 'org', $company_slug, $remember );
      wp_safe_redirect( home_url( '/corporate/@' . $company_slug . '/dashboard' ) );
      exit;
    }
  } else {
    $login_error = 'Security check failed. Please refresh and try again.';
  }
}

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
    .ikan2-theme .org-field input, .ikan2-theme .org-field select { width: 100%; height: 42px; padding: 0 14px; border: 1px solid rgba(0,0,0,0.14); border-radius: 12px; background: #f8f9fa; color: var(--foreground); font-size: 14px; font-family: var(--font-sans); box-sizing: border-box; }
    .ikan2-theme .org-field input:focus, .ikan2-theme .org-field select:focus { outline: none; border-color: var(--foreground); background: #ffffff; }
    .ikan2-theme .org-button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 44px; padding: 0 20px; border: 0; border-radius: 9999px; background: var(--foreground); color: #ffffff; font-family: var(--font-sans); font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity 0.15s ease; }
    .ikan2-theme .org-button:hover { opacity: 0.9; }
    .ikan2-theme .org-login__help { margin: 22px 0 0; font-size: 13px; line-height: 20px; color: var(--muted-foreground); }
    .ikan2-theme .org-login__help a { color: var(--brand-teal-ink); font-weight: 600; }
  </style>
  <?php wp_head(); ?>
</head>
<body class="ikan2-theme">

<main id="main-content" class="ikan2-theme org-login" role="main" aria-label="Corporate Authentication">
  <aside class="org-login__art" aria-hidden="true">
    <img src="<?php echo esc_url( $hero_img ); ?>" alt="Calm sunset lake">
    <div class="org-login__scrim"></div>
    <div class="org-login__words">
      <?php if ( $is_signup_mode ) : ?>
        <h2>Wellbeing your people can use, and you can measure.</h2>
        <p>Launch your workplace wellbeing pilot with anonymous cohort analytics (k &ge; 5) and zero employee surveillance.</p>
      <?php else : ?>
        <h2>Wellbeing your people can use, and you can measure.</h2>
        <p>Aggregate insight into how your organisation is doing — never a window into any one person.</p>
      <?php endif; ?>
    </div>
  </aside>

  <div class="org-login__form">
    <a class="org-brand" href="<?php echo esc_url( home_url( '/corporate/' ) ); ?>">
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ); ?>" alt="iKAN Health logo" width="32" height="32">
      <span>iKAN</span>
    </a>

    <div class="org-login__card">
      <?php if ( $is_signup_mode ) : ?>
        <div id="corporate-pane-signup">
          <h1 class="org-page__title">Create corporate account</h1>
          <p class="org-page__lede">Set up your organisation account to open your workplace wellbeing dashboard.</p>

          <div id="corp-signup-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium" role="alert"></div>

          <form id="form-corp-signup" novalidate>
            <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
            <label class="org-field">
              <span>Full name *</span>
              <input type="text" id="corp-reg-name" name="full_name" required placeholder="Priya Sharma">
            </label>
            <label class="org-field">
              <span>Work email *</span>
              <input type="email" id="corp-reg-email" name="email" required placeholder="priya@company.com">
            </label>
            <label class="org-field">
              <span>Organisation name *</span>
              <input type="text" id="corp-reg-company" name="company" required placeholder="Wugweb">
            </label>
            <label class="org-field">
              <span>Team size</span>
              <select id="corp-reg-team" name="team_size">
                <option value="1-50">1–50</option>
                <option value="51-200" selected>51–200</option>
                <option value="201-500">201–500</option>
                <option value="500+">500+</option>
              </select>
            </label>
            <label class="org-field">
              <span>Password * (min 8 chars)</span>
              <input type="password" id="corp-reg-pass" name="password" required minlength="8" placeholder="••••••••••••">
            </label>
            <button type="submit" id="corp-reg-btn" class="org-button" style="margin-top: 6px;">Create Account &amp; Open Dashboard &rarr;</button>
          </form>

          <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'org' ); ?>

          <p class="org-login__help">
            Questions about workplace rollout? Write to <a href="mailto:hello@ikanhealth.in">hello@ikanhealth.in</a>.
          </p>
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
                btn.disabled = false; btn.textContent = 'Create Account & Open Dashboard →';
              }
            } catch (err) {
              al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
              al.textContent = 'Network error. Please try again.';
              btn.disabled = false; btn.textContent = 'Create Account & Open Dashboard →';
            }
          });
        })();
        </script>

      <?php elseif ( ! empty( $_GET['forgot'] ) || ! empty( $_GET['reset_token'] ) ) : ?>
        <?php $portal_role = 'org'; $login_url = home_url( '/corporate/login/' ); include get_template_directory() . '/includes/portal-forgot-password.php'; ?>
      <?php else : ?>
        <div id="corporate-pane-signin">
          <h1 class="org-page__title">Organisation sign in</h1>
          <p class="org-page__lede">For administrators of an organisation that uses iKAN.</p>

          <?php if ( ! empty( $login_error ) ) : ?>
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs mb-4">
              <?php echo wp_kses_post( $login_error ); ?>
            </div>
          <?php endif; ?>

          <form method="post" action="<?php echo esc_url( home_url( '/corporate/login/' ) ); ?>">
            <?php wp_nonce_field( 'corporate_login_action', 'corporate_login_nonce' ); ?>
            <label class="org-field">
              <span>Work email</span>
              <input type="email" id="corp-email" name="email" required placeholder="admin@wugweb.com">
            </label>
            <label class="org-field">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                <span style="margin-bottom:0;">Password</span>
                <a href="<?php echo esc_url( home_url( '/corporate/login/?forgot=1' ) ); ?>" style="font-size:11px; color:var(--brand-teal-ink); text-decoration:none; font-weight:600;">Forgot password?</a>
              </div>
              <input type="password" id="corp-password" name="password" required placeholder="••••••••••••">
            </label>
            <label style="display:flex; align-items:center; gap:8px; font-size:12px; color:var(--muted-foreground); margin-bottom:16px; cursor:pointer;">
              <input type="checkbox" id="corp-remember-me" name="remember" value="1">
              <span>Keep me signed in on this device</span>
            </label>
            <button type="submit" class="org-button">Sign in</button>
          </form>

          <?php if ( function_exists( 'ikan_render_social_auth_buttons' ) ) ikan_render_social_auth_buttons( 'org' ); ?>

          <p class="org-login__help">
            No access yet? Ask whoever set up iKAN at your organisation, or write to <a href="mailto:hello@ikanhealth.in">hello@ikanhealth.in</a>.
          </p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php wp_footer(); ?>
</body>
</html>
