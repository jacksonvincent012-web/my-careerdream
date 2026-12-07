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

4. Load the sample testimonials and scholarships:

   ```bash
   php tools\seed_content.php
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
- **Editable content** - add, edit, hide or delete testimonials and scholarships without touching code.
- **Privacy & consent** — a full privacy policy, terms of use and an enforceable consent step.
- **Mobile friendly** — works on phones via QR code.
- **Help page** — step-by-step guides for learners, teachers and admins.
- **SEO basics** — branded 404, `robots.txt`, dynamic `sitemap.xml`, favicon and social preview tags.
- **Safety** — CSRF protection, rate limiting, hardened uploads, scoped school access and security headers.
- **Backups & tests** — a daily backup script and lint/smoke tests.

## Admin access (local only)

- Email: `admin@mycareerdream.test`
- Password: `AdminVerify123`

The no-login admin bypass works only on `localhost` / LAN. Over the internet the
login above is always required.

## School accounts

An administrator creates school logins in **Admin → Schools → Create school / teacher login**.
School users sign in at `/school/login.php` and only ever see their own learners.

## Tests

```bash
php tests/lint.php
php tests/smoke.php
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
