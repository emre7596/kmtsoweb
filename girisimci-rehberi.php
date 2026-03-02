<?php
$pageTitle = "Girişimci Rehberi";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Girişimci Rehberi' : "Entrepreneur's Guide";
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Girişimci Rehberi</h2>
    <p>İlgili konu başlıklarını tıklayarak dosyalara erişebilirsiniz.</p>
</div>

<div class="content-block">
    <h2>İlgili Başlıklar</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">5084 Sayılı Kanun</a>
        <a href="#" target="_blank" rel="noopener">5350 Sayılı Teşvik Kanunu (Genel Tebliğ)</a>
        <a href="#" target="_blank" rel="noopener">5350 Sayılı Teşvik Kanunu (Resmi Gazete)</a>
        <a href="#" target="_blank" rel="noopener">5350 Sayılı Teşvik Kanunu Açıklaması</a>
        <a href="#" target="_blank" rel="noopener">Belirli Pamuk İpliği İthalatında Korunma Önlemi Uygulanması Hakkında Karar</a>
        <a href="#" target="_blank" rel="noopener">Dış Ticaret Müsteşarlığı Destekleri</a>
        <a href="#" target="_blank" rel="noopener">Doğrudan Yabancı Yatırımlar Kanunu</a>
        <a href="#" target="_blank" rel="noopener">Enerji desteği ile ilgili tebliğ</a>
        <a href="#" target="_blank" rel="noopener">İhracat ile ilgili web sayfaları</a>
        <a href="#" target="_blank" rel="noopener">Kırsal Kalkınma Yatırımlarının Desteklenmesi Programı</a>
        <a href="#" target="_blank" rel="noopener">Kredi Garanti Fonu</a>
        <a href="#" target="_blank" rel="noopener">Marka Tescili</a>
        <a href="#" target="_blank" rel="noopener">Ödeme Kaydedici Cihazları Kullanma Mecburiyeti</a>
        <a href="#" target="_blank" rel="noopener">Tarımsal Kredi İmkanları ve Destekleri</a>
        <a href="#" target="_blank" rel="noopener">Türk Eximbank Kredileri</a>
        <a href="#" target="_blank" rel="noopener">Türkiye Kalkınma Bankası Kredileri</a>
        <a href="#" target="_blank" rel="noopener">Yatırım Teşvik Belgesi</a>
    </div>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Entrepreneur's Guide</h2>
    <p>You can access the documents by clicking the related topics below.</p>
</div>

<div class="content-block">
    <h2>Related Topics</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">Law No. 5084</a>
        <a href="#" target="_blank" rel="noopener">Law No. 5350 (General Communiqué)</a>
        <a href="#" target="_blank" rel="noopener">Law No. 5350 (Official Gazette)</a>
        <a href="#" target="_blank" rel="noopener">Law No. 5350 Description</a>
        <a href="#" target="_blank" rel="noopener">Safeguard Measures on Cotton Yarn Imports</a>
        <a href="#" target="_blank" rel="noopener">Foreign Trade Supports</a>
        <a href="#" target="_blank" rel="noopener">Foreign Direct Investment Law</a>
        <a href="#" target="_blank" rel="noopener">Energy Support Communiqué</a>
        <a href="#" target="_blank" rel="noopener">Export-related Web Pages</a>
        <a href="#" target="_blank" rel="noopener">Rural Development Support Program</a>
        <a href="#" target="_blank" rel="noopener">Credit Guarantee Fund</a>
        <a href="#" target="_blank" rel="noopener">Trademark Registration</a>
        <a href="#" target="_blank" rel="noopener">Cash Register Device Obligation</a>
        <a href="#" target="_blank" rel="noopener">Agricultural Credit Supports</a>
        <a href="#" target="_blank" rel="noopener">Turk Eximbank Credits</a>
        <a href="#" target="_blank" rel="noopener">Türkiye Development Bank Credits</a>
        <a href="#" target="_blank" rel="noopener">Investment Incentive Certificate</a>
    </div>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .document-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .document-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .document-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .document-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .document-card {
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
    .link-grid {
        display: grid;
        gap: 10px;
    }
    .link-grid a {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #f1f6fb;
        border: 1px solid #d7e6f6;
        text-decoration: none;
        color: #0f2a3f;
        font-weight: 600;
        font-size: 13.5px;
        transition: all 0.2s ease;
    }
    .link-grid a:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Girişimcilere yönelik doküman ve kaynaklar aşağıda sunulmaktadır.'
                    : 'Documents and resources for entrepreneurs are listed below.'); ?>
            </p>
        </div>

        <div class="document-card">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>