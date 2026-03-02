<?php
$pageTitle = "KMTSO";
require_once 'config/database.php';
require_once 'config/translations.php';

$pdo = getDBConnection();
$currentLang = getLanguage();

$pdo->exec("
    CREATE TABLE IF NOT EXISTS k_authorization_sections (
        id INT AUTO_INCREMENT PRIMARY KEY,
        parent_id INT NULL,
        slug VARCHAR(200) NOT NULL UNIQUE,
        title_tr VARCHAR(255) NOT NULL,
        title_en VARCHAR(255) NOT NULL,
        content_tr MEDIUMTEXT,
        content_en MEDIUMTEXT,
        sort_order INT DEFAULT 0,
        status ENUM('active','inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_parent_id (parent_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
$columns = $pdo->query("SHOW COLUMNS FROM k_authorization_sections")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('parent_id', $columns, true)) {
    $pdo->exec("ALTER TABLE k_authorization_sections ADD COLUMN parent_id INT NULL AFTER id");
    $pdo->exec("ALTER TABLE k_authorization_sections ADD INDEX idx_parent_id (parent_id)");
}

$count = (int)$pdo->query("SELECT COUNT(*) FROM k_authorization_sections")->fetchColumn();
if ($count === 0) {
    $noticeTr = <<<HTML
<h6><strong>Değerli Üyelerimiz;</strong></h6>
<p>K Belgesi Duyuruları</p>
<p>K1 yetki belgesi almış ve alacak olan gerçek kişiler için istenen asgari kapasite şartı 25 tondur. (Bu asgari kapasite hesabı muafiyet kapsamında gerçek kişi olarak K1 yetki belgesi almış ve geçerli belgesi olanları kapsamamaktadır.)</p>
<p>K1 yetki belgesi almış tüzel kişilikler (şirketler) için 50 ton (toplam ağırlık) ve ODY-4, ODY-3 veya ÜDY-3, ÜDY4 mesleki yeterlilik belgesine sahip olmaları veya bu belgeye sahip kişileri şirket bünyelerinde istihdam etmeleri gerekmektedir.</p>
<p>K3 Asgari kapasite şartı 35 tondur.</p>
<p>K belgelerinde asgari kapasite çok önemlidir.</p>
<p>K belgesi sahipleri, K belgesi alındıktan sonra taşıt belgelerinde kayıtlı taşıtlarının kazaya uğraması, yanması, hurdaya ayrılması veya başka bir mücbir sebepten dolayı iş göremez duruma gelmesi veya taşıt satışı yapmış olmaları halinde, bu durumları değişikliğin meydana geldiği tarihten itibaren 90 gün içinde Bakanlığa (Odamıza) bildirirler. Aksi halde uyarı (para) cezası uygulanmaktadır.</p>
<p>Bahsedilen şekillerde yönetmelikteki asgari kapasitenin altına düşülmesi halinde; kapasite altına düşüldüğü tarihten itibaren, 630 gün içinde bu yönetmelikte öngörülen asgari kapasiteyi tamamlamak üzere yeterli sayıda/kapasitede taşıtı, K belgelerine kayıt ettirmek zorundadırlar. Aksi halde K belgeleri iptal olur. (Uyarı: 630 günlük kapasite altında kalınan bu süre, 5 yıllık K belgesi süresinde yalnızca bir defa kullanılabilecektir.)</p>
<p>K2, K2*(yıldızlı K2), K1*(yıldızlı K1) belgelerinde ise asgari kapasite 1 birim taşıttır. Daima bir araç her zaman bu belgelerde kayıtlı olmak zorundadır. Son kalan taşıtın satışında veya hurdaya ayrılan taşıtlarda hurdaya ayrılış tarihinden itibaren 630 gün içerisinde yeni taşıt alınarak bu belgelere eklenmediği takdirde belgeleri de iptal durumuna düşmektedir. (Uyarı: 630 günlük kapasite altında kalınan bu süre, 5 yıllık K belgesi süresinde yalnızca bir defa kullanılabilecektir.)</p>
<p>Yetki belgesi sahibinin talebi üzerine birinci derece yakınlarından birine düzenlenirken adına belge düzenlenen kişinin yönetmelikte öngörülen tüm şartları sağlar durumda olması gerekmektedir.</p>
<p>Yetki belgesi sahibinin talebi üzerine %25 oranında hisse sahibi olduğu bir tüzel kişilik adına belge düzenlenirken adına yetki belgesi düzenlenecek tüzel kişiliğin devredilecek yetki belgesi için belirtilen tüm yönetmelik şartlarını sağlar durumda olması gerekmektedir.</p>
<p>Asgari kapasite şartının kaybedilmesi ile ilgili yapılan değişiklik ile asgari kapasite kaybı sonrasında, asgari kapasitelerin kaybedildiği sürelerin toplamı 5 yıllık yetki belgesi süresi boyunca 630 takvim gününden fazla olamaz şeklinde düzeltilmiştir.</p>
<p><strong>Söz konusu yönetmelik değişikliği ve ilgili mevzuat hükümleri <a href="https://uhdgm.uab.gov.tr/" target="_blank" rel="noopener">https://uhdgm.uab.gov.tr/</a> adresinde bulunmaktadır. Üyelerimize ve yetki belgesi sahiplerine önemle duyurulur.</strong></p>
HTML;

    $feesTr = <<<HTML
<p>K Yetki Belgesi ile ilgili ücret ve dilekçelere aşağıdan ulaşabilirsiniz.</p>
<div class="k-doc-grid">
  <a class="k-doc-card" href="#"><span>K Belge Ücretleri</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>Belge Yenileme Dilekçesi</span><i class="fas fa-download"></i></a>
</div>
HTML;

    $requiredTr = <<<HTML
<p>İstenen evraklar listesine aşağıdan ulaşabilirsiniz.</p>
<div class="k-doc-grid">
  <a class="k-doc-card" href="#"><span>K1 İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K1 Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K1* İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K1* Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2 İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2 Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2* İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2* Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K3 İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K3 Dilekçe</span><i class="fas fa-download"></i></a>
</div>
HTML;

    $otherTr = <<<HTML
<p>Diğer evrakları aşağıdan indirebilirsiniz.</p>
<div class="k-doc-grid">
  <a class="k-doc-card" href="#"><span>K Taşıt Düşüm Dilekçesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K Taşıt Ekleme Dilekçesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K Taşıt Ekleme ve Düşüm Dilekçesi</span><i class="fas fa-download"></i></a>
</div>
HTML;

    $seed = [
        [
            'slug' => 'genel-bilgiler',
            'title_tr' => 'Genel Bilgiler',
            'title_en' => 'Overview',
            'content_tr' => '<p>K Yetki Belgesi süreçleri ve gerekli evraklar için bu sayfadaki bölümleri inceleyebilirsiniz.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 1,
            'parent_id' => null
        ],
        [
            'slug' => 'ucretler-ve-dilekceler',
            'title_tr' => 'Ücret ve Dilekçeler',
            'title_en' => 'Fees and Petitions',
            'content_tr' => $feesTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 2,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar',
            'title_tr' => 'İstenen Evraklar',
            'title_en' => 'Required Documents',
            'content_tr' => $requiredTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 3,
            'parent_id' => null
        ],
        [
            'slug' => 'diger-evraklar',
            'title_tr' => 'Diğer Evraklar',
            'title_en' => 'Other Documents',
            'content_tr' => $otherTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 4,
            'parent_id' => null
        ],
        [
            'slug' => 'duyurular',
            'title_tr' => 'Duyurular ve Önemli Notlar',
            'title_en' => 'Notices and Important Notes',
            'content_tr' => $noticeTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 5,
            'parent_id' => null
        ]
    ];

    $stmt = $pdo->prepare("
        INSERT INTO k_authorization_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");
    foreach ($seed as $row) {
        $stmt->execute($row);
    }
}

$stmt = $pdo->query("SELECT * FROM k_authorization_sections WHERE status = 'active' ORDER BY sort_order ASC, id ASC");
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
$sectionsByParent = [];
foreach ($sections as $section) {
    $parentId = $section['parent_id'] ?: 0;
    if (!isset($sectionsByParent[$parentId])) {
        $sectionsByParent[$parentId] = [];
    }
    $sectionsByParent[$parentId][] = $section;
}

function slugifySectionName($text) {
    $text = mb_strtolower(trim($text), 'UTF-8');
    $map = ['ğ' => 'g', 'ü' => 'u', 'ş' => 's', 'ı' => 'i', 'ö' => 'o', 'ç' => 'c'];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9\\s-]/', '', $text);
    $text = preg_replace('/\\s+/', '-', $text);
    return $text;
}

$activeSlug = $_GET['section'] ?? '';
$activeSection = null;
foreach ($sections as $section) {
    if ($section['slug'] === $activeSlug) {
        $activeSection = $section;
        break;
    }
}
if (!$activeSection && $activeSlug !== '') {
    $needle = slugifySectionName($activeSlug);
    foreach ($sections as $section) {
        $slug = slugifySectionName($section['slug']);
        $titleTr = slugifySectionName($section['title_tr']);
        $titleEn = slugifySectionName($section['title_en']);
        if (strpos($slug, $needle) !== false || strpos($titleTr, $needle) !== false || strpos($titleEn, $needle) !== false) {
            $activeSection = $section;
            $activeSlug = $section['slug'];
            break;
        }
    }
}
if (!$activeSection && !empty($sections)) {
    $activeSection = $sections[0];
}

$pageHeroTitle = $currentLang === 'tr' ? 'K Yetki Belgesi' : 'K Authorization Certificate';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];
if ($activeSection) {
    $pageHeroBreadcrumb[] = [
        'label' => $currentLang === 'tr' ? $activeSection['title_tr'] : $activeSection['title_en']
    ];
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <style>
            .k-cert-layout {
                display: grid;
                grid-template-columns: 320px 1fr;
                gap: 24px;
            }
            .k-cert-sidebar {
                background: #f8fafc;
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                overflow: hidden;
                height: fit-content;
            }
            .k-cert-sidebar-title {
                background: #142a63;
                color: #fff;
                font-weight: 700;
                font-size: 16px;
                padding: 16px 18px;
            }
            .k-cert-sidebar-body {
                padding: 14px 16px 16px 16px;
            }
            .k-cert-nav {
                display: grid;
                gap: 8px;
            }
            .k-cert-parent {
                position: relative;
            }
            .k-cert-parent-link {
                position: relative;
                display: block;
                padding: 10px 36px 10px 14px;
                border-radius: 10px;
                text-decoration: none;
                color: #0f2a3f;
                background: #f1f6fb;
                border: 1px solid #d7e6f6;
                font-weight: 600;
                font-size: 13px;
                transition: all 0.2s ease;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .k-cert-parent-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 0;
                background: rgba(26, 77, 122, 0.14);
                transition: width 0.25s ease;
            }
            .k-cert-parent-link::after {
                content: '';
                position: absolute;
                left: 12px;
                right: 12px;
                bottom: 6px;
                height: 2px;
                background: rgba(26, 77, 122, 0.35);
                transform: scaleX(0);
                transform-origin: left;
                transition: transform 0.25s ease;
                border-radius: 2px;
            }
            .k-cert-parent-link:hover,
            .k-cert-parent-link.active {
                background: var(--primary-color);
                border-color: var(--primary-color);
                color: #fff;
            }
            .k-cert-parent-link:hover::before,
            .k-cert-parent-link.active::before {
                width: 6px;
            }
            .k-cert-parent-link:hover::after,
            .k-cert-parent-link.active::after {
                transform: scaleX(1);
            }
            .k-cert-toggle {
                position: absolute;
                right: 8px;
                top: 50%;
                transform: translateY(-50%);
                border: none;
                background: transparent;
                color: inherit;
                cursor: pointer;
                padding: 4px 6px;
                border-radius: 6px;
            }
            .k-cert-submenu {
                display: none;
                margin-top: 8px;
                padding-left: 6px;
            }
            .k-cert-submenu.open {
                display: grid;
                gap: 6px;
            }
            .k-cert-child-link {
                position: relative;
                display: block;
                padding: 8px 10px;
                border-radius: 8px;
                text-decoration: none;
                font-size: 12.5px;
                color: #1e3a5f;
                background: #f4f9ff;
                border: 1px solid #dbe9f7;
                transition: all 0.2s ease;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .k-cert-child-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 0;
                background: rgba(26, 77, 122, 0.16);
                transition: width 0.25s ease;
            }
            .k-cert-child-link:hover,
            .k-cert-child-link.active {
                background: var(--primary-color);
                border-color: var(--primary-color);
                color: #fff;
            }
            .k-cert-child-link:hover::before,
            .k-cert-child-link.active::before {
                width: 4px;
            }
            .k-cert-content {
                background: #fff;
                padding: 30px;
                border-radius: 16px;
                box-shadow: var(--shadow-md);
                border: 1px solid #f1f5f9;
            }
            .k-cert-content h2 {
                font-size: 24px;
                margin-top: 0;
                color: #111827;
            }
            .k-cert-html {
                color: #374151;
                line-height: 1.8;
                font-size: 15px;
            }
            .k-doc-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 12px;
                margin-top: 12px;
            }
            .k-doc-card {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 12px 14px;
                border-radius: 12px;
                background: #f9fbff;
                border: 1px solid #e5e7eb;
                text-decoration: none;
                color: #1f2937;
                font-weight: 600;
                font-size: 13px;
                transition: all 0.2s ease;
            }
            .k-doc-card i {
                color: var(--primary-color);
            }
            .k-doc-card:hover {
                background: #e6f0fa;
                border-color: #c7def2;
            }
            @media (max-width: 991px) {
                .k-cert-layout {
                    grid-template-columns: 1fr;
                }
            }
        </style>
        <div class="container">
            <div class="k-cert-layout">
                <aside class="k-cert-sidebar">
                    <div class="k-cert-sidebar-title">
                        <?php echo htmlspecialchars($pageHeroTitle); ?>
                    </div>
                    <div class="k-cert-sidebar-body">
                        <nav class="k-cert-nav">
                            <?php foreach ($sectionsByParent[0] ?? [] as $section): ?>
                                <?php $isActive = $activeSection && $activeSection['id'] == $section['id']; ?>
                                <?php $children = $sectionsByParent[$section['id']] ?? []; ?>
                                <div class="k-cert-parent">
                                    <a href="k-yetki-belgesi.php?section=<?php echo urlencode($section['slug']); ?>"
                                       class="k-cert-parent-link <?php echo $isActive ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($currentLang === 'tr' ? $section['title_tr'] : $section['title_en']); ?>
                                    </a>
                                    <?php if (!empty($children)): ?>
                                        <?php
                                        $hasActiveChild = false;
                                        foreach ($children as $child) {
                                            if ($activeSection && $activeSection['id'] == $child['id']) {
                                                $hasActiveChild = true;
                                                break;
                                            }
                                        }
                                        ?>
                                        <button type="button" class="k-cert-toggle <?php echo $hasActiveChild ? 'open' : ''; ?>" data-target="submenu-<?php echo $section['id']; ?>">
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div id="submenu-<?php echo $section['id']; ?>" class="k-cert-submenu <?php echo $hasActiveChild ? 'open' : ''; ?>">
                                            <?php foreach ($children as $child): ?>
                                                <?php $childActive = $activeSection && $activeSection['id'] == $child['id']; ?>
                                                <a href="k-yetki-belgesi.php?section=<?php echo urlencode($child['slug']); ?>"
                                                   class="k-cert-child-link <?php echo $childActive ? 'active' : ''; ?>">
                                                    <?php echo htmlspecialchars($currentLang === 'tr' ? $child['title_tr'] : $child['title_en']); ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                </aside>
                <article class="k-cert-content">
                    <?php if ($activeSection): ?>
                        <h2><?php echo htmlspecialchars($currentLang === 'tr' ? $activeSection['title_tr'] : $activeSection['title_en']); ?></h2>
                        <div class="k-cert-html">
                            <?php
                            $content = $currentLang === 'tr' ? $activeSection['content_tr'] : $activeSection['content_en'];
                            echo $content ? $content : '<p>' . htmlspecialchars($currentLang === 'tr' ? 'İçerik yakında eklenecektir.' : 'Content will be added soon.') . '</p>';
                            ?>
                        </div>
                    <?php else: ?>
                        <p><?php echo htmlspecialchars($currentLang === 'tr' ? 'İçerik bulunamadı.' : 'Content not found.'); ?></p>
                    <?php endif; ?>
                </article>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
    <script>
        document.querySelectorAll('.k-cert-toggle').forEach(function(button) {
            button.addEventListener('click', function() {
                var targetId = button.getAttribute('data-target');
                var submenu = document.getElementById(targetId);
                if (!submenu) {
                    return;
                }
                submenu.classList.toggle('open');
                button.classList.toggle('open');
            });
        });
    </script>

