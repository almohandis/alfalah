-- =====================================================================
-- Al-Falah: Surah review plans + multi-Juz save plans
-- سكربت قاعدة البيانات: خطط المراجعة بالسور + خطط الحفظ بعدة أجزاء
--
-- How to run (phpMyAdmin):
--   1. Export a backup of the database first.          (خذ نسخة احتياطية أولاً)
--   2. Select the database, open the "SQL" tab, paste PART 1, click "Go".
--   3. Only if the database has a table named `migrations`, run PART 2.
--   Run each part ONCE.                                  (شغّل كل جزء مرة واحدة فقط)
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
