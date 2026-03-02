<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';
$pdo = getDBConnection();

$pdo->exec("
    CREATE TABLE IF NOT EXISTS ai_faq (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        match_text VARCHAR(255) NOT NULL,
        keywords VARCHAR(255),
        answer TEXT NOT NULL,
        source_url VARCHAR(255),
        focus_key VARCHAR(120),
        priority INT DEFAULT 1,
        is_active TINYINT(1) DEFAULT 1,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        ':title' => trim($_POST['title'] ?? ''),
        ':match_text' => trim($_POST['match_text'] ?? ''),
        ':keywords' => trim($_POST['keywords'] ?? ''),
        ':answer' => trim($_POST['answer'] ?? ''),
        ':source_url' => trim($_POST['source_url'] ?? ''),
        ':focus_key' => trim($_POST['focus_key'] ?? ''),
        ':priority' => (int)($_POST['priority'] ?? 1),
        ':is_active' => isset($_POST['is_active']) ? 1 : 0
    ];
    if ($data[':title'] === '' || $data[':match_text'] === '' || $data[':answer'] === '') {
        $message = 'Başlık, eşleşme metni ve cevap zorunludur.';
        $messageType = 'error';
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE ai_faq SET title = :title, match_text = :match_text, keywords = :keywords, answer = :answer, source_url = :source_url, focus_key = :focus_key, priority = :priority, is_active = :is_active WHERE id = :id");
            $data[':id'] = $id;
            $stmt->execute($data);
            $message = 'Kayıt güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO ai_faq (title, match_text, keywords, answer, source_url, focus_key, priority, is_active) VALUES (:title, :match_text, :keywords, :answer, :source_url, :focus_key, :priority, :is_active)");
            $stmt->execute($data);
            $message = 'Kayıt eklendi.';
        }
        $messageType = 'success';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM ai_faq WHERE id = :id");
    $stmt->execute([':id' => $_POST['id']]);
    $message = 'Kayıt silindi.';
    $messageType = 'success';
}

$rows = $pdo->query("SELECT * FROM ai_faq ORDER BY priority DESC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Soru-Cevap Bankası - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="admin-main">
            <div class="page-header">
                <h1>AI Soru-Cevap Bankası</h1>
                <p>Öncelikli cevaplar burada tanımlanır.</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

<?php
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editRow = null;
if ($editId > 0) {
    foreach ($rows as $r) {
        if ((int)$r['id'] === $editId) {
            $editRow = $r;
            break;
        }
    }
}
?>

            <div class="form-container" style="margin-bottom: 20px;">
                <form method="POST" style="display:grid; gap:12px;">
                    <input type="hidden" name="id" value="<?php echo $editRow ? (int)$editRow['id'] : 0; ?>">
                    <div class="form-group">
                        <label>Başlık</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($editRow['title'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Eşleşme Metni</label>
                        <input type="text" name="match_text" class="form-control" placeholder="ör. anonim şirket kuruluş" value="<?php echo htmlspecialchars($editRow['match_text'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Anahtar Kelimeler (boşlukla)</label>
                        <input type="text" name="keywords" class="form-control" placeholder="kuruluş anonim aş mersis" value="<?php echo htmlspecialchars($editRow['keywords'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Cevap</label>
                        <textarea name="answer" rows="4" class="form-control" required><?php echo htmlspecialchars($editRow['answer'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Yönlendirme URL (opsiyonel)</label>
                        <input type="text" name="source_url" class="form-control" placeholder="/ticaret-sicili.php?section=kurulus" value="<?php echo htmlspecialchars($editRow['source_url'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Focus Anahtarı (opsiyonel)</label>
                        <input type="text" name="focus_key" class="form-control" placeholder="merkez-nakli" value="<?php echo htmlspecialchars($editRow['focus_key'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Öncelik</label>
                        <input type="number" name="priority" class="form-control" value="<?php echo htmlspecialchars($editRow['priority'] ?? 1); ?>">
                    </div>
                    <label style="display:flex; align-items:center; gap:8px;">
                        <input type="checkbox" name="is_active" <?php echo !isset($editRow) || (int)($editRow['is_active'] ?? 1) === 1 ? 'checked' : ''; ?>> Aktif
                    </label>
                    <button type="submit" name="save" class="btn btn-primary"><?php echo $editRow ? 'Güncelle' : 'Ekle'; ?></button>
                    <?php if ($editRow): ?>
                        <a href="ai-faq.php" class="btn btn-secondary">Yeni Kayıt</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Başlık</th>
                            <th>Eşleşme</th>
                            <th>Cevap</th>
                            <th>URL</th>
                            <th>Öncelik</th>
                            <th>Aktif</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr><td colspan="8" style="text-align:center; padding:40px;">Kayıt yok.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><?php echo (int)$row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['match_text']); ?></td>
                                    <td style="max-width: 300px;"><?php echo nl2br(htmlspecialchars($row['answer'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['source_url']); ?></td>
                                    <td><?php echo (int)$row['priority']; ?></td>
                                    <td><?php echo (int)$row['is_active'] ? 'Evet' : 'Hayır'; ?></td>
                                    <td>
                                        <a href="ai-faq.php?edit=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-primary" style="margin-bottom:6px;">Düzenle</a>
                                        <form method="POST" onsubmit="return confirm('Silmek istediğinize emin misiniz?');">
                                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                            <button type="submit" name="delete" class="btn btn-sm btn-danger">Sil</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>

