<?php
/**
 * Reusable Newsletter Band (ikan2-theme .services-newsletter)
 *
 * Wired universally via footer.php (.js-ikan-newsletter-form) -> ikan_newsletter_submit
 * -> Fluent Forms Form 2 + FluentCRM Newsletter Subscribers list.
 *
 * @package iKAN_Health
 */

$eyebrow   = $args['eyebrow'] ?? 'STAY IN TOUCH';
$heading   = $args['heading'] ?? 'Stay Informed About Mental Health';
$subheading = $args['subheading'] ?? 'Get weekly mental health tips and insights';
$fine      = $args['fine'] ?? 'We store and process your personal data based on our privacy policy. You can unsubscribe at any time.';
$input_id  = $args['input_id'] ?? 'newsletter-email';
?>
<section class="ikan2-theme services-newsletter" aria-labelledby="<?php echo esc_attr( $input_id ); ?>-heading">
  <div class="services-container services-newsletter-inner">
    <div>
      <p class="services-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
      <h2 id="<?php echo esc_attr( $input_id ); ?>-heading"><?php echo esc_html( $heading ); ?></h2>
      <p><?php echo esc_html( $subheading ); ?></p>
    </div>
    <div>
      <form class="js-ikan-newsletter-form" novalidate>
        <label class="sr-only" for="<?php echo esc_attr( $input_id ); ?>">Email address</label>
        <input id="<?php echo esc_attr( $input_id ); ?>" name="email" type="email" autocomplete="email" required placeholder="Your email address" value="">
        <button type="submit" class="services-action">
          Subscribe Now
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true"><path d="M7 7h10v10"></path><path d="M7 17 17 7"></path></svg>
        </button>
      </form>
      <p class="services-newsletter-fine"><?php echo esc_html( $fine ); ?></p>
    </div>
  </div>
</section>
