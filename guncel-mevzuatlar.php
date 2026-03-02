<?php
$pageTitle = "Güncel Mevzuatlar";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Güncel Mevzuatlar' : 'Current Legislation';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Güncel Mevzuatlar</h2>
    <p>Bu sayfada üyelerimizi ilgilendiren güncel mevzuat, yönetmelik ve tebliğlere erişebilirsiniz.</p>
</div>

<div class="content-block">
    <h2>Mevzuat Listesi</h2>
    <ul class="document-list">
        <li>
            <a href="#" target="_blank" rel="noopener">Türk Ticaret Kanunu</a>
            <span class="document-meta">Resmi Gazete: 14.02.2011</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">Vergi Usul Kanunu</a>
            <span class="document-meta">Güncelleme: 01.01.2025</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">İş Sağlığı ve Güvenliği Yönetmeliği</a>
            <span class="document-meta">Güncelleme: 15.03.2024</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">KOBİ Destekleri Uygulama Esasları</a>
            <span class="document-meta">KOSGEB</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">İhracat Mevzuatı Rehberi</a>
            <span class="document-meta">Ticaret Bakanlığı</span>
        </li>
    </ul>
    <p class="document-note">Bağlantılar yeni sekmede açılır.</p>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Current Legislation</h2>
    <p>You can access current laws, regulations, and circulars relevant to our members on this page.</p>
</div>

<div class="content-block">
    <h2>Legislation List</h2>
    <ul class="document-list">
        <li>
            <a href="#" target="_blank" rel="noopener">Turkish Commercial Code</a>
            <span class="document-meta">Official Gazette: 14.02.2011</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">Tax Procedure Law</a>
            <span class="document-meta">Update: 01.01.2025</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">Occupational Health and Safety Regulation</a>
            <span class="document-meta">Update: 15.03.2024</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">SME Supports Implementation Guide</a>
            <span class="document-meta">KOSGEB</span>
        </li>
        <li>
            <a href="#" target="_blank" rel="noopener">Export Legislation Guide</a>
            <span class="document-meta">Ministry of Trade</span>
        </li>
    </ul>
    <p class="document-note">Links open in a new tab.</p>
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
    .document-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 12px;
    }
    .document-list li {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f7f9fc;
        border: 1px solid #e2e8f0;
    }
    .document-list a {
        color: #0f2a3f;
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
    }
    .document-list a:hover {
        color: var(--primary-color);
    }
    .document-meta {
        color: #6b7280;
        font-size: 12.5px;
    }
    .document-note {
        margin-top: 12px;
        color: #6b7280;
        font-size: 12.5px;
    }
</style>

<section class="document-page">
        <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Güncel mevzuat ve düzenlemeler aşağıda listelenmiştir.'
                    : 'Current legislation and regulations are listed below.'); ?>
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


