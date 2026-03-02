<?php
$pageTitle = "Meslek Komite Üyeleri";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Get professional committee members - komiteye göre grupla
$stmt = $pdo->prepare("
    SELECT id, name_$currentLang as name, position_$currentLang as position, 
           committee_number, committee_$currentLang as committee, company_$currentLang as company,
           image_url, bio_$currentLang as bio, email, phone, phone2, sort_order
    FROM professional_committee_members 
    WHERE status = 'active'
    ORDER BY committee_number ASC, 
        CASE 
            WHEN position_$currentLang LIKE '%Başkan%' AND position_$currentLang NOT LIKE '%Yardımcı%' THEN 1
            WHEN position_$currentLang LIKE '%Başkan Yardımcı%' OR position_$currentLang LIKE '%Bşk.Yrd%' THEN 2
            ELSE 3
        END,
        sort_order ASC, 
        name ASC
");
$stmt->execute();
$committeeMembers = $stmt->fetchAll();

// Komitelere göre grupla
$membersByCommittee = [];
foreach ($committeeMembers as $member) {
    $committeeKey = $member['committee_number'] . ' - ' . ($member['committee'] ?: ($currentLang === 'tr' ? 'Komite Bilgisi Yok' : 'No Committee'));
    if (!isset($membersByCommittee[$committeeKey])) {
        $membersByCommittee[$committeeKey] = [
            'number' => $member['committee_number'],
            'name' => $member['committee'],
            'members' => []
        ];
    }
    $membersByCommittee[$committeeKey]['members'][] = $member;
}

// Komite numarasına göre sırala
uksort($membersByCommittee, function($a, $b) {
    $numA = intval(explode(' - ', $a)[0]);
    $numB = intval(explode(' - ', $b)[0]);
    return $numA <=> $numB;
});

// Default image (silhouette watermark)
$defaultMemberSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="360" height="420" viewBox="0 0 360 420"><rect width="360" height="420" fill="#f2f4f7"/><g fill="#c5ccd6"><circle cx="180" cy="130" r="62"/><path d="M45 360c12-88 72-138 135-138s123 50 135 138z"/></g></svg>';
$defaultImage = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($defaultMemberSvg);

function getCommitteeRoleType($roleText) {
    $role = mb_strtolower((string)$roleText, 'UTF-8');
    $role = strtr($role, ['ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u']);
    $compact = preg_replace('/[^a-z0-9]/', '', $role);
    $isVice = strpos($compact, 'yardim') !== false || strpos($compact, 'yard') !== false || strpos($compact, 'yrd') !== false;
    $isPresident = strpos($compact, 'baskan') !== false || strpos($compact, 'bsk') !== false;
    if ($isPresident && !$isVice) return 'president';
    if ($isVice) return 'vice';
    return 'member';
}
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php echo htmlspecialchars($currentLang === 'tr' ? 'Meslek Komite Üyeleri' : 'Professional Committee Members'); ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md); overflow-x: auto;">
                <?php if (empty($committeeMembers)): ?>
                    <div style="text-align: center; padding: 60px 20px; color: #999;">
                        <i class="fas fa-users" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                        <p style="font-size: 18px;">
                            <?php echo $currentLang === 'tr' ? 'Meslek komite üyeleri henüz eklenmemiş.' : 'Professional committee members have not been added yet.'; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <style>
                        .committee-section {
                            margin-bottom: 28px;
                        }
                        
                        .committee-title {
                            font-size: 18px;
                            font-weight: 700;
                            color: var(--primary-color);
                            margin-bottom: 12px;
                            padding-bottom: 8px;
                            border-bottom: 2px solid var(--primary-color);
                            display: flex;
                            align-items: center;
                            gap: 10px;
                        }
                        
                        .committee-title i {
                            color: var(--primary-color);
                        }
                        
                        .members-grid {
                            display: grid;
                            grid-template-columns: repeat(4, 220px);
                            justify-content: center;
                            gap: 10px;
                            margin-bottom: 12px;
                        }
                        .president-grid {
                            display: flex;
                            justify-content: center;
                            margin-bottom: 10px;
                        }
                        .president-grid .member-card {
                            width: 220px;
                            max-width: 100%;
                        }
                        
                        .member-card {
                            background: #fff;
                            border: 2px solid #e0e0e0;
                            border-radius: 12px;
                            padding: 8px;
                            text-align: center;
                            min-height: 180px;
                            display: flex;
                            flex-direction: column;
                            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                            transition: all 0.3s ease;
                            position: relative;
                        }
                        
                        .member-card:hover {
                            transform: translateY(-5px);
                            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                            border-color: var(--primary-color);
                        }
                        
                        .member-card.president {
                            border-color: var(--primary-color);
                            background: linear-gradient(135deg, #fff 0%, #f0f7ff 100%);
                        }
                        
                        .member-card.vice-president {
                            border-color: #64b5f6;
                            background: linear-gradient(135deg, #fff 0%, #e3f2fd 100%);
                        }
                        
                        .member-image-btn {
                            display: block;
                            border: none;
                            background: transparent;
                            padding: 0;
                            margin: 0 0 8px 0;
                            width: 100%;
                            cursor: zoom-in;
                        }
                        .member-image {
                            width: 100%;
                            height: 72px;
                            object-fit: contain;
                            object-position: center;
                            border-radius: 8px;
                            background: #eef1f5;
                            flex-shrink: 0;
                        }
                        
                        .member-name {
                            font-size: 11px;
                            font-weight: 700;
                            color: var(--primary-color);
                            margin-bottom: 4px;
                            line-height: 1.3;
                            min-height: 24px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        
                        .member-position {
                            font-size: 9px;
                            color: #666;
                            font-weight: 600;
                            margin-bottom: 3px;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                        }
                        
                        .member-company {
                            font-size: 8px;
                            color: #888;
                            margin-bottom: 4px;
                            line-height: 1.4;
                            min-height: 24px;
                            max-height: 24px;
                            display: -webkit-box;
                            -webkit-line-clamp: 2;
                            -webkit-box-orient: vertical;
                            overflow: hidden;
                            flex: 1;
                        }
                        
                        .member-contact {
                            display: flex;
                            flex-direction: column;
                            gap: 3px;
                            margin-top: auto;
                            padding-top: 6px;
                            border-top: 1px solid #e0e0e0;
                            flex-shrink: 0;
                        }
                        
                        .member-contact-item {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 5px;
                            color: #666;
                            font-size: 8px;
                        }
                        
                        .member-contact-item i {
                            color: var(--primary-color);
                            width: 14px;
                        }
                        
                        .member-contact-item a {
                            color: #666;
                            text-decoration: none;
                            transition: color 0.3s;
                            word-break: break-all;
                        }
                        
                        .member-contact-item a:hover {
                            color: var(--primary-color);
                        }
                        
                        /* Responsive */
                        @media (max-width: 1200px) {
                            .members-grid {
                                grid-template-columns: repeat(3, minmax(200px, 1fr));
                                gap: 12px;
                            }
                        }
                        
                        @media (max-width: 768px) {
                            .members-grid { grid-template-columns: repeat(2, minmax(150px, 1fr)); gap: 10px; }
                            .president-grid .member-card { width: 200px; }
                            .member-card {
                                min-height: 170px;
                            }
                            .member-image {
                                height: 68px;
                            }
                        }
                        
                        @media (max-width: 480px) {
                            .members-grid { grid-template-columns: 1fr; gap: 10px; }
                            .president-grid .member-card { width: 100%; }
                            .member-card {
                                min-height: 160px;
                                padding: 8px;
                            }
                            .member-image {
                                height: 62px;
                            }
                            .member-name {
                                font-size: 11px;
                                min-height: 22px;
                            }
                            .member-position {
                                font-size: 9px;
                            }
                            .member-company {
                                font-size: 8px;
                                min-height: 22px;
                                max-height: 22px;
                            }
                        }
                        .member-lightbox {
                            position: fixed;
                            inset: 0;
                            background: rgba(0, 0, 0, 0.72);
                            display: none;
                            align-items: center;
                            justify-content: center;
                            z-index: 9999;
                            padding: 20px;
                        }
                        .member-lightbox.open {
                            display: flex;
                        }
                        .member-lightbox-content {
                            position: relative;
                            background: #fff;
                            border-radius: 12px;
                            padding: 10px;
                            max-width: min(90vw, 620px);
                            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
                        }
                        .member-lightbox-image {
                            display: block;
                            width: 100%;
                            max-height: 80vh;
                            object-fit: contain;
                            border-radius: 8px;
                            background: #f3f4f6;
                        }
                        .member-lightbox-close {
                            position: absolute;
                            top: -10px;
                            right: -10px;
                            width: 32px;
                            height: 32px;
                            border: none;
                            border-radius: 50%;
                            background: #1f4f7a;
                            color: #fff;
                            font-size: 18px;
                            line-height: 1;
                            cursor: pointer;
                        }
                    </style>
                    
                    <?php foreach ($membersByCommittee as $committeeKey => $committeeData): ?>
                        <div class="committee-section">
                            <h2 class="committee-title">
                                <i class="fas fa-users-cog"></i>
                                <?php echo htmlspecialchars($committeeData['number'] . '. ' . ($committeeData['name'] ?: ($currentLang === 'tr' ? 'KOMİTE' : 'COMMITTEE'))); ?>
                            </h2>
                            <?php
                            $president = null;
                            $others = [];
                            foreach ($committeeData['members'] as $member) {
                                $roleType = getCommitteeRoleType($member['position'] ?? '');
                                if ($roleType === 'president' && $president === null) {
                                    $president = $member;
                                } else {
                                    $others[] = $member;
                                }
                            }
                            $renderCard = function ($member, $cardClass = '') use ($defaultImage, $currentLang) {
                                ?>
                                <div class="member-card <?php echo $cardClass; ?>">
                                    <button
                                        type="button"
                                        class="member-image-btn"
                                        data-full-src="<?php echo htmlspecialchars($member['image_url'] ?: $defaultImage); ?>"
                                        data-member-name="<?php echo htmlspecialchars($member['name']); ?>"
                                        aria-label="<?php echo htmlspecialchars($member['name']); ?> - fotoğrafı büyüt"
                                    >
                                        <img src="<?php echo htmlspecialchars($member['image_url'] ?: $defaultImage); ?>"
                                             alt="<?php echo htmlspecialchars($member['name']); ?>"
                                             class="member-image"
                                             onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                    </button>
                                    <div class="member-name"><?php echo htmlspecialchars($member['name']); ?></div>
                                    <div class="member-position"><?php echo htmlspecialchars($member['position'] ?: ($currentLang === 'tr' ? 'Meslek Komite Üyesi' : 'Professional Committee Member')); ?></div>
                                    <?php if (!empty($member['company'])): ?>
                                        <div class="member-company"><?php echo htmlspecialchars($member['company']); ?></div>
                                    <?php endif; ?>
                                    <div class="member-contact">
                                        <?php if (!empty($member['email'])): ?>
                                            <div class="member-contact-item">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>"><?php echo htmlspecialchars($member['email']); ?></a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php
                            };
                            ?>
                            <?php if (!empty($president)): ?>
                                <div class="president-grid">
                                    <?php $renderCard($president, 'president'); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($others)): ?>
                                <div class="members-grid">
                                    <?php foreach ($others as $member): ?>
                                        <?php $renderCard($member, getCommitteeRoleType($member['position'] ?? '') === 'vice' ? 'vice-president' : ''); ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <div class="member-lightbox" id="memberLightbox" aria-hidden="true">
        <div class="member-lightbox-content">
            <button type="button" class="member-lightbox-close" id="memberLightboxClose" aria-label="Kapat">&times;</button>
            <img src="" alt="" class="member-lightbox-image" id="memberLightboxImage">
        </div>
    </div>

    <script>
        (function () {
            const lightbox = document.getElementById('memberLightbox');
            const lightboxImage = document.getElementById('memberLightboxImage');
            const closeBtn = document.getElementById('memberLightboxClose');
            if (!lightbox || !lightboxImage || !closeBtn) return;

            function closeLightbox() {
                lightbox.classList.remove('open');
                lightbox.setAttribute('aria-hidden', 'true');
                lightboxImage.src = '';
                lightboxImage.alt = '';
            }

            document.querySelectorAll('.member-image-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const src = btn.getAttribute('data-full-src') || '';
                    const name = btn.getAttribute('data-member-name') || '';
                    if (!src) return;
                    lightboxImage.src = src;
                    lightboxImage.alt = name;
                    lightbox.classList.add('open');
                    lightbox.setAttribute('aria-hidden', 'false');
                });
            });

            closeBtn.addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && lightbox.classList.contains('open')) {
                    closeLightbox();
                }
            });
        })();
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
