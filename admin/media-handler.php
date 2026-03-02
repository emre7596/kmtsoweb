<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

function convertUploadedImageToWebp(array $file, $destinationPath, $quality = 80) {
    if (!function_exists('imagewebp')) {
        return false;
    }

    $mimeType = $file['type'] ?? '';
    switch ($mimeType) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($file['tmp_name']);
            break;
        case 'image/png':
            $image = imagecreatefrompng($file['tmp_name']);
            if ($image) {
                imagepalettetotruecolor($image);
            }
            break;
        case 'image/gif':
            $image = imagecreatefromgif($file['tmp_name']);
            if ($image) {
                imagepalettetotruecolor($image);
            }
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($file['tmp_name']);
            break;
        default:
            return false;
    }

    if (!$image) {
        return false;
    }

    $result = imagewebp($image, $destinationPath, $quality);
    imagedestroy($image);
    return $result;
}

header('Content-Type: application/json');

$pdo = getDBConnection();
$action = $_GET['action'] ?? '';

function ensureUploadDirWritable($dirPath) {
    if (!is_dir($dirPath)) {
        mkdir($dirPath, 0775, true);
    }
    if (!is_dir($dirPath) || !is_writable($dirPath)) {
        throw new Exception('Yükleme klasörüne yazma izni gerekli: ' . $dirPath);
    }
}

try {
    if ($action === 'upload_image') {
        $type = $_POST['type'] ?? 'news'; // news, announcements, events, page_content
        $itemId = $_POST['item_id'] ?? null;
        
        // Check for both 'image' and 'file' (TinyMCE uses 'file')
        $fileKey = isset($_FILES['image']) ? 'image' : (isset($_FILES['file']) ? 'file' : null);
        
        if (!$fileKey || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Resim yüklenemedi.');
        }
        
        // For page_content, use a specific directory
        if ($type === 'page_content') {
            $uploadDir = "../uploads/page-content/";
        } else {
            $uploadDir = "../uploads/$type/";
        }
        
        ensureUploadDirWritable($uploadDir);
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
        $maxSize = 10 * 1024 * 1024; // 10MB
        
        $file = $_FILES[$fileKey];
        $fileType = $file['type'];
        $fileSize = $file['size'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowedExtensions) || !in_array($fileType, $allowedTypes) || $fileSize > $maxSize) {
            throw new Exception('Geçersiz resim formatı veya dosya boyutu çok büyük.');
        }
        
        $isSvg = ($fileExt === 'svg' || $fileType === 'image/svg+xml');
        $newExtension = $isSvg ? 'svg' : 'webp';
        $newFileName = ($type === 'page_content' ? 'page_' : $type . '_') . uniqid() . '_' . time() . '.' . $newExtension;
        $uploadPath = $uploadDir . $newFileName;
        
        $stored = false;
        if ($isSvg) {
            $stored = move_uploaded_file($file['tmp_name'], $uploadPath);
        } else {
            $stored = convertUploadedImageToWebp($file, $uploadPath, 80);
            if (!$stored) {
                $fallbackName = ($type === 'page_content' ? 'page_' : $type . '_') . uniqid() . '_' . time() . '.' . $fileExt;
                $fallbackPath = $uploadDir . $fallbackName;
                $stored = move_uploaded_file($file['tmp_name'], $fallbackPath);
                if ($stored) {
                    $newFileName = $fallbackName;
                }
            }
        }
        
        if (!$stored) {
            throw new Exception('Resim yüklenirken bir hata oluştu.');
        }
        
        $imageUrl = ($type === 'page_content' ? 'uploads/page-content/' : "uploads/$type/") . $newFileName;
        
        // If item_id is provided, save to database
        if ($itemId) {
            $tableName = $type . '_images';
            $foreignKey = $type . '_id';
            
            // Check if this is the first image (make it cover)
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM $tableName WHERE $foreignKey = :id");
            $stmt->execute([':id' => $itemId]);
            $imageCount = $stmt->fetchColumn();
            $isCover = $imageCount == 0 ? 1 : 0;
            
            // If setting as cover, unset other covers
            if ($isCover) {
                $stmt = $pdo->prepare("UPDATE $tableName SET is_cover = 0 WHERE $foreignKey = :id");
                $stmt->execute([':id' => $itemId]);
            }
            
            $stmt = $pdo->prepare("INSERT INTO $tableName ($foreignKey, image_url, is_cover, sort_order) VALUES (:id, :url, :cover, 0)");
            $stmt->execute([
                ':id' => $itemId,
                ':url' => $imageUrl,
                ':cover' => $isCover
            ]);
            
            $imageId = $pdo->lastInsertId();
        } else {
            $imageId = null;
        }
        
        // Return format for TinyMCE
        if ($type === 'page_content') {
            echo json_encode([
                'success' => true,
                'url' => $imageUrl,
                'location' => $imageUrl
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'image_url' => $imageUrl,
                'image_id' => $imageId,
                'is_cover' => $isCover ?? 0
            ]);
        }
        
    } elseif ($action === 'upload_file') {
        $type = $_POST['type'] ?? 'news';
        $itemId = $_POST['item_id'] ?? null;
        
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Dosya yüklenemedi.');
        }
        
        // For page_content, use a specific directory
        if ($type === 'page_content') {
            $uploadDir = "../uploads/page-content/files/";
        } else {
            $uploadDir = "../uploads/$type/files/";
        }
        
        ensureUploadDirWritable($uploadDir);
        
        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'];
        $maxSize = 50 * 1024 * 1024; // 50MB
        
        $file = $_FILES['file'];
        $fileSize = $file['size'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileName = $file['name'];
        
        if (!in_array($fileExt, $allowedExtensions) || $fileSize > $maxSize) {
            throw new Exception('Geçersiz dosya formatı veya dosya boyutu çok büyük.');
        }
        
        $newFileName = ($type === 'page_content' ? 'page_file_' : $type . '_file_') . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception('Dosya yüklenirken bir hata oluştu.');
        }
        
        $fileUrl = ($type === 'page_content' ? 'uploads/page-content/files/' : "uploads/$type/files/") . $newFileName;
        
        // If item_id is provided, save to database
        if ($itemId) {
            $tableName = $type . '_files';
            $foreignKey = $type . '_id';
            
            $stmt = $pdo->prepare("INSERT INTO $tableName ($foreignKey, file_url, file_name, file_size, file_type, sort_order) VALUES (:id, :url, :name, :size, :type, 0)");
            $stmt->execute([
                ':id' => $itemId,
                ':url' => $fileUrl,
                ':name' => $fileName,
                ':size' => $fileSize,
                ':type' => $fileExt
            ]);
            
            $fileId = $pdo->lastInsertId();
        } else {
            $fileId = null;
        }
        
        // Return format for TinyMCE
        if ($type === 'page_content') {
            echo json_encode([
                'success' => true,
                'url' => $fileUrl,
                'location' => $fileUrl,
                'text' => $fileName
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'file_url' => $fileUrl,
                'file_id' => $fileId,
                'file_name' => $fileName
            ]);
        }
        
    } elseif ($action === 'delete_image') {
        $type = $_POST['type'] ?? ($_GET['type'] ?? 'news');
        $imageId = $_POST['image_id'] ?? ($_GET['image_id'] ?? null);
        
        if (!$imageId) {
            throw new Exception('Resim ID gerekli.');
        }
        if (!is_numeric($imageId) || (int)$imageId <= 0) {
            throw new Exception('Geçersiz resim ID.');
        }
        $imageId = (int)$imageId;
        $allowedTypes = ['news', 'announcements', 'events'];
        if (!in_array($type, $allowedTypes, true)) {
            throw new Exception('Geçersiz içerik tipi.');
        }
        
        $tableName = $type . '_images';
        $tableCheck = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($tableName))->fetchColumn();
        if (!$tableCheck) {
            throw new Exception("Tablo bulunamadı: $tableName. Lütfen database-multiple-files.sql çalıştırın.");
        }
        
        // Get image URL to delete file
        $stmt = $pdo->prepare("SELECT image_url FROM $tableName WHERE id = :id");
        $stmt->execute([':id' => $imageId]);
        $image = $stmt->fetch();
        if (!$image) {
            throw new Exception('Resim bulunamadı.');
        }
        
        $filePath = '../' . $image['image_url'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
        $stmt->execute([':id' => $imageId]);
        if ($stmt->rowCount() === 0) {
            throw new Exception('Resim silinemedi.');
        }
        
        echo json_encode(['success' => true]);
        
    } elseif ($action === 'delete_file') {
        $type = $_POST['type'] ?? 'news';
        $fileId = $_POST['file_id'] ?? null;
        
        if (!$fileId) {
            throw new Exception('Dosya ID gerekli.');
        }
        
        $tableName = $type . '_files';
        
        // Get file URL to delete file
        $stmt = $pdo->prepare("SELECT file_url FROM $tableName WHERE id = :id");
        $stmt->execute([':id' => $fileId]);
        $file = $stmt->fetch();
        
        if ($file) {
            $filePath = '../' . $file['file_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
            $stmt->execute([':id' => $fileId]);
        }
        
        echo json_encode(['success' => true]);
        
    } elseif ($action === 'set_cover') {
        $type = $_POST['type'] ?? 'news';
        $imageId = $_POST['image_id'] ?? null;
        $itemId = $_POST['item_id'] ?? null;
        
        if (!$imageId || !$itemId) {
            throw new Exception('Resim ID ve İçerik ID gerekli.');
        }
        
        $tableName = $type . '_images';
        $foreignKey = $type . '_id';
        
        // Unset all covers for this item
        $stmt = $pdo->prepare("UPDATE $tableName SET is_cover = 0 WHERE $foreignKey = :id");
        $stmt->execute([':id' => $itemId]);
        
        // Set this image as cover
        $stmt = $pdo->prepare("UPDATE $tableName SET is_cover = 1 WHERE id = :id");
        $stmt->execute([':id' => $imageId]);
        
        echo json_encode(['success' => true]);
        
    } elseif ($action === 'get_images') {
        $type = $_GET['type'] ?? 'news';
        $itemId = $_GET['item_id'] ?? null;
        
        if (!$itemId) {
            throw new Exception('İçerik ID gerekli.');
        }
        
        $tableName = $type . '_images';
        $foreignKey = $type . '_id';
        
        $stmt = $pdo->prepare("SELECT * FROM $tableName WHERE $foreignKey = :id ORDER BY is_cover DESC, sort_order ASC, id ASC");
        $stmt->execute([':id' => $itemId]);
        $images = $stmt->fetchAll();
        
        echo json_encode(['success' => true, 'images' => $images]);
        
    } elseif ($action === 'get_files') {
        $type = $_GET['type'] ?? 'news';
        $itemId = $_GET['item_id'] ?? null;
        
        if (!$itemId) {
            throw new Exception('İçerik ID gerekli.');
        }
        
        $tableName = $type . '_files';
        $foreignKey = $type . '_id';
        
        $stmt = $pdo->prepare("SELECT * FROM $tableName WHERE $foreignKey = :id ORDER BY sort_order ASC, id ASC");
        $stmt->execute([':id' => $itemId]);
        $files = $stmt->fetchAll();
        
        echo json_encode(['success' => true, 'files' => $files]);
        
    } else {
        throw new Exception('Geçersiz işlem.');
    }
} catch (Exception $e) {
    http_response_code(400);
    $payload = ['success' => false, 'message' => $e->getMessage()];
    if (!empty($_GET['debug'])) {
        $payload['debug'] = [
            'action' => $action,
            'get' => $_GET,
            'post' => $_POST
        ];
    }
    echo json_encode($payload);
}
?>


