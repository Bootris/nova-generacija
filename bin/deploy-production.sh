#!/usr/bin/env bash
# Rebuild the site in place on the production server, after new code has been
# rsynced in. Invoked over SSH by .github/workflows/deploy.yml; can also be run
# by hand as root:  bash <app>/bin/deploy-production.sh
#
# .env, database/database.sqlite, storage/ and vendor/ live only on the server:
# rsync never sends or deletes them.
set -euo pipefail

APP="$(cd "$(dirname "$0")/.." && pwd)"
cd "$APP"
export COMPOSER_ALLOW_SUPERUSER=1 NODE_OPTIONS=--max-old-space-size=1536
DB="$APP/database/database.sqlite"
BACKUPS="$APP/storage/backups"

env_value() { grep -E "^$1=" "$APP/.env" | tail -1 | cut -d= -f2- | tr -d '"' || true; }

# Preflight -------------------------------------------------------------------
if [ ! -f "$APP/.env" ]; then
    echo "GREŠKA: nema $APP/.env. Napravi ga na serveru iz .env.example pre prvog deploya." >&2
    exit 1
fi
if [ "$(env_value APP_DEBUG)" = "true" ]; then
    echo "GREŠKA: APP_DEBUG=true u produkcijskom .env-u otkriva podatke posetiocima." >&2
    exit 1
fi

FIRST_DEPLOY=0
if [ ! -f "$DB" ]; then
    # The seeder creates the admin account from SEED_ADMIN_*: refuse a guessable password.
    case "$(env_value SEED_ADMIN_PASSWORD)" in
        ""|change-me|password|secret)
            echo "GREŠKA: prvi deploy pravi admin nalog, a SEED_ADMIN_PASSWORD u .env-u je prazan ili podrazumevan." >&2
            exit 1 ;;
    esac
    FIRST_DEPLOY=1
fi

mkdir -p storage/app/public storage/app/private storage/framework/{cache/data,sessions,views,testing} storage/logs bootstrap/cache "$BACKUPS"

php artisan down --retry=15 || true
trap 'cd "$APP" && php artisan up || true' EXIT

composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress
npm ci --no-audit --no-fund
npm run build
rm -rf "$APP/node_modules"          # assets are already in public/build

# Database --------------------------------------------------------------------
if [ "$FIRST_DEPLOY" = "1" ]; then
    touch "$DB"
    php artisan migrate --force --seed --no-interaction
else
    # Migrations are one-way in production: keep a copy to restore from (last 10).
    STAMP="$(date +%F-%H%M%S)"
    if command -v sqlite3 >/dev/null 2>&1; then
        sqlite3 "$DB" ".backup '$BACKUPS/pre-deploy-$STAMP.sqlite'"
    else
        cp "$DB" "$BACKUPS/pre-deploy-$STAMP.sqlite"
    fi
    ls -1t "$BACKUPS"/pre-deploy-*.sqlite 2>/dev/null | tail -n +11 | xargs -r rm -f
    php artisan migrate --force --no-interaction
fi

php artisan storage:link >/dev/null 2>&1 || true

# Permissions -----------------------------------------------------------------
chown -R www-data:www-data "$APP"
chmod -R 775 "$APP/storage" "$APP/bootstrap/cache"
chmod 640 "$APP/.env"
chmod 775 "$APP/database"
chmod 664 "$DB"
chmod 700 "$BACKUPS"

# Caches (as the web user, so the files it writes stay writable for it) ---------
sudo -u www-data php artisan optimize:clear >/dev/null
sudo -u www-data php artisan optimize
sudo -u www-data php artisan filament:optimize

# The php-fpm service name depends on the PHP version on the server: find it.
FPM="$(systemctl list-units --no-legend --type=service 'php*-fpm.service' | awk '{print $1}' | head -1)"
systemctl reload "${FPM:?php-fpm servis nije pronađen}" || systemctl restart "$FPM"

echo "✅ $APP deployovan (${FPM}$( [ "$FIRST_DEPLOY" = 1 ] && echo ', prvi deploy: baza napravljena i seed-ovana'))."
