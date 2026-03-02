<?php
$pageTitle = "KMTSO Akademi";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'KMTSO Akademi' : 'KMTSO Academy';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>KMTSO Akademi</h2>
    <p>KMTSO Akademi, üyelerimizin ve çalışanlarımızın mesleki gelişimini destekleyen eğitim programlarını sunar.</p>
</div>

<div class="content-block">
    <h2>Eğitim Takvimi</h2>
    <p>Eğitim takvimi ve başvuru bilgileri aşağıdaki tabloda paylaşılacaktır.</p>
    <div class="table-wrap">
        <table class="academy-table">
            <thead>
                <tr>
                    <th>Tarih</th>
                    <th>Eğitim</th>
                    <th>Yer</th>
                    <th>Kontenjan</th>
                    <th>Başvuru</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>15.03.2026</td>
                    <td>Dış Ticaret ve Gümrük Uygulamaları</td>
                    <td>KMTSO Konferans Salonu</td>
                    <td>80</td>
                    <td><a href="#" target="_blank" rel="noopener">Başvuru Linki</a></td>
                </tr>
                <tr>
                    <td>28.03.2026</td>
                    <td>Dijital Dönüşüm ve E-Ticaret</td>
                    <td>Online</td>
                    <td>200</td>
                    <td><a href="#" target="_blank" rel="noopener">Başvuru Linki</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="content-block">
    <h2>Gelecek Eğitimler</h2>
    <div class="academy-grid">
        <div class="academy-card-item">
            <h3>Dış Ticaret ve Gümrük Uygulamaları</h3>
            <p>15.03.2026 • KMTSO Konferans Salonu</p>
            <div class="academy-tags">
                <span>Kontenjan: 80</span>
                <span>Süre: 1 Gün</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Başvuru Yap</a>
        </div>
        <div class="academy-card-item">
            <h3>Dijital Dönüşüm ve E-Ticaret</h3>
            <p>28.03.2026 • Online</p>
            <div class="academy-tags">
                <span>Kontenjan: 200</span>
                <span>Süre: 2 Saat</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Başvuru Yap</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Önceki Eğitimler</h2>
    <div class="academy-grid">
        <div class="academy-card-item">
            <h3>Finansal Okuryazarlık</h3>
            <p>20.01.2026 • KMTSO Eğitim Salonu</p>
            <div class="academy-tags">
                <span>Katılımcı: 120</span>
                <span>Süre: 1 Gün</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Eğitim Notları (PDF)</a>
        </div>
        <div class="academy-card-item">
            <h3>İnsan Kaynakları ve İş Hukuku</h3>
            <p>10.12.2025 • Online</p>
            <div class="academy-tags">
                <span>Katılımcı: 260</span>
                <span>Süre: 2 Saat</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Eğitim Videosu</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Eğitim Materyalleri</h2>
    <ul class="media-list">
        <li>
            <div>
                <strong>Sunum Dosyası: Dış Ticaret</strong>
                <span>PDF</span>
            </div>
            <a href="#" target="_blank" rel="noopener">İndir</a>
        </li>
        <li>
            <div>
                <strong>Video Kayıt: Dijital Dönüşüm</strong>
                <span>MP4</span>
            </div>
            <a href="#" target="_blank" rel="noopener">İzle</a>
        </li>
    </ul>
</div>

<div class="content-block">
    <h2>İletişim</h2>
    <p>Detaylı bilgi için Akademi birimimizle iletişime geçebilirsiniz.</p>
    <p class="contact-note">E-posta: akademi@kmtso.org.tr | Telefon: 0344 000 00 00</p>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>KMTSO Academy</h2>
    <p>KMTSO Academy offers training programs that support the professional development of our members and staff.</p>
</div>

<div class="content-block">
    <h2>Training Calendar</h2>
    <p>The calendar and application details are shared below.</p>
    <div class="table-wrap">
        <table class="academy-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Training</th>
                    <th>Location</th>
                    <th>Quota</th>
                    <th>Application</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>15.03.2026</td>
                    <td>Foreign Trade and Customs Practices</td>
                    <td>KMTSO Conference Hall</td>
                    <td>80</td>
                    <td><a href="#" target="_blank" rel="noopener">Apply</a></td>
                </tr>
                <tr>
                    <td>28.03.2026</td>
                    <td>Digital Transformation and E-Commerce</td>
                    <td>Online</td>
                    <td>200</td>
                    <td><a href="#" target="_blank" rel="noopener">Apply</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="content-block">
    <h2>Upcoming Trainings</h2>
    <div class="academy-grid">
        <div class="academy-card-item">
            <h3>Foreign Trade and Customs Practices</h3>
            <p>15.03.2026 • KMTSO Conference Hall</p>
            <div class="academy-tags">
                <span>Quota: 80</span>
                <span>Duration: 1 Day</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Apply</a>
        </div>
        <div class="academy-card-item">
            <h3>Digital Transformation and E-Commerce</h3>
            <p>28.03.2026 • Online</p>
            <div class="academy-tags">
                <span>Quota: 200</span>
                <span>Duration: 2 Hours</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Apply</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Past Trainings</h2>
    <div class="academy-grid">
        <div class="academy-card-item">
            <h3>Financial Literacy</h3>
            <p>20.01.2026 • KMTSO Training Hall</p>
            <div class="academy-tags">
                <span>Participants: 120</span>
                <span>Duration: 1 Day</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Training Notes (PDF)</a>
        </div>
        <div class="academy-card-item">
            <h3>Human Resources and Labor Law</h3>
            <p>10.12.2025 • Online</p>
            <div class="academy-tags">
                <span>Participants: 260</span>
                <span>Duration: 2 Hours</span>
            </div>
            <a class="academy-link" href="#" target="_blank" rel="noopener">Training Video</a>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Training Materials</h2>
    <ul class="media-list">
        <li>
            <div>
                <strong>Slide Deck: Foreign Trade</strong>
                <span>PDF</span>
            </div>
            <a href="#" target="_blank" rel="noopener">Download</a>
        </li>
        <li>
            <div>
                <strong>Video Record: Digital Transformation</strong>
                <span>MP4</span>
            </div>
            <a href="#" target="_blank" rel="noopener">Watch</a>
        </li>
    </ul>
</div>

<div class="content-block">
    <h2>Contact</h2>
    <p>For details, you can reach our Academy unit.</p>
    <p class="contact-note">Email: akademi@kmtso.org.tr | Phone: +90 344 000 00 00</p>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .academy-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .academy-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .academy-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .academy-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .academy-card {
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
    .info-list {
        margin: 0;
        padding-left: 18px;
        color: #4b5563;
        font-size: 14.5px;
        line-height: 1.7;
    }
    .table-wrap {
        overflow-x: auto;
    }
    .academy-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        min-width: 620px;
    }
    .academy-table th,
    .academy-table td {
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #eef2f6;
    }
    .academy-table th {
        background: #f7f9fc;
        color: #374151;
        font-weight: 600;
    }
    .academy-table a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
    }
    .academy-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }
    .academy-card-item {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        background: #f9fafb;
    }
    .academy-card-item h3 {
        margin: 0 0 6px 0;
        font-size: 16px;
        color: #111827;
    }
    .academy-card-item p {
        margin: 0 0 10px 0;
        color: #6b7280;
        font-size: 13.5px;
    }
    .academy-tags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .academy-tags span {
        background: #eef2f7;
        color: #475569;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 12px;
    }
    .academy-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #0f2a3f;
        font-weight: 600;
        text-decoration: none;
        font-size: 13.5px;
    }
    .academy-link:hover {
        color: var(--primary-color);
    }
    .media-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 10px;
    }
    .media-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #f9fafb;
        gap: 12px;
    }
    .media-list strong {
        display: block;
        font-size: 14px;
        color: #111827;
    }
    .media-list span {
        color: #6b7280;
        font-size: 12px;
    }
    .media-list a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 13.5px;
    }
    .contact-note {
        color: #6b7280;
        font-size: 12.5px;
    }
</style>

<section class="academy-page">
    <div class="container">
        <div class="academy-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'KMTSO Akademi eğitim programları ve başvuru bilgileri.'
                    : 'KMTSO Academy training programs and application information.'); ?>
            </p>
        </div>

        <div class="academy-card">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
