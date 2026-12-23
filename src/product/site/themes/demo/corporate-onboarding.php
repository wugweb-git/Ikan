<?php
/**
 * Template Name: Corporate Onboarding
 * Template Post Type: page
 * Description: Corporate Onboarding Form (/corporate/onboarding/) — maps to Fluent Forms Form 6, FluentCRM Company (fc_companies), and Corporate User (org_user)
 */

$session = function_exists( 'ikan_get_portal_session' ) ? ikan_get_portal_session( 'org' ) : null;
if ( ! $session || empty( $session['contact'] ) ) {
  wp_safe_redirect( home_url( '/corporate/login/' ) );
  exit;
}

$contact       = $session['contact'];
$cf            = (array) $contact->custom_fields();
$prefill_name  = trim( $contact->full_name ?: ( $contact->first_name . ' ' . $contact->last_name ) );
$prefill_email = (string) $contact->email;
$prefill_co    = trim( (string) ( $cf['org_company'] ?? '' ) );
$prefill_size  = trim( (string) ( $cf['org_team_size'] ?? '51-200' ) );
$prefill_role  = trim( (string) ( $cf['org_role'] ?? '' ) );
$prefill_dom   = trim( (string) ( $cf['org_allowed_domains'] ?? '' ) );
$company_model = ( $prefill_co && class_exists( '\FluentCrm\App\Models\Company' ) )
  ? \FluentCrm\App\Models\Company::where( 'name', $prefill_co )->first()
  : null;

get_header(); ?>

<main id="main-content" tabindex="-1" class="flex-1 w-full relative outline-none p-0" role="main" aria-label="Corporate Onboarding">
  <div class="ikan2-theme ikan2-type accent-calm site-page-below-nav" style="min-height: calc(100vh - 112px); padding: 48px 16px; background: var(--canvas); color: var(--foreground);">
    <div class="site-container" style="max-width: 720px; margin: 0 auto;">

      <div class="mb-6">
        <p class="info-eyebrow" style="margin:0 0 6px;">iKAN for Workplaces &bull; Step 2 of 2</p>
        <h1 class="info-title" style="margin:0 0 8px;">Complete Company Onboarding</h1>
        <p class="info-subtitle" style="margin:0;">
          Confirm your organisation details to provision your FluentCRM Company record and launch your anonymous wellbeing dashboard (k &ge; 5).
        </p>
      </div>

      <div class="rounded-3xl p-6 sm:p-9" style="background: #ffffff; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 20px 45px rgba(21,21,21,0.05);">
        <div id="corp-onboard-alert" class="hidden mb-5 p-3.5 rounded-xl text-xs font-medium" role="alert"></div>

        <form id="form-corp-onboarding" class="space-y-4" novalidate>
          <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="co-full-name" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Primary Contact Name *</label>
              <input type="text" id="co-full-name" name="full_name" required value="<?php echo esc_attr( $prefill_name ); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
            </div>
            <div>
              <label for="co-email" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Work Email *</label>
              <input type="email" id="co-email" name="email" required readonly value="<?php echo esc_attr( $prefill_email ); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-sm text-gray-600">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="co-company" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Organisation Name *</label>
              <input type="text" id="co-company" name="org_company" required value="<?php echo esc_attr( $prefill_co ); ?>" placeholder="Wugweb" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
            </div>
            <div>
              <label for="co-team-size" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Team Size *</label>
              <select id="co-team-size" name="org_team_size" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
                <?php foreach ( [ '1-50', '51-200', '201-500', '500+' ] as $sz ) : ?>
                  <option value="<?php echo esc_attr( $sz ); ?>" <?php selected( $prefill_size, $sz ); ?>><?php echo esc_html( $sz ); ?> employees</option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="co-role" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Your Role *</label>
              <input type="text" id="co-role" name="org_role" required value="<?php echo esc_attr( $prefill_role ); ?>" placeholder="Founder / People Lead / HR" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
            </div>
            <div>
              <label for="co-industry" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Industry *</label>
              <input type="text" id="co-industry" name="org_industry" required value="<?php echo esc_attr( (string) ( $company_model ? $company_model->industry : '' ) ); ?>" placeholder="Technology / Healthcare / Finance" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="co-city" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Headquarters City *</label>
              <input type="text" id="co-city" name="org_city" required value="<?php echo esc_attr( (string) ( $company_model ? $company_model->city : '' ) ); ?>" placeholder="Bengaluru" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
            </div>
            <div>
              <label for="co-website" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Company Website</label>
              <input type="url" id="co-website" name="org_website" value="<?php echo esc_attr( (string) ( $company_model ? $company_model->website : '' ) ); ?>" placeholder="https://wugweb.com" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
            </div>
          </div>

          <div>
            <label for="co-domains" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Allowed Work Email Domains</label>
            <input type="text" id="co-domains" name="org_allowed_domains" value="<?php echo esc_attr( $prefill_dom ); ?>" placeholder="wugweb.com, wugweb.in" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none">
          </div>

          <div>
            <label for="co-goals" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Wellbeing Rollout Goals</label>
            <textarea id="co-goals" name="wellbeing_goals" rows="3" placeholder="e.g. Reduce burnout exposure in engineering, launch Equip programs..." class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-gray-900 focus:outline-none"></textarea>
          </div>

          <div class="pt-2">
            <button type="submit" id="corp-onboard-btn" class="info-button w-full justify-center">
              <span>Complete Onboarding &amp; Open Dashboard &rarr;</span>
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</main>

<script>
(function() {
  var f = document.getElementById('form-corp-onboarding');
  var al = document.getElementById('corp-onboard-alert');
  var btn = document.getElementById('corp-onboard-btn');
  if (!f) return;
  f.addEventListener('submit', async function(e) {
    e.preventDefault();
    al.classList.add('hidden');
    var fd = new FormData(f);
    fd.append('action', 'ikan_corporate_onboarding');
    btn.disabled = true;
    try {
      var res = await fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', { method: 'POST', body: fd });
      var data = await res.json();
      if (data && data.success) {
        al.className = 'mb-5 p-3.5 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-900';
        al.textContent = data.data.message || 'Onboarding complete!';
        window.location.href = (data.data && data.data.redirect) ? data.data.redirect : '/corporate/';
      } else {
        al.className = 'mb-5 p-3.5 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
        al.textContent = (data && data.data && data.data.message) ? data.data.message : 'Unable to save onboarding.';
        btn.disabled = false;
      }
    } catch (err) {
      al.className = 'mb-5 p-3.5 rounded-xl text-xs font-medium bg-red-50 border border-red-200 text-red-800';
      al.textContent = 'Network error. Please try again.';
      btn.disabled = false;
    }
  });
})();
</script>

<?php get_footer(); ?>
