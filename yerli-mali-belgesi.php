<?php
$pageTitle = "Yerli Malı Belgesi";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Yerli Malı Belgesi' : 'Domestic Product Certificate';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<CONTENT_TR
<div class="content-block">
<h2>Genel Bilgi</h2>
<p>Yerli Malı Belgesi başvurusu i&ccedil;in gerekli belgeleri aşağıdaki bağlantılardan indirebilirsiniz. Başvuru s&uuml;recinde &uuml;cret bilgileri ve banka hesapları &uuml;zerinden &ouml;deme yapılacaktır.</p>
</div>
<div class="content-block">
<h2>İndirilebilir Belgeler</h2>
<div class="link-grid"><a href="https://www.kmtso.org.tr/wp-content/uploads/2022/11/20220630-YerliMaliBelgesiEsaslar.pdf" target="_blank" rel="noopener">TOBB Yerli Malı Belgesinin D&uuml;zenlenmesine İlişkin Uygulama Esasları</a> <a href="https://www.kmtso.org.tr/wp-content/uploads/2022/09/Yerli-Mali-Belgesi-Basvuru-Dilekcesi.docx" target="_blank" rel="noopener">Yerli Malı Belgesi Başvuru Dilek&ccedil;esi</a> <a href="https://www.kmtso.org.tr/wp-content/uploads/2022/09/Yerli-Mali-Belgesi-icinTaahhutname.pdf" target="_blank" rel="noopener">Yerli Malı Belgesi İ&ccedil;in Taahh&uuml;tname</a> <a href="https://www.kmtso.org.tr/wp-content/uploads/2022/09/Katki-Orani-Hesap-Cetveli.xlsx" target="_blank" rel="noopener">Yerli Katkı Oranı Hesap Cetveli</a> <a href="https://www.kmtso.org.tr/wp-content/uploads/2022/11/Mali-veri-inceleme-izni.pdf.docx" target="_blank" rel="noopener">Mali Veri İnceleme İzni</a> <a href="https://www.kmtso.org.tr/wp-content/uploads/2022/11/Yerli-Katki-Orani-Hesap-Cetveli-Icin-Dikkat-edilecek-Hususlar.pdf" target="_blank" rel="noopener">Yerli Katkı Oranı Hesap Cetveli İ&ccedil;in Dikkat Edilecek Hususlar</a></div>
</div>
<div class="content-block">
<h2>&Uuml;cret Bilgileri</h2>
<div class="info-note"><strong>Not:</strong> Her bir &uuml;r&uuml;n i&ccedil;in 1.350 TL &uuml;cret, aşağıdaki TOBB hesaplarından herhangi birine yatırılacaktır. A&ccedil;ıklama kısmına firma bilgisi ve &ldquo;yerli malı belgesi i&ccedil;in&rdquo; ifadesi yazılmalı, dekontun bir n&uuml;shası başvuru evraklarına eklenmelidir.</div>
</div>
<div class="content-block">
<h2>TOBB Kapasite Hesapları</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Para Cinsi</th>
<th>Hesap Adı</th>
<th>Şube Kodu</th>
<th>Hesap No</th>
<th>IBAN No</th>
<th>Banka</th>
<th>Şubesi</th>
</tr>
</thead>
<tbody>
<tr>
<td>TL</td>
<td>TOBB-Kapasite Bedelleri</td>
<td>4201</td>
<td>785529</td>
<td>TR100006400000142010785529</td>
<td>T. İş Bankası</td>
<td>Akay</td>
</tr>
<tr>
<td>TL</td>
<td>TOBB-Kapasite Bedelleri</td>
<td>153</td>
<td>69072</td>
<td>TR350004600153888000069072</td>
<td>Akbank</td>
<td>Bakanlıklar</td>
</tr>
<tr>
<td>TL</td>
<td>TOBB-Kapasite Bedelleri</td>
<td>760</td>
<td>5994350-5032</td>
<td>TR020001000760059943505032</td>
<td>Ziraat Bankası</td>
<td>Akay</td>
</tr>
<tr>
<td>TL</td>
<td>TOBB-Kapasite Bedelleri</td>
<td>184</td>
<td>2068017</td>
<td>TR210001500158007293586413</td>
<td>Vakıflar Bankası</td>
<td>Merkez</td>
</tr>
<tr>
<td>TL</td>
<td>TOBB-Kapasite Bedelleri</td>
<td>1311</td>
<td>16000038</td>
<td>TR140001200131100016000038</td>
<td>Halkbank</td>
<td>&Ccedil;ukurambar Ticari</td>
</tr>
</tbody>
</table>
</div>
</div>
<div class="content-block">
<h2>&Uuml;cret Bilgileri</h2>
<h2><strong>Not:</strong> Her bir &uuml;r&uuml;n i&ccedil;in aşağıdaki KMTSO hesabına 1.000 TL &ouml;denecektir.</h2>
<h2>KMTSO Hesap Bilgileri</h2>
<div class="info-card"><strong>KMTSO - Halkbank</strong>
<div>IBAN: TR70 0001 2001 3510 0016 1000 01</div>
</div>
</div>
CONTENT_TR;





$contentEn = <<<CONTENT_EN
<div class="content-block">
<h2>Overview</h2>
<p>Documents required for the application can be downloaded below. Payments should be made to the designated bank accounts.</p>
</div>
<div class="content-block">
<h2>Downloadable Documents</h2>
<div class="link-grid"><a href="#" target="_blank" rel="noopener">TOBB Implementation Guidelines for Domestic Product Certificate</a> <a href="#" target="_blank" rel="noopener">Application Petition</a> <a href="#" target="_blank" rel="noopener">Undertaking Form</a> <a href="#" target="_blank" rel="noopener">Local Contribution Ratio Calculation Table</a> <a href="#" target="_blank" rel="noopener">Financial Data Review Permission</a> <a href="#" target="_blank" rel="noopener">Notes for the Calculation Table</a></div>
</div>
<div class="content-block">
<h2>Fees</h2>
<div class="info-note"><strong>Note:</strong> A fee of 1,350 TRY per product should be paid to any TOBB account listed below.</div>
<div class="info-note" style="margin-top: 12px;"><strong>Note:</strong> A fee of 1,000 TRY per product should be paid to the KMTSO account below.</div>
</div>
<div class="content-block">
<h2>TOBB Accounts</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Currency</th>
<th>Account Name</th>
<th>Branch Code</th>
<th>Account No</th>
<th>IBAN</th>
<th>Bank</th>
<th>Branch</th>
</tr>
</thead>
<tbody>
<tr>
<td>TRY</td>
<td>TOBB Capacity Fees</td>
<td>4201</td>
<td>785529</td>
<td>TR100006400000142010785529</td>
<td>T. İş Bankası</td>
<td>Akay</td>
</tr>
<tr>
<td>TRY</td>
<td>TOBB Capacity Fees</td>
<td>153</td>
<td>69072</td>
<td>TR350004600153888000069072</td>
<td>Akbank</td>
<td>Bakanlıklar</td>
</tr>
<tr>
<td>TRY</td>
<td>TOBB Capacity Fees</td>
<td>760</td>
<td>5994350-5032</td>
<td>TR020001000760059943505032</td>
<td>Ziraat Bankası</td>
<td>Akay</td>
</tr>
<tr>
<td>TRY</td>
<td>TOBB Capacity Fees</td>
<td>184</td>
<td>2068017</td>
<td>TR210001500158007293586413</td>
<td>Vakıflar Bankası</td>
<td>Merkez</td>
</tr>
<tr>
<td>TRY</td>
<td>TOBB Capacity Fees</td>
<td>1311</td>
<td>16000038</td>
<td>TR140001200131100016000038</td>
<td>Halkbank</td>
<td>&Ccedil;ukurambar Ticari</td>
</tr>
</tbody>
</table>
</div>
</div>
<div class="content-block">
<h2>KMTSO Account</h2>
<div class="info-card"><strong>KMTSO - Halkbank</strong>
<div>IBAN: TR70 0001 2001 3510 0016 1000 01</div>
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
    .info-note {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #7c2d12;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.6;
    }
    .info-card {
        background: #111827;
        color: #fff;
        border-radius: 12px;
        padding: 16px 18px;
        font-size: 14px;
        line-height: 1.6;
    }
    .table-wrap {
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }
    th, td {
        text-align: left;
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13.5px;
    }
    th {
        background: #f3f6fb;
        color: #1f2937;
        font-weight: 700;
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Yerli Malı Belgesi' : 'Yerli Malı Belgesi');
                ?>
            </h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Yerli Malı Belgesi başvurusu için gerekli belgeler, ücret bilgileri ve hesap detayları aşağıda yer almaktadır.'
                    : 'Documents, fees, and account details for the Domestic Product Certificate are listed below.'); ?>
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