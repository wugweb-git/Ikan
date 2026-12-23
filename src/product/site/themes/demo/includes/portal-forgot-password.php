<?php
/**
 * Shared FluentCRM Portal Forgot Password & Reset Password Card Partial.
 *
 * Expected variables in scope:
 *   $portal_role  ('partner' | 'org' | 'member')
 *   $login_url    (e.g. home_url('/partner/login/'))
 */
$reset_token = sanitize_text_field( wp_unslash( $_GET['reset_token'] ?? '' ) );
$is_reset    = '' !== $reset_token;
?>
<div id="portal-forgot-pane">
  <h1 class="org-page__title"><?php echo $is_reset ? 'Set a new password' : 'Reset your password'; ?></h1>
  <p class="org-page__lede">
    <?php echo $is_reset ? 'Choose a new password (minimum 8 characters) for your iKAN account.' : 'Enter your registered email address and we will send you a 1-hour reset link.'; ?>
  </p>

  <div id="portal-forgot-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium" role="alert"></div>

  <?php if ( $is_reset ) : ?>
    <form id="form-portal-reset" novalidate>
      <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
      <input type="hidden" name="reset_token" value="<?php echo esc_attr( $reset_token ); ?>">
      <label class="org-field">
        <span>New password * (min 8 chars)</span>
        <input type="password" name="password" required minlength="8" placeholder="••••••••••••">
      </label>
      <button type="submit" id="portal-forgot-btn" class="org-button">Update Password</button>
    </form>
  <?php else : ?>
    <form id="form-portal-forgot" novalidate>
      <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
      <input type="hidden" name="role" value="<?php echo esc_attr( $portal_role ); ?>">
      <label class="org-field">
        <span>Registered email *</span>
        <input type="email" name="email" required placeholder="admin@wugweb.com">
      </label>
      <button type="submit" id="portal-forgot-btn" class="org-button">Send Reset Link</button>
    </form>
  <?php endif; ?>

  <p class="org-login__help">
    <a href="<?php echo esc_url( $login_url ); ?>">&larr; Back to sign in</a>
  </p>
</div>

<script>
(function() {
  var f = document.getElementById('form-portal-reset') || document.getElementById('form-portal-forgot');
  var al = document.getElementById('portal-forgot-alert');
  var btn = document.getElementById('portal-forgot-btn');
  if (!f) return;
  var action = f.id === 'form-portal-reset' ? 'ikan_portal_reset_password' : 'ikan_portal_forgot_password';
  f.addEventListener('submit', async function(e) {
    e.preventDefault();
    al.classList.add('hidden');
    var fd = new FormData(f);
    fd.append('action', action);
    btn.disabled = true;
    try {
      var res = await fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', { method: 'POST', body: fd });
      var data = await res.json();
      if (data && data.success) {
        al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-900';
        al.textContent = data.data.message || 'Done!';
        if (data.data && data.data.redirect) {
          setTimeout(function(){ window.location.href = data.data.redirect; }, 1000);
        }
      } else {
        al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
        al.textContent = (data && data.data && data.data.message) ? data.data.message : 'Unable to process request.';
        btn.disabled = false;
      }
    } catch (err) {
      al.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
      al.textContent = 'Network error. Please try again.';
      btn.disabled = false;
    }
  });
})();
</script>
