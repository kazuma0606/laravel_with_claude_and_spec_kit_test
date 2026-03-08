# laravel_with_claude_and_spec-kit Development Guidelines

Auto-generated from all feature plans. Last updated: 2026-03-08

## Active Technologies

- PHP 8.2+ + Laravel 11.x (Eloquent ORM, Blade), Tailwind CSS via (001-simple-ec-site)

## Project Structure

```text
app/Http/Controllers/   # MVC controllers (ProductController, CartController, CheckoutController, Admin/ProductController)
app/Models/             # Eloquent models (Product, Order, OrderItem)
app/Http/Requests/      # Form Request validation classes
resources/views/        # Blade templates
database/migrations/    # Schema migrations (run FIRST before models/controllers)
routes/web.php          # All web routes declared here
storage/app/public/     # Uploaded product images (symlinked to public/storage/)
tests/Feature/          # PHPUnit feature tests for all HTTP endpoints
```

## Commands

```bash
php artisan serve          # Start development server (http://localhost:8000)
php artisan migrate --seed # Run migrations + seed demo products
php artisan storage:link   # Create public symlink for uploaded images
php artisan test           # Run all tests (uses SQLite in-memory)
npm run dev                # Start Vite asset watcher
npm run build              # One-time asset build
```

## Code Style

- PHP 8.2+ / Laravel 11.x conventions throughout
- Eloquent ORM only — no raw SQL in application code
- Blade templates — no SPA framework (Alpine.js permitted if needed)
- Prices stored as integer yen (e.g. 1980 = ¥1,980)
- All routes in routes/web.php
- Use `php artisan make:*` for scaffolding — do not create class files manually

## Recent Changes

- 001-simple-ec-site: Initial Laravel EC site setup (PHP 8.2+, Laravel 11.x, MySQL/SQLite, Tailwind CSS)

<!-- MANUAL ADDITIONS START -->
<!-- MANUAL ADDITIONS END -->
