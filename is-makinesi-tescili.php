<?php
$pageTitle = "İş Makinesi Tescili";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'İş Makinesi Tescili' : 'Construction Equipment Registration';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<CONTENT_TR
<div class="content-block">
<h2>İş Makinası Tescil İşlemleri İ&ccedil;in İstenen Belgeler</h2>
<p>İş makinası tescil işlemleri i&ccedil;in istenen belgeleri aşağıdaki linkleri kullanarak bilgisayarınıza alabilirsiniz.</p>
</div>
<div class="content-block">
<h2>İndirilebilir Belgeler</h2>
<div class="link-grid"><a href="https://www.kmtso.org.tr/uploads/static/32/Is_Mak_Dilekce.doc" target="_blank" rel="noopener">İş Makinası Dilek&ccedil;e &Ouml;rneği</a> <a href="https://www.kmtso.org.tr/uploads/static/32/Is_Mak_Tescil_Gerekenler.doc" target="_blank" rel="noopener">İş Makinası Tescil Belgesi &ccedil;ıkarmak i&ccedil;in gerekenler</a> <a href="https://www.kmtso.org.tr/uploads/static/32/Is_Mak_Teknik_Belge.xls" target="_blank" rel="noopener">İş Makinası Teknik Belge</a></div>
</div>
CONTENT_TR;


$contentEn = <<<CONTENT_EN
<div class="content-block">
<h2>Required Documents for Registration</h2>
<p>You can download the required documents for construction equipment registration from the links below.</p>
</div>
<div class="content-block">
<h2>Downloadable Documents</h2>
<div class="link-grid"><a href="#" target="_blank" rel="noopener">Application Petition</a> <a href="#" target="_blank" rel="noopener">Requirements for Registration Certificate</a> <a href="#" target="_blank" rel="noopener">Technical Document</a></div>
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
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'İş Makinesi Tescili' : 'İş Makinesi Tescili');
                ?>
            </h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'İş Makinesi Tescili için gerekli belgeler aşağıda yer almaktadır.'
                    : 'Required documents for construction equipment registration are listed below.'); ?>
            </p>
        </div>

        <div class="document-card">
            <?php echo $activeContent; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>