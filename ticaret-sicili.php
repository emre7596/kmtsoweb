<?php
$pageTitle = "KMTSO";
require_once 'config/database.php';
require_once 'config/translations.php';

$pdo = getDBConnection();
$currentLang = getLanguage();

// Create table if not exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS trade_registry_sections (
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
$columns = $pdo->query("SHOW COLUMNS FROM trade_registry_sections")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('parent_id', $columns, true)) {
    $pdo->exec("ALTER TABLE trade_registry_sections ADD COLUMN parent_id INT NULL AFTER id");
    $pdo->exec("ALTER TABLE trade_registry_sections ADD INDEX idx_parent_id (parent_id)");
}

// Seed default data if empty
$count = (int)$pdo->query("SELECT COUNT(*) FROM trade_registry_sections")->fetchColumn();
if ($count === 0) {
    $seed = [
        [
            'slug' => 'sicil-mudurlugu',
            'title_tr' => 'Sicil Müdürlüğü',
            'title_en' => 'Registry Directorate',
            'content_tr' => '<p>Müdürlük, il merkezindeki ticaret ve sanayi odaları veya ticaret odalarında faaliyet gösterecek şekilde Bakanlık tarafından kurulur. Bakanlık il merkezleri dışındaki odalarda da müdürlük kurabilir. İlimizde Afşin ve Elbistan ilçelerinde ayrı müdürlük bulunmaktadır. Ayrıca oda yönetim kurulunun teklifi ve Bakanlığın onayı ile müdürlüğe bağlı şubeler ve temsilcilikler kurulabilir.</p>
<p>İlimizin Onikişubat, Dulkadiroğlu, Andırın, Çağlayancerit, Göksun, Türkoğlu, Pazarcık ilçeleri Müdürlüğümüz işlem çevresi içerisindedir.</p>
<p>Müdürlük; müdür, müdür yardımcıları ve diğer personelden oluşur. Tescil işlemleri müdür, müdür yardımcısı ve diğer personel arasından atanacak olan tescile yetkili personel tarafından 6102 sayılı Türk Ticaret Kanunu hükümlerine, Ticaret Sicili Yönetmeliğine, tebliğler ve genelgelere göre yapılır.</p>
<h4>Önemli Not</h4>
<ul>
    <li>Kuruluş, birleşme, bölünme ve tür değişikliği işlemleri ile ilgili ön inceleme yapılabilmesi için, talep numarası ve bu sayılan işlemlere ilişkin kararları/belgeleri <strong>kahramanmarastsm@gmail.com</strong> adresine mail attıktan sonra Müdürlüğümüzden ya da <strong>0344 235 32 20/138</strong> no’lu telefondan randevu almanız gerekmektedir.</li>
    <li>Yukarıda sayılan işlemler harici karar incelemesi yapılmayacak olup, tescil yaptıracak üyelerimizin, şirket yetkilisi adına e-devlet şifresi ile MERSİS girişi yapmaları, MERSİS programından müracaat tamamlandığını gösterir talep numarası ve tescil için gerekli evraklarla Müdürlüğümüze 13:00-16:00 saatleri arasında bizzat gelinmesi durumunda tescil işlemi gerçekleştirilecektir. Yeni şirket kuruluşu ve tür değişikliği işlemlerinde mutlaka randevu alınması gerekmektedir.</li>
    <li>01.03.2022 tarihinden itibaren Ticaret Sicili Müdürlüğüne imza beyannamesi vermesi gereken gerçek kişilerden yeni kimlik kartı olanların imza beyannameleri ile görevi kabul yazıları MERSİS sistemi üzerinden elektronik ortamda temin edileceğinden ayrıca görev kabul yazısı ve imza beyannamesi vermesine gerek bulunmamaktadır. (6102 sayılı kanun 40. maddesi gereğince)</li>
    <li>Yeni kimlik kartı sahibi olmayan yetkililer imza beyannamesi ve görevi kabul yazısını eski usulde vermeye devam edecektir.</li>
    <li>Yeni uygulamalara ilişkin yardım dokümanlarına MERSİS ana sayfasındaki “Kullanım Kılavuzu &gt; Dijital İmza Beyanı İşlemleri” adımları ya da MERSİS’e kullanıcı girişi yapıldıktan sonra sağ üst kısımda yer alan “Yardım – Videolar &gt; Dijital İmza İşlemleri” adımları takip edilerek ulaşılabilir.</li>
</ul>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 1,
            'parent_id' => null
        ],
        [
            'slug' => 'sicil-mudurlugu-gorevleri',
            'title_tr' => 'Sicil Müdürlüğü Görevleri',
            'title_en' => 'Directorate Duties',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 2,
            'parent_id' => null
        ],
        [
            'slug' => 'mersis',
            'title_tr' => 'MERSİS',
            'title_en' => 'MERSIS',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 3,
            'parent_id' => null
        ],
        [
            'slug' => 'yurt-disi-merkezli-sirketin-sube-acilisi',
            'title_tr' => 'Yurt Dışı Merkezli Şirketin Şube Açılışı',
            'title_en' => 'Branch Opening for Foreign Headquartered Company',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 4,
            'parent_id' => null
        ],
        [
            'slug' => 'sicilden-alinacak-belgeler',
            'title_tr' => 'Sicilden Alınacak Belgeler',
            'title_en' => 'Documents Issued',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 5,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar-anonim',
            'title_tr' => 'İstenen Evraklar - Anonim Şirketi',
            'title_en' => 'Required Documents - Joint Stock Company',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 6,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar-limited',
            'title_tr' => 'İstenen Evraklar - Limited ŞTİ.',
            'title_en' => 'Required Documents - Limited Company',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 7,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar-sahis',
            'title_tr' => 'İstenen Evraklar - Şahıs',
            'title_en' => 'Required Documents - Sole Proprietorship',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 8,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar-kooperatif',
            'title_tr' => 'İstenen Evraklar - Kooperatif',
            'title_en' => 'Required Documents - Cooperative',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 9,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar-bolunme',
            'title_tr' => 'İstenen Evraklar - Bölünme',
            'title_en' => 'Required Documents - Division',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 10,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar-birlesme',
            'title_tr' => 'İstenen Evraklar - Birleşme',
            'title_en' => 'Required Documents - Merger',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 11,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar-tur-degisikligi',
            'title_tr' => 'İstenen Evraklar - Tür Değişikliği',
            'title_en' => 'Required Documents - Type Change',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 12,
            'parent_id' => null
        ],
        [
            'slug' => 'iktisadi-isletme-acilisi',
            'title_tr' => 'İstenen Evraklar - İktisadi İşletme Açılışı',
            'title_en' => 'Required Documents - Economic Enterprise Setup',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 13,
            'parent_id' => null
        ],
        [
            'slug' => 'is-ortakligi',
            'title_tr' => 'İstenen Evraklar – İş Ortaklığı (Tüzel Kişiler)',
            'title_en' => 'Required Documents – Joint Venture (Legal Entities)',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 14,
            'parent_id' => null
        ],
        [
            'slug' => 'amac-konu-ornekleri',
            'title_tr' => 'Amaç Konu Örnekleri',
            'title_en' => 'Purpose and Subject Examples',
            'content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 15,
            'parent_id' => null
        ]
    ];
    $stmt = $pdo->prepare("
        INSERT INTO trade_registry_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");
    foreach ($seed as $row) {
        $stmt->execute($row);
    }

    $childTemplates = [
        ['slug' => 'kurulus', 'title_tr' => 'KURULUŞ', 'title_en' => 'Incorporation', 'sort_order' => 1],
        ['slug' => 'adres-degisikligi', 'title_tr' => 'ADRES DEĞİŞİKLİĞİ', 'title_en' => 'Address Change', 'sort_order' => 2],
        ['slug' => 'sinirli-yetki-ile-ilgili-islemler', 'title_tr' => 'SINIRLI YETKİ İLE İLGİLİ İŞLEMLER', 'title_en' => 'Limited Authority Procedures', 'sort_order' => 3],
        ['slug' => 'sinirli-yetkili-atanmasina-iliskin-ic-yonerge-tescili', 'title_tr' => 'SINIRLI YETKİLİ ATANMASINA İLİŞKİN İÇ YÖNERGE TESCİLİ', 'title_en' => 'Registration of Internal Directive for Limited Authorized Appointment', 'sort_order' => 4],
        ['slug' => 'sinirli-yetkili-atanmasi', 'title_tr' => 'SINIRLI YETKİLİ ATANMASI', 'title_en' => 'Limited Authorized Appointment', 'sort_order' => 5],
        ['slug' => 'sinirli-yetkili-mudurlerin-istifasi', 'title_tr' => 'SINIRLI YETKİLİ MÜDÜRLERİN İSTİFASI', 'title_en' => 'Resignation of Limited Authorized Managers', 'sort_order' => 6],
        ['slug' => 'yonetim-kurulu-uyesi-istifa', 'title_tr' => 'YÖNETİM KURULU ÜYESİ İSTİFA', 'title_en' => 'Board Member Resignation', 'sort_order' => 7],
        ['slug' => 'ana-sozlesme-degisikligi', 'title_tr' => 'ANA SÖZLEŞME DEĞİŞİKLİĞİ', 'title_en' => 'Articles of Association Amendment', 'sort_order' => 8],
        ['slug' => 'nakil', 'title_tr' => 'NAKİL', 'title_en' => 'Transfer', 'sort_order' => 9],
        ['slug' => 'sermaye', 'title_tr' => 'SERMAYE', 'title_en' => 'Capital', 'sort_order' => 10],
        ['slug' => 'genel-kurul', 'title_tr' => 'GENEL KURUL', 'title_en' => 'General Assembly', 'sort_order' => 11],
        ['slug' => 'sube', 'title_tr' => 'ŞUBE', 'title_en' => 'Branch', 'sort_order' => 12],
        ['slug' => 'tasfiye', 'title_tr' => 'TASFİYE', 'title_en' => 'Liquidation', 'sort_order' => 13],
        ['slug' => 'sigorta', 'title_tr' => 'SİGORTA', 'title_en' => 'Insurance', 'sort_order' => 14],
        ['slug' => 'tek-ortaklik', 'title_tr' => 'TEK ORTAKLIK', 'title_en' => 'Single Shareholder', 'sort_order' => 15],
        ['slug' => 'dahasi', 'title_tr' => 'DAHASI', 'title_en' => 'More', 'sort_order' => 16]
    ];
    $childParents = [
        'istenen-evraklar-anonim',
        'istenen-evraklar-limited',
        'istenen-evraklar-sahis',
        'istenen-evraklar-kooperatif'
    ];
    $stmtChild = $pdo->prepare("
        INSERT INTO trade_registry_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");
    $stmtParentId = $pdo->prepare("SELECT id FROM trade_registry_sections WHERE slug = ? LIMIT 1");
    foreach ($childParents as $parentSlug) {
        $stmtParentId->execute([$parentSlug]);
        $parentId = (int)$stmtParentId->fetchColumn();
        if (!$parentId) {
            continue;
        }
        foreach ($childTemplates as $row) {
            $stmtChild->execute([
                ':parent_id' => $parentId,
                ':slug' => $row['slug'] . '-' . $parentSlug,
                ':title_tr' => $row['title_tr'],
                ':title_en' => $row['title_en'],
                ':content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
                ':content_en' => '<p>Content will be updated by the administration.</p>',
                ':sort_order' => $row['sort_order']
            ]);
        }
    }
}

$stmt = $pdo->query("SELECT * FROM trade_registry_sections WHERE status = 'active' ORDER BY sort_order ASC, id ASC");
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sectionsByParent = [];
foreach ($sections as $section) {
    $parentId = $section['parent_id'] ?: 0;
    if (!isset($sectionsByParent[$parentId])) {
        $sectionsByParent[$parentId] = [];
    }
    $sectionsByParent[$parentId][] = $section;
}

$parentMap = [];
foreach ($sections as $section) {
    $parentMap[$section['id']] = $section['parent_id'] ?: 0;
}
$activeAncestors = [];
if (!empty($activeSection)) {
    $pid = $activeSection['parent_id'] ?? 0;
    while ($pid) {
        $activeAncestors[$pid] = true;
        $pid = $parentMap[$pid] ?? 0;
    }
}

function renderRegistryMenu($parentId, $sectionsByParent, $currentLang, $activeSection, $activeAncestors) {
    if (empty($sectionsByParent[$parentId])) {
        return;
    }
    foreach ($sectionsByParent[$parentId] as $section) {
        $isActive = $activeSection && $activeSection['id'] == $section['id'];
        $children = $sectionsByParent[$section['id']] ?? [];
        $hasChildren = !empty($children);
        $isOpen = $hasChildren && ($isActive || isset($activeAncestors[$section['id']]));
        echo '<div class="registry-parent">';
        echo '<div class="registry-parent-head">';
        echo '<a href="ticaret-sicili.php?section=' . urlencode($section['slug']) . '" class="registry-parent-link ' . ($isActive ? 'active' : '') . '">';
        if ($isActive) {
            echo '<span class="active-icon"><i class="fas fa-check"></i></span>';
        }
        echo htmlspecialchars($currentLang === 'tr' ? $section['title_tr'] : $section['title_en']);
        echo '</a>';
        if ($hasChildren) {
            echo '<button type="button" class="registry-toggle ' . ($isOpen ? 'open' : '') . '" data-target="submenu-' . (int)$section['id'] . '" aria-expanded="' . ($isOpen ? 'true' : 'false') . '" aria-controls="submenu-' . (int)$section['id'] . '">';
            echo '<i class="fas fa-chevron-down"></i>';
            echo '</button>';
        }
        echo '</div>';
        if ($hasChildren) {
            echo '<div id="submenu-' . (int)$section['id'] . '" class="registry-submenu ' . ($isOpen ? 'open' : '') . '">';
            renderRegistryMenu($section['id'], $sectionsByParent, $currentLang, $activeSection, $activeAncestors);
            echo '</div>';
        }
        echo '</div>';
    }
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
$aliasMap = [
    'kurulus' => 'istenen-evraklar-anonim',
    'kurulus-istenen-evraklar-limited' => 'istenen-evraklar-limited',
    'kurulus-istenen-evraklar-sahis' => 'istenen-evraklar-sahis'
];
if (isset($aliasMap[$activeSlug])) {
    $activeSlug = $aliasMap[$activeSlug];
}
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

$pageHeroImage = 'uploads/page-headers/ticaret-sicili.jpg';
$pageHeroTitle = $currentLang === 'tr' ? 'Ticaret Sicili' : 'Trade Registry';
$pageHeroBreadcrumb = [
    ['label' => $currentLang === 'tr' ? 'Ticaret Sicili' : 'Trade Registry']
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
            .registry-sidebar-title {
                background: #142a63;
                color: #fff;
                font-weight: 700;
                font-size: 16px;
                padding: 16px 18px;
            }
            .registry-search-wrap {
                position: relative;
                margin-bottom: 14px;
            }
            .registry-search-input {
                width: 100%;
                border: 1px solid #cbdced;
                border-radius: 10px;
                padding: 10px 38px 10px 12px;
                font-size: 13px;
                color: #16324a;
                background: #fff;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .registry-search-input:focus {
                outline: none;
                border-color: #7ea5ca;
                box-shadow: 0 0 0 3px rgba(26, 77, 122, 0.12);
            }
            .registry-search-clear {
                position: absolute;
                right: 6px;
                top: 50%;
                transform: translateY(-50%);
                border: none;
                background: #e6eef7;
                color: #355d82;
                width: 24px;
                height: 24px;
                border-radius: 7px;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
            }
            .registry-search-clear[hidden] {
                display: none !important;
            }
            .registry-sidebar .registry-parent {
                position: relative;
                margin-bottom: 10px;
            }
            .registry-parent-head {
                position: relative;
            }
            .registry-parent-link {
                position: relative;
                display: block;
                padding: 11px 52px 11px 14px;
                border-radius: 12px;
                text-decoration: none;
                color: #0f2a3f;
                background: #f1f6fb;
                border: 1px solid #d7e6f6;
                font-weight: 600;
                font-size: 12px;
                line-height: 1.35;
                transition: all 0.2s ease;
                overflow: hidden;
            }
            .registry-submenu .registry-parent-link {
                background: #e7f1ff;
                border-color: #cfe0f4;
            }
            .registry-submenu .registry-submenu .registry-parent-link {
                background: #dbe9ff;
                border-color: #c2d6ef;
            }
            .registry-submenu .registry-parent-link.active,
            .registry-submenu .registry-submenu .registry-parent-link.active {
                background: #0b2b4f;
                border-color: #092441;
                color: #fff;
            }
            .registry-parent-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 0;
                background: rgba(26, 77, 122, 0.14);
                transition: width 0.25s ease;
            }
            .registry-parent-link::after {
                content: '';
                position: absolute;
                left: 10px;
                right: 10px;
                bottom: 6px;
                height: 2px;
                background: rgba(26, 77, 122, 0.35);
                transform: scaleX(0);
                transform-origin: left;
                transition: transform 0.25s ease;
                border-radius: 2px;
            }
            .registry-parent-link:hover {
                background: #e6f0fa;
                border-color: #c7def2;
            }
            .registry-submenu .registry-parent-link:hover {
                background: #dbeaff;
                border-color: #b8d1f0;
            }
            .registry-submenu .registry-submenu .registry-parent-link:hover {
                background: #cfe0fb;
                border-color: #abc9ee;
            }
            .registry-parent-link:hover::before,
            .registry-parent-link.active::before {
                width: 6px;
            }
            .registry-parent-link:hover::after,
            .registry-parent-link.active::after {
                transform: scaleX(1);
            }
            .registry-parent-link.active {
                color: #fff;
                background: #0b2b4f;
                border-color: #092441;
                font-weight: 700;
                box-shadow: 0 10px 20px rgba(9, 36, 65, 0.32);
                padding-left: 32px;
            }
            .registry-parent-link.active::before {
                width: 8px;
                background: rgba(255, 255, 255, 0.8);
            }
            .registry-parent-link.active::after {
                transform: scaleX(1);
                background: rgba(255, 255, 255, 0.65);
            }
            .registry-parent-link.active .active-icon {
                position: absolute;
                left: 10px;
                top: 50%;
                transform: translateY(-50%);
                color: #fff;
                font-size: 12px;
            }
            .registry-submenu .registry-parent-link.active,
            .registry-submenu .registry-submenu .registry-parent-link.active {
                color: #fff;
            }
            .registry-toggle {
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
                border: none;
                background: #dbe9f7;
                color: #1a4d7a;
                width: 32px;
                height: 32px;
                border-radius: 10px;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
            }
            .registry-toggle.open {
                transform: translateY(-50%) rotate(180deg);
                background: #cfe3f6;
            }
            .registry-toggle:hover {
                background: #bfd6ee;
            }
            .registry-submenu {
                margin: 8px 0 12px 12px;
                border-left: 2px solid #d7e6f6;
                padding-left: 10px;
                max-height: 0;
                overflow: hidden;
                opacity: 0;
                transition: max-height 0.25s ease, opacity 0.2s ease;
            }
            .registry-submenu .registry-submenu {
                margin-left: 8px;
                border-left-style: dashed;
            }
            .registry-submenu.open {
                max-height: 1600px;
                opacity: 1;
            }
            .registry-child-link {
                position: relative;
                display: block;
                padding: 9px 12px 9px 14px;
                border-radius: 10px;
                margin-bottom: 6px;
                text-decoration: none;
                font-size: 12px;
                line-height: 1.35;
                color: #1e3a5f;
                background: #f4f9ff;
                border: 1px solid #dbe9f7;
                transition: all 0.2s ease;
                overflow: hidden;
            }
            .registry-child-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 0;
                background: rgba(26, 77, 122, 0.12);
                transition: width 0.25s ease;
            }
            .registry-child-link::after {
                content: '';
                position: absolute;
                left: 10px;
                right: 10px;
                bottom: 5px;
                height: 2px;
                background: rgba(26, 77, 122, 0.3);
                transform: scaleX(0);
                transform-origin: left;
                transition: transform 0.25s ease;
                border-radius: 2px;
            }
            .registry-child-link:hover {
                background: #e8f2fb;
                border-color: #c7def2;
            }
            .registry-child-link:hover::before,
            .registry-child-link.active::before {
                width: 5px;
            }
            .registry-child-link:hover::after,
            .registry-child-link.active::after {
                transform: scaleX(1);
            }
            .registry-child-link.active {
                color: #fff;
                background: #0b2b4f;
                border-color: #092441;
                font-weight: 700;
                box-shadow: 0 10px 20px rgba(9, 36, 65, 0.32);
                padding-left: 30px;
            }
            .registry-child-link.active::after {
                transform: scaleX(1);
                background: rgba(255, 255, 255, 0.65);
            }
            .registry-child-link.active::before {
                width: 8px;
                background: rgba(255, 255, 255, 0.75);
            }
            .registry-child-link.active .active-icon {
                position: absolute;
                left: 10px;
                top: 50%;
                transform: translateY(-50%);
                color: #fff;
                font-size: 12px;
            }
            .registry-submenu .registry-child-link {
                color: #1a3b57;
            }
            .registry-submenu .registry-submenu .registry-child-link {
                color: #16324a;
            }
            @media (max-width: 900px) {
                .registry-parent-link {
                    font-size: 12px;
                }
                .registry-child-link {
                    font-size: 12px;
                }
            }
        </style>
        <div class="container">
            <div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px;">
                <aside style="background: #f8fafc; border-radius: 16px; padding: 0; border: 1px solid #e5e7eb; height: fit-content; overflow: hidden;">
                    <div class="registry-sidebar-title">
                        <?php echo htmlspecialchars($currentLang === 'tr' ? 'Ticaret Sicili' : 'Trade Registry'); ?>
                    </div>
                    <div style="padding: 14px 16px 16px 16px;">
                    <div class="registry-search-wrap">
                        <input
                            type="text"
                            id="registryMenuSearch"
                            class="registry-search-input"
                            placeholder="<?php echo htmlspecialchars($currentLang === 'tr' ? 'Menüde ara...' : 'Search menu...'); ?>"
                            autocomplete="off"
                        >
                        <button type="button" id="registryMenuSearchClear" class="registry-search-clear" hidden>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <nav class="registry-sidebar">
                        <?php renderRegistryMenu(0, $sectionsByParent, $currentLang, $activeSection, $activeAncestors); ?>
                    </nav>
                    </div>
                </aside>
                <article class="registry-content" style="background: white; padding: 30px; border-radius: 16px; box-shadow: var(--shadow-md); border: 1px solid #f1f5f9;">
                    <?php if ($activeSection): ?>
                        <h2 style="font-size: 24px; color: #111827; margin-top: 0;">
                            <?php echo htmlspecialchars($currentLang === 'tr' ? $activeSection['title_tr'] : $activeSection['title_en']); ?>
                        </h2>
                        <div style="color: #374151; line-height: 1.8; font-size: 15px;">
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
        (function() {
            var storageKey = 'registryOpenMenus';
            var openSet = new Set();
            try {
                var stored = JSON.parse(localStorage.getItem(storageKey) || '[]');
                if (Array.isArray(stored)) {
                    stored.forEach(function(id) { openSet.add(String(id)); });
                }
            } catch (e) {}

            function persistOpenSet() {
                try {
                    localStorage.setItem(storageKey, JSON.stringify(Array.from(openSet)));
                } catch (e) {}
            }

            function getMenuId(submenu) {
                return submenu.id.replace('submenu-', '');
            }

            function setOpenState(button, submenu, isOpen) {
                button.classList.toggle('open', isOpen);
                button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                submenu.classList.toggle('open', isOpen);
            }

            function closeMenuDeep(submenu) {
                var rootParent = submenu.closest('.registry-parent');
                if (!rootParent) {
                    return;
                }
                var menusToClose = rootParent.querySelectorAll('.registry-submenu.open');
                Array.prototype.forEach.call(menusToClose, function(menu) {
                    var toggle = menu.parentElement.querySelector('.registry-parent-head > .registry-toggle');
                    if (toggle) {
                        setOpenState(toggle, menu, false);
                    }
                    openSet.delete(getMenuId(menu));
                });
            }

            function closeOpenMenusExcept(keepSet) {
                document.querySelectorAll('.registry-submenu.open').forEach(function(menu) {
                    if (keepSet && keepSet.has(menu)) {
                        return;
                    }
                    var toggle = menu.parentElement.querySelector('.registry-parent-head > .registry-toggle');
                    if (toggle) {
                        setOpenState(toggle, menu, false);
                    }
                    openSet.delete(getMenuId(menu));
                });
            }

            function getKeepPath(submenu) {
                var keep = new Set([submenu]);
                var cursor = submenu.parentElement;
                while (cursor) {
                    var parentMenu = cursor.closest('.registry-submenu');
                    if (!parentMenu) {
                        break;
                    }
                    keep.add(parentMenu);
                    cursor = parentMenu.parentElement;
                }
                return keep;
            }

            document.querySelectorAll('.registry-toggle').forEach(function(button) {
                var targetId = button.getAttribute('data-target');
                var submenu = document.getElementById(targetId);
                if (!submenu) {
                    return;
                }
                var menuId = targetId.replace('submenu-', '');
                if (openSet.has(menuId) && !submenu.classList.contains('open')) {
                    setOpenState(button, submenu, true);
                }
                if (submenu.classList.contains('open')) {
                    openSet.add(menuId);
                }
                button.addEventListener('click', function() {
                    var isOpen = submenu.classList.contains('open');
                    if (!isOpen) {
                        closeOpenMenusExcept(getKeepPath(submenu));
                        setOpenState(button, submenu, true);
                        openSet.add(menuId);
                    } else {
                        closeMenuDeep(submenu);
                    }
                    persistOpenSet();
                });
            });

            // Enforce real accordion behavior on load: keep only active branch open.
            var firstOpen = document.querySelector('.registry-submenu.open');
            if (firstOpen) {
                closeOpenMenusExcept(getKeepPath(firstOpen));
            }
            persistOpenSet();

            function normalizeMenuText(text) {
                return (text || '')
                    .toLowerCase()
                    .replace(/ğ/g, 'g')
                    .replace(/ü/g, 'u')
                    .replace(/ş/g, 's')
                    .replace(/ı/g, 'i')
                    .replace(/ö/g, 'o')
                    .replace(/ç/g, 'c');
            }

            function filterBranch(node, term) {
                var link = node.querySelector('.registry-parent-head > .registry-parent-link');
                var submenu = node.querySelector(':scope > .registry-submenu');
                var toggle = node.querySelector('.registry-parent-head > .registry-toggle');

                var selfText = link ? normalizeMenuText(link.textContent) : '';
                var selfMatch = term === '' ? true : selfText.indexOf(term) !== -1;
                var childMatch = false;

                if (submenu) {
                    Array.prototype.forEach.call(submenu.children, function(child) {
                        if (!child.classList || !child.classList.contains('registry-parent')) {
                            return;
                        }
                        if (filterBranch(child, term)) {
                            childMatch = true;
                        }
                    });

                    if (term === '') {
                        var menuId = submenu.id.replace('submenu-', '');
                        setOpenState(toggle, submenu, openSet.has(menuId));
                    } else {
                        setOpenState(toggle, submenu, childMatch);
                    }
                }

                var visible = selfMatch || childMatch;
                node.style.display = visible ? '' : 'none';
                return visible;
            }

            function applyMenuFilter(rawTerm) {
                var term = normalizeMenuText(rawTerm).trim();
                var clearButton = document.getElementById('registryMenuSearchClear');
                if (clearButton) {
                    clearButton.hidden = term === '';
                }
                document.querySelectorAll('.registry-sidebar > .registry-parent').forEach(function(parent) {
                    filterBranch(parent, term);
                });
            }

            var searchInput = document.getElementById('registryMenuSearch');
            var clearButton = document.getElementById('registryMenuSearchClear');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    applyMenuFilter(searchInput.value);
                });
            }
            if (clearButton && searchInput) {
                clearButton.addEventListener('click', function() {
                    searchInput.value = '';
                    applyMenuFilter('');
                    searchInput.focus();
                });
            }
        })();

        function slugifyHeading(text) {
            return text
                .toLowerCase()
                .replace(/ğ/g, 'g')
                .replace(/ü/g, 'u')
                .replace(/ş/g, 's')
                .replace(/ı/g, 'i')
                .replace(/ö/g, 'o')
                .replace(/ç/g, 'c')
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-');
        }

        function applyHeadingAnchors() {
            var container = document.querySelector('.registry-content');
            if (!container) return;
            var headings = container.querySelectorAll('h2, h3, h4, h5');
            headings.forEach(function(h) {
                var id = h.getAttribute('id');
                if (!id) {
                    id = slugifyHeading(h.textContent || '');
                    if (id) {
                        h.setAttribute('id', id);
                    }
                }
            });
        }

        function focusHeadingFromQuery() {
            var params = new URLSearchParams(window.location.search);
            var focus = params.get('focus');
            if (!focus) return;
            var el = document.getElementById(focus);
            if (!el) return;
            el.classList.add('content-focus');
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(function() {
                el.classList.remove('content-focus');
            }, 4000);
        }

        applyHeadingAnchors();
        focusHeadingFromQuery();
    </script>