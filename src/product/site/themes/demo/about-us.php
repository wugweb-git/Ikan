<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 * Description: Authentic iKAN Health About page
 *
 * Every word and picture comes from the page's "Page content (shared with the app)" box
 * (Ikan_Content::page_data( 'about' )), which app.ikanhealth.in/about reads too.
 *
 * @package iKAN_Health
 */

$a = Ikan_Content::page_data( 'about' );

/** "Born from <personal> experience": the bracketed words are the highlight. */
$ikan_mark = function ( string $s, string $color ) {
	return preg_replace( '/&lt;(.+?)&gt;/', '<span style="color: ' . esc_attr( $color ) . ';">$1</span>', esc_html( $s ) );
};
$ikan_plain = function ( string $s ) {
	return str_replace( array( '<', '>' ), '', $s );
};
$ikan_icons = array(
	'heart'         => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
	'shield'        => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
	'flask-conical' => '<path d="M10 2v7.31"/><path d="M14 9.3V2"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/>',
	'handshake'     => '<path d="m11 17 2 2a1 1 0 0 0 1.42 0l4.58-4.58a1 1 0 0 0 0-1.42l-2-2"/><path d="m7 7 2-2a1 1 0 0 1 1.42 0l4.58 4.58a1 1 0 0 1 0 1.42l-2 2"/><path d="m8.5 8.5 7 7"/>',
);
$ikan_fallback = array(
	'var(--ikan-brand-teal)'  => '#2B634D',
	'var(--ikan-brand-amber)' => '#D97706',
	'var(--ikan-brand-coral)' => '#E11D48',
	'var(--ikan-brand-slate)' => '#64748B',
);
$ikan_color = function ( string $c ) use ( $ikan_fallback ) {
	return isset( $ikan_fallback[ $c ] ) ? str_replace( ')', ', ' . $ikan_fallback[ $c ] . ')', $c ) : $c;
};
$ikan_img = function ( array $item, string $sizes = '' ) {
	if ( empty( $item['image'] ) ) {
		return '';
	}
	return '<img src="' . esc_url( $item['image'] ) . '" alt="' . esc_attr( $item['imageAlt'] ?? '' ) . '" loading="lazy" />';
};
$story_color = $ikan_color( $a['story']['headingHighlightColor'] ?? 'var(--ikan-brand-teal)' );

get_header(); ?>
<?php
if ( function_exists( 'ikan_maybe_render_replaced_blocks' ) && ikan_maybe_render_replaced_blocks() ) {
  get_footer();
  return;
}
?>

<main id="main-content" tabindex="-1" role="main" aria-label="About Us" class="ikan2-theme about-page site-page-below-nav outline-none">

  <!-- ── Hero ── -->
  <section class="about-band about-band--canvas" aria-label="About Us Hero">
    <div class="about-band__inner">
      <p class="about-eyebrow">About Us</p>
      <h1 class="about-title"><?php echo esc_html( $a['hero']['title'] ?? '' ); ?></h1>
      <p class="about-subtitle"><?php echo esc_html( $a['hero']['subtitle'] ?? '' ); ?></p>
    </div>
  </section>

  <!-- ── Our Story ── -->
  <section class="about-band about-band--white" aria-label="Our Story">
    <div class="about-band__inner">
      <div class="about-story-split">
        <div>
          <p class="about-eyebrow"><?php echo esc_html( $a['story']['label'] ?? '' ); ?></p>
          <h2 class="about-story-heading"><?php echo $ikan_mark( (string) ( $a['story']['heading'] ?? '' ), $story_color ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $ikan_mark ?></h2>
          <div class="about-prose">
            <?php foreach ( (array) ( $a['story']['paragraphs'] ?? array() ) as $p ) : ?>
              <p><?php echo esc_html( $ikan_plain( $p ) ); ?></p>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="about-art-desktop">
          <div class="about-art"><?php echo $ikan_img( (array) $a['story'] ); // phpcs:ignore ?></div>
        </div>
      </div>
      <div class="about-art-mobile">
        <div class="about-art"><?php echo $ikan_img( (array) $a['story'] ); // phpcs:ignore ?></div>
      </div>
    </div>
  </section>

  <!-- ── Mission / Vision ── -->
  <section class="about-band about-band--canvas" aria-label="About Us Hero">
    <div class="about-band__inner">
      <div class="about-mv">
        <?php foreach ( array( 'mission' => 'dark', 'vision' => 'calm' ) as $key => $tone ) : $m = (array) ( $a[ $key ] ?? array() ); ?>
          <div class="about-mv-card about-mv-card--<?php echo esc_attr( $tone ); ?>">
            <p class="about-mv-label"><?php echo esc_html( $m['label'] ?? '' ); ?></p>
            <p class="about-mv-title"><?php echo esc_html( $m['title'] ?? '' ); ?></p>
            <p class="about-mv-body"><?php echo esc_html( $m['description'] ?? '' ); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── Values ── -->
  <section class="about-band about-band--white" aria-label="Our Story">
    <div class="about-band__inner">
      <h2 class="about-h2"><?php echo esc_html( $a['valuesHeading'] ?? '' ); ?></h2>
      <div class="about-values">
        <?php foreach ( (array) ( $a['values'] ?? array() ) as $v ) : ?>
          <div class="about-value">
            <span class="about-value-icon" style="color: <?php echo esc_attr( $ikan_color( (string) ( $v['color'] ?? 'currentColor' ) ) ); ?>;">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $ikan_icons[ $v['iconName'] ?? '' ] ?? $ikan_icons['heart']; // phpcs:ignore -- fixed markup above ?></svg>
            </span>
            <h3 class="about-value-title type-title-lg font-semibold"><?php echo esc_html( $v['title'] ?? '' ); ?></h3>
            <p class="about-value-body"><?php echo esc_html( $v['description'] ?? '' ); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── How it works ── -->
  <section class="about-band about-band--invert">
    <div class="about-band__inner">
      <h2 class="about-h2"><?php echo esc_html( $a['howItWorks']['heading'] ?? '' ); ?></h2>
      <ol class="about-steps">
        <?php foreach ( (array) ( $a['howItWorks']['steps'] ?? array() ) as $i => $s ) : ?>
          <li class="about-step">
            <span class="about-step-marker" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
            <span class="about-step-photo"><?php echo $ikan_img( (array) $s ); // phpcs:ignore ?></span>
            <h3 class="about-step-title type-title-lg font-semibold"><?php echo esc_html( $s['title'] ?? '' ); ?></h3>
            <span class="about-step-tagline"><?php echo esc_html( $s['tagline'] ?? '' ); ?></span>
            <span class="about-step-body"><?php echo esc_html( $s['description'] ?? '' ); ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
      <a href="<?php echo esc_url( home_url( '/assessments' ) ); ?>" class="about-cta no-underline inline-block text-center">
        Get started
      </a>
    </div>
  </section>

  <!-- ── Who is it for ── -->
  <section class="about-band about-band--white" aria-label="Our Story">
    <div class="about-band__inner">
      <h2 class="about-h2"><?php echo esc_html( $a['whoFor']['heading'] ?? '' ); ?></h2>
      <div class="about-who">
        <?php foreach ( (array) ( $a['whoFor']['groups'] ?? array() ) as $g ) : ?>
          <div class="about-who-card">
            <span class="about-who-photo"><?php echo $ikan_img( (array) $g ); // phpcs:ignore ?></span>
            <h3 class="about-who-title type-title-lg font-semibold"><?php echo esc_html( $g['title'] ?? '' ); ?></h3>
            <p class="about-who-tagline"><?php echo esc_html( $g['tagline'] ?? '' ); ?></p>
            <p class="about-who-body"><?php echo esc_html( $g['description'] ?? '' ); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── Our Team ── -->
  <section class="about-band about-band--canvas" aria-label="About Us Hero">
    <div class="about-band__inner">
      <h2 class="about-h2"><?php echo esc_html( $a['teamHeading'] ?? '' ); ?></h2>
      <p class="about-team-intro"><?php echo esc_html( $a['teamDescription'] ?? '' ); ?></p>

      <ul class="about-team">
        <?php foreach ( array( 'lead' => (array) ( $a['founders'] ?? array() ), 'compact' => (array) ( $a['team'] ?? array() ) ) as $size => $people ) : ?>
          <?php foreach ( $people as $person ) : ?>
            <li class="about-person about-person--<?php echo esc_attr( $size ); ?>">
              <span class="about-person-portrait">
                <?php if ( ! empty( $person['image'] ) ) : ?>
                  <img src="<?php echo esc_url( $person['image'] ); ?>" alt="<?php echo esc_attr( $person['name'] ?? '' ); ?>" loading="lazy" />
                <?php endif; ?>
              </span>
              <h3 class="about-person-name type-title-lg font-semibold"><?php echo esc_html( $person['name'] ?? '' ); ?></h3>
              <p class="about-person-role"><?php echo esc_html( $person['role'] ?? '' ); ?></p>
              <?php if ( ! empty( $person['bio'] ) ) : ?>
                <p class="about-person-bio"><?php echo esc_html( $person['bio'] ); ?></p>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

</main>

<?php
if ( function_exists( 'ikan_maybe_render_appended_blocks' ) ) {
  ikan_maybe_render_appended_blocks();
}
get_footer(); ?>
