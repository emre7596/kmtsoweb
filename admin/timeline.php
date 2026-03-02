<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Ensure table exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS timeline_events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        year INT NOT NULL,
        title_tr VARCHAR(255) NOT NULL,
        title_en VARCHAR(255) NOT NULL,
        description_tr TEXT NOT NULL,
        description_en TEXT NOT NULL,
        sort_order INT DEFAULT 0,
        status ENUM('active','inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM timeline_events WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Zaman tüneli öğesi başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $data = [
            ':year' => (int)$_POST['year'],
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':description_tr' => $_POST['description_tr'],
            ':description_en' => $_POST['description_en'],
            ':sort_order' => (int)($_POST['sort_order'] ?? 0),
            ':status' => $_POST['status'] ?? 'active'
        ];

        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE timeline_events SET year = :year, title_tr = :title_tr, title_en = :title_en, description_tr = :description_tr, description_en = :description_en, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Zaman tüneli öğesi güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO timeline_events (year, title_tr, title_en, description_tr, description_en, sort_order, status) VALUES (:year, :title_tr, :title_en, :description_tr, :description_en, :sort_order, :status)");
            $message = 'Zaman tüneli öğesi eklendi.';
        }

        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get item for edit
$timelineItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM timeline_events WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $timelineItem = $stmt->fetch();
    if (!$timelineItem) {
        $action = 'list';
    }
}

// Get list
$timelineList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM timeline_events ORDER BY year DESC, sort_order ASC, id DESC");
    $timelineList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaman Tüneli - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Zaman Tüneli Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Öğe Ekle</a>
                <?php else: ?>
                    <a href="timeline.php" class="btn btn-primary">Listeye Dön</a>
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
                                <th>Yıl</th>
                                <th>Başlık (TR)</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>Tarih</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($timelineList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">Henüz zaman tüneli öğesi bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($timelineList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo (int)$item['year']; ?></td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td><?php echo (int)$item['sort_order']; ?></td>
                                        <td>
                                            <span style="color: <?php echo $item['status'] === 'active' ? 'green' : 'red'; ?>">
                                                <?php echo $item['status'] === 'active' ? 'Aktif' : 'Pasif'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d.m.Y', strtotime($item['created_at'])); ?></td>
                                        <td>
                                            <a href="?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">Düzenle</a>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Silmek istediğinize emin misiniz?');">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" name="delete" class="btn btn-sm btn-danger">Sil</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <form method="POST" class="form">
                    <div class="form-group">
                        <label for="year">Yıl</label>
                        <input type="number" id="year" name="year" value="<?php echo htmlspecialchars($timelineItem['year'] ?? date('Y')); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="title_tr">Başlık (Türkçe)</label>
                        <input type="text" id="title_tr" name="title_tr" value="<?php echo htmlspecialchars($timelineItem['title_tr'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="title_en">Başlık (İngilizce)</label>
                        <input type="text" id="title_en" name="title_en" value="<?php echo htmlspecialchars($timelineItem['title_en'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="description_tr">Açıklama (Türkçe)</label>
                        <textarea id="description_tr" name="description_tr" rows="4" required><?php echo htmlspecialchars($timelineItem['description_tr'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="description_en">Açıklama (İngilizce)</label>
                        <textarea id="description_en" name="description_en" rows="4" required><?php echo htmlspecialchars($timelineItem['description_en'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="sort_order">Sıra</label>
                        <input type="number" id="sort_order" name="sort_order" value="<?php echo htmlspecialchars($timelineItem['sort_order'] ?? 0); ?>">
                    </div>
                    <div class="form-group">
                        <label for="status">Durum</label>
                        <select id="status" name="status">
                            <option value="active" <?php echo ($timelineItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="inactive" <?php echo ($timelineItem['status'] ?? 'active') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="save" class="btn btn-primary">Kaydet</button>
                        <a href="timeline.php" class="btn btn-secondary">İptal</a>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>


