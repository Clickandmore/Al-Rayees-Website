# CLAUDE.md

## What this project is

Laravel 9 / PHP 8 **frontend-only** site for Al Rayees Group. It renders Blade pages from fixed content: no database, no API, no auth. It follows the folder conventions of the AlwajhaAloulaFrontend project.

The UI is bilingual: Arabic on the bare path, English under `/en`.

## Where things are

- `routes/web.php`: `/` (home) and `/companies/{slug}`; old prototype addresses (`charcoal.html`) redirect.
- `app/Http/Controllers/site/`: `HomeController`, `CompanyController`.
- `config/companies.php`: the companies, in display order, with each one's colours. The key is the URL slug.
- `resources/views/site/layouts/`: `app.blade.php`, `inc/__meta|__css|__js`, `parts/header|footer`.
- `resources/views/site/pages/home.blade.php` + `pages/partials/home/*`: one partial per homepage section.
- `resources/views/site/pages/company.blade.php`: shell for every company page; the body is `pages/companies/{slug}.blade.php`.
- `lang/ar|en/site.php` (page texts, grouped page → section → element) and `layout.php` (header and footer). Every text needs both languages.
- `public/site/assets/`: `css/` (site.css = design system, company.css, motion.css, ltr.css for English), `js/` (base.js, motion.js, company.js, GSAP in `vendor/`), `fonts/`, `img/`, `svg/`. Plain files loaded with `asset()`; Vite is not used.

## Language routing

`LocalePathPrefix` (global middleware) strips `/en` before routing; `SetLocale` applies the locale; `URL::formatPathUsing()` in `AppServiceProvider` puts the prefix back on generated links. Helpers in `app/Helpers/MainHelper.php`: `seoUrl()`, `localeSwitchUrl()`, `arrowPath()`.

## Design system rule

The CSS, fonts and scripts were copied unchanged from the approved prototype. Do not restyle; change `site.css` / `company.css` only for a requested design change, and mirror any hand-positioned rule in `ltr.css`.

## Adding a company

1. Add its slug and colours to `config/companies.php`.
2. Add `pages/companies/{slug}.blade.php` (copy the closest existing one).
3. Add its texts under the slug in `lang/ar/site.php` and `lang/en/site.php`.
4. Add it to `COMPANIES` in `public/site/assets/js/base.js`, and its card to `pages/partials/home/companies.blade.php`.

## Commands

```bash
php artisan serve            # or: php -S 127.0.0.1:8123 -t public vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
php artisan optimize:clear   # after config or .env edits
```
