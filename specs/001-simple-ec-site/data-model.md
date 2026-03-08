# Data Model: Simple EC Site

**Phase**: 1 — Design
**Date**: 2026-03-08
**Branch**: `001-simple-ec-site`

---

## Entities

### Product

Represents a sellable item available in the storefront.

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| `name` | VARCHAR(255) | NOT NULL | Display name |
| `description` | TEXT | NOT NULL | Full product description |
| `price` | INT UNSIGNED | NOT NULL | Price in yen (JPY), ≥ 0 |
| `stock` | INT UNSIGNED | NOT NULL, DEFAULT 0 | Available quantity; 0 = out of stock |
| `image_path` | VARCHAR(255) | NOT NULL | Relative path under `storage/app/public/` |
| `created_at` | TIMESTAMP | NULLABLE | Laravel managed |
| `updated_at` | TIMESTAMP | NULLABLE | Laravel managed |

**Validation rules (application layer)**:
- `name`: required, string, max 255
- `description`: required, string
- `price`: required, integer, min 1
- `stock`: required, integer, min 0
- `image_path` (upload): required on create, image, max 2048 KB

**Relationships**:
- `hasMany` → `OrderItem` (a product can appear in many order items)

**State**: No explicit state machine. `stock = 0` signals out-of-stock.

---

### Order

Represents a completed purchase intent placed by a guest visitor.

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| `order_number` | VARCHAR(20) | NOT NULL, UNIQUE | Human-readable, e.g. `ORD-20260308-0001` |
| `customer_name` | VARCHAR(255) | NOT NULL | |
| `customer_email` | VARCHAR(255) | NOT NULL | |
| `shipping_address` | VARCHAR(255) | NOT NULL | Street line |
| `shipping_city` | VARCHAR(100) | NOT NULL | |
| `shipping_postal_code` | VARCHAR(20) | NOT NULL | |
| `total_amount` | INT UNSIGNED | NOT NULL | Sum of all line totals (yen) |
| `created_at` | TIMESTAMP | NULLABLE | Laravel managed |
| `updated_at` | TIMESTAMP | NULLABLE | Laravel managed |

**Validation rules (application layer)**:
- `customer_name`: required, string, max 255
- `customer_email`: required, email, max 255
- `shipping_address`: required, string, max 255
- `shipping_city`: required, string, max 100
- `shipping_postal_code`: required, string, max 20

**Relationships**:
- `hasMany` → `OrderItem`

**Order number generation**: `'ORD-' . date('Ymd') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT)`
(generated after INSERT, stored back via update or generated in a transaction
using a sequence approach).

---

### OrderItem

A single line within an order, capturing the product reference and the price
at the time of purchase (price snapshot).

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| `order_id` | BIGINT UNSIGNED | NOT NULL, FK → orders.id ON DELETE CASCADE | |
| `product_id` | BIGINT UNSIGNED | NULLABLE, FK → products.id ON DELETE SET NULL | NULL if product later deleted |
| `product_name` | VARCHAR(255) | NOT NULL | Snapshot of name at order time |
| `unit_price` | INT UNSIGNED | NOT NULL | Snapshot of price (yen) at order time |
| `quantity` | INT UNSIGNED | NOT NULL, CHECK quantity > 0 | |
| `line_total` | INT UNSIGNED | NOT NULL | `unit_price * quantity` (denormalised for query simplicity) |
| `created_at` | TIMESTAMP | NULLABLE | Laravel managed |
| `updated_at` | TIMESTAMP | NULLABLE | Laravel managed |

**Relationships**:
- `belongsTo` → `Order`
- `belongsTo` → `Product` (nullable; product may be deleted)

---

### Cart (Session — not a DB table)

The cart is a transient structure stored entirely in the Laravel session under
the key `cart`. It is never persisted to the database.

**Session structure**:

```php
// session('cart') structure:
[
    42 => ['qty' => 2, 'price' => 1980],  // product_id => {qty, price snapshot}
    17 => ['qty' => 1, 'price' => 3500],
]
```

**Notes**:
- Price is snapshotted into the cart when a product is added (to protect against
  price changes between add and checkout).
- Stock is re-validated at checkout time against the database, not the cart snapshot.
- Cart is cleared from the session after a successful order is created.

---

## Entity Relationships Diagram (text)

```
Product ──< OrderItem >── Order
(1:N)         (N:1)
```

- One `Product` may appear in many `OrderItem`s across different orders.
- One `Order` contains one or more `OrderItem`s.
- `Cart` is session-only; it references `Product` by ID but has no FK relationship.

---

## Migration Order

1. `create_products_table`
2. `create_orders_table`
3. `create_order_items_table` (depends on `products` and `orders`)

---

## Seeder

`ProductSeeder` creates 8–10 demo products covering:
- Products with stock > 0 (most)
- At least one product with `stock = 0` (to test out-of-stock UI)
- A range of prices (¥500 – ¥9,800)
