# NovaVolt Corporate Website & Admin Dashboard — Implementation Plan

## Overview

Build a modern, premium corporate website for **NovaVolt**, an electrical engineering and power solutions company. The application serves two purposes:

1. **Public-facing website** — showcases services, projects, certifications, and company info with full SEO support.
2. **Secure admin dashboard** — allows staff to manage all website content without developer intervention.

The stack is Laravel 12 / PHP 8.4 / MySQL 8 / Redis / Blade / Tailwind CSS / Alpine.js. Deployment targets Ubuntu 24.04 + Nginx + PHP-FPM on a Contabo VPS.

---

## Open Questions

> [!IMPORTANT]
> **Please review the following before approving the plan:**

1. **Default locale** — English only for launch, or should multi-language scaffolding (the reserved `languages`/`translations` tables) be stubbed in from day one?
2. **Email driver** — Which mail provider will be used in production (SMTP, Mailgun, SES, Postmark)? This affects `.env.example` and the contact form queue.
3. **reCAPTCHA** — Should Google reCAPTCHA v3 be used for the contact form, or is Laravel's built-in rate limiting + honeypot field sufficient?
4. **Map on Contact page** — Embedded Google Maps iframe (just needs `GOOGLE_MAPS_URL` in settings) or a full Maps JS API integration?
5. **WhatsApp CTA** — A floating WhatsApp button on the public site (common for engineering firms in MENA/EU markets)?
6. **Docker** — Full Docker Compose (app + mysql + redis + nginx) for local dev **and** a production Dockerfile, or dev-only Sail?
7. **Super Admin seeding** — Should a default Super Admin account be seeded via `DatabaseSeeder`, with credentials printed to the console?

---

## Proposed Changes

### Phase 1 — Laravel Project Bootstrap

#### [NEW] Laravel 12 project scaffold

- Run `composer create-project laravel/laravel ./` inside the workspace.
- Install and configure all required packages (see dependency list below).
- Publish vendor assets for Breeze, Spatie packages.

**Packages to install:**

| Package | Purpose |
|---|---|
| `laravel/breeze` | Auth scaffolding (Blade stack) |
| `spatie/laravel-permission` | RBAC — roles & permissions |
| `spatie/laravel-medialibrary` | Media uploads, image conversions |
| `spatie/laravel-activitylog` | Audit trail |
| `spatie/laravel-sitemap` | Auto sitemap.xml generation |
| `artesaos/seotools` | Per-page meta/OG tags |
| `intervention/image` | Image processing / WebP |
| `predis/predis` | Redis PHP client |

---

### Phase 2 — Database Design & Migrations

All migrations run in dependency order. Future-reserved tables are migrated (empty) now.

#### Core Tables

```
users                   — Laravel default + profile fields
password_reset_tokens   — Laravel default
sessions                — Laravel default (DB driver)

roles                   — Spatie
permissions             — Spatie
model_has_roles         — Spatie
model_has_permissions   — Spatie
role_has_permissions    — Spatie

project_categories
  id, name, slug, description, sort_order, timestamps

projects
  id, title, slug, category_id (FK), client, location,
  completion_date, status (enum: active|completed|ongoing),
  is_featured (bool), description, challenge, solution,
  results, voltage_level (nullable), power_capacity (nullable),
  project_duration (nullable), seo_id (FK nullable), timestamps, soft_deletes

project_images
  id, project_id (FK), file_path, alt_text, sort_order, timestamps

services
  id, title, slug, icon, short_description, full_description,
  display_order, is_active (bool), seo_id (FK nullable), timestamps, soft_deletes

certifications
  id, name, issuer, issue_date, expiry_date (nullable),
  file_path, timestamps, soft_deletes

contact_messages
  id, name, company (nullable), email, phone (nullable),
  service (nullable), message, status (enum: new|contacted|closed),
  ip_address, read_at (nullable), timestamps

settings
  id, key (unique), value (text), type (enum: text|textarea|image|url|email),
  group, label, timestamps

homepage_sections
  id, section_key (unique), title (nullable), subtitle (nullable),
  body (text nullable), is_active (bool), sort_order, meta (json nullable), timestamps

seo_settings
  id, seoable_type (nullable), seoable_id (nullable),
  meta_title, meta_description, keywords (nullable),
  og_image (nullable), canonical_url (nullable), timestamps

activity_log                — Spatie default schema

media                       — Spatie default schema
```

#### Future-Reserved Tables (migrated, no UI)

```
testimonials
blog_posts
job_openings
job_applications
languages
translations
```

---

### Phase 3 — Authentication & RBAC

#### [MODIFY] Auth via Laravel Breeze (Blade stack)

- Customise Breeze views to match NovaVolt design.
- Admin login at `/admin/login` — completely separate from any public auth flow.
- Features: Login, Logout, Password Reset, Remember Me, Session fixation protection.

#### Roles & Permissions (Spatie)

| Role | Permissions |
|---|---|
| **Super Admin** | All permissions, user management, role assignment |
| **Admin** | Manage all content (projects, services, certifications, settings) |
| **Editor** | Create & edit projects, services, certifications — no user management |

Seed roles and default Super Admin in `DatabaseSeeder`.

---

### Phase 4 — Public Website

#### Routes (`routes/web.php`)

| Route | Controller | View |
|---|---|---|
| `/` | `HomeController@index` | `public.home` |
| `/about` | `AboutController@index` | `public.about` |
| `/services` | `ServiceController@index` | `public.services.index` |
| `/services/{slug}` | `ServiceController@show` | `public.services.show` |
| `/projects` | `ProjectController@index` | `public.projects.index` |
| `/projects/{slug}` | `ProjectController@show` | `public.projects.show` |
| `/certifications` | `CertificationController@index` | `public.certifications.index` |
| `/contact` | `ContactController@index` + `store` | `public.contact` |
| `/sitemap.xml` | `SitemapController@index` | — |

#### Page Sections Breakdown

**Home**
- Hero (headline, supporting text, dual CTAs — pulled from `homepage_sections`)
- Services Overview (latest active services)
- Featured Projects (projects where `is_featured = true`)
- Company Statistics (animated counters — from `homepage_sections` meta JSON)
- Certifications Preview (latest 4-6 certifications)
- Contact CTA (from `homepage_sections`)

**About**
- Company Overview, Mission, Vision, Core Values
- Statistics (same data source as homepage stats)

**Services** — grid listing all active services + individual detail page

**Projects** — filterable/searchable grid
- Filter by category (`project_categories`)
- Filter by status (`active`, `completed`, `ongoing`)
- Live search (Alpine.js + Livewire-free: simple form submit or `fetch` with debounce)

**Project Detail** — full detail page with gallery carousel (Alpine.js)

**Certifications** — responsive grid, PDF/image download links

**Contact**
- Form with validation, rate limiting (`throttle:5,1`), honeypot field
- Store to `contact_messages`
- Send notification email to admin (queued)
- Success/error feedback

---

### Phase 5 — Admin Dashboard

#### Route Structure (`routes/admin.php`, prefix `/admin`, middleware `auth` + `role:super-admin|admin|editor`)

| Route Group | Prefix | Description |
|---|---|---|
| Auth | `/admin` | Login, logout, password reset |
| Dashboard | `/admin/dashboard` | Stats overview |
| Projects | `/admin/projects` | Full CRUD + gallery upload |
| Categories | `/admin/categories` | Full CRUD |
| Services | `/admin/services` | Full CRUD |
| Certifications | `/admin/certifications` | Full CRUD + file upload |
| Messages | `/admin/messages` | List, view, status update |
| Media | `/admin/media` | Centralized library |
| Settings | `/admin/settings` | Company settings form |
| Homepage | `/admin/homepage` | Homepage section editor |
| SEO | `/admin/seo` | Per-page SEO editor |
| Users | `/admin/users` | Super Admin only |
| Activity Log | `/admin/activity` | Read-only audit trail |

#### Dashboard Widgets
- Total Projects, Services, Messages, Certifications (KPI cards)
- Recent Activity (from Spatie Activity Log)
- Recent Messages (unread `contact_messages`)
- Quick Links

#### Gallery Upload (Projects)
- Drag & drop via browser native `<input type="file" multiple>` + Alpine.js preview
- Spatie Media Library handles storage and conversion
- Image conversions generated: `thumbnail` (300×200), `medium` (800×533), `large` (1600×1067), `webp` variant of each

---

### Phase 6 — SEO Module

- `artesaos/seotools` configured in `AppServiceProvider`
- `SeoSettings` model with polymorphic relation to pages
- Each public page controller resolves its `SeoSettings` record and injects meta tags
- `spatie/laravel-sitemap` generates `/sitemap.xml` on demand and via scheduled command
- `robots.txt` served via a controller (configurable from settings)
- Open Graph image served via Spatie Media Library URL

---

### Phase 7 — Media Library

- Spatie Media Library v11 with Intervention Image driver
- Disk: `public` (local dev) → `s3` or `local` in production (configurable via `MEDIA_DISK` env)
- Collections per model: `projects` (gallery), `certifications` (file), `settings` (logo, favicon, og_image)
- Admin media browser: list all media, filter by type/collection, copy URL, delete

---

### Phase 8 — Activity Logging

- Spatie Activity Log records Create / Update / Delete on: Projects, Services, Certifications, Settings, Users, ContactMessages (status changes)
- Auth events logged manually in `AuthenticatedSessionController` (Login, Logout)
- Admin panel shows paginated activity log with actor, action, model, and timestamp

---

### Phase 9 — Design System (Blade + Tailwind + Alpine.js)

#### Brand Tokens (Tailwind config)

```js
colors: {
  primary:    { DEFAULT: '#082B55', light: '#0E3D73', dark: '#051D3A' },
  secondary:  { DEFAULT: '#F2B622', light: '#F5C44E', dark: '#C8941A' },
  accent:     '#FFD34D',
  surface:    { DEFAULT: '#FFFFFF', muted: '#F8FAFC' },
  text:       { DEFAULT: '#0F172A', muted: '#475569' },
}
```

#### Typography

- Google Fonts: **Manrope** (primary), **Inter** (fallback)
- Font loaded via `<link rel="preconnect">` + `display=swap`

#### Component Library (Blade components)

```
resources/views/components/
├── layout/
│   ├── app.blade.php          (public layout)
│   ├── admin.blade.php        (admin layout)
│   ├── nav.blade.php
│   └── footer.blade.php
├── ui/
│   ├── button.blade.php
│   ├── badge.blade.php
│   ├── card.blade.php
│   ├── stat-card.blade.php
│   └── alert.blade.php
├── admin/
│   ├── sidebar.blade.php
│   ├── topbar.blade.php
│   ├── data-table.blade.php
│   ├── modal.blade.php
│   └── file-upload.blade.php
└── seo/
    └── meta.blade.php
```

#### Design Principles Applied

- Large whitespace, strong typographic hierarchy
- Corporate blue (`#082B55`) as primary action/header color
- Amber/gold (`#F2B622`) as accent for CTAs and highlights
- Minimal animation: only subtle fade-ins on scroll (CSS `@keyframes`, no JS library)
- Fully accessible: ARIA labels, skip links, focus-visible outlines, WCAG 2.1 AA contrast

---

### Phase 10 — Security Hardening

| Layer | Mechanism |
|---|---|
| CSRF | Laravel default middleware (all state-changing routes) |
| XSS | Blade `{{ }}` escaping everywhere; CSP headers via middleware |
| SQL Injection | Eloquent ORM exclusively; no raw queries without bindings |
| Session | `DATABASE` driver; `SESSION_SECURE_COOKIE=true` in prod |
| Passwords | `bcrypt` (12 rounds) via Laravel Hash |
| Rate Limiting | `throttle` middleware on auth routes (5/min) and contact form (5/60 min) |
| Authorization | Laravel Policies for every admin resource + Spatie role gates |
| Admin Protection | Dedicated middleware `EnsureIsAdmin`; no public route overlap |
| Headers | `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy` |

---

### Phase 11 — Performance

| Technique | Implementation |
|---|---|
| Image lazy loading | `loading="lazy"` on all `<img>` below fold |
| WebP images | Spatie Media Library auto-converts on upload |
| Query caching | Redis cache on settings, homepage sections (TTL 1hr, invalidated on save) |
| Route caching | `php artisan route:cache` in deployment script |
| Config caching | `php artisan config:cache` |
| View caching | `php artisan view:cache` |
| Asset versioning | Vite with hashed filenames |
| CDN-ready | Public storage path configurable via `APP_URL` |

---

### Phase 12 — Deployment Preparation

#### Files to create

| File | Purpose |
|---|---|
| `.env.example` | Full template with all required env keys documented |
| `docker-compose.yml` | Services: `app`, `mysql`, `redis`, `nginx` |
| `Dockerfile` | PHP 8.4-FPM + Composer + Node.js |
| `docker/nginx/default.conf` | Nginx vhost for Laravel |
| `docker/php/php.ini` | PHP tuning (opcache, memory, upload size) |
| `docker/php/supervisord.conf` | Horizon (queue worker) + scheduler |
| `deploy.sh` | Zero-downtime deployment script for VPS |
| `docs/DEPLOYMENT.md` | Step-by-step VPS setup guide |

#### Queue & Scheduler

- Queue driver: `redis` in production, `sync` in local
- Jobs: `SendContactNotification`, `GenerateImageConversions`, `RegenerateSitemap`
- Schedule: `sitemap:generate` daily at 02:00

---

## Build Order (Phases)

```mermaid
flowchart TD
    A[Phase 1: Scaffold & Packages] --> B[Phase 2: Migrations & Models]
    B --> C[Phase 3: Auth & RBAC]
    C --> D[Phase 4: Public Website]
    C --> E[Phase 5: Admin Dashboard]
    D --> F[Phase 6: SEO Module]
    E --> F
    B --> G[Phase 7: Media Library]
    G --> E
    C --> H[Phase 8: Activity Logging]
    H --> E
    D --> I[Phase 9: Design System]
    E --> I
    I --> J[Phase 10: Security Hardening]
    J --> K[Phase 11: Performance]
    K --> L[Phase 12: Deployment Prep]
```

---

## Verification Plan

### Automated

- `php artisan test` — Feature tests for: auth flow, contact form validation, admin CRUD, role gates
- `php artisan route:list` — Verify all routes registered correctly
- `php artisan migrate:fresh --seed` — Clean DB setup passes without errors

### Manual / Browser

- Public pages render with correct SEO meta, sitemap accessible at `/sitemap.xml`
- Admin CRUD operations (project with gallery upload, service, certification)
- Role restrictions — Editor cannot access `/admin/users`
- Contact form rate limiting fires after 5 submissions
- Lighthouse audit: target Performance ≥ 95, SEO = 100, Accessibility ≥ 95
- Docker Compose `up` from a clean clone — app accessible at `http://localhost`

---

> [!NOTE]
> Future modules (Testimonials, Blog, Jobs, Translations) are scaffolded at DB level only. No controllers, views, or routes will be built in this phase.
