#!/usr/bin/env bash
# Rebuild the local copy of panrelief.com from a Hostinger backup.
#
#   local/setup.sh <backup.tar.gz> <backup.sql>
#
# Needs: brew install php mariadb wp-cli && brew services start mariadb
# Result: local/site (gitignored), served by local/serve.sh at http://localhost:8881
# The repo's plugin/panrelief-widgets is symlinked in, so edits show on refresh.
set -euo pipefail

TAR=${1:?backup .tar.gz}
SQL=${2:?backup .sql}
ROOT=$(cd "$(dirname "$0")/.." && pwd)
SITE="$ROOT/local/site"
URL="http://localhost:8881"
DB=panrelief_local

rm -rf "$SITE" && mkdir -p "$SITE"
echo "Extracting files…"
tar -xzf "$TAR" -C "$SITE" --strip-components=4 './domains/*/public_html'

echo "Importing database…"
mariadb -e "DROP DATABASE IF EXISTS $DB; CREATE DATABASE $DB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mariadb "$DB" < "$SQL"

cd "$SITE"
rm -f wp-config.php
wp config create --dbname="$DB" --dbuser="$(whoami)" --dbpass="" --dbhost=localhost --skip-check --quiet
wp config set WP_ENVIRONMENT_TYPE local --quiet
wp config set WP_DEBUG true --raw --quiet
wp config set WP_DEBUG_DISPLAY false --raw --quiet
wp config set WP_DEBUG_LOG true --raw --quiet

OLD=$(wp option get siteurl)
echo "Rewriting $OLD -> $URL"
wp search-replace "$OLD" "$URL" --all-tables --precise --quiet
wp search-replace "https://panrelief.com" "$URL" --all-tables --precise --quiet

# Hostinger-only helpers do nothing useful here.
rm -f wp-content/mu-plugins/hostinger-*.php

# Never send real email from the local copy (contact/volunteer/newsletter forms).
cat > wp-content/mu-plugins/local-no-mail.php <<'PHP'
<?php
// Local only: log mail instead of sending it.
add_filter( 'pre_wp_mail', function ( $null, $atts ) {
	error_log( 'local-no-mail: ' . ( is_array( $atts['to'] ) ? implode( ',', $atts['to'] ) : $atts['to'] ) . ' | ' . $atts['subject'] );
	return true;
}, 10, 2 );
PHP

# Use the repo's plugin instead of the backup's copy.
rm -rf wp-content/plugins/panrelief-widgets
ln -s "$ROOT/plugin/panrelief-widgets" wp-content/plugins/panrelief-widgets

# Local login (the real admin account's password is unknown to us and stays that way).
wp user create localdev localdev@example.test --role=administrator --user_pass=localdev --quiet 2>/dev/null || true

wp cache flush --quiet || true
wp elementor flush-css --quiet 2>/dev/null || true
echo "Done. Run local/serve.sh, then open $URL (admin: localdev / localdev)."
