<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();

// Check if table exists, if not create it
try {
    $pdo->query("SELECT 1 FROM former_presidents LIMIT 1");
} catch (PDOException $e) {
    // Table doesn't exist, create it
    $createTableSQL = "
    CREATE TABLE IF NOT EXISTS former_presidents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name_tr VARCHAR(100) NOT NULL,
        name_en VARCHAR(100) NOT NULL,
        position_tr VARCHAR(100) DEFAULT 'Yönetim Kurulu Başkanı',
        position_en VARCHAR(100) DEFAULT 'Board of Directors President',
        period_tr VARCHAR(100) NOT NULL,
        period_en VARCHAR(100) NOT NULL,
        image_url VARCHAR(255) DEFAULT NULL,
        sort_order INT DEFAULT 0,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $pdo->exec($createTableSQL);
    
    // Insert default data (only if table is empty)
    $checkStmt = $pdo->query("SELECT COUNT(*) as count FROM former_presidents");
    $count = $checkStmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($count == 0) {
        $insertSQL = "
        INSERT INTO former_presidents (name_tr, name_en, position_tr, position_en, period_tr, period_en, sort_order, status) VALUES
        ('Şahin BALCIOĞLU', 'Şahin BALCIOĞLU', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2020-2022', '2020-2022', 1, 'active'),
        ('Serdar ZABUN', 'Serdar ZABUN', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2016-2020', '2016-2020', 2, 'active'),
        ('Kemal KARAKÜÇÜK', 'Kemal KARAKÜÇÜK', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2011-2013 / 2013-2016', '2011-2013 / 2013-2016', 3, 'active'),
        ('Mehmet BALDUK', 'Mehmet BALDUK', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1995-1999 / 1999-2005 / 2005-2009 / 2009-2011', '1995-1999 / 1999-2005 / 2005-2009 / 2009-2011', 4, 'active'),
        ('Ahmet EVLİYA', 'Ahmet EVLİYA', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1981-1984 / 1987-1992 / 1992-1995', '1981-1984 / 1987-1992 / 1992-1995', 5, 'active'),
        ('Yılmaz TEMİZKAN', 'Yılmaz TEMİZKAN', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1984-1987', '1984-1987', 6, 'active');
        ";
        $pdo->exec($insertSQL);
    }
}

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Handle file upload for president image
$uploadedImageUrl = '';
if (isset($_FILES['president_image']) && $_FILES['president_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/former-presidents/';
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
            $uploadedImageUrl = 'uploads/former-presidents/' . $newFileName;
        } else {
            $message = 'Resim yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz dosya formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)';
        $messageType = 'error';
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_president']) || isset($_POST['update_president'])) {
        $nameTr = $_POST['name_tr'] ?? '';
        $nameEn = $_POST['name_en'] ?? '';
        $positionTr = $_POST['position_tr'] ?? 'Yönetim Kurulu Başkanı';
        $positionEn = $_POST['position_en'] ?? 'Board of Directors President';
        $periodTr = $_POST['period_tr'] ?? '';
        $periodEn = $_POST['period_en'] ?? '';
        $imageUrl = !empty($uploadedImageUrl) ? $uploadedImageUrl : ($_POST['image_url'] ?? '');
        $sortOrder = intval($_POST['sort_order'] ?? 0);
        $status = $_POST['status'] ?? 'active';
        
        if (empty($nameTr) || empty($nameEn) || empty($periodTr) || empty($periodEn)) {
            $message = 'Tüm alanlar doldurulmalıdır!';
            $messageType = 'error';
        } else {
            try {
                if (isset($_POST['update_president']) && $id) {
                    // Update existing
                    $stmt = $pdo->prepare("
                        UPDATE former_presidents 
                        SET name_tr = ?, name_en = ?, position_tr = ?, position_en = ?, 
                            period_tr = ?, period_en = ?, image_url = ?, sort_order = ?, status = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$nameTr, $nameEn, $positionTr, $positionEn, $periodTr, $periodEn, $imageUrl, $sortOrder, $status, $id]);
                    $message = 'Başkan bilgileri güncellendi!';
                    $messageType = 'success';
                } else {
                    // Insert new
                    $stmt = $pdo->prepare("
                        INSERT INTO former_presidents (name_tr, name_en, position_tr, position_en, period_tr, period_en, image_url, sort_order, status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$nameTr, $nameEn, $positionTr, $positionEn, $periodTr, $periodEn, $imageUrl, $sortOrder, $status]);
                    $message = 'Yeni başkan eklendi!';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Hata: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['delete_president']) && $id) {
        try {
            $stmt = $pdo->prepare("DELETE FROM former_presidents WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Başkan silindi!';
            $messageType = 'success';
            $action = 'list';
            $id = null;
        } catch (Exception $e) {
            $message = 'Hata: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

// Get president data for editing
$presidentData = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM former_presidents WHERE id = ?");
    $stmt->execute([$id]);
    $presidentData = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$presidentData) {
        $message = 'Başkan bulunamadı!';
        $messageType = 'error';
        $action = 'list';
    }
}

// Get all presidents for list
$presidents = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM former_presidents ORDER BY sort_order ASC, id DESC");
    $presidents = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eski Başkanlar Yönetimi - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Eski Başkanlar Yönetimi</h1>
                <?php if ($action === 'edit'): ?>
                    <a href="former-presidents.php" class="btn btn-primary">Listeye Dön</a>
                <?php else: ?>
                    <a href="?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Yeni Başkan Ekle
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sıra</th>
                                <th>Resim</th>
                                <th>Ad (TR)</th>
                                <th>Ad (EN)</th>
                                <th>Görev Süresi (TR)</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($presidents)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">
                                        Henüz başkan eklenmemiş.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($presidents as $president): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($president['sort_order']); ?></td>
                                        <td>
                                            <?php if (!empty($president['image_url'])): ?>
                                                <img src="../<?php echo htmlspecialchars($president['image_url']); ?>" 
                                                     alt="<?php echo htmlspecialchars($president['name_tr']); ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; background: #1a4d7a; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                    <?php 
                                                    $nameParts = explode(' ', $president['name_tr']);
                                                    $initials = '';
                                                    if (count($nameParts) >= 2) {
                                                        $initials = mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[1], 0, 1);
                                                    } else {
                                                        $initials = mb_substr($president['name_tr'], 0, 2);
                                                    }
                                                    echo strtoupper($initials);
                                                    ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($president['name_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($president['name_en']); ?></td>
                                        <td><?php echo htmlspecialchars($president['period_tr']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $president['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo $president['status'] === 'active' ? 'Aktif' : 'Pasif'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?action=edit&id=<?php echo $president['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Düzenle
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Bu başkanı silmek istediğinize emin misiniz?');">
                                                <input type="hidden" name="delete_president" value="1">
                                                <input type="hidden" name="id" value="<?php echo $president['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Sil
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($action === 'add' || $action === 'edit'): ?>
                <form method="POST" enctype="multipart/form-data" class="form-container">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="update_president" value="1">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <?php else: ?>
                        <input type="hidden" name="add_president" value="1">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name_tr">Ad Soyad (Türkçe) *</label>
                            <input type="text" id="name_tr" name="name_tr" 
                                   value="<?php echo htmlspecialchars($presidentData['name_tr'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="name_en">Ad Soyad (İngilizce) *</label>
                            <input type="text" id="name_en" name="name_en" 
                                   value="<?php echo htmlspecialchars($presidentData['name_en'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="position_tr">Görevi (Türkçe)</label>
                            <input type="text" id="position_tr" name="position_tr" 
                                   value="<?php echo htmlspecialchars($presidentData['position_tr'] ?? 'Yönetim Kurulu Başkanı'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="position_en">Görevi (İngilizce)</label>
                            <input type="text" id="position_en" name="position_en" 
                                   value="<?php echo htmlspecialchars($presidentData['position_en'] ?? 'Board of Directors President'); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="period_tr">Görev Süresi (Türkçe) *</label>
                            <input type="text" id="period_tr" name="period_tr" 
                                   value="<?php echo htmlspecialchars($presidentData['period_tr'] ?? ''); ?>" 
                                   placeholder="Örn: 2020-2022 veya 2011-2013 / 2013-2016" required>
                        </div>
                        <div class="form-group">
                            <label for="period_en">Görev Süresi (İngilizce) *</label>
                            <input type="text" id="period_en" name="period_en" 
                                   value="<?php echo htmlspecialchars($presidentData['period_en'] ?? ''); ?>" 
                                   placeholder="Örn: 2020-2022 or 2011-2013 / 2013-2016" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="president_image">Resim</label>
                            <input type="file" id="president_image" name="president_image" accept="image/*">
                            <?php if (!empty($presidentData['image_url'])): ?>
                                <div style="margin-top: 10px;">
                                    <img src="../<?php echo htmlspecialchars($presidentData['image_url']); ?>" 
                                         alt="Mevcut resim" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                                    <br>
                                    <small>Mevcut resim. Yeni resim yüklerseniz bu değiştirilecektir.</small>
                                </div>
                            <?php endif; ?>
                            <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($presidentData['image_url'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="sort_order">Sıralama</label>
                            <input type="number" id="sort_order" name="sort_order" 
                                   value="<?php echo htmlspecialchars($presidentData['sort_order'] ?? 0); ?>" min="0">
                            <small>Sıralama numarası (küçükten büyüğe)</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Durum</label>
                        <select id="status" name="status">
                            <option value="active" <?php echo ($presidentData['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="inactive" <?php echo ($presidentData['status'] ?? 'active') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Kaydet
                        </button>
                        <a href="former-presidents.php" class="btn btn-secondary">İptal</a>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

