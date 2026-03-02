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

function normalizeAnnouncementText($value) {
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

// Handle file uploads
$uploadedImageUrl = '';
$uploadedFileUrl = '';

// Handle image upload
if (isset($_FILES['announcement_image']) && $_FILES['announcement_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/announcements/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $file = $_FILES['announcement_image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'announcement_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/announcements/' . $newFileName;
        } else {
            $message = 'Resim yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz resim formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 10MB)';
        $messageType = 'error';
    }
}

// Handle file upload (PDF, DOC, DOCX, etc.)
if (isset($_FILES['announcement_file']) && $_FILES['announcement_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/announcements/files/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'];
    $maxSize = 50 * 1024 * 1024; // 50MB
    
    $file = $_FILES['announcement_file'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && $fileSize <= $maxSize) {
        $newFileName = 'announcement_file_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedFileUrl = 'uploads/announcements/files/' . $newFileName;
        } else {
            $message = 'Dosya yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz dosya formatı veya dosya boyutu çok büyük. İzin verilen formatlar: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR (Maks: 50MB)';
        $messageType = 'error';
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Duyuru başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        // Use uploaded image if available, otherwise use URL input
        $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
        // Use uploaded file if available, otherwise use URL input
        $fileUrl = $uploadedFileUrl ?: ($_POST['file_url'] ?? '');
        
        $announcementDate = $_POST['announcement_date'] ?? date('Y-m-d');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $announcementDate)) {
            $announcementDate = date('Y-m-d');
        }
        $announcementDateTime = $announcementDate . ' 00:00:00';
        $contentTr = normalizeAnnouncementText($_POST['content_tr'] ?? '');
        $contentEn = normalizeAnnouncementText($_POST['content_en'] ?? '');
        $summaryTr = normalizeAnnouncementText($_POST['summary_tr'] ?? '');
        $summaryEn = normalizeAnnouncementText($_POST['summary_en'] ?? '');

        $data = [
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':content_tr' => $contentTr,
            ':content_en' => $contentEn,
            ':summary_tr' => $summaryTr,
            ':summary_en' => $summaryEn,
            ':author' => $_POST['author'] ?? '',
            ':status' => $_POST['status'] ?? 'active',
            ':image_url' => $imageUrl,
            ':file_url' => $fileUrl,
            ':created_at' => $announcementDateTime
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE announcements SET title_tr = :title_tr, title_en = :title_en, content_tr = :content_tr, content_en = :content_en, summary_tr = :summary_tr, summary_en = :summary_en, author = :author, status = :status, image_url = :image_url, file_url = :file_url, created_at = :created_at WHERE id = :id");
            $message = 'Duyuru başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO announcements (title_tr, title_en, content_tr, content_en, summary_tr, summary_en, author, status, image_url, file_url, created_at) VALUES (:title_tr, :title_en, :content_tr, :content_en, :summary_tr, :summary_en, :author, :status, :image_url, :file_url, :created_at)");
            $message = 'Duyuru başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get announcement item for edit
$announcementItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $announcementItem = $stmt->fetch();
    if (!$announcementItem) {
        $action = 'list';
    }
}

// Get all announcements for list
$announcementsList = [];
if ($action === 'list') {
    $sql = "SELECT * FROM announcements";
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
    $announcementsList = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duyurular - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Duyurular Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Duyuru Ekle</a>
                <?php else: ?>
                    <a href="announcements.php" class="btn btn-primary">Listeye Dön</a>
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
                            <a href="announcements.php?action=list" class="btn btn-secondary admin-search-clear">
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
                                <th>Durum</th>
                                <th>Tarih</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($announcementsList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">
                                        <?php echo $searchQuery !== '' ? 'Arama kriterinize uygun duyuru bulunamadı.' : 'Henüz duyuru bulunmamaktadır.'; ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($announcementsList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($item['author'] ?? '-'); ?></td>
                                        <td><?php echo $item['views']; ?></td>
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
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($announcementItem['title_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (English) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($announcementItem['title_en'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group" style="display:flex; align-items:center; gap:12px;">
                            <button type="button" class="btn btn-secondary" onclick="translateAnnouncementFields()">
                                <i class="fas fa-language"></i> TR → EN Otomatik Çevir
                            </button>
                            <small id="announcementTranslateStatus" style="color:#666;"></small>
                        </div>
                        
                        <div class="form-group">
                            <label>Özet (Türkçe)</label>
                            <textarea name="summary_tr"><?php echo htmlspecialchars($announcementItem['summary_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Özet (English)</label>
                            <textarea name="summary_en"><?php echo htmlspecialchars($announcementItem['summary_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>İçerik (Türkçe) *</label>
                            <textarea name="content_tr" required><?php echo htmlspecialchars($announcementItem['content_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>İçerik (English) *</label>
                            <textarea name="content_en" required><?php echo htmlspecialchars($announcementItem['content_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Yazar</label>
                                <input type="text" name="author" value="<?php echo htmlspecialchars($announcementItem['author'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Durum</label>
                                <select name="status">
                                    <option value="active" <?php echo ($announcementItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="inactive" <?php echo ($announcementItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Duyuru Tarihi</label>
                            <input type="date" name="announcement_date" value="<?php echo htmlspecialchars(isset($announcementItem['created_at']) ? date('Y-m-d', strtotime($announcementItem['created_at'])) : date('Y-m-d')); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                <i class="fas fa-image"></i> Duyuru Resmi Yükle
                            </label>
                            <input 
                                type="file" 
                                id="announcement_image"
                                name="announcement_image" 
                                accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                class="form-control"
                                onchange="previewAnnouncementImage(this)">
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Maksimum 10MB. Desteklenen formatlar: JPEG, PNG, GIF, SVG, WEBP
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label>veya Resim URL</label>
                            <div style="display: flex; gap: 15px; align-items: flex-start;">
                                <input 
                                    type="text" 
                                    name="image_url" 
                                    id="announcement_image_url"
                                    value="<?php echo htmlspecialchars($announcementItem['image_url'] ?? ''); ?>" 
                                    placeholder="https://example.com/image.jpg veya /uploads/announcements/image.jpg"
                                    class="form-control"
                                    style="flex: 1;"
                                    oninput="updateAnnouncementImagePreview(this.value)">
                                
                                <div style="width: 250px;">
                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                    <img 
                                        id="announcement_image_preview"
                                        src="<?php echo !empty($announcementItem['image_url']) ? htmlspecialchars($announcementItem['image_url']) : ''; ?>" 
                                        alt="Announcement Preview" 
                                        style="max-width: 250px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; <?php echo empty($announcementItem['image_url']) ? 'display: none;' : 'display: block;'; ?>"
                                        onerror="this.style.display='none';">
                                    <button 
                                        type="button" 
                                        onclick="clearAnnouncementImage()"
                                        class="btn btn-sm btn-danger"
                                        style="margin-top: 10px; width: 100%;">
                                        <i class="fas fa-times"></i> Temizle
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                <i class="fas fa-file"></i> Dosya Yükle (PDF, DOC, DOCX, vb.)
                            </label>
                            <input 
                                type="file" 
                                id="announcement_file"
                                name="announcement_file" 
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar"
                                class="form-control"
                                onchange="previewAnnouncementFile(this)">
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Maksimum 50MB. Desteklenen formatlar: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label>veya Dosya URL</label>
                            <div style="display: flex; gap: 15px; align-items: center;">
                                <input 
                                    type="text" 
                                    name="file_url" 
                                    id="announcement_file_url"
                                    value="<?php echo htmlspecialchars($announcementItem['file_url'] ?? ''); ?>" 
                                    placeholder="https://example.com/file.pdf veya /uploads/announcements/files/file.pdf"
                                    class="form-control"
                                    style="flex: 1;">
                                <?php if (!empty($announcementItem['file_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($announcementItem['file_url']); ?>" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-download"></i> Mevcut Dosyayı İndir
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                            <a href="announcements.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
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

        async function translateAnnouncementFields() {
            const statusEl = document.getElementById('announcementTranslateStatus');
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

        // Preview announcement image file before upload
        function previewAnnouncementImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('announcement_image_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    document.getElementById('announcement_image_url').value = '';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function updateAnnouncementImagePreview(url) {
            const preview = document.getElementById('announcement_image_preview');
            if (preview && url) {
                preview.src = url;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            } else if (preview && !url) {
                preview.style.display = 'none';
            }
        }
        
        function clearAnnouncementImage() {
            document.getElementById('announcement_image_url').value = '';
            document.getElementById('announcement_image').value = '';
            const preview = document.getElementById('announcement_image_preview');
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
        
        function previewAnnouncementFile(input) {
            if (input.files && input.files[0]) {
                document.getElementById('announcement_file_url').value = '';
            }
        }
        
        function confirmDelete() {
            return confirm('Bu duyuruyu silmek istediğinize emin misiniz?');
        }
    </script>
</body>
</html>

