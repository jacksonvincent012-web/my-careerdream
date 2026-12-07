# Deployment Guide

This project runs on any PHP 8.2+ host with MySQL/MariaDB. Pick one option below.

---

## Option A — XAMPP on your own computer (what you use now)

1. Copy the project to `C:\xampp\htdocs\mycareerdream\`
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Create the database and import the schema:

   ```bash
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS mycareerdream CHARACTER SET utf8mb4"
   C:\xampp\mysql\bin\mysql.exe -u root mycareerdream < schema.sql
   C:\xampp\mysql\bin\mysql.exe -u root mycareerdream < career_guide.sql
   ```

4. Load the sample testimonials and scholarships, and warm the career cache:

   ```bash
   php tools\seed_content.php
   php tools\refresh_cache.php
   ```

5. Open `http://localhost/mycareerdream/`

**Admin account:** `admin@mycareerdream.test` / `AdminVerify123`

> On localhost/LAN the admin area opens without a login (local-only bypass).
> Over the internet it always requires the login above.

---

## Option B — Hostinger (shared hosting, easiest for a real domain)

1. In hPanel, open **Files → File Manager** and upload the project as a ZIP to `public_html/`, then extract it.
   - If you want it at `yourdomain.com` directly, extract the files into `public_html/`
     (not into a `mycareerdream` subfolder).
2. Open **Databases → MySQL Databases**, create a database and a user, and note the
   host, database name, user and password.
3. Open **phpMyAdmin**, select the new database, and import:
   - `schema.sql`
   - `career_guide.sql`
4. Load the sample testimonials and scholarships by running
   `php tools/seed_content.php` over SSH if available. Without a terminal, add
   your own entries later in **Admin > Testimonials** and **Admin > Scholarships**.
5. Edit `config.php` (or create a `.env`-style setup) and set:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'u123456_mycareerdream');
   define('DB_USER', 'u123456_admin');
   define('DB_PASS', 'your-password');
   ```

   The file already reads environment variables first, so you can also set
   `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` in hPanel if you prefer.
6. Open `.htaccess` and change the 404 line to match your install path:

   ```apache
   ErrorDocument 404 /404.php
   ```

   (Use `/mycareerdream/404.php` only if you installed in a subfolder.)
7. Enable **SSL** in hPanel, then open your domain.
8. Create your real admin user from the terminal/SSH if available:

   ```bash
   php create_admin.php "Your Name" you@example.com "a-strong-password"
   ```

   Otherwise log in with the default admin and change it, or insert a hashed
   password into the `admin_users` table.

---

## Option C — Render (Docker)

The repo includes `Dockerfile` and `render.yaml`.

1. Push the repo to GitHub.
2. In Render: **New → Blueprint**, pick the repo. Render creates the web service
   and a MySQL database from `render.yaml`.
3. After the database is created, open its **PSQL/MySQL console** (or connect with
   a client) and import `schema.sql` and `career_guide.sql`.
4. Deploy. Render sets `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` automatically.
5. The Docker image uses `router.php`, so `robots.txt`, `sitemap.xml` and the 404
   page work without Apache.

---

## Option D — A permanent public link from your own PC

The free `trycloudflare.com` tunnel changes address every time it restarts.
For a link that never changes you need a domain on Cloudflare (free plan is fine).

1. Create a free account at <https://dash.cloudflare.com> and add your domain.
2. Install `cloudflared` (already installed on this PC).
3. In a terminal:

   ```bash
   cloudflared tunnel login
   cloudflared tunnel create mycareerdream
   ```

4. Point a hostname at the tunnel:

   ```bash
   cloudflared tunnel route dns mycareerdream careers.yourdomain.com
   ```

5. Create `%USERPROFILE%\.cloudflared\config.yml`:

   ```yaml
   tunnel: <TUNNEL-ID>
   credentials-file: C:\Users\HP\.cloudflared\<TUNNEL-ID>.json
   ingress:
     - hostname: careers.yourdomain.com
       service: http://localhost:80
     - service: http_status:404
   ```

6. Run it as a Windows service so it starts automatically:

   ```bash
   cloudflared service install
   ```

Now `https://careers.yourdomain.com/mycareerdream/` stays the same forever.

---

## Security checklist for production

- `security.php` sends hardened headers (Content-Security-Policy, HSTS, X-Frame-Options,
  Referrer-Policy, Permissions-Policy, COOP, X-Permitted-Cross-Domain-Policies).
- Sessions use HTTP-only, same-site, secure cookies, strict ids and idle/absolute timeouts
  (2 hours idle / 12 hours absolute).
- The admin bypass only works for loopback (or `LOCAL_ADMIN_BYPASS=lan` for a private LAN) and
  never trusts proxy headers. Set `LOCAL_ADMIN_BYPASS=0` on the real host.
- HTTPS should be enforced with `FORCE_HTTPS=1` and SSL installed.
- Logins are rate-limited per account and per IP, with password rehashing (Argon2id where available).
- New passwords must be at least 10 characters with a letter and a number.
- Sensitive learner answers are encrypted before storage (AES-256-GCM, key in `storage/` or `APP_KEY`).
- Backups are encrypted before writing (AES-256-GCM, key in `BACKUP_KEY` or the storage key).
  Decrypt a backup with `php tools/decrypt_backup.php backups/mycareerdream-...sql.enc [out.sql]`.
- Run `php tools/migrate_security.php` once on older installations (login-attempt table).

---

## Backups

A backup script is included:

```bash
php tools/backup.php
```

It writes `backups/mycareerdream-YYYY-MM-DD-HHMMSS.sql.enc` (encrypted with AES-256-GCM) and keeps the newest 14.

On this PC a Windows Task Scheduler job (**MyCareerDream Backup**) runs it daily at 02:00.
On a server, add the same command to cron:

```
0 2 * * * php /path/to/tools/backup.php
```

Restore a backup with:

```bash
mysql -u root mycareerdream < backups/mycareerdream-2026-12-04-033206.sql
```

---

## Performance and scale

- Run `php tools/migrate_indexes.php` once on an existing database. Fresh imports get the same
  indexes from `schema.sql`.
- Make `cache/` writable by PHP (`chmod 775 cache`) and pre-build the career list with
  `php tools/refresh_cache.php`.
- Enable **OPcache** in PHP (Hostinger enables it by default). Suggested settings:
  `opcache.enable=1`, `opcache.memory_consumption=128`, `opcache.max_accelerated_files=10000`,
  `opcache.validate_timestamps=1`, `opcache.revalidate_freq=2`.
- Keep `mod_deflate` and `mod_expires` enabled. The `.htaccess` compresses text responses and
  caches CSS, JavaScript, fonts and photos for 30 days.
- Measure before and after changes with `php tests/load.php <base-url> 100 10`.
- For a much larger rollout, move sessions and cache to Redis/APCu, serve images through a CDN
  and add a read replica for MySQL.

---

## Tests

```bash
php tests/lint.php     # syntax-check every PHP file
php tests/smoke.php    # load the main pages and check for errors
php tests/load.php http://localhost/mycareerdream/ 100 10   # simple load probe
```

`tests/smoke.php` accepts a base URL:

```bash
php tests/smoke.php https://careers.yourdomain.com/mycareerdream/
```

GitHub Actions runs the lint test on every push (`.github/workflows/php-lint.yml`).

---

## Going live checklist

- [ ] Change the default admin password (or create a new admin and delete the default)
- [ ] Set `DB_*` values for the real database
- [ ] Import `schema.sql` and `career_guide.sql`
- [ ] Run `php tools/seed_content.php` (or add content in the admin area)
- [ ] Make `cache/` writable and run `php tools/refresh_cache.php`
- [ ] Run `php tools/migrate_indexes.php` if the database already existed
- [ ] Confirm `https://` works and redirects from `http://`
- [ ] Open `privacy.php` and update the contact details if they differ
- [ ] Test: create a profile, open the career card, log in as a school
- [ ] Run `php tests/smoke.php <your-url>`
- [ ] Schedule `tools/backup.php`
