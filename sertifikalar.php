<?php
$pageTitle = "Sertifikalar";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Sertifikalar' : 'Certificates';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Sertifikalar</h2>
    <p>KMTSO tarafından verilen sertifikalara ve doğrulama bilgilerine bu sayfadan ulaşabilirsiniz.</p>
</div>

<div class="content-block">
    <h2>Güncel Sertifikalar</h2>
    <div class="certificate-grid">
        <div class="certificate-card">
            <h3>ISO 9001:2015 Kalite Yönetim Sistemi</h3>
            <p>Geçerlilik: 01.01.2024 - 01.01.2027</p>
            <a class="certificate-link" href="#" target="_blank" rel="noopener">PDF İndir</a>
        </div>
        <div class="certificate-card">
            <h3>ISO 14001 Çevre Yönetim Sistemi</h3>
            <p>Geçerlilik: 01.06.2023 - 01.06.2026</p>
            <a class="certificate-link" href="#" target="_blank" rel="noopener">PDF İndir</a>
        </div>
        <div class="certificate-card">
            <h3>ISO 27001 Bilgi Güvenliği</h3>
            <p>Geçerlilik: 15.09.2023 - 15.09.2026</p>
            <a class="certificate-link" href="#" target="_blank" rel="noopener">PDF İndir</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Sertifika Doğrulama</h2>
    <p>Sertifika doğrulama talepleriniz için lütfen ilgili birimimizle iletişime geçiniz.</p>
    <p class="contact-note">E-posta: kalite@kmtso.org.tr | Telefon: 0344 000 00 00</p>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Certificates</h2>
    <p>You can access KMTSO certificates and verification information on this page.</p>
</div>

<div class="content-block">
    <h2>Active Certificates</h2>
    <div class="certificate-grid">
        <div class="certificate-card">
            <h3>ISO 9001:2015 Quality Management System</h3>
            <p>Validity: 01.01.2024 - 01.01.2027</p>
            <a class="certificate-link" href="#" target="_blank" rel="noopener">Download PDF</a>
        </div>
        <div class="certificate-card">
            <h3>ISO 14001 Environmental Management System</h3>
            <p>Validity: 01.06.2023 - 01.06.2026</p>
            <a class="certificate-link" href="#" target="_blank" rel="noopener">Download PDF</a>
        </div>
        <div class="certificate-card">
            <h3>ISO 27001 Information Security</h3>
            <p>Validity: 15.09.2023 - 15.09.2026</p>
            <a class="certificate-link" href="#" target="_blank" rel="noopener">Download PDF</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Certificate Verification</h2>
    <p>For certificate verification requests, please contact our relevant unit.</p>
    <p class="contact-note">Email: kalite@kmtso.org.tr | Phone: +90 344 000 00 00</p>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .certificate-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .certificate-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .certificate-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .certificate-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .certificate-card-container {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-md);
        padding: 32px;
        border: 1px solid #eef2f6;
    }
    .content-block {
        margin-bottom: 26px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eef2f6;
    }
    .content-block:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: 0;
    }
    .content-block h2 {
        margin: 0 0 12px 0;
        font-size: 20px;
        color: #111827;
    }
    .content-block p {
        margin: 0 0 12px 0;
        color: #4b5563;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .certificate-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }
    .certificate-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        background: #f9fafb;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .certificate-card h3 {
        margin: 0;
        font-size: 16px;
        color: #111827;
    }
    .certificate-card p {
        margin: 0;
        color: #6b7280;
        font-size: 13.5px;
    }
    .certificate-link {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 13.5px;
    }
    .certificate-link:hover {
        color: #0f2a3f;
    }
    .contact-note {
        color: #6b7280;
        font-size: 12.5px;
    }
</style>

<section class="certificate-page">
    <div class="container">
        <div class="certificate-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Sertifikalarımız ve doğrulama bilgileri burada yer alır.'
                    : 'Our certificates and verification information are listed here.'); ?>
            </p>
        </div>

        <div class="certificate-card-container">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
