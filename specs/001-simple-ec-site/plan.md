# Implementation Plan: Simple EC Site

**Branch**: `001-simple-ec-site` | **Date**: 2026-03-08 | **Spec**: [spec.md](./spec.md)
**Input**: Feature specification from `/specs/001-simple-ec-site/spec.md`

## Summary

Build a simple, server-rendered e-commerce storefront using Laravel 11 (MVC +
Eloquent + Blade). The site allows any guest visitor to browse products, manage
a session-based cart, and place orders. An unprotected admin area allows product
management. No authentication is in scope. Payment processing is explicitly
excluded — checkout ends at order confirmation.

## Technical Context

**Language/Version**: PHP 8.2+
**Framework**: Laravel 11.x
**Primary Dependencies**: Laravel 11.x (Eloquent ORM, Blade), Tailwind CSS via
Vite, Intervention Image (optional, only if image resizing needed)
**Storage**: MySQL 8.x (production); SQLite in-memory for tests
**Testing**: PHPUnit (bundled with Laravel 11)
**Target Platform**: Web server (Linux/Windows); local dev via `php artisan serve`
**Project Type**: web-service (server-rendered MVC web application)
**Performance Goals**: Page load ≤ 2s for catalog page with ≤ 100 products
**Constraints**: No auth packages (Breeze, Jetstream, Sanctum, Passport prohibited);
no SPA frameworks (Alpine.js permitted if needed); prices as integer yen
**Scale/Scope**: Small prototype; single store, ≤ a few hundred products

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Status | Notes |
|-----------|--------|-------|
| I. Laravel Conventions First | ✅ PASS | MVC controllers, Eloquent models, Blade views, artisan scaffolding, routes in `web.php` only |
| II. No Authentication | ✅ PASS | Guest sessions for cart/checkout; no auth packages installed; admin routes are public (prototype) |
| III. Simplicity & YAGNI | ✅ PASS | No service layer introduced unless logic is reused across controllers; no repository pattern |
| IV. Test Coverage for Critical Paths | ✅ PASS | Feature tests planned for every HTTP endpoint; stock decrement unit test planned |
| V. Transparent Data Integrity | ✅ PASS | Form Requests for checkout + admin product forms; DB migrations with NOT NULL / FK constraints; integer yen prices |

**Gate result**: All principles satisfied. No violations to record. Proceed to Phase 0.

## Project Structure

### Documentation (this feature)

```text
specs/001-simple-ec-site/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/           # Phase 1 output
│   └── web-routes.md
└── tasks.md             # Phase 2 output (/speckit.tasks — NOT created here)
```

### Source Code (repository root — Laravel standard layout)

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── ProductController.php      # US1: product browsing
│   │   ├── CartController.php         # US2: cart management
│   │   ├── CheckoutController.php     # US3: checkout + order placement
│   │   └── Admin/
│   │       └── ProductController.php  # US4: admin product CRUD
│   └── Requests/
│       ├── CheckoutRequest.php
│       └── Admin/
│           └── ProductRequest.php
├── Models/
│   ├── Product.php
│   ├── Order.php
│   └── OrderItem.php
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php              # shared layout with cart count in header
│   ├── products/
│   │   ├── index.blade.php            # US1: product catalog (home page)
│   │   └── show.blade.php             # US1: product detail
│   ├── cart/
│   │   └── index.blade.php            # US2: cart page
│   ├── checkout/
│   │   ├── index.blade.php            # US3: checkout form
│   │   └── confirmation.blade.php     # US3: order confirmation
│   └── admin/
│       └── products/
│           ├── index.blade.php        # US4: admin product list
│           ├── create.blade.php       # US4: new product form
│           └── edit.blade.php         # US4: edit product form
database/
├── migrations/
│   ├── xxxx_create_products_table.php
│   ├── xxxx_create_orders_table.php
│   └── xxxx_create_order_items_table.php
└── seeders/
    └── ProductSeeder.php              # demo products for local dev
routes/
└── web.php                            # all routes declared here
public/
└── (Vite-compiled assets)
storage/
└── app/public/products/               # uploaded product images
tests/
└── Feature/
    ├── ProductBrowsingTest.php
    ├── CartTest.php
    ├── CheckoutTest.php
    └── Admin/
        └── ProductManagementTest.php
```

**Structure Decision**: Standard Laravel single-project layout. No separate
frontend directory because Blade handles all templating server-side. Vite is
used only for CSS/JS asset bundling, not as an SPA entrypoint.

## Complexity Tracking

> No constitution violations — table intentionally empty.
