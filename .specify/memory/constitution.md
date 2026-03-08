<!--
SYNC IMPACT REPORT
==================
Version change: [unversioned template] → 1.0.0
Modified principles: N/A (initial constitution)
Added sections:
  - Core Principles (I–V)
  - Technology Stack
  - Development Workflow
  - Governance
Removed sections: N/A (initial constitution)
Templates reviewed:
  - .specify/templates/plan-template.md ✅ aligned (Constitution Check section present)
  - .specify/templates/spec-template.md ✅ aligned (user stories + requirements structure fits)
  - .specify/templates/tasks-template.md ✅ aligned (phase structure fits Laravel project)
Follow-up TODOs: None — all placeholders resolved.
-->

# Simple EC Site Constitution

## Core Principles

### I. Laravel Conventions First

All backend code MUST follow Laravel idiomatic conventions: MVC structure via
controllers/models/views, Eloquent ORM for all database access, Blade templates
for server-rendered HTML, and artisan commands for scaffolding and migrations.
Direct SQL queries are PROHIBITED except in raw-query migration scripts where
Eloquent cannot express the intent. Routes MUST be declared in `routes/web.php`
(web) or `routes/api.php` (API) — no ad-hoc route registration elsewhere.

**Rationale**: Consistency with Laravel conventions maximises maintainability and
keeps the codebase readable for any Laravel developer joining the project.

### II. No Authentication (Intentional Constraint)

The system MUST NOT implement any user authentication, registration, login,
session-based identity, or role/permission system. All storefront pages MUST be
publicly accessible without credentials. Cart and checkout state MUST be managed
via Laravel sessions (guest sessions) rather than authenticated user records.

**Rationale**: Scope constraint established at project inception. Adding auth
later is a deliberate future decision, not an oversight — do not pre-build hooks
for it.

### III. Simplicity & YAGNI

Every new class, service, or abstraction MUST be justified by an immediate,
concrete need in the current feature. Generic repositories, service-container
bindings, event/listener pairs, or design patterns MUST NOT be introduced unless
required by at least two distinct use cases already present. Single-file
controllers serving one responsibility are preferred over layered service classes
unless the logic is reused.

**Rationale**: EC sites accumulate accidental complexity quickly. Keeping the
codebase flat and direct reduces onboarding time and debugging overhead.

### IV. Test Coverage for Critical Paths

Feature tests using Laravel's `Tests\Feature` namespace MUST cover every HTTP
endpoint (happy path + key error path). Unit tests are OPTIONAL for pure
computation logic but MUST be added when business rules are non-trivial (e.g.,
price calculation, stock decrement). Tests MUST be written before or alongside
implementation — not deferred to "later". PHPUnit/Pest is the testing framework;
no third-party browser-automation tools are required for this project scope.

**Rationale**: Feature tests provide a safety net for refactoring and catch
regressions on checkout and cart flows where correctness is business-critical.

### V. Transparent Data Integrity

All user-supplied input MUST be validated via Laravel Form Requests or inline
`$request->validate()` before touching the database. Database migrations MUST
declare appropriate column constraints (NOT NULL, unique, foreign keys) in
addition to application-level validation. Stock quantities and prices MUST be
stored as integers (cents for price, units for stock) to avoid floating-point
errors.

**Rationale**: Data integrity bugs in an EC context (wrong prices, overselling)
are high-severity. Dual-layer validation (application + DB) is the minimum
acceptable defence.

## Technology Stack

- **Framework**: Laravel 11.x (PHP 8.2+)
- **Database**: MySQL 8.x (local: SQLite acceptable for tests)
- **Templating**: Blade (server-rendered); Tailwind CSS via CDN or Vite for styling
- **Session**: Laravel file-based sessions for guest cart state
- **Testing**: PHPUnit (bundled with Laravel) or Pest
- **Package manager**: Composer (PHP), npm/Vite (frontend assets)
- **Local dev**: `php artisan serve` or Laravel Sail (Docker); either is acceptable
- **Authentication packages**: PROHIBITED — do not install Laravel Breeze, Jetstream,
  Fortify, Sanctum, or Passport

No JavaScript SPA framework (React, Vue, Inertia) is required. If interactivity
is needed, Alpine.js (lightweight) is the ONLY permitted JS framework addition.

## Development Workflow

- **Migrations first**: Any schema change MUST start with a migration file before
  model or controller code is written.
- **Artisan scaffolding**: Use `php artisan make:model`, `make:controller`,
  `make:request`, etc. for all new classes — do not create files manually.
- **Feature branch per spec**: Each feature MUST be developed on its own git branch
  following the naming convention `###-feature-name`.
- **Checkpoint validation**: After completing each user story phase, run
  `php artisan test` and confirm all tests pass before proceeding.
- **No debug artifacts**: `dd()`, `dump()`, `var_dump()` MUST NOT appear in
  committed code. Use Laravel logging (`Log::debug()`) for diagnostic output.

## Governance

This constitution supersedes any conflicting practice documented elsewhere in the
repository. Amendments MUST be made via a pull request that updates this file and
increments the version following semantic versioning:

- **MAJOR**: A principle is removed, fundamentally redefined, or a new mandatory
  constraint is added that breaks existing patterns.
- **MINOR**: A new principle or section is added, or existing guidance is materially
  expanded.
- **PATCH**: Clarifications, typo fixes, or non-semantic wording changes.

All feature plans (`plan.md`) MUST include a "Constitution Check" section that
explicitly verifies compliance with Principles I–V before implementation begins.
Violations MUST be recorded in the plan's Complexity Tracking table with
justification.

**Version**: 1.0.0 | **Ratified**: 2026-03-08 | **Last Amended**: 2026-03-08
