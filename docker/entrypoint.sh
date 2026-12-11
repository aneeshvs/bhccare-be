#!/bin/sh
# BHC APP Laravel API container start-up.
set -eu

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY is not set. Generate one with: php artisan key:generate --show" >&2
    exit 1
fi

# Public link for generated PDFs (storage/app/public -> public/storage).
[ -e public/storage ] || php artisan storage:link --no-interaction >/dev/null

# Migrations run only where explicitly asked (local compose, or a one-off ECS task).
# Never on every web container start in production.
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

# Cache config/routes/views from the environment this container was started with.
php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

chown -R www-data:www-data storage bootstrap/cache

exec docker-php-entrypoint "$@"
