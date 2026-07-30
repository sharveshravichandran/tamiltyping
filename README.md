# TamilTyping

Free Tamil typing, English↔Tamil translation, dictionary, and English
learning platform. Built on PHP 8.2 + CodeIgniter 3 + php-activerecord +
MySQL, Bootstrap 5 frontend.

## What's in this build (working, real code — not placeholders)

- **Tamil phonetic typing engine** — pure client-side JS
  (`assets/js/tamil-transliteration.js`) plus a server-side PHP mirror
  (`application/libraries/Tamil_transliterator.php`) for the REST API.
  Converts romanized Tamil ("vanakkam") to Tamil script live, with
  undo/redo, copy/paste, TXT download, character/word counts, fullscreen,
  and a clickable virtual keyboard.
- **Dictionary** — full-text + LIKE search, word detail pages, favorites,
  admin CRUD, seeded with two sample entries so you can see it work end to
  end.
- **Notes** — folders, CRUD, autosave-ready structure.
- **Blog** — SEO-friendly slugs, meta tags, admin CRUD.
- **Learn English** — grammar/idiom/phrasal-verb lesson categories, quiz
  engine with scoring, word-of-the-day.
- **Auth** — register/login with bcrypt password hashing, CSRF protection
  on every form, role-based access (user/editor/admin), session-based.
- **Admin panel** — dashboard stats, user management, dictionary CRUD,
  blog CRUD, site settings.
- **REST API v1** — `/api/v1/typing/convert`, `/api/v1/translate`,
  `/api/v1/dictionary/{word}` — all rate-limited.
- **SEO** — `sitemap.xml`, `robots.txt`, OpenGraph tags, canonical URLs,
  breadcrumb JSON-LD, SEO-friendly routes (no `?controller=` URLs).
- **Security** — prepared statements throughout (php-activerecord),
  CSRF protection, explicit output escaping (`tt_esc()`), bcrypt password
  hashing, per-endpoint rate limiting, security headers via `.htaccess`.
- **Dark mode**, responsive Bootstrap 5 layout, glassmorphism cards.
- Full normalized MySQL schema — all 15 tables from the spec
  (`database/schema.sql`), seeded with sample data.

## What needs a vendor decision before it's live (wired, not faked)

These features genuinely require a paid or self-hosted third-party
service — they can't be built from scratch as "AI" in a few hundred lines
without either lying to you about quality or reinventing machine
translation/OCR/speech recognition badly. Each one below has its
controller, routes, caching, and UI **fully wired** — you only need to
plug in credentials and fill in one function:

| Feature | File to finish | What you need |
|---|---|---|
| Real translation (not just Tamil typing) | `application/libraries/Translation_provider.php` | Google Cloud Translate API key, or a self-hosted LibreTranslate instance |
| Google Login | `application/libraries/Google_oauth.php` | Google Cloud OAuth Client ID/Secret (`composer require google/apiclient`) |
| PDF export of typed text | `application/libraries/Pdf_generator.php` | `composer require mpdf/mpdf` + a Tamil Unicode font |
| OCR (image → Tamil/English text) | not yet stubbed | Google Cloud Vision API or Tesseract with a Tamil trained model |
| Voice typing / speech-to-text | not yet stubbed | Web Speech API (browser-native, free) for a v1, or Google Speech-to-Text for accuracy |
| AI English Teacher, grammar correction | not yet stubbed | An LLM API (Anthropic/OpenAI) — needs your own API key and a small wrapper controller, same pattern as `Translation_provider.php` |
| PDF Translator (upload → translate → download) | not yet stubbed | Combines the PDF and Translation pieces above |

Tamil99, Typewriter, and Inscript typing schemes are stubbed in the UI
(`schemeSelect` dropdown) but only Phonetic ships working in v1 — those
are physical key-position layouts (different rule tables) and are a
clean next module to add to `tamil-transliteration.js`.

## Setup (local, Laragon/XAMPP-style)

1. This zip contains the **application/**, **assets/**, and
   **database/** folders only — you still need CodeIgniter 3's core
   `system/` folder and root `index.php`. Download CI3 from
   https://codeigniter.com/download and merge this `application/` folder
   into it (replace the default one).
2. Install php-activerecord into `application/third_party/php-activerecord/`
   (https://github.com/pixelpost/php-activerecord or via Composer:
   `composer require pixelpost/php-activerecord`), so
   `application/config/activerecord.php`'s require path resolves.
3. Import the schema: `mysql -u root -p < database/schema.sql`
4. Edit `application/config/database.php` with your local MySQL
   credentials (Laragon default is `root` / empty password).
5. Edit `application/config/config.php` → set `$config['base_url']` to
   your local URL (e.g. `http://tamiltyping.test/`).
6. Point your webserver document root at this project's root folder
   (where `.htaccess` and `index.php` live) so `mod_rewrite` gives you
   clean URLs like `/tamil-typing` instead of `/index.php/tamil-typing`.
7. Create your first admin: register normally, then in MySQL run
   `UPDATE users SET role='admin' WHERE email='you@example.com';`

## Deployment (production)

- Set `ENVIRONMENT` to `production` in `index.php` (disables `db_debug`,
  tightens error display).
- Set `$config['cookie_secure'] = TRUE` (already set) and serve over
  HTTPS only.
- Move `translation_api_key` and any future API keys out of the
  `settings` table and into environment variables if this repo will
  ever be public — the settings table is fine for a single-admin
  deployment but isn't a secrets manager.
- Set up a cron to call `DailyWord::for_today()` daily via a scheduled
  task, or a small CLI controller, instead of relying on first-visitor
  lazy generation.
- Add a real image-optimizing/CDN layer for `assets/img` before "millions
  of users" — this build doesn't include one.

## Structure

```
application/
  config/         routes, db, activerecord bootstrap, csrf/session config
  controllers/    Home, Typing, Translate, DictionaryController(dictionary_c),
                  Auth, Dashboard, Notes, Blog, Learn, Seo, Errors,
                  admin/{Dashboard,Users,Words,Blog,Settings}, api/*
  models/         php-activerecord models, one per table
  views/          matching view folders per controller + admin/ + templates/
  helpers/        security_helper (tt_esc/tt_clean_input/tt_slugify/rate limit),
                  seo_helper (meta tags, breadcrumbs), response_helper (tt_json)
  libraries/      Tamil_transliterator, Translation_provider, Pdf_generator,
                  Google_oauth
assets/
  css/style.css
  js/tamil-transliteration.js   <- the core typing engine
  js/main.js                    <- UI wiring, AJAX, dark mode
database/schema.sql
```

## Notes on naming

`Dictionary_c` (controller) vs `Dictionary` (model): PHP doesn't allow
two classes with the same name, so the dictionary *controller* is named
`Dictionary_c` to avoid colliding with the `Dictionary` ActiveRecord
model. Same pattern for `Dictionary_api` under `controllers/api/`.
