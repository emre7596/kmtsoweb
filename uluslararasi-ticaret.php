<?php
$pageTitle = "Uluslararası Ticaret";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Uluslararası Ticaret' : 'International Trade';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>KMTSO Uluslararası Ticaret</h2>
    <div class="contact-card">
        <strong>İletişim</strong>
        <div>Tel: 0 344 235 32 20 (Dahili 162)</div>
        <div>E-Posta: ihracatdestek@kmtso.org.tr / dti@kmtso.org.tr</div>
    </div>
</div>

<div class="content-block">
    <h2>KMTSO Uluslararası Ticaret Birimi Görev/Yetkileri</h2>
    <ul class="doc-list">
        <li>Üyelerin dış ticaret konularındaki soru ve sorunları hakkında çalışma yapmak.</li>
        <li>Yurtdışından gelen talepleri üyelere iletmek ve geri dönüşleri takip etmek.</li>
        <li>Dış ticaret konusunda eğitim toplantıları düzenlemek.</li>
        <li>Üyelerin yabancı dil ve internet erişimi gibi konulardaki taleplerine destek olmak.</li>
        <li>Dış ticaret kurumlarının faaliyetleri hakkında üyeleri bilgilendirmek.</li>
        <li>Yurtdışı fuar katılım organizasyonları ve destekleri konusunda yönlendirmek.</li>
        <li>İthalatta üyeleri korumaya yönelik tedbirler için kurumlarla irtibat kurmak.</li>
        <li>Dış ticaret mevzuatı ve uygulamaları konusunda duyuru ve danışmanlık yapmak.</li>
        <li>AB projelerinde görev almak.</li>
        <li>Yabancı ülke ticaret müşavirlerinin ziyaretlerini organize etmek.</li>
        <li>İhracata yeni başlayanları yönlendirmek.</li>
        <li>İhracat kredileri ve destekleri konusunda yol göstermek.</li>
        <li>Dış ticaret istatistik raporları hazırlamak.</li>
        <li>Pazar stratejileri ve hedef pazar araştırmaları yapmak.</li>
        <li>Ticaret heyetleri ve iş ziyaretleri organizasyonları yapmak.</li>
        <li>TOBB ve diğer kurumlar için dış ticaret görüşleri oluşturmak.</li>
        <li>İhracatçı sayısını artırmaya yönelik çalışmalar yapmak.</li>
        <li>Risk ve rakip analizi yapmak.</li>
        <li>Hedef müşteri tespiti yapmak.</li>
        <li>Genel Sekreterlik tarafından verilecek görevleri yerine getirmek.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Dış Ticaret Pazar Araştırmaları</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">Almanya – Ocak 2024</a>
        <a href="#" target="_blank" rel="noopener">Azerbaycan – Mart 2024</a>
        <a href="#" target="_blank" rel="noopener">Fas – Nisan 2024</a>
        <a href="#" target="_blank" rel="noopener">Belarus – Aralık 2023</a>
        <a href="#" target="_blank" rel="noopener">KMTSO Kahramanmaraş İhracat Rakamları Özeti – 2023</a>
        <a href="#" target="_blank" rel="noopener">KMTSO Kahramanmaraş İhracat Rakamları Özeti – Temmuz 2024</a>
        <a href="#" target="_blank" rel="noopener">Pazar Araştırması Raporu (2021 – Tişört)</a>
    </div>
</div>

<div class="content-block">
    <h2>İlgili Linkler</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">Akdeniz İhracatçı Birlikleri</a>
        <a href="#" target="_blank" rel="noopener">Dış Ekonomik İlişkiler Kurulu</a>
        <a href="#" target="_blank" rel="noopener">Dış Ticaret Müsteşarlığı</a>
        <a href="#" target="_blank" rel="noopener">Güneydoğu Anadolu İhracatçı Birlikleri</a>
        <a href="#" target="_blank" rel="noopener">İhracatı Geliştirme Merkezi</a>
        <a href="#" target="_blank" rel="noopener">İstanbul Maden ve Metaller İhracatçı Birlikleri</a>
        <a href="#" target="_blank" rel="noopener">İstanbul Tekstil ve Konfeksiyon İhracatçı Birlikleri</a>
        <a href="#" target="_blank" rel="noopener">Orta Anadolu İhracatçı Birlikleri</a>
        <a href="#" target="_blank" rel="noopener">T.C. Başbakanlık Gümrük Müsteşarlığı</a>
        <a href="#" target="_blank" rel="noopener">T.C. Dışişleri Bakanlığı</a>
        <a href="#" target="_blank" rel="noopener">Türk Eximbank</a>
        <a href="#" target="_blank" rel="noopener">Türkiye İhracatçılar Meclisi</a>
        <a href="#" target="_blank" rel="noopener">T.C.M.B. Günlük Döviz Kurları</a>
    </div>
</div>

<div class="content-block">
    <h2>Görevli Personeller</h2>
    <div class="staff-grid">
        <div class="staff-card">
            <img src="https://i0.wp.com/www.kmtso.org.tr/wp-content/uploads/2023/11/w05-tolga-temizyurek.jpg?resize=300%2C271&ssl=1" alt="Tolga Temizyürek" loading="lazy">
            <div class="staff-info">
                <strong>Tolga Temizyürek</strong>
                <div>Uluslararası Ticaret Müdürü</div>
                <div>Tel: 0 344 235 32 20 (162)</div>
                <div>E-Posta: tolga@kmtso.org.tr</div>
            </div>
        </div>
        <div class="staff-card">
            <img src="https://i0.wp.com/www.kmtso.org.tr/wp-content/uploads/2023/11/w13-mustafa-sariturk.jpeg?resize=300%2C270&ssl=1" alt="Mustafa Sarıtürk" loading="lazy">
            <div class="staff-info">
                <strong>Mustafa Sarıtürk</strong>
                <div>Uluslararası Ticaret Uzmanı</div>
                <div>Tel: 0 344 235 32 20 (162)</div>
                <div>E-Posta: m.sariturk@kmtso.org.tr</div>
            </div>
        </div>
    </div>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>KMTSO International Trade</h2>
    <div class="contact-card">
        <strong>Contact</strong>
        <div>Tel: 0 344 235 32 20 (Ext. 162)</div>
        <div>E-Mail: ihracatdestek@kmtso.org.tr / dti@kmtso.org.tr</div>
    </div>
</div>

<div class="content-block">
    <h2>Unit Responsibilities</h2>
    <ul class="doc-list">
        <li>Addressing members' international trade issues and inquiries.</li>
        <li>Sharing overseas trade requests with members and tracking responses.</li>
        <li>Organizing trainings, seminars, and conferences on foreign trade.</li>
        <li>Supporting members on language and internet access needs.</li>
        <li>Informing members about related institutions and their services.</li>
        <li>Coordinating international fair participation and state supports.</li>
        <li>Taking measures to protect members during import procedures.</li>
        <li>Providing guidance on trade regulations and practices.</li>
        <li>Participating in EU projects.</li>
        <li>Organizing visits by foreign trade counselors.</li>
        <li>Guiding new exporters and encouraging export activity.</li>
        <li>Providing export credit and incentive guidance.</li>
        <li>Preparing foreign trade statistics reports.</li>
        <li>Conducting market strategy and target market research.</li>
        <li>Organizing trade delegations and business visits.</li>
        <li>Preparing chamber opinions for TOBB and other institutions.</li>
        <li>Increasing the number of exporters.</li>
        <li>Conducting risk and competitor analysis.</li>
        <li>Identifying target customers.</li>
        <li>Performing tasks assigned by the General Secretariat.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Market Research Reports</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">Germany – Jan 2024</a>
        <a href="#" target="_blank" rel="noopener">Azerbaijan – Mar 2024</a>
        <a href="#" target="_blank" rel="noopener">Morocco – Apr 2024</a>
        <a href="#" target="_blank" rel="noopener">Belarus – Dec 2023</a>
        <a href="#" target="_blank" rel="noopener">Kahramanmaraş Export Figures Summary – 2023</a>
        <a href="#" target="_blank" rel="noopener">Kahramanmaraş Export Figures Summary – July 2024</a>
        <a href="#" target="_blank" rel="noopener">Market Research Report (2021 – T-Shirt)</a>
    </div>
</div>

<div class="content-block">
    <h2>Related Links</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">Mediterranean Exporters' Associations</a>
        <a href="#" target="_blank" rel="noopener">Foreign Economic Relations Board</a>
        <a href="#" target="_blank" rel="noopener">Undersecretariat of Foreign Trade</a>
        <a href="#" target="_blank" rel="noopener">Southeastern Anatolian Exporters' Associations</a>
        <a href="#" target="_blank" rel="noopener">Export Development Center</a>
        <a href="#" target="_blank" rel="noopener">Istanbul Minerals and Metals Exporters' Associations</a>
        <a href="#" target="_blank" rel="noopener">Istanbul Textile and Apparel Exporters' Associations</a>
        <a href="#" target="_blank" rel="noopener">Central Anatolian Exporters' Associations</a>
        <a href="#" target="_blank" rel="noopener">Republic of Türkiye Ministry of Customs</a>
        <a href="#" target="_blank" rel="noopener">Republic of Türkiye Ministry of Foreign Affairs</a>
        <a href="#" target="_blank" rel="noopener">Türk Eximbank</a>
        <a href="#" target="_blank" rel="noopener">Turkish Exporters Assembly</a>
        <a href="#" target="_blank" rel="noopener">CBRT Daily Exchange Rates</a>
    </div>
</div>

<div class="content-block">
    <h2>Staff</h2>
    <div class="staff-grid">
        <div class="staff-card">
            <img src="https://i0.wp.com/www.kmtso.org.tr/wp-content/uploads/2023/11/w05-tolga-temizyurek.jpg?resize=300%2C271&ssl=1" alt="Tolga Temizyurek" loading="lazy">
            <div class="staff-info">
                <strong>Tolga Temizyurek</strong>
                <div>International Trade Manager</div>
                <div>Tel: 0 344 235 32 20 (Ext. 162)</div>
                <div>E-Mail: tolga@kmtso.org.tr</div>
            </div>
        </div>
        <div class="staff-card">
            <img src="https://i0.wp.com/www.kmtso.org.tr/wp-content/uploads/2023/11/w13-mustafa-sariturk.jpeg?resize=300%2C270&ssl=1" alt="Mustafa Sariturk" loading="lazy">
            <div class="staff-info">
                <strong>Mustafa Sariturk</strong>
                <div>International Trade Specialist</div>
                <div>Tel: 0 344 235 32 20 (Ext. 162)</div>
                <div>E-Mail: m.sariturk@kmtso.org.tr</div>
            </div>
        </div>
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
    .content-block h3 {
        margin: 12px 0 8px 0;
        font-size: 16px;
        color: #111827;
    }
    .content-block p {
        margin: 0 0 12px 0;
        color: #4b5563;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .doc-list {
        list-style: none;
        padding: 0;
        margin: 10px 0 0 0;
        display: grid;
        gap: 10px;
    }
    .doc-list li {
        background: #f9fbff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13.5px;
        color: #1f2937;
        font-weight: 600;
        line-height: 1.6;
    }
    .contact-card {
        margin-top: 12px;
        background: #111827;
        color: #fff;
        border-radius: 12px;
        padding: 16px 18px;
        font-size: 14px;
        line-height: 1.6;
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
    .staff-grid {
        display: grid;
        gap: 16px;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    }
    .staff-card {
        display: grid;
        grid-template-columns: 80px 1fr;
        gap: 14px;
        padding: 14px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        background: #f9fbff;
        align-items: center;
    }
    .staff-card img {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
    }
    .staff-info strong {
        display: block;
        margin-bottom: 4px;
        color: #111827;
    }
    @media (max-width: 640px) {
        .staff-card {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .staff-card img {
            margin: 0 auto;
        }
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Uluslararası Ticaret birimi görevleri, raporlar ve ilgili bağlantılar aşağıda sunulmuştur.'
                    : 'International Trade unit duties, reports and related links are listed below.'); ?>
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