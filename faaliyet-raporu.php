<?php
$pageTitle = "Faaliyet Raporu";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Check if activity_reports table exists, create if not
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS activity_reports (
            id INT AUTO_INCREMENT PRIMARY KEY,
            year INT NOT NULL,
            title_tr VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            file_url VARCHAR(500) NOT NULL,
            sort_order INT DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_year (year),
            INDEX idx_status (status),
            INDEX idx_sort_order (sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
} catch (PDOException $e) {
    // Table might already exist, ignore
}

// Fetch activity reports from database
try {
    $stmt = $pdo->query("SELECT * FROM activity_reports WHERE status = 'active' ORDER BY year DESC, sort_order ASC");
    $activityReports = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $activityReports = [];
}
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Faaliyet Raporu' : 'Activity Report');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
    <i class="fas fa-file-alt" style="margin-right: 10px;"></i>
    Yıllık Faaliyet Raporları
</h2>

<p style="margin-bottom: 30px; line-height: 1.8; color: #555;">
    Kahramanmaraş Ticaret ve Sanayi Odası olarak, her yıl gerçekleştirdiğimiz faaliyetleri, hizmetleri ve projeleri şeffaf bir şekilde kamuoyu ve üyelerimizle paylaşmak amacıyla yıllık faaliyet raporları hazırlamaktayız. Bu raporlar, odamızın o yıl içerisinde gerçekleştirdiği tüm çalışmaları, başarıları ve hedefleri kapsamaktadır.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Faaliyet Raporunun İçeriği
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Yıllık faaliyet raporlarımız aşağıdaki konuları kapsamaktadır:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>Oda Yönetimi ve Organizasyon Yapısı</li>
    <li>Üye Hizmetleri ve İşlemler</li>
    <li>Meslek Komiteleri Faaliyetleri</li>
    <li>Eğitim ve Seminerler</li>
    <li>Projeler ve İşbirlikleri</li>
    <li>Uluslararası İlişkiler ve Fuarlar</li>
    <li>Mali Durum ve Bütçe Raporu</li>
    <li>İstatistikler ve Veriler</li>
    <li>Gelecek Dönem Hedefleri</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Raporlara Erişim
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Yıllık faaliyet raporlarımıza aşağıdaki bölümden PDF formatında erişebilirsiniz. Raporlar, yıl sonunda hazırlandıktan sonra bu sayfada yayınlanmaktadır.
</p>

<div class="document-list" style="display: grid; gap: 15px; margin-top: 30px;">
<!-- DYNAMIC_REPORTS_LIST_TR -->
</div>
CONTENT_TR;
                
                // Replace placeholder with dynamic reports
                $reportsHtml = '';
                if (!empty($activityReports)) {
                    foreach ($activityReports as $report) {
                        $reportsHtml .= '<a href="' . htmlspecialchars($report['file_url']) . '" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">';
                        $reportsHtml .= '<i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>';
                        $reportsHtml .= '<div style="flex: 1;">';
                        $reportsHtml .= '<div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">' . htmlspecialchars($report['title_tr']) . '</div>';
                        $reportsHtml .= '<div style="font-size: 12px; color: #666;">PDF Dosyası</div>';
                        $reportsHtml .= '</div>';
                        $reportsHtml .= '<i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>';
                        $reportsHtml .= '</a>';
                    }
                } else {
                    $reportsHtml .= '<div style="padding: 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px;">';
                    $reportsHtml .= '<p style="margin: 0; color: #666; font-style: italic;">';
                    $reportsHtml .= '<i class="fas fa-info-circle" style="margin-right: 8px; color: var(--primary-color);"></i>';
                    $reportsHtml .= 'Yıllık faaliyet raporları hazırlandıkça bu sayfada yayınlanacaktır.';
                    $reportsHtml .= '</p>';
                    $reportsHtml .= '</div>';
                }
                $contentTr = str_replace('<!-- DYNAMIC_REPORTS_LIST_TR -->', $reportsHtml, $contentTr);

                $contentTr .= <<<CONTENT_TR

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    İletişim
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Faaliyet raporları ile ilgili sorularınız için lütfen bizimle iletişime geçiniz.
</p>

<p style="margin-bottom: 0; line-height: 1.8; color: #555;">
    <strong>Telefon:</strong> 0 (344) 235 32 20<br>
    <strong>E-posta:</strong> info@kmtso.org.tr<br>
    <strong>Adres:</strong> İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş
</p>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
    <i class="fas fa-file-alt" style="margin-right: 10px;"></i>
    Annual Activity Reports
</h2>

<p style="margin-bottom: 30px; line-height: 1.8; color: #555;">
    As Kahramanmaraş Chamber of Commerce and Industry, we prepare annual activity reports to transparently share our activities, services and projects with the public and our members each year. These reports cover all the work, achievements and goals that our chamber has realized during that year.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Content of the Activity Report
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Our annual activity reports cover the following topics:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>Chamber Management and Organizational Structure</li>
    <li>Member Services and Transactions</li>
    <li>Professional Committee Activities</li>
    <li>Training and Seminars</li>
    <li>Projects and Collaborations</li>
    <li>International Relations and Fairs</li>
    <li>Financial Status and Budget Report</li>
    <li>Statistics and Data</li>
    <li>Future Period Goals</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Access to Reports
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    You can access our annual activity reports in PDF format from the section below. Reports are published on this page after being prepared at the end of the year.
</p>

<div class="document-list" style="display: grid; gap: 15px; margin-top: 30px;">
<!-- DYNAMIC_REPORTS_LIST_EN -->
</div>
CONTENT_EN;
                
                // Replace placeholder with dynamic reports for English
                $reportsHtmlEn = '';
                if (!empty($activityReports)) {
                    foreach ($activityReports as $report) {
                        $reportsHtmlEn .= '<a href="' . htmlspecialchars($report['file_url']) . '" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">';
                        $reportsHtmlEn .= '<i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>';
                        $reportsHtmlEn .= '<div style="flex: 1;">';
                        $reportsHtmlEn .= '<div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">' . htmlspecialchars($report['title_en']) . '</div>';
                        $reportsHtmlEn .= '<div style="font-size: 12px; color: #666;">PDF File</div>';
                        $reportsHtmlEn .= '</div>';
                        $reportsHtmlEn .= '<i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>';
                        $reportsHtmlEn .= '</a>';
                    }
                } else {
                    $reportsHtmlEn .= '<div style="padding: 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px;">';
                    $reportsHtmlEn .= '<p style="margin: 0; color: #666; font-style: italic;">';
                    $reportsHtmlEn .= '<i class="fas fa-info-circle" style="margin-right: 8px; color: var(--primary-color);"></i>';
                    $reportsHtmlEn .= 'Annual activity reports will be published on this page as they are prepared.';
                    $reportsHtmlEn .= '</p>';
                    $reportsHtmlEn .= '</div>';
                }
                $contentEn = str_replace('<!-- DYNAMIC_REPORTS_LIST_EN -->', $reportsHtmlEn, $contentEn);

                $contentEn .= <<<CONTENT_EN

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Contact
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    For questions about activity reports, please contact us.
</p>

<p style="margin-bottom: 0; line-height: 1.8; color: #555;">
    <strong>Phone:</strong> 0 (344) 235 32 20<br>
    <strong>Email:</strong> info@kmtso.org.tr<br>
    <strong>Address:</strong> İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş
</p>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <style>
        .document-item {
            transition: all 0.3s ease;
        }
        
        .document-item:hover {
            background: #e9ecef !important;
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 768px) {
            .document-item {
                padding: 12px 15px !important;
            }
            
            .document-item div {
                font-size: 14px !important;
            }
        }
    </style>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
