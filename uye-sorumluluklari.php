<?php
$pageTitle = "Üye Sorumlulukları";
include 'includes/page-header.php';
include 'includes/header.php';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Üye Sorumlulukları' : 'Üye Sorumlulukları');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<h2>KAHRAMANMARAŞ TİCARET VE SANAYİ ODASI &Uuml;YELİK HAK VE Y&Uuml;K&Uuml;ML&Uuml;L&Uuml;KLERİ</h2>
<p>Kahramanmaraş Ticaret ve Sanayi odası 1926 yılında kurulmuş, kamu kurumu niteliğinde t&uuml;zel kişiliğe sahip meslek kuruluşudur. Yapmış olduğu işlemleri ve verdiği her t&uuml;rl&uuml; hizmeti tabi olduğu kanunlar &ccedil;er&ccedil;evesinde ger&ccedil;ekleştirmektedir. Bunların bazıları, 5174 sayılı TOBB Kanunu, T&uuml;rk Ticaret Kanunu, Vergi Usul Kanunu, 657 Sayılı Devlet Memurları Kanunu vb. T&uuml;m bu kanunlar Odayla beraber, &uuml;yelerine de bir &ccedil;ok hak ve y&uuml;k&uuml;ml&uuml;l&uuml;k getirmektedir.</p>
<h3>Ticaret ve Sanayi Odalarının Kuruluşu</h3>
<p>Odalar illerde, Birligin olumlu g&ouml;r&uuml;ş&uuml; &uuml;zerine Bakanlığın kararı ile kurulur. Bir ilde oda kurulabilmesi i&ccedil;in ticaret siciline kayıtlı ve bu Kanunda belirtilen nitelikleri haiz en az bin tacir ve/veya sanayici veya deniz ticareti ile iştigal edenlerin Birliğe yazılı başvuruda bulunması zorunludur.</p>
<p>M&uuml;stakil sanayi odası kurulabilmesi i&ccedil;in o ilde faaliyet g&ouml;steren sanayicilerin yarısından fazlasının yazılı talebi şarttır.</p>
<h3>Odaya Kayıt Mecburiyeti Olanlar</h3>
<p>2567 sayılı Kanunda, ticaret siciline kayıtlı tacir ve 2567 sayılı Kanuna g&ouml;re sanayici sıfatına haiz t&uuml;m ger&ccedil;ek ve t&uuml;zel kişilerle şubeleri ve fabrikaları, bulundukları yerin Odasına kayıt olmaya mecburdurlar.</p>
<h3>Odanın Hizmetleri</h3>
<ol>
<li><strong>Danışmanlık Hizmetleri :</strong> Ticaret ve sanayi erbabının mesleklerinin icrasında ihtiya&ccedil;ları olabilecek her &ccedil;eşit bilgiyi m&uuml;racaatları halinde kendilerine vermek, veya bunların elde edilmesini kolaylaştırmak,</li>
<li><strong>İstatistik Hizmetleri :</strong> Ticaret ve sanayiye ait her t&uuml;rl&uuml; incelemeleri yapmak, b&ouml;lgeleri i&ccedil;erisindeki iktisadi, ticari ve sınai faaliyetlere ait endeks ve istatistikleri yapmak, başlıca maddelerin piyasa fiyatlarını takip ve kayıt etmek ve m&uuml;mk&uuml;n olan vasıtalarla yaymak,</li>
<li><strong>Tanzim ve Tasdik Hizmetleri :</strong> Menşe şahadetnameleri, fatura suretlerinin tasdiki, rayi&ccedil; fiyatların tasdiki, bilirkişi ve eksper raporları, kapasite raporları, iş makineleri tescil belgeleri, ihracat belgeleri (ATR, Menşe Şahadetnamesi, EUR.1), Oda mensuplarına ait kayıt ve sicil suretleri ile &uuml;ye kimlik kartları, tahsis ve sarfiyat belgeleri vb.</li>
<li><strong>Sosyal Hizmetler :</strong> T&uuml;rkiye'nin ve d&uuml;nyanın &ccedil;eşitli yerlerinde d&uuml;zenlenen her t&uuml;rl&uuml; iş koluna ait fuar ve organizasyonların duyurularını yapmak, katılımcıları y&ouml;nlendirmek, il ticaret ve sanayi hayatının gelişen teknolojiye uyumunu sağlamaya yardımcı olmak, ilin ekonomik, sosyal ve k&uuml;lt&uuml;rel a&ccedil;ıdan gelişimini sağlamak,</li>
<li><strong>Danışmanlık Hizmetleri :</strong> Ticaret ve sanayi erbabının mesleklerinin icrasında ihtiya&ccedil;ları olabilecek her &ccedil;eşit bilgiyi m&uuml;racaatları halinde kendilerine vermek, veya bunların elde edilmesini kolaylaştırmak,</li>
<li><strong>İstatistik Hizmetleri :</strong> Ticaret ve sanayiye ait her t&uuml;rl&uuml; incelemeleri yapmak, b&ouml;lgeleri i&ccedil;erisindeki iktisadi, ticari ve sınai faaliyetlere ait endeks ve istatistikleri yapmak, başlıca maddelerin piyasa fiyatlarını takip ve kayıt etmek ve m&uuml;mk&uuml;n olan vasıtalarla yaymak,</li>
<li><strong>Tanzim ve Tasdik Hizmetleri :</strong> Menşe şahadetnameleri, fatura suretlerinin tasdiki, rayi&ccedil; fiyatların tasdiki, bilirkişi ve eksper raporları, kapasite raporları, iş makineleri tescil belgeleri, ihracat belgeleri (ATR, Menşe Şahadetnamesi, EUR.1), Oda mensuplarına ait kayıt ve sicil suretleri ile &uuml;ye kimlik kartları, tahsis ve sarfiyat belgeleri vb.</li>
<li><strong>Sosyal Hizmetler :</strong> T&uuml;rkiye'nin ve d&uuml;nyanın &ccedil;eşitli yerlerinde d&uuml;zenlenen her t&uuml;rl&uuml; iş koluna ait fuar ve organizasyonların duyurularını yapmak, katılımcıları y&ouml;nlendirmek, il ticaret ve sanayi hayatının gelişen teknolojiye uyumunu sağlamaya yardımcı olmak, ilin ekonomik, sosyal ve k&uuml;lt&uuml;rel a&ccedil;ıdan gelişimini sağlamak,</li>
</ol>
<p>Yukarıda d&ouml;rt ana başlık altında g&ouml;r&uuml;len ve &ccedil;eşitli kanunlarla &ccedil;er&ccedil;evesi &ccedil;izilen diğer bir &ccedil;ok hizmetten, başta &uuml;yelerimiz olmak &uuml;zere toplumun her kesimi yazılı veya s&ouml;zl&uuml; m&uuml;racaatlarıyla yararlanma hakkına sahiptir. Bunun dışında &uuml;yelerimiz meslek kollarıyla ilgili her t&uuml;rl&uuml; sorunlarına Meslek Komiteleri aracılığı ile &ccedil;&ouml;z&uuml;m arama hakkına sahiptir.</p>
<h3>&Uuml;YELERİN Y&Uuml;K&Uuml;ML&Uuml;L&Uuml;KLERİ</h3>
<p><strong>&Uuml;yeler;</strong></p>
<ol>
<li>Her yıl Haziran ve Ekim ayı i&ccedil;erisinde &ouml;demekle y&uuml;k&uuml;ml&uuml; oldukları Munzam aidat ve yıllık aidatlarını geciktirmeden &ouml;demekle, geciktirdiği takdirde gecikme zamlarıyla birlikte &ouml;demekle,</li>
<li>Yapılan hizmetler karşılığı Oda Y&ouml;netim Kurulunca belirlenen &uuml;cretleri &ouml;demekle,</li>
<li>Adres, telefon, faks, elektronik posta adreslerinden herhangi birinde ya da hepsinde meydana gelen değişiklikleri en kısa s&uuml;rede Odaya bildirmekle,</li>
<li>Maliyeden kaydını sildiren &uuml;yeler maliyeden iş bırakma tarihi itibariyle en ge&ccedil; bir ay i&ccedil;erisinde Odaya bunu bildirerek kayıt sildirme işlemlerini ger&ccedil;ekleştirmekle,</li>
<li>Odaya yaptıkları her t&uuml;rl&uuml; beyanda bilgileri doğru beyan etmekle,</li>
<li>Mesleki ahlak, disiplin ve tesan&uuml;de uymakla,</li>
<li>Ticaret ve sanayi hayatıyla ilgili yapılan araştırma faaliyetlerinde kullanılan, firmalara ait istatistiki bilgileri veya rayi&ccedil; fiyat tespitlerinde kullanılan, &uuml;r&uuml;nlere ait fiyat bilgilerini en kısa s&uuml;rede doğru olarak Odaya ulaştırmakla,</li>
<li>Firmalarının Ticaret Sicilinde ki kayıtlarında yaptıkları her t&uuml;rl&uuml; değişikliği en ge&ccedil; bir ay i&ccedil;erisinde Odaya bildirmekle,</li>
<li>Odamıza kayıtlı kooperatif ve şirketler hisse, yetki, adres, sermaye ve genel kurulla ilgili işlemlerini karar tarihinden itibaren onbeş g&uuml;n i&ccedil;erisinde Ticaret Sicil Memurluğumuza bildirmekle y&uuml;k&uuml;ml&uuml;d&uuml;rler.</li>
<li>Her yıl Haziran ve Ekim ayı i&ccedil;erisinde &ouml;demekle y&uuml;k&uuml;ml&uuml; oldukları Munzam aidat ve yıllık aidatlarını geciktirmeden &ouml;demekle, geciktirdiği takdirde gecikme zamlarıyla birlikte &ouml;demekle,</li>
<li>Yapılan hizmetler karşılığı Oda Y&ouml;netim Kurulunca belirlenen &uuml;cretleri &ouml;demekle,</li>
<li>Adres, telefon, faks, elektronik posta adreslerinden herhangi birinde ya da hepsinde meydana gelen değişiklikleri en kısa s&uuml;rede Odaya bildirmekle,</li>
<li>Maliyeden kaydını sildiren &uuml;yeler maliyeden iş bırakma tarihi itibariyle en ge&ccedil; bir ay i&ccedil;erisinde Odaya bunu bildirerek kayıt sildirme işlemlerini ger&ccedil;ekleştirmekle,</li>
<li>Odaya yaptıkları her t&uuml;rl&uuml; beyanda bilgileri doğru beyan etmekle,</li>
<li>Mesleki ahlak, disiplin ve tesan&uuml;de uymakla,</li>
<li>Ticaret ve sanayi hayatıyla ilgili yapılan araştırma faaliyetlerinde kullanılan, firmalara ait istatistiki bilgileri veya rayi&ccedil; fiyat tespitlerinde kullanılan, &uuml;r&uuml;nlere ait fiyat bilgilerini en kısa s&uuml;rede doğru olarak Odaya ulaştırmakla,</li>
<li>Firmalarının Ticaret Sicilinde ki kayıtlarında yaptıkları her t&uuml;rl&uuml; değişikliği en ge&ccedil; bir ay i&ccedil;erisinde Odaya bildirmekle,</li>
<li>Odamıza kayıtlı kooperatif ve şirketler hisse, yetki, adres, sermaye ve genel kurulla ilgili işlemlerini karar tarihinden itibaren onbeş g&uuml;n i&ccedil;erisinde Ticaret Sicil Memurluğumuza bildirmekle y&uuml;k&uuml;ml&uuml;d&uuml;rler.</li>
</ol>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2>KAHRAMANMARAŞ TİCARET VE SANAYİ ODASI &Uuml;YELİK HAK VE Y&Uuml;K&Uuml;ML&Uuml;L&Uuml;KLERİ</h2>
<p>Kahramanmaraş Ticaret ve Sanayi odası 1926 yılında kurulmuş, kamu kurumu niteliğinde t&uuml;zel kişiliğe sahip meslek kuruluşudur. Yapmış olduğu işlemleri ve verdiği her t&uuml;rl&uuml; hizmeti tabi olduğu kanunlar &ccedil;er&ccedil;evesinde ger&ccedil;ekleştirmektedir. Bunların bazıları, 5174 sayılı TOBB Kanunu, T&uuml;rk Ticaret Kanunu, Vergi Usul Kanunu, 657 Sayılı Devlet Memurları Kanunu vb. T&uuml;m bu kanunlar Odayla beraber, &uuml;yelerine de bir &ccedil;ok hak ve y&uuml;k&uuml;ml&uuml;l&uuml;k getirmektedir.</p>
<h3>Ticaret ve Sanayi Odalarının Kuruluşu</h3>
<p>Odalar illerde, Birligin olumlu g&ouml;r&uuml;ş&uuml; &uuml;zerine Bakanlığın kararı ile kurulur. Bir ilde oda kurulabilmesi i&ccedil;in ticaret siciline kayıtlı ve bu Kanunda belirtilen nitelikleri haiz en az bin tacir ve/veya sanayici veya deniz ticareti ile iştigal edenlerin Birliğe yazılı başvuruda bulunması zorunludur.</p>
<p>M&uuml;stakil sanayi odası kurulabilmesi i&ccedil;in o ilde faaliyet g&ouml;steren sanayicilerin yarısından fazlasının yazılı talebi şarttır.</p>
<h3>Odaya Kayıt Mecburiyeti Olanlar</h3>
<p>2567 sayılı Kanunda, ticaret siciline kayıtlı tacir ve 2567 sayılı Kanuna g&ouml;re sanayici sıfatına haiz t&uuml;m ger&ccedil;ek ve t&uuml;zel kişilerle şubeleri ve fabrikaları, bulundukları yerin Odasına kayıt olmaya mecburdurlar.</p>
<h3>Odanın Hizmetleri</h3>
<ol>
<li><strong>Danışmanlık Hizmetleri :</strong> Ticaret ve sanayi erbabının mesleklerinin icrasında ihtiya&ccedil;ları olabilecek her &ccedil;eşit bilgiyi m&uuml;racaatları halinde kendilerine vermek, veya bunların elde edilmesini kolaylaştırmak,</li>
<li><strong>İstatistik Hizmetleri :</strong> Ticaret ve sanayiye ait her t&uuml;rl&uuml; incelemeleri yapmak, b&ouml;lgeleri i&ccedil;erisindeki iktisadi, ticari ve sınai faaliyetlere ait endeks ve istatistikleri yapmak, başlıca maddelerin piyasa fiyatlarını takip ve kayıt etmek ve m&uuml;mk&uuml;n olan vasıtalarla yaymak,</li>
<li><strong>Tanzim ve Tasdik Hizmetleri :</strong> Menşe şahadetnameleri, fatura suretlerinin tasdiki, rayi&ccedil; fiyatların tasdiki, bilirkişi ve eksper raporları, kapasite raporları, iş makineleri tescil belgeleri, ihracat belgeleri (ATR, Menşe Şahadetnamesi, EUR.1), Oda mensuplarına ait kayıt ve sicil suretleri ile &uuml;ye kimlik kartları, tahsis ve sarfiyat belgeleri vb.</li>
<li><strong>Sosyal Hizmetler :</strong> T&uuml;rkiye'nin ve d&uuml;nyanın &ccedil;eşitli yerlerinde d&uuml;zenlenen her t&uuml;rl&uuml; iş koluna ait fuar ve organizasyonların duyurularını yapmak, katılımcıları y&ouml;nlendirmek, il ticaret ve sanayi hayatının gelişen teknolojiye uyumunu sağlamaya yardımcı olmak, ilin ekonomik, sosyal ve k&uuml;lt&uuml;rel a&ccedil;ıdan gelişimini sağlamak,</li>
<li><strong>Danışmanlık Hizmetleri :</strong> Ticaret ve sanayi erbabının mesleklerinin icrasında ihtiya&ccedil;ları olabilecek her &ccedil;eşit bilgiyi m&uuml;racaatları halinde kendilerine vermek, veya bunların elde edilmesini kolaylaştırmak,</li>
<li><strong>İstatistik Hizmetleri :</strong> Ticaret ve sanayiye ait her t&uuml;rl&uuml; incelemeleri yapmak, b&ouml;lgeleri i&ccedil;erisindeki iktisadi, ticari ve sınai faaliyetlere ait endeks ve istatistikleri yapmak, başlıca maddelerin piyasa fiyatlarını takip ve kayıt etmek ve m&uuml;mk&uuml;n olan vasıtalarla yaymak,</li>
<li><strong>Tanzim ve Tasdik Hizmetleri :</strong> Menşe şahadetnameleri, fatura suretlerinin tasdiki, rayi&ccedil; fiyatların tasdiki, bilirkişi ve eksper raporları, kapasite raporları, iş makineleri tescil belgeleri, ihracat belgeleri (ATR, Menşe Şahadetnamesi, EUR.1), Oda mensuplarına ait kayıt ve sicil suretleri ile &uuml;ye kimlik kartları, tahsis ve sarfiyat belgeleri vb.</li>
<li><strong>Sosyal Hizmetler :</strong> T&uuml;rkiye'nin ve d&uuml;nyanın &ccedil;eşitli yerlerinde d&uuml;zenlenen her t&uuml;rl&uuml; iş koluna ait fuar ve organizasyonların duyurularını yapmak, katılımcıları y&ouml;nlendirmek, il ticaret ve sanayi hayatının gelişen teknolojiye uyumunu sağlamaya yardımcı olmak, ilin ekonomik, sosyal ve k&uuml;lt&uuml;rel a&ccedil;ıdan gelişimini sağlamak,</li>
</ol>
<p>Yukarıda d&ouml;rt ana başlık altında g&ouml;r&uuml;len ve &ccedil;eşitli kanunlarla &ccedil;er&ccedil;evesi &ccedil;izilen diğer bir &ccedil;ok hizmetten, başta &uuml;yelerimiz olmak &uuml;zere toplumun her kesimi yazılı veya s&ouml;zl&uuml; m&uuml;racaatlarıyla yararlanma hakkına sahiptir. Bunun dışında &uuml;yelerimiz meslek kollarıyla ilgili her t&uuml;rl&uuml; sorunlarına Meslek Komiteleri aracılığı ile &ccedil;&ouml;z&uuml;m arama hakkına sahiptir.</p>
<h3>&Uuml;YELERİN Y&Uuml;K&Uuml;ML&Uuml;L&Uuml;KLERİ</h3>
<p><strong>&Uuml;yeler;</strong></p>
<ol>
<li>Her yıl Haziran ve Ekim ayı i&ccedil;erisinde &ouml;demekle y&uuml;k&uuml;ml&uuml; oldukları Munzam aidat ve yıllık aidatlarını geciktirmeden &ouml;demekle, geciktirdiği takdirde gecikme zamlarıyla birlikte &ouml;demekle,</li>
<li>Yapılan hizmetler karşılığı Oda Y&ouml;netim Kurulunca belirlenen &uuml;cretleri &ouml;demekle,</li>
<li>Adres, telefon, faks, elektronik posta adreslerinden herhangi birinde ya da hepsinde meydana gelen değişiklikleri en kısa s&uuml;rede Odaya bildirmekle,</li>
<li>Maliyeden kaydını sildiren &uuml;yeler maliyeden iş bırakma tarihi itibariyle en ge&ccedil; bir ay i&ccedil;erisinde Odaya bunu bildirerek kayıt sildirme işlemlerini ger&ccedil;ekleştirmekle,</li>
<li>Odaya yaptıkları her t&uuml;rl&uuml; beyanda bilgileri doğru beyan etmekle,</li>
<li>Mesleki ahlak, disiplin ve tesan&uuml;de uymakla,</li>
<li>Ticaret ve sanayi hayatıyla ilgili yapılan araştırma faaliyetlerinde kullanılan, firmalara ait istatistiki bilgileri veya rayi&ccedil; fiyat tespitlerinde kullanılan, &uuml;r&uuml;nlere ait fiyat bilgilerini en kısa s&uuml;rede doğru olarak Odaya ulaştırmakla,</li>
<li>Firmalarının Ticaret Sicilinde ki kayıtlarında yaptıkları her t&uuml;rl&uuml; değişikliği en ge&ccedil; bir ay i&ccedil;erisinde Odaya bildirmekle,</li>
<li>Odamıza kayıtlı kooperatif ve şirketler hisse, yetki, adres, sermaye ve genel kurulla ilgili işlemlerini karar tarihinden itibaren onbeş g&uuml;n i&ccedil;erisinde Ticaret Sicil Memurluğumuza bildirmekle y&uuml;k&uuml;ml&uuml;d&uuml;rler.</li>
<li>Her yıl Haziran ve Ekim ayı i&ccedil;erisinde &ouml;demekle y&uuml;k&uuml;ml&uuml; oldukları Munzam aidat ve yıllık aidatlarını geciktirmeden &ouml;demekle, geciktirdiği takdirde gecikme zamlarıyla birlikte &ouml;demekle,</li>
<li>Yapılan hizmetler karşılığı Oda Y&ouml;netim Kurulunca belirlenen &uuml;cretleri &ouml;demekle,</li>
<li>Adres, telefon, faks, elektronik posta adreslerinden herhangi birinde ya da hepsinde meydana gelen değişiklikleri en kısa s&uuml;rede Odaya bildirmekle,</li>
<li>Maliyeden kaydını sildiren &uuml;yeler maliyeden iş bırakma tarihi itibariyle en ge&ccedil; bir ay i&ccedil;erisinde Odaya bunu bildirerek kayıt sildirme işlemlerini ger&ccedil;ekleştirmekle,</li>
<li>Odaya yaptıkları her t&uuml;rl&uuml; beyanda bilgileri doğru beyan etmekle,</li>
<li>Mesleki ahlak, disiplin ve tesan&uuml;de uymakla,</li>
<li>Ticaret ve sanayi hayatıyla ilgili yapılan araştırma faaliyetlerinde kullanılan, firmalara ait istatistiki bilgileri veya rayi&ccedil; fiyat tespitlerinde kullanılan, &uuml;r&uuml;nlere ait fiyat bilgilerini en kısa s&uuml;rede doğru olarak Odaya ulaştırmakla,</li>
<li>Firmalarının Ticaret Sicilinde ki kayıtlarında yaptıkları her t&uuml;rl&uuml; değişikliği en ge&ccedil; bir ay i&ccedil;erisinde Odaya bildirmekle,</li>
<li>Odamıza kayıtlı kooperatif ve şirketler hisse, yetki, adres, sermaye ve genel kurulla ilgili işlemlerini karar tarihinden itibaren onbeş g&uuml;n i&ccedil;erisinde Ticaret Sicil Memurluğumuza bildirmekle y&uuml;k&uuml;ml&uuml;d&uuml;rler.</li>
</ol>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
