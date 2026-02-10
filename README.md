# ListingHub

A production-grade, server-rendered listing platform built with **Laravel 12**, **Blade**, and **Tailwind CSS**. Designed as a reference architecture for domain-driven, service-layered web applications — not a CRUD scaffold.

> **Core principle**: Every public page is fully server-rendered. JavaScript is used only for progressive enhancement (Alpine.js for dropdowns, image gallery). All features work with JS disabled.

---

## Table of Contents

1. [Architecture](#architecture)
2. [Domain Model](#domain-model)
3. [Directory Structure](#directory-structure)
4. [Database Design](#database-design)
5. [Key Design Decisions & Trade-offs](#key-design-decisions--trade-offs)
6. [What Was Intentionally Not Built](#what-was-intentionally-not-built)
7. [Setup Instructions](#setup-instructions)
8. [Running Tests](#running-tests)
9. [System Design at Scale](#system-design-at-scale)
10. [Evolution Path](#evolution-path)

---

## Architecture

### Layered Design

The application follows a strict layered architecture where each layer has a single responsibility and a clear dependency direction:

```
Request → Middleware → FormRequest → Controller → Service → Model → Database
                                        ↑
                                      Policy
                                      Query
```

| Layer | Responsibility | Example |
|---|---|---|
| **Controller** | HTTP orchestration only. No business logic. Receives validated input, delegates to services, returns response. | `Provider\ListingController` — 8 methods, none exceed 15 lines |
| **Service** | Domain logic and state management. Encapsulates multi-step operations. | `ModerationService::approve()` — validates state transition, updates status, clears rejection reason, optionally stores audit note |
| **Form Request** | Input validation and request-level authorization. Gate before any logic runs. | `StoreListingRequest` — validates title, description, category, location, pricing |
| **Policy** | Resource-level authorization. "Can this user do this to this resource?" | `ListingPolicy::moderate()` — only administrators |
| **Query Class** | Complex query composition. Keeps controllers free of query-building chains. | `ListingQuery` — fluent builder with `keyword()`, `category()`, `city()`, `priceRange()`, `sort()` |
| **Model** | Data access, relationships, attribute casting, slug generation. No business logic beyond accessors. | `Listing` — 8 relationships, enum casting, `generateSlug()` |
| **Enum** | Type-safe constants with behavior. State machine lives here. | `ListingStatus::canTransitionTo()` — enforces valid lifecycle transitions |
| **Middleware** | Cross-cutting concerns applied at route level. | `EnsureUserIsAdmin` — 403 if non-admin hits admin routes |

### Why This Matters

- **Testability**: Services can be unit-tested without HTTP. Policies can be tested without views. Queries can be tested without controllers.
- **Replaceability**: Swap `ListingQuery` for Elasticsearch without touching controllers. Add an API that reuses the same services.
- **Readability**: A new developer reads a controller and immediately knows what happens — validation is in the FormRequest, authorization is in the Policy, logic is in the Service.

---

## Domain Model

### User Roles

| Role | Capabilities |
|---|---|
| **Guest** (unauthenticated) | Browse approved listings, view detail pages, submit enquiries |
| **Provider** | All guest capabilities + create/edit own listings, submit for approval, view own dashboard |
| **Administrator** | All provider capabilities + moderation queue, approve/reject/suspend listings |

Roles are stored as a PHP 8.2 backed enum (`UserRole`) cast directly on the User model. No pivot tables, no role packages — intentionally simple for a two-role system.

### Listing Lifecycle

```
                    ┌─────────────┐
                    │    Draft    │  ← Provider creates listing
                    └──────┬──────┘
                           │ submit
                    ┌──────▼──────┐
               ┌────│   Pending   │────┐
               │    │  Approval   │    │
               │    └─────────────┘    │
          approve                    reject
               │                       │
        ┌──────▼──────┐        ┌──────▼──────┐
        │   Approved  │        │  Rejected   │
        │  (public)   │        │             │
        └──────┬──────┘        └──────┬──────┘
               │                       │
          suspend                  resubmit
               │                       │
        ┌──────▼──────┐        ┌──────▼──────┐
        │  Suspended  │        │   Pending   │
        └──────┬──────┘        │  Approval   │
               │               └─────────────┘
          unsuspend
               │
        ┌──────▼──────┐
        │   Approved  │
        └─────────────┘
```

**State transitions are enforced at two levels:**

1. **Enum level**: `ListingStatus::canTransitionTo()` defines the allowed graph edges.
2. **Service level**: `ModerationService::approve()` calls `canTransitionTo()` and throws `DomainException` on invalid transitions.

This means even if a controller bug passes the wrong listing, the domain layer rejects it.

### Pricing Model

Listings support two pricing models via `PricingModel` enum:
- **Fixed** — one-time price (e.g., "$500")
- **Hourly** — rate per hour (e.g., "$85/hr")

The enum is cast on the model and stored as a string in the database, keeping the schema readable without integer lookups.

---

## Directory Structure

```
app/
├── Enums/                          # PHP 8.2 backed enums
│   ├── ListingStatus.php           #   Draft|PendingApproval|Approved|Suspended|Rejected
│   ├── PricingModel.php            #   Hourly|Fixed
│   └── UserRole.php                #   Provider|Administrator
│
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   └── ModerationController.php    # Approve, reject, suspend, unsuspend
│   │   ├── Provider/
│   │   │   └── ListingController.php       # CRUD + submit + resubmit (8 methods)
│   │   └── Public/
│   │       ├── ListingController.php       # Browse + detail (2 methods)
│   │       └── EnquiryController.php       # Store enquiry (1 method)
│   │
│   ├── Middleware/
│   │   └── EnsureUserIsAdmin.php   # Route-level admin guard
│   │
│   └── Requests/
│       ├── StoreListingRequest.php         # Create listing validation
│       ├── UpdateListingRequest.php        # Edit listing validation
│       ├── StoreEnquiryRequest.php         # Enquiry + double-submit token
│       ├── ModerationRequest.php           # Base: optional note
│       └── RejectListingRequest.php        # Extends ModerationRequest: required reason
│
├── Models/
│   ├── User.php                    # hasMany listings, role enum cast
│   ├── Listing.php                 # Core entity. 8 relationships, slug generation
│   ├── ListingImage.php            # belongsTo listing, URL accessor
│   ├── Category.php                # hasMany listings
│   ├── City.php                    # hasMany suburbs, hasMany listings
│   ├── Suburb.php                  # belongsTo city, hasMany listings
│   ├── Enquiry.php                 # belongsTo listing, token generation
│   └── ModerationNote.php          # Audit trail for admin actions
│
├── Policies/
│   └── ListingPolicy.php           # view|create|update|delete|submit|moderate
│
├── Queries/
│   └── ListingQuery.php            # Fluent search builder (keyword, filters, sort, paginate)
│
└── Services/
    ├── ListingService.php          # Create, update, submit, resubmit, image storage
    ├── EnquiryService.php          # Create enquiry, double-submit check
    └── ModerationService.php       # Approve, reject, suspend, unsuspend, audit notes

database/
├── migrations/                     # 11 migration files with intentional indexes
├── factories/                      # User, Listing, Category, City, Suburb factories
└── seeders/
    └── DatabaseSeeder.php          # Complete demo dataset (3 users, 6 categories, 3 cities, 7 listings)

resources/views/
├── layouts/
│   ├── app.blade.php               # Authenticated layout (nav, flash, footer)
│   ├── guest.blade.php             # Auth pages layout (centered card)
│   └── navigation.blade.php        # Responsive nav with role-aware links
├── listings/
│   ├── index.blade.php             # Public search: filters, grid, pagination
│   └── show.blade.php              # Public detail: gallery, sidebar, enquiry form
├── provider/listings/
│   ├── index.blade.php             # Provider dashboard: stats, listing cards
│   ├── create.blade.php            # New listing form
│   ├── edit.blade.php              # Edit listing form
│   ├── show.blade.php              # Provider detail: status, actions, gallery
│   └── _form.blade.php             # Shared form partial (4 card sections)
├── admin/moderation/
│   └── index.blade.php             # Moderation queue: stats, inline approve/reject
├── auth/                           # 6 auth pages (login, register, forgot, reset, verify, confirm)
├── components/                     # 13 reusable Blade components
├── dashboard.blade.php             # Authenticated home: stats, quick actions, recent
└── welcome.blade.php               # Guest landing page: hero, features, CTA

tests/
├── Unit/Services/
│   ├── ListingServiceTest.php      # State transitions, slug generation
│   └── ModerationServiceTest.php   # Approve/reject/suspend with transition enforcement
└── Feature/
    ├── ListingSearchTest.php       # Filter combinations, pagination
    └── Auth/                       # 6 Breeze auth test files
```

---

## Database Design

### Schema Overview

```
users
├── id, name, email, password, role, timestamps

categories
├── id, name, slug (unique), timestamps

cities
├── id, name, slug (unique), timestamps

suburbs
├── id, city_id (FK), name, slug, timestamps
├── INDEX: (city_id)

listings
├── id, user_id (FK), category_id (FK), city_id (FK), suburb_id (FK nullable)
├── title, slug (unique), description (text)
├── pricing_model, price (decimal 12,2), status, rejection_reason (nullable)
├── timestamps
├── INDEXES:
│   ├── (status)                    — Filter by status
│   ├── (status, created_at)        — "newest approved" = most common query
│   ├── (category_id, status)       — Category + status filter
│   ├── (city_id, status)           — Location + status filter
│   ├── (suburb_id, status)         — Suburb drilldown
│   └── (price)                     — Price range filter / sort

listing_images
├── id, listing_id (FK cascade), path, sort_order, timestamps
├── INDEX: (listing_id, sort_order)

enquiries
├── id, listing_id (FK cascade), name, email, message, enquiry_token, timestamps
├── INDEX: (listing_id, created_at)

moderation_notes
├── id, listing_id (FK cascade), user_id (FK cascade), note, timestamps
├── INDEX: (listing_id, created_at)
```

### Indexing Strategy

Indexes are designed around the most common query patterns:

| Query Pattern | Index Used | Why |
|---|---|---|
| Browse all approved listings (newest first) | `(status, created_at)` | Covering index for default listing page |
| Filter by category | `(category_id, status)` | Composite: category + only approved |
| Filter by city | `(city_id, status)` | Composite: location + only approved |
| Price range filter | `(price)` | Single column; combined with status in WHERE |
| Listing images ordered | `(listing_id, sort_order)` | Efficient eager-load with ordering |

**What's not indexed (intentionally):**
- `title` / `description` full-text: Using `LIKE %term%` for development. Production would add MySQL `FULLTEXT` or Elasticsearch. See [System Design at Scale](#1-search-at-scale).

---

## Key Design Decisions & Trade-offs

### 1. Blade Over SPA / API-First

| | Blade (chosen) | SPA + API |
|---|---|---|
| **SEO** | Native. Every page is server-rendered HTML. | Requires SSR or pre-rendering. |
| **JS dependency** | Zero. Pages work with JS disabled. | Broken without JS. |
| **Complexity** | Single codebase, no build step required (Tailwind CDN fallback). | Separate frontend, CORS, auth tokens, state management. |
| **Trade-off** | Interactivity requires Alpine.js or HTMX. | Rich interactions out of the box. |

**Verdict**: For a listing directory where SEO and accessibility matter more than real-time UI, Blade wins.

### 2. ListingQuery Class Over Eloquent Scopes

```php
// Scopes approach (rejected):
Listing::approved()->inCategory($id)->inCity($id)->priceRange($min, $max)->paginate();

// Query class approach (chosen):
ListingQuery::forPublic()
    ->keyword($keyword)
    ->category($categoryId)
    ->city($cityId)
    ->priceRange($min, $max)
    ->sort($sort)
    ->paginate();
```

| | Query Class | Scopes |
|---|---|---|
| **Testability** | Standalone class, easy to unit test | Tied to model, needs full Eloquent |
| **Replaceability** | Swap internals to Elasticsearch without touching callers | Scopes are Eloquent-specific |
| **Readability** | Single file shows all search logic | Scattered across model |
| **Trade-off** | Extra class to maintain | Built into Eloquent |

### 3. Session-Based Double-Submit Token Over Database Lock

The enquiry form uses a session token to prevent duplicate submissions:

```php
// Generate: stored in session on page load
$token = Enquiry::generateToken();
session()->put('enquiry_token_' . $listing->id, $token);

// Validate: StoreEnquiryRequest checks token matches session
// Consume: Token removed from session after successful submission
```

| | Session Token (chosen) | Database Unique Constraint |
|---|---|---|
| **Storage** | No extra DB columns | Requires unique index on (email, listing_id, message_hash) |
| **JS required** | No | No |
| **Trade-off** | Token lost if user opens new tab | Stricter but more complex |

### 4. PHP Enums Over Database Lookup Tables for Status/Role

```php
enum ListingStatus: string {
    case Draft = 'draft';
    case PendingApproval = 'pending_approval';
    // ...
    public function canTransitionTo(self $target): bool { ... }
}
```

| | Enum (chosen) | DB Lookup Table |
|---|---|---|
| **Type safety** | Compile-time. IDE autocomplete. | Runtime string comparison |
| **State machine** | Lives in the enum itself | Needs separate transition table or service |
| **Flexibility** | Requires deployment to add new status | Admin can add via UI |
| **Trade-off** | Closed set. Adding a status = code change. | Open set but more infrastructure |

**Verdict**: For a well-defined domain (listing lifecycle has ~5 states), enums enforce correctness at the language level.

### 5. Thin Controllers, Fat Services

Every controller method follows the same pattern:

```php
public function store(StoreListingRequest $request): RedirectResponse
{
    $data = $request->validated();                              // 1. Get validated input
    $data['images'] = $request->file('images') ?? [];           // 2. Attach files
    $listing = $this->listingService->create(auth()->user(), $data); // 3. Delegate
    return redirect()->route('...')->with('success', '...');    // 4. Respond
}
```

No controller method exceeds 15 lines. All domain logic (slug generation, image storage, status transitions) lives in services.

### 6. Authorization: Policy + Middleware + FormRequest

Three layers, each with a distinct purpose:

```
EnsureUserIsAdmin (middleware) → "Is this user an admin at all?"
     ↓
ModerationRequest (form request) → "Is the input valid?"
     ↓
ListingPolicy::moderate() (policy) → "Can this admin moderate THIS listing?"
```

This means:
- A non-admin can't even reach the controller (middleware).
- Invalid input is rejected before the controller runs (form request).
- Even if somehow bypassed, the policy check in the controller is the final gate.

---

## What Was Intentionally Not Built

| Feature | Why Not | How to Add |
|---|---|---|
| **Full-text search** | `LIKE %term%` is adequate for demo. Real deployments need proper search infrastructure. | Add MySQL `FULLTEXT` index on `(title, description)` or integrate Laravel Scout with Algolia/Meilisearch. `ListingQuery::keyword()` is the single method to change. |
| **Email notifications** | Enquiries save to DB only. Notification delivery is infrastructure, not architecture. | Create `EnquiryReceived` notification, dispatch from `EnquiryService::create()` via queue. Add `NotifyProviderListingApproved` job dispatched from `ModerationService::approve()`. |
| **Real-time updates** | Not needed for a listing directory. Pages are request/response. | Laravel Echo + Pusher/Reverb for live moderation status or new enquiry alerts. |
| **Payment / billing** | Out of domain scope. | Add `PromotionService`, `promoted_until` column on listings, Stripe integration via Laravel Cashier. |
| **Admin panel (Filament/Nova)** | Custom Blade admin keeps the architecture visible and educational. No magic. | Install Filament, create `ListingResource` with moderation actions. Reuse existing `ModerationService`. |
| **API endpoints** | Spec requires server-rendered only. | Add `routes/api.php`, create `Api\V1\ListingController` returning JSON. Reuse `ListingService`, `ListingQuery`. Auth via Sanctum. |
| **Multi-tenancy / regions** | Single-region deployment for now. | Add `regions` table, `listings.region_id`, region-scoped middleware, locale-aware slugs. |
| **Image optimization** | Images stored as-is. | Add `spatie/laravel-medialibrary` for automatic conversions, or queue an `OptimizeImage` job after upload. |
| **CAPTCHA / advanced spam** | Rate limiting (`throttle:5,1`) is the baseline. | Add `google/recaptcha` on enquiry form. Honeypot fields. IP-based throttling. |
| **Soft deletes** | Listings use status lifecycle instead. A "deleted" listing doesn't exist in this domain. | Add `SoftDeletes` trait if business requires undo. |

---

## Setup Instructions

### Prerequisites

- PHP >= 8.2 with extensions: `pdo_sqlite` (or `pdo_mysql`), `mbstring`, `openssl`, `fileinfo`
- Composer
- Node.js >= 18 & npm (optional — Tailwind CDN fallback works without it)

### Quick Start

```bash
# 1. Clone and install
git clone <repository-url> listing-platform
cd listing-platform
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database (SQLite by default)
# .env already has DB_CONNECTION=sqlite
# Laravel 12 auto-creates database/database.sqlite
php artisan migrate

# 4. Seed demo data
php artisan db:seed

# 5. Create storage symlink (required for image uploads)
php artisan storage:link

# 6. Start the server
php artisan serve
```

The app is now running at **http://127.0.0.1:8000**.

### Frontend Assets (Optional)

If you have Node.js installed and want hot-reloading during development:

```bash
npm install
npm run dev          # Vite dev server with HMR
```

Without Node.js, the app uses the **Tailwind CDN** automatically — no build step required.

### Demo Accounts

| Email | Password | Role |
|---|---|---|
| `admin@example.com` | `password` | Administrator |
| `provider@example.com` | `password` | Provider |
| `provider2@example.com` | `password` | Provider |

### Common Commands

```bash
php artisan serve                    # Start dev server
php artisan migrate:fresh --seed     # Reset database with demo data
php artisan storage:link             # Symlink storage for image uploads
php artisan optimize:clear           # Clear all caches (config, route, view, compiled)
php artisan test                     # Run test suite
```

### MySQL Configuration (Optional)

To use MySQL instead of SQLite, update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=listing_platform
DB_USERNAME=root
DB_PASSWORD=
```

Then run `php artisan migrate --seed`.

---

## Running Tests

```bash
# Run all tests
php artisan test

# Run only unit tests (services)
php artisan test --testsuite=Unit

# Run only feature tests
php artisan test --testsuite=Feature

# Run a specific test file
php artisan test tests/Unit/Services/ModerationServiceTest.php
```

### Test Coverage

| Test File | What It Tests |
|---|---|
| `ListingServiceTest` | Listing creation, slug generation, status transitions (draft → pending), resubmit after rejection |
| `ModerationServiceTest` | Approve/reject/suspend/unsuspend, invalid transition exceptions, audit note creation |
| `ListingSearchTest` | Keyword filter, category filter, city filter, price range, sort order, pagination |
| Auth tests (6 files) | Registration, login, logout, password reset, email verification, password confirmation |

---

## System Design at Scale

### 1. Search at Scale

**Current**: `LIKE %keyword%` with composite indexes. Adequate for < 100K listings.

**At scale (millions)**:
- **Full-text**: MySQL `FULLTEXT` index on `(title, description)` for basic search. Requires `InnoDB` and `MATCH...AGAINST` syntax.
- **Search service**: Elasticsearch or Meilisearch via Laravel Scout. `ListingQuery::keyword()` is the only method to change — callers are unaffected.
- **Pagination**: Switch from `OFFSET` to cursor-based pagination (`cursorPaginate()`) to avoid deep-offset performance degradation.
- **Caching**: Cache popular search result counts with 5-minute TTL. Invalidate on listing status change.

### 2. Data Integrity & Abuse Prevention

| Layer | Current | At Scale |
|---|---|---|
| **Validation** | Form Requests on all inputs | Same + custom rules for content quality |
| **Double-submit** | Session-based one-time token on enquiry form | Same, plus database unique constraint as backup |
| **Rate limiting** | `throttle:5,1` on enquiry POST | IP-based limits per listing, sliding window via Redis |
| **Spam** | None | Honeypot fields, reCAPTCHA on enquiry, Akismet integration |
| **Fraud** | Email verification (Breeze) | Phone verification for providers, automated content scanning |

### 3. Moderation at Scale

**Current**: Single admin reviews one-at-a-time via inline forms.

**At scale**:
- **Queue workers**: Dispatch `NotifyProviderApproved` / `NotifyProviderRejected` jobs to avoid blocking the admin's response.
- **Batch actions**: Checkbox + bulk approve/reject for clearing backlogs.
- **Auto-moderation**: Keyword blocklist filter on submission. ML-based quality scoring to prioritize review queue.
- **Team moderation**: Add `moderator` role. Assign categories/regions to moderators. Pessimistic locking to prevent two moderators acting on the same listing.

### 4. Caching Strategy

| What | Cacheable? | Strategy |
|---|---|---|
| Listing detail page (public) | Yes | Full-page cache with `Cache::remember()`. Invalidate on update/moderation. |
| Category/city dropdowns | Yes | Cache forever, invalidate on taxonomy CRUD. |
| Search results | Partially | Cache result counts for popular filter combos (5-min TTL). |
| Enquiry form token | No | Session-bound, must be unique per request. |
| Provider dashboard | No | User-specific, real-time status matters. |

### 5. Image Storage at Scale

**Current**: Local disk (`storage/app/public/listings/{id}/`).

**At scale**:
- **Object storage**: S3 / DigitalOcean Spaces via Laravel's `Storage::disk('s3')`. Change one config value.
- **CDN**: CloudFront or Cloudflare in front of S3 for edge caching.
- **Optimization**: Queue `OptimizeImage` job on upload — resize, WebP conversion, thumbnail generation.
- **Limits**: Server-side file size validation (currently 5MB), client-side preview before upload.

---

## Evolution Path

### Mobile Apps

```
Current:  Browser → Blade → Controller → Service → DB
Future:   App → API → Controller → Service → DB (same services, different transport)
```

Add `routes/api.php` with versioned endpoints (`/api/v1/listings`). Create slim API controllers that return JSON. Authenticate via **Laravel Sanctum** (token-based). The service layer, policies, and query classes are reused as-is.

### Paid Promotions

1. Add `promoted_until` (datetime, nullable) and `promotion_tier` (enum) to listings table.
2. Create `PromotionService` for purchase/expiry logic.
3. Modify `ListingQuery::sort()` to order promoted listings first when applicable.
4. Integrate Stripe via **Laravel Cashier** for payment processing.
5. Add `ExpirePromotions` scheduled command.

### Regional Expansion

1. Add `regions` table with locale, timezone, currency.
2. Add `listings.region_id` foreign key.
3. Region-scoped middleware sets locale and filters queries.
4. Locale-aware slug generation (e.g., `/au/listings/plumbing-sydney`).
5. Multi-tenant database per region if data isolation is required.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
