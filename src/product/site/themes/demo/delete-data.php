<?php
/**
 * Template Name: Delete User Data
 * Template Post Type: page
 * Description: Google Play User Data - Selective Data Deletion (without account deletion) page for iKAN by Wugweb
 *
 * @package iKAN_Health
 */

get_header(); ?>

<main id="main-content" tabindex="-1" class="ikan2-theme info-page site-page-below-nav bg-canvas text-foreground min-h-[75vh] font-sans" role="main" aria-label="Delete your iKAN user data">
  <section class="info-band py-14 md:py-20">
    <div class="info-band__inner max-w-3xl mx-auto px-5 sm:px-8">

      <p class="info-eyebrow text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
        Data Controls · iKAN by Wugweb
      </p>
      <h1 class="info-title font-display text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 mb-4">
        <?php echo esc_html( have_posts() ? get_the_title() : 'Delete your iKAN user data & content' ); ?>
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
        You can request deletion of some or all of your personal data and user-generated content in <strong>iKAN</strong> (published by <strong>Wugweb</strong>, package <code>com.ikan.wugweb</code>) <strong>without deleting your account</strong>.
      </p>

      <!-- How to delete specific data -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-900 mb-4">
          How to delete specific data without closing your account
        </h2>

        <div class="space-y-5 text-sm sm:text-base text-gray-700 leading-relaxed">
          <div>
            <h3 class="font-semibold text-gray-900 mb-1">Option 1: Delete synced Health Connect data in the app (Immediate)</h3>
            <ol class="list-decimal pl-5 space-y-1.5">
              <li>Open the <strong>iKAN</strong> app and go to <strong>Settings → Health Connect</strong>.</li>
              <li>Tap <strong>Delete synced health data</strong>.</li>
              <li>All synced step and sleep records are immediately removed from our servers while your iKAN account remains active.</li>
            </ol>
          </div>

          <div class="pt-4 border-t border-gray-100">
            <h3 class="font-semibold text-gray-900 mb-1">Option 2: Request selective content deletion via email</h3>
            <p>
              To delete specific user content—such as mood journal entries, assessment history, Equip programme progress, or consultation notes—while keeping your account active, email
              <a href="mailto:privacy@ikanhealth.in?subject=Delete%20my%20iKAN%20user%20data" class="text-emerald-700 underline font-medium">privacy@ikanhealth.in</a>
              or
              <a href="mailto:hello@ikanhealth.in?subject=Delete%20my%20iKAN%20user%20data" class="text-emerald-700 underline font-medium">hello@ikanhealth.in</a>
              from your registered email address with the subject <strong>“Delete my iKAN user data”</strong> and list the data categories you want removed.
            </p>
          </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
          <a href="mailto:privacy@ikanhealth.in?subject=Delete%20my%20iKAN%20user%20data" class="inline-flex items-center justify-center rounded-full bg-[#151515] hover:bg-black text-white font-semibold text-sm px-6 py-3 transition-colors no-underline">
            Request data deletion via email
          </a>
          <a href="https://app.ikanhealth.in/settings" class="inline-flex items-center justify-center rounded-full border border-gray-300 hover:bg-gray-50 text-gray-900 font-semibold text-sm px-6 py-3 transition-colors no-underline">
            Open app settings
          </a>
        </div>
      </div>

      <!-- Data categories & retention -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-900 mb-4">
          Data categories &amp; processing timeline
        </h2>
        <ul class="space-y-2.5 text-sm sm:text-base text-gray-700 mb-6">
          <li>• <strong>Mood journal entries:</strong> Check-ins, written notes, and tags.</li>
          <li>• <strong>Clinical assessment history:</strong> Submitted answers and historical score records.</li>
          <li>• <strong>Equip programme progress:</strong> Module answers, reflections, and habit logs.</li>
          <li>• <strong>Health Connect records:</strong> Synced daily steps and sleep data.</li>
          <li>• <strong>Notification &amp; reminder registrations:</strong> Push tokens and scheduled reminder preferences.</li>
        </ul>

        <div class="rounded-xl bg-gray-50 border border-gray-200/80 p-4 text-sm text-gray-600 leading-relaxed">
          <strong>Retention:</strong> In-app Health Connect data removal is <strong>immediate</strong>. Email requests for selective data deletion are verified and completed within <strong>30 days</strong>. Your account login, profile, and any categories you did not ask to delete remain intact.
        </div>
      </div>

      <!-- Related links -->
      <div class="flex flex-wrap items-center gap-6 text-sm text-gray-600 mt-8">
        <a href="<?php echo esc_url( home_url( '/delete-account/' ) ); ?>" class="text-emerald-700 underline font-medium">
          Delete your entire iKAN account instead →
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
