# CLAUDE.md

Guidance for Claude Code working in this repo.

## What this is

The website of **Nova Generacija**, a youth association from Niš — a client site
built on the reusable **site-core** (Laravel backend + Filament admin, same base
as the `FK--elezni-ar` repo). Menu: Home, About, Programmes, Activities, Blog, In the
media (+ Campaigns, Contact in the footer). Analyses and policy papers are blog
**categories** (`config('site.publication_categories')`), not sections. The Forum
(conference editions) is built but switched off: `config('site.features.forum')` /
`FEATURE_FORUM` gates its routes, menu item, home block, sitemap and admin module.
Primary CTA on every page: **"Pridruži se" / "Join us"**.

Spec: `docs/SPEC.md` (with the decisions taken after it). Admin user guide (Serbian,
for the association's staff): `docs/UPUTSTVO.md`, rendered in the admin as the **Uputstvo**
page (`App\Filament\Pages\Guide`) — update it when admin fields change. Real content from the
old WordPress site: `docs/CONTENT.md` — use it, don't invent copy.

**Stack:** Laravel 12 · Filament v4 (admin) · **SQLite** · Blade + Tailwind v4 · PHP 8.2+.

## Core decisions (don't relitigate)

- **SQLite is the database, on purpose.** One file `database/database.sqlite`.
  Tests run on SQLite in memory (`phpunit.xml`).
- **Filament for the admin.** Never hand-roll admin UI. New admin work goes in
  `app/Filament/Resources/<Name>/{Resource,Schemas,Tables,Pages}`.
- **Admin path is secret & per-client:** `config('site.admin_path')` from
  `ADMIN_PATH`. Never hardcode `/admin` outside tests.
- **No donations, no payment details** anywhere on the site.
- **Bilingual: Serbian Latin (primary) + English.** Every visitor-facing column
  has an `_en` twin (`title` / `title_en`); read it with `$model->tr('title')`
  (`HasTranslations`), which falls back to Serbian. Settings: `Setting::tr($site, 'key')`.
  Admin forms use `App\Filament\Support\Bilingual::tabs()` (Srpski / English tabs).
- **All pages are locale-prefixed** (`/sr/…`, `/en/…`), segments translated in
  `resources/lang/{sr,en}/routes.php`. Route names are `sr.about` / `en.about`;
  always link with `lroute('about')` (current locale) or `lroute('about', [], 'en')`,
  and `$model->url($locale)`. `switch_locale_url()` powers the language switch and hreflang.
- **Three roles:** `admin` (everything), `editor` (content + inboxes, publishes; no
  Users/Settings), `author` (own texts/activity reports only, can send for review,
  **cannot publish** — enforced by `EditorialPolicy`, the `AuthorWorkflow` trait on
  Create/Edit pages and the `EditorsOnly` trait on other resources).
- **Admin UI is Serbian** (labels in resources; Filament core strings via `sr_Latn`).
  `App::setLocale()` also rewrites `app.locale`, so never use `config('app.locale')`
  as "the site's default language" — use `site_locales()[0]`.

## Data model (`app/Models/`)

`Post` (blog text; status draft / review / published; optional program, category,
PDF `attachment`, `video_url`; `publications()` scope = the analysis/policy categories), `Category`, `Program`,
`Activity`, `Conference` (Forum editions: agenda/speakers/gallery JSON), `TeamMember`,
`Partner`, `MediaMention`, `Campaign` + `CampaignSignature` (unique per email),
`MembershipApplication` (join inbox), `NewsletterSubscriber` (token unsubscribe),
`ContactMessage`, `Photo`, `Page` (privacy, cookies, other static pages),
`Setting` (key/value, shared to every view as `$site`), `User`.
Concerns: `HasTranslations`, `HasEditorialStatus`, `HasImages`, `HasSlug`.

Migrations: `2026_07_20_…site_content_tables` (core) and `2026_12_16_…nova_generacija_tables`.
Seeding: `DatabaseSeeder` (admin, categories, settings with real texts, 8 programmes,
the petition, legal pages, Niš photos) + `DemoContentSeeder` ("Primer:" placeholders,
gated by `SEED_DEMO`).

## Commands

```bash
./start.sh                 # install + build + migrate + seed + serve → :8000
php artisan migrate --seed # see Seeding above
php artisan test           # feature tests (SQLite :memory:)
./check-backend.sh         # smoke-test every public route in both languages, exit 0 if healthy
npm run build              # Vite/Tailwind build (required before serving/testing views)
php artisan campaign:import-signatures file.csv [--dry-run]   # old WordPress petition signatures
```

**Deploy:** every push to `main` runs `.github/workflows/deploy.yml` (tests → rsync →
`bin/deploy-production.sh` on the server → smoke test). Server-only files (`.env`, the
SQLite DB, `storage/`) are never sent; the DB is backed up before migrations.

## Frontend

- Layout: `resources/views/components/site-layout.blade.php` (brand CSS vars from
  Settings, SEO/hreflang/JSON-LD, header with SR/EN switch, mobile menu, footer with
  newsletter, cookie notice). Props: `title`, `description`, `image`, `type`, `robots`.
- Home hero (Settings → Početna): photo or looping background `hero_video`, `hero_layout`
  split/full, `hero_effect` (navy duotone + grid + scan, `.media-fx`), `hero_messages`
  rotating with the main message; one pause button stops all motion.
- `x-media`: a post/activity/campaign shows its uploaded video (`featured_video` / `video`)
  in place of the photo; the photo stays as poster and share image.
- Components: `media`, `page-header`, `section-head`, `program-card`, `post-card`,
  `publication-row`, `activity-card`, `ng-icon` (not `icon` — that name belongs to
  blade-icons), `field`, `consent`, `honeypot`, `flash`, `empty`, `prose-text`.
- Design tokens: `@theme inline` in `resources/css/app.css` (navy / coral / mist / ink…),
  fonts Montserrat + Inter. Type classes are `.title-display`, `.title-1/2/3`
  (never `.h-1` etc. — those collide with Tailwind height utilities). Signature
  motif: the logo's rising diagonal (`.rise`, `.rise-edge`, `.band-rise`).
- JS (`resources/js/app.js`): mobile menu, header shadow, cookie notice, copy link,
  scroller buttons, parental-consent toggle on the join form, flash, muted autoplay videos
  (on screen only, never with reduced motion), hero message rotation + pause. No framework.

## Conventions

- Text the association edits goes in **Settings** (`ManageSettings`) or a model, not in code.
- New visitor-facing strings go in both `resources/lang/sr/site.php` and `en/site.php`.
- Forms: honeypot (`<x-honeypot />` also posts the page locale), throttle, `consent` accepted.
- Match existing code style; tests must pass (`php artisan test`) before a change is done.
