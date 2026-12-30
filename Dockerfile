FROM node:22 AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

FROM php:8.3-apache AS runtime

RUN apt-get update && apt-get install -y git unzip libpng-dev libzip-dev libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite pdo_mysql mbstring zip bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY --chown=www-data:www-data . .
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build

RUN a2enmod rewrite headers \
    && sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf \
    && printf '\n<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' >> /etc/apache2/apache2.conf \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p /var/data \
    && chown -R www-data:www-data /var/www/html /var/data

COPY docker/start.sh /usr/local/bin/vapex-start
RUN chmod +x /usr/local/bin/vapex-start

EXPOSE 10000
CMD ["/usr/local/bin/vapex-start"]
