# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A Laravel 10 (PHP 8.1+) app, with an Arabic UI, for building printable Quran memorization ("save", حفظ) and review ("review", مراجعة) plans. Staff log in and create plans grouped into folders. The app then prints a day-by-day table of Quran portions. It uses Blade with Tailwind and Alpine. There is no SPA and no API layer.

## Hosting and deploy constraints

Production is InfinityFree shared hosting: no SSH, no Node and no `artisan`. Deploys mean uploading changed files over SFTP.

- **No build step.** Layouts load Tailwind (Play CDN, pinned version, inline `tailwind.config`) and Alpine from CDNs in `resources/views/layouts/partials/head.blade.php`. Never reintroduce `@vite(...)` in a layout.
- **No migrations on the server.** Every schema change must also ship as plain SQL for phpMyAdmin in `database/sql/` (see `2026-11-28-surah-review-multi-juz-save.sql`). Write it as a required part plus an optional part that inserts the migration names into `migrations`. Test it against local MariaDB first.
- A deploy checklist template is at `docs/superpowers/deploy/2026-11-28-deploy-checklist.md`.

## Commands

PHP is not on PATH locally. Use XAMPP's PHP (`C:\xampp\php\php.exe`, or `/c/xampp/php/php.exe` in Git Bash). XAMPP's php.ini lacks `ext-zip`, so run Composer as `php -d extension=zip composer.phar install`.

```bash
php artisan migrate --seed      # seeding is REQUIRED: loads Quran parts + 30 juz rows
php artisan serve
php artisan test --no-ansi      # Pest, in-memory sqlite (phpunit.xml)
php artisan test --filter=SavePlanTest
./vendor/bin/pint
```

Ten Breeze auth tests fail by design: GET `/login` redirects to `/`, and the email verification, registration and password-reset routes are disabled. Any other failure is real.

Test helpers live in `tests/Pest.php`: `seedQuran()`, `signIn()`, `payload($folder, [...])` (save-plan request) and `reviewPayload($folder, [...])`.

## Architecture

- **Controller and service.**
  - `PlanController` handles folders, save plans and review plans (CRUD plus print).
  - Which `parts` a plan covers, and in what order, lives in `app/Services/PlanParts.php`: the Surah list, `savePlanParts`, `reviewPlanParts`, `incompleteSurahsForReverse` and `firstJuzInPlanOrder`.
  - Routes use short opaque paths (`/asp`, `/psp/{plan}`, …). Refer to them by route name. Every mutation is a POST, including deletes.
- **Auth.** `/` renders the login view, and `POST login` goes to a custom `LoginController`. Users are created manually.
- **Reference data (seeded, read-only):**
  - `parts`: about 1203 small portions. `juz`, `rank` = global Surah number 1–114, `start_name`/`end_name` = Arabic Surah name, `start`/`end` = ayah. `id` order is Quran order, and no row spans two Surahs. The data is inline in `database/seeders/PartSeeder.php`.
  - `juzs`: 30 empty rows, used as pivot targets.
  - There is no surahs table. Surah numbers refer to `parts.rank`.
- **Folders** (`folders.type`: 0 = save, 1 = review) can't change type or be deleted while they hold plans.
- **SavePlan.**
  - Juz's are stored in the `juz_save_plan` pivot (`juzs()`).
  - `save_plans.juz` is legacy. It's still written with the first Juz in plan order, so the column stays NOT NULL and old code stays compatible, but it is never read.
  - `direction` 1 = Al-Fatihah → An-Nas (order by `id`). 0 = An-Nas → Al-Fatihah (order by `rank desc, id`).
  - **Reverse rule:** when direction is 0, every Surah in the chosen Juz's must be complete. It's enforced on create and update only, so old plans stay grandfathered.
- **ReviewPlan.**
  - `type` 0 = by Juz (`juz_review_plan` pivot, query intentionally unchanged).
  - `type` 1 = by Surah (`review_plan_surah` rows via `surahRows()` / `surahNumbers()`, printed in Quran order).
  - Saving keeps only the active type's selection.
- **Print math:** one face (وجه) = 2 `parts` rows, and daily chunks = `ceil(parts / (faces * 2))`.
- **Text labels.** `juz_text`, `day_text` and `face_text` are user-entered strings printed in the sheet header.

## UI

- Shared components live in `resources/views/components/`: `flash`, `theme-toggle`, `card`, `field`, `page-header`, `chip-select` (Alpine multi-select with counter, select-all/clear and search), `plan-actions`, `empty-state` and `folder-card`.
- Utility classes `.card`, `.input`, `.label`, `.hint`, `.btn-primary`, `.btn-secondary`, `.btn-ghost`, `.btn-danger`, `.btn-sm`, `.badge` and `.table-base` are defined in the head partial.
- Forms are shared partials: `plans/save-form`, `plans/review-form` and `folders/form`. They prefill from `old()`, falling back to the model, so rejected submissions keep their input. Controllers must `->withInput()` on error redirects.
- Theme: the `dark` class on `<html>` and `localStorage.theme` default to dark, and are applied in `<head>` before paint.
- Layout is RTL throughout. `[dir=rtl] select.input` moves the select arrow to the left.

## Print views

- `print-save-plan` and `print-review-plan` are standalone pages, not built on the app layout. On load they:
  - become editable
  - convert digits to Arabic-Indic
  - call `window.print()`
- They hardcode per-user branding. `Auth::user()->id != 4` gets the Al-Falah logo and footer, and user 4 gets Sabili's. Keep both branches in sync.

## Conventions

- User-facing messages are in Arabic. Locale is `ar`.
- Migrations run in filename order. `1_*` runs first. `2_*` and `3_*` sort after every dated `20xx_*` migration.
