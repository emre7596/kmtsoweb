<?php
$pageTitle = "TSE";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'TSE' : 'TSE';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Türk Standardları Enstitüsü Kahramanmaraş Temsilciliğinde</h2>
    <ul class="doc-list">
        <li>TSE Belgesi</li>
        <li>Hizmet Yeri Yeterlilik Belgesi Yenileme Müracaatı</li>
        <li>Standard Satış</li>
        <li>Başvuru Formu ve Müracaat Kabul işlemleri yapılmaktadır.</li>
    </ul>
    <div class="contact-card">
        <strong>İletişim</strong>
        <div>Tel: 0 344 235 29 70</div>
        <div>Faks: 0 344 235 29 71</div>
    </div>
</div>

<div class="content-block">
    <h2>TSE'nin Kuruluşu</h2>
    <p>Türk Standardları Enstitüsü; her türlü madde ve mamüller ile usul ve hizmet standardlarını yapmak amacıyla 18.11.1960 tarih ve 132 sayılı kanunla kurulmuştur. Enstitünün ilgili olduğu bakanlık Sanayi ve Ticaret Bakanlığıdır. Enstitü, tüzel kişiliği haiz, özel hukuk hükümlerine göre yönetilen bir kamu kurumudur. Yalnız Türk Standardları Enstitüsü tarafından kabul edilen standardlar Türk Standardı adını alır. Mecburi kılınan standardlar Resmi Gazete’de yayımlanır.</p>
</div>

<div class="content-block">
    <h2>TSE'nin Görevleri</h2>
    <ul class="doc-list">
        <li>Her türlü standardı hazırlamak ve hazırlatmak.</li>
        <li>Standardları tetkik etmek, uygun bulduğu takdirde Türk Standardları olarak kabul etmek.</li>
        <li>Kabul edilen standardları yayımlamak ve uygulanmalarını teşvik etmek.</li>
        <li>Kamu ve özel sektörün talebi üzerine standardları veya projelerini hazırlamak ve görüş bildirmek.</li>
        <li>Standardlar konusunda teknik incelemeler yapmak ve uluslararası kuruluşlarla işbirliği kurmak.</li>
        <li>Standardlarla ilgili araştırmalar yapmak, laboratuvarlar kurmak ve rapor vermek.</li>
        <li>Standardlara uygun ve kaliteli üretimi teşvik edecek çalışmalar yapmak.</li>
        <li>Metroloji ve kalibrasyon alanında araştırma ve geliştirme yapmak.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Misyon</h2>
    <p>Ülkemizin rekabet gücünü artırmak, ulusal ve uluslararası düzeyde ticaretini kolaylaştırmak ve toplumun yaşam düzeyini yükseltmek için; standardizasyon, uygunluk değerlendirme, deney ve kalibrasyon faaliyetlerini tarafsız, bağımsız, etkin ve güvenilir olarak sağlamaktır.</p>
</div>

<div class="content-block">
    <h2>Vizyon</h2>
    <p>Hizmetlerimizde; ulusal, bölgesel ve uluslararası alanda tercih edilen, yönlendirici ve lider bir kuruluş olmak.</p>
</div>

<div class="content-block">
    <h2>Standardizasyonun Sağladığı Faydalar</h2>
    <div class="two-col">
        <div>
            <h3>Üreticiye Faydaları</h3>
            <ul class="doc-list">
                <li>Üretimin planlı yapılmasına yardımcı olur.</li>
                <li>Uygun kalite ve seri imalata imkan sağlar.</li>
                <li>Kayıp ve artıkları azaltır.</li>
                <li>Verimliliği artırır.</li>
                <li>Depolama ve taşımayı kolaylaştırır.</li>
                <li>Maliyeti düşürür.</li>
            </ul>
        </div>
        <div>
            <h3>Ekonomiye Faydaları</h3>
            <ul class="doc-list">
                <li>Kaliteyi teşvik eder.</li>
                <li>Sanayiyi hedeflere yöneltir.</li>
                <li>Arz ve talebin dengelenmesine yardımcı olur.</li>
                <li>İhracatta ve ithalatta üstünlük sağlar.</li>
                <li>Rekabeti geliştirir.</li>
                <li>Kötü malı piyasadan siler.</li>
            </ul>
        </div>
    </div>
    <div style="margin-top: 20px;">
        <h3>Tüketiciye Faydaları</h3>
        <ul class="doc-list">
            <li>Can ve mal güvenliğini korur.</li>
            <li>Karşılaştırma ve seçim kolaylığı sağlar.</li>
            <li>Fiyat ve kalite yönünden aldanmaları önler.</li>
            <li>Ucuzluğa yol açar.</li>
            <li>Ruh sağlığını korur, stresi azaltır.</li>
            <li>Tüketicinin bilinçlenmesini sağlar.</li>
        </ul>
    </div>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Kahramanmaraş TSE Representation Office</h2>
    <ul class="doc-list">
        <li>TSE Certificate</li>
        <li>Service Place Competency Certificate Renewal Application</li>
        <li>Standard Sales</li>
        <li>Application form acceptance and application processing are provided.</li>
    </ul>
    <div class="contact-card">
        <strong>Contact</strong>
        <div>Tel: 0 344 235 29 70</div>
        <div>Fax: 0 344 235 29 71</div>
    </div>
</div>

<div class="content-block">
    <h2>Establishment</h2>
    <p>The Turkish Standards Institution was founded on 18.11.1960 with Law No. 132 to establish standards for goods, procedures and services. It is a public institution governed by private law, under the Ministry of Industry and Trade.</p>
</div>

<div class="content-block">
    <h2>Responsibilities</h2>
    <ul class="doc-list">
        <li>Preparing standards and having them prepared.</li>
        <li>Reviewing standards and accepting them as Turkish Standards when appropriate.</li>
        <li>Publishing standards and encouraging their implementation.</li>
        <li>Preparing standards/projects upon public and private sector request.</li>
        <li>Conducting technical research and international cooperation.</li>
        <li>Establishing labs and reporting for standard compliance.</li>
        <li>Promoting quality production and certification.</li>
        <li>Research in metrology and calibration.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Mission</h2>
    <p>To increase competitiveness, facilitate trade, and improve living standards through impartial and reliable standardization, conformity assessment, testing and calibration services.</p>
</div>

<div class="content-block">
    <h2>Vision</h2>
    <p>To be a preferred, guiding and leading organization at national, regional and international levels.</p>
</div>

<div class="content-block">
    <h2>Benefits of Standardization</h2>
    <div class="two-col">
        <div>
            <h3>For Producers</h3>
            <ul class="doc-list">
                <li>Helps planned production.</li>
                <li>Enables consistent quality and mass production.</li>
                <li>Reduces losses and waste.</li>
                <li>Increases efficiency.</li>
                <li>Facilitates storage and transport.</li>
                <li>Reduces costs.</li>
            </ul>
        </div>
        <div>
            <h3>For the Economy</h3>
            <ul class="doc-list">
                <li>Encourages quality.</li>
                <li>Guides industry to targets.</li>
                <li>Balances supply and demand.</li>
                <li>Improves trade competitiveness.</li>
                <li>Develops competition.</li>
                <li>Eliminates poor-quality products.</li>
            </ul>
        </div>
    </div>
    <div style="margin-top: 20px;">
        <h3>For Consumers</h3>
        <ul class="doc-list">
            <li>Protects life and property safety.</li>
            <li>Enables easier comparison and selection.</li>
            <li>Prevents price/quality deception.</li>
            <li>Leads to affordability.</li>
            <li>Supports well-being.</li>
            <li>Raises consumer awareness.</li>
        </ul>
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
    .two-col {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    @media (max-width: 991px) {
        .two-col {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'TSE hizmetleri, görevleri ve standardizasyonun faydaları hakkında bilgiler aşağıda yer almaktadır.'
                    : 'Information about TSE services, responsibilities and benefits of standardization is provided below.'); ?>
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