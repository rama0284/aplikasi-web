#!/usr/bin/env bash
set -euo pipefail

echo "==> Building frontend assets (Vite)"
npm ci
npm run build

echo "==> Caching Laravel config and routes"
php artisan config:cache
php artisan route:cache
