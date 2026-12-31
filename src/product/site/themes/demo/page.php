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

if ( have_posts() ) :
  while ( have_posts() ) :
    the_post();
    $raw_content = get_the_content();
    $has_shell   = ( strpos( $raw_content, 'site-page-below-nav' ) !== false || strpos( $raw_content, 'ikan2-theme' ) !== false );
    if ( $has_shell ) :
      if ( strpos( $raw_content, '<main' ) === false ) :
        echo '<main id="main-content" tabindex="-1" class="outline-none" role="main" aria-label="Page content">';
        the_content();
        echo '</main>';
      else :
        the_content();
      endif;
    else :
      ?>
      <main id="main-content" tabindex="-1" class="ikan2-theme site-page-below-nav flex-1 w-full outline-none" role="main" aria-label="Page content">
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'site-container py-10 sm:py-14 prose-ikan' ); ?>>
          <?php the_content(); ?>
        </article>
      </main>
      <?php
    endif;
  endwhile;
endif;

get_footer();
