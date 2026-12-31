<?php
/**
 * iKAN Bottom Dock Nav Block — render.php
 *
 * Server-side render for the ikan/bottom-nav block.
 * Uses self-contained .ikan-bottom-dock-* styles so the mobile floating dock
 * renders identically across both classic and block templates.
 *
 * @package iKAN_Health
 */

$ikan_has_portal = function_exists( 'ikan_get_portal_session' ) && (bool) ikan_get_portal_session();
if ( ! is_user_logged_in() && ! $ikan_has_portal ) {
	return;
}

$path       = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$is_home    = is_front_page() || empty( $path );
$is_program = is_page( 'equip-programs' ) || str_starts_with( $path, 'equip' ) || str_starts_with( $path, 'program' );
$is_assess  = is_page( 'assessments' ) || str_starts_with( $path, 'assessment' );
$is_journal = is_page( 'resources' ) || str_starts_with( $path, 'resource' ) || str_starts_with( $path, 'journal' );
?>
<style id="ikan-bottom-dock-style">
.ikan-bottom-dock-wrapper {
  position: fixed !important;
  left: 0 !important;
  right: 0 !important;
  bottom: 0 !important;
  z-index: 100 !important;
  display: flex !important;
  justify-content: center !important;
  pointer-events: none !important;
}
@media (min-width: 1024px) {
  .ikan-bottom-dock-wrapper { display: none !important; }
}
.ikan-bottom-dock-nav {
  pointer-events: auto !important;
  width: 100% !important;
  max-width: 480px !important;
  padding: 0 12px !important;
  margin-bottom: max(12px, calc(env(safe-area-inset-bottom, 0px) + 6px)) !important;
}
.ikan-bottom-dock-bar {
  display: grid !important;
  grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
  align-items: center !important;
  background: rgba(255, 255, 255, 0.94) !important;
  backdrop-filter: blur(20px) !important;
  -webkit-backdrop-filter: blur(20px) !important;
  border: 1px solid rgba(0, 0, 0, 0.08) !important;
  border-radius: 24px !important;
  padding: 8px !important;
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12), 0 2px 10px rgba(0, 0, 0, 0.06) !important;
}
.ikan-bottom-dock-bar .dock-item {
  display: flex !important;
  flex-direction: column !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 3px !important;
  padding: 4px 0 !important;
  border-radius: 16px !important;
  font-size: 11px !important;
  font-weight: 600 !important;
  line-height: 1.2 !important;
  text-decoration: none !important;
  color: var(--muted-foreground, #717182) !important;
  background: transparent !important;
  border: none !important;
  cursor: pointer !important;
  width: 100% !important;
}
.ikan-bottom-dock-bar .dock-item.active,
.ikan-bottom-dock-bar .dock-item:hover {
  color: var(--foreground, #151515) !important;
}
.ikan-bottom-dock-bar .dock-icon {
  display: grid !important;
  width: 44px !important;
  height: 30px !important;
  place-items: center !important;
  border-radius: 12px !important;
}
.ikan-bottom-dock-bar .dock-item.active .dock-icon {
  background: var(--foreground, #151515) !important;
  color: var(--background, #ffffff) !important;
}
</style>
<div class="ikan-bottom-dock-wrapper print:hidden">
  <nav aria-label="Mobile Dock Navigation" class="ikan-bottom-dock-nav">
    <div class="ikan-bottom-dock-bar">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dock-item <?php echo $is_home ? 'active' : ''; ?>">
        <span class="dock-icon">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        </span>
        <span>Home</span>
      </a>
      <a href="<?php echo esc_url( home_url( '/equip-programs' ) ); ?>" class="dock-item <?php echo $is_program ? 'active' : ''; ?>">
        <span class="dock-icon">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
        </span>
        <span>Programs</span>
      </a>
      <a href="<?php echo esc_url( home_url( '/assessments' ) ); ?>" class="dock-item <?php echo $is_assess ? 'active' : ''; ?>">
        <span class="dock-icon">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
        </span>
        <span>Assess</span>
      </a>
      <a href="<?php echo esc_url( home_url( '/resources' ) ); ?>" class="dock-item <?php echo $is_journal ? 'active' : ''; ?>">
        <span class="dock-icon">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
        </span>
        <span>Library</span>
      </a>
      <button type="button" id="ikan-dock-more-btn" class="dock-item" aria-expanded="false" aria-controls="ikan-dock-more-drawer">
        <span class="dock-icon">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
        </span>
        <span>More</span>
      </button>
    </div>
  </nav>
</div>

<!-- More Drawer Sheet -->
<div id="ikan-dock-more-drawer" class="fixed inset-0 z-[101] hidden bg-black/40 backdrop-blur-sm lg:hidden" style="display: none;" aria-hidden="true">
  <div class="absolute inset-x-0 bottom-0 rounded-t-[28px] bg-card p-6 shadow-2xl border-t border-border pb-10">
    <div class="mx-auto max-w-app">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-display text-lg font-semibold text-foreground">Explore iKAN</h2>
        <button type="button" id="ikan-dock-more-close" class="p-2 rounded-full hover:bg-muted text-muted-foreground" aria-label="Close menu">
          <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
      </div>
      <div class="grid grid-cols-2 gap-3 mb-4">
        <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="block rounded-[16px] bg-secondary p-3 text-foreground no-underline">
          <p class="font-semibold text-sm">Services</p>
          <p class="text-xs text-muted-foreground mt-0.5">Therapy &amp; plans</p>
        </a>
        <a href="<?php echo esc_url( home_url( '/consultation' ) ); ?>" class="block rounded-[16px] bg-secondary p-3 text-foreground no-underline">
          <p class="font-semibold text-sm">Consultations</p>
          <p class="text-xs text-muted-foreground mt-0.5">Talk to specialists</p>
        </a>
        <a href="<?php echo esc_url( home_url( '/corporate/burnout-cost-calculator/' ) ); ?>" class="block rounded-[16px] bg-secondary p-3 text-foreground no-underline">
          <p class="font-semibold text-sm">Calculator</p>
          <p class="text-xs text-muted-foreground mt-0.5">Burnout risk check</p>
        </a>
        <a href="<?php echo esc_url( home_url( '/corporate/' ) ); ?>" class="block rounded-[16px] bg-secondary p-3 text-foreground no-underline">
          <p class="font-semibold text-sm">Organisations</p>
          <p class="text-xs text-muted-foreground mt-0.5">Corporate wellness</p>
        </a>
        <a href="<?php echo esc_url( home_url( '/partner/' ) ); ?>" class="block rounded-[16px] bg-secondary p-3 text-foreground no-underline">
          <p class="font-semibold text-sm">Join Partner</p>
          <p class="text-xs text-muted-foreground mt-0.5">Therapist portal</p>
        </a>
        <a href="https://app.ikanhealth.in/login" class="block rounded-[16px] bg-foreground p-3 text-background no-underline">
          <p class="font-semibold text-sm text-background">Member Login</p>
          <p class="text-xs opacity-80 text-background mt-0.5">Sign in to app</p>
        </a>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  var moreBtn = document.getElementById('ikan-dock-more-btn');
  var drawer = document.getElementById('ikan-dock-more-drawer');
  var closeBtn = document.getElementById('ikan-dock-more-close');
  if (!moreBtn || !drawer) return;

  function openDrawer() {
    drawer.style.display = 'block';
    drawer.setAttribute('aria-hidden', 'false');
    moreBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeDrawer() {
    drawer.style.display = 'none';
    drawer.setAttribute('aria-hidden', 'true');
    moreBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  moreBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    if (drawer.style.display === 'none' || !drawer.style.display) {
      openDrawer();
    } else {
      closeDrawer();
    }
  });
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  drawer.addEventListener('click', function(e) {
    if (e.target === drawer) closeDrawer();
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && drawer.style.display === 'block') closeDrawer();
  });
})();
</script>
