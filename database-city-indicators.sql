-- City Indicators Table for Kahramanmaraş Statistics
CREATE TABLE IF NOT EXISTS city_indicators (
    id INT AUTO_INCREMENT PRIMARY KEY,
    indicator_key VARCHAR(50) NOT NULL UNIQUE,
    label_tr VARCHAR(100) NOT NULL,
    label_en VARCHAR(100) NOT NULL,
    value DECIMAL(15, 2) NOT NULL,
    unit VARCHAR(20) DEFAULT '',
    max_value DECIMAL(15, 2) DEFAULT 100,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default city indicators (sıralama: kullanıcının istediği sıraya göre)
INSERT INTO city_indicators (indicator_key, label_tr, label_en, value, unit, max_value, sort_order, status) VALUES
('population', 'Nüfus', 'Population', 1156163, 'kişi', 2000000, 1, 'active'),
('export', 'Yıllık İhracat Hacmi', 'Annual Export Volume', 1270, 'M$', 3000, 2, 'active'),
('gdp_per_capita', 'Kişi Başına GSYİH', 'GDP Per Capita', 9000, '$', 15000, 3, 'active'),
('textile_share', 'Tekstil Üretim Payı', 'Textile Production Share', 35, '%', 100, 4, 'active'),
('metal_kitchen_share', 'Metal Mutfak Eşyası Payı', 'Metal Kitchenware Share', 60, '%', 100, 5, 'active'),
('agricultural_growth', 'Tarımsal Üretim Artışı', 'Agricultural Production Growth', 20, '%', 100, 6, 'active'),
('industrial_zones', 'Organize Sanayi Bölgesi', 'Organized Industrial Zones', 5, 'OSB', 10, 7, 'active'),
('investment_zone', 'Yatırım Teşvik Bölgesi', 'Investment Incentive Zone', 6, 'Bölge', 6, 8, 'active'),
('altitude', 'Rakım', 'Altitude', 568, 'm', 2000, 9, 'active'),
('gdp', 'GSYİH', 'GDP', 8500, 'M$', 20000, 10, 'active'),
('companies', 'Firma Sayısı', 'Number of Companies', 12500, 'firma', 50000, 11, 'active'),
('employment', 'İstihdam', 'Employment', 285000, 'kişi', 1000000, 12, 'active');

