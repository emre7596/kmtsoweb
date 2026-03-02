<?php
$pageTitle = "KMTSO";
require_once 'config/database.php';
require_once 'config/translations.php';

$pdo = getDBConnection();
$currentLang = getLanguage();

$pdo->exec("
    CREATE TABLE IF NOT EXISTS professional_committee_sections (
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
$pdo->exec("
    CREATE TABLE IF NOT EXISTS professional_committee_section_files (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_id INT NOT NULL,
        file_name VARCHAR(255) NOT NULL,
        relative_path VARCHAR(300) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_section_file (section_id, file_name),
        INDEX idx_section_created (section_id, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
$pdo->exec("
    CREATE TABLE IF NOT EXISTS professional_committee_updates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_id INT NOT NULL,
        update_type ENUM('decision','announcement') DEFAULT 'announcement',
        title_tr VARCHAR(255) NOT NULL,
        title_en VARCHAR(255) DEFAULT '',
        content_tr MEDIUMTEXT,
        content_en MEDIUMTEXT,
        published_at DATETIME NULL,
        status ENUM('draft','published') DEFAULT 'published',
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_section_status_date (section_id, status, published_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

function extractCommitteeNumberFromSection($section) {
    if (!$section) {
        return null;
    }
    $source = (string)($section['title_tr'] ?? '');
    if (preg_match('/^\s*(\d{1,2})\s*\./u', $source, $m)) {
        return (int)$m[1];
    }
    if (preg_match('/grup-(\d{1,2})$/i', (string)($section['slug'] ?? ''), $m2)) {
        return (int)$m2[1];
    }
    return null;
}

function getCommitteeFileDisplayName($fileName) {
    $base = (string)pathinfo($fileName, PATHINFO_FILENAME);
    $ext = (string)pathinfo($fileName, PATHINFO_EXTENSION);
    $base = str_replace(['-', '_'], ' ', $base);
    $base = trim((string)preg_replace('/\s+/u', ' ', $base));
    if ($base === '') {
        $base = 'dosya';
    }
    return $ext !== '' ? ($base . '.' . strtolower($ext)) : $base;
}

function getCommitteeRoleType($roleText)
{
    $role = mb_strtolower((string)$roleText, 'UTF-8');
    $role = strtr($role, [
        'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u'
    ]);
    $compact = preg_replace('/[^a-z0-9]/', '', $role);
    $isVice = strpos($compact, 'yardim') !== false || strpos($compact, 'yard') !== false || strpos($compact, 'yrd') !== false;
    $isPresident = strpos($compact, 'baskan') !== false || strpos($compact, 'bsk') !== false;
    if ($isPresident && !$isVice) {
        return 'president';
    }
    if ($isVice) {
        return 'vice';
    }
    return 'member';
}

$count = (int)$pdo->query("SELECT COUNT(*) FROM professional_committee_sections")->fetchColumn();
if ($count === 0) {
    $parents = [
        ['slug' => 'meslek-komitesi', 'title_tr' => 'Meslek Komitesi', 'title_en' => 'Professional Committee', 'sort_order' => 1],
        ['slug' => 'meslek-komite-haberleri', 'title_tr' => 'Meslek Komite Haberleri', 'title_en' => 'Committee News', 'sort_order' => 2],
        ['slug' => 'meslek-gruplari', 'title_tr' => 'Meslek Grupları', 'title_en' => 'Professional Groups', 'sort_order' => 3]
    ];
    $stmt = $pdo->prepare("
        INSERT INTO professional_committee_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (NULL, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");
    foreach ($parents as $row) {
        $stmt->execute([
            ':slug' => $row['slug'],
            ':title_tr' => $row['title_tr'],
            ':title_en' => $row['title_en'],
            ':content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            ':content_en' => '<p>Content will be updated by the administration.</p>',
            ':sort_order' => $row['sort_order']
        ]);
    }

    $parentId = (int)$pdo->query("SELECT id FROM professional_committee_sections WHERE slug = 'meslek-gruplari' LIMIT 1")->fetchColumn();
    if ($parentId) {
        $groups = [
            '1. Grup Meslek Komitesi (İPLİK SANAYİ)',
            '2. Grup Meslek Komitesi (DOKUMA ve BOYA KASAR SANAYİ)',
            '3. Grup Meslek Komitesi (ÖRME ve KONFEKSİYON SANAYİ)',
            '4. Grup Meslek Komitesi (SÜT ÜRÜNLERİ, YAĞ, ÇIRÇIR, YEM SANAYİ)',
            '5. Grup Meslek Komitesi (GIDA SANAYİ)',
            '6. Grup Meslek Komitesi (METAL MUTFAK EŞYA SANAYİ)',
            '7. Grup Meslek Komitesi (DEMİR ÇELİK ve YAN ÜRÜNLERİ SANAYİ)',
            '8. Grup Meslek Komitesi (PLASTİK ve ORMAN ÜRÜNLERİ SANAYİ)',
            '9. Grup Meslek Komitesi (YAPI SANAYİ)',
            '10. Grup Meslek Komitesi (DEMİR ÇELİK EŞYA SANAYİ)',
            '11. Grup Meslek Komitesi (AKARYAKIT VE YAKACAK MADDELERİ TİCARETİ)',
            '12. Grup Meslek Komitesi (BİNA YAPIM ve TEKNİK HİZMETLER)',
            '13. Grup Meslek Komitesi (BAYINDIRLIK ve TEKNİK HİZMETLER)',
            '14. Grup Meslek Komitesi (İNŞAAT MALZEMELERİ TİCARETİ)',
            '15. Grup Meslek Komitesi (TEKSTİL ÜRÜNLERİ TİCARETİ)',
            '16. Grup Meslek Komitesi (TOPTAN VE PERAKENDE GIDA TİCARETİ)',
            '17. Grup Meslek Komitesi (TARIMSAL ÜRÜNLER TİCARETİ)',
            '18. Grup Meslek Komitesi (HAYVANSAL ÜRÜNLER TİCARETİ)',
            '19. Grup Meslek Komitesi (BİLGİSAYAR VE ELEKTRONİK ÜRÜNLER TİCARETİ)',
            '20. Grup Meslek Komitesi (DAYANIKLI TÜKETİM MALLARI TİCARETİ)',
            '21. Grup Meslek Komitesi (OTOMOTİV ve YAN ÜRÜNLERİ TİCARETİ)',
            '22. Grup Meslek Komitesi (TAŞIMACILIK)',
            '23. Grup Meslek Komitesi (ENERJİ)',
            '24. Grup Meslek Komitesi (FİNANS KURUMLARI, SİGORTACILAR, EMLAKCILAR)',
            '25. Grup Meslek Komitesi (SAĞLIK KURULUŞLARI)',
            '26. Grup Meslek Komitesi (EĞİTİM KURULUŞLAR)',
            '27. Grup Meslek Komitesi (HİZMET KURULUŞLARI)',
            '28. Grup Meslek Komitesi (YİYECEK İÇECEK HİZMETLERİ)',
            '29. Grup Meslek Komitesi (MÜHENDİSLİK MİMARLIK FAALİYETLERİ)'
        ];
        $stmtChild = $pdo->prepare("
            INSERT INTO professional_committee_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
            VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
        ");
        $i = 1;
        foreach ($groups as $groupTitle) {
            $stmtChild->execute([
                ':parent_id' => $parentId,
                ':slug' => 'grup-' . $i,
                ':title_tr' => $groupTitle,
                ':title_en' => $groupTitle,
                ':content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
                ':content_en' => '<p>Content will be updated by the administration.</p>',
                ':sort_order' => $i
            ]);
            $i++;
        }
    }
}

$stmt = $pdo->query("SELECT * FROM professional_committee_sections WHERE status = 'active' ORDER BY sort_order ASC, id ASC");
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

$activeCommitteeMembers = [];
$activeCommitteeUpdates = [];
$activeCommitteeFiles = [];
$defaultMemberSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="360" height="420" viewBox="0 0 360 420"><rect width="360" height="420" fill="#f2f4f7"/><g fill="#c5ccd6"><circle cx="180" cy="130" r="62"/><path d="M45 360c12-88 72-138 135-138s123 50 135 138z"/></g></svg>';
$defaultMemberImage = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($defaultMemberSvg);

if ($activeSection) {
    $committeeNo = extractCommitteeNumberFromSection($activeSection);
    if ($committeeNo !== null) {
        $stmtMembers = $pdo->prepare("
            SELECT
                id,
                name_" . $currentLang . " AS name,
                position_" . $currentLang . " AS position,
                company_" . $currentLang . " AS company,
                image_url,
                email,
                sort_order
            FROM professional_committee_members
            WHERE status = 'active'
              AND (committee_number = :n1 OR committee_number = :n2)
            ORDER BY sort_order ASC, name_" . $currentLang . " ASC
        ");
        $stmtMembers->execute([
            ':n1' => (string)$committeeNo,
            ':n2' => str_pad((string)$committeeNo, 2, '0', STR_PAD_LEFT)
        ]);
        $activeCommitteeMembers = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);
        usort($activeCommitteeMembers, function ($a, $b) {
            $roleRank = static function ($roleType) {
                if ($roleType === 'president') return 1;
                if ($roleType === 'vice') return 2;
                return 3;
            };
            $cmp = $roleRank(getCommitteeRoleType($a['position'] ?? '')) <=> $roleRank(getCommitteeRoleType($b['position'] ?? ''));
            if ($cmp !== 0) return $cmp;
            return ((int)($a['sort_order'] ?? 0)) <=> ((int)($b['sort_order'] ?? 0));
        });
    }

    $stmtUpdates = $pdo->prepare("
        SELECT *
        FROM professional_committee_updates
        WHERE section_id = :section_id AND status = 'published'
        ORDER BY sort_order ASC, COALESCE(published_at, created_at) DESC, id DESC
    ");
    $stmtUpdates->execute([':section_id' => (int)$activeSection['id']]);
    $activeCommitteeUpdates = $stmtUpdates->fetchAll(PDO::FETCH_ASSOC);

    $stmtFiles = $pdo->prepare("
        SELECT file_name, relative_path, created_at
        FROM professional_committee_section_files
        WHERE section_id = :section_id
        ORDER BY created_at DESC, id DESC
        LIMIT 20
    ");
    $stmtFiles->execute([':section_id' => (int)$activeSection['id']]);
    $activeCommitteeFiles = $stmtFiles->fetchAll(PDO::FETCH_ASSOC);
}

$pageHeroTitle = $currentLang === 'tr' ? 'Meslek Komiteleri' : 'Professional Committees';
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
            .committee-sidebar-title {
                background: #142a63;
                color: #fff;
                font-weight: 700;
                font-size: 16px;
                padding: 16px 18px;
            }
            .committee-sidebar .committee-parent {
                position: relative;
                margin-bottom: 8px;
            }
            .committee-parent-link {
                position: relative;
                display: block;
                padding: 8px 34px 8px 14px;
                border-radius: 10px;
                text-decoration: none;
                color: #0f2a3f;
                background: #f1f6fb;
                border: 1px solid #d7e6f6;
                font-weight: 600;
                font-size: 13px;
                transition: all 0.2s ease;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
            }
            .committee-parent-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 0;
                background: rgba(26, 77, 122, 0.14);
                transition: width 0.25s ease;
            }
            .committee-parent-link::after {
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
            .committee-parent-link:hover {
                background: #e6f0fa;
                border-color: #c7def2;
            }
            .committee-parent-link:hover::before,
            .committee-parent-link.active::before {
                width: 6px;
            }
            .committee-parent-link:hover::after,
            .committee-parent-link.active::after {
                transform: scaleX(1);
            }
            .committee-toggle {
                position: absolute;
                right: 6px;
                top: 5px;
                border: none;
                background: #dbe9f7;
                color: #1a4d7a;
                width: 26px;
                height: 26px;
                border-radius: 8px;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
            }
            .committee-toggle.open {
                transform: rotate(180deg);
                background: #cfe3f6;
            }
            .committee-submenu {
                margin: 6px 0 10px 10px;
                border-left: 2px solid #d7e6f6;
                padding-left: 10px;
                display: none;
            }
            .committee-submenu.open {
                display: block;
            }
            .committee-child-link {
                position: relative;
                display: block;
                padding: 7px 10px 7px 14px;
                border-radius: 8px;
                margin-bottom: 6px;
                text-decoration: none;
                font-size: 12px;
                color: #1e3a5f;
                background: #f4f9ff;
                border: 1px solid #dbe9f7;
                transition: all 0.2s ease;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
            }
            .committee-child-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 0;
                background: rgba(26, 77, 122, 0.12);
                transition: width 0.25s ease;
            }
            .committee-child-link::after {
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
            .committee-child-link:hover {
                background: #e8f2fb;
                border-color: #c7def2;
            }
            .committee-child-link:hover::before,
            .committee-child-link.active::before {
                width: 5px;
            }
            .committee-child-link:hover::after,
            .committee-child-link.active::after {
                transform: scaleX(1);
            }
            .committee-member-card {
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                background: #fff;
                padding: 12px;
                box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            }
            .committee-member-card.is-president {
                border-color: #1a4d7a;
                background: linear-gradient(180deg, #f3f8ff 0%, #ffffff 100%);
            }
            .committee-member-card.is-vice {
                border-color: #64b5f6;
            }
            .committee-member-photo {
                width: 100%;
                height: 150px;
                object-fit: cover;
                border-radius: 10px;
                background: #f3f4f6;
                margin-bottom: 10px;
            }
            .committee-member-name {
                font-size: 15px;
                font-weight: 700;
                color: #0f2a3f;
                margin-bottom: 4px;
            }
            .committee-member-role {
                font-size: 12px;
                color: #1f4f7a;
                font-weight: 600;
                margin-bottom: 6px;
            }
            .committee-hierarchy-group {
                margin-top: 14px;
            }
            .committee-members-row-president {
                display: flex;
                justify-content: center;
                gap: 14px;
                flex-wrap: wrap;
            }
            .committee-members-row-president .committee-member-card {
                width: 280px;
                max-width: 100%;
            }
            .committee-members-row-standard {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }
            @media (max-width: 768px) {
                .committee-members-row-standard {
                    grid-template-columns: 1fr;
                }
            }
            .committee-updates {
                margin-top: 26px;
            }
            .committee-update-card {
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 14px;
                margin-bottom: 12px;
                background: #fff;
            }
            .committee-update-meta {
                display: flex;
                gap: 8px;
                align-items: center;
                font-size: 12px;
                color: #6b7280;
                margin-bottom: 6px;
            }
            .committee-update-badge {
                padding: 2px 8px;
                border-radius: 999px;
                font-size: 11px;
                font-weight: 700;
                color: #fff;
                background: #1f4f7a;
            }
            .committee-update-badge.decision {
                background: #065f46;
            }
            .committee-files {
                margin-top: 22px;
                border-top: 1px dashed #e5e7eb;
                padding-top: 16px;
            }
            .committee-file-list {
                display: grid;
                gap: 8px;
            }
            .committee-file-link {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                text-decoration: none;
                color: #1f4f7a;
                font-weight: 600;
                background: #f8fbff;
                border: 1px solid #dbe9f7;
                border-radius: 10px;
                padding: 9px 10px;
            }
            .committee-file-link:hover {
                background: #eaf3fd;
            }
        </style>
        <div class="container">
            <div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px;">
                <aside style="background: #f8fafc; border-radius: 16px; padding: 0; border: 1px solid #e5e7eb; height: fit-content; overflow: hidden;">
                    <div class="committee-sidebar-title">
                        <?php echo htmlspecialchars($pageHeroTitle); ?>
                    </div>
                    <div style="padding: 14px 16px 16px 16px;">
                        <nav class="committee-sidebar">
                            <?php foreach ($sectionsByParent[0] ?? [] as $section): ?>
                                <?php $isActive = $activeSection && $activeSection['id'] == $section['id']; ?>
                                <?php $children = $sectionsByParent[$section['id']] ?? []; ?>
                                <div class="committee-parent">
                                    <a href="meslek-komiteleri.php?section=<?php echo urlencode($section['slug']); ?>"
                                       class="committee-parent-link <?php echo $isActive ? 'active' : ''; ?>">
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
                                        <button type="button" class="committee-toggle <?php echo $hasActiveChild ? 'open' : ''; ?>" data-target="submenu-<?php echo $section['id']; ?>">
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div id="submenu-<?php echo $section['id']; ?>" class="committee-submenu <?php echo $hasActiveChild ? 'open' : ''; ?>">
                                            <?php foreach ($children as $child): ?>
                                                <?php $childActive = $activeSection && $activeSection['id'] == $child['id']; ?>
                                                <a href="meslek-komiteleri.php?section=<?php echo urlencode($child['slug']); ?>"
                                                   class="committee-child-link <?php echo $childActive ? 'active' : ''; ?>">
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
                <article style="background: white; padding: 30px; border-radius: 16px; box-shadow: var(--shadow-md); border: 1px solid #f1f5f9;">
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

                        <?php if (!empty($activeCommitteeMembers)): ?>
                            <section class="committee-members">
                                <h3 style="margin-top:24px; margin-bottom:8px; color:#111827;">
                                    <?php echo $currentLang === 'tr' ? 'Baskan ve Uyeler' : 'Chair and Members'; ?>
                                </h3>
                                <?php
                                $president = null;
                                $members = [];
                                foreach ($activeCommitteeMembers as $member) {
                                    $roleType = getCommitteeRoleType($member['position'] ?? '');
                                    $isPresident = $roleType === 'president';
                                    if ($isPresident && $president === null) {
                                        $president = $member;
                                    } else {
                                        $members[] = $member;
                                    }
                                }
                                $renderMemberCard = function ($member, $roleClass = '') use ($defaultMemberImage) {
                                    ?>
                                    <div class="committee-member-card <?php echo $roleClass; ?>">
                                        <img src="<?php echo htmlspecialchars($member['image_url'] ?: $defaultMemberImage); ?>"
                                             alt="<?php echo htmlspecialchars($member['name'] ?? ''); ?>"
                                             class="committee-member-photo"
                                             onerror="this.onerror=null; this.src='<?php echo $defaultMemberImage; ?>';">
                                        <div class="committee-member-name"><?php echo htmlspecialchars($member['name'] ?? ''); ?></div>
                                        <div class="committee-member-role"><?php echo htmlspecialchars($member['position'] ?? ''); ?></div>
                                        <?php if (!empty($member['company'])): ?>
                                            <div style="font-size:12px; color:#6b7280;"><?php echo htmlspecialchars($member['company']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <?php
                                };
                                ?>

                                <?php if (!empty($president)): ?>
                                    <div class="committee-hierarchy-group">
                                        <div class="committee-members-row-president">
                                            <?php $renderMemberCard($president, 'is-president'); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($members)): ?>
                                    <div class="committee-hierarchy-group">
                                        <div class="committee-members-row-standard">
                                            <?php foreach ($members as $member): ?>
                                                <?php
                                                $roleClass = getCommitteeRoleType($member['position'] ?? '') === 'vice' ? 'is-vice' : '';
                                                $renderMemberCard($member, $roleClass);
                                                ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </section>
                        <?php endif; ?>

                        <section class="committee-updates">
                            <h3 style="margin-bottom:10px; color:#111827;">
                                <?php echo $currentLang === 'tr' ? 'Meslek Komite Kararlari ve Aciklamalari' : 'Committee Decisions and Announcements'; ?>
                            </h3>
                            <?php if (empty($activeCommitteeUpdates)): ?>
                                <p style="color:#6b7280;">
                                    <?php echo $currentLang === 'tr' ? 'Bu komite icin henuz kayit eklenmedi.' : 'No updates have been added for this committee yet.'; ?>
                                </p>
                            <?php else: ?>
                                <?php foreach ($activeCommitteeUpdates as $update): ?>
                                    <article class="committee-update-card">
                                        <div class="committee-update-meta">
                                            <span class="committee-update-badge <?php echo $update['update_type'] === 'decision' ? 'decision' : ''; ?>">
                                                <?php echo $update['update_type'] === 'decision'
                                                    ? ($currentLang === 'tr' ? 'Karar' : 'Decision')
                                                    : ($currentLang === 'tr' ? 'Aciklama' : 'Announcement'); ?>
                                            </span>
                                            <span><?php echo !empty($update['published_at']) ? date('d.m.Y', strtotime($update['published_at'])) : date('d.m.Y', strtotime($update['created_at'])); ?></span>
                                        </div>
                                        <h4 style="margin:0 0 6px; color:#1f2937;">
                                            <?php echo htmlspecialchars($currentLang === 'tr' ? ($update['title_tr'] ?: $update['title_en']) : ($update['title_en'] ?: $update['title_tr'])); ?>
                                        </h4>
                                        <?php
                                        $updateContent = $currentLang === 'tr'
                                            ? ($update['content_tr'] ?: $update['content_en'])
                                            : ($update['content_en'] ?: $update['content_tr']);
                                        ?>
                                        <?php if (!empty(trim(strip_tags((string)$updateContent)))): ?>
                                            <div style="color:#4b5563; font-size:14px; line-height:1.7;">
                                                <?php echo $updateContent; ?>
                                            </div>
                                        <?php endif; ?>
                                    </article>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </section>

                        <section class="committee-files">
                            <h3 style="margin-top:0; margin-bottom:10px; color:#111827;">
                                <?php echo $currentLang === 'tr' ? 'Komite Dosyalari' : 'Committee Files'; ?>
                            </h3>
                            <?php if (empty($activeCommitteeFiles)): ?>
                                <p style="color:#6b7280;">
                                    <?php echo $currentLang === 'tr' ? 'Bu komiteye ait dosya bulunmuyor.' : 'No files for this committee.'; ?>
                                </p>
                            <?php else: ?>
                                <div class="committee-file-list">
                                    <?php foreach ($activeCommitteeFiles as $file): ?>
                                        <a class="committee-file-link" href="<?php echo htmlspecialchars($file['relative_path']); ?>" target="_blank" rel="noopener">
                                            <i class="fas fa-file-alt"></i>
                                            <?php echo htmlspecialchars(getCommitteeFileDisplayName($file['file_name'])); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>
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
        document.querySelectorAll('.committee-toggle').forEach(function(button) {
            button.addEventListener('click', function() {
                var targetId = button.getAttribute('data-target');
                var submenu = document.getElementById(targetId);
                if (!submenu) {
                    return;
                }
                var isOpen = submenu.classList.contains('open');
                submenu.classList.toggle('open', !isOpen);
                button.classList.toggle('open', !isOpen);
            });
        });
    </script>


