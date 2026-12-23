#!/usr/bin/env bash
# Production deploy for iKAN Health WordPress Theme & Assets
#
#   bash scripts/deploy-prod.sh
#
# Deploys theme files and assets to Hostinger production server behind deploy guard,
# purges LiteSpeed & CDN caches, and verifies live HTTP responses.
set -uo pipefail
cd "$(git rev-parse --show-toplevel)" || exit 1

HOSTINGER_USER="u544169507"
HOSTINGER_HOST="46.28.45.135"
HOSTINGER_PORT="65002"
HOSTINGER_KEY="$HOME/.ssh/hostinger_aw"
REMOTE_PATH="/home/u544169507/domains/ikanhealth.in/public_html"
THEME_DEST="$REMOTE_PATH/wp-content/themes/demo/"

echo "==> iKAN Health Production Deployment"

# Verify build passes
echo "→ Building Vite project..."
npm run build >/dev/null 2>&1 || { echo "✗ local build failed" >&2; exit 1; }
node scripts/update-theme-manifest.mjs
echo "✓ Local build successful"

# Verify Composer dependencies for Theme
THEME_SRC="src/product/site/themes/demo"
if [ -f "$THEME_SRC/composer.json" ] && [ ! -f "$THEME_SRC/vendor/autoload.php" ]; then
  echo "→ Installing theme Composer dependencies..."
  (cd "$THEME_SRC" && composer install --no-dev --optimize-autoloader) || { echo "✗ composer install failed" >&2; exit 1; }
fi

# Sync Theme & Data to Hostinger
echo "→ Rsyncing theme files to Hostinger ($HOSTINGER_HOST)..."
rsync -avz --delete \
  --exclude '.git*' \
  --exclude '.DS_Store' \
  -e "ssh -p $HOSTINGER_PORT -i $HOSTINGER_KEY" \
  src/product/site/themes/demo/ "$HOSTINGER_USER@$HOSTINGER_HOST:$THEME_DEST" || {
    echo "✗ Failed to rsync theme files to Hostinger" >&2
    exit 1
  }
echo "✓ Theme files synced successfully"

# Sync Vite production assets to public_html/assets
echo "→ Rsyncing Vite production assets to Hostinger ($HOSTINGER_HOST)..."
rsync -avz --delete \
  --exclude '.DS_Store' \
  -e "ssh -p $HOSTINGER_PORT -i $HOSTINGER_KEY" \
  dist/assets/ "$HOSTINGER_USER@$HOSTINGER_HOST:$REMOTE_PATH/assets/" || {
    echo "✗ Failed to rsync dist assets to Hostinger" >&2
    exit 1
  }
echo "✓ Production assets synced successfully"

# Ensure Storybook symlink is active
ssh -p "$HOSTINGER_PORT" -i "$HOSTINGER_KEY" "$HOSTINGER_USER@$HOSTINGER_HOST" \
  "ln -sfn $THEME_DEST/assets/storybook $REMOTE_PATH/storybook" >/dev/null 2>&1

# Purge page caches. Two layers serve pages here:
# - Jetpack Boost's page cache (x-jetpack-boost-cache) — cached pages are files under
#   wp-content/boost-cache/cache/; Boost's own "Clear cache" deletes them (index.html files are
#   directory placeholders and stay).
# - LiteSpeed — `wp litespeed-purge all` cannot reach the web server from SSH ("Could not notify
#   the web server"), so fire the plugin's purge hook instead.
# A failure here means visitors may see the old site, so it stops the deploy.
echo "→ Purging Jetpack Boost and LiteSpeed page caches on server..."
ssh -p "$HOSTINGER_PORT" -i "$HOSTINGER_KEY" "$HOSTINGER_USER@$HOSTINGER_HOST" \
  "cd $REMOTE_PATH \
   && { [ ! -d wp-content/boost-cache/cache ] || find wp-content/boost-cache/cache -type f -name '*.html' ! -name index.html -delete; } \
   && wp eval 'do_action(\"litespeed_purge_all\"); wp_cache_flush(); echo \"purged\n\";'" || {
    echo "✗ Cache purge failed — pages may be stale" >&2
    exit 1
  }

# Smoke test live production endpoints
echo "→ Running live production smoke tests..."
URLS=(
  "https://ikanhealth.in/"
  "https://ikanhealth.in/about/"
  "https://ikanhealth.in/login/"
  "https://ikanhealth.in/consultation/"
  "https://ikanhealth.in/assessments/"
  "https://ikanhealth.in/equip-programs/"
  "https://ikanhealth.in/resources/"
  "https://ikanhealth.in/partner/"
  "https://ikanhealth.in/partner/signup/"
  "https://ikanhealth.in/partner/login/"
  "https://ikanhealth.in/partner/onboarding/"
  "https://ikanhealth.in/partner/@admin/dashboard"
  "https://ikanhealth.in/corporate/burnout-cost-calculator/"
  "https://ikanhealth.in/corporate/"
  "https://ikanhealth.in/corporate/signup/"
  "https://ikanhealth.in/corporate/login/"
  "https://ikanhealth.in/corporate/@wugweb/dashboard"
  "https://ikanhealth.in/faq/"
  "https://ikanhealth.in/delete-account/"
  "https://ikanhealth.in/delete-data/"
  "https://ikanhealth.in/storybook/"
)

FAILED=0
for url in "${URLS[@]}"; do
  STATUS=$(curl -s -o /dev/null -w "%{http_code}" "$url")
  if [ "$STATUS" = "200" ] || [ "$STATUS" = "301" ] || [ "$STATUS" = "302" ]; then
    echo "  ✓ [$STATUS] $url"
  else
    echo "  ✗ [$STATUS] $url"
    FAILED=1
  fi
done

if [ "$FAILED" -eq 1 ]; then
  echo "✗ Production smoke test failed" >&2
  exit 1
fi

echo "==> Deployment Complete & Verified Live!"
