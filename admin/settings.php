<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$message = '';
$messageType = '';

// Handle file uploads
if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['logo_file'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file extension
    if (!in_array($fileExt, $allowedExtensions)) {
        $message = 'Logo: Geçersiz dosya formatı. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP';
        $messageType = 'error';
    }
    // Validate file type
    elseif (!in_array($fileType, $allowedTypes)) {
        $message = 'Logo: Geçersiz dosya tipi.';
        $messageType = 'error';
    }
    // Validate file size
    elseif ($fileSize > $maxSize) {
        $message = 'Logo: Dosya boyutu 5MB\'dan büyük olamaz.';
        $messageType = 'error';
    }
    // Upload file
    else {
        $newFileName = 'logo_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if (!isset($_POST['settings'])) {
                $_POST['settings'] = [];
            }
            $_POST['settings']['site_logo'] = 'uploads/' . $newFileName;
            $message = 'Logo başarıyla yüklendi.';
            $messageType = 'success';
        } else {
            $message = 'Logo yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    }
}

if (isset($_FILES['org_chart_file']) && $_FILES['org_chart_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $file = $_FILES['org_chart_file'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file extension
    if (!in_array($fileExt, $allowedExtensions)) {
        $message = ($message ? $message . '<br>' : '') . 'Organizasyon Yapısı: Geçersiz dosya formatı. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP';
        $messageType = 'error';
    }
    // Validate file type
    elseif (!in_array($fileType, $allowedTypes)) {
        $message = ($message ? $message . '<br>' : '') . 'Organizasyon Yapısı: Geçersiz dosya tipi.';
        $messageType = 'error';
    }
    // Validate file size
    elseif ($fileSize > $maxSize) {
        $message = ($message ? $message . '<br>' : '') . 'Organizasyon Yapısı: Dosya boyutu 10MB\'dan büyük olamaz.';
        $messageType = 'error';
    }
    // Upload file
    else {
        $newFileName = 'org_chart_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if (!isset($_POST['settings'])) {
                $_POST['settings'] = [];
            }
            $_POST['settings']['organization_chart_image'] = 'uploads/' . $newFileName;
            $message = ($message ? $message . '<br>' : '') . 'Organizasyon yapısı resmi başarıyla yüklendi.';
            $messageType = $messageType === 'error' ? 'error' : 'success';
        } else {
            $message = ($message ? $message . '<br>' : '') . 'Organizasyon yapısı resmi yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    }
}

if (isset($_FILES['slider_bg_file']) && $_FILES['slider_bg_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $file = $_FILES['slider_bg_file'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file extension
    if (!in_array($fileExt, $allowedExtensions)) {
        $message = ($message ? $message . '<br>' : '') . 'Slider Arka Plan: Geçersiz dosya formatı. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP';
        $messageType = 'error';
    }
    // Validate file type
    elseif (!in_array($fileType, $allowedTypes)) {
        $message = ($message ? $message . '<br>' : '') . 'Slider Arka Plan: Geçersiz dosya tipi.';
        $messageType = 'error';
    }
    // Validate file size
    elseif ($fileSize > $maxSize) {
        $message = ($message ? $message . '<br>' : '') . 'Slider Arka Plan: Dosya boyutu 10MB\'dan büyük olamaz.';
        $messageType = 'error';
    }
    // Upload file
    else {
        $newFileName = 'slider_bg_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if (!isset($_POST['settings'])) {
                $_POST['settings'] = [];
            }
            $_POST['settings']['slider_background_image'] = 'uploads/' . $newFileName;
            $message = ($message ? $message . '<br>' : '') . 'Slider arka plan resmi başarıyla yüklendi.';
            $messageType = $messageType === 'error' ? 'error' : 'success';
        } else {
            $message = ($message ? $message . '<br>' : '') . 'Slider arka plan resmi yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    }
}

if (isset($_FILES['footer_bg_file']) && $_FILES['footer_bg_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $file = $_FILES['footer_bg_file'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file extension
    if (!in_array($fileExt, $allowedExtensions)) {
        $message = ($message ? $message . '<br>' : '') . 'Footer Arka Plan: Geçersiz dosya formatı. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP';
        $messageType = 'error';
    }
    // Validate file type
    elseif (!in_array($fileType, $allowedTypes)) {
        $message = ($message ? $message . '<br>' : '') . 'Footer Arka Plan: Geçersiz dosya tipi.';
        $messageType = 'error';
    }
    // Validate file size
    elseif ($fileSize > $maxSize) {
        $message = ($message ? $message . '<br>' : '') . 'Footer Arka Plan: Dosya boyutu 10MB\'dan büyük olamaz.';
        $messageType = 'error';
    }
    // Upload file
    else {
        $newFileName = 'footer_bg_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if (!isset($_POST['settings'])) {
                $_POST['settings'] = [];
            }
            $_POST['settings']['footer_background_image'] = 'uploads/' . $newFileName;
            $message = ($message ? $message . '<br>' : '') . 'Footer arka plan resmi başarıyla yüklendi.';
            $messageType = $messageType === 'error' ? 'error' : 'success';
        } else {
            $message = ($message ? $message . '<br>' : '') . 'Footer arka plan resmi yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    }
}

if (isset($_FILES['hero_bg_file']) && $_FILES['hero_bg_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $file = $_FILES['hero_bg_file'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExt, $allowedExtensions)) {
        $message = ($message ? $message . '<br>' : '') . 'Hero Arka Plan: Geçersiz dosya formatı. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP';
        $messageType = 'error';
    } elseif (!in_array($fileType, $allowedTypes)) {
        $message = ($message ? $message . '<br>' : '') . 'Hero Arka Plan: Geçersiz dosya tipi.';
        $messageType = 'error';
    } elseif ($fileSize > $maxSize) {
        $message = ($message ? $message . '<br>' : '') . 'Hero Arka Plan: Dosya boyutu 10MB\'dan büyük olamaz.';
        $messageType = 'error';
    } else {
        $newFileName = 'hero_bg_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if (!isset($_POST['settings'])) {
                $_POST['settings'] = [];
            }
            $_POST['settings']['page_hero_default_image'] = 'uploads/' . $newFileName;
            $message = ($message ? $message . '<br>' : '') . 'Hero arka plan resmi başarıyla yüklendi.';
            $messageType = $messageType === 'error' ? 'error' : 'success';
        } else {
            $message = ($message ? $message . '<br>' : '') . 'Hero arka plan resmi yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    }
}

if (isset($_FILES['favicon_file']) && $_FILES['favicon_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/x-icon', 'image/png', 'image/jpeg', 'image/svg+xml'];
    $allowedExtensions = ['ico', 'png', 'jpg', 'jpeg', 'svg'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    $file = $_FILES['favicon_file'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file extension
    if (!in_array($fileExt, $allowedExtensions)) {
        $message = ($message ? $message . '<br>' : '') . 'Favicon: Geçersiz dosya formatı. İzin verilen formatlar: ICO, PNG, JPEG, SVG';
        $messageType = 'error';
    }
    // Validate file type
    elseif (!in_array($fileType, $allowedTypes)) {
        $message = ($message ? $message . '<br>' : '') . 'Favicon: Geçersiz dosya tipi.';
        $messageType = 'error';
    }
    // Validate file size
    elseif ($fileSize > $maxSize) {
        $message = ($message ? $message . '<br>' : '') . 'Favicon: Dosya boyutu 2MB\'dan büyük olamaz.';
        $messageType = 'error';
    }
    // Upload file
    else {
        $newFileName = 'favicon_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if (!isset($_POST['settings'])) {
                $_POST['settings'] = [];
            }
            $_POST['settings']['site_favicon'] = 'uploads/' . $newFileName;
            $message = ($message ? $message . '<br>' : '') . 'Favicon başarıyla yüklendi.';
            $messageType = 'success';
        } else {
            $message = ($message ? $message . '<br>' : '') . 'Favicon yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['settings'])) {
    try {
        foreach ($_POST['settings'] as $key => $value) {
            // Check if setting exists, if not create it
            $checkStmt = $pdo->prepare("SELECT id FROM settings WHERE setting_key = :key");
            $checkStmt->execute([':key' => $key]);
            $exists = $checkStmt->fetch();
            
            if ($exists) {
                $stmt = $pdo->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = :key");
                $stmt->execute([':value' => $value, ':key' => $key]);
            } else {
                // Get setting type from existing settings or default to 'text'
                $typeStmt = $pdo->prepare("SELECT setting_type FROM settings WHERE setting_key LIKE :pattern LIMIT 1");
                $typeStmt->execute([':pattern' => substr($key, 0, 5) . '%']);
                $typeResult = $typeStmt->fetch();
                $settingType = $typeResult ? $typeResult['setting_type'] : 'text';
                
                $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value, setting_type) VALUES (:key, :value, :type)");
                $stmt->execute([':key' => $key, ':value' => $value, ':type' => $settingType]);
            }
        }
        
        $message = 'Ayarlar başarıyla güncellendi.';
        $messageType = 'success';
    } catch (Exception $e) {
        $message = 'Hata: ' . $e->getMessage();
        $messageType = 'error';
    }
    
    // Reload settings
    $stmt = $pdo->query("SELECT * FROM settings ORDER BY setting_key");
    $settings = $stmt->fetchAll();
} else {
    // Get all settings
    $stmt = $pdo->query("SELECT * FROM settings ORDER BY setting_key");
    $settings = $stmt->fetchAll();
}

// Organize settings into groups
$settingsGroups = [
    'Genel Bilgiler' => ['site_title', 'site_title_en', 'site_description', 'site_description_en', 'site_keywords'],
    'Logo ve Görseller' => ['site_logo', 'site_favicon', 'slider_background_image', 'footer_background_image', 'page_hero_default_image', 'organization_chart_image'],
    'İletişim Bilgileri' => ['site_phone', 'site_email', 'site_kep', 'site_address', 'site_address_en'],
    'Sosyal Medya' => ['site_facebook', 'site_twitter', 'site_instagram', 'site_linkedin', 'site_youtube'],
    'Yapay Zeka' => [
        'ai_chat_provider',
        'ai_gemini_api_key',
        'ai_log_enabled',
        'ai_source_whitelist',
        'ai_prompt_default',
        'ai_prompt_pages',
        'ai_prompt_trade_registry',
        'ai_prompt_committees',
        'ai_prompt_k_authorization',
        'ai_prompt_news',
        'ai_prompt_announcements',
        'ai_prompt_events'
    ],
    'Diğer' => ['page_views']
];

// Create settings array for easy access
$settingsArray = [];
foreach ($settings as $setting) {
    $settingsArray[$setting['setting_key']] = $setting;
}

// Helper function to get setting value
function getSetting($key, $default = '') {
    global $settingsArray;
    return isset($settingsArray[$key]) ? $settingsArray[$key]['setting_value'] : $default;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Ayarları - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Site Ayarları</h1>
                <p>Site genel ayarlarını buradan yönetebilirsiniz.</p>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'error' ? 'error' : 'success'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="settingsForm" enctype="multipart/form-data">
                <?php foreach ($settingsGroups as $groupName => $keys): ?>
                    <div class="form-container" style="margin-bottom: 30px;">
                        <h2 style="color: var(--primary); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--primary);">
                            <i class="fas fa-<?php 
                                echo $groupName === 'Genel Bilgiler' ? 'info-circle' : 
                                    ($groupName === 'Logo ve Görseller' ? 'image' : 
                                    ($groupName === 'İletişim Bilgileri' ? 'address-book' : 
                                    ($groupName === 'Sosyal Medya' ? 'share-alt' : 
                                    ($groupName === 'Yapay Zeka' ? 'robot' : 'cog')))); 
                            ?>"></i> <?php echo htmlspecialchars($groupName); ?>
                        </h2>

                        <?php if ($groupName === 'Yapay Zeka'): ?>
                            <div style="display:flex; gap:12px; align-items:center; margin-bottom: 16px;">
                                <button type="button" class="btn btn-primary" onclick="rebuildAiIndex()">
                                    <i class="fas fa-sync"></i> AI İndeksini Yenile
                                </button>
                                <a href="ai-chat-logs.php" class="btn btn-secondary">
                                    <i class="fas fa-list"></i> AI Sohbet Kayıtları
                                </a>
                                <span id="aiRebuildStatus" style="color:#666;"></span>
                            </div>
                        <?php endif; ?>
                        
                        <?php foreach ($keys as $key): ?>
                            <?php 
                            $setting = isset($settingsArray[$key]) ? $settingsArray[$key] : ['setting_key' => $key, 'setting_value' => '', 'setting_type' => 'text'];
                            $labelMap = [
                                'page_hero_default_image' => 'Hero Varsayılan Resim',
                                'ai_chat_provider' => 'AI Sağlayıcı Modu',
                                'ai_gemini_api_key' => 'Gemini API Anahtarı',
                                'ai_log_enabled' => 'AI Sohbet Kayıtları',
                                'ai_source_whitelist' => 'AI Kaynak Kısıtlaması',
                                'ai_prompt_default' => 'Varsayılan Prompt',
                                'ai_prompt_pages' => 'Sayfalar Promptu',
                                'ai_prompt_trade_registry' => 'Ticaret Sicili Promptu',
                                'ai_prompt_committees' => 'Meslek Komiteleri Promptu',
                                'ai_prompt_k_authorization' => 'K Yetki Belgesi Promptu',
                                'ai_prompt_news' => 'Haberler Promptu',
                                'ai_prompt_announcements' => 'Duyurular Promptu',
                                'ai_prompt_events' => 'Etkinlikler Promptu'
                            ];
                            $label = $labelMap[$key] ?? ucwords(str_replace('_', ' ', $key));
                            ?>
                            
                            <div class="form-group">
                                <label for="setting_<?php echo htmlspecialchars($key); ?>">
                                    <?php echo htmlspecialchars($label); ?>
                                    <?php if (in_array($key, ['site_logo', 'site_favicon'])): ?>
                                        <span style="color: #999; font-size: 12px;">(URL veya dosya yolu)</span>
                                    <?php endif; ?>
                                </label>
                                
                                <?php if ($key === 'ai_chat_provider'): ?>
                                    <select 
                                        id="setting_<?php echo htmlspecialchars($key); ?>"
                                        name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                        class="form-control">
                                        <?php $val = $setting['setting_value'] ?: 'hybrid'; ?>
                                        <option value="local" <?php echo $val === 'local' ? 'selected' : ''; ?>>Yerel (sadece indeks)</option>
                                        <option value="hybrid" <?php echo $val === 'hybrid' ? 'selected' : ''; ?>>Hibrit (indeks + Gemini)</option>
                                        <option value="gemini" <?php echo $val === 'gemini' ? 'selected' : ''; ?>>Gemini (sadece LLM)</option>
                                    </select>
                                    <small style="color:#666; display:block; margin-top:6px;">Gemini anahtarı girilmediyse yerel moda düşer.</small>

                                <?php elseif ($key === 'ai_gemini_api_key'): ?>
                                    <input 
                                        type="password" 
                                        id="setting_<?php echo htmlspecialchars($key); ?>"
                                        name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                        value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                        class="form-control"
                                        placeholder="AIza...">
                                    <small style="color:#666; display:block; margin-top:6px;">Google AI Studio'dan ücretsiz anahtar alabilirsiniz.</small>

                                <?php elseif ($key === 'ai_log_enabled'): ?>
                                    <input type="hidden" name="settings[<?php echo htmlspecialchars($key); ?>]" value="0">
                                    <label style="display:flex; align-items:center; gap:10px;">
                                        <input 
                                            type="checkbox"
                                            id="setting_<?php echo htmlspecialchars($key); ?>"
                                            name="settings[<?php echo htmlspecialchars($key); ?>]"
                                            value="1"
                                            <?php echo $setting['setting_value'] === '1' ? 'checked' : ''; ?>>
                                        <span>AI sohbet sorularını kaydet</span>
                                    </label>
                                    <small style="color:#666; display:block; margin-top:6px;">KVKK kapsamında saklama süresini düzenli temizleyebilirsiniz.</small>

                                <?php elseif ($key === 'ai_source_whitelist'): ?>
                                    <textarea 
                                        id="setting_<?php echo htmlspecialchars($key); ?>"
                                        name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                        class="form-control"
                                        rows="5"
                                        placeholder="/ticaret-sicili.php
/k-yetki-belgesi.php
/duyuru-detay.php"><?php echo htmlspecialchars($setting['setting_value']); ?></textarea>
                                    <small style="color:#666; display:block; margin-top:6px;">Her satıra bir yol/prefix girin. Boş bırakılırsa tüm kaynaklar kullanılır.</small>

                                <?php elseif (strpos($key, 'ai_prompt_') === 0): ?>
                                    <textarea 
                                        id="setting_<?php echo htmlspecialchars($key); ?>"
                                        name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                        class="form-control"
                                        rows="4"
                                        placeholder="Bu içerik türünde yanıt verirken şu noktalara dikkat et..."><?php echo htmlspecialchars($setting['setting_value']); ?></textarea>
                                    <small style="color:#666; display:block; margin-top:6px;">Bu prompt, ilgili içerik türü yanıtlarını yönlendirir.</small>

                                <?php elseif ($setting['setting_type'] === 'textarea' && !in_array($key, ['site_logo', 'slider_background_image', 'footer_background_image', 'page_hero_default_image', 'organization_chart_image'])): ?>
                                    <textarea 
                                        id="setting_<?php echo htmlspecialchars($key); ?>"
                                        name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                        class="form-control"
                                        rows="3"><?php echo htmlspecialchars($setting['setting_value']); ?></textarea>
                                    
                                <?php elseif ($setting['setting_type'] === 'number' && !in_array($key, ['site_logo', 'slider_background_image', 'footer_background_image', 'page_hero_default_image', 'organization_chart_image'])): ?>
                                    <input 
                                        type="number" 
                                        id="setting_<?php echo htmlspecialchars($key); ?>"
                                        name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                        value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                        class="form-control">
                                    
                                <?php elseif ($key === 'site_logo'): ?>
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <!-- File Upload -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <div style="flex: 1;">
                                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                                    <i class="fas fa-upload"></i> Logo Dosyası Yükle
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="logo_file"
                                                    name="logo_file" 
                                                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                                    class="form-control"
                                                    onchange="previewLogoFile(this)">
                                                <small style="color: #666; display: block; margin-top: 5px;">
                                                    Maksimum 5MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- URL Input -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <input 
                                                type="text" 
                                                id="setting_<?php echo htmlspecialchars($key); ?>"
                                                name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                                value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                class="form-control"
                                                placeholder="veya URL girin: https://example.com/logo.png"
                                                style="flex: 1;">
                                            
                                            <?php if ($setting['setting_value']): ?>
                                                <div style="width: 200px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                        alt="Logo Preview" 
                                                        id="logo_preview"
                                                        style="max-width: 200px; max-height: 100px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: block;"
                                                        onerror="this.style.display='none';">
                                                    <button 
                                                        type="button" 
                                                        onclick="clearLogo()"
                                                        class="btn btn-sm btn-danger"
                                                        style="margin-top: 10px; width: 100%;">
                                                        <i class="fas fa-times"></i> Temizle
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div style="width: 200px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        id="logo_preview"
                                                        alt="Logo Preview" 
                                                        style="max-width: 200px; max-height: 100px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: none;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                <?php elseif ($key === 'slider_background_image'): ?>
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <!-- File Upload -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <div style="flex: 1;">
                                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                                    <i class="fas fa-upload"></i> Slider Arka Plan Resmi Yükle
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="slider_bg_file"
                                                    name="slider_bg_file" 
                                                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                                    class="form-control"
                                                    onchange="previewSliderBgFile(this)">
                                                <small style="color: #666; display: block; margin-top: 5px;">
                                                    Maksimum 10MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- URL Input -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <input 
                                                type="text" 
                                                id="setting_<?php echo htmlspecialchars($key); ?>"
                                                name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                                value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                class="form-control"
                                                placeholder="veya URL girin: https://example.com/slider-bg.jpg"
                                                style="flex: 1;">
                                            
                                            <?php if ($setting['setting_value']): ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                        alt="Slider Background Preview" 
                                                        id="slider_bg_preview"
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: block; object-fit: cover; width: 100%;"
                                                        onerror="this.style.display='none';">
                                                    <button 
                                                        type="button" 
                                                        onclick="clearSliderBg()"
                                                        class="btn btn-sm btn-danger"
                                                        style="margin-top: 10px; width: 100%;">
                                                        <i class="fas fa-times"></i> Temizle
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        id="slider_bg_preview"
                                                        alt="Slider Background Preview" 
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: none; object-fit: cover; width: 100%;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                <?php elseif ($key === 'footer_background_image'): ?>
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <!-- File Upload -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <div style="flex: 1;">
                                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                                    <i class="fas fa-upload"></i> Footer Arka Plan Resmi Yükle
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="footer_bg_file"
                                                    name="footer_bg_file" 
                                                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                                    class="form-control"
                                                    onchange="previewFooterBgFile(this)">
                                                <small style="color: #666; display: block; margin-top: 5px;">
                                                    Maksimum 10MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- URL Input -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <input 
                                                type="text" 
                                                id="setting_<?php echo htmlspecialchars($key); ?>"
                                                name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                                value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                class="form-control"
                                                placeholder="veya URL girin: https://example.com/footer-bg.jpg"
                                                style="flex: 1;">
                                            
                                            <?php if ($setting['setting_value']): ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                        alt="Footer Background Preview" 
                                                        id="footer_bg_preview"
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: block; object-fit: cover; width: 100%;"
                                                        onerror="this.style.display='none';">
                                                    <button 
                                                        type="button" 
                                                        onclick="clearFooterBg()"
                                                        class="btn btn-sm btn-danger"
                                                        style="margin-top: 10px; width: 100%;">
                                                        <i class="fas fa-times"></i> Temizle
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        id="footer_bg_preview"
                                                        alt="Footer Background Preview" 
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: none; object-fit: cover; width: 100%;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                <?php elseif ($key === 'page_hero_default_image'): ?>
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <div style="flex: 1;">
                                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                                    <i class="fas fa-upload"></i> Hero Varsayılan Resim Yükle
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="hero_bg_file"
                                                    name="hero_bg_file" 
                                                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                                    class="form-control"
                                                    onchange="previewHeroBgFile(this)">
                                                <small style="color: #666; display: block; margin-top: 5px;">
                                                    Maksimum 10MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <input 
                                                type="text" 
                                                id="setting_<?php echo htmlspecialchars($key); ?>"
                                                name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                                value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                class="form-control"
                                                placeholder="veya URL girin: https://example.com/hero.jpg"
                                                style="flex: 1;">
                                            
                                            <?php if ($setting['setting_value']): ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                        alt="Hero Background Preview" 
                                                        id="hero_bg_preview"
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: block; object-fit: cover; width: 100%;"
                                                        onerror="this.style.display='none';">
                                                    <button 
                                                        type="button" 
                                                        onclick="clearHeroBg()"
                                                        class="btn btn-sm btn-danger"
                                                        style="margin-top: 10px; width: 100%;">
                                                        <i class="fas fa-times"></i> Temizle
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        id="hero_bg_preview"
                                                        alt="Hero Background Preview" 
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: none; object-fit: cover; width: 100%;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                <?php elseif ($key === 'organization_chart_image'): ?>
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <!-- File Upload -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <div style="flex: 1;">
                                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                                    <i class="fas fa-upload"></i> Organizasyon Yapısı Resmi Yükle
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="org_chart_file"
                                                    name="org_chart_file" 
                                                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                                    class="form-control"
                                                    onchange="previewOrgChartFile(this)">
                                                <small style="color: #666; display: block; margin-top: 5px;">
                                                    Maksimum 10MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- URL Input -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <input 
                                                type="text" 
                                                id="setting_<?php echo htmlspecialchars($key); ?>"
                                                name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                                value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                class="form-control"
                                                placeholder="veya URL girin: https://example.com/org-chart.jpg"
                                                style="flex: 1;">
                                            
                                            <?php if ($setting['setting_value']): ?>
                                                <div style="width: 400px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                        alt="Organizasyon Yapısı Önizleme" 
                                                        id="org_chart_preview"
                                                        style="max-width: 100%; max-height: 400px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: block; object-fit: contain; width: 100%;"
                                                        onerror="this.style.display='none';">
                                                    <button 
                                                        type="button" 
                                                        onclick="clearOrgChartFile()" 
                                                        style="margin-top: 10px; padding: 8px 15px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
                                                        <i class="fas fa-trash"></i> Temizle
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div style="width: 400px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="" 
                                                        alt="Organizasyon Yapısı Önizleme" 
                                                        id="org_chart_preview"
                                                        style="max-width: 100%; max-height: 400px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: none; object-fit: contain; width: 100%;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                <?php elseif ($key === 'site_favicon'): ?>
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <!-- File Upload -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <div style="flex: 1;">
                                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                                    <i class="fas fa-upload"></i> Favicon Dosyası Yükle
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="favicon_file"
                                                    name="favicon_file" 
                                                    accept="image/x-icon,image/png,image/jpeg,image/svg+xml"
                                                    class="form-control"
                                                    onchange="previewFaviconFile(this)">
                                                <small style="color: #666; display: block; margin-top: 5px;">
                                                    Maksimum 2MB. Desteklenen formatlar: ICO, PNG, JPEG, SVG
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- URL Input -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <input 
                                                type="text" 
                                                id="setting_<?php echo htmlspecialchars($key); ?>"
                                                name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                                value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                class="form-control"
                                                placeholder="veya URL girin: https://example.com/favicon.ico"
                                                style="flex: 1;">
                                            
                                            <?php if ($setting['setting_value']): ?>
                                                <div style="width: 100px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                        alt="Favicon Preview" 
                                                        id="favicon_preview"
                                                        style="width: 64px; height: 64px; border: 2px solid #ddd; border-radius: 8px; padding: 5px; background: #f5f5f5; display: block;"
                                                        onerror="this.style.display='none';">
                                                    <button 
                                                        type="button" 
                                                        onclick="clearFavicon()"
                                                        class="btn btn-sm btn-danger"
                                                        style="margin-top: 10px; width: 100%;">
                                                        <i class="fas fa-times"></i> Temizle
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div style="width: 100px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        id="favicon_preview"
                                                        alt="Favicon Preview" 
                                                        style="width: 64px; height: 64px; border: 2px solid #ddd; border-radius: 8px; padding: 5px; background: #f5f5f5; display: none;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                <?php elseif ($key === 'slider_background_image'): ?>
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <!-- File Upload -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <div style="flex: 1;">
                                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                                    <i class="fas fa-upload"></i> Slider Arka Plan Resmi Yükle
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="slider_bg_file"
                                                    name="slider_bg_file" 
                                                    accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                                    class="form-control"
                                                    onchange="previewSliderBgFile(this)">
                                                <small style="color: #666; display: block; margin-top: 5px;">
                                                    Maksimum 10MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- URL Input -->
                                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                                            <input 
                                                type="text" 
                                                id="setting_<?php echo htmlspecialchars($key); ?>"
                                                name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                                value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                class="form-control"
                                                placeholder="veya URL girin: https://example.com/slider-bg.jpg"
                                                style="flex: 1;">
                                            
                                            <?php if ($setting['setting_value']): ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        src="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                                        alt="Slider Background Preview" 
                                                        id="slider_bg_preview"
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: block; object-fit: cover; width: 100%;"
                                                        onerror="this.style.display='none';">
                                                    <button 
                                                        type="button" 
                                                        onclick="clearSliderBg()"
                                                        class="btn btn-sm btn-danger"
                                                        style="margin-top: 10px; width: 100%;">
                                                        <i class="fas fa-times"></i> Temizle
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <div style="width: 300px;">
                                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                                    <img 
                                                        id="slider_bg_preview"
                                                        alt="Slider Background Preview" 
                                                        style="max-width: 300px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; display: none; object-fit: cover; width: 100%;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                <?php else: ?>
                                    <input 
                                        type="text" 
                                        id="setting_<?php echo htmlspecialchars($key); ?>"
                                        name="settings[<?php echo htmlspecialchars($key); ?>]" 
                                        value="<?php echo htmlspecialchars($setting['setting_value']); ?>" 
                                        class="form-control"
                                        <?php if (strpos($key, 'email') !== false): ?>
                                            type="email"
                                        <?php elseif (strpos($key, 'url') !== false || strpos($key, 'facebook') !== false || strpos($key, 'twitter') !== false || strpos($key, 'instagram') !== false || strpos($key, 'linkedin') !== false || strpos($key, 'youtube') !== false): ?>
                                            type="url"
                                            placeholder="https://..."
                                        <?php endif; ?>>
                                <?php endif; ?>
                                
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
                
                <div class="form-container">
                    <div class="form-group" style="text-align: center; padding-top: 20px; border-top: 2px solid #e0e0e0;">
                        <button type="submit" class="btn btn-success" style="padding: 12px 40px; font-size: 16px;">
                            <i class="fas fa-save"></i> Tüm Ayarları Kaydet
                        </button>
                        <a href="index.php" class="btn btn-primary" style="padding: 12px 40px; font-size: 16px; margin-left: 10px;">
                            <i class="fas fa-times"></i> İptal
                        </a>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <script>
        function rebuildAiIndex() {
            const status = document.getElementById('aiRebuildStatus');
            if (status) status.textContent = 'İndeks yenileniyor...';
            fetch('../api/ai-chat.php?rebuild=1')
                .then((res) => res.json())
                .then((data) => {
                    if (status) status.textContent = data.answer || 'İndeks yenilendi.';
                })
                .catch(() => {
                    if (status) status.textContent = 'İndeks yenileme başarısız.';
                });
        }
    </script>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Preview logo file before upload
        function previewLogoFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logo_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Preview favicon file before upload
        function previewFaviconFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('favicon_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Clear logo
        function clearLogo() {
            document.getElementById('setting_site_logo').value = '';
            document.getElementById('logo_file').value = '';
            const preview = document.getElementById('logo_preview');
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
        
        // Preview slider background file
        function previewSliderBgFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('slider_bg_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Clear slider background
        function clearSliderBg() {
            const settingInput = document.getElementById('setting_slider_background_image');
            const fileInput = document.getElementById('slider_bg_file');
            const preview = document.getElementById('slider_bg_preview');
            
            if (settingInput) {
                settingInput.value = '';
            }
            if (fileInput) {
                fileInput.value = '';
            }
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
        
        // Preview footer background file before upload
        function previewFooterBgFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('footer_bg_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function previewHeroBgFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('hero_bg_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Clear footer background
        function clearFooterBg() {
            const settingInput = document.getElementById('setting_footer_background_image');
            const fileInput = document.getElementById('footer_bg_file');
            const preview = document.getElementById('footer_bg_preview');
            
            if (settingInput) {
                settingInput.value = '';
            }
            if (fileInput) {
                fileInput.value = '';
            }
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }

        function clearHeroBg() {
            const settingInput = document.getElementById('setting_page_hero_default_image');
            const fileInput = document.getElementById('hero_bg_file');
            const preview = document.getElementById('hero_bg_preview');
            
            if (settingInput) {
                settingInput.value = '';
            }
            if (fileInput) {
                fileInput.value = '';
            }
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
        
        // Clear favicon
        function clearFavicon() {
            document.getElementById('setting_site_favicon').value = '';
            document.getElementById('favicon_file').value = '';
            const preview = document.getElementById('favicon_preview');
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
        
        // Preview organization chart file before upload
        function previewOrgChartFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('org_chart_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Clear organization chart
        function clearOrgChartFile() {
            const settingInput = document.getElementById('setting_organization_chart_image');
            const fileInput = document.getElementById('org_chart_file');
            const preview = document.getElementById('org_chart_preview');
            
            if (settingInput) {
                settingInput.value = '';
            }
            if (fileInput) {
                fileInput.value = '';
            }
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
        
        // Image preview for slider background URL input
        document.getElementById('setting_slider_background_image')?.addEventListener('input', function() {
            const preview = document.getElementById('slider_bg_preview');
            if (preview && this.value) {
                preview.src = this.value;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            }
        });
        
        // Image preview for footer background URL input
        document.getElementById('setting_footer_background_image')?.addEventListener('input', function() {
            const preview = document.getElementById('footer_bg_preview');
            if (preview && this.value) {
                preview.src = this.value;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            }
        });

        document.getElementById('setting_page_hero_default_image')?.addEventListener('input', function() {
            const preview = document.getElementById('hero_bg_preview');
            if (preview && this.value) {
                preview.src = this.value;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            }
        });
        
        // Image preview for URL inputs
        document.getElementById('setting_site_logo')?.addEventListener('input', function() {
            const preview = document.getElementById('logo_preview');
            if (preview && this.value) {
                preview.src = this.value;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            }
        });
        
        document.getElementById('setting_site_favicon')?.addEventListener('input', function() {
            const preview = document.getElementById('favicon_preview');
            if (preview && this.value) {
                preview.src = this.value;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            }
        });
        
        // Image preview for organization chart URL input
        document.getElementById('setting_organization_chart_image')?.addEventListener('input', function() {
            const preview = document.getElementById('org_chart_preview');
            if (preview && this.value) {
                preview.src = this.value;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            }
        });
    </script>
</body>
</html>
