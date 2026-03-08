---

description: "Task list for Simple EC Site implementation"
---

# Tasks: Simple EC Site

**Input**: Design documents from `/specs/001-simple-ec-site/`
**Prerequisites**: plan.md ✅, spec.md ✅, research.md ✅, data-model.md ✅, contracts/web-routes.md ✅

**Tests**: Feature tests are included for all HTTP endpoints per Constitution Principle IV.

**Organization**: Tasks are grouped by user story to enable independent implementation and
testing of each story.

## Format: `[ID] [P?] [Story?] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (US1–US4)
- Exact file paths are included in every task description

## Path Conventions

Laravel standard layout at repository root:
- Models: `app/Models/`
- Controllers: `app/Http/Controllers/`
- Requests: `app/Http/Requests/`
- Views: `resources/views/`
- Migrations: `database/migrations/`
- Seeders: `database/seeders/`
- Tests: `tests/Feature/`
- Routes: `routes/web.php`

---

## Phase 1: Setup (Project Initialization)

**Purpose**: Install and configure the Laravel project foundation

- [x] T001 Install Laravel 11 project (`composer create-project laravel/laravel .` if empty repo, or verify existing); confirm `php --version` ≥ 8.2 and `php artisan --version` shows Laravel 11.x
- [x] T002 Configure `.env`: set `DB_CONNECTION=mysql` + `DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` for local dev; configure `phpunit.xml` to use SQLite in-memory for tests (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`)
- [x] T003 [P] Install and configure Tailwind CSS via Vite: run `npm install -D tailwindcss postcss autoprefixer && npx tailwindcss init -p`; update `vite.config.js` content paths and add `@tailwind` directives to `resources/css/app.css`; run `npm run build` to verify compilation
- [x] T004 [P] Create public storage symlink for uploaded images: run `php artisan storage:link`; verify `public/storage` symlink exists pointing to `storage/app/public`

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Database schema, Eloquent models, seeder, and shared layout — MUST complete before any user story begins

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [x] T005 Create products migration: `php artisan make:migration create_products_table`; define columns per data-model.md — `id`, `name VARCHAR(255) NOT NULL`, `description TEXT NOT NULL`, `price INT UNSIGNED NOT NULL`, `stock INT UNSIGNED NOT NULL DEFAULT 0`, `image_path VARCHAR(255) NOT NULL`, `timestamps`
- [x] T006 [P] Create orders migration: `php artisan make:migration create_orders_table`; define columns per data-model.md — `id`, `order_number VARCHAR(20) UNIQUE NOT NULL`, `customer_name`, `customer_email`, `shipping_address`, `shipping_city`, `shipping_postal_code`, `total_amount INT UNSIGNED NOT NULL`, `timestamps`
- [x] T007 Create order_items migration: `php artisan make:migration create_order_items_table`; define columns per data-model.md — `id`, `order_id FK→orders.id CASCADE DELETE`, `product_id FK→products.id SET NULL NULLABLE`, `product_name VARCHAR(255) NOT NULL`, `unit_price INT UNSIGNED NOT NULL`, `quantity INT UNSIGNED NOT NULL`, `line_total INT UNSIGNED NOT NULL`, `timestamps`
- [x] T008 Run `php artisan migrate` to apply all three migrations in order; verify tables exist in database
- [x] T009 [P] Create Product Eloquent model in `app/Models/Product.php`: set `$fillable` (name, description, price, stock, image_path), add `hasMany(OrderItem::class)` relationship, add `scopeInStock` scope (`where('stock', '>', 0)`)
- [x] T010 [P] Create Order Eloquent model in `app/Models/Order.php`: set `$fillable` (order_number, customer_name, customer_email, shipping_address, shipping_city, shipping_postal_code, total_amount), add `hasMany(OrderItem::class)` relationship
- [x] T011 Create OrderItem Eloquent model in `app/Models/OrderItem.php`: set `$fillable` (order_id, product_id, product_name, unit_price, quantity, line_total), add `belongsTo(Order::class)` and `belongsTo(Product::class)` relationships (product nullable)
- [x] T012 Create ProductSeeder in `database/seeders/ProductSeeder.php`: insert 8–10 demo products per data-model.md seeder spec (range of prices ¥500–¥9,800, at least 1 with `stock = 0`); register seeder in `database/seeders/DatabaseSeeder.php`
- [x] T013 Create shared Blade layout in `resources/views/layouts/app.blade.php`: HTML5 boilerplate, Vite asset inclusion (`@vite`), top navigation bar with site name + cart item count (read from `session('cart', [])`), `@yield('content')` main area

**Checkpoint**: Run `php artisan migrate --seed` — zero errors, tables exist, demo products seeded

---

## Phase 3: User Story 1 — Browse Product Catalog (Priority: P1) 🎯 MVP

**Goal**: Visitors can browse all products and view individual product detail pages

**Independent Test**: Run `php artisan test tests/Feature/ProductBrowsingTest.php` — all pass.
Then open http://localhost:8000 and click through product cards and detail pages.

- [x] T014 [US1] Create feature test file `tests/Feature/ProductBrowsingTest.php`: write tests for (a) `GET /` returns 200 and shows product names, (b) `GET /products/{id}` returns 200 and shows name/description/price, (c) out-of-stock product detail page shows disabled Add to Cart button
- [x] T015 [US1] Register US1 routes in `routes/web.php`: `Route::get('/', [ProductController::class, 'index'])->name('products.index')` and `Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show')` with `use App\Http\Controllers\ProductController` import
- [x] T016 [US1] Create `app/Http/Controllers/ProductController.php` with `index()` (returns paginated Product collection, 12 per page, to `products/index` view) and `show(Product $product)` (returns single product to `products/show` view) using implicit route model binding
- [x] T017 [P] [US1] Create product catalog Blade view `resources/views/products/index.blade.php`: extends `layouts.app`, responsive grid of product cards each showing product name, price formatted as `¥{price}`, image (from `/storage/{image_path}`), link to detail page; include pagination links
- [x] T018 [P] [US1] Create product detail Blade view `resources/views/products/show.blade.php`: extends `layouts.app`, shows product name, full description, price (`¥{price}`), stock status text; POST form to `/cart` with `product_id` hidden input and quantity selector (min 1, max = stock); disable submit button and show "在庫なし" when `$product->stock === 0`
- [x] T019 [US1] Run `php artisan db:seed` if not already seeded; open http://localhost:8000 and confirm catalog page renders 8+ product cards; click a product and confirm detail page loads correctly

**Checkpoint**: `php artisan test tests/Feature/ProductBrowsingTest.php` passes — US1 is independently functional

---

## Phase 4: User Story 2 — Shopping Cart Management (Priority: P2)

**Goal**: Visitors can add products to a session cart, adjust quantities, remove items, and see totals

**Independent Test**: Run `php artisan test tests/Feature/CartTest.php` — all pass.
Then manually add/update/remove items and verify totals update.

- [x] T020 [US2] Create feature test file `tests/Feature/CartTest.php`: write tests for (a) `POST /cart` adds item to session and redirects to `/cart`, (b) `GET /cart` returns 200 with items and total, (c) `PATCH /cart/{id}` updates quantity and recalculates total, (d) `DELETE /cart/{id}` removes item, (e) adding quantity exceeding stock returns validation error
- [x] T021 [US2] Register US2 routes in `routes/web.php`: `Route::get('/cart', [CartController::class, 'index'])->name('cart.index')`, `Route::post('/cart', [CartController::class, 'store'])->name('cart.store')`, `Route::patch('/cart/{productId}', [CartController::class, 'update'])->name('cart.update')`, `Route::delete('/cart/{productId}', [CartController::class, 'destroy'])->name('cart.destroy')` with import
- [x] T022 [US2] Create `app/Http/Controllers/CartController.php` with: `index()` (build `$cartItems` array with Product lookups + line totals + grand total from `session('cart', [])`; pass to `cart/index` view); `store()` (validate product_id exists + qty ≥ 1 + qty ≤ stock; add to session cart using structure from research.md §1; redirect to `/cart`); `update(int $productId)` (validate new qty; update session; redirect to `/cart` with error if over stock); `destroy(int $productId)` (remove product from session cart; redirect to `/cart`)
- [x] T023 [US2] Create cart Blade view `resources/views/cart/index.blade.php`: extends `layouts.app`; table showing each cart item (image, name, unit price, quantity PATCH form, line total, DELETE form/button); grand total row; "Proceed to Checkout" link to `/checkout`; empty cart message when no items

**Checkpoint**: `php artisan test tests/Feature/CartTest.php` passes — US2 is independently functional

---

## Phase 5: User Story 3 — Checkout & Order Placement (Priority: P3)

**Goal**: Visitors can complete checkout, creating an order record and receiving a confirmation

**Independent Test**: Run `php artisan test tests/Feature/CheckoutTest.php` — all pass.
Then complete full manual checkout flow and verify order in database + stock decremented.

- [x] T024 [US3] Create feature test file `tests/Feature/CheckoutTest.php`: write tests for (a) `GET /checkout` with empty cart redirects to `/cart`, (b) `GET /checkout` with items returns 200, (c) `POST /checkout` with missing fields returns validation errors (form values preserved), (d) `POST /checkout` with valid data creates Order + OrderItems + decrements stock + clears session cart + redirects to confirmation, (e) `POST /checkout` when stock insufficient mid-checkout returns error and rolls back
- [x] T025 [US3] Create `app/Http/Requests/CheckoutRequest.php`: `rules()` returning validation for `customer_name` (required|string|max:255), `customer_email` (required|email|max:255), `shipping_address` (required|string|max:255), `shipping_city` (required|string|max:100), `shipping_postal_code` (required|string|max:20)
- [x] T026 [US3] Register US3 routes in `routes/web.php`: `Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')`, `Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')`, `Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation')` with import
- [x] T027 [US3] Create `app/Http/Controllers/CheckoutController.php` with: `index()` (guard: redirect to `/cart` if session cart empty; pass cart items + total to `checkout/index` view); `store(CheckoutRequest $request)` (DB::transaction: for each cart item check stock ≥ qty else throw and redirect back with error; decrement stock; create Order (generate order_number as `'ORD-'.date('Ymd').'-'.str_pad($order->id, 4, '0', STR_PAD_LEFT)`); create OrderItems with price snapshots; clear session cart; redirect to confirmation); `confirmation(Order $order)` (eager-load orderItems; pass to `checkout/confirmation` view)
- [x] T028 [P] [US3] Create checkout form Blade view `resources/views/checkout/index.blade.php`: extends `layouts.app`; POST form with fields for customer_name, customer_email, shipping_address, shipping_city, shipping_postal_code (all with `@error` inline validation display and `old()` value preservation); read-only order summary sidebar (items, quantities, prices, grand total)
- [x] T029 [P] [US3] Create order confirmation Blade view `resources/views/checkout/confirmation.blade.php`: extends `layouts.app`; show order number, customer name, shipping address; itemized table (product name, unit price, quantity, line total); grand total; "Continue Shopping" link to `/`

**Checkpoint**: `php artisan test tests/Feature/CheckoutTest.php` passes — US3 is independently functional

---

## Phase 6: User Story 4 — Product Management / Admin (Priority: P4)

**Goal**: Admin can create, edit, and delete products via `/admin/products` (no auth, prototype)

**Independent Test**: Run `php artisan test tests/Feature/Admin/ProductManagementTest.php` — all pass.
Then manually create a product, verify it appears on storefront, edit it, delete it.

- [x] T030 [US4] Create feature test directory and file `tests/Feature/Admin/ProductManagementTest.php`: write tests for (a) `GET /admin/products` returns 200 and lists products, (b) `GET /admin/products/create` returns 200, (c) `POST /admin/products` with valid data creates product and redirects, (d) `POST /admin/products` with missing fields returns validation errors, (e) `GET /admin/products/{id}/edit` returns 200, (f) `PUT /admin/products/{id}` updates product, (g) `DELETE /admin/products/{id}` deletes product and redirects; use `Storage::fake('public')` for image upload tests
- [x] T031 [US4] Create `app/Http/Requests/Admin/ProductRequest.php`: `rules()` returning `name` (required|string|max:255), `description` (required|string), `price` (required|integer|min:1), `stock` (required|integer|min:0), `image` (required_without:id|image|mimes:jpg,jpeg,png,gif,webp|max:2048) — make image optional on update using `$this->isMethod('PUT')`
- [x] T032 [US4] Register US4 admin routes in `routes/web.php`: `Route::resource('/admin/products', Admin\ProductController::class)` inside a route group with prefix `admin`; add `// TODO: add auth middleware here before production` comment; add `use App\Http\Controllers\Admin\ProductController as AdminProductController` import
- [x] T033 [US4] Create `app/Http/Controllers/Admin/ProductController.php` with full resource CRUD: `index()` (paginated 20/page → `admin/products/index`); `create()` (→ `admin/products/create`); `store(ProductRequest)` (store uploaded image to `storage/app/public/products/` via `$request->file('image')->store('products', 'public')`; create Product; redirect to index with success flash); `edit(Product)` (→ `admin/products/edit`); `update(ProductRequest, Product)` (optionally replace image — delete old file if new uploaded; update product; redirect to index); `destroy(Product)` (delete image file from storage; delete product; redirect to index)
- [x] T034 [P] [US4] Create admin product list Blade view `resources/views/admin/products/index.blade.php`: extends `layouts.app`; table with columns (image thumbnail, name, price, stock); Edit and Delete action buttons per row (Delete uses POST form with `@method('DELETE')`); "Add New Product" button linking to `/admin/products/create`; success/error flash message display
- [x] T035 [P] [US4] Create admin product create form Blade view `resources/views/admin/products/create.blade.php`: extends `layouts.app`; form with `enctype="multipart/form-data"`, fields for name, description, price (helper text: "円単位で入力"), stock, image file input; `@error` inline validation display; submit and cancel buttons
- [x] T036 [P] [US4] Create admin product edit form Blade view `resources/views/admin/products/edit.blade.php`: same structure as create; `@method('PUT')`; pre-populate all text fields with `old()` / `$product->*`; show current image with `<img>`; image field optional ("変更する場合のみアップロード")

**Checkpoint**: `php artisan test tests/Feature/Admin/ProductManagementTest.php` passes — US4 is independently functional

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Final validation, responsive layout, and code hygiene

- [x] T037 [P] Run `php artisan test` (full suite) and fix any failing tests; all 4 test files must be green before merge
- [x] T038 [P] Review all Blade views for responsive Tailwind classes: ensure product grid uses `sm:grid-cols-2 lg:grid-cols-3`, forms are `max-w-lg mx-auto`, and tables are wrapped in `overflow-x-auto` for mobile (satisfies SC-006)
- [x] T039 [P] Run quickstart.md validation checklist end-to-end: complete all checkboxes in `specs/001-simple-ec-site/quickstart.md`; document any failures
- [x] T040 [P] Code hygiene: search all PHP files for `dd(`, `dump(`, `var_dump(` and remove; confirm no auth packages in `composer.json`; verify `routes/web.php` has no routes outside `web.php`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — start immediately
- **Foundational (Phase 2)**: Depends on Setup (T001–T004) — BLOCKS all user stories
- **US1 (Phase 3)**: Depends on Foundational complete — first user story to implement
- **US2 (Phase 4)**: Depends on Foundational complete — can start after US1 or in parallel
- **US3 (Phase 5)**: Depends on Foundational complete — can start after US2 (cart must exist for checkout testing)
- **US4 (Phase 6)**: Depends on Foundational complete — fully independent of US1–US3
- **Polish (Phase 7)**: Depends on all desired user stories complete

### User Story Dependencies

- **US1 (P1)**: Depends on Foundational only — no dependency on other stories
- **US2 (P2)**: Depends on Foundational only — integrates with US1 views (Add to Cart button) but independently testable
- **US3 (P3)**: Depends on Foundational + US2 cart session logic must exist (CheckoutController reads session cart)
- **US4 (P4)**: Depends on Foundational only — no dependency on US1/US2/US3

### Within Each User Story

- Feature test written before implementation (T014 before T016, T020 before T022, etc.)
- Routes registered before controllers (controller won't exist until next task, but route file is safe)
- Form Requests before controllers that use them (T025 before T027, T031 before T033)
- Controllers before views (views reference controller-provided variables)
- Blade views marked [P] can be written in parallel once controller variable names are known

### Parallel Opportunities

- T003 and T004 (Setup): run in parallel
- T005 and T006 (migrations for products + orders): run in parallel
- T009 and T010 (Product + Order models): run in parallel after T008
- T017 and T018 (US1 views): run in parallel after T016
- T028 and T029 (US3 views): run in parallel after T027
- T034, T035, T036 (US4 admin views): run in parallel after T033
- T037, T038, T039, T040 (Polish): run in parallel

---

## Parallel Example: User Story 3 (Checkout)

```bash
# After T027 (CheckoutController) is complete, launch in parallel:
Task: "Create checkout form view in resources/views/checkout/index.blade.php"   # T028
Task: "Create order confirmation view in resources/views/checkout/confirmation.blade.php"  # T029
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup (T001–T004)
2. Complete Phase 2: Foundational (T005–T013) — CRITICAL
3. Complete Phase 3: US1 (T014–T019)
4. **STOP and VALIDATE**: `php artisan test tests/Feature/ProductBrowsingTest.php` — all green
5. Browsable storefront is live — demo-ready MVP

### Incremental Delivery

1. Setup + Foundational → foundation ready
2. US1 → browsable catalog (MVP demo)
3. US2 → add cart → test independently
4. US3 → add checkout → test independently → full purchase flow complete
5. US4 → add admin → test independently → fully operational prototype

### Parallel Team Strategy

With two developers after Foundational is complete:

- Developer A: US1 → US2 → US3 (customer flow)
- Developer B: US4 (admin flow, fully independent)

---

## Notes

- `[P]` tasks touch different files and have no incomplete dependencies
- `[USn]` labels map each task to a specific user story for traceability
- Each user story phase ends with an explicit Checkpoint that must pass before proceeding
- Constitution Check requires `php artisan test` to pass at each story Checkpoint
- Commit after each completed user story phase (or after each logical task group)
- Do not add `dd()`, `dump()`, or `var_dump()` to any committed code (Constitution V)
- Admin routes are intentionally unauthenticated — a `// TODO` comment marks the future auth hook
