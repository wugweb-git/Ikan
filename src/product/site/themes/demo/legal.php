<?php
/**
 * Template Name: Legal Policy
 * Template Post Type: page
 * Description: Authentic iKAN Health Legal / Policies page (Terms, Privacy, Return, Cancellation)
 * 1:1 parity with src/product/site/pages/LegalPage.tsx
 *
 * @package iKAN_Health
 */

get_header();

// Determine current slug from query var or page slug
$query_slug = get_query_var( 'ikan_legal_slug' ) ?: get_query_var( 'legal_slug' );
if ( ! $query_slug ) {
  $post_name = get_post_field( 'post_name', get_the_ID() );
  if ( strpos( $post_name, 'workplace' ) !== false ) {
    $query_slug = 'workplace-privacy';
  } elseif ( strpos( $post_name, 'privacy' ) !== false ) {
    $query_slug = 'privacy-policy';
  } elseif ( strpos( $post_name, 'cancel' ) !== false ) {
    $query_slug = 'cancellation-policy';
  } elseif ( strpos( $post_name, 'return' ) !== false ) {
    $query_slug = 'return-policy';
  } elseif ( strpos( $post_name, 'delete-account' ) !== false ) {
    $query_slug = 'delete-account';
  } elseif ( strpos( $post_name, 'delete-data' ) !== false ) {
    $query_slug = 'delete-data';
  } else {
    $query_slug = 'terms';
  }
}

// 4-Policy Tab Switcher
$policies = [
  'terms' => [
    'title'    => 'Terms of Service',
    'subtitle' => 'Important legal terms governing your use of iKan\'s mental health platform and services.',
    'url'      => home_url( '/terms-of-use' ),
  ],
  'privacy-policy' => [
    'title'    => 'Privacy Policy',
    'subtitle' => 'How we collect, use, and protect your personal information and health data.',
    'url'      => home_url( '/privacy-policy' ),
  ],
  'cancellation-policy' => [
    'title'    => 'Cancellation Policy',
    'subtitle' => 'Guidelines for booking, rescheduling, and cancelling appointments and services.',
    'url'      => home_url( '/cancellation-policy' ),
  ],
  'return-policy' => [
    'title'    => 'Return Policy',
    'subtitle' => 'Our policy regarding refunds, satisfaction guarantees, and digital product returns.',
    'url'      => home_url( '/return-policy' ),
  ],
];

// Additional legal / Play-compliance pages sharing the Legal Policy template
$all_legal_pages = $policies + [
  'delete-account' => [
    'title'    => 'Delete your iKAN account',
    'subtitle' => 'How to permanently delete your iKAN account (published by Wugweb, com.ikan.wugweb) and all associated data.',
    'url'      => home_url( '/delete-account/' ),
  ],
  'delete-data' => [
    'title'    => 'Delete your iKAN user data & content',
    'subtitle' => 'How to delete specific user data in iKAN (published by Wugweb, com.ikan.wugweb) without deleting your account.',
    'url'      => home_url( '/delete-data/' ),
  ],
  'workplace-privacy' => [
    'title'    => 'Workplace Privacy',
    'subtitle' => 'Your privacy at work — confidentiality, data isolation, and workplace mental health protections.',
    'url'      => home_url( '/workplace-privacy/' ),
  ],
];

$active_key     = isset( $all_legal_pages[ $query_slug ] ) ? $query_slug : 'terms';
$current_policy = $all_legal_pages[ $active_key ];

// Clean post content from WordPress
$content = '';
if ( have_posts() ) {
  while ( have_posts() ) {
    the_post();
    $content = get_the_content();
    // The subtitle is the page's excerpt, which the app shows too.
    if ( has_excerpt() ) {
      $current_policy['subtitle'] = get_the_excerpt();
    }
  }
}

if ( empty( $content ) ) {
  if ( 'delete-account' === $active_key ) {
    $content = '<h2>Steps to delete your account</h2>'
      . '<h3>Option 1: Inside the iKAN app or web portal (Immediate)</h3>'
      . '<ol><li>Open the <strong>iKAN</strong> Android app or visit <a href="https://app.ikanhealth.in/delete-account">app.ikanhealth.in/delete-account</a>.</li>'
      . '<li>Sign in to your account (or open <strong>Settings → Account</strong> in the app).</li>'
      . '<li>Select <strong>Delete my account</strong>, type <strong>DELETE</strong> to confirm, and tap <strong>Delete my account permanently</strong>.</li></ol>'
      . '<h3>Option 2: Request deletion via email (If you cannot sign in)</h3>'
      . '<p>Send an email from your registered address to <a href="mailto:hello@ikanhealth.in?subject=Delete%20my%20iKAN%20account">hello@ikanhealth.in</a> or <a href="mailto:privacy@ikanhealth.in?subject=Delete%20my%20iKAN%20account">privacy@ikanhealth.in</a> with the subject <strong>“Delete my iKAN account”</strong>. Requests are completed within <strong>30 days</strong>.</p>'
      . '<h2>What data is deleted &amp; retention period</h2>'
      . '<ul><li><strong>Mood journal:</strong> Every check-in, note, and tag is permanently deleted.</li>'
      . '<li><strong>Clinical assessments:</strong> All answers, scores, and severity history (PHQ-9, GAD-7, PSS-10, BAT-23, etc.) are permanently deleted.</li>'
      . '<li><strong>Equip programme progress:</strong> Completed days, reflections, thought logs, and habits are permanently deleted.</li>'
      . '<li><strong>Health Connect data:</strong> Synced steps and sleep metrics are permanently deleted.</li>'
      . '<li><strong>Profile &amp; credentials:</strong> Name, email, phone, bookings, reminders, and notification tokens are permanently deleted.</li></ul>'
      . '<p><strong>Retention:</strong> Self-serve deletions take effect immediately; email requests complete within 30 days. Only strictly anonymised records required for legal or safety compliance may be retained. <a href="' . esc_url( home_url( '/delete-data/' ) ) . '">Delete specific user data without deleting your account →</a></p>';
  } elseif ( 'delete-data' === $active_key ) {
    $content = '<h2>How to delete specific data without closing your account</h2>'
      . '<h3>Option 1: Delete synced Health Connect data in the app (Immediate)</h3>'
      . '<ol><li>Open the <strong>iKAN</strong> app and go to <strong>Settings → Health Connect</strong>.</li>'
      . '<li>Tap <strong>Delete synced health data</strong> to immediately remove synced steps and sleep records while keeping your account active.</li></ol>'
      . '<h3>Option 2: Request selective content deletion via email</h3>'
      . '<p>To delete specific mood journal entries, assessment history, Equip programme progress, or consultation notes without closing your account, email <a href="mailto:privacy@ikanhealth.in?subject=Delete%20my%20iKAN%20user%20data">privacy@ikanhealth.in</a> or <a href="mailto:hello@ikanhealth.in?subject=Delete%20my%20iKAN%20user%20data">hello@ikanhealth.in</a> from your registered address with the subject <strong>“Delete my iKAN user data”</strong>. Verified requests are completed within <strong>30 days</strong>.</p>'
      . '<h2>Data categories &amp; processing timeline</h2>'
      . '<ul><li>Mood journal check-ins, notes, and tags</li>'
      . '<li>Clinical assessment responses and score history</li>'
      . '<li>Equip programme progress, reflections, and habit logs</li>'
      . '<li>Synced Health Connect steps and sleep records</li>'
      . '<li>Notification and reminder registrations</li></ul>'
      . '<p><a href="' . esc_url( home_url( '/delete-account/' ) ) . '">Delete your entire iKAN account instead →</a></p>';
  } else {
    $content = '<h3>1. Agreement to Terms</h3><p>By accessing or using the iKAN Health platform, you agree to be bound by these terms and conditions.</p><h3>2. Scope of Services</h3><p>iKAN Health provides evidence-based mental wellbeing tools, self-guided programs, professional consultations, and assessments. Our services do not constitute emergency medical care.</p><h3>3. Privacy &amp; Confidentiality</h3><p>Your wellbeing data is held under strict confidentiality standards in compliance with applicable health data laws in India.</p>';
  }
}

// Render Gutenberg blocks cleanly when present; otherwise strip legacy Tailwind classes for .prose-ikan
if ( has_blocks( $content ) ) {
  $clean_html = apply_filters( 'the_content', $content );
} else {
  $clean_html = preg_replace( '/\sclass="[^"]*"/', '', $content );
}
?>

<main id="main-content" tabindex="-1" role="main" aria-label="Legal document" class="ikan2-theme info-page site-page-below-nav outline-none">
  <section class="info-band" aria-labelledby="legal-page-title">
    <div class="info-band__inner">
      <?php get_template_part( 'template-parts/breadcrumb', null, [ 'parent_label' => 'Legal', 'parent_url' => home_url( '/legal/' ), 'current' => $current_policy['title'] ] ); ?>
      <p class="info-eyebrow">Legal</p>
      <h1 id="legal-page-title" class="info-title"><?php echo esc_html( $current_policy['title'] ); ?></h1>
      <p class="info-subtitle"><?php echo esc_html( $current_policy['subtitle'] ); ?></p>

      <!-- 4-Policy Tab Switcher -->
      <nav class="info-tabs" aria-label="Policies">
        <?php foreach ( $policies as $slug => $p ) : ?>
          <a
            href="<?php echo esc_url( $p['url'] ); ?>"
            class="info-tab no-underline"
            <?php if ( $slug === $active_key ) echo 'aria-current="page"'; ?>
          >
            <?php echo esc_html( $p['title'] ); ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <!-- Policy Body -->
      <div class="prose-ikan info-prose mt-8">
        <?php echo wp_kses_post( $clean_html ); ?>
      </div>

    </div>
  </section>
</main>

<?php get_footer(); ?>
