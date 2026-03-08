# Web Route Contracts: Simple EC Site

**Phase**: 1 — Design
**Date**: 2026-03-08
**Branch**: `001-simple-ec-site`

All routes are declared in `routes/web.php`. This document defines the HTTP
contract for each route: method, URI, controller action, expected inputs, and
expected responses.

---

## Storefront Routes (User Stories 1–3)

### GET /

**Controller**: `ProductController@index`
**Purpose**: Display the product catalog (home page)

**Response**:
- `200 OK` — renders `products/index.blade.php`
  - View receives: `$products` (paginated collection of `Product`, 12 per page)

---

### GET /products/{product}

**Controller**: `ProductController@show`
**Purpose**: Display a single product detail page

**Route parameter**: `{product}` — Product model ID (implicit route model binding)

**Response**:
- `200 OK` — renders `products/show.blade.php`
  - View receives: `$product` (Product instance)
- `404 Not Found` — if product ID does not exist (Laravel default)

---

### POST /cart

**Controller**: `CartController@store`
**Purpose**: Add a product to the session cart

**Request body** (`application/x-www-form-urlencoded`):

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `product_id` | integer | yes | exists in `products` table |
| `quantity` | integer | yes | min 1, max = current product stock |

**Response**:
- `302 Redirect` → `/cart` with success flash message on success
- `302 Redirect` → back with validation errors if invalid input
- `302 Redirect` → back with error flash if stock insufficient

---

### GET /cart

**Controller**: `CartController@index`
**Purpose**: Display cart contents

**Response**:
- `200 OK` — renders `cart/index.blade.php`
  - View receives: `$cartItems` (array of product + qty + line total),
    `$grandTotal` (integer yen)

---

### PATCH /cart/{productId}

**Controller**: `CartController@update`
**Purpose**: Update quantity of a cart item

**Route parameter**: `{productId}` — Product ID (integer)

**Request body**:

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `quantity` | integer | yes | min 1, max = current product stock |

**Response**:
- `302 Redirect` → `/cart` on success
- `302 Redirect` → `/cart` with error flash if stock insufficient

---

### DELETE /cart/{productId}

**Controller**: `CartController@destroy`
**Purpose**: Remove an item from the cart

**Route parameter**: `{productId}` — Product ID (integer)

**Response**:
- `302 Redirect` → `/cart` with success flash message

---

### GET /checkout

**Controller**: `CheckoutController@index`
**Purpose**: Display the checkout form

**Pre-condition**: Cart must not be empty.

**Response**:
- `200 OK` — renders `checkout/index.blade.php`
  - View receives: `$cartItems`, `$grandTotal`
- `302 Redirect` → `/cart` with error flash if cart is empty

---

### POST /checkout

**Controller**: `CheckoutController@store`
**Purpose**: Validate checkout form, create order, decrement stock

**Request body** (`application/x-www-form-urlencoded`):

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `customer_name` | string | yes | max 255 |
| `customer_email` | string | yes | email, max 255 |
| `shipping_address` | string | yes | max 255 |
| `shipping_city` | string | yes | max 100 |
| `shipping_postal_code` | string | yes | max 20 |

**Processing** (inside DB transaction):
1. Validate form via `CheckoutRequest`
2. For each cart item: check stock ≥ qty; if not → rollback, redirect back
   with error
3. Decrement stock for each item
4. Create `Order` + `OrderItem` records
5. Clear cart from session
6. Generate `order_number`

**Response**:
- `302 Redirect` → `GET /checkout/confirmation/{order}` on success
- `302 Redirect` → back with validation errors on form failure
- `302 Redirect` → `/cart` with error flash if stock fails at order creation time

---

### GET /checkout/confirmation/{order}

**Controller**: `CheckoutController@confirmation`
**Purpose**: Display order confirmation page

**Route parameter**: `{order}` — Order model ID (implicit route model binding)

**Response**:
- `200 OK` — renders `checkout/confirmation.blade.php`
  - View receives: `$order` (with `orderItems` relation eager-loaded)
- `404 Not Found` — if order ID does not exist

---

## Admin Routes (User Story 4)

All admin routes are prefixed `/admin`. No middleware (prototype; see research.md §5).

### GET /admin/products

**Controller**: `Admin\ProductController@index`
**Purpose**: List all products in admin view

**Response**:
- `200 OK` — renders `admin/products/index.blade.php`
  - View receives: `$products` (paginated, 20 per page)

---

### GET /admin/products/create

**Controller**: `Admin\ProductController@create`
**Purpose**: Show new product form

**Response**:
- `200 OK` — renders `admin/products/create.blade.php`

---

### POST /admin/products

**Controller**: `Admin\ProductController@store`
**Purpose**: Persist a new product

**Request** (`multipart/form-data`):

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `name` | string | yes | max 255 |
| `description` | string | yes | |
| `price` | integer | yes | min 1 |
| `stock` | integer | yes | min 0 |
| `image` | file | yes | image (jpg/png/gif/webp), max 2048 KB |

**Response**:
- `302 Redirect` → `/admin/products` with success flash on success
- `302 Redirect` → back with validation errors on failure

---

### GET /admin/products/{product}/edit

**Controller**: `Admin\ProductController@edit`
**Purpose**: Show edit form for an existing product

**Route parameter**: `{product}` — Product ID (implicit route model binding)

**Response**:
- `200 OK` — renders `admin/products/edit.blade.php`
  - View receives: `$product`
- `404 Not Found` if product does not exist

---

### PUT /admin/products/{product}

**Controller**: `Admin\ProductController@update`
**Purpose**: Update an existing product

**Request** (`multipart/form-data`):

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `name` | string | yes | max 255 |
| `description` | string | yes | |
| `price` | integer | yes | min 1 |
| `stock` | integer | yes | min 0 |
| `image` | file | no | image (jpg/png/gif/webp), max 2048 KB (optional update) |

**Response**:
- `302 Redirect` → `/admin/products` with success flash on success
- `302 Redirect` → back with validation errors on failure

---

### DELETE /admin/products/{product}

**Controller**: `Admin\ProductController@destroy`
**Purpose**: Delete a product

**Route parameter**: `{product}` — Product ID

**Response**:
- `302 Redirect` → `/admin/products` with success flash
- Associated `OrderItem` records retain the product name/price snapshots
  (`product_id` set to NULL via ON DELETE SET NULL)
