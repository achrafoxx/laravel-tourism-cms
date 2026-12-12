# Morocco Tours CMS

A tourism and tours content management system built from scratch with Laravel, in the spirit of WordPress but shaped around the way a tour operator actually works. Instead of a generic page builder, it models tours, itineraries, destinations, pricing tiers, reviews and booking inquiries as first-class content, and gives the site owner a single admin panel to manage all of it in several languages and currencies.

The front end ships as a complete Morocco travel site: a tour catalogue, day-by-day itineraries, destination guides, a journal, and a booking inquiry flow that sends a structured request to the operator's inbox.

## What it does

**Tours and itineraries**

- Tours with duration, group size, difficulty, highlights and a day-by-day itinerary that is translated per language
- Pricing tiers per traveller count, so the same tour can hold different rates for solo travellers, couples and groups
- Route points for each tour, used to build the map view of a trip
- Per-tour FAQ entries, image galleries and a downloadable PDF version of the itinerary
- Filterable tour index by destination, category and search term

**Destinations, categories and editorial content**

- Destinations with their own translated pages and a "tours from this destination" listing
- Categories for grouping tours, such as desert trips or imperial cities
- Blog with translated posts, a published/draft state and an author
- CMS pages (about, tailor-made requests, contact, terms, privacy) editable from the admin panel
- Homepage sections and hero slides managed as ordered records rather than hardcoded markup
- Navigation menus, social links and reviews, all editable in the admin panel

**Bookings**

- Public inquiry form with server-side validation and rate limiting
- Every inquiry is stored as a booking record with the chosen tour, travel dates, party size, contact details and a status the operator can move through from new to confirmed or closed
- Operator sees the full list in the admin panel and can update or remove entries

**Admin panel**

- Session-based login, throttled to five attempts per minute, with an `is_admin` check behind every admin route
- Dashboard with content counts, recent bookings and a one-click cache clear
- Full CRUD for tours (including per-image upload and deletion), destinations, categories, blog posts, reviews, hero slides, homepage sections, menu items and bookings
- Settings, languages, UI translation strings, currencies, social links and admin profile with password change
- Image uploads are converted to WebP at three widths (thumb, medium, large) with `intervention/image`, and views output a `srcset`

**SEO and delivery**

- Locale-prefixed URLs (`/en/tours/...`, `/fr/tours/...`) with per-locale route generation and hreflang links
- JSON-LD structured data: `TravelAgency`, `TouristTrip` with `Offer` and `AggregateRating`, `FAQPage`, `BreadcrumbList`, `BlogPosting` and `TouristDestination`
- Per-entity SEO metadata (title, description, canonical, Open Graph, Twitter card) stored in a dedicated table
- Generated `sitemap.xml` and `robots.txt` served from routes, not static files
- Security headers middleware (frame options, referrer policy, content type options)
- Multi-currency display with a persisted Alpine store, backed by currency records and exchange rates
- Cached site-wide settings and menu lookups to keep page rendering cheap

## Tech stack

| Layer | Choice |
| --- | --- |
| Language | PHP 8.3 |
| Framework | Laravel 13 |
| Database | MySQL (SQLite is fine for a quick local run) |
| Templating | Blade, with a separate admin layout |
| Styling | Tailwind CSS 4 via `@tailwindcss/vite`, theme tokens in `resources/css/app.css` |
| JavaScript | Alpine.js 3 (currency store, menus, form behaviour) |
| Build | Vite 8 |
| PDF | barryvdh/laravel-dompdf |
| Images | intervention/image |
| Testing | PHPUnit 12 |

## Requirements

- PHP 8.3 or newer with the usual Laravel extensions (`pdo`, `mbstring`, `openssl`, `fileinfo`, `gd` or `imagick` for image processing)
- Composer 2
- Node.js 20 or newer and npm
- MySQL 8 (optional: SQLite works out of the box)
- A writable `storage/` directory and a `public/storage` symlink for uploaded images

## Local setup

```sh
git clone <repository-url> tourism-cms
cd tourism-cms

composer install
cp .env.example .env
php artisan key:generate
```

Set your database in `.env`:

```dotenv
DB_CONNECTION=[hidden: stored credential]
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=moroccotours
DB_USERNAME=root
DB_PASSWORD=
```

Create the database, then migrate and load the demo content:

```sh
php artisan migrate --seed
php artisan storage:link
```

Install the front-end dependencies and build the assets:

```sh
npm install
npm run build
```

Serve the site:

```sh
php artisan serve
```

The public site is at `http://127.0.0.1:8000/en` and the admin panel at `http://127.0.0.1:8000/admin`.

For development with hot reload, run `npm run dev` in a second terminal, or use `composer run dev` to start the server, queue listener and Vite together.

### Demo admin account

The seeder creates one administrator:

```
Email:    admin@moroccotours.com
Password: admin
```

Change this immediately on any server that is reachable from the internet.

### Seeded content

`DatabaseSeeder` fills the site with demo data so nothing looks empty on a fresh install: a handful of tours with itineraries and pricing tiers, destinations across Morocco, categories, images, translated pages, blog posts, reviews, currencies, languages, navigation menus and a few booking inquiries. All of it is placeholder content written for demonstration and is meant to be replaced.

## Project layout

```
app/
  Http/Controllers/Admin/      Admin panel controllers
  Http/Controllers/Frontend/   Public site controllers
  Http/Middleware/             Admin guard, locale handling, security headers
  Models/                      Tour, Destination, Itinerary, PricingTier, SeoMeta, ...
  Services/                    SEO/schema, image processing, PDF, site cache
  Support/helpers.php          cms_setting(), ui_label(), webp_url(), locale_route()
config/                        Laravel configuration
[hidden: stored credential]/
  migrations/                  Schema for content, translations and bookings
  seeders/                     Demo data
resources/
  css/app.css                  Tailwind entry and theme tokens
  js/app.js                    Alpine setup and stores
  views/                       Blade templates for the site and the admin panel
routes/web.php                 Localized public routes and the admin group
```

## Notes

- Translucent content is stored per entity: each translatable model has a sibling `*Translation` model holding one row per language, so adding a language does not require a schema change.
- Uploaded files live on the `public` disk in `storage/app/public/`; the repository ships without them and the demo images are regenerated by the seeder.
- Queue, cache and session drivers default to the database. Run `php artisan queue:work` in production if you keep the database queue driver.
- Tests run against an in-memory SQLite database: `php artisan test`.

## Copyright

This is a proprietary application. The source code is published for portfolio and reference purposes only. You may not copy, redistribute, sublicense or use it in another project without written permission from the author.

Copyright (c) 2026 Achraf Fedjikh. All Rights Reserved.
