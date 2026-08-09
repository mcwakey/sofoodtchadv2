# SoFood Tchad

Production Laravel website for SoFood Tchad, built from the approved design system and backed by the existing CMS.

## Stack

- Laravel 12 / PHP 8.2+
- Blade, Alpine.js, Tailwind CSS, Vite
- MySQL in production; SQLite is supported for local development and tests
- French, English and Arabic through the existing query/session locale mechanism
- Self-hosted Manrope, Fraunces and Noto Sans Arabic fonts

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm ci
npm run assets:images
npm run build
php artisan serve
```

The production content seeder contains verified starter content and authentic local assets. Administrator creation is opt-in through `ADMIN_EMAIL` and a unique `ADMIN_PASSWORD` of at least 16 characters. Do not run seeders over an existing production database.

## Verification

```bash
php artisan test
npm run test:e2e
npm audit
composer audit
```

The browser suite migrates and seeds its local database before starting its isolated test server. It covers desktop Chromium and a 390px mobile viewport, including RTL, navigation, native form validation and horizontal overflow.

## Content and operations

- Products, categories, sizes, prices, partners, articles, process steps, legal copy and contact settings remain CMS/database-driven.
- Contact and distributor submissions are stored before notification mail is sent.
- Analytics loads only when a measurement ID exists in CMS settings and the visitor consents.
- `/process` permanently redirects to `/about#processus`.
- `/export-distribution`, `/sitemap.xml`, canonical metadata and language alternates are included.

See [DEPLOY.md](DEPLOY.md) for the production release procedure.
