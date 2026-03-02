<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM statistics WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'İstatistik başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $data = [
            ':label_tr' => $_POST['label_tr'],
            ':label_en' => $_POST['label_en'],
            ':value' => $_POST['value'],
            ':icon' => $_POST['icon'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE statistics SET label_tr = :label_tr, label_en = :label_en, value = :value, icon = :icon, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'İstatistik başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO statistics (label_tr, label_en, value, icon, sort_order, status) VALUES (:label_tr, :label_en, :value, :icon, :sort_order, :status)");
            $message = 'İstatistik başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get statistic item for edit
$statItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM statistics WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $statItem = $stmt->fetch();
    if (!$statItem) {
        $action = 'list';
    }
}

// Get all statistics for list
$statsList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM statistics ORDER BY sort_order ASC, id ASC");
    $statsList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İstatistikler - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>İstatistikler Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni İstatistik Ekle</a>
                <?php else: ?>
                    <a href="statistics.php" class="btn btn-primary">Listeye Dön</a>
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
                                <th>Etiket (TR)</th>
                                <th>Değer</th>
                                <th>İkon</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($statsList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">Henüz istatistik bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($statsList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['label_tr']); ?></td>
                                        <td><?php echo number_format($item['value'], 0, ',', '.'); ?></td>
                                        <td><i class="<?php echo htmlspecialchars($item['icon']); ?>"></i></td>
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
                    <form method="POST">
                        <div class="form-group">
                            <label>Etiket (Türkçe) *</label>
                            <input type="text" name="label_tr" value="<?php echo htmlspecialchars($statItem['label_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Etiket (English) *</label>
                            <input type="text" name="label_en" value="<?php echo htmlspecialchars($statItem['label_en'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Değer *</label>
                                <input type="number" name="value" value="<?php echo $statItem['value'] ?? 0; ?>" required min="0">
                            </div>
                            
                            <div class="form-group">
                                <label>İkon (Font Awesome)</label>
                                <input type="text" name="icon" value="<?php echo htmlspecialchars($statItem['icon'] ?? ''); ?>" placeholder="fas fa-users">
                                <small style="color: #666;">Örnek: fas fa-users, fas fa-chart-line</small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Sıra</label>
                                <input type="number" name="sort_order" value="<?php echo $statItem['sort_order'] ?? 0; ?>" min="0">
                            </div>
                            
                            <div class="form-group">
                                <label>Durum</label>
                                <select name="status">
                                    <option value="active" <?php echo ($statItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="inactive" <?php echo ($statItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                            <a href="statistics.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>





