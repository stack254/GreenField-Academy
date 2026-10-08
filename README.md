# GreenField Academy

A standalone Kenyan school website template built with Laravel 13, PHP 8.3+, Blade, Tailwind CSS 4 and Vite 8. PP1, PP2 and Grades 1–12 are enabled initially. Each school can configure its own offered grades and day/boarding arrangement. This project is separate from `surface-college-of-it`; it contains no college records or credentials.

## Included

- Responsive public pages: Home, Our School, Learning, four academic stages, School Life, Admissions & Fees, Contact, News and Privacy.
- Guardian admission enquiries with grade, year, term, consent timestamp and a private reference. No child documents are collected.
- Staff sign-in, enquiry filters, follow-up notes/status and confirmed permanent deletion.
- Draft, scheduled and published announcements; public pages never expose drafts.
- Editable identity, school copy, contact information, fee/admission notes, offered grades and day/boarding provision.
- CSRF protection, server validation, rate limits, active-admin authorisation, escaped content, production security headers and private staff response caching rules.
- Administrator provisioning/password recovery through a server command, production configuration checks and scheduled closed-enquiry retention.

This first release is a website and admissions-enquiry template. It does not include student enrolment records, fee collection, M-Pesa, parent accounts, attendance, academic assessment/reporting, automatic enquiry emails or SMS. Staff review new enquiries in the dashboard. It is not yet deployed or certified for a particular school's operational/legal requirements.

## Local development

Requirements: PHP 8.3+ with standard Laravel extensions and PDO SQLite (or your chosen database driver), Composer 2 and Node.js 22.12+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci --ignore-scripts
npm run build
php artisan school:admin admin@your-school.example
php artisan serve --host=127.0.0.1 --port=8002
```

Open `http://127.0.0.1:8002`; staff sign-in is `/admin/login`. Run `npm run dev` separately when editing frontend assets. `APP_URL` must match the origin used to access the app because host validation is enabled. All school dates and publication times use `Africa/Nairobi`.

No default administrator is seeded. `school:admin` prompts for a password of at least 14 characters and confirmation. For local automated setup, `--generate --no-interaction` writes a unique password to `storage/app/private/admin-access-<uuid>.txt` with mode 0600 and prints only the file path. Move it into a password manager, then delete the file. This directory is ignored by Git and must never be web-served.

To reset an existing administrator's password:

```bash
php artisan school:admin admin@your-school.example --reset-password
```

Password reset clears the user's database sessions. The staff routes also verify session password hashes. There is no public registration or browser-based password reset. Admin accounts all have full access to school settings and enquiries; use only trusted authorised staff.

## Configure a school

1. Sign in and open **School settings**. Replace the name, motto, welcome, about, school life and admissions copy with approved information.
2. Set actual email, phone, address and a privacy contact. No real location or contact information is invented in this template.
3. Select the offered grades and confirm day/boarding provision. Disabled stages disappear from navigation cards, cannot be opened, and cannot accept enquiries.
4. Confirm the available senior school pathways and subject combinations before describing them as offered. The default text explains the national framework without claiming that every pathway is available.
5. Replace or approve the illustrative artwork and update `public/favicon.svg` and the brand initial in the layout components for a differently named school.
6. Review the admissions/privacy notice, retention period, handling of requests and backup retention with the school operator.

`config/school.php` holds the default content and curriculum stage descriptions. Values saved in School settings override the defaults. Content is plain text and escaped; HTML is deliberately not supported. See [KICD's official curriculum resources](https://kicd.ac.ke/cbc-materials/) when reviewing curriculum copy.

`SCHOOL_DEMO=true` shows the template preview banner and marks pages `noindex`. Demo mode permits sample enquiries locally, but rejects submissions when `APP_ENV=production`. Set `SCHOOL_ENQUIRIES_ENABLED=false` to close online enquiries independently of demo mode.

## Production deployment

Use a PHP-capable host with HTTPS, PHP-FPM and Nginx/Apache. Point its document root **only** at this project's `public/` directory. Never expose `.env`, `storage/`, database files or the repository root. Configure the web server to forward only valid PHP entry-point requests to PHP-FPM and deny hidden files. Set a request-body limit appropriate to the text-only forms (for example 1 MB).

Create a dedicated database/user and a new `APP_KEY` for each school installation. Do not reuse a template/demo database or copy another site's `.env`. SQLite can be used on a single server; MySQL/PostgreSQL support comes from Laravel but this release's automated tests use SQLite. Test your selected database before launch.

Production environment values include:

```dotenv
APP_NAME="GreenField Academy"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-school.example
SCHOOL_DEMO=false
SCHOOL_ENQUIRIES_ENABLED=true
SCHOOL_RETENTION_DAYS=365
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
LOG_LEVEL=warning
```

Set real database credentials through protected environment configuration. Keep the app key safe, preserve it on redeploys and store it with encrypted backups. If behind a reverse proxy, configure trusted proxies narrowly in `bootstrap/app.php` so Laravel correctly recognises HTTPS. Do not disable host checks. Production CSP permits local assets only; review it before adding third-party widgets or analytics.

For a fresh deployment, install/build dependencies in a release directory and configure the environment before running:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci --ignore-scripts
npm run build
php artisan migrate --force
php artisan school:admin admin@your-school.example
php artisan optimize
php artisan school:check-production
```

For updates, back up the database and app key, prepare a separate release, run the relevant checks and migrations, switch the web root/release symlink, and reload PHP-FPM. Do not regenerate the key or recreate the administrator. Roll back code only when compatible with the migrated schema; restore a verified backup when a database rollback is required. Avoid `migrate:fresh` and `db:wipe` on live data.

Grant the PHP worker write access only where required (`storage/`, `bootstrap/cache/`, and the SQLite database directory if used). Do not use world-writable permissions. Remove `public/hot` on the server if accidentally copied from development. Never run the development server or Vite dev server as the production service.

Configure the Laravel scheduler once per minute using the correct project path and PHP worker account:

```cron
* * * * * cd /path/to/greenfield-academy && php artisan schedule:run >> /path/to/protected-scheduler.log 2>&1
```

The scheduled job runs at 02:00 Africa/Nairobi and deletes only **closed** enquiries whose last update is older than `SCHOOL_RETENTION_DAYS` (365 by default, allowed range 30–3650). Preview the count with `php artisan school:purge-enquiries`; add `--force` to delete. Open enquiries require staff follow-up; closing/reopening/editing resets the relevant update timestamp. Backup copies follow the operator's separate backup retention policy.

`school:check-production` exits non-zero for unsafe/missing launch configuration. It checks environment flags, secure cookies, HTTPS URL, contacts, confirmed school provision, administrator existence and built assets. It does not prove TLS operation, operational compliance, scheduler execution or backup health. Before real submissions, verify those on the host, exercise a sample enquiry and staff sign-in, confirm `/up`, configure availability monitoring, and perform a restore drill. For SQLite use its online backup facility (or quiesce writes); do not copy a live database file blindly. Encrypt and restrict off-host backups, including the app key; never place backups inside `public/`.

## Verification

```bash
php artisan test --compact
vendor/bin/pint --format agent
npm run build
composer audit
npm audit
php artisan school:check-production
```

Tests use an isolated in-memory SQLite database. The last command intentionally fails with preview defaults. The frontend lockfile overrides `shell-quote` to a patched `^1.11.0` release because the starter's `concurrently` dependency pins a vulnerable version; review the override when upstream updates.

## Illustration

`public/images/learning-together.png` is original generated artwork made with the built-in image-generation tool, not a photograph of a real GreenField campus. Prompt: “Kenyan school children of different ages learning together outdoors under a broad leafy tree, with a teacher guiding a shared open book and simple hands-on science exploration. Welcoming contemporary African school setting, warm natural landscape and subtle school architecture. Sophisticated editorial gouache illustration, painterly brushwork and paper texture. Landscape 3:2, central faces and learning activities for responsive cropping. Forest green, golden yellow, sky blue and warm natural accents. No text, lettering, logos or watermarks. Fictional school template, not an actual campus.”
