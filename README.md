# Book Promotion

A Laravel 13 and Vue application for promoting books. Authors can manage books and book promotions, administrators can manage authors, orders, contact inquiries, and subscribers, and visitors can browse the public catalog.

## Requirements

- PHP 8.3 or later with the extensions required by Laravel
- Composer
- Node.js and npm
- SQLite for the default local database (or another database supported by Laravel)
- Stripe CLI, optional, for testing local Stripe webhooks

## Local setup

From the project root:

1. Create the SQLite database file. The file is intentionally not committed:

   ```bash
   mkdir -p database
   touch database/database.sqlite
   ```

2. Install dependencies, create `.env`, generate the application key, run migrations, and build frontend assets:

   ```bash
   composer run setup
   ```

3. Edit `.env` and set the administrator credentials before seeding:

   ```dotenv
   BOOK_PROMOTION_ADMIN_EMAIL=admin@example.test
   BOOK_PROMOTION_ADMIN_PASSWORD=choose-a-strong-local-password
   ```

   The example environment uses SQLite. If you choose a different database, set its `DB_*` values in `.env` and create the database before migrating.

4. Seed the administrator, four promotion plans, and sample books:

   ```bash
   php artisan db:seed
   ```

   Seeding again updates the administrator password to the value currently configured in `.env`.

5. Link uploaded book covers so the web server can serve them:

   ```bash
   php artisan storage:link
   ```

6. Start the development services:

   ```bash
   composer run dev
   ```

   This starts the Laravel server, queue worker, log viewer, and Vite development server. Open the URL printed by the server, usually `http://localhost:8000`.

## Application pages

- Public home: `/`
- Book catalog: `/books`
- Book details: `/books/{book}`
- Contact form: `/contact`
- Author registration: `/register`
- Author login: `/author/login`
- Administrator login: `/admin/login`

Sign in to the administrator account using the email and password configured in `.env`. Authors can register through the public registration page.

## Stripe test mode (optional)

Set the Stripe test credentials in `.env`:

```dotenv
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

For local webhook delivery, install and authenticate the Stripe CLI, then run this in a separate terminal while the app is running:

```bash
stripe listen --forward-to localhost:8000/stripe/webhook
```

Copy the `whsec_...` value printed by the CLI into `STRIPE_WEBHOOK_SECRET`. Restart the app after changing environment values. Use Stripe test cards from Stripe's documentation; do not use live keys or real card details for local testing.

## Email configuration

The default `.env.example` sets `MAIL_MAILER=log`, so contact form replies are written to `storage/logs/laravel.log` instead of being sent. Configure the `MAIL_*` settings in `.env` to deliver email through an SMTP server or another supported mailer.

## Useful commands

```bash
php artisan migrate                 # Apply pending migrations
php artisan db:seed                 # Seed the admin and sample catalog
php artisan storage:link            # Publish the public storage symlink
php artisan test --compact          # Run the test suite
npm run check                       # Check frontend formatting and lint
npm run types:check                 # Check Vue and TypeScript types
npm run build                       # Build production frontend assets
```
