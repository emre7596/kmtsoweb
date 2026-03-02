<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$prefillParentId = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : null;
$message = '';
$messageType = '';

$pdo->exec("
    CREATE TABLE IF NOT EXISTS trade_registry_sections (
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
    CREATE TABLE IF NOT EXISTS trade_registry_section_files (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_id INT NOT NULL,
        file_name VARCHAR(255) NOT NULL,
        relative_path VARCHAR(300) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_section_file (section_id, file_name),
        INDEX idx_section_created (section_id, created_at),
        INDEX idx_file_name (file_name)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
$columns = $pdo->query("SHOW COLUMNS FROM trade_registry_sections")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('parent_id', $columns, true)) {
    $pdo->exec("ALTER TABLE trade_registry_sections ADD COLUMN parent_id INT NULL AFTER id");
    $pdo->exec("ALTER TABLE trade_registry_sections ADD INDEX idx_parent_id (parent_id)");
}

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
        $sql = "SELECT id FROM trade_registry_sections WHERE slug = ?".($id ? " AND id != ?" : "");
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

function getDescendantIds(PDO $pdo, $id) {
    $ids = [];
    $queue = [$id];
    while (!empty($queue)) {
        $placeholders = implode(',', array_fill(0, count($queue), '?'));
        $stmt = $pdo->prepare("SELECT id FROM trade_registry_sections WHERE parent_id IN ($placeholders)");
        $stmt->execute($queue);
        $children = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $queue = [];
        foreach ($children as $childId) {
            if (!in_array($childId, $ids, true)) {
                $ids[] = (int)$childId;
                $queue[] = (int)$childId;
            }
        }
    }
    return $ids;
}

function getRecentTradeRegistryFiles(PDO $pdo, $sectionId, $limit = 10) {
    $dir = __DIR__ . '/../uploads/trade-registry/files';
    $result = [];
    if (!is_dir($dir) || (int)$sectionId <= 0) {
        return $result;
    }

    $stmt = $pdo->prepare("
        SELECT file_name, relative_path, created_at
        FROM trade_registry_section_files
        WHERE section_id = :section_id
        ORDER BY created_at DESC, id DESC
        LIMIT " . (int)$limit
    );
    $stmt->execute([':section_id' => (int)$sectionId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        return $result;
    }

    foreach ($rows as $row) {
        $name = (string)$row['file_name'];
        $relative = (string)$row['relative_path'];
        $filePath = realpath($dir . '/' . $name);
        if ($filePath === false || !is_file($filePath)) {
            continue;
        }
        $result[] = [
            'name' => $name,
            'display_name' => getRegistryFileDisplayName($name),
            'relative' => $relative,
            'admin_url' => '../' . $relative,
            'size' => filesize($filePath),
            'mtime' => strtotime((string)$row['created_at']),
        ];
    }
    return $result;
}

function getRegistryFileDisplayName($fileName) {
    $base = (string)pathinfo($fileName, PATHINFO_FILENAME);
    $ext = (string)pathinfo($fileName, PATHINFO_EXTENSION);
    $base = preg_replace('/-\d{8}-\d{6}-[a-z0-9]{6}$/i', '', $base);
    $base = str_replace(['-', '_'], ' ', $base);
    $base = trim((string)preg_replace('/\s+/u', ' ', $base));
    if ($base === '') {
        $base = 'dosya';
    }
    return $ext !== '' ? ($base . '.' . strtolower($ext)) : $base;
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'upload_file') {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $sectionId = (int)($_POST['section_id'] ?? 0);
            if ($sectionId <= 0) {
                throw new RuntimeException('Dosya yuklemek icin once menuyu kaydedin.');
            }
            $sectionCheck = $pdo->prepare("SELECT id FROM trade_registry_sections WHERE id = :id");
            $sectionCheck->execute([':id' => $sectionId]);
            if (!$sectionCheck->fetchColumn()) {
                throw new RuntimeException('Gecerli menu bulunamadi.');
            }

            if (!isset($_FILES['registry_file']) || $_FILES['registry_file']['error'] !== UPLOAD_ERR_OK) {
                throw new RuntimeException('Geçerli bir dosya seçilmedi.');
            }

            $uploadDir = '../uploads/trade-registry/files/';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                throw new RuntimeException('Yükleme klasörü oluşturulamadı.');
            }

            $file = $_FILES['registry_file'];
            $originalName = $file['name'] ?? 'dosya';
            $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', 'jpg', 'jpeg', 'png', 'webp'];
            $maxSize = 50 * 1024 * 1024; // 50 MB

            if (!in_array($fileExt, $allowedExtensions, true)) {
                throw new RuntimeException('Desteklenmeyen dosya türü.');
            }
            if (($file['size'] ?? 0) > $maxSize) {
                throw new RuntimeException('Dosya boyutu çok büyük. Maksimum 50 MB.');
            }

            $customName = $_POST['registry_file_name'] ?? '';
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
                throw new RuntimeException('Dosya yüklenirken bir hata oluştu.');
            }

            $fileUrl = 'uploads/trade-registry/files/' . $newFileName;
            $linkStmt = $pdo->prepare("
                INSERT INTO trade_registry_section_files (section_id, file_name, relative_path)
                VALUES (:section_id, :file_name, :relative_path)
                ON DUPLICATE KEY UPDATE relative_path = VALUES(relative_path), created_at = CURRENT_TIMESTAMP
            ");
            $linkStmt->execute([
                ':section_id' => $sectionId,
                ':file_name' => $newFileName,
                ':relative_path' => $fileUrl
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Dosya yüklendi.',
                'file_url' => $fileUrl,
                'file_name' => $newFileName,
                'display_name' => getRegistryFileDisplayName($newFileName),
                'file_size' => filesize($targetPath),
                'admin_url' => '../' . $fileUrl,
                'section_id' => $sectionId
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
            if ($sectionId <= 0) {
                throw new RuntimeException('Gecerli menu bulunamadi.');
            }
            if ($fileName === '') {
                throw new RuntimeException('Silinecek dosya belirtilmedi.');
            }
            if (!preg_match('/^[a-zA-Z0-9._-]+$/', $fileName)) {
                throw new RuntimeException('Geçersiz dosya adı.');
            }

            $linkCheck = $pdo->prepare("
                SELECT id
                FROM trade_registry_section_files
                WHERE section_id = :section_id AND file_name = :file_name
                LIMIT 1
            ");
            $linkCheck->execute([
                ':section_id' => $sectionId,
                ':file_name' => $fileName
            ]);
            $linkId = (int)$linkCheck->fetchColumn();
            if ($linkId <= 0) {
                throw new RuntimeException('Bu menuye ait dosya kaydi bulunamadi.');
            }

            $uploadDir = realpath(__DIR__ . '/../uploads/trade-registry/files');
            if ($uploadDir === false || !is_dir($uploadDir)) {
                throw new RuntimeException('Dosya klasörü bulunamadı.');
            }

            $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
            $pdo->beginTransaction();
            $deleteLinkStmt = $pdo->prepare("DELETE FROM trade_registry_section_files WHERE id = :id");
            $deleteLinkStmt->execute([':id' => $linkId]);

            $countStmt = $pdo->prepare("SELECT COUNT(*) FROM trade_registry_section_files WHERE file_name = :file_name");
            $countStmt->execute([':file_name' => $fileName]);
            $remainingCount = (int)$countStmt->fetchColumn();

            if ($remainingCount === 0 && is_file($targetPath)) {
                if (!is_writable($targetPath)) {
                    throw new RuntimeException('Dosya silinemiyor (yazma izni yok).');
                }
                if (!unlink($targetPath)) {
                    throw new RuntimeException('Dosya silinirken bir hata oluştu.');
                }
            }
            $pdo->commit();

            echo json_encode([
                'success' => true,
                'message' => 'Dosya silindi.',
                'file_name' => $fileName
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }
    if ($action === 'update_order') {
        header('Content-Type: application/json');
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!isset($input['sections']) || !is_array($input['sections'])) {
                echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
                exit;
            }
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("UPDATE trade_registry_sections SET sort_order = :sort_order WHERE id = :id");
            foreach ($input['sections'] as $section) {
                $stmt->execute([
                    ':id' => $section['id'],
                    ':sort_order' => $section['sort_order']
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
    if ($action === 'quick_update') {
        header('Content-Type: application/json');
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            $id = (int)($input['id'] ?? 0);
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Geçersiz kayıt']);
                exit;
            }
            $titleTr = trim($input['title_tr'] ?? '');
            $status = ($input['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
            $sortOrder = (int)($input['sort_order'] ?? 0);
            $parentId = !empty($input['parent_id']) ? (int)$input['parent_id'] : null;

            if ($parentId === $id) {
                echo json_encode(['success' => false, 'message' => 'Bir menü kendisinin üst menüsü olamaz.']);
                exit;
            }
            if ($parentId) {
                $descendants = getDescendantIds($pdo, $id);
                if (in_array($parentId, $descendants, true)) {
                    echo json_encode(['success' => false, 'message' => 'Bir menü kendi alt menüsünün altına taşınamaz.']);
                    exit;
                }
            }
            if ($titleTr === '') {
                echo json_encode(['success' => false, 'message' => 'Menü adı boş olamaz.']);
                exit;
            }

            $stmt = $pdo->prepare("UPDATE trade_registry_sections SET title_tr = :title_tr, parent_id = :parent_id, sort_order = :sort_order, status = :status WHERE id = :id");
            $stmt->execute([
                ':title_tr' => $titleTr,
                ':parent_id' => $parentId,
                ':sort_order' => $sortOrder,
                ':status' => $status,
                ':id' => $id
            ]);
            echo json_encode(['success' => true, 'message' => 'Güncellendi']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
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
            $stmt = $pdo->prepare("UPDATE trade_registry_sections SET parent_id = :parent_id, sort_order = :sort_order WHERE id = :id");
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
    if (isset($_POST['delete'])) {
        $deleteId = (int)($_POST['id'] ?? 0);
        if ($deleteId > 0) {
            $pdo->beginTransaction();
            try {
                $descendants = getDescendantIds($pdo, $deleteId);
                $allIds = array_merge([$deleteId], $descendants);
                $placeholders = implode(',', array_fill(0, count($allIds), '?'));
                $stmt = $pdo->prepare("DELETE FROM trade_registry_sections WHERE id IN ($placeholders)");
                $stmt->execute($allIds);
                $pdo->commit();
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $message = 'Silme sırasında hata oluştu.';
                $messageType = 'error';
                $action = 'list';
            }
        }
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
            $stmt = $pdo->prepare("UPDATE trade_registry_sections SET slug = :slug, parent_id = :parent_id, title_tr = :title_tr, title_en = :title_en, content_tr = :content_tr, content_en = :content_en, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Bölüm başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO trade_registry_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status) VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, :status)");
            $message = 'Bölüm başarıyla eklendi.';
        }

        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

$sectionItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM trade_registry_sections WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $sectionItem = $stmt->fetch();
    if (!$sectionItem) {
        $action = 'list';
    }
}

$sectionsList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM trade_registry_sections ORDER BY sort_order ASC, id ASC");
    $sectionsList = $stmt->fetchAll();
}
$parentOptions = $pdo->query("SELECT id, title_tr, parent_id, sort_order FROM trade_registry_sections ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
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

$sectionsFlatList = [];
$sectionsChildByParent = [];
$sectionsThirdLevel = [];
if ($action === 'list' && !empty($sectionsList)) {
    $parentSections = [];
    $childSections = [];
    foreach ($sectionsList as $section) {
        if (empty($section['parent_id'])) {
            $parentSections[] = $section;
        } else {
            $childSections[] = $section;
        }
    }
    $childMap = [];
    foreach ($childSections as $child) {
        $childMap[$child['id']] = $child;
    }
    foreach ($childSections as $child) {
        $parentId = $child['parent_id'];
        $isThirdLevel = isset($childMap[$parentId]);
        if ($isThirdLevel) {
            if (!isset($sectionsThirdLevel[$parentId])) {
                $sectionsThirdLevel[$parentId] = [];
            }
            $sectionsThirdLevel[$parentId][] = $child;
        } else {
            if (!isset($sectionsChildByParent[$parentId])) {
                $sectionsChildByParent[$parentId] = [];
            }
            $sectionsChildByParent[$parentId][] = $child;
        }
    }
    foreach ($parentSections as $parent) {
        $sectionsFlatList[] = $parent;
        if (isset($sectionsChildByParent[$parent['id']])) {
            foreach ($sectionsChildByParent[$parent['id']] as $child) {
                $sectionsFlatList[] = $child;
                if (isset($sectionsThirdLevel[$child['id']])) {
                    foreach ($sectionsThirdLevel[$child['id']] as $grandchild) {
                        $sectionsFlatList[] = $grandchild;
                    }
                }
            }
        }
    }
}

function renderSectionTree($parentId, $sectionsByParent) {
    if (empty($sectionsByParent[$parentId])) {
        return;
    }
    echo '<ul class="registry-tree" data-parent-id="' . (int)$parentId . '">';
    foreach ($sectionsByParent[$parentId] as $item) {
        echo '<li class="registry-node" data-id="' . (int)$item['id'] . '">';
        echo '<div class="registry-node-row">';
        echo '<span class="registry-handle"><i class="fas fa-grip-vertical"></i></span>';
        echo '<span class="registry-title">' . htmlspecialchars($item['title_tr']) . '</span>';
        echo '<span class="registry-slug">' . htmlspecialchars($item['slug']) . '</span>';
        echo '<a class="btn btn-sm btn-primary" href="?action=edit&id=' . (int)$item['id'] . '">Düzenle</a>';
        echo '<a class="btn btn-sm btn-secondary" href="?action=add&parent_id=' . (int)$item['id'] . '" style="margin-left:6px;">Alt Menü Ekle</a>';
        echo '<form method="POST" style="display:inline; margin-left:6px;" onsubmit="return confirmDelete(\'Bu menüyü ve varsa alt menülerini silmek istediğinize emin misiniz?\');">';
        echo '<input type="hidden" name="id" value="' . (int)$item['id'] . '">';
        echo '<button type="submit" name="delete" class="btn btn-sm btn-danger">Sil</button>';
        echo '</form>';
        echo '</div>';
        if (!empty($sectionsByParent[$item['id']])) {
            renderSectionTree($item['id'], $sectionsByParent);
        } else {
            echo '<ul class="registry-tree registry-tree-empty" data-parent-id="' . (int)$item['id'] . '"></ul>';
        }
        echo '</li>';
    }
    echo '</ul>';
}

function buildSectionOptions($parentId, $sectionsByParent, $depth, $excludeIds, $selectedId) {
    if (empty($sectionsByParent[$parentId])) {
        return;
    }
    foreach ($sectionsByParent[$parentId] as $item) {
        $id = (int)$item['id'];
        if (in_array($id, $excludeIds, true)) {
            continue;
        }
        $prefix = str_repeat('— ', $depth);
        $selected = $selectedId == $id ? 'selected' : '';
        echo '<option value="' . $id . '" ' . $selected . '>' . $prefix . htmlspecialchars($item['title_tr']) . '</option>';
        buildSectionOptions($id, $sectionsByParent, $depth + 1, $excludeIds, $selectedId);
    }
}

function collectDescendantIdsFromTree($id, $sectionsByParent, &$result) {
    if (empty($sectionsByParent[$id])) {
        return;
    }
    foreach ($sectionsByParent[$id] as $child) {
        $childId = (int)$child['id'];
        if (!in_array($childId, $result, true)) {
            $result[] = $childId;
            collectDescendantIdsFromTree($childId, $sectionsByParent, $result);
        }
    }
}

function buildLevelMap($parentId, $sectionsByParent, $level, &$levelMap) {
    if (empty($sectionsByParent[$parentId])) {
        return;
    }
    foreach ($sectionsByParent[$parentId] as $item) {
        $levelMap[$item['id']] = $level;
        buildLevelMap((int)$item['id'], $sectionsByParent, $level + 1, $levelMap);
    }
}

$levelMap = [];
buildLevelMap(0, $sectionsByParent, 1, $levelMap);

$parentOptionsById = [];
foreach ($sectionsList as $section) {
    $id = (int)$section['id'];
    $descendants = [];
    collectDescendantIdsFromTree($id, $sectionsByParent, $descendants);
    $excludeIds = array_merge([$id], $descendants);
    ob_start();
    buildSectionOptions(0, $sectionsByParent, 0, $excludeIds, $section['parent_id']);
    $parentOptionsById[$id] = ob_get_clean();
}
$currentSectionId = (!empty($sectionItem['id'])) ? (int)$sectionItem['id'] : 0;
$recentRegistryFiles = getRecentTradeRegistryFiles($pdo, $currentSectionId, 10);

// Seed structure if empty
$count = (int)$pdo->query("SELECT COUNT(*) FROM trade_registry_sections")->fetchColumn();
if ($count === 0) {
    $parents = [
        ['slug' => 'sicil-mudurlugu', 'title_tr' => 'Sicil Müdürlüğü', 'title_en' => 'Registry Directorate', 'sort_order' => 1],
        ['slug' => 'sicil-mudurlugu-gorevleri', 'title_tr' => 'Sicil Müdürlüğü Görevleri', 'title_en' => 'Directorate Duties', 'sort_order' => 2],
        ['slug' => 'mersis', 'title_tr' => 'Mersis', 'title_en' => 'MERSIS', 'sort_order' => 3],
        ['slug' => 'yurt-disi-merkezli-sirketin-sube-acilisi', 'title_tr' => 'Yurt Dışı Merkezli Şirketin Şube Açılışı', 'title_en' => 'Branch Opening for Foreign Headquartered Company', 'sort_order' => 4],
        ['slug' => 'sicilden-alinacak-belgeler', 'title_tr' => 'Sicilden Alınacak Belgeler', 'title_en' => 'Documents Issued', 'sort_order' => 5],
        ['slug' => 'istenen-evraklar-anonim', 'title_tr' => 'İstenen Evraklar - Anonim Şirketi', 'title_en' => 'Required Documents - Joint Stock Company', 'sort_order' => 6],
        ['slug' => 'istenen-evraklar-limited', 'title_tr' => 'İstenen Evraklar - Limited ŞTİ.', 'title_en' => 'Required Documents - Limited Company', 'sort_order' => 7],
        ['slug' => 'istenen-evraklar-sahis', 'title_tr' => 'İstenen Evraklar - Şahıs', 'title_en' => 'Required Documents - Sole Proprietorship', 'sort_order' => 8],
        ['slug' => 'istenen-evraklar-kooperatif', 'title_tr' => 'İstenen Evraklar - Kooperatif', 'title_en' => 'Required Documents - Cooperative', 'sort_order' => 9],
        ['slug' => 'istenen-evraklar-bolunme', 'title_tr' => 'İstenen Evraklar - Bölünme', 'title_en' => 'Required Documents - Division', 'sort_order' => 10],
        ['slug' => 'istenen-evraklar-birlesme', 'title_tr' => 'İstenen Evraklar - Birleşme', 'title_en' => 'Required Documents - Merger', 'sort_order' => 11],
        ['slug' => 'istenen-evraklar-tur-degisikligi', 'title_tr' => 'İstenen Evraklar - Tür Değişikliği', 'title_en' => 'Required Documents - Type Change', 'sort_order' => 12],
        ['slug' => 'iktisadi-isletme-acilisi', 'title_tr' => 'İstenen Evraklar - İktisadi İşletme Açılışı', 'title_en' => 'Required Documents - Economic Enterprise Setup', 'sort_order' => 13],
        ['slug' => 'is-ortakligi', 'title_tr' => 'İstenen Evraklar – İş Ortaklığı (Tüzel Kişiler)', 'title_en' => 'Required Documents – Joint Venture (Legal Entities)', 'sort_order' => 14],
        ['slug' => 'amac-konu-ornekleri', 'title_tr' => 'Amaç Konu Örnekleri', 'title_en' => 'Purpose and Subject Examples', 'sort_order' => 15]
    ];

    $stmt = $pdo->prepare("
        INSERT INTO trade_registry_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (NULL, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");
    foreach ($parents as $row) {
        $stmt->execute([
            ':slug' => $row['slug'],
            ':title_tr' => $row['title_tr'],
            ':title_en' => $row['title_en'],
            ':content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
            ':content_en' => '<p>Content will be updated by the administration.</p>',
            ':sort_order' => $row['sort_order']
        ]);
    }

    $childTemplates = [
        ['slug' => 'kurulus', 'title_tr' => 'KURULUŞ', 'title_en' => 'Incorporation', 'sort_order' => 1],
        ['slug' => 'adres-degisikligi', 'title_tr' => 'ADRES DEĞİŞİKLİĞİ', 'title_en' => 'Address Change', 'sort_order' => 2],
        ['slug' => 'sinirli-yetki-ile-ilgili-islemler', 'title_tr' => 'SINIRLI YETKİ İLE İLGİLİ İŞLEMLER', 'title_en' => 'Limited Authority Procedures', 'sort_order' => 3],
        ['slug' => 'sinirli-yetkili-atanmasina-iliskin-ic-yonerge-tescili', 'title_tr' => 'SINIRLI YETKİLİ ATANMASINA İLİŞKİN İÇ YÖNERGE TESCİLİ', 'title_en' => 'Registration of Internal Directive for Limited Authorized Appointment', 'sort_order' => 4],
        ['slug' => 'sinirli-yetkili-atanmasi', 'title_tr' => 'SINIRLI YETKİLİ ATANMASI', 'title_en' => 'Limited Authorized Appointment', 'sort_order' => 5],
        ['slug' => 'sinirli-yetkili-mudurlerin-istifasi', 'title_tr' => 'SINIRLI YETKİLİ MÜDÜRLERİN İSTİFASI', 'title_en' => 'Resignation of Limited Authorized Managers', 'sort_order' => 6],
        ['slug' => 'yonetim-kurulu-uyesi-istifa', 'title_tr' => 'YÖNETİM KURULU ÜYESİ İSTİFA', 'title_en' => 'Board Member Resignation', 'sort_order' => 7],
        ['slug' => 'ana-sozlesme-degisikligi', 'title_tr' => 'ANA SÖZLEŞME DEĞİŞİKLİĞİ', 'title_en' => 'Articles of Association Amendment', 'sort_order' => 8],
        ['slug' => 'nakil', 'title_tr' => 'NAKİL', 'title_en' => 'Transfer', 'sort_order' => 9],
        ['slug' => 'sermaye', 'title_tr' => 'SERMAYE', 'title_en' => 'Capital', 'sort_order' => 10],
        ['slug' => 'genel-kurul', 'title_tr' => 'GENEL KURUL', 'title_en' => 'General Assembly', 'sort_order' => 11],
        ['slug' => 'sube', 'title_tr' => 'ŞUBE', 'title_en' => 'Branch', 'sort_order' => 12],
        ['slug' => 'tasfiye', 'title_tr' => 'TASFİYE', 'title_en' => 'Liquidation', 'sort_order' => 13],
        ['slug' => 'sigorta', 'title_tr' => 'SİGORTA', 'title_en' => 'Insurance', 'sort_order' => 14],
        ['slug' => 'tek-ortaklik', 'title_tr' => 'TEK ORTAKLIK', 'title_en' => 'Single Shareholder', 'sort_order' => 15],
        ['slug' => 'dahasi', 'title_tr' => 'DAHASI', 'title_en' => 'More', 'sort_order' => 16]
    ];
    $childParents = [
        'istenen-evraklar-anonim',
        'istenen-evraklar-limited',
        'istenen-evraklar-sahis',
        'istenen-evraklar-kooperatif'
    ];
    $stmtChild = $pdo->prepare("
        INSERT INTO trade_registry_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");
    $stmtParentId = $pdo->prepare("SELECT id FROM trade_registry_sections WHERE slug = ? LIMIT 1");
    foreach ($childParents as $parentSlug) {
        $stmtParentId->execute([$parentSlug]);
        $parentId = (int)$stmtParentId->fetchColumn();
        if (!$parentId) {
            continue;
        }
        foreach ($childTemplates as $row) {
            $stmtChild->execute([
                ':parent_id' => $parentId,
                ':slug' => $row['slug'] . '-' . $parentSlug,
                ':title_tr' => $row['title_tr'],
                ':title_en' => $row['title_en'],
                ':content_tr' => '<p>İçerik yönetim panelinden güncellenecektir.</p>',
                ':content_en' => '<p>Content will be updated by the administration.</p>',
                ':sort_order' => $row['sort_order']
            ]);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticaret Sicili - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.7.0/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        .registry-tree {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .registry-node {
            margin: 6px 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #fff;
            width: 100%;
        }
        .registry-node-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            width: 100%;
        }
        .registry-tree .registry-tree {
            margin: 6px 0 10px 0;
            padding-left: 24px;
            border-left: 2px solid #e5e7eb;
            box-sizing: border-box;
            width: 100%;
        }
        .registry-tree-empty {
            min-height: 44px;
            border: 1px dashed #d1d5db;
            border-radius: 8px;
            background: #fafafa;
            padding: 6px;
            margin: 6px 0 10px 0;
            position: relative;
            box-sizing: border-box;
            width: 100%;
        }
        .registry-tree-empty::before {
            content: "Alt menüyü buraya sürükleyin";
            color: #9ca3af;
            font-size: 12px;
        }
        .registry-handle {
            cursor: grab;
            color: #6b7280;
        }
        .registry-title {
            font-weight: 600;
            color: #111827;
        }
        .registry-slug {
            font-size: 12px;
            color: #6b7280;
            margin-left: auto;
            margin-right: 10px;
        }
        .registry-node.sortable-ghost {
            background: #f3f4f6;
            border-style: dashed;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Ticaret Sicili Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Bölüm Ekle</a>
                <?php else: ?>
                    <a href="trade-registry.php" class="btn btn-primary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="info-banner" style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #2196f3;">
                    <i class="fas fa-info-circle" style="color: #2196f3; margin-right: 8px;"></i>
                    Sıralamayı sürükle bırak ile değiştirebilirsiniz. Menü hiyerarşisini <strong>Düzenle</strong> ekranından üst menü seçerek yönetebilirsiniz.
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 40px; text-align: center;"><i class="fas fa-grip-vertical"></i></th>
                                <th>ID</th>
                                <th>Seviye</th>
                                <th>Üst Menü</th>
                                <th>Başlık (TR)</th>
                                <th>Slug</th>
                                <th>Menü No</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody id="registrySortable">
                            <?php if (empty($sectionsList)): ?>
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 40px;">Henüz bölüm bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($sectionsFlatList as $item): ?>
                                    <?php
                                        $level = (int)($levelMap[$item['id']] ?? 1);
                                        $isParent = $level === 1;
                                        $isSecond = $level === 2;
                                    ?>
                                    <tr data-section-id="<?php echo $item['id']; ?>"
                                        data-parent-id="<?php echo $item['parent_id'] ?? ''; ?>"
                                        data-level="<?php echo $level; ?>"
                                        data-title-tr="<?php echo htmlspecialchars($item['title_tr']); ?>"
                                        data-status="<?php echo $item['status']; ?>"
                                        data-sort-order="<?php echo $item['sort_order']; ?>"
                                        class="sortable-item registry-level-<?php echo $level; ?>"
                                        style="<?php
                                        if ($isParent) {
                                            echo 'background: linear-gradient(90deg, #f0f7ff 0%, #ffffff 100%); border-left: 4px solid #1a4d7a; font-weight: 600;';
                                        } elseif ($isSecond) {
                                            echo 'background: #ffffff; border-left: 4px solid #64b5f6;';
                                        } else {
                                            echo 'background: #fafafa; border-left: 4px solid #90caf9;';
                                        }
                                    ?>">
                                        <td class="sortable-handle" style="cursor: move; text-align: center;">
                                            <i class="fas fa-grip-vertical" style="color: #999;"></i>
                                        </td>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo $level; ?></td>
                                        <td><?php echo $item['parent_id'] ? htmlspecialchars($sectionTitleMap[$item['parent_id']] ?? '-') : '-'; ?></td>
                                        <td>
                                            <?php if ($level > 1): ?>
                                                <span style="color: #999; font-size: 14px;">
                                                    <?php echo $level === 2 ? '└─' : '   └─'; ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($item['title_tr']); ?>
                                        </td>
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
                <div id="sectionModal" class="modal-overlay" style="display: none;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3>Menü Düzenle</h3>
                            <button type="button" class="modal-close" id="sectionModalClose">&times;</button>
                        </div>
                        <form id="sectionModalForm">
                            <input type="hidden" id="modalSectionId">
                            <div class="form-group">
                                <label>Menü Adı (TR)</label>
                                <input type="text" id="modalTitleTr" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Üst Menü</label>
                                    <select id="modalParentId">
                                        <option value="">Ana Menü (Üst Seviye)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Seviye</label>
                                    <input type="text" id="modalLevel" disabled>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Menü No</label>
                                    <input type="number" id="modalSortOrder" min="0">
                                </div>
                                <div class="form-group">
                                    <label>Durum</label>
                                    <select id="modalStatus">
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Pasif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group" style="display: flex; gap: 10px; justify-content: flex-end;">
                                <button type="button" class="btn btn-secondary" id="sectionModalCancel">İptal</button>
                                <button type="submit" class="btn btn-success">Kaydet</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="registry-edit-page">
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
                                <?php
                                    $excludeIds = [];
                                    if (!empty($sectionItem['id'])) {
                                        $excludeIds = array_merge([(int)$sectionItem['id']], getDescendantIds($pdo, (int)$sectionItem['id']));
                                    }
                                    $selectedParent = $sectionItem['parent_id'] ?? $prefillParentId;
                                    buildSectionOptions(0, $sectionsByParent, 0, $excludeIds, $selectedParent);
                                ?>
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
                                <label>Menü No (Sıra)</label>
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
                            <?php if (!empty($sectionItem['id'])): ?>
                                <button type="submit" name="delete" class="btn btn-danger" onclick="return confirmDelete('Bu menüyü ve varsa alt menülerini silmek istediğinize emin misiniz?');">Sil</button>
                            <?php endif; ?>
                            <a href="trade-registry.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
                <aside class="registry-side-panel">
                    <label style="margin-bottom:8px; display:block; font-weight:600;">Dosya Yükleme ve Link Ekleme</label>
                    <?php if (empty($sectionItem['id'])): ?>
                        <small style="display:block; color:#b45309; margin-bottom:10px;">Bu alana dosya yuklemek icin once menuyu kaydedin.</small>
                    <?php endif; ?>
                    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-bottom:10px;">
                        <input type="text" id="registry_file_name_input" placeholder="Dosya adı (opsiyonel) - ornek: anonim-kurulus-dilekce" style="width:100%;">
                        <input type="file" id="registry_file_input" style="max-width: 100%;">
                        <button type="button" id="registry_file_upload_btn" class="btn btn-primary">Dosya Yükle</button>
                        <small style="color:#556; font-size:12px;">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR, JPG, PNG, WEBP (Maks. 50MB)</small>
                    </div>
                    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                        <input type="text" id="registry_uploaded_link" readonly placeholder="Yüklenen dosya linki burada görünecek" style="flex:1; min-width:240px;">
                        <button type="button" id="registry_copy_link_btn" class="btn btn-secondary">Linki Kopyala</button>
                        <button type="button" id="registry_insert_link_btn" class="btn btn-success">Seçili Metne Link Ekle</button>
                    </div>
                    <small id="registry_file_status" style="display:block; margin-top:8px; color:#556;"></small>

                    <div style="margin-top:12px; border-top:1px dashed #cfdff1; padding-top:10px;">
                        <div style="font-weight:600; margin-bottom:8px;">Bu Menuye Ait Son Yuklenen Dosyalar</div>
                        <div id="registry_recent_files_wrap">
                            <?php if (empty($recentRegistryFiles)): ?>
                                <small id="registry_recent_files_empty" style="color:#6b7280;">Bu menu icin yuklenmis dosya yok.</small>
                                <div id="registry_recent_files_list" style="display:grid; gap:6px; display:none;"></div>
                            <?php else: ?>
                                <small id="registry_recent_files_empty" style="color:#6b7280; display:none;">Bu menu icin yuklenmis dosya yok.</small>
                                <div id="registry_recent_files_list" style="display:grid; gap:6px;">
                                <?php foreach ($recentRegistryFiles as $f): ?>
                                    <div class="registry-file-row" data-link="<?php echo htmlspecialchars($f['relative']); ?>" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:13px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:8px 10px;">
                                        <a href="<?php echo htmlspecialchars($f['admin_url']); ?>" target="_blank" rel="noopener" style="font-weight:600; text-decoration:none; color:#1f4f7a;" title="<?php echo htmlspecialchars($f['name']); ?>">
                                            <?php echo htmlspecialchars($f['display_name'] ?? $f['name']); ?>
                                        </a>
                                        <span style="color:#6b7280;">(<?php echo number_format((float)$f['size'] / 1024, 1); ?> KB)</span>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-secondary registry-copy-item-link"
                                            data-link="<?php echo htmlspecialchars($f['relative']); ?>"
                                            style="margin-left:auto;"
                                        >
                                            Linki Kopyala
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger registry-delete-item-file"
                                            data-file="<?php echo htmlspecialchars($f['name']); ?>"
                                        >
                                            Sil
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        tinymce.init({
            selector: '#content_tr,#content_en',
            height: 300,
            menubar: false,
            plugins: 'lists link table code',
            toolbar: 'undo redo | bold italic underline | bullist numlist | link | table | code',
            branding: false
        });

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

        document.addEventListener('DOMContentLoaded', function() {
            const currentSectionId = <?php echo (int)($sectionItem['id'] ?? 0); ?>;
            const fileInput = document.getElementById('registry_file_input');
            const fileNameInput = document.getElementById('registry_file_name_input');
            const uploadBtn = document.getElementById('registry_file_upload_btn');
            const linkInput = document.getElementById('registry_uploaded_link');
            const copyBtn = document.getElementById('registry_copy_link_btn');
            const insertBtn = document.getElementById('registry_insert_link_btn');
            const statusEl = document.getElementById('registry_file_status');
            const recentFilesListEl = document.getElementById('registry_recent_files_list');
            const recentFilesEmptyEl = document.getElementById('registry_recent_files_empty');
            if (uploadBtn && currentSectionId <= 0) {
                uploadBtn.disabled = true;
            }

            function toggleRecentFilesEmptyState() {
                if (!recentFilesListEl || !recentFilesEmptyEl) {
                    return;
                }
                const hasItem = recentFilesListEl.children.length > 0;
                recentFilesListEl.style.display = hasItem ? 'grid' : 'none';
                recentFilesEmptyEl.style.display = hasItem ? 'none' : 'block';
            }

            function bindCopyButton(btn) {
                btn.addEventListener('click', async function() {
                    const link = (btn.getAttribute('data-link') || '').trim();
                    if (!link) return;
                    const ok = await copyToClipboard(link);
                    statusEl.textContent = ok ? 'Dosya linki panoya kopyalandı.' : 'Link kopyalanamadı.';
                    statusEl.style.color = ok ? '#166534' : '#b91c1c';
                    if (ok) {
                        linkInput.value = link;
                    }
                });
            }

            function bindDeleteButton(btn) {
                btn.addEventListener('click', async function() {
                    const fileName = (btn.getAttribute('data-file') || '').trim();
                    if (!fileName) {
                        return;
                    }
                    if (!confirm('Bu dosyayı silmek istediğinize emin misiniz?')) {
                        return;
                    }

                    btn.disabled = true;
                    const originalText = btn.textContent;
                    btn.textContent = 'Siliniyor...';

                    try {
                        const formData = new FormData();
                        formData.append('file_name', fileName);
                        formData.append('section_id', String(currentSectionId));
                        const response = await fetch('trade-registry.php?action=delete_file', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await response.json();
                        if (!data.success) {
                            throw new Error(data.message || 'Dosya silinemedi.');
                        }

                        const row = btn.closest('.registry-file-row');
                        if (row) {
                            const rowLink = (row.getAttribute('data-link') || '').trim();
                            row.remove();
                            if (linkInput && rowLink && linkInput.value.trim() === rowLink) {
                                linkInput.value = '';
                            }
                        }
                        toggleRecentFilesEmptyState();

                        statusEl.textContent = 'Dosya silindi.';
                        statusEl.style.color = '#166534';
                    } catch (err) {
                        statusEl.textContent = err.message || 'Dosya silme hatası.';
                        statusEl.style.color = '#b91c1c';
                        btn.disabled = false;
                        btn.textContent = originalText;
                        return;
                    }
                });
            }

            function addRecentFileRow(data) {
                if (!recentFilesListEl || !data || !data.file_name || !data.file_url) {
                    return;
                }
                const displayName = data.display_name || data.file_name;
                const adminUrl = data.admin_url || ('../' + data.file_url);
                const kb = ((Number(data.file_size) || 0) / 1024).toFixed(1);
                const row = document.createElement('div');
                row.className = 'registry-file-row';
                row.setAttribute('data-link', data.file_url);
                row.style.cssText = 'display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:13px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:8px 10px;';
                row.innerHTML = '<a href="' + escapeHtml(adminUrl) + '" target="_blank" rel="noopener" style="font-weight:600; text-decoration:none; color:#1f4f7a;" title="' + escapeHtml(data.file_name) + '">' + escapeHtml(displayName) + '</a>'
                    + '<span style="color:#6b7280;">(' + escapeHtml(kb) + ' KB)</span>'
                    + '<button type="button" class="btn btn-sm btn-secondary registry-copy-item-link" data-link="' + escapeHtml(data.file_url) + '" style="margin-left:auto;">Linki Kopyala</button>'
                    + '<button type="button" class="btn btn-sm btn-danger registry-delete-item-file" data-file="' + escapeHtml(data.file_name) + '">Sil</button>';

                recentFilesListEl.prepend(row);
                const copyBtnEl = row.querySelector('.registry-copy-item-link');
                const deleteBtnEl = row.querySelector('.registry-delete-item-file');
                if (copyBtnEl) bindCopyButton(copyBtnEl);
                if (deleteBtnEl) bindDeleteButton(deleteBtnEl);

                while (recentFilesListEl.children.length > 10) {
                    recentFilesListEl.removeChild(recentFilesListEl.lastElementChild);
                }
                toggleRecentFilesEmptyState();
            }

            if (uploadBtn && fileInput && linkInput) {
                fileInput.addEventListener('change', function() {
                    if (!fileNameInput || !fileInput.files || !fileInput.files[0]) {
                        return;
                    }
                    if (fileNameInput.value.trim() !== '') {
                        return;
                    }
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
                        statusEl.textContent = 'Lütfen yüklemek için bir dosya seçin.';
                        statusEl.style.color = '#b45309';
                        return;
                    }
                    const formData = new FormData();
                    formData.append('registry_file', fileInput.files[0]);
                    formData.append('section_id', String(currentSectionId));
                    if (fileNameInput && fileNameInput.value.trim() !== '') {
                        formData.append('registry_file_name', fileNameInput.value.trim());
                    }

                    uploadBtn.disabled = true;
                    uploadBtn.textContent = 'Yükleniyor...';
                    statusEl.textContent = '';

                    try {
                        const response = await fetch('trade-registry.php?action=upload_file', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await response.json();
                        if (!data.success) {
                            throw new Error(data.message || 'Dosya yüklenemedi.');
                        }
                        linkInput.value = data.file_url;
                        addRecentFileRow(data);
                        statusEl.textContent = 'Dosya yüklendi. Linki kopyalayabilir veya seçili metne ekleyebilirsiniz.';
                        statusEl.style.color = '#166534';
                        if (fileNameInput) {
                            fileNameInput.value = '';
                        }
                    } catch (err) {
                        statusEl.textContent = err.message || 'Dosya yükleme hatası.';
                        statusEl.style.color = '#b91c1c';
                    } finally {
                        uploadBtn.disabled = false;
                        uploadBtn.textContent = 'Dosya Yükle';
                    }
                });
            }

            if (copyBtn && linkInput && statusEl) {
                copyBtn.addEventListener('click', async function() {
                    const value = (linkInput.value || '').trim();
                    if (!value) {
                        statusEl.textContent = 'Önce bir dosya yükleyin.';
                        statusEl.style.color = '#b45309';
                        return;
                    }
                    const ok = await copyToClipboard(value);
                    statusEl.textContent = ok ? 'Link panoya kopyalandı.' : 'Link kopyalanamadı.';
                    statusEl.style.color = ok ? '#166534' : '#b91c1c';
                });
            }

            document.querySelectorAll('.registry-copy-item-link').forEach(bindCopyButton);
            document.querySelectorAll('.registry-delete-item-file').forEach(bindDeleteButton);
            toggleRecentFilesEmptyState();

            if (insertBtn && linkInput && statusEl) {
                insertBtn.addEventListener('click', function() {
                    const fileUrl = (linkInput.value || '').trim();
                    if (!fileUrl) {
                        statusEl.textContent = 'Önce dosya yükleyin.';
                        statusEl.style.color = '#b45309';
                        return;
                    }

                    let editor = tinymce.activeEditor;
                    if (!editor || !['content_tr', 'content_en'].includes(editor.id)) {
                        editor = tinymce.get('content_tr') || tinymce.get('content_en');
                    }
                    if (!editor) {
                        statusEl.textContent = 'Editör bulunamadı.';
                        statusEl.style.color = '#b91c1c';
                        return;
                    }

                    editor.focus();
                    const selectedText = (editor.selection.getContent({ format: 'text' }) || '').trim();
                    if (!selectedText) {
                        statusEl.textContent = 'Lütfen editörde link vermek istediğiniz metni seçin.';
                        statusEl.style.color = '#b45309';
                        return;
                    }

                    const escapedText = escapeHtml(selectedText);
                    const escapedHref = escapeHtml(fileUrl);
                    editor.selection.setContent('<a href="' + escapedHref + '" target="_blank" rel="noopener noreferrer">' + escapedText + '</a>');
                    statusEl.textContent = 'Seçili metne link eklendi.';
                    statusEl.style.color = '#166534';
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const tbody = document.getElementById('registrySortable');
            if (!tbody || typeof Sortable === 'undefined') {
                return;
            }
            Sortable.create(tbody, {
                handle: '.sortable-handle',
                draggable: 'tr.sortable-item',
                animation: 200,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                fallbackOnBody: true,
                forceFallback: true,
                onStart: function(evt) {
                    evt.item.style.opacity = '0.5';
                },
                onEnd: function(evt) {
                    evt.item.style.opacity = '1';
                    const rows = tbody.querySelectorAll('tr.sortable-item');
                    const sections = [];
                    rows.forEach((row, index) => {
                        sections.push({
                            id: row.getAttribute('data-section-id'),
                            sort_order: index + 1
                        });
                    });
                    fetch('trade-registry.php?action=update_order', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ sections: sections })
                    }).then(response => response.json())
                      .then(data => {
                          if (data.success) {
                              rows.forEach((row, index) => {
                                  const sortCell = row.querySelector('td:nth-child(7)');
                                  if (sortCell) {
                                      sortCell.textContent = index + 1;
                                  }
                              });
                              const alertDiv = document.createElement('div');
                              alertDiv.className = 'alert alert-success';
                              alertDiv.style.marginTop = '15px';
                              alertDiv.innerHTML = '<i class="fas fa-check-circle"></i> Sıralama başarıyla güncellendi.';
                              const pageHeader = document.querySelector('.page-header');
                              if (pageHeader && pageHeader.nextSibling) {
                                  pageHeader.parentNode.insertBefore(alertDiv, pageHeader.nextSibling);
                              } else if (pageHeader) {
                                  pageHeader.after(alertDiv);
                              }
                              setTimeout(() => {
                                  alertDiv.remove();
                              }, 3000);
                          } else {
                              alert('Hata: ' + (data.message || 'Sıralama güncellenemedi.'));
                              location.reload();
                          }
                      })
                      .catch(() => {
                          alert('Bir hata oluştu. Sayfa yenilenecek.');
                          location.reload();
                      });
                }
            });
        });

        const parentOptionsById = <?php echo json_encode($parentOptionsById, JSON_UNESCAPED_UNICODE); ?>;
        const sectionLevelMap = <?php echo json_encode($levelMap, JSON_UNESCAPED_UNICODE); ?>;
        const sectionTitleMap = <?php echo json_encode($sectionTitleMap, JSON_UNESCAPED_UNICODE); ?>;

        function openSectionModal(row) {
            const modal = document.getElementById('sectionModal');
            const id = row.getAttribute('data-section-id');
            document.getElementById('modalSectionId').value = id;
            document.getElementById('modalTitleTr').value = row.getAttribute('data-title-tr') || '';
            document.getElementById('modalSortOrder').value = row.getAttribute('data-sort-order') || 0;
            document.getElementById('modalStatus').value = row.getAttribute('data-status') || 'active';

            const parentSelect = document.getElementById('modalParentId');
            parentSelect.innerHTML = '<option value="">Ana Menü (Üst Seviye)</option>' + (parentOptionsById[id] || '');
            parentSelect.value = row.getAttribute('data-parent-id') || '';

            updateModalLevel();
            modal.style.display = 'flex';
            modal.classList.add('open');
        }

        function closeSectionModal() {
            const modal = document.getElementById('sectionModal');
            modal.classList.remove('open');
            modal.style.display = 'none';
        }

        function updateModalLevel() {
            const parentId = document.getElementById('modalParentId').value;
            const level = parentId ? ((sectionLevelMap[parentId] || 1) + 1) : 1;
            document.getElementById('modalLevel').value = level;
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('#registrySortable tr.sortable-item').forEach(row => {
                row.addEventListener('click', function(e) {
                    if (e.target.closest('a,button,form,input,select,textarea,label')) {
                        return;
                    }
                    openSectionModal(row);
                });
            });

            document.getElementById('sectionModalClose').addEventListener('click', closeSectionModal);
            document.getElementById('sectionModalCancel').addEventListener('click', closeSectionModal);
            document.getElementById('sectionModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeSectionModal();
                }
            });
            document.getElementById('modalParentId').addEventListener('change', updateModalLevel);

            document.getElementById('sectionModalForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const payload = {
                    id: document.getElementById('modalSectionId').value,
                    title_tr: document.getElementById('modalTitleTr').value.trim(),
                    parent_id: document.getElementById('modalParentId').value,
                    sort_order: document.getElementById('modalSortOrder').value,
                    status: document.getElementById('modalStatus').value
                };
                fetch('trade-registry.php?action=quick_update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          closeSectionModal();
                          location.reload();
                      } else {
                          alert('Hata: ' + (data.message || 'Güncellenemedi.'));
                      }
                  })
                  .catch(() => {
                      alert('Bir hata oluştu. Sayfa yenilenecek.');
                      location.reload();
                  });
            });
        });
    </script>
    <style>
        .sortable-ghost {
            opacity: 0.4;
            background: #e3f2fd !important;
        }
        .sortable-chosen {
            cursor: move;
        }
        .sortable-drag {
            opacity: 0.8;
        }
        .sortable-item {
            cursor: move;
            transition: all 0.2s ease;
        }
        .sortable-item:hover {
            transform: translateX(2px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .sortable-item td:first-child {
            cursor: grab;
        }
        .sortable-item td:first-child:active {
            cursor: grabbing;
        }
        .registry-level-1 {
            border-top: 2px solid #e3f2fd !important;
        }
        .registry-level-2 {
            font-size: 14px;
        }
        .registry-level-3 {
            font-size: 13px;
        }
        .registry-edit-page {
            display: grid;
            grid-template-columns: minmax(0, 820px) 360px;
            gap: 18px;
            align-items: start;
        }
        .registry-side-panel {
            background: #f8fbff;
            border: 1px solid #d9e6f5;
            border-radius: 10px;
            padding: 12px;
            position: sticky;
            top: 78px;
        }
        @media (max-width: 1200px) {
            .registry-edit-page {
                grid-template-columns: 1fr;
            }
            .registry-side-panel {
                position: static;
            }
        }
        table {
            border: 1px solid #e0e0e0;
        }
        table tbody tr {
            border-bottom: 1px solid #f0f0f0;
        }
        table tbody tr:last-child {
            border-bottom: none;
        }
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .modal-content {
            background: #fff;
            width: 600px;
            max-width: 95%;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .modal-close {
            border: none;
            background: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }
    </style>
</body>
</html>


