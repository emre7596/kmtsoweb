<?php
$pageTitle = "Üye Avantajları";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';

$currentLang = getLanguage();
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Üye Avantajları' : 'Member Benefits');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<h2><strong>ODA ÜYELİĞİNİN SUNDUĞU AVANTAJLAR</strong></h2>

<h3><strong>Odanın Hizmetleri :</strong></h3>

<p><strong>1. Danışmanlık Hizmetleri :</strong> Ticaret ve sanayi erbabının mesleklerinin icrasında ihtiyaçları olabilecek her çeşit bilgiyi müracaatları halinde kendilerine vermek, veya bunların elde edilmesini kolaylaştırmak,</p>

<p><strong>2. İstatistik Hizmetleri :</strong> Ticaret ve sanayiye ait her türlü incelemeleri yapmak, bölgeleri içerisindeki iktisadi, ticari ve sınai faaliyetlere ait endeks ve istatistikleri yapmak, başlıca maddelerin piyasa fiyatlarını takip ve kayıt etmek ve mümkün olan vasıtalarla yaymak,</p>

<p><strong>3. Tanzim ve Tasdik Hizmetleri :</strong> Menşe şahadetnameleri, fatura suretlerinin tasdiki, rayiç fiyatların tasdiki, bilirkişi ve eksper raporları, kapasite raporları, iş makineleri tescil belgeleri, ihracat belgeleri (ATR, Menşe Şahadetnamesi, EUR.1), Oda mensuplarına ait kayıt ve sicil suretleri ile üye kimlik kartları, tahsis ve sarfiyat belgeleri vb.</p>

<p><strong>4. Sosyal Hizmetler :</strong> Türkiye'nin ve dünyanın çeşitli yerlerinde düzenlenen her türlü iş koluna ait fuar ve organizasyonların duyurularını yapmak, katılımcıları yönlendirmek, il ticaret ve sanayi hayatının gelişen teknolojiye uyumunu sağlamaya yardımcı olmak, ilin ekonomik, sosyal ve kültürel açıdan gelişimini sağlamak,</p>

<p>Yukarıda dört ana başlık altında görülen ve çeşitli kanunlarla çerçevesi çizilen diğer bir çok hizmetten, başta üyelerimiz olmak üzere toplumun her kesimi yazılı veya sözlü müracaatlarıyla yararlanma hakkına sahiptir. Bunun dışında üyelerimiz meslek kollarıyla ilgili her türlü sorunlarına Meslek Komiteleri aracılığı ile çözüm arama hakkına sahiptir.</p>

<h3><strong>"Kanuni bir zorunluluk olmanın dışında Üyeliğin pek çok avantajları bulunmaktadır."</strong></h3>

<h3><strong>Üyelerimiz Odamızın tüm hizmetlerinden faydalanabilir. Bu hizmetler;</strong></h3>

<ul>
<li>Üyelerimizin mesleki konulardaki istek, beklenti ve problemleri doğrultusunda inceleme ve araştırmalar yaparak gerekli merciler nezdinde girişimlerde bulunma ve sonuçları takip etme,</li>
<li>Odamız yayınlarından faydalanma,</li>
<li>Mevzuat değişiklikleri ve ticari hayatı ilgilendiren duyurularımızdan ivedi bir şekilde haberdar edilme,</li>
<li>İhracatçıların menşe şehadetnameleri ve dolaşım belgelerinin tanzim, kontrol ve onay işlemleri,</li>
<li>İthalat ve ihracatla ilgili tüm fatura, belge vb'nin suret onayları,</li>
<li>İmalatçı üyelerin kapasite raporlarının düzenlenmesi, onaylanması ve Odalar Birliği'ne gönderilmesi,</li>
<li>İç piyasa rayiç fiyatları hakkında rapor ve bilgi alma,</li>
<li>Onayı istenen faturaların rayice uygun olup olmadığının doğrulanması,</li>
<li>İş makinalarının tescil ve tasdik işlemleri,</li>
<li>Gayrımenkul ve menkul değerlerin rayiç tesbiti,</li>
<li>Firmaların çeşitli ticari işlemleri için gerekli ve bazı hallerde alınması zorunlu olan sicil belgesi, mümessillik belgesi, imza ve kefalet onayları gibi sicil kayıtlarına dayanan belgelerin verilmesi,</li>
<li>Firma sahibi, ortağı ve yetkililerinin Bağ-Kur ile ilgili tüm formlarının hazırlanması ve onaylanması,</li>
<li>Ustalık, kalfalık, çıraklık vb sözleşmelerinin onaylarının yapılması,</li>
<li>Yurtdışı iş teklifleri, yurtdışı fuarlar ve ihalelerle ilgili bilgilendirilme,</li>
<li>Türkiye'nin birçok yerindeki otel, sağlık kuruluşları ve otobüs şirkelerinden indirimli yararlanma imkanı,</li>
<li>Başarılı firmaların ödüllendirilmesi,</li>
</ul>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2><strong>BENEFITS OF CHAMBER MEMBERSHIP</strong></h2>

<h3><strong>Chamber Services:</strong></h3>

<p><strong>1. Consulting Services:</strong> To provide all kinds of information that merchants and industrialists may need in the practice of their professions upon their application, or to facilitate their acquisition,</p>

<p><strong>2. Statistical Services:</strong> To conduct all kinds of research related to trade and industry, to make indices and statistics of economic, commercial and industrial activities within the regions, to track and record the market prices of main items and to disseminate them through available means,</p>

<p><strong>3. Preparation and Certification Services:</strong> Certificates of origin, certification of invoice copies, certification of current prices, expert and appraiser reports, capacity reports, work machine registration documents, export documents (ATR, Certificate of Origin, EUR.1), registration and registry copies of chamber members and member identity cards, allocation and expenditure documents, etc.</p>

<p><strong>4. Social Services:</strong> To announce fairs and organizations of all kinds of business sectors organized in various places in Turkey and the world, to direct participants, to help the trade and industry life of the province adapt to developing technology, to ensure the economic, social and cultural development of the province,</p>

<p>All segments of society, especially our members, have the right to benefit from many other services seen under the four main headings above and framed by various laws, through written or oral applications. In addition, our members have the right to seek solutions to all kinds of problems related to their business sectors through Professional Committees.</p>

<h3><strong>"In addition to being a legal requirement, membership has many advantages."</strong></h3>

<h3><strong>Our members can benefit from all services of our Chamber. These services;</strong></h3>

<ul>
<li>Conducting research and investigations in line with the requests, expectations and problems of our members in professional matters, making initiatives before the necessary authorities and following up the results,</li>
<li>Benefiting from our Chamber publications,</li>
<li>Being informed immediately about our announcements regarding legislative changes and commercial life,</li>
<li>Preparation, control and approval procedures of certificates of origin and circulation documents of exporters,</li>
<li>Copy approvals of all invoices, documents, etc. related to import and export,</li>
<li>Preparation, approval and sending of capacity reports of manufacturing members to the Union of Chambers,</li>
<li>Obtaining reports and information about current market prices,</li>
<li>Verification of whether invoices requested for approval are in accordance with current prices,</li>
<li>Registration and certification procedures of work machines,</li>
<li>Determination of current prices of real estate and movable assets,</li>
<li>Issuance of documents based on registry records such as registry certificates, representation certificates, signature and guarantee approvals required for various commercial transactions of companies and in some cases mandatory,</li>
<li>Preparation and approval of all forms related to Bağ-Kur of company owners, partners and authorized persons,</li>
<li>Approval of master, journeyman, apprentice, etc. contracts,</li>
<li>Information about overseas job offers, overseas fairs and tenders,</li>
<li>Opportunity to benefit from discounts from hotels, health institutions and bus companies in many places in Turkey,</li>
<li>Awarding of successful companies,</li>
</ul>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
