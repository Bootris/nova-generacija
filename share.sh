#!/usr/bin/env bash
# Share the local site with someone outside (e.g. the client, for feedback)
# through a free pinggy.io SSH tunnel. Nothing to install: only ssh is used.
# Ctrl+C stops the tunnel and the shared copy of the site.
#
#   ./share.sh            # shares on port 8001
#   PORT=8002 ./share.sh  # if 8001 is taken
set -euo pipefail
cd "$(dirname "$0")"

PORT="${PORT:-8001}"
ADMIN="pregled-$(head -c 6 /dev/urandom | od -An -tx1 | tr -d ' \n')"

if curl -s -o /dev/null "http://127.0.0.1:$PORT"; then
    echo "Port $PORT je zauzet. Pokreni sa drugim portom: PORT=8002 ./share.sh" >&2
    exit 1
fi

[ -f public/build/manifest.json ] || npm run build

# A separate copy of the local site (same database and files), safe to expose:
# no error details, and the admin on a random address instead of /admin.
# .env is not touched; these values only apply to this copy.
APP_DEBUG=false ADMIN_PATH="$ADMIN" PHP_CLI_SERVER_WORKERS=4 \
    php -d upload_max_filesize=48M -d post_max_size=50M artisan serve \
    --host=127.0.0.1 --port="$PORT" --no-reload >/dev/null 2>&1 &
SERVER=$!
trap 'kill "$SERVER" 2>/dev/null || true' EXIT

for _ in $(seq 1 20); do
    curl -s -o /dev/null "http://127.0.0.1:$PORT/sr" && break
    sleep 0.5
done

cat <<EOF

  Link za klijenta: adresa https://….pinggy… koja se pojavi ispod (dodaj /sr ili /en).
  Admin, samo za tebe: <ista adresa>/$ADMIN
  Besplatan tunel traje 60 minuta i svaki put dobija novu adresu: posle samo pokreni ponovo.
  Ctrl+C gasi deljenje.

EOF

ssh -p 443 -o StrictHostKeyChecking=accept-new -o ServerAliveInterval=30 \
    -R0:127.0.0.1:"$PORT" a.pinggy.io
