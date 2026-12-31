<?php
/**
 * Reusable Homepage FAQ Section (CMS-backed from Ikan_Content::page_data('faq'))
 *
 * Replaces the broken static Radix accordion export on homepage.php with
 * native accessible <details>/<summary> accordions wired to theme.json tokens.
 * Synced 1:1 with the FAQPage JSON-LD schema emitted in wp_head.
 *
 * @package iKAN_Health
 */

$faq_data = class_exists( 'Ikan_Content' ) ? Ikan_Content::page_data( 'faq' ) : [];
$items    = [];
foreach ( (array) ( $faq_data['categories'] ?? [] ) as $cat ) {
	foreach ( (array) ( $cat['items'] ?? [] ) as $it ) {
		if ( ! empty( $it['question'] ) && ! empty( $it['answer'] ) ) {
			$items[] = $it;
		}
		if ( count( $items ) >= 5 ) {
			break 2;
		}
	}
}

if ( empty( $items ) ) {
	$items = [
		[
			'question' => 'What is iKAN and how does it support mental health?',
			'answer'   => 'iKAN is a mental health PWA that provides access to professional consultants, self-guided programs, mood journaling, and mental health assessments — all in one place.',
		],
	];
}
?>
<section id="home-faq" aria-labelledby="home-faq-heading" style="background-color: var(--card, var(--wp--preset--color--background)); padding: 80px 0;">
  <div style="max-width: 1100px; margin: 0 auto; padding: 0 24px;">
    <h2 id="home-faq-heading" style="font-family: var(--font-display); font-size: 32px; font-weight: 500; color: var(--foreground); line-height: 1.15; margin: 0 0 48px;">
      <span>Frequently</span><br><span>asked questions</span>
    </h2>
    <div class="faq-two-col">
      <div>
        <div class="ikan-home-faq-list">
          <?php foreach ( $items as $idx => $it ) : ?>
            <details class="border-b last:border-b-0" style="border-color: var(--border);" <?php echo 0 === $idx ? 'open' : ''; ?>>
              <summary class="flex items-start justify-between gap-4 py-5 cursor-pointer list-none" style="font-family: var(--font-sans); font-size: 16px; font-weight: 500; color: var(--foreground); line-height: 1.5;">
                <span><?php echo esc_html( $it['question'] ); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 mt-0.5 text-muted-foreground transition-transform duration-200" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
              </summary>
              <div class="pt-0 pb-4">
                <p style="font-family: var(--font-sans); font-size: 14px; font-weight: 400; color: var(--muted-foreground); line-height: 1.7; margin: 0;">
                  <?php echo esc_html( $it['answer'] ); ?>
                </p>
              </div>
            </details>
          <?php endforeach; ?>
        </div>
        <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" style="display: inline-block; font-family: var(--font-sans); font-size: 14px; font-weight: 500; color: var(--muted-foreground); padding: 16px 0 0; text-decoration: underline; text-underline-offset: 3px;">View all FAQs</a>
      </div>
      <div style="border: 1px solid var(--border); border-radius: var(--radius-xl, 24px); padding: 40px 32px; display: flex; flex-direction: column; align-items: center; text-align: center; align-self: start;">
        <div style="width: 56px; height: 56px; background-color: var(--foreground); border-radius: var(--radius-xl, 24px); display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="white" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: white;" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
        </div>
        <h3 style="font-family: var(--font-display); font-size: 18px; font-weight: 500; color: var(--foreground); line-height: 1.35; margin: 0 0 12px;">Do you have more questions?</h3>
        <p style="font-family: var(--font-sans); font-size: 14px; font-weight: 400; color: var(--muted-foreground); line-height: 1.6; margin: 0 0 28px; max-width: 260px;">We are here to help you on your mental health journey. Reach out and we will get back to you.</p>
        <a href="<?php echo esc_url( home_url( '/lets-talk/' ) ); ?>" class="site-cta site-cta--coral" style="text-decoration: none;">Contact Us</a>
      </div>
    </div>
  </div>
</section>
