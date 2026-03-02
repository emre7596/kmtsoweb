<?php
$pageTitle = "Kapasite Raporu";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Kapasite Raporu' : 'Capacity Report';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<CONTENT_TR
<!-- SIDEBAR_START -->
<p><span class="badge-info">Hızlı Men&uuml;</span></p>
<div class="quick-links" style="margin-top: 16px;"><a href="#basvuru">Başvuru Bilgileri</a> <a href="#evraklar">Y&uuml;klenecek Evraklar</a> <a href="#ucret">&Uuml;cret ve &Ouml;deme</a></div>
<div class="info-box" style="margin-top: 18px;"><strong>Başvuru Linki:</strong><br><a style="color: inherit; text-decoration: underline;" href="https://sanayi.org.tr/" target="_blank" rel="noopener">https://sanayi.org.tr/</a></div>
<div class="contact-card" style="margin-top: 18px;">
<h3>TOBB Destek</h3>
<p>Ge&ccedil;iş s&uuml;recinde yaşanan sorunlar i&ccedil;in TOBB &ccedil;ağrı merkezi ve e-posta desteği sağlanmaktadır.</p>
<a href="tel:03122182980"> 0 312 218 29 80</a><br><a href="mailto:sanayi@tobb.org.tr"> sanayi@tobb.org.tr</a></div>
<!-- SIDEBAR_END -->

<!-- MAIN_START -->
<div id="basvuru" class="section-block">
<h2>Başvuru Bilgileri ve Notlar</h2>
<ul class="doc-list">
<li>E-imza zorunludur; başvuru sırasında firmanızın e-imzası olmalıdır.</li>
<li>Yardım videoları ve &ldquo;Uygulamaya Nasıl Giriş Yapabilirim?&rdquo; i&ccedil;erikleri &uuml;zerinden başvuru adımları izlenebilir.</li>
<li>E-imza kullanımı i&ccedil;in ilgili yazılım ve ARKSIGNER (<a href="https://www.arksigner.com/indir" target="_blank" rel="noopener">https://www.arksigner.com/indir</a>) kurulu olmalıdır.</li>
<li>&ldquo;TC Kimlik Numaranız... yetkililer arasında bulunmamaktadır&rdquo; uyarısı yazılım kaynaklıdır; sorun &ccedil;&ouml;z&uuml;lene kadar giriş-&ccedil;ıkış yapınız.</li>
<li>&Ouml;n inceleme sonrası raporlarınızı sistemden d&uuml;zenli kontrol edip bizimle iletişimde kalınız.</li>
</ul>
</div>
<div id="evraklar" class="section-block">
<h2>Sisteme Y&uuml;klenecek Evraklar</h2>
<ul class="doc-list">
<li>Mali M&uuml;şavir onaylı (T&uuml;rmob m&uuml;h&uuml;rl&uuml;) Makine ve Te&ccedil;hizat Listesi (kiralık makineler i&ccedil;in ayrıca kiralık makine listesi hazırlanacaktır).</li>
<li>Kiralık makineler i&ccedil;in: kiraya veren şahıs ise kimlik fotokopisi, şirket ise imza sirk&uuml;s&uuml;.</li>
<li>İmza sirk&uuml;leri (firma).</li>
<li>Vergi levhası.</li>
<li>Sanayi sicil belgesi (varsa).</li>
<li>&Ccedil;alışanların SGK bildirgeleri (&uuml;retim adresi SGK adresi ile birebir uyumlu olmalıdır).</li>
<li>İşyeri tapusu (kiralık ise kira s&ouml;zleşmesi; kiraya veren şahıs ise kimlik fotokopisi, şirket ise imza sirk&uuml;s&uuml;). Tapu yoksa kooperatiften tapu tahsis yazısı.</li>
<li>Elektrik faturası (varsa).</li>
<li>Marka tescil belgeleri (varsa; birden fazla ise tek PDF).</li>
<li>Hidroelektrik santralleri i&ccedil;in EPDK lisansı; maden ocakları i&ccedil;in maden ruhsatı ve işletme izin belgesi (maden alanı kiralık ise r&ouml;dovans s&ouml;zleşmesi ve kiraya veren imza sirk&uuml;s&uuml;).</li>
</ul>
<div class="info-box" style="margin-top: 16px;">Makine bilgileri sisteme girilirken sıralama: Makine Kodu (CPATOBB) &rarr; Makine Tipi &rarr; Makinenin bulunduğu adres &rarr; Makine adedi &rarr; Makine KW değeri.</div>
</div>
<div id="ucret" class="section-block">
<h2>&Uuml;cret ve &Ouml;deme Bilgileri</h2>
<p><strong>Not:</strong> TOBB&rsquo;liğe ve Odamıza yatıracağınız kapasite işlem &uuml;cretlerini havale ile ger&ccedil;ekleştiriniz. Kredi kartı ile &ouml;deme yapmayınız.</p>
<h3 style="margin-top: 18px;">T&uuml;rkiye Odalar ve Borsalar Birliği (TOBB) Hesap Bilgileri</h3>
<div class="table-wrap" style="margin-top: 10px;">
<table>
<thead>
<tr>
<th>IBAN</th>
<th>Banka</th>
<th>Şubesi</th>
</tr>
</thead>
<tbody>
<tr>
<td>TR100006400000142010785529</td>
<td>T. İş Bankası</td>
<td>Akay</td>
</tr>
<tr>
<td>TR350004600153888000069072</td>
<td>Akbank</td>
<td>Bakanlıklar</td>
</tr>
<tr>
<td>TR020001000760059943505032</td>
<td>Ziraat Bankası</td>
<td>Akay</td>
</tr>
<tr>
<td>TR210001500158007293586413</td>
<td>Vakıflar Bankası</td>
<td>Merkez</td>
</tr>
<tr>
<td>TR140001200131100016000038</td>
<td>Halkbank</td>
<td>&Ccedil;ukurambar Ticari</td>
</tr>
</tbody>
</table>
</div>
<h3 style="margin-top: 18px;">Kahramanmaraş Ticaret ve Sanayi Odası &Uuml;cretleri</h3>
<div class="fee-grid" style="margin-top: 10px;">
<div class="fee-item">Anonim şirketler&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;16.500 TL</div>
<div class="fee-item">Limited şirketler&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;13.500 TL</div>
<div class="fee-item">Şahıs şirketler&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;10.000 TL</div>
</div>
<p style="margin-top: 12px;">Kapasite raporu başvurunuz oda tarafından kabul edildikten sonra &Ouml;n Mutabakat s&uuml;resi i&ccedil;erisinde &uuml;creti sisteme y&uuml;klemeniz gerekmektedir.</p>
<h3 style="margin-top: 18px;">Kahramanmaraş Ticaret ve Sanayi Odası Hesap Bilgileri</h3>
<div class="table-wrap" style="margin-top: 10px;">
<table>
<thead>
<tr>
<th>IBAN</th>
<th>Banka</th>
<th>Şubesi</th>
</tr>
</thead>
<tbody>
<tr>
<td>TR700001200135100016100001</td>
<td>Halk Bankası</td>
<td>Ticari Şube</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- MAIN_END -->
CONTENT_TR;







$contentEn = <<<CONTENT_EN
<!-- SIDEBAR_START -->
<div class="contact-card" style="margin-top: 18px;">
<p><span class="badge-info">Hızlı Men&uuml;</span></p>
<div class="quick-links" style="margin-top: 16px;"><a href="#basvuru">Başvuru Bilgileri</a> <a href="#evraklar">Y&uuml;klenecek Evraklar</a> <a href="#ucret">&Uuml;cret ve &Ouml;deme</a></div>
<div class="info-box" style="margin-top: 18px;"><strong>Başvuru Linki:</strong><br><a style="color: inherit; text-decoration: underline;" href="https://sanayi.org.tr/" target="_blank" rel="noopener">https://sanayi.org.tr/</a></div>
<div class="contact-card" style="margin-top: 18px;">
<h3>TOBB Destek</h3>
<p>Ge&ccedil;iş s&uuml;recinde yaşanan sorunlar i&ccedil;in TOBB &ccedil;ağrı merkezi ve e-posta desteği sağlanmaktadır.</p>
<a href="tel:03122182980"> 0 312 218 29 80</a><br><a href="mailto:sanayi@tobb.org.tr"> sanayi@tobb.org.tr</a></div>
</div>
<!-- SIDEBAR_END -->

<!-- MAIN_START -->
<p>Content will be updated by the administration.</p>
<!-- MAIN_END -->
CONTENT_EN;







$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;
$sidebarHtml = '';
$mainHtml = '';
if (preg_match('/<!-- SIDEBAR_START -->(.*?)<!-- SIDEBAR_END -->/s', $activeContent, $m)) {
    $sidebarHtml = trim($m[1]);
}
if (preg_match('/<!-- MAIN_START -->(.*?)<!-- MAIN_END -->/s', $activeContent, $m)) {
    $mainHtml = trim($m[1]);
}
if ($mainHtml === '') {
    $mainHtml = $currentLang === 'tr'
        ? '<p>İçerik kısa süre içinde eklenecektir.</p>'
        : '<p>Content will be updated by the administration.</p>';
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .capacity-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .capacity-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .capacity-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .capacity-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .capacity-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
    }
    .capacity-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-md);
        padding: 26px;
        border: 1px solid #eef2f6;
    }
    .capacity-card h2 {
        margin: 0 0 16px 0;
        font-size: 20px;
        color: #111827;
    }
    .capacity-card p {
        margin: 0 0 12px 0;
        color: #4b5563;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .badge-info {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #eef4ff;
        color: #1f4e79;
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 12.5px;
        font-weight: 600;
    }
    .quick-links a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #f1f6fb;
        border: 1px solid #d7e6f6;
        text-decoration: none;
        color: #0f2a3f;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 8px;
        transition: all 0.2s ease;
    }
    .quick-links a:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
    }
    .section-block {
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eef2f6;
    }
    .section-block:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: 0;
    }
    .doc-list {
        list-style: none;
        padding: 0;
        margin: 10px 0 0 0;
        display: grid;
        gap: 10px;
    }
    .doc-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #f9fbff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13.5px;
        color: #1f2937;
        font-weight: 600;
        line-height: 1.6;
    }
    .doc-list i {
        color: var(--primary-color);
        margin-top: 2px;
        flex-shrink: 0;
    }
    .info-box {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #7c2d12;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13.5px;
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
        min-width: 520px;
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
    .fee-grid {
        display: grid;
        gap: 10px;
    }
    .fee-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        border-radius: 10px;
        background: #f9fbff;
        border: 1px solid #e5e7eb;
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
    }
    .contact-card {
        background: #111827;
        color: #fff;
        border-radius: 16px;
        padding: 22px;
    }
    .contact-card h3 {
        margin: 0 0 10px 0;
        font-size: 18px;
    }
    .contact-card p {
        margin: 0 0 12px 0;
        font-size: 13.5px;
        color: #e5e7eb;
        line-height: 1.6;
    }
    .contact-card a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 13.5px;
    }
    @media (max-width: 991px) {
        .capacity-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="capacity-page">
    <div class="container">
        <div class="capacity-header">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Kapasite Raporu' : 'Kapasite Raporu');
                ?>
            </h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? '30 Ekim 2024 tarihinden itibaren Kapasite Raporu ve Yerli Malı Belgesi başvuruları elektronik ortamda yapılmaktadır. Başvurular ıslak imza ile değil, tamamen dijital olarak alınacaktır.'
                    : 'Content will be updated by the administration.'); ?>
            </p>
        </div>

        <div class="capacity-grid">
            <aside class="capacity-card">
                <?php echo $sidebarHtml ?: '<p>' . htmlspecialchars($currentLang === 'tr' ? 'Menü içeriği güncellenecektir.' : 'Sidebar content will be updated.') . '</p>'; ?>
            </aside>

            <main class="capacity-card">
                <!-- İçerik buraya gelecek -->
                <!-- ADMIN_CONTENT_START -->
                <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                    <?php echo $mainHtml; ?>
                </div>
                <!-- ADMIN_CONTENT_END -->
            </main>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
