<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';
require_once '../functions/page-creator.php';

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
        if (isset($input['menus']) && is_array($input['menus'])) {
            $pdo->beginTransaction();
            foreach ($input['menus'] as $menu) {
                $stmt = $pdo->prepare("UPDATE menus SET sort_order = :sort_order WHERE id = :id");
                $stmt->execute([
                    ':sort_order' => $menu['sort_order'],
                    ':id' => $menu['id']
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
        // Get menu URL before deleting
        $stmt = $pdo->prepare("SELECT url FROM menus WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $menuToDelete = $stmt->fetch();
        
        // Delete menu
        $stmt = $pdo->prepare("DELETE FROM menus WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        
        // Delete associated page if exists
        if ($menuToDelete && $menuToDelete['url']) {
            deletePageForMenu($menuToDelete['url']);
        }
        
        $message = 'Menü başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } elseif (isset($_POST['save'])) {
        $titleTr = $_POST['title_tr'] ?? '';
        $titleEn = $_POST['title_en'] ?? '';
        $url = trim($_POST['url'] ?? '');
        
        // If URL is empty, generate it from title before saving
        if (empty($url)) {
            require_once '../functions/page-creator.php';
            $url = generateSlug($titleTr) . '.php';
        }
        
        $data = [
            ':title_tr' => $titleTr,
            ':title_en' => $titleEn,
            ':url' => $url,
            ':parent_id' => !empty($_POST['parent_id']) ? $_POST['parent_id'] : null,
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE menus SET title_tr = :title_tr, title_en = :title_en, url = :url, parent_id = :parent_id, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Menü başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO menus (title_tr, title_en, url, parent_id, sort_order, status) VALUES (:title_tr, :title_en, :url, :parent_id, :sort_order, :status)");
            $message = 'Menü başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        
        // Get the menu ID (for new menus, get last insert ID)
        if (!$id) {
            $menuId = $pdo->lastInsertId();
        } else {
            $menuId = $id;
        }
        
        // Auto-create page if URL was auto-generated or is a local file
        $originalUrl = trim($_POST['url'] ?? '');
        if (empty($originalUrl) || (!preg_match('/\.(html|php)$/i', $originalUrl) && strpos($originalUrl, 'http') !== 0)) {
            if ($titleTr && $titleEn) {
                $pageCreated = createPageForMenu($menuId, $titleTr, $titleEn, $url);
                if ($pageCreated) {
                    $message = $id ? 'Menü başarıyla güncellendi ve sayfa oluşturuldu.' : 'Menü başarıyla eklendi ve sayfa otomatik oluşturuldu.';
                }
            }
        }
        
        $messageType = 'success';
        $action = 'list';
    }
}

// Get menu item for edit
$menuItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM menus WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $menuItem = $stmt->fetch();
    if (!$menuItem) {
        $action = 'list';
    }
}

// Get all menus for list and parent selection
$menusList = [];
$parentMenus = [];
$childMenusByParent = [];
$thirdLevelMenus = [];
if ($action === 'list' || $action === 'add' || $action === 'edit') {
    // Group menus by parent_id, then sort by sort_order
    // First get parent menus (parent_id IS NULL)
    $stmt = $pdo->query("SELECT * FROM menus WHERE parent_id IS NULL ORDER BY sort_order ASC, id ASC");
    $parentMenusList = $stmt->fetchAll();
    
    // Then get child menus grouped by parent
    $stmt = $pdo->query("SELECT * FROM menus WHERE parent_id IS NOT NULL ORDER BY parent_id ASC, sort_order ASC, id ASC");
    $childMenusList = $stmt->fetchAll();
    
    // Group child menus by parent_id (2nd level)
    $childMenusByParent = [];
    $thirdLevelMenus = [];
    foreach ($childMenusList as $child) {
        $parentId = $child['parent_id'];
        // Check if this child's parent is also a child (3rd level menu)
        $isThirdLevel = false;
        foreach ($childMenusList as $checkChild) {
            if ($checkChild['id'] == $parentId) {
                $isThirdLevel = true;
                break;
            }
        }
        if ($isThirdLevel) {
            if (!isset($thirdLevelMenus[$parentId])) {
                $thirdLevelMenus[$parentId] = [];
            }
            $thirdLevelMenus[$parentId][] = $child;
        } else {
            if (!isset($childMenusByParent[$parentId])) {
                $childMenusByParent[$parentId] = [];
            }
            $childMenusByParent[$parentId][] = $child;
        }
    }
    
    // Build grouped menu list: parent first, then its children (2nd level), then grandchildren (3rd level)
    $menusList = [];
    foreach ($parentMenusList as $parent) {
        $menusList[] = $parent;
        if (isset($childMenusByParent[$parent['id']])) {
            foreach ($childMenusByParent[$parent['id']] as $child) {
                $menusList[] = $child;
                // Add 3rd level menus if any
                if (isset($thirdLevelMenus[$child['id']])) {
                    foreach ($thirdLevelMenus[$child['id']] as $grandchild) {
                        $menusList[] = $grandchild;
                    }
                }
            }
        }
    }
    
    // Get all menus for parent dropdown (both 1st and 2nd level can be parents)
    $allMenusForParent = $pdo->query("SELECT id, title_tr, title_en, parent_id FROM menus ORDER BY sort_order ASC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menüler - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Menü Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Menü Ekle</a>
                <?php else: ?>
                    <a href="menus.php" class="btn btn-primary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="table-container">
                    <div style="margin-bottom: 15px; padding: 15px; background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); border-radius: 8px; color: #1976d2; border-left: 4px solid #1976d2;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                            <i class="fas fa-info-circle" style="font-size: 18px;"></i>
                            <strong style="font-size: 15px;">Menü Düzenleme İpuçları</strong>
                        </div>
                        <ul style="margin: 0; padding-left: 25px; font-size: 13px; line-height: 1.8;">
                            <li>Menü sıralamasını değiştirmek için <strong>sürükleyip bırakabilirsiniz</strong></li>
                            <li>Menü hiyerarşisini değiştirmek için menüyü <strong>düzenle</strong> butonuna tıklayın</li>
                            <li>Ana menüler (1. seviye) kalın, alt menüler (2. seviye) normal, alt-alt menüler (3. seviye) açık renkte görünür</li>
                        </ul>
                    </div>
                    <div style="margin-bottom: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
                        <button onclick="expandAllMenus()" class="btn btn-sm" style="background: #4caf50; color: white;">
                            <i class="fas fa-expand"></i> Tümünü Genişlet
                        </button>
                        <button onclick="collapseAllMenus()" class="btn btn-sm" style="background: #ff9800; color: white;">
                            <i class="fas fa-compress"></i> Tümünü Daralt
                        </button>
                        <button onclick="showMenuStats()" class="btn btn-sm" style="background: #2196f3; color: white;">
                            <i class="fas fa-chart-bar"></i> Menü İstatistikleri
                        </button>
                    </div>
                    <table style="border-collapse: collapse; width: 100%;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #1a4d7a 0%, #2c6a9e 100%); color: white;">
                                <th style="width: 40px; padding: 12px; text-align: center;"><i class="fas fa-grip-vertical"></i></th>
                                <th style="width: 50px; padding: 12px; text-align: center;">ID</th>
                                <th style="padding: 12px; min-width: 250px;">Başlık (TR)</th>
                                <th style="padding: 12px; min-width: 200px;">URL</th>
                                <th style="padding: 12px; min-width: 150px;">Üst Menü</th>
                                <th style="width: 70px; padding: 12px; text-align: center;">Sıra</th>
                                <th style="width: 100px; padding: 12px; text-align: center;">Durum</th>
                                <th style="width: 180px; padding: 12px; text-align: center;">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody id="menuSortable">
                            <?php if (empty($menusList)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 40px;">Henüz menü bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $currentParentId = null;
                                foreach ($menusList as $item): 
                                    $isParent = empty($item['parent_id']);
                                    // Check if it's 2nd level (has parent but parent is 1st level)
                                    $isSecondLevel = !empty($item['parent_id']);
                                    $isThirdLevel = false;
                                    if ($isSecondLevel) {
                                        // Check if parent is also a child (3rd level)
                                        foreach ($menusList as $checkItem) {
                                            if ($checkItem['id'] == $item['parent_id'] && !empty($checkItem['parent_id'])) {
                                                $isThirdLevel = true;
                                                $isSecondLevel = false;
                                                break;
                                            }
                                        }
                                    }
                                    
                                    $isNewGroup = $isParent && $currentParentId !== null;
                                    $currentParentId = $isParent ? $item['id'] : $currentParentId;
                                    
                                    $level = $isParent ? 1 : ($isSecondLevel ? 2 : 3);
                                ?>
                                    <?php if ($isNewGroup): ?>
                                        <tr style="background: linear-gradient(90deg, #e3f2fd 0%, transparent 100%); height: 3px;" class="sortable-separator">
                                            <td colspan="8" style="padding: 0;"></td>
                                        </tr>
                                    <?php endif; ?>
                                    <tr data-menu-id="<?php echo $item['id']; ?>" 
                                        data-parent-id="<?php echo $item['parent_id'] ?? ''; ?>" 
                                        data-level="<?php echo $level; ?>"
                                        data-has-children="<?php echo isset($childMenusByParent[$item['id']]) || isset($thirdLevelMenus[$item['id']]) ? 'true' : 'false'; ?>"
                                        class="sortable-item menu-level-<?php echo $level; ?> <?php echo $isParent ? 'menu-parent' : ($isSecondLevel ? 'menu-child' : 'menu-grandchild'); ?>"
                                        style="<?php 
                                            if ($isParent) {
                                                echo 'background: linear-gradient(90deg, #f0f7ff 0%, #ffffff 100%); border-left: 4px solid #1a4d7a; font-weight: 600;';
                                            } elseif ($isSecondLevel) {
                                                echo 'background: #ffffff; border-left: 4px solid #64b5f6;';
                                            } else {
                                                echo 'background: #fafafa; border-left: 4px solid #90caf9;';
                                            }
                                        ?>">
                                        <td style="cursor: move; text-align: center; padding: 12px; vertical-align: middle;">
                                            <i class="fas fa-grip-vertical" style="color: #999; font-size: 16px;"></i>
                                        </td>
                                        <td style="text-align: center; padding: 12px; vertical-align: middle; font-weight: 600; color: #666;">
                                            <?php echo $item['id']; ?>
                                        </td>
                                        <td style="padding: 12px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <?php if ($level > 1): ?>
                                                    <span style="color: #999; font-size: 14px;">
                                                        <?php 
                                                        if ($level == 2) {
                                                            echo '├─';
                                                        } else {
                                                            echo '└─';
                                                        }
                                                        ?>
                                                    </span>
                                                <?php endif; ?>
                                                <?php if ($isParent && (isset($childMenusByParent[$item['id']]) || isset($thirdLevelMenus[$item['id']]))): ?>
                                                    <button class="menu-toggle-btn" onclick="toggleMenuGroup(<?php echo $item['id']; ?>)" style="background: none; border: none; cursor: pointer; padding: 4px 6px; color: #1a4d7a;">
                                                        <i class="fas fa-chevron-down" id="toggle-icon-<?php echo $item['id']; ?>"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <span style="width: 20px; display: inline-block;"></span>
                                                <?php endif; ?>
                                                <span style="color: <?php echo $isParent ? '#1a4d7a' : ($isSecondLevel ? '#1976d2' : '#64b5f6'); ?>; font-size: <?php echo $isParent ? '15px' : '14px'; ?>;">
                                                    <?php echo htmlspecialchars($item['title_tr']); ?>
                                                </span>
                                                <?php if (isset($childMenusByParent[$item['id']]) || isset($thirdLevelMenus[$item['id']])): ?>
                                                    <span style="background: #e3f2fd; color: #1976d2; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 8px;">
                                                        <?php 
                                                        $childCount = (isset($childMenusByParent[$item['id']]) ? count($childMenusByParent[$item['id']]) : 0) + 
                                                                      (isset($thirdLevelMenus[$item['id']]) ? count($thirdLevelMenus[$item['id']]) : 0);
                                                        echo $childCount;
                                                        ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td style="padding: 12px; vertical-align: middle;">
                                            <code style="background: #f5f5f5; padding: 4px 8px; border-radius: 4px; font-size: 12px; color: #666;">
                                                <?php echo htmlspecialchars($item['url']); ?>
                                            </code>
                                        </td>
                                        <td style="padding: 12px; vertical-align: middle; color: #666;">
                                            <?php 
                                            if ($item['parent_id']) {
                                                // Find parent from already loaded data
                                                foreach ($menusList as $parentItem) {
                                                    if ($parentItem['id'] == $item['parent_id']) {
                                                        echo '<span style="color: #1976d2;">' . htmlspecialchars($parentItem['title_tr']) . '</span>';
                                                        break;
                                                    }
                                                }
                                            } else {
                                                echo '<span style="color: #999;">-</span>';
                                            }
                                            ?>
                                        </td>
                                        <td style="text-align: center; padding: 12px; vertical-align: middle;">
                                            <span style="background: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 20px; font-weight: 600; font-size: 13px;">
                                                <?php echo $item['sort_order']; ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center; padding: 12px; vertical-align: middle;">
                                            <span style="background: <?php echo $item['status'] === 'active' ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo $item['status'] === 'active' ? '#2e7d32' : '#c62828'; ?>; padding: 4px 10px; border-radius: 20px; font-weight: 600; font-size: 12px;">
                                                <i class="fas fa-<?php echo $item['status'] === 'active' ? 'check-circle' : 'times-circle'; ?>"></i>
                                                <?php echo $item['status'] === 'active' ? 'Aktif' : 'Pasif'; ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px; vertical-align: middle;">
                                            <div class="action-buttons-table" style="display: flex; gap: 5px; justify-content: center;">
                                                <a href="?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                                    <i class="fas fa-edit"></i> Düzenle
                                                </a>
                                                <form method="POST" style="display: inline;" onsubmit="return confirmDelete();">
                                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" name="delete" class="btn btn-sm btn-danger" style="padding: 6px 12px; font-size: 12px;">
                                                        <i class="fas fa-trash"></i> Sil
                                                    </button>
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
                    <form method="POST">
                        <div class="form-group">
                            <label>Başlık (Türkçe) *</label>
                            <input type="text" name="title_tr" value="<?php echo htmlspecialchars($menuItem['title_tr'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Başlık (English) *</label>
                            <input type="text" name="title_en" value="<?php echo htmlspecialchars($menuItem['title_en'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>URL</label>
                            <input type="text" name="url" value="<?php echo htmlspecialchars($menuItem['url'] ?? ''); ?>" placeholder="ornek.html veya https://example.com (boş bırakılırsa otomatik oluşturulur)">
                            <small style="color: #666; display: block; margin-top: 5px;">
                                <i class="fas fa-info-circle"></i> URL boş bırakılırsa, menü başlığından otomatik olarak bir sayfa oluşturulacaktır. 
                                Dış bağlantı için tam URL girin (örn: https://example.com)
                            </small>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Üst Menü</label>
                                <select name="parent_id">
                                    <option value="">Ana Menü (1. Seviye)</option>
                                    <?php 
                                    // Show all menus that can be parents (1st and 2nd level)
                                    foreach ($allMenusForParent as $parent): 
                                        if ($id && $parent['id'] == $id) continue;
                                        
                                        // Skip if this parent would create a 4th level (parent has a parent that also has a parent)
                                        $canBeParent = true;
                                        if (!empty($parent['parent_id'])) {
                                            foreach ($allMenusForParent as $checkParent) {
                                                if ($checkParent['id'] == $parent['parent_id'] && !empty($checkParent['parent_id'])) {
                                                    $canBeParent = false;
                                                    break;
                                                }
                                            }
                                        }
                                        
                                        if ($canBeParent):
                                            $level = empty($parent['parent_id']) ? 1 : 2;
                                            $indent = $level > 1 ? str_repeat('&nbsp;&nbsp;', $level - 1) . '└─ ' : '';
                                    ?>
                                        <option value="<?php echo $parent['id']; ?>" <?php echo ($menuItem['parent_id'] ?? '') == $parent['id'] ? 'selected' : ''; ?>>
                                            <?php echo $indent . htmlspecialchars($parent['title_tr']); ?>
                                        </option>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Sıra</label>
                                <input type="number" name="sort_order" value="<?php echo $menuItem['sort_order'] ?? 0; ?>" min="0">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Durum</label>
                            <select name="status">
                                <option value="active" <?php echo ($menuItem['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="inactive" <?php echo ($menuItem['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-success">Kaydet</button>
                            <a href="menus.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <?php if ($action === 'list'): ?>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        // Menu group toggle functionality
        function toggleMenuGroup(parentId) {
            const icon = document.getElementById('toggle-icon-' + parentId);
            const rows = document.querySelectorAll(`tr[data-parent-id="${parentId}"]`);
            const isExpanded = icon.classList.contains('fa-chevron-down');
            
            rows.forEach(row => {
                if (isExpanded) {
                    row.style.display = 'none';
                } else {
                    row.style.display = '';
                }
            });
            
            icon.classList.toggle('fa-chevron-down');
            icon.classList.toggle('fa-chevron-right');
        }
        
        function expandAllMenus() {
            document.querySelectorAll('.menu-toggle-btn i').forEach(icon => {
                if (icon.classList.contains('fa-chevron-right')) {
                    const parentId = icon.id.replace('toggle-icon-', '');
                    toggleMenuGroup(parentId);
                }
            });
        }
        
        function collapseAllMenus() {
            document.querySelectorAll('.menu-toggle-btn i').forEach(icon => {
                if (icon.classList.contains('fa-chevron-down')) {
                    const parentId = icon.id.replace('toggle-icon-', '');
                    toggleMenuGroup(parentId);
                }
            });
        }
        
        function showMenuStats() {
            const allItems = document.querySelectorAll('.sortable-item');
            const level1 = document.querySelectorAll('.menu-level-1').length;
            const level2 = document.querySelectorAll('.menu-level-2').length;
            const level3 = document.querySelectorAll('.menu-level-3').length;
            const activeItems = Array.from(allItems).filter(item => {
                const statusCell = item.querySelector('td:nth-child(7)');
                return statusCell && statusCell.textContent.includes('Aktif');
            }).length;
            
            const stats = {
                total: allItems.length,
                level1: level1,
                level2: level2,
                level3: level3,
                active: activeItems,
                inactive: allItems.length - activeItems
            };
            
            alert(`Menü İstatistikleri:\n\n` +
                  `Toplam Menü: ${stats.total}\n` +
                  `1. Seviye (Ana Menü): ${stats.level1}\n` +
                  `2. Seviye (Alt Menü): ${stats.level2}\n` +
                  `3. Seviye (Alt-Alt Menü): ${stats.level3}\n` +
                  `Aktif Menü: ${stats.active}\n` +
                  `Pasif Menü: ${stats.inactive}`);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const tbody = document.getElementById('menuSortable');
            if (!tbody) return;
            
            // Create Sortable instance
            const sortable = Sortable.create(tbody, {
                handle: '.fa-grip-vertical',
                animation: 200,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                filter: '.sortable-separator',
                onStart: function(evt) {
                    evt.item.style.opacity = '0.5';
                },
                onEnd: function(evt) {
                    evt.item.style.opacity = '1';
                    // Get all menu items in new order
                    const menuItems = [];
                    const rows = tbody.querySelectorAll('tr.sortable-item');
                    
                    rows.forEach((row, index) => {
                        const menuId = row.getAttribute('data-menu-id');
                        const parentId = row.getAttribute('data-parent-id') || '';
                        menuItems.push({
                            id: menuId,
                            parent_id: parentId,
                            sort_order: index
                        });
                    });
                    
                    // Send AJAX request to update sort order
                    fetch('menus.php?action=update_order', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ menus: menuItems })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-success';
                            alertDiv.style.marginTop = '15px';
                            alertDiv.innerHTML = '<i class="fas fa-check-circle"></i> Menü sıralaması başarıyla güncellendi.';
                            const pageHeader = document.querySelector('.page-header');
                            if (pageHeader && pageHeader.nextSibling) {
                                pageHeader.parentNode.insertBefore(alertDiv, pageHeader.nextSibling);
                            } else if (pageHeader) {
                                pageHeader.after(alertDiv);
                            }
                            
                            // Remove message after 3 seconds
                            setTimeout(() => {
                                alertDiv.remove();
                            }, 3000);
                            
                            // Update sort_order values in table
                            rows.forEach((row, index) => {
                                const sortCell = row.querySelector('td:nth-child(6)');
                                if (sortCell) {
                                    const span = sortCell.querySelector('span');
                                    if (span) {
                                        span.textContent = index;
                                    } else {
                                        sortCell.textContent = index;
                                    }
                                }
                            });
                        } else {
                            alert('Hata: ' + (data.message || 'Menü sıralaması güncellenemedi.'));
                            location.reload();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Bir hata oluştu. Sayfa yenilenecek.');
                        location.reload();
                    });
                }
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
        .menu-toggle-btn {
            transition: transform 0.2s ease;
        }
        .menu-toggle-btn:hover {
            transform: scale(1.2);
        }
        .menu-level-1 {
            border-top: 2px solid #e3f2fd !important;
        }
        .menu-level-2 {
            font-size: 14px;
        }
        .menu-level-3 {
            font-size: 13px;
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
    </style>
    <?php endif; ?>
</body>
</html>

