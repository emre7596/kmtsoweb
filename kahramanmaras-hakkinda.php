<?php
$pageTitle = "Kahramanmaraş Hakkında";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Kahramanmaraş Hakkında' : 'About Kahramanmaraş';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="hero-grid">
    <div class="hero-card">
        <span class="icon-badge"><i class="fas fa-industry"></i></span>
        <div>
            <h3>Üretim & Sanayi</h3>
            <p>Tekstil, gıda ve sanayi üretimiyle bölgesel ekonominin lokomotifidir.</p>
        </div>
    </div>
    <div class="hero-card">
        <span class="icon-badge"><i class="fas fa-seedling"></i></span>
        <div>
            <h3>Doğa & Yaylalar</h3>
            <p>Yüksek rakımlı yaylalar ve doğal parklarla güçlü ekoturizm potansiyeli.</p>
        </div>
    </div>
    <div class="hero-card">
        <span class="icon-badge"><i class="fas fa-ice-cream"></i></span>
        <div>
            <h3>Gastronomi</h3>
            <p>Coğrafi işaretli ürünler ve zengin mutfak kültürü.</p>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Genel Bilgi</h2>
    <p>Kahramanmaraş; tarih, kültür ve sanayinin buluştuğu, zengin doğal güzellikleri ve üretim kapasitesiyle öne çıkan bir şehirdir.</p>
</div>

<div class="content-block">
    <h2>Ekonomi</h2>
    <ul class="doc-list">
        <li>Sanayi, tekstil ve gıda üretimi şehrin ekonomik omurgasını oluşturur.</li>
        <li>İhracat ve üretim kapasitesi bölgesel ölçekte güçlüdür.</li>
        <li>OSB’ler ve üretim tesisleri ile geniş istihdam alanları sunar.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Kültür & Tarih</h2>
    <ul class="doc-list">
        <li>Zengin folklor, geleneksel el sanatları ve yöresel mimari örnekleri.</li>
        <li>Tarihi yapılar ve kültürel miras alanları.</li>
        <li>Yöresel etkinlikler ve festivaller.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Doğa & Spor</h2>
    <ul class="doc-list">
        <li>Dağ yürüyüşleri, kamp ve doğa sporları için uygun alanlar.</li>
        <li>Yüksek yaylalar ve doğal parklar.</li>
        <li>Alternatif turizm ve macera sporları için çeşitli rotalar.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Gastronomi</h2>
    <ul class="doc-list">
        <li>Ünlü Kahramanmaraş dondurması ve yöresel tatlar.</li>
        <li>Et ve bakliyat ağırlıklı geleneksel yemekler.</li>
        <li>Yöresel tatlılar ve özel üretim lezzetler.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Coğrafi İşaretli Ürünler</h2>
    <div class="product-grid">
        <div class="product-card">
            <i class="fas fa-ice-cream"></i>
            <span>Kahramanmaraş Dondurması</span>
        </div>
        <div class="product-card">
            <i class="fas fa-pepper-hot"></i>
            <span>Maraş Biberi</span>
        </div>
        <div class="product-card">
            <i class="fas fa-bread-slice"></i>
            <span>Maraş Tarhanası</span>
        </div>
        <div class="product-card">
            <i class="fas fa-jar"></i>
            <span>Maraş Fıstık Ezmesi</span>
        </div>
        <div class="product-card">
            <i class="fas fa-cookie-bite"></i>
            <span>Maraş Çöreği</span>
        </div>
    </div>
    <div class="info-note" style="margin-top: 12px;">
        Coğrafi işaretli ürün listesi, resmi kaynaklara göre güncellenebilir.
    </div>
</div>

<div class="content-block">
    <h2>Öne Çıkan Alanlar</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-city"></i></div>
            <div>
                <strong>Sanayi</strong>
                <p>OSB’ler ve üretim tesisleri</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-mountain"></i></div>
            <div>
                <strong>Doğa</strong>
                <p>Yaylalar ve doğal parklar</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-landmark"></i></div>
            <div>
                <strong>Kültür</strong>
                <p>Tarihi eserler ve festivaller</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-utensils"></i></div>
            <div>
                <strong>Gastronomi</strong>
                <p>Yöresel lezzetler</p>
            </div>
        </div>
    </div>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="hero-grid">
    <div class="hero-card">
        <span class="icon-badge"><i class="fas fa-industry"></i></span>
        <div>
            <h3>Industry</h3>
            <p>Textile, food, and industrial production lead the regional economy.</p>
        </div>
    </div>
    <div class="hero-card">
        <span class="icon-badge"><i class="fas fa-seedling"></i></span>
        <div>
            <h3>Nature & Highlands</h3>
            <p>High plateaus and parks support eco-tourism.</p>
        </div>
    </div>
    <div class="hero-card">
        <span class="icon-badge"><i class="fas fa-ice-cream"></i></span>
        <div>
            <h3>Gastronomy</h3>
            <p>GI products and local cuisine.</p>
        </div>
    </div>
</div>

<div class="content-block">
    <h2>Overview</h2>
    <p>Kahramanmaraş is a city where history, culture and industry meet, with rich natural beauty and strong production capacity.</p>
</div>

<div class="content-block">
    <h2>Economy</h2>
    <ul class="doc-list">
        <li>Industry, textile and food production form the economic backbone.</li>
        <li>Export and production capacity are strong regionally.</li>
        <li>Industrial zones provide broad employment opportunities.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Culture & History</h2>
    <ul class="doc-list">
        <li>Rich folklore, traditional crafts and architectural heritage.</li>
        <li>Historical landmarks and cultural sites.</li>
        <li>Local events and festivals.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Nature & Sports</h2>
    <ul class="doc-list">
        <li>Trails for hiking, camping and outdoor sports.</li>
        <li>Highlands and natural parks.</li>
        <li>Routes for alternative tourism and adventure sports.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Gastronomy</h2>
    <ul class="doc-list">
        <li>Famous Kahramanmaraş ice cream and local flavors.</li>
        <li>Traditional dishes centered on meat and legumes.</li>
        <li>Regional desserts and specialty products.</li>
    </ul>
</div>

<div class="content-block">
    <h2>Geographical Indication Products</h2>
    <div class="product-grid">
        <div class="product-card">
            <i class="fas fa-ice-cream"></i>
            <span>Kahramanmaraş Ice Cream</span>
        </div>
        <div class="product-card">
            <i class="fas fa-pepper-hot"></i>
            <span>Maraş Pepper</span>
        </div>
        <div class="product-card">
            <i class="fas fa-bread-slice"></i>
            <span>Maraş Tarhana</span>
        </div>
        <div class="product-card">
            <i class="fas fa-jar"></i>
            <span>Maraş Pistachio Paste</span>
        </div>
        <div class="product-card">
            <i class="fas fa-cookie-bite"></i>
            <span>Maraş Pastry</span>
        </div>
    </div>
    <div class="info-note" style="margin-top: 12px;">
        The GI product list can be updated according to official sources.
    </div>
</div>

<div class="content-block">
    <h2>Highlights</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-city"></i></div>
            <div>
                <strong>Industry</strong>
                <p>Industrial zones and manufacturing</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-mountain"></i></div>
            <div>
                <strong>Nature</strong>
                <p>Highlands and natural parks</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-landmark"></i></div>
            <div>
                <strong>Culture</strong>
                <p>Heritage sites and festivals</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-utensils"></i></div>
            <div>
                <strong>Gastronomy</strong>
                <p>Local cuisine and specialties</p>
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
    .info-note {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #7c2d12;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.6;
    }
    .hero-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .hero-card {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        padding: 16px;
        box-shadow: var(--shadow-sm);
    }
    .hero-card h3 {
        margin: 0 0 6px 0;
        font-size: 16px;
        color: #111827;
    }
    .hero-card p {
        margin: 0;
        color: #5f6b7a;
        font-size: 13.5px;
        line-height: 1.6;
    }
    .icon-badge {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eef4ff;
        color: #1f4e79;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
    }
    .product-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f9fbff;
        border: 1px solid #e5e7eb;
        font-weight: 600;
        color: #1f2937;
        font-size: 13.5px;
    }
    .product-card i {
        color: var(--primary-color);
        font-size: 16px;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .stat-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #eef2f6;
    }
    .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f1f6fb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #0f2a3f;
        font-size: 16px;
        flex-shrink: 0;
    }
    @media (max-width: 991px) {
        .hero-grid {
            grid-template-columns: 1fr;
        }
        .stats-grid {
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
                    ? 'Kahramanmaraş’ın ekonomik, kültürel, doğal ve gastronomik değerleri ile coğrafi işaretli ürünleri.'
                    : 'Economic, cultural, natural and gastronomic values of Kahramanmaraş, including GI products.'); ?>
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

