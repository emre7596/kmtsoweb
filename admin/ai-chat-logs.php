<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';
$pdo = getDBConnection();

$pdo->exec("
    CREATE TABLE IF NOT EXISTS ai_chat_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        question TEXT NOT NULL,
        answer TEXT NOT NULL,
        sources_json LONGTEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        ip_address VARCHAR(45)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int)($_POST['id'] ?? 0);
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $approved = isset($_POST['approved']) ? 1 : 0;
    if ($id > 0 && $question !== '' && $answer !== '') {
        $stmt = $pdo->prepare("UPDATE ai_chat_logs SET question = :question, answer = :answer, approved = :approved WHERE id = :id");
        $stmt->execute([
            ':question' => $question,
            ':answer' => $answer,
            ':approved' => $approved,
            ':id' => $id
        ]);
        $message = 'Kayıt güncellendi.';
        $messageType = 'success';
    } else {
        $message = 'Soru ve cevap boş olamaz.';
        $messageType = 'error';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM ai_chat_logs WHERE id = :id");
    $stmt->execute([':id' => $_POST['id']]);
    $message = 'Kayıt silindi.';
    $messageType = 'success';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['promote'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT question, answer, source_url, focus_key FROM ai_chat_logs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $insert = $pdo->prepare("
                INSERT INTO ai_faq (title, match_text, keywords, answer, source_url, focus_key, priority, is_active)
                VALUES (:title, :match_text, :keywords, :answer, :source_url, :focus_key, 10, 1)
            ");
            $insert->execute([
                ':title' => mb_substr($row['question'], 0, 255),
                ':match_text' => mb_substr($row['question'], 0, 255),
                ':keywords' => '',
                ':answer' => $row['answer'],
                ':source_url' => $row['source_url'] ?? '',
                ':focus_key' => $row['focus_key'] ?? ''
            ]);
            $message = 'Soru-cevap bankasına eklendi.';
            $messageType = 'success';
        }
    }
}

$q = trim($_GET['q'] ?? '');
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';

$where = [];
$params = [];
if ($q !== '') {
    $where[] = "(question LIKE ? OR answer LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($dateFrom !== '') {
    $where[] = "created_at >= ?";
    $params[] = $dateFrom . ' 00:00:00';
}
if ($dateTo !== '') {
    $where[] = "created_at <= ?";
    $params[] = $dateTo . ' 23:59:59';
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$stmt = $pdo->prepare("SELECT * FROM ai_chat_logs $whereSql ORDER BY created_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Sohbet Kayıtları - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="admin-main">
            <div class="page-header">
                <h1>AI Sohbet Kayıtları</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="GET" class="filter-form" style="display: grid; grid-template-columns: 1fr 180px 180px auto; gap: 12px; margin-bottom: 20px;">
                <input type="text" name="q" placeholder="Ara..." value="<?php echo htmlspecialchars($q); ?>">
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>">
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>">
                <button type="submit" class="btn btn-primary">Filtrele</button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Soru</th>
                            <th>Yanıt</th>
                            <th>Onay</th>
                            <th>IP</th>
                            <th>Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center; padding: 40px;">Kayıt bulunamadı.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><?php echo (int)$row['id']; ?></td>
                                    <td style="max-width: 280px;">
                                        <form method="POST">
                                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                            <textarea name="question" rows="3" style="width:100%; min-width:260px;"><?php echo htmlspecialchars($row['question']); ?></textarea>
                                    </td>
                                    <td style="max-width: 360px;">
                                            <textarea name="answer" rows="3" style="width:100%; min-width:320px;"><?php echo htmlspecialchars($row['answer']); ?></textarea>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="approved" <?php echo (int)($row['approved'] ?? 0) === 1 ? 'checked' : ''; ?>>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['ip_address'] ?? ''); ?></td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($row['created_at'])); ?></td>
                                    <td>
                                            <button type="submit" name="update" class="btn btn-sm btn-primary" style="margin-bottom:6px;">Kaydet</button>
                                        </form>
                                        <form method="POST" style="margin-bottom:6px;">
                                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                            <button type="submit" name="promote" class="btn btn-sm btn-secondary">Bankaya Ekle</button>
                                        </form>
                                        <form method="POST" onsubmit="return confirm('Bu kaydı silmek istediğinize emin misiniz?');">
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

