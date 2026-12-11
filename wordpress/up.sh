#!/bin/sh
set -eu
cd "$(dirname "$0")/.."

if [ ! -e .env ]; then
    (umask 077; set -C; {
        printf 'DOM_DB_PASSWORD=%s\n' "$(openssl rand -hex 24)"
        printf 'DOM_ADMIN_PASSWORD=%s\n' "$(openssl rand -hex 24)"
    } > .env)
fi

npm run wp:build
docker compose up -d --build --wait db mailpit wordpress gateway
docker compose run --build --rm -T --env-from-file .env \
    -v "$PWD/wordpress/setup-pages.php:/tmp/setup-pages.php:ro" \
    -v "$PWD/wordpress/install.sh:/tmp/dom-install.sh:ro" cli sh /tmp/dom-install.sh < /dev/null
