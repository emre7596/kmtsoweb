<?php
$pageTitle = "Sayısal Takoğraf";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Sayısal Takoğraf' : 'Digital Tachograph';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<CONTENT_TR
<div class="content-block">
<h2>Sayısal Takoğraf</h2>
<p>Sayısal Takoğraf online başvuru işlemleri i&ccedil;in aşağıdaki bağlantıyı kullanabilirsiniz.</p>
<a class="primary-link" href="https://staum.tobb.org.tr/WEB/" target="_blank" rel="noopener">Sayısal Takoğraf Online Başvuru i&ccedil;in tıklayın</a></div>
CONTENT_TR;


$contentEn = <<<CONTENT_EN
<div class="content-block">
<h2>Digital Tachograph</h2>
<p>You can use the link below for digital tachograph online application.</p>
<a class="primary-link" href="#" target="_blank" rel="noopener">Click for Digital Tachograph Online Application</a></div>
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
    .primary-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 10px;
        background: var(--primary-color);
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
    }
    .primary-link:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(15, 42, 63, 0.15);
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Sayısal Takoğraf' : 'Sayısal Takoğraf');
                ?>
            </h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Sayısal takoğraf online başvuru bağlantısı aşağıda yer almaktadır.'
                    : 'The digital tachograph online application link is provided below.'); ?>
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