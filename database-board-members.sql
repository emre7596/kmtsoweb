-- Yönetim Kurulu Üyeleri Tablosu
CREATE TABLE IF NOT EXISTS board_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_tr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    position_tr VARCHAR(100) DEFAULT NULL COMMENT 'Başkan, Başkan Yardımcısı, Sayman Üyesi, Üye vb.',
    position_en VARCHAR(100) DEFAULT NULL,
    company_tr VARCHAR(255) DEFAULT NULL COMMENT 'Şirket adı',
    company_en VARCHAR(255) DEFAULT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    bio_tr TEXT DEFAULT NULL,
    bio_en TEXT DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    phone2 VARCHAR(20) DEFAULT NULL COMMENT 'İkinci telefon numarası',
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Eğer tablo zaten varsa, eksik kolonları ekle
ALTER TABLE board_members 
ADD COLUMN IF NOT EXISTS company_tr VARCHAR(255) DEFAULT NULL COMMENT 'Şirket adı' AFTER position_en,
ADD COLUMN IF NOT EXISTS company_en VARCHAR(255) DEFAULT NULL COMMENT 'Şirket adı (İngilizce)' AFTER company_tr,
ADD COLUMN IF NOT EXISTS phone2 VARCHAR(20) DEFAULT NULL COMMENT 'İkinci telefon numarası' AFTER phone;

