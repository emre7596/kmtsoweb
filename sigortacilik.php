<?php
$pageTitle = "Sigortacılık";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';

$currentLang = getLanguage();
?>

<style>
.insurance-page {
    padding: 80px 0;
    background: #f8f9fa;
    min-height: 60vh;
}

.insurance-header {
    text-align: center;
    margin-bottom: 50px;
}

.insurance-header h1 {
    font-size: 42px;
    color: var(--primary-color);
    font-weight: 800;
    margin-bottom: 15px;
}

.insurance-header p {
    font-size: 18px;
    color: #666;
    max-width: 800px;
    margin: 0 auto;
}

.insurance-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 30px;
    background: white;
    padding: 8px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    flex-wrap: wrap;
}

.insurance-tab-btn {
    flex: 1;
    min-width: 150px;
    padding: 14px 24px;
    background: transparent;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 15px;
    color: #666;
    transition: all 0.3s;
    text-align: center;
    position: relative;
}

.insurance-tab-btn:hover {
    background: #f0f0f0;
    color: var(--primary-color);
}

.insurance-tab-btn.active {
    background: var(--primary-color);
    color: white;
    box-shadow: 0 4px 12px rgba(26, 77, 122, 0.3);
}

.insurance-tab-content {
    display: none;
    animation: fadeIn 0.4s ease-in;
}

.insurance-tab-content.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.info-card {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.info-card h2 {
    font-size: 24px;
    color: var(--primary-color);
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 3px solid var(--primary-color);
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-card h2 i {
    font-size: 28px;
}

.info-card h3 {
    font-size: 20px;
    color: #333;
    margin: 25px 0 15px 0;
    font-weight: 700;
}

.info-card p {
    line-height: 1.8;
    color: #555;
    margin-bottom: 15px;
}

.info-card strong {
    color: #333;
}

.process-steps {
    display: grid;
    gap: 20px;
    margin: 30px 0;
}

.process-step {
    display: flex;
    gap: 20px;
    padding: 25px;
    background: #f8f9fa;
    border-radius: 12px;
    border-left: 5px solid var(--primary-color);
    transition: all 0.3s;
}

.process-step:hover {
    background: #e9ecef;
    transform: translateX(5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.step-number {
    min-width: 50px;
    height: 50px;
    background: var(--primary-color);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 20px;
    flex-shrink: 0;
}

.step-content {
    flex: 1;
}

.step-content strong {
    display: block;
    font-size: 16px;
    color: var(--primary-color);
    margin-bottom: 8px;
}

.step-content p {
    margin: 0;
    color: #555;
    line-height: 1.7;
}

.document-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.document-item {
    display: flex;
    align-items: center;
    padding: 20px;
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
    gap: 15px;
}

.document-item:hover {
    border-color: var(--primary-color);
    background: #f8f9fa;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

.document-item i {
    font-size: 32px;
    color: #dc3545;
    min-width: 40px;
}

.document-item-content {
    flex: 1;
}

.document-item-content .doc-title {
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 5px;
    color: #333;
    line-height: 1.4;
}

.document-item-content .doc-type {
    font-size: 12px;
    color: #666;
}

.document-item .external-icon {
    color: var(--primary-color);
    font-size: 18px;
    opacity: 0.6;
    transition: opacity 0.3s;
}

.document-item:hover .external-icon {
    opacity: 1;
}

.link-list {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.link-list li {
    margin-bottom: 12px;
}

.link-list a {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
    gap: 15px;
}

.link-list a:hover {
    border-color: var(--primary-color);
    background: #f8f9fa;
    transform: translateX(5px);
}

.link-list a i {
    color: var(--primary-color);
    font-size: 20px;
    min-width: 24px;
}

.alert-box {
    background: #e7f3ff;
    border-left: 5px solid var(--primary-color);
    padding: 20px;
    border-radius: 8px;
    margin: 25px 0;
}

.alert-box strong {
    color: var(--primary-color);
    display: block;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .insurance-tabs {
        flex-direction: column;
    }
    
    .insurance-tab-btn {
        width: 100%;
    }
    
    .document-grid {
        grid-template-columns: 1fr;
    }
    
    .process-step {
        flex-direction: column;
        text-align: center;
    }
    
    .step-number {
        margin: 0 auto;
    }
}
</style>

    <!-- Page Content -->
    <section class="insurance-page">
        <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<h1><strong><u>SİGORTA VE UYGUNLUK BELGESİ</u></strong></h1>
<p class="uk-scrollspy-inview "><strong>5684 sayılı Sigortacılık Kanunu (Resmi Gazete: 14.06.2007 tarih, 26552 sayı) ile Sigorta Acenteliği Y&ouml;netmeliği (Resmi Gazete: 22.04.2014 tarih, 28980 sayı) y&uuml;r&uuml;rl&uuml;ğe girmiştir.</strong></p>
<p class="uk-scrollspy-inview "><strong>S&ouml;z konusu kanun ve y&ouml;netmelik &ccedil;er&ccedil;evesinde, sigortacılık işlemlerini y&uuml;r&uuml;tme yetkisi T&uuml;rkiye Odalar ve Borsalar Birliği (TOBB) tarafından g&ouml;revlendirilmiş Odalara devredilmiştir. Uygulamalarla ilgili olarak ortaya &ccedil;ıkan sorunlar i&ccedil;in Hazine M&uuml;steşarlığı&rsquo;nın 2014/8 numaralı genelgesi yayınlanmıştır.</strong></p>
<p class="uk-scrollspy-inview "><strong>Sigorta acentesi &uuml;yelerimizin, &ouml;ncelikle yukarıda a&ccedil;ıklanan y&ouml;netmelik ve genelge h&uuml;k&uuml;mlerini bilmesi gerekmektedir. Konuyla ilgili olarak TOBB &lsquo;un b&uuml;nyesinde kurulan Sigorta M&uuml;d&uuml;rl&uuml;ğ&uuml;&rsquo;n&uuml;n&nbsp;<a href="https://www.tobb.org.tr/SigortacilikMudurlugu/Sayfalar/AnaSayfa.php" target="_blank" rel="noopener">www.sigorta.org.tr</a>&nbsp;web adresinde gerekli ve ayrıntılı a&ccedil;ıklama da mevcuttur.</strong></p>
<h6><strong>GER&Ccedil;EK VE T&Uuml;ZEL KİŞİ SİGORTA ACENTELERİNİN UYGUNLUK BAŞVURUSUNDA İZLEMESİ GEREKEN Y&Ouml;NTEM:</strong></h6>
<ol>
<li>Kahramanmaraş Ticaret Sicil Memurluğu&rsquo;nda tescil ve ilanı yapılmış, unvanı mevzuata uygun Ger&ccedil;ek veya T&uuml;zel Kişilik mevcut olmalıdır.&nbsp;<strong>(&nbsp;X SİGORTA ARACILIK HİZ. LTD. ŞTİ , X SİGORTA ACENTELİĞİ HİZ.LTD.ŞTİ veya A.Ş&nbsp;)</strong></li>
<li><a href="http://www.sigorta.org.tr/">www.sigorta.org.tr</a>&nbsp;web sitesinden (TOBB-AEKS) levhaya kaydın ilk aşaması olan sigorta acente başvuru işlemi online yapılmaktadır.</li>
<li>Bu işlemin akabinde belirtmiş olduğunuz e-mail hesabınıza levha kayıt no&rsquo;su gelecek ve Kahramanmaraş Ticaret ve Sanayi Odası&rsquo;na başvuru yapmanız hususu bildirilecektir.</li>
<li>En kısa s&uuml;rede Kahramanmaraş Ticaret ve Sanayi Odası sigorta işlemleri birimine istenilen belgelerle başvuru yapılmalıdır.</li>
<li>Başvuru ile birlikte Asgari Fiziki Şartlar Tetkik &uuml;cretleri, Oda veznesine yatırılması talep edilecektir.</li>
<li>Sigorta İşlemleri Birimi sunduğunuz belgeleri inceler, şartların oluşması halinde levha kaydı başvurunuz kabul edilir. Eksik belge sunulması halinde belgeler teslim alınmaz. Bu sebeple &uuml;yelerimizin işlem yapacak Birim personeli ile iletişim i&ccedil;ersinde olması tavsiye edilir.</li>
<li>Başvurunuz alındıktan hemen sonra, Birimimiz personeli Asgari Fiziki Şartların Tetkiki i&ccedil;in firmanızı ziyaret ederek rapor hazırlayacaktır. Bu inceleme, Sigorta Acenteleri İcra Komitesinin belirlediği kriterlere g&ouml;re yapılmaktadır. Raporun olumlu olmaması halinde levha kaydı başvurunuz kabul edilemeyecektir.</li>
<li>Firmanın levha kaydı başvurusu onaylanması ile birlikte başvurunuz online olarak Odalar Birliği&rsquo;ne iletilecektir. TOBB Sigortacılık M&uuml;d&uuml;rl&uuml;ğ&uuml; tarafından belge incelemesi yapılmaz. Yapılan inceleme TOBB-AEKS başvurunuzdaki bilgiler (Şirket Ortakları, Teknik Personel, Unvan vb.) ile Birimimizin onay verdiği hususların onay i&ccedil;in gereken şartları taşıyıp taşımadığı y&ouml;n&uuml;ndedir.</li>
<li><strong>İ&Ccedil; Y&Ouml;NERGE İLE SINIRLI YETKİLİ ATANAN ACENTE M&Uuml;D&Uuml;R&Uuml;NDE ARANAN ŞART&nbsp;</strong>İ&ccedil; y&ouml;nerge ile sınırlı yetkili atanacak olan acente m&uuml;d&uuml;r&uuml; &ldquo;<strong>5684 sayılı sigortacılık kanunu uyarınca yapılacak olan iş ve işlemlerden m&uuml;nferiden yetkili&rdquo;</strong>&nbsp;olması gerekmektedir. M&uuml;nferit yetkiye sahip olmayan acente m&uuml;d&uuml;r&uuml;n&uuml;n onayı 2016/27 sayılı Genelgenin 5/1 maddesi gereğince onaylanmamaktadır.</li>
<li><strong>Başka faaliyet yasağı:</strong>&nbsp;Kanunun 23 &uuml;nc&uuml; maddesinin onuncu fıkrasında ge&ccedil;en başka faaliyet yasağı, yalnızca acentelik faaliyeti y&uuml;r&uuml;t&uuml;len ticari işletme ile sınırlıdır. Bu kapsamda, acentelik faaliyeti y&uuml;r&uuml;t&uuml;lecek ticari işletmede; sigortacılık iş ve işlemleri ile sigortacılıkla bağlantılı diğer aracılık faaliyetleri dışındaki bir işle iştigal edilmesi m&uuml;mk&uuml;n değildir.
<p class="uk-scrollspy-inview ">Sigortacılıkla bağlantılı diğer aracılık faaliyetleri; sigorta s&ouml;zleşmesinin uzantısı olabilecek ve sigorta s&ouml;zleşmelerinin hazırlanması, uygulanması ve sona ermesi aşamalarını tamamlayıcı nitelikteki diğer aracılık işlemleridir. Trafik takip işlemleri, fatura &ouml;demelerine aracılık edilmesi vb. işler sigortacılıkla bağlantılı diğer aracılık faaliyetleri kapsamında değerlendirilmez</p>
</li>
<li>TOBB tarafından onaylanan başvurunuz online Hazine M&uuml;steşarlığı Sigortacılık Genel M&uuml;d&uuml;rl&uuml;ğ&uuml;ne g&ouml;nderilir. Genel M&uuml;d&uuml;rl&uuml;k incelemesi TOBB incelemesiyle aynı şekilde yapılır.</li>
<li>Hazine M&uuml;steşarlığı Sigortacılık Genel M&uuml;d&uuml;rl&uuml;ğ&uuml;&rsquo;n&uuml;n onayı şirketinizin sigorta acentesi uygunluk belgesi aldığı anlamına gelir. Ancak, bu işlem sonrası TOBB&rsquo;nin banka hesabına levha kayıt &uuml;creti yatırılır.</li>
<li>Yatırılan &uuml;cretin kayıtlara ge&ccedil;mesi ile birlikte şirketiniz Hazine M&uuml;steşarlığı Sigortacılık Genel M&uuml;d&uuml;rl&uuml;ğ&uuml;&rsquo;n&uuml;n levhaya kayıtlı acenteler listesinde g&ouml;r&uuml;lecektir.</li>
<li>Sigorta acenteniz bir sigorta şirketi/leri ile acentelik s&ouml;zleşmesi yapma hakkına bundan b&ouml;yle sahip olacaktır. Ancak, levha kaydını takiben altı ay i&ccedil;ersinde bir sigorta şirketiyle acentelik s&ouml;zleşmesi kurulmaz ise levha kaydınızın silinmesi yasal bir gerekliliktir.</li>
<li>Sigorta Acenteleri şirketleri ile ilgili her t&uuml;rl&uuml; değişiklik ve yenilikleri (Ortaklık yapısı, teknik personel, adres, unvan vb.) 10 iş g&uuml;n&uuml; i&ccedil;inde Birimimize yazılı olarak bildirmekle m&uuml;kelleftirler.</li>
<li>Uygunluk belgesi başvurunuzu&nbsp;<a href="http://www.sigorta.org.tr/">www.sigorta.org.tr</a>&nbsp;web sitesinden Ger&ccedil;ek ve T&uuml;zel Kişi sigorta acenteleri uygunluk belgesi başvuru sorgulama ekranından takip edebilirsiniz.</li>
</ol>
<p class="uk-scrollspy-inview "><strong>SİGORTA ACENTE BAŞVURU EVRAK VE DİLEK&Ccedil;ELERİ</strong></p>
<ul>
<li><a href="https://www.kmtso.org.tr/uploaded/1.docx">Levha Kayıt &Uuml;creti</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/2.docx">Sigorta Acenteleri Levha Kayıt Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/3.docx">Ger&ccedil;ek Sigorta Acenteleri i&ccedil;in İstenen Belgeler</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/4.docx">T&uuml;zel Sigorta Acenteleri i&ccedil;in İstenen Evraklar</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/5.docx">Şube İ&ccedil;in İstenen Evraklar</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/6.docx">Teknik Personel İ&ccedil;in İstenen Evraklar</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/7.docx">Şubeleşerek Teşkilatlanan Acenteler İ&ccedil;in Usul ve Esaslar</a></li>
<li><a title="Sigorta Acenteleri Asgari Fiziki Şartlar Tetkik Talebi Dilek&ccedil;esi" href="https://www.kmtso.org.tr/uploaded/8.doc">Fiziki Şartlar Tetkik Talebi Dilekcesi</a></li>
<li><a title="Sigorta Acenteleri Teknik Personel Girişi" href="https://www.kmtso.org.tr/uploaded/9.docx">Teknik Personel İşe Giriş Dilek&ccedil;esi</a></li>
<li><a title="Sigorta Acenteleri Teknik Personel Girişi" href="https://www.kmtso.org.tr/uploaded/10.docx">Teknik Personel İşten Ayrılış Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/11.docx">Sigorta Acenteleri Değişiklik Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/12.docx">Sigorta Acenteleri Adres Değişikliği İ&ccedil;in Gereken Evraklar</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/13.docx">Sigorta Acenteleri Ortaklık Değişiklik Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/14.docx">Acente Adres Statik Ip Telefon No. Değişikliği Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/14.docx">M&uuml;d&uuml;r atama Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/16.docx">M&uuml;d&uuml;r İşten Ayrılış Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/17.docx">Şube &Ouml;n Onay Başvuru Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/18.docx">Şube M&uuml;d&uuml;r&uuml; Şube Ataması</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/19.docx">Şube M&uuml;d&uuml;r&uuml; ve Teknik Personel Bigi (Form B &ndash; Ek 6)</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/20.docx">Şube Genel M&uuml;d&uuml;r ve Genel M&uuml;d&uuml;r Yardımcısı Bilgi Formu (Form A- Ek 5)</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/21.docx">Aynı Ofisi Paylaşan Birden Fazla Acente Taahh&uuml;tname</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/22.docx">Ger&ccedil;ek Kişi Malvarlığı Beyanı (Ek 7)</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/23.docx">T&uuml;zel Kişi Malvarlığı Beyanı(Ek 8)</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/24.docx">Mesleki Deneyim</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/25.xlsx">Organizasyon Şeması ve Tablolar</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/ek-1.doc">Ek 1</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/ek-2.doc">Ek 2</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/ek-5.doc">Ek 3</a></li>
<li><a href="https://www.kmtso.org.tr/wp-content/uploads/2024/09/Sbm-Dilekce.docx">Sbm Dilek&ccedil;e</a></li>
</ul>
<p class="uk-scrollspy-inview ">SİGORTA EKSPERLERİ BAŞVURU EVRAK VE DİLEK&Ccedil;ELERİ</p>
<ul>
<li><a href="https://www.kmtso.org.tr/uploaded/eksper-1.doc">Sigorta Eksperleri Levha Kaydı İ&ccedil;in İstenen Belgeler</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/eksper-2.docx">Sigorta Eksperleri İ&ccedil;in Levha Kaydı Başvuru Dilek&ccedil;esi</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/eksper-3.doc">Sigorta Eksperi İ&ccedil;in Bilgi Formu Ek 3</a></li>
<li><a href="https://www.kmtso.org.tr/uploaded/eksper4.doc">Sigorta Eksperleri İ&ccedil;in Taahh&uuml;tname Ek 2</a></li>
</ul>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2><strong>INSURANCE SERVICES</strong></h2>
<p>As Kahramanmaraş Chamber of Commerce and Industry, we provide comprehensive insurance services to protect our members' businesses and employees.</p>
<h3><strong>Our Services</strong></h3>
<h4><strong>1. Workplace Insurance</strong></h4>
<ul>
<li>Fire Insurance</li>
<li>DASK (Natural Disaster Insurance)</li>
<li>Machinery Breakdown Insurance</li>
<li>Electronic Equipment Insurance</li>
<li>Theft Insurance</li>
<li>Glass Breakage Insurance</li>
<li>Fire Insurance</li>
<li>DASK (Natural Disaster Insurance)</li>
<li>Machinery Breakdown Insurance</li>
<li>Electronic Equipment Insurance</li>
<li>Theft Insurance</li>
<li>Glass Breakage Insurance</li>
</ul>
<h4><strong>2. Business Insurance</strong></h4>
<ul>
<li>Commercial Vehicle Insurance</li>
<li>Transportation Insurance</li>
<li>Credit Insurance</li>
<li>Business Interruption Insurance</li>
<li>Product Liability Insurance</li>
<li>Commercial Vehicle Insurance</li>
<li>Transportation Insurance</li>
<li>Credit Insurance</li>
<li>Business Interruption Insurance</li>
<li>Product Liability Insurance</li>
</ul>
<h4><strong>3. Employee Insurance</strong></h4>
<ul>
<li>Group Life Insurance</li>
<li>Group Health Insurance</li>
<li>Work Accident Insurance</li>
<li>Professional Liability Insurance</li>
<li>Group Life Insurance</li>
<li>Group Health Insurance</li>
<li>Work Accident Insurance</li>
<li>Professional Liability Insurance</li>
</ul>
<h4><strong>4. Special Insurance</strong></h4>
<ul>
<li>Technology Insurance</li>
<li>Cyber Security Insurance</li>
<li>Director and Officer Liability Insurance</li>
<li>Export Credit Insurance</li>
<li>Technology Insurance</li>
<li>Cyber Security Insurance</li>
<li>Director and Officer Liability Insurance</li>
<li>Export Credit Insurance</li>
</ul>
<h3><strong>Our Advantages</strong></h3>
<ul>
<li>Special discounted premiums for chamber members</li>
<li>Fast and easy application process</li>
<li>Expert consulting service</li>
<li>Comprehensive insurance packages</li>
<li>24/7 support line</li>
<li>Fast claim assessment and payment process</li>
<li>Special discounted premiums for chamber members</li>
<li>Fast and easy application process</li>
<li>Expert consulting service</li>
<li>Comprehensive insurance packages</li>
<li>24/7 support line</li>
<li>Fast claim assessment and payment process</li>
</ul>
<h3><strong>Contact</strong></h3>
<p>For detailed information about our insurance services, you can contact us.</p>
<p><strong>Phone:</strong> 0344 235 00 00</p>
<p><strong>Email:</strong> info@kmtso.org.tr</p>
<p><strong>Address:</strong> Kahramanmaraş Chamber of Commerce and Industry</p>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
            
            <div class="insurance-tab-content" id="tab-process">
                <?php 
                $processTr = <<<PROCESS_TR
<div class="info-card">
    <h2><i class="fas fa-route"></i> Başvuru Süreci</h2>
    <p style="margin-bottom: 30px; color: #666;">Gerçek ve Tüzel Kişi Sigorta Acentelerinin uygunluk başvurusunda izlemesi gereken adımlar:</p>
    
    <div class="process-steps">
        <div class="process-step">
            <div class="step-number">1</div>
            <div class="step-content">
                <strong>Ticaret Sicil Kaydı</strong>
                <p>Kahramanmaraş Ticaret Sicil Memurluğu'nda tescil ve ilanı yapılmış, unvanı mevzuata uygun Gerçek veya Tüzel Kişilik mevcut olmalıdır.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">2</div>
            <div class="step-content">
                <strong>Online Başvuru</strong>
                <p><a href="http://www.sigorta.org.tr/" target="_blank" style="color: var(--primary-color); font-weight: 600;">www.sigorta.org.tr</a> web sitesinden (TOBB-AEKS) levhaya kaydın ilk aşaması olan sigorta acente başvuru işlemi online yapılmaktadır.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">3</div>
            <div class="step-content">
                <strong>E-posta Bildirimi</strong>
                <p>Bu işlemin akabinde belirtmiş olduğunuz e-mail hesabınıza levha kayıt no'su gelecek ve Kahramanmaraş Ticaret ve Sanayi Odası'na başvuru yapmanız hususu bildirilecektir.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">4</div>
            <div class="step-content">
                <strong>Oda Başvurusu</strong>
                <p>En kısa sürede Kahramanmaraş Ticaret ve Sanayi Odası sigorta işlemleri birimine istenilen belgelerle başvuru yapılmalıdır. Başvuru ile birlikte Asgari Fiziki Şartlar Tetkik ücretleri, Oda veznesine yatırılması talep edilecektir.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">5</div>
            <div class="step-content">
                <strong>Belge İnceleme</strong>
                <p>Sigorta İşlemleri Birimi sunduğunuz belgeleri inceler, şartların oluşması halinde levha kaydı başvurunuz kabul edilir. Eksik belge sunulması halinde belgeler teslim alınmaz.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">6</div>
            <div class="step-content">
                <strong>Fiziki Şartlar Tetkiki</strong>
                <p>Başvurunuz alındıktan hemen sonra, Birimimiz personeli Asgari Fiziki Şartların Tetkiki için firmanızı ziyaret ederek rapor hazırlayacaktır. Bu inceleme, Sigorta Acenteleri İcra Komitesinin belirlediği kriterlere göre yapılmaktadır.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">7</div>
            <div class="step-content">
                <strong>TOBB Onayı</strong>
                <p>Firmanın levha kaydı başvurusu onaylanması ile birlikte başvurunuz online olarak Odalar Birliği'ne iletilecektir. TOBB Sigortacılık Müdürlüğü tarafından belge incelemesi yapılır.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">8</div>
            <div class="step-content">
                <strong>Hazine Onayı</strong>
                <p>TOBB tarafından onaylanan başvurunuz online Hazine Müsteşarlığı Sigortacılık Genel Müdürlüğüne gönderilir. Genel Müdürlük onayı şirketinizin sigorta acentesi uygunluk belgesi aldığı anlamına gelir.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">9</div>
            <div class="step-content">
                <strong>Levha Kaydı</strong>
                <p>Yatırılan ücretin kayıtlara geçmesi ile birlikte şirketiniz Hazine Müsteşarlığı Sigortacılık Genel Müdürlüğü'nün levhaya kayıtlı acenteler listesinde görülecektir.</p>
            </div>
        </div>
    </div>
    
    <div class="alert-box" style="margin-top: 30px;">
        <strong><i class="fas fa-info-circle"></i> Önemli Notlar</strong>
        <ul style="margin: 15px 0 0 20px; line-height: 2;">
            <li>İç yönerge ile sınırlı yetkili atanacak olan acente müdürü "5684 sayılı sigortacılık kanunu uyarınca yapılacak olan iş ve işlemlerden münferiden yetkili" olması gerekmektedir.</li>
            <li>Başka faaliyet yasağı: Kanunun 23 üncü maddesinin onuncu fıkrasında geçen başka faaliyet yasağı, yalnızca acentelik faaliyeti yürütülen ticari işletme ile sınırlıdır.</li>
            <li>Levha kaydını takiben altı ay içersinde bir sigorta şirketiyle acentelik sözleşmesi kurulmaz ise levha kaydınızın silinmesi yasal bir gerekliliktir.</li>
            <li>Her türlü değişiklik ve yenilikleri (Ortaklık yapısı, teknik personel, adres, unvan vb.) 10 iş günü içinde Birimimize yazılı olarak bildirmekle mükelleftirler.</li>
            <li>Uygunluk belgesi başvurunuzu <a href="http://www.sigorta.org.tr/" target="_blank" style="color: var(--primary-color); font-weight: 600;">www.sigorta.org.tr</a> web sitesinden takip edebilirsiniz.</li>
        </ul>
    </div>
</div>
PROCESS_TR;
                
                $processEn = <<<PROCESS_EN
<div class="info-card">
    <h2><i class="fas fa-route"></i> Application Process</h2>
    <p style="margin-bottom: 30px; color: #666;">Steps to be followed in the compliance application of Real and Legal Person Insurance Agencies:</p>
    
    <div class="process-steps">
        <div class="process-step">
            <div class="step-number">1</div>
            <div class="step-content">
                <strong>Trade Registry Registration</strong>
                <p>A Real or Legal Person registered and announced at Kahramanmaraş Trade Registry Office with a title compliant with regulations must exist.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">2</div>
            <div class="step-content">
                <strong>Online Application</strong>
                <p>The insurance agency application process, which is the first stage of plate registration (TOBB-AEKS), is done online from the <a href="http://www.sigorta.org.tr/" target="_blank" style="color: var(--primary-color); font-weight: 600;">www.sigorta.org.tr</a> website.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">3</div>
            <div class="step-content">
                <strong>Email Notification</strong>
                <p>Following this process, the plate registration number will be sent to your specified email account and you will be notified to apply to Kahramanmaraş Chamber of Commerce and Industry.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">4</div>
            <div class="step-content">
                <strong>Chamber Application</strong>
                <p>Application must be made to Kahramanmaraş Chamber of Commerce and Industry insurance operations unit with the required documents as soon as possible. Minimum Physical Conditions Examination fees must be deposited to the Chamber cashier along with the application.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">5</div>
            <div class="step-content">
                <strong>Document Review</strong>
                <p>The Insurance Operations Unit reviews the documents you submit, and if the conditions are met, your plate registration application is accepted. If incomplete documents are submitted, the documents are not accepted.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">6</div>
            <div class="step-content">
                <strong>Physical Conditions Examination</strong>
                <p>Immediately after your application is received, our unit personnel will visit your company to prepare a report for the Minimum Physical Conditions Examination. This examination is conducted according to the criteria determined by the Insurance Agencies Executive Committee.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">7</div>
            <div class="step-content">
                <strong>TOBB Approval</strong>
                <p>Once the company's plate registration application is approved, your application will be forwarded online to the Union of Chambers. Document review is conducted by TOBB Insurance Directorate.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">8</div>
            <div class="step-content">
                <strong>Treasury Approval</strong>
                <p>Your application approved by TOBB is sent online to the Undersecretariat of Treasury General Directorate of Insurance. General Directorate approval means that your company has received the insurance agency compliance certificate.</p>
            </div>
        </div>
        
        <div class="process-step">
            <div class="step-number">9</div>
            <div class="step-content">
                <strong>Plate Registration</strong>
                <p>Once the deposited fee is recorded, your company will appear on the list of agencies registered with the plate of the Undersecretariat of Treasury General Directorate of Insurance.</p>
            </div>
        </div>
    </div>
</div>
PROCESS_EN;
                
                echo $currentLang === 'tr' ? $processTr : $processEn;
                ?>
            </div>
            
            <div class="insurance-tab-content" id="tab-documents">
                <?php 
                $documentsTr = <<<DOCUMENTS_TR
<div class="info-card">
    <h2><i class="fas fa-file-alt"></i> Sigorta Acente Başvuru Evrak ve Dilekçeleri</h2>
    
    <div class="document-grid">
        <a href="https://www.kmtso.org.tr/uploaded/1.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Levha Kayıt Ücreti</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/2.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Acenteleri Levha Kayıt Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/3.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Gerçek Sigorta Acenteleri için İstenen Belgeler</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/4.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Tüzel Sigorta Acenteleri için İstenen Evraklar</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/5.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Şube İçin İstenen Evraklar</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/6.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Teknik Personel İçin İstenen Evraklar</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/7.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Şubeleşerek Teşkilatlanan Acenteler İçin Usul ve Esaslar</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/8.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Fiziki Şartlar Tetkik Talebi Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/9.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Teknik Personel İşe Giriş Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/10.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Teknik Personel İşten Ayrılış Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/11.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Acenteleri Değişiklik Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/12.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Acenteleri Adres Değişikliği İçin Gereken Evraklar</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/13.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Acenteleri Ortaklık Değişiklik Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/14.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Acente Adres Statik Ip Telefon No. Değişikliği Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/14.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Müdür Atama Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/16.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Müdür İşten Ayrılış Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/17.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Şube Ön Onay Başvuru Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/18.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Şube Müdürü Şube Ataması</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/19.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Şube Müdürü ve Teknik Personel Bilgi (Form B – Ek 6)</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/20.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Şube Genel Müdür ve Genel Müdür Yardımcısı Bilgi Formu (Form A- Ek 5)</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/21.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Aynı Ofisi Paylaşan Birden Fazla Acente Taahhütname</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/22.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Gerçek Kişi Malvarlığı Beyanı (Ek 7)</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/23.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Tüzel Kişi Malvarlığı Beyanı (Ek 8)</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/24.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Mesleki Deneyim</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/25.xlsx" target="_blank" class="document-item">
            <i class="fas fa-file-excel"></i>
            <div class="document-item-content">
                <div class="doc-title">Organizasyon Şeması ve Tablolar</div>
                <div class="doc-type">Excel Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/ek-1.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Ek 1</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/ek-2.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Ek 2</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/ek-5.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Ek 3</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/wp-content/uploads/2024/09/Sbm-Dilekce.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">SBM Dilekçe</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
    </div>
</div>
DOCUMENTS_TR;
                
                $documentsEn = <<<DOCUMENTS_EN
<div class="info-card">
    <h2><i class="fas fa-file-alt"></i> Insurance Agency Application Documents and Petitions</h2>
    
    <div class="document-grid">
        <a href="https://www.kmtso.org.tr/uploaded/1.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Plate Registration Fee</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/2.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Insurance Agencies Plate Registration Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/3.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Required Documents for Real Insurance Agencies</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/4.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Required Documents for Legal Insurance Agencies</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/5.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Required Documents for Branch</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/6.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Required Documents for Technical Personnel</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/7.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Procedures and Principles for Agencies Organized as Branches</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/8.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Physical Conditions Examination Request Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/9.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Technical Personnel Employment Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/10.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Technical Personnel Resignation Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/11.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Insurance Agencies Change Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/12.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Required Documents for Insurance Agencies Address Change</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/13.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Insurance Agencies Partnership Change Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/14.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Agency Address Static IP Phone No. Change Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/14.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Manager Appointment Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/16.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Manager Resignation Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/17.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Branch Pre-Approval Application Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/18.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Branch Manager Branch Assignment</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/19.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Branch Manager and Technical Personnel Information (Form B – Annex 6)</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/20.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Branch General Manager and Assistant General Manager Information Form (Form A- Annex 5)</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/21.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Commitment Letter for Multiple Agencies Sharing the Same Office</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/22.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Real Person Asset Declaration (Annex 7)</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/23.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Legal Person Asset Declaration (Annex 8)</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/24.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Professional Experience</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/25.xlsx" target="_blank" class="document-item">
            <i class="fas fa-file-excel"></i>
            <div class="document-item-content">
                <div class="doc-title">Organization Chart and Tables</div>
                <div class="doc-type">Excel File</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/ek-1.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Annex 1</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/ek-2.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Annex 2</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/ek-5.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Annex 3</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/wp-content/uploads/2024/09/Sbm-Dilekce.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">SBM Petition</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
    </div>
</div>
DOCUMENTS_EN;
                
                echo $currentLang === 'tr' ? $documentsTr : $documentsEn;
                ?>
            </div>
            
            <div class="insurance-tab-content" id="tab-experts">
                <?php 
                $expertsTr = <<<EXPERTS_TR
<div class="info-card">
    <h2><i class="fas fa-user-tie"></i> Sigorta Eksperleri Başvuru Evrak ve Dilekçeleri</h2>
    
    <div class="document-grid">
        <a href="https://www.kmtso.org.tr/uploaded/eksper-1.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Eksperleri Levha Kaydı İçin İstenen Belgeler</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/eksper-2.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Eksperleri İçin Levha Kaydı Başvuru Dilekçesi</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/eksper-3.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Eksperi İçin Bilgi Formu Ek 3</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/eksper4.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Sigorta Eksperleri İçin Taahhütname Ek 2</div>
                <div class="doc-type">Word Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
    </div>
</div>
EXPERTS_TR;
                
                $expertsEn = <<<EXPERTS_EN
<div class="info-card">
    <h2><i class="fas fa-user-tie"></i> Insurance Experts Application Documents and Petitions</h2>
    
    <div class="document-grid">
        <a href="https://www.kmtso.org.tr/uploaded/eksper-1.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Required Documents for Insurance Experts Plate Registration</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/eksper-2.docx" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Plate Registration Application Petition for Insurance Experts</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/eksper-3.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Information Form Annex 3 for Insurance Expert</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
        
        <a href="https://www.kmtso.org.tr/uploaded/eksper4.doc" target="_blank" class="document-item">
            <i class="fas fa-file-word"></i>
            <div class="document-item-content">
                <div class="doc-title">Commitment Letter Annex 2 for Insurance Experts</div>
                <div class="doc-type">Word Document</div>
            </div>
            <i class="fas fa-external-link-alt external-icon"></i>
        </a>
    </div>
</div>
EXPERTS_EN;
                
                echo $currentLang === 'tr' ? $expertsTr : $expertsEn;
                ?>
            </div>
        </div>
    </section>

    <script>
    function showTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.insurance-tab-content').forEach(content => {
            content.classList.remove('active');
        });
        
        // Remove active class from all buttons
        document.querySelectorAll('.insurance-tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected tab content
        document.getElementById('tab-' + tabName).classList.add('active');
        
        // Add active class to clicked button
        event.target.classList.add('active');
        
        // Scroll to top of content
        document.querySelector('.insurance-page').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
