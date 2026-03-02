-- Eski Başkanlar Tablosu
CREATE TABLE IF NOT EXISTS former_presidents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_tr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    position_tr VARCHAR(100) DEFAULT 'Yönetim Kurulu Başkanı',
    position_en VARCHAR(100) DEFAULT 'Board of Directors President',
    period_tr VARCHAR(100) NOT NULL,
    period_en VARCHAR(100) NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mevcut verileri ekle
INSERT INTO former_presidents (name_tr, name_en, position_tr, position_en, period_tr, period_en, sort_order, status) VALUES
('Şahin BALCIOĞLU', 'Şahin BALCIOĞLU', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2020-2022', '2020-2022', 1, 'active'),
('Serdar ZABUN', 'Serdar ZABUN', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2016-2020', '2016-2020', 2, 'active'),
('Kemal KARAKÜÇÜK', 'Kemal KARAKÜÇÜK', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2011-2013 / 2013-2016', '2011-2013 / 2013-2016', 3, 'active'),
('Mehmet BALDUK', 'Mehmet BALDUK', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1995-1999 / 1999-2005 / 2005-2009 / 2009-2011', '1995-1999 / 1999-2005 / 2005-2009 / 2009-2011', 4, 'active'),
('Ahmet EVLİYA', 'Ahmet EVLİYA', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1981-1984 / 1987-1992 / 1992-1995', '1981-1984 / 1987-1992 / 1992-1995', 5, 'active'),
('Yılmaz TEMİZKAN', 'Yılmaz TEMİZKAN', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1984-1987', '1984-1987', 6, 'active');



