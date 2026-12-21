# U-AIM Lab website (Laravel)

Rebuild of sanctusfactory.com, moving off Gnuboard5 / Youngcart.

- Laravel 13, PHP 8.3+
- MySQL / MariaDB
- Filament 5 admin panel at `/admin`
- Blade + Tailwind (Vite) for the public site

## Local setup (Windows + XAMPP)

XAMPP must run **PHP 8.3 or newer** (the old site needs PHP 7.4, so use a separate PHP 8.3 install or Laravel Herd for this project).

```bash
composer install
npm install && npm run build
copy .env.example .env
php artisan key:generate
```

1. In phpMyAdmin create an empty database `sanctusfactory_laravel` (utf8mb4).
2. Edit `.env`: `DB_*` points at the new database, `LEGACY_DB_*` at the old Gnuboard database (`sanctusfactory`), and `LEGACY_DATA_PATH` at the old site's `data` folder.
3. Create tables and import the old content:

```bash
php artisan migrate
php artisan legacy:import --copy-files
php artisan user:create --admin
php artisan serve
```

Site: http://127.0.0.1:8000, admin: http://127.0.0.1:8000/admin

`legacy:import` can be re-run at any time. It empties the content tables and copies everything again from the old database, so run it once more right before launch. User accounts are updated, never deleted.

## Database

The old database had 91 tables (most unused shop/Gnuboard extras). The new one has 19:

| New table | Replaces |
|---|---|
| `users` | `g5_member` (old passwords keep working and are upgraded to bcrypt on first login) |
| `publications`, `publication_tags` | 8 `g5_publications_*` tables and their text/color/background 1..5 columns |
| `publication_filters` | `journal_page_manage` (filter chips and their matching tags) |
| `research_areas`, `research_topics` | `g5_research_section`, `g5_research_section_item` |
| `research_articles` | `c_language_model`, `c_machine_learning`, `c_reinforcement_learning`, `c_speech_processing`, `computer_vision` |
| `pages` | `g5_content` |
| `content_blocks` | `g5_content_research_centers`, `g5_content_publications_menu`, `g5_content_biopage`, `g5_content_biopage_gallery`, `g5_content_icon_gallery` |
| `boards`, `posts`, `attachments` | `g5_board`, 7 `g5_write_*` tables, `g5_board_file` |
| `popups`, `banners` | `g5_new_win`, `g5_shop_banner` |
| `settings` | `g5_config`, `g5_logo`, `g5_professor`, `g5_professor_pdf`, `left_menu_manage`, `intranet_setting`, `g5_name`, `journal_page_manage` styles |
| `daily_visits` | `g5_visit_sum` |

Uploaded files stay in `public/data/...` so every old `/data/...` link inside page content keeps working.

## Running locally

Laravel 13 needs **PHP 8.3+**. XAMPP's bundled PHP 7.4 can't run it, so either use a PHP 8.3 build
(for example `php artisan serve` from a portable PHP 8.3) or point an Apache vhost at the `public/`
folder with PHP 8.3. Steps: `composer install`, copy `.env.example` to `.env`, `php artisan key:generate`,
`php artisan migrate`, `php artisan legacy:import --copy-files`, `php artisan user:create --admin`.

## Roadmap

- [x] Phase 0: project setup
- [x] Phase 1a: new schema and `legacy:import`
- [x] Phase 1b: admin panel (Filament resources) at `/admin`
- [x] Phase 1c: public pages with the current look
- [x] Phase 1d: member login (`/login`, email or old ID; old passwords still work) and 301 redirects from old `.php` URLs
- [ ] Phase 1e: lab member accounts, deploy to Gabia
- [ ] Phase 2: new features and redesign (in progress)
  - [x] Modern theme (Tailwind, `resources/views/modern`), previewed with `?theme=modern`
  - [x] People as structured records (`php artisan people:import`, admin > Content > People)

## Themes

The public site has two themes. `classic` is the old Gnuboard look (Phase 1) and `modern` is the Phase 2 redesign.
Add `?theme=modern` (or `?theme=classic`) to any URL to preview a theme for the rest of the visit. To switch the
default for everyone, edit the `theme` setting in the admin (Site > Settings) to `{"public": "modern"}`.

Modern views live in `resources/views/modern/...` and override the classic view with the same name; pages that
haven't been redesigned fall back to the classic view. CSS/JS are built with Vite (`npm install && npm run build`).
`public/build` is committed because Gabia web hosting can't run Node.

The modern home banner shows the banner photos large, with
"lock-on" corners on each new photo. The three Research Topics images on the home page are our own SVG drawings in
`public/img/topics/` (no licensing concerns); replace a file there to change one.

Research Topics photos (`public/img/topics/*.jpg`): diffusion.jpg by Jumping Jax and multimodal-llm.jpg by Growtika,
both from Unsplash (Unsplash License, free to use); physical-ai.jpg is the lab's own robot (from the SBS interview post).
