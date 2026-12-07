# My Career Dream

A career-guidance web app for Kenyan learners, parents, teachers and schools.
Built with PHP 8.2 + MySQL/MariaDB. Runs on XAMPP, shared hosting, or Docker.

## Quick start (XAMPP)

1. Copy the project into `C:\xampp\htdocs\mycareerdream\`
2. Start Apache and MySQL in XAMPP.
3. Create the database and import the schema:

   ```bash
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS mycareerdream CHARACTER SET utf8mb4"
   C:\xampp\mysql\bin\mysql.exe -u root mycareerdream < schema.sql
   C:\xampp\mysql\bin\mysql.exe -u root mycareerdream < career_guide.sql
   ```

4. Load the sample content and warm the career cache:

   ```bash
   php tools\seed_content.php
   php tools\refresh_cache.php
   ```

5. Open `http://localhost/mycareerdream/`

Full instructions for Hostinger, Render and a permanent public link are in
[`DEPLOY.md`](DEPLOY.md).

## Main features

- **199 career guides** — duties, subjects, skills, training, institutions, pay and demand.
- **415 subject combinations** across STEM, Social Sciences and Arts & Sports Science.
- **Career advisor** — performance-based recommendations with clickable guide links.
- **Career Quest** — a timed game with lives, streaks and a boss fight; quietly assesses the learner.
- **Career cards** — a downloadable digital card with a QR code.
- **School portal** — school-scoped dashboard, learner list, search, print and password settings.
- **Admin dashboard** - stats, traffic, charts, learner editing, school management, password resets,
  audit logs and CSV export.
- **Editable content** - add, edit, hide or delete testimonials and scholarships, and override the text
  or photo of any career guide, without touching code.
- **Privacy & consent** — a full privacy policy, terms of use and an enforceable consent step.
- **Mobile friendly** — works on phones via QR code.
- **Help page** — step-by-step guides for learners, teachers and admins.
- **SEO basics** — branded 404, `robots.txt`, dynamic `sitemap.xml`, favicon and social preview tags.
- **Safety** - CSRF protection, rate limiting, hardened uploads, scoped school access, hardened sessions and
  security headers. Sensitive learner answers and database backups are encrypted.
- **Performance** - cached career directory, query indexes, gzip compression and 30-day caching for
  CSS, fonts and photos.
- **Backups & tests** — a daily backup script and lint/smoke tests.

## Admin access (local only)

- Email: `admin@mycareerdream.test`
- Password: `AdminVerify123`

The no-login admin bypass works only on `localhost` / LAN. Over the internet the
login above is always required.

## School accounts

An administrator creates school logins in **Admin → Schools → Create school / teacher login**.
School users sign in at `/school/login.php` and only ever see their own learners.

## Security

- Sessions use hardened cookies (HTTP-only, same-site, secure over HTTPS), strict session ids and
  idle/absolute timeouts.
- The local admin bypass only accepts loopback requests and never trusts proxy headers.
- Logins are rate-limited per account and per IP; passwords are re-hashed when needed and must be at
  least 10 characters with a letter and a number.
- Sensitive learner answers are encrypted before they are stored (AES-256-GCM, key in `storage/` or
  `APP_KEY`), and database backups are encrypted before they are written (AES-256-GCM, key in `BACKUP_KEY`
  or the storage key).
- Security headers (Content-Security-Policy, HSTS, X-Frame-Options, Referrer-Policy, Permissions-Policy)
  are sent by `security.php`.
- `php tools/migrate_security.php` adds the login-attempt table on older installations.

### Production environment variables

| Variable | Default | Purpose |
|---|---|---|
| `APP_ENV` | `local` when the host is local | `production` hides PHP errors |
| `FORCE_HTTPS` | unset | set `1` to redirect HTTP to HTTPS |
| `LOCAL_ADMIN_BYPASS` | `loopback` | set `0` or `lan` for local work |
| `APP_KEY` | auto-created in `storage/app.key` | encryption key for learner answers |
| `BACKUP_KEY` | derived from the storage key | encryption key for backups |
| `DB_HOST` / `DB_NAME` / `DB_USER` / `DB_PASS` / `DB_PORT` | | database credentials |

## Performance

- The career list is cached in `cache/career-directory.json`. Rebuild it after changing the toolkit
  data or the `careers` table with `php tools/refresh_cache.php`, or from
  **Admin > Career editor > Rebuild the public career list cache**.
- The `cache/` folder must be writable by PHP. If it is not, the app falls back to the system temp folder.
- Existing databases should run `php tools/migrate_indexes.php` once to add the query indexes.
- Keep OPcache, `mod_deflate` and `mod_expires` enabled on the host. The `.htaccess` compresses text
  and tells browsers to cache CSS, JavaScript, fonts and photos for 30 days.

## Tests

```bash
php tests/lint.php
php tests/smoke.php
php tests/load.php http://localhost/mycareerdream/ 100 10
```

## Backups

```bash
php tools/backup.php
```

## Credits

See [`CREDITS.md`](CREDITS.md) for third-party components (QR library, Poppins font, photos).

## License

First-party application code is original to this project. Third-party components
retain their original licences (see `CREDITS.md`).
