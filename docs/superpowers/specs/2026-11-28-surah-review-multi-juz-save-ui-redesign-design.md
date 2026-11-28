# Surah review plans, multi-Juz save plans, and UI redesign — Design

Date: 2026-11-28

## Intent

Al-Falah staff use this app to produce printable Quran memorization (save / حفظ) and review (مراجعة) schedules for students. Three changes:

1. **Review plans by Surah** — teachers can build a review plan from any set of the 114 Surahs, not only from whole Juz's.
2. **Save plans over multiple Juz's** — a save plan can span several Juz's, still honoring the save direction (Al-Fatihah → An-Nas, or An-Nas → Al-Fatihah).
3. **Modern UI with a dark/light toggle** — every on-screen page redesigned to be modern, user-friendly, and work on both mobile and desktop; the hard-coded dark theme becomes a user choice.

## Goals

- Review plan form gets a "plan by" dropdown: **Juz (default)** or **Surah**. Surah mode shows a multi-select of all 114 Surahs, Arabic names only.
- Save plan form lets the user pick one or more Juz's (replacing the single "رقم الجزء" number input).
- Short guidance text under each new choice.
- All existing plans keep working and print exactly as they do today.
- Dark/light toggle, remembered per browser, dark by default.
- Deployment stays "upload changed files over SFTP + run one SQL script in phpMyAdmin".

## Non-goals

- No redesign of the two print pages (`print-save-plan`, `print-review-plan`) — they are designed for paper. Only content changes noted below.
- No direction option for review plans.
- No change to the print schedule math (faces → parts, weeks/days).
- No new tests infrastructure requirement beyond what the plan chooses to add.

## Anti-goals

- Breaking or changing the printed output of any existing plan.
- Anything that requires a build step, `artisan migrate`, or a terminal on the server (InfinityFree: no SSH).
- English Surah names anywhere in the UI.

## Constraints

- **Hosting:** InfinityFree free hosting. No SSH, no Node, no artisan. Files are uploaded via SFTP; DB changes are applied by pasting SQL into phpMyAdmin.
- **Assets:** No `npm run build` on deploy. The server has an old `public/build` from an earlier upload; we must not depend on rebuilding it (see Approaches).
- **Data:** `parts` (1203 rows, seeded and verified by the owner) — `rank` is the global Surah number 1–114, `start_name`/`end_name` are the Arabic Surah names, and no row spans two Surahs. Insert order (`id`) is Quran order.
- **Existing queries:** do not touch the ordering of existing queries; the owner verified the data and the current behavior.
- Laravel 10, PHP 8.1+, MySQL, Blade + Alpine, Arabic RTL UI, locale `ar`.

## Approaches considered

### Asset delivery (for the UI redesign)

- **A. CDN only, no build step — CHOSEN.** Layouts load Tailwind (Play CDN) and Alpine from CDN, with Tailwind config (`darkMode: 'class'`, fonts, colors) inline in the layout. Remove `@vite(...)` from layouts so pages no longer depend on the stale `public/build`. Deploy = upload Blade/PHP files. Trade-off: in-browser style generation, brief flash on slow connections, ~100KB script — acceptable for an internal staff tool and already how half the site works.
- **B. Build locally, upload `public/build`.** Faster pages, proper Laravel setup, but needs Node locally and an extra deploy step that's easy to forget (forgetting = broken styles in production). Rejected for workflow risk.

### Order of a reverse-direction, multi-Juz save plan

- **A. By Surah, last to first; ayahs ascending within each Surah — CHOSEN.** E.g. Juz 28–30 reverse: An-Nas … An-Naba, then Al-Mursalat … Al-Mulk, then At-Tahrim … Al-Mujadila. Each Surah whole and in normal order; same behavior as single-Juz reverse today.
- **B. By Juz, last to first.** Rejected: splits a Surah into out-of-order chunks.

Combined with the completeness rule below, option A never produces a partial Surah in reverse plans.

### Existing reverse plans that would fail the new rule

- **A. Grandfather — CHOSEN.** They list and print exactly as today; the rule applies only on create and on edit (saving an edit requires fixing the selection or direction).
- **B. Enforce everywhere.** Rejected: would break sheets teachers already print.

### Data storage

Pivot tables mirroring the existing `juz_review_plan` (chosen) vs. JSON columns. Pivots chosen for consistency with existing code and simple SQL for phpMyAdmin.

## Decided design

### Database

- New column `review_plans.type` — tinyint, default `0`. `0` = by Juz (all existing plans), `1` = by Surah.
- New pivot `review_plan_surah` (`id`, `review_plan_id`, `surah` tinyint 1–114 = `parts.rank`, timestamps). There is no surahs table; Surah numbers refer to `parts.rank`.
- New pivot `juz_save_plan` (`id`, `save_plan_id`, `juz_id`, timestamps), mirroring `juz_review_plan`.
- Data migration: for every existing save plan, insert one `juz_save_plan` row with its current `save_plans.juz`.
- `save_plans.juz` column **stays** in the DB (NOT NULL, unchanged schema). New code keeps writing it with the **first selected Juz in plan order** (lowest Juz for forward, highest for reverse), but never reads it. It is no longer a form field. Rollback promise: all plans created before the change print exactly as before; multi-Juz plans created after it would print only that one Juz under old code. *(Claude's call.)*
- Deliverables:
  - Laravel migrations (for local dev), placed so they sort after the `2_*` plan-table migrations.
  - **A ready-to-run `.sql` script for phpMyAdmin**, plain SQL (no stored procedures or dynamic SQL), portable across MySQL 5.7+/MariaDB, in two clearly commented parts:
    1. Required: create the column and tables, copy existing save-plan Juz's into `juz_save_plan`.
    2. Optional, run only if the live DB has a `migrations` table: insert the new migration names. The owner checks for that table in phpMyAdmin and runs part 2 only if it exists. *(Claude's call: keeps the script plain and readable.)*
    Script must be safe to read and run once.

### Review plans by Surah

- Form: dropdown "طريقة المراجعة" with options "حسب الأجزاء" (default, value 0) and "حسب السور" (value 1). Hint under it: «اختر المراجعة حسب الأجزاء أو حسب السور». Switching shows either the Juz chip grid (30) or the Surah chip grid (114, Arabic names, searchable by name).
- Validation: `juzs` required when type = 0; `surahs` required when type = 1. On save, only the pivot for the active type is kept (the other is cleared).
- Print: type 0 unchanged (existing query untouched). Type 1 → parts where `rank` in selected Surahs, ordered by `id` (Quran order).
- Edit form preselects the plan's type and its selected Juz's/Surahs.
- Review plans list shows the selected Juz's or Surah names depending on type.

### Save plans over multiple Juz's

- Form: Juz chip grid (multi-select, at least one) replaces the "رقم الجزء" input. Hint: the order follows the chosen save direction. When direction = An-Nas → Al-Fatihah, an additional hint: «في اتجاه الحفظ من الناس إلى الفاتحة يجب أن تحتوي الأجزاء المختارة على سور كاملة».
- **Completeness rule (reverse direction only, on create and edit):** let J = selected Juz's, R = Surah ranks appearing in parts of J. If any part has rank in R but juz not in J, reject with exactly:
  «لا يمكن إنشاء خطة بالاتجاه من الناس إلى الفاتحة لأن الأجزاء المختارة لا تحتوي على سور كاملة»
  Examples: Juz 3 → rejected; Juz 1–3 → rejected; Juz 28, 29, 30 (any combination) → accepted. Forward direction: no check.
- Print ordering for the new multi-Juz query:
  - Forward: parts where `juz` in J, ordered by `id`.
  - Reverse: parts where `juz` in J, ordered by `rank` desc, then `id` asc.
  - The secondary `id` ordering applies only to the new queries (multi-Juz makes the DB's natural order less reliable); it reproduces the verified insert order. All save plans, old and new, use the new query. If production's tie order ever differed from `id` order, `id` order wins, because the owner verified the data in insert order. *(Claude's call.)*
- Existing plans: read Juz's from `juz_save_plan` (populated by the migration). Existing reverse plans failing the rule still print (grandfathered).
- Save plans list shows the list of Juz numbers instead of the single number.

### Print page content changes (not redesign)

- Print pages consume a flat `$parts` collection already; only the controller query changes.
- Review print header label "الأجزاء :" should read "السور :" for Surah-type plans. *(Claude's call — label only.)*

### UI redesign

- Scope: login (and other auth views in use), navigation, folder pages, save/review plan lists, all add/edit forms (plans and folders), profile. Not: print pages, `welcome`/`test` (unused).
- Theme: `darkMode: 'class'` on `<html>`; sun/moon toggle in the nav bar and on the login page; choice stored in `localStorage`, default dark; set the class in an inline `<head>` script before paint to avoid a flash of the wrong theme. Remove the global `input { background-color: #333 !important }` / `select` overrides.
- Look: Arabic web font (Tajawal or Cairo) via a font CDN; RTL throughout; responsive — plan lists as cards on mobile and tables on desktop; forms grouped into labeled sections with clear labels and helper text; Juz/Surah selection as tappable chips with a selected counter and "select all / clear"; Surah search; delete actions ask for confirmation; consistent success/error alert components; mobile hamburger nav with all links.
- Must work well on both phone and desktop widths.

## Left to the builder

- Exact visual design: palette, spacing, component styling, icons, chip layout.
- Choice between Tajawal and Cairo.
- How the 114 Surah names are sourced (query distinct `rank`/`start_name` from `parts`, or a static array matching the data).
- Whether to extract shared Blade components (alerts, chip grid, form fields).
- Whether the Juz/Surah toggle and hints are pure Alpine or server-rendered with Alpine show/hide.
- Exact migration file names (respecting sort order) and SQL script file location (suggest `database/sql/`).
- Test coverage for the new rule and queries (Pest feature tests are available locally).
