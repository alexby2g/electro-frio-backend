#!/usr/bin/env sh
set -e

PORT="${PORT:-8080}"

# Railway asigna el puerto en tiempo de ejecución. Apache debe escucharlo.
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/*.conf

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan optimize:clear
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder --force
php artisan storage:link || true
php artisan config:cache
php artisan view:cache

exec apache2-foreground
