# Feature Specification: Simple EC Site

**Feature Branch**: `001-simple-ec-site`
**Created**: 2026-03-08
**Status**: Draft
**Input**: User description: "シンプルなECサイトを作成してください。Laravelを使って構築する以外は一般的なECサイトです。簡単のため、今回はログイン機能は不要です。"

---

## Assumptions

- No user authentication or login is required. All visitors are treated as guests.
- Cart state is maintained per browser session (guest cart) and does not persist
  across devices or sessions.
- Payment processing is out of scope for this iteration; checkout ends at
  order confirmation (no real payment gateway integration).
- Product images are stored as file uploads on the server.
- A single currency (JPY) is assumed; prices are stored as integers (yen, no decimals).
- An admin area for managing products is in scope (no auth required per constitution,
  so it is accessible without login — suitable for a simple demo/prototype).
- Stock management is simple: each product has an integer quantity; placing an order
  decrements stock.
- Email confirmation after order is out of scope for this iteration.

---

## User Scenarios & Testing *(mandatory)*

### User Story 1 — Browse Product Catalog (Priority: P1)

A visitor opens the storefront and can view a list of all available products.
Each product shows its name, price, and main image. The visitor can click a
product to view its detail page, which shows a full description and current
stock status.

**Why this priority**: Without the ability to browse products, no other shopping
activity is possible. This is the entry point for every other user journey.

**Independent Test**: Open the home page and confirm product cards are displayed.
Navigate to a product detail page and confirm all product information appears.
This delivers a fully browsable storefront with no other features needed.

**Acceptance Scenarios**:

1. **Given** the product catalog has at least one product, **When** a visitor
   opens the home page, **Then** a list of products is displayed with name,
   price, and image for each.
2. **Given** a product exists, **When** the visitor clicks the product card,
   **Then** the product detail page shows name, description, price, and
   in-stock / out-of-stock status.
3. **Given** a product has zero stock, **When** the visitor views its detail page,
   **Then** the page indicates the product is out of stock and the "Add to Cart"
   button is disabled.

---

### User Story 2 — Shopping Cart Management (Priority: P2)

A visitor can add products to a cart, view the cart contents, adjust quantities,
and remove items. The cart total is always visible and updated in real time.

**Why this priority**: Cart management is the bridge between browsing and
purchasing. Without it the storefront has no transactional value.

**Independent Test**: Add a product to the cart, navigate to the cart page,
adjust the quantity, remove an item, and confirm the totals update correctly.
This delivers a functional guest cart without needing checkout.

**Acceptance Scenarios**:

1. **Given** a visitor is on a product detail page with stock available,
   **When** they click "Add to Cart", **Then** the product is added to the
   session cart and the cart item count in the header increments.
2. **Given** the visitor views the cart page, **When** they change the quantity
   of an item, **Then** the line total and cart grand total update accordingly.
3. **Given** the visitor views the cart page, **When** they click "Remove" on an
   item, **Then** that item is removed and the cart total recalculates.
4. **Given** a visitor adds more quantity than the available stock,
   **When** they attempt to update the cart, **Then** an error message informs
   them of the stock limit and the quantity is capped.

---

### User Story 3 — Checkout and Order Placement (Priority: P3)

A visitor with items in their cart can proceed to checkout, enter a shipping
address and contact information, review the order summary, and place the order.
An order confirmation page (with order number) is displayed on success.

**Why this priority**: Checkout is the final conversion step. The product browsing
and cart stories must work first; checkout builds on both.

**Independent Test**: Complete the full checkout flow from a filled cart, submit
the form, and confirm the order confirmation page displays an order number. Stock
should decrease after order placement.

**Acceptance Scenarios**:

1. **Given** the visitor has items in their cart, **When** they proceed to
   checkout, **Then** a form is shown requesting name, email address, and
   shipping address.
2. **Given** the visitor submits the checkout form with valid information,
   **When** the order is created, **Then** they are redirected to an order
   confirmation page displaying the order number and a summary of items ordered.
3. **Given** the visitor submits the checkout form with missing required fields,
   **When** validation fails, **Then** the form re-displays with error messages
   indicating which fields are required.
4. **Given** an order is placed successfully, **When** the system records the
   order, **Then** stock quantities for ordered products are decremented
   accordingly.

---

### User Story 4 — Product Management (Admin) (Priority: P4)

An administrator can add new products, edit existing products (name, description,
price, stock quantity, image), and delete products. No login is required for
this prototype.

**Why this priority**: Without product management the catalog cannot be populated.
However, it is lower priority than the storefront flows because it is an
operational concern rather than a customer-facing requirement.

**Independent Test**: Open the admin product list, create a new product, edit it,
and delete it. Confirm the storefront catalog reflects changes.

**Acceptance Scenarios**:

1. **Given** the admin navigates to `/admin/products`, **When** the page loads,
   **Then** a list of all products is shown with edit and delete actions.
2. **Given** the admin submits a valid new product form, **When** the product is
   saved, **Then** it appears in both the admin list and the storefront catalog.
3. **Given** the admin edits a product's price and saves, **When** a visitor views
   that product on the storefront, **Then** the updated price is displayed.
4. **Given** the admin deletes a product, **When** the deletion is confirmed,
   **Then** the product no longer appears in the storefront catalog.

---

### Edge Cases

- What happens when a visitor tries to place an order for a product whose stock
  has dropped to zero between adding it to the cart and submitting checkout?
  → System must validate stock at order creation time and reject the order with
  an informative error, returning the visitor to the cart.
- What happens when the cart is empty and the visitor navigates directly to
  `/checkout`? → They are redirected to the cart page with a message.
- What happens when an admin tries to set a negative price or negative stock?
  → Validation prevents saving and shows an error message.
- What happens when a product image upload exceeds the allowed file size?
  → An error message is displayed and the product is not saved.

---

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: System MUST display a paginated or scrollable list of all products
  on the home page, showing name, price, and main image.
- **FR-002**: System MUST provide a product detail page with name, full
  description, price, stock status, and an "Add to Cart" button.
- **FR-003**: System MUST disable the "Add to Cart" button when a product has
  zero stock.
- **FR-004**: System MUST maintain a guest shopping cart in the browser session,
  surviving page navigation within the same session.
- **FR-005**: System MUST allow visitors to adjust item quantities and remove
  items from the cart.
- **FR-006**: System MUST display the cart grand total, updating whenever
  quantities change.
- **FR-007**: System MUST prevent adding more items to the cart than the
  available stock quantity.
- **FR-008**: System MUST provide a checkout form collecting: full name,
  email address, and shipping address (street, city, postal code).
- **FR-009**: System MUST validate all checkout form fields and display
  field-level error messages on failure.
- **FR-010**: System MUST create an order record and decrement product stock
  upon successful checkout submission.
- **FR-011**: System MUST display an order confirmation page with a unique
  order number and itemized summary after successful order placement.
- **FR-012**: System MUST validate that all ordered items are still in stock
  at the moment of order creation; if not, reject the order and display an error.
- **FR-013**: System MUST provide admin pages at `/admin/products` for listing,
  creating, editing, and deleting products.
- **FR-014**: Product records MUST include: name, description, price (integer,
  yen), stock quantity (integer, ≥ 0), and at least one image.
- **FR-015**: Admin product form MUST validate that price is a positive integer
  and stock quantity is a non-negative integer.

### Key Entities

- **Product**: Represents a sellable item. Key attributes: name, description,
  price (integer yen), stock quantity, image path. Can appear in zero or more
  order line items.
- **Order**: Represents a completed purchase intent. Key attributes: unique order
  number, customer name, email, shipping address, created timestamp, total amount.
  Contains one or more order items.
- **OrderItem**: A line within an order. Attributes: reference to Product,
  quantity ordered, unit price at time of order (snapshot to preserve history).
- **Cart** (session): Ephemeral. Stores product ID + quantity pairs. Not
  persisted to the database; lives in the browser session only.

---

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A visitor can browse the product catalog and navigate to a product
  detail page within 2 interactions (clicks) from the home page.
- **SC-002**: A visitor can complete the full journey from home page to order
  confirmation in under 5 minutes without guidance.
- **SC-003**: All checkout form validation errors are surfaced inline; no data
  loss occurs on validation failure (form values are preserved).
- **SC-004**: Stock quantities reflect placed orders immediately — concurrent
  over-ordering of the last unit in stock is prevented.
- **SC-005**: An admin can add a new product and have it appear on the storefront
  within one form submission, with no additional steps.
- **SC-006**: All pages load and display correctly on both desktop and mobile
  screen widths (responsive layout).
