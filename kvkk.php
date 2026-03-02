<?php
$pageTitle = "KVKK Aydınlatma Metni";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'KVKK Aydınlatma Metni' : 'Personal Data Protection Notice';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>1. Veri Sorumlusu</h2>
    <p>Kahramanmaraş Ticaret ve Sanayi Odası (“KMTSO”) olarak kişisel verilerinizin güvenliğine önem veriyoruz.</p>
</div>

<div class="content-block">
    <h2>2. İşlenen Kişisel Veriler</h2>
    <p>Başvuru ve iletişim süreçlerinde ad, soyad, iletişim bilgileri gibi temel kişisel veriler işlenebilir.</p>
</div>

<div class="content-block">
    <h2>3. İşleme Amaçları</h2>
    <ul class="policy-list">
        <li>Üyelik ve hizmet süreçlerinin yürütülmesi</li>
        <li>İletişim taleplerine cevap verilmesi</li>
        <li>Yasal yükümlülüklerin yerine getirilmesi</li>
    </ul>
</div>

<div class="content-block">
    <h2>4. Hukuki Sebepler</h2>
    <p>Veriler, KVKK’nın 5 ve 6. maddelerinde belirtilen hukuki sebeplere dayanılarak işlenmektedir.</p>
</div>

<div class="content-block">
    <h2>5. Haklarınız</h2>
    <p>KVKK’nın 11. maddesi kapsamında kişisel verilerinize ilişkin haklarınız bulunmaktadır:</p>
    <ul class="policy-list">
        <li>Kişisel verilerinizin işlenip işlenmediğini öğrenme</li>
        <li>İşlenmişse buna ilişkin bilgi talep etme</li>
        <li>Amacına uygun kullanılıp kullanılmadığını öğrenme</li>
        <li>Eksik veya yanlış işlenmişse düzeltilmesini isteme</li>
        <li>KVKK’da öngörülen şartlarda silinmesini veya yok edilmesini isteme</li>
    </ul>
    <p class="policy-note">Taleplerinizi yazılı olarak veya kayıtlı elektronik posta (KEP) adresimiz üzerinden iletebilirsiniz.</p>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>1. Data Controller</h2>
    <p>Kahramanmaraş Chamber of Commerce and Industry (“KMTSO”) values the protection of your personal data.</p>
</div>

<div class="content-block">
    <h2>2. Processed Personal Data</h2>
    <p>Basic identity and contact information may be processed during membership, application, and communication processes.</p>
</div>

<div class="content-block">
    <h2>3. Purposes of Processing</h2>
    <ul class="policy-list">
        <li>Managing membership and service processes</li>
        <li>Responding to communication requests</li>
        <li>Fulfilling legal obligations</li>
    </ul>
</div>

<div class="content-block">
    <h2>4. Legal Grounds</h2>
    <p>Data are processed based on the legal grounds stated in Articles 5 and 6 of the KVKK.</p>
</div>

<div class="content-block">
    <h2>5. Your Rights</h2>
    <p>You have rights regarding your personal data under Article 11 of the KVKK:</p>
    <ul class="policy-list">
        <li>Learn whether your personal data are processed</li>
        <li>Request information if processed</li>
        <li>Learn whether they are used in accordance with the purpose</li>
        <li>Request correction if incomplete or inaccurate</li>
        <li>Request deletion or destruction under the conditions set by KVKK</li>
    </ul>
    <p class="policy-note">You can submit your requests in writing or via our registered e-mail (KEP).</p>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .policy-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .policy-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .policy-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .policy-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .policy-card {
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
    .policy-list {
        margin: 0;
        padding-left: 18px;
        color: #4b5563;
        font-size: 14.5px;
        line-height: 1.7;
    }
    .policy-note {
        margin-top: 12px;
        color: #6b7280;
        font-size: 12.5px;
    }
</style>

<section class="policy-page">
    <div class="container">
        <div class="policy-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'KVKK kapsamında kişisel verilerin işlenmesine ilişkin bilgilendirme.'
                    : 'Information regarding the processing of personal data under the KVKK.'); ?>
            </p>
        </div>

        <div class="policy-card">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
