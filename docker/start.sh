#!/bin/sh
set -e

mkdir -p /var/data
touch /var/data/database.sqlite

cd /var/www/html

php artisan config:clear
php artisan view:clear
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link 2>/dev/null || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
