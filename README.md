# VapeX

VapeX is a Laravel 12 product-information website. GitHub Pages serves a generated static snapshot for free; the Laravel admin and database are available only when running locally or on a Laravel host.

## Live static site

After the GitHub Pages workflow completes:

`https://Jason-Qzx5.github.io/vapexCDO/`

The static site includes product details, product images, stock, and star profiles as they were when the workflow built. It does not include sign-in, product editing, live stock updates, or image uploads.

To publish changed content, update the product seed data and push to `main`. GitHub Actions regenerates and deploys the static pages.

## Local development and admin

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

Set `ADMIN_EMAIL` and a strong `ADMIN_PASSWORD` in `.env` before seeding. The local admin is at `/admin/login`.

## Full Laravel hosting

For an online admin with persistent database, stock updates, and image uploads, deploy with the included Render Blueprint (`render.yaml`) instead of GitHub Pages. Render deployment requires an authorized account and an appropriate plan.

## Testing

```sh
php artisan test
npm run build
```
