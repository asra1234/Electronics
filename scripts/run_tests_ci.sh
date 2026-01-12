#!/usr/bin/env bash
set -euo pipefail

# Run Laravel Feature tests in CI or locally. The script supports two modes:
# - If Docker Compose with the `app` service is present, run migrations/tests inside the `app` container.
# - Otherwise, run migrations/tests on the host (CI runners with PHP installed).

CACHE_OVERRIDE=${CI_USE_HOST_DB:-}

# Force testing configuration unless CI_USE_HOST_DB is set in the environment.
APP_ENV=testing
DB_CONNECTION=sqlite
DB_DATABASE=/tmp/testing.sqlite
CACHE_DRIVER=array
SESSION_DRIVER=array
QUEUE_CONNECTION=sync
MAIL_MAILER=array

export APP_ENV DB_CONNECTION DB_DATABASE CACHE_DRIVER SESSION_DRIVER QUEUE_CONNECTION MAIL_MAILER

echo "Using DB: $DB_CONNECTION -> $DB_DATABASE"

if command -v docker >/dev/null 2>&1 && docker compose ps app >/dev/null 2>&1; then
  echo "Detected Docker Compose 'app' service — running inside container."
  docker compose exec app bash -lc "mkdir -p \$(dirname $DB_DATABASE) && touch $DB_DATABASE && APP_ENV=$APP_ENV DB_CONNECTION=$DB_CONNECTION DB_DATABASE=$DB_DATABASE CACHE_DRIVER=$CACHE_DRIVER SESSION_DRIVER=$SESSION_DRIVER QUEUE_CONNECTION=$QUEUE_CONNECTION MAIL_MAILER=$MAIL_MAILER php artisan migrate --force && APP_ENV=$APP_ENV DB_CONNECTION=$DB_CONNECTION DB_DATABASE=$DB_DATABASE CACHE_DRIVER=$CACHE_DRIVER SESSION_DRIVER=$SESSION_DRIVER QUEUE_CONNECTION=$QUEUE_CONNECTION MAIL_MAILER=$MAIL_MAILER vendor/bin/phpunit --testsuite=Feature --testdox"
else
  echo "No Docker Compose 'app' service found — running on host. Ensure PHP + Composer are installed."
  mkdir -p "$(dirname "$DB_DATABASE")"
  touch "$DB_DATABASE"
  export APP_ENV DB_CONNECTION DB_DATABASE CACHE_DRIVER SESSION_DRIVER QUEUE_CONNECTION MAIL_MAILER
  php artisan migrate --force --env=testing
  vendor/bin/phpunit --testsuite=Feature --testdox
fi

echo "Done."
