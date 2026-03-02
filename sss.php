<?php
$pageTitle = "S.S.S.";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Sık Sorulan Sorular' : 'Frequently Asked Questions';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Sık Sorulan Sorular</h2>
    <p>En çok merak edilen konulara dair sorular ve kısa yanıtlar aşağıda yer almaktadır.</p>
</div>

<div class="faq-list">
    <div class="faq-item">
        <button class="faq-question">Üyelik işlemleri nasıl yapılır?</button>
        <div class="faq-answer">Üyelik işlemleri için gerekli evraklar ve başvuru adımları ilgili birimlerimiz tarafından paylaşılmaktadır.</div>
    </div>
    <div class="faq-item">
        <button class="faq-question">Online belge talebi nasıl yapılır?</button>
        <div class="faq-answer">Online hizmetler sayfasından sisteme kayıt olarak e-imzalı belgelerinizi talep edebilirsiniz.</div>
    </div>
    <div class="faq-item">
        <button class="faq-question">Duyuru ve etkinlikleri nereden takip edebilirim?</button>
        <div class="faq-answer">Duyurular ve Etkinlikler sayfalarından güncel içeriklere ulaşabilirsiniz.</div>
    </div>
    <div class="faq-item">
        <button class="faq-question">Belge ücretleri nerede yayınlanır?</button>
        <div class="faq-answer">Ücret bilgileri ilgili birim sayfalarında ve duyurularda paylaşılmaktadır.</div>
    </div>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Frequently Asked Questions</h2>
    <p>Below are brief answers to the most common questions.</p>
</div>

<div class="faq-list">
    <div class="faq-item">
        <button class="faq-question">How can I become a member?</button>
        <div class="faq-answer">Membership requirements and steps are shared by relevant units.</div>
    </div>
    <div class="faq-item">
        <button class="faq-question">How do I request documents online?</button>
        <div class="faq-answer">You can register on the online services page to request e-signed documents.</div>
    </div>
    <div class="faq-item">
        <button class="faq-question">Where can I follow announcements and events?</button>
        <div class="faq-answer">You can find updates on the Announcements and Events pages.</div>
    </div>
    <div class="faq-item">
        <button class="faq-question">Where are document fees listed?</button>
        <div class="faq-answer">Fees are published on relevant unit pages and announcements.</div>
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
        margin: 0;
        color: #4b5563;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .faq-list {
        display: grid;
        gap: 12px;
    }
    .faq-item {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        background: #f9fbff;
    }
    .faq-question {
        width: 100%;
        text-align: left;
        padding: 14px 16px;
        background: transparent;
        border: none;
        font-weight: 600;
        color: #111827;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .faq-question::after {
        content: "+";
        font-weight: 700;
        color: var(--primary-color);
    }
    .faq-item.open .faq-question::after {
        content: "-";
    }
    .faq-answer {
        display: none;
        padding: 0 16px 14px 16px;
        color: #4b5563;
        font-size: 14.5px;
        line-height: 1.7;
    }
    .faq-item.open .faq-answer {
        display: block;
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Sık sorulan sorular ve kısa yanıtlar.'
                    : 'Frequently asked questions and brief answers.'); ?>
            </p>
        </div>

        <div class="document-card">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.faq-question').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const item = btn.closest('.faq-item');
            item.classList.toggle('open');
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>


