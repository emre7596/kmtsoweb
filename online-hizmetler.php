<?php
$pageTitle = "Online Hizmetler";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Online Hizmetler' : 'Online Services';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="content-block">
    <h2>Elektronik Belge ve Online Tahsilat Hizmeti</h2>
    <p>Üyelerimize en hızlı ve en kaliteli hizmeti sunabilmek amacıyla hayata geçirilen online belge talebi ve tahsilat sistemi üyelerimizin kullanımına açılmıştır.</p>
    <p>Elektronik belge sistemine sadece firma imza yetkilileri kayıt olabilir. Kayıt öncesinde firma yetkilisinin cep telefon numarasının Odamıza bildirilmesi gerekmektedir. Doğrulama kodu kayıt esnasında firma yetkilisinin cep telefonuna gönderilir.</p>
    <p>Üyelerimiz Oda faaliyetleri ile ilgili bilgi sahibi olabilmeleri amacıyla KMTSO mobil uygulamayı aktif bir şekilde kullanabilir.</p>
</div>

<div class="content-block">
    <h2>E-imzalı 7/24 Alınabilecek Belgeler</h2>
    <ul class="doc-list">
        <li>Faaliyet Belgesi</li>
        <li>Oda Kayıt Sicil Sureti</li>
        <li>Diğer belgeler zamanla sisteme eklenecektir.</li>
    </ul>
    <div class="info-note" style="margin-top: 12px;">
        Online talep edeceğiniz belgeyi seçerken yukarıdaki belge isimlerini seçiniz. Küçük harflerle yazılı olan diğer belgeler Odamıza gelerek alınabilir.
    </div>
</div>

<div class="content-block">
    <h2>Bildirim İçin</h2>
    <p>Firma Sicil No, Firma Ünvanı, Yetkili Adı Soyadı, Yetkili TC No, Yetkili e-posta ve Yetkili GSM No bilgilerinizi <strong>info@kmtso.org.tr</strong> adresimize iletiniz.</p>
</div>

<div class="content-block">
    <h2>İlgili Linkler</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">Yardım Dokümanı</a>
        <a href="#" target="_blank" rel="noopener">Online İşlem Sistemine Kayıt</a>
        <a href="#" target="_blank" rel="noopener">Online İşlem Sistemine Giriş</a>
        <a href="#" target="_blank" rel="noopener">Sisteme Kayıt Olmadan Aidat Ödeme</a>
    </div>
</div>

<div class="content-block">
    <h2>Teknik Destek</h2>
    <div class="contact-card">
        <strong>Emre OKUDUCU</strong>
        <div>Bilgi İşlem Sorumlusu</div>
        <div>0 344 235 32 20 (Dahili 123)</div>
        <div>e.okuducu@kmtso.org.tr</div>
    </div>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>Electronic Document & Online Collection Service</h2>
    <p>The online document request and collection system has been launched to provide faster and higher quality service to our members.</p>
    <p>Only authorized company signatories can register. The mobile phone number of the authorized person must be notified to the Chamber before registration. A verification code is sent during registration.</p>
    <p>Members can actively use the KMTSO mobile application to keep up with Chamber activities.</p>
</div>

<div class="content-block">
    <h2>Documents Available with E-signature 24/7</h2>
    <ul class="doc-list">
        <li>Activity Certificate</li>
        <li>Chamber Registration Certificate</li>
        <li>Other documents will be added over time.</li>
    </ul>
    <div class="info-note" style="margin-top: 12px;">
        When selecting a document online, choose the document names listed above. Other documents can be obtained by visiting the Chamber.
    </div>
</div>

<div class="content-block">
    <h2>Notification</h2>
    <p>Please send Company Registry No, Company Name, Authorized Person Name, Authorized Person ID No, Authorized Email and Authorized GSM No to <strong>info@kmtso.org.tr</strong>.</p>
</div>

<div class="content-block">
    <h2>Related Links</h2>
    <div class="link-grid">
        <a href="#" target="_blank" rel="noopener">Help Document</a>
        <a href="#" target="_blank" rel="noopener">Online System Registration</a>
        <a href="#" target="_blank" rel="noopener">Online System Login</a>
        <a href="#" target="_blank" rel="noopener">Pay Fees Without Registration</a>
    </div>
</div>

<div class="content-block">
    <h2>Technical Support</h2>
    <div class="contact-card">
        <strong>Emre OKUDUCU</strong>
        <div>IT Responsible</div>
        <div>0 344 235 32 20 (Ext. 123)</div>
        <div>e.okuducu@kmtso.org.tr</div>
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
    .contact-card {
        margin-top: 10px;
        background: #111827;
        color: #fff;
        border-radius: 12px;
        padding: 16px 18px;
        font-size: 14px;
        line-height: 1.6;
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Online belge ve tahsilat hizmetlerine ilişkin bilgiler aşağıda yer almaktadır.'
                    : 'Information about online document and collection services is listed below.'); ?>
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


