<?php
$pageTitle = "Personel";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Get staff members - organize by position
$generalSecretary = null;
$deputySecretaries = [];
$otherStaff = [];

$stmt = $pdo->prepare("
    SELECT id, name_$currentLang as name, position_$currentLang as position, 
           department_$currentLang as department, parent_id, level,
           image_url, bio_$currentLang as bio, email, phone, phone2, extension, sort_order
    FROM staff 
    WHERE status = 'active'
    ORDER BY sort_order ASC, id ASC
");
$stmt->execute();
$allStaff = $stmt->fetchAll();

// Categorize staff
foreach ($allStaff as $member) {
    $position = strtolower($member['position'] ?? '');
    
    // Genel Sekreter (tek, en üstte)
    if (strpos($position, 'genel sekreter') !== false && 
        strpos($position, 'yrd') === false && 
        strpos($position, 'yardımcı') === false) {
        $generalSecretary = $member;
    }
    // Genel Sekreter Yardımcıları
    elseif (strpos($position, 'genel sekreter yrd') !== false || 
            strpos($position, 'genel sekreter yardımcı') !== false) {
        $deputySecretaries[] = $member;
    }
    // Diğer personel
    else {
        $otherStaff[] = $member;
    }
}

// Default image
$defaultImage = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22180%22 height=%22220%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22180%22 height=%22220%22/%3E%3Ctext fill=%22%23666%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' . urlencode($currentLang === 'tr' ? 'Personel Fotoğrafı' : 'Staff Photo') . '%3C/text%3E%3C/svg%3E';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php echo htmlspecialchars($currentLang === 'tr' ? 'Personel' : 'Staff'); ?>
            </h1>
            
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php if (empty($allStaff)): ?>
                    <div style="text-align: center; padding: 60px 20px; color: #999;">
                        <i class="fas fa-users" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                        <p style="font-size: 18px;">
                            <?php echo $currentLang === 'tr' ? 'Personel bilgileri henüz eklenmemiş.' : 'Staff information has not been added yet.'; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <style>
                        .staff-layout {
                            margin-top: 20px;
                        }
                        
                        /* Genel Sekreter - Tek, Ortalanmış */
                        .general-secretary-section {
                            display: flex;
                            justify-content: center;
                            margin-bottom: 50px;
                        }
                        
                        /* Genel Sekreter Yardımcıları - İki Kişi Yan Yana */
                        .deputy-secretaries-section {
                            display: flex;
                            justify-content: center;
                            gap: 30px;
                            margin-bottom: 50px;
                            flex-wrap: wrap;
                        }
                        
                        .deputy-secretaries-section .staff-card {
                            width: 400px;
                            max-width: 100%;
                        }
                        
                        /* Diğer Personel - Grid (3 sütun) */
                        .other-staff-section {
                            margin-top: 50px;
                        }
                        
                        .other-staff-section h2 {
                            font-size: 28px;
                            color: var(--primary-color);
                            margin-bottom: 30px;
                            font-weight: 700;
                            text-align: center;
                        }
                        
                        .staff-grid {
                            display: grid;
                            grid-template-columns: repeat(3, 1fr);
                            gap: 30px;
                        }
                        
                        .staff-grid .staff-card {
                            width: 100%;
                            max-width: 100%;
                        }
                        
                        .staff-card {
                            background: white;
                            border: 2px solid #e0e0e0;
                            border-radius: 16px;
                            padding: 30px;
                            text-align: center;
                            transition: all 0.3s ease;
                            display: flex;
                            flex-direction: column;
                            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                            cursor: pointer;
                        }
                        
                        .staff-card:hover {
                            transform: translateY(-8px);
                            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
                            border-color: var(--primary-color);
                        }
                        
                        .staff-card.general-secretary {
                            max-width: 400px;
                            width: 100%;
                            border-width: 3px;
                            border-color: var(--primary-color);
                            background: linear-gradient(135deg, #fff 0%, #f0f7ff 100%);
                        }
                        
                        .staff-card.deputy-secretary {
                            max-width: 400px;
                            width: 100%;
                            border-color: #64b5f6;
                            background: linear-gradient(135deg, #fff 0%, #e3f2fd 100%);
                        }
                        
                        .staff-image {
                            width: 120px;
                            height: 120px;
                            border-radius: 50%;
                            object-fit: cover;
                            margin: 0 auto 20px;
                            background: #f5f5f5;
                            border: 3px solid #e0e0e0;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }
                        
                        .staff-card.general-secretary .staff-image {
                            border-color: var(--primary-color);
                        }
                        
                        .staff-card.deputy-secretary .staff-image {
                            border-color: #64b5f6;
                        }
                        
                        .staff-name {
                            font-size: 20px;
                            font-weight: 700;
                            color: var(--primary-color);
                            margin-bottom: 10px;
                            line-height: 1.3;
                        }
                        
                        .staff-position {
                            font-size: 15px;
                            color: #666;
                            font-weight: 600;
                            margin-bottom: 8px;
                        }
                        
                        .staff-department {
                            font-size: 14px;
                            color: #1976d2;
                            font-weight: 500;
                            margin-bottom: 15px;
                        }
                        
                        .staff-bio {
                            font-size: 13px;
                            color: #888;
                            line-height: 1.6;
                            margin-top: 10px;
                            margin-bottom: 15px;
                            text-align: left;
                        }
                        
                        .staff-contact {
                            display: flex;
                            flex-direction: column;
                            gap: 10px;
                            margin-top: auto;
                            padding-top: 20px;
                            border-top: 1px solid #e0e0e0;
                        }
                        
                        .staff-contact-item {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 10px;
                            color: #666;
                            font-size: 14px;
                        }
                        
                        .staff-contact-item i {
                            color: var(--primary-color);
                            width: 18px;
                            font-size: 16px;
                        }
                        
                        .staff-contact-item a {
                            color: #666;
                            text-decoration: none;
                            transition: color 0.3s;
                            word-break: break-all;
                        }
                        
                        .staff-contact-item a:hover {
                            color: var(--primary-color);
                        }
                        
                        @media (max-width: 1200px) {
                            .staff-grid {
                                grid-template-columns: repeat(2, 1fr);
                            }
                        }
                        
                        @media (max-width: 768px) {
                            .deputy-secretaries-section {
                                flex-direction: column;
                                align-items: center;
                            }
                            
                            .staff-grid {
                                grid-template-columns: 1fr;
                            }
                            
                            .staff-card.general-secretary,
                            .staff-card.deputy-secretary {
                                max-width: 100%;
                            }
                        }
                        
                        /* Modal Styles */
                        .staff-modal {
                            display: none;
                            position: fixed;
                            z-index: 1000;
                            left: 0;
                            top: 0;
                            width: 100%;
                            height: 100%;
                            background-color: rgba(0,0,0,0.6);
                            backdrop-filter: blur(5px);
                            animation: fadeIn 0.3s ease;
                        }
                        
                        .staff-modal.active {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            padding: 20px;
                        }
                        
                        .staff-modal-content {
                            background: white;
                            border-radius: 20px;
                            max-width: 700px;
                            width: 100%;
                            max-height: 90vh;
                            overflow-y: auto;
                            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                            animation: slideUp 0.3s ease;
                            position: relative;
                        }
                        
                        .staff-modal-header {
                            background: linear-gradient(135deg, var(--primary-color) 0%, #1a4d7a 100%);
                            color: white;
                            padding: 30px;
                            border-radius: 20px 20px 0 0;
                            display: flex;
                            align-items: center;
                            gap: 20px;
                        }
                        
                        .staff-modal-header .staff-image {
                            width: 120px;
                            height: 120px;
                            border-radius: 50%;
                            border: 4px solid white;
                            object-fit: cover;
                        }
                        
                        .staff-modal-header-info {
                            flex: 1;
                        }
                        
                        .staff-modal-header-info h2 {
                            margin: 0 0 10px 0;
                            font-size: 28px;
                            font-weight: 700;
                        }
                        
                        .staff-modal-header-info .staff-position {
                            font-size: 18px;
                            opacity: 0.9;
                            margin-bottom: 5px;
                        }
                        
                        .staff-modal-close {
                            position: absolute;
                            top: 20px;
                            right: 20px;
                            background: rgba(255,255,255,0.2);
                            border: none;
                            color: white;
                            font-size: 28px;
                            width: 40px;
                            height: 40px;
                            border-radius: 50%;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            transition: all 0.3s;
                        }
                        
                        .staff-modal-close:hover {
                            background: rgba(255,255,255,0.3);
                            transform: rotate(90deg);
                        }
                        
                        .staff-modal-body {
                            padding: 40px;
                        }
                        
                        .staff-modal-section {
                            margin-bottom: 30px;
                        }
                        
                        .staff-modal-section h3 {
                            color: var(--primary-color);
                            font-size: 20px;
                            margin-bottom: 15px;
                            display: flex;
                            align-items: center;
                            gap: 10px;
                        }
                        
                        .staff-modal-section h3 i {
                            font-size: 18px;
                        }
                        
                        .staff-modal-info-grid {
                            display: grid;
                            grid-template-columns: repeat(2, 1fr);
                            gap: 20px;
                        }
                        
                        .staff-modal-info-item {
                            display: flex;
                            align-items: flex-start;
                            gap: 12px;
                            padding: 15px;
                            background: #f8f9fa;
                            border-radius: 10px;
                        }
                        
                        .staff-modal-info-item i {
                            color: var(--primary-color);
                            font-size: 20px;
                            margin-top: 2px;
                        }
                        
                        .staff-modal-info-item-content {
                            flex: 1;
                        }
                        
                        .staff-modal-info-item-label {
                            font-size: 12px;
                            color: #999;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                            margin-bottom: 5px;
                        }
                        
                        .staff-modal-info-item-value {
                            font-size: 15px;
                            color: #333;
                            font-weight: 500;
                        }
                        
                        .staff-modal-info-item-value a {
                            color: var(--primary-color);
                            text-decoration: none;
                        }
                        
                        .staff-modal-info-item-value a:hover {
                            text-decoration: underline;
                        }
                        
                        .staff-modal-bio {
                            line-height: 1.8;
                            color: #555;
                            font-size: 15px;
                        }
                        
                        @keyframes fadeIn {
                            from { opacity: 0; }
                            to { opacity: 1; }
                        }
                        
                        @keyframes slideUp {
                            from {
                                transform: translateY(50px);
                                opacity: 0;
                            }
                            to {
                                transform: translateY(0);
                                opacity: 1;
                            }
                        }
                        
                        @media (max-width: 768px) {
                            .staff-modal-content {
                                max-width: 95%;
                                max-height: 95vh;
                            }
                            
                            .staff-modal-header {
                                flex-direction: column;
                                text-align: center;
                                padding: 25px 20px;
                            }
                            
                            .staff-modal-header .staff-image {
                                width: 100px;
                                height: 100px;
                            }
                            
                            .staff-modal-header-info h2 {
                                font-size: 22px;
                            }
                            
                            .staff-modal-body {
                                padding: 25px 20px;
                            }
                            
                            .staff-modal-info-grid {
                                grid-template-columns: 1fr;
                            }
                        }
                    </style>
                    
                    <div class="staff-layout">
                        <!-- Genel Sekreter - Tek, Ortalanmış -->
                        <?php if ($generalSecretary): ?>
                            <div class="general-secretary-section">
                                <div class="staff-card general-secretary" 
                                     data-staff='<?php echo htmlspecialchars(json_encode($generalSecretary, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)); ?>'
                                     onclick="showStaffDetailFromData(this)">
                                    <img src="<?php echo htmlspecialchars($generalSecretary['image_url'] ?: $defaultImage); ?>" 
                                         alt="<?php echo htmlspecialchars($generalSecretary['name']); ?>" 
                                         class="staff-image"
                                         onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                    <div class="staff-name"><?php echo htmlspecialchars($generalSecretary['name']); ?></div>
                                    <div class="staff-position"><?php echo htmlspecialchars($generalSecretary['position']); ?></div>
                                    <?php if (!empty($generalSecretary['department'])): ?>
                                        <div class="staff-department">
                                            <i class="fas fa-building"></i> <?php echo htmlspecialchars($generalSecretary['department']); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($generalSecretary['bio'])): ?>
                                        <div class="staff-bio"><?php echo nl2br(htmlspecialchars($generalSecretary['bio'])); ?></div>
                                    <?php endif; ?>
                                    
                                    <div class="staff-contact">
                                        <?php if (!empty($generalSecretary['phone'])): ?>
                                            <div class="staff-contact-item">
                                                <i class="fas fa-phone"></i>
                                                <span><?php echo htmlspecialchars($generalSecretary['phone']); ?></span>
                                                <?php if (!empty($generalSecretary['extension'])): ?>
                                                    <span style="color: #999;">- <?php echo htmlspecialchars($generalSecretary['extension']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($generalSecretary['phone2'])): ?>
                                            <div class="staff-contact-item">
                                                <i class="fas fa-fax"></i>
                                                <span><?php echo htmlspecialchars($generalSecretary['phone2']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($generalSecretary['email'])): ?>
                                            <div class="staff-contact-item">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:<?php echo htmlspecialchars($generalSecretary['email']); ?>"><?php echo htmlspecialchars($generalSecretary['email']); ?></a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Genel Sekreter Yardımcıları - İki Kişi Yan Yana -->
                        <?php if (!empty($deputySecretaries)): ?>
                            <div class="deputy-secretaries-section">
                                <?php foreach ($deputySecretaries as $deputy): ?>
                                    <div class="staff-card deputy-secretary" 
                                         data-staff='<?php echo htmlspecialchars(json_encode($deputy, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)); ?>'
                                         onclick="showStaffDetailFromData(this)">
                                        <img src="<?php echo htmlspecialchars($deputy['image_url'] ?: $defaultImage); ?>" 
                                             alt="<?php echo htmlspecialchars($deputy['name']); ?>" 
                                             class="staff-image"
                                             onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                        <div class="staff-name"><?php echo htmlspecialchars($deputy['name']); ?></div>
                                        <div class="staff-position"><?php echo htmlspecialchars($deputy['position']); ?></div>
                                        <?php if (!empty($deputy['department'])): ?>
                                            <div class="staff-department">
                                                <i class="fas fa-building"></i> <?php echo htmlspecialchars($deputy['department']); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($deputy['bio'])): ?>
                                            <div class="staff-bio"><?php echo nl2br(htmlspecialchars($deputy['bio'])); ?></div>
                                        <?php endif; ?>
                                        
                                        <div class="staff-contact">
                                            <?php if (!empty($deputy['phone'])): ?>
                                                <div class="staff-contact-item">
                                                    <i class="fas fa-phone"></i>
                                                    <span><?php echo htmlspecialchars($deputy['phone']); ?></span>
                                                    <?php if (!empty($deputy['extension'])): ?>
                                                        <span style="color: #999;">- <?php echo htmlspecialchars($deputy['extension']); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($deputy['phone2'])): ?>
                                                <div class="staff-contact-item">
                                                    <i class="fas fa-fax"></i>
                                                    <span><?php echo htmlspecialchars($deputy['phone2']); ?></span>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($deputy['email'])): ?>
                                                <div class="staff-contact-item">
                                                    <i class="fas fa-envelope"></i>
                                                    <a href="mailto:<?php echo htmlspecialchars($deputy['email']); ?>"><?php echo htmlspecialchars($deputy['email']); ?></a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Diğer Personel - Grid (3 sütun) -->
                        <?php if (!empty($otherStaff)): ?>
                            <div class="other-staff-section">
                                <!-- <h2>
                                    <i class="fas fa-users"></i> 
                                    <?php echo $currentLang === 'tr' ? 'Diğer Personel' : 'Other Staff'; ?>
                                </h2> -->
                                <div class="staff-grid">
                                    <?php foreach ($otherStaff as $staff): ?>
                                        <div class="staff-card" 
                                             data-staff='<?php echo htmlspecialchars(json_encode($staff, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)); ?>'
                                             onclick="showStaffDetailFromData(this)">
                                            <img src="<?php echo htmlspecialchars($staff['image_url'] ?: $defaultImage); ?>" 
                                                 alt="<?php echo htmlspecialchars($staff['name']); ?>" 
                                                 class="staff-image"
                                                 onerror="this.onerror=null; this.src='<?php echo $defaultImage; ?>';">
                                            <div class="staff-name"><?php echo htmlspecialchars($staff['name']); ?></div>
                                            <div class="staff-position"><?php echo htmlspecialchars($staff['position']); ?></div>
                                            <?php if (!empty($staff['department'])): ?>
                                                <div class="staff-department">
                                                    <i class="fas fa-building"></i> <?php echo htmlspecialchars($staff['department']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($staff['bio'])): ?>
                                                <div class="staff-bio"><?php echo nl2br(htmlspecialchars($staff['bio'])); ?></div>
                                            <?php endif; ?>
                                            
                                            <div class="staff-contact">
                                                <?php if (!empty($staff['phone'])): ?>
                                                    <div class="staff-contact-item">
                                                        <i class="fas fa-phone"></i>
                                                        <span><?php echo htmlspecialchars($staff['phone']); ?></span>
                                                        <?php if (!empty($staff['extension'])): ?>
                                                            <span style="color: #999;">- <?php echo htmlspecialchars($staff['extension']); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($staff['phone2'])): ?>
                                                    <div class="staff-contact-item">
                                                        <i class="fas fa-fax"></i>
                                                        <span><?php echo htmlspecialchars($staff['phone2']); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($staff['email'])): ?>
                                                    <div class="staff-contact-item">
                                                        <i class="fas fa-envelope"></i>
                                                        <a href="mailto:<?php echo htmlspecialchars($staff['email']); ?>"><?php echo htmlspecialchars($staff['email']); ?></a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Staff Detail Modal -->
    <div id="staffModal" class="staff-modal" onclick="closeStaffModal(event)">
        <div class="staff-modal-content" onclick="event.stopPropagation()">
            <div class="staff-modal-header" id="staffModalHeader">
                <button class="staff-modal-close" onclick="closeStaffModal()">&times;</button>
                <img id="staffModalImage" src="" alt="" class="staff-image">
                <div class="staff-modal-header-info">
                    <h2 id="staffModalName"></h2>
                    <div class="staff-position" id="staffModalPosition"></div>
                    <div class="staff-department" id="staffModalDepartment" style="color: rgba(255,255,255,0.9);"></div>
                </div>
            </div>
            <div class="staff-modal-body" id="staffModalBody">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <script>
        function showStaffDetailFromData(element) {
            const staffData = element.getAttribute('data-staff');
            const staff = JSON.parse(staffData);
            showStaffDetail(staff);
        }
        
        function showStaffDetail(staff) {
            const modal = document.getElementById('staffModal');
            const modalImage = document.getElementById('staffModalImage');
            const modalName = document.getElementById('staffModalName');
            const modalPosition = document.getElementById('staffModalPosition');
            const modalDepartment = document.getElementById('staffModalDepartment');
            const modalBody = document.getElementById('staffModalBody');
            
            const defaultImage = '<?php echo $defaultImage; ?>';
            
            // Set header info
            modalImage.src = staff.image_url || defaultImage;
            modalImage.alt = staff.name;
            modalName.textContent = staff.name;
            modalPosition.textContent = staff.position || '';
            modalDepartment.innerHTML = staff.department ? '<i class="fas fa-building"></i> ' + staff.department : '';
            
            // Build body content
            let bodyHTML = '';
            
            // Bio section
            if (staff.bio) {
                bodyHTML += `
                    <div class="staff-modal-section">
                        <h3><i class="fas fa-user-circle"></i> <?php echo $currentLang === 'tr' ? 'Hakkında' : 'About'; ?></h3>
                        <div class="staff-modal-bio">${staff.bio.replace(/\n/g, '<br>')}</div>
                    </div>
                `;
            }
            
            // Contact Information
            bodyHTML += `
                <div class="staff-modal-section">
                    <h3><i class="fas fa-address-card"></i> <?php echo $currentLang === 'tr' ? 'İletişim Bilgileri' : 'Contact Information'; ?></h3>
                    <div class="staff-modal-info-grid">
            `;
            
            if (staff.phone) {
                bodyHTML += `
                    <div class="staff-modal-info-item">
                        <i class="fas fa-phone"></i>
                        <div class="staff-modal-info-item-content">
                            <div class="staff-modal-info-item-label"><?php echo $currentLang === 'tr' ? 'Telefon' : 'Phone'; ?></div>
                            <div class="staff-modal-info-item-value">
                                ${staff.phone}${staff.extension ? ' - ' + staff.extension : ''}
                            </div>
                        </div>
                    </div>
                `;
            }
            
            if (staff.phone2) {
                bodyHTML += `
                    <div class="staff-modal-info-item">
                        <i class="fas fa-fax"></i>
                        <div class="staff-modal-info-item-content">
                            <div class="staff-modal-info-item-label"><?php echo $currentLang === 'tr' ? 'Fax' : 'Fax'; ?></div>
                            <div class="staff-modal-info-item-value">${staff.phone2}</div>
                        </div>
                    </div>
                `;
            }
            
            if (staff.email) {
                bodyHTML += `
                    <div class="staff-modal-info-item">
                        <i class="fas fa-envelope"></i>
                        <div class="staff-modal-info-item-content">
                            <div class="staff-modal-info-item-label"><?php echo $currentLang === 'tr' ? 'E-posta' : 'Email'; ?></div>
                            <div class="staff-modal-info-item-value">
                                <a href="mailto:${staff.email}">${staff.email}</a>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            if (staff.department) {
                bodyHTML += `
                    <div class="staff-modal-info-item">
                        <i class="fas fa-building"></i>
                        <div class="staff-modal-info-item-content">
                            <div class="staff-modal-info-item-label"><?php echo $currentLang === 'tr' ? 'Departman' : 'Department'; ?></div>
                            <div class="staff-modal-info-item-value">${staff.department}</div>
                        </div>
                    </div>
                `;
            }
            
            bodyHTML += `
                    </div>
                </div>
            `;
            
            modalBody.innerHTML = bodyHTML;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeStaffModal(event) {
            if (event && event.target !== event.currentTarget) {
                return;
            }
            const modal = document.getElementById('staffModal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeStaffModal();
            }
        });
        
        // Handle image errors
        document.addEventListener('DOMContentLoaded', function() {
            const modalImage = document.getElementById('staffModalImage');
            if (modalImage) {
                modalImage.addEventListener('error', function() {
                    this.src = '<?php echo $defaultImage; ?>';
                });
            }
        });
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>