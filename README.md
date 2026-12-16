# Luxury Stone & Marble Contractor Website — Saudi Arabia

**Business:** معلم حجر والرخام / Stone & Marble Specialist
**Tagline:** Premium Stone & Marble Supply, Installation & Restoration.
**Contact:** +966500109562 (WhatsApp and telephone)
**Stack:** PHP 8+, MySQL (PDO), Bootstrap 5, Font Awesome, GSAP. No React / Laravel / Node.js.

## Client update — Hostinger-ready, admin Hero/About, cards, local assets (Dec 2026)

- **Hostinger:** see `HOSTINGER-DEPLOY.md` (upload zip to `public_html`, create MySQL DB/user in hPanel, import `database.sql`, edit `config/database.php`, run `admin/setup.php` once then DELETE it, enable SSL, update sitemap domain). Not deployed — needs client account/domain/credentials. No default admin password.
- **Admin Hero Section** (`admin/hero.php`) and **Admin About Page** (`admin/about.php`): dedicated forms (image upload + AR/EN title/text, login + CSRF + secure upload), linked in the admin sidebar. About uses new `about_*` settings (seeded in `database.sql`, migration `003_about_settings.sql` for existing DBs); `about.php` reads DB values with language-file fallback. Settings page still works.
- **Secure admin link:** public "Admin Login" link removed from the navbar; admin signs in directly at `/admin/`. Admin panel keeps Dashboard/View Website/Logout links.
- **JavaScript validation:** quote form inline AR/EN errors (name, phone pattern 9–15 digits, city, service, details) + admin required/maxlength/url/file checks. Progressive enhancement; server validation + CSRF unchanged.
- **Homepage cards:** Services (4) section added; Services/Projects/Gallery cards = image top, description below, "View Detail" button (service/project detail pages, gallery page). Responsive 4/2/1, RTL/LTR.
- **Local assets (faster, no CDN):** Bootstrap 5.3.3, Font Awesome 6.5.2 (+webfonts) and GSAP 3.12.5/ScrollTrigger are local in `assets/vendor/`; Google Fonts removed (local system stack, Cairo/Playfair/Poppins as fallbacks). Unsplash hotlinks replaced with local placeholder SVGs in `assets/img/` — replace with real photos in admin.
- **404:** `404.php` + `.htaccess` `ErrorDocument 404 /404.php` (domain-root install; subfolder note in the file). Invalid service/project IDs return HTTP 404.
- Static verification only — not live-tested (no PHP/MySQL in the build workspace). Test on XAMPP/Hostinger before going live.

## Round 2 — dropdown menu, DB-driven hero, unified 4-card containers (Dec 2026)

- **Responsive menu with dropdowns** (`includes/navbar.php`): Services dropdown lists all published services from MySQL (to `service-details.php`), Projects dropdown lists All Projects + categories from MySQL. Bootstrap tap-to-open (never hover-only), `aria-expanded`, closes on Escape / outside click, works in RTL and LTR, no overflow at 320px.
- **DB-driven hero**: new settings keys `hero_image`, `hero_title_ar/en`, `hero_description_ar/en` seeded in `database.sql` (INSERT IGNORE) and in new migration `database/migrations/002_hero_settings.sql` (INSERT IGNORE — adds only missing keys, never overwrites or deletes). `index.php` reads them via `hero_data()` in `includes/home-data.php`, falling back to the current hero image/headings. Admin can change them in Settings (hero image upload JPG/PNG/WebP 2MB + AR/EN title/description). Hero is fully responsive (clamp text, compact on mobile, marble blocks hidden under 430px).
- **Unified card design** (from the "Our Gallery" screenshot: white card, gold category badge on the image, bold title, short description, meta line, dark View Details button): homepage Projects 4 + Gallery 4 (still 8 pictures total), `services.php`, `projects.php` (12/page = 3 rows of 4), `gallery.php` (12/page, filter + pagination + lightbox), and a new 4-card highlights container on `about.php` (first 4 real services from the DB). All content comes from the MySQL tables — no fake clients, dates or numbers. Gallery cards show caption, category, status and created date; project cards show location and completion/created date; service cards show icon, status and created date. GSAP stagger on `.uni-card`, respects `prefers-reduced-motion`.
- **Responsive footer** (`includes/footer.php`): 4 columns in one straight row on desktop (CSS grid), 2×2 on tablet, stacked on mobile — same content (logo+desc, site links, 5 services, WhatsApp/phone/location/social, dynamic year, Privacy/Terms).
- Languages are 153 keys each (6 new keys, identical in AR/EN). No new pages, so `sitemap.xml` is unchanged.

## Homepage simplification (Dec 2026)

The homepage (`index.php`) now contains **only** the hero section plus
**8 pictures in 2 sections**: 4 project cards and exactly 4 gallery
images, with "View All Projects" / "View Full Gallery" buttons. No other
images are on the homepage.

Removed from the homepage: statistics, services, about, the testimonials
slider and the inline quotation section. The quote **modal** (hero CTA)
still works on every page, and `quote-submit.php` is unchanged except
that its non-AJAX redirect anchor is now `#home` (the old `#quote`
section no longer exists).

Projects, About, Gallery and Services are separate standalone pages:
`projects.php` (filter + pagination), `gallery.php` (filter + pagination
+ lightbox), `about.php`, `services.php` (+ `service-details.php`).
The navbar links to those pages directly; on the homepage itself,
Projects/Gallery link to the `#projects` / `#gallery` sections.
Testimonials are still managed in the admin panel, but no testimonial
is shown on the homepage. Language files are now 147 keys each
(19 keys for the removed homepage sections were deleted from both
`ar.php` and `en.php`). No database change was needed.

## Project Update — UI/UX redesign, GSAP, admin dashboard & new features

This update (Dec 2026) inspected the existing 59-file site, fixed the real
problems found, and implemented the 17-phase update — without rewriting the
project and without deleting any database records.

### Audit findings (problems found in the existing site)
- Navbar had no Testimonials link and no Admin Login link; the Home link was
  hard-coded active on every page.
- Hero was 78vh tall (70vh on mobile) — too tall, especially on mobile.
- Service images were 220px tall with only 3 cards per row; no compact layout.
- Homepage project cards had no View Details button.
- Homepage gallery images used a fixed 220px height, not a consistent 4:3 ratio.
- Testimonials were a static grid — no slider, no autoplay, no customer image
  and no location (the `testimonials` table had neither column, and the admin
  form had no image/location fields).
- Quotation form was a single-column modal.
- Admin forms had no shared stylesheet; gold button styles were duplicated
  inline in 11 files. Admin nav order did not match the brief, and the
  dashboard had no Published Testimonials statistic.
- Admin login had no show/hide password toggle; setup had no password
  generator.
- WhatsApp/phone links used `rel="noopener"` only (missing `noreferrer`) and
  the floating WhatsApp button had only a generic "WhatsApp" label.
- Footer had no Privacy Policy / Terms links and no location/social links.
- There was no custom 404 page, no `ErrorDocument`, and missing
  service/project records returned HTTP 200 with an empty state.
- There was no favicon anywhere on the site.

### What changed (per phase)
1. **Navbar** — Testimonials anchor + subtle Admin Login link, active-link
   detection, smooth scroll to homepage sections on index.php.
2. **Hero** — compact (62vh desktop / 52vh mobile), exact headings
   جمال الحجر.. وفخامة الرخام / "The Beauty of Stone. The Luxury of Marble."
3. **Services** — compact cards, 150px images, 5/row on desktop, 2 tablet,
   2 mobile, gold hover border, equal heights.
4. **Projects** — compact 16:10 thumbnails, hover zoom, View Details button.
5. **Gallery** — homepage still EXACTLY 4 images, now 4:3 aspect, lightbox.
6. **About** — compact two-column, 360px photo, View Services button.
7. **Testimonials** — auto slider (20s autoplay, prev/next, dots, pause on
   hover/focus, keyboard arrows, GSAP fade), published only, empty state if
   none, no fake reviews. New DB columns `testimonials.image` /
   `testimonials.location` + admin image upload (see migration below).
8. **Quotation form** — compact single card, 2 columns on desktop, 1 on
   mobile, gold focus, server validation / PDO / CSRF / rate limit unchanged.
9. **Admin** — new shared `admin/assets/css/admin-forms.css`
   (`.admin-form-card`, `.form-group`, `.form-label`, `.form-control`,
   `.form-select`, `.form-textarea`, `.form-file`, `.form-error`,
   `.form-success`, `.btn-primary-admin`, `.btn-secondary-admin`,
   `.image-preview`) used on all admin forms; nav order fixed; dashboard
   now shows Published Testimonials.
10. **Admin login/setup** — show/hide password on login; setup has a
    "Generate strong password" button + copy button. Password is stored
    only as a hash; setup is disabled once an admin exists; delete
    `admin/setup.php` after creating the admin.
11. **WhatsApp/phone** — `rel="noopener noreferrer"` everywhere, proper
    aria-labels, floating buttons on all 7 public pages, no JS blocking
    navigation. Links: https://wa.me/966500109562 and tel:+966500109562.
12. **Footer** — compact 4 columns, location + social from Settings,
    Privacy Policy + Terms links (new `privacy.php`, `terms.php`).
13. **404** — new `404.php` + `includes/notfound-content.php`, HTTP 404
    status, `.htaccess` ErrorDocument, missing service/project also 404.
14. **Favicon** — gold gem on charcoal: `assets/favicon.svg`,
    `favicon.ico`, `favicon-32x32.png`, `favicon-192x192.png`,
    `apple-touch-icon.png`, linked in public + admin headers.
15. **Responsive** — audited at 320/360/375/390/430/768/1024/1366/1920:
    no horizontal scroll, compact hero, 2-col gallery on mobile,
    responsive admin sidebar + tables.
16. **GSAP** — ScrollTrigger staggered reveals for service/project/gallery
    cards, testimonial transitions, hero entrance; respects
    `prefers-reduced-motion`.
17. **Testing** — static verification only (no PHP/MySQL in this workspace):
    see "Project Update — verification" below.

### Database changes
- Fresh installs: `database.sql` now creates `testimonials.image` and
  `testimonials.location` columns.
- Existing installs: run `database/migrations/001_testimonials_image_location.sql`
  once in phpMyAdmin. It adds each column only if missing and never deletes
  any record. No other table changed; no records deleted.

### Project Update — verification (static only)
- Language keys: ar/en both 166, identical, unique; all 132 `t()` keys used
  exist in both files.
- No TODO/FIXME markers in code; 31 `->prepare(` calls, no user input in SQL strings.
- All `require/include __DIR__` paths resolve; all public-page href targets exist.
- Homepage gallery still exactly 4 (`array_slice(..., 0, 4)`); testimonial
  autoplay `data-autoplay="20000"`; 404 sends HTTP 404; favicon linked in
  public + admin headers.
- JS brace/paren/bracket balance 0; CSS/JS appended, no files rewritten whole.
- **Not verified live:** no PHP, MySQL or Docker in this workspace, so no
  `php -l`, database import, page load, quote submission, admin login or
  upload was run. Test on XAMPP after importing `database.sql` (and the
  migration above on an existing database).

## Stage 1 — what was built

Stage 1 is the foundation only: database, bilingual core, layout and theme.
No full homepage sections, no quotation backend and no admin panel yet.

### Files

| File | Purpose |
|---|---|
| `database.sql` | Database `stone_marble_db`, 8 tables + settings seed |
| `index.php` | Thin Stage 1 homepage shell (hero + quote-modal shell) |
| `config/database.php` | PDO connection (UTF8MB4, exceptions, env overrides) |
| `config/.htaccess` | Denies web access to `config/` |
| `includes/language.php` | Session language, default `ar` (RTL), `?lang=ar\|en`, `t()` |
| `includes/functions.php` | `e()` escaping, CSRF helpers, redirect, `base_url()`, contact constants |
| `includes/header.php` | Doctype, lang/dir, SEO meta, Bootstrap / Font Awesome / GSAP CDNs |
| `includes/navbar.php` | Sticky navbar, logo, nav links, language switcher, hamburger |
| `includes/footer.php` | Logo, links, services, WhatsApp/phone, copyright, JS |
| `includes/whatsapp.php` | Floating WhatsApp (green) + phone (gold) buttons |
| `includes/.htaccess` | Denies web access to `includes/` |
| `languages/ar.php` | Full Arabic translations |
| `languages/en.php` | Full English translations (identical keys) |
| `assets/css/style.css` | Luxury theme: #202020 / #C6A15B / #FFFFFF / #F3EFE7 / #E8E5DF, RTL, responsive, reduced-motion |
| `assets/js/main.js` | GSAP hero entrance (guarded), Bootstrap tooltips, reduced-motion |
| `.htaccess` | No directory listing, protects `.sql` / `.env` files |
| `README.md` | This file |

### Database — 8 tables

`admins`, `services`, `projects`, `gallery`, `quotations`, `messages`,
`testimonials`, `settings` (key-value).

- `quotations.service_id` → `services.id` (`ON DELETE SET NULL`).
- All tables use `utf8mb4`, primary keys, indexes and timestamps.
- Settings are seeded with the business name, taglines and the
  WhatsApp/phone number. Statistics are seeded as **0 — demo placeholders
  only**, not real figures. Location is left empty for the owner to fill
  in Settings later.

**No admin account exists yet.** No default username or password is
stored anywhere. Admin creation comes via a secure setup script in a
later stage — do not add a plain-text password to `database.sql`.

## Install on XAMPP (Windows)

1. Copy this `stone-marble` folder into `C:\xampp\htdocs\stone-marble`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Click **Import**, choose `database.sql`, click **Go**.
   You should see database `stone_marble_db` with 8 tables.
5. Visit `http://localhost/stone-marble` — the site loads in **Arabic (RTL)** by default.
6. Switch language with the globe button in the navbar:
   `http://localhost/stone-marble/?lang=en` (English, LTR).
   The switch preserves the current page.

Database defaults in `config/database.php` are XAMPP defaults:
host `localhost`, database `stone_marble_db`, user `root`, password empty.
Override with environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`,
`DB_USER`, `DB_PASS` when available. Credentials are never printed.

## What to test in Stage 1

- [ ] Homepage loads, Arabic RTL by default.
- [ ] Language switch to English changes direction to LTR and back.
- [ ] Navbar hamburger works on a small (360px) screen.
- [ ] Hero shows the translated heading and both CTA buttons.
- [ ] "Request a Quote" opens the modal (working form since Stage 3);
      the WhatsApp button inside it opens `wa.me/966500109562`.
- [ ] Floating WhatsApp and phone buttons are visible bottom-right
      and link to `wa.me/966500109562` / `tel:+966500109562`.
- [ ] No horizontal scrolling on mobile.

## Stage 2 — complete homepage

Stage 2 builds the full homepage in the brief's exact order:
navbar, hero, statistics, services, about, projects, gallery
(**exactly 4 images** on the homepage), reviews, final CTA, footer.

### New / changed files in Stage 2

| File | Purpose |
|---|---|
| `index.php` | Rewritten: all 10 homepage sections in order |
| `includes/home-data.php` | **New.** MySQL data layer + clearly-marked demo fallback |
| `includes/quote-modal.php` | **New.** Quote modal shell (was inline in Stage 1 `index.php`) |
| `includes/gallery-lightbox.php` | **New.** Shared lightbox modal |
| `service-details.php` | **New.** One service: image, description, benefits, related projects, quote button |
| `projects.php` | **New.** All projects list page |
| `gallery.php` | **New.** Full gallery with category filter + lightbox |
| `languages/ar.php`, `languages/en.php` | +25 keys each (88 total, identical sets) |
| `assets/css/style.css` | Stage 2 section styles, 3D marble blocks, lightbox, responsive |
| `assets/js/main.js` | Scroll reveal, stat counters, lightbox Prev/Next, hero parallax |
| `includes/navbar.php` | Home link now `index.php#home` |
| `includes/header.php` | Adds `js` class on `<html>` so reveal animations never hide content when JS is off |
| `database.sql` | Demo seed: 5 services, 4 projects, 4 gallery images (guarded `NOT EXISTS`, re-import safe) |

### Demo data — read this

- Services, projects and gallery images are seeded in `database.sql`
  as **DEMO** data and are labelled "Demo / تجريبي" on the site.
  Project locations (Riyadh / Jeddah / Dammam) are demo placeholders
  only — they are **not** real completed work of this business.
- If the database is unavailable or a table is empty, the site falls
  back to the same demo data from `includes/home-data.php`, so the
  homepage is never blank. Delete the demo rows in the admin panel
  (Stage 4) or phpMyAdmin once real content is added.
- Statistics read the `stats_*` settings and are **0 placeholders**
  until the owner supplies real figures.
- **Reviews:** the testimonials table is empty, so the homepage shows
  a tasteful empty state ("reviews will appear once added by the
  admin"). No fake customer names or reviews were invented.
- About text is editable placeholder text, clearly marked on the page.
- All photos are stock Unsplash URLs (each verified HTTP 200 at build
  time). The owner replaces them with real project photos.

## What to test in Stage 2

- [ ] Homepage sections appear in order: hero, stats, services,
      about, projects, gallery, reviews, final CTA, footer.
- [ ] Exactly **4** gallery images on the homepage; lightbox opens,
      Prev/Next work, caption shows.
- [ ] All 5 service cards show; "View Details" opens
      `service-details.php?id=1..5` with benefits + related projects.
- [ ] "View All Projects" opens `projects.php`; "View Full Gallery"
      opens `gallery.php` and its category filter works.
- [ ] Reviews section shows the empty state (no fake reviews).
- [ ] Language switch (Arabic RTL / English LTR) still works on every
      new page and preserves the page.
- [ ] Mobile menu, floating WhatsApp/phone buttons, quote modal shell.
- [ ] No horizontal scrolling at 360px / 390px / 430px.

## Stage 3 — quotation backend, detail pages, full list pages

### New / changed files in Stage 3

| File | Purpose |
|---|---|
| `quote-submit.php` | **New.** Quotation backend: server validation, CSRF, honeypot + 3s check, rate limit (5/IP/hour), PDO prepared INSERT into `quotations` (status `pending`). JSON reply for AJAX, redirect + flash errors/success for normal POST. |
| `includes/quote-modal.php` | Rewritten: full working form (name, phone, city, service dropdown from DB, project details), CSRF + honeypot + `form_started_at` hidden fields, accessible success/error areas, input preserved on error, auto-opens after a non-AJAX redirect. |
| `includes/functions.php` | `old()` now reads the session flash; new `quote_errors()`, `quote_success()`, `quote_clear_old()` helpers. |
| `includes/home-data.php` | New helpers: `db()`, `find_project()`, `project_categories()`, `get_projects_page()`, `get_gallery_page()`, `gallery_for_category()`, `gallery_category_label()`. |
| `includes/header.php` | Per-page `$pageTitle` / `$pageDescription` for SEO (defaults to site name/tagline). |
| `includes/navbar.php` | Links now point to real pages: `about.php`, `services.php`, `projects.php`, `gallery.php`. |
| `includes/footer.php` | Quick links point to real pages; service links point to `service-details.php?id=1..5`. |
| `service-details.php` | Full version: SEO title/meta, breadcrumb, description, benefits, related projects (linked to `project-details.php`), quote button pre-selects this service. |
| `project-details.php` | **New.** Photo, location, category, completion date, description, related gallery images, related projects, 404 state, SEO meta. |
| `projects.php` | Full version: category filter + pagination (9 per page), cards link to `project-details.php`, empty state. |
| `gallery.php` | Full version: category filter with translated labels, pagination (12 per page), empty state. Homepage still shows **exactly 4** images — unchanged. |
| `services.php` | **New.** All 5 services, cards linking to `service-details.php`. |
| `about.php` | **New.** Expanded About page (approach + values), placeholder text clearly marked, no invented history/certifications. |
| `languages/ar.php`, `languages/en.php` | +50 keys each (138 total, identical sets) — form, validation, detail-page and list-page strings. |
| `assets/css/style.css` | Stage 3 styles: breadcrumb, detail image, project meta, pagination, form validation, quote alerts. |
| `assets/js/main.js` | Stage 3: quote form AJAX (fetch + normal-POST fallback), service pre-select from `data-service-id` buttons. |

### Security notes (Stage 3)

- Client-side validation is UX only. `quote-submit.php` re-validates
  everything: name 3–100 chars, phone 9–15 digits (Saudi formats
  `05…`, `5…`, `9665…`), city 2–100, details 10–2000, service_id
  must exist in `services` or be empty.
- CSRF token verified with `hash_equals`; missing/invalid token is
  rejected. Honeypot field `website` must stay empty; forms filled in
  under 3 seconds are rejected as spam. Rate limit is 5 successful
  submissions per IP per hour (file in the system temp directory).
- Only prepared statements are used; no user input is ever put into
  an SQL string. Output is escaped with `htmlspecialchars()` via `e()`.
  `project_details` is stored as plain text, never executed as HTML.
- No file uploads in this stage.

## What to test in Stage 3

- [ ] Open the quote modal from the hero, a service page and a
      project page — the service dropdown pre-selects on service pages.
- [ ] Submit with an empty form: Arabic/English field errors appear
      and the typed input is kept.
- [ ] Submit with a bad phone (e.g. `123`): rejected with the phone error.
- [ ] Submit a valid request: success message appears; a row appears
      in phpMyAdmin `quotations` with status `pending`.
- [ ] Submit with JavaScript disabled: the form still works (redirect
      back, success message, modal re-opens).
- [ ] Send 6 requests quickly from the same IP: the 6th is rate-limited.
- [ ] `service-details.php?id=1..5` and `?id=999` (not-found state).
- [ ] `project-details.php?id=1..4` and `?id=999` (not-found state).
- [ ] `projects.php?category=Villa` filter and pagination; `gallery.php`
      filter + pagination; `services.php` and `about.php` load.
- [ ] Homepage gallery still shows exactly **4** images.
- [ ] Language switch still works on every new page and preserves it.

7. Create the admin account: visit
   `http://localhost/stone-marble/admin/setup.php`, choose a username
   and a strong password (at least 10 characters, with a lowercase
   letter, an uppercase letter and a number), then **delete
   `admin/setup.php`** from the folder immediately.
8. Log in at `http://localhost/stone-marble/admin/login.php` and open
   the dashboard at `admin/dashboard.php`.

There is no default admin username or password anywhere. If
`setup.php` is visited after an admin already exists, it refuses
to run.

## Stage 4 — admin panel (final stage)

### New files in Stage 4

| File | Purpose |
|---|---|
| `admin/index.php` | Redirects `/admin/` to the dashboard (login if needed) |
| `admin/login.php` | Admin login: `password_verify()`, CSRF, rate limit (5 failed attempts per IP+username per 15 min), generic error message |
| `admin/logout.php` | Destroys the session, regenerates the ID, redirects to login |
| `admin/setup.php` | **Secure first-admin setup only.** Runs only while the `admins` table is empty; otherwise it refuses. No default credentials anywhere. Delete this file right after creating the admin. |
| `admin/dashboard.php` | Overview cards (Services, Projects, Gallery Images, New Quotations, Unread Messages, Testimonials), quotations-by-status chart from real data, recent quotations and messages |
| `admin/services.php`, `admin/add-service.php`, `admin/edit-service.php` | Services CRUD: AR/EN titles + descriptions, publish/draft, sort order, image upload, delete with confirmation (image file removed too) |
| `admin/projects.php`, `admin/add-project.php`, `admin/edit-project.php`, `admin/includes/project-form.php` | Projects CRUD: location, category, completion date, AR/EN description, image upload |
| `admin/gallery.php`, `admin/add-gallery.php`, `admin/edit-gallery.php`, `admin/includes/gallery-form.php` | Gallery CRUD: captions AR/EN, category (facade / flooring / staircase / installation), sort order, image upload |
| `admin/quotations.php` | View inquiries with full project details, phone and city; status pending / contacted / completed; delete with confirmation; pagination |
| `admin/messages.php` | View messages, mark read/unread, delete. Empty state when the table is empty (no public contact form exists yet) |
| `admin/testimonials.php`, `admin/add-testimonial.php`, `admin/edit-testimonial.php`, `admin/includes/testimonial-form.php` | Testimonials CRUD: customer name, AR/EN review, rating 1–5, publish/draft. No fake testimonials are seeded. |
| `admin/settings.php` | Business names/taglines (AR/EN), WhatsApp/phone, location, social links, logo upload, statistics, SEO title/description — all stored in `settings` and read live by the public site |
| `admin/includes/auth.php` | Secure session start (HttpOnly, SameSite=Lax, strict mode), `require_login()` on every admin page, login rate limiting, flash messages, settings helpers |
| `admin/includes/upload.php` | Secure image upload: finfo MIME check (JPG/PNG/WebP only), max 2 MB, random filename, no executables, old file deleted on replace |
| `admin/includes/admin-header.php`, `admin/includes/admin-footer.php` | Admin layout: dark charcoal sidebar, gold highlights, sidebar badges for new quotations / unread messages, responsive drawer on mobile |
| `admin/includes/.htaccess` | Denies web access to `admin/includes/` |
| `admin/assets/css/admin.css`, `admin/assets/js/admin.js` | Admin theme, sidebar toggle, delete confirmations, image preview |
| `sitemap.xml`, `robots.txt` | **New.** Public pages sitemap; robots disallow `/admin/`, `/config/`, `/includes/`. Replace `http://localhost/stone-marble` with the real domain before going live. |
| `includes/functions.php` | **New in Stage 4:** `site_setting()`, `contact_phone()`, `contact_whatsapp()`, `contact_tel()` — the public site now reads WhatsApp/phone/logo/SEO from Settings instead of hard-coded values (brief defaults still apply when Settings are empty) |
| `includes/header.php` | SEO title/description now come from Settings when set |
| `includes/navbar.php` | Shows the uploaded logo when one is set in Settings |
| `includes/footer.php`, `includes/whatsapp.php` | WhatsApp/phone now come from Settings |

### Security notes (Stage 4)

- Every admin page calls `require_login()`; unauthenticated visitors
  are sent to `login.php`.
- Every state-changing form (add/edit/delete/status) carries a CSRF
  token verified with `hash_equals`. Deletes are POST-only with a
  JavaScript confirmation.
- All database writes use PDO prepared statements; all output is
  escaped with `htmlspecialchars()` via `e()`.
- Passwords are stored only as `password_hash()` values. Login uses
  `password_verify()` and regenerates the session ID. The login error
  message never says whether the username or the password was wrong.
- Uploads: real MIME type checked with `finfo`, JPG/PNG/WebP only,
  2 MB limit, random filenames, original filenames never used, old
  files deleted only when they are inside `uploads/`.
- Admin pages send `noindex, nofollow`; `/admin/` is disallowed in
  `robots.txt`.
- Errors are logged server-side and never shown to the visitor.

## What to test in Stage 4

- [ ] Visit `admin/setup.php` with an empty `admins` table: create an
      admin (weak password rejected, mismatched passwords rejected).
      Delete `setup.php`, then visit it again: it must refuse to run.
- [ ] Log in with a wrong password 6 times: the 6th attempt is
      rate-limited for 15 minutes. Log in correctly: dashboard opens.
- [ ] Open every admin page while logged out: each redirects to login.
- [ ] Dashboard cards match the numbers in phpMyAdmin; the chart shows
      real quotation counts (0 when there are none — no fake data).
- [ ] Add / edit / publish / delete a service, project and gallery
      image; check the change appears on the public site.
- [ ] Upload a `.php` file or a file over 2 MB as an image: rejected.
      Upload a JPG: saved under `uploads/<section>/` with a random name.
- [ ] Submit a quote on the public site, then change its status in
      Quotations (pending → contacted → completed) and delete one.
- [ ] Add a real testimonial, publish it, check it appears on the
      homepage; unpublish it, check it disappears.
- [ ] Change the WhatsApp number and a statistic in Settings: the
      floating WhatsApp button and the homepage statistic change.
- [ ] Upload a logo in Settings: it appears in the navbar.
- [ ] Sidebar collapses to a drawer on a 360px screen; tables scroll
      without horizontal page scrolling.
- [ ] `sitemap.xml` and `robots.txt` load at the site root.

## Final delivery — project complete

All four stages are built:

1. **Stage 1** — database, bilingual core, layout, luxury theme.
2. **Stage 2** — complete homepage (10 sections, exactly 4 gallery images).
3. **Stage 3** — quotation backend, service/project detail pages, full
   list pages, about/services pages.
4. **Stage 4** — admin panel (this stage).

Remaining for the owner (not invented by Muse): real project photos,
real statistics, real testimonials, real business location and social
links, and the real domain for `sitemap.xml` / `robots.txt`. Replace
the demo seed rows (marked DEMO) with real content in the admin panel,
then delete `admin/setup.php` if it is still present.

## NOT yet built

Nothing from the original brief remains unbuilt. The only open items
are the owner's own content (photos, figures, testimonials, domain)
listed above — Muse deliberately did not invent any of it.

## Notes

- The hero background in Stage 1 uses a stock photograph URL so the
  page renders before the owner supplies real photos.
- `header.php` uses relative `assets/...` paths. Pages inside
  subfolders (for example `/admin/`) will need adjusted asset paths
  when those pages are built.


## Local XAMPP test (folder `marble`) + custom 404

1. Put the site in `htdocs/marble` so it opens at `http://localhost/marble/`.
2. The shipped `.htaccess` already has `ErrorDocument 404 /marble/404.php`
   active, so wrong URLs like `http://localhost/marble/index.php89` show the
   custom black/gold 404 page with a real HTTP 404 status.
3. If your folder has another name, edit that one line in `.htaccess`
   (e.g. `/stone-marble/404.php`). On Hostinger domain root it must be
   `ErrorDocument 404 /404.php` — see `HOSTINGER-DEPLOY.md`.
4. Apache `mod_rewrite`/`.htaccess` overrides must be allowed in XAMPP
   (`AllowOverride All` for htdocs, which is the XAMPP default).
