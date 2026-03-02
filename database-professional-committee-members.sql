-- Meslek Komite Üyeleri Tablosu
CREATE TABLE IF NOT EXISTS professional_committee_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_tr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    position_tr VARCHAR(100) DEFAULT NULL COMMENT 'Mes.Kom.Bşk, Mes.Kom.Bşk.Yrd, Mes.Kom.Üyesi vb.',
    position_en VARCHAR(100) DEFAULT NULL,
    committee_number VARCHAR(10) DEFAULT NULL COMMENT 'Komite numarası (01, 02, vb.)',
    committee_tr VARCHAR(255) DEFAULT NULL COMMENT 'Komite adı',
    committee_en VARCHAR(255) DEFAULT NULL,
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



