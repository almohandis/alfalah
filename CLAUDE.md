# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A Laravel 10 (PHP 8.1+) app, with an Arabic UI, for building printable Quran memorization ("save", حفظ) and review ("review", مراجعة) plans. Staff log in and create plans grouped into folders. The app then prints a day-by-day table of Quran portions. Blade, Tailwind and Alpine are scaffolded from Breeze. There is no SPA and no API layer.

## Commands

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate   # MySQL, DB name `alfalah`
php artisan migrate --seed      # seeding is REQUIRED: loads Quran parts + 30 juz rows
php artisan serve               # backend
npm run dev                     # Vite dev server (npm run build for production assets)

php artisan test                # Pest test suite
php artisan test --filter=ProfileTest   # single test file/name
./vendor/bin/pest tests/Feature/ProfileTest.php
./vendor/bin/pint               # code style (Laravel Pint)
```

The tests are the stock Breeze auth/profile tests. Nothing tests the plan logic.

## Architecture

- **Single controller.** `app/Http/Controllers/PlanController.php` handles all of the domain logic: folders, save plans and review plans (CRUD plus print). Routes in `routes/web.php` use short opaque paths (`/asp`, `/csp`, `/psp/{plan}`, `/erp/{plan}`, …). Always refer to them by route name, not by path. Every mutation is a POST, including deletes and updates.
- **Auth.** `/` renders the login view and `POST login` goes to a custom `LoginController`. Public registration and email verification are disabled or commented out in `routes/auth.php`. Users are created manually.
- **Reference data (seeded, read-only):**
  - `parts`: about 1203 rows that split the whole Quran into small portions (`juz`, `rank` = global surah number 1–114, `start_name`/`start` and `end_name`/`end` = surah name and ayah). The data lives inline in `database/seeders/PartSeeder.php`. Commits that fix portion boundaries edit that file.
  - `juzs`: 30 empty rows, used only as pivot targets.
- **Folders** (`folders.type`): `0` = save-plan folder, `1` = review-plan folder. A folder cannot change type while it has plans, and it cannot be deleted while non-empty. The controller enforces both rules.
- **SavePlan** covers one `juz`. `direction` (falsy = order parts by `rank desc`, i.e. reverse surah order), `save_faces`, `confirm_faces` (must be ≥ save_faces), `days` per week, `is_same` (repeat each portion for `days` days).
- **ReviewPlan** covers many juz through the `juz_review_plan` pivot (`juzs()` belongsToMany). On update, the pivot is detached and re-attached.
- **Print math** (`printSavePlan` / `printReviewPlan`): one "face" (وجه) is 2 `parts` rows, so the number of daily chunks is `ceil(parts / (faces * 2))`. The weeks and days are derived from `days` and `is_same`. The Blade print views group the parts into rows themselves.
- **Text labels.** `juz_text`, `day_text` and `face_text` are user-entered strings shown as headers on the printed sheet.

## Print views

`resources/views/print-save-plan.blade.php` and `print-review-plan.blade.php` are standalone HTML pages. They do not use the app layout. They load Tailwind from the CDN, force RTL, and on load set `document.body.contentEditable = true`, convert digits to Arabic-Indic numerals, and call `window.print()`. "PDF download" means the browser's print-to-PDF. `barryvdh/laravel-dompdf` is installed but these views don't use it.

The views hardcode per-user branding: `Auth::user()->id != 4` shows the Al-Falah logo (`public/logo.jpg`) and footer message, and user 4 gets the Sabili logo (`public/sabili.jpg`) and copyright footer. Keep both branches in sync when you edit headers or footers.

## Conventions

- Flash messages and validation errors shown to users are in Arabic (`withSuccess(...)` / `withErrors(...)`). App locale is `ar` and Arabic validation strings are in `lang/ar/validation.php`.
- Migrations run in filename order, and some use custom `1_` and `2_` prefixes. `1_*` (folders, users) runs first. `2_*` (save and review plans) sorts after every dated `20xx_*` migration, so it runs last. Name new migrations with that sort order in mind.
