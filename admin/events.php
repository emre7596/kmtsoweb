<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

function normalizeEventText($value) {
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
if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/events/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $file = $_FILES['event_image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'event_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/events/' . $newFileName;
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
if (isset($_FILES['event_file']) && $_FILES['event_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/events/files/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'];
    $maxSize = 50 * 1024 * 1024; // 50MB
    
    $file = $_FILES['event_file'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && $fileSize <= $maxSize) {
        $newFileName = 'event_file_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedFileUrl = 'uploads/events/files/' . $newFileName;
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
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Etkinlik başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        // Use uploaded image if available, otherwise use URL input
        $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
        // Use uploaded file if available, otherwise use URL input
        $fileUrl = $uploadedFileUrl ?: ($_POST['file_url'] ?? '');
        $contentTr = normalizeEventText($_POST['content_tr'] ?? '');
        $contentEn = normalizeEventText($_POST['content_en'] ?? '');
        $summaryTr = normalizeEventText($_POST['summary_tr'] ?? '');
        $summaryEn = normalizeEventText($_POST['summary_en'] ?? '');
        
        $data = [
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':content_tr' => $contentTr,
            ':content_en' => $contentEn,
            ':summary_tr' => $summaryTr,
            ':summary_en' => $summaryEn,
            ':event_date' => $_POST['event_date'],
            ':event_time' => $_POST['event_time'] ?? null,
            ':location' => $_POST['location'] ?? '',
            ':author' => $_POST['author'] ?? '',
            ':status' => $_POST['status'] ?? 'active',
            ':image_url' => $imageUrl,
            ':file_url' => $fileUrl
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE events SET title_tr = :title_tr, title_en = :title_en, content_tr = :content_tr, content_en = :content_en, summary_tr = :summary_tr, summary_en = :summary_en, event_date = :event_date, event_time = :event_time, location = :location, author = :author, status = :status, image_url = :image_url, file_url = :file_url WHERE id = :id");
            $message = 'Etkinlik başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO events (title_tr, title_en, content_tr, content_en, summary_tr, summary_en, event_date, event_time, location, author, status, image_url, file_url) VALUES (:title_tr, :title_en, :content_tr, :content_en, :summary_tr, :summary_en, :event_date, :event_time, :location, :author, :status, :image_url, :file_url)");
            $message = 'Etkinlik başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get event item for edit
$eventItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $eventItem = $stmt->fetch();
    if (!$eventItem) {
        $action = 'list';
    }
}

// Get all events for list
$eventsList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, created_at DESC");
    $eventsList = $stmt->fetchAll();
}

// Get all events for calendar view
$eventsForCalendar = [];
if ($action === 'calendar') {
    $stmt = $pdo->query("SELECT id, title_tr, title_en, event_date, event_time, status FROM events ORDER BY event_date ASC");
    $eventsForCalendar = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etkinlikler - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Etkinlikler Yönetimi</h1>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <?php if ($action === 'list'): ?>
                        <a href="?action=calendar" class="btn btn-secondary">
                            <i class="fas fa-calendar-alt"></i> Takvim Görünümü
                        </a>
                        <a href="?action=add" class="btn btn-primary">Yeni Etkinlik Ekle</a>
                    <?php elseif ($action === 'calendar'): ?>
                        <a href="events.php" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Liste Görünümü
                        </a>
                        <a href="?action=add" class="btn btn-primary">Yeni Etkinlik Ekle</a>
                    <?php else: ?>
                        <a href="events.php" class="btn btn-primary">Listeye Dön</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'calendar'): ?>
                <div class="calendar-view-container" style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div class="calendar-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                        <button id="prevMonth" class="btn btn-secondary" style="padding: 8px 16px;">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <h2 id="currentMonthYear" style="margin: 0; font-size: 24px; color: #1a4d7a;">
                            <?php 
                            $currentMonth = date('n') - 1;
                            $currentYear = date('Y');
                            $monthNames = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
                            echo $monthNames[$currentMonth] . ' ' . $currentYear;
                            ?>
                        </h2>
                        <button id="nextMonth" class="btn btn-secondary" style="padding: 8px 16px;">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    
                    <div class="calendar-grid" id="adminCalendarGrid" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px;">
                        <!-- Calendar will be generated by JavaScript -->
                    </div>
                    
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e0e0e0;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 20px; height: 20px; background: #1a4d7a; border-radius: 4px;"></div>
                                <span>Etkinlik Var</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 20px; height: 20px; background: #f0f0f0; border-radius: 4px; border: 1px solid #ccc;"></div>
                                <span>Etkinlik Yok</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <script>
                const eventsData = <?php echo json_encode($eventsForCalendar); ?>;
                let currentMonth = <?php echo $currentMonth; ?>;
                let currentYear = <?php echo $currentYear; ?>;
                const monthNames = <?php echo json_encode($monthNames); ?>;
                const dayNames = ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];
                
                function renderCalendar() {
                    const grid = document.getElementById('adminCalendarGrid');
                    grid.innerHTML = '';
                    
                    // Day headers
                    dayNames.forEach(day => {
                        const header = document.createElement('div');
                        header.style.cssText = 'padding: 10px; text-align: center; font-weight: 600; background: #f8f9fa; border-radius: 4px;';
                        header.textContent = day;
                        grid.appendChild(header);
                    });
                    
                    // Get first day of month
                    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
                    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
                    const daysInPrevMonth = new Date(currentYear, currentMonth, 0).getDate();
                    
                    // Previous month days
                    for (let i = firstDay - 1; i >= 0; i--) {
                        const day = document.createElement('div');
                        day.style.cssText = 'padding: 15px; min-height: 80px; background: #f8f9fa; border-radius: 4px; color: #999;';
                        day.textContent = daysInPrevMonth - i;
                        grid.appendChild(day);
                    }
                    
                    // Current month days
                    for (let i = 1; i <= daysInMonth; i++) {
                        const day = document.createElement('div');
                        const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                        
                        const dayEvents = eventsData.filter(event => {
                            const eventDate = event.event_date.split(' ')[0];
                            return eventDate === dateStr && event.status === 'active';
                        });
                        
                        day.style.cssText = 'padding: 15px; min-height: 80px; background: ' + (dayEvents.length > 0 ? '#e3f2fd' : 'white') + '; border: 1px solid #e0e0e0; border-radius: 4px; cursor: pointer; transition: all 0.2s;';
                        day.style.cssText += dayEvents.length > 0 ? 'border-color: #1a4d7a; border-width: 2px;' : '';
                        
                        day.innerHTML = '<div style="font-weight: 600; margin-bottom: 5px;">' + i + '</div>';
                        
                        dayEvents.forEach(event => {
                            const eventDiv = document.createElement('div');
                            eventDiv.style.cssText = 'font-size: 11px; color: #1a4d7a; margin-top: 4px; padding: 4px; background: white; border-radius: 3px; border-left: 3px solid #1a4d7a;';
                            eventDiv.textContent = (event.event_time ? event.event_time + ' - ' : '') + event.title_tr;
                            eventDiv.title = event.title_tr;
                            eventDiv.onclick = (e) => {
                                e.stopPropagation();
                                window.location.href = '?action=edit&id=' + event.id;
                            };
                            day.appendChild(eventDiv);
                        });
                        
                        day.onclick = () => {
                            if (dayEvents.length > 0) {
                                window.location.href = '?action=edit&id=' + dayEvents[0].id;
                            }
                        };
                        
                        day.onmouseenter = () => {
                            if (dayEvents.length > 0) {
                                day.style.transform = 'scale(1.02)';
                                day.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
                            }
                        };
                        
                        day.onmouseleave = () => {
                            day.style.transform = 'scale(1)';
                            day.style.boxShadow = 'none';
                        };
                        
                        grid.appendChild(day);
                    }
                    
                    // Fill remaining cells
                    const totalCells = grid.children.length;
                    const remainingCells = 42 - totalCells;
                    for (let i = 1; i <= remainingCells; i++) {
                        const day = document.createElement('div');
                        day.style.cssText = 'padding: 15px; min-height: 80px; background: #f8f9fa; border-radius: 4px; color: #999;';
                        day.textContent = i;
                        grid.appendChild(day);
                    }
                    
                    // Update month/year display
                    document.getElementById('currentMonthYear').textContent = monthNames[currentMonth] + ' ' + currentYear;
                }
                
                document.getElementById('prevMonth').addEventListener('click', () => {
                    currentMonth--;
                    if (currentMonth < 0) {
                        currentMonth = 11;
                        currentYear--;
                    }
                    renderCalendar();
                });
                
                document.getElementById('nextMonth').addEventListener('click', () => {
                    currentMonth++;
                    if (currentMonth > 11) {
                        currentMonth = 0;
                        currentYear++;
                    }
                    renderCalendar();
                });
                
                renderCalendar();
                </script>
            <?php elseif ($action === 'list'): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Başlık (TR)</th>
                                <th>Tarih</th>
                                <th>Saat</th>
                                <th>Konum</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($eventsList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px;">Henüz etkinlik bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($eventsList as $item): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td><?php echo date('d.m.Y', strtotime($item['event_date'])); ?></td>
                                        <td><?php echo $item['event_time'] ? date('H:i', strtotime($item['event_time'])) : '-'; ?></td>
                                        <td><?php echo htmlspecialchars($item['location'] ?? '-'); ?></td>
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
                <div class="form-container">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Başlık (Türkçe) *</label>
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($eventItem['title_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (English) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($eventItem['title_en'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Özet (Türkçe)</label>
                            <textarea name="summary_tr"><?php echo htmlspecialchars($eventItem['summary_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Özet (English)</label>
                            <textarea name="summary_en"><?php echo htmlspecialchars($eventItem['summary_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>İçerik (Türkçe) *</label>
                            <textarea name="content_tr" required><?php echo htmlspecialchars($eventItem['content_tr'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>İçerik (English) *</label>
                            <textarea name="content_en" required><?php echo htmlspecialchars($eventItem['content_en'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Etkinlik Tarihi *</label>
                                <input type="date" name="event_date" value="<?php echo $eventItem['event_date'] ?? date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Etkinlik Saati</label>
                                <input type="time" name="event_time" value="<?php echo $eventItem['event_time'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Konum</label>
                                <input type="text" name="location" value="<?php echo htmlspecialchars($eventItem['location'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Yazar</label>
                                <input type="text" name="author" value="<?php echo htmlspecialchars($eventItem['author'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Durum</label>
                            <select name="status">
                                <option value="active" <?php echo ($eventItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="inactive" <?php echo ($eventItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary);">
                                <i class="fas fa-image"></i> Etkinlik Resmi Yükle
                            </label>
                            <input 
                                type="file" 
                                id="event_image"
                                name="event_image" 
                                accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp"
                                class="form-control"
                                onchange="previewEventImage(this)">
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
                                    id="event_image_url"
                                    value="<?php echo htmlspecialchars($eventItem['image_url'] ?? ''); ?>" 
                                    placeholder="https://example.com/image.jpg veya /uploads/events/image.jpg"
                                    class="form-control"
                                    style="flex: 1;"
                                    oninput="updateEventImagePreview(this.value)">
                                
                                <div style="width: 250px;">
                                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Önizleme:</label>
                                    <img 
                                        id="event_image_preview"
                                        src="<?php echo !empty($eventItem['image_url']) ? htmlspecialchars($eventItem['image_url']) : ''; ?>" 
                                        alt="Event Preview" 
                                        style="max-width: 250px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #f5f5f5; <?php echo empty($eventItem['image_url']) ? 'display: none;' : 'display: block;'; ?>"
                                        onerror="this.style.display='none';">
                                    <button 
                                        type="button" 
                                        onclick="clearEventImage()"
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
                                id="event_file"
                                name="event_file" 
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar"
                                class="form-control"
                                onchange="previewEventFile(this)">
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
                                    id="event_file_url"
                                    value="<?php echo htmlspecialchars($eventItem['file_url'] ?? ''); ?>" 
                                    placeholder="https://example.com/file.pdf veya /uploads/events/files/file.pdf"
                                    class="form-control"
                                    style="flex: 1;">
                                <?php if (!empty($eventItem['file_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($eventItem['file_url']); ?>" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-download"></i> Mevcut Dosyayı İndir
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                            <a href="events.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Preview event image file before upload
        function previewEventImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('event_image_preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    document.getElementById('event_image_url').value = '';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function updateEventImagePreview(url) {
            const preview = document.getElementById('event_image_preview');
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
        
        function clearEventImage() {
            document.getElementById('event_image_url').value = '';
            document.getElementById('event_image').value = '';
            const preview = document.getElementById('event_image_preview');
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
        
        function previewEventFile(input) {
            if (input.files && input.files[0]) {
                document.getElementById('event_file_url').value = '';
            }
        }
        
        function confirmDelete() {
            return confirm('Bu etkinliği silmek istediğinize emin misiniz?');
        }
    </script>
</body>
</html>

