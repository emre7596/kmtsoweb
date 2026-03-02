<?php
$pageTitle = "Sigorta Uygunluk Belgesi";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Sigorta Uygunluk Belgesi' : 'Insurance Compliance Certificate';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$stepsTr = [
    'Kahramanmaraş Ticaret Sicil Memurluğu\'nda tescil ve ilanı yapılmış, unvanı mevzuata uygun Gerçek veya Tüzel Kişilik mevcut olmalıdır. (X Sigorta Aracılık Hiz. Ltd. Şti., X Sigorta Acenteliği Hiz. Ltd. Şti. veya A.Ş.)',
    'www.sigorta.org.tr web sitesinden (TOBB-AEKS) levhaya kaydın ilk aşaması olan sigorta acente başvuru işlemi online yapılmaktadır.',
    'Bu işlemin akabinde belirtmiş olduğunuz e-mail hesabınıza levha kayıt numarası gelecek ve Kahramanmaraş Ticaret ve Sanayi Odası\'na başvuru yapmanız hususu bildirilecektir.',
    'En kısa sürede Kahramanmaraş Ticaret ve Sanayi Odası sigorta işlemleri birimine istenilen belgelerle başvuru yapılmalıdır.',
    'Başvuru ile birlikte Asgari Fiziki Şartlar Tetkik ücretleri, Oda veznesine yatırılması talep edilecektir.',
    'Sigorta İşlemleri Birimi sunduğunuz belgeleri inceler, şartların oluşması halinde levha kaydı başvurunuz kabul edilir. Eksik belge sunulması halinde belgeler teslim alınmaz. Bu sebeple üyelerimizin işlem yapacak birim personeli ile iletişim içerisinde olması tavsiye edilir.',
    'Başvurunuz alındıktan hemen sonra, birimimiz personeli Asgari Fiziki Şartların Tetkiki için firmanızı ziyaret ederek rapor hazırlayacaktır. Bu inceleme, Sigorta Acenteleri İcra Komitesinin belirlediği kriterlere göre yapılmaktadır. Raporun olumlu olmaması halinde levha kaydı başvurunuz kabul edilemeyecektir.',
    'Firmanın levha kaydı başvurusu onaylanması ile birlikte başvurunuz online olarak Odalar Birliği\'ne iletilecektir. TOBB Sigortacılık Müdürlüğü tarafından belge incelemesi yapılmaz. Yapılan inceleme TOBB-AEKS başvurunuzdaki bilgiler (Şirket Ortakları, Teknik Personel, Unvan vb.) ile Birimimizin onay verdiği hususların onay için gereken şartları taşıyıp taşımadığı yönündedir.',
    'İç yönerge ile sınırlı yetkili atanacak olan acente müdürü, 5684 sayılı Sigortacılık Kanunu uyarınca yapılacak iş ve işlemlerden münferiden yetkili olmalıdır. Münferit yetkiye sahip olmayan acente müdürünün onayı 2016/27 sayılı Genelgenin 5/1 maddesi gereğince onaylanmamaktadır.',
    'Başka faaliyet yasağı: Kanunun 23. maddesinin onuncu fıkrasında geçen başka faaliyet yasağı, yalnızca acentelik faaliyeti yürütülen ticari işletme ile sınırlıdır. Bu kapsamda, acentelik faaliyeti yürütülecek işletmede sigortacılık iş ve işlemleri ile sigortacılıkla bağlantılı diğer aracılık faaliyetleri dışındaki bir işle iştigal edilmesi mümkün değildir. Trafik takip işlemleri, fatura ödemelerine aracılık edilmesi vb. işler sigortacılıkla bağlantılı diğer aracılık faaliyetleri kapsamında değerlendirilmez.',
    'TOBB tarafından onaylanan başvurunuz online Hazine Müsteşarlığı Sigortacılık Genel Müdürlüğü\'ne gönderilir. Genel Müdürlük incelemesi TOBB incelemesiyle aynı şekilde yapılır.',
    'Hazine Müsteşarlığı Sigortacılık Genel Müdürlüğü\'nün onayı şirketinizin sigorta acentesi uygunluk belgesi aldığı anlamına gelir. Ancak bu işlem sonrası TOBB\'nin banka hesabına levha kayıt ücreti yatırılır.',
    'Yatırılan ücretin kayıtlara geçmesi ile birlikte şirketiniz Hazine Müsteşarlığı Sigortacılık Genel Müdürlüğü\'nün levhaya kayıtlı acenteler listesinde görülecektir.',
    'Sigorta acenteniz bir sigorta şirketi/leri ile acentelik sözleşmesi yapma hakkına sahip olacaktır. Ancak, levha kaydını takiben altı ay içerisinde bir sigorta şirketiyle acentelik sözleşmesi kurulmaz ise levha kaydınızın silinmesi yasal bir gerekliliktir.',
    'Sigorta Acenteleri şirketleri ile ilgili her türlü değişiklik ve yenilikleri (Ortaklık yapısı, teknik personel, adres, unvan vb.) 10 iş günü içinde Birimimize yazılı olarak bildirmekle mükelleftirler.',
    'Uygunluk belgesi başvurunuzu www.sigorta.org.tr web sitesinden Gerçek ve Tüzel Kişi sigorta acenteleri uygunluk belgesi başvuru sorgulama ekranından takip edebilirsiniz.'
];

$documentsAcente = [
    ['label' => 'Levha Kayıt Ücreti', 'url' => 'https://www.kmtso.org.tr/uploaded/1.docx'],
    ['label' => 'Sigorta Acenteleri Levha Kayıt Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/2.docx'],
    ['label' => 'Gerçek Sigorta Acenteleri için İstenen Belgeler', 'url' => 'https://www.kmtso.org.tr/uploaded/3.docx'],
    ['label' => 'Tüzel Sigorta Acenteleri için İstenen Evraklar', 'url' => 'https://www.kmtso.org.tr/uploaded/4.docx'],
    ['label' => 'Şube İçin İstenen Evraklar', 'url' => 'https://www.kmtso.org.tr/uploaded/5.docx'],
    ['label' => 'Teknik Personel İçin İstenen Evraklar', 'url' => 'https://www.kmtso.org.tr/uploaded/6.docx'],
    ['label' => 'Şubeleşerek Teşkilatlanan Acenteler İçin Usul ve Esaslar', 'url' => 'https://www.kmtso.org.tr/uploaded/7.docx'],
    ['label' => 'Fiziki Şartlar Tetkik Talebi Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/8.doc'],
    ['label' => 'Teknik Personel İşe Giriş Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/9.docx'],
    ['label' => 'Teknik Personel İşten Ayrılış Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/10.docx'],
    ['label' => 'Sigorta Acenteleri Değişiklik Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/11.docx'],
    ['label' => 'Sigorta Acenteleri Adres Değişikliği İçin Gereken Evraklar', 'url' => 'https://www.kmtso.org.tr/uploaded/12.docx'],
    ['label' => 'Sigorta Acenteleri Ortaklık Değişiklik Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/13.docx'],
    ['label' => 'Acente Adres Statik IP Telefon No. Değişikliği Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/14.docx'],
    ['label' => 'Müdür Atama Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/14.docx'],
    ['label' => 'Müdür İşten Ayrılış Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/16.docx'],
    ['label' => 'Şube Ön Onay Başvuru Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/17.docx'],
    ['label' => 'Şube Müdürü Şube Ataması', 'url' => 'https://www.kmtso.org.tr/uploaded/18.docx'],
    ['label' => 'Şube Müdürü ve Teknik Personel Bilgi (Form B – Ek 6)', 'url' => 'https://www.kmtso.org.tr/uploaded/19.docx'],
    ['label' => 'Şube Genel Müdür ve Genel Müdür Yardımcısı Bilgi Formu (Form A - Ek 5)', 'url' => 'https://www.kmtso.org.tr/uploaded/20.docx'],
    ['label' => 'Aynı Ofisi Paylaşan Birden Fazla Acente Taahhütname', 'url' => 'https://www.kmtso.org.tr/uploaded/21.docx'],
    ['label' => 'Gerçek Kişi Malvarlığı Beyanı (Ek 7)', 'url' => 'https://www.kmtso.org.tr/uploaded/22.docx'],
    ['label' => 'Tüzel Kişi Malvarlığı Beyanı (Ek 8)', 'url' => 'https://www.kmtso.org.tr/uploaded/23.docx'],
    ['label' => 'Mesleki Deneyim', 'url' => 'https://www.kmtso.org.tr/uploaded/24.docx'],
    ['label' => 'Organizasyon Şeması ve Tablolar', 'url' => 'https://www.kmtso.org.tr/uploaded/25.xlsx'],
    ['label' => 'Ek 1', 'url' => 'https://www.kmtso.org.tr/uploaded/ek-1.doc'],
    ['label' => 'Ek 2', 'url' => 'https://www.kmtso.org.tr/uploaded/ek-2.doc'],
    ['label' => 'Ek 3', 'url' => 'https://www.kmtso.org.tr/uploaded/ek-5.doc'],
    ['label' => 'SBM Dilekçe', 'url' => 'https://www.kmtso.org.tr/wp-content/uploads/2024/09/Sbm-Dilekce.docx']
];

$documentsEksper = [
    ['label' => 'Sigorta Eksperleri Levha Kaydı İçin İstenen Belgeler', 'url' => 'https://www.kmtso.org.tr/uploaded/eksper-1.doc'],
    ['label' => 'Sigorta Eksperleri İçin Levha Kaydı Başvuru Dilekçesi', 'url' => 'https://www.kmtso.org.tr/uploaded/eksper-2.docx'],
    ['label' => 'Sigorta Eksperi İçin Bilgi Formu Ek 3', 'url' => 'https://www.kmtso.org.tr/uploaded/eksper-3.doc'],
    ['label' => 'Sigorta Eksperleri İçin Taahhütname Ek 2', 'url' => 'https://www.kmtso.org.tr/uploaded/eksper4.doc']
];

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .insurance-approval-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .approval-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .approval-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .approval-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 820px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .approval-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
    }
    .approval-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-md);
        padding: 26px;
        border: 1px solid #eef2f6;
    }
    .approval-card h2 {
        margin: 0 0 16px 0;
        font-size: 20px;
        color: #111827;
    }
    .approval-card p {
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
    .list-clean {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 10px;
    }
    .list-clean li {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        color: #374151;
        font-size: 14px;
    }
    .list-clean i {
        color: var(--primary-color);
        margin-top: 3px;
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
    .steps {
        display: grid;
        gap: 12px;
        margin: 12px 0 4px 0;
    }
    .steps li {
        background: #f9fbff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 14px;
        color: #374151;
        line-height: 1.6;
    }
    .doc-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 12px;
        margin-top: 10px;
    }
    .doc-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: #f9fbff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13px;
        color: #1f2937;
        font-weight: 600;
        text-decoration: none;
    }
    .doc-item i {
        color: var(--primary-color);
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
    @media (max-width: 991px) {
        .approval-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="insurance-approval-page">
    <div class="container">
        <div class="approval-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Sigorta uygunluk belgesi süreçleri, başvuru şartları ve gerekli evraklar için bu sayfadan güncel bilgilere ulaşabilirsiniz.'
                    : 'Content will be updated by the administration.'); ?>
            </p>
        </div>

        <div class="approval-grid">
            <aside class="approval-card">
                <span class="badge-info"><i class="fas fa-shield-alt"></i>
                    <?php echo htmlspecialchars($currentLang === 'tr' ? 'Hızlı Menü' : 'Quick Menu'); ?>
                </span>
                <div class="quick-links" style="margin-top: 16px;">
                    <a href="#genel"><i class="fas fa-info-circle"></i><?php echo htmlspecialchars($currentLang === 'tr' ? 'Genel Bilgiler' : 'Overview'); ?></a>
                    <a href="#basvuru"><i class="fas fa-list-ol"></i><?php echo htmlspecialchars($currentLang === 'tr' ? 'Başvuru Yöntemi' : 'Application Steps'); ?></a>
                    <a href="#evraklar"><i class="fas fa-file-alt"></i><?php echo htmlspecialchars($currentLang === 'tr' ? 'Başvuru Evrakları' : 'Documents'); ?></a>
                    <a href="#eksper"><i class="fas fa-clipboard-list"></i><?php echo htmlspecialchars($currentLang === 'tr' ? 'Eksper Evrakları' : 'Expert Documents'); ?></a>
                </div>

                <div class="approval-card" style="margin-top: 18px; padding: 18px;">
                    <h2 style="font-size: 16px;"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Bilgilendirme' : 'Information'); ?></h2>
                    <ul class="list-clean">
                        <li><i class="fas fa-check-circle"></i>
                            <?php echo htmlspecialchars($currentLang === 'tr'
                                ? 'Sigortacılık işlemleri TOBB tarafından görevlendirilen odalarca yürütülür.'
                                : 'Content will be updated by the administration.'); ?>
                        </li>
                        <li><i class="fas fa-check-circle"></i>
                            <?php echo htmlspecialchars($currentLang === 'tr'
                                ? 'Güncel duyurular ve detaylar için sigorta.org.tr takip edilmelidir.'
                                : 'Content will be updated by the administration.'); ?>
                        </li>
                    </ul>
                </div>

                <div class="contact-card" style="margin-top: 18px;">
                    <h3><?php echo htmlspecialchars($currentLang === 'tr' ? 'İletişim' : 'Contact'); ?></h3>
                    <p><?php echo htmlspecialchars($currentLang === 'tr'
                        ? 'Detaylı bilgi ve başvuru takibi için bize ulaşın.'
                        : 'Contact us for detailed information and application tracking.'); ?></p>
                    <a href="tel:03442353220"><i class="fas fa-phone"></i> 0344 235 32 20</a><br>
                    <a href="mailto:info@kmtso.org.tr"><i class="fas fa-envelope"></i> info@kmtso.org.tr</a>
                </div>
            </aside>

            <main class="approval-card">
                <div id="genel" class="section-block">
                    <h2><?php echo htmlspecialchars($currentLang === 'tr' ? 'Sigorta ve Uygunluk Belgesi' : 'Insurance Compliance'); ?></h2>
                    <p><strong>5684 sayılı Sigortacılık Kanunu (Resmi Gazete: 14.06.2007 tarih, 26552 sayı) ile Sigorta Acenteliği Yönetmeliği (Resmi Gazete: 22.04.2014 tarih, 28980 sayı) yürürlüğe girmiştir.</strong></p>
                    <p><strong>Söz konusu kanun ve yönetmelik çerçevesinde, sigortacılık işlemlerini yürütme yetkisi Türkiye Odalar ve Borsalar Birliği (TOBB) tarafından görevlendirilmiş Odalara devredilmiştir. Uygulamalarla ilgili olarak ortaya çıkan sorunlar için Hazine Müsteşarlığı'nın 2014/8 numaralı genelgesi yayınlanmıştır.</strong></p>
                    <p><strong>Sigorta acentesi üyelerimizin, öncelikle yukarıda açıklanan yönetmelik ve genelge hükümlerini bilmesi gerekmektedir. Konuyla ilgili olarak TOBB'un bünyesinde kurulan Sigorta Müdürlüğü'nün <a href="https://www.sigorta.org.tr" target="_blank" rel="noopener">www.sigorta.org.tr</a> web adresinde gerekli ve ayrıntılı açıklama da mevcuttur.</strong></p>
                </div>

                <div id="basvuru" class="section-block">
                    <h2><?php echo htmlspecialchars($currentLang === 'tr' ? 'Başvuru Yöntemi' : 'Application Steps'); ?></h2>
                    <ol class="steps">
                        <?php foreach ($stepsTr as $step): ?>
                            <li><?php echo htmlspecialchars($step); ?></li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <div id="evraklar" class="section-block">
                    <h2><?php echo htmlspecialchars($currentLang === 'tr' ? 'Sigorta Acentesi Başvuru Evrakları' : 'Agency Application Documents'); ?></h2>
                    <div class="doc-grid">
                        <?php foreach ($documentsAcente as $doc): ?>
                            <a class="doc-item" href="<?php echo htmlspecialchars($doc['url']); ?>" target="_blank" rel="noopener">
                                <span><?php echo htmlspecialchars($doc['label']); ?></span>
                                <i class="fas fa-download"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="eksper" class="section-block">
                    <h2><?php echo htmlspecialchars($currentLang === 'tr' ? 'Sigorta Eksperleri Başvuru Evrakları' : 'Expert Application Documents'); ?></h2>
                    <div class="doc-grid">
                        <?php foreach ($documentsEksper as $doc): ?>
                            <a class="doc-item" href="<?php echo htmlspecialchars($doc['url']); ?>" target="_blank" rel="noopener">
                                <span><?php echo htmlspecialchars($doc['label']); ?></span>
                                <i class="fas fa-download"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
