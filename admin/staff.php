<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Handle file upload for staff image
$uploadedImageUrl = '';
if (isset($_FILES['staff_image']) && $_FILES['staff_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/staff/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['staff_image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'staff_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/staff/' . $newFileName;
        } else {
            $message = 'Resim yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz dosya formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)';
        $messageType = 'error';
    }
}

// Handle AJAX update order request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'update_order') {
    header('Content-Type: application/json');
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        if (isset($input['staff']) && is_array($input['staff'])) {
            $pdo->beginTransaction();
            foreach ($input['staff'] as $staff) {
                $stmt = $pdo->prepare("UPDATE staff SET sort_order = :sort_order, parent_id = :parent_id, level = :level WHERE id = :id");
                $stmt->execute([
                    ':sort_order' => $staff['sort_order'],
                    ':parent_id' => $staff['parent_id'] ?? null,
                    ':level' => $staff['level'] ?? 0,
                    ':id' => $staff['id']
                ]);
            }
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Sıralama güncellendi']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        // Get image URL to delete file
        $stmt = $pdo->prepare("SELECT image_url FROM staff WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $staffMember = $stmt->fetch();
        
        if ($staffMember && $staffMember['image_url']) {
            $filePath = '../' . $staffMember['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        // Check if this staff has children
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM staff WHERE parent_id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $hasChildren = $stmt->fetch()['count'] > 0;
        
        if ($hasChildren) {
            // Move children to parent's parent or set to null
            $stmt = $pdo->prepare("SELECT parent_id FROM staff WHERE id = :id");
            $stmt->execute([':id' => $_POST['id']]);
            $currentParent = $stmt->fetch();
            $newParentId = $currentParent ? $currentParent['parent_id'] : null;
            
            $stmt = $pdo->prepare("UPDATE staff SET parent_id = :new_parent_id, level = level - 1 WHERE parent_id = :id");
            $stmt->execute([':new_parent_id' => $newParentId, ':id' => $_POST['id']]);
        }
        
        $stmt = $pdo->prepare("DELETE FROM staff WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Personel başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
        
        $parentId = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;
        $level = 0;
        if ($parentId) {
            $stmt = $pdo->prepare("SELECT level FROM staff WHERE id = :id");
            $stmt->execute([':id' => $parentId]);
            $parent = $stmt->fetch();
            $level = $parent ? ($parent['level'] + 1) : 0;
        }
        
        $data = [
            ':name_tr' => $_POST['name_tr'],
            ':name_en' => $_POST['name_en'],
            ':position_tr' => $_POST['position_tr'],
            ':position_en' => $_POST['position_en'],
            ':department_tr' => $_POST['department_tr'] ?? '',
            ':department_en' => $_POST['department_en'] ?? '',
            ':parent_id' => $parentId,
            ':level' => $level,
            ':image_url' => $imageUrl,
            ':bio_tr' => $_POST['bio_tr'] ?? '',
            ':bio_en' => $_POST['bio_en'] ?? '',
            ':email' => $_POST['email'] ?? '',
            ':phone' => $_POST['phone'] ?? '',
            ':phone2' => $_POST['phone2'] ?? '',
            ':extension' => $_POST['extension'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            // Update existing staff
            if ($imageUrl) {
                // Delete old image if new one is uploaded
                $stmt = $pdo->prepare("SELECT image_url FROM staff WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $oldStaff = $stmt->fetch();
                if ($oldStaff && $oldStaff['image_url'] && $oldStaff['image_url'] !== $imageUrl) {
                    $oldFilePath = '../' . $oldStaff['image_url'];
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            } else {
                // Keep existing image
                $stmt = $pdo->prepare("SELECT image_url FROM staff WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $oldStaff = $stmt->fetch();
                $data[':image_url'] = $oldStaff['image_url'] ?? '';
            }
            
            // Prevent circular reference
            if ($parentId == $id) {
                $data[':parent_id'] = null;
                $data[':level'] = 0;
            }
            
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE staff SET name_tr = :name_tr, name_en = :name_en, position_tr = :position_tr, position_en = :position_en, department_tr = :department_tr, department_en = :department_en, parent_id = :parent_id, level = :level, image_url = :image_url, bio_tr = :bio_tr, bio_en = :bio_en, email = :email, phone = :phone, phone2 = :phone2, extension = :extension, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Personel başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO staff (name_tr, name_en, position_tr, position_en, department_tr, department_en, parent_id, level, image_url, bio_tr, bio_en, email, phone, phone2, extension, sort_order, status) VALUES (:name_tr, :name_en, :position_tr, :position_en, :department_tr, :department_en, :parent_id, :level, :image_url, :bio_tr, :bio_en, :email, :phone, :phone2, :extension, :sort_order, :status)");
            $message = 'Personel başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        
        // Update children levels if parent changed
        if ($id && isset($data[':parent_id'])) {
            $stmt = $pdo->prepare("UPDATE staff SET level = level + 1 WHERE parent_id = :id");
            $stmt->execute([':id' => $id]);
        }
        
        $messageType = 'success';
        $action = 'list';
    }
}

// Get staff for edit
$staffMember = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM staff WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $staffMember = $stmt->fetch();
    if (!$staffMember) {
        $action = 'list';
    }
}

// Get all staff for list - organize by position
$generalSecretary = null;
$deputySecretaries = [];
$otherStaff = [];

if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM staff WHERE status = 'active' ORDER BY sort_order ASC, id ASC");
    $allStaff = $stmt->fetchAll();
    
    // Categorize staff
    foreach ($allStaff as $member) {
        $position = strtolower($member['position_tr'] ?? '');
        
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
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personel Yönetimi - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <style>
        .staff-layout {
            margin-top: 20px;
        }
        
        /* Genel Sekreter - Tek, Ortalanmış */
        .general-secretary-section {
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
        }
        
        /* Genel Sekreter Yardımcıları - İki Kişi Yan Yana */
        .deputy-secretaries-section {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        
        /* Diğer Personel - Grid (3 sütun) */
        .other-staff-section {
            margin-top: 40px;
        }
        
        .staff-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        
        .staff-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            cursor: move;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .staff-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            border-color: var(--primary-color);
        }
        
        .staff-card.general-secretary {
            max-width: 400px;
            border-width: 3px;
            border-color: var(--primary-color);
            background: linear-gradient(135deg, #fff 0%, #f0f7ff 100%);
        }
        
        .staff-card.deputy-secretary {
            max-width: 350px;
            border-color: #64b5f6;
            background: linear-gradient(135deg, #fff 0%, #e3f2fd 100%);
        }
        
        .staff-card .drag-handle {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #999;
            cursor: grab;
            font-size: 18px;
            opacity: 0.5;
            transition: opacity 0.2s;
        }
        
        .staff-card:hover .drag-handle {
            opacity: 1;
        }
        
        .staff-card .drag-handle:active {
            cursor: grabbing;
        }
        
        .staff-card .staff-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            background: #e0e0e0;
            border: 3px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .staff-card.general-secretary .staff-image {
            width: 120px;
            height: 120px;
            border-color: var(--primary-color);
        }
        
        .staff-card .staff-name {
            font-weight: 700;
            font-size: 18px;
            color: var(--primary-color);
            margin-bottom: 8px;
            text-align: center;
        }
        
        .staff-card.general-secretary .staff-name {
            font-size: 20px;
        }
        
        .staff-card .staff-position {
            font-size: 14px;
            color: #666;
            font-weight: 600;
            margin-bottom: 6px;
            text-align: center;
        }
        
        .staff-card .staff-department {
            font-size: 13px;
            color: #1976d2;
            font-weight: 500;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .staff-card .staff-contact {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }
        
        .staff-card .staff-contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 12px;
        }
        
        .staff-card .staff-contact-item i {
            color: var(--primary-color);
            width: 16px;
        }
        
        .staff-card .staff-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            justify-content: center;
        }
        
        .sortable-ghost {
            opacity: 0.4;
            background-color: #e3f2fd !important;
        }
        
        .sortable-chosen {
            background-color: #fff3cd !important;
        }
        
        /* View Toggle Styles */
        .view-toggle .view-btn.active {
            background: var(--primary-color) !important;
            color: white;
        }
        
        .view-toggle .view-btn:hover {
            background: #e0e0e0;
        }
        
        .view-toggle .view-btn.active:hover {
            background: var(--primary-color) !important;
            opacity: 0.9;
        }
        
        /* List View Styles */
        .staff-list-view {
            display: none;
        }
        
        .staff-list-view.active {
            display: block;
        }
        
        .staff-card-view {
            display: block;
        }
        
        .staff-card-view.hidden {
            display: none;
        }
        
        .staff-list-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .staff-list-table thead {
            background: var(--primary-color);
            color: white;
        }
        
        .staff-list-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        
        .staff-list-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .staff-list-table tbody tr {
            transition: background-color 0.2s;
        }
        
        .staff-list-table tbody tr:hover {
            background-color: #f5f5f5;
        }
        
        .staff-list-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .staff-list-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .staff-list-image img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .staff-list-name {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 15px;
        }
        
        .staff-list-position {
            color: #666;
            font-size: 13px;
        }
        
        .staff-list-contact {
            font-size: 12px;
            color: #999;
        }
        
        .staff-list-actions {
            display: flex;
            gap: 8px;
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
            
            .staff-list-table {
                font-size: 12px;
            }
            
            .staff-list-table th,
            .staff-list-table td {
                padding: 10px 8px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Personel Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <div class="view-toggle" style="display: flex; gap: 5px; background: #f0f0f0; padding: 5px; border-radius: 8px;">
                            <button type="button" class="view-btn active" data-view="card" style="padding: 8px 15px; border: none; background: transparent; border-radius: 5px; cursor: pointer; transition: all 0.3s;">
                                <i class="fas fa-th-large"></i> Kart
                            </button>
                            <button type="button" class="view-btn" data-view="list" style="padding: 8px 15px; border: none; background: transparent; border-radius: 5px; cursor: pointer; transition: all 0.3s;">
                                <i class="fas fa-list"></i> Liste
                            </button>
                        </div>
                        <a href="?action=add" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Yeni Personel Ekle
                        </a>
                    </div>
                <?php else: ?>
                    <a href="staff.php" class="btn btn-secondary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                    <i class="fas fa-info-circle" style="color: #856404; margin-right: 8px;"></i>
                    <strong>Sürükle-Bırak ile Sıralama:</strong> Personeli sürükleyip bırakarak sıralamayı değiştirebilirsiniz.
                </div>
                
                <!-- Card View -->
                <div class="staff-card-view" id="cardView">
                <div class="staff-layout">
                    <!-- Genel Sekreter - Tek, Ortalanmış -->
                    <?php if ($generalSecretary): ?>
                        <div class="general-secretary-section">
                            <div class="staff-card general-secretary sortable-item" data-id="<?php echo $generalSecretary['id']; ?>">
                                <div class="drag-handle">
                                    <i class="fas fa-grip-vertical"></i>
                                </div>
                                <div class="staff-image">
                                    <?php if ($generalSecretary['image_url']): ?>
                                        <img src="../<?php echo htmlspecialchars($generalSecretary['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($generalSecretary['name_tr']); ?>" 
                                             style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
                                    <?php else: ?>
                                        <i class="fas fa-user" style="color: #999; font-size: 48px;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="staff-name"><?php echo htmlspecialchars($generalSecretary['name_tr']); ?></div>
                                <div class="staff-position"><?php echo htmlspecialchars($generalSecretary['position_tr']); ?></div>
                                <?php if ($generalSecretary['department_tr']): ?>
                                    <div class="staff-department"><?php echo htmlspecialchars($generalSecretary['department_tr']); ?></div>
                                <?php endif; ?>
                                <div class="staff-contact">
                                    <?php if ($generalSecretary['phone']): ?>
                                        <div class="staff-contact-item">
                                            <i class="fas fa-phone"></i>
                                            <span><?php echo htmlspecialchars($generalSecretary['phone']); ?></span>
                                            <?php if ($generalSecretary['extension']): ?>
                                                <span style="color: #999;">- <?php echo htmlspecialchars($generalSecretary['extension']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($generalSecretary['phone2']): ?>
                                        <div class="staff-contact-item">
                                            <i class="fas fa-fax"></i>
                                            <span><?php echo htmlspecialchars($generalSecretary['phone2']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($generalSecretary['email']): ?>
                                        <div class="staff-contact-item">
                                            <i class="fas fa-envelope"></i>
                                            <span><?php echo htmlspecialchars($generalSecretary['email']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="staff-actions">
                                    <a href="?action=edit&id=<?php echo $generalSecretary['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Düzenle
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Bu personeli silmek istediğinize emin misiniz?');">
                                        <input type="hidden" name="delete" value="1">
                                        <input type="hidden" name="id" value="<?php echo $generalSecretary['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Sil
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Genel Sekreter Yardımcıları - İki Kişi Yan Yana -->
                    <?php if (!empty($deputySecretaries)): ?>
                        <div class="deputy-secretaries-section" id="deputySecretaries">
                            <?php foreach ($deputySecretaries as $deputy): ?>
                                <div class="staff-card deputy-secretary sortable-item" data-id="<?php echo $deputy['id']; ?>">
                                    <div class="drag-handle">
                                        <i class="fas fa-grip-vertical"></i>
                                    </div>
                                    <div class="staff-image">
                                        <?php if ($deputy['image_url']): ?>
                                            <img src="../<?php echo htmlspecialchars($deputy['image_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($deputy['name_tr']); ?>" 
                                                 style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                                        <?php else: ?>
                                            <i class="fas fa-user" style="color: #999; font-size: 40px;"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="staff-name"><?php echo htmlspecialchars($deputy['name_tr']); ?></div>
                                    <div class="staff-position"><?php echo htmlspecialchars($deputy['position_tr']); ?></div>
                                    <?php if ($deputy['department_tr']): ?>
                                        <div class="staff-department"><?php echo htmlspecialchars($deputy['department_tr']); ?></div>
                                    <?php endif; ?>
                                    <div class="staff-contact">
                                        <?php if ($deputy['phone']): ?>
                                            <div class="staff-contact-item">
                                                <i class="fas fa-phone"></i>
                                                <span><?php echo htmlspecialchars($deputy['phone']); ?></span>
                                                <?php if ($deputy['extension']): ?>
                                                    <span style="color: #999;">- <?php echo htmlspecialchars($deputy['extension']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($deputy['phone2']): ?>
                                            <div class="staff-contact-item">
                                                <i class="fas fa-fax"></i>
                                                <span><?php echo htmlspecialchars($deputy['phone2']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($deputy['email']): ?>
                                            <div class="staff-contact-item">
                                                <i class="fas fa-envelope"></i>
                                                <span><?php echo htmlspecialchars($deputy['email']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="staff-actions">
                                        <a href="?action=edit&id=<?php echo $deputy['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Düzenle
                                        </a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Bu personeli silmek istediğinize emin misiniz?');">
                                            <input type="hidden" name="delete" value="1">
                                            <input type="hidden" name="id" value="<?php echo $deputy['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Sil
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Diğer Personel - Grid (3 sütun) -->
                    <?php if (!empty($otherStaff)): ?>
                        <div class="other-staff-section">
                            <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700;">
                                <i class="fas fa-users"></i> Diğer Personel
                            </h2>
                            <div class="staff-grid" id="otherStaffGrid">
                                <?php foreach ($otherStaff as $staff): ?>
                                    <div class="staff-card sortable-item" data-id="<?php echo $staff['id']; ?>">
                                        <div class="drag-handle">
                                            <i class="fas fa-grip-vertical"></i>
                                        </div>
                                        <div class="staff-image">
                                            <?php if ($staff['image_url']): ?>
                                                <img src="../<?php echo htmlspecialchars($staff['image_url']); ?>" 
                                                     alt="<?php echo htmlspecialchars($staff['name_tr']); ?>" 
                                                     style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                                            <?php else: ?>
                                                <i class="fas fa-user" style="color: #999; font-size: 40px;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="staff-name"><?php echo htmlspecialchars($staff['name_tr']); ?></div>
                                        <div class="staff-position"><?php echo htmlspecialchars($staff['position_tr']); ?></div>
                                        <?php if ($staff['department_tr']): ?>
                                            <div class="staff-department"><?php echo htmlspecialchars($staff['department_tr']); ?></div>
                                        <?php endif; ?>
                                        <div class="staff-contact">
                                            <?php if ($staff['phone']): ?>
                                                <div class="staff-contact-item">
                                                    <i class="fas fa-phone"></i>
                                                    <span><?php echo htmlspecialchars($staff['phone']); ?></span>
                                                    <?php if ($staff['extension']): ?>
                                                        <span style="color: #999;">- <?php echo htmlspecialchars($staff['extension']); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($staff['phone2']): ?>
                                                <div class="staff-contact-item">
                                                    <i class="fas fa-fax"></i>
                                                    <span><?php echo htmlspecialchars($staff['phone2']); ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($staff['email']): ?>
                                                <div class="staff-contact-item">
                                                    <i class="fas fa-envelope"></i>
                                                    <span style="word-break: break-all;"><?php echo htmlspecialchars($staff['email']); ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="staff-actions">
                                            <a href="?action=edit&id=<?php echo $staff['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Düzenle
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Bu personeli silmek istediğinize emin misiniz?');">
                                                <input type="hidden" name="delete" value="1">
                                                <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Sil
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                </div>
                
                <!-- List View -->
                <div class="staff-list-view" id="listView">
                    <div class="table-container">
                        <table class="staff-list-table" id="staffListTable">
                            <thead>
                                <tr>
                                    <th style="width: 50px;"><i class="fas fa-grip-vertical"></i></th>
                                    <th style="width: 80px;">Fotoğraf</th>
                                    <th>İsim</th>
                                    <th>Görev</th>
                                    <th>Departman</th>
                                    <th>Telefon</th>
                                    <th>E-posta</th>
                                    <th style="width: 150px;">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody id="staffListTableBody">
                                <?php 
                                // Combine all staff for list view
                                $allStaffForList = [];
                                if ($generalSecretary) $allStaffForList[] = $generalSecretary;
                                foreach ($deputySecretaries as $dep) $allStaffForList[] = $dep;
                                foreach ($otherStaff as $staff) $allStaffForList[] = $staff;
                                
                                foreach ($allStaffForList as $staff): 
                                ?>
                                    <tr class="sortable-item" data-id="<?php echo $staff['id']; ?>" style="cursor: move;">
                                        <td style="text-align: center; color: #999;">
                                            <i class="fas fa-grip-vertical"></i>
                                        </td>
                                        <td>
                                            <div class="staff-list-image">
                                                <?php if ($staff['image_url']): ?>
                                                    <img src="../<?php echo htmlspecialchars($staff['image_url']); ?>" 
                                                         alt="<?php echo htmlspecialchars($staff['name_tr']); ?>">
                                                <?php else: ?>
                                                    <i class="fas fa-user" style="color: #999; font-size: 24px;"></i>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="staff-list-name"><?php echo htmlspecialchars($staff['name_tr']); ?></div>
                                        </td>
                                        <td>
                                            <div class="staff-list-position"><?php echo htmlspecialchars($staff['position_tr']); ?></div>
                                        </td>
                                        <td>
                                            <div class="staff-list-contact"><?php echo htmlspecialchars($staff['department_tr'] ?: '-'); ?></div>
                                        </td>
                                        <td>
                                            <div class="staff-list-contact">
                                                <?php if ($staff['phone']): ?>
                                                    <i class="fas fa-phone"></i> <?php echo htmlspecialchars($staff['phone']); ?>
                                                    <?php if ($staff['extension']): ?>
                                                        - <?php echo htmlspecialchars($staff['extension']); ?>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="staff-list-contact">
                                                <?php if ($staff['email']): ?>
                                                    <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($staff['email']); ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="staff-list-actions">
                                                <a href="?action=edit&id=<?php echo $staff['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> Düzenle
                                                </a>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Bu personeli silmek istediğinize emin misiniz?');">
                                                    <input type="hidden" name="delete" value="1">
                                                    <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i> Sil
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // View Toggle Functionality
                        const viewButtons = document.querySelectorAll('.view-btn');
                        const cardView = document.getElementById('cardView');
                        const listView = document.getElementById('listView');
                        
                        // Load saved view preference
                        const savedView = localStorage.getItem('staffView') || 'card';
                        setView(savedView);
                        
                        viewButtons.forEach(btn => {
                            btn.addEventListener('click', function() {
                                const view = this.getAttribute('data-view');
                                setView(view);
                                localStorage.setItem('staffView', view);
                            });
                        });
                        
                        function setView(view) {
                            viewButtons.forEach(btn => {
                                if (btn.getAttribute('data-view') === view) {
                                    btn.classList.add('active');
                                } else {
                                    btn.classList.remove('active');
                                }
                            });
                            
                            if (view === 'card') {
                                cardView.classList.remove('hidden');
                                listView.classList.remove('active');
                            } else {
                                cardView.classList.add('hidden');
                                listView.classList.add('active');
                            }
                        }
                        
                        // Genel Sekreter Yardımcıları için sortable
                        const deputySection = document.getElementById('deputySecretaries');
                        if (deputySection) {
                            Sortable.create(deputySection, {
                                animation: 150,
                                ghostClass: 'sortable-ghost',
                                chosenClass: 'sortable-chosen',
                                handle: '.drag-handle',
                                onEnd: function(evt) {
                                    updateStaffOrder();
                                }
                            });
                        }
                        
                        // Diğer personel grid için sortable
                        const otherStaffGrid = document.getElementById('otherStaffGrid');
                        if (otherStaffGrid) {
                            Sortable.create(otherStaffGrid, {
                                animation: 150,
                                ghostClass: 'sortable-ghost',
                                chosenClass: 'sortable-chosen',
                                handle: '.drag-handle',
                                onEnd: function(evt) {
                                    updateStaffOrder();
                                }
                            });
                        }
                        
                        // List view sortable
                        const listTableBody = document.getElementById('staffListTableBody');
                        if (listTableBody) {
                            Sortable.create(listTableBody, {
                                animation: 150,
                                ghostClass: 'sortable-ghost',
                                chosenClass: 'sortable-chosen',
                                handle: 'td:first-child',
                                onEnd: function(evt) {
                                    updateStaffOrderFromList();
                                }
                            });
                        }
                        
                        function updateStaffOrder() {
                            const allItems = document.querySelectorAll('#cardView .sortable-item');
                            const staff = [];
                            
                            allItems.forEach((item, index) => {
                                const id = item.getAttribute('data-id');
                                staff.push({
                                    id: parseInt(id),
                                    sort_order: index + 1,
                                    parent_id: null,
                                    level: 0
                                });
                            });
                            
                            // Update order via AJAX
                            fetch('?action=update_order', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ staff: staff })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // Show success message
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-success';
                                    alertDiv.style.marginTop = '10px';
                                    alertDiv.textContent = 'Sıralama başarıyla güncellendi!';
                                    document.querySelector('.page-header').after(alertDiv);
                                    setTimeout(() => alertDiv.remove(), 3000);
                                } else {
                                    alert('Sıralama güncellenirken bir hata oluştu: ' + (data.message || 'Bilinmeyen hata'));
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Sıralama güncellenirken bir hata oluştu.');
                            });
                        }
                        
                        function updateStaffOrderFromList() {
                            const allRows = document.querySelectorAll('#staffListTableBody tr.sortable-item');
                            const staff = [];
                            
                            allRows.forEach((row, index) => {
                                const id = row.getAttribute('data-id');
                                staff.push({
                                    id: parseInt(id),
                                    sort_order: index + 1,
                                    parent_id: null,
                                    level: 0
                                });
                            });
                            
                            // Update order via AJAX
                            fetch('?action=update_order', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ staff: staff })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // Show success message
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-success';
                                    alertDiv.style.marginTop = '10px';
                                    alertDiv.textContent = 'Sıralama başarıyla güncellendi!';
                                    document.querySelector('.page-header').after(alertDiv);
                                    setTimeout(() => alertDiv.remove(), 3000);
                                } else {
                                    alert('Sıralama güncellenirken bir hata oluştu: ' + (data.message || 'Bilinmeyen hata'));
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Sıralama güncellenirken bir hata oluştu.');
                            });
                        }
                    });
                </script>
            <?php elseif ($action === 'add' || $action === 'edit'): ?>
                <form method="POST" enctype="multipart/form-data" class="form-container">
                    <input type="hidden" name="save" value="1">
                    
                    <div class="form-group">
                        <label>İsim (Türkçe) *</label>
                        <input type="text" name="name_tr" value="<?php echo htmlspecialchars($staffMember['name_tr'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>İsim (İngilizce) *</label>
                        <input type="text" name="name_en" value="<?php echo htmlspecialchars($staffMember['name_en'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Görev (Türkçe) *</label>
                        <input type="text" name="position_tr" value="<?php echo htmlspecialchars($staffMember['position_tr'] ?? ''); ?>" required placeholder="Örn: Genel Sekreter, Müdür, Sorumlu">
                    </div>
                    
                    <div class="form-group">
                        <label>Görev (İngilizce) *</label>
                        <input type="text" name="position_en" value="<?php echo htmlspecialchars($staffMember['position_en'] ?? ''); ?>" required placeholder="Position in English">
                    </div>
                    
                    <div class="form-group">
                        <label>Departman/Birim (Türkçe)</label>
                        <input type="text" name="department_tr" value="<?php echo htmlspecialchars($staffMember['department_tr'] ?? ''); ?>" placeholder="Örn: Akreditasyon, Ticaret Sicili">
                    </div>
                    
                    <div class="form-group">
                        <label>Departman/Birim (İngilizce)</label>
                        <input type="text" name="department_en" value="<?php echo htmlspecialchars($staffMember['department_en'] ?? ''); ?>" placeholder="Department in English">
                    </div>
                    
                    <div class="form-group">
                        <label>Üst Yönetici</label>
                        <select name="parent_id">
                            <option value="">-- Üst Yönetici Yok (En Üst Seviye) --</option>
                            <?php
                            $stmt = $pdo->query("SELECT id, name_tr, position_tr, level FROM staff WHERE status = 'active' ORDER BY level ASC, sort_order ASC");
                            $allStaffForSelect = $stmt->fetchAll();
                            foreach ($allStaffForSelect as $s) {
                                if ($action === 'edit' && $s['id'] == $id) continue; // Don't show self
                                $selected = ($staffMember['parent_id'] ?? '') == $s['id'] ? 'selected' : '';
                                $indent = str_repeat('&nbsp;&nbsp;', $s['level']);
                                echo "<option value=\"{$s['id']}\" {$selected}>{$indent}{$s['name_tr']} - {$s['position_tr']}</option>";
                            }
                            ?>
                        </select>
                        <small style="color: #666;">Bu personelin üst yöneticisini seçin. Hiyerarşik yapı otomatik olarak oluşturulur.</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Fotoğraf</label>
                        <?php if ($staffMember && $staffMember['image_url']): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="../<?php echo htmlspecialchars($staffMember['image_url']); ?>" 
                                     alt="Mevcut Fotoğraf" 
                                     style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #ddd;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="staff_image" accept="image/*">
                        <small style="color: #666; display: block; margin-top: 5px;">JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)</small>
                        <?php if ($staffMember && $staffMember['image_url']): ?>
                            <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($staffMember['image_url']); ?>">
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Biyografi (Türkçe)</label>
                        <textarea name="bio_tr" rows="4" placeholder="Kısa biyografi..."><?php echo htmlspecialchars($staffMember['bio_tr'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Biyografi (İngilizce)</label>
                        <textarea name="bio_en" rows="4" placeholder="Short biography..."><?php echo htmlspecialchars($staffMember['bio_en'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($staffMember['email'] ?? ''); ?>" placeholder="email@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Telefon</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($staffMember['phone'] ?? ''); ?>" placeholder="0 (344) 235 32 20">
                    </div>
                    
                    <div class="form-group">
                        <label>Telefon 2 / Fax</label>
                        <input type="text" name="phone2" value="<?php echo htmlspecialchars($staffMember['phone2'] ?? ''); ?>" placeholder="0 (344) 235 32 30">
                    </div>
                    
                    <div class="form-group">
                        <label>Dahili</label>
                        <input type="text" name="extension" value="<?php echo htmlspecialchars($staffMember['extension'] ?? ''); ?>" placeholder="140, 137, vb.">
                    </div>
                    
                    <div class="form-group">
                        <label>Sıralama</label>
                        <input type="number" name="sort_order" value="<?php echo htmlspecialchars($staffMember['sort_order'] ?? 0); ?>" min="0">
                        <small style="color: #666;">Düşük sayı önce gösterilir. Sürükle-bırak ile de değiştirebilirsiniz.</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Durum</label>
                        <select name="status">
                            <option value="active" <?php echo ($staffMember['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="inactive" <?php echo ($staffMember['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Kaydet
                        </button>
                        <a href="staff.php" class="btn btn-secondary">İptal</a>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

