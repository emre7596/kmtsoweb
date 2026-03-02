<?php
$pageTitle = "Aylık Bülten";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Check if tables exist, create if not
try {
    $pdo->exec("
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
    ");
    
    $pdo->exec("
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
    ");
} catch (PDOException $e) {
    // Tables might already exist, ignore
}

// Fetch monthly bulletins from database
try {
    $stmt = $pdo->query("SELECT * FROM monthly_bulletins WHERE status = 'active' ORDER BY year DESC, month DESC");
    $monthlyBulletins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Group by year
    $groupedByYear = [];
    foreach ($monthlyBulletins as $bulletin) {
        $groupedByYear[$bulletin['year']][] = $bulletin;
    }
} catch (PDOException $e) {
    $groupedByYear = [];
}

// Fetch e-bulletins from database
try {
    $stmt = $pdo->query("SELECT * FROM e_bulletins WHERE status = 'active' ORDER BY issue_number DESC");
    $eBulletins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $eBulletins = [];
}
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Aylık Ekonomi Bülteni' : 'Monthly Economy Bulletin');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<div class="bulletin-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px;">
    <!-- Sol Kolon: AYLIK EKONOMİ BÜLTENİ -->
    <div class="bulletin-column">
        <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color); text-align: center;">
            AYLIK EKONOMİ BÜLTENİ
        </h2>
        
        <div class="accordion-container">
CONTENT_TR;
                
                // Generate accordion items for each year
                if (!empty($groupedByYear)) {
                    $firstYear = true;
                    foreach ($groupedByYear as $year => $bulletins) {
                        $isOpen = $firstYear ? 'block' : 'none';
                        $iconClass = $firstYear ? 'fa-minus' : 'fa-plus';
                        $firstYear = false;
                        
                        $contentTr .= '<div class="accordion-item" style="margin-bottom: 15px; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">';
                        $contentTr .= '<div class="accordion-header" onclick="toggleAccordion(this)" style="padding: 15px 20px; background: #f8f9fa; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s;">';
                        $contentTr .= '<span style="font-weight: 600; font-size: 18px; color: #333;">' . $year . ' Aylık Ekonomi Bülteni</span>';
                        $contentTr .= '<i class="fas ' . $iconClass . ' accordion-icon" style="color: var(--primary-color); transition: transform 0.3s;"></i>';
                        $contentTr .= '</div>';
                        $contentTr .= '<div class="accordion-content" style="padding: 20px; background: white; display: ' . $isOpen . ';">';
                        $contentTr .= '<ul style="list-style: none; padding: 0; margin: 0;">';
                        
                        // Sort months in reverse order (newest first)
                        usort($bulletins, function($a, $b) {
                            return $b['month'] - $a['month'];
                        });
                        
                        foreach ($bulletins as $index => $bulletin) {
                            $marginBottom = ($index === count($bulletins) - 1) ? '0' : '10px';
                            $contentTr .= '<li style="margin-bottom: ' . $marginBottom . ';">';
                            $contentTr .= '<a href="' . htmlspecialchars($bulletin['file_url']) . '" target="_blank" style="color: var(--primary-color); text-decoration: none; display: flex; align-items: center;">';
                            $contentTr .= '<span style="width: 8px; height: 8px; background: var(--primary-color); border-radius: 50%; margin-right: 12px;"></span>';
                            $contentTr .= htmlspecialchars($bulletin['month_name_tr']);
                            $contentTr .= '</a>';
                            $contentTr .= '</li>';
                        }
                        
                        $contentTr .= '</ul>';
                        $contentTr .= '</div>';
                        $contentTr .= '</div>';
                    }
                }
                
                $contentTr .= '</div>';
                $contentTr .= '</div>';

                $contentTr .= <<<CONTENT_TR

    <!-- Sağ Kolon: KMTSO E-BÜLTEN -->
    <div class="bulletin-column">
        <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color); text-align: center;">
            KMTSO E-BÜLTEN
        </h2>
        
        <div class="accordion-container">
            <div class="accordion-item" style="margin-bottom: 15px; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="accordion-header" onclick="toggleAccordion(this)" style="padding: 15px 20px; background: #f8f9fa; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s;">
                    <span style="font-weight: 600; font-size: 18px; color: #333;">E-Bülten</span>
                    <i class="fas fa-plus accordion-icon" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                </div>
                <div class="accordion-content" style="padding: 20px; background: white; display: none;">
                    <ul style="list-style: none; padding: 0; margin: 0;">
CONTENT_TR;
                
                // Add e-bulletins dynamically
                if (!empty($eBulletins)) {
                    foreach ($eBulletins as $index => $ebulletin) {
                        $marginBottom = ($index === count($eBulletins) - 1) ? '0' : '10px';
                        $contentTr .= '<li style="margin-bottom: ' . $marginBottom . ';">';
                        $contentTr .= '<a href="' . htmlspecialchars($ebulletin['file_url']) . '" target="_blank" style="color: var(--primary-color); text-decoration: none; display: flex; align-items: center;">';
                        $contentTr .= '<span style="width: 8px; height: 8px; background: var(--primary-color); border-radius: 50%; margin-right: 12px;"></span>';
                        $contentTr .= htmlspecialchars($ebulletin['title_tr']);
                        $contentTr .= '</a>';
                        $contentTr .= '</li>';
                    }
                }
                
                $contentTr .= '</ul>';
                $contentTr .= '</div>';
                $contentTr .= '</div>';
                $contentTr .= '</div>';
                $contentTr .= '</div>';
                $contentTr .= '</div>';

                // English version
                $contentEn = <<<CONTENT_EN
<div class="bulletin-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px;">
    <!-- Left Column: MONTHLY ECONOMY BULLETIN -->
    <div class="bulletin-column">
        <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color); text-align: center;">
            MONTHLY ECONOMY BULLETIN
        </h2>
        
        <div class="accordion-container">
CONTENT_EN;
                
                // Generate accordion items for each year (English)
                if (!empty($groupedByYear)) {
                    $firstYear = true;
                    foreach ($groupedByYear as $year => $bulletins) {
                        $isOpen = $firstYear ? 'block' : 'none';
                        $iconClass = $firstYear ? 'fa-minus' : 'fa-plus';
                        $firstYear = false;
                        
                        $contentEn .= '<div class="accordion-item" style="margin-bottom: 15px; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">';
                        $contentEn .= '<div class="accordion-header" onclick="toggleAccordion(this)" style="padding: 15px 20px; background: #f8f9fa; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s;">';
                        $contentEn .= '<span style="font-weight: 600; font-size: 18px; color: #333;">' . $year . ' Monthly Economy Bulletin</span>';
                        $contentEn .= '<i class="fas ' . $iconClass . ' accordion-icon" style="color: var(--primary-color); transition: transform 0.3s;"></i>';
                        $contentEn .= '</div>';
                        $contentEn .= '<div class="accordion-content" style="padding: 20px; background: white; display: ' . $isOpen . ';">';
                        $contentEn .= '<ul style="list-style: none; padding: 0; margin: 0;">';
                        
                        // Sort months in reverse order (newest first)
                        usort($bulletins, function($a, $b) {
                            return $b['month'] - $a['month'];
                        });
                        
                        foreach ($bulletins as $index => $bulletin) {
                            $marginBottom = ($index === count($bulletins) - 1) ? '0' : '10px';
                            $contentEn .= '<li style="margin-bottom: ' . $marginBottom . ';">';
                            $contentEn .= '<a href="' . htmlspecialchars($bulletin['file_url']) . '" target="_blank" style="color: var(--primary-color); text-decoration: none; display: flex; align-items: center;">';
                            $contentEn .= '<span style="width: 8px; height: 8px; background: var(--primary-color); border-radius: 50%; margin-right: 12px;"></span>';
                            $contentEn .= htmlspecialchars($bulletin['month_name_en']);
                            $contentEn .= '</a>';
                            $contentEn .= '</li>';
                        }
                        
                        $contentEn .= '</ul>';
                        $contentEn .= '</div>';
                        $contentEn .= '</div>';
                    }
                }
                
                $contentEn .= '</div>';
                $contentEn .= '</div>';

                $contentEn .= <<<CONTENT_EN

    <!-- Right Column: KMTSO E-BULLETIN -->
    <div class="bulletin-column">
        <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color); text-align: center;">
            KMTSO E-BULLETIN
        </h2>
        
        <div class="accordion-container">
            <div class="accordion-item" style="margin-bottom: 15px; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="accordion-header" onclick="toggleAccordion(this)" style="padding: 15px 20px; background: #f8f9fa; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s;">
                    <span style="font-weight: 600; font-size: 18px; color: #333;">E-Bulletin</span>
                    <i class="fas fa-plus accordion-icon" style="color: var(--primary-color); transition: transform 0.3s;"></i>
                </div>
                <div class="accordion-content" style="padding: 20px; background: white; display: none;">
                    <ul style="list-style: none; padding: 0; margin: 0;">
CONTENT_EN;
                
                // Add e-bulletins dynamically (English)
                if (!empty($eBulletins)) {
                    foreach ($eBulletins as $index => $ebulletin) {
                        $marginBottom = ($index === count($eBulletins) - 1) ? '0' : '10px';
                        $contentEn .= '<li style="margin-bottom: ' . $marginBottom . ';">';
                        $contentEn .= '<a href="' . htmlspecialchars($ebulletin['file_url']) . '" target="_blank" style="color: var(--primary-color); text-decoration: none; display: flex; align-items: center;">';
                        $contentEn .= '<span style="width: 8px; height: 8px; background: var(--primary-color); border-radius: 50%; margin-right: 12px;"></span>';
                        $contentEn .= htmlspecialchars($ebulletin['title_en']);
                        $contentEn .= '</a>';
                        $contentEn .= '</li>';
                    }
                }
                
                $contentEn .= '</ul>';
                $contentEn .= '</div>';
                $contentEn .= '</div>';
                $contentEn .= '</div>';
                $contentEn .= '</div>';
                $contentEn .= '</div>';
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <style>
        .accordion-header:hover {
            background: #e9ecef !important;
        }
        
        .accordion-content {
            transition: all 0.3s ease;
        }
        
        .accordion-content a:hover {
            text-decoration: underline !important;
        }
        
        @media (max-width: 992px) {
            .bulletin-grid {
                grid-template-columns: 1fr !important;
                gap: 30px !important;
            }
        }
        
        @media (max-width: 768px) {
            .accordion-header {
                padding: 12px 15px !important;
            }
            
            .accordion-header span {
                font-size: 16px !important;
            }
            
            .accordion-content {
                padding: 15px !important;
            }
        }
    </style>

    <script>
        function toggleAccordion(header) {
            const item = header.parentElement;
            const content = item.querySelector('.accordion-content');
            const icon = header.querySelector('.accordion-icon');
            
            // Toggle display
            if (content.style.display === 'none' || content.style.display === '') {
                content.style.display = 'block';
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');
            } else {
                content.style.display = 'none';
                icon.classList.remove('fa-minus');
                icon.classList.add('fa-plus');
            }
        }
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
