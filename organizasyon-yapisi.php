<?php
$pageTitle = "Organizasyon Yapısı";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Get organization chart image from settings
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'organization_chart_image'");
$stmt->execute();
$orgChartImage = $stmt->fetchColumn();
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php echo htmlspecialchars($currentLang === 'tr' ? 'Organizasyon Yapısı' : 'Organizational Structure'); ?>
            </h1>
            
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php if (empty($orgChartImage)): ?>
                    <div style="text-align: center; padding: 60px 20px; color: #999;">
                        <i class="fas fa-sitemap" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                        <p style="font-size: 18px;">
                            <?php echo $currentLang === 'tr' ? 'Organizasyon yapısı resmi henüz yüklenmemiş.' : 'Organizational structure image has not been uploaded yet.'; ?>
                        </p>
                        <p style="font-size: 14px; color: #999; margin-top: 10px;">
                            <?php echo $currentLang === 'tr' ? 'Lütfen admin panelinden organizasyon yapısı resmini yükleyin.' : 'Please upload the organizational structure image from the admin panel.'; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div style="text-align: center;">
                        <img src="<?php echo htmlspecialchars($orgChartImage); ?>" 
                             alt="<?php echo $currentLang === 'tr' ? 'Organizasyon Yapısı' : 'Organizational Structure'; ?>"
                             style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
