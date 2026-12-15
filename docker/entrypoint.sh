#!/bin/sh
set -e
cd /var/www/html

# Database SQLite tinggal di volume storage agar persisten.
mkdir -p storage/app/public storage/framework/cache/data \
    storage/framework/sessions storage/framework/views storage/logs
touch "${DB_DATABASE:-/var/www/html/storage/database.sqlite}"
chown -R www-data:www-data storage bootstrap/cache

# Migrasi aman dijalankan tiap start; seeding TIDAK otomatis
# (jalankan manual sekali: php artisan db:seed --force).
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
