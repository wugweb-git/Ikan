<?php
/**
 * Accessible Breadcrumb Partial (Home -> Optional Parent -> Current)
 *
 * Uses Rank Math breadcrumbs when enabled; otherwise renders a clean
 * schema.org BreadcrumbList styled with theme.json tokens.
 *
 * @package iKAN_Health
 */

if ( is_front_page() ) {
	return;
}

if ( function_exists( 'rank_math_the_breadcrumbs' ) && ! empty( get_option( 'rank-math-options-general' )['breadcrumbs'] ) ) {
	echo '<nav class="ikan-breadcrumb text-xs mb-3" aria-label="Breadcrumb" style="color: var(--wp--preset--color--muted, #64748B);">';
	rank_math_the_breadcrumbs();
	echo '</nav>';
	return;
}

$parent_label = $args['parent_label'] ?? '';
$parent_url   = $args['parent_url'] ?? '';
$current      = $args['current'] ?? get_the_title();
$pos          = 1;
?>
<nav class="ikan-breadcrumb text-xs mb-3" aria-label="Breadcrumb" style="color: var(--wp--preset--color--muted, #64748B); font-family: var(--wp--preset--font-family--manrope, sans-serif);">
  <ol itemscope itemtype="https://schema.org/BreadcrumbList" class="flex flex-wrap items-center gap-1.5 list-none m-0 p-0">
    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
      <a itemprop="item" href="<?php echo esc_url( home_url( '/' ) ); ?>" class="no-underline hover:underline" style="color: var(--wp--preset--color--brand-teal, #2B634D);">
        <span itemprop="name">Home</span>
      </a>
      <meta itemprop="position" content="<?php echo (int) $pos++; ?>">
    </li>
    <?php if ( $parent_label && $parent_url ) : ?>
      <li aria-hidden="true">/</li>
      <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
        <a itemprop="item" href="<?php echo esc_url( $parent_url ); ?>" class="no-underline hover:underline" style="color: var(--wp--preset--color--brand-teal, #2B634D);">
          <span itemprop="name"><?php echo esc_html( $parent_label ); ?></span>
        </a>
        <meta itemprop="position" content="<?php echo (int) $pos++; ?>">
      </li>
    <?php endif; ?>
    <li aria-hidden="true">/</li>
    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" aria-current="page" style="color: var(--wp--preset--color--foreground, #151515); font-weight: 600;">
      <span itemprop="name"><?php echo esc_html( $current ); ?></span>
      <meta itemprop="position" content="<?php echo (int) $pos; ?>">
    </li>
  </ol>
</nav>
