<?php
$pageTitle = "Başkan";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Get president data
$stmt = $pdo->prepare("
    SELECT name_$currentLang as name, title_$currentLang as title, image_url, message_$currentLang as message 
    FROM president 
    ORDER BY id DESC 
    LIMIT 1
");
$stmt->execute();
$president = $stmt->fetch();

if (!$president) {
    $president = [
        'name' => $currentLang === 'tr' ? 'Mustafa Buluntu' : 'Mustafa Buluntu',
        'title' => $currentLang === 'tr' ? 'KMTSO Yönetim Kurulu Başkanı' : 'KMTSO Board of Directors President',
        'image_url' => null,
        'message' => $currentLang === 'tr' ? 'Başkan mesajı henüz eklenmemiş.' : 'President message not yet added.'
    ];
}

// Default image if not set
$presidentImage = $president['image_url'] ?: 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22500%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22400%22 height=%22500%22/%3E%3Ctext fill=%22%23666%22 font-family=%22Arial%22 font-size=%2218%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' . urlencode($currentLang === 'tr' ? 'Başkan Fotoğrafı' : 'President Photo') . '%3C/text%3E%3C/svg%3E';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php echo htmlspecialchars($currentLang === 'tr' ? 'Başkan' : 'President'); ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <style>
                    @media (max-width: 768px) {
                        .president-grid {
                            grid-template-columns: 1fr !important;
                            gap: 30px !important;
                        }
                    }
                </style>
                <div class="president-grid" style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; align-items: start;">
                    <!-- Başkan Fotoğrafı -->
                    <div style="text-align: center;">
                        <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 20px;">
                            <img src="<?php echo htmlspecialchars($presidentImage); ?>" 
                                 alt="<?php echo htmlspecialchars($president['name']); ?>" 
                                 style="width: 100%; height: auto; display: block;"
                                 onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22500%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22400%22 height=%22500%22/%3E%3Ctext fill=%22%23666%22 font-family=%22Arial%22 font-size=%2218%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3E' + encodeURIComponent('<?php echo $currentLang === 'tr' ? 'Başkan Fotoğrafı' : 'President Photo'; ?>') + '%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div style="padding: 20px; background: #f9f9f9; border-radius: 8px;">
                            <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 10px; font-weight: 700;">
                                <?php echo htmlspecialchars($president['name']); ?>
                            </h2>
                            <p style="font-size: 16px; color: #666; font-weight: 500;">
                                <?php echo htmlspecialchars($president['title']); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Başkan Mesajı -->
                    <div>
                        <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                            <i class="fas fa-envelope-open-text" style="margin-right: 10px;"></i>
                            <?php echo $currentLang === 'tr' ? 'Başkanın Mesajı' : 'President\'s Message'; ?>
                        </h2>
                        <div style="line-height: 1.8; font-size: 16px; color: #333; text-align: justify;">
                            <?php 
                            if ($president['message']) {
                                // HTML içeriği güvenli şekilde göster
                                echo $president['message'];
                            } else {
                                echo '<p style="color: #999; font-style: italic;">' . 
                                     ($currentLang === 'tr' ? 'Başkan mesajı henüz eklenmemiş.' : 'President message not yet added.') . 
                                     '</p>';
                            }
                            ?>
                        </div>
                        
                        <!-- Başkanın Mesajı ve Konuşmaları Linkleri -->
                        <div style="margin-top: 30px; display: flex; gap: 15px; flex-wrap: wrap;">
                            <a href="baskanin-mesaji.php" 
                               style="display: inline-flex; align-items: center; padding: 12px 24px; background: var(--primary-color); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s;"
                               onmouseover="this.style.background='var(--secondary)'; this.style.transform='translateY(-2px)';"
                               onmouseout="this.style.background='var(--primary-color)'; this.style.transform='translateY(0)';">
                                <i class="fas fa-envelope-open-text" style="margin-right: 8px;"></i>
                                <?php echo $currentLang === 'tr' ? 'Başkanın Mesajı' : 'President\'s Message'; ?>
                            </a>
                            <a href="baskanin-konusmalari.php" 
                               style="display: inline-flex; align-items: center; padding: 12px 24px; background: #fff; color: var(--primary-color); text-decoration: none; border: 2px solid var(--primary-color); border-radius: 8px; font-weight: 600; transition: all 0.3s;"
                               onmouseover="this.style.background='var(--primary-color)'; this.style.color='white'; this.style.transform='translateY(-2px)';"
                               onmouseout="this.style.background='#fff'; this.style.color='var(--primary-color)'; this.style.transform='translateY(0)';">
                                <i class="fas fa-microphone" style="margin-right: 8px;"></i>
                                <?php echo $currentLang === 'tr' ? 'Başkanın Konuşmaları' : 'President\'s Speeches'; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>

