# Quickstart: Simple EC Site

**Date**: 2026-03-08
**Branch**: `001-simple-ec-site`

Use this document to validate that the application is running correctly after
setup or after completing a user story phase.

---

## Prerequisites

- PHP 8.2+ installed (`php --version`)
- Composer installed (`composer --version`)
- Node.js 18+ and npm installed (`node --version`, `npm --version`)
- MySQL 8.x running (or skip for SQLite-only local dev — see note below)

---

## Setup Steps

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 3. Configure database in .env
#    For MySQL:
#      DB_CONNECTION=mysql
#      DB_DATABASE=ec_site
#      DB_USERNAME=root
#      DB_PASSWORD=secret
#
#    For SQLite (simplest for local dev):
#      DB_CONNECTION=sqlite
#      DB_DATABASE=/absolute/path/to/database/database.sqlite
#    Then create the file: touch database/database.sqlite

# 4. Run migrations and seed demo products
php artisan migrate --seed

# 5. Create storage symlink for product images
php artisan storage:link

# 6. Install frontend dependencies and compile assets
npm install
npm run dev      # leave running in a separate terminal, OR:
# npm run build  # for one-time build

# 7. Start the development server
php artisan serve
```

Application is available at: http://localhost:8000

---

## Validation Checklist

### US1 — Browse Product Catalog

- [ ] Open http://localhost:8000 — product cards appear (name, price, image)
- [ ] Click a product card — detail page loads with description and stock status
- [ ] Find a seeded out-of-stock product — "Add to Cart" button is disabled

### US2 — Shopping Cart

- [ ] On a product detail page, click "Add to Cart" — cart item count in header
  increments
- [ ] Navigate to http://localhost:8000/cart — items, quantities, line totals,
  and grand total are displayed correctly
- [ ] Change a quantity and save — totals update
- [ ] Remove an item — item disappears and total recalculates
- [ ] Try adding more than available stock — error message appears, quantity
  is capped

### US3 — Checkout

- [ ] With items in cart, navigate to http://localhost:8000/checkout — form
  displays with order summary
- [ ] Submit form with an empty required field — validation errors appear inline
  without losing other field values
- [ ] Fill all fields correctly and submit — redirected to confirmation page
  with order number and itemized summary
- [ ] Check database: `orders` and `order_items` records created; product
  `stock` decremented

### US4 — Admin Product Management

- [ ] Open http://localhost:8000/admin/products — product list appears
- [ ] Click "Create" — form loads
- [ ] Fill form with name, description, price (e.g. 1980), stock (e.g. 10),
  upload an image — submit → redirected to list, new product visible
- [ ] New product visible on storefront home page
- [ ] Edit product price — updated price shown on storefront
- [ ] Delete a product — removed from storefront; existing order items retain
  name/price snapshots in database

---

## Running Tests

```bash
# Run all feature tests (uses SQLite in-memory via phpunit.xml config)
php artisan test

# Run a specific test file
php artisan test tests/Feature/CartTest.php

# Run with coverage (requires Xdebug or PCOV)
php artisan test --coverage
```

All tests should pass (green) before merging to main.

---

## Common Issues

| Symptom | Likely Cause | Fix |
|---------|-------------|-----|
| Images not loading | Storage symlink missing | `php artisan storage:link` |
| 500 on first load | `.env` not configured | Copy `.env.example`, run `key:generate` |
| Migration error | DB credentials wrong | Check `.env` DB_* values |
| CSS not loading | Vite not running | Run `npm run dev` or `npm run build` |
| Tests fail on DB | Wrong test DB config | Check `phpunit.xml` for SQLite env vars |
