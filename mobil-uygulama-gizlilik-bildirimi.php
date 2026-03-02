<?php
$pageTitle = "Mobil Uygulama Gizlilik Bildirimi";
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
                echo htmlspecialchars($currentLang === 'tr' ? 'Mobil Uygulama Gizlilik Bildirimi' : 'Mobile App Privacy Statement');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<p class="uk-scrollspy-inview ">S&uuml;r&uuml;m, 01 Ocak 2017<br><br>T&uuml;m Kullanıcılarımızın gizliliği bizim i&ccedil;in &ccedil;ok &ouml;nemlidir. Bir Uygulama Kullanıcısı olarak Hizmetimizi kullandığınızda, (Uygulama Yayıncısı olarak) Kişisel Verilerinizi işleriz. Bu Gizlilik Bildirimi, Kişisel Verilerinizi nasıl koruduğumuzu ve işleme koyduğumuzu a&ccedil;ıklar. Dikkatlice okumanızı &ouml;neririz.</p>
<p class="uk-scrollspy-inview "><strong>1. Bu Gizlilik Bildiriminde ne belirtilmiştir?</strong></p>
<p class="uk-scrollspy-inview ">Bu Gizlilik Bildirimindeki b&ouml;l&uuml;mler size aşağıdakiler hakkında bilgi verir:</p>
<ul type="disc">
<li>İşlenen Kişisel Verilerin t&uuml;rleri,</li>
<li>Kişisel Verilerin işlenme ama&ccedil;ları,</li>
<li>Kişisel Verilerin işlendiği yerler,</li>
<li>Kişisel Verileri korumak i&ccedil;in uygulanan g&uuml;venlik &ouml;nlemleri,</li>
<li>&Uuml;&ccedil;&uuml;nc&uuml; şahıslarla ilgili sorumluluk sınırları,</li>
<li>Kişisel Verilerinizi g&ouml;r&uuml;nt&uuml;leme, değiştirme ve silme,</li>
<li>Bu Gizlilik Bildiriminde yapılan değişiklikler;</li>
<li>Sorunuz veya a&ccedil;ıklamalarınız varsa ne yapacaksınız?</li>
</ul>
<p class="uk-scrollspy-inview ">&nbsp;</p>
<p class="uk-scrollspy-inview "><strong>2. İşlenen Kişisel Verilerin t&uuml;rleri</strong></p>
<p class="uk-scrollspy-inview "><strong>A. Hizmetimiz tarafından kullanılan Kişisel Veriler</strong><br>Hizmetimizi geliştirmek i&ccedil;in Anonim Verileri kullanırız. Bu bilgiler, Hizmet aracılığıyla kamuya a&ccedil;ıklanmayacaktır.</p>
<p class="uk-scrollspy-inview "><strong>B. Otomatik olarak oluşturulan bilgiler</strong><br>&Ccedil;oğu diğer web siteleri ve &ccedil;evrimi&ccedil;i hizmetler gibi, Uygulamayı nasıl kullandığınızla ilgili olarak otomatik olarak &uuml;retilen bilgileri toplar ve işleriz. Toplanan bilgiler, ip adresinizi ve / veya benzersiz cihaz kimliğinizi i&ccedil;erir.</p>
<p class="uk-scrollspy-inview ">&Ouml;zellikle katılmayı se&ccedil;erseniz, Uygulama, coğrafi konum bilgilerinizi toplayabilir. Her durumda, coğrafi konum bilginizin alınmasını mobil cihazınızın ayarlarından engelleyebilirsiniz.</p>
<p class="uk-scrollspy-inview ">Sosyal ağ hesabınızdan bilgi erişimi ve toplama izni vermeyi &ouml;zellikle tercih ederseniz, sosyal ağ hesabınızdaki temel kişisel bilgileriniz (adınız ve e-posta adresiniz gibi) ve ayrıca sosyal ağ kullanıcı kimliği ( şifreniz değil ) ve Uygulama aracılığıyla paylaştığınız yayınlarla ilgili parametreler. Erişilebilen ve alınabilecek bilgileri kontrol etmek i&ccedil;in hesabınızın gizlilik tercihlerini nasıl ayarlayabileceğiniz hakkında daha fazla bilgi i&ccedil;in l&uuml;tfen sosyal ağın gizlilik politikasına bakın.</p>
<p class="uk-scrollspy-inview ">Bu, aynı zamanda, Uygulamayı nasıl kullandığınıza ilişkin otomatik olarak oluşturulmuş bilgilerle ilgili olarak ger&ccedil;ekleşir. Bu t&uuml;r bilgiler, Uygulamanın nasıl kullanıldığını daha iyi anlamamıza ve bir kullanıcı olarak ihtiyacınıza uygun hizmet &uuml;retmemize yardımcı olur.</p>
<p class="uk-scrollspy-inview ">Uygulama i&ccedil;indeki kullanıcı yetkilendirme &ouml;zelliklerini etkinleştirirseniz, aşağıdaki ek bilgiler saklanır:</p>
<ul type="disc">
<li>İsim,</li>
<li>E-posta,</li>
<li>Telefon numarası (isteğe bağlı);</li>
<li>Facebook, Twitter, Google+ veya LinkedIn gibi harici bir sağlayıcı tarafından g&ouml;nderilen ek profil bilgileri.</li>
</ul>
<p class="uk-scrollspy-inview "><br>Uygulama sahibine, uygulamanın kullanımı hakkında bilgi vermek i&ccedil;in aşağıdaki (bilinmeyen) bilgileri de topluyoruz:</p>
<p class="uk-scrollspy-inview ">&bull; Uygulamayı a&ccedil;tığınız an,<br>&bull; Uygulamanın i&ccedil;inde a&ccedil;tığınız ekranlar ve bu ekranlarda harcadığınız s&uuml;re,<br>&bull; Uygulamadan ayrıldığınız an.</p>
<p class="uk-scrollspy-inview ">Not: kullanıcı yetkilendirme &ouml;zellikleri etkinleştirilmişse, giriş yaptığınızda anonim bilgileri sizin bilgilerinizle ilişkilendirebiliriz.</p>
<p class="uk-scrollspy-inview "><strong>C. Belirli Bilgiler</strong><br>Size sadakat kartı, haber b&uuml;ltenleri, reklamcılık gibi bazı etkinliklerle başvurmanız istenebilir; bu durumda bazı kişisel bilgiler istenir. Bu bilgiler, hizmetimizin (&uuml;&ccedil;&uuml;nc&uuml; şahıslar dahil) veritabanında saklanır ve bizimle paylaşılacaktır.</p>
<p class="uk-scrollspy-inview ">Uygulamadaki fotoğraflar da dahil olmak &uuml;zere Veri y&uuml;klediğinizde, bu paylaşılacak ve uygulamanın diğer t&uuml;m kullanıcıları tarafından g&ouml;r&uuml;lebilecektir.</p>
<p class="uk-scrollspy-inview "><strong>3. Kişisel Verilerin işlenme ama&ccedil;ları</strong></p>
<p class="uk-scrollspy-inview "><strong>A. Ama&ccedil;lar</strong></p>
<p class="uk-scrollspy-inview ">Taraflar Kişisel Verileri aşağıdaki ama&ccedil;larla işlemektedir:</p>
<ul type="disc">
<li>Hizmeti kullanabilmenizi sağlamak i&ccedil;in,</li>
<li>Hizmetimizle ilgili bilgileri g&uuml;ncel tutmak i&ccedil;in,</li>
<li>Hizmetin iyileştirilmesi ve / veya &ouml;zelleştirilmesi i&ccedil;in,</li>
<li>Sizi tanımlamak / veya Hizmeti &ouml;zelleştirmek i&ccedil;in,</li>
<li>Sizi tanımak ve dolandırıcılığı &ouml;nlemek i&ccedil;in,</li>
<li>Destek sağlamak i&ccedil;in,</li>
<li>Kişisel Verilerinizi, bizden bunu talep ettiğiniz takdirde veya yasal olarak y&uuml;k&uuml;ml&uuml; olduğumuz durumlarda, &uuml;&ccedil;&uuml;nc&uuml; şahıslara iletmek.</li>
</ul>
<p class="uk-scrollspy-inview ">&nbsp;</p>
<p class="uk-scrollspy-inview "><strong>B. Kişisel Verilerin &uuml;&ccedil;&uuml;nc&uuml; şahıslara iletilmesi</strong><br>Sizden &ouml;nceden izin alınmaksızın Kişisel Verilerinizi &uuml;&ccedil;&uuml;nc&uuml; şahıslara satmamaktayız, satmıyor veya kiralamıyoruz. Bununla birlikte, &Uuml;cretli Hizmetlerle ilgili &ouml;deme sağlayıcıları aracılığıyla &ouml;deme yapmak gibi Kişisel Verilerinizi size sağlama veya talimatları yerine getirmeniz a&ccedil;ısından şart olduğu durumlarda, Kişisel Verilerinizi &uuml;&ccedil;&uuml;nc&uuml; taraflara sağlayabiliriz.</p>
<p class="uk-scrollspy-inview ">Uygun olduğunu d&uuml;ş&uuml;nd&uuml;ğ&uuml;m&uuml;z şekilde Hizmet&rsquo;in bu t&uuml;r ama&ccedil;lar i&ccedil;in &uuml;&ccedil;&uuml;nc&uuml; taraflara kullanımı hakkında &ldquo;toplu anonim veriler&rdquo; sağlayabiliriz. &ldquo;Toplam anonim veriler&rdquo;, size geri g&ouml;nderilemeyen ve bu nedenle Kişisel Veriler olarak sayılmayan verilerdir. &Ouml;rneğin, Kullanıcıların Hizmeti nasıl kullandığını daha iyi anlamak i&ccedil;in toplu anonim verileri kullanabiliriz.</p>
<p class="uk-scrollspy-inview ">&Uuml;&ccedil;&uuml;nc&uuml; bir tarafa ge&ccedil;tiğimiz veya bir &uuml;&ccedil;&uuml;nc&uuml; tarafla birleştiğimiz veya bir yeniden yapılandırmaya tabi olduğumuz durumda, Kişisel Verileriniz de &uuml;&ccedil;&uuml;nc&uuml; kişilere a&ccedil;ıklanabilir ve / veya bu &uuml;&ccedil;&uuml;nc&uuml; kişiye devredilebilir. Bu &uuml;&ccedil;&uuml;nc&uuml; taraf, Kişisel Verileri ve bize sağladığınız diğer bilgileri kullanmaya devam etme hakkına sahip olacak.</p>
<p class="uk-scrollspy-inview ">Kişisel Verilerinizi, iyi niyetle, bir mahkeme kararı, halen devam eden adli işlem, cezai veya sivil mahkeme celbi veya kolluk kuvveti makamları tarafından verilen diğer yasal işlem veya taleplere uymanız gerektiğine inandığımız yerlerde ifşa edebiliriz veya egzersiz yapabiliriz Yasal hakları veya yasal iddialara karşı savunmak.</p>
<p class="uk-scrollspy-inview "><strong>4. Kişisel Verilerin işlendiği yerler</strong><br>Hizmet kapsamında işlenen verilerin tutulduğu veri merkezileri değişik b&ouml;lgelerde bulunmaktadır., T&uuml;rkiye, İrlanda, Hollanda, Amerika Birleşik Devletleri b&ouml;lgelerinde yer alan barındırma hizmetleri kullanılarak sağlanmaktadır. Bununla birlikte, işlenen Kişisel Veriler, bu &uuml;lkeler ve b&ouml;lgeler dışında bir &uuml;lkede bulunan muhafaza sunucularına aktarılabilir ve depolanabilir. Kişisel Verilerinizin g&uuml;venli bir şekilde ve bu gizlilik politikasına uygun şekilde kullanılmasını sağlamak i&ccedil;in makul &ouml;l&ccedil;&uuml;de gerekli t&uuml;m adımları atacağız.</p>
<p class="uk-scrollspy-inview "><strong>5. Kişisel Verileri korumak i&ccedil;in hangi g&uuml;venlik &ouml;nlemleri uygulanmaktadır?</strong><br>Verilerinizin g&uuml;venliği ve diğer Kullanıcıların g&uuml;venliği bizim i&ccedil;in &ccedil;ok &ouml;nemlidir. Kişisel Verilerinizi kayıp ya da herhangi bir yasadışı işleme karşı korumak i&ccedil;in teknik ve organizasyonel &ouml;nlemler aldık. Aşağıdaki tedbirleri uyguladık: sunucularımızı g&uuml;venlik duvarları, SSL bağlantıları ve hassas verilerin şifrelenmesi yoluyla koruma. Bu liste ayrıntılı değildir.</p>
<p class="uk-scrollspy-inview "><strong>6. &Uuml;&ccedil;&uuml;nc&uuml; şahıslarla ilgili sorumluluk sınırları</strong><br>Hizmetimiz &uuml;&ccedil;&uuml;nc&uuml; taraflar tarafından sunulan hizmetler ve &uuml;r&uuml;nler ve / veya ortakların, reklamverenlerin ve diğer &uuml;&ccedil;&uuml;nc&uuml; tarafların web sitelerine veya hizmetlerine k&ouml;pr&uuml;ler i&ccedil;erebilir.<br><br>Tarafların, bu &uuml;&ccedil;&uuml;nc&uuml; tarafların i&ccedil;eriği, web siteleri veya hizmetleri &uuml;zerinde herhangi bir kontrol&uuml; veya etkisi yoktur. &Uuml;&ccedil;&uuml;nc&uuml; kişi web sitelerinin ve hizmetlerinin kullanımı i&ccedil;in farklı gizlilik politikaları uygulanabilir. Bu Gizlilik Beyanı, yalnızca taraflar tarafından Hizmeti kendi ama&ccedil;ları doğrultusunda kullanmanız y<br>oluyla elde edilen Kişisel Verilerle ilgilidir. Taraflar, &uuml;&ccedil;&uuml;nc&uuml; taraf web sitelerinin ve hizmetlerin i&ccedil;eriği, uygulamaları veya işletilmesi ile ilgili herhangi bir sorumluluk kabul etmez.</p>
<p class="uk-scrollspy-inview "><strong>7. Kişisel Verileri G&ouml;r&uuml;nt&uuml;leme ve Silme</strong><br>Uygulamayı kullanarak toplanan kişisel bilgilere e-posta yoluyla bizimle iletişime ge&ccedil;mek veya silmek i&ccedil;in bir istek g&ouml;nderebilirsiniz. Kimliğinizi doğrulamak i&ccedil;in ek bilgi sağlamanız istenebilir.</p>
<p class="uk-scrollspy-inview "><strong>8. &Ccedil;ocuk gizliliği</strong><br>&Ccedil;ocuklarla ilgili kişisel bilgiler bilerek veya kasıtlı olarak toplanmamaktadır.</p>
<p class="uk-scrollspy-inview "><strong>9. G&uuml;venlik</strong><br>Kişisel bilgilerinizin g&uuml;venliğini sağlamak, hasar riskini en aza indirmek, bilgi kaybı ve yetkisiz erişimden veya bilgiyi kullanmak i&ccedil;in &ouml;nlemler uygulanmaktadır. Bununla birlikte, bu tedbirler mutlak bilgi g&uuml;venliği sağlayamamaktadır. Dolayısıyla, kişisel bilgilerinizin g&uuml;venliğini sağlamak i&ccedil;in &ccedil;aba sarf edilir, ancak bu garanti edilmez ve Uygulamanın ve ilgili veritabanlarının herhangi bir haksız davranış, arıza, izinsiz engeller veya erişim veya diğer k&ouml;t&uuml;ye kullanım ve k&ouml;t&uuml;ye kullanımdan muaf olacağını makul bir şekilde bekleyemezsiniz.</p>
<p class="uk-scrollspy-inview "><strong>10. Bu Gizlilik Bildiriminde Yapılan Değişiklikler</strong><br>Bu Beyan, herhangi bir zamanda g&uuml;ncellenebilir. Taraflar, Gizlilik Bildirimi&rsquo;nin g&uuml;ncellenmiş bir s&uuml;r&uuml;m&uuml;n&uuml; Hizmet aracılığıyla yayınlayacaktır. Taraflar, bu Gizlilik Bildirimi&rsquo;nde yapacağı değişikliklerden haberdar olmak ve tarafların Kişisel Verilerinizi nasıl koruma altına alacakları konusunda bilgi sahibi olmak i&ccedil;in bu sayfayı zaman zaman kontrol etmenizi &ouml;nerir. Bu Gizlilik Bildirimini periyodik olarak g&ouml;zden ge&ccedil;irmek ve g&uuml;ncellemeler hakkında bilgi sahibi olmak sizin sorumluluğunuzdadır ve kabul ve taahh&uuml;t eder.</p>
<p class="uk-scrollspy-inview ">Bu Bildirimde yapılan değişikliklerin herhangi birine bağlı kalmayı kabul etmektesiniz. Değişiklik y&uuml;r&uuml;rl&uuml;ğe girdikten sonra Uygulamayı kullanmaya devam etmeniz, değiştirilen Bildirim&rsquo;i kabul ettiğinizi g&ouml;sterecektir. Değiştirilen Bildirimi kabul etmiyorsanız, Uygulamayı kaldırmanız ve onu daha fazla kullanmaktan ka&ccedil;ınmanız gerekir.</p>
<p class="uk-scrollspy-inview "><strong>11. Herhangi bir sorunuz ya da a&ccedil;ıklamalarınız varsa ne yapacaksınız?</strong><br>Bu Gizlilik Bildirimi ile ilgili herhangi bir sorunuz veya a&ccedil;ıklamalarınız varsa, l&uuml;tfen bir e-posta g&ouml;ndererek bizimle iletişime ge&ccedil;in.</p>
<p class="uk-scrollspy-inview ">Bu Gizlilik Bildirimi son olarak 01 Ocak 2017 tarihinde g&uuml;ncellendi.</p>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<p>Sayfa i&ccedil;eriği buraya gelecek...</p>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>