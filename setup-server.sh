#!/bin/bash
# İLK KURULUM - Sunucuda bir kez çalıştır.
# Kullanım: SSH ile bağlan, sonra:
#   cd ~ && git clone https://github.com/ozmrtt19033/akkurumsal.git && cd akkurumsal && bash setup-server.sh

set -e
cd "$(dirname "$0")"

echo ">>> .env oluşturuluyor..."
[ -f .env ] || cp .env.example .env

echo ">>> Composer..."
composer install --no-dev --optimize-autoloader

echo ">>> NPM build..."
npm ci
npm run build

echo ">>> Laravel key..."
php artisan key:generate --force

echo ""
echo "=============================================="
echo "  Şimdi .env dosyasını düzenle:"
echo "  nano .env"
echo ""
echo "  Doldur: APP_URL, DB_*, ETKIN_API_HASH, ETKIN_API_EMAIL"
echo "  Kaydet: Ctrl+O, Enter, Ctrl+X"
echo "=============================================="
echo ""
echo "  Sonra şu komutları çalıştır:"
echo "  php artisan migrate --force"
echo "  php artisan storage:link"
echo "  php artisan config:cache"
echo "  php artisan etkin:sync-categories"
echo "  php artisan etkin:sync-products"
echo ""
echo "  cPanel'de domain document root: $(pwd)/public"
echo "=============================================="
