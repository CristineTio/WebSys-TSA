#!/bin/sh
set -e

cd /app

# Render currently falls back safely to SQLite when PostgreSQL is not configured.
if [ "$DB_CONNECTION" = "pgsql" ] && { [ -z "$DB_HOST" ] || [ "$DB_HOST" = "127.0.0.1" ] || [ -z "$DB_DATABASE" ] || [ "$DB_DATABASE" = "laravel" ]; }; then
    export DB_CONNECTION=sqlite
    export DB_DATABASE=/app/database/database.sqlite
    export SESSION_DRIVER=file
    export CACHE_STORE=file
    export QUEUE_CONNECTION=sync
fi

if [ "$DB_CONNECTION" = "sqlite" ]; then
    mkdir -p /app/database
    touch "${DB_DATABASE:-/app/database/database.sqlite}"
fi

php artisan config:clear
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
