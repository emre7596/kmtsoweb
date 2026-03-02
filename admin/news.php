<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$searchQuery = trim($_GET['q'] ?? '');
$message = '';
$messageType = '';
$newsHasFeatured = false;
try {
    $colCheck = $pdo->query("SHOW COLUMNS FROM news LIKE 'is_featured'");
    $newsHasFeatured = $colCheck && $colCheck->rowCount() > 0;
} catch (Throwable $e) {
    $newsHasFeatured = false;
}
$flashMessage = $_SESSION['flash_message'] ?? '';
$flashMessageType = $_SESSION['flash_message_type'] ?? '';
if (!empty($flashMessage)) {
    $message = $flashMessage;
    $messageType = $flashMessageType ?: 'success';
    unset($_SESSION['flash_message'], $_SESSION['flash_message_type']);
}

// Function to handle multiple image uploads
function uploadMultipleImages($files, $newsId, $pdo, $coverIndex = null) {
    $uploadDir = '../uploads/news/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        $GLOBALS['message'] = 'Yükleme klasörüne yazma izni gerekli: ' . $uploadDir;
        $GLOBALS['messageType'] = 'error';
        return 0;
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $uploadedCount = 0;
    $isFirstImage = true;
    
    // Check if there are existing images
    if ($newsId) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM news_images WHERE news_id = :id");
        $stmt->execute([':id' => $newsId]);
        $existingCount = $stmt->fetchColumn();
        $isFirstImage = ($existingCount == 0);
    }
    
    if (isset($files['news_images']) && is_array($files['news_images']['name'])) {
        foreach ($files['news_images']['name'] as $key => $fileName) {
            if ($files['news_images']['error'][$key] === UPLOAD_ERR_OK) {
                $fileType = $files['news_images']['type'][$key];
                $fileSize = $files['news_images']['size'][$key];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $tmpName = $files['news_images']['tmp_name'][$key];
                
                if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
                    $isSvg = ($fileExt === 'svg' || $fileType === 'image/svg+xml');
                    $newExtension = $isSvg ? 'svg' : 'webp';
                    $newFileName = 'news_' . uniqid() . '_' . time() . '_' . $key . '.' . $newExtension;
                    $uploadPath = $uploadDir . $newFileName;
                    
                    $stored = false;
                    if ($isSvg) {
                        $stored = move_uploaded_file($tmpName, $uploadPath);
                    } else {
                        $stored = convertImageToWebp($tmpName, $fileType, $uploadPath, 80);
                        if (!$stored) {
                            $fallbackName = 'news_' . uniqid() . '_' . time() . '_' . $key . '.' . $fileExt;
                            $fallbackPath = $uploadDir . $fallbackName;
                            $stored = move_uploaded_file($tmpName, $fallbackPath);
                            if ($stored) {
                                $newFileName = $fallbackName;
                            }
                        }
                    }
                    
                    if ($stored) {
                        $imageUrl = 'uploads/news/' . $newFileName;
                        
                        if ($newsId) {
                            // Set first image as cover
                            $isCover = $isFirstImage ? 1 : 0;
                            if ($coverIndex !== null) {
                                $isCover = ((int)$coverIndex === (int)$key) ? 1 : 0;
                                if ($isCover) {
                                    // Unset other covers
                                    $stmt = $pdo->prepare("UPDATE news_images SET is_cover = 0 WHERE news_id = :id");
                                    $stmt->execute([':id' => $newsId]);
                                }
                            } elseif ($isCover) {
                                // Unset other covers
                                $stmt = $pdo->prepare("UPDATE news_images SET is_cover = 0 WHERE news_id = :id");
                                $stmt->execute([':id' => $newsId]);
                            }
                            
                            $stmt = $pdo->prepare("INSERT INTO news_images (news_id, image_url, is_cover, sort_order) VALUES (:id, :url, :cover, 0)");
                            $stmt->execute([
                                ':id' => $newsId,
                                ':url' => $imageUrl,
                                ':cover' => $isCover
                            ]);
                        }
                        
                        $uploadedCount++;
                        $isFirstImage = false;
                    }
                }
            }
        }
    }
    
    return $uploadedCount;
}

function convertImageToWebp($sourcePath, $mimeType, $destinationPath, $quality = 80) {
    if (!function_exists('imagewebp')) {
        return false;
    }

    switch ($mimeType) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $image = imagecreatefrompng($sourcePath);
            if ($image) {
                imagepalettetotruecolor($image);
            }
            break;
        case 'image/gif':
            $image = imagecreatefromgif($sourcePath);
            if ($image) {
                imagepalettetotruecolor($image);
            }
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($sourcePath);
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

function normalizeNewsText($value) {
    $text = html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/<\s*br\s*\/?>/i', "\n", $text);
    $text = preg_replace('/<\/p\s*>/i', "\n\n", $text);
    $text = strip_tags($text);
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $text = str_replace("\xC2\xA0", ' ', $text);
    $text = preg_replace('/[ \t]+/u', ' ', $text);
    $text = preg_replace('/\n{3,}/u', "\n\n", $text);
    return trim($text);
}

// Function to handle multiple file uploads
function uploadMultipleFiles($files, $newsId, $pdo) {
    $uploadDir = '../uploads/news/files/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        $GLOBALS['message'] = 'Yükleme klasörüne yazma izni gerekli: ' . $uploadDir;
        $GLOBALS['messageType'] = 'error';
        return 0;
    }
    
    $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'];
    $maxSize = 50 * 1024 * 1024; // 50MB
    
    $uploadedCount = 0;
    
    if (isset($files['news_files']) && is_array($files['news_files']['name'])) {
        foreach ($files['news_files']['name'] as $key => $fileName) {
            if ($files['news_files']['error'][$key] === UPLOAD_ERR_OK) {
                $fileSize = $files['news_files']['size'][$key];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $tmpName = $files['news_files']['tmp_name'][$key];
                
                if (in_array($fileExt, $allowedExtensions) && $fileSize <= $maxSize) {
                    $newFileName = 'news_file_' . uniqid() . '_' . time() . '_' . $key . '.' . $fileExt;
                    $uploadPath = $uploadDir . $newFileName;
                    
                    if (move_uploaded_file($tmpName, $uploadPath)) {
                        $fileUrl = 'uploads/news/files/' . $newFileName;
                        
                        if ($newsId) {
                            $stmt = $pdo->prepare("INSERT INTO news_files (news_id, file_url, file_name, file_size, file_type, sort_order) VALUES (:id, :url, :name, :size, :type, 0)");
                            $stmt->execute([
                                ':id' => $newsId,
                                ':url' => $fileUrl,
                                ':name' => $fileName,
                                ':size' => $fileSize,
                                ':type' => $fileExt
                            ]);
                        }
                        
                        $uploadedCount++;
                    }
                }
            }
        }
    }
    
    return $uploadedCount;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM news WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Haber başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } else {
        try {
            $isFeatured = isset($_POST['is_featured']) && $_POST['is_featured'] == '1' ? 1 : 0;
            $coverIndex = isset($_POST['cover_index']) && $_POST['cover_index'] !== ''
                ? (int)$_POST['cover_index']
                : null;
            
            $newsDate = $_POST['news_date'] ?? date('Y-m-d');
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $newsDate)) {
                $newsDate = date('Y-m-d');
            }
            $newsDateTime = $newsDate . ' 00:00:00';
            $contentTr = normalizeNewsText($_POST['content_tr'] ?? '');
            $contentEn = normalizeNewsText($_POST['content_en'] ?? '');
            $summaryTr = normalizeNewsText($_POST['summary_tr'] ?? '');
            $summaryEn = normalizeNewsText($_POST['summary_en'] ?? '');

            $data = [
                ':title_tr' => $_POST['title_tr'],
                ':title_en' => $_POST['title_en'],
                ':content_tr' => $contentTr,
                ':content_en' => $contentEn,
                ':summary_tr' => $summaryTr,
                ':summary_en' => $summaryEn,
                ':author' => $_POST['author'] ?? '',
                ':status' => $_POST['status'] ?? 'active',
                ':created_at' => $newsDateTime
            ];
            if ($newsHasFeatured) {
                $data[':is_featured'] = $isFeatured;
            }

            $fields = [
                'title_tr' => ':title_tr',
                'title_en' => ':title_en',
                'content_tr' => ':content_tr',
                'content_en' => ':content_en',
                'summary_tr' => ':summary_tr',
                'summary_en' => ':summary_en',
                'author' => ':author',
                'status' => ':status',
                'created_at' => ':created_at'
            ];
            if ($newsHasFeatured) {
                $fields['is_featured'] = ':is_featured';
            }
            
            if ($id) {
                $data[':id'] = $id;
                $setParts = [];
                foreach ($fields as $column => $placeholder) {
                    $setParts[] = $column . ' = ' . $placeholder;
                }
                $stmt = $pdo->prepare("UPDATE news SET " . implode(', ', $setParts) . " WHERE id = :id");
                $stmt->execute($data);
                $message = 'Haber başarıyla güncellendi.';
                if ($isFeatured) {
                    $message .= ' Haber slider\'a eklendi.';
                }
                $newsId = $id;
            } else {
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_values($fields));
                $stmt = $pdo->prepare("INSERT INTO news ($columns) VALUES ($placeholders)");
                $stmt->execute($data);
                $newsId = $pdo->lastInsertId();
                if (!$newsId) {
                    throw new Exception('Haber ID alınamadı. Veritabanı kaydı başarısız olabilir.');
                }
                $message = 'Haber başarıyla eklendi.';
                if ($isFeatured) {
                    $message .= ' Haber slider\'a eklendi.';
                }
            }
            
            try {
                $imageCount = uploadMultipleImages($_FILES, $newsId, $pdo, $coverIndex);
                if ($imageCount > 0) {
                    $message .= " $imageCount resim yüklendi.";
                }
            } catch (Throwable $e) {
                $message .= ' Resim yüklenemedi: ' . $e->getMessage();
            }
            
            try {
                $fileCount = uploadMultipleFiles($_FILES, $newsId, $pdo);
                if ($fileCount > 0) {
                    $message .= " $fileCount dosya yüklendi.";
                }
            } catch (Throwable $e) {
                $message .= ' Dosya yüklenemedi: ' . $e->getMessage();
            }
            
            $_SESSION['flash_message'] = $message;
            $_SESSION['flash_message_type'] = 'success';
            header('Location: news.php?action=edit&id=' . $newsId);
            exit;
        } catch (Throwable $e) {
            $message = 'Kayıt sırasında hata oluştu: ' . $e->getMessage();
            $messageType = 'error';
            error_log('[news.php] Save failed: ' . $e->getMessage());
        }
    }
}

// Get news item for edit
$newsItem = null;
$newsImages = [];
$newsFiles = [];
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $newsItem = $stmt->fetch();
    if (!$newsItem) {
        $action = 'list';
    } else {
        // Get images
        $stmt = $pdo->prepare("SELECT * FROM news_images WHERE news_id = :id ORDER BY is_cover DESC, sort_order ASC, id ASC");
        $stmt->execute([':id' => $id]);
        $newsImages = $stmt->fetchAll();
        
        // Get files
        $stmt = $pdo->prepare("SELECT * FROM news_files WHERE news_id = :id ORDER BY sort_order ASC, id ASC");
        $stmt->execute([':id' => $id]);
        $newsFiles = $stmt->fetchAll();
    }
}

// Get all news for list
$newsList = [];
if ($action === 'list') {
    $sql = "SELECT * FROM news";
    $params = [];

    if ($searchQuery !== '') {
        $sql .= " WHERE title_tr LIKE :q1
                  OR title_en LIKE :q2
                  OR summary_tr LIKE :q3
                  OR summary_en LIKE :q4
                  OR content_tr LIKE :q5
                  OR content_en LIKE :q6
                  OR author LIKE :q7";
        $searchLike = '%' . $searchQuery . '%';
        $params[':q1'] = $searchLike;
        $params[':q2'] = $searchLike;
        $params[':q3'] = $searchLike;
        $params[':q4'] = $searchLike;
        $params[':q5'] = $searchLike;
        $params[':q6'] = $searchLike;
        $params[':q7'] = $searchLike;
    }

    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $newsList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haberler - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Haberler Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Haber Ekle</a>
                <?php else: ?>
                    <a href="news.php" class="btn btn-primary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="table-container news-list-toolbar">
                    <form method="GET" action="" class="admin-search-form">
                        <input type="hidden" name="action" value="list">
                        <input
                            type="text"
                            name="q"
                            value="<?php echo htmlspecialchars($searchQuery); ?>"
                            placeholder="Başlık, içerik veya yazara göre ara..."
                            class="admin-search-input"
                        >
                        <button type="submit" class="btn btn-primary admin-search-button">
                            <i class="fas fa-search"></i> Ara
                        </button>
                        <?php if ($searchQuery !== ''): ?>
                            <a href="news.php?action=list" class="btn btn-secondary admin-search-clear">
                                Temizle
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Başlık (TR)</th>
                                <th>Yazar</th>
                                <th>Görüntülenme</th>
                                <th>Manşet</th>
                                <th>Durum</th>
                                <th>Tarih</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($newsList)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 40px;">
                                        <?php echo $searchQuery !== '' ? 'Arama kriterinize uygun haber bulunamadı.' : 'Henüz haber bulunmamaktadır.'; ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($newsList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($item['author'] ?? '-'); ?></td>
                                        <td><?php echo $item['views']; ?></td>
                                        <td>
                                            <?php if (!empty($item['is_featured'])): ?>
                                                <span style="color: #f59e0b; font-weight: 600;">
                                                    <i class="fas fa-star"></i> Manşet
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #999;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span style="color: <?php echo $item['status'] === 'active' ? 'green' : 'red'; ?>">
                                                <?php echo $item['status'] === 'active' ? 'Aktif' : 'Pasif'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d.m.Y', strtotime($item['created_at'])); ?></td>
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
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Başlık (Türkçe) *</label>
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($newsItem['title_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (English) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($newsItem['title_en'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group" style="display:flex; align-items:center; gap:12px;">
                            <button type="button" class="btn btn-secondary" onclick="translateNewsFields()">
                                <i class="fas fa-language"></i> TR → EN Otomatik Çevir
                            </button>
                            <small id="newsTranslateStatus" style="color:#666;"></small>
                        </div>
                        
                        <div class="form-group">
                            <label>Özet (Türkçe)</label>
                            <textarea name="summary_tr"><?php echo htmlspecialchars($newsItem['summary_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Özet (English)</label>
                            <textarea name="summary_en"><?php echo htmlspecialchars($newsItem['summary_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>İçerik (Türkçe) *</label>
                            <textarea name="content_tr" required><?php echo htmlspecialchars($newsItem['content_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>İçerik (English) *</label>
                            <textarea name="content_en" required><?php echo htmlspecialchars($newsItem['content_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Yazar</label>
                                <input type="text" name="author" value="<?php echo htmlspecialchars($newsItem['author'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Durum</label>
                                <select name="status">
                                    <option value="active" <?php echo ($newsItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="inactive" <?php echo ($newsItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Haber Tarihi</label>
                            <input type="date" name="news_date" value="<?php echo htmlspecialchars(isset($newsItem['created_at']) ? date('Y-m-d', strtotime($newsItem['created_at'])) : date('Y-m-d')); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="is_featured" value="1" <?php echo (!empty($newsItem['is_featured'])) ? 'checked' : ''; ?> style="width: auto; margin: 0;">
                                <span style="font-weight: 600; color: var(--primary);">
                                    <i class="fas fa-star"></i> Manşet (Slider'a Ekle)
                                </span>
                            </label>
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Bu seçeneği işaretlerseniz, haber slider'a da eklenecektir.
                            </small>
                        </div>
                        
                        <!-- Multiple Images Upload -->
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                <i class="fas fa-images"></i> Haber Resimleri (Çoklu Seçim)
                            </label>
                            <input 
                                type="file" 
                                id="news_images"
                                name="news_images[]" 
                                accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                class="form-control"
                                multiple
                                onchange="handleMultipleImages(this)">
                            <input type="hidden" id="news_cover_index" name="cover_index" value="">
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Maksimum 10MB per resim. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                            </small>
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Kapak seçmek için aşağıdaki önizlemede resme tıklayın.
                            </small>
                            <div id="news_images_preview" class="news-image-preview"></div>
                            <div id="images-container" style="margin-top: 20px; display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                                <?php if (!empty($newsImages)): ?>
                                    <?php foreach ($newsImages as $img): ?>
                                        <div class="image-item" data-image-id="<?php echo $img['id']; ?>" style="position: relative; border: 2px solid <?php echo $img['is_cover'] ? '#4CAF50' : '#ddd'; ?>; border-radius: 8px; padding: 10px; background: #f9f9f9;">
                                            <img src="../<?php echo htmlspecialchars($img['image_url']); ?>" alt="News Image" style="width: 100%; height: 120px; object-fit: cover; border-radius: 4px;">
                                            <?php if ($img['is_cover']): ?>
                                                <span class="cover-badge" style="position: absolute; top: 15px; right: 15px; background: #4CAF50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">
                                                    <i class="fas fa-star"></i> Kapak
                                                </span>
                                            <?php else: ?>
                                                <button type="button" onclick="setAsCover(<?php echo $img['id']; ?>)" class="btn btn-sm btn-success" style="position: absolute; top: 15px; right: 15px; font-size: 11px;">
                                                    <i class="fas fa-star"></i> Kapak Yap
                                                </button>
                                            <?php endif; ?>
                                            <button type="button" onclick="deleteImage(this)" class="btn btn-sm btn-danger" style="position: absolute; bottom: 15px; right: 15px; width: calc(100% - 20px);">
                                                <i class="fas fa-trash"></i> Sil
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Multiple Files Upload -->
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                <i class="fas fa-file"></i> Dosyalar (Çoklu Seçim)
                            </label>
                            <input 
                                type="file" 
                                id="news_files"
                                name="news_files[]" 
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar"
                                class="form-control"
                                multiple
                                onchange="handleMultipleFiles(this)">
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Maksimum 50MB per dosya. Desteklenen formatlar: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR
                            </small>
                            <div id="files-container" style="margin-top: 20px;">
                                <?php if (!empty($newsFiles)): ?>
                                    <?php foreach ($newsFiles as $file): ?>
                                        <div class="file-item" data-file-id="<?php echo $file['id']; ?>" style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 10px;">
                                            <div style="flex: 1;">
                                                <i class="fas fa-file" style="margin-right: 8px; color: var(--primary);"></i>
                                                <span><?php echo htmlspecialchars($file['file_name'] ?? basename($file['file_url'])); ?></span>
                                                <?php if ($file['file_size']): ?>
                                                    <span style="color: #666; margin-left: 10px;">(<?php echo number_format($file['file_size'] / 1024, 2); ?> KB)</span>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <a href="../<?php echo htmlspecialchars($file['file_url']); ?>" target="_blank" class="btn btn-sm btn-primary" style="margin-right: 5px;">
                                                    <i class="fas fa-download"></i> İndir
                                                </a>
                                                <button type="button" onclick="deleteFile(<?php echo $file['id']; ?>)" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Sil
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                            <a href="news.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        const newsId = <?php echo $id ?? 'null'; ?>;
        const mediaHandlerUrl = 'media-handler.php';

        async function translateText(text) {
            const resp = await fetch('../api/translate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    text: text,
                    source: 'tr',
                    target: 'en',
                    format: 'html'
                })
            });
            const data = await resp.json();
            if (!resp.ok || !data.success || !data.data) {
                throw new Error(data.error || data.message || 'Çeviri hatası');
            }
            return data.data.translated || '';
        }

        async function translateNewsFields() {
            const statusEl = document.getElementById('newsTranslateStatus');
            const titleTr = document.querySelector('input[name="title_tr"]').value.trim();
            const summaryTr = document.querySelector('textarea[name="summary_tr"]').value.trim();
            const contentTr = document.querySelector('textarea[name="content_tr"]').value.trim();

            if (!titleTr && !summaryTr && !contentTr) {
                statusEl.textContent = 'Çeviri için Türkçe alanlar boş.';
                return;
            }

            const titleEnField = document.querySelector('input[name="title_en"]');
            const summaryEnField = document.querySelector('textarea[name="summary_en"]');
            const contentEnField = document.querySelector('textarea[name="content_en"]');
            const hasExistingEn = titleEnField.value.trim() || summaryEnField.value.trim() || contentEnField.value.trim();
            if (hasExistingEn && !confirm('İngilizce alanlar dolu. Üzerine yazılsın mı?')) {
                return;
            }

            statusEl.textContent = 'Çeviri yapılıyor...';
            try {
                if (titleTr) {
                    titleEnField.value = await translateText(titleTr);
                }
                if (summaryTr) {
                    summaryEnField.value = await translateText(summaryTr);
                }
                if (contentTr) {
                    contentEnField.value = await translateText(contentTr);
                }
                statusEl.textContent = 'Çeviri tamamlandı.';
            } catch (e) {
                statusEl.textContent = 'Çeviri başarısız: ' + e.message;
            }
        }

        function renderNewsImagePreviews(files) {
            const previewContainer = document.getElementById('news_images_preview');
            const coverIndexInput = document.getElementById('news_cover_index');
            if (!previewContainer || !coverIndexInput) {
                return;
            }
            previewContainer.innerHTML = '';
            if (!files || files.length === 0) {
                coverIndexInput.value = '';
                return;
            }

            const setCoverIndex = (index) => {
                coverIndexInput.value = String(index);
                previewContainer.querySelectorAll('.news-image-preview-item').forEach((item, idx) => {
                    item.classList.toggle('is-cover', idx === index);
                    const badge = item.querySelector('.news-image-preview-badge');
                    if (badge) {
                        badge.style.display = idx === index ? 'inline-flex' : 'none';
                    }
                });
            };

            Array.from(files).forEach((file, index) => {
                const item = document.createElement('div');
                item.className = 'news-image-preview-item';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.onload = () => URL.revokeObjectURL(img.src);
                const badge = document.createElement('div');
                badge.className = 'news-image-preview-badge';
                badge.textContent = 'Kapak';
                badge.style.display = 'none';
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'news-image-preview-remove';
                removeBtn.textContent = 'Sil';
                removeBtn.addEventListener('click', (event) => {
                    event.stopPropagation();
                    removePreviewFile(index);
                });
                item.appendChild(img);
                item.appendChild(badge);
                item.appendChild(removeBtn);
                item.addEventListener('click', () => setCoverIndex(index));
                previewContainer.appendChild(item);
            });

            setCoverIndex(0);
        }

        function removePreviewFile(removeIndex) {
            const imageInput = document.getElementById('news_images');
            if (!imageInput || !imageInput.files || imageInput.files.length === 0) {
                return;
            }
            const dt = new DataTransfer();
            Array.from(imageInput.files).forEach((file, idx) => {
                if (idx !== removeIndex) {
                    dt.items.add(file);
                }
            });
            imageInput.files = dt.files;
            renderNewsImagePreviews(imageInput.files);
        }
        
        // Handle multiple images upload (for AJAX upload after save)
        function handleMultipleImages(input) {
            if (!input.files || input.files.length === 0) return;
            
            if (!newsId) {
                // If no news ID, images will be uploaded with form submit
                return;
            }
            
            // AJAX upload for additional images after initial save
            Array.from(input.files).forEach((file, index) => {
                const fileFormData = new FormData();
                fileFormData.append('type', 'news');
                fileFormData.append('item_id', newsId);
                fileFormData.append('image', file);
                
                fetch(mediaHandlerUrl + '?action=upload_image', {
                    method: 'POST',
                    body: fileFormData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadImages();
                    } else {
                        alert('Resim yüklenirken hata: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Resim yüklenirken bir hata oluştu.');
                });
            });
            
            input.value = '';
        }
        
        // Handle multiple files upload (for AJAX upload after save)
        function handleMultipleFiles(input) {
            if (!input.files || input.files.length === 0) return;
            
            if (!newsId) {
                // If no news ID, files will be uploaded with form submit
                return;
            }
            
            // AJAX upload for additional files after initial save
            Array.from(input.files).forEach((file) => {
                const fileFormData = new FormData();
                fileFormData.append('type', 'news');
                fileFormData.append('item_id', newsId);
                fileFormData.append('file', file);
                
                fetch(mediaHandlerUrl + '?action=upload_file', {
                    method: 'POST',
                    body: fileFormData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadFiles();
                    } else {
                        alert('Dosya yüklenirken hata: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Dosya yüklenirken bir hata oluştu.');
                });
            });
            
            input.value = '';
        }
        
        // Load images
        function loadImages() {
            if (!newsId) return;
            
            fetch(mediaHandlerUrl + '?action=get_images&type=news&item_id=' + newsId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const container = document.getElementById('images-container');
                        container.innerHTML = '';
                        
                        data.images.forEach(img => {
                            const div = document.createElement('div');
                            div.className = 'image-item';
                            div.dataset.imageId = img.id;
                            div.style.cssText = 'position: relative; border: 2px solid ' + (img.is_cover ? '#4CAF50' : '#ddd') + '; border-radius: 8px; padding: 10px; background: #f9f9f9;';
                            div.innerHTML = `
                                <img src="../${img.image_url}" alt="News Image" style="width: 100%; height: 120px; object-fit: cover; border-radius: 4px;">
                                ${img.is_cover ? 
                                    '<span class="cover-badge" style="position: absolute; top: 15px; right: 15px; background: #4CAF50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;"><i class="fas fa-star"></i> Kapak</span>' :
                                    '<button type="button" onclick="setAsCover(' + img.id + ')" class="btn btn-sm btn-success" style="position: absolute; top: 15px; right: 15px; font-size: 11px;"><i class="fas fa-star"></i> Kapak Yap</button>'
                                }
                                <button type="button" onclick="deleteImage(this)" class="btn btn-sm btn-danger" style="position: absolute; bottom: 15px; right: 15px; width: calc(100% - 20px);"><i class="fas fa-trash"></i> Sil</button>
                            `;
                            container.appendChild(div);
                        });
                    }
                });
        }
        
        // Load files
        function loadFiles() {
            if (!newsId) return;
            
            fetch(mediaHandlerUrl + '?action=get_files&type=news&item_id=' + newsId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const container = document.getElementById('files-container');
                        container.innerHTML = '';
                        
                        data.files.forEach(file => {
                            const div = document.createElement('div');
                            div.className = 'file-item';
                            div.dataset.fileId = file.id;
                            div.style.cssText = 'display: flex; align-items: center; justify-content: space-between; padding: 12px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 10px;';
                            div.innerHTML = `
                                <div style="flex: 1;">
                                    <i class="fas fa-file" style="margin-right: 8px; color: var(--primary);"></i>
                                    <span>${file.file_name || file.file_url.split('/').pop()}</span>
                                    ${file.file_size ? '<span style="color: #666; margin-left: 10px;">(' + (file.file_size / 1024).toFixed(2) + ' KB)</span>' : ''}
                                </div>
                                <div>
                                    <a href="../${file.file_url}" target="_blank" class="btn btn-sm btn-primary" style="margin-right: 5px;"><i class="fas fa-download"></i> İndir</a>
                                    <button type="button" onclick="deleteFile(${file.id})" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Sil</button>
                                </div>
                            `;
                            container.appendChild(div);
                        });
                    }
                });
        }
        
        // Set as cover
        function setAsCover(imageId) {
            if (!newsId) return;
            
            const formData = new FormData();
            formData.append('type', 'news');
            formData.append('image_id', imageId);
            formData.append('item_id', newsId);
            
            fetch(mediaHandlerUrl + '?action=set_cover', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadImages();
                } else {
                    alert('Kapak resmi ayarlanırken hata: ' + data.message);
                }
            });
        }
        
        // Delete image
        function deleteImage(target) {
            if (!confirm('Bu resmi silmek istediğinize emin misiniz?')) return;
            let imageId = target;
            if (target && typeof target === 'object') {
                const item = target.closest('.image-item');
                imageId = item ? item.dataset.imageId : target.dataset.imageId;
            }
            imageId = parseInt(imageId, 10);
            if (!imageId) {
                alert('Resim silinirken bir hata oluştu: Resim ID bulunamadı.');
                return;
            }
            
            const formData = new FormData();
            formData.append('type', 'news');
            formData.append('image_id', imageId);
            
            fetch(mediaHandlerUrl + '?action=delete_image', {
                method: 'POST',
                body: formData
            })
            .then(async response => {
                const contentType = response.headers.get('content-type') || '';
                const isJson = contentType.includes('application/json');
                const payload = isJson ? await response.json() : await response.text();

                if (!response.ok) {
                    const message = isJson ? payload.message : payload;
                    console.error('Delete image response:', payload);
                    throw new Error(message || 'Sunucu hatası');
                }

                return payload;
            })
            .then(data => {
                if (data.success) {
                    loadImages();
                } else {
                    alert('Resim silinirken hata: ' + (data.message || 'Bilinmeyen hata'));
                }
            })
            .catch(error => {
                const message = error && error.message ? error.message : 'Sunucu hatası';
                alert('Resim silinirken bir hata oluştu: ' + message);
            });
        }
        
        // Delete file
        function deleteFile(fileId) {
            if (!confirm('Bu dosyayı silmek istediğinize emin misiniz?')) return;
            
            const formData = new FormData();
            formData.append('type', 'news');
            formData.append('file_id', fileId);
            
            fetch(mediaHandlerUrl + '?action=delete_file', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadFiles();
                } else {
                    alert('Dosya silinirken hata: ' + data.message);
                }
            });
        }
        
        function confirmDelete() {
            return confirm('Bu haberi silmek istediğinize emin misiniz?');
        }
        
        // Load images and files on page load if editing
        <?php if ($action === 'edit' && $id): ?>
        document.addEventListener('DOMContentLoaded', function() {
            loadImages();
            loadFiles();
        });
        <?php endif; ?>

        document.addEventListener('DOMContentLoaded', function() {
            const imageInput = document.getElementById('news_images');
            if (imageInput) {
                imageInput.addEventListener('change', () => renderNewsImagePreviews(imageInput.files));
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('.form-container form');
            if (!form || !newsId) return;
            form.addEventListener('submit', function() {
                const saveButton = form.querySelector('button[name="save"]');
                if (saveButton) {
                    setTimeout(() => {
                        saveButton.disabled = true;
                        saveButton.textContent = 'Kaydediliyor...';
                    }, 0);
                }
            });
        });
    </script>
</body>
</html>

