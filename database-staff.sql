-- Personel Tablosu (Hiyerarşik Yapı)
CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_tr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    position_tr VARCHAR(255) NOT NULL COMMENT 'Görevi (Genel Sekreter, Müdür, vb.)',
    position_en VARCHAR(255) NOT NULL,
    department_tr VARCHAR(255) DEFAULT NULL COMMENT 'Departman/Birim',
    department_en VARCHAR(255) DEFAULT NULL,
    parent_id INT DEFAULT NULL COMMENT 'Üst yönetici ID (hiyerarşik yapı için)',
    level INT DEFAULT 0 COMMENT 'Hiyerarşik seviye (0=En üst, 1, 2, vb.)',
    image_url VARCHAR(255) DEFAULT NULL,
    bio_tr TEXT DEFAULT NULL,
    bio_en TEXT DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    phone2 VARCHAR(50) DEFAULT NULL COMMENT 'İkinci telefon (Fax vb.)',
    extension VARCHAR(20) DEFAULT NULL COMMENT 'Dahili numara',
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES staff(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- İndeksler
CREATE INDEX idx_parent_id ON staff(parent_id);
CREATE INDEX idx_level ON staff(level);
CREATE INDEX idx_sort_order ON staff(sort_order);
CREATE INDEX idx_status ON staff(status);



