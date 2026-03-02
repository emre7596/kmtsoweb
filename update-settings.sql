-- Update Settings - Yeni ayarları ekle
-- Bu scripti phpMyAdmin'de çalıştırabilirsiniz

USE kmtso_db;

-- Yeni ayarları ekle (eğer yoksa)
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('site_title_en', 'Kahramanmaraş Chamber of Commerce and Industry', 'text'),
('site_logo', '', 'image'),
('site_favicon', '', 'image'),
('site_description', 'Kahramanmaraş Ticaret ve Sanayi Odası resmi web sitesi', 'textarea'),
('site_description_en', 'Official website of Kahramanmaraş Chamber of Commerce and Industry', 'textarea'),
('site_keywords', 'KMTSO, Kahramanmaraş, Ticaret, Sanayi, Oda', 'text'),
('site_address_en', 'İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş', 'textarea'),
('site_facebook', '', 'text'),
('site_twitter', '', 'text'),
('site_instagram', '', 'text'),
('site_linkedin', '', 'text'),
('site_youtube', '', 'text')
ON DUPLICATE KEY UPDATE setting_key = setting_key;

-- Mevcut ayarları güncelle (eğer varsa)
UPDATE settings SET setting_type = 'textarea' WHERE setting_key = 'site_address';





