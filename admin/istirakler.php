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
$uploadedLogoUrl = '';

// Handle logo upload
if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/istirakler/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['logo'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'istirak_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedLogoUrl = 'uploads/istirakler/' . $newFileName;
        } else {
            $message = 'Logo yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz logo formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)';
        $messageType = 'error';
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM istirakler WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'İştirak başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        // Use uploaded logo if available, otherwise use URL input
        $logoUrl = $uploadedLogoUrl ?: ($_POST['logo_url'] ?? '');
        
        $data = [
            ':name' => $_POST['name'],
            ':logo_url' => $logoUrl,
            ':website_url' => $_POST['website_url'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE istirakler SET name = :name, logo_url = :logo_url, website_url = :website_url, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'İştirak başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO istirakler (name, logo_url, website_url, sort_order, status) VALUES (:name, :logo_url, :website_url, :sort_order, :status)");
            $message = 'İştirak başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get istirak item for edit
$istirakItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM istirakler WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $istirakItem = $stmt->fetch();
    if (!$istirakItem) {
        $action = 'list';
    }
}

// Get all istirakler for list
$istiraklerList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM istirakler ORDER BY sort_order ASC, id ASC");
    $istiraklerList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İştirakler - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>İştirakler Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni İştirak Ekle</a>
                <?php else: ?>
                    <a href="istirakler.php" class="btn btn-primary">Listeye Dön</a>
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
                                <th>Logo</th>
                                <th>İsim</th>
                                <th>Website</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($istiraklerList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">Henüz iştirak bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($istiraklerList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td>
                                            <?php if ($item['logo_url']): ?>
                                                <img src="../<?php echo htmlspecialchars($item['logo_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="max-width: 80px; max-height: 50px; object-fit: contain;">
                                            <?php else: ?>
                                                <span style="color: #999;">Logo yok</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td>
                                            <?php if ($item['website_url']): ?>
                                                <a href="<?php echo htmlspecialchars($item['website_url']); ?>" target="_blank" style="color: var(--primary);">
                                                    <i class="fas fa-external-link-alt"></i> <?php echo htmlspecialchars($item['website_url']); ?>
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #999;">-</span>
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
                            <label>İştirak İsmi *</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($istirakItem['name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Logo</label>
                            <div style="display: flex; gap: 20px; align-items: flex-start;">
                                <div style="flex: 1;">
                                    <input type="file" name="logo" accept="image/*" onchange="previewLogo(this)">
                                    <small style="display: block; margin-top: 5px; color: #666;">JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)</small>
                                    <input type="text" name="logo_url" value="<?php echo htmlspecialchars($istirakItem['logo_url'] ?? ''); ?>" placeholder="veya Logo URL'si" style="margin-top: 10px;">
                                </div>
                                
                                <div style="width: 200px;">
                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                    <img 
                                        id="logo_preview"
                                        src="<?php echo !empty($istirakItem['logo_url']) ? '../' . htmlspecialchars($istirakItem['logo_url']) : ''; ?>" 
                                        alt="Logo Preview" 
                                        style="max-width: 200px; max-height: 120px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; <?php echo empty($istirakItem['logo_url']) ? 'display: none;' : 'display: block;'; ?>"
                                        onerror="this.style.display='none';">
                                    <button 
                                        type="button" 
                                        onclick="clearLogo()"
                                        class="btn btn-sm btn-danger"
                                        style="margin-top: 10px; width: 100%;">
                                        <i class="fas fa-times"></i> Temizle
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Website URL</label>
                            <input type="url" name="website_url" value="<?php echo htmlspecialchars($istirakItem['website_url'] ?? ''); ?>" placeholder="https://example.com">
                        </div>
                        
                        <div class="form-group">
                            <label>Sıra</label>
                            <input type="number" name="sort_order" value="<?php echo $istirakItem['sort_order'] ?? 0; ?>" min="0">
                        </div>
                        
                        <div class="form-group">
                            <label>Durum</label>
                            <select name="status">
                                <option value="active" <?php echo ($istirakItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="inactive" <?php echo ($istirakItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="save" class="btn btn-primary">Kaydet</button>
                            <a href="istirakler.php" class="btn btn-secondary">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logo_preview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function clearLogo() {
            document.querySelector('input[name="logo"]').value = '';
            document.querySelector('input[name="logo_url"]').value = '';
            document.getElementById('logo_preview').style.display = 'none';
        }
        
        function confirmDelete() {
            return confirm('Bu iştirakı silmek istediğinize emin misiniz?');
        }
    </script>
</body>
</html>





