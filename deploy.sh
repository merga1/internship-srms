#!/usr/bin/env bash
set -euo pipefail

# AlwaysData deployment / update script for SRMS (Laravel 12)
# Run from the project root over SSH: bash deploy.sh

echo "==> Pulling latest code from origin/main..."
git pull origin main

echo "==> Installing production PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Running database migrations..."
php artisan migrate --force

echo "==> Linking public storage (avatars)..."
php artisan storage:link || true

echo "==> Building frontend assets (if Node/npm available)..."
if command -v npm >/dev/null 2>&1; then
    npm ci
    npm run build
else
    echo "    NOTE: npm not found. Build locally with 'npm run build' and upload public/build/ via SFTP/SCP."
fi

echo "==> Caching config, routes, and views..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Deployment complete!"
