#!/bin/sh
set -eu
if [ -n "${POPSHOP_SECRET:-}" ]; then
  export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256",getenv("POPSHOP_SECRET"),true));')"
fi
: "${APP_KEY:?APP_KEY required}"
: "${DB_URL:?DB_URL required}"
export APP_URL="${RENDER_EXTERNAL_URL:-${APP_URL:-http://localhost}}"
sed -i "s/^Listen 80$/Listen ${PORT:-80}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf
php artisan migrate --force
php artisan db:seed --force
mkdir -p storage/app/public/products
cp -n database/seeders/photos/*.jpg storage/app/public/products/
if [ ! -L public/storage ]; then php artisan storage:link; fi
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
