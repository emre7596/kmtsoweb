-- KMTSO Website Database Structure
-- Create Database
CREATE DATABASE IF NOT EXISTS kmtso_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kmtso_db;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Default admin user (password: password)
-- To generate password hash, run: php setup_password.php
-- Or use: UPDATE admins SET password = '$2y$10$YOUR_HASH_HERE' WHERE username = 'admin';
INSERT INTO admins (username, password, email, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@kmtso.org.tr', 'Admin User');

-- Menu Items Table
CREATE TABLE IF NOT EXISTS menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_tr VARCHAR(100) NOT NULL,
    title_en VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    parent_id INT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES menus(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Slider Items Table
CREATE TABLE IF NOT EXISTS sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_tr TEXT,
    description_en TEXT,
    image_url VARCHAR(255) NOT NULL,
    link_url VARCHAR(255),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- President Information Table
CREATE TABLE IF NOT EXISTS president (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_tr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    image_url VARCHAR(255),
    message_tr TEXT,
    message_en TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- News Table
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    content_tr TEXT NOT NULL,
    content_en TEXT NOT NULL,
    summary_tr TEXT,
    summary_en TEXT,
    image_url VARCHAR(255),
    author VARCHAR(100),
    views INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Announcements Table
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    content_tr TEXT NOT NULL,
    content_en TEXT NOT NULL,
    summary_tr TEXT,
    summary_en TEXT,
    image_url VARCHAR(255),
    author VARCHAR(100),
    views INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    content_tr TEXT NOT NULL,
    content_en TEXT NOT NULL,
    summary_tr TEXT,
    summary_en TEXT,
    image_url VARCHAR(255),
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(255),
    author VARCHAR(100),
    views INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Statistics Table
CREATE TABLE IF NOT EXISTS statistics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label_tr VARCHAR(100) NOT NULL,
    label_en VARCHAR(100) NOT NULL,
    value INT NOT NULL,
    icon VARCHAR(50),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Partners Table
CREATE TABLE IF NOT EXISTS partners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    logo_url VARCHAR(255) NOT NULL,
    website_url VARCHAR(255),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- İştirakler (Subsidiaries) Table
CREATE TABLE IF NOT EXISTS istirakler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    logo_url VARCHAR(255) NOT NULL,
    website_url VARCHAR(255),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Gallery Table
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    description_tr TEXT,
    description_en TEXT,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quick Links Table
CREATE TABLE IF NOT EXISTS quick_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_tr VARCHAR(100) NOT NULL,
    title_en VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon VARCHAR(50),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings Table
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type VARCHAR(50) DEFAULT 'text',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('site_title', 'Kahramanmaraş Ticaret ve Sanayi Odası', 'text'),
('site_title_en', 'Kahramanmaraş Chamber of Commerce and Industry', 'text'),
('site_logo', '', 'image'),
('site_favicon', '', 'image'),
('site_description', 'Kahramanmaraş Ticaret ve Sanayi Odası resmi web sitesi', 'textarea'),
('site_description_en', 'Official website of Kahramanmaraş Chamber of Commerce and Industry', 'textarea'),
('site_keywords', 'KMTSO, Kahramanmaraş, Ticaret, Sanayi, Oda', 'text'),
('site_phone', '03442353220', 'text'),
('site_email', 'info@kmtso.org.tr', 'text'),
('site_kep', 'kmtso@hs01.kep.tr', 'text'),
('site_address', 'İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş', 'textarea'),
('site_address_en', 'İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş', 'textarea'),
('site_facebook', '', 'text'),
('site_twitter', '', 'text'),
('site_instagram', '', 'text'),
('site_linkedin', '', 'text'),
('site_youtube', '', 'text'),
('page_views', '360682', 'number');

-- Insert default statistics
INSERT INTO statistics (label_tr, label_en, value, icon, sort_order) VALUES
('Toplam Üye Sayısı', 'Total Members', 5000, 'fas fa-users', 1),
('İhracat Rakamımız (M$)', 'Export Amount (M$)', 1000, 'fas fa-chart-line', 2),
('İhracatçı Firma', 'Exporting Companies', 250, 'fas fa-building', 3),
('Toplam İstihdam', 'Total Employment', 10000, 'fas fa-briefcase', 4);

-- Insert default quick links
INSERT INTO quick_links (title_tr, title_en, url, icon, sort_order, status) VALUES
('Akreditasyon', 'Accreditation', 'akreditasyon.html', 'fas fa-certificate', 0, 'active'),
('Stratejik Plan', 'Strategic Plan', 'stratejik-plan.html', 'fas fa-chart-line', 1, 'active'),
('Faaliyet Raporu', 'Activity Report', 'faaliyet-raporu.html', 'fas fa-file-alt', 2, 'active'),
('Aylık Bülten', 'Monthly Bulletin', 'aylik-bulten.html', 'fas fa-newspaper', 3, 'active'),
('Kadın Girişimciler', 'Women Entrepreneurs', 'kadin-girisimciler.html', 'fas fa-users', 4, 'active'),
('Sigortacılık', 'Insurance', 'sigortacilik.html', 'fas fa-shield-alt', 5, 'active'),
('Üye Memnuniyet Anketi', 'Member Satisfaction Survey', 'uye-memnuniyet-anketi.html', 'fas fa-clipboard-check', 6, 'active');

-- Add file_url column to news, announcements, and events tables (if not exists)
-- Run these ALTER TABLE commands if the columns don't exist:
-- ALTER TABLE news ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;
-- ALTER TABLE announcements ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;
-- ALTER TABLE events ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;

-- Insert default president
INSERT INTO president (name_tr, name_en, title_tr, title_en) VALUES
('Mustafa Buluntu', 'Mustafa Buluntu', 'KMTSO Yönetim Kurulu Başkanı', 'KMTSO Board Chairman');

