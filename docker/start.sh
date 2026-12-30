#!/bin/sh
set -e

mkdir -p /var/data
touch /var/data/database.sqlite
mkdir -p /var/data/storage/app/public
if [ -L /var/www/html/storage/app/public ]; then
    rm /var/www/html/storage/app/public
elif [ -d /var/www/html/storage/app/public ]; then
    cp -a /var/www/html/storage/app/public/. /var/data/storage/app/public/
    rm -rf /var/www/html/storage/app/public
fi
ln -s /var/data/storage/app/public /var/www/html/storage/app/public
chown -R www-data:www-data /var/data

cd /var/www/html

php artisan config:clear
php artisan view:clear
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
