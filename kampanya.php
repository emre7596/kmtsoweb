<?php
$pageTitle = "Kampanyalar";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Üyelere Özel Kampanyalar' : 'Member Campaigns';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Üyelere Özel Kampanyalar</h2>
    <p>Üyelerimize özel fırsat ve indirimler bu sayfada paylaşılmaktadır. Kampanyalar dönemsel olarak güncellenir.</p>
</div>

<div class="campaign-grid">
    <div class="campaign-card">
        <div class="campaign-header">
            <span class="campaign-tag">İndirim</span>
            <span class="campaign-date">31.03.2026’a kadar</span>
        </div>
        <h3>Akaryakıt İndirimi</h3>
        <p>Üyelerimize anlaşmalı istasyonlarda geçerli %10 indirim.</p>
        <a class="campaign-link" href="#" target="_blank" rel="noopener">Detaylar</a>
    </div>
    <div class="campaign-card">
        <div class="campaign-header">
            <span class="campaign-tag">Kredi</span>
            <span class="campaign-date">30.04.2026’a kadar</span>
        </div>
        <h3>İşletme Kredisi Paketi</h3>
        <p>Üyelere özel düşük faizli işletme kredisi seçenekleri.</p>
        <a class="campaign-link" href="#" target="_blank" rel="noopener">Başvuru</a>
    </div>
    <div class="campaign-card">
        <div class="campaign-header">
            <span class="campaign-tag">Eğitim</span>
            <span class="campaign-date">Sürekli</span>
        </div>
        <h3>KMTSO Akademi İndirimi</h3>
        <p>Seçili eğitim programlarında %15 indirim.</p>
        <a class="campaign-link" href="#" target="_blank" rel="noopener">Programlar</a>
    </div>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Member Campaigns</h2>
    <p>Exclusive offers and discounts for our members are listed here and updated periodically.</p>
</div>

<div class="campaign-grid">
    <div class="campaign-card">
        <div class="campaign-header">
            <span class="campaign-tag">Discount</span>
            <span class="campaign-date">Valid until 31.03.2026</span>
        </div>
        <h3>Fuel Discount</h3>
        <p>10% discount at partner stations for members.</p>
        <a class="campaign-link" href="#" target="_blank" rel="noopener">Details</a>
    </div>
    <div class="campaign-card">
        <div class="campaign-header">
            <span class="campaign-tag">Credit</span>
            <span class="campaign-date">Valid until 30.04.2026</span>
        </div>
        <h3>Business Credit Package</h3>
        <p>Low-interest business credit options for members.</p>
        <a class="campaign-link" href="#" target="_blank" rel="noopener">Apply</a>
    </div>
    <div class="campaign-card">
        <div class="campaign-header">
            <span class="campaign-tag">Training</span>
            <span class="campaign-date">Ongoing</span>
        </div>
        <h3>KMTSO Academy Discount</h3>
        <p>15% discount on selected training programs.</p>
        <a class="campaign-link" href="#" target="_blank" rel="noopener">Programs</a>
    </div>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .campaign-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .campaign-header-wrap {
        text-align: center;
        margin-bottom: 40px;
    }
    .campaign-header-wrap h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .campaign-header-wrap p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .campaign-card-container {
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
    .campaign-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 18px;
    }
    .campaign-card {
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 18px;
        background: #f9fafb;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .campaign-header {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .campaign-tag {
        background: #e8f2ff;
        color: #1d4ed8;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .campaign-date {
        color: #6b7280;
        font-size: 12px;
    }
    .campaign-card h3 {
        margin: 0;
        font-size: 16px;
        color: #111827;
    }
    .campaign-card p {
        margin: 0;
        color: #4b5563;
        font-size: 13.5px;
        line-height: 1.6;
    }
    .campaign-link {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 13.5px;
    }
    .campaign-link:hover {
        color: #0f2a3f;
    }
</style>

<section class="campaign-page">
    <div class="container">
        <div class="campaign-header-wrap">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Üyelere özel kampanyalar ve avantajlı fırsatlar burada listelenir.'
                    : 'Exclusive campaigns and offers for members are listed here.'); ?>
            </p>
        </div>

        <div class="campaign-card-container">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
