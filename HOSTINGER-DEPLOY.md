# Hostinger Deployment Guide — Luxury Stone & Marble

This package is **hosting-ready** but it is **not deployed yet**. Deployment
needs the client's own Hostinger account, domain, and database credentials —
never share passwords in chat, and no credentials are included in this package.

> Note: an earlier price comparison recommended a cheaper host, but the client
> has asked for **Hostinger**, so these steps are for Hostinger (hPanel).

## 1. Domain + hosting
1. Buy/attach the domain in Hostinger and make sure the hosting plan is active.
2. In hPanel → Websites, confirm the domain points to this hosting account.
3. Set PHP version to **8.1 or 8.2/8.3** (hPanel → Advanced → PHP Configuration).

## 2. Create the MySQL database
1. hPanel → Databases → MySQL Databases.
2. Create a database (e.g. `stone_marble_db` — Hostinger prefixes it) and a
   database user with a strong password. Save these three values privately:
   database name, username, password. Host is normally `localhost`.
3. Open phpMyAdmin for that database → Import → choose `database.sql` → Go.
   - Fresh install: `database.sql` alone is enough (hero + about settings included).
   - Existing older database only: also run, once each, in phpMyAdmin SQL tab:
     `database/migrations/001_testimonials_image_location.sql`,
     `database/migrations/002_hero_settings.sql`,
     `database/migrations/003_about_settings.sql` (INSERT IGNORE — safe, no overwrite).

## 3. Upload the website files
1. hPanel → Files → File Manager → open `public_html`.
2. Upload `stone-marble-client-update-v2.zip`, then Extract it **inside**
   `public_html` so `index.php` sits directly in `public_html`
   (not in a nested folder). Delete the zip from the server afterwards.
3. Make sure the `uploads/` folder exists and is writable by PHP
   (755 is normally enough on Hostinger; use 775 only if uploads fail).

## 4. Connect the database
Edit `config/database.php` on the server (File Manager → Edit) and set the
fallback values to your Hostinger database name / user / password, **or** set
environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` if your plan
supports them. Do not commit real credentials to GitHub.

## 5. Create the admin account (secure)
1. Visit `https://YOUR-DOMAIN/admin/setup.php` once.
2. Create the admin username + a strong password (use the generator, save it
   in a password manager). There is **no default admin password**.
3. **Immediately delete `admin/setup.php`** from the server (File Manager).
4. Sign in at `https://YOUR-DOMAIN/admin/` — the public site intentionally
   has no "Admin Login" link; the admin uses this direct secure address.
   In the panel: Dashboard, Hero Section, About Page, Services, Projects,
   Gallery, Testimonials, Quotations, Messages, Settings, Logout.

## 6. SSL + final settings
1. hPanel → Security → SSL: install the free Let's Encrypt certificate and
   enable **Force HTTPS**.
2. In `sitemap.xml` and `robots.txt`, replace `http://localhost/stone-marble`
   with `https://YOUR-DOMAIN`.
3. **404 page (important):** the shipped `.htaccess` has
   `ErrorDocument 404 /marble/404.php` ACTIVE because local XAMPP testing
   uses `http://localhost/marble/`. On Hostinger (domain root /
   `public_html`) you MUST change that line to `ErrorDocument 404 /404.php`
   (comment out the `/marble/` line). For any other subfolder use
   `ErrorDocument 404 /YOUR-FOLDER/404.php`. ErrorDocument paths always
   start from the server root, not from the site folder.
4. Replace the local placeholder images (assets/img/placeholder-*.svg) and
   demo services/projects/gallery with real photos/content in the admin panel.
   Do not publish demo projects/testimonials as real work.

## 7. Test checklist (live)
- Home page loads in Arabic (RTL) and English (LTR); Services/Projects/Gallery
  cards show image, description and View Detail buttons.
- Quote form: empty submit shows inline errors; valid submit saves a quotation.
- Wrong URL (e.g. `/no-such-page`) shows the custom 404 page with HTTP 404.
- `service-details.php?id=9999` and `project-details.php?id=9999` show 404.
- Admin login works, hero/about edits appear on the site, image upload works.
- `admin/setup.php` is deleted; `database.sql` is not downloadable in a browser.
