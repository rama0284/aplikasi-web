#!/usr/bin/env bash
set -euo pipefail

echo "==> Building frontend assets (Vite)"
npm ci
npm run build

echo "==> Preparing writable storage for the build step"
mkdir -p /tmp/storage/framework/views \
    /tmp/storage/framework/cache/data \
    /tmp/storage/framework/sessions \
    /tmp/storage/logs \
    /tmp/bootstrap/cache

echo "==> Caching Laravel config & routes"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Running database migrations"
php artisan migrate --force
