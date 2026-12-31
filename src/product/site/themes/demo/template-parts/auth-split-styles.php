<?php
/**
 * Shared Split-Screen Auth Styles (.org-login)
 *
 * Recycled by corporate-account.php and partner-account.php so both portals
 * stay 1:1 synced with theme.json CSS variables and ikan2 design tokens.
 *
 * @package iKAN_Health
 */
?>
<style id="ikan-auth-split-styles">
  .ikan2-theme {
    --canvas: var(--wp--preset--color--canvas, #f8f9fa);
    --foreground: var(--wp--preset--color--foreground, #151515);
    --background: var(--wp--preset--color--background, #ffffff);
    --muted-foreground: var(--wp--preset--color--muted, #64748b);
    --border: var(--wp--preset--color--border, rgba(0, 0, 0, 0.08));
    --font-display: var(--wp--preset--font-family--sora, 'Sora', system-ui, sans-serif);
    --font-sans: var(--wp--preset--font-family--manrope, 'Manrope', 'Inter', system-ui, sans-serif);
    --brand-teal-ink: var(--wp--preset--color--brand-teal-ink, #1f4b3a);
  }
  body.ikan2-theme { margin: 0; padding: 0; background: var(--background); color: var(--foreground); font-family: var(--font-sans); }
  .ikan2-theme .org-login { display: grid; grid-template-columns: 1fr; min-height: 100svh; }
  @media (min-width: 900px) { .ikan2-theme .org-login { grid-template-columns: 45% 1fr; } }
  .ikan2-theme .org-login__art { display: none; position: relative; overflow: hidden; background: var(--foreground); }
  @media (min-width: 900px) { .ikan2-theme .org-login__art { display: block; } }
  .ikan2-theme .org-login__art img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  .ikan2-theme .org-login__scrim { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(21,21,21,0.45) 0%, rgba(21,21,21,0.72) 60%, rgba(21,21,21,0.90) 100%); }
  .ikan2-theme .org-login__words { position: absolute; inset: auto 0 0 0; padding: 48px 40px; color: var(--background); }
  .ikan2-theme .org-login__words h2 { margin: 0 0 12px; max-width: 400px; font-family: var(--font-display); font-size: 30px; line-height: 1.18; font-weight: 600; color: var(--background); }
  .ikan2-theme .org-login__words p { margin: 0; max-width: 380px; font-size: 15px; line-height: 1.55; opacity: 0.82; color: var(--background); }
  .ikan2-theme .org-login__form { display: flex; flex-direction: column; gap: 24px; padding: 32px 24px 48px; background: var(--background); }
  @media (min-width: 900px) { .ikan2-theme .org-login__form { padding: 40px 48px; } }
  .ikan2-theme .org-brand { display: inline-flex; align-items: center; gap: 10px; font-family: var(--font-display); font-size: 18px; font-weight: 700; text-decoration: none; color: var(--foreground); }
  .ikan2-theme .org-brand img { width: 32px; height: 32px; border-radius: 8px; }
  .ikan2-theme .org-login__card { width: 100%; max-width: 400px; margin: auto; }
  .ikan2-theme .org-page__title { font-family: var(--font-display); font-size: 26px; line-height: 34px; font-weight: 700; letter-spacing: -0.02em; margin: 0; color: var(--foreground); }
  .ikan2-theme .org-page__lede { font-size: 14px; line-height: 22px; color: var(--muted-foreground); margin: 8px 0 22px; }
  .ikan2-theme .org-field { display: block; margin-bottom: 14px; }
  .ikan2-theme .org-field span { display: block; font-size: 12px; font-weight: 600; color: var(--foreground); margin-bottom: 6px; }
  .ikan2-theme .org-field input, .ikan2-theme .org-field select { width: 100%; height: 42px; padding: 0 14px; border: 1px solid var(--border); border-radius: 12px; background: var(--canvas); color: var(--foreground); font-size: 14px; font-family: var(--font-sans); box-sizing: border-box; }
  .ikan2-theme .org-field input:focus, .ikan2-theme .org-field select:focus { outline: none; border-color: var(--foreground); background: var(--background); }
  .ikan2-theme .org-button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 44px; padding: 0 20px; border: 0; border-radius: 9999px; background: var(--foreground); color: var(--background); font-family: var(--font-sans); font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity 0.15s ease; }
  .ikan2-theme .org-button:hover { opacity: 0.9; }
  .ikan2-theme .org-login__help { margin: 22px 0 0; font-size: 13px; line-height: 20px; color: var(--muted-foreground); }
  .ikan2-theme .org-login__help a { color: var(--brand-teal-ink); font-weight: 600; }
</style>
