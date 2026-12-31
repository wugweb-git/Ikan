<?php
/**
 * Unified WordPress Page Template (Block-First)
 *
 * Renders WordPress Gutenberg blocks (`post_content`) inside the iKAN theme shell
 * so pages are edited directly in WP-Admin without individual PHP templates.
 *
 * @package iKAN_Health
 */

get_header();
?>

<main id="main-content" tabindex="-1" class="ikan2-theme site-page-below-nav flex-1 w-full outline-none" role="main" aria-label="Page content">
  <?php
  if ( have_posts() ) :
    while ( have_posts() ) :
      the_post();
      ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class( 'site-container py-10 sm:py-14 prose-ikan' ); ?>>
        <?php the_content(); ?>
      </article>
      <?php
    endwhile;
  endif;
  ?>
</main>

<?php
get_footer();
