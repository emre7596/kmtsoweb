<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Handle file upload for slider image
$uploadedImageUrl = '';
if (isset($_FILES['slider_image']) && $_FILES['slider_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/sliders/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $file = $_FILES['slider_image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'slider_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/sliders/' . $newFileName;
        } else {
            $message = 'Resim yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz dosya formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 10MB)';
        $messageType = 'error';
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM sliders WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Slider başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        // Use uploaded image if available, otherwise use URL input
        $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
        
        $data = [
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':description_tr' => $_POST['description_tr'] ?? '',
            ':description_en' => $_POST['description_en'] ?? '',
            ':image_url' => $imageUrl,
            ':link_url' => $_POST['link_url'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE sliders SET title_tr = :title_tr, title_en = :title_en, description_tr = :description_tr, description_en = :description_en, image_url = :image_url, link_url = :link_url, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Slider başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO sliders (title_tr, title_en, description_tr, description_en, image_url, link_url, sort_order, status) VALUES (:title_tr, :title_en, :description_tr, :description_en, :image_url, :link_url, :sort_order, :status)");
            $message = 'Slider başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get slider item for edit
$sliderItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM sliders WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $sliderItem = $stmt->fetch();
    if (!$sliderItem) {
        $action = 'list';
    }
}

// Get all sliders for list
$slidersList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM sliders ORDER BY sort_order ASC, id DESC");
    $slidersList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sliderlar - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Sliderlar Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Slider Ekle</a>
                <?php else: ?>
                    <a href="sliders.php" class="btn btn-primary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Başlık (TR)</th>
                                <th>Resim</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($slidersList)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px;">Henüz slider bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($slidersList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td>
                                            <?php if ($item['image_url']): ?>
                                                <?php 
                                                $imageUrl = $item['image_url'];
                                                // If relative path, make it absolute
                                                if (strpos($imageUrl, 'http') !== 0 && strpos($imageUrl, '/') !== 0) {
                                                    $imageUrl = '../' . $imageUrl;
                                                } elseif (strpos($imageUrl, 'uploads/') === 0) {
                                                    $imageUrl = '../' . $imageUrl;
                                                }
                                                ?>
                                                <img src="<?php echo htmlspecialchars($imageUrl); ?>" alt="" style="width: 100px; height: 60px; object-fit: cover; border-radius: 4px;" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%2260%22%3E%3Crect fill=%22%23ddd%22 width=%22100%22 height=%2260%22/%3E%3Ctext fill=%22%23999%22 font-size=%2212%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22%3EResim+Yok%3C/text%3E%3C/svg%3E'; this.onerror=null;">
                                            <?php else: ?>
                                                <span style="color: #999;">Resim yok</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $item['sort_order']; ?></td>
                                        <td>
                                            <span style="color: <?php echo $item['status'] === 'active' ? 'green' : 'red'; ?>">
                                                <?php echo $item['status'] === 'active' ? 'Aktif' : 'Pasif'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons-table">
                                                <a href="?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">Düzenle</a>
                                                <form method="POST" style="display: inline;" onsubmit="return confirmDelete();">
                                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" name="delete" class="btn btn-sm btn-danger">Sil</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="form-container">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Başlık (Türkçe) *</label>
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($sliderItem['title_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (English) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($sliderItem['title_en'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Açıklama (Türkçe)</label>
                            <textarea name="description_tr"><?php echo htmlspecialchars($sliderItem['description_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Açıklama (English)</label>
                            <textarea name="description_en"><?php echo htmlspecialchars($sliderItem['description_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                <i class="fas fa-upload"></i> Slider Resmi Yükle
                            </label>
                            <input 
                                type="file" 
                                id="slider_image"
                                name="slider_image" 
                                accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                class="form-control"
                                onchange="previewSliderImage(this)">
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Maksimum 10MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label>veya Resim URL</label>
                            <div style="display: flex; gap: 15px; align-items: flex-start;">
                                <input 
                                    type="text" 
                                    name="image_url" 
                                    id="slider_image_url"
                                    value="<?php echo htmlspecialchars($sliderItem['image_url'] ?? ''); ?>" 
                                    placeholder="https://example.com/image.jpg veya /uploads/image.jpg"
                                    class="form-control"
                                    style="flex: 1;"
                                    oninput="updateSliderPreview(this.value)">
                                
                                <div style="width: 250px;">
                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                    <img 
                                        id="slider_image_preview"
                                        src="<?php echo !empty($sliderItem['image_url']) ? htmlspecialchars($sliderItem['image_url']) : ''; ?>" 
                                        alt="Slider Preview" 
                                        style="max-width: 250px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; <?php echo empty($sliderItem['image_url']) ? 'display: none;' : 'display: block;'; ?>"
                                        onerror="this.style.display='none';">
                                    <button 
                                        type="button" 
                                        onclick="clearSliderImage()"
                                        class="btn btn-sm btn-danger"
                                        style="margin-top: 10px; width: 100%;">
                                        <i class="fas fa-times"></i> Temizle
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Link URL</label>
                            <input type="text" name="link_url" value="<?php echo htmlspecialchars($sliderItem['link_url'] ?? ''); ?>" placeholder="https://example.com">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Sıra</label>
                                <input type="number" name="sort_order" value="<?php echo $sliderItem['sort_order'] ?? 0; ?>" min="0">
                            </div>
                            
                            <div class="form-group">
                                <label>Durum</label>
                                <select name="status">
                                    <option value="active" <?php echo ($sliderItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="inactive" <?php echo ($sliderItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                            <a href="sliders.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Preview slider image file before upload
        function previewSliderImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('slider_image_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    // Clear URL input when file is selected
                    document.getElementById('slider_image_url').value = '';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Update preview when URL is entered
        function updateSliderPreview(url) {
            const preview = document.getElementById('slider_image_preview');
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
        
        // Clear slider image
        function clearSliderImage() {
            document.getElementById('slider_image_url').value = '';
            document.getElementById('slider_image').value = '';
            const preview = document.getElementById('slider_image_preview');
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>

