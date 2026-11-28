# Surah Review Plans, Multi-Juz Save Plans & UI Redesign — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Let review plans be built from Surahs, let save plans span multiple Juz's (with a whole-Surah rule in reverse direction), and redesign every on-screen page with a dark/light toggle — deployable by SFTP + one phpMyAdmin SQL script.

**Architecture:** Part-selection logic (Surah list, ordered parts for a plan, reverse-completeness check) moves into one service, `App\Services\PlanParts`, used by `PlanController`. Two new pivot tables plus `review_plans.type` hold the selections. UI moves to CDN-only Tailwind + Alpine (no `@vite`), with shared Blade components for theme toggle, flash alerts and chip selection.

**Tech Stack:** Laravel 10, PHP 8.2 (local XAMPP at `C:\xampp\php\php.exe`), MySQL (prod) / SQLite in-memory (tests), Pest 2, Blade, Tailwind Play CDN, Alpine.js CDN.

**Spec:** `docs/superpowers/specs/2026-11-28-surah-review-multi-juz-save-ui-redesign-design.md`

## Global Constraints

- No build step on deploy: layouts must not use `@vite(...)`; Tailwind and Alpine load from CDN with inline Tailwind config `darkMode: 'class'`.
- No `artisan` on the server: every schema change must also exist in `database/sql/2026-11-28-surah-review-multi-juz-save.sql` (plain SQL, no procedures/dynamic SQL, MySQL 5.7+/MariaDB).
- Surah names are Arabic only, taken from `parts.start_name`; Surah number = `parts.rank` (1–114).
- Exact reverse-rule error: «لا يمكن إنشاء خطة بالاتجاه من الناس إلى الفاتحة لأن الأجزاء المختارة لا تحتوي على سور كاملة»
- Review type values: `0` = by Juz (default, all existing plans), `1` = by Surah.
- Hints (exact copy): under review type dropdown «اختر المراجعة حسب الأجزاء أو حسب السور»; under save Juz selection when reverse «في اتجاه الحفظ من الناس إلى الفاتحة يجب أن تحتوي الأجزاء المختارة على سور كاملة».
- Do not modify the existing Juz-mode review query (`Part::whereIn('juz', $juzs)->get()`) or the PartSeeder data.
- `save_plans.juz` stays NOT NULL; new code writes the first Juz in plan order (min for forward, max for reverse) and never reads it.
- Existing reverse plans failing the rule must still list, print and open in edit; the rule runs only on create/update.
- Print pages (`print-save-plan`, `print-review-plan`) are not redesigned; only the review header label changes for Surah plans.
- Theme default is dark; choice stored in `localStorage` key `theme` (`'dark'|'light'`); class applied in `<head>` before paint.
- Every page must work at phone width (≥360px) and desktop.
- Local PHP is not on PATH: use `C:\xampp\php\php.exe` (abbreviated `php` below; in Bash use `/c/xampp/php/php.exe`).

## Review Focus

1. A rejected save/review form (reverse rule, missing selection) must come back with the user's input and chip selections intact (`old()`), not a blank form.
2. Editing a review plan from Juz to Surah (or back) must leave only the active type's selection; printing must not mix old Juz rows in.
3. Juz selections posted out of order (`[30, 28]`) must print each part once, in plan order; tampered duplicates (`[30, 28, 28]`) are rejected by validation rather than stored.
4. A grandfathered reverse plan (e.g. single Juz 3, reverse) must still list, print, and open its edit page without error.
5. Plans whose part count does not divide evenly by faces (multi-Juz, or a one-part Surah such as Al-Kawthar with 2 faces) must print without index errors.

---

## File Structure

| File | Responsibility |
|---|---|
| `database/migrations/3_add_type_to_review_plans_table.php` | `review_plans.type` tinyint default 0 |
| `database/migrations/3_create_review_plan_surah_table.php` | pivot review plan ↔ Surah number |
| `database/migrations/3_create_juz_save_plan_table.php` | pivot save plan ↔ Juz, plus copy of existing `save_plans.juz` |
| `database/sql/2026-11-28-surah-review-multi-juz-save.sql` | production SQL (part 1 required, part 2 optional) |
| `app/Models/ReviewPlanSurah.php` | row of `review_plan_surah` |
| `app/Models/SavePlan.php`, `ReviewPlan.php` | new relations/fillable |
| `app/Services/PlanParts.php` | Surah list, ordered parts per plan, reverse-completeness check |
| `app/Http/Controllers/PlanController.php` | uses service; new validation and pivot syncing |
| `database/factories/{Folder,SavePlan,ReviewPlan}Factory.php` | test factories |
| `resources/views/layouts/{app,guest}.blade.php`, `layouts/navigation.blade.php` | CDN shell, theme init, responsive nav |
| `resources/views/components/{theme-toggle,flash,chip-select,card,field,page-header}.blade.php` | shared UI pieces |
| `resources/views/plans/save-form.blade.php`, `plans/review-form.blade.php` | form partials shared by add/edit |
| `tests/Feature/{PlanPartsTest,SavePlanTest,ReviewPlanTest,UiShellTest}.php` | tests |

---

### Task 1: Local test environment

**Files:**
- Modify: `phpunit.xml` (uncomment `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`)
- Modify: `tests/Pest.php` (add helpers)

**Interfaces:**
- Produces: global test helpers `seedQuran(): void` (runs `PartSeeder` + `JuzSeeder`) and `signIn(): \App\Models\User` (creates a verified user and `actingAs` it). Tasks 5 and 6 add `payload(Folder $folder, array $overrides = []): array` and `reviewPayload(Folder $folder, array $overrides = []): array` here. Each returns a full valid request for the save or review form with `folder_id` set, merged with `$overrides`. Defaults for save: direction 1, juzs [30], save_faces 1, days 5. Defaults for review: type 0, juzs [30], review_faces 1, days 5.

- [ ] **Step 1:** Get Composer: download `https://getcomposer.org/download/latest-stable/composer.phar` into the scratchpad directory. Run `php composer.phar install` in `D:\alfalah`. If it fails for lack of the `zip` extension, stop and ask the user to enable `extension=zip` in `C:\xampp\php\php.ini`. Don't edit files outside the repo yourself.
- [ ] **Step 2:** `copy .env.example .env` if `.env` is missing, then run `php artisan key:generate`.
- [ ] **Step 3:** Edit `phpunit.xml` to use sqlite `:memory:`. Add `seedQuran()` and `signIn()` to `tests/Pest.php`.
- [ ] **Step 4:** Run `php artisan test`. Expected: the existing Breeze tests pass, or the only failures are those caused by the disabled registration and verification routes. Record which tests fail before any changes, so later tasks don't count them as regressions.
- [ ] **Step 5:** Commit `phpunit.xml` and `tests/Pest.php` with the message `test: run suite on in-memory sqlite, add seed/sign-in helpers`. Never commit `.env`.

---

### Task 2: Schema, models, factories, production SQL

**Files:**
- Create: the three `3_*` migrations, `app/Models/ReviewPlanSurah.php`, `database/sql/2026-11-28-surah-review-multi-juz-save.sql`
- Modify: `app/Models/SavePlan.php`, `app/Models/ReviewPlan.php`, `database/factories/FolderFactory.php`, `SavePlanFactory.php`, `ReviewPlanFactory.php`
- Test: `tests/Feature/SchemaTest.php`

**Interfaces:**
- Produces:
  - `SavePlan::juzs(): BelongsToMany` (Juz, table `juz_save_plan`)
  - `ReviewPlan::surahRows(): HasMany` (ReviewPlanSurah)
  - `ReviewPlan::surahNumbers(): array<int>` (sorted ascending)
  - `ReviewPlan` fillable gains `type`
  - `ReviewPlanSurah` with fillable `review_plan_id`, `surah`
  - Factories:
    - `Folder::factory()`: name, type 0. A `review()` state sets type 1.
    - `SavePlan::factory()`: valid defaults, juz 30, direction 1, save_faces 1, days 5, is_same 0, confirm_faces 0. Text fields are short strings, and it creates its own folder.
    - `ReviewPlan::factory()`: type 0, review_faces 1, days 5, and a review folder.

Schema:
- `review_plans.type`: `tinyInteger`, default 0, after `face_text`.
- `review_plan_surah`: `id`, `foreignId('review_plan_id')->constrained()->cascadeOnDelete()`, `unsignedTinyInteger('surah')`, timestamps, `unique(['review_plan_id','surah'])`.
- `juz_save_plan`:
  - `id`
  - `foreignId('save_plan_id')->constrained()->cascadeOnDelete()`
  - `foreignId('juz_id')->constrained('juzs')`
  - timestamps
  - `unique(['save_plan_id','juz_id'])`
  - In `up()`, after creating the table, insert one row per existing save plan: `(save_plan_id = id, juz_id = juz)`.

- [ ] **Step 1: Write failing tests** in `tests/Feature/SchemaTest.php`:

```php
it('defaults existing review plans to juz type', function () {
    seedQuran();
    $plan = ReviewPlan::factory()->create();
    expect($plan->fresh()->type)->toBe(0);
});

it('links save plans to many juzs and review plans to surahs', function () {
    seedQuran();
    $save = SavePlan::factory()->create();
    $save->juzs()->sync([28, 30]);
    expect($save->juzs()->pluck('juzs.id')->sort()->values()->all())->toBe([28, 30]);

    $review = ReviewPlan::factory()->create(['type' => 1]);
    $review->surahRows()->createMany([['surah' => 114], ['surah' => 2]]);
    expect($review->surahNumbers())->toBe([2, 114]);
});

it('removes pivot rows when a plan is deleted', function () {
    seedQuran();
    $save = SavePlan::factory()->create();
    $save->juzs()->sync([30]);
    $save->delete();
    expect(DB::table('juz_save_plan')->count())->toBe(0);
});
```

- [ ] **Step 2:** Run `php artisan test --filter=SchemaTest`. Expected: FAIL (missing table/relation).
- [ ] **Step 3:** Implement the migrations, the models, `ReviewPlanSurah` and the factories as specified above.
- [ ] **Step 4:** Run `php artisan test --filter=SchemaTest`. Expected: PASS.
- [ ] **Step 5:** Write the production SQL file. It must match the migrations, with comments in English and Arabic.
  - Part 1 (required):
    - `ALTER TABLE review_plans ADD COLUMN type TINYINT NOT NULL DEFAULT 0 AFTER face_text;`
    - `CREATE TABLE review_plan_surah (...)` with InnoDB, utf8mb4, `BIGINT UNSIGNED` ids, an FK to `review_plans(id)` ON DELETE CASCADE, and the unique key.
    - `CREATE TABLE juz_save_plan (...)` with FKs to `save_plans(id)` ON DELETE CASCADE and to `juzs(id)`, and the unique key.
    - `INSERT INTO juz_save_plan (save_plan_id, juz_id, created_at, updated_at) SELECT id, juz, NOW(), NOW() FROM save_plans;`
  - Part 2 (optional, with the comment "run only if a `migrations` table exists"): insert the three migration names, with `batch = (SELECT COALESCE(MAX(batch),0)+1 FROM migrations)`. Use a derived table, because MySQL can't select from the target table directly.
- [ ] **Step 6:** Verify the SQL against local MySQL:
  1. Start the XAMPP MySQL.
  2. `CREATE DATABASE alfalah_sqlcheck`.
  3. Run `php artisan migrate --database=mysql` against it with only the pre-change migrations. Use `git stash` or `--path` for each old file.
  4. Run part 1 and part 2 of the SQL with `C:\xampp\mysql\bin\mysql.exe -u root alfalah_sqlcheck < database/sql/...`.

  Expected: no errors, and `DESCRIBE review_plans` shows `type`. Then drop the scratch DB. If MySQL can't be started, say so in the task report. Don't skip it silently.
- [ ] **Step 7:** Commit with the message `feat: schema for surah review plans and multi-juz save plans`.

---

### Task 3: `PlanParts` service

**Files:**
- Create: `app/Services/PlanParts.php`
- Test: `tests/Feature/PlanPartsTest.php`

**Interfaces:**
- Consumes: Task 2 relations.
- Produces (all public, instance methods, resolved from the container):
  - `surahs(): \Illuminate\Support\Collection`: rank ⇒ Arabic name, keys 1..114 in order. Build it from `parts` ordered by `id`, unique by `rank`, using `start_name`.
  - `savePlanParts(SavePlan $plan): Collection<Part>`: Juz's from `$plan->juzs`.
    - forward: `whereIn('juz', $juzs)->orderBy('id')`
    - reverse: `whereIn('juz', $juzs)->orderByDesc('rank')->orderBy('id')`
  - `reviewPlanParts(ReviewPlan $plan): Collection<Part>`
    - type 0: exactly the existing query `Part::whereIn('juz', $plan->juzs->pluck('id'))->get()`
    - type 1: `whereIn('rank', $plan->surahNumbers())->orderBy('id')`
  - `incompleteSurahsForReverse(array $juzs): array<int>`: sorted ranks of Surahs that have parts inside `$juzs` and also parts outside them.
  - `firstJuzInPlanOrder(array $juzs, bool $direction): int`: `min` when `$direction` is true (forward), `max` otherwise.

- [ ] **Step 1: Write failing tests** (real seeded data; call `seedQuran()` in `beforeEach`):

```php
it('lists 114 arabic surah names', function () {
    $s = app(PlanParts::class)->surahs();
    expect($s)->toHaveCount(114)
        ->and($s[1])->toBe('الفاتحة')->and($s[114])->toBe('الناس');
});

it('finds incomplete surahs for reverse selections', function (array $juzs, array $expected) {
    expect(app(PlanParts::class)->incompleteSurahsForReverse($juzs))->toBe($expected);
})->with([
    'juz 3'       => [[3], [2, 3]],
    'juz 1-3'     => [[1, 2, 3], [3]],
    'juz 1'       => [[1], [2]],
    'juz 30'      => [[30], []],
    'juz 28-30'   => [[28, 29, 30], []],
    'juz 28,30'   => [[28, 30], []],
]);

it('orders reverse multi-juz parts by surah desc then ayah asc', function () {
    $plan = SavePlan::factory()->create(['direction' => 0]);
    $plan->juzs()->sync([30, 28, 29]);
    $parts = app(PlanParts::class)->savePlanParts($plan);
    expect($parts->first()->rank)->toBe(114)
        ->and($parts->last()->rank)->toBe(58)
        ->and($parts->where('rank', 67)->pluck('start')->values()->all())
        ->toBe($parts->where('rank', 67)->pluck('start')->sort()->values()->all());
});

it('orders forward multi-juz parts in quran order without duplicates', function () {
    $plan = SavePlan::factory()->create(['direction' => 1]);
    $plan->juzs()->sync([30, 28]);
    $parts = app(PlanParts::class)->savePlanParts($plan);
    expect($parts->first()->rank)->toBe(58)->and($parts->last()->rank)->toBe(114)
        ->and($parts->pluck('id')->unique()->count())->toBe($parts->count())
        ->and($parts->pluck('juz')->unique()->values()->all())->toBe([28, 30]);
});

it('builds surah review parts in quran order', function () {
    $plan = ReviewPlan::factory()->create(['type' => 1]);
    $plan->surahRows()->createMany([['surah' => 114], ['surah' => 67]]);
    $parts = app(PlanParts::class)->reviewPlanParts($plan);
    expect($parts->pluck('rank')->unique()->values()->all())->toBe([67, 114]);
});

it('picks the first juz in plan order', function () {
    $svc = app(PlanParts::class);
    expect($svc->firstJuzInPlanOrder([30, 28], true))->toBe(28)
        ->and($svc->firstJuzInPlanOrder([28, 30], false))->toBe(30);
});
```

- [ ] **Step 2:** Run `php artisan test --filter=PlanPartsTest`. Expected: FAIL (class missing).
- [ ] **Step 3:** Implement `app/Services/PlanParts.php` per the Interfaces. `incompleteSurahsForReverse` should be a single query: `Part::whereIn('rank', Part::whereIn('juz', $juzs)->select('rank'))->whereNotIn('juz', $juzs)->distinct()->orderBy('rank')->pluck('rank')`, cast to ints.
- [ ] **Step 4:** Run `php artisan test --filter=PlanPartsTest`. Expected: PASS. If `juz 28,30` or another data case fails, report the actual seeded data in the task report and do not change the test's expectation silently.
- [ ] **Step 5:** Commit with the message `feat: PlanParts service for surah lists, plan ordering and reverse rule`.

---

### Task 4: UI shell — CDN layouts, theme toggle, navigation, shared components

**Files:**
- Modify: `resources/views/layouts/app.blade.php`, `layouts/guest.blade.php`, `layouts/navigation.blade.php`
- Create: `resources/views/components/theme-toggle.blade.php`, `components/flash.blade.php`, `components/chip-select.blade.php`, `components/card.blade.php`, `components/field.blade.php`, `components/page-header.blade.php`
- Restyle (keep APIs): existing `components/*` buttons, inputs, labels, dropdown, modal, nav-link, responsive-nav-link
- Test: `tests/Feature/UiShellTest.php`

**Interfaces:**
- Produces Blade components used by Tasks 5–8:
  - `<x-flash />`: renders `session('success')` and `$errors->all()` as dismissible alerts. Pages stop rendering their own alert markup.
  - `<x-theme-toggle />`: a button that toggles `dark` on `<html>` and writes `localStorage.theme`. It has `aria-label="تبديل الوضع الليلي/النهاري"` and `data-testid="theme-toggle"`.
  - `<x-card>`: content surface with an optional `title` slot.
  - `<x-page-header :title="..." >`: page title plus an optional actions slot, such as an "add" button.
  - `<x-field label="..." name="..." hint="...">`: label, slot for the control, hint text, and the per-field `@error` message.
  - `<x-chip-select name="juzs" :options="$options" :selected="$selected" :searchable="false" />`
    - `$options` is an `array<int|string,string>` of value ⇒ label.
    - It renders checkboxes named `name[]` styled as chips in a responsive grid.
    - Alpine shows a selected counter («المختار: N»), plus «تحديد الكل» and «إلغاء التحديد» buttons.
    - When `searchable` is set, it adds a text filter over the labels with placeholder «ابحث عن سورة».
    - Hidden chips stay submitted if checked.

Head of both layouts (in order):
1. An inline script setting `document.documentElement.classList.toggle('dark', (localStorage.getItem('theme') ?? 'dark') === 'dark')`, wrapped in try/catch with a dark fallback.
2. Google Fonts Tajawal 400/500/700.
3. `<script src="https://cdn.tailwindcss.com/3.4.16?plugins=forms">`.
4. An inline `tailwind.config` with `darkMode: 'class'`, `fontFamily.sans: ['Tajawal', ...]`, and an emerald/teal primary palette (builder's call).
5. Alpine `https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js` with `defer`.

Remove `@vite`, the Figtree font, the global `input`/`select` `!important` overrides, and the duplicate trailing CDN script. Set `<html lang="ar" dir="rtl">`.

Navigation:
- Desktop: logo, the six existing links (same route names and labels), the theme toggle, and the user dropdown (profile, logout).
- Mobile: hamburger panel with all links, the theme toggle, profile and logout.
- Show the active link state.

Guest layout: centered card with the app name «دار الفلاح» and the theme toggle in a corner. Errors render via `<x-flash />`.

- [ ] **Step 1: Write failing tests:**

```php
it('renders the app shell without vite and with the theme toggle', function () {
    signIn();
    $html = $this->get(route('folders'))->assertOk()->getContent();
    expect($html)->toContain('data-testid="theme-toggle"')
        ->toContain('cdn.tailwindcss.com')->toContain("darkMode: 'class'")
        ->not->toContain('/build/assets/');
});

it('renders the login page with the theme toggle', function () {
    $this->get('/')->assertOk()->assertSee('data-testid="theme-toggle"', false);
});
```

- [ ] **Step 2:** Run `php artisan test --filter=UiShellTest`. Expected: FAIL.
- [ ] **Step 3:** Implement the layouts, the navigation and the components as specified.
- [ ] **Step 4:** Run `php artisan test`. Expected: UiShellTest passes, and no new failures compared with the Task 1 baseline.
- [ ] **Step 5:** Visual check:
  1. Run `php artisan serve`, log in with a local user (create one with tinker), and view `/folders`.
  2. Check widths of 375px and 1280px, in both themes.
  3. Reload after toggling and confirm the theme persists with no flash.

  Use the `run` or `claude-in-chrome` skill if available. Otherwise, ask the user to check.
- [ ] **Step 6:** Commit with the message `feat: CDN-based layout with dark/light toggle and shared UI components`.

---

### Task 5: Save plans — multi-Juz, reverse rule, redesigned forms and list

**Files:**
- Modify: `app/Http/Controllers/PlanController.php` (save-plan methods; inject `PlanParts`)
- Create: `resources/views/plans/save-form.blade.php`
- Modify: `resources/views/add-save-plan.blade.php`, `edit-save-plan.blade.php`, `save-plans.blade.php`
- Test: `tests/Feature/SavePlanTest.php`

**Interfaces:**
- Consumes: `PlanParts::savePlanParts`, `incompleteSurahsForReverse`, `firstJuzInPlanOrder`, the `<x-chip-select>`, `<x-field>`, `<x-card>`, `<x-flash>` and `<x-page-header>` components.
- Request contract (create and update):
  - `name`, `folder_id`, `juz_text`, `day_text`, `face_text`, `direction` (0|1): all required.
  - `juzs`: `required|array|min:1`. `juzs.*`: `integer|between:1,30|distinct`.
  - `save_faces`: required. `confirm_faces`: optional, same ≥ rule as today. `days`: required. `is_same`: optional.
  - The `juz` field is no longer accepted from the form.
- Behavior:
  - When `direction == 0` and `incompleteSurahsForReverse($juzs)` is non-empty, redirect back `withErrors(<exact message>)->withInput()`.
  - Other validation errors also keep input. Existing failures use `withErrors`. Add `->withInput()` to every back-redirect with errors.
  - On success, set `juz = firstJuzInPlanOrder(...)`, then `$plan->juzs()->sync(array_unique($juzs))`.
  - `printSavePlan` uses `savePlanParts($plan)`. The rest of the math is unchanged.
  - `savePlans` list eager-loads `juzs` and shows the Juz numbers joined with «، ».
- Form (`plans/save-form.blade.php`, receives `$plan` nullable, `$folders`, `$action`, `$submitLabel`):
  - Sections «بيانات الخطة» (name, folder, juz_text, day_text, face_text), «الأجزاء والاتجاه» (direction select, Juz chips 1–30), and «مقدار الحفظ» (save_faces, confirm_faces, days, is_same).
  - Hint under the chips: «يتم ترتيب الأجزاء حسب اتجاه الحفظ المختار». Show the reverse-rule hint (exact copy, Global Constraints) via Alpine only when direction = 0.
  - Values come from `old()` falling back to `$plan`. Chips use `old('juzs', $plan?->juzs->pluck('id')->all() ?? [])`.
- List: cards on mobile, table on `md:` and up. Actions are edit, print (new tab) and delete. Delete is a POST form with `onsubmit="return confirm('هل أنت متأكد من حذف الخطة؟')"`. Empty state: «لا توجد خطط قرآنية».

- [ ] **Step 1: Write failing tests** (with `beforeEach(fn () => [seedQuran(), signIn()])`, and a `$payload` helper returning valid fields):

```php
it('creates a forward plan over several juzs', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 1, 'juzs' => [30, 28]]))
        ->assertSessionHasNoErrors();
    $plan = SavePlan::latest('id')->first();
    expect($plan->juzs->pluck('id')->sort()->values()->all())->toBe([28, 30])
        ->and($plan->juz)->toBe(28);
});

it('rejects a reverse plan with incomplete surahs and keeps input', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [3]]))
        ->assertSessionHasErrors()
        ->assertSessionHasInput('juzs', [3]);
    expect(session('errors')->all())->toContain('لا يمكن إنشاء خطة بالاتجاه من الناس إلى الفاتحة لأن الأجزاء المختارة لا تحتوي على سور كاملة')
        ->and(SavePlan::count())->toBe(0);
});

it('accepts a reverse plan over whole surahs and stores the highest juz', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [28, 29, 30]]))
        ->assertSessionHasNoErrors();
    expect(SavePlan::first()->juz)->toBe(30);
});

it('applies the rule on update too', function () {
    $plan = SavePlan::factory()->create(['direction' => 1]);
    $plan->juzs()->sync([3]);
    $this->post(route('update-save-plan', $plan), payload($plan->folder, ['direction' => 0, 'juzs' => [3]]))
        ->assertSessionHasErrors();
    expect($plan->fresh()->direction)->toBe(1);
});

it('still lists, prints and edits a grandfathered reverse plan', function () {
    $plan = SavePlan::factory()->create(['direction' => 0, 'juz' => 3]);
    $plan->juzs()->sync([3]);
    $this->get(route('save-plans', $plan->folder_id))->assertOk();
    $this->get(route('print-save-plan', $plan))->assertOk();
    $this->get(route('edit-save-plan', $plan))->assertOk();
});

it('prints uneven multi-juz plans and duplicate selections once', function () {
    $folder = Folder::factory()->create();
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [30, 28, 28], 'save_faces' => 1.5]))
        ->assertSessionHasErrors('juzs.1'); // distinct rule rejects tampered duplicates
    $this->post(route('create-save-plan'), payload($folder, ['direction' => 0, 'juzs' => [30, 28], 'save_faces' => 1.5]))
        ->assertSessionHasNoErrors();
    $plan = SavePlan::latest('id')->first();
    $parts = $this->get(route('print-save-plan', $plan))->assertOk()->viewData('parts');
    expect($parts->pluck('id')->unique()->count())->toBe($parts->count());
});

it('shows the juz chips and reverse hint on the add form', function () {
    Folder::factory()->create();
    $this->get(route('add-save-plan'))->assertOk()
        ->assertSee('name="juzs[]"', false)
        ->assertSee('في اتجاه الحفظ من الناس إلى الفاتحة يجب أن تحتوي الأجزاء المختارة على سور كاملة');
});
```

- [ ] **Step 2:** Run `php artisan test --filter=SavePlanTest`. Expected: FAIL.
- [ ] **Step 3:** Implement the controller changes, the form partial, the add and edit pages (thin wrappers that include the partial) and the list, per the Interfaces.
- [ ] **Step 4:** Run `php artisan test`. Expected: SavePlanTest passes, with no regressions against the baseline.
- [ ] **Step 5:** Visual check of the add form, edit form and list at 375px and 1280px in both themes. Toggle the direction and confirm the hint shows and hides. Submit Juz 3 in reverse and confirm the error shows with the chips still checked.
- [ ] **Step 6:** Commit with the message `feat: multi-juz save plans with whole-surah reverse rule and redesigned forms`.

---

### Task 6: Review plans — Surah mode, redesigned forms and list, print label

**Files:**
- Modify: `app/Http/Controllers/PlanController.php` (review-plan methods)
- Create: `resources/views/plans/review-form.blade.php`
- Modify: `resources/views/add-review-plan.blade.php`, `edit-review-plan.blade.php`, `review-plans.blade.php`, `print-review-plan.blade.php` (header label only)
- Test: `tests/Feature/ReviewPlanTest.php`

**Interfaces:**
- Consumes: `PlanParts::surahs`, `reviewPlanParts`, `ReviewPlan::surahRows`/`surahNumbers`, and the Task 4 components.
- Request contract:
  - Existing fields stay as they are.
  - `type`: `required|in:0,1`
  - `juzs`: `required_if:type,0|array`. `juzs.*`: `integer|between:1,30|distinct`
  - `surahs`: `required_if:type,1|array`. `surahs.*`: `integer|between:1,114|distinct`
  - Use Arabic attribute messages: «اختر جزءًا واحدًا على الأقل» and «اختر سورة واحدة على الأقل».
- Behavior on create and update:
  - Save `type`.
  - type 0: `juzs()->sync($juzs)`, then delete `surahRows`.
  - type 1: `juzs()->detach()`, then replace `surahRows` with the given numbers.
  - Every error redirect keeps input.
  - `printReviewPlan` uses `reviewPlanParts($plan)`.
  - `addReviewPlan` and `editReviewPlan` pass `$surahs = PlanParts::surahs()`.
- Form:
  - Section «بيانات الخطة» as for save plans.
  - Section «نطاق المراجعة»:
    - the select `type` labelled «طريقة المراجعة», with options «حسب الأجزاء» (0, default) and «حسب السور» (1)
    - the hint «اختر المراجعة حسب الأجزاء أو حسب السور»
    - Alpine shows the Juz chips (`juzs`) or the searchable Surah chips (`surahs`, labels «{n}. {name}»)
  - Section «مقدار المراجعة» (review_faces, days).
  - Values come from `old()` falling back to the plan. The edit form's existing fragile `$juz_counter` loop is replaced by the chip component's `selected`.
- List: like save plans. The scope column shows «الأجزاء: 1، 2» or «السور: الملك، الناس».
- Print: the header label is «السور :» when `$plan->type == 1`, otherwise «الأجزاء :». Nothing else in the print file changes.

- [ ] **Step 1: Write failing tests:**

```php
it('creates a surah review plan', function () {
    $folder = Folder::factory()->review()->create();
    $this->post(route('create-review-plan'), reviewPayload($folder, ['type' => 1, 'surahs' => [114, 67]]))
        ->assertSessionHasNoErrors();
    $plan = ReviewPlan::first();
    expect($plan->type)->toBe(1)->and($plan->surahNumbers())->toBe([67, 114])
        ->and($plan->juzs)->toHaveCount(0);
});

it('requires surahs in surah mode and keeps input', function () {
    $folder = Folder::factory()->review()->create();
    $this->post(route('create-review-plan'), reviewPayload($folder, ['type' => 1, 'juzs' => [1]]))
        ->assertSessionHasErrors('surahs')->assertSessionHasInput('type', 1);
});

it('switching a plan from juz to surah drops the juz selection', function () {
    $plan = ReviewPlan::factory()->create(['type' => 0]);
    $plan->juzs()->sync([1, 2]);
    $this->post(route('update-review-plan', $plan), reviewPayload($plan->folder, ['type' => 1, 'surahs' => [108]]))
        ->assertSessionHasNoErrors();
    $plan->refresh();
    expect($plan->juzs)->toHaveCount(0)->and($plan->surahNumbers())->toBe([108]);
    $parts = $this->get(route('print-review-plan', $plan))->assertOk()->viewData('parts');
    expect($parts->pluck('rank')->unique()->all())->toBe([108]);
});

it('prints a one-part surah plan with more faces than parts', function () {
    $plan = ReviewPlan::factory()->create(['type' => 1, 'review_faces' => 2]);
    $plan->surahRows()->create(['surah' => 108]);
    $this->get(route('print-review-plan', $plan))->assertOk()->assertSee('السور :');
});

it('keeps juz review plans printing as before', function () {
    $plan = ReviewPlan::factory()->create();
    $plan->juzs()->sync([30]);
    $this->get(route('print-review-plan', $plan))->assertOk()->assertSee('الأجزاء :');
});

it('shows the type selector, hint and 114 arabic surahs on the add form', function () {
    Folder::factory()->review()->create();
    $this->get(route('add-review-plan'))->assertOk()
        ->assertSee('اختر المراجعة حسب الأجزاء أو حسب السور')
        ->assertSee('name="surahs[]"', false)->assertSee('الناس');
});
```

- [ ] **Step 2:** Run `php artisan test --filter=ReviewPlanTest`. Expected: FAIL.
- [ ] **Step 3:** Implement per the Interfaces.
- [ ] **Step 4:** Run `php artisan test`. Expected: all new tests pass, with no regressions against the baseline.
- [ ] **Step 5:** Visual check at 375px and 1280px in both themes:
  - Switch the type and confirm the right chip grid shows.
  - Search «الملك».
  - Edit an existing Juz plan and confirm its Juz's are preselected.
  - Print a Surah plan.
- [ ] **Step 6:** Commit with the message `feat: review plans by surah with redesigned forms`.

---

### Task 7: Folder pages redesign

**Files:**
- Modify: `resources/views/folders.blade.php`, `folders-save-plans.blade.php`, `folders-review-plans.blade.php`, `add-folder.blade.php`, `edit-folder.blade.php`
- Modify: `PlanController` folder error redirects: add `->withInput()`
- Test: extend `tests/Feature/UiShellTest.php`

**Interfaces:** Consumes the Task 4 components. Routes and field names (`name`, `type`) stay the same.

Design:
- Folder lists are a responsive grid of cards (name, type badge «حفظ»/«مراجعة», plan count, and a primary action «عرض الخطط» linking to `save-plans` or `review-plans`).
- The `folders` management page adds edit and delete actions. Delete asks «هل أنت متأكد من حذف المجلد؟».
- Empty states keep the existing copy and add a button to `add-folder`.
- The folder form is a card with the name and a type select (حفظ = 0, مراجعة = 1).
- Controller: eager-load counts with `withCount(['savePlans','reviewPlans'])`. This is a view-only addition and doesn't change existing queries' filtering.

- [ ] **Step 1: Write failing test:** `it('renders folder pages with counts')`
  - Create a save folder that has one save plan.
  - Assert that `folders`, `folders-save-plans`, `add-folder` and `edit-folder` return 200.
  - Assert that `folders-save-plans` shows the folder name and `route('save-plans', $folder)`.
- [ ] **Step 2:** Run `php artisan test --filter=UiShellTest`. Expected: the new test fails on the count or markup.
- [ ] **Step 3:** Implement.
- [ ] **Step 4:** Run `php artisan test`. Expected: all pass versus the baseline.
- [ ] **Step 5:** Visual check at 375px and 1280px in both themes.
- [ ] **Step 6:** Commit with the message `feat: redesigned folder pages`.

---

### Task 8: Auth and profile pages redesign

**Files:**
- Modify: `resources/views/auth/login.blade.php`, `auth/confirm-password.blade.php`, `auth/forgot-password.blade.php`, `auth/reset-password.blade.php`, `profile/edit.blade.php`, `profile/partials/*.blade.php`
- Test: extend `tests/Feature/UiShellTest.php`

**Interfaces:** Consumes the Task 4 components and the guest layout. Form actions and field names stay the same. Login still posts to `route('login')`.

Design:
- Login: a centered card with the logo (`public/logo.jpg`), the title «تسجيل الدخول», the email and password fields, a remember-me checkbox if it is already present, and a full-width primary button. Errors show through `<x-flash />`.
- Profile: stacked cards for profile info, password and delete account. The delete-account modal is restyled.
- Leave `register`, `verify-email`, `welcome` and `test` untouched. Their routes are disabled or unused.

- [ ] **Step 1: Write failing test:** `it('renders login and profile pages in the new shell')`. Assert that `/` returns 200 and contains «تسجيل الدخول» and `data-testid="theme-toggle"`. Then sign in and assert that `route('profile.edit')` returns 200 and contains `data-testid="theme-toggle"`.
- [ ] **Step 2:** Run it. Expected: FAIL on the title or markup.
- [ ] **Step 3:** Implement.
- [ ] **Step 4:** Run `php artisan test`. Expected: all pass versus the baseline. The Breeze auth and profile tests must still pass.
- [ ] **Step 5:** Visual check of the login page while logged out, in both themes, at both widths.
- [ ] **Step 6:** Commit with the message `feat: redesigned login and profile pages`.

---

### Task 9: Docs and deploy checklist

**Files:**
- Modify: `CLAUDE.md`: architecture notes for `PlanParts`, the pivots, review `type`, the reverse rule, the CDN-only UI and theme, the SQL script location, and the local PHP path.
- Create: `docs/superpowers/deploy/2026-11-28-deploy-checklist.md`

- [ ] **Step 1:** Update `CLAUDE.md`. Replace the print-view note about the Tailwind CDN with the new layout facts, and add the testing command with the XAMPP PHP path.
- [ ] **Step 2:** Write the deploy checklist:
  1. Back up the DB in phpMyAdmin (Export).
  2. Run SQL part 1.
  3. Check for a `migrations` table, and run part 2 only if it exists.
  4. Upload the changed files: list them via `git diff --name-only <base>..HEAD -- app resources routes`.
  5. Smoke test: log in, toggle the theme, create and print a Surah review plan, create a reverse Juz 30 save plan, try reverse Juz 3 and confirm the error, and print an old plan.

  Note that `public/build` and `node_modules` must not be uploaded.
- [ ] **Step 3:** Run `php artisan test`. Expected: all pass versus the baseline.
- [ ] **Step 4:** Commit with the message `docs: update CLAUDE.md and add deploy checklist`.
