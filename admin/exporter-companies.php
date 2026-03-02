<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';
$pdo = getDBConnection();

// Ensure table exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS exporter_company_lists (
        id INT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        headers_json LONGTEXT NOT NULL,
        rows_json LONGTEXT NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$message = '';
$messageType = '';

function normalizeRows(array $rows) {
    $clean = [];
    foreach ($rows as $row) {
        $cells = array_map(function ($cell) {
            $cell = is_string($cell) ? trim($cell) : $cell;
            return $cell;
        }, $row);
        $nonEmpty = array_filter($cells, function ($cell) {
            return $cell !== '' && $cell !== null;
        });
        if (!empty($nonEmpty)) {
            $clean[] = $cells;
        }
    }
    return $clean;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_list'])) {
        $stmt = $pdo->prepare("DELETE FROM exporter_company_lists WHERE id = 1");
        $stmt->execute();
        $message = 'İhracatçı firma listesi temizlendi.';
        $messageType = 'success';
    } elseif (isset($_POST['upload_list'])) {
        $title = trim($_POST['title'] ?? 'İhracatçı Firma Listesi');

        if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
            $message = 'Lütfen geçerli bir dosya yükleyiniz.';
            $messageType = 'error';
        } else {
            $file = $_FILES['excel_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['xlsx', 'xls', 'csv'];

            if (!in_array($ext, $allowed, true)) {
                $message = 'Sadece XLSX, XLS veya CSV dosyaları yüklenebilir.';
                $messageType = 'error';
            } else {
                $rows = [];

                if (in_array($ext, ['xlsx', 'xls'], true)) {
                    $autoload = '../vendor/autoload.php';
                    if (file_exists($autoload)) {
                        require_once $autoload;
                    }
                    if (class_exists('PhpOffice\\PhpSpreadsheet\\IOFactory')) {
                        try {
                            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file['tmp_name']);
                            $sheet = $spreadsheet->getActiveSheet();
                            $rows = $sheet->toArray('', false, false, false);
                        } catch (Exception $e) {
                            $rows = [];
                        }
                    } else {
                        $message = 'Excel okuma için PhpSpreadsheet gerekli. Lütfen CSV yükleyin.';
                        $messageType = 'error';
                    }
                } else {
                    $handle = fopen($file['tmp_name'], 'r');
                    if ($handle) {
                        while (($data = fgetcsv($handle)) !== false) {
                            if (!empty($data)) {
                                $rows[] = $data;
                            }
                        }
                        fclose($handle);
                        if (!empty($rows) && isset($rows[0][0])) {
                            $rows[0][0] = preg_replace('/^\xEF\xBB\xBF/', '', $rows[0][0]);
                        }
                    }
                }

                if ($messageType !== 'error') {
                    $rows = normalizeRows($rows);
                    if (count($rows) < 1) {
                        $message = 'Dosyada veri bulunamadı.';
                        $messageType = 'error';
                    } else {
                        $headers = array_map('trim', $rows[0]);
                        $dataRows = array_slice($rows, 1);

                        // If only one column is provided, treat it as company name list
                        if (count($headers) === 1) {
                            $headers = ['SIRA', 'UNVAN'];
                            $dataRows = array_values(array_filter($dataRows, function ($row) {
                                return isset($row[0]) && trim((string)$row[0]) !== '';
                            }));
                            $dataRows = array_map(function ($row, $index) {
                                return [$index + 1, trim((string)$row[0])];
                            }, $dataRows, array_keys($dataRows));
                        }

                        $headersJson = json_encode($headers, JSON_UNESCAPED_UNICODE);
                        $rowsJson = json_encode($dataRows, JSON_UNESCAPED_UNICODE);

                        $stmt = $pdo->prepare("
                            INSERT INTO exporter_company_lists (id, title, headers_json, rows_json)
                            VALUES (1, :title, :headers, :rows)
                            ON DUPLICATE KEY UPDATE title = VALUES(title), headers_json = VALUES(headers_json), rows_json = VALUES(rows_json)
                        ");
                        $stmt->execute([
                            ':title' => $title,
                            ':headers' => $headersJson,
                            ':rows' => $rowsJson
                        ]);

                        $message = 'Liste başarıyla yüklendi.';
                        $messageType = 'success';
                    }
                }
            }
        }
    }
}

$currentList = null;
$stmt = $pdo->query("SELECT * FROM exporter_company_lists WHERE id = 1");
$currentList = $stmt->fetch();
$previewRows = [];
if ($currentList) {
    $previewRows = json_decode($currentList['rows_json'], true) ?: [];
    $previewRows = array_slice($previewRows, 0, 10);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İhracatçı Firma Listesi - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>İhracatçı Firma Listesi</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="form-container" style="margin-bottom: 30px;">
                <form method="POST" enctype="multipart/form-data" style="display: grid; gap: 12px;">
                    <div class="form-group">
                        <label for="title">Liste Başlığı</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($currentList['title'] ?? 'İhracatçı Firma Listesi'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="excel_file">Excel / CSV Dosyası</label>
                        <input type="file" id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required>
                        <small>İlk satır başlık olarak alınır. Tek sütun varsa UNVAN olarak yorumlanır. XLSX/XLS için PhpSpreadsheet gerekir; yoksa CSV yükleyin.</small>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="upload_list" class="btn btn-primary">Listeyi Yükle</button>
                        <button type="submit" name="clear_list" class="btn btn-danger" onclick="return confirm('Listeyi temizlemek istediğinize emin misiniz?');">Listeyi Temizle</button>
                    </div>
                </form>
            </div>

            <?php if ($currentList): ?>
                <div class="table-container">
                    <h2 style="margin-bottom: 16px;">Önizleme (İlk 10 Satır)</h2>
                    <table>
                        <thead>
                            <tr>
                                <?php foreach (json_decode($currentList['headers_json'], true) as $header): ?>
                                    <th><?php echo htmlspecialchars($header); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($previewRows)): ?>
                                <tr>
                                    <td colspan="10" style="text-align:center; padding: 30px;">Veri bulunamadı.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($previewRows as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $cell): ?>
                                            <td><?php echo htmlspecialchars((string)$cell); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

