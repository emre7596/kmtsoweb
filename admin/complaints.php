<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';
$pdo = getDBConnection();

// Ensure table exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS complaint_forms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        subject_type VARCHAR(50) NOT NULL,
        full_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50),
        message TEXT NOT NULL,
        ip_address VARCHAR(45),
        user_agent VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM complaint_forms WHERE id = :id");
    $stmt->execute([':id' => $_POST['id']]);
    $message = 'Kayıt silindi.';
    $messageType = 'success';
}

$q = trim($_GET['q'] ?? '');
$type = trim($_GET['type'] ?? '');
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';

$where = [];
$params = [];
if ($q !== '') {
    $where[] = "(full_name LIKE :q1 OR email LIKE :q2 OR phone LIKE :q3 OR message LIKE :q4)";
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
    $params[':q3'] = '%' . $q . '%';
    $params[':q4'] = '%' . $q . '%';
}
if ($type !== '') {
    $where[] = "subject_type = :type";
    $params[':type'] = $type;
}
if ($dateFrom !== '') {
    $where[] = "created_at >= :date_from";
    $params[':date_from'] = $dateFrom . ' 00:00:00';
}
if ($dateTo !== '') {
    $where[] = "created_at <= :date_to";
    $params[':date_to'] = $dateTo . ' 23:59:59';
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$stmt = $pdo->prepare("SELECT * FROM complaint_forms $whereSql ORDER BY created_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dilek ve Şikayet Formları - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="admin-main">
            <div class="page-header">
                <h1>Dilek ve Şikayet Formları</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="GET" class="filter-form" style="display: grid; grid-template-columns: 1fr 180px 180px 160px auto; gap: 12px; margin-bottom: 20px;">
                <input type="text" name="q" placeholder="Ara..." value="<?php echo htmlspecialchars($q); ?>">
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>">
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>">
                <select name="type">
                    <option value="">Tümü</option>
                    <option value="Dilek" <?php echo $type === 'Dilek' ? 'selected' : ''; ?>>Dilek</option>
                    <option value="Şikayet" <?php echo $type === 'Şikayet' ? 'selected' : ''; ?>>Şikayet</option>
                    <option value="Öneri" <?php echo $type === 'Öneri' ? 'selected' : ''; ?>>Öneri</option>
                </select>
                <button type="submit" class="btn btn-primary">Filtrele</button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tür</th>
                            <th>İsim</th>
                            <th>E-posta</th>
                            <th>Telefon</th>
                            <th>Mesaj</th>
                            <th>Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="8" style="text-align:center; padding: 40px;">Kayıt bulunamadı.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><?php echo (int)$row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['subject_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                                    <td style="max-width: 420px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($row['created_at'])); ?></td>
                                    <td>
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


