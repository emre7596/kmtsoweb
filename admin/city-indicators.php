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
        $stmt = $pdo->prepare("DELETE FROM city_indicators WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Gösterge başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $data = [
            ':indicator_key' => $_POST['indicator_key'],
            ':label_tr' => $_POST['label_tr'],
            ':label_en' => $_POST['label_en'],
            ':value' => $_POST['value'],
            ':unit' => $_POST['unit'] ?? '',
            ':max_value' => $_POST['max_value'] ?? 100,
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE city_indicators SET indicator_key = :indicator_key, label_tr = :label_tr, label_en = :label_en, value = :value, unit = :unit, max_value = :max_value, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Gösterge başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO city_indicators (indicator_key, label_tr, label_en, value, unit, max_value, sort_order, status) VALUES (:indicator_key, :label_tr, :label_en, :value, :unit, :max_value, :sort_order, :status)");
            $message = 'Gösterge başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get indicator item for edit
$indicatorItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM city_indicators WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $indicatorItem = $stmt->fetch();
    if (!$indicatorItem) {
        $action = 'list';
    }
}

// Get all indicators for list
$indicatorsList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM city_indicators ORDER BY sort_order ASC, id ASC");
    $indicatorsList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kahramanmaraş Göstergeleri - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Kahramanmaraş Göstergeleri Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Gösterge Ekle</a>
                <?php else: ?>
                    <a href="city-indicators.php" class="btn btn-primary">Listeye Dön</a>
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
                                <th>Anahtar</th>
                                <th>Başlık (TR)</th>
                                <th>Başlık (EN)</th>
                                <th>Değer</th>
                                <th>Birim</th>
                                <th>Max Değer</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($indicatorsList)): ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; padding: 40px;">Henüz gösterge bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($indicatorsList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['indicator_key']); ?></td>
                                        <td><?php echo htmlspecialchars($item['label_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($item['label_en']); ?></td>
                                        <td><?php echo number_format($item['value'], 2, ',', '.'); ?></td>
                                        <td><?php echo htmlspecialchars($item['unit']); ?></td>
                                        <td><?php echo number_format($item['max_value'], 2, ',', '.'); ?></td>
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
                            <label>Gösterge Anahtarı *</label>
                            <input type="text" name="indicator_key" value="<?php echo htmlspecialchars($indicatorItem['indicator_key'] ?? ''); ?>" required placeholder="örn: population, export">
                            <small style="color: #666;">Benzersiz bir anahtar (örn: population, export, altitude)</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (Türkçe) *</label>
                            <input type="text" name="label_tr" value="<?php echo htmlspecialchars($indicatorItem['label_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (İngilizce) *</label>
                            <input type="text" name="label_en" value="<?php echo htmlspecialchars($indicatorItem['label_en'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Değer *</label>
                            <input type="number" name="value" step="0.01" value="<?php echo $indicatorItem['value'] ?? 0; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Birim</label>
                            <input type="text" name="unit" value="<?php echo htmlspecialchars($indicatorItem['unit'] ?? ''); ?>" placeholder="örn: kişi, M$, m">
                        </div>
                        
                        <div class="form-group">
                            <label>Maksimum Değer (Yüzde Hesaplama İçin)</label>
                            <input type="number" name="max_value" step="0.01" value="<?php echo $indicatorItem['max_value'] ?? 100; ?>" required>
                            <small style="color: #666;">Çubuk grafikte yüzde hesaplaması için kullanılır</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Sıra</label>
                            <input type="number" name="sort_order" value="<?php echo $indicatorItem['sort_order'] ?? 0; ?>" min="0">
                        </div>
                        
                        <div class="form-group">
                            <label>Durum</label>
                            <select name="status">
                                <option value="active" <?php echo ($indicatorItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="inactive" <?php echo ($indicatorItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="save" class="btn btn-primary">Kaydet</button>
                            <a href="city-indicators.php" class="btn btn-secondary">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
        function confirmDelete() {
            return confirm('Bu göstergesi silmek istediğinize emin misiniz?');
        }
    </script>
</body>
</html>





