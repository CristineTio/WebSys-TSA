#!/bin/sh
set -e

cd /app

mkdir -p \
    /app/database \
    /app/storage/framework/cache/data \
    /app/storage/framework/sessions \
    /app/storage/framework/views \
    /app/storage/logs \
    /app/bootstrap/cache

# Support platforms that expose DATABASE_URL instead of DB_URL.
if [ -z "$DB_URL" ] && [ -n "$DATABASE_URL" ]; then
    export DB_URL="$DATABASE_URL"
fi

# Auto-select pgsql when a PostgreSQL connection URL is provided.
case "$DB_URL" in
    postgres://*|postgresql://*)
        export DB_CONNECTION=pgsql
        ;;
esac

# Fall back to SQLite only when PostgreSQL is not configured at all.
if [ "$DB_CONNECTION" = "pgsql" ] && [ -z "$DB_URL" ] && { [ -z "$DB_HOST" ] || [ "$DB_HOST" = "127.0.0.1" ] || [ -z "$DB_DATABASE" ] || [ "$DB_DATABASE" = "laravel" ]; }; then
    export DB_CONNECTION=sqlite
    export DB_DATABASE=/app/database/database.sqlite
    export SESSION_DRIVER=file
    export CACHE_STORE=file
    export QUEUE_CONNECTION=sync
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    touch "${DB_DATABASE:-/app/database/database.sqlite}"
fi

if [ "$APP_ENV" = "production" ] && [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY environment variable is not set." >&2
    exit 1
fi

php artisan optimize:clear
php artisan migrate --force

if [ "$RUN_SEEDER" = "true" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}" --no-reload
