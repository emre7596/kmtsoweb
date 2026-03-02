<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$message = '';
$messageType = '';

// Get current president info
$stmt = $pdo->query("SELECT * FROM president ORDER BY id DESC LIMIT 1");
$president = $stmt->fetch();

if (!$president) {
    $president = [
        'name_tr' => '',
        'name_en' => '',
        'title_tr' => '',
        'title_en' => '',
        'image_url' => '',
        'message_tr' => '',
        'message_en' => ''
    ];
}

// Handle file upload for president image
$uploadedImageUrl = '';
if (isset($_FILES['president_image']) && $_FILES['president_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/president/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['president_image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'president_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/president/' . $newFileName;
        } else {
            $message = 'Resim yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz dosya formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)';
        $messageType = 'error';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Use uploaded image if available, otherwise use URL input
    $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
    
    if ($president['id'] ?? null) {
        $stmt = $pdo->prepare("UPDATE president SET name_tr = :name_tr, name_en = :name_en, title_tr = :title_tr, title_en = :title_en, image_url = :image_url, message_tr = :message_tr, message_en = :message_en WHERE id = :id");
        $stmt->execute([
            ':id' => $president['id'],
            ':name_tr' => $_POST['name_tr'],
            ':name_en' => $_POST['name_en'],
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':image_url' => $imageUrl,
            ':message_tr' => $_POST['message_tr'] ?? '',
            ':message_en' => $_POST['message_en'] ?? ''
        ]);
        $message = 'Başkan bilgileri başarıyla güncellendi.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO president (name_tr, name_en, title_tr, title_en, image_url, message_tr, message_en) VALUES (:name_tr, :name_en, :title_tr, :title_en, :image_url, :message_tr, :message_en)");
        $stmt->execute([
            ':name_tr' => $_POST['name_tr'],
            ':name_en' => $_POST['name_en'],
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':image_url' => $imageUrl,
            ':message_tr' => $_POST['message_tr'] ?? '',
            ':message_en' => $_POST['message_en'] ?? ''
        ]);
        $message = 'Başkan bilgileri başarıyla eklendi.';
    }
    $messageType = 'success';
    
    // Reload president data
    $stmt = $pdo->query("SELECT * FROM president ORDER BY id DESC LIMIT 1");
    $president = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Başkan Bilgileri - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Başkan Bilgileri</h1>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Ad Soyad (Türkçe) *</label>
                            <input type="text" name="name_tr" value="<?php echo htmlspecialchars($president['name_tr']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Ad Soyad (English) *</label>
                            <input type="text" name="name_en" value="<?php echo htmlspecialchars($president['name_en']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Ünvan (Türkçe) *</label>
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($president['title_tr']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Ünvan (English) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($president['title_en']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                            <i class="fas fa-upload"></i> Başkan Resmi Yükle
                        </label>
                        <input 
                            type="file" 
                            id="president_image"
                            name="president_image" 
                            accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                            class="form-control"
                            onchange="previewPresidentImage(this)">
                        <small style="color: #666; display: block; margin-top: 5px;">
                            Maksimum 5MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label>veya Resim URL</label>
                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                            <input 
                                type="text" 
                                name="image_url" 
                                id="president_image_url"
                                value="<?php echo htmlspecialchars($president['image_url']); ?>" 
                                placeholder="https://example.com/image.jpg veya /uploads/image.jpg"
                                class="form-control"
                                style="flex: 1;"
                                oninput="updatePresidentPreview(this.value)">
                            
                            <div style="width: 250px;">
                                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                <img 
                                    id="president_image_preview"
                                    src="<?php echo !empty($president['image_url']) ? htmlspecialchars($president['image_url']) : ''; ?>" 
                                    alt="Başkan Preview" 
                                    style="max-width: 250px; max-height: 300px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; <?php echo empty($president['image_url']) ? 'display: none;' : 'display: block;'; ?>"
                                    onerror="this.style.display='none';">
                                <button 
                                    type="button" 
                                    onclick="clearPresidentImage()"
                                    class="btn btn-sm btn-danger"
                                    style="margin-top: 10px; width: 100%;">
                                    <i class="fas fa-times"></i> Temizle
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Mesaj (Türkçe)</label>
                        <textarea name="message_tr"><?php echo htmlspecialchars($president['message_tr']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Mesaj (English)</label>
                        <textarea name="message_en"><?php echo htmlspecialchars($president['message_en']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">Kaydet</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Preview president image file before upload
        function previewPresidentImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('president_image_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    // Clear URL input when file is selected
                    document.getElementById('president_image_url').value = '';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Update preview when URL is entered
        function updatePresidentPreview(url) {
            const preview = document.getElementById('president_image_preview');
            if (preview && url) {
                preview.src = url;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            } else if (preview && !url) {
                preview.style.display = 'none';
            }
        }
        
        // Clear president image
        function clearPresidentImage() {
            document.getElementById('president_image_url').value = '';
            document.getElementById('president_image').value = '';
            const preview = document.getElementById('president_image_preview');
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>

