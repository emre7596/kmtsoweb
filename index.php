<?php
$pageTitle = ""; // Ana sayfa için boş bırakıyoruz
include 'includes/page-header.php';
include 'includes/header.php';

function addLangParam($url, $lang) {
    if ($lang !== 'en') {
        return $url;
    }
    return (strpos($url, '?') === false) ? ($url . '?lang=en') : ($url . '&lang=en');
}
?>

    <!-- Hero Section / Slider -->
    <section class="hero-slider">
        <div class="slider-container" id="sliderContainer" 
             <?php 
             require_once 'config/database.php';
             $pdo = getDBConnection();
             $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'slider_background_image'");
             $bgSetting = $stmt->fetch();
             $sliderBg = $bgSetting && !empty($bgSetting['setting_value']) ? $bgSetting['setting_value'] : '';
             if ($sliderBg): 
                 $siteUrl = defined('SITE_URL') ? SITE_URL : 'http://localhost/kmtsowebphp';
                 $bgUrl = (strpos($sliderBg, 'http') === 0) ? $sliderBg : $siteUrl . '/' . ltrim($sliderBg, '/');
             ?>
             style="background-image: url('<?php echo htmlspecialchars($bgUrl); ?>'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;"
             <?php endif; ?>>
            <!-- Slider içeriği API'den yüklenecek -->
            
            <!-- President Message Section - Inside Slider -->
            <div class="president-message-inside-slider">
                <div class="president-fixed-content">
                    <div class="president-fixed-top">
                        <div class="president-fixed-image">
                            <img src="" alt="President" id="presidentImage" data-default="data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22250%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22200%22 height=%22250%22/%3E%3Ctext fill=%22%23666%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EPresident%3C/text%3E%3C/svg%3E" onerror="this.onerror=null; this.src=this.getAttribute('data-default');">
                            <div class="president-fixed-text">
                                <h3 id="presidentName"><?php echo t('yukleniyor'); ?></h3>
                                <p class="president-fixed-title" id="presidentTitle"><?php echo t('yukleniyor'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="president-fixed-buttons">
                        <a href="baskanin-mesaji.php" class="president-btn baskanin-mesaji-btn">
                            <i class="fas fa-envelope-open-text"></i>
                            <span><?php echo t('baskanin_mesaji'); ?></span>
                        </a>
                        <a href="baskanin-konusmalari.php" class="president-btn baskanin-konusmalari-btn">
                            <i class="fas fa-microphone"></i>
                            <span><?php echo t('baskanin_konusmalari'); ?></span>
                        </a>
                    </div>
                </div>
            </div>
            
            <button class="slider-btn prev" id="prevSlide">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="slider-btn next" id="nextSlide">
                <i class="fas fa-chevron-right"></i>
            </button>
            <div class="slider-dots" id="sliderDots">
                <!-- Dots API'den yüklenecek -->
            </div>
        </div>
    </section>

    <!-- Quick Links -->
    <section class="quick-links">
        <div class="container">
            <div class="quick-links-grid" id="quickLinksGrid">
                <!-- Quick links API'den yüklenecek -->
            </div>
        </div>
    </section>

    <!-- Türkiye Haritası ve Kahramanmaraş Göstergeleri Section -->
    <section class="city-map-section">
        <div class="container">
            <h2 class="section-title">Kahramanmaraş</h2>
            <div class="city-map-container">
                <div class="city-map-left">
                    <div class="turkey-map-wrapper" id="turkeyMap">
                        <!-- Türkiye haritası buraya eklenecek -->
                    </div>
                </div>
                <div class="city-map-right">
                    <div class="city-indicators" id="cityIndicators">
                        <!-- Yatay çubuk grafikler buraya eklenecek -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News, Announcements, Events Tabs with Sidebar -->
    <section class="content-tabs-with-sidebar">
        <div class="container">
            <div class="content-sidebar-layout">
                <div class="content-main">
                    <div class="tabs-header">
                        <button class="tab-btn active" data-tab="haberler"><?php echo t('haberler'); ?></button>
                        <button class="tab-btn" data-tab="duyurular"><?php echo t('duyurular'); ?></button>
                        <button class="tab-btn" data-tab="etkinlikler"><?php echo t('etkinlikler'); ?></button>
                    </div>
                    <div class="tabs-content">
                        <div class="tab-pane active" id="haberler">
                            <div class="news-section-header">
                                <h2 class="news-section-title"><?php echo t('haberler'); ?></h2>
                                <div class="news-section-controls">
                                    <a href="haberler.php" class="view-all-btn"><?php echo t('tum_haberleri_gor'); ?></a>
                                    <button class="news-nav-btn prev-news" id="prevNews">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <button class="news-nav-btn next-news" id="nextNews">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="news-slider-container">
                                <div class="news-slider" id="haberlerGrid">
                                    <p style="text-align: center; padding: 40px; color: #999;"><?php echo t('yukleniyor'); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="duyurular">
                            <div class="news-section-header">
                                <h2 class="news-section-title"><?php echo t('duyurular'); ?></h2>
                                <div class="news-section-controls">
                                    <a href="duyurular.php" class="view-all-btn"><?php echo t('tum_duyurulari_gor'); ?></a>
                                    <button class="news-nav-btn prev-announcements" id="prevAnnouncements">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <button class="news-nav-btn next-announcements" id="nextAnnouncements">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="news-slider-container">
                                <div class="news-slider" id="duyurularGrid">
                                    <p style="text-align: center; padding: 40px; color: #999;"><?php echo t('yukleniyor'); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="etkinlikler">
                            <div class="news-section-header">
                                <h2 class="news-section-title"><?php echo t('etkinlikler'); ?></h2>
                                <div class="news-section-controls">
                                    <a href="etkinlikler.php" class="view-all-btn"><?php echo t('tum_etkinlikleri_gor'); ?></a>
                                    <button class="news-nav-btn prev-events" id="prevEvents">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <button class="news-nav-btn next-events" id="nextEvents">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="news-slider-container">
                                <div class="news-slider" id="etkinliklerGrid">
                                    <p style="text-align: center; padding: 40px; color: #999;"><?php echo t('yukleniyor'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar Widget -->
                <div class="content-sidebar">
                    <!-- Event Calendar -->
                    <div class="widget-calendar">
                        <h3 class="widget-title"><?php echo t('etkinlik_takvimi'); ?></h3>
                        <div class="calendar-container">
                            <div class="calendar-header">
                                <button class="calendar-nav-btn" id="prevMonth"><i class="fas fa-chevron-left"></i></button>
                                <span class="calendar-month-year" id="currentMonthYear"><?php echo t('ocak'); ?> 2025</span>
                                <button class="calendar-nav-btn" id="nextMonth"><i class="fas fa-chevron-right"></i></button>
                            </div>
                            <div class="calendar-grid" id="calendarGrid">
                                <!-- Calendar will be generated by JavaScript -->
                            </div>
                            
                        </div>
                    </div>

                    <!-- Quick Service Logos -->
                    <div class="widget-service-logos">
                        <div class="service-logos-grid" id="serviceLogosGrid">
                            <a href="<?php echo htmlspecialchars(addLangParam('kmtso-akademi.php', $currentLang)); ?>" class="service-logo-item" title="<?php echo t('kmtso_akademi'); ?>">
                                <div class="service-logo-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <span class="service-logo-text"><?php echo t('kmtso_akademi'); ?></span>
                            </a>
                            <a href="<?php echo htmlspecialchars(addLangParam('kampanya.php', $currentLang)); ?>" class="service-logo-item" title="<?php echo t('kampanya'); ?>">
                                <div class="service-logo-icon">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <span class="service-logo-text"><?php echo t('kampanya'); ?></span>
                            </a>
                            <a href="<?php echo htmlspecialchars(addLangParam('egitimler.php', $currentLang)); ?>" class="service-logo-item" title="<?php echo t('egitimler'); ?>">
                                <div class="service-logo-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <span class="service-logo-text"><?php echo t('egitimler'); ?></span>
                            </a>
                            <a href="<?php echo htmlspecialchars(addLangParam('sertifikalar.php', $currentLang)); ?>" class="service-logo-item" title="<?php echo t('sertifikalar'); ?>">
                                <div class="service-logo-icon">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <span class="service-logo-text"><?php echo t('sertifikalar'); ?></span>
                            </a>
                        </div>
                    </div>

                   
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics">
        <div class="container">
            <div class="stats-grid" id="statsGrid">
                <!-- Statistics API'den yüklenecek -->
            </div>
        </div>
    </section>

    <!-- İştiraklerimiz Section -->
    <section class="istirakler-section">
        <div class="container">
            <h2 class="section-title"><?php echo t('istiraklerimiz'); ?></h2>
            <div class="istirakler-scroll-container">
                <div class="istirakler-grid istirakler-auto-scroll" id="istiraklerGrid">
                    <!-- İştirakler API'den yüklenecek -->
                </div>
            </div>
        </div>
    </section>

    <!-- Coğrafi İşaretli Ürünler Section -->
    <section class="gallery-section">
        <div class="container">
            <h2 class="section-title"><?php echo t('kahramanmarasin_guzellikleri'); ?></h2>
            <div class="gallery-scroll-container">
                <div class="gallery-grid gallery-auto-scroll" id="galleryGrid">
                    <!-- Coğrafi İşaretli Ürünler API'den yüklenecek -->
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Pass translations to JavaScript
        window.translations = {
            months: {
                tr: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'],
                en: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
            },
            days: {
                tr: ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'],
                en: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
            },
            currentLang: '<?php 
            require_once 'config/database.php';
            echo getLanguage(); 
            ?>'
            ,
            lang: '<?php 
            require_once 'config/database.php';
            echo getLanguage(); 
            ?>'
        };
    </script>
    <?php include 'includes/page-footer.php'; ?>

