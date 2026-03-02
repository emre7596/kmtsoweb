<?php
$pageTitle = "Eğitimler";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Eğitimler' : 'Trainings';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Eğitimler</h2>
    <p>KMTSO bünyesinde düzenlenen eğitim programlarına bu sayfadan ulaşabilirsiniz.</p>
</div>

<div class="content-block">
    <h2>Yaklaşan Eğitimler</h2>
    <div class="training-grid">
        <div class="training-card">
            <div class="training-badge">Yeni</div>
            <h3>Dış Ticaret ve Gümrük Uygulamaları</h3>
            <p>15.03.2026 • KMTSO Konferans Salonu</p>
            <div class="training-meta">
                <span>Kontenjan: 80</span>
                <span>Süre: 1 Gün</span>
            </div>
            <a class="training-link" href="#" target="_blank" rel="noopener">Başvuru Yap</a>
        </div>
        <div class="training-card">
            <div class="training-badge">Online</div>
            <h3>Dijital Dönüşüm ve E-Ticaret</h3>
            <p>28.03.2026 • Online</p>
            <div class="training-meta">
                <span>Kontenjan: 200</span>
                <span>Süre: 2 Saat</span>
            </div>
            <a class="training-link" href="#" target="_blank" rel="noopener">Başvuru Yap</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Önceki Eğitimler</h2>
    <ul class="training-list">
        <li>
            <div>
                <strong>Finansal Okuryazarlık</strong>
                <span>20.01.2026 • KMTSO Eğitim Salonu</span>
            </div>
            <a href="#" target="_blank" rel="noopener">PDF</a>
        </li>
        <li>
            <div>
                <strong>İnsan Kaynakları ve İş Hukuku</strong>
                <span>10.12.2025 • Online</span>
            </div>
            <a href="#" target="_blank" rel="noopener">Video</a>
        </li>
    </ul>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Trainings</h2>
    <p>You can find KMTSO training programs on this page.</p>
</div>

<div class="content-block">
    <h2>Upcoming Trainings</h2>
    <div class="training-grid">
        <div class="training-card">
            <div class="training-badge">New</div>
            <h3>Foreign Trade and Customs Practices</h3>
            <p>15.03.2026 • KMTSO Conference Hall</p>
            <div class="training-meta">
                <span>Quota: 80</span>
                <span>Duration: 1 Day</span>
            </div>
            <a class="training-link" href="#" target="_blank" rel="noopener">Apply</a>
        </div>
        <div class="training-card">
            <div class="training-badge">Online</div>
            <h3>Digital Transformation and E-Commerce</h3>
            <p>28.03.2026 • Online</p>
            <div class="training-meta">
                <span>Quota: 200</span>
                <span>Duration: 2 Hours</span>
            </div>
            <a class="training-link" href="#" target="_blank" rel="noopener">Apply</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Past Trainings</h2>
    <ul class="training-list">
        <li>
            <div>
                <strong>Financial Literacy</strong>
                <span>20.01.2026 • KMTSO Training Hall</span>
            </div>
            <a href="#" target="_blank" rel="noopener">PDF</a>
        </li>
        <li>
            <div>
                <strong>Human Resources and Labor Law</strong>
                <span>10.12.2025 • Online</span>
            </div>
            <a href="#" target="_blank" rel="noopener">Video</a>
        </li>
    </ul>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .training-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .training-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .training-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .training-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .training-card-container {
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
    .training-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }
    .training-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        background: #f9fafb;
        display: flex;
        flex-direction: column;
        gap: 8px;
        position: relative;
    }
    .training-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #e8f2ff;
        color: #1d4ed8;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
    }
    .training-card h3 {
        margin: 0;
        font-size: 16px;
        color: #111827;
        padding-right: 60px;
    }
    .training-card p {
        margin: 0;
        color: #6b7280;
        font-size: 13.5px;
    }
    .training-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .training-meta span {
        background: #eef2f7;
        color: #475569;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 12px;
    }
    .training-link {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 13.5px;
    }
    .training-link:hover {
        color: #0f2a3f;
    }
    .training-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 10px;
    }
    .training-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #f9fafb;
        gap: 12px;
    }
    .training-list strong {
        display: block;
        font-size: 14px;
        color: #111827;
    }
    .training-list span {
        color: #6b7280;
        font-size: 12px;
    }
    .training-list a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 13.5px;
    }
</style>

<section class="training-page">
    <div class="container">
        <div class="training-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Eğitim programlarımız, takvim ve içerik bilgileri burada yer alır.'
                    : 'Our training programs, schedules, and content details are listed here.'); ?>
            </p>
        </div>

        <div class="training-card-container">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
