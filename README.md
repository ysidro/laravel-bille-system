# Laravel Billing System

Invoicing and billing application for a small services business, built with Laravel and Filament. The interface is in Spanish; invoices and emails can be issued in Spanish or English.

## Features

- **Clients and projects**, with their invoices in one place
- **Invoices** with line items, tax, discount and an optional 10% retention
- **Payments**, with invoice status updated from the amount paid
- **PDF and email delivery**, with your company logo and colour
- **Recurring billing** (monthly, quarterly, yearly)
- **Scheduled jobs** that send due invoices and mark overdue ones
- **Expenses** and dashboard widgets

## Stack

PHP 8.2+, Laravel, Filament, MySQL. PDFs are rendered from Blade views.

## Where to look

| Area | File |
|---|---|
| Invoice totals, status and numbering | `app/Models/Invoice.php` |
| Recurring billing job | `app/Console/Commands/SendScheduledInvoices.php` |
| Admin screens | `app/Filament/Resources/` |
| PDF template | `resources/views/invoices/pdf.blade.php` |
| Tests | `tests/Feature/InvoiceTest.php` |

## Setup

You need PHP 8.2+, Composer and a MySQL database.

```bash
composer install
cp .env.example .env        # then set the DB_* values for MySQL
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan make:filament-user
php artisan serve
```

Sign in at `/admin`, then fill in your company settings. Scheduled jobs need `php artisan schedule:work` locally, or a cron entry for `schedule:run` on a server.

## Tests

```bash
php artisan test
```

Tests run on in-memory SQLite and cover totals, payment status, overdue marking, recurring billing and invoice numbering.

## Deployment

`deploy/` holds a setup script for an Ubuntu server (Amazon Lightsail), Nginx and Supervisor configuration, and an update script. Replace `billing.example.com` with your own domain.

## Known limitations

- The dashboard uses MySQL date functions, so SQLite is only suitable for running the tests.
- Company details and defaults are geared to the Dominican Republic (RNC tax ID, `America/Santo_Domingo` time zone).
