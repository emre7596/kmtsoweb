<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Handle AJAX update order request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_order') {
    header('Content-Type: application/json');
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        if (isset($input['links']) && is_array($input['links'])) {
            $pdo->beginTransaction();
            foreach ($input['links'] as $link) {
                $stmt = $pdo->prepare("UPDATE quick_links SET sort_order = :sort_order WHERE id = :id");
                $stmt->execute([
                    ':sort_order' => $link['sort_order'],
                    ':id' => $link['id']
                ]);
            }
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Sıralama güncellendi']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM quick_links WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Hızlı link başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $data = [
            ':title_tr' => $_POST['title_tr'],
            ':title_en' => $_POST['title_en'],
            ':url' => $_POST['url'],
            ':icon' => $_POST['icon'] ?? 'fas fa-link',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE quick_links SET title_tr = :title_tr, title_en = :title_en, url = :url, icon = :icon, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Hızlı link başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO quick_links (title_tr, title_en, url, icon, sort_order, status) VALUES (:title_tr, :title_en, :url, :icon, :sort_order, :status)");
            $message = 'Hızlı link başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

// Get quick link item for edit
$quickLinkItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM quick_links WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $quickLinkItem = $stmt->fetch();
    if (!$quickLinkItem) {
        $action = 'list';
    }
}

// Get all quick links for list
$quickLinksList = [];
if ($action === 'list') {
    $autoMap = [
        'Akreditasyon' => 'Accreditation',
        'Stratejik Plan' => 'Strategic Plan',
        'Faaliyet Raporu' => 'Activity Report',
        'Aylık Bülten' => 'Monthly Bulletin',
        'Kadın Girişimciler' => 'Women Entrepreneurs',
        'Sigortacılık' => 'Insurance',
        'Üye Memnuniyet Anketi' => 'Member Satisfaction Survey'
    ];
    $stmt = $pdo->query("SELECT id, title_tr, title_en FROM quick_links");
    $rows = $stmt->fetchAll();
    $updateStmt = $pdo->prepare("UPDATE quick_links SET title_en = :title_en WHERE id = :id");
    foreach ($rows as $row) {
        if (trim($row['title_en'] ?? '') === '' && isset($autoMap[$row['title_tr']])) {
            $updateStmt->execute([
                ':title_en' => $autoMap[$row['title_tr']],
                ':id' => $row['id']
            ]);
        }
    }
    $stmt = $pdo->query("SELECT * FROM quick_links ORDER BY sort_order ASC, id ASC");
    $quickLinksList = $stmt->fetchAll();
}

// Common Font Awesome icons for quick links
$commonIcons = [
    'fas fa-certificate' => 'Sertifika / Akreditasyon',
    'fas fa-chart-line' => 'Grafik / Plan',
    'fas fa-file-alt' => 'Dosya / Rapor',
    'fas fa-newspaper' => 'Gazete / Bülten',
    'fas fa-users' => 'Kullanıcılar',
    'fas fa-shield-alt' => 'Kalkan / Güvenlik',
    'fas fa-clipboard-check' => 'Kontrol Listesi / Anket',
    'fas fa-poll' => 'Anket',
    'fas fa-vote-yea' => 'Oy / Anket',
    'fas fa-link' => 'Link',
    'fas fa-star' => 'Yıldız',
    'fas fa-book' => 'Kitap',
    'fas fa-calendar' => 'Takvim',
    'fas fa-envelope' => 'E-posta',
    'fas fa-phone' => 'Telefon',
    'fas fa-map-marker-alt' => 'Konum',
    'fas fa-globe' => 'Dünya',
    'fas fa-building' => 'Bina',
    'fas fa-handshake' => 'El Sıkışma',
    'fas fa-briefcase' => 'Çanta',
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hızlı Linkler - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Hızlı Linkler Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Hızlı Link Ekle</a>
                <?php else: ?>
                    <a href="quick-links.php" class="btn btn-primary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="info-banner" style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #2196f3;">
                    <i class="fas fa-info-circle" style="color: #2196f3; margin-right: 8px;"></i>
                    Hızlı link sıralamasını değiştirmek için linkleri sürükleyip bırakabilirsiniz.
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 30px;"></th> <!-- Drag handle column -->
                                <th>ID</th>
                                <th>Başlık (TR)</th>
                                <th>Başlık (EN)</th>
                                <th>URL</th>
                                <th>İkon</th>
                                <th>Sıra</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody id="quick-links-sortable-list">
                            <?php if (empty($quickLinksList)): ?>
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 40px;">Henüz hızlı link bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($quickLinksList as $item): ?>
                                    <tr class="sortable-item" data-link-id="<?php echo $item['id']; ?>">
                                        <td class="drag-handle"><i class="fas fa-grip-vertical"></i></td>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['title_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($item['title_en']); ?></td>
                                        <td><?php echo htmlspecialchars($item['url']); ?></td>
                                        <td>
                                            <i class="<?php echo htmlspecialchars($item['icon']); ?>" style="font-size: 20px; color: var(--primary);"></i>
                                            <span style="margin-left: 8px; font-size: 12px; color: #666;"><?php echo htmlspecialchars($item['icon']); ?></span>
                                        </td>
                                        <td class="sort-order-display"><?php echo $item['sort_order']; ?></td>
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
                <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const el = document.getElementById('quick-links-sortable-list');
                        if (el) {
                            new Sortable(el, {
                                animation: 150,
                                handle: '.drag-handle',
                                onEnd: function (evt) {
                                    const newOrder = [];
                                    el.querySelectorAll('.sortable-item').forEach((row, index) => {
                                        newOrder.push({
                                            id: row.dataset.linkId,
                                            sort_order: index
                                        });
                                        row.querySelector('.sort-order-display').textContent = index;
                                    });
                                    
                                    fetch('quick-links.php?action=update_order', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify({ links: newOrder })
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            // Optional: Show success message
                                            console.log('Sıralama güncellendi');
                                        } else {
                                            alert('Sıralama güncellenirken hata oluştu: ' + data.message);
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error updating order:', error);
                                        alert('Sıralama güncellenirken bir ağ hatası oluştu.');
                                    });
                                }
                            });
                        }
                    });
                    
                    function confirmDelete() {
                        return confirm('Bu hızlı linki silmek istediğinize emin misiniz?');
                    }
                </script>
            <?php else: ?>
                <div class="form-container">
                    <form method="POST">
                        <div class="form-group">
                            <label>Başlık (Türkçe) *</label>
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($quickLinkItem['title_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (English) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($quickLinkItem['title_en'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>URL *</label>
                            <input type="text" name="url" value="<?php echo htmlspecialchars($quickLinkItem['url'] ?? ''); ?>" placeholder="ornek.html veya https://example.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label>İkon (Font Awesome) *</label>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div>
                                    <input type="text" name="icon" id="icon_input" value="<?php echo htmlspecialchars($quickLinkItem['icon'] ?? 'fas fa-link'); ?>" placeholder="fas fa-link" required>
                                    <small style="color: #666; display: block; margin-top: 5px;">
                                        Font Awesome icon class (örn: fas fa-link, fas fa-certificate)
                                    </small>
                                </div>
                                <div>
                                    <div style="padding: 20px; background: #f5f5f5; border-radius: 8px; text-align: center; border: 2px solid #ddd;">
                                        <i id="icon_preview" class="<?php echo htmlspecialchars($quickLinkItem['icon'] ?? 'fas fa-link'); ?>" style="font-size: 48px; color: var(--primary);"></i>
                                        <p style="margin-top: 10px; font-size: 12px; color: #666;" id="icon_preview_text"><?php echo htmlspecialchars($quickLinkItem['icon'] ?? 'fas fa-link'); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div style="margin-top: 15px;">
                                <label style="font-weight: 600; margin-bottom: 10px; display: block;">Hızlı İkon Seçimi:</label>
                                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                                    <?php foreach ($commonIcons as $iconClass => $iconLabel): ?>
                                        <button type="button" class="icon-select-btn" data-icon="<?php echo htmlspecialchars($iconClass); ?>" onclick="selectIcon('<?php echo htmlspecialchars($iconClass); ?>')" style="padding: 10px; border: 2px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; transition: all 0.3s;">
                                            <i class="<?php echo htmlspecialchars($iconClass); ?>" style="margin-right: 8px; color: var(--primary);"></i>
                                            <span style="font-size: 12px;"><?php echo htmlspecialchars($iconLabel); ?></span>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Sıra</label>
                                <input type="number" name="sort_order" value="<?php echo $quickLinkItem['sort_order'] ?? 0; ?>" min="0">
                            </div>
                            
                            <div class="form-group">
                                <label>Durum</label>
                                <select name="status">
                                    <option value="active" <?php echo ($quickLinkItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="inactive" <?php echo ($quickLinkItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                            <a href="quick-links.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
                <script>
                    const iconInput = document.getElementById('icon_input');
                    const iconPreview = document.getElementById('icon_preview');
                    const iconPreviewText = document.getElementById('icon_preview_text');
                    
                    iconInput.addEventListener('input', function() {
                        updateIconPreview(this.value);
                    });
                    
                    function updateIconPreview(iconClass) {
                        if (iconPreview) {
                            iconPreview.className = iconClass;
                        }
                        if (iconPreviewText) {
                            iconPreviewText.textContent = iconClass;
                        }
                    }
                    
                    function selectIcon(iconClass) {
                        iconInput.value = iconClass;
                        updateIconPreview(iconClass);
                        
                        // Highlight selected button
                        document.querySelectorAll('.icon-select-btn').forEach(btn => {
                            btn.style.borderColor = '#ddd';
                            btn.style.background = 'white';
                        });
                        event.target.closest('.icon-select-btn').style.borderColor = 'var(--primary)';
                        event.target.closest('.icon-select-btn').style.background = '#e3f2fd';
                    }
                </script>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>




