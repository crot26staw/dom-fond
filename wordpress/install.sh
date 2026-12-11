#!/bin/sh
# Executed by the WordPress CLI container after Apache and MariaDB are ready.
set -eu

dom_initial_password=${DOM_ADMIN_PASSWORD:?}
unset DOM_ADMIN_PASSWORD DOM_DB_PASSWORD
if ! wp core is-installed --skip-plugins --skip-themes; then
    printf '%s\n' "$dom_initial_password" | wp core install --skip-plugins --skip-themes \
        --url="$DOM_SITE_URL" --title='Благотворительный фонд «ДОМ»' \
        --admin_user=dom_admin --admin_email=admin@dom-fond.test \
        --prompt=admin_password --skip-email
fi
unset dom_initial_password

if ! wp language core is-installed ru_RU; then
    wp language core install ru_RU
fi
wp site switch-language ru_RU

if ! wp plugin is-installed carbon-fields; then
    curl --fail --location --proto '=https' --proto-redir '=https' --retry 2 -o /tmp/carbon-fields.zip https://carbonfields.net/zip/v3.6.11/
    printf '%s\n' '9318fab722781f466cb86e6ee3abbeff6f50c8651685d4fa6a25bcfecbf02867  /tmp/carbon-fields.zip' | sha256sum -c -
    wp plugin install /tmp/carbon-fields.zip
fi
if ! wp plugin is-installed wordpress-seo; then
    wp plugin install wordpress-seo --version=29.0
fi
if ! wp plugin is-installed wp-mail-smtp; then
    wp plugin install wp-mail-smtp --version=4.10.5
fi
wp theme activate dom-fond --skip-plugins
wp plugin activate carbon-fields wordpress-seo wp-mail-smtp adaptive-media-webp

# Complete the initial page setup on retries, then preserve subsequent editor changes.
if ! wp option get dom_fond_pages >/dev/null 2>&1; then
    wp rewrite structure '/%postname%/'
    wp eval-file /tmp/setup-pages.php
fi
wp dom-fond seed
wp dom-fond seed-legal
wp plugin list --status=active --fields=name,status,version
