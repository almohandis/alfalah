-- =====================================================================
-- Al-Falah: Surah review plans + multi-Juz save plans
-- سكربت قاعدة البيانات: خطط المراجعة بالسور + خطط الحفظ بعدة أجزاء
--
-- How to run (phpMyAdmin):
--   1. Export a backup of the database first.          (خذ نسخة احتياطية أولاً)
--   2. Run PART 0 (checks). Both results must be as described, otherwise stop.
--   3. Select the database, open the "SQL" tab, paste PART 1, click "Go".
--   4. Only if the database has a table named `migrations`, run PART 2.
--   5. Upload the new files right away, then run PART 3 (catch-up).
--   Run parts 1 and 2 ONCE.                              (شغّل الجزأين ١ و٢ مرة واحدة فقط)
--
-- If PART 1 fails halfway (recovery):                    (إذا فشل الجزء الأول في المنتصف)
--   Run only the lines that apply, then fix the cause and run PART 1 again:
--     DROP TABLE IF EXISTS `juz_save_plan`;
--     DROP TABLE IF EXISTS `review_plan_surah`;
--     ALTER TABLE `review_plans` DROP COLUMN `type`;     -- only if the column was created
-- =====================================================================


-- =====================================================================
-- PART 0 (CHECKS, read-only) — الجزء صفر (فحص فقط، لا يغيّر شيئًا)
-- =====================================================================

-- Must return NO rows (every save plan's Juz exists in `juzs`).
-- يجب ألا تظهر أي نتائج
SELECT `id`, `juz` FROM `save_plans` WHERE `juz` NOT IN (SELECT `id` FROM `juzs`);

-- Must return 3 rows, and the `Engine` column must be InnoDB on each (needed for the new foreign keys).
-- (Alternative: the database's "Structure" tab in phpMyAdmin shows the engine in the "Type" column.)
-- يجب أن تظهر ٣ صفوف وقيمة Engine في كل منها InnoDB
SHOW TABLE STATUS WHERE `Name` IN ('review_plans', 'save_plans', 'juzs');
-- =====================================================================


-- =====================================================================
-- PART 1 (REQUIRED) — الجزء الأول (إلزامي)
-- =====================================================================

-- Review plan type: 0 = by Juz (all existing plans), 1 = by Surah.
-- نوع خطة المراجعة: 0 = حسب الأجزاء (كل الخطط الحالية)، 1 = حسب السور
ALTER TABLE `review_plans`
    ADD COLUMN `type` TINYINT NOT NULL DEFAULT 0 AFTER `face_text`;

-- Surahs selected by Surah-type review plans (surah = Surah number 1-114 = parts.rank).
-- السور المختارة لخطط المراجعة حسب السور
CREATE TABLE `review_plan_surah` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `review_plan_id` BIGINT UNSIGNED NOT NULL,
    `surah` TINYINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `review_plan_surah_review_plan_id_surah_unique` (`review_plan_id`, `surah`),
    CONSTRAINT `review_plan_surah_review_plan_id_foreign`
        FOREIGN KEY (`review_plan_id`) REFERENCES `review_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Juz's selected by save plans.
-- الأجزاء المختارة لخطط الحفظ
CREATE TABLE `juz_save_plan` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `save_plan_id` BIGINT UNSIGNED NOT NULL,
    `juz_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `juz_save_plan_save_plan_id_juz_id_unique` (`save_plan_id`, `juz_id`),
    KEY `juz_save_plan_juz_id_foreign` (`juz_id`),
    CONSTRAINT `juz_save_plan_save_plan_id_foreign`
        FOREIGN KEY (`save_plan_id`) REFERENCES `save_plans` (`id`) ON DELETE CASCADE,
    CONSTRAINT `juz_save_plan_juz_id_foreign`
        FOREIGN KEY (`juz_id`) REFERENCES `juzs` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copy each existing save plan's single Juz into the new table.
-- نسخ الجزء الحالي لكل خطة حفظ موجودة إلى الجدول الجديد
INSERT INTO `juz_save_plan` (`save_plan_id`, `juz_id`, `created_at`, `updated_at`)
SELECT `id`, `juz`, NOW(), NOW() FROM `save_plans`;


-- =====================================================================
-- PART 2 (OPTIONAL) — الجزء الثاني (اختياري)
-- Run ONLY if the database has a table named `migrations`.
-- شغّله فقط إذا كان في قاعدة البيانات جدول اسمه migrations
-- =====================================================================

INSERT INTO `migrations` (`migration`, `batch`)
SELECT m.`migration`, b.`next_batch`
FROM (
    SELECT '3_add_type_to_review_plans_table' AS `migration`
    UNION ALL SELECT '3_create_juz_save_plan_table'
    UNION ALL SELECT '3_create_review_plan_surah_table'
) AS m
CROSS JOIN (SELECT COALESCE(MAX(`batch`), 0) + 1 AS `next_batch` FROM `migrations`) AS b;


-- =====================================================================
-- PART 3 (CATCH-UP, run right after uploading the new files) — الجزء الثالث
-- Copies any save plan created by the old site between PART 1 and the upload.
-- Safe to run more than once.                            (آمن للتشغيل أكثر من مرة)
-- =====================================================================

INSERT INTO `juz_save_plan` (`save_plan_id`, `juz_id`, `created_at`, `updated_at`)
SELECT `id`, `juz`, NOW(), NOW() FROM `save_plans`
WHERE `id` NOT IN (SELECT `save_plan_id` FROM `juz_save_plan`);
