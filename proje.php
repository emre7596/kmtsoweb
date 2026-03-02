<?php
$pageTitle = "Projeler";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Projeler' : 'Projects';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Proje Adı</th>
                <th>Tarih</th>
                <th>Kurum</th>
                <th>Tutar</th>
                <th>Hibe</th>
                <th>Süre</th>
                <th>Uygulama Yılı</th>
                <th>Durumu</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>AKDENİZ İŞ DESTEK AĞI PROJESİ</td><td>01.01.2016</td><td>KOSGEB-AB</td><td>140.210 EU</td><td>47%</td><td>24 AY</td><td>2017-2018</td><td>Tamamlandı</td></tr>
            <tr><td>AKDENİZ İŞ DESTEK AĞI PROJESİ</td><td>01.01.2014</td><td>KOSGEB-AB</td><td>167.302 EU</td><td>42%</td><td>24 AY</td><td>2015-2016</td><td>Tamamlandı</td></tr>
            <tr><td>K. MARAŞ HAZIR GİYİM SEKT. İHRACAT KAPASİTESİNİN ART. PROJESİ</td><td>01.01.2014</td><td>EKONOMİ BAKANLIĞI</td><td>455.000 USD</td><td>75%</td><td>30 AY</td><td>2014-2016</td><td>Tamamlandı</td></tr>
            <tr><td>AKDENİZ İŞ DESTEK AĞI PROJESİ</td><td>01.01.2012</td><td>KOSGEB-AB</td><td>155.507 EU</td><td>74%</td><td>24 AY</td><td>2013-2014</td><td>Tamamlandı</td></tr>
            <tr><td>TÜRKİYE’NİN TEKSTİL SEKTÖRÜNDEKİ KOBİ’LER İÇİN SÜRDÜRÜLEBİLİR BAĞLANTILAR ORTAK PROGRAMI (PLATFORM ÜYELİĞİ)</td><td>01.01.2011</td><td>UNIDO-UNDP-ILO-İTKİB</td><td>-</td><td>-</td><td>30 AY</td><td>2010-2012</td><td>Tamamlandı</td></tr>
            <tr><td>KOBİ İŞBİRLİĞİ VE KÜMELENME PROJESİ</td><td>01.01.2011</td><td>EKONOMİ BAKANLIĞI</td><td>5.000.000 EU (5 ŞEHİR İÇİN)</td><td>-</td><td>30 AY</td><td>2011-2013</td><td>Tamamlandı</td></tr>
            <tr><td>ANADOLU’DA TSO’LARIN HİZMET KAPASİTELERİNİN İYİLEŞTİRİLMESİ PROJESİ</td><td>01.01.2011</td><td>GIZ-KOSGEB</td><td>3.700.000 EU</td><td>3.700.000 EU</td><td>1+2 YIL</td><td>2011-2014</td><td>Tamamlandı</td></tr>
            <tr><td>ULUSLARARASI REKABETÇİLİĞİN GELİŞTİRİLMESİ PROJESİ (METAL MUTF. GERÇ.)</td><td>01.01.2012</td><td>EKONOMİ BAKANLIĞI</td><td>600.000 USD</td><td>-</td><td>30 AY</td><td>2012-2014</td><td>Tamamlandı</td></tr>
            <tr><td>TARIMSAL GİRİŞİMCİLİK DESTEK SİSTEMİNİN GELİŞTİRİLMESİ PROJESİ</td><td>01.01.2012</td><td>EUROCHAMBERS</td><td>159.432 EU</td><td>80%</td><td>12 AY</td><td>2012-2013</td><td>Tamamlandı</td></tr>
            <tr><td>ZABUN KONAĞI’NIN TURİZME KAZANDIRILMASI</td><td>01.01.2012</td><td>DOĞAKA</td><td>643.000 TL</td><td>428.000 TL</td><td>18 AY</td><td>2013</td><td>Tamamlandı</td></tr>
            <tr><td>KAHRAMANMARAŞ’IN ÜRETİM VE TEKNOLOJİK ALTYAPISININ ARAŞTIRILMASI</td><td>01.01.2012</td><td>DOĞAKA</td><td>43.600 TL</td><td>100%</td><td>3 AY</td><td>2012</td><td>Tamamlandı</td></tr>
            <tr><td>SOSYAL SORUMLULUK VE YENİLİÇİLİK YAKLAŞIMIYLA KAYITLI İSTİHDAMIN TEŞVİKİ</td><td>01.01.2008</td><td>İŞKUR VE AB</td><td>325.306 EU</td><td>90%</td><td>12 AY</td><td>2009-2010</td><td>Tamamlandı</td></tr>
            <tr><td>TEKSTİL VE KONFEKSİYON SEKTÖRÜNDE KAYITLILIĞIN TEŞVİKİ</td><td>01.01.2009</td><td>İŞKUR VE AB</td><td>380.115 EU</td><td>90%</td><td>12 AY</td><td>2009-2010</td><td>Tamamlandı</td></tr>
            <tr><td>SEKTÖREL EĞİTİM VE İSTİHDAM HİZMETLERİ</td><td>01.01.2008</td><td>İŞKUR-AB</td><td>274.021 EU</td><td>90%</td><td>12 AY</td><td>2008-2009</td><td>Tamamlandı</td></tr>
            <tr><td>DOĞAL GAZ İÇ TESİSAT PROJELENDİRME VE UYGULAMA EĞİTİMİ</td><td>01.01.2004</td><td>İŞKUR-AB</td><td>111.600 EU</td><td>90%</td><td>12 AY</td><td>2004-2005</td><td>Tamamlandı</td></tr>
            <tr><td>KAHRAMANMARAŞ’TA İKİ KÖYDE HAYVANSAL ATIKLARIN DEĞERLENDİRİLEREK BİYOGAZ ÜRETİMİNİN GÖSTERİMİ PROJESİ</td><td>01.01.2005</td><td>BİRLEŞMİŞ MİLLETLER KALKINMA PROGRAMI KÜRESEL ÇEVRE FONU KÜÇÜK DESTEK PROGRAMI</td><td>72.740 EU</td><td>100%</td><td>12 AY</td><td>2006</td><td>Tamamlandı</td></tr>
            <tr><td>TEMATİK DONDURMA PARKI PROJESİ</td><td>06.10.2019</td><td>DOĞU AKDENİZ KALKINMA AJANSI</td><td>671.153,00</td><td>499.999,75</td><td>18 AY</td><td>2019</td><td>Tamamlandı</td></tr>
            <tr><td>EEN AVRUPA İŞLETMELER AĞI PROJESİ</td><td>15.06.2023</td><td>EEN COSME</td><td>267.544,64</td><td>160.526,78</td><td>4 YIL</td><td>2022-2025</td><td>Devam Ediyor</td></tr>
            <tr><td>DEPREMDEN ETKİLENEN KÜÇÜK İŞLETMELERE NAKDİ DESTEK PROGRAMI (KADINLARA)</td><td>04.08.2023</td><td>UNDP</td><td>14.350.000 TL</td><td>14.350.000 TL</td><td>1 AY</td><td>2023</td><td>Tamamlandı</td></tr>
            <tr><td>DEPREMDEN ETKİLENEN KÜÇÜK İŞLETMELERE NAKDİ DESTEK PROGRAMI</td><td>01.11.2023</td><td>UNDP</td><td>29.780.000 TL</td><td>29.780.000 TL</td><td>1 AY</td><td>2023</td><td>Tamamlandı</td></tr>
            <tr><td>TRADEATLAS PROGRAMI VE D&B HOOVERS İHRACAT PROGRAMLARI PROJESİ</td><td>01.02.2024</td><td>GIZ</td><td>11.000 €</td><td>11.000 €</td><td>-</td><td>2024</td><td>Devam Ediyor</td></tr>
            <tr><td>SCALE UP MESLEKİ EĞİTİM MERKEZİ</td><td>06.09.2024</td><td>DOĞU AKDENİZ KALKINMA AJANSI</td><td>150.000 EUR</td><td>-</td><td>9 AY</td><td>2024</td><td>Tamamlandı</td></tr>
            <tr><td>KADIN İŞ GELİŞTİRME MERKEZİ (KİGEM)</td><td>05.02.2024</td><td>UNDP</td><td>700.000 DOLAR</td><td>750.000 DOLAR</td><td>12 AY</td><td>2024</td><td>Tamamlandı</td></tr>
        </tbody>
    </table>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Project Name</th>
                <th>Date</th>
                <th>Institution</th>
                <th>Amount</th>
                <th>Grant</th>
                <th>Duration</th>
                <th>Implementation Year</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Projects list is provided in Turkish.</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td></tr>
        </tbody>
    </table>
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
        padding: 24px;
        border: 1px solid #eef2f6;
    }
    .table-wrap {
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }
    th, td {
        text-align: left;
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13.5px;
        vertical-align: top;
    }
    th {
        background: #f3f6fb;
        color: #1f2937;
        font-weight: 700;
    }
    tbody tr:nth-child(even) td {
        background: #fafbff;
    }
    .table-title {
        text-align: center;
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 18px;
    }
    @media (max-width: 640px) {
        th, td {
            font-size: 12.5px;
            padding: 10px 12px;
        }
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Projeler listesi aşağıdaki tabloda sunulmuştur.'
                    : 'The projects list is presented in the table below.'); ?>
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