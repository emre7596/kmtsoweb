<?php
$pageTitle = "Meclis Divan Kurulu Üyeleri";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Get assembly board members - hiyerarşik sıralama: Başkan > Başkan Yardımcısı > Katip Üye
$stmt = $pdo->prepare("
    SELECT id, name_$currentLang as name, position_$currentLang as position, 
           committee_$currentLang as committee, company_$currentLang as company,
           image_url, bio_$currentLang as bio, email, phone, phone2, sort_order
    FROM assembly_board_members 
    WHERE status = 'active'
    ORDER BY 
        CASE 
            WHEN position_$currentLang LIKE '%Başkan%' AND position_$currentLang NOT LIKE '%Yardımcı%' THEN 1
            WHEN position_$currentLang LIKE '%Başkan Yardımcı%' OR position_$currentLang LIKE '%Başkan Yrd%' THEN 2
            WHEN position_$currentLang LIKE '%Katip%' THEN 3
            ELSE 4
        END,
        sort_order ASC, 
        id ASC
");
$stmt->execute();
$assemblyMembers = $stmt->fetchAll();

// Gruplara ayır
$president = null;
$vicePresidents = [];
$secretary = null;
$members = [];

foreach ($assemblyMembers as $member) {
    $position = strtolower($member['position'] ?? '');
    if (strpos($position, 'başkan') !== false && strpos($position, 'yardımcı') === false && strpos($position, 'yrd') === false) {
        $president = $member;
    } elseif (strpos($position, 'başkan yardımcı') !== false || strpos($position, 'başkan yrd') !== false) {
        $vicePresidents[] = $member;
    } elseif (strpos($position, 'katip') !== false) {
        $secretary = $member;
    } else {
        $members[] = $member;
    }
}

// Default image
$defaultImage = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22180%22 height=%22220%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22180%22 height=%22220%22/%3E%3Ctext fill=%22%23666%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' . urlencode($currentLang === 'tr' ? 'Üye Fotoğrafı' : 'Member Photo') . '%3C/text%3E%3C/svg%3E';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php echo htmlspecialchars($currentLang === 'tr' ? 'Meclis Divan Kurulu Üyeleri' : 'Assembly Board Members'); ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md); overflow-x: auto;">
                <?php if (empty($assemblyMembers)): ?>
                    <div style="text-align: center; padding: 60px 20px; color: #999;">
                        <i class="fas fa-users" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                        <p style="font-size: 18px;">
                            <?php echo $currentLang === 'tr' ? 'Meclis Divan Kurulu üyeleri henüz eklenmemiş.' : 'Assembly board members have not been added yet.'; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <style>
                        .org-chart {
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            padding: 40px 20px;
                            min-width: 100%;
                        }
                        
                        /* Level 1 - Başkan */
                        .org-level-1 {
                            display: flex;
                            justify-content: center;
                            margin-bottom: 60px;
                            position: relative;
                        }
                        
                        /* Level 2 - Başkan Yardımcıları ve Katip */
                        .org-level-2 {
                            display: flex;
                            justify-content: center;
                            align-items: flex-start;
                            gap: 30px;
                            margin-bottom: 60px;
                            position: relative;
                            flex-wrap: wrap;
                        }
                        
                        /* Level 3 - Üyeler */
                        .org-level-3 {
                            display: flex;
                            justify-content: center;
                            align-items: flex-start;
                            gap: 25px;
                            flex-wrap: wrap;
                            position: relative;
                        }
                        
                        /* Bağlantı çizgileri */
                        .org-level-1::after {
                            content: '';
                            position: absolute;
                            bottom: -60px;
                            left: 50%;
                            transform: translateX(-50%);
                            width: 2px;
                            height: 50px;
                            background: linear-gradient(to bottom, var(--primary-color), rgba(26, 77, 122, 0.3));
                        }
                        
                        .org-level-2::before {
                            content: '';
                            position: absolute;
                            top: -60px;
                            left: 50%;
                            transform: translateX(-50%);
                            width: 2px;
                            height: 50px;
                            background: linear-gradient(to bottom, rgba(26, 77, 122, 0.3), transparent);
                        }
                        
                        .org-level-2::after {
                            content: '';
                            position: absolute;
                            bottom: -60px;
                            left: 0;
                            right: 0;
                            height: 2px;
                            background: linear-gradient(to right, transparent, var(--primary-color) 20%, var(--primary-color) 80%, transparent);
                            opacity: 0.3;
                        }
                        
                        .org-level-3::before {
                            content: '';
                            position: absolute;
                            top: -60px;
                            left: 0;
                            right: 0;
                            height: 2px;
                            background: linear-gradient(to right, transparent, var(--primary-color) 20%, var(--primary-color) 80%, transparent);
                            opacity: 0.3;
                        }
                        
                        /* Üye kartı */
                        .org-member-card {
                            background: #fff;
                            border: 2px solid #e0e0e0;
                            border-radius: 12px;
                            padding: 20px;
                            text-align: center;
                            width: 280px;
                            min-height: 480px;
                            display: flex;
                            flex-direction: column;
                            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                            transition: all 0.3s ease;
                            position: relative;
                        }
                        
                        .org-member-card:hover {
                            transform: translateY(-5px);
                            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                            border-color: var(--primary-color);
                        }
                        
                        /* Başkan kartı - aynı boyut ama özel stil */
                        .org-member-card.president {
                            width: 280px;
                            border-width: 3px;
                            border-color: var(--primary-color);
                            background: linear-gradient(135deg, #fff 0%, #f0f7ff 100%);
                        }
                        
                        /* Başkan Yardımcısı kartı */
                        .org-member-card.vice-president {
                            border-color: #64b5f6;
                            background: linear-gradient(135deg, #fff 0%, #e3f2fd 100%);
                        }
                        
                        /* Katip kartı */
                        .org-member-card.secretary {
                            border-color: #ff9800;
                            background: linear-gradient(135deg, #fff 0%, #fff3e0 100%);
                        }
                        
                        .org-member-image {
                            width: 100%;
                            height: 220px;
                            object-fit: cover;
                            border-radius: 8px;
                            margin-bottom: 15px;
                            background: #f5f5f5;
                            flex-shrink: 0;
                        }
                        
                        .org-member-name {
                            font-size: 17px;
                            font-weight: 700;
                            color: var(--primary-color);
                            margin-bottom: 8px;
                            line-height: 1.3;
                            min-height: 44px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        
                        .org-member-position {
                            font-size: 12px;
                            color: #666;
                            font-weight: 600;
                            margin-bottom: 6px;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                        }
                        
                        .org-member-committee {
                            font-size: 11px;
                            color: #555;
                            font-weight: 500;
                            margin-bottom: 8px;
                            font-style: italic;
                        }
                        
                        .org-member-company {
                            font-size: 12px;
                            color: #888;
                            margin-bottom: 10px;
                            line-height: 1.4;
                            min-height: 48px;
                            max-height: 48px;
                            display: -webkit-box;
                            -webkit-line-clamp: 3;
                            -webkit-box-orient: vertical;
                            overflow: hidden;
                            flex: 1;
                        }
                        
                        .org-member-contact {
                            display: flex;
                            flex-direction: column;
                            gap: 6px;
                            margin-top: auto;
                            padding-top: 10px;
                            border-top: 1px solid #e0e0e0;
                            flex-shrink: 0;
                        }
                        
                        .org-member-contact-item {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 6px;
                            color: #666;
                            font-size: 11px;
                        }
                        
                        .org-member-contact-item i {
                            color: var(--primary-color);
                            width: 14px;
                        }
                        
                        .org-member-contact-item a {
                            color: #666;
                            text-decoration: none;
                            transition: color 0.3s;
                            word-break: break-all;
                        }
                        
                        .org-member-contact-item a:hover {
                            color: var(--primary-color);
                        }
                        
                        /* Responsive */
                        @media (max-width: 1200px) {
                            .org-level-2, .org-level-3 {
                                gap: 20px;
                            }
                            .org-member-card {
                                width: 250px;
                            }
                            .org-member-card.president {
                                width: 250px;
                            }
                        }
                        
                        @media (max-width: 768px) {
                            .org-chart {
                                padding: 20px 10px;
                            }
                            .org-level-1, .org-level-2, .org-level-3 {
                                margin-bottom: 40px;
                            }
                            .org-level-2, .org-level-3 {
                                gap: 15px;
                            }
                            .org-member-card {
                                width: 220px;
                                min-height: 450px;
                            }
                            .org-member-card.president {
                                width: 220px;
                                min-height: 450px;
                            }
                            .org-member-image {
                                height: 200px;
                            }
                        }
                        
                        @media (max-width: 480px) {
                            .org-member-card {
                                width: 100%;
                                max-width: 280px;
                                min-height: 420px;
                            }
                            .org-member-card.president {
                                width: 100%;
                                max-width: 280px;
                                min-height: 420px;
                            }
                            .org-member-image {
                                height: 180px;
                            }
                            .org-member-name {
                                font-size: 16px;
                            }
                            .org-member-position {
                                font-size: 11px;
                            }
                            .org-member-company {
                                font-size: 11px;
                            }
                        }
                    </style>
                    
                    <div class="org-chart">
                        <!-- Level 1: Başkan -->
                        <?php if ($president): ?>
                            <div class="org-level-1">
                                <div class="org-member-card president">
                                    <img src="<?php echo htmlspecialchars($president['image_url'] ?: $defaultImage); ?>" 
                                         alt="<?php echo htmlspecialchars($president['name']); ?>" 
                                         class="org-member-image"
                                         onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                    <div class="org-member-name"><?php echo htmlspecialchars($president['name']); ?></div>
                                    <div class="org-member-position"><?php echo htmlspecialchars($president['position']); ?></div>
                                    <?php if (!empty($president['committee'])): ?>
                                        <div class="org-member-committee"><?php echo htmlspecialchars($president['committee']); ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($president['company'])): ?>
                                        <div class="org-member-company"><?php echo htmlspecialchars($president['company']); ?></div>
                                    <?php endif; ?>
                                    <div class="org-member-contact">
                                        <?php if (!empty($president['email'])): ?>
                                            <div class="org-member-contact-item">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:<?php echo htmlspecialchars($president['email']); ?>"><?php echo htmlspecialchars($president['email']); ?></a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Level 2: Başkan Yardımcıları ve Katip -->
                        <?php if (!empty($vicePresidents) || $secretary): ?>
                            <div class="org-level-2">
                                <?php foreach ($vicePresidents as $vp): ?>
                                    <div class="org-member-card vice-president">
                                        <img src="<?php echo htmlspecialchars($vp['image_url'] ?: $defaultImage); ?>" 
                                             alt="<?php echo htmlspecialchars($vp['name']); ?>" 
                                             class="org-member-image"
                                             onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                        <div class="org-member-name"><?php echo htmlspecialchars($vp['name']); ?></div>
                                        <div class="org-member-position"><?php echo htmlspecialchars($vp['position']); ?></div>
                                        <?php if (!empty($vp['committee'])): ?>
                                            <div class="org-member-committee"><?php echo htmlspecialchars($vp['committee']); ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($vp['company'])): ?>
                                            <div class="org-member-company"><?php echo htmlspecialchars($vp['company']); ?></div>
                                        <?php endif; ?>
                                        <div class="org-member-contact">
                                            <?php if (!empty($vp['email'])): ?>
                                                <div class="org-member-contact-item">
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:<?php echo htmlspecialchars($vp['email']); ?>"><?php echo htmlspecialchars($vp['email']); ?></a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <?php if ($secretary): ?>
                                    <div class="org-member-card secretary">
                                        <img src="<?php echo htmlspecialchars($secretary['image_url'] ?: $defaultImage); ?>" 
                                             alt="<?php echo htmlspecialchars($secretary['name']); ?>" 
                                             class="org-member-image"
                                             onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                        <div class="org-member-name"><?php echo htmlspecialchars($secretary['name']); ?></div>
                                        <div class="org-member-position"><?php echo htmlspecialchars($secretary['position']); ?></div>
                                        <?php if (!empty($secretary['committee'])): ?>
                                            <div class="org-member-committee"><?php echo htmlspecialchars($secretary['committee']); ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($secretary['company'])): ?>
                                            <div class="org-member-company"><?php echo htmlspecialchars($secretary['company']); ?></div>
                                        <?php endif; ?>
                                        <div class="org-member-contact">
                                            <?php if (!empty($secretary['email'])): ?>
                                                <div class="org-member-contact-item">
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:<?php echo htmlspecialchars($secretary['email']); ?>"><?php echo htmlspecialchars($secretary['email']); ?></a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Level 3: Üyeler -->
                        <?php if (!empty($members)): ?>
                            <div class="org-level-3">
                                <?php foreach ($members as $member): ?>
                                    <div class="org-member-card">
                                        <img src="<?php echo htmlspecialchars($member['image_url'] ?: $defaultImage); ?>" 
                                             alt="<?php echo htmlspecialchars($member['name']); ?>" 
                                             class="org-member-image"
                                             onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                        <div class="org-member-name"><?php echo htmlspecialchars($member['name']); ?></div>
                                        <div class="org-member-position"><?php echo htmlspecialchars($member['position'] ?: ($currentLang === 'tr' ? 'Meclis Divan Kurulu Üyesi' : 'Assembly Board Member')); ?></div>
                                        <?php if (!empty($member['committee'])): ?>
                                            <div class="org-member-committee"><?php echo htmlspecialchars($member['committee']); ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($member['company'])): ?>
                                            <div class="org-member-company"><?php echo htmlspecialchars($member['company']); ?></div>
                                        <?php endif; ?>
                                        <div class="org-member-contact">
                                            <?php if (!empty($member['email'])): ?>
                                                <div class="org-member-contact-item">
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>"><?php echo htmlspecialchars($member['email']); ?></a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
