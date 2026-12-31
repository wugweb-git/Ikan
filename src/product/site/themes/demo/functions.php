<?php
/**
 * Functions for the demo block theme (iKAN Health).
 */

// Register navigation menus
function demo_theme_menus() {
  register_nav_menus(
    [
      'primary' => __( 'Primary Menu', 'demo' ),
    ]
  );
}
add_action( 'init', 'demo_theme_menus' );

// One <title> per page. Rank Math moves WordPress's title tag into its own head block, but a page built from a
// block template (single.html, index.html: posts and category archives) gets a second, unconditional one from core
// (_block_template_render_title_tag), which Rank Math does not remove. Those pages printed two <title> elements.
add_action( 'wp_head', function () {
  if ( defined( 'RANK_MATH_VERSION' ) ) {
    remove_action( 'wp_head', '_block_template_render_title_tag', 1 );
  }
}, 0 );

// twitter:image:alt beside Rank Math's twitter:image (it prints og:image:alt only): the featured image's alt text on a
// single item, else the page title.
add_action( 'rank_math/opengraph/twitter', function ( $twitter ) {
  $alt = '';
  if ( is_singular() && has_post_thumbnail() ) {
    $alt = (string) get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true );
  }
  if ( '' === trim( $alt ) ) {
    $alt = wp_strip_all_tags( wp_get_document_title() );
  }
  if ( '' !== trim( $alt ) && is_object( $twitter ) && method_exists( $twitter, 'tag' ) ) {
    $twitter->tag( 'twitter:image:alt', $alt );
  }
}, 99 );

// Add support for theme features
function demo_theme_features() {
  add_theme_support( 'title-tag' );
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'align-wide' );
  add_theme_support( 'block-templates' );
  add_theme_support( 'editor-styles' );
  add_editor_style( [
    'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap',
    'assets/css/tailwind.css',
    'assets/css/app.css',
    'style.css',
  ] );
  add_theme_support( 'custom-logo', [
    'height'      => 60,
    'width'       => 200,
    'flex-width'  => true,
    'flex-height' => true,
  ] );
  add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
}
add_action( 'after_setup_theme', 'demo_theme_features' );

// Load Hostinger Mail Integration & PHP SDK
require_once get_template_directory() . '/includes/class-hostinger-mail.php';

// Load iKAN Transactional Mailer & Clinical Alert Engine
require_once get_template_directory() . '/includes/class-ikan-mailer.php';

// Load iKAN Database Schema Manager (Tables: Assessments, Programs, Journals, Wellness)
require_once get_template_directory() . '/includes/class-ikan-db-schema.php';

// Load iKAN Secure Custom Fields (SCF) Clinical Field Group on wp_users
require_once get_template_directory() . '/includes/class-ikan-scf-fields.php';

// Load iKAN Clinical Admin Hub (Assessments Catalog, Questions, Equip Curriculum, Results Reviewer)
require_once get_template_directory() . '/includes/class-ikan-clinical-admin.php';

// Load iKAN Design System & Token Compliance Admin Hub
require_once get_template_directory() . '/includes/class-ikan-design-admin.php';


// Load Autonomous Interim DB Background Sync Worker (Action Scheduler)
require_once get_template_directory() . '/includes/class-ikan-interim-sync.php';

// Load FluentCRM Custom Contact Fields & Sync Helper
require_once get_template_directory() . '/includes/class-ikan-fluentcrm-fields.php';

// Load FluentCRM Branded Email Templates One-Time Push
require_once get_template_directory() . '/includes/class-ikan-fluentcrm-templates.php';

// Load Rank Math SEO & Google Site Kit / GTM Event Mapping
require_once get_template_directory() . '/includes/class-ikan-seo-analytics.php';

// FAQPage structured data from each article's own FAQ section
require_once get_template_directory() . '/includes/class-ikan-faq-schema.php';
require_once get_template_directory() . '/includes/class-ikan-media-player.php';
require_once get_template_directory() . '/includes/class-ikan-page-registry.php';
require_once get_template_directory() . '/includes/class-ikan-content.php';
require_once get_template_directory() . '/includes/class-ikan-account-deletion.php';
require_once get_template_directory() . '/includes/class-ikan-partner-crm.php';
require_once get_template_directory() . '/includes/class-ikan-media-schema.php';

// Enqueue Block Editor Assets (Fonts & Design System for Gutenberg)
add_action( 'enqueue_block_editor_assets', function() {
  wp_enqueue_style( 'demo-editor-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Sora:wght@400;600;700;800&display=swap', [], null );
  wp_enqueue_style( 'demo-editor-style', get_stylesheet_uri(), [], '1.0.4' );
} );

// Register styles and scripts
function demo_enqueue_styles() {
  // Production Compiled Tailwind v4 & App CSS
  wp_enqueue_style( 'demo-tailwind', get_theme_file_uri( 'assets/css/tailwind.css' ), [], '1.0.3' );
  wp_enqueue_style( 'demo-app', get_theme_file_uri( 'assets/css/app.css' ), [ 'demo-tailwind' ], '1.0.3' );

  // Google Fonts (Manrope, Sora)
  wp_enqueue_style( 'demo-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Sora:wght@400;500;600;700&display=swap', [], null );
  
  // Lucide Icons (script)
  wp_enqueue_script( 'lucide-js', 'https://unpkg.com/lucide@latest/dist/umd/lucide.js', [], null, true );
  
  // Theme stylesheet with iKAN design system
  wp_enqueue_style( 'demo-style', get_stylesheet_uri(), [ 'demo-tailwind', 'demo-app' ], '1.0.7' );

  // Pass AJAX URL and Nonce to frontend scripts
  wp_localize_script( 'lucide-js', 'ikanAjax', [
    'ajax_url' => admin_url( 'admin-ajax.php' ),
    'nonce'    => wp_create_nonce( 'ikan_form_nonce' ),
  ] );
}
add_action( 'wp_enqueue_scripts', 'demo_enqueue_styles' );

// ── iKAN Custom Gutenberg Blocks ──────────────────────────────────────────────
// Registers all server-side rendered blocks defined in /blocks/ikan-*/block.json
// Source of truth for block attributes: block.json; HTML output: render.php
add_action( 'init', function() {
	$blocks = [
		'ikan-hero',
		'ikan-breadcrumb',
		'ikan-disclosure',
		'ikan-resource-card',
		'ikan-assessment-card',
		'ikan-equip-card',
		'ikan-dashboard-card',
		'ikan-profile-card',
		'ikan-summary-card',
		'ikan-settings-card',
		'ikan-mood-journal-card',
		'ikan-consultant-card',
		'ikan-support-card',
		'ikan-cta-banner',
		'ikan-newsletter',
		'ikan-header',
		'ikan-footer',
		'ikan-bottom-nav',
	];
	foreach ( $blocks as $block_name ) {
		$block_dir = get_template_directory() . '/blocks/' . $block_name;
		if ( is_dir( $block_dir ) ) {
			register_block_type( $block_dir );
		}
	}
} );

// Register 'iKAN' block category so our blocks appear together in the inserter
add_filter( 'block_categories_all', function( $categories ) {
	array_unshift( $categories, [
		'slug'  => 'ikan',
		'title' => 'iKAN Health',
		'icon'  => null,
	] );
	return $categories;
} );

// Disclosure block: add minimal CSS for the chevron rotate animation
add_action( 'wp_head', function() {
	echo '<style>details.disclosure-item summary::-webkit-details-marker{display:none}details.disclosure-item[open] .disclosure-chevron svg{transform:rotate(180deg)}details.disclosure-item .disclosure-chevron svg{transition:transform .2s ease}</style>' . "\n";
} );

// Custom sidebar support
function demo_register_sidebars() {
  register_sidebar(
    [
      'name'          => __( 'Sidebar', 'demo' ),
      'id'            => 'sidebar-1',
      'description'   => __( 'Add widgets here to appear in the sidebar.', 'demo' ),
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget'  => '</section>',
      'before_title'  => '<h2 class="widget-title">',
      'after_title'   => '</h2>',
    ]
  );
}
add_action( 'widgets_init', 'demo_register_sidebars' );

// Intercept member login, signup, partner, corporate, and alias routes before Rank Math 404 fallback
add_action( 'wp', function() {
  if ( is_admin() ) {
    return;
  }
  $req_path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

  // Serve root /favicon.svg for React SPA header logo parity
  if ( 'favicon.svg' === $req_path ) {
    $fav = get_template_directory() . '/assets/favicon.svg';
    if ( ! file_exists( $fav ) ) {
      $fav = get_template_directory() . '/assets/img/favicon.svg';
    }
    if ( file_exists( $fav ) ) {
      status_header( 200 );
      header( 'Content-Type: image/svg+xml; charset=utf-8' );
      header( 'Cache-Control: public, max-age=86400' );
      readfile( $fav );
      exit;
    }
  }

  if (
    $req_path === 'login' ||
    $req_path === 'signup' ||
    $req_path === 'register' ||
    $req_path === 'onboarding' ||
    $req_path === 'get-started' ||
    is_page( 'login' ) ||
    is_page( 'signup' ) ||
    is_page( 'register' ) ||
    is_page( 'onboarding' )
  ) {
    status_header( 200 );
    $tpl = locate_template( 'template-auth.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  // Partner Dashboard by username (/partner/@username)
  // Partner Dashboard (/partner/@<username>/dashboard or /profile) — authenticated via FluentCRM portal session
  if ( preg_match( '#^partner/@([a-zA-Z0-9._-]+)/(dashboard|profile)/?$#', $req_path ) ) {
    if ( ! ikan_get_portal_session( 'partner' ) ) {
      wp_safe_redirect( home_url( '/partner/login/' ) );
      exit;
    }
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    add_filter( 'pre_get_document_title', fn() => 'Partner Dashboard — iKAN Health', 999 );
    add_filter( 'rank_math/frontend/title', fn() => 'Partner Dashboard — iKAN Health', 999 );
    $tpl = locate_template( 'partner-account.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  // Partner linear flow ONLY (/partner/, /partner/signup/, /partner/login/, /partner/onboarding/)
  if (
    $req_path === 'partner/login' || str_starts_with( $req_path, 'partner/login/' ) ||
    $req_path === 'partner/signup' || str_starts_with( $req_path, 'partner/signup/' )
  ) {
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    $partner_title = str_starts_with( $req_path, 'partner/signup' ) ? 'Partner Sign Up — iKAN Health' : 'Partner Sign In — iKAN Health';
    add_filter( 'pre_get_document_title', fn() => $partner_title, 999 );
    add_filter( 'rank_math/frontend/title', fn() => $partner_title, 999 );
    $tpl = locate_template( 'partner-account.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  if (
    $req_path === 'partner/onboarding' || str_starts_with( $req_path, 'partner/onboarding/' ) ||
    $req_path === 'partner' || $req_path === 'partner/'
  ) {
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    $tpl = locate_template( 'partner.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  // Intercept Corporate paths: linear flow ONLY (/corporate/, /corporate/signup/, /corporate/login/, /corporate/portal/)
  if (
    $req_path === 'corporate/signup' || str_starts_with( $req_path, 'corporate/signup/' ) ||
    $req_path === 'corporate/login' || str_starts_with( $req_path, 'corporate/login/' )
  ) {
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    $is_corp_signup = str_starts_with( $req_path, 'corporate/signup' );
    $corp_title = $is_corp_signup ? 'Corporate Sign Up — iKAN Health' : 'Corporate Sign In — iKAN Health';
    add_filter( 'pre_get_document_title', fn() => $corp_title, 999 );
    add_filter( 'rank_math/frontend/title', fn() => $corp_title, 999 );
    $tpl = locate_template( 'corporate-account.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  if ( $req_path === 'corporate' || $req_path === 'corporate/' ) {
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    add_filter( 'pre_get_document_title', fn() => 'For Organisations — iKAN Health', 999 );
    add_filter( 'rank_math/frontend/title', fn() => 'For Organisations — iKAN Health', 999 );
    $tpl = locate_template( 'corporate-join.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  if ( $req_path === 'corporate/onboarding' || str_starts_with( $req_path, 'corporate/onboarding/' ) ) {
    if ( ! ikan_get_portal_session( 'org' ) ) {
      wp_safe_redirect( home_url( '/corporate/login/' ) );
      exit;
    }
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    add_filter( 'pre_get_document_title', fn() => 'Corporate Onboarding — iKAN Health', 999 );
    add_filter( 'rank_math/frontend/title', fn() => 'Corporate Onboarding — iKAN Health', 999 );
    $tpl = locate_template( 'corporate-onboarding.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  // Corporate Dashboard (/corporate/@<company>/dashboard, /people, /profile, /settings) — authenticated via FluentCRM portal session
  if ( $req_path === 'corporate/onboarding' || str_starts_with( $req_path, 'corporate/onboarding/' ) ) {
    return get_template_directory() . '/corporate-onboarding.php';
  }
  if ( preg_match( '#^corporate/@([a-zA-Z0-9._-]+)/(dashboard|people|profile|settings)/?$#', $req_path ) ) {
    if ( ! ikan_get_portal_session( 'org' ) ) {
      wp_safe_redirect( home_url( '/corporate/login/' ) );
      exit;
    }
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    add_filter( 'pre_get_document_title', fn() => 'Corporate Dashboard — iKAN Health', 999 );
    add_filter( 'rank_math/frontend/title', fn() => 'Corporate Dashboard — iKAN Health', 999 );
    $tpl = locate_template( 'org.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  if ( $req_path === 'corporate/burnout-cost-calculator' || str_starts_with( $req_path, 'corporate/burnout-cost-calculator/' ) ) {
    status_header( 200 );
    global $wp_query;
    if ( $wp_query ) { $wp_query->is_404 = false; }
    add_filter( 'pre_get_document_title', fn() => 'Burnout Cost Calculator — iKAN Health', 999 );
    add_filter( 'rank_math/frontend/title', fn() => 'Burnout Cost Calculator — iKAN Health', 999 );
    $tpl = locate_template( 'burnout-cost-calculator.php' );
    if ( $tpl ) {
      load_template( $tpl );
      exit;
    }
  }

  // Canonical redirects for singular and shortcut aliases
  $canonical_aliases = [
    'resource'                => '/resources/',
    'article'                 => '/resources/',
    'articles'                => '/resources/',
    'assessment'              => '/assessments/',
    'equip'                   => '/equip-programs/',
    'program'                 => '/equip-programs/',
    'programs'                => '/equip-programs/',
    'consult'                 => '/consultation/',
    'contact'                 => '/lets-talk/',
    'contact-us'              => '/lets-talk/',
    'calculator'              => '/corporate/burnout-cost-calculator/',
    'burnout-cost-calculator' => '/corporate/burnout-cost-calculator/',
    'faqs'                    => '/faq/',
  ];
  if ( isset( $canonical_aliases[ $req_path ] ) ) {
    wp_redirect( home_url( $canonical_aliases[ $req_path ] ), 301 );
    exit;
  }

  // URL alias handling for exact 1:1 route parity between ikan and ikan2
  $route_alias_templates = [
    'about'                   => 'about-us.php',
    'about-us'                => 'about-us.php',
    'service'                 => 'services.php',
    'services'                => 'services.php',
    'resource'                => 'resources.php',
    'resources'               => 'resources.php',
    'article'                 => 'resources.php',
    'articles'                => 'resources.php',
    'assessment'              => 'assessments.php',
    'assessments'             => 'assessments.php',
    'equip'                   => 'equip-programs.php',
    'equip-programs'          => 'equip-programs.php',
    'program'                 => 'equip-programs.php',
    'programs'                => 'equip-programs.php',
    'consult'                 => 'consultation.php',
    'consultation'            => 'consultation.php',
    'lets-talk'               => 'contact-us.php',
    'corporate/burnout-cost-calculator' => 'burnout-cost-calculator.php',
    'faq'                     => 'faq.php',
    'faqs'                    => 'faq.php',
    'delete-account'          => 'delete-account.php',
    'account-deletion'        => 'delete-account.php',
    'delete-data'             => 'delete-data.php',
    'delete-user-data'        => 'delete-data.php',
    'delete-content'          => 'delete-data.php',
    'join'                    => 'template-auth.php',
  ];

  if ( isset( $route_alias_templates[ $req_path ] ) ) {
    $tpl = locate_template( $route_alias_templates[ $req_path ] );
    if ( $tpl ) {
      global $wp_query, $post;
      $page_slug_hint = pathinfo( $route_alias_templates[ $req_path ], PATHINFO_FILENAME );
      $matched_page = get_page_by_path( $req_path ) ?: get_page_by_path( $page_slug_hint );
      if ( $matched_page instanceof WP_Post ) {
        $wp_query = new WP_Query( [ 'page_id' => $matched_page->ID, 'post_type' => 'page' ] );
        $post     = $matched_page;
        setup_postdata( $post );
      } elseif ( $wp_query ) {
        $wp_query->is_404 = false;
      }
      if ( in_array( $req_path, [ 'delete-account', 'account-deletion' ], true ) ) {
        add_filter( 'pre_get_document_title', fn() => 'Delete Your Account — iKAN by Wugweb', 999 );
        add_filter( 'rank_math/frontend/title', fn() => 'Delete Your Account — iKAN by Wugweb', 999 );
      } elseif ( in_array( $req_path, [ 'delete-data', 'delete-user-data', 'delete-content' ], true ) ) {
        add_filter( 'pre_get_document_title', fn() => 'Delete Your User Data — iKAN by Wugweb', 999 );
        add_filter( 'rank_math/frontend/title', fn() => 'Delete Your User Data — iKAN by Wugweb', 999 );
      }
      status_header( 200 );
      load_template( $tpl );
      exit;
    }
  }
}, 1 );

// Prevent WordPress from canonical-redirecting alias paths away (e.g. /about/ to /about-us/, /org/ to another page)
add_filter( 'redirect_canonical', function( $redirect_url, $requested_url ) {
  $path = trim( parse_url( $requested_url, PHP_URL_PATH ), '/' );
  $prevent_redirect = [
    'about', 'about-us', 'service', 'services', 'resource', 'resources',
    'article', 'articles', 'assessment', 'assessments', 'equip', 'equip-programs',
    'program', 'programs', 'consult', 'consultation', 'lets-talk',
    'burnout-cost-calculator', 'calculator', 'faq', 'faqs', 'org', 'organisation',
    'partner', 'partner/signup', 'partner/login', 'partner/onboarding',
    'corporate', 'corporate/signup', 'corporate/login',
    'login', 'signup', 'register', 'forgot-password', 'phone-login', 'join'
  ];
  if (
    in_array( $path, $prevent_redirect, true ) ||
    str_starts_with( $path, 'join/professional/' ) ||
    str_starts_with( $path, 'partner/' ) ||
    str_starts_with( $path, 'corporate/' ) ||
    str_starts_with( $path, 'org/' ) ||
    str_starts_with( $path, 'professional-application/' )
  ) {
    return false;
  }
  return $redirect_url;
}, 10, 2 );

// Helper to resolve current Vite production entry script
function get_vite_entry_script() {
  $assets = ikan_get_vite_assets();
  return $assets['js'];
}

// Helper to resolve current Vite production assets (JS and CSS)
function ikan_get_vite_assets() {
  $manifest_path = get_theme_file_path( 'assets/manifest.json' );
  if ( file_exists( $manifest_path ) ) {
    $manifest = json_decode( file_get_contents( $manifest_path ), true );
    if ( ! empty( $manifest['js'] ) && ! empty( $manifest['css'] ) ) {
      return $manifest;
    }
  }
  return [
    'js'  => '/assets/index-BN9O1lzE.js',
    'css' => '/assets/index-_0EzZI--.css',
  ];
}

// Route blog archive, single post, and custom page requests to dedicated PHP templates
add_filter( 'template_include', function( $template ) {
  $req_path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

  // Serve root /favicon.svg for React SPA header logo parity
  if ( 'favicon.svg' === $req_path ) {
    $fav = get_template_directory() . '/assets/favicon.svg';
    if ( ! file_exists( $fav ) ) {
      $fav = get_template_directory() . '/assets/img/favicon.svg';
    }
    if ( file_exists( $fav ) ) {
      status_header( 200 );
      header( 'Content-Type: image/svg+xml; charset=utf-8' );
      header( 'Cache-Control: public, max-age=86400' );
      readfile( $fav );
      exit;
    }
  }

  // 1. Corporate Routes: linear flow ONLY (/corporate, /corporate/signup, /corporate/login, /corporate/@company/dashboard)
  if (
    $req_path === 'corporate/signup' || str_starts_with( $req_path, 'corporate/signup/' ) ||
    $req_path === 'corporate/login' || str_starts_with( $req_path, 'corporate/login/' )
  ) {
    return get_template_directory() . '/corporate-account.php';
  }
  if ( $req_path === 'corporate/burnout-cost-calculator' ) {
    return get_template_directory() . '/burnout-cost-calculator.php';
  }
  if ( $req_path === 'corporate' ) {
    return get_template_directory() . '/corporate-join.php';
  }
  if ( $req_path === 'corporate/onboarding' || str_starts_with( $req_path, 'corporate/onboarding/' ) ) {
    return get_template_directory() . '/corporate-onboarding.php';
  }
  if ( preg_match( '#^corporate/@([a-zA-Z0-9._-]+)/(dashboard|people|profile|settings)/?$#', $req_path ) ) {
    return get_template_directory() . '/org.php';
  }

  // 2. Partner Routes: linear flow ONLY (/partner, /partner/signup, /partner/login, /partner/onboarding)
  if (
    $req_path === 'partner/login' || str_starts_with( $req_path, 'partner/login/' ) ||
    $req_path === 'partner/signup' || str_starts_with( $req_path, 'partner/signup/' )
  ) {
    return get_template_directory() . '/partner-account.php';
  }
  if (
    $req_path === 'partner' ||
    $req_path === 'partner/onboarding' || str_starts_with( $req_path, 'partner/onboarding/' )
  ) {
    return get_template_directory() . '/partner.php';
  }
  if ( str_starts_with( $req_path, 'get-started' ) || $req_path === 'splash' ) {
    $onboard_file = get_template_directory() . '/onboarding.php';
    if ( file_exists( $onboard_file ) ) return $onboard_file;
  }

  // Explicit URL alias to template map for 100% URL parity
  $alias_map = [
    'about'                    => 'about-us.php',
    'about-us'                 => 'about-us.php',
    'service'                  => 'services.php',
    'services'                 => 'services.php',
    'resource'                 => 'resources.php',
    'resources'                => 'resources.php',
    'article'                  => 'resources.php',
    'articles'                 => 'resources.php',
    'assessment'               => 'assessments.php',
    'assessments'              => 'assessments.php',
    'equip'                    => 'equip-programs.php',
    'equip-programs'           => 'equip-programs.php',
    'program'                  => 'equip-programs.php',
    'programs'                 => 'equip-programs.php',
    'corporate/burnout-cost-calculator' => 'burnout-cost-calculator.php',
    'lets-talk'                => 'contact-us.php',
    'faq'                      => 'faq.php',
    'faqs'                     => 'faq.php',
    'consult'                  => 'consultation.php',
    'consultation'             => 'consultation.php',
    'corporate'                => 'corporate-join.php',
    'corporate/signup'         => 'corporate-account.php',
    'corporate/login'          => 'corporate-account.php',
    'privacy'                  => 'privacy-policy.php',
    'privacy-policy'           => 'privacy-policy.php',
    'terms'                    => 'terms-of-use.php',
    'terms-of-use'             => 'terms-of-use.php',
    'cancellation'             => 'cancellation-policy.php',
    'cancellation-policy'      => 'cancellation-policy.php',
    'return-policy'            => 'return-policy.php',
    'returns'                  => 'return-policy.php',
    'workplace-privacy'        => 'workplace-privacy.php',
    'delete-account'           => 'delete-account.php',
    'account-deletion'         => 'delete-account.php',
    'delete-data'              => 'delete-data.php',
    'delete-user-data'         => 'delete-data.php',
    'delete-content'           => 'delete-data.php',
    'join'                     => 'template-auth.php',
    'partner'                  => 'partner.php',
    'partner/onboarding'       => 'partner.php',
    'partner/signup'           => 'partner-account.php',
    'partner/login'            => 'partner-account.php',
  ];

  if ( isset( $alias_map[ $req_path ] ) ) {
    $mapped_file = get_template_directory() . '/' . $alias_map[ $req_path ];
    if ( file_exists( $mapped_file ) ) {
      return $mapped_file;
    }
  }

  if ( is_front_page() ) {
    $front = get_template_directory() . '/front-page.php';
    if ( file_exists( $front ) ) {
      return $front;
    }
  }

  if ( is_home() || is_page( 'resources' ) ) {
    $php_file = get_template_directory() . '/resources.php';
    if ( file_exists( $php_file ) ) {
      return $php_file;
    }
  }

  if ( is_singular( 'post' ) ) {
    $php_file = get_template_directory() . '/single.php';
    if ( file_exists( $php_file ) ) {
      return $php_file;
    }
  }

  if ( is_page() ) {
    $post_slug = get_post_field( 'post_name', get_post() );
    if ( isset( $alias_map[ $post_slug ] ) ) {
      $mapped_file = get_template_directory() . '/' . $alias_map[ $post_slug ];
      if ( file_exists( $mapped_file ) ) {
        return $mapped_file;
      }
    }
    $page_file = get_template_directory() . '/' . $post_slug . '.php';
    if ( $post_slug && file_exists( $page_file ) ) {
      return $page_file;
    }
  }

  // Fallback for direct path match to template file (e.g. /assessments, /services, /equip-programs)
  if ( $req_path && ! str_contains( $req_path, '/' ) ) {
    $direct_file = get_template_directory() . '/' . $req_path . '.php';
    if ( file_exists( $direct_file ) ) {
      return $direct_file;
    }
  }

  return $template;
}, 99 );

/**
 * Render Art SVG for a resource
 * Uses 1:1 exported SVGs from ikan2/src/components/art.tsx
 */
function ikan_render_art_svg( $art, $class = '' ) {
  static $svg_map = null;
  static $counter = 0;
  if ( $svg_map === null ) {
    $file = get_template_directory() . '/assets/art-svgs.json';
    if ( file_exists( $file ) ) {
      $svg_map = json_decode( file_get_contents( $file ), true );
    }
    if ( ! is_array( $svg_map ) ) {
      $svg_map = [];
    }
  }

  $counter++;
  $id = 'art_' . $counter . '_' . wp_generate_password( 6, false, false );
  $template = $svg_map[ $art ] ?? ( $svg_map['checkup'] ?? '' );

  if ( empty( $template ) ) {
    return '<div class="w-full h-full bg-secondary"></div>';
  }

  $svg = str_replace( '{ID}', $id, $template );
  if ( ! empty( $class ) ) {
    $svg = str_replace( 'class="block h-full w-full"', 'class="block h-full w-full ' . esc_attr( $class ) . '"', $svg );
  }

  return $svg;
}

/**
 * Resolves authentic cover image URL for a resource post.
 * Checks post thumbnail, poster metadata, title-matched cover in assets/resources/covers,
 * and audio/video posters in assets/resources.
 */
function ikan_get_resource_cover_url( $post_id ) {
  if ( has_post_thumbnail( $post_id ) ) {
    $thumb = get_the_post_thumbnail_url( $post_id, 'large' );
    if ( $thumb ) return $thumb;
  }

  $poster = get_post_meta( $post_id, 'poster', true );
  if ( $poster ) {
    $theme_poster = 'assets/' . ltrim( $poster, '/' );
    if ( file_exists( get_template_directory() . '/' . $theme_poster ) ) {
      return get_theme_file_uri( $theme_poster );
    }
  }

  $title = get_the_title( $post_id );
  $words = preg_split( '/[^a-zA-Z0-9]+/', strtolower( $title ), -1, PREG_SPLIT_NO_EMPTY );
  $covers_dir = get_template_directory() . '/assets/resources/covers';
  if ( is_dir( $covers_dir ) ) {
    $best_match = null;
    $best_score = 0;
    foreach ( scandir( $covers_dir ) as $f ) {
      if ( $f === '.' || $f === '..' ) continue;
      $f_words = preg_split( '/[^a-zA-Z0-9]+/', strtolower( $f ), -1, PREG_SPLIT_NO_EMPTY );
      $intersect = array_intersect( $words, $f_words );
      $score = count( $intersect );
      if ( $score > $best_score && $score >= 2 ) {
        $best_score = $score;
        $best_match = $f;
      }
    }
    if ( $best_match ) {
      return get_theme_file_uri( 'assets/resources/covers/' . $best_match );
    }
  }

  return get_theme_file_uri( 'assets/img/photo-1758272422634-e8ed8e252a14' );
}

/**
 * Resolves rich metadata, clinical credentials, source attributions,
 * and assessment links for a resource post.
 */
function ikan_get_resource_extra_meta( $post_id ) {
  static $resources_cache = null;
  if ( $resources_cache === null ) {
    $resources_cache = [];
    $json_file = get_template_directory() . '/assets/resources.json';
    if ( file_exists( $json_file ) ) {
      $decoded = json_decode( file_get_contents( $json_file ), true );
      if ( is_array( $decoded ) ) {
        foreach ( $decoded as $item ) {
          if ( ! empty( $item['slug'] ) ) {
            $resources_cache[ sanitize_title( $item['slug'] ) ] = $item;
          }
          if ( ! empty( $item['id'] ) ) {
            $resources_cache[ $item['id'] ] = $item;
          }
        }
      }
    }
  }

  $post = get_post( $post_id );
  $slug = $post ? $post->post_name : '';
  $json_meta = $resources_cache[ $slug ] ?? $resources_cache[ 'resource-' . $slug ] ?? [];

  $medium = get_post_meta( $post_id, 'medium', true ) ?: ( $json_meta['medium'] ?? 'article' );
  $minutes = intval( get_post_meta( $post_id, 'minutes', true ) ?: ( $json_meta['minutes'] ?? 5 ) );
  if ( ! $minutes && $post && ! empty( $post->post_content ) ) {
    $word_count = str_word_count( wp_strip_all_tags( $post->post_content ) );
    $minutes = max( 1, (int) ceil( $word_count / 200 ) );
  }

  $author = '';
  if ( $post && $post->post_author ) {
    $author_user = get_userdata( $post->post_author );
    if ( $author_user && ! empty( $author_user->display_name ) ) {
      $author = $author_user->display_name;
    }
  }
  if ( empty( $author ) ) {
    $author = $json_meta['author'] ?? 'Vedanshu';
  }

  $art = $json_meta['art'] ?? 'checkup';

  $source = ! empty( $json_meta['source'] ) ? $json_meta['source'] : null;
  $assessment = ! empty( $json_meta['assessment'] ) ? $json_meta['assessment'] : null;
  $assessmentRole = ! empty( $json_meta['assessmentRole'] ) ? $json_meta['assessmentRole'] : 'explains';
  $programme = ! empty( $json_meta['programme'] ) ? $json_meta['programme'] : null;
  $journal = ! empty( $json_meta['journal'] );
  $consult = ! empty( $json_meta['consult'] );

  // Map assessment details if present
  $assessment_details = null;
  if ( $assessment ) {
    $assessment_map = [
      'unsure-or-general-concern' => [
        'name' => 'WHO-5 Well-Being Index',
        'title' => 'WHO-5 Well-Being Index',
        'slug' => 'unsure-or-general-concern',
        'questions' => 5,
        'minutes' => 3,
        'category' => 'General Wellness',
      ],
      'feeling-overwhelmed-and-anxious' => [
        'name' => 'GAD-7 Anxiety Screener',
        'title' => 'Generalized Anxiety Disorder-7',
        'slug' => 'feeling-overwhelmed-and-anxious',
        'questions' => 7,
        'minutes' => 4,
        'category' => 'Anxiety & Panic',
      ],
      'feeling-depressed-and-hopeless' => [
        'name' => 'PHQ-9 Depression Screener',
        'title' => 'Patient Health Questionnaire-9',
        'slug' => 'feeling-depressed-and-hopeless',
        'questions' => 9,
        'minutes' => 5,
        'category' => 'Mood & Depression',
      ],
      'feeling-worried-and-stressed' => [
        'name' => 'PSS-10 Stress Scale',
        'title' => 'Perceived Stress Scale',
        'slug' => 'feeling-worried-and-stressed',
        'questions' => 10,
        'minutes' => 4,
        'category' => 'Stress & Overwhelm',
      ],
      'feeling-drained-and-burned-out' => [
        'name' => 'BAT-23 Burnout Assessment',
        'title' => 'Burnout Assessment Tool (BAT-23)',
        'slug' => 'feeling-drained-and-burned-out',
        'questions' => 23,
        'minutes' => 6,
        'category' => 'Workplace & Burnout',
      ],
      'struggling-to-balance-life' => [
        'name' => 'Workplace Stress Scale',
        'title' => 'Workplace Stress Scale',
        'slug' => 'struggling-to-balance-life',
        'questions' => 8,
        'minutes' => 4,
        'category' => 'Work-Life Balance',
      ],
      'struggling-with-quality-sleep' => [
        'name' => 'SCI Sleep Condition Indicator',
        'title' => 'Sleep Condition Indicator',
        'slug' => 'struggling-with-quality-sleep',
        'questions' => 8,
        'minutes' => 4,
        'category' => 'Sleep Health',
      ],
    ];
    $assessment_details = $assessment_map[ $assessment ] ?? [
      'name' => ucwords( str_replace( '-', ' ', $assessment ) ),
      'title' => ucwords( str_replace( '-', ' ', $assessment ) ),
      'slug' => $assessment,
      'questions' => 10,
      'minutes' => 5,
      'category' => 'Psychological Assessment',
    ];
  }

  // Map programme details if present
  $programme_details = null;
  if ( $programme ) {
    $prog_map = [
      'stress-buster' => [
        'title' => 'Stress Buster',
        'slug' => 'stress-buster',
        'duration' => '14 Days',
        'tagline' => 'Neurobiological and cognitive techniques to reset chronic stress activation.',
      ],
      'unburn' => [
        'title' => 'Unburn',
        'slug' => 'unburn',
        'duration' => '14 Days',
        'tagline' => 'Restore mental energy, cognitive boundaries, and intrinsic motivation.',
      ],
      'sleep-tight' => [
        'title' => 'Sleep Tight',
        'slug' => 'sleep-tight',
        'duration' => '14 Days',
        'tagline' => 'CBT-I based sleep restriction, stimulus control, and circadian alignment.',
      ],
    ];
    $programme_details = $prog_map[ $programme ] ?? null;
  }

  // Tags & Labels
  $tags = wp_get_post_tags( $post_id, [ 'fields' => 'names' ] );
  if ( empty( $tags ) && ! empty( $json_meta['tags'] ) ) {
    $tags = $json_meta['tags'];
  } elseif ( empty( $tags ) && ! empty( $json_meta['category'] ) ) {
    $tags = [ $json_meta['category'], 'Mental Health', 'Evidence Based' ];
  }

  $labels = ! empty( $json_meta['labels'] ) ? $json_meta['labels'] : [];

  return [
    'medium'             => $medium,
    'minutes'            => $minutes,
    'author'             => $author,
    'author_role'        => 'Clinical Psychology & Behavioral Science',
    'source'             => $source,
    'assessment'         => $assessment_details,
    'assessmentRole'     => $assessmentRole,
    'programme'          => $programme_details,
    'journal'            => $journal,
    'consult'            => $consult,
    'art'                => $art,
    'tags'               => $tags,
    'labels'             => $labels,
    'reviewed_by'        => 'Dr. Divya Jain, Ph.D. & iKAN Advisory Board',
    'reviewed_role'      => 'Senior Consultant Psychologist, Fortis / iKAN Advisory Board',
    'review_standards'   => 'Reviewed against DSM-5 / ICD-11 diagnostic criteria & WHO guidelines',
  ];
}

// ── FluentCRM Profiling & Data Collection Engine (NO SUPABASE) ───────────────

/**
 * Get or create a FluentCRM list ID
 */
function ikan_fluentcrm_get_list_id( $title, $slug ) {
  if ( ! class_exists( '\FluentCrm\App\Models\Lists' ) ) return null;
  try {
    $item = \FluentCrm\App\Models\Lists::where( 'slug', $slug )->orWhere( 'title', $title )->first();
    if ( ! $item ) {
      $item = \FluentCrm\App\Models\Lists::create( [ 'title' => $title, 'slug' => $slug ] );
    }
    return $item ? (int) $item->id : null;
  } catch ( Throwable $e ) {
    return null;
  }
}

/**
 * Get or create a FluentCRM tag ID
 */
function ikan_fluentcrm_get_tag_id( $title, $slug ) {
  if ( ! class_exists( '\FluentCrm\App\Models\Tag' ) ) return null;
  try {
    $item = \FluentCrm\App\Models\Tag::where( 'slug', $slug )->orWhere( 'title', $title )->first();
    if ( ! $item ) {
      $item = \FluentCrm\App\Models\Tag::create( [ 'title' => $title, 'slug' => $slug ] );
    }
    return $item ? (int) $item->id : null;
  } catch ( Throwable $e ) {
    return null;
  }
}

/**
 * Add a note to a FluentCRM subscriber
 */
function ikan_fluentcrm_add_note( $subscriber_id, $title, $description ) {
  global $wpdb;
  $table = $wpdb->prefix . 'fc_subscriber_notes';
  if ( $wpdb->get_var( "SHOW TABLES LIKE '$table'" ) === $table ) {
    $wpdb->insert( $table, [
      'subscriber_id' => $subscriber_id,
      'title'         => sanitize_text_field( $title ),
      'description'   => wp_kses_post( $description ),
      'type'          => 'note',
      'status'        => 'open',
      'created_at'    => current_time( 'mysql' ),
      'updated_at'    => current_time( 'mysql' ),
    ] );
  }
}

/**
 * Collect IP, Clarity ID, GA Client ID, Referrer, Landing Page, UTMs, IST Timestamp & User Type.
 */
function ikan_collect_attribution_context( string $email = '', string $default_user_type = 'customer' ): array {
  $ip = '';
  foreach ( [ 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' ] as $h ) {
    if ( ! empty( $_SERVER[ $h ] ) ) {
      $raw = explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $h ] ) ) )[0];
      $ip  = trim( $raw );
      if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
        break;
      }
      $ip = '';
    }
  }

  $clarity_raw = sanitize_text_field( wp_unslash( $_COOKIE['_clck'] ?? $_POST['clarity_id'] ?? '' ) );
  $clarity_id  = $clarity_raw ? explode( '|', $clarity_raw )[0] : '';

  $ga_raw       = sanitize_text_field( wp_unslash( $_COOKIE['_ga'] ?? $_POST['ga_client_id'] ?? '' ) );
  $ga_client_id = $ga_raw ? preg_replace( '/^GA\d+\.\d+\./', '', $ga_raw ) : '';

  $referrer = sanitize_text_field( wp_unslash( $_COOKIE['ikan_referrer'] ?? $_SERVER['HTTP_REFERER'] ?? '' ) );
  $landing  = sanitize_text_field( wp_unslash( $_COOKIE['ikan_landing'] ?? '' ) );

  $utm = [];
  foreach ( [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content' ] as $u ) {
    $val = sanitize_text_field( wp_unslash( $_GET[ $u ] ?? $_POST[ $u ] ?? $_COOKIE[ 'ikan_' . $u ] ?? '' ) );
    if ( '' !== $val ) {
      $utm[ $u ] = $val;
    }
  }

  $em_lower = strtolower( trim( $email ) );
  $is_tester = (
    str_ends_with( $em_lower, '@wugweb.com' ) ||
    in_array( $em_lower, [ 'demo@ikanhealth.in', 'test@ikanhealth.in' ], true ) ||
    str_starts_with( $em_lower, 'qa-' ) ||
    str_contains( $em_lower, '+test@' )
  );
  $user_type = $is_tester ? 'tester' : ( in_array( $default_user_type, [ 'customer', 'partner', 'org_user', 'tester' ], true ) ? $default_user_type : 'customer' );

  try {
    $dt  = new DateTime( 'now', new DateTimeZone( 'Asia/Kolkata' ) );
    $ist = $dt->format( 'Y-m-d H:i:s T' );
  } catch ( Throwable $e ) {
    $ist = current_time( 'mysql' );
  }

  return [
    'ip'        => $ip,
    'user_type' => $user_type,
    'custom'    => array_filter( array_merge( [
      'user_type'        => $user_type,
      'last_ip_address'  => $ip,
      'clarity_id'       => $clarity_id,
      'ga_client_id'     => $ga_client_id,
      'referrer_url'     => substr( $referrer, 0, 255 ),
      'landing_page_url' => substr( $landing, 0, 255 ),
      'last_user_agent'  => substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ?? '' ) ), 0, 250 ),
      'time_zone'        => 'Asia/Kolkata',
      'submitted_at_ist' => $ist,
    ], $utm ), static function( $v ) {
      return '' !== $v && null !== $v;
    } ),
  ];
}

/**
 * Ingest or update a contact in FluentCRM with rich profiling
 */
function ikan_record_lead_in_fluentcrm( $data ) {
  if ( ! function_exists( 'FluentCrmApi' ) ) return false;

  $email = sanitize_email( $data['email'] ?? '' );
  if ( ! is_email( $email ) ) return false;

  $ctx        = ikan_collect_attribution_context( $email, (string) ( $data['user_type'] ?? 'customer' ) );
  $user_type  = $ctx['user_type'];
  $full_name  = trim( sanitize_text_field( $data['name'] ?? '' ) );
  $name_parts = preg_split( '/\s+/', $full_name, 2 );
  $first_name = $name_parts[0] ?? $full_name;
  $last_name  = $name_parts[1] ?? '';
  $list_slug = $data['list_slug'] ?? 'contact-enquiries';
  $list_title = $data['list_title'] ?? 'Website Contact Enquiries';
  $tag_slug = $data['tag_slug'] ?? 'contact-form';
  $tag_title = $data['tag_title'] ?? 'Contact Form';

  $list_id      = ikan_fluentcrm_get_list_id( $list_title, $list_slug );
  $tag_id       = ikan_fluentcrm_get_tag_id( $tag_title, $tag_slug );
  $type_tag_map = [
    'customer' => [ 'role-app-user',  'App User' ],
    'member'   => [ 'role-app-user',  'App User' ],
    'partner'  => [ 'role-partner',   'Partner' ],
    'org_user' => [ 'role-corporate', 'Corporate' ],
    'tester'   => [ 'role-tester',    'Tester' ],
  ];
  $type_tag_info = $type_tag_map[ $user_type ] ?? $type_tag_map['customer'];
  $type_tag_id   = ikan_fluentcrm_get_tag_id( $type_tag_info[1], $type_tag_info[0] );

  try {
    $contactApi = FluentCrmApi( 'contacts' );
    $contact_data = [
      'email'      => $email,
      'first_name' => $first_name,
      'status'     => 'subscribed',
      'source'     => 'iKAN Web PWA',
    ];
    if ( '' !== $last_name ) {
      $contact_data['last_name'] = $last_name;
    }
    if ( '' !== $ctx['ip'] ) {
      $contact_data['ip'] = $ctx['ip'];
    }

    if ( ! empty( $data['phone'] ) )       $contact_data['phone']       = sanitize_text_field( $data['phone'] );
    if ( ! empty( $data['city'] ) )        $contact_data['city']        = sanitize_text_field( $data['city'] );
    if ( ! empty( $data['postal_code'] ) ) $contact_data['postal_code'] = sanitize_text_field( $data['postal_code'] );

    $merged_custom = array_merge( $ctx['custom'], (array) ( $data['custom_values'] ?? [] ) );
    $contact_data['custom_values'] = array_filter( $merged_custom, static function( $v ) {
      return '' !== $v && null !== $v;
    } );

    if ( $list_id ) $contact_data['lists'] = [ $list_id ];
    $tags = array_values( array_filter( [ $tag_id, $type_tag_id ] ) );
    if ( ! empty( $tags ) ) $contact_data['tags'] = $tags;

    $contact = $contactApi->createOrUpdate( $contact_data );
    $sub_id = is_object( $contact ) ? $contact->id : ( $contact['id'] ?? null );

    if ( $sub_id && ! empty( $data['meta'] ) && is_array( $data['meta'] ) ) {
      global $wpdb;
      $meta_table = $wpdb->prefix . 'fc_subscriber_meta';
      foreach ( $data['meta'] as $mk => $mv ) {
        $meta_key = sanitize_key( $mk );
        $meta_val = is_array( $mv ) ? json_encode( $mv ) : (string) $mv;
        $existing = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$meta_table} WHERE subscriber_id = %d AND `key` = %s LIMIT 1", $sub_id, $meta_key ) );
        if ( $existing ) {
          $wpdb->update( $meta_table, [ 'value' => $meta_val, 'updated_at' => current_time( 'mysql' ) ], [ 'id' => $existing ] );
        } else {
          $wpdb->insert( $meta_table, [
            'subscriber_id' => $sub_id,
            'key'           => $meta_key,
            'value'         => $meta_val,
            'object_type'   => 'option',
            'created_at'    => current_time( 'mysql' ),
            'updated_at'    => current_time( 'mysql' ),
          ] );
        }
      }
    }

    if ( $sub_id && ! empty( $data['note_title'] ) ) {
      ikan_fluentcrm_add_note( $sub_id, $data['note_title'], $data['note_desc'] ?? '' );
    }

    return true;
  } catch ( Throwable $e ) {
    error_log( 'FluentCRM record lead error: ' . $e->getMessage() );
    return false;
  }
}

// ── Form AJAX Handlers ────────────────────────────────────────────────────────

// 1. Contact Form Submit
function ikan_handle_ajax_contact() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );

  $name = trim( sanitize_text_field( $_POST['name'] ?? '' ) );
  $email = trim( sanitize_email( $_POST['email'] ?? '' ) );
  $subject = trim( sanitize_text_field( $_POST['subject'] ?? 'General enquiry' ) );
  $message = trim( sanitize_textarea_field( $_POST['message'] ?? '' ) );

  $errors = [];
  if ( empty( $name ) || strlen( $name ) < 2 ) {
    $errors['name'] = 'Please enter your full name.';
  }
  if ( empty( $email ) || ! is_email( $email ) ) {
    $errors['email'] = 'Please enter a valid email address.';
  }
  if ( empty( $message ) || strlen( $message ) < 10 ) {
    $errors['message'] = 'Please write a little more so we can help (10 characters or more).';
  }

  if ( ! empty( $errors ) ) {
    wp_send_json_error( [ 'errors' => $errors ] );
    return;
  }

  $note_desc = "<strong>Subject:</strong> " . esc_html( $subject ) . "<br><br><strong>Message:</strong><br>" . nl2br( esc_html( $message ) );

  // 1. Insert into Fluent Forms Submissions + Entry Details (Form ID 1)
  $parts = explode( ' ', $name, 2 );
  $first_name = $parts[0] ?? $name;
  $last_name  = $parts[1] ?? '';
  $ff_payload = [
    'names' => [
      'first_name' => $first_name,
      'last_name'  => $last_name,
    ],
    'email'   => $email,
    'subject' => $subject,
    'message' => $message,
  ];
  $flat_fields = [
    'first_name' => $first_name,
    'last_name'  => $last_name,
    'email'      => $email,
    'subject'    => $subject,
    'message'    => $message,
  ];
  $is_consultation = ( stripos( $subject, 'Consultation' ) !== false );
  $source_url = $is_consultation ? home_url( '/consultation/' ) : home_url( '/lets-talk/' );
  ikan_insert_fluentform_submission( 1, $flat_fields, $source_url, $ff_payload );

  $is_pilot = ( str_starts_with( $subject, 'Pilot enquiry' ) || str_starts_with( $subject, 'Pilot' ) );

  $recorded = ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name,
    'user_type'     => $is_pilot ? 'org_user' : 'customer',
    'list_slug'     => $is_pilot ? 'pilot-leads' : ( $is_consultation ? 'consultation-waitlist' : 'contact-enquiries' ),
    'list_title'    => $is_pilot ? 'Workplace Pilot Enquiries' : ( $is_consultation ? 'Consultation Waitlist' : 'Website Contact Enquiries' ),
    'tag_slug'      => $is_pilot ? 'pilot-enquiry' : ( $is_consultation ? 'consultation-waitlist' : 'contact-form' ),
    'tag_title'     => $is_pilot ? 'Pilot Enquiry' : ( $is_consultation ? 'Consultation Waitlist' : 'Contact Form' ),
    'note_title'    => ( $is_pilot ? 'Workplace Pilot Lead: ' : ( $is_consultation ? 'Consultation Interest: ' : 'Website Message: ' ) ) . $subject,
    'note_desc'     => $note_desc,
    'custom_values' => [
      'contact_subject' => $subject,
      'contact_message' => $message,
    ],
  ] );

  // 3. Post to Supabase ikan2_contact_messages table (triggers team email alert)
  wp_remote_post( 'https://jpfvoevxegnknxoqmwye.supabase.co/rest/v1/ikan2_contact_messages', [
    'headers' => [
      'apikey'        => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImpwZnZvZXZ4ZWdua254b3Ftd3llIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTgxMjIyNDIsImV4cCI6MjA3MzY5ODI0Mn0.VGYSE8LqBEggrQcUHJH9NcvursaoNfQK9K8-ESCo-rc',
      'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImpwZnZvZXZ4ZWdua254b3Ftd3llIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTgxMjIyNDIsImV4cCI6MjA3MzY5ODI0Mn0.VGYSE8LqBEggrQcUHJH9NcvursaoNfQK9K8-ESCo-rc',
      'Content-Type'  => 'application/json',
      'Prefer'        => 'return=minimal',
    ],
    'body'    => json_encode([
      'name'    => $name,
      'email'   => $email,
      'subject' => $subject,
      'message' => $message,
      'source'  => 'website',
    ]),
    'timeout' => 5,
  ]);

  wp_send_json_success( [
    'message' => 'Message sent. We’ll reply to ' . esc_html( $email ) . ' within 24 hours.',
    'email'   => $email,
  ] );
}
add_action( 'wp_ajax_ikan_contact_submit', 'ikan_handle_ajax_contact' );
add_action( 'wp_ajax_nopriv_ikan_contact_submit', 'ikan_handle_ajax_contact' );

// 2. Org / Workplace Demo Inquiry Submit
function ikan_handle_ajax_org_inquiry() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );

  $name = trim( sanitize_text_field( $_POST['name'] ?? '' ) );
  $email = trim( sanitize_email( $_POST['email'] ?? '' ) );
  $company = trim( sanitize_text_field( $_POST['company'] ?? '' ) );
  $team_size = trim( sanitize_text_field( $_POST['team_size'] ?? '51-200' ) );
  $phone = trim( sanitize_text_field( $_POST['phone'] ?? '' ) );
  $role = trim( sanitize_text_field( $_POST['role'] ?? '' ) );
  $message = trim( sanitize_textarea_field( $_POST['message'] ?? '' ) );

  $errors = [];
  if ( empty( $name ) || strlen( $name ) < 2 ) {
    $errors['name'] = 'Please enter your name.';
  }
  if ( empty( $email ) || ! is_email( $email ) ) {
    $errors['email'] = 'Please enter your work email.';
  }
  if ( empty( $company ) ) {
    $errors['company'] = 'Please enter your company or organisation name.';
  }

  if ( ! empty( $errors ) ) {
    wp_send_json_error( [ 'errors' => $errors ] );
    return;
  }

  $note_desc = "<strong>Company:</strong> " . esc_html( $company ) . "<br><strong>Team Size:</strong> " . esc_html( $team_size ) . "<br><br><strong>Goals / Requirements:</strong><br>" . nl2br( esc_html( $message ) );

  $org_flat = [
    'full_name'    => $name,
    'email'        => $email,
    'company_name' => $company,
    'team_size'    => $team_size,
    'phone'        => $phone,
    'role'         => $role,
    'message'      => $message ?: 'Requested pilot/demo for ' . $company,
  ];
  $org_form_id = 1;
  if ( function_exists( 'wpFluent' ) ) {
    try {
      $has_form6 = (bool) wpFluent()->table( 'fluentform_forms' )->where( 'id', 6 )->first();
      if ( $has_form6 ) {
        $org_form_id = 6;
      }
    } catch ( Throwable $e ) {}
  }
  $parts = explode( ' ', $name, 2 );
  $ff_override = ( 1 === $org_form_id ) ? [
    'names'   => [ 'first_name' => $parts[0] ?? $name, 'last_name' => $parts[1] ?? '' ],
    'email'   => $email,
    'subject' => 'Org Demo Request: ' . $company . ' (' . $team_size . ' members)',
    'message' => $org_flat['message'],
  ] : $org_flat;
  ikan_insert_fluentform_submission( $org_form_id, $org_flat, home_url( '/corporate/join/' ), $ff_override );

  $contact = ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name,
    'phone'         => $phone,
    'user_type'     => 'org_user',
    'list_slug'     => 'org-leads',
    'list_title'    => 'Workplace & Org Leads',
    'tag_slug'      => 'org-lead',
    'tag_title'     => 'Org Lead',
    'note_title'    => 'Organisation Demo Inquiry — ' . $company,
    'note_desc'     => $note_desc,
    'custom_values' => [
      'org_company'   => $company,
      'org_team_size' => $team_size,
      'org_role'      => $role,
    ],
  ] );
  ikan_sync_fluentcrm_company( $company, $contact, [ 'email' => $email, 'employees_number' => $team_size ] );

  wp_send_json_success( [
    'message' => 'Thank you! Our workplace mental health lead will reach out to ' . esc_html( $email ) . ' to tailor your demo and pilot.',
    'email'   => $email,
  ] );
}
add_action( 'wp_ajax_ikan_org_inquiry', 'ikan_handle_ajax_org_inquiry' );
add_action( 'wp_ajax_nopriv_ikan_org_inquiry', 'ikan_handle_ajax_org_inquiry' );

// 3. Newsletter Subscription Submit
function ikan_handle_ajax_newsletter() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );

  $email = trim( sanitize_email( $_POST['email'] ?? '' ) );
  if ( empty( $email ) || ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    return;
  }

  // Insert into Fluent Forms Submissions + Entry Details (Form ID 2 - Subscription Form)
  ikan_insert_fluentform_submission( 2, [ 'email' => $email ], home_url( '/' ) );

  ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'list_slug'     => 'newsletter-subscribers',
    'list_title'    => 'Newsletter Subscribers',
    'tag_slug'      => 'newsletter',
    'tag_title'     => 'Newsletter',
    'note_title'    => 'Newsletter Opt-in',
    'note_desc'     => 'User subscribed to iKAN mental wellness insights on ' . current_time( 'mysql' ),
    'custom_values' => [
      'newsletter_subscribed_at' => current_time( 'mysql' ),
    ],
  ] );

  wp_send_json_success( [
    'message' => 'Thank you! You are now subscribed to iKAN wellness insights.',
  ] );
}
add_action( 'wp_ajax_ikan_newsletter_submit', 'ikan_handle_ajax_newsletter' );
add_action( 'wp_ajax_nopriv_ikan_newsletter_submit', 'ikan_handle_ajax_newsletter' );

// ── Burnout Cost Calculator Lead Submission Handler ─────────────────
function ikan_handle_ajax_burnout_lead() {
  $name = sanitize_text_field( $_POST['name'] ?? '' );
  $email = sanitize_email( $_POST['email'] ?? '' );
  $company = sanitize_text_field( $_POST['company'] ?? '' );
  $role = sanitize_text_field( $_POST['role'] ?? '' );
  $note = sanitize_textarea_field( $_POST['note'] ?? '' );
  $phone = sanitize_text_field( $_POST['phone'] ?? '' );
  $cost = sanitize_text_field( $_POST['calculated_cost'] ?? '' );
  $lost_days = sanitize_text_field( $_POST['lost_days'] ?? '' );
  $sector = sanitize_text_field( $_POST['sector'] ?? '' );
  $team_size = intval( $_POST['team_size'] ?? 0 );

  if ( empty( $email ) || ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'Please enter a valid work email.' ] );
    return;
  }

  $payload = [
    'full_name'       => $name,
    'email'           => $email,
    'company_name'    => $company,
    'team_size'       => $team_size ? (string) $team_size : '',
    'phone'           => $phone,
    'calculated_cost' => $cost,
    'lost_days'       => $lost_days,
    'role'            => $role,
    'sector'          => $sector,
    'note'            => $note,
  ];

  ikan_insert_fluentform_submission( 3, $payload, home_url( '/corporate/burnout-cost-calculator/' ) );

  ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name,
    'phone'         => $phone,
    'user_type'     => 'org_user',
    'list_slug'     => 'burnout-leads',
    'list_title'    => 'Burnout Calculator Leads',
    'tag_slug'      => 'burnout-calculator',
    'tag_title'     => 'Burnout Calculator',
    'note_title'    => 'Burnout Estimate: ' . ( $cost ?: 'Calculated' ),
    'note_desc'     => sprintf( "Company: %s\nRole: %s\nTeam Size: %d\nSector: %s\nLost Days: %s\nNote: %s", $company, $role, $team_size, $sector, $lost_days, $note ),
    'custom_values' => [
      'org_company'            => $company,
      'org_team_size'          => $team_size ? (string) $team_size : '',
      'org_role'               => $role,
      'burnout_estimated_cost' => $cost,
      'burnout_lost_days'      => $lost_days,
      'burnout_sector'         => $sector,
    ],
  ] );

  wp_send_json_success( [
    'message' => 'Thanks' . ( $name ? ', ' . esc_html( explode( ' ', $name )[0] ) : '' ) . '. Your request is with us. We reply within 24 hours to ' . esc_html( $email ) . '.',
  ] );
}
add_action( 'wp_ajax_ikan_submit_burnout_lead', 'ikan_handle_ajax_burnout_lead' );
add_action( 'wp_ajax_nopriv_ikan_submit_burnout_lead', 'ikan_handle_ajax_burnout_lead' );

// ── Partner Onboarding Application Submission Handler ──────────────
function ikan_handle_ajax_partner_application() {
  if ( ! Ikan_Partner_CRM::within_rate_limit() ) {
    wp_send_json_error( [ 'message' => 'Too many applications from this connection. Please try again later.' ] );
    return;
  }
  $res = Ikan_Partner_CRM::save( wp_unslash( $_POST ), home_url( '/partner/onboarding/' ) );
  if ( is_wp_error( $res ) ) {
    wp_send_json_error( [ 'message' => $res->get_error_message() ] );
    return;
  }
  wp_send_json_success( [
    'message' => 'Thank you for applying to partner with iKAN. Our clinical team will verify your details and reply within 3–5 business days.',
  ] );
}
add_action( 'wp_ajax_ikan_submit_partner_application', 'ikan_handle_ajax_partner_application' );
add_action( 'wp_ajax_nopriv_ikan_submit_partner_application', 'ikan_handle_ajax_partner_application' );

// ── User Registration & Onboarding Submission Handler ───────────────
function ikan_handle_ajax_user_register() {
  $name = trim( sanitize_text_field( $_POST['full_name'] ?? '' ) );
  $email = trim( sanitize_email( $_POST['email'] ?? '' ) );
  $password = $_POST['password'] ?? '';
  $phone = trim( sanitize_text_field( $_POST['phone'] ?? '' ) );
  $focus_areas = isset( $_POST['focus_areas'] ) ? (array) $_POST['focus_areas'] : [];
  $focus_areas = array_map( 'sanitize_text_field', $focus_areas );

  if ( empty( $name ) ) {
    wp_send_json_error( [ 'message' => 'Please enter your full name.' ] );
    return;
  }
  if ( empty( $email ) || ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    return;
  }
  if ( empty( $password ) || strlen( $password ) < 8 ) {
    wp_send_json_error( [ 'message' => 'Password must be at least 8 characters long.' ] );
    return;
  }

  if ( ikan_portal_has_password( $email ) ) {
    wp_send_json_error( [ 'message' => 'An account with this email already exists. Please sign in.' ] );
    return;
  }

  // 1. Insert into Fluent Forms Submissions + Entry Details (Form ID 5)
  $focus_str = implode( ', ', $focus_areas );
  $payload = [
    'full_name'   => $name,
    'email'       => $email,
    'phone'       => $phone,
    'focus_areas' => $focus_str,
  ];

  ikan_insert_fluentform_submission( 5, $payload, home_url( '/signup/' ) );

  // 2. Insert / Update into FluentCRM (no wp_users record created)
  ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name,
    'phone'         => $phone,
    'user_type'     => 'member',
    'list_slug'     => 'members',
    'list_title'    => 'iKAN Members',
    'tag_slug'      => 'onboarding',
    'tag_title'     => 'Onboarding Completed',
    'note_title'    => 'New User Onboarding Registered',
    'note_desc'     => sprintf( "Phone: %s\nFocus Areas: %s", $phone, $focus_str ),
    'custom_values' => [
      'focus_areas'   => $focus_str,
      'member_since'  => current_time( 'Y-m-d' ),
      'auth_provider' => 'email',
      'last_seen_at'  => current_time( 'mysql' ),
    ],
  ] );
  ikan_set_portal_password( $email, $password );

  // 3. Issue signed FluentCRM portal session cookie
  ikan_set_portal_session( $email, 'member', '', true );

  wp_send_json_success([
    'message'  => 'Account created successfully! Welcome to iKAN.',
    'redirect' => home_url( '/assessments/' ),
  ]);
}
add_action( 'wp_ajax_ikan_user_register', 'ikan_handle_ajax_user_register' );
add_action( 'wp_ajax_nopriv_ikan_user_register', 'ikan_handle_ajax_user_register' );

// ── Partner Account Registration (separate from 11-step onboarding) ────────
function ikan_handle_ajax_partner_register() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $name     = trim( sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) ) );
  $email    = trim( sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ) );
  $phone    = trim( sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ) );
  $password = $_POST['password'] ?? '';

  if ( strlen( $name ) < 2 ) {
    wp_send_json_error( [ 'message' => 'Please enter your full name.' ] );
    return;
  }
  if ( ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    return;
  }
  if ( strlen( $password ) < 8 ) {
    wp_send_json_error( [ 'message' => 'Password must be at least 8 characters long.' ] );
    return;
  }
  if ( ikan_portal_has_password( $email ) ) {
    wp_send_json_error( [ 'message' => 'A partner account with this email already exists. Please sign in.' ] );
    return;
  }

  ikan_insert_fluentform_submission( 5, [
    'full_name'   => $name,
    'email'       => $email,
    'phone'       => $phone,
    'focus_areas' => 'Partner Account Signup',
  ], home_url( '/partner/signup/' ) );

  ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name,
    'phone'         => $phone,
    'user_type'     => 'partner',
    'list_slug'     => 'partner-applicants',
    'list_title'    => 'Partner Applicants',
    'tag_slug'      => 'partner-signup',
    'tag_title'     => 'Partner Account Created',
    'note_title'    => 'Partner Account Created',
    'note_desc'     => 'Partner registered account; redirected to complete 11-step profile.',
    'custom_values' => [
      'auth_provider' => 'email',
      'member_since'  => current_time( 'Y-m-d' ),
      'last_seen_at'  => current_time( 'mysql' ),
    ],
  ] );
  ikan_set_portal_password( $email, $password );

  $partner_handle = sanitize_title( current( explode( '@', $email ) ) ?: $name );
  ikan_set_portal_session( $email, 'partner', $partner_handle, true );

  wp_send_json_success( [
    'message'  => 'Partner account created! Opening your application...',
    'redirect' => home_url( '/partner/onboarding/' ),
  ] );
}
add_action( 'wp_ajax_ikan_partner_register', 'ikan_handle_ajax_partner_register' );
add_action( 'wp_ajax_nopriv_ikan_partner_register', 'ikan_handle_ajax_partner_register' );

// ── Organisation Account Registration ───────────────────────────────────────
function ikan_handle_ajax_org_register() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $name     = trim( sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) ) );
  $email    = trim( sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ) );
  $company  = trim( sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) ) );
  $team     = trim( sanitize_text_field( wp_unslash( $_POST['team_size'] ?? '51-200' ) ) );
  $password = $_POST['password'] ?? '';

  if ( strlen( $name ) < 2 ) {
    wp_send_json_error( [ 'message' => 'Please enter your full name.' ] );
    return;
  }
  if ( ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'Please enter a valid work email.' ] );
    return;
  }
  if ( strlen( $company ) < 2 ) {
    wp_send_json_error( [ 'message' => 'Please enter your organisation name.' ] );
    return;
  }
  if ( strlen( $password ) < 8 ) {
    wp_send_json_error( [ 'message' => 'Password must be at least 8 characters long.' ] );
    return;
  }
  if ( ikan_portal_has_password( $email ) ) {
    wp_send_json_error( [ 'message' => 'An account with this work email already exists. Please sign in.' ] );
    return;
  }

  $company_slug = strtolower( trim( preg_replace( '/[^a-zA-Z0-9._-]+/', '-', $company ), '-' ) ) ?: 'company';
  $dash_url = home_url( '/corporate/@' . $company_slug . '/dashboard' );

  $org_form_id = ( function_exists( 'wpFluent' ) && wpFluent()->table( 'fluentform_forms' )->where( 'id', 6 )->first() ) ? 6 : 1;
  ikan_insert_fluentform_submission( $org_form_id, [
    'full_name'    => $name,
    'email'        => $email,
    'company_name' => $company,
    'team_size'    => $team,
    'message'      => 'Organisation portal account created.',
  ], home_url( '/corporate/signup/' ) );

  $org_contact = ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name,
    'user_type'     => 'org_user',
    'list_slug'     => 'org-leads',
    'list_title'    => 'Workplace & Org Leads',
    'tag_slug'      => 'org-signup',
    'tag_title'     => 'Org Account Created',
    'note_title'    => 'Organisation Account Created — ' . $company,
    'note_desc'     => "Company: {$company}\nTeam Size: {$team}",
    'custom_values' => [
      'org_company'   => $company,
      'org_team_size' => $team,
      'auth_provider' => 'email',
      'member_since'  => current_time( 'Y-m-d' ),
      'last_seen_at'  => current_time( 'mysql' ),
    ],
  ] );
  ikan_sync_fluentcrm_company( $company, $org_contact, [ 'email' => $email, 'employees_number' => $team ] );
  ikan_set_portal_password( $email, $password );
  ikan_set_portal_session( $email, 'org', $company_slug, true );

  wp_send_json_success( [
    'message'  => 'Organisation account created! Opening company onboarding...',
    'redirect' => home_url( '/corporate/onboarding/' ),
  ] );
}
add_action( 'wp_ajax_ikan_org_register', 'ikan_handle_ajax_org_register' );
add_action( 'wp_ajax_nopriv_ikan_org_register', 'ikan_handle_ajax_org_register' );

// ── Corporate Onboarding Submission Handler (Form 6 + FluentCRM Company + Corporate User) ──
function ikan_handle_ajax_corporate_onboarding() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $sess = ikan_get_portal_session( 'org' );
  if ( ! $sess || empty( $sess['email'] ) ) {
    wp_send_json_error( [ 'message' => 'Session expired. Please sign in again.' ] );
    return;
  }
  $email    = (string) $sess['email'];
  $name     = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
  $company  = sanitize_text_field( wp_unslash( $_POST['org_company'] ?? '' ) );
  $team     = sanitize_text_field( wp_unslash( $_POST['org_team_size'] ?? '51-200' ) );
  $role     = sanitize_text_field( wp_unslash( $_POST['org_role'] ?? '' ) );
  $industry = sanitize_text_field( wp_unslash( $_POST['org_industry'] ?? '' ) );
  $city     = sanitize_text_field( wp_unslash( $_POST['org_city'] ?? '' ) );
  $website  = esc_url_raw( wp_unslash( $_POST['org_website'] ?? '' ) );
  $domains  = sanitize_text_field( wp_unslash( $_POST['org_allowed_domains'] ?? '' ) );
  $goals    = sanitize_textarea_field( wp_unslash( $_POST['wellbeing_goals'] ?? '' ) );

  if ( strlen( $company ) < 2 ) {
    wp_send_json_error( [ 'message' => 'Please enter your organisation name.' ] );
    return;
  }

  $company_slug = strtolower( trim( preg_replace( '/[^a-zA-Z0-9._-]+/', '-', $company ), '-' ) ) ?: 'company';
  $org_form_id  = ( function_exists( 'wpFluent' ) && wpFluent()->table( 'fluentform_forms' )->where( 'id', 6 )->first() ) ? 6 : 1;

  ikan_insert_fluentform_submission( $org_form_id, [
    'full_name'       => $name,
    'email'           => $email,
    'company_name'    => $company,
    'team_size'       => $team,
    'role'            => $role,
    'industry'        => $industry,
    'city'            => $city,
    'website'         => $website,
    'allowed_domains' => $domains,
    'message'         => $goals ?: 'Corporate onboarding completed',
  ], home_url( '/corporate/onboarding/' ) );

  $contact = ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name,
    'user_type'     => 'org_user',
    'list_slug'     => 'org-leads',
    'list_title'    => 'Workplace & Org Leads',
    'tag_slug'      => 'org-onboarded',
    'tag_title'     => 'Corporate Onboarded',
    'note_title'    => 'Corporate Onboarding Completed — ' . $company,
    'note_desc'     => "Role: {$role}\nIndustry: {$industry}\nCity: {$city}\nTeam Size: {$team}\nGoals: {$goals}",
    'custom_values' => [
      'org_company'         => $company,
      'org_team_size'       => $team,
      'org_role'            => $role,
      'org_allowed_domains' => $domains,
      'org_primary_contact' => $name,
      'last_seen_at'        => current_time( 'mysql' ),
    ],
  ] );
  ikan_sync_fluentcrm_company( $company, $contact, [
    'email'            => $email,
    'employees_number' => $team,
    'industry'         => $industry,
    'city'             => $city,
    'website'          => $website,
  ] );
  ikan_set_portal_session( $email, 'org', $company_slug, true );

  wp_send_json_success( [
    'message'  => 'Company onboarding saved! Opening your dashboard...',
    'redirect' => home_url( '/corporate/@' . $company_slug . '/dashboard' ),
  ] );
}
add_action( 'wp_ajax_ikan_corporate_onboarding', 'ikan_handle_ajax_corporate_onboarding' );
add_action( 'wp_ajax_nopriv_ikan_corporate_onboarding', 'ikan_handle_ajax_corporate_onboarding' );

// ── User Login Submission Handler ──────────────────────────────────
function ikan_handle_ajax_user_login() {
  $email = trim( sanitize_email( $_POST['email'] ?? '' ) );
  $password = $_POST['password'] ?? '';
  $remember = ! empty( $_POST['remember'] );

  if ( empty( $email ) || ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    return;
  }
  if ( empty( $password ) ) {
    wp_send_json_error( [ 'message' => 'Please enter your password.' ] );
    return;
  }

  $contact = ikan_verify_portal_password( $email, $password );
  if ( ! $contact ) {
    wp_send_json_error( [ 'message' => 'Invalid email or password. Please try again or reset your password.' ] );
    return;
  }

  ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $contact->full_name ?: $email,
    'custom_values' => [ 'last_seen_at' => current_time( 'mysql' ) ],
  ] );
  ikan_set_portal_session( $email, 'member', '', $remember );

  wp_send_json_success([
    'message'  => 'Welcome back, ' . esc_html( $contact->first_name ?: $contact->full_name ?: 'Member' ) . '!',
    'redirect' => home_url( '/assessments/' ),
  ]);
}
add_action( 'wp_ajax_ikan_user_login', 'ikan_handle_ajax_user_login' );
add_action( 'wp_ajax_nopriv_ikan_user_login', 'ikan_handle_ajax_user_login' );

// ── CORS & App API Bridge for ikan2 (https://app.ikanhealth.in) ─────────────

/**
 * Microsoft Clarity analytics integration (if configured in wp_options)
 */
add_action( 'wp_head', function() {
  $clarity_id = get_option( 'ikan_clarity_id' );
  if ( ! empty( $clarity_id ) ) {
    ?>
    <!-- Microsoft Clarity snippet -->
    <script type="text/javascript">
      (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
      })(window, document, "clarity", "script", "<?php echo esc_js( $clarity_id ); ?>");
    </script>
    <?php
  }
}, 3 );

/**
 * Centralized Webmaster & Search Engine Verifications (Google, Bing)
 */
add_action( 'wp_head', function() {
  $gsc = get_option( 'ikan_google_verification' );
  if ( ! empty( $gsc ) ) {
    echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . "\" />\n";
  }
  $bing = get_option( 'ikan_bing_verification' );
  if ( ! empty( $bing ) ) {
    echo '<meta name="msvalidate.01" content="' . esc_attr( $bing ) . "\" />\n";
  }
}, 1 );

/**
 * Configure Google Site Kit GA4 tag options:
 * - Enables cross-domain linker between ikanhealth.in and app.ikanhealth.in
 * - Prevents duplicate gtag snippets by letting Site Kit own the single tag
 */
add_filter( 'googlesitekit_gtag_opt', function( $gtag_opt ) {
  $gtag_opt['linker'] = [
    'domains' => [ 'ikanhealth.in', 'app.ikanhealth.in' ],
  ];
  return $gtag_opt;
} );

add_action( 'init', function() {
  // Professional Admin URL alias: /portal -> WordPress Admin / Login
  add_rewrite_rule( '^portal/?$', 'index.php?ikan_portal=1', 'top' );
  // Unified naming across repos: /program -> Equip Programs overview
  add_rewrite_rule( '^program/?$', 'index.php?ikan_program_page=1', 'top' );
  // Parity with ikan2: /resources/<slug> -> Single resource post
  add_rewrite_rule( '^resources/([^/]+)/?$', 'index.php?name=$matches[1]', 'top' );
  // Parity with ikan2 & vercel URLs: /about -> About page
  add_rewrite_rule( '^about/?$', 'index.php?ikan_about_page=1', 'top' );
  // Parity with ikan2 & vercel URLs: /lets-talk -> Let's Talk page
  add_rewrite_rule( '^lets-talk/?$', 'index.php?ikan_contact_page=1', 'top' );
  // Parity with ikan2: /resource -> Resources library
  add_rewrite_rule( '^resource/?$', 'index.php?ikan_resources_page=1', 'top' );
  // Parity with ikan2: /terms -> Terms of Service
  add_rewrite_rule( '^terms/?$', 'index.php?ikan_legal_page=terms', 'top' );
  // Parity with ikan2: /privacy -> Privacy Policy
  add_rewrite_rule( '^privacy/?$', 'index.php?ikan_legal_page=privacy-policy', 'top' );
  // Parity with ikan2: /refund-policy -> Return Policy
  add_rewrite_rule( '^refund-policy/?$', 'index.php?ikan_legal_page=return-policy', 'top' );
  // Parity with ikan2: /legal/<slug> -> Legal page
  add_rewrite_rule( '^legal/([^/]+)/?$', 'index.php?ikan_legal_page=$matches[1]', 'top' );

  $allowed_origins = [
    'https://app.ikanhealth.in',
    'https://ikanhealth.in',
    'http://localhost:5173',
    'http://localhost:3000',
    'capacitor://localhost',
  ];
  $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
  if ( in_array( $origin, $allowed_origins, true ) ) {
    header( "Access-Control-Allow-Origin: $origin" );
    header( 'Access-Control-Allow-Credentials: true' );
    header( 'Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE' );
    header( 'Access-Control-Allow-Headers: Authorization, X-WP-Nonce, Content-Type, X-Requested-With' );
    if ( 'OPTIONS' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
      status_header( 200 );
      exit;
    }
  }
} );

/**
 * Filter post permalinks to prepend /resources/ matching ikan2 1:1.
 */
add_filter( 'post_link', function( $permalink, $post ) {
  if ( is_object( $post ) && 'post' === $post->post_type ) {
    return home_url( '/resources/' . $post->post_name . '/' );
  }
  return $permalink;
}, 10, 2 );

add_filter( 'query_vars', function( $vars ) {
  $vars[] = 'ikan_portal';
  $vars[] = 'ikan_program_page';
  $vars[] = 'ikan_about_page';
  $vars[] = 'ikan_contact_page';
  $vars[] = 'ikan_resources_page';
  $vars[] = 'ikan_legal_page';
  return $vars;
} );

add_action( 'template_redirect', function() {
  if ( get_query_var( 'ikan_program_page' ) ) {
    locate_template( 'equip-programs.php', true );
    exit;
  }
  if ( get_query_var( 'ikan_portal' ) ) {
    if ( is_user_logged_in() && current_user_can( 'read' ) ) {
      wp_safe_redirect( admin_url() );
    } else {
      wp_safe_redirect( wp_login_url( admin_url() ) );
    }
    exit;
  }
  if ( get_query_var( 'ikan_about_page' ) ) {
    locate_template( 'about-us.php', true );
    exit;
  }
  if ( get_query_var( 'ikan_resources_page' ) ) {
    locate_template( 'resources.php', true );
    exit;
  }
  if ( get_query_var( 'ikan_contact_page' ) ) {
    locate_template( 'contact-us.php', true );
    exit;
  }
  if ( $legal_slug = get_query_var( 'ikan_legal_page' ) ) {
    if ( $legal_slug === 'terms-of-service' || $legal_slug === 'terms-of-use' ) $legal_slug = 'terms';
    if ( $legal_slug === 'privacy' ) $legal_slug = 'privacy-policy';
    if ( $legal_slug === 'refund-policy' || $legal_slug === 'refund' ) $legal_slug = 'return-policy';
    set_query_var( 'legal_slug', $legal_slug );
    locate_template( 'legal.php', true );
    exit;
  }

  // Canonical /resources/<slug>/ routing for single posts
  if ( is_singular( 'post' ) && ! is_preview() ) {
    $post = get_queried_object();
    if ( $post && 'post' === $post->post_type ) {
      $req_uri = $_SERVER['REQUEST_URI'] ?? '';
      $target_path = '/resources/' . $post->post_name . '/';
      if ( 0 !== strpos( $req_uri, '/resources/' . $post->post_name ) ) {
        wp_safe_redirect( home_url( $target_path ), 301 );
        exit;
      }
    }
  }

  // Legacy slug alias mapping for direct 301 redirects
  $legacy_map = [
    'personal-cost'          => 'mental-health-has-a-personal-cost-and-it-is',
    'mood-tracking'          => 'the-pros-and-pros-of-tracking-your-mood',
    'payroll-hidden-cost'    => 'the-people-who-run-the-payroll-are-paying-more',
    'country-development'    => 'a-countrys-development-depends-on-the-health-of-its',
    'india-open-data'        => 'mental-health-in-india',
    'five-minutes-stress'    => 'five-minutes-that-can-change-how-you-handle-stress',
    'breathing-five-minutes' => 'a-five-minute-guided-breathing-exercise-for-anxious-moments',
    'stress-performance'     => 'stress-performance-and-why-the-usual-advice-misses',
    'stress-takes-over'      => 'what-happens-when-stress-takes-over',
    'great-practices'        => 'practical-ways-to-manage-stress-and-anxiety',
    'can-we-talk'            => 'how-to-cope-with-anxiety-a-relaxation-technique',
    'not-always-visible'     => 'being-kind-to-yourself',
    'india-numbers'          => 'indias-mental-health-crisis-the-numbers-we-can-no',
    'who-5'                  => 'what-is-the-who-5-well-being-index-a',
    'ngse'                   => 'what-is-the-new-general-self-efficacy-scale-a',
    'brs'                    => 'what-is-the-brief-resilience-scale-a-simple-guide',
    'gad-2'                  => 'what-is-generalized-anxiety-disorder-2-a-simple-guide',
    'phq-2'                  => 'what-is-the-patient-health-questionnaire-2-a-simple',
  ];

  $raw_path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
  $candidate_slug = preg_replace( '#^resources/#', '', $raw_path );
  if ( isset( $legacy_map[ $candidate_slug ] ) ) {
    wp_safe_redirect( home_url( '/resources/' . $legacy_map[ $candidate_slug ] . '/' ), 301 );
    exit;
  }
} );

// ── Rank Math & Search Engine Sitemaps Bridge for ikan2 ─────────────────────

/**
 * Hook into Rank Math's sitemap index to add ikan2 app sitemap
 */
// The app's sitemap is announced in robots.txt only. A sitemap index may list only sitemaps on its own host, so
// adding app.ikanhealth.in/sitemap.xml to this index made search engines reject that entry.

/**
 * Clean Crawler & Robots Rules:
 * Disallow wp-admin, wp-login.php, and portal from search indexation.
 */
add_filter( 'robots_txt', function( $output, $public ) {
  if ( '1' == $public ) {
    $output = "User-agent: *\n";
    $output .= "Disallow: /wp-admin/\n";
    $output .= "Disallow: /wp-login.php\n";
    $output .= "Disallow: /portal\n";
    $output .= "Disallow: /storybook/\n";
    $output .= "Allow: /wp-admin/admin-ajax.php\n\n";
    $output .= "Sitemap: " . esc_url( home_url( '/sitemap_index.xml' ) ) . "\n";
    $output .= "# iKAN Health Member App Sitemap\n";
    $output .= "Sitemap: https://app.ikanhealth.in/sitemap.xml\n";
  }
  return $output;
}, 99, 2 );

/**
 * Never index WordPress Login or Admin endpoints
 */
add_action( 'login_head', function() {
  echo "<meta name=\"robots\" content=\"noindex, nofollow, noarchive\" />\n";
} );

// ── WordPress Admin & Login Branding (Logo Only) ───────────────────────────

add_action( 'login_enqueue_scripts', function() {
  $logo_url = get_theme_file_uri( 'assets/img/favicon.svg' );
  ?>
  <style type="text/css">
    #login h1 a, .login h1 a {
      background-image: url('<?php echo esc_url( $logo_url ); ?>') !important;
      background-size: contain !important;
      background-position: center !important;
      background-repeat: no-repeat !important;
      width: 64px !important;
      height: 64px !important;
      margin: 0 auto 16px auto !important;
    }
  </style>
  <?php
} );

add_filter( 'login_headerurl', function() {
  return home_url( '/' );
} );

add_filter( 'login_headertext', function() {
  return 'iKAN Health';
} );

// ── iKAN REST API for ikan2 App & SEO Integration ──────────────────────────

add_action( 'rest_api_init', function() {
  // 1. App Configuration & SEO Settings
  register_rest_route( 'ikan/v1', '/app-config', [
    'methods'             => 'GET',
    'callback'            => function() {
      return rest_ensure_response([
        'brand'     => [
          'name'        => 'iKAN Health',
          'description' => 'Clinical Wellbeing & Burnout Prevention Architecture',
          'web_origin'  => 'https://ikanhealth.in',
          'app_origin'  => 'https://app.ikanhealth.in',
        ],
        'analytics' => [
          'google_tag_id'        => 'GT-MJJ5RG2N',
          'ga4_measurement_id'   => 'G-ZD4D5LZBQG',
          'cross_domain_domains' => [ 'ikanhealth.in', 'app.ikanhealth.in' ],
          'use_snippet'          => true,
        ],
        'seo'       => [
          'title_separator' => '-',
          'default_title'   => 'iKAN Health | Clinically Validated Wellbeing & Burnout Prevention',
          'sitemaps'        => [
            'portal' => 'https://ikanhealth.in/sitemap_index.xml',
            'app'    => 'https://app.ikanhealth.in/sitemap.xml',
          ],
        ],
        'theme'     => [
          'typography' => [
            'display'  => 'Sora',
            'headings' => 'Sora',
            'body'     => 'Manrope',
          ],
          'colors'     => [
            'primary'    => '#1B4D3E',
            'secondary'  => '#2A2A2A',
            'background' => '#F8FAF9',
            'surface'    => '#FFFFFF',
            'border'     => '#E5E7EB',
          ],
          'tokens'     => [
            'content_max' => '1100px',
            'radius_card' => '12px',
            'radius_pill' => '9999px',
          ],
        ],
      ]);
    },
    'permission_callback' => '__return_true',
  ] );

  // 2. Assessments Catalog API
  register_rest_route( 'ikan/v1', '/assessments', [
    'methods'             => 'GET',
    'callback'            => function() {
      $file = get_template_directory() . '/assets/data/assessments.json';
      if ( file_exists( $file ) ) {
        $json = json_decode( file_get_contents( $file ), true );
        return rest_ensure_response( $json ?: [] );
      }
      return rest_ensure_response( [] );
    },
    'permission_callback' => '__return_true',
  ] );

  // 3. Equip Programs Catalog API
  register_rest_route( 'ikan/v1', '/equip-programs', [
    'methods'             => 'GET',
    'callback'            => function() {
      $file = get_template_directory() . '/assets/data/equip-programs.json';
      if ( file_exists( $file ) ) {
        $json = json_decode( file_get_contents( $file ), true );
        return rest_ensure_response( $json ?: [] );
      }
      return rest_ensure_response( [] );
    },
    'permission_callback' => '__return_true',
  ] );

  // 4. Consultants Directory API
  register_rest_route( 'ikan/v1', '/consultants', [
    'methods'             => 'GET',
    'callback'            => function() {
      $file = get_template_directory() . '/assets/data/consultants.json';
      if ( file_exists( $file ) ) {
        $json = json_decode( file_get_contents( $file ), true );
        return rest_ensure_response( $json ?: [] );
      }
      return rest_ensure_response( [] );
    },
    'permission_callback' => '__return_true',
  ] );

  // 5. Telemetry & Lead Ingestion from ikan2
  register_rest_route( 'ikan/v1', '/telemetry', [
    'methods'             => 'POST',
    'callback'            => function( WP_REST_Request $request ) {
      $data = $request->get_json_params();
      if ( empty( $data ) ) {
        $data = $request->get_params();
      }

      $email = sanitize_email( $data['email'] ?? '' );
      if ( ! is_email( $email ) ) {
        return new WP_Error( 'invalid_email', 'Valid email required', [ 'status' => 400 ] );
      }

      $name = sanitize_text_field( $data['name'] ?? '' );
      $event = sanitize_text_field( $data['event'] ?? 'app_telemetry' );
      $tag = sanitize_text_field( $data['tag'] ?? 'app-user' );
      $metadata = $data['metadata'] ?? [];

      $note_title = sprintf( 'iKAN App Event: %s (%s)', $event, current_time( 'Y-m-d H:i' ) );
      $note_desc  = is_array( $metadata ) ? json_encode( $metadata, JSON_PRETTY_PRINT ) : (string) $metadata;

      $recorded = ikan_record_lead_in_fluentcrm([
        'email'      => $email,
        'name'       => $name,
        'list_slug'  => 'members',
        'list_title' => 'iKAN Members',
        'tag_slug'   => $tag,
        'tag_title'  => ucwords( str_replace( '-', ' ', $tag ) ),
        'note_title' => $note_title,
        'note_desc'  => $note_desc,
      ]);

      return rest_ensure_response([
        'success' => true,
        'message' => 'Event ingested into FluentCRM',
        'email'   => $email,
      ]);
    },
    'permission_callback' => '__return_true',
  ] );

  // 5b. Partner & Clinical Onboarding Application Ingestion (FluentCRM + Fluent Forms)
  register_rest_route( 'ikan/v1', '/partner-application', [
    'methods'             => 'POST',
    'callback'            => function( WP_REST_Request $request ) {
      $data = $request->get_json_params();
      if ( empty( $data ) ) {
        $data = $request->get_params();
      }
      if ( ! is_array( $data ) || strlen( (string) wp_json_encode( $data ) ) > 200000 ) {
        return new WP_Error( 'invalid_body', 'Expected an application.', [ 'status' => 400 ] );
      }
      $res = Ikan_Partner_CRM::save( $data, home_url( '/partner/onboarding/' ) );
      if ( is_wp_error( $res ) ) {
        return $res;
      }
      return rest_ensure_response( [ 'success' => true, 'message' => 'Partner application recorded.' ] );
    },
    // Public form; limited to 5 applications an hour per IP.
    'permission_callback' => function() {
      return Ikan_Partner_CRM::within_rate_limit()
        ? true
        : new WP_Error( 'rate_limited', 'Too many applications from this connection. Please try again later.', [ 'status' => 429 ] );
    },
  ] );

  // 6. Dynamic Headless Page Content API for ikan2 (About, FAQ, Contact, etc.)
  register_rest_route( 'ikan/v1', '/page/(?P<slug>[a-zA-Z0-9-]+)', [
    'methods'             => 'GET',
    'callback'            => function( WP_REST_Request $request ) {
      $slug = sanitize_title( $request->get_param( 'slug' ) );
      // About, FAQ and Contact: the shared page data (see includes/class-ikan-content.php).
      $shared = [ 'about' => 'about', 'about-us' => 'about', 'faq' => 'faq', 'contact' => 'contact', 'contact-us' => 'contact', 'lets-talk' => 'contact' ];
      if ( isset( $shared[ $slug ] ) ) {
        return rest_ensure_response( [ 'source' => 'wordpress', 'slug' => $slug, 'data' => Ikan_Content::page_data( $shared[ $slug ] ) ] );
      }
      $meta_key_map = [
        'about'      => [ 'page-about-us', 'page-about' ],
        'about-us'   => [ 'page-about-us', 'page-about' ],
        'contact'    => [ 'page-contact', 'page-contact-us' ],
        'contact-us' => [ 'page-contact', 'page-contact-us' ],
        'faq'        => [ 'page-faq' ],
      ];

      // 1. Try to find content from WordPress post meta
      $page = get_page_by_path( $slug );
      if ( ! $page && isset( $meta_key_map[ $slug ] ) ) {
        // Try fallback slug (e.g. about -> about-us)
        $alt_slug = ( $slug === 'about' ) ? 'about-us' : ( ( $slug === 'about-us' ) ? 'about' : $slug );
        $page = get_page_by_path( $alt_slug );
      }

      if ( $page ) {
        $keys = $meta_key_map[ $slug ] ?? [ 'page-' . $slug ];
        foreach ( $keys as $k ) {
          $raw = get_post_meta( $page->ID, $k, true );
          if ( ! empty( $raw ) ) {
            $parsed = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
            if ( ! empty( $parsed ) ) {
              return rest_ensure_response( [
                'source' => 'wordpress_meta',
                'page_id' => $page->ID,
                'slug'   => $slug,
                'data'   => $parsed,
              ] );
            }
          }
        }
      }

      // 2. Fallback to bundled assets/pages.json
      $file = get_template_directory() . '/assets/pages.json';
      if ( file_exists( $file ) ) {
        $all_pages = json_decode( file_get_contents( $file ), true );
        $json_key = ( $slug === 'about-us' ) ? 'about' : ( ( $slug === 'contact-us' ) ? 'contact' : $slug );
        if ( isset( $all_pages[ $json_key ] ) ) {
          return rest_ensure_response( [
            'source' => 'bundled_json',
            'slug'   => $slug,
            'data'   => $all_pages[ $json_key ],
          ] );
        }
      }

      return new WP_Error( 'not_found', 'Page content not found', [ 'status' => 404 ] );
    },
    'permission_callback' => '__return_true',
  ] );

  // 7. Full Resources / Blog Articles Catalog API for ikan2
  register_rest_route( 'ikan/v1', '/resources', [
    'methods'             => 'GET',
    'callback'            => function( WP_REST_Request $request ) {
      $category_filter = sanitize_text_field( $request->get_param( 'category' ) );
      
      // 1. First try loading from published WordPress posts
      $args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 100,
        'orderby'        => 'date',
        'order'          => 'DESC',
      ];
      if ( ! empty( $category_filter ) ) {
        $args['category_name'] = $category_filter;
      }
      $query = new WP_Query( $args );

      if ( $query->have_posts() ) {
        $items = [];
        while ( $query->have_posts() ) {
          $query->the_post();
          $post_id   = get_the_ID();
          $cats      = get_the_category();
          $cat_name  = ! empty( $cats ) ? $cats[0]->name : 'General';
          $thumb_id  = get_post_thumbnail_id( $post_id );
          $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'full' ) : '';
          $meta      = function_exists( 'ikan_get_resource_extra_meta' ) ? ikan_get_resource_extra_meta( $post_id ) : [];

          $items[] = [
            'id'          => 'resource-' . $post_id,
            'slug'        => get_post_field( 'post_name', $post_id ),
            'title'       => get_the_title(),
            'category'    => $cat_name,
            'date'        => get_the_date( 'Y-m-d' ),
            'minutes'     => $meta['minutes'] ?? intval( get_post_meta( $post_id, 'minutes', true ) ?: 4 ),
            'medium'      => $meta['medium'] ?? get_post_meta( $post_id, 'medium', true ) ?: 'article',
            'src'         => get_post_meta( $post_id, 'video_url', true ) ?: ( get_post_meta( $post_id, 'audio_url', true ) ?: '' ),
            'poster'      => get_post_meta( $post_id, 'poster', true ) ?: $thumb_url,
            'cover_url'   => $thumb_url,
            'featured'    => get_post_meta( $post_id, 'featured', true ) === '1',
            'author'      => $meta['author'] ?? get_post_meta( $post_id, 'author', true ) ?: get_the_author(),
            'description' => get_the_excerpt(),
            'tags'        => $meta['tags'] ?? [],
            'labels'      => $meta['labels'] ?? [],
            'programme'   => $meta['programme'] ?? null,
            'assessment'  => $meta['assessment'] ?? null,
          ];
        }
        wp_reset_postdata();
        return rest_ensure_response( [
          'source' => 'wordpress_posts',
          'count'  => count( $items ),
          'data'   => $items,
        ] );
      }

      // 2. Fallback to bundled assets/resources.json
      $file = get_template_directory() . '/assets/resources.json';
      if ( file_exists( $file ) ) {
        $resources = json_decode( file_get_contents( $file ), true );
        if ( is_array( $resources ) ) {
          if ( ! empty( $category_filter ) ) {
            $resources = array_values( array_filter( $resources, function( $r ) use ( $category_filter ) {
              return strcasecmp( $r['category'] ?? '', $category_filter ) === 0;
            } ) );
          }
          return rest_ensure_response( [
            'source' => 'bundled_json',
            'count'  => count( $resources ),
            'data'   => $resources,
          ] );
        }
      }

      return rest_ensure_response( [ 'source' => 'empty', 'count' => 0, 'data' => [] ] );
    },
    'permission_callback' => '__return_true',
  ] );

  // 8. Single Resource / Article Detail API for ikan2
  register_rest_route( 'ikan/v1', '/resources/(?P<slug>[a-zA-Z0-9-]+)', [
    'methods'             => 'GET',
    'callback'            => function( WP_REST_Request $request ) {
      $slug = sanitize_title( $request->get_param( 'slug' ) );

      // 1. Try finding published WordPress post
      $post = get_page_by_path( $slug, OBJECT, 'post' );
      if ( $post && $post->post_status === 'publish' ) {
        $post_id   = $post->ID;
        $cats      = get_the_category( $post_id );
        $cat_name  = ! empty( $cats ) ? $cats[0]->name : 'General';
        $thumb_id  = get_post_thumbnail_id( $post_id );
        $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'full' ) : '';
        $meta      = function_exists( 'ikan_get_resource_extra_meta' ) ? ikan_get_resource_extra_meta( $post_id ) : [];

        return rest_ensure_response( [
          'source'      => 'wordpress_post',
          'id'          => 'resource-' . $post_id,
          'slug'        => $post->post_name,
          'title'       => $post->post_title,
          'category'    => $cat_name,
          'date'        => get_the_date( 'Y-m-d', $post ),
          'minutes'     => $meta['minutes'] ?? intval( get_post_meta( $post_id, 'minutes', true ) ?: 4 ),
          'medium'      => $meta['medium'] ?? get_post_meta( $post_id, 'medium', true ) ?: 'article',
          'src'         => get_post_meta( $post_id, 'video_url', true ) ?: ( get_post_meta( $post_id, 'audio_url', true ) ?: '' ),
          'poster'      => get_post_meta( $post_id, 'poster', true ) ?: $thumb_url,
          'cover_url'   => $thumb_url,
          'featured'    => get_post_meta( $post_id, 'featured', true ) === '1',
          'author'      => $meta['author'] ?? get_post_meta( $post_id, 'author', true ) ?: get_the_author_meta( 'display_name', $post->post_author ),
          'description' => $post->post_excerpt ?: wp_trim_words( $post->post_content, 30 ),
          'tags'        => $meta['tags'] ?? [],
          'labels'      => $meta['labels'] ?? [],
          'programme'   => $meta['programme'] ?? null,
          'assessment'  => $meta['assessment'] ?? null,
          'html'        => apply_filters( 'the_content', $post->post_content ),
        ] );
      }

      // 2. Fallback to bundled assets/resources.json
      $file = get_template_directory() . '/assets/resources.json';
      if ( file_exists( $file ) ) {
        $resources = json_decode( file_get_contents( $file ), true );
        if ( is_array( $resources ) ) {
          foreach ( $resources as $r ) {
            if ( ( $r['slug'] ?? '' ) === $slug || ( $r['id'] ?? '' ) === $slug || ( $r['id'] ?? '' ) === 'resource-' . $slug ) {
              return rest_ensure_response( [
                'source' => 'bundled_json',
                'data'   => $r,
              ] );
            }
          }
        }
      }

      return new WP_Error( 'not_found', 'Resource article not found', [ 'status' => 404 ] );
    },
    'permission_callback' => '__return_true',
  ] );

  // 9. Assessment & Equip Educational Writeups API
  register_rest_route( 'ikan/v1', '/writeups', [
    'methods'             => 'GET',
    'callback'            => function() {
      $file = get_template_directory() . '/assets/data/writeups.json';
      if ( file_exists( $file ) ) {
        $json = json_decode( file_get_contents( $file ), true );
        return rest_ensure_response( $json ?: [] );
      }
      return rest_ensure_response( [] );
    },
    'permission_callback' => '__return_true',
  ] );
} );

// ── Gutenberg Block Editor Mode for Public & Legal Pages ─────────────────────
function ikan_get_block_mode( int $post_id = 0 ): string {
  $id = $post_id ?: get_queried_object_id();
  if ( ! $id ) {
    return 'template';
  }
  $mode = (string) get_post_meta( $id, '_ikan_block_mode', true );
  return in_array( $mode, [ 'replace', 'append' ], true ) ? $mode : 'template';
}

function ikan_get_rendered_page_blocks( int $post_id = 0 ): string {
  $id = $post_id ?: get_queried_object_id();
  if ( ! $id ) {
    return '';
  }
  $raw = (string) get_post_field( 'post_content', $id );
  if ( '' === trim( wp_strip_all_tags( $raw ) ) && ! has_blocks( $raw ) ) {
    return '';
  }
  return (string) apply_filters( 'the_content', $raw );
}

function ikan_maybe_render_replaced_blocks( int $post_id = 0 ): bool {
  if ( 'replace' !== ikan_get_block_mode( $post_id ) ) {
    return false;
  }
  $html = ikan_get_rendered_page_blocks( $post_id );
  if ( '' === trim( $html ) ) {
    return false;
  }
  echo '<main id="main-content" tabindex="-1" class="ikan2-theme site-page-below-nav flex-1 w-full outline-none" role="main" aria-label="Page content"><div class="site-container py-12 prose-ikan">' . $html . '</div></main>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  return true;
}

function ikan_maybe_render_appended_blocks( int $post_id = 0 ): void {
  if ( 'append' !== ikan_get_block_mode( $post_id ) ) {
    return;
  }
  $html = ikan_get_rendered_page_blocks( $post_id );
  if ( '' !== trim( $html ) ) {
    echo '<section class="ikan2-theme site-container py-10 prose-ikan">' . $html . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
  }
}

add_action( 'add_meta_boxes', function() {
  add_meta_box(
    'ikan_block_mode_box',
    'iKAN Block Editor Mode',
    function( WP_Post $post ) {
      wp_nonce_field( 'ikan_block_mode_save', 'ikan_block_mode_nonce' );
      $mode = (string) get_post_meta( $post->ID, '_ikan_block_mode', true );
      ?>
      <p class="description" style="margin-bottom:8px;">Control whether this page renders its theme template, Gutenberg blocks from this editor, or both.</p>
      <select name="ikan_block_mode" id="ikan_block_mode" style="width:100%;">
        <option value="template" <?php selected( $mode, '' ); selected( $mode, 'template' ); ?>>Theme Template (default)</option>
        <option value="replace" <?php selected( $mode, 'replace' ); ?>>Use Gutenberg Blocks Only</option>
        <option value="append" <?php selected( $mode, 'append' ); ?>>Theme Template + Append Blocks</option>
      </select>
      <?php
    },
    'page',
    'side',
    'high'
  );
} );

add_action( 'save_post_page', function( int $post_id ) {
  if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
  if ( ! isset( $_POST['ikan_block_mode_nonce'] ) || ! wp_verify_nonce( $_POST['ikan_block_mode_nonce'], 'ikan_block_mode_save' ) ) return;
  if ( ! current_user_can( 'edit_post', $post_id ) ) return;
  $mode = sanitize_key( $_POST['ikan_block_mode'] ?? 'template' );
  if ( ! in_array( $mode, [ 'template', 'replace', 'append' ], true ) ) {
    $mode = 'template';
  }
  update_post_meta( $post_id, '_ikan_block_mode', $mode );
} );

// ── Shared Fluent Forms Submission + Field-by-Field Entry Details Helper ──────
function ikan_insert_fluentform_submission( int $form_id, array $flat_fields, string $source_url = '', array $response_override = [] ): int {
  if ( ! function_exists( 'wpFluent' ) || $form_id <= 0 ) {
    return 0;
  }
  try {
    $now = current_time( 'mysql' );
    $response_payload = ! empty( $response_override ) ? $response_override : $flat_fields;
    $submission_id = (int) wpFluent()->table( 'fluentform_submissions' )->insert( [
      'form_id'    => $form_id,
      'response'   => wp_json_encode( $response_payload ),
      'source_url' => $source_url ?: home_url( '/' ),
      'browser'    => substr( sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ?? '' ), 0, 200 ),
      'status'     => 'unread',
      'created_at' => $now,
      'updated_at' => $now,
    ] );
    if ( $submission_id > 0 ) {
      foreach ( $flat_fields as $field_name => $field_val ) {
        if ( is_array( $field_val ) ) {
          $field_val = implode( ', ', array_filter( array_map( 'strval', $field_val ) ) );
        }
        $val_str = (string) $field_val;
        if ( '' === $val_str ) {
          continue;
        }
        wpFluent()->table( 'fluentform_entry_details' )->insert( [
          'form_id'       => $form_id,
          'submission_id' => $submission_id,
          'field_name'    => sanitize_key( (string) $field_name ),
          'field_value'   => $val_str,
        ] );
      }
    }
    return $submission_id;
  } catch ( Throwable $e ) {
    error_log( 'iKAN FluentForms insert error (form ' . $form_id . '): ' . $e->getMessage() );
    return 0;
  }
}

// ── FluentCRM-Only Portal Auth & Signed Session Cookie (Zero wp_users) ────
function ikan_portal_cookie_name(): string {
  return 'ikan_portal_session';
}

function ikan_get_crm_meta( $contact, string $key ): string {
  if ( ! $contact || ! method_exists( $contact, 'meta' ) ) {
    return '';
  }
  $row = $contact->meta()->where( 'key', $key )->first();
  return $row ? (string) $row->value : '';
}

function ikan_portal_has_password( string $email ): bool {
  if ( ! function_exists( 'FluentCrmApi' ) || ! is_email( $email ) ) {
    return false;
  }
  $c = FluentCrmApi( 'contacts' )->getContact( $email );
  return (bool) ikan_get_crm_meta( $c, 'ikan_portal_pass_hash' );
}

function ikan_set_portal_password( string $email, string $plain_password ): void {
  if ( ! function_exists( 'FluentCrmApi' ) || ! is_email( $email ) || '' === $plain_password ) {
    return;
  }
  $c = FluentCrmApi( 'contacts' )->getContact( $email );
  if ( $c ) {
    $c->updateMeta( 'ikan_portal_pass_hash', wp_hash_password( $plain_password ), 'ikan_portal' );
  }
}

function ikan_verify_portal_password( string $email, string $plain_password ) {
  if ( ! function_exists( 'FluentCrmApi' ) || ! is_email( $email ) || '' === $plain_password ) {
    return null;
  }
  $c = FluentCrmApi( 'contacts' )->getContact( $email );
  if ( ! $c ) {
    return null;
  }
  $hash = ikan_get_crm_meta( $c, 'ikan_portal_pass_hash' );
  if ( ! $hash ) {
    return null;
  }
  return wp_check_password( $plain_password, $hash ) ? $c : null;
}

function ikan_set_portal_session( string $email, string $role, string $handle = '', bool $remember = false ): void {
  $ttl     = $remember ? ( 30 * DAY_IN_SECONDS ) : ( 7 * DAY_IN_SECONDS );
  $payload = wp_json_encode( [
    'email'  => sanitize_email( $email ),
    'role'   => sanitize_key( $role ),
    'handle' => sanitize_title( $handle ),
    'exp'    => time() + $ttl,
  ] );
  $b64 = rtrim( strtr( base64_encode( (string) $payload ), '+/', '-_' ), '=' );
  $sig = hash_hmac( 'sha256', $b64, wp_salt( 'auth' ) );
  $val = $b64 . '.' . $sig;
  $_COOKIE[ ikan_portal_cookie_name() ] = $val;
  if ( ! headers_sent() ) {
    setcookie( ikan_portal_cookie_name(), $val, [
      'expires'  => time() + $ttl,
      'path'     => '/',
      'secure'   => is_ssl(),
      'httponly' => true,
      'samesite' => 'Lax',
    ] );
  }
}

function ikan_clear_portal_session(): void {
  unset( $_COOKIE[ ikan_portal_cookie_name() ] );
  if ( ! headers_sent() ) {
    setcookie( ikan_portal_cookie_name(), '', [
      'expires'  => time() - 3600,
      'path'     => '/',
      'secure'   => is_ssl(),
      'httponly' => true,
      'samesite' => 'Lax',
    ] );
  }
}

function ikan_get_portal_session( string $expected_role = '' ): ?array {
  $raw = $_COOKIE[ ikan_portal_cookie_name() ] ?? '';
  if ( ! is_string( $raw ) || strpos( $raw, '.' ) === false ) {
    return null;
  }
  [ $b64, $sig ] = explode( '.', $raw, 2 );
  $expected_sig = hash_hmac( 'sha256', $b64, wp_salt( 'auth' ) );
  if ( ! hash_equals( $expected_sig, $sig ) ) {
    return null;
  }
  $json = base64_decode( strtr( $b64, '-_', '+/' ), true );
  $data = json_decode( (string) $json, true );
  if ( ! is_array( $data ) || empty( $data['email'] ) || empty( $data['exp'] ) || (int) $data['exp'] < time() ) {
    return null;
  }
  $role = (string) ( $data['role'] ?? '' );
  if ( $expected_role && $role !== $expected_role ) {
    return null;
  }
  $contact = function_exists( 'FluentCrmApi' ) ? FluentCrmApi( 'contacts' )->getContact( (string) $data['email'] ) : null;
  if ( ! $contact ) {
    return null;
  }
  $data['contact'] = $contact;
  return $data;
}

add_action( 'init', function() {
  if ( isset( $_GET['ikan_portal_logout'] ) ) {
    $role = sanitize_key( wp_unslash( $_GET['ikan_portal_logout'] ) );
    ikan_clear_portal_session();
    $dest = ( 'partner' === $role ) ? home_url( '/partner/login/' ) : ( ( 'org' === $role ) ? home_url( '/corporate/login/' ) : home_url( '/login/' ) );
    wp_safe_redirect( $dest );
    exit;
  }
}, 1 );

function ikan_sync_fluentcrm_company( string $company_name, $contact = null, array $extra = [] ) {
  $company_name = trim( sanitize_text_field( $company_name ) );
  if ( '' === $company_name || ! class_exists( '\FluentCrm\App\Models\Company' ) ) {
    return null;
  }
  try {
    $company = \FluentCrm\App\Models\Company::where( 'name', $company_name )->first();
    $attrs   = array_filter( [
      'name'             => $company_name,
      'email'            => sanitize_email( $extra['email'] ?? '' ),
      'industry'         => sanitize_text_field( $extra['industry'] ?? '' ),
      'website'          => esc_url_raw( $extra['website'] ?? '' ),
      'city'             => sanitize_text_field( $extra['city'] ?? '' ),
      'employees_number' => is_numeric( $extra['employees_number'] ?? '' ) ? (int) $extra['employees_number'] : null,
      'type'             => 'Corporate',
      'country'          => 'IN',
    ], fn( $v ) => null !== $v && '' !== $v );

    if ( $company ) {
      $company->fill( $attrs )->save();
    } else {
      $company = \FluentCrm\App\Models\Company::create( $attrs );
    }
    if ( $company && $contact && method_exists( $contact, 'attachCompanies' ) ) {
      $contact->attachCompanies( [ $company->id ] );
    }
    return $company;
  } catch ( Throwable $e ) {
    error_log( 'iKAN FluentCRM company sync error: ' . $e->getMessage() );
    return null;
  }
}

// ── Recyclable FluentCRM Portal Forgot Password & Profile Save Handlers ─────
function ikan_handle_ajax_portal_forgot_password() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
  $role  = sanitize_key( wp_unslash( $_POST['role'] ?? 'member' ) );
  if ( ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    return;
  }
  $c = function_exists( 'FluentCrmApi' ) ? FluentCrmApi( 'contacts' )->getContact( $email ) : null;
  if ( $c ) {
    $exp     = time() + HOUR_IN_SECONDS;
    $payload = rtrim( strtr( base64_encode( (string) wp_json_encode( [ 'email' => $email, 'role' => $role, 'exp' => $exp ] ) ), '+/', '-_' ), '=' );
    $token   = $payload . '.' . hash_hmac( 'sha256', $payload, wp_salt( 'auth' ) );
    $base    = ( 'partner' === $role ) ? home_url( '/partner/login/' ) : ( ( 'org' === $role ) ? home_url( '/corporate/login/' ) : home_url( '/login/' ) );
    $link    = add_query_arg( 'reset_token', rawurlencode( $token ), $base );
    wp_mail(
      $email,
      'Reset your iKAN password',
      "Hello,\n\nUse the link below to set a new password for your iKAN account (valid for 1 hour):\n\n" . $link . "\n\nIf you did not request this, you can safely ignore this email."
    );
    ikan_insert_fluentform_submission( 1, [ 'full_name' => $c->full_name ?: $email, 'email' => $email, 'subject' => 'Password Reset Requested (' . $role . ')', 'message' => 'Reset link emailed.' ], $base );
    ikan_record_lead_in_fluentcrm( [ 'email' => $email, 'tag_slug' => 'password-reset-requested', 'tag_title' => 'Password Reset Requested' ] );
  }
  wp_send_json_success( [ 'message' => 'If an account exists for ' . esc_html( $email ) . ', a password reset link has been sent.' ] );
}
add_action( 'wp_ajax_ikan_portal_forgot_password', 'ikan_handle_ajax_portal_forgot_password' );
add_action( 'wp_ajax_nopriv_ikan_portal_forgot_password', 'ikan_handle_ajax_portal_forgot_password' );

function ikan_handle_ajax_portal_reset_password() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $token = sanitize_text_field( wp_unslash( $_POST['reset_token'] ?? '' ) );
  $pass  = $_POST['password'] ?? '';
  if ( strlen( $pass ) < 8 ) {
    wp_send_json_error( [ 'message' => 'Password must be at least 8 characters long.' ] );
    return;
  }
  if ( strpos( $token, '.' ) === false ) {
    wp_send_json_error( [ 'message' => 'Invalid or expired reset link.' ] );
    return;
  }
  [ $b64, $sig ] = explode( '.', $token, 2 );
  if ( ! hash_equals( hash_hmac( 'sha256', $b64, wp_salt( 'auth' ) ), $sig ) ) {
    wp_send_json_error( [ 'message' => 'Invalid reset link signature.' ] );
    return;
  }
  $data = json_decode( (string) base64_decode( strtr( $b64, '-_', '+/' ), true ), true );
  if ( ! is_array( $data ) || empty( $data['email'] ) || empty( $data['exp'] ) || (int) $data['exp'] < time() ) {
    wp_send_json_error( [ 'message' => 'This reset link has expired. Please request a new one.' ] );
    return;
  }
  ikan_set_portal_password( (string) $data['email'], $pass );
  ikan_record_lead_in_fluentcrm( [ 'email' => (string) $data['email'], 'tag_slug' => 'password-reset-completed', 'tag_title' => 'Password Reset Completed' ] );
  $role = (string) ( $data['role'] ?? 'member' );
  $dest = ( 'partner' === $role ) ? home_url( '/partner/login/' ) : ( ( 'org' === $role ) ? home_url( '/corporate/login/' ) : home_url( '/login/' ) );
  wp_send_json_success( [ 'message' => 'Password updated! Redirecting to sign in...', 'redirect' => $dest ] );
}
add_action( 'wp_ajax_ikan_portal_reset_password', 'ikan_handle_ajax_portal_reset_password' );
add_action( 'wp_ajax_nopriv_ikan_portal_reset_password', 'ikan_handle_ajax_portal_reset_password' );

function ikan_handle_ajax_portal_save_profile() {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $sess = ikan_get_portal_session();
  if ( ! $sess || empty( $sess['email'] ) ) {
    wp_send_json_error( [ 'message' => 'Session expired. Please sign in again.' ] );
    return;
  }
  $email = (string) $sess['email'];
  $role  = (string) ( $sess['role'] ?? 'member' );
  $name  = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
  $phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );

  if ( 'partner' === $role ) {
    $city = sanitize_text_field( wp_unslash( $_POST['partner_city'] ?? '' ) );
    $fee  = is_numeric( $_POST['partner_fee_individual'] ?? '' ) ? (float) $_POST['partner_fee_individual'] : '';
    $bio  = sanitize_textarea_field( wp_unslash( $_POST['bio'] ?? '' ) );
    $langs = sanitize_text_field( wp_unslash( $_POST['partner_languages'] ?? '' ) );
    $cv = array_filter( [
      'partner_city'           => $city,
      'partner_location'       => $city,
      'partner_fee_individual' => $fee,
      'partner_languages'      => $langs,
      'bio'                    => $bio,
    ], fn( $v ) => '' !== $v );
    ikan_record_lead_in_fluentcrm( [ 'email' => $email, 'name' => $name, 'phone' => $phone, 'user_type' => 'partner', 'custom_values' => $cv ] );
    ikan_insert_fluentform_submission( 4, array_merge( [ 'full_name' => $name, 'email' => $email, 'phone' => $phone ], $cv ), home_url( '/partner/@' . ( $sess['handle'] ?: 'partner' ) . '/dashboard' ) );
    wp_send_json_success( [ 'message' => 'Partner profile saved to FluentCRM & Fluent Forms.' ] );
    return;
  }

  if ( 'org' === $role ) {
    $company  = sanitize_text_field( wp_unslash( $_POST['org_company'] ?? '' ) );
    $team     = sanitize_text_field( wp_unslash( $_POST['org_team_size'] ?? '' ) );
    $domains  = sanitize_text_field( wp_unslash( $_POST['org_allowed_domains'] ?? '' ) );
    $primary  = sanitize_text_field( wp_unslash( $_POST['org_primary_contact'] ?? $name ) );
    $industry = sanitize_text_field( wp_unslash( $_POST['org_industry'] ?? '' ) );
    $website  = esc_url_raw( wp_unslash( $_POST['org_website'] ?? '' ) );
    $city     = sanitize_text_field( wp_unslash( $_POST['org_city'] ?? '' ) );
    $cv = array_filter( [
      'org_company'         => $company,
      'org_team_size'       => $team,
      'org_allowed_domains' => $domains,
      'org_primary_contact' => $primary,
    ], fn( $v ) => '' !== $v );
    $org_contact = ikan_record_lead_in_fluentcrm( [ 'email' => $email, 'name' => $name, 'user_type' => 'org_user', 'custom_values' => $cv ] );
    ikan_sync_fluentcrm_company( $company, $org_contact, [
      'email'            => $email,
      'employees_number' => $team,
      'industry'         => $industry,
      'website'          => $website,
      'city'             => $city,
    ] );
    $new_slug = strtolower( trim( preg_replace( '/[^a-zA-Z0-9._-]+/', '-', $company ?: 'wugweb' ), '-' ) ) ?: 'wugweb';
    ikan_set_portal_session( $email, 'org', $new_slug, true );
    $org_form_id = ( function_exists( 'wpFluent' ) && wpFluent()->table( 'fluentform_forms' )->where( 'id', 6 )->first() ) ? 6 : 1;
    ikan_insert_fluentform_submission( $org_form_id, [ 'full_name' => $primary, 'email' => $email, 'company_name' => $company, 'team_size' => $team, 'message' => 'Company profile updated' ], home_url( '/corporate/@' . $new_slug . '/profile' ) );
    wp_send_json_success( [ 'message' => 'Company profile saved to FluentCRM Companies & Contacts.', 'slug' => $new_slug ] );
    return;
  }

  ikan_record_lead_in_fluentcrm( [ 'email' => $email, 'name' => $name, 'phone' => $phone, 'user_type' => 'customer' ] );
  wp_send_json_success( [ 'message' => 'Profile saved.' ] );
}
add_action( 'wp_ajax_ikan_portal_save_profile', 'ikan_handle_ajax_portal_save_profile' );
add_action( 'wp_ajax_nopriv_ikan_portal_save_profile', 'ikan_handle_ajax_portal_save_profile' );

// ── Google & LinkedIn OAuth Sign-In / Sign-Up + Profile Completion ──────────
function ikan_get_google_client_id(): string {
  $id = trim( (string) get_option( 'ikan_google_client_id', '' ) );
  if ( '' !== $id ) {
    return $id;
  }
  $gsk = get_option( 'googlesitekit_sign-in-with-google_settings', [] );
  if ( is_array( $gsk ) && ! empty( $gsk['clientID'] ) ) {
    return trim( (string) $gsk['clientID'] );
  }
  return '';
}

function ikan_complete_social_signin( string $provider, string $role, string $email, string $name ): string {
  $role         = in_array( $role, [ 'member', 'partner', 'org' ], true ) ? $role : 'member';
  $crm_provider = ( 'google' === $provider ) ? 'google' : 'email';
  $oauth_source = ( 'partner' === $role ) ? home_url( '/partner/signup/' ) : ( ( 'org' === $role ) ? home_url( '/corporate/signup/' ) : home_url( '/signup/' ) );

  if ( function_exists( 'ikan_insert_fluentform_submission' ) ) {
    ikan_insert_fluentform_submission( 5, [
      'full_name'   => $name ?: $email,
      'email'       => $email,
      'phone'       => '',
      'focus_areas' => ucfirst( $role ) . ' ' . ucfirst( $provider ) . ' OAuth',
    ], $oauth_source );
  }
  ikan_record_lead_in_fluentcrm( [
    'email'         => $email,
    'name'          => $name ?: $email,
    'user_type'     => ( 'org' === $role ) ? 'org_user' : $role,
    'list_slug'     => ( 'partner' === $role ) ? 'partner-applicants' : ( ( 'org' === $role ) ? 'org-leads' : 'members' ),
    'list_title'    => ( 'partner' === $role ) ? 'Partner Applicants' : ( ( 'org' === $role ) ? 'Workplace & Org Leads' : 'iKAN Members' ),
    'tag_slug'      => $provider . '-oauth',
    'tag_title'     => ucfirst( $provider ) . ' OAuth',
    'custom_values' => [
      'auth_provider' => $crm_provider,
      'member_since'  => current_time( 'Y-m-d' ),
      'last_seen_at'  => current_time( 'mysql' ),
    ],
  ] );

  $contact = function_exists( 'FluentCrmApi' ) ? FluentCrmApi( 'contacts' )->getContact( $email ) : null;
  $cf      = $contact ? (array) $contact->custom_fields() : [];

  if ( 'partner' === $role ) {
    $has_partner_app = ! empty( $cf['partner_status'] );
    $partner_handle  = sanitize_title( current( explode( '@', $email ) ) ?: 'partner' );
    ikan_set_portal_session( $email, 'partner', $partner_handle, true );
    $dash_url = home_url( '/partner/@' . $partner_handle . '/dashboard' );
    return $has_partner_app ? $dash_url : home_url( '/partner/onboarding/' );
  }
  if ( 'org' === $role ) {
    $org_company  = (string) ( $cf['org_company'] ?? '' );
    $company_slug = $org_company ? strtolower( trim( preg_replace( '/[^a-zA-Z0-9._-]+/', '-', $org_company ), '-' ) ) : '';
    ikan_set_portal_session( $email, 'org', $company_slug, true );
    return $company_slug ? home_url( '/corporate/@' . $company_slug . '/dashboard' ) : home_url( '/corporate/onboarding/' );
  }

  ikan_set_portal_session( $email, 'member', '', true );
  return home_url( '/assessments/' );
}

function ikan_supabase_auth_config(): array {
  return [
    'url'      => 'https://jpfvoevxegnknxoqmwye.supabase.co',
    'anon_key' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImpwZnZvZXZ4ZWdua254b3Ftd3llIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTgxMjIyNDIsImV4cCI6MjA3MzY5ODI0Mn0.VGYSE8LqBEggrQcUHJH9NcvursaoNfQK9K8-ESCo-rc',
  ];
}

function ikan_render_social_auth_buttons( string $role = 'member' ): void {
  $role             = in_array( $role, [ 'member', 'partner', 'org' ], true ) ? $role : 'member';
  $google_client_id = ikan_get_google_client_id();
  $google_secret    = trim( (string) get_option( 'ikan_google_client_secret', '' ) );
  $use_gsi          = ( '' !== $google_client_id && '' === $google_secret );
  $google_url       = add_query_arg( [ 'action' => 'ikan_oauth_start', 'provider' => 'google', 'role' => $role ], admin_url( 'admin-ajax.php' ) );

  $linkedin_id      = trim( (string) get_option( 'ikan_linkedin_client_id', '' ) );
  $linkedin_secret  = trim( (string) get_option( 'ikan_linkedin_client_secret', '' ) );
  if ( '' !== $linkedin_id && '' !== $linkedin_secret ) {
    $linkedin_url = add_query_arg( [ 'action' => 'ikan_oauth_start', 'provider' => 'linkedin', 'role' => $role ], admin_url( 'admin-ajax.php' ) );
  } else {
    $sb          = ikan_supabase_auth_config();
    $return_base = ( 'partner' === $role ) ? home_url( '/partner/login/' ) : ( ( 'org' === $role ) ? home_url( '/corporate/login/' ) : home_url( '/login/' ) );
    $linkedin_url = add_query_arg( [
      'provider'    => 'linkedin_oidc',
      'redirect_to' => add_query_arg( 'ikan_social_role', $role, $return_base ),
    ], $sb['url'] . '/auth/v1/authorize' );
  }

  $oauth_err = sanitize_text_field( wp_unslash( $_GET['oauth_error'] ?? '' ) );
  $ajax_url  = admin_url( 'admin-ajax.php' );
  $nonce     = wp_create_nonce( 'ikan_form_nonce' );
  ?>
  <?php if ( $oauth_err ) : ?>
    <div class="mb-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-medium" role="alert">
      <?php echo esc_html( $oauth_err ); ?>
    </div>
  <?php endif; ?>
  <div id="ikan-social-error-<?php echo esc_attr( $role ); ?>" class="hidden mb-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-medium" role="alert"></div>
  <div class="mt-5">
    <div class="relative flex py-2 items-center">
      <div class="flex-grow border-t border-gray-200"></div>
      <span class="flex-shrink mx-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Or continue with</span>
      <div class="flex-grow border-t border-gray-200"></div>
    </div>
    <div class="grid grid-cols-2 gap-3 mt-2 items-center">
      <?php if ( $use_gsi ) : ?>
        <div id="ikan-gsi-btn-<?php echo esc_attr( $role ); ?>" class="min-h-[40px] flex items-center justify-center rounded-xl overflow-hidden">
          <button type="button" onclick="window.ikanTriggerGsiPrompt && window.ikanTriggerGsiPrompt()" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-800 transition-colors cursor-pointer">
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/><path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/></svg>
            <span>Google</span>
          </button>
        </div>
      <?php else : ?>
        <a href="<?php echo esc_url( $google_url ); ?>" class="inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-800 no-underline transition-colors">
          <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/><path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/></svg>
          <span>Google</span>
        </a>
      <?php endif; ?>
      <a href="<?php echo esc_url( $linkedin_url ); ?>" class="inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-800 no-underline transition-colors">
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="#0A66C2"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        <span>LinkedIn</span>
      </a>
    </div>
  </div>
  <?php if ( $use_gsi ) : ?>
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <?php endif; ?>
  <script>
  (function(){
    var role = <?php echo wp_json_encode( $role ); ?>;
    var ajaxUrl = <?php echo wp_json_encode( $ajax_url ); ?>;
    var nonce = <?php echo wp_json_encode( $nonce ); ?>;
    var errEl = document.getElementById('ikan-social-error-' + role);
    function showErr(msg){
      if (!errEl) return;
      errEl.textContent = msg;
      errEl.classList.remove('hidden');
    }

    // Handle Supabase OAuth redirect (#access_token=... from LinkedIn OIDC)
    if (window.location.hash && window.location.hash.indexOf('access_token=') !== -1) {
      var hashParams = new URLSearchParams(window.location.hash.substring(1));
      var accessToken = hashParams.get('access_token');
      var queryParams = new URLSearchParams(window.location.search);
      var targetRole = queryParams.get('ikan_social_role') || role;
      if (accessToken && targetRole === role) {
        try { history.replaceState(null, '', window.location.pathname + window.location.search); } catch(e) {}
        var sfd = new FormData();
        sfd.append('action', 'ikan_supabase_social');
        sfd.append('nonce', nonce);
        sfd.append('role', role);
        sfd.append('provider', 'linkedin');
        sfd.append('access_token', accessToken);
        fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: sfd })
          .then(function(r){ return r.json(); })
          .then(function(data){
            if (data && data.success && data.data && data.data.redirect) {
              window.location.href = data.data.redirect;
            } else {
              showErr((data && data.data && data.data.message) || 'LinkedIn sign-in failed. Please try again.');
            }
          })
          .catch(function(){ showErr('Network error during LinkedIn sign-in.'); });
      }
    } else if (window.location.hash && window.location.hash.indexOf('error_description=') !== -1) {
      var errParams = new URLSearchParams(window.location.hash.substring(1));
      showErr(errParams.get('error_description') || 'Social sign-in was cancelled.');
    }

    <?php if ( $use_gsi ) : ?>
    var clientId = <?php echo wp_json_encode( $google_client_id ); ?>;
    function handleCredential(resp){
      if (!resp || !resp.credential) { showErr('Google sign-in returned no credential.'); return; }
      var fd = new FormData();
      fd.append('action', 'ikan_google_gsi');
      fd.append('nonce', nonce);
      fd.append('role', role);
      fd.append('credential', resp.credential);
      fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: fd })
        .then(function(r){ return r.json(); })
        .then(function(data){
          if (data && data.success && data.data && data.data.redirect) {
            window.location.href = data.data.redirect;
          } else {
            showErr((data && data.data && data.data.message) || 'Google sign-in failed. Please try again.');
          }
        })
        .catch(function(){ showErr('Network error during Google sign-in.'); });
    }
    window.ikanTriggerGsiPrompt = function(){
      if (window.google && google.accounts && google.accounts.id) {
        google.accounts.id.prompt();
      } else {
        showErr('Google Sign-In script is still loading. Please try again in a moment.');
      }
    };
    function initGsi(){
      if (!(window.google && google.accounts && google.accounts.id)) return false;
      google.accounts.id.initialize({ client_id: clientId, callback: handleCredential });
      var slot = document.getElementById('ikan-gsi-btn-' + role);
      if (slot) {
        var w = Math.max(150, Math.min(240, slot.offsetWidth || 180));
        slot.innerHTML = '';
        google.accounts.id.renderButton(slot, { theme: 'outline', size: 'large', text: 'continue_with', shape: 'rectangular', width: w });
      }
      return true;
    }
    var tries = 0;
    var timer = setInterval(function(){
      if (initGsi() || ++tries > 40) clearInterval(timer);
    }, 150);
    <?php endif; ?>
  })();
  </script>
  <?php
}

function ikan_handle_ajax_supabase_social(): void {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $access_token = trim( (string) wp_unslash( $_POST['access_token'] ?? '' ) );
  $role         = sanitize_key( wp_unslash( $_POST['role'] ?? 'member' ) );
  $provider     = sanitize_key( wp_unslash( $_POST['provider'] ?? 'linkedin' ) );
  if ( '' === $access_token ) {
    wp_send_json_error( [ 'message' => 'Missing social access token.' ] );
    return;
  }

  $sb  = ikan_supabase_auth_config();
  $res = wp_remote_get( $sb['url'] . '/auth/v1/user', [
    'timeout' => 15,
    'headers' => [
      'Authorization' => 'Bearer ' . $access_token,
      'apikey'        => $sb['anon_key'],
    ],
  ] );
  if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
    wp_send_json_error( [ 'message' => 'Could not verify social login session. Please try again.' ] );
    return;
  }

  $user  = json_decode( (string) wp_remote_retrieve_body( $res ), true );
  $meta  = is_array( $user['user_metadata'] ?? null ) ? $user['user_metadata'] : [];
  $email = sanitize_email( (string) ( $user['email'] ?? $meta['email'] ?? '' ) );
  $name  = sanitize_text_field( (string) ( $meta['full_name'] ?? $meta['name'] ?? '' ) );
  if ( ! is_email( $email ) ) {
    wp_send_json_error( [ 'message' => 'No verified email address was returned.' ] );
    return;
  }

  $redirect = ikan_complete_social_signin( $provider, $role, $email, $name );
  wp_send_json_success( [ 'redirect' => $redirect ] );
}
add_action( 'wp_ajax_ikan_supabase_social', 'ikan_handle_ajax_supabase_social' );
add_action( 'wp_ajax_nopriv_ikan_supabase_social', 'ikan_handle_ajax_supabase_social' );

function ikan_handle_ajax_google_gsi(): void {
  check_ajax_referer( 'ikan_form_nonce', 'nonce', false );
  $credential = sanitize_text_field( wp_unslash( $_POST['credential'] ?? '' ) );
  $role       = sanitize_key( wp_unslash( $_POST['role'] ?? 'member' ) );
  $client_id  = ikan_get_google_client_id();

  if ( '' === $client_id || '' === $credential ) {
    wp_send_json_error( [ 'message' => 'Google sign-in is not available right now.' ] );
    return;
  }

  $res = wp_remote_get( 'https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode( $credential ), [ 'timeout' => 15 ] );
  if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
    wp_send_json_error( [ 'message' => 'Could not verify Google token. Please try again.' ] );
    return;
  }

  $info  = json_decode( (string) wp_remote_retrieve_body( $res ), true );
  $aud   = (string) ( $info['aud'] ?? '' );
  $email = sanitize_email( (string) ( $info['email'] ?? '' ) );
  $name  = sanitize_text_field( (string) ( $info['name'] ?? '' ) );
  $ver   = (string) ( $info['email_verified'] ?? '' );

  if ( $aud !== $client_id || ! is_email( $email ) || ( 'true' !== $ver && '1' !== $ver ) ) {
    wp_send_json_error( [ 'message' => 'Google account verification failed.' ] );
    return;
  }

  $redirect = ikan_complete_social_signin( 'google', $role, $email, $name );
  wp_send_json_success( [ 'redirect' => $redirect ] );
}
add_action( 'wp_ajax_ikan_google_gsi', 'ikan_handle_ajax_google_gsi' );
add_action( 'wp_ajax_nopriv_ikan_google_gsi', 'ikan_handle_ajax_google_gsi' );

function ikan_oauth_redirect_back( string $role, string $error = '' ): void {
  $map = [
    'partner' => home_url( '/partner/login/' ),
    'org'     => home_url( '/corporate/login/' ),
    'member'  => home_url( '/login/' ),
  ];
  $dest = $map[ $role ] ?? home_url( '/login/' );
  if ( $error ) {
    $dest = add_query_arg( 'oauth_error', $error, $dest );
  }
  wp_safe_redirect( $dest );
  exit;
}

function ikan_handle_oauth_start(): void {
  $provider = sanitize_key( $_GET['provider'] ?? 'google' );
  $role     = sanitize_key( $_GET['role'] ?? 'member' );
  if ( ! in_array( $provider, [ 'google', 'linkedin' ], true ) ) {
    ikan_oauth_redirect_back( $role, 'Unsupported sign-in provider.' );
  }
  if ( ! in_array( $role, [ 'member', 'partner', 'org' ], true ) ) {
    $role = 'member';
  }

  $client_id = ( 'google' === $provider )
    ? ikan_get_google_client_id()
    : (string) get_option( "ikan_{$provider}_client_id", '' );
  if ( '' === trim( $client_id ) ) {
    $label = ucfirst( $provider );
    ikan_oauth_redirect_back( $role, "{$label} sign-in is not configured yet in WP-Admin (Settings → iKAN Social Auth)." );
  }

  $state = wp_generate_password( 24, false );
  set_transient( 'ikan_oauth_state_' . $state, [ 'provider' => $provider, 'role' => $role ], 10 * MINUTE_IN_SECONDS );
  $callback = add_query_arg( [ 'action' => 'ikan_oauth_callback', 'provider' => $provider ], admin_url( 'admin-ajax.php' ) );

  if ( 'google' === $provider ) {
    $auth_url = add_query_arg( [
      'client_id'     => $client_id,
      'redirect_uri'  => $callback,
      'response_type' => 'code',
      'scope'         => 'openid email profile',
      'state'         => $state,
      'prompt'        => 'select_account',
    ], 'https://accounts.google.com/o/oauth2/v2/auth' );
  } else {
    $auth_url = add_query_arg( [
      'client_id'     => $client_id,
      'redirect_uri'  => $callback,
      'response_type' => 'code',
      'scope'         => 'openid profile email',
      'state'         => $state,
    ], 'https://www.linkedin.com/oauth/v2/authorization' );
  }

  wp_redirect( $auth_url );
  exit;
}
add_action( 'wp_ajax_ikan_oauth_start', 'ikan_handle_oauth_start' );
add_action( 'wp_ajax_nopriv_ikan_oauth_start', 'ikan_handle_oauth_start' );

function ikan_handle_oauth_callback(): void {
  $provider = sanitize_key( $_GET['provider'] ?? 'google' );
  $state    = sanitize_text_field( wp_unslash( $_GET['state'] ?? '' ) );
  $code     = sanitize_text_field( wp_unslash( $_GET['code'] ?? '' ) );
  $saved    = $state ? get_transient( 'ikan_oauth_state_' . $state ) : false;
  delete_transient( 'ikan_oauth_state_' . $state );

  $role = ( is_array( $saved ) && ! empty( $saved['role'] ) ) ? $saved['role'] : 'member';
  if ( ! is_array( $saved ) || $saved['provider'] !== $provider || empty( $code ) ) {
    ikan_oauth_redirect_back( $role, 'Social sign-in was cancelled or expired. Please try again.' );
  }

  $client_id     = ( 'google' === $provider )
    ? ikan_get_google_client_id()
    : (string) get_option( "ikan_{$provider}_client_id", '' );
  $client_secret = (string) get_option( "ikan_{$provider}_client_secret", '' );
  $callback      = add_query_arg( [ 'action' => 'ikan_oauth_callback', 'provider' => $provider ], admin_url( 'admin-ajax.php' ) );

  $token_url = ( 'google' === $provider )
    ? 'https://oauth2.googleapis.com/token'
    : 'https://www.linkedin.com/oauth/v2/accessToken';

  $token_res = wp_remote_post( $token_url, [
    'timeout' => 15,
    'body'    => [
      'grant_type'    => 'authorization_code',
      'code'          => $code,
      'redirect_uri'  => $callback,
      'client_id'     => $client_id,
      'client_secret' => $client_secret,
    ],
  ] );
  $token_body = json_decode( (string) wp_remote_retrieve_body( $token_res ), true );
  $access_token = $token_body['access_token'] ?? '';
  if ( ! $access_token ) {
    ikan_oauth_redirect_back( $role, 'Could not verify social login token. Please try again.' );
  }

  $userinfo_url = ( 'google' === $provider )
    ? 'https://openidconnect.googleapis.com/v1/userinfo'
    : 'https://api.linkedin.com/v2/userinfo';
  $user_res = wp_remote_get( $userinfo_url, [
    'timeout' => 15,
    'headers' => [ 'Authorization' => 'Bearer ' . $access_token ],
  ] );
  $profile = json_decode( (string) wp_remote_retrieve_body( $user_res ), true );
  $email = sanitize_email( $profile['email'] ?? '' );
  $name  = sanitize_text_field( $profile['name'] ?? trim( ( $profile['given_name'] ?? '' ) . ' ' . ( $profile['family_name'] ?? '' ) ) );
  if ( ! is_email( $email ) ) {
    ikan_oauth_redirect_back( $role, 'No verified email address was returned by ' . ucfirst( $provider ) . '.' );
  }

  $redirect = ikan_complete_social_signin( $provider, $role, $email, $name );
  wp_safe_redirect( $redirect );
  exit;
}
add_action( 'wp_ajax_ikan_oauth_callback', 'ikan_handle_oauth_callback' );
add_action( 'wp_ajax_nopriv_ikan_oauth_callback', 'ikan_handle_oauth_callback' );

add_action( 'admin_menu', function() {
  add_options_page(
    'iKAN Social Auth (Google & LinkedIn)',
    'iKAN Social Auth',
    'manage_options',
    'ikan-social-auth',
    function() {
      if ( 'POST' === $_SERVER['REQUEST_METHOD'] && check_admin_referer( 'ikan_social_auth_save' ) ) {
        foreach ( [ 'ikan_google_client_id', 'ikan_google_client_secret', 'ikan_linkedin_client_id', 'ikan_linkedin_client_secret' ] as $k ) {
          update_option( $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) ) );
        }
        echo '<div class="notice notice-success"><p>Social Auth settings saved.</p></div>';
      }
      $g_cb = add_query_arg( [ 'action' => 'ikan_oauth_callback', 'provider' => 'google' ], admin_url( 'admin-ajax.php' ) );
      $l_cb = add_query_arg( [ 'action' => 'ikan_oauth_callback', 'provider' => 'linkedin' ], admin_url( 'admin-ajax.php' ) );
      ?>
      <div class="wrap">
        <h1>iKAN Social Auth (Google &amp; LinkedIn)</h1>
        <p>Used on Member Sign In/Up (<code>/login/</code>, <code>/signup/</code>), Partner Portal (<code>/partner/login/</code>, <code>/partner/signup/</code>), and Corporate Portal (<code>/corporate/login/</code>, <code>/corporate/signup/</code>).</p>
        <form method="post">
          <?php wp_nonce_field( 'ikan_social_auth_save' ); ?>
          <table class="form-table">
            <tr><th>Google Client ID</th><td><input type="text" name="ikan_google_client_id" value="<?php echo esc_attr( get_option( 'ikan_google_client_id', '' ) ); ?>" class="regular-text"></td></tr>
            <tr><th>Google Client Secret</th><td><input type="password" name="ikan_google_client_secret" value="<?php echo esc_attr( get_option( 'ikan_google_client_secret', '' ) ); ?>" class="regular-text"><p class="description">Callback URL: <code><?php echo esc_html( $g_cb ); ?></code></p></td></tr>
            <tr><th>LinkedIn Client ID</th><td><input type="text" name="ikan_linkedin_client_id" value="<?php echo esc_attr( get_option( 'ikan_linkedin_client_id', '' ) ); ?>" class="regular-text"></td></tr>
            <tr><th>LinkedIn Client Secret</th><td><input type="password" name="ikan_linkedin_client_secret" value="<?php echo esc_attr( get_option( 'ikan_linkedin_client_secret', '' ) ); ?>" class="regular-text"><p class="description">Callback URL: <code><?php echo esc_html( $l_cb ); ?></code></p></td></tr>
          </table>
          <?php submit_button( 'Save Social Auth Settings' ); ?>
        </form>
      </div>
      <?php
    }
  );
} );

// ── Sync All Fluent Forms Schemas, Labels, FluentCRM Feeds & Role Tags ──────
function ikan_sync_all_fluent_forms_and_crm_feeds(): array {
  $summary = [ 'forms_updated' => 0, 'feeds_synced' => 0, 'contacts_tagged' => 0 ];
  if ( ! function_exists( 'wpFluent' ) || ! function_exists( 'FluentCrmApi' ) ) {
    return $summary;
  }

  // 1. Push latest FluentCRM custom field definitions (v1.7.0)
  if ( class_exists( 'Ikan_FluentCRM_Fields' ) ) {
    Ikan_FluentCRM_Fields::push_custom_fields();
    update_option( Ikan_FluentCRM_Fields::OPTION_KEY, Ikan_FluentCRM_Fields::SCHEMA_VERSION );
  }

  // 2. Ensure Form 4 has full 11-step section-broken schema (real field types, options & validation)
  if ( class_exists( 'Ikan_Partner_CRM' ) && Ikan_Partner_CRM::sync_fluent_form_schema() ) {
    update_option( 'ikan_partner_ff_schema_v', '4.0.0' );
    $summary['forms_updated']++;
  }

  // 3. Ensure Forms 2 (Newsletter email label) & 6 (Corporate Onboarding fields) are cleanly labelled
  $build_ff_schema = static function( array $defs, string $btn_text ): string {
    $fields = [];
    foreach ( $defs as $idx => $d ) {
      $attrs = [ 'name' => $d['name'], 'value' => '', 'id' => '', 'class' => '', 'placeholder' => $d['label'] ];
      if ( 'textarea' === $d['element'] ) {
        $attrs['rows'] = 3;
      } elseif ( isset( $d['type'] ) ) {
        $attrs['type'] = $d['type'];
      }
      $tpl  = ( 'textarea' === $d['element'] ) ? 'inputTextarea' : 'inputText';
      $icon = ( 'textarea' === $d['element'] ) ? 'ff-edit-textarea' : ( ( 'input_email' === $d['element'] ) ? 'ff-edit-email' : 'ff-edit-text' );
      $fields[] = [
        'index'          => $idx,
        'element'        => $d['element'],
        'attributes'     => $attrs,
        'settings'       => [
          'label'              => $d['label'],
          'admin_field_label'  => $d['label'],
          'label_placement'    => '',
          'help_message'       => '',
          'container_class'    => '',
          'conditional_logics' => [],
        ],
        'editor_options' => [
          'title'      => $d['label'],
          'icon_class' => $icon,
          'template'   => $tpl,
        ],
        'uniqElKey'      => 'el_' . substr( md5( 'ff_' . $d['name'] . '_' . $idx ), 0, 13 ),
      ];
    }
    return (string) wp_json_encode( [
      'fields'       => $fields,
      'submitButton' => [
        'element'  => 'button',
        'settings' => [ 'button_ui' => [ 'text' => $btn_text, 'type' => 'default' ] ],
      ],
    ] );
  };

  $form2_schema = $build_ff_schema( [
    [ 'name' => 'email', 'label' => 'Email Address', 'element' => 'input_email', 'type' => 'email' ],
  ], 'Subscribe' );
  wpFluent()->table( 'fluentform_forms' )->where( 'id', 2 )->update( [ 'form_fields' => $form2_schema, 'updated_at' => current_time( 'mysql' ) ] );
  $summary['forms_updated']++;

  $form6_schema = $build_ff_schema( [
    [ 'name' => 'full_name',           'label' => 'Full Name',                  'element' => 'input_text', 'type' => 'text' ],
    [ 'name' => 'email',               'label' => 'Work Email',                 'element' => 'input_email', 'type' => 'email' ],
    [ 'name' => 'company_name',        'label' => 'Company Name',               'element' => 'input_text', 'type' => 'text' ],
    [ 'name' => 'team_size',           'label' => 'Team Headcount',             'element' => 'input_number', 'type' => 'number' ],
    [ 'name' => 'phone',               'label' => 'Phone Number',               'element' => 'input_text', 'type' => 'tel' ],
    [ 'name' => 'role',                'label' => 'Role / Title',               'element' => 'input_text', 'type' => 'text' ],
    [ 'name' => 'org_allowed_domains', 'label' => 'Allowed Email Domains',      'element' => 'input_text', 'type' => 'text' ],
    [ 'name' => 'org_primary_contact', 'label' => 'Primary Contact Name',       'element' => 'input_text', 'type' => 'text' ],
    [ 'name' => 'org_industry',        'label' => 'Industry',                   'element' => 'input_text', 'type' => 'text' ],
    [ 'name' => 'org_website',         'label' => 'Company Website',            'element' => 'input_url', 'type' => 'url' ],
    [ 'name' => 'org_city',            'label' => 'City',                       'element' => 'input_text', 'type' => 'text' ],
    [ 'name' => 'message',             'label' => 'Goals / Requirements',       'element' => 'textarea' ],
  ], 'Submit Organisation Details' );
  wpFluent()->table( 'fluentform_forms' )->where( 'id', 6 )->update( [ 'form_fields' => $form6_schema, 'updated_at' => current_time( 'mysql' ) ] );
  $summary['forms_updated']++;

  // 3b. Sync Confirmation Messaging (formSettings) & Email Notifications (Admin + User Receipt) on Forms 2-6
  $ff_messaging = [
    2 => [
      'confirmation' => "You're subscribed! Welcome to iKAN Health evidence-based mental wellness updates.",
      'admin_subj'   => 'New Newsletter Subscriber: {inputs.email}',
      'user_subj'    => 'Welcome to iKAN Health Updates',
      'user_body'    => '<p>Hi there,</p><p>Thank you for subscribing to iKAN Health. You will receive evidence-based mental wellbeing resources, articles, and updates.</p><p>Warm regards,<br>iKAN Health Team</p>',
    ],
    3 => [
      'confirmation' => 'Your Burnout Cost Report has been generated. Our workplace wellbeing team will follow up with tailored recommendations.',
      'admin_subj'   => 'New Burnout Cost Lead: {inputs.company_name} ({inputs.email})',
      'user_subj'    => 'Your iKAN Burnout Cost Report Summary',
      'user_body'    => '<p>Hi {inputs.full_name},</p><p>Thank you for using the iKAN Burnout Cost Calculator for <strong>{inputs.company_name}</strong>.</p><p>Estimated Cost: <strong>{inputs.calculated_cost}</strong><br>Estimated Lost Days: <strong>{inputs.lost_days}</strong></p><p>Our workplace team will reach out shortly to discuss pilot options.</p><p>Warm regards,<br>iKAN Health Workplace Team</p>',
    ],
    4 => [
      'confirmation' => 'Thank you for applying to become an iKAN Partner! Our clinical credentialing team reviews every application and will contact you within 3–5 business days.',
      'admin_subj'   => 'New Partner Application: {inputs.full_name} ({inputs.category})',
      'user_subj'    => 'We received your iKAN Partner application',
      'user_body'    => '<p>Hi {inputs.full_name},</p><p>Thank you for applying to join the iKAN Partner Network. Your application ID is <strong>{inputs.application_id}</strong>.</p><p>Our clinical credentialing team will review your qualifications and reach out within 3–5 business days.</p><p>Warm regards,<br>iKAN Health Partner Team</p>',
    ],
    5 => [
      'confirmation' => 'Your iKAN account has been created! Welcome aboard.',
      'admin_subj'   => 'New iKAN User Signup: {inputs.full_name} ({inputs.email})',
      'user_subj'    => 'Welcome to iKAN Health',
      'user_body'    => '<p>Hi {inputs.full_name},</p><p>Welcome to iKAN Health! Your account ({inputs.email}) is now ready.</p><p>Warm regards,<br>iKAN Health Team</p>',
    ],
    6 => [
      'confirmation' => 'Thank you for submitting your organisation details. Our workplace wellbeing team will reach out within 1 business day.',
      'admin_subj'   => 'New Corporate Pilot / Onboarding: {inputs.company_name}',
      'user_subj'    => 'iKAN Corporate Portal — We received your details',
      'user_body'    => '<p>Hi {inputs.full_name},</p><p>Thank you for registering <strong>{inputs.company_name}</strong> with iKAN Health. Our workplace team will follow up within 1 business day to schedule your pilot walkthrough.</p><p>Warm regards,<br>iKAN Health Workplace Team</p>',
    ],
  ];

  foreach ( $ff_messaging as $fid => $msg ) {
    $fs_row = wpFluent()->table( 'fluentform_form_meta' )
      ->where( 'form_id', $fid )
      ->where( 'meta_key', 'formSettings' )
      ->first();
    $fs_val = $fs_row ? ( json_decode( (string) $fs_row->value, true ) ?: [] ) : [];
    $fs_val['confirmation'] = array_merge( (array) ( $fs_val['confirmation'] ?? [] ), [
      'redirectTo'           => 'samePage',
      'messageToShow'        => $msg['confirmation'],
      'samePageFormBehavior' => 'hide_form',
    ] );
    if ( $fs_row ) {
      wpFluent()->table( 'fluentform_form_meta' )->where( 'id', $fs_row->id )->update( [ 'value' => wp_json_encode( $fs_val ) ] );
    } else {
      wpFluent()->table( 'fluentform_form_meta' )->insert( [ 'form_id' => $fid, 'meta_key' => 'formSettings', 'value' => wp_json_encode( $fs_val ) ] );
    }

    wpFluent()->table( 'fluentform_form_meta' )
      ->where( 'form_id', $fid )
      ->where( 'meta_key', 'notifications' )
      ->delete();

    $admin_notif = [
      'name'         => 'Admin Alert (iKAN Support)',
      'sendTo'       => [ 'type' => 'email', 'email' => 'support@ikanhealth.in', 'field' => 'email', 'routing' => [ [ 'email' => null, 'field' => null, 'operator' => '=', 'value' => null ] ] ],
      'fromName'     => 'iKAN Health',
      'fromEmail'    => 'noreply@ikanhealth.in',
      'replyTo'      => '{inputs.email}',
      'bcc'          => '',
      'subject'      => $msg['admin_subj'],
      'message'      => '<p>{all_data}</p>',
      'conditionals' => [ 'conditions' => [], 'status' => false, 'type' => 'all' ],
      'enabled'      => true,
    ];
    $user_notif = [
      'name'         => 'User Confirmation Receipt',
      'sendTo'       => [ 'type' => 'field', 'email' => null, 'field' => 'email', 'routing' => [ [ 'email' => null, 'field' => null, 'operator' => '=', 'value' => null ] ] ],
      'fromName'     => 'iKAN Health',
      'fromEmail'    => 'noreply@ikanhealth.in',
      'replyTo'      => 'support@ikanhealth.in',
      'bcc'          => '',
      'subject'      => $msg['user_subj'],
      'message'      => $msg['user_body'],
      'conditionals' => [ 'conditions' => [], 'status' => false, 'type' => 'all' ],
      'enabled'      => true,
    ];
    wpFluent()->table( 'fluentform_form_meta' )->insert( [ 'form_id' => $fid, 'meta_key' => 'notifications', 'value' => wp_json_encode( $admin_notif ) ] );
    wpFluent()->table( 'fluentform_form_meta' )->insert( [ 'form_id' => $fid, 'meta_key' => 'notifications', 'value' => wp_json_encode( $user_notif ) ] );
  }

  // 4. Ensure all 4 role tags & lists exist
  $tag_app_user  = (int) ikan_fluentcrm_get_tag_id( 'App User', 'role-app-user' );
  $tag_partner   = (int) ikan_fluentcrm_get_tag_id( 'Partner', 'role-partner' );
  $tag_corporate = (int) ikan_fluentcrm_get_tag_id( 'Corporate', 'role-corporate' );
  $tag_tester    = (int) ikan_fluentcrm_get_tag_id( 'Tester', 'role-tester' );

  $list_contact  = (int) ikan_fluentcrm_get_list_id( 'Website Contact Enquiries', 'contact-enquiries' );
  $list_news     = (int) ikan_fluentcrm_get_list_id( 'Newsletter Subscribers', 'newsletter' );
  $list_org      = (int) ikan_fluentcrm_get_list_id( 'Workplace & Org Leads', 'org-leads' );
  $list_partner  = (int) ikan_fluentcrm_get_list_id( 'Partner Applicants', 'partner-applicants' );
  $list_members  = (int) ikan_fluentcrm_get_list_id( 'iKAN Members', 'members' );

  $tag_contact   = (int) ikan_fluentcrm_get_tag_id( 'Contact Form', 'contact-form' );
  $tag_news      = (int) ikan_fluentcrm_get_tag_id( 'Newsletter', 'newsletter' );
  $tag_burnout   = (int) ikan_fluentcrm_get_tag_id( 'Burnout Calculator', 'burnout-calculator' );
  $tag_p_applied = (int) ikan_fluentcrm_get_tag_id( 'partner:applied', 'partner-applied' );
  $tag_app_reg   = (int) ikan_fluentcrm_get_tag_id( 'App Signup', 'app-signup' );
  $tag_org_pilot = (int) ikan_fluentcrm_get_tag_id( 'Organisation Lead', 'org-lead' );

  // 5. Upsert official FluentCRM integration feeds in wp_fluentform_form_meta (meta_key = fluentcrm_feeds)
  $map_pairs = static function( array $pairs ): array {
    $out = [];
    foreach ( $pairs as $crm_key => $ff_input ) {
      $out[] = [ 'label' => $crm_key, 'item_value' => '{inputs.' . $ff_input . '}' ];
    }
    return $out;
  };

  $feeds = [
    1 => [
      'name'           => 'Sync Let\'s Talk to FluentCRM',
      'first_name'     => '{inputs.first_name}',
      'last_name'      => '{inputs.last_name}',
      'full_name'      => '',
      'email'          => '{inputs.email}',
      'other_fields'   => $map_pairs( [
        'contact_subject' => 'subject',
        'contact_message' => 'message',
      ] ),
      'company_fields' => [],
      'list_id'        => (string) $list_contact,
      'tag_ids'        => array_values( array_filter( [ $tag_app_user, $tag_contact ] ) ),
    ],
    2 => [
      'name'           => 'Sync Newsletter to FluentCRM',
      'first_name'     => '',
      'last_name'      => '',
      'full_name'      => '',
      'email'          => '{inputs.email}',
      'other_fields'   => [],
      'company_fields' => [],
      'list_id'        => (string) $list_news,
      'tag_ids'        => array_values( array_filter( [ $tag_app_user, $tag_news ] ) ),
    ],
    3 => [
      'name'           => 'Sync Burnout Cost Calculator to FluentCRM',
      'first_name'     => '',
      'last_name'      => '',
      'full_name'      => '{inputs.full_name}',
      'email'          => '{inputs.email}',
      'other_fields'   => $map_pairs( [
        'phone'                 => 'phone',
        'org_company'           => 'company_name',
        'org_team_size'         => 'team_size',
        'org_role'              => 'role',
        'burnout_sector'        => 'sector',
        'burnout_estimated_cost'=> 'calculated_cost',
        'burnout_lost_days'     => 'lost_days',
        'contact_message'       => 'note',
      ] ),
      'company_fields' => $map_pairs( [
        'name'             => 'company_name',
        'email'            => 'email',
        'employees_number' => 'team_size',
        'industry'         => 'sector',
      ] ),
      'list_id'        => (string) $list_org,
      'tag_ids'        => array_values( array_filter( [ $tag_corporate, $tag_burnout ] ) ),
    ],
    4 => [
      'name'           => 'Sync 11-Step Partner Onboarding to FluentCRM',
      'first_name'     => '',
      'last_name'      => '',
      'full_name'      => '{inputs.full_name}',
      'email'          => '{inputs.email}',
      'other_fields'   => $map_pairs( [
        'phone'                       => 'phone',
        'city'                        => 'city',
        'state'                       => 'state',
        'postal_code'                 => 'pincode',
        'partner_title'               => 'professional_title',
        'partner_category'            => 'category',
        'partner_credentials'         => 'credentials',
        'partner_city'                => 'city',
        'partner_state'               => 'state',
        'partner_pincode'             => 'pincode',
        'partner_qualification'       => 'highest_qualification',
        'partner_institution'         => 'institution',
        'partner_registration'        => 'registration_body',
        'partner_registration_number' => 'registration_number',
        'partner_supervised_hours'    => 'supervised_hours',
        'partner_document_urls'       => 'document_urls',
        'partner_years_experience'    => 'years_experience',
        'partner_practice_setting'    => 'practice_setting',
        'partner_session_modes'       => 'session_modes',
        'partner_expertise'           => 'expertise',
        'partner_clients'             => 'client_preferences',
        'partner_approaches'          => 'therapeutic_approaches',
        'partner_philosophy'          => 'therapeutic_philosophy',
        'bio'                         => 'bio',
        'partner_languages'           => 'languages',
        'partner_cultural_competence' => 'cultural_competence',
        'partner_availability_days'   => 'availability_days',
        'partner_weekly_hours'        => 'weekly_hours',
        'partner_fee_individual'      => 'fee_individual',
        'partner_publications'        => 'publications',
        'partner_headshot_url'        => 'headshot_url',
        'partner_video_url'           => 'video_intro_url',
        'partner_application_id'      => 'application_id',
        'partner_consent'             => 'consent_accepted',
      ] ),
      'company_fields' => [],
      'list_id'        => (string) $list_partner,
      'tag_ids'        => array_values( array_filter( [ $tag_partner, $tag_p_applied ] ) ),
    ],
    5 => [
      'name'           => 'Sync App User Registration to FluentCRM',
      'first_name'     => '',
      'last_name'      => '',
      'full_name'      => '{inputs.full_name}',
      'email'          => '{inputs.email}',
      'other_fields'   => $map_pairs( [
        'phone'       => 'phone',
        'focus_areas' => 'focus_areas',
      ] ),
      'company_fields' => [],
      'list_id'        => (string) $list_members,
      'tag_ids'        => array_values( array_filter( [ $tag_app_user, $tag_app_reg ] ) ),
    ],
    6 => [
      'name'           => 'Sync Corporate Onboarding & Pilot to FluentCRM',
      'first_name'     => '',
      'last_name'      => '',
      'full_name'      => '{inputs.full_name}',
      'email'          => '{inputs.email}',
      'other_fields'   => $map_pairs( [
        'phone'               => 'phone',
        'city'                => 'org_city',
        'org_company'         => 'company_name',
        'org_team_size'       => 'team_size',
        'org_role'            => 'role',
        'org_allowed_domains' => 'org_allowed_domains',
        'org_primary_contact' => 'org_primary_contact',
        'org_industry'        => 'org_industry',
        'org_website'         => 'org_website',
        'org_city'            => 'org_city',
        'contact_message'     => 'message',
      ] ),
      'company_fields' => $map_pairs( [
        'name'             => 'company_name',
        'email'            => 'email',
        'employees_number' => 'team_size',
        'industry'         => 'org_industry',
        'website'          => 'org_website',
        'city'             => 'org_city',
      ] ),
      'list_id'        => (string) $list_org,
      'tag_ids'        => array_values( array_filter( [ $tag_corporate, $tag_org_pilot ] ) ),
    ],
  ];

  $feed_defaults = [
    'tag_ids_selection_type' => 'simple',
    'tag_routers'            => [],
    'skip_if_exists'         => false,
    'double_opt_in'          => false,
    'force_subscribe'        => true,
    'skip_primary_data'      => false,
    'conditionals'           => [ 'conditions' => [], 'status' => false, 'type' => 'all' ],
    'run_events_only'        => [],
    'remove_tags'            => [],
    'enabled'                => true,
  ];

  foreach ( $feeds as $fid => $feed_cfg ) {
    $payload = wp_json_encode( array_merge( $feed_defaults, $feed_cfg ) );
    $existing = wpFluent()->table( 'fluentform_form_meta' )
      ->where( 'form_id', $fid )
      ->where( 'meta_key', 'fluentcrm_feeds' )
      ->first();
    if ( $existing ) {
      wpFluent()->table( 'fluentform_form_meta' )->where( 'id', $existing->id )->update( [ 'value' => $payload ] );
    } else {
      wpFluent()->table( 'fluentform_form_meta' )->insert( [
        'form_id'  => $fid,
        'meta_key' => 'fluentcrm_feeds',
        'value'    => $payload,
      ] );
    }
    $summary['feeds_synced']++;
  }

  // 6. Backfill every existing subscriber's role tag (App User / Partner / Corporate / Tester) & user_type
  $partner_keys = [
    'partner_status', 'partner_application_id', 'partner_applied_at', 'partner_title', 'partner_category',
    'partner_qualification', 'partner_institution', 'partner_registration', 'partner_registration_number',
    'partner_years_experience', 'partner_practice_setting', 'partner_languages', 'partner_expertise',
    'partner_clients', 'partner_approaches', 'partner_session_modes', 'partner_fee_individual',
    'partner_location', 'partner_city', 'partner_state', 'partner_pincode', 'partner_credentials',
    'partner_supervised_hours', 'partner_philosophy', 'partner_cultural_competence',
    'partner_availability_days', 'partner_weekly_hours', 'partner_publications', 'partner_video_url',
    'partner_headshot_url', 'partner_document_urls', 'partner_consent',
  ];

  $subs = \FluentCrm\App\Models\Subscriber::with( [ 'tags', 'lists' ] )->get();
  foreach ( $subs as $sub ) {
    $cf       = (array) $sub->custom_fields();
    $em_lower = strtolower( trim( (string) $sub->email ) );
    $tag_slugs = $sub->tags->pluck( 'slug' )->toArray();
    $list_slugs = $sub->lists->pluck( 'slug' )->toArray();

    $is_tester = (
      str_ends_with( $em_lower, '@wugweb.com' ) ||
      in_array( $em_lower, [ 'demo@ikanhealth.in', 'test@ikanhealth.in' ], true ) ||
      str_starts_with( $em_lower, 'qa-' ) ||
      str_contains( $em_lower, '+test@' )
    );
    $is_partner = ! empty( $cf['partner_status'] ) || ! empty( $cf['partner_application_id'] ) || in_array( 'partner-applied', $tag_slugs, true ) || in_array( 'partner-applicants', $list_slugs, true );
    $is_org     = ! empty( $cf['org_company'] ) || ! empty( $cf['org_role'] ) || in_array( 'org-leads', $list_slugs, true );

    if ( $is_tester ) {
      $role_type = 'tester';
      $role_tag  = $tag_tester;
    } elseif ( $is_partner ) {
      $role_type = 'partner';
      $role_tag  = $tag_partner;
    } elseif ( $is_org ) {
      $role_type = 'org_user';
      $role_tag  = $tag_corporate;
    } else {
      $role_type = 'customer';
      $role_tag  = $tag_app_user;
    }

    if ( $role_tag ) {
      $sub->attachTags( [ $role_tag ] );
    }
    $meta_updates = [ 'user_type' => $role_type ];
    if ( $is_partner ) {
      foreach ( $partner_keys as $pk ) {
        if ( ! array_key_exists( $pk, $cf ) ) {
          $meta_updates[ $pk ] = '';
        }
      }
    }
    $sub->syncCustomFieldValues( $meta_updates, false );
    $summary['contacts_tagged']++;
  }

  return $summary;
}

add_action( 'admin_init', function() {
  if ( '4.0.0' === get_option( 'ikan_all_forms_crm_sync_v' ) ) {
    return;
  }
  ikan_sync_all_fluent_forms_and_crm_feeds();
  update_option( 'ikan_all_forms_crm_sync_v', '4.0.0' );
}, 35 );

// ── FAQPage JSON-LD Structured Data (Home + /faq/) ──────────────────────────
add_action( 'wp_head', function() {
  if ( ! ( is_front_page() || is_page( 'faq' ) ) || ! class_exists( 'Ikan_Content' ) ) {
    return;
  }
  $faq_data = Ikan_Content::page_data( 'faq' );
  $limit    = is_front_page() ? 5 : 50;
  $entities = [];
  foreach ( (array) ( $faq_data['categories'] ?? [] ) as $cat ) {
    foreach ( (array) ( $cat['items'] ?? [] ) as $it ) {
      $q = wp_strip_all_tags( (string) ( $it['question'] ?? '' ) );
      $a = wp_strip_all_tags( (string) ( $it['answer'] ?? '' ) );
      if ( '' === $q || '' === $a ) {
        continue;
      }
      $entities[] = [
        '@type'          => 'Question',
        'name'           => $q,
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text'  => $a,
        ],
      ];
      if ( count( $entities ) >= $limit ) {
        break 2;
      }
    }
  }
  if ( empty( $entities ) ) {
    return;
  }
  $schema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $entities,
  ];
  echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}, 25 );




