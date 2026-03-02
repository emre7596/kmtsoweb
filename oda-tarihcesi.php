<?php
$pageTitle = "Oda Tarihçesi";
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
                echo htmlspecialchars($currentLang === 'tr' ? 'Oda Tarihçesi' : 'Chamber History');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<div>
<p>Kurtuluş Savaşının zaferle sonu&ccedil;lanması ve ardından Cumhuriyet&rsquo;in ilanından sonra, Devlet bu zaferi serveti ve kanı uğruna yaratan milletinin yaralarını sarmaya, iktisadi gelişmeyi sağlamak i&ccedil;in politikalar &uuml;retmeye başladı. Buna bağlı olarak ticaret odalarının durumu ve faaliyetleri &ouml;n plana &ccedil;ıktı. Ticaret odalarının g&ouml;revleri artırıldı, yetkileri genişletildi. &Uuml;lkenin ticari eğilimi, ticaret ve sanayii ilgilendiren olayları, ithalat ve ihracatın takibi ticaret odalarının g&ouml;revleri arasında yer aldı. Buna paralel olarak 1926 yılında Kahramanmaraş&rsquo;ta da bir ticaret odası kuruldu. Maraş Ticaret odası, o zamana kadar esnaf teşkilatlarını, Esnaf Sicil Nizamnamesine uygun olarak yeniden teşekk&uuml;l ettirdi. B&uuml;t&uuml;n esnaf cemiyetlerine resmi ve &ouml;zel toplantılara kendi &ccedil;alışma alanlarında karşılaşacakları sorunları kendi sorunu sayacağını ve amacının zaten bundan başka bir şey olmadığını anlattı.</p>
<p>Maraş Ticaret Odası, b&uuml;t&uuml;n b&uuml;y&uuml;k ve k&uuml;&ccedil;&uuml;k ticaret ve sanayi erbabını tanıdıktan sonra en &ouml;nemli g&ouml;revi olan istatistiği tanzime başladı. İthalat durumunu tespit etti. Sanayiin ihmal edilişinin sebeplerini araştırdı. Bu arada, Belediye&rsquo;nin bir odasında faaliyetlerini s&uuml;rd&uuml;ren Maraş Ticaret Odası&rsquo;nın ayrı ve geniş bir binaya taşınması uygun g&ouml;r&uuml;ld&uuml;. Oda heyeti bundan sonra &ccedil;alışmalarına daha geniş ve bir saha ve program &ccedil;izdi. Dericilik, dokumacılık, mobilyacılık, sara&ccedil;lık, demircilik sekt&ouml;rlerinin gelişmesi i&ccedil;in &ccedil;aba sarf etti.</p>
<br>
<h2>İLK Y&Ouml;NETİM KURULU</h2>
<h6>Maraş Ticaret Odası&rsquo;nın ilk Oda Heyeti İdaresi yani Y&ouml;netim Kurulu şu &uuml;yelerden oluşmaktadır.</h6>
<p>Birinci Reis Dede Zade S&uuml;leyman Bey<br>İkinci Reis Kocabaş Zade Rıza Bey<br>Hesap M&uuml;fettişi G&uuml;r&uuml;nl&uuml; Zade Ahmet Bey<br>Muamelat M&uuml;fettişi Hafız Zade &Uuml;kkaş Bey<br>Aza &Ccedil;avuş Emini Zade Sıtkı Bey<br>Aza Şevaz Zade Mahmut Bey<br>Aza Beşan Bey Zade Bekir Bey<br>Tabii Aza ve Başkatip Sabri Bey</p>
</div>
<p>&nbsp;</p>
<p><img src="uploads/page-content/page_696767c2e5bd6_1768384450.webp"></p>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2>History of Kahramanmaraş Chamber of Commerce and Industry</h2>
<p>The Kahramanmaraş Chamber of Commerce and Industry is a well-established institution founded to contribute to the economic development of the region and the advancement of commercial life.</p>
<h3>Foundation Period</h3>
<p>Our chamber was established in Kahramanmaraş, a province with an important place in Turkey's trade and industry, by bringing together local merchants and industrialists.</p>
<h3>Development Process</h3>
<p>Over the years, our chamber, which has grown and developed, has continuously renewed itself and adopted a modern management approach to better serve its members.</p>
<p>Today, the Kahramanmaraş Chamber of Commerce and Industry continues to provide comprehensive services to its members as one of the most important trade and industry organizations in the region.</p>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
<p>&nbsp;</p>
<p><img src="uploads/page-content/page_696767c2e5bd6_1768384450.webp"></p>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2>History of Kahramanmaraş Chamber of Commerce and Industry</h2>
<p>The Kahramanmaraş Chamber of Commerce and Industry is a well-established institution founded to contribute to the economic development of the region and the advancement of commercial life.</p>
<h3>Foundation Period</h3>
<p>Our chamber was established in Kahramanmaraş, a province with an important place in Turkey's trade and industry, by bringing together local merchants and industrialists.</p>
<h3>Development Process</h3>
<p>Over the years, our chamber, which has grown and developed, has continuously renewed itself and adopted a modern management approach to better serve its members.</p>
<p>Today, the Kahramanmaraş Chamber of Commerce and Industry continues to provide comprehensive services to its members as one of the most important trade and industry organizations in the region.</p>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
