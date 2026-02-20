#!/bin/bash
# Güncelleme deploy - Sunucuda: cd ~/akkurumsal && bash deploy.sh
# Veya yerelden: ssh akkurumsal@185.126.217.130 "cd ~/akkurumsal && bash deploy.sh"

set -e
cd "$(dirname "$0")"

echo ">>> Git pull..."
git pull origin main

echo ">>> Composer..."
composer install --no-dev --optimize-autoloader

echo ">>> NPM build..."
npm ci --no-audit --no-fund
npm run build

echo ">>> Artisan..."
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ">>> Deploy tamamlandi."
