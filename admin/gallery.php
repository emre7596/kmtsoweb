<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Handle file uploads
$uploadedImageUrl = '';

// Handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/gallery/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'geographical_product_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/gallery/' . $newFileName;
        } else {
            $message = 'Resim yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz resim formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)';
        $messageType = 'error';
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Ürün başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        // Use uploaded image if available, otherwise use URL input
        $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
        
        $data = [
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':image_url' => $imageUrl,
            ':description_tr' => $_POST['description_tr'] ?? '',
            ':description_en' => $_POST['description_en'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE gallery SET title_tr = :title_tr, title_en = :title_en, image_url = :image_url, description_tr = :description_tr, description_en = :description_en, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Ürün başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO gallery (title_tr, title_en, image_url, description_tr, description_en, sort_order, status) VALUES (:title_tr, :title_en, :image_url, :description_tr, :description_en, :sort_order, :status)");
            $message = 'Ürün başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get gallery item for edit
$galleryItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM gallery WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $galleryItem = $stmt->fetch();
    if (!$galleryItem) {
        $action = 'list';
    }
}

// Get all gallery items for list
$galleryList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM gallery ORDER BY sort_order ASC, id ASC");
    $galleryList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coğrafi İşaretli Ürünler - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Coğrafi İşaretli Ürünler Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Ürün Ekle</a>
                <?php else: ?>
                    <a href="gallery.php" class="btn btn-primary">Listeye Dön</a>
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
                                <th>Resim</th>
                                <th>Başlık (TR)</th>
                                <th>Başlık (EN)</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($galleryList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">Henüz ürün bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($galleryList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td>
                                            <?php if ($item['image_url']): ?>
                                                <img src="../<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title_tr']); ?>" style="max-width: 80px; max-height: 50px; object-fit: contain;">
                                            <?php else: ?>
                                                <span style="color: #999;">Resim yok</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($item['title_en']); ?></td>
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
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($galleryItem['title_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (İngilizce) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($galleryItem['title_en'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Ürün Resmi</label>
                            <div style="display: flex; gap: 20px; align-items: flex-start;">
                                <div style="flex: 1;">
                                    <input type="file" name="image" accept="image/*" onchange="previewImage(this)">
                                    <small style="display: block; margin-top: 5px; color: #666;">JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)</small>
                                    <input type="text" name="image_url" value="<?php echo htmlspecialchars($galleryItem['image_url'] ?? ''); ?>" placeholder="veya Resim URL'si" style="margin-top: 10px;">
                                </div>
                                
                                <div style="width: 200px;">
                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                    <img 
                                        id="image_preview"
                                        src="<?php echo !empty($galleryItem['image_url']) ? '../' . htmlspecialchars($galleryItem['image_url']) : ''; ?>" 
                                        alt="Image Preview" 
                                        style="max-width: 200px; max-height: 120px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; <?php echo empty($galleryItem['image_url']) ? 'display: none;' : 'display: block;'; ?>"
                                        onerror="this.style.display='none';">
                                    <button 
                                        type="button" 
                                        onclick="clearImage()"
                                        class="btn btn-sm btn-danger"
                                        style="margin-top: 10px; width: 100%;">
                                        <i class="fas fa-times"></i> Temizle
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Açıklama (Türkçe)</label>
                            <textarea name="description_tr" rows="3"><?php echo htmlspecialchars($galleryItem['description_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Açıklama (İngilizce)</label>
                            <textarea name="description_en" rows="3"><?php echo htmlspecialchars($galleryItem['description_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Sıra</label>
                            <input type="number" name="sort_order" value="<?php echo $galleryItem['sort_order'] ?? 0; ?>" min="0">
                        </div>
                        
                        <div class="form-group">
                            <label>Durum</label>
                            <select name="status">
                                <option value="active" <?php echo ($galleryItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="inactive" <?php echo ($galleryItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="save" class="btn btn-primary">Kaydet</button>
                            <a href="gallery.php" class="btn btn-secondary">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('image_preview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function clearImage() {
            document.querySelector('input[name="image"]').value = '';
            document.querySelector('input[name="image_url"]').value = '';
            document.getElementById('image_preview').style.display = 'none';
        }
        
        function confirmDelete() {
            return confirm('Bu ürünü silmek istediğinize emin misiniz?');
        }
    </script>
</body>
</html>





