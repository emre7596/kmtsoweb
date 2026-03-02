<?php
// Get settings from database
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/translations.php';
$pdo = getDBConnection();

$settings = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
$settingsData = $stmt->fetchAll();
foreach ($settingsData as $setting) {
    $settings[$setting['setting_key']] = $setting['setting_value'];
}

// Get language-specific settings
$currentLang = getLanguage();
$siteAddress = $settings['site_address_' . $currentLang] ?? ($settings['site_address'] ?? 'İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş');
$sitePhone = $settings['site_phone'] ?? '03442353220';
$siteEmail = $settings['site_email'] ?? 'info@kmtso.org.tr';
$siteKep = $settings['site_kep'] ?? 'kmtso@hs01.kep.tr';
$pageViews = isset($settings['page_views']) ? number_format((int)$settings['page_views'], 0, ',', '.') : '0';

// Get current page view count
$currentPageUrl = $_SERVER['REQUEST_URI'];
// Remove query string
$currentPageUrl = strtok($currentPageUrl, '?');
// Remove leading slash if exists
$currentPageUrl = ltrim($currentPageUrl, '/');
// If empty, set to index
if (empty($currentPageUrl) || $currentPageUrl === '/') {
    $currentPageUrl = 'index.php';
}

$currentPageViews = 0;
try {
    $stmt = $pdo->prepare("SELECT views FROM page_views WHERE page_url = :page_url");
    $stmt->execute([':page_url' => '/' . $currentPageUrl]);
    $pageViewResult = $stmt->fetch();
    if ($pageViewResult) {
        $currentPageViews = (int)$pageViewResult['views'];
    }
} catch (Exception $e) {
    // Table might not exist yet
    $currentPageViews = 0;
}
?>
<!-- Footer -->
<?php
// Get footer background image
$footerBg = $settings['footer_background_image'] ?? '';
$footerBgStyle = '';
if ($footerBg) {
    $siteUrl = defined('SITE_URL') ? SITE_URL : 'http://localhost/kmtsowebphp';
    $bgUrl = (strpos($footerBg, 'http') === 0) ? $footerBg : $siteUrl . '/' . ltrim($footerBg, '/');
    $footerBgStyle = 'background-image: url(\'' . htmlspecialchars($bgUrl, ENT_QUOTES) . '\') !important; background-size: cover !important; background-position: center !important; background-repeat: no-repeat !important; background-attachment: fixed !important;';
}
?>
<footer class="footer" <?php if ($footerBgStyle): ?>style="<?php echo $footerBgStyle; ?>"<?php endif; ?>>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4><?php echo t('iletisim_baslik'); ?></h4>
                <p><i class="fas fa-map-marker-alt"></i> <span id="footerAddress"><?php echo htmlspecialchars($siteAddress); ?></span></p>
                <p><i class="fas fa-phone"></i> <a href="tel:<?php echo htmlspecialchars($sitePhone); ?>" id="footerPhone"><?php echo htmlspecialchars($sitePhone); ?></a></p>
                <p><i class="fas fa-envelope"></i> <a href="mailto:<?php echo htmlspecialchars($siteEmail); ?>" id="footerEmail"><?php echo htmlspecialchars($siteEmail); ?></a></p>
                <p><i class="fas fa-envelope"></i> <?php echo t('kep'); ?>: <span id="footerKep"><?php echo htmlspecialchars($siteKep); ?></span></p>
            </div>
            <div class="footer-section">
                <h4><?php echo t('kisa_yollar'); ?></h4>
                <ul>
                    <li><a href="aylik-bulten.html"><?php echo t('aylik_ekonomi_bulteni'); ?></a></li>
                    <li><a href="stratejik-plan.html"><?php echo t('stratejik_plan'); ?></a></li>
                    <li><a href="faaliyet-raporu.html"><?php echo t('faaliyet_raporu'); ?></a></li>
                    <li><a href="guncel-mevzuatlar.html"><?php echo t('guncel_mevzuatlar'); ?></a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4><?php echo t('iletisime_gec'); ?></h4>
                <p id="footerContactPhone"><?php echo htmlspecialchars($sitePhone); ?></p>
                <p id="footerContactEmail"><?php echo htmlspecialchars($siteEmail); ?></p>
                <div class="newsletter">
                    <h5><?php echo t('biz_ulasalim'); ?></h5>
                    <p><?php echo t('biz_ulasalim_aciklama'); ?></p>
                    <form class="newsletter-form" id="newsletterForm">
                        <input type="email" placeholder="<?php echo t('eposta_adresiniz'); ?>" required>
                        <button type="submit"><?php echo t('gonder'); ?></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>
                <?php echo t('sayfa_goruntulenme'); ?> : 
                <span id="pageViews"><?php echo $pageViews; ?></span>
                <?php if ($currentPageViews > 0): ?>
                    | <?php echo t('bu_sayfa'); ?>: <span id="currentPageViews" data-page-url="<?php echo htmlspecialchars($currentPageUrl); ?>"><?php echo number_format($currentPageViews, 0, ',', '.'); ?></span>
                <?php endif; ?>
            </p>
        </div>
    </div>
</footer>

<div id="aiChatWidget" class="ai-chat-widget">
    <button id="aiChatToggle" class="ai-chat-toggle" aria-label="KMTSO Yapay Zeka Sohbet">
        <i class="fas fa-robot"></i>
        <span>KMTSO AI</span>
    </button>
    <div id="aiChatPanel" class="ai-chat-panel">
        <div class="ai-chat-header">
            <div>
                <strong>KMTSO Yapay Zeka</strong>
                <span>KMTSO içeriklerinden yanıtlar</span>
            </div>
            <button id="aiChatClose" class="ai-chat-close" aria-label="Kapat">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="aiChatMessages" class="ai-chat-messages">
            <div class="ai-message bot">
                <div class="ai-bubble">Merhaba! KMTSO içeriklerinden sorularını yanıtlayabilirim. Nasıl yardımcı olayım?</div>
            </div>
        </div>
        <form id="aiChatForm" class="ai-chat-form">
            <input id="aiChatInput" type="text" placeholder="Sorunuzu yazın..." autocomplete="off" />
            <button type="submit" aria-label="Gönder">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

