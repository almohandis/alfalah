# Deploy checklist: Surah review plans, multi-Juz save plans, new UI (2026-11-28)

## 1. Back up
- In phpMyAdmin, select the database, then **Export**, then **Go**. Keep the `.sql` file.
- Over SFTP, download a copy of the current `app/` and `resources/views/` folders.

## 2. Database (phpMyAdmin → SQL tab)
Do steps 2 and 3 back to back, ideally when staff aren't using the site.

1. Open `database/sql/2026-11-28-surah-review-multi-juz-save.sql`.
2. Paste **PART 0** (read-only checks) and run it. The first query must return no rows, and the second must show `InnoDB` for all three tables. If either check fails, stop and don't continue.
3. Paste **PART 1** and run it once. If it fails partway, follow the recovery note at the top of the file.
4. Check the table list for a table named `migrations`. Only if it exists, paste **PART 2** and run it once.
5. Verify:
   - `review_plans` has a `type` column.
   - The tables `review_plan_surah` and `juz_save_plan` exist.
   - `juz_save_plan` has one row per save plan.

## 3. Upload these files (SFTP, same paths)

New files:
```
app/Models/ReviewPlanSurah.php
app/Services/PlanParts.php                (create the app/Services folder)
resources/views/components/card.blade.php
resources/views/components/chip-select.blade.php
resources/views/components/empty-state.blade.php
resources/views/components/field.blade.php
resources/views/components/flash.blade.php
resources/views/components/folder-card.blade.php
resources/views/components/page-header.blade.php
resources/views/components/plan-actions.blade.php
resources/views/components/theme-toggle.blade.php
resources/views/folders/form.blade.php
resources/views/layouts/partials/head.blade.php
resources/views/plans/review-form.blade.php
resources/views/plans/save-form.blade.php
```

Changed files:
```
app/Http/Controllers/PlanController.php
app/Models/ReviewPlan.php
app/Models/SavePlan.php
resources/views/add-folder.blade.php
resources/views/add-review-plan.blade.php
resources/views/add-save-plan.blade.php
resources/views/edit-folder.blade.php
resources/views/edit-review-plan.blade.php
resources/views/edit-save-plan.blade.php
resources/views/folders.blade.php
resources/views/folders-review-plans.blade.php
resources/views/folders-save-plans.blade.php
resources/views/review-plans.blade.php
resources/views/save-plans.blade.php
resources/views/print-review-plan.blade.php
resources/views/auth/login.blade.php
resources/views/auth/confirm-password.blade.php
resources/views/auth/forgot-password.blade.php
resources/views/layouts/app.blade.php
resources/views/layouts/guest.blade.php
resources/views/layouts/navigation.blade.php
resources/views/profile/edit.blade.php
resources/views/profile/partials/delete-user-form.blade.php
resources/views/profile/partials/update-password-form.blade.php
resources/views/profile/partials/update-profile-information-form.blade.php
resources/views/components/auth-session-status.blade.php
resources/views/components/danger-button.blade.php
resources/views/components/dropdown.blade.php
resources/views/components/dropdown-link.blade.php
resources/views/components/input-error.blade.php
resources/views/components/input-label.blade.php
resources/views/components/modal.blade.php
resources/views/components/nav-link.blade.php
resources/views/components/primary-button.blade.php
resources/views/components/responsive-nav-link.blade.php
resources/views/components/secondary-button.blade.php
resources/views/components/text-input.blade.php
```

Optional: `database/migrations/3_*.php` (three files). The live site doesn't use them, but they keep the server's copy of the project complete.

Do **not** upload `.env`, `vendor/`, `node_modules/`, `public/build/`, `tests/` or `docs/`.

**Right after the upload:** paste **PART 3** (catch-up) of the SQL file and run it. It copies any save plan the old site created between PART 1 and the upload. It is safe to run more than once.

If pages show the old design after uploading, delete the files inside `storage/framework/views/` (compiled Blade cache) on the server. Don't delete the folder itself.

## 4. Smoke test on the live site
- [ ] Log in. The login page shows the new design and the theme toggle.
- [ ] Toggle dark/light, reload, and confirm the choice is remembered.
- [ ] Open an **old** save plan and an **old** review plan, print each, and confirm the sheets match what they printed before.
- [ ] Create a review plan **by Surah** (for example الملك + الناس) and print it. The header shows «السور :».
- [ ] Create a save plan with **Juz 30**, An-Nas → Al-Fatihah. It's accepted and prints from An-Nas.
- [ ] Try a save plan with **Juz 3**, An-Nas → Al-Fatihah. The error appears and the form keeps the selection.
- [ ] Check a list page and a form on a phone.
