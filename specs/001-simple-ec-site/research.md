# Research: Simple EC Site

**Phase**: 0 — Outline & Research
**Date**: 2026-03-08
**Branch**: `001-simple-ec-site`

---

## 1. Guest Cart Implementation in Laravel

**Decision**: Use Laravel's built-in session (`session()` helper / `Session`
facade) to store the cart as a keyed array: `cart.items` →
`[product_id => ['qty' => N, 'price' => M]]`. No separate `carts` database
table.

**Rationale**: Laravel sessions are stable across page requests within a
browser tab, require zero extra packages, and align with Principle II (no
auth, no user records). The cart is ephemeral by design — it does not need to
survive session expiry.

**Alternatives considered**:
- **Database cart table**: Rejected — adds schema/ORM complexity for data that
  is inherently transient and not tied to a user identity.
- **Cookie-only cart**: Rejected — cookies have size limits and expose cart
  data on the client.

---

## 2. Image Storage Strategy

**Decision**: Use Laravel's public disk (`storage/app/public/`) with a storage
symlink (`php artisan storage:link`). Product images are uploaded via the admin
form and stored at `storage/app/public/products/{filename}`, served as
`/storage/products/{filename}`.

**Rationale**: Built into Laravel, zero dependencies, works with `php artisan
serve` locally. Principle III (YAGNI) rules out cloud storage (S3) for this
prototype.

**Alternatives considered**:
- **S3/cloud storage**: Rejected for this scope — prototype does not require
  CDN distribution or horizontal scaling.
- **Base64 in database**: Rejected — bloats DB and violates standard Laravel
  file handling.

---

## 3. Stock Concurrency (Oversell Prevention)

**Decision**: Use a database-level atomic decrement with a conditional update
inside a transaction at order creation time:

```php
DB::transaction(function () use ($cart, $checkoutData) {
    foreach ($cart as $productId => $item) {
        $affected = Product::where('id', $productId)
            ->where('stock', '>=', $item['qty'])
            ->decrement('stock', $item['qty']);
        if ($affected === 0) {
            throw new \Exception("Stock insufficient for product {$productId}");
        }
    }
    // create Order + OrderItems
});
```

**Rationale**: Prevents overselling under concurrent requests without requiring
a separate reservation/locking table. The `affected === 0` check detects both
out-of-stock and race conditions atomically. Aligns with Principle V (data
integrity).

**Alternatives considered**:
- **Pessimistic locking (`lockForUpdate`)**: Valid, but heavier — the
  conditional `where('stock', '>=', qty)` + `decrement` is simpler and
  sufficient for this scale.
- **Queue-based reservation**: Over-engineered for this scope (Principle III).

---

## 4. Price Storage Format

**Decision**: Store all prices as integers representing yen (JPY). No decimals.
A product priced at ¥1,980 is stored as `1980`.

**Rationale**: JPY has no sub-unit, so integer storage is exact and avoids
floating-point errors entirely. Mandated by Principle V.

**Alternatives considered**:
- **DECIMAL(10,2)**: Correct for multi-currency setups with cents; unnecessary
  here since JPY is always whole yen.

---

## 5. Admin Area Security

**Decision**: Admin routes (`/admin/*`) are publicly accessible in this
prototype — no authentication middleware applied, per constitution Principle II.
A `TODO` comment will be placed in `routes/web.php` to indicate the hook point
for future auth middleware.

**Rationale**: Principle II explicitly excludes auth for this iteration. The
prototype is not intended for production deployment without adding auth later.

**Alternatives considered**:
- **HTTP Basic Auth via nginx**: Rejected as it introduces deployment-specific
  configuration outside the Laravel project.

---

## 6. Routing Strategy

**Decision**: All routes in `routes/web.php`. Use Laravel's `Route::resource`
for admin products and named manual routes for storefront flows:

| Group | Pattern |
|-------|---------|
| Storefront | `Route::get('/', ...)`, `Route::get('/products/{product}', ...)` |
| Cart | `Route::get/post/patch/delete '/cart'` |
| Checkout | `Route::get/post '/checkout'`, `Route::get '/checkout/confirmation/{order}'` |
| Admin | `Route::resource('/admin/products', ...)` |

**Rationale**: `Route::resource` covers standard CRUD with 7 conventional
routes (index, create, store, show, edit, update, destroy), minimising
boilerplate and following Laravel conventions (Principle I).

---

## 7. Frontend Approach

**Decision**: Blade templates + Tailwind CSS (via Vite). No Alpine.js required
for the core scope — all interactions are standard form submissions and page
navigation. Alpine.js may be added later if quantity spinners or cart count
updates need to be clientside without a page reload.

**Rationale**: Keeps the stack minimal (Principle III). Tailwind via Vite is
the default in new Laravel 11 projects.

---

## 8. Testing Approach

**Decision**: PHPUnit feature tests in `tests/Feature/`. Use SQLite in-memory
database for test isolation (set in `phpunit.xml` env). Use Laravel's
`RefreshDatabase` trait. No browser/Dusk tests for this scope.

**Rationale**: Feature tests cover HTTP layer end-to-end (route → controller →
DB → response), satisfying Principle IV without the overhead of a browser
driver. SQLite in-memory keeps tests fast.

**Test file plan**:

| File | Covers |
|------|--------|
| `ProductBrowsingTest.php` | US1: catalog list, detail page, out-of-stock state |
| `CartTest.php` | US2: add, update qty, remove, stock cap |
| `CheckoutTest.php` | US3: form validation, order creation, stock decrement, empty cart redirect |
| `Admin/ProductManagementTest.php` | US4: CRUD for products, validation |
