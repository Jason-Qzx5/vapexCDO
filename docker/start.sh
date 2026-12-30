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
cp -n /var/www/html/static-assets/products/* /var/data/storage/app/public/products/
chown -R www-data:www-data /var/data /var/www/html/storage /var/www/html/bootstrap/cache

cd /var/www/html

su -s /bin/sh www-data -c 'cd /var/www/html && php artisan config:clear'
su -s /bin/sh www-data -c 'cd /var/www/html && php artisan view:clear'
su -s /bin/sh www-data -c 'cd /var/www/html && php artisan migrate --force'
su -s /bin/sh www-data -c 'cd /var/www/html && php artisan db:seed --force'
su -s /bin/sh www-data -c 'cd /var/www/html && php artisan storage:link --force'
su -s /bin/sh www-data -c 'cd /var/www/html && php artisan config:cache'
su -s /bin/sh www-data -c 'cd /var/www/html && php artisan route:cache'
su -s /bin/sh www-data -c 'cd /var/www/html && php artisan view:cache'

exec apache2-foreground
