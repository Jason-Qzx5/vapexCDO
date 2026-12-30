# VapeX

VapeX is a Laravel 12 business and product information website with an admin area for managing product details, stock, profile ratings, and product images.

## Local development

Requirements: PHP 8.3+, Composer, Node.js, and npm.

```sh
composer install
npm ci
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before running the seeder to create the local admin account.

## Deploy to Render

This repository includes a Render Blueprint (`render.yaml`) and Docker runtime. In Render, choose **New → Blueprint**, connect this GitHub repository, and apply the Blueprint.

Set the following environment values when prompted:

- `APP_URL`: the Render service URL
- `ADMIN_EMAIL`: the admin account email
- `ADMIN_PASSWORD`: a strong, unique password stored only in Render

The Blueprint uses a persistent disk for the SQLite database and uploaded product images. The service runs migrations and seeds the admin/products on startup.

## Admin

Sign in at `/admin/login`. Manage product names, images, publication, inventory, profile ratings, and recommendation text. Public product pages show published products and available stock.

## Testing

```sh
php artisan test
npm run build
```
