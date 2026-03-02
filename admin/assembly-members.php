<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Handle file upload for member image
$uploadedImageUrl = '';
if (isset($_FILES['member_image']) && $_FILES['member_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/assembly-members/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['member_image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'assembly_member_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/assembly-members/' . $newFileName;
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
        if (isset($input['members']) && is_array($input['members'])) {
            $pdo->beginTransaction();
            foreach ($input['members'] as $member) {
                $stmt = $pdo->prepare("UPDATE assembly_members SET sort_order = :sort_order WHERE id = :id");
                $stmt->execute([
                    ':sort_order' => $member['sort_order'],
                    ':id' => $member['id']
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
        $stmt = $pdo->prepare("SELECT image_url FROM assembly_members WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $member = $stmt->fetch();
        
        if ($member && $member['image_url']) {
            $filePath = '../' . $member['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM assembly_members WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Meclis üyesi başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
        
        $data = [
            ':name_tr' => $_POST['name_tr'],
            ':name_en' => $_POST['name_en'],
            ':position_tr' => $_POST['position_tr'] ?? 'Meclis Üyesi',
            ':position_en' => $_POST['position_en'] ?? 'Assembly Member',
            ':committee_tr' => $_POST['committee_tr'] ?? '',
            ':committee_en' => $_POST['committee_en'] ?? '',
            ':company_tr' => $_POST['company_tr'] ?? '',
            ':company_en' => $_POST['company_en'] ?? '',
            ':image_url' => $imageUrl,
            ':bio_tr' => $_POST['bio_tr'] ?? '',
            ':bio_en' => $_POST['bio_en'] ?? '',
            ':email' => $_POST['email'] ?? '',
            ':phone' => $_POST['phone'] ?? '',
            ':phone2' => $_POST['phone2'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            // Update existing member
            if ($imageUrl) {
                // Delete old image if new one is uploaded
                $stmt = $pdo->prepare("SELECT image_url FROM assembly_members WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $oldMember = $stmt->fetch();
                if ($oldMember && $oldMember['image_url'] && $oldMember['image_url'] !== $imageUrl) {
                    $oldFilePath = '../' . $oldMember['image_url'];
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            } else {
                // Keep existing image
                $stmt = $pdo->prepare("SELECT image_url FROM assembly_members WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $oldMember = $stmt->fetch();
                $data[':image_url'] = $oldMember['image_url'] ?? '';
            }
            
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE assembly_members SET name_tr = :name_tr, name_en = :name_en, position_tr = :position_tr, position_en = :position_en, committee_tr = :committee_tr, committee_en = :committee_en, company_tr = :company_tr, company_en = :company_en, image_url = :image_url, bio_tr = :bio_tr, bio_en = :bio_en, email = :email, phone = :phone, phone2 = :phone2, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Meclis üyesi başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO assembly_members (name_tr, name_en, position_tr, position_en, committee_tr, committee_en, company_tr, company_en, image_url, bio_tr, bio_en, email, phone, phone2, sort_order, status) VALUES (:name_tr, :name_en, :position_tr, :position_en, :committee_tr, :committee_en, :company_tr, :company_en, :image_url, :bio_tr, :bio_en, :email, :phone, :phone2, :sort_order, :status)");
            $message = 'Meclis üyesi başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get member for edit
$member = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM assembly_members WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $member = $stmt->fetch();
    if (!$member) {
        $action = 'list';
    }
}

// Get all members for list - komiteye göre grupla
$members = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM assembly_members ORDER BY committee_tr ASC, sort_order ASC, name_tr ASC");
    $members = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meclis Üyeleri - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Meclis Üyeleri</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Yeni Üye Ekle
                    </a>
                <?php else: ?>
                    <a href="assembly-members.php" class="btn btn-secondary">Listeye Dön</a>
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
                    <strong>Sürükle-Bırak ile Sıralama:</strong> Üyeleri sürükleyip bırakarak sıralamalarını değiştirebilirsiniz. Üyeler komiteye göre gruplandırılır.
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;"><i class="fas fa-grip-vertical"></i></th>
                                <th>Sıra</th>
                                <th>Fotoğraf</th>
                                <th>İsim</th>
                                <th>Komite</th>
                                <th>Şirket</th>
                                <th>E-posta</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody id="assemblyMembersSortable">
                            <?php if (empty($members)): ?>
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 40px;">
                                        Henüz meclis üyesi eklenmemiş.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $currentCommittee = '';
                                foreach ($members as $m): 
                                    $committee = $m['committee_tr'] ?: 'Komite Bilgisi Yok';
                                    if ($committee !== $currentCommittee):
                                        $currentCommittee = $committee;
                                ?>
                                    <tr style="background: linear-gradient(90deg, #e3f2fd 0%, transparent 100%); height: 3px;" class="committee-separator">
                                        <td colspan="9" style="padding: 0;"></td>
                                    </tr>
                                    <tr style="background: #f0f7ff; font-weight: 700; color: var(--primary-color);">
                                        <td colspan="9" style="padding: 12px 15px;">
                                            <i class="fas fa-users-cog" style="margin-right: 8px;"></i>
                                            <?php echo htmlspecialchars($committee); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                    <tr class="sortable-item" data-id="<?php echo $m['id']; ?>" style="cursor: move;">
                                        <td style="text-align: center; color: #999;">
                                            <i class="fas fa-grip-vertical"></i>
                                        </td>
                                        <td><?php echo htmlspecialchars($m['sort_order']); ?></td>
                                        <td>
                                            <?php if ($m['image_url']): ?>
                                                <img src="../<?php echo htmlspecialchars($m['image_url']); ?>" 
                                                     alt="<?php echo htmlspecialchars($m['name_tr']); ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; background: #e0e0e0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user" style="color: #999;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($m['name_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($m['committee_tr'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($m['company_tr'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($m['email'] ?: '-'); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $m['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                <?php echo $m['status'] === 'active' ? 'Aktif' : 'Pasif'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?action=edit&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Düzenle
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Bu üyeyi silmek istediğinize emin misiniz?');">
                                                <input type="hidden" name="delete" value="1">
                                                <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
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
                
                <style>
                    .sortable-item {
                        cursor: move;
                        transition: background-color 0.2s;
                    }
                    .sortable-item:hover {
                        background-color: #f5f5f5;
                    }
                    .sortable-ghost {
                        opacity: 0.4;
                        background-color: #e3f2fd !important;
                    }
                    .sortable-chosen {
                        background-color: #fff3cd !important;
                    }
                    .sortable-drag {
                        opacity: 0.8;
                    }
                </style>
                
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const tbody = document.getElementById('assemblyMembersSortable');
                        if (!tbody) return;
                        
                        const sortable = Sortable.create(tbody, {
                            animation: 150,
                            ghostClass: 'sortable-ghost',
                            chosenClass: 'sortable-chosen',
                            dragClass: 'sortable-drag',
                            filter: '.committee-separator, tr:not(.sortable-item)',
                            onEnd: function(evt) {
                                const rows = tbody.querySelectorAll('tr.sortable-item');
                                const members = [];
                                
                                rows.forEach((row, index) => {
                                    const id = row.getAttribute('data-id');
                                    if (id) {
                                        members.push({
                                            id: parseInt(id),
                                            sort_order: index
                                        });
                                    }
                                });
                                
                                // Update order via AJAX
                                fetch('?action=update_order', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json'
                                    },
                                    body: JSON.stringify({ members: members })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        // Update sort_order values in table
                                        rows.forEach((row, index) => {
                                            const sortOrderCell = row.querySelector('td:nth-child(2)');
                                            if (sortOrderCell) {
                                                sortOrderCell.textContent = index;
                                            }
                                        });
                                        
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
                    });
                </script>
            <?php elseif ($action === 'add' || $action === 'edit'): ?>
                <form method="POST" enctype="multipart/form-data" class="form-container">
                    <input type="hidden" name="save" value="1">
                    
                    <div class="form-group">
                        <label>İsim (Türkçe) *</label>
                        <input type="text" name="name_tr" value="<?php echo htmlspecialchars($member['name_tr'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>İsim (İngilizce) *</label>
                        <input type="text" name="name_en" value="<?php echo htmlspecialchars($member['name_en'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Pozisyon (Türkçe)</label>
                        <input type="text" name="position_tr" value="<?php echo htmlspecialchars($member['position_tr'] ?? 'Meclis Üyesi'); ?>" placeholder="Meclis Üyesi">
                    </div>
                    
                    <div class="form-group">
                        <label>Pozisyon (İngilizce)</label>
                        <input type="text" name="position_en" value="<?php echo htmlspecialchars($member['position_en'] ?? 'Assembly Member'); ?>" placeholder="Assembly Member">
                    </div>
                    
                    <div class="form-group">
                        <label>Komite (Türkçe) *</label>
                        <input type="text" name="committee_tr" value="<?php echo htmlspecialchars($member['committee_tr'] ?? ''); ?>" required placeholder="Örn: 01.Komite – İplik Sanayi">
                    </div>
                    
                    <div class="form-group">
                        <label>Komite (İngilizce)</label>
                        <input type="text" name="committee_en" value="<?php echo htmlspecialchars($member['committee_en'] ?? ''); ?>" placeholder="Committee information">
                    </div>
                    
                    <div class="form-group">
                        <label>Şirket (Türkçe)</label>
                        <input type="text" name="company_tr" value="<?php echo htmlspecialchars($member['company_tr'] ?? ''); ?>" placeholder="Şirket adı">
                    </div>
                    
                    <div class="form-group">
                        <label>Şirket (İngilizce)</label>
                        <input type="text" name="company_en" value="<?php echo htmlspecialchars($member['company_en'] ?? ''); ?>" placeholder="Company name">
                    </div>
                    
                    <div class="form-group">
                        <label>Fotoğraf</label>
                        <?php if ($member && $member['image_url']): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="../<?php echo htmlspecialchars($member['image_url']); ?>" 
                                     alt="Mevcut Fotoğraf" 
                                     style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #ddd;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="member_image" accept="image/*">
                        <small style="color: #666; display: block; margin-top: 5px;">JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)</small>
                        <?php if ($member && $member['image_url']): ?>
                            <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($member['image_url']); ?>">
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Biyografi (Türkçe)</label>
                        <textarea name="bio_tr" rows="4" placeholder="Kısa biyografi..."><?php echo htmlspecialchars($member['bio_tr'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Biyografi (İngilizce)</label>
                        <textarea name="bio_en" rows="4" placeholder="Short biography..."><?php echo htmlspecialchars($member['bio_en'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($member['email'] ?? ''); ?>" placeholder="email@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Telefon</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($member['phone'] ?? ''); ?>" placeholder="0 (344) 123 45 67">
                    </div>
                    
                    <div class="form-group">
                        <label>Telefon 2</label>
                        <input type="text" name="phone2" value="<?php echo htmlspecialchars($member['phone2'] ?? ''); ?>" placeholder="0 (344) 123 45 68">
                    </div>
                    
                    <div class="form-group">
                        <label>Sıralama</label>
                        <input type="number" name="sort_order" value="<?php echo htmlspecialchars($member['sort_order'] ?? 0); ?>" min="0">
                        <small style="color: #666;">Düşük sayı önce gösterilir. Sürükle-bırak ile de değiştirebilirsiniz.</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Durum</label>
                        <select name="status">
                            <option value="active" <?php echo ($member['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="inactive" <?php echo ($member['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Kaydet
                        </button>
                        <a href="assembly-members.php" class="btn btn-secondary">İptal</a>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>




