<?php
$pageTitle = "Kalite Politikamız";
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
                echo htmlspecialchars($currentLang === 'tr' ? 'Kalite Politikamız' : 'Our Quality Policy');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<h2><strong>MİSYONUMUZ</strong></h2>
<p>İş dünyasının sesi olarak Kahramanmaraş'ta ekonomik refahın ve yaşam kalitesinin artırılması için hizmet etmek.</p>

<h2><strong>VİZYONUMUZ</strong></h2>
<p>Kahramanmaraş'ı Türkiye'nin en güçlü üretim merkezlerinden birisi haline getirmek hedefiyle, üyelerimize maksimum değer sağlayarak Kahramanmaraş tüccar ve sanayicisinin yüksek katma değer üretmesine, rekabet gücünün artırılmasına katkıda bulunmak ve başta ilimiz olmak üzere ülkemizin ekonomik, teknolojik, sosyal ve kültürel gelişiminde itici güç oluşturmak.</p>

<h2><strong>TEMEL DEĞERLERİMİZ</strong></h2>
<p>Tüm çalışmalarımızda üyelerimize ve kamuoyuna gözeteceği temel değerler şunlardır:</p>
<ul>
<li>Tüm taraflara eşit mesafede, ayrımcılık yapmadan <strong>TARAFSIZ</strong> kalmak,</li>
<li><strong>ŞEFFAFLIK VE HESAP VEREBİLİR</strong> olmak,</li>
<li>Tüm öneri, talep ve şikayetlere <strong>DUYARLI</strong> olmak</li>
<li><strong>KATILIMCI</strong> bir yaklaşım sergilemek</li>
<li>İlgili ulusal ve uluslararası kurum/kuruluşlarla yakın <strong>İŞBİRLİĞİ ve DAYANIŞMA</strong> içinde çalışmak,</li>
<li><strong>ÜYE ODAKLI HİZMET ANLAYIŞI</strong> ile çalışmak</li>
<li><strong>ETKİN, HIZLI ve KALİTELİ HİZMET</strong> vermek</li>
<li>Üyelerimizle <strong>SAĞLIKLI İLETİŞİM</strong> kurarak oda-üye bütünleşmesini sağlamak</li>
<li>Tüm sektörlerde <strong>ÇEVREYE SAYGILI</strong>, sürdürülebilir büyümeyi desteklemek</li>
<li><strong>GÜLER YÜZLÜ</strong> hizmet sunmak</li>
<li>Hizmetlerimizi; <strong>ZAMANINDA ve DOĞRU</strong> olarak sunmak</li>
</ul>

<h2><strong>KALİTE POLİTİKAMIZ</strong></h2>
<p>Tüm çalışanları ile birlikte üyelerimizin, kuruluş kanunumuz çerçevesindeki her türlü isteklerini beklentilerinin de üzerinde karşılayarak, Kalite Sistemi yapısını ve etkin işleyişini iyileştirerek, memnuniyetini sürekli arttırmaktır.</p>

<h2><strong>HABERLEŞME POLİTİKASI</strong></h2>
<p>"Kahramanmaraş Ticaret ve Sanayi Odası'nın haberleşme politikası; şehrin ekonomik ve sosyal kalkınmasına en çok katkıyı sağlamak üzere, sürdürülebilir büyüme ve sektörel katma değer ve ürün çeşitliliği ile uluslararasılaşma ve rekabet edebilirliği artıracak bilgi ve görüşlerin paylaşımını, haberleşme araçları vasıtasıyla gerçekleştirmek ve üyelerimizin, paydaş kurum ve kuruluşların ve halkın iletişimini sağlıklı, zamanında ve doğru bilgilerle sağlamaktır."</p>

<h2><strong>KAHRAMANMARAŞ TİCARET VE SANAYİ ODASI OLARAK MİSYON, VİZYON VE İLKELERİMİZ ÇERÇEVESİNDE TAKİP ETMEYİ TAAHHÜT ETTİĞİMİZ POLİTİKALARIMIZ AŞAĞIDADIR</strong></h2>

<h3><strong>Yönetim Politikamız</strong></h3>
<p>Toplam kalite yönetim felsefesini benimsemiş, öğrenen ve gelişen bir organizasyon olarak, faaliyetlerinde üye odaklı olmayı, hizmet standartlarını geliştirmeyi, hizmetlerini etkin ve verimli üretmeyi, paydaşlarına değer yaratmayı, katılımcı, yaratıcı ve yeniliklere açık olmayı taahhüt eder.</p>

<h3><strong>Kurumsal İtibarın Yönetimi Politikamız</strong></h3>
<p>Tüm faaliyetlerinde kurumsal yönetişim anlayışı ile paydaşlarının ve toplumun beklentilerini karşılamaya özen gösterir. KMTSO, benimsediği kurumsal ilkeler, kendisine duyulan güven, açıklık, iş ve toplum etiği yaklaşımı ile iletişim kalitesini korumayı, geliştirmeyi ve hedef kitlelerinde oluşturduğu olumlu algıyı önemser, izler ve uygulamalarına yansıtır.</p>

<h3><strong>İş Sağlığı ve Güvenliği Politikamız</strong></h3>
<p>Faaliyetlerimizin gerçekleşmesinden etkilenebilecek tüm paydaşlarına güvenli ve sağlıklı bir çalışma ortamı sağlar, gerekli tüm önlemleri alır ve uygular.</p>

<h3><strong>Sosyal Sorumluluk Politikamız</strong></h3>
<p>Tüm faaliyetlerinde sosyal sorumluluk ve sürdürülebilirlik anlayışı ile hareket etmeyi taahhüt eder. Bu kapsamda hizmet kalitesini artırırken çevresel duyarlılığı ve içinde bulunduğu toplumun beklentilerini ön planda tutar ve destekler.</p>

<h3><strong>Üye İlişkileri Politikamız</strong></h3>
<p>Çözüm odaklılık, şeffaflık ve hesap verebilirlik ilkeleri doğrultusunda üye ilişkilerini yönetir. Üyelerinin iletişim gereksinimlerini belirler ve yönetir. KMTSO, üyelerinin şikâyet, dilek ve önerilerini kolayca iletebildiği, bu taleplerin hızlı, etkin, objektif, adil ve gizlilikle ele alındığı, yasalara uygun şekilde değerlendirildiği ve gerekli iyileştirmelerin yapılarak üye odaklı yaklaşımın takip edildiği bir üye memnuniyet sistemini taahhüt eder.</p>

<h3><strong>İnsan Kaynakları Politikamız</strong></h3>
<p>Misyon ve vizyonunun çalışanlarının etkin katkısı ile gerçekleşeceği inancıyla, insan kaynağını planlamak, uygun işe uygun kişiyi seçerek işe almak, görevlendirmek, eğitmek ve güçlendirmek, performans yönetimi, kariyer planlaması çalışmalarını yürütmek, kariyer gelişimini sağlamak, motivasyonu artırarak çalışan bağlılığını geliştirmek için yasal mevzuata uyumlu İnsan Kaynakları uygulamalarını benimser. Uygulamaların etkililiğine yönelik olarak birimler arası sağlıklı bilgi akışı, koordinasyon ve iletişimi güvence altına alır.</p>

<h3><strong>Tanıtım Politikamız</strong></h3>
<p>Misyon, vizyon ve değerleri doğrultusunda vermekte olduğu ve vermeyi planladığı hizmetlerini uygun kanallardan tanıtır. Hizmet kalitesini yükselterek üye sayısını arttırmayı benimser.</p>

<h3><strong>Bilgi Yönetimi Politikamız</strong></h3>
<p>Güncel ve güvenilir bilgiyi karar alma süreçlerinde etkin kullanmak ve iş sürekliliğini sağlamak amacıyla; gizlilik, bütünlük ve erişilebilirlik ilkelerini dikkate alır, üyelerine ait bilginin güvenliğini sağlar, teknolojiyi yakından izler, yeni, uygun, güvenli ve çevreye duyarlı teknolojilerle iş süreçlerini donatır.</p>

<h3><strong>Mali Kaynakların Yönetimi Politikamız</strong></h3>
<p>Stratejik amaçlarını gerçekleştirmek ve varlığının sürekliliğini sağlamak için ihtiyaç duyduğu mali kaynaklarını, şeffaflık, hesap verebilirlik ilkelerini esas alarak, riskin en az olduğu alanda değerlendirir, mevzuatlarla tanımlanmış yetki ve sorumluluklarla etkin bir şekilde yönetir.</p>

<h3><strong>Tedarik Yönetimi Politikamız</strong></h3>
<p>Hizmetlerinin sürekliliğinin sağlanması için ihtiyaç duyduğu mal ve hizmet alımlarını; geçerli olan yasa ve yönetmeliklere uygun hareket eden, çevreye duyarlı ve üye odaklı hizmet yaklaşımını benimsemiş, ilk elden, yetkili ve yerel tedarikçilerden sağlar. Bu tedarikçilerle sürdürülebilir işbirliklerinin kurulmasını ve performanslarının geliştirilmesini hedefler.</p>

<h3><strong>Sabit Varlıkların Yönetimi Politikamız</strong></h3>
<p>Sabit varlıklarını güvenli, çevreye duyarlı ve uzun ömürlü kullanmak amacıyla; gerekli olan bakım, onarım, temizlik, sigorta, güvenlik hizmetlerini yürürlükte bulunan mevzuata uygun olacak şekilde, konusunda uzman tedarikçiler ile işbirliği yaparak etkin şekilde sağlar ve gerektiğinde elden çıkarılacak sabit varlıkları eğitim amacına yönelik hibe eder.</p>

<h3><strong>İşbirliği Politikamız</strong></h3>
<p>Stratejilerle uyumlu olarak, karşılıklı saygı, açıklık ve güvene dayalı, sonuç odaklı, ortak yarar sağlamayı amaçlayan sürdürülebilir işbirliklerinin kurulması esastır.</p>

<p style="text-align: right; margin-top: 40px;"><strong>Mustafa BULUNTU<br>Yönetim Kurulu Başkanı</strong></p>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2><strong>OUR MISSION</strong></h2>
<p>To serve as the voice of the business world to increase economic prosperity and quality of life in Kahramanmaraş.</p>

<h2><strong>OUR VISION</strong></h2>
<p>With the goal of making Kahramanmaraş one of Turkey's strongest production centers, to contribute to the production of high added value by Kahramanmaraş merchants and industrialists and to the increase of competitiveness by providing maximum value to our members, and to create a driving force in the economic, technological, social and cultural development of our country, especially our province.</p>

<h2><strong>OUR CORE VALUES</strong></h2>
<p>The core values that we will observe for our members and the public in all our work are:</p>
<ul>
<li>To remain <strong>IMPARTIAL</strong>, maintaining equal distance to all parties without discrimination,</li>
<li>To be <strong>TRANSPARENT AND ACCOUNTABLE</strong>,</li>
<li>To be <strong>SENSITIVE</strong> to all suggestions, requests and complaints</li>
<li>To adopt a <strong>PARTICIPATORY</strong> approach</li>
<li>To work in close <strong>COOPERATION AND SOLIDARITY</strong> with relevant national and international institutions/organizations,</li>
<li>To work with a <strong>MEMBER-FOCUSED SERVICE APPROACH</strong></li>
<li>To provide <strong>EFFECTIVE, FAST AND QUALITY SERVICE</strong></li>
<li>To establish <strong>HEALTHY COMMUNICATION</strong> with our members and ensure chamber-member integration</li>
<li>To support <strong>ENVIRONMENTALLY RESPECTFUL</strong>, sustainable growth in all sectors</li>
<li>To provide <strong>FRIENDLY</strong> service</li>
<li>To provide our services <strong>ON TIME and CORRECTLY</strong></li>
</ul>

<h2><strong>OUR QUALITY POLICY</strong></h2>
<p>To continuously increase satisfaction by meeting all kinds of requests of our members within the framework of our establishment law beyond their expectations, together with all our employees, and by improving the structure and effective operation of the Quality System.</p>

<h2><strong>COMMUNICATION POLICY</strong></h2>
<p>"The communication policy of Kahramanmaraş Chamber of Commerce and Industry; to share information and views that will increase internationalization and competitiveness through sustainable growth and sectoral added value and product diversity in order to contribute most to the economic and social development of the city, through communication tools, and to ensure the communication of our members, stakeholder institutions and organizations and the public with healthy, timely and accurate information."</p>

<h2><strong>OUR POLICIES THAT WE COMMIT TO FOLLOW WITHIN THE FRAMEWORK OF OUR MISSION, VISION AND PRINCIPLES AS KAHramanmaraş CHAMBER OF COMMERCE AND INDUSTRY ARE AS FOLLOWS</strong></h2>

<h3><strong>Management Policy</strong></h3>
<p>As an organization that has adopted the total quality management philosophy and is learning and developing, it commits to being member-focused in its activities, developing service standards, producing its services effectively and efficiently, creating value for its stakeholders, and being participatory, creative and open to innovations.</p>

<h3><strong>Corporate Reputation Management Policy</strong></h3>
<p>In all its activities, it carefully ensures that it meets the expectations of its stakeholders and society with a corporate governance approach. KMTSO values, monitors and reflects in its practices the maintenance and development of communication quality and the positive perception it creates in its target audiences with the corporate principles it adopts, the trust placed in it, openness, and business and social ethics approach.</p>

<h3><strong>Occupational Health and Safety Policy</strong></h3>
<p>It provides a safe and healthy working environment for all stakeholders who may be affected by the realization of our activities, and takes and implements all necessary measures.</p>

<h3><strong>Social Responsibility Policy</strong></h3>
<p>It commits to act with a social responsibility and sustainability understanding in all its activities. In this context, while increasing service quality, it prioritizes and supports environmental sensitivity and the expectations of the society it is in.</p>

<h3><strong>Member Relations Policy</strong></h3>
<p>It manages member relations in line with the principles of solution-orientedness, transparency and accountability. It identifies and manages the communication needs of its members. KMTSO commits to a member satisfaction system where members can easily convey their complaints, requests and suggestions, these requests are handled quickly, effectively, objectively, fairly and confidentially, evaluated in accordance with the laws, and necessary improvements are made and member-focused approach is followed.</p>

<h3><strong>Human Resources Policy</strong></h3>
<p>Believing that its mission and vision will be realized with the effective contribution of its employees, it adopts Human Resources practices compatible with legal regulations to plan human resources, select and hire the right person for the right job, assign, train and strengthen, carry out performance management and career planning studies, ensure career development, and improve employee loyalty by increasing motivation. It ensures healthy information flow, coordination and communication between units for the effectiveness of practices.</p>

<h3><strong>Promotion Policy</strong></h3>
<p>It promotes the services it provides and plans to provide through appropriate channels in line with its mission, vision and values. It adopts increasing the number of members by raising service quality.</p>

<h3><strong>Information Management Policy</strong></h3>
<p>In order to effectively use current and reliable information in decision-making processes and ensure business continuity; it takes into account the principles of confidentiality, integrity and accessibility, ensures the security of information about its members, closely monitors technology, and equips business processes with new, appropriate, secure and environmentally sensitive technologies.</p>

<h3><strong>Financial Resources Management Policy</strong></h3>
<p>In order to achieve its strategic goals and ensure the continuity of its existence, it evaluates the financial resources it needs based on the principles of transparency and accountability in the area where risk is least, and manages them effectively with the authorities and responsibilities defined by regulations.</p>

<h3><strong>Procurement Management Policy</strong></h3>
<p>For the continuity of its services, it provides the goods and service purchases it needs from first-hand, authorized and local suppliers who act in accordance with applicable laws and regulations, have adopted an environmentally sensitive and member-focused service approach. It aims to establish sustainable collaborations with these suppliers and improve their performance.</p>

<h3><strong>Fixed Assets Management Policy</strong></h3>
<p>In order to use its fixed assets safely, environmentally sensitively and for a long time; it effectively provides the necessary maintenance, repair, cleaning, insurance, security services in cooperation with expert suppliers in accordance with the current regulations, and donates fixed assets to be disposed of when necessary for educational purposes.</p>

<h3><strong>Cooperation Policy</strong></h3>
<p>In line with strategies, it is essential to establish sustainable collaborations based on mutual respect, openness and trust, result-oriented, aiming to provide mutual benefit.</p>

<p style="text-align: right; margin-top: 40px;"><strong>Mustafa BULUNTU<br>Board of Directors President</strong></p>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
