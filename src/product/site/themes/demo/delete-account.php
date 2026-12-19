<?php
/**
 * Template Name: Delete Account
 * Template Post Type: page
 * Description: Google Play User Data - Account Deletion compliant page for iKAN by Wugweb
 *
 * @package iKAN_Health
 */

get_header(); ?>

<main id="main-content" tabindex="-1" class="ikan2-theme info-page site-page-below-nav bg-canvas text-foreground min-h-[75vh] font-sans" role="main" aria-label="Delete your iKAN account">
  <section class="info-band py-14 md:py-20">
    <div class="info-band__inner max-w-3xl mx-auto px-5 sm:px-8">

      <p class="info-eyebrow text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
        Account &amp; Privacy · iKAN by Wugweb
      </p>
      <h1 class="info-title font-display text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 mb-4">
        <?php echo esc_html( have_posts() ? get_the_title() : 'Delete your iKAN account' ); ?>
      </h1>
      <?php
      $wp_page_content = '';
      if ( have_posts() ) {
        while ( have_posts() ) {
          the_post();
          $wp_page_content = trim( get_the_content() );
        }
      }
      if ( ! empty( $wp_page_content ) ) :
      ?>
        <div class="prose-ikan info-prose mt-6">
          <?php echo wp_kses_post( apply_filters( 'the_content', $wp_page_content ) ); ?>
        </div>
      <?php else : ?>
      <p class="info-subtitle text-base sm:text-lg leading-relaxed text-gray-600 mb-8">
        This page explains how to permanently delete your <strong>iKAN</strong> account (published by <strong>Wugweb</strong>, package <code>com.ikan.wugweb</code>) and all associated personal and health data. Account deletion is permanent and cannot be undone.
      </p>

      <!-- How to delete your account -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-900 mb-4">
          Steps to delete your account
        </h2>

        <div class="space-y-5 text-sm sm:text-base text-gray-700 leading-relaxed">
          <div>
            <h3 class="font-semibold text-gray-900 mb-1">Option 1: Inside the iKAN app or web portal (Immediate)</h3>
            <ol class="list-decimal pl-5 space-y-1.5">
              <li>Open the <strong>iKAN</strong> Android app or visit <a href="https://app.ikanhealth.in/delete-account" class="text-emerald-700 underline font-medium">app.ikanhealth.in/delete-account</a>.</li>
              <li>Sign in to your account (or open <strong>Settings → Account</strong> in the app).</li>
              <li>Select <strong>Delete my account</strong>, type <strong>DELETE</strong> to confirm, and tap <strong>Delete my account permanently</strong>.</li>
            </ol>
          </div>

          <div class="pt-4 border-t border-gray-100">
            <h3 class="font-semibold text-gray-900 mb-1">Option 2: Request deletion via email (If you cannot sign in)</h3>
            <p>
              If you have uninstalled the app or can no longer sign in, send an email from the address registered to your account to
              <a href="mailto:hello@ikanhealth.in?subject=Delete%20my%20iKAN%20account" class="text-emerald-700 underline font-medium">hello@ikanhealth.in</a>
              or
              <a href="mailto:privacy@ikanhealth.in?subject=Delete%20my%20iKAN%20account" class="text-emerald-700 underline font-medium">privacy@ikanhealth.in</a>
              with the subject line <strong>“Delete my iKAN account”</strong>. We will verify ownership and permanently delete your account within <strong>30 days</strong>.
            </p>
          </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
          <a href="https://app.ikanhealth.in/delete-account" class="inline-flex items-center justify-center rounded-full bg-[#151515] hover:bg-black text-white font-semibold text-sm px-6 py-3 transition-colors no-underline">
            Delete account online
          </a>
          <a href="mailto:hello@ikanhealth.in?subject=Delete%20my%20iKAN%20account" class="inline-flex items-center justify-center rounded-full border border-gray-300 hover:bg-gray-50 text-gray-900 font-semibold text-sm px-6 py-3 transition-colors no-underline">
            Request via email
          </a>
        </div>
      </div>

      <!-- Data deleted vs retained -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-900 mb-4">
          What data is deleted &amp; retention period
        </h2>
        <ul class="space-y-2.5 text-sm sm:text-base text-gray-700 mb-6">
          <li>• <strong>Mood journal:</strong> Every daily check-in, note, and tag is permanently deleted.</li>
          <li>• <strong>Clinical assessments:</strong> All assessment answers, scores, and severity history (PHQ-9, GAD-7, PSS-10, BAT-23, etc.) are permanently deleted.</li>
          <li>• <strong>Equip programme progress:</strong> Completed days, reflections, thought logs, and habits are permanently deleted.</li>
          <li>• <strong>Health Connect data:</strong> Any synced steps and sleep metrics read from Android Health Connect are permanently deleted.</li>
          <li>• <strong>Profile &amp; account credentials:</strong> Your name, email address, phone number, consultation bookings, reminder settings, and device notification tokens are permanently deleted.</li>
        </ul>

        <div class="rounded-xl bg-gray-50 border border-gray-200/80 p-4 text-sm text-gray-600 leading-relaxed">
          <strong>Retention:</strong> Self-serve deletions in the app or web portal take effect <strong>immediately</strong>. Email deletion requests are completed within <strong>30 days</strong>. Only strictly anonymised records required for legal, regulatory, or clinical safety compliance may be retained; these records are not linked to your identity and cannot be traced back to you.
        </div>
      </div>

      <!-- Related links -->
      <div class="flex flex-wrap items-center gap-6 text-sm text-gray-600 mt-8">
        <a href="<?php echo esc_url( home_url( '/delete-data/' ) ); ?>" class="text-emerald-700 underline font-medium">
          Delete specific user data without deleting your account →
        </a>
        <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="text-gray-700 underline">
          Privacy Policy
        </a>
      </div>
      <?php endif; ?>

    </div>
  </section>
</main>

<?php get_footer(); ?>
