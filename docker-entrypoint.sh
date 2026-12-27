#!/bin/sh
set -eu

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force --no-interaction
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    mkdir -p /var/lib/app
    touch /var/lib/app/database.sqlite

    php artisan migrate --seed --force --no-interaction

    if [ ! -L public/storage ]; then
        php artisan storage:link --no-interaction
    fi
fi

exec "$@"
