<?php
/**
 * iKAN Header Block — render.php
 *
 * Server-side render for the ikan/header block.
 * Matches the exact capsule desktop navigation (>=1024px) and compact mobile
 * capsule navigation (<1024px), reading WordPress Primary Menu when configured.
 *
 * @package iKAN_Health
 */

$cta_text    = ! empty( $attributes['ctaText'] ) ? $attributes['ctaText'] : "Let's Talk";
$cta_url     = ! empty( $attributes['ctaUrl'] ) ? home_url( $attributes['ctaUrl'] ) : home_url( '/lets-talk' );
$signin_url  = ! empty( $attributes['signInUrl'] ) ? $attributes['signInUrl'] : 'https://app.ikanhealth.in/login';
$current_url = home_url( add_query_arg( [] ) );
$req_path_hdr = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$portal_sess = function_exists( 'ikan_get_portal_session' ) ? ikan_get_portal_session() : null;
$is_logged_in_user = (bool) $portal_sess || is_user_logged_in();
if ( $is_logged_in_user ) {
  if ( $portal_sess ) {
    $logout_role = in_array( $portal_sess['role'] ?? '', [ 'partner', 'org', 'member' ], true ) ? $portal_sess['role'] : 'member';
    $signout_url = add_query_arg( 'ikan_portal_logout', $logout_role, home_url( '/' ) );
  } elseif ( str_starts_with( $req_path_hdr, 'partner' ) ) {
    $signout_url = wp_logout_url( home_url( '/partner/login/' ) );
  } elseif ( str_starts_with( $req_path_hdr, 'corporate' ) ) {
    $signout_url = wp_logout_url( home_url( '/corporate/login/' ) );
  } else {
    $signout_url = wp_logout_url( home_url( '/' ) );
  }
}

$primary_items  = [];
$menu_locations = get_nav_menu_locations();
if ( isset( $menu_locations['primary'] ) ) {
  $menu_obj = wp_get_nav_menu_object( $menu_locations['primary'] );
  if ( $menu_obj ) {
    $primary_items = wp_get_nav_menu_items( $menu_obj->term_id ) ?: [];
  }
}
?>
<div class="ikan-header-block-wrapper w-full">
  <!-- Desktop Capsule Nav -->
  <header class="ikan2-theme nav-fixed-wrapper hidden lg:flex" role="banner">
    <nav class="ikan-capsule-nav px-[16px] py-[12px] m-[0px]" aria-label="Primary navigation" style="border-radius: 9999px;">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-brand no-underline shrink-0" aria-label="iKAN home">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ); ?>" alt="iKAN Health logo" width="40" height="40">
        <span class="type-subhead">iKAN</span>
      </a>
      <div class="flex items-center gap-1 xl:gap-2">
        <?php if ( ! empty( $primary_items ) ) : ?>
          <?php foreach ( $primary_items as $item ) :
            $active = ( rtrim( $item->url, '/' ) === rtrim( $current_url, '/' ) ) || ( is_front_page() && rtrim( $item->url, '/' ) === rtrim( home_url(), '/' ) );
          ?>
            <a href="<?php echo esc_url( $item->url ); ?>" class="nav-link no-underline <?php echo $active ? 'active' : ''; ?>">
              <?php echo esc_html( $item->title ); ?>
            </a>
          <?php endforeach; ?>
        <?php else : ?>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link no-underline <?php echo is_front_page() ? 'active' : ''; ?>">Home</a>
          <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="nav-link no-underline <?php echo ( is_page( 'about' ) || is_page( 'about-us' ) ) ? 'active' : ''; ?>">About Us</a>
          <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="nav-link no-underline <?php echo is_page( 'services' ) ? 'active' : ''; ?>">Services</a>
          <a href="<?php echo esc_url( home_url( '/assessments' ) ); ?>" class="nav-link no-underline <?php echo ( is_page( 'assessments' ) || is_page( 'assessment' ) ) ? 'active' : ''; ?>">Assessments</a>
          <a href="<?php echo esc_url( home_url( '/equip-programs' ) ); ?>" class="nav-link no-underline <?php echo ( is_page( 'equip-programs' ) || is_page( 'equip' ) || is_page( 'program' ) ) ? 'active' : ''; ?>">Equip Programs</a>
          <a href="<?php echo esc_url( home_url( '/resources' ) ); ?>" class="nav-link no-underline <?php echo ( is_page( 'resources' ) || is_page( 'resource' ) || is_home() ) ? 'active' : ''; ?>">Resources</a>
          <a href="<?php echo esc_url( home_url( '/corporate/' ) ); ?>" class="nav-link no-underline <?php echo ( is_page( 'org' ) || is_page( 'corporate' ) || str_starts_with( trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ), 'corporate' ) ) ? 'active' : ''; ?>">For Organisations</a>
          <a href="<?php echo esc_url( home_url( '/partner/' ) ); ?>" class="nav-link no-underline <?php echo ( is_page( 'partner' ) || str_starts_with( trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ), 'partner' ) ) ? 'active' : ''; ?>">Join as Partner</a>
          <a href="<?php echo esc_url( home_url( '/corporate/burnout-cost-calculator/' ) ); ?>" class="nav-link no-underline <?php echo ( is_page( 'burnout-cost-calculator' ) || $req_path_hdr === 'corporate/burnout-cost-calculator' ) ? 'active' : ''; ?>">Calculator</a>
          <a href="<?php echo esc_url( home_url( '/faq' ) ); ?>" class="nav-link no-underline <?php echo is_page( 'faq' ) ? 'active' : ''; ?>">FAQ</a>
        <?php endif; ?>
      </div>
      <div class="flex items-center gap-2 xl:gap-3 shrink-0">
        <a href="<?php echo esc_url( $cta_url ); ?>" class="btn-nav-secondary gap-2 no-underline text-xs xl:text-sm">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>
          <?php echo esc_html( $cta_text ); ?>
        </a>
        <?php if ( $is_logged_in_user ) : ?>
          <a href="<?php echo esc_url( $signout_url ); ?>" class="btn-nav-primary gap-2 no-underline text-xs xl:text-sm">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" x2="9" y1="12" y2="12"></line></svg>
            Sign out
          </a>
        <?php else : ?>
          <a href="<?php echo esc_url( $signin_url ); ?>" class="btn-nav-primary gap-2 no-underline text-xs xl:text-sm">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-in"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" x2="3" y1="12" y2="12"></line></svg>
            Sign in
          </a>
        <?php endif; ?>
      </div>
    </nav>
  </header>

  <!-- Mobile Public Capsule Navigation Bar -->
  <nav class="ikan2-theme mnav block lg:hidden" aria-label="Public navigation">
    <div class="mnav__bar">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mnav__brand" aria-label="iKAN home">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ); ?>" alt="iKAN Health logo" width="40" height="40">
        <span class="type-subhead">iKAN</span>
      </a>
      <button type="button" class="mnav__toggle" aria-label="Open navigation menu" aria-expanded="false">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
      </button>
    </div>
    <div class="mnav__menu" style="display: none;">
      <?php if ( ! empty( $primary_items ) ) : ?>
        <?php foreach ( $primary_items as $item ) :
          $active = ( rtrim( $item->url, '/' ) === rtrim( $current_url, '/' ) ) || ( is_front_page() && rtrim( $item->url, '/' ) === rtrim( home_url(), '/' ) );
          $slug   = sanitize_title( $item->title );
          $icon   = 'circle';
          if ( strpos( $slug, 'home' ) !== false ) $icon = 'house';
          elseif ( strpos( $slug, 'about' ) !== false ) $icon = 'info';
          elseif ( strpos( $slug, 'service' ) !== false ) $icon = 'clipboard-check';
          elseif ( strpos( $slug, 'assess' ) !== false ) $icon = 'activity';
          elseif ( strpos( $slug, 'equip' ) !== false || strpos( $slug, 'program' ) !== false ) $icon = 'sparkles';
          elseif ( strpos( $slug, 'resource' ) !== false ) $icon = 'book-open';
          elseif ( strpos( $slug, 'contact' ) !== false ) $icon = 'message-circle';
          elseif ( strpos( $slug, 'faq' ) !== false ) $icon = 'circle-help';
          elseif ( strpos( $slug, 'burnout' ) !== false || strpos( $slug, 'calc' ) !== false ) $icon = 'calculator';
          elseif ( strpos( $slug, 'partner' ) !== false || strpos( $slug, 'join' ) !== false ) $icon = 'user-plus';
        ?>
          <a href="<?php echo esc_url( $item->url ); ?>" class="mnav__item type-label-lg <?php echo $active ? 'is-active' : ''; ?>" style="text-decoration:none;">
            <i data-lucide="<?php echo esc_attr( $icon ); ?>" class="w-4 h-4"></i>
            <?php echo esc_html( $item->title ); ?>
          </a>
        <?php endforeach; ?>
      <?php else : ?>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mnav__item type-label-lg <?php echo is_front_page() ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="house" class="w-4 h-4"></i> Home
        </a>
        <a href="<?php echo esc_url( home_url( '/about-us' ) ); ?>" class="mnav__item type-label-lg <?php echo is_page( 'about-us' ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="info" class="w-4 h-4"></i> About Us
        </a>
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="mnav__item type-label-lg <?php echo is_page( 'services' ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="clipboard-check" class="w-4 h-4"></i> Services
        </a>
        <a href="<?php echo esc_url( home_url( '/assessments' ) ); ?>" class="mnav__item type-label-lg <?php echo is_page( 'assessments' ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="activity" class="w-4 h-4"></i> Assessments
        </a>
        <a href="<?php echo esc_url( home_url( '/equip-programs' ) ); ?>" class="mnav__item type-label-lg <?php echo is_page( 'equip-programs' ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="sparkles" class="w-4 h-4"></i> Equip Programs
        </a>
        <a href="<?php echo esc_url( home_url( '/resources' ) ); ?>" class="mnav__item type-label-lg <?php echo ( is_page( 'resources' ) || is_home() ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="book-open" class="w-4 h-4"></i> Resources
        </a>
        <a href="<?php echo esc_url( home_url( '/corporate/' ) ); ?>" class="mnav__item type-label-lg <?php echo ( is_page( 'org' ) || is_page( 'corporate' ) || str_starts_with( trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ), 'corporate' ) ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="building" class="w-4 h-4"></i> For Organisations
        </a>
        <a href="<?php echo esc_url( home_url( '/partner/' ) ); ?>" class="mnav__item type-label-lg <?php echo ( is_page( 'partner' ) || str_starts_with( trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ), 'partner' ) ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="user-plus" class="w-4 h-4"></i> Join as Partner
        </a>
        <a href="<?php echo esc_url( home_url( '/corporate/burnout-cost-calculator/' ) ); ?>" class="mnav__item type-label-lg <?php echo ( is_page( 'burnout-cost-calculator' ) || $req_path_hdr === 'corporate/burnout-cost-calculator' ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="calculator" class="w-4 h-4"></i> Burnout Calculator
        </a>
        <a href="<?php echo esc_url( home_url( '/faq' ) ); ?>" class="mnav__item type-label-lg <?php echo is_page( 'faq' ) ? 'is-active' : ''; ?>" style="text-decoration:none;">
          <i data-lucide="circle-help" class="w-4 h-4"></i> FAQ
        </a>
      <?php endif; ?>
      <div class="mnav__actions">
        <a href="<?php echo esc_url( $cta_url ); ?>" class="mnav__talk type-label-lg no-underline">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>
          <?php echo esc_html( $cta_text ); ?>
        </a>
        <?php if ( $is_logged_in_user ) : ?>
          <a href="<?php echo esc_url( $signout_url ); ?>" class="mnav__signin type-label-lg no-underline">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" x2="9" y1="12" y2="12"></line></svg>
            Sign out
          </a>
        <?php else : ?>
          <a href="<?php echo esc_url( $signin_url ); ?>" class="mnav__signin type-label-lg no-underline">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-in"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" x2="3" y1="12" y2="12"></line></svg>
            Sign in
          </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
</div>
