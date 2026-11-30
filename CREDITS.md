# Credits and Attributions — My Career Dream

This file records every third-party component used by the project so that the
origin of all code and assets is transparent.

## 1. First-party application code — original

All application code written specifically for this project (PHP pages, CSS,
JavaScript, game logic, advisor engine, data pipelines) was authored for
**My Career Dream** during development. No third-party application template or
 copied page code is used.

Files covered include (non-exhaustive):
`index.php`, `careers.php`, `career.php`, `career-toolkit.php`,
`combination.php`, `subject-combinations.php`, `create.php`, `profile.php`,
`card.php`, `quest.php`, `combo_advisor.php`, `combo_knowledge.php`,
`toolkit_guide.php`, `style.css`, `quest.css`, `chat.css`, `helper.php`,
`auth.php`, `db.php`, and the `admin/` and `school/` pages.

## 2. Bundled third-party library

### PHP QR Code encoder (`lib/phpqrcode/`)
- Project: PHP QR Code — <https://github.com/t0k4rt/phpqrcode>
- Authors: Dominik Dzienia, Kentaro Fukuchi, Phil Karn; TCPDF binding by Nicola Asuni
- License: **GNU Lesser General Public License (LGPL) v3 or later**
- Used for: generating QR codes on `mobile.php` / share links.
- The original copyright and license headers are retained in the bundled files.

## 3. Fonts

### Poppins (`assets/fonts/Poppins-Regular.ttf`, `Poppins-Bold.ttf`)
- Designer: Indian Type Foundry
- Source: Google Fonts — <https://fonts.google.com/specimen/Poppins>
- License: **SIL Open Font License 1.1 (OFL-1.1)**
- Used for: all website text and the career card image.

## 4. Images

- **Pexels** (<https://www.pexels.com/>) — free-to-use photographs used for
  learners/school scenes and hero imagery.
- **Wikimedia Commons** (<https://commons.wikimedia.org/>) — freely licensed
  photographs of Kenyan students, schools and career scenes, mostly under
  **Creative Commons Attribution-ShareAlike (CC BY-SA)**. Licence details for
  each individual file are available on its Commons description page.
- A short on-page credit is shown on `careers.php`; full details are here.

## 5. Source content (data, not code)

- `career_toolkit_data.php` — content transcribed from the national career
  guidance toolkit issued by the **Ministry of Education, Kenya**
  (<https://www.education.go.ke>). Rewritten in the project's own structure.
- `stem_combinations_data.php`, `social_sciences_combinations_data.php`,
  `subject_combinations_data.php` — subject combination listings attributed in
  the source files to **Mr. Kinyanjui**.
- Career guide text in the `careers` database table was written for this
  project, using public general knowledge about careers in Kenya.

## 6. Runtime dependencies (not bundled)

- PHP 8.2, Apache 2.4, MariaDB/MySQL — platform software, not project code.
- Cloudflare Tunnel — used only to publish the local demo over HTTPS.

---

**Summary:** the application logic is original to this project; the bundled
QR library, the Poppins font and the photographs are third-party components
used under their respective licences and documented above.
