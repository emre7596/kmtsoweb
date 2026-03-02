<?php
// Get current language using the same function as API
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/translations.php';

// Get language from URL or cookie
$currentLang = getLanguage();

// Save to cookie if URL parameter is set
if (isset($_GET['lang']) && ($_GET['lang'] === 'en' || $_GET['lang'] === 'tr')) {
    setcookie('language', $_GET['lang'], time() + (365 * 24 * 60 * 60), '/');
    $currentLang = $_GET['lang'];
}

function buildLangUrl($lang) {
    $params = $_GET;
    $params['lang'] = $lang;
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    $query = http_build_query($params);
    return $query ? ($path . '?' . $query) : $path;
}

// Load menus from database
require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();
$stmt = $pdo->prepare("
    SELECT id, title_$currentLang as title, url, parent_id, sort_order 
    FROM menus 
    WHERE status = 'active' 
    ORDER BY sort_order ASC, id ASC
");
$stmt->execute();
$menus = $stmt->fetchAll();

if ($currentLang === 'en') {
    $menus = array_values(array_filter($menus, function ($menu) {
        return trim($menu['title']) !== '';
    }));
}

// Get settings for phone
$stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'site_phone'");
$phoneSetting = $stmt->fetch();
$sitePhone = $phoneSetting ? $phoneSetting['setting_value'] : '03442353220';

// Get default hero image
$stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'page_hero_default_image'");
$heroSetting = $stmt->fetch();
$defaultHeroImage = $heroSetting ? $heroSetting['setting_value'] : 'uploads/page-headers/default.jpg';

// Get social media links
$socialLinks = [];
$socialKeys = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube'];
foreach ($socialKeys as $key) {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute(["site_{$key}"]);
    $result = $stmt->fetch();
    if ($result && !empty($result['setting_value'])) {
        $socialLinks[$key] = $result['setting_value'];
    }
}
?>
<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-content">
            <div class="top-links">
                <a href="kvkk.html"><?php echo t('kvkk'); ?></a>
                <a href="sss.html"><?php echo t('sik_sorular'); ?></a>
                <a href="iletisim-bilgileri.html"><?php echo t('iletisim'); ?></a>
            </div>
            <div class="top-actions">
                <a href="tel:<?php echo htmlspecialchars($sitePhone); ?>" class="phone-number" id="topPhone">
                    <i class="fas fa-phone"></i> <?php echo htmlspecialchars($sitePhone); ?>
                </a>
                <div class="header-language-selector">
                    <a href="<?php echo htmlspecialchars(buildLangUrl('tr')); ?>" class="header-lang-btn <?php echo $currentLang === 'tr' ? 'active' : ''; ?>" data-lang="tr">TR</a>
                    <span class="header-lang-separator">/</span>
                    <a href="<?php echo htmlspecialchars(buildLangUrl('en')); ?>" class="header-lang-btn <?php echo $currentLang === 'en' ? 'active' : ''; ?>" data-lang="en">EN</a>
                </div>
                <?php if (!empty($socialLinks)): ?>
                    <div class="social-media-icons">
                        <?php if (isset($socialLinks['facebook'])): ?>
                            <a href="<?php echo htmlspecialchars($socialLinks['facebook']); ?>" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (isset($socialLinks['twitter'])): ?>
                            <a href="<?php echo htmlspecialchars($socialLinks['twitter']); ?>" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (isset($socialLinks['instagram'])): ?>
                            <a href="<?php echo htmlspecialchars($socialLinks['instagram']); ?>" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (isset($socialLinks['linkedin'])): ?>
                            <a href="<?php echo htmlspecialchars($socialLinks['linkedin']); ?>" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (isset($socialLinks['youtube'])): ?>
                            <a href="<?php echo htmlspecialchars($socialLinks['youtube']); ?>" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<!-- Header Wrapper -->
<div class="header-wrapper">
    <!-- Header -->
    <header class="header header-absolute">
        <div class="container">
            <div class="header-content">
            <div class="logo">
                <a href="index.php">
                    <?php 
                    $logoStmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'site_logo'");
                    $logoSetting = $logoStmt->fetch();
                    $siteLogo = $logoSetting && !empty($logoSetting['setting_value']) ? $logoSetting['setting_value'] : '';
                    ?>
                    <?php if ($siteLogo): ?>
                        <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="KMTSO Logo" id="siteLogo" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%2260%22%3E%3Crect fill=%22%231a4d7a%22 width=%22200%22 height=%2260%22/%3E%3Ctext fill=%22white%22 font-family=%22Arial%22 font-size=%2220%22 font-weight=%22bold%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EKMTSO%3C/text%3E%3C/svg%3E';">
                    <?php else: ?>
                        <img src="" alt="KMTSO Logo" id="siteLogo" data-default="data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%2260%22%3E%3Crect fill=%22%231a4d7a%22 width=%22200%22 height=%2260%22/%3E%3Ctext fill=%22white%22 font-family=%22Arial%22 font-size=%2220%22 font-weight=%22bold%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EKMTSO%3C/text%3E%3C/svg%3E" onerror="this.onerror=null; this.src=this.getAttribute('data-default');">
                    <?php endif; ?>
                </a>
            </div>
            <nav class="main-nav">
                <ul class="nav-menu" id="mainNavMenu">
                    <?php if (!empty($menus)): ?>
                        <?php 
                        // Group menus by parent (supporting 3 levels)
                        $parentMenus = [];
                        $childMenus = [];
                        $thirdLevelMenus = [];
                        
                        foreach ($menus as $menu) {
                            if ($menu['parent_id'] == null) {
                                $parentMenus[] = $menu;
                            } else {
                                // Check if parent is also a child (3rd level)
                                $isThirdLevel = false;
                                foreach ($menus as $checkMenu) {
                                    if ($checkMenu['id'] == $menu['parent_id'] && $checkMenu['parent_id'] != null) {
                                        $isThirdLevel = true;
                                        break;
                                    }
                                }
                                
                                if ($isThirdLevel) {
                                    $thirdLevelMenus[$menu['parent_id']][] = $menu;
                                } else {
                                    $childMenus[$menu['parent_id']][] = $menu;
                                }
                            }
                        }
                        ?>
                        <?php foreach ($parentMenus as $menu): ?>
                            <li class="<?php echo isset($childMenus[$menu['id']]) ? 'has-submenu' : ''; ?>">
                                <?php 
                                $currentPage = basename($_SERVER['PHP_SELF']);
                                $menuUrl = basename($menu['url']);
                                $isActive = ($currentPage === $menuUrl) || ($currentPage === 'index.php' && ($menuUrl === 'index.php' || $menuUrl === 'index.html'));
                                ?>
                                <a href="<?php echo htmlspecialchars($menu['url']); ?>" 
                                   class="<?php echo $isActive ? 'active' : ''; ?> <?php echo isset($childMenus[$menu['id']]) ? 'has-submenu-link' : ''; ?>"
                                   data-menu-title="<?php echo htmlspecialchars($menu['title']); ?>">
                                    <span><?php echo htmlspecialchars($menu['title']); ?></span>
                                    <?php if (isset($childMenus[$menu['id']])): ?>
                                        <i class="fas fa-chevron-down submenu-arrow"></i>
                                    <?php endif; ?>
                                </a>
                                <?php if (isset($childMenus[$menu['id']])): ?>
                                    <div class="mega-menu">
                                        <div class="mega-menu-container">
                                            <div class="mega-menu-sidebar">
                                                <div class="mega-menu-header">
                                                    <span class="mega-menu-title"><?php echo strtoupper(htmlspecialchars($menu['title'])); ?></span>
                                                    <button class="mega-menu-close" aria-label="Kapat">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                                <ul class="mega-menu-categories">
                                                    <?php 
                                                    // Show all 2nd level menus as categories
                                                    $categories = $childMenus[$menu['id']];
                                                    ?>
                                                    <?php foreach ($categories as $index => $category): ?>
                                                        <li class="mega-menu-category <?php echo $index === 0 ? 'active' : ''; ?>" data-category-id="<?php echo $category['id']; ?>">
                                                            <a href="<?php echo htmlspecialchars($category['url']); ?>" class="mega-menu-category-link">
                                                                <span class="mega-menu-category-text"><?php echo htmlspecialchars($category['title']); ?></span>
                                                                <?php if (isset($thirdLevelMenus[$category['id']]) || $category['url'] !== '#'): ?>
                                                                    <i class="fas fa-chevron-right mega-menu-category-arrow"></i>
                                                                <?php endif; ?>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                            <div class="mega-menu-content">
                                                <?php foreach ($categories as $index => $category): ?>
                                                    <div class="mega-menu-panel <?php echo $index === 0 ? 'active' : ''; ?>" data-panel-id="<?php echo $category['id']; ?>">
                                                        <div class="mega-menu-panel-header">
                                                            <h3 class="mega-menu-panel-title"><?php echo htmlspecialchars($category['title']); ?></h3>
                                                            <?php if (isset($thirdLevelMenus[$category['id']]) && count($thirdLevelMenus[$category['id']]) > 0): ?>
                                                                <p class="mega-menu-panel-description"><?php echo htmlspecialchars($category['title']); ?> ile ilgili tüm içeriklere buradan ulaşabilirsiniz.</p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="mega-menu-items">
                                                            <?php if (isset($thirdLevelMenus[$category['id']]) && count($thirdLevelMenus[$category['id']]) > 0): ?>
                                                                <?php foreach ($thirdLevelMenus[$category['id']] as $item): ?>
                                                                    <a href="<?php echo htmlspecialchars($item['url']); ?>" class="mega-menu-item">
                                                                        <div class="mega-menu-item-icon">
                                                                            <i class="fas fa-circle"></i>
                                                                        </div>
                                                                        <div class="mega-menu-item-content">
                                                                            <div class="mega-menu-item-title"><?php echo htmlspecialchars($item['title']); ?></div>
                                                                            <div class="mega-menu-item-arrow">
                                                                                <i class="fas fa-arrow-right"></i>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                <?php endforeach; ?>
                                                            <?php else: ?>
                                                                <a href="<?php echo htmlspecialchars($category['url']); ?>" class="mega-menu-item mega-menu-item-single">
                                                                    <div class="mega-menu-item-icon">
                                                                        <i class="fas fa-link"></i>
                                                                    </div>
                                                                    <div class="mega-menu-item-content">
                                                                        <div class="mega-menu-item-title"><?php echo htmlspecialchars($category['title']); ?></div>
                                                                        <div class="mega-menu-item-arrow">
                                                                            <i class="fas fa-arrow-right"></i>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Default menus if database is empty -->
                        <li><a href="index.php"><?php echo t('ana_sayfa'); ?></a></li>
                        <li><a href="hakkimizda.html"><?php echo t('hakkimizda'); ?></a></li>
                        <li><a href="hizmetler.html"><?php echo t('hizmetler'); ?></a></li>
                        <li><a href="haberler.html"><?php echo t('haberler'); ?></a></li>
                        <li><a href="iletisim.html"><?php echo t('iletisim'); ?></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="header-actions">
                <div class="header-actions-row-1" style="display:flex; gap:12px; align-items:center;">
                    <a href="online-islemler.php" class="header-online-btn"><?php echo t('online_islemler'); ?></a>
                    <div class="header-search-wrapper">
                        <form class="header-search-form" id="headerSearchForm" action="arama.php" method="GET">
                            <input type="hidden" name="scope" id="searchScope" value="<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'all' : 'page'; ?>">
                            <input type="text" 
                                   class="header-search-input" 
                                   id="headerSearchInput" 
                                   name="q" 
                                   placeholder="<?php echo t('arama_yap'); ?>..." 
                                   autocomplete="off"
                                   value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                            <button type="submit" class="header-search-btn" aria-label="<?php echo t('arama'); ?>">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
    </header>
</div>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$showHero = !in_array($currentPage, ['index.php', 'index.html']);
if (!isset($pageHeroImage)) {
    $pageHeroImage = $defaultHeroImage ?: 'uploads/page-headers/default.jpg';
}
if ($pageHeroImage && !preg_match('~^(https?:)?//|/~', $pageHeroImage)) {
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $pageHeroImage = $basePath . '/' . ltrim($pageHeroImage, '/');
}
if (!isset($pageHeroTitle)) {
    $pageHeroTitle = $pageTitle ?: ($currentLang === 'tr' ? 'Sayfa' : 'Page');
}
if (!isset($pageHeroBreadcrumb) || !is_array($pageHeroBreadcrumb)) {
    $pageHeroBreadcrumb = [
        ['label' => $pageHeroTitle]
    ];
}
?>
<?php if ($showHero): ?>
    <section class="page-hero" style="--hero-image: url('<?php echo htmlspecialchars($pageHeroImage); ?>');">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="page-hero-content">
                <h2><?php echo htmlspecialchars($pageHeroTitle); ?></h2>
                <div class="page-hero-breadcrumb">
                    <a href="index.php"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Anasayfa' : 'Home'); ?></a>
                    <?php foreach ($pageHeroBreadcrumb as $crumb): ?>
                        <span>/</span>
                        <?php if (!empty($crumb['url'])): ?>
                            <a href="<?php echo htmlspecialchars($crumb['url']); ?>"><?php echo htmlspecialchars($crumb['label']); ?></a>
                        <?php else: ?>
                            <span><?php echo htmlspecialchars($crumb['label']); ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

