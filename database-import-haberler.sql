-- Import legacy `haberler` data into current `news` and `announcements` tables.
-- Safe to re-run: uses NOT EXISTS checks.

USE kmtso_db;

-- Ensure optional columns exist.
ALTER TABLE news ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;
ALTER TABLE announcements ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;

-- Normalize legacy mojibake markers commonly seen in old records.
-- bc8x773cb => opening quote, bc8x774cb => closing quote, bc8x765cb => apostrophe.
-- Applied inline in SELECT mappings below.

-- NEWS
INSERT INTO news (
    title_tr,
    title_en,
    content_tr,
    content_en,
    summary_tr,
    summary_en,
    image_url,
    file_url,
    author,
    views,
    status,
    created_at
)
SELECT
    REPLACE(REPLACE(REPLACE(h.haberler_baslik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS title_tr,
    REPLACE(REPLACE(REPLACE(h.haberler_baslik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS title_en,
    REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS content_tr,
    REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS content_en,
    LEFT(REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', ''''), 500) AS summary_tr,
    LEFT(REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', ''''), 500) AS summary_en,
    CASE
        WHEN h.haberler_file <> ''
         AND LOWER(SUBSTRING_INDEX(h.haberler_file, '.', -1)) IN ('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg')
        THEN CONCAT('uploads/news/', h.haberler_file)
        ELSE NULL
    END AS image_url,
    CASE
        WHEN h.haberler_file <> ''
         AND LOWER(SUBSTRING_INDEX(h.haberler_file, '.', -1)) IN ('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar')
        THEN CONCAT('uploads/news/files/', h.haberler_file)
        ELSE NULL
    END AS file_url,
    NULLIF(h.haberler_editor, '') AS author,
    h.sayfa_goruntulenme AS views,
    CASE WHEN h.haberler_durum = '1' THEN 'active' ELSE 'inactive' END AS status,
    h.haberler_tarih AS created_at
FROM haberler h
WHERE h.haberler_delete = '0'
  AND LOWER(TRIM(h.haberler_turu)) <> 'duyurular'
  AND NOT EXISTS (
      SELECT 1
      FROM news n
      WHERE n.title_tr = REPLACE(REPLACE(REPLACE(h.haberler_baslik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''')
        AND n.created_at = h.haberler_tarih
  );

-- ANNOUNCEMENTS
INSERT INTO announcements (
    title_tr,
    title_en,
    content_tr,
    content_en,
    summary_tr,
    summary_en,
    image_url,
    file_url,
    author,
    views,
    status,
    created_at
)
SELECT
    REPLACE(REPLACE(REPLACE(h.haberler_baslik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS title_tr,
    REPLACE(REPLACE(REPLACE(h.haberler_baslik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS title_en,
    REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS content_tr,
    REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''') AS content_en,
    LEFT(REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', ''''), 500) AS summary_tr,
    LEFT(REPLACE(REPLACE(REPLACE(h.haberler_icerik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', ''''), 500) AS summary_en,
    CASE
        WHEN h.haberler_file <> ''
         AND LOWER(SUBSTRING_INDEX(h.haberler_file, '.', -1)) IN ('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg')
        THEN CONCAT('uploads/announcements/', h.haberler_file)
        ELSE NULL
    END AS image_url,
    CASE
        WHEN h.haberler_file <> ''
         AND LOWER(SUBSTRING_INDEX(h.haberler_file, '.', -1)) IN ('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar')
        THEN CONCAT('uploads/announcements/files/', h.haberler_file)
        ELSE NULL
    END AS file_url,
    NULLIF(h.haberler_editor, '') AS author,
    h.sayfa_goruntulenme AS views,
    CASE WHEN h.haberler_durum = '1' THEN 'active' ELSE 'inactive' END AS status,
    h.haberler_tarih AS created_at
FROM haberler h
WHERE h.haberler_delete = '0'
  AND LOWER(TRIM(h.haberler_turu)) = 'duyurular'
  AND NOT EXISTS (
      SELECT 1
      FROM announcements a
      WHERE a.title_tr = REPLACE(REPLACE(REPLACE(h.haberler_baslik, 'bc8x773cb', '"'), 'bc8x774cb', '"'), 'bc8x765cb', '''')
        AND a.created_at = h.haberler_tarih
  );
