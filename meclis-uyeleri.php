<?php
$pageTitle = "Meclis Üyeleri";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Get assembly members - komiteye göre grupla
$stmt = $pdo->prepare("
    SELECT id, name_$currentLang as name, position_$currentLang as position, 
           committee_$currentLang as committee, company_$currentLang as company,
           image_url, bio_$currentLang as bio, email, phone, phone2, sort_order
    FROM assembly_members 
    WHERE status = 'active'
    ORDER BY committee_$currentLang ASC, sort_order ASC, name ASC
");
$stmt->execute();
$assemblyMembers = $stmt->fetchAll();

// Komitelere göre grupla
$membersByCommittee = [];
foreach ($assemblyMembers as $member) {
    $committee = $member['committee'] ?: ($currentLang === 'tr' ? 'Komite Bilgisi Yok' : 'No Committee');
    if (!isset($membersByCommittee[$committee])) {
        $membersByCommittee[$committee] = [];
    }
    $membersByCommittee[$committee][] = $member;
}

// Default image
$defaultImage = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22180%22 height=%22220%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22180%22 height=%22220%22/%3E%3Ctext fill=%22%23666%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' . urlencode($currentLang === 'tr' ? 'Üye Fotoğrafı' : 'Member Photo') . '%3C/text%3E%3C/svg%3E';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php echo htmlspecialchars($currentLang === 'tr' ? 'Meclis Üyeleri' : 'Assembly Members'); ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md); overflow-x: auto;">
                <?php if (empty($assemblyMembers)): ?>
                    <div style="text-align: center; padding: 60px 20px; color: #999;">
                        <i class="fas fa-users" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                        <p style="font-size: 18px;">
                            <?php echo $currentLang === 'tr' ? 'Meclis üyeleri henüz eklenmemiş.' : 'Assembly members have not been added yet.'; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <style>
                        .committee-section {
                            margin-bottom: 50px;
                        }
                        
                        .committee-title {
                            font-size: 24px;
                            font-weight: 700;
                            color: var(--primary-color);
                            margin-bottom: 25px;
                            padding-bottom: 10px;
                            border-bottom: 3px solid var(--primary-color);
                            display: flex;
                            align-items: center;
                            gap: 10px;
                        }
                        
                        .committee-title i {
                            color: var(--primary-color);
                        }
                        
                        .members-grid {
                            display: grid;
                            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                            gap: 20px;
                            margin-bottom: 30px;
                        }
                        
                        .member-card {
                            background: #fff;
                            border: 2px solid #e0e0e0;
                            border-radius: 12px;
                            padding: 15px;
                            text-align: center;
                            min-height: 380px;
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
                        
                        .member-image {
                            width: 100%;
                            height: 180px;
                            object-fit: cover;
                            border-radius: 8px;
                            margin-bottom: 12px;
                            background: #f5f5f5;
                            flex-shrink: 0;
                        }
                        
                        .member-name {
                            font-size: 15px;
                            font-weight: 700;
                            color: var(--primary-color);
                            margin-bottom: 6px;
                            line-height: 1.3;
                            min-height: 36px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        
                        .member-position {
                            font-size: 11px;
                            color: #666;
                            font-weight: 600;
                            margin-bottom: 5px;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                        }
                        
                        .member-company {
                            font-size: 11px;
                            color: #888;
                            margin-bottom: 8px;
                            line-height: 1.4;
                            min-height: 40px;
                            max-height: 40px;
                            display: -webkit-box;
                            -webkit-line-clamp: 3;
                            -webkit-box-orient: vertical;
                            overflow: hidden;
                            flex: 1;
                        }
                        
                        .member-contact {
                            display: flex;
                            flex-direction: column;
                            gap: 5px;
                            margin-top: auto;
                            padding-top: 8px;
                            border-top: 1px solid #e0e0e0;
                            flex-shrink: 0;
                        }
                        
                        .member-contact-item {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 5px;
                            color: #666;
                            font-size: 10px;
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
                                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                                gap: 18px;
                            }
                        }
                        
                        @media (max-width: 768px) {
                            .members-grid {
                                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                                gap: 15px;
                            }
                            .member-card {
                                min-height: 360px;
                            }
                            .member-image {
                                height: 160px;
                            }
                        }
                        
                        @media (max-width: 480px) {
                            .members-grid {
                                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                                gap: 12px;
                            }
                            .member-card {
                                min-height: 340px;
                                padding: 12px;
                            }
                            .member-image {
                                height: 140px;
                            }
                            .member-name {
                                font-size: 14px;
                                min-height: 32px;
                            }
                            .member-position {
                                font-size: 10px;
                            }
                            .member-company {
                                font-size: 10px;
                                min-height: 36px;
                                max-height: 36px;
                            }
                        }
                    </style>
                    
                    <?php foreach ($membersByCommittee as $committee => $members): ?>
                        <div class="committee-section">
                            <h2 class="committee-title">
                                <i class="fas fa-users-cog"></i>
                                <?php echo htmlspecialchars($committee); ?>
                            </h2>
                            <div class="members-grid">
                                <?php foreach ($members as $member): ?>
                                    <div class="member-card">
                                        <img src="<?php echo htmlspecialchars($member['image_url'] ?: $defaultImage); ?>" 
                                             alt="<?php echo htmlspecialchars($member['name']); ?>" 
                                             class="member-image"
                                             onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                        <div class="member-name"><?php echo htmlspecialchars($member['name']); ?></div>
                                        <div class="member-position"><?php echo htmlspecialchars($member['position'] ?: ($currentLang === 'tr' ? 'Meclis Üyesi' : 'Assembly Member')); ?></div>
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
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
