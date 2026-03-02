-- Monthly Bulletins Table
CREATE TABLE IF NOT EXISTS monthly_bulletins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year INT NOT NULL,
    month INT NOT NULL,
    month_name_tr VARCHAR(50) NOT NULL,
    month_name_en VARCHAR(50) NOT NULL,
    file_url VARCHAR(500) NOT NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_year (year),
    INDEX idx_month (month),
    INDEX idx_status (status),
    INDEX idx_sort_order (sort_order),
    UNIQUE KEY unique_year_month (year, month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- E-Bulletins Table
CREATE TABLE IF NOT EXISTS e_bulletins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    issue_number INT NOT NULL,
    title_tr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    file_url VARCHAR(500) NOT NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_issue_number (issue_number),
    INDEX idx_status (status),
    INDEX idx_sort_order (sort_order),
    UNIQUE KEY unique_issue_number (issue_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



