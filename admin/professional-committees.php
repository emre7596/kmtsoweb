<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

$pdo->exec("
    CREATE TABLE IF NOT EXISTS professional_committee_sections (
        id INT AUTO_INCREMENT PRIMARY KEY,
        parent_id INT NULL,
        slug VARCHAR(200) NOT NULL UNIQUE,
        title_tr VARCHAR(255) NOT NULL,
        title_en VARCHAR(255) NOT NULL,
        content_tr MEDIUMTEXT,
        content_en MEDIUMTEXT,
        sort_order INT DEFAULT 0,
        status ENUM('active','inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_parent_id (parent_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
$pdo->exec("
    CREATE TABLE IF NOT EXISTS professional_committee_section_files (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_id INT NOT NULL,
        file_name VARCHAR(255) NOT NULL,
        relative_path VARCHAR(300) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_section_file (section_id, file_name),
        INDEX idx_section_created (section_id, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
$pdo->exec("
    CREATE TABLE IF NOT EXISTS professional_committee_updates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_id INT NOT NULL,
        update_type ENUM('decision','announcement') DEFAULT 'announcement',
        title_tr VARCHAR(255) NOT NULL,
        title_en VARCHAR(255) DEFAULT '',
        content_tr MEDIUMTEXT,
        content_en MEDIUMTEXT,
        published_at DATETIME NULL,
        status ENUM('draft','published') DEFAULT 'published',
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_section_status_date (section_id, status, published_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

function slugify($text) {
    $text = trim($text);
    $text = mb_strtolower($text, 'UTF-8');
    $map = [
        'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u'
    ];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function uniqueSlug(PDO $pdo, $slug, $id = null) {
    $base = $slug ?: 'bolum';
    $candidate = $base;
    $i = 1;
    while (true) {
        $sql = "SELECT id FROM professional_committee_sections WHERE slug = ?".($id ? " AND id != ?" : "");
        $stmt = $pdo->prepare($sql);
        $params = $id ? [$candidate, $id] : [$candidate];
        $stmt->execute($params);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$exists) {
            return $candidate;
        }
        $candidate = $base . '-' . $i;
        $i++;
    }
}

function sanitizeUploadFileBaseName($text) {
    $text = trim((string)$text);
    if ($text === '') {
        return '';
    }
    $text = mb_strtolower($text, 'UTF-8');
    $map = [
        'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u',
        'Ç' => 'c', 'Ğ' => 'g', 'İ' => 'i', 'Ö' => 'o', 'Ş' => 's', 'Ü' => 'u'
    ];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9\-_ ]/u', '-', $text);
    $text = preg_replace('/[\s\-]+/u', '-', $text);
    return trim((string)$text, '-');
}

function getCommitteeFileDisplayName($fileName) {
    $base = (string)pathinfo($fileName, PATHINFO_FILENAME);
    $ext = (string)pathinfo($fileName, PATHINFO_EXTENSION);
    $base = str_replace(['-', '_'], ' ', $base);
    $base = trim((string)preg_replace('/\s+/u', ' ', $base));
    if ($base === '') {
        $base = 'dosya';
    }
    return $ext !== '' ? ($base . '.' . strtolower($ext)) : $base;
}

function getRecentCommitteeFiles(PDO $pdo, $sectionId, $limit = 10) {
    $result = [];
    if ((int)$sectionId <= 0) {
        return $result;
    }
    $stmt = $pdo->prepare("
        SELECT file_name, relative_path, created_at
        FROM professional_committee_section_files
        WHERE section_id = :section_id
        ORDER BY created_at DESC, id DESC
        LIMIT " . (int)$limit
    );
    $stmt->execute([':section_id' => (int)$sectionId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $filePath = __DIR__ . '/../' . $row['relative_path'];
        if (!is_file($filePath)) {
            continue;
        }
        $result[] = [
            'name' => $row['file_name'],
            'display_name' => getCommitteeFileDisplayName($row['file_name']),
            'relative' => $row['relative_path'],
            'admin_url' => '../' . $row['relative_path'],
            'size' => filesize($filePath),
            'created_at' => $row['created_at']
        ];
    }
    return $result;
}

function getCommitteeUpdates(PDO $pdo, $sectionId) {
    if ((int)$sectionId <= 0) {
        return [];
    }
    $stmt = $pdo->prepare("
        SELECT *
        FROM professional_committee_updates
        WHERE section_id = :section_id
        ORDER BY sort_order ASC, COALESCE(published_at, created_at) DESC, id DESC
    ");
    $stmt->execute([':section_id' => (int)$sectionId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function extractCommitteeNumberFromSection(array $section = null) {
    if (!$section) {
        return null;
    }
    $title = (string)($section['title_tr'] ?? '');
    if (preg_match('/^\s*(\d{1,2})\s*\./u', $title, $m)) {
        return str_pad((string)((int)$m[1]), 2, '0', STR_PAD_LEFT);
    }
    $slug = (string)($section['slug'] ?? '');
    if (preg_match('/grup-(\d{1,2})$/i', $slug, $m2)) {
        return str_pad((string)((int)$m2[1]), 2, '0', STR_PAD_LEFT);
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'upload_file') {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $sectionId = (int)($_POST['section_id'] ?? 0);
            if ($sectionId <= 0) {
                throw new RuntimeException('Dosya yuklemek icin once menuyu kaydedin.');
            }
            if (!isset($_FILES['committee_file']) || $_FILES['committee_file']['error'] !== UPLOAD_ERR_OK) {
                throw new RuntimeException('Gecerli bir dosya secilmedi.');
            }

            $uploadDir = '../uploads/professional-committees/files/';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                throw new RuntimeException('Yukleme klasoru olusturulamadi.');
            }

            $file = $_FILES['committee_file'];
            $originalName = $file['name'] ?? 'dosya';
            $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', 'jpg', 'jpeg', 'png', 'webp'];
            $maxSize = 50 * 1024 * 1024;
            if (!in_array($fileExt, $allowedExtensions, true)) {
                throw new RuntimeException('Desteklenmeyen dosya turu.');
            }
            if (($file['size'] ?? 0) > $maxSize) {
                throw new RuntimeException('Dosya boyutu cok buyuk. Maksimum 50 MB.');
            }

            $customName = trim((string)($_POST['committee_file_name'] ?? ''));
            $candidateBaseName = $customName !== '' ? $customName : pathinfo($originalName, PATHINFO_FILENAME);
            $safeBaseName = sanitizeUploadFileBaseName($candidateBaseName);
            if ($safeBaseName === '') {
                $safeBaseName = 'dosya';
            }

            $newFileName = $safeBaseName . '.' . $fileExt;
            $targetPath = $uploadDir . $newFileName;
            $suffix = 2;
            while (file_exists($targetPath)) {
                $newFileName = $safeBaseName . '-' . $suffix . '.' . $fileExt;
                $targetPath = $uploadDir . $newFileName;
                $suffix++;
            }

            if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                throw new RuntimeException('Dosya yuklenirken bir hata olustu.');
            }

            $fileUrl = 'uploads/professional-committees/files/' . $newFileName;
            $stmt = $pdo->prepare("
                INSERT INTO professional_committee_section_files (section_id, file_name, relative_path)
                VALUES (:section_id, :file_name, :relative_path)
                ON DUPLICATE KEY UPDATE relative_path = VALUES(relative_path), created_at = CURRENT_TIMESTAMP
            ");
            $stmt->execute([
                ':section_id' => $sectionId,
                ':file_name' => $newFileName,
                ':relative_path' => $fileUrl
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Dosya yuklendi.',
                'file_name' => $newFileName,
                'display_name' => getCommitteeFileDisplayName($newFileName),
                'file_url' => $fileUrl,
                'admin_url' => '../' . $fileUrl,
                'file_size' => filesize($targetPath)
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($action === 'delete_file') {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $sectionId = (int)($_POST['section_id'] ?? 0);
            $fileName = trim((string)($_POST['file_name'] ?? ''));
            if ($sectionId <= 0 || $fileName === '') {
                throw new RuntimeException('Gecersiz istek.');
            }
            if (!preg_match('/^[a-zA-Z0-9._-]+$/', $fileName)) {
                throw new RuntimeException('Gecersiz dosya adi.');
            }

            $pdo->beginTransaction();
            $find = $pdo->prepare("
                SELECT id FROM professional_committee_section_files
                WHERE section_id = :section_id AND file_name = :file_name
                LIMIT 1
            ");
            $find->execute([':section_id' => $sectionId, ':file_name' => $fileName]);
            $linkId = (int)$find->fetchColumn();
            if ($linkId <= 0) {
                throw new RuntimeException('Dosya kaydi bulunamadi.');
            }

            $deleteLink = $pdo->prepare("DELETE FROM professional_committee_section_files WHERE id = :id");
            $deleteLink->execute([':id' => $linkId]);

            $cnt = $pdo->prepare("SELECT COUNT(*) FROM professional_committee_section_files WHERE file_name = :file_name");
            $cnt->execute([':file_name' => $fileName]);
            $remaining = (int)$cnt->fetchColumn();

            $targetPath = realpath(__DIR__ . '/../uploads/professional-committees/files') . DIRECTORY_SEPARATOR . $fileName;
            if ($remaining === 0 && is_file($targetPath)) {
                unlink($targetPath);
            }
            $pdo->commit();

            echo json_encode(['success' => true, 'message' => 'Dosya silindi.'], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            echo json_encode(['success' => false, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($action === 'update_tree') {
        header('Content-Type: application/json');
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!isset($input['nodes']) || !is_array($input['nodes'])) {
                echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
                exit;
            }
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("UPDATE professional_committee_sections SET parent_id = :parent_id, sort_order = :sort_order WHERE id = :id");
            foreach ($input['nodes'] as $node) {
                $stmt->execute([
                    ':id' => $node['id'],
                    ':parent_id' => $node['parent_id'] ?: null,
                    ':sort_order' => $node['sort_order']
                ]);
            }
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Sıralama güncellendi']);
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    if (isset($_POST['save_update'])) {
        $sectionId = (int)($_POST['section_id'] ?? 0);
        if ($sectionId > 0) {
            $stmt = $pdo->prepare("
                INSERT INTO professional_committee_updates
                (section_id, update_type, title_tr, title_en, content_tr, content_en, published_at, status, sort_order)
                VALUES
                (:section_id, :update_type, :title_tr, :title_en, :content_tr, :content_en, :published_at, :status, :sort_order)
            ");
            $stmt->execute([
                ':section_id' => $sectionId,
                ':update_type' => ($_POST['update_type'] ?? 'announcement') === 'decision' ? 'decision' : 'announcement',
                ':title_tr' => trim((string)($_POST['update_title_tr'] ?? '')),
                ':title_en' => trim((string)($_POST['update_title_en'] ?? '')),
                ':content_tr' => '',
                ':content_en' => '',
                ':published_at' => !empty($_POST['published_at']) ? $_POST['published_at'] : date('Y-m-d H:i:s'),
                ':status' => ($_POST['update_status'] ?? 'published') === 'draft' ? 'draft' : 'published',
                ':sort_order' => (int)($_POST['update_sort_order'] ?? 0)
            ]);
            $message = 'Karar/aciklama kaydedildi.';
            $messageType = 'success';
        } else {
            $message = 'Kayit icin gecerli menu secilmedi.';
            $messageType = 'error';
        }
        $action = 'edit';
        $id = $sectionId ?: $id;
    } elseif (isset($_POST['delete_update'])) {
        $sectionId = (int)($_POST['section_id'] ?? 0);
        $updateId = (int)($_POST['update_id'] ?? 0);
        if ($sectionId > 0 && $updateId > 0) {
            $stmt = $pdo->prepare("DELETE FROM professional_committee_updates WHERE id = :id AND section_id = :section_id");
            $stmt->execute([':id' => $updateId, ':section_id' => $sectionId]);
            $message = 'Kayit silindi.';
            $messageType = 'success';
        }
        $action = 'edit';
        $id = $sectionId ?: $id;
    } elseif (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM professional_committee_sections WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Bölüm başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $titleTr = $_POST['title_tr'] ?? '';
        $titleEn = $_POST['title_en'] ?? '';
        $slugInput = trim($_POST['slug'] ?? '');
        $slug = $slugInput ?: slugify($titleTr ?: $titleEn);
        $slug = uniqueSlug($pdo, $slug, $id);

        $data = [
            ':slug' => $slug,
            ':parent_id' => !empty($_POST['parent_id']) ? $_POST['parent_id'] : null,
            ':title_tr' => $titleTr,
            ':title_en' => $titleEn,
            ':content_tr' => $_POST['content_tr'] ?? '',
            ':content_en' => $_POST['content_en'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];

        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE professional_committee_sections SET slug = :slug, parent_id = :parent_id, title_tr = :title_tr, title_en = :title_en, content_tr = :content_tr, content_en = :content_en, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Bölüm başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO professional_committee_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status) VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, :status)");
            $message = 'Bölüm başarıyla eklendi.';
        }

        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

$sectionItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM professional_committee_sections WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $sectionItem = $stmt->fetch();
    if (!$sectionItem) {
        $action = 'list';
    }
}
$currentSectionId = !empty($sectionItem['id']) ? (int)$sectionItem['id'] : 0;
$currentCommitteeNumber = extractCommitteeNumberFromSection($sectionItem ?: null);
$recentCommitteeFiles = getRecentCommitteeFiles($pdo, $currentSectionId, 10);
$committeeUpdates = getCommitteeUpdates($pdo, $currentSectionId);

$sectionsList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM professional_committee_sections ORDER BY sort_order ASC, id ASC");
    $sectionsList = $stmt->fetchAll();
}
$parentOptions = $pdo->query("SELECT id, title_tr FROM professional_committee_sections WHERE parent_id IS NULL ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
$sectionTitleMap = [];
foreach ($sectionsList as $s) {
    $sectionTitleMap[$s['id']] = $s['title_tr'];
}
$sectionsByParent = [];
foreach ($sectionsList as $section) {
    $parentId = $section['parent_id'] ?: 0;
    if (!isset($sectionsByParent[$parentId])) {
        $sectionsByParent[$parentId] = [];
    }
    $sectionsByParent[$parentId][] = $section;
}

function renderSectionTree($parentId, $sectionsByParent) {
    if (empty($sectionsByParent[$parentId])) {
        return;
    }
    echo '<ul class="committee-tree" data-parent-id="' . (int)$parentId . '">';
    foreach ($sectionsByParent[$parentId] as $item) {
        echo '<li class="committee-node" data-id="' . (int)$item['id'] . '">';
        echo '<div class="committee-node-row">';
        echo '<span class="committee-handle"><i class="fas fa-grip-vertical"></i></span>';
        echo '<span class="committee-title">' . htmlspecialchars($item['title_tr']) . '</span>';
        echo '<span class="committee-slug">' . htmlspecialchars($item['slug']) . '</span>';
        echo '<a class="btn btn-sm btn-primary" href="?action=edit&id=' . (int)$item['id'] . '">Düzenle</a>';
        echo '</div>';
        renderSectionTree($item['id'], $sectionsByParent);
        echo '</li>';
    }
    echo '</ul>';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meslek Komiteleri - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.7.0/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        .committee-tree {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .committee-node {
            margin: 6px 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #fff;
        }
        .committee-node-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
        }
        .committee-tree .committee-tree {
            margin: 6px 0 10px 24px;
            padding-left: 10px;
            border-left: 2px solid #e5e7eb;
        }
        .committee-handle {
            cursor: grab;
            color: #6b7280;
        }
        .committee-title {
            font-weight: 600;
            color: #111827;
        }
        .committee-slug {
            font-size: 12px;
            color: #6b7280;
            margin-left: auto;
            margin-right: 10px;
        }
        .committee-node.sortable-ghost {
            background: #f3f4f6;
            border-style: dashed;
        }
        .committee-edit-page {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 16px;
            align-items: start;
        }
        .committee-side-panel {
            background: #f8fbff;
            border: 1px solid #d9e6f5;
            border-radius: 10px;
            padding: 12px;
            position: sticky;
            top: 78px;
        }
        .committee-subcard {
            margin-top: 12px;
            border-top: 1px dashed #cfdff1;
            padding-top: 10px;
        }
        .committee-update-item {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px 10px;
            margin-bottom: 8px;
        }
        @media (max-width: 1200px) {
            .committee-edit-page {
                grid-template-columns: 1fr;
            }
            .committee-side-panel {
                position: static;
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
                <h1>Meslek Komiteleri Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Bölüm Ekle</a>
                <?php else: ?>
                    <a href="professional-committees.php" class="btn btn-primary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="info-banner" style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #2196f3;">
                    <i class="fas fa-info-circle" style="color: #2196f3; margin-right: 8px;"></i>
                    Sürükle bırak ile üst menü, alt menü ve sıralamayı düzenleyebilirsiniz.
                </div>
                <div class="table-container" style="margin-bottom: 20px;">
                    <?php renderSectionTree(0, $sectionsByParent); ?>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Üst Menü</th>
                                <th>Başlık (TR)</th>
                                <th>Slug</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($sectionsList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">Henüz bölüm bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($sectionsList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo $item['parent_id'] ? htmlspecialchars($sectionTitleMap[$item['parent_id']] ?? '-') : '-'; ?></td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($item['slug']); ?></td>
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
                <div class="committee-edit-page">
                    <div class="form-container">
                        <form method="POST">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Başlık (Türkçe) *</label>
                                    <input type="text" name="title_tr" value="<?php echo htmlspecialchars($sectionItem['title_tr'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Başlık (English) *</label>
                                    <input type="text" name="title_en" value="<?php echo htmlspecialchars($sectionItem['title_en'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Slug</label>
                                <input type="text" name="slug" value="<?php echo htmlspecialchars($sectionItem['slug'] ?? ''); ?>" placeholder="otomatik oluşturulur">
                            </div>

                            <div class="form-group">
                                <label>Üst Menü (Parent)</label>
                                <select name="parent_id">
                                    <option value="">Ana Menü (Üst Seviye)</option>
                                    <?php foreach ($parentOptions as $parent): ?>
                                        <?php if ($sectionItem && (int)$sectionItem['id'] === (int)$parent['id']) continue; ?>
                                        <option value="<?php echo $parent['id']; ?>" <?php echo ($sectionItem['parent_id'] ?? null) == $parent['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($parent['title_tr']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>İçerik (Türkçe)</label>
                                <textarea name="content_tr" id="content_tr" rows="10"><?php echo htmlspecialchars($sectionItem['content_tr'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>İçerik (English)</label>
                                <textarea name="content_en" id="content_en" rows="10"><?php echo htmlspecialchars($sectionItem['content_en'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Sıra</label>
                                    <input type="number" name="sort_order" value="<?php echo $sectionItem['sort_order'] ?? 0; ?>" min="0">
                                </div>

                                <div class="form-group">
                                    <label>Durum</label>
                                    <select name="status">
                                        <option value="active" <?php echo ($sectionItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="inactive" <?php echo ($sectionItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                                <a href="professional-committees.php" class="btn btn-danger">İptal</a>
                            </div>
                        </form>
                    </div>
                    <aside class="committee-side-panel">
                        <?php if (!empty($currentCommitteeNumber)): ?>
                            <a href="professional-committee-members.php?committee=<?php echo urlencode($currentCommitteeNumber); ?>" class="btn btn-primary" style="width:100%; margin-bottom:10px;">
                                <i class="fas fa-users"></i> Bu Komitenin Uyelerini Yonet
                            </a>
                        <?php endif; ?>
                        <label style="margin-bottom:8px; display:block; font-weight:600;">Dosya Yükleme ve Link Ekleme</label>
                        <?php if (empty($sectionItem['id'])): ?>
                            <small style="display:block; color:#b45309; margin-bottom:10px;">Bu alana dosya yuklemek icin once menuyu kaydedin.</small>
                        <?php endif; ?>
                        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-bottom:10px;">
                            <input type="text" id="committee_file_name_input" placeholder="Dosya adi (opsiyonel)" style="width:100%;">
                            <input type="file" id="committee_file_input" style="max-width:100%;">
                            <button type="button" id="committee_file_upload_btn" class="btn btn-primary">Dosya Yükle</button>
                            <small style="color:#556; font-size:12px;">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR, JPG, PNG, WEBP (Maks. 50MB)</small>
                        </div>
                        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                            <input type="text" id="committee_uploaded_link" readonly placeholder="Yuklenen dosya linki burada gorunecek" style="flex:1; min-width:220px;">
                            <button type="button" id="committee_copy_link_btn" class="btn btn-secondary">Linki Kopyala</button>
                            <button type="button" id="committee_insert_link_btn" class="btn btn-success">Secili Metne Link Ekle</button>
                        </div>
                        <small id="committee_file_status" style="display:block; margin-top:8px; color:#556;"></small>

                        <div class="committee-subcard">
                            <div style="font-weight:600; margin-bottom:8px;">Bu Menuye Ait Son Yuklenen Dosyalar</div>
                            <small id="committee_recent_files_empty" style="color:#6b7280; <?php echo empty($recentCommitteeFiles) ? '' : 'display:none;'; ?>">Bu menu icin yuklenmis dosya yok.</small>
                            <div id="committee_recent_files_list" style="display:grid; gap:6px; <?php echo empty($recentCommitteeFiles) ? 'display:none;' : ''; ?>">
                                <?php foreach ($recentCommitteeFiles as $f): ?>
                                    <div class="committee-file-row" data-link="<?php echo htmlspecialchars($f['relative']); ?>" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:13px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:8px 10px;">
                                        <a href="<?php echo htmlspecialchars($f['admin_url']); ?>" target="_blank" rel="noopener" style="font-weight:600; text-decoration:none; color:#1f4f7a;" title="<?php echo htmlspecialchars($f['name']); ?>">
                                            <?php echo htmlspecialchars($f['display_name']); ?>
                                        </a>
                                        <span style="color:#6b7280;">(<?php echo number_format((float)$f['size'] / 1024, 1); ?> KB)</span>
                                        <button type="button" class="btn btn-sm btn-secondary committee-copy-item-link" data-link="<?php echo htmlspecialchars($f['relative']); ?>" style="margin-left:auto;">Linki Kopyala</button>
                                        <button type="button" class="btn btn-sm btn-danger committee-delete-item-file" data-file="<?php echo htmlspecialchars($f['name']); ?>">Sil</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="committee-subcard">
                            <div style="font-weight:600; margin-bottom:8px;">Karar ve Aciklama Ekle</div>
                            <?php if ($currentSectionId <= 0): ?>
                                <small style="color:#6b7280;">Bu alani kullanmak icin once menuyu kaydedin.</small>
                            <?php else: ?>
                                <form method="POST">
                                    <input type="hidden" name="section_id" value="<?php echo (int)$currentSectionId; ?>">
                                    <div class="form-group">
                                        <label>Tur</label>
                                        <select name="update_type">
                                            <option value="announcement">Aciklama</option>
                                            <option value="decision">Karar</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Baslik (TR)</label>
                                        <input type="text" name="update_title_tr" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Baslik (EN)</label>
                                        <input type="text" name="update_title_en">
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Yayin Tarihi</label>
                                            <input type="datetime-local" name="published_at">
                                        </div>
                                        <div class="form-group">
                                            <label>Durum</label>
                                            <select name="update_status">
                                                <option value="published">Yayinda</option>
                                                <option value="draft">Taslak</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Sira</label>
                                        <input type="number" name="update_sort_order" value="0" min="0">
                                    </div>
                                    <button type="submit" name="save_update" class="btn btn-success">Kaydi Ekle</button>
                                </form>
                                <div style="margin-top:10px;">
                                    <?php if (empty($committeeUpdates)): ?>
                                        <small style="color:#6b7280;">Bu menu icin kayit yok.</small>
                                    <?php else: ?>
                                        <?php foreach ($committeeUpdates as $upd): ?>
                                            <div class="committee-update-item">
                                                <div style="font-weight:600;"><?php echo htmlspecialchars($upd['title_tr']); ?></div>
                                                <small style="color:#6b7280;">
                                                    <?php echo $upd['update_type'] === 'decision' ? 'Karar' : 'Aciklama'; ?> |
                                                    <?php echo $upd['status'] === 'published' ? 'Yayinda' : 'Taslak'; ?>
                                                </small>
                                                <form method="POST" style="margin-top:6px;">
                                                    <input type="hidden" name="section_id" value="<?php echo (int)$currentSectionId; ?>">
                                                    <input type="hidden" name="update_id" value="<?php echo (int)$upd['id']; ?>">
                                                    <button type="submit" name="delete_update" class="btn btn-sm btn-danger" onclick="return confirm('Bu kaydi silmek istiyor musunuz?');">Sil</button>
                                                </form>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </aside>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        async function copyToClipboard(text) {
            if (!text) return false;
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
                return true;
            }
            const helper = document.createElement('textarea');
            helper.value = text;
            helper.style.position = 'fixed';
            helper.style.left = '-9999px';
            document.body.appendChild(helper);
            helper.select();
            const ok = document.execCommand('copy');
            document.body.removeChild(helper);
            return ok;
        }

        function escapeHtml(text) {
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        tinymce.init({
            selector: '#content_tr,#content_en',
            height: 300,
            menubar: false,
            plugins: 'lists link table code',
            toolbar: 'undo redo | bold italic underline | bullist numlist | link | table | code',
            branding: false
        });

        document.addEventListener('DOMContentLoaded', function() {
            const currentSectionId = <?php echo (int)$currentSectionId; ?>;
            const fileInput = document.getElementById('committee_file_input');
            const fileNameInput = document.getElementById('committee_file_name_input');
            const uploadBtn = document.getElementById('committee_file_upload_btn');
            const linkInput = document.getElementById('committee_uploaded_link');
            const copyBtn = document.getElementById('committee_copy_link_btn');
            const insertBtn = document.getElementById('committee_insert_link_btn');
            const statusEl = document.getElementById('committee_file_status');
            const recentFilesListEl = document.getElementById('committee_recent_files_list');
            const recentFilesEmptyEl = document.getElementById('committee_recent_files_empty');

            function toggleRecentFilesEmptyState() {
                if (!recentFilesListEl || !recentFilesEmptyEl) return;
                const hasItem = recentFilesListEl.children.length > 0;
                recentFilesListEl.style.display = hasItem ? 'grid' : 'none';
                recentFilesEmptyEl.style.display = hasItem ? 'none' : 'block';
            }

            function bindCopyButton(btn) {
                btn.addEventListener('click', async function() {
                    const link = (btn.getAttribute('data-link') || '').trim();
                    if (!link) return;
                    const ok = await copyToClipboard(link);
                    statusEl.textContent = ok ? 'Dosya linki panoya kopyalandi.' : 'Link kopyalanamadi.';
                    statusEl.style.color = ok ? '#166534' : '#b91c1c';
                    if (ok) linkInput.value = link;
                });
            }

            function bindDeleteButton(btn) {
                btn.addEventListener('click', async function() {
                    const fileName = (btn.getAttribute('data-file') || '').trim();
                    if (!fileName || !confirm('Bu dosyayi silmek istiyor musunuz?')) return;
                    btn.disabled = true;
                    const oldText = btn.textContent;
                    btn.textContent = 'Siliniyor...';
                    try {
                        const formData = new FormData();
                        formData.append('file_name', fileName);
                        formData.append('section_id', String(currentSectionId));
                        const response = await fetch('professional-committees.php?action=delete_file', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await response.json();
                        if (!data.success) throw new Error(data.message || 'Dosya silinemedi.');
                        const row = btn.closest('.committee-file-row');
                        if (row) row.remove();
                        toggleRecentFilesEmptyState();
                        statusEl.textContent = 'Dosya silindi.';
                        statusEl.style.color = '#166534';
                    } catch (err) {
                        statusEl.textContent = err.message || 'Dosya silme hatasi.';
                        statusEl.style.color = '#b91c1c';
                        btn.disabled = false;
                        btn.textContent = oldText;
                    }
                });
            }

            function addRecentFileRow(data) {
                if (!recentFilesListEl || !data || !data.file_name || !data.file_url) return;
                const kb = ((Number(data.file_size) || 0) / 1024).toFixed(1);
                const row = document.createElement('div');
                row.className = 'committee-file-row';
                row.setAttribute('data-link', data.file_url);
                row.style.cssText = 'display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:13px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:8px 10px;';
                row.innerHTML = '<a href="' + escapeHtml(data.admin_url || ('../' + data.file_url)) + '" target="_blank" rel="noopener" style="font-weight:600; text-decoration:none; color:#1f4f7a;" title="' + escapeHtml(data.file_name) + '">' + escapeHtml(data.display_name || data.file_name) + '</a>'
                    + '<span style="color:#6b7280;">(' + escapeHtml(kb) + ' KB)</span>'
                    + '<button type="button" class="btn btn-sm btn-secondary committee-copy-item-link" data-link="' + escapeHtml(data.file_url) + '" style="margin-left:auto;">Linki Kopyala</button>'
                    + '<button type="button" class="btn btn-sm btn-danger committee-delete-item-file" data-file="' + escapeHtml(data.file_name) + '">Sil</button>';
                recentFilesListEl.prepend(row);
                bindCopyButton(row.querySelector('.committee-copy-item-link'));
                bindDeleteButton(row.querySelector('.committee-delete-item-file'));
                while (recentFilesListEl.children.length > 10) {
                    recentFilesListEl.removeChild(recentFilesListEl.lastElementChild);
                }
                toggleRecentFilesEmptyState();
            }

            if (uploadBtn && currentSectionId <= 0) uploadBtn.disabled = true;

            if (uploadBtn && fileInput && linkInput) {
                fileInput.addEventListener('change', function() {
                    if (!fileNameInput || !fileInput.files || !fileInput.files[0]) return;
                    if (fileNameInput.value.trim() !== '') return;
                    const selectedName = fileInput.files[0].name || '';
                    const dotIndex = selectedName.lastIndexOf('.');
                    fileNameInput.value = dotIndex > 0 ? selectedName.slice(0, dotIndex) : selectedName;
                });

                uploadBtn.addEventListener('click', async function() {
                    if (currentSectionId <= 0) {
                        statusEl.textContent = 'Dosya yuklemek icin once menuyu kaydedin.';
                        statusEl.style.color = '#b45309';
                        return;
                    }
                    if (!fileInput.files || !fileInput.files[0]) {
                        statusEl.textContent = 'Lutfen dosya secin.';
                        statusEl.style.color = '#b45309';
                        return;
                    }
                    const formData = new FormData();
                    formData.append('committee_file', fileInput.files[0]);
                    formData.append('section_id', String(currentSectionId));
                    if (fileNameInput && fileNameInput.value.trim() !== '') {
                        formData.append('committee_file_name', fileNameInput.value.trim());
                    }
                    uploadBtn.disabled = true;
                    uploadBtn.textContent = 'Yukleniyor...';
                    statusEl.textContent = '';
                    try {
                        const response = await fetch('professional-committees.php?action=upload_file', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await response.json();
                        if (!data.success) throw new Error(data.message || 'Dosya yuklenemedi.');
                        linkInput.value = data.file_url;
                        addRecentFileRow(data);
                        statusEl.textContent = 'Dosya yuklendi.';
                        statusEl.style.color = '#166534';
                        if (fileNameInput) fileNameInput.value = '';
                    } catch (err) {
                        statusEl.textContent = err.message || 'Yukleme hatasi.';
                        statusEl.style.color = '#b91c1c';
                    } finally {
                        uploadBtn.disabled = currentSectionId <= 0;
                        uploadBtn.textContent = 'Dosya Yükle';
                    }
                });
            }

            if (copyBtn && linkInput && statusEl) {
                copyBtn.addEventListener('click', async function() {
                    const value = (linkInput.value || '').trim();
                    if (!value) return;
                    const ok = await copyToClipboard(value);
                    statusEl.textContent = ok ? 'Link panoya kopyalandi.' : 'Link kopyalanamadi.';
                    statusEl.style.color = ok ? '#166534' : '#b91c1c';
                });
            }

            document.querySelectorAll('.committee-copy-item-link').forEach(bindCopyButton);
            document.querySelectorAll('.committee-delete-item-file').forEach(bindDeleteButton);
            toggleRecentFilesEmptyState();

            if (insertBtn && linkInput && statusEl) {
                insertBtn.addEventListener('click', function() {
                    const fileUrl = (linkInput.value || '').trim();
                    if (!fileUrl) return;
                    let editor = tinymce.activeEditor;
                    if (!editor || !['content_tr', 'content_en'].includes(editor.id)) {
                        editor = tinymce.get('content_tr') || tinymce.get('content_en');
                    }
                    if (!editor) return;
                    editor.focus();
                    const selectedText = (editor.selection.getContent({ format: 'text' }) || '').trim();
                    if (!selectedText) {
                        statusEl.textContent = 'Lutfen editor icerisinde metin secin.';
                        statusEl.style.color = '#b45309';
                        return;
                    }
                    editor.selection.setContent('<a href="' + escapeHtml(fileUrl) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(selectedText) + '</a>');
                    statusEl.textContent = 'Secili metne link eklendi.';
                    statusEl.style.color = '#166534';
                });
            }
        });

        function initNestedSortable() {
            document.querySelectorAll('.committee-tree').forEach(function(list) {
                Sortable.create(list, {
                    group: 'committee-tree',
                    animation: 150,
                    handle: '.committee-handle',
                    ghostClass: 'sortable-ghost',
                    fallbackOnBody: true,
                    swapThreshold: 0.65,
                    onEnd: function() {
                        updateTreeOrder();
                    }
                });
            });
        }

        function buildTreeNodes() {
            const nodes = [];
            document.querySelectorAll('.committee-tree').forEach(function(list) {
                const parentId = parseInt(list.getAttribute('data-parent-id') || '0', 10);
                Array.from(list.children).forEach(function(li, index) {
                    const id = parseInt(li.getAttribute('data-id') || '0', 10);
                    nodes.push({
                        id: id,
                        parent_id: parentId || null,
                        sort_order: index + 1
                    });
                });
            });
            return nodes;
        }

        function updateTreeOrder() {
            const nodes = buildTreeNodes();
            fetch('professional-committees.php?action=update_tree', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ nodes: nodes })
            }).then(response => response.json())
              .then(data => {
                  if (!data.success) {
                      alert('Sıralama güncellenemedi: ' + (data.message || 'Bilinmeyen hata'));
                  }
              })
              .catch(() => {
                  alert('Sıralama güncellenirken hata oluştu.');
              });
        }

        initNestedSortable();
    </script>
</body>
</html>



