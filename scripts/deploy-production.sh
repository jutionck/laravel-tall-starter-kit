#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if [[ ! -f artisan ]]; then
    echo "artisan tidak ditemukan. Jalankan script dari root project."
    exit 1
fi

WITH_DOWN=0
if [[ "${1:-}" == "--down" ]]; then
    WITH_DOWN=1
fi

if [[ $WITH_DOWN -eq 1 ]]; then
    php artisan down --retry=60
fi

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci
npm run build

php artisan migrate --force
php artisan storage:link || true

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

php artisan queue:restart || true

if [[ $WITH_DOWN -eq 1 ]]; then
    php artisan up
fi

echo "Deploy selesai."
