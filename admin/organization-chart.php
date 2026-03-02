<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$message = '';
$messageType = '';

// Handle AJAX update organization structure
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    if ($_GET['action'] === 'update_structure') {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (isset($input['structure']) && is_array($input['structure'])) {
                $pdo->beginTransaction();
                
                foreach ($input['structure'] as $item) {
                    $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = :level, sort_order = :sort_order WHERE id = :id");
                    $stmt->execute([
                        ':parent_id' => $item['parent_id'] ?? null,
                        ':level' => $item['level'] ?? 0,
                        ':sort_order' => $item['sort_order'] ?? 0,
                        ':id' => $item['id']
                    ]);
                }
                
                $pdo->commit();
                echo json_encode(['success' => true, 'message' => 'Organizasyon yapısı güncellendi']);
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
    
    if ($_GET['action'] === 'add_staff') {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (isset($input['staff_id']) && isset($input['parent_id']) && isset($input['level'])) {
                $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = :level, sort_order = 0 WHERE id = :id");
                $stmt->execute([
                    ':parent_id' => $input['parent_id'] ? (int)$input['parent_id'] : null,
                    ':level' => (int)$input['level'],
                    ':id' => (int)$input['staff_id']
                ]);
                
                // Get staff data
                $stmt = $pdo->prepare("SELECT id, name_tr, position_tr FROM staff WHERE id = :id");
                $stmt->execute([':id' => (int)$input['staff_id']]);
                $staff = $stmt->fetch(PDO::FETCH_ASSOC);
                
                echo json_encode(['success' => true, 'message' => 'Personel eklendi', 'staff' => $staff]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    if ($_GET['action'] === 'remove_staff') {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (isset($input['staff_id'])) {
                $staffId = (int)$input['staff_id'];
                
                $pdo->beginTransaction();
                
                // Get the staff's parent_id before removing
                $stmt = $pdo->prepare("SELECT parent_id FROM staff WHERE id = :id");
                $stmt->execute([':id' => $staffId]);
                $staff = $stmt->fetch(PDO::FETCH_ASSOC);
                $oldParentId = $staff['parent_id'] ?? null;
                
                // Remove from chart (set parent_id to null and level to 0)
                $stmt = $pdo->prepare("UPDATE staff SET parent_id = NULL, level = 0 WHERE id = :id");
                $stmt->execute([':id' => $staffId]);
                
                // Also remove all children (set their parent_id to null and level to 0)
                // This ensures the entire subtree is removed from the chart
                $stmt = $pdo->prepare("UPDATE staff SET parent_id = NULL, level = 0 WHERE parent_id = :id");
                $stmt->execute([':id' => $staffId]);
                
                $pdo->commit();
                
                echo json_encode(['success' => true, 'message' => 'Personel şemadan çıkarıldı']);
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
    
    if ($_GET['action'] === 'reset_structure') {
        try {
            $pdo->exec("UPDATE staff SET parent_id = NULL, level = 0");
            echo json_encode(['success' => true, 'message' => 'Organizasyon yapısı sıfırlandı']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
}

// Get all staff members
$stmt = $pdo->prepare("
    SELECT id, name_tr, name_en, position_tr, position_en, 
           department_tr, department_en, parent_id, level,
           image_url, sort_order, status
    FROM staff 
    WHERE status = 'active'
    ORDER BY sort_order ASC, id ASC
");
$stmt->execute();
$allStaff = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build hierarchical tree
function buildStaffTree($staff, $parentId = null) {
    $tree = [];
    foreach ($staff as $member) {
        $memberParentId = $member['parent_id'] ?? null;
        if (($memberParentId === null && $parentId === null) || 
            ($memberParentId !== null && $parentId !== null && (int)$memberParentId === (int)$parentId)) {
            $member['children'] = buildStaffTree($staff, $member['id']);
            $tree[] = $member;
        }
    }
    return $tree;
}

$staffTree = buildStaffTree($allStaff);

// Get staff not in organization chart (for sidebar)
// Staff is NOT in chart if parent_id is NULL (not assigned to any parent in the chart)
$notInChart = [];
foreach ($allStaff as $staff) {
    $parentId = $staff['parent_id'] ?? null;
    // If parent_id is null or empty, staff is not in chart
    if ($parentId === null || $parentId === '' || $parentId === 0) {
        $notInChart[] = $staff;
    }
}

// Get all staff in chart for parent selection dropdown
$stmt = $pdo->query("SELECT id, name_tr, position_tr, level FROM staff WHERE status = 'active' AND parent_id IS NOT NULL ORDER BY level ASC, sort_order ASC");
$staffInChart = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizasyon Şeması Yönetimi - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <style>
        .org-chart-admin {
            display: flex;
            gap: 20px;
            height: calc(100vh - 200px);
        }
        
        /* Left Sidebar - Staff List */
        .staff-sidebar {
            width: 300px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 20px;
            overflow-y: auto;
        }
        
        .staff-sidebar h3 {
            margin: 0 0 15px 0;
            color: var(--primary);
            font-size: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
        }
        
        .staff-item {
            background: #f5f5f5;
            border: 2px dashed #ccc;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 10px;
            cursor: move;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .staff-item:hover {
            background: #e8f4fd;
            border-color: var(--primary);
            transform: translateX(5px);
        }
        
        .staff-item.dragging {
            opacity: 0.5;
        }
        
        .staff-item-image {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            background: #ddd;
        }
        
        .staff-item-info {
            flex: 1;
        }
        
        .staff-item-name {
            font-weight: 600;
            font-size: 14px;
            color: #333;
            margin-bottom: 2px;
        }
        
        .staff-item-position {
            font-size: 12px;
            color: #666;
        }
        
        .staff-item i {
            color: #999;
        }
        
        /* Right Side - Organization Chart Canvas */
        .org-chart-canvas {
            flex: 1;
            background: #f5f5f5;
            background-image: radial-gradient(circle, #ddd 1px, transparent 1px);
            background-size: 20px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 30px;
            overflow: auto;
            position: relative;
        }
        
        .org-chart-canvas h3 {
            margin: 0 0 20px 0;
            color: var(--primary);
            font-size: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
        }
        
        .org-tree-container {
            min-height: 500px;
            position: relative;
        }
        
        /* Organization Chart Nodes */
        .org-node {
            position: relative;
            display: inline-block;
            margin: 10px;
            vertical-align: top;
        }
        
        .org-card {
            background: white;
            border: 2px solid #333;
            border-radius: 4px;
            padding: 15px 20px;
            text-align: center;
            width: 220px;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            cursor: move;
            transition: all 0.3s;
            position: relative;
            z-index: 10;
        }
        
        .org-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            border-color: #000;
        }
        
        .org-card.dragging {
            opacity: 0.5;
        }
        
        /* Level 0 - Black background (top level) */
        .org-card.level-0 {
            background: #000;
            color: white;
            border-color: #000;
            width: 280px;
            min-height: 120px;
            border-width: 3px;
        }
        
        .org-card.level-0 .org-card-position,
        .org-card.level-0 .org-card-name {
            color: white;
        }
        
        /* Level 1 - Orange background */
        .org-card.level-1 {
            background: #ff9800;
            color: #000;
            border-color: #ff9800;
            width: 240px;
            min-height: 110px;
        }
        
        .org-card.level-1 .org-card-position,
        .org-card.level-1 .org-card-name {
            color: #000;
            font-weight: 700;
        }
        
        /* Level 2+ - White background */
        .org-card.level-2,
        .org-card.level-3,
        .org-card.level-4,
        .org-card.level-5 {
            background: white;
            border-color: #333;
        }
        
        .org-card-position {
            font-size: 13px;
            color: #000;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.4;
            min-height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .org-card-name {
            font-size: 14px;
            color: #000;
            font-weight: 600;
            line-height: 1.4;
        }
        
        .org-card.level-0 .org-card-position {
            font-size: 16px;
            font-weight: 800;
        }
        
        .org-card.level-0 .org-card-name {
            font-size: 15px;
            font-weight: 700;
        }
        
        .org-card.level-1 .org-card-position {
            font-size: 14px;
        }
        
        .org-card.level-1 .org-card-name {
            font-size: 13px;
        }
        
        .org-card-remove {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            background: #f44336;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 20;
            pointer-events: auto;
        }
        
        .org-card:hover .org-card-remove {
            opacity: 1;
        }
        
        .org-card-remove:hover {
            background: #d32f2f;
            transform: scale(1.1);
        }
        
        .org-card {
            pointer-events: auto;
        }
        
        /* Children Container */
        .org-children {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 80px;
            position: relative;
            padding-top: 0;
            min-height: 100px;
        }
        
        .org-children.multiple-siblings::before {
            content: '';
            position: absolute;
            top: -60px;
            left: 0;
            right: 0;
            height: 4px;
            background: #333;
            z-index: 1;
        }
        
        .org-children.multiple-siblings .org-node::before {
            content: '';
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 60px;
            background: #333;
            z-index: 1;
        }
        
        .org-node.has-children::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 60px;
            background: #333;
            z-index: 1;
        }
        
        .org-node:not(.has-children)::after {
            display: none;
        }
        
        /* Drop Zone */
        .drop-zone {
            border: 2px dashed #ccc;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            color: #999;
            margin: 20px 0;
            transition: all 0.3s;
        }
        
        .drop-zone.drag-over {
            border-color: var(--primary);
            background: #e8f4fd;
            color: var(--primary);
        }
        
        .drop-zone.empty {
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Action Buttons */
        .org-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: #1a4d7a;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        /* Sortable Ghost */
        .sortable-ghost {
            opacity: 0.4;
        }
        
        .sortable-chosen {
            cursor: move;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ccc;
        }
        
        .empty-state p {
            font-size: 16px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Organizasyon Şeması Yönetimi</h1>
                <p>Sürükle-bırak ile organizasyon yapısını düzenleyin</p>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>" style="margin-bottom: 20px;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="org-chart-admin">
                <!-- Left Sidebar - Available Staff -->
                <div class="staff-sidebar">
                    <h3><i class="fas fa-users"></i> Personel Listesi</h3>
                    <?php 
                    // Show all staff if notInChart is empty but allStaff has items (for debugging)
                    $staffToShow = !empty($notInChart) ? $notInChart : (empty($allStaff) ? [] : $allStaff);
                    ?>
                    <?php if (empty($staffToShow)): ?>
                        <div class="empty-state">
                            <i class="fas fa-check-circle"></i>
                            <p>Tüm personeller organizasyon şemasında</p>
                        </div>
                    <?php else: ?>
                        <div id="staffList">
                            <?php foreach ($notInChart as $staff): 
                                // Get parent info if exists in staff table
                                $parentId = $staff['parent_id'] ?? null;
                                $parentName = '';
                                if ($parentId) {
                                    $stmt = $pdo->prepare("SELECT name_tr, position_tr, level FROM staff WHERE id = :id");
                                    $stmt->execute([':id' => $parentId]);
                                    $parent = $stmt->fetch(PDO::FETCH_ASSOC);
                                    if ($parent) {
                                        $parentName = $parent['name_tr'] . ' - ' . $parent['position_tr'];
                                        $parentLevel = $parent['level'];
                                    }
                                }
                            ?>
                                <div class="staff-item" 
                                     draggable="true" 
                                     data-staff-id="<?php echo $staff['id']; ?>"
                                     data-staff-name="<?php echo htmlspecialchars($staff['name_tr']); ?>"
                                     data-staff-position="<?php echo htmlspecialchars($staff['position_tr']); ?>"
                                     data-parent-id="<?php echo $parentId ? $parentId : ''; ?>"
                                     data-level="<?php echo $staff['level'] ?? 0; ?>">
                                    <i class="fas fa-grip-vertical"></i>
                                    <?php if ($staff['image_url']): ?>
                                        <img src="../<?php echo htmlspecialchars($staff['image_url']); ?>" 
                                             alt="" 
                                             class="staff-item-image"
                                             onerror="this.style.display='none'">
                                    <?php else: ?>
                                        <div class="staff-item-image"></div>
                                    <?php endif; ?>
                                    <div class="staff-item-info">
                                        <div class="staff-item-name"><?php echo htmlspecialchars($staff['name_tr']); ?></div>
                                        <div class="staff-item-position"><?php echo htmlspecialchars($staff['position_tr']); ?></div>
                                        <?php if ($parentName): ?>
                                            <div class="staff-item-parent" style="font-size: 11px; color: #999; margin-top: 2px;">
                                                <i class="fas fa-arrow-up"></i> <?php echo htmlspecialchars($parentName); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Right Side - Organization Chart -->
                <div class="org-chart-canvas">
                    <h3><i class="fas fa-sitemap"></i> Organizasyon Şeması</h3>
                    
                    <div class="org-tree-container" id="orgTreeContainer">
                        <?php if (empty($staffTree)): ?>
                            <div class="drop-zone empty" id="emptyDropZone">
                                <div>
                                    <i class="fas fa-sitemap" style="font-size: 48px; margin-bottom: 15px; color: #ccc;"></i>
                                    <p>Organizasyon şeması boş</p>
                                    <p style="font-size: 14px; margin-top: 10px;">Sol taraftan personel sürükleyip buraya bırakın</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="org-tree" id="orgTree">
                                <?php
                                function renderOrgTree($tree, $level = 0, $isSiblingGroup = false) {
                                    if (empty($tree)) return;
                                    
                                    $levelClass = 'level-' . $level;
                                    $isMultipleSiblings = count($tree) > 1;
                                    
                                    if ($isSiblingGroup || $isMultipleSiblings) {
                                        $containerClass = $isMultipleSiblings ? 'org-children multiple-siblings' : 'org-children single-sibling';
                                        ?>
                                        <div class="<?php echo $containerClass; ?>" data-level="<?php echo $level; ?>">
                                            <?php foreach ($tree as $member): ?>
                                                <div class="org-node <?php echo $levelClass; ?> <?php echo !empty($member['children']) ? 'has-children' : ''; ?>" 
                                                     data-staff-id="<?php echo $member['id']; ?>"
                                                     data-level="<?php echo $level; ?>">
                                                    <div class="org-card <?php echo $levelClass; ?>">
                                                        <span class="org-card-remove" onclick="event.stopPropagation(); removeFromChart(<?php echo $member['id']; ?>); return false;">
                                                            <i class="fas fa-times"></i>
                                                        </span>
                                                        <div class="org-card-position"><?php echo htmlspecialchars($member['position_tr']); ?></div>
                                                        <div class="org-card-name"><?php echo htmlspecialchars($member['name_tr']); ?></div>
                                                    </div>
                                                    
                                                    <?php if (!empty($member['children'])): ?>
                                                        <?php renderOrgTree($member['children'], $level + 1, true); ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php
                                    } else {
                                        $member = $tree[0];
                                        ?>
                                        <div class="org-node <?php echo $levelClass; ?> <?php echo !empty($member['children']) ? 'has-children' : ''; ?>" 
                                             data-staff-id="<?php echo $member['id']; ?>"
                                             data-level="<?php echo $level; ?>">
                                        <div class="org-card <?php echo $levelClass; ?>">
                                            <span class="org-card-remove" onclick="event.stopPropagation(); removeFromChart(<?php echo $member['id']; ?>); return false;">
                                                <i class="fas fa-times"></i>
                                            </span>
                                                <div class="org-card-position"><?php echo htmlspecialchars($member['position_tr']); ?></div>
                                                <div class="org-card-name"><?php echo htmlspecialchars($member['name_tr']); ?></div>
                                            </div>
                                            
                                            <?php if (!empty($member['children'])): ?>
                                                <?php renderOrgTree($member['children'], $level + 1, true); ?>
                                            <?php endif; ?>
                                        </div>
                                        <?php
                                    }
                                }
                                
                                renderOrgTree($staffTree);
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="org-actions">
                        <button class="btn btn-secondary" onclick="resetChart()">
                            <i class="fas fa-undo"></i> Sıfırla
                        </button>
                        <button class="btn btn-primary" onclick="saveChart()">
                            <i class="fas fa-save"></i> Kaydet
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Modal for adding staff with level selection -->
    <div id="addStaffModal" class="add-staff-modal" onclick="closeAddStaffModal(event)">
        <div class="add-staff-modal-content" onclick="event.stopPropagation()">
            <div class="add-staff-modal-header">
                <h3><i class="fas fa-user-plus"></i> Personel Ekle</h3>
            </div>
            <div class="add-staff-modal-body">
                <div class="form-group">
                    <label>Personel:</label>
                    <input type="text" id="modalStaffName" readonly style="background: #f5f5f5;">
                </div>
                <div class="form-group">
                    <label>Üst Yönetici:</label>
                    <select id="modalParentId">
                        <option value="">-- Üst Yönetici Yok (En Üst Seviye) --</option>
                        <?php foreach ($staffInChart as $s): ?>
                            <option value="<?php echo $s['id']; ?>" data-level="<?php echo $s['level']; ?>">
                                <?php echo htmlspecialchars($s['name_tr'] . ' - ' . $s['position_tr']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small style="color: #666; display: block; margin-top: 5px;">Üst yönetici seçildiğinde seviye otomatik belirlenir.</small>
                </div>
                <div class="form-group">
                    <label>Seviye:</label>
                    <input type="number" id="modalLevel" min="0" value="0" readonly style="background: #f5f5f5;">
                    <small style="color: #666; display: block; margin-top: 5px;">Seviye, üst yöneticiye göre otomatik hesaplanır.</small>
                </div>
            </div>
            <div class="add-staff-modal-footer">
                <button class="btn-modal btn-modal-secondary" onclick="closeAddStaffModal()">İptal</button>
                <button class="btn-modal btn-modal-primary" onclick="confirmAddStaff()">Ekle</button>
            </div>
        </div>
    </div>
    
    <script>
        let orgStructure = {};
        let currentStaffToAdd = null;
        
        // Initialize drag and drop
        document.addEventListener('DOMContentLoaded', function() {
            // Update level when parent changes in modal
            const parentSelect = document.getElementById('modalParentId');
            if (parentSelect) {
                parentSelect.addEventListener('change', updateLevelFromParent);
            }
            // Make staff items draggable
            const staffItems = document.querySelectorAll('.staff-item');
            staffItems.forEach(item => {
                item.addEventListener('dragstart', handleDragStart);
                item.addEventListener('dragend', handleDragEnd);
            });
            
            // Make organization chart droppable and sortable
            const orgTree = document.getElementById('orgTree');
            const emptyDropZone = document.getElementById('emptyDropZone');
            
            if (orgTree) {
                setupOrgTreeSortable(orgTree);
            }
            
            if (emptyDropZone) {
                emptyDropZone.addEventListener('dragover', handleDragOver);
                emptyDropZone.addEventListener('drop', handleDrop);
                emptyDropZone.addEventListener('dragleave', function(e) {
                    e.currentTarget.classList.remove('drag-over');
                });
            }
            
            // Make org-tree container droppable
            const orgTreeContainer = document.getElementById('orgTreeContainer');
            if (orgTreeContainer) {
                orgTreeContainer.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                });
            }
            
            // Build initial structure
            buildStructure();
        });
        
        function handleDragStart(e) {
            const staffItem = e.target.closest('.staff-item');
            if (!staffItem) return;
            
            const staffId = staffItem.getAttribute('data-staff-id');
            if (!staffId) return;
            
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', staffId);
            e.dataTransfer.setData('staff-id', staffId);
            staffItem.classList.add('dragging');
        }
        
        function handleDragEnd(e) {
            const staffItem = e.target.closest('.staff-item');
            if (staffItem) {
                staffItem.classList.remove('dragging');
            }
        }
        
        function handleDragOver(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            e.currentTarget.classList.add('drag-over');
        }
        
        function handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('drag-over');
            
            const staffId = e.dataTransfer.getData('text/plain') || e.dataTransfer.getData('staff-id');
            if (!staffId || !staffId.trim()) return;
            
            // Clean staffId - remove any HTML content
            const cleanStaffId = staffId.trim().replace(/[^0-9]/g, '');
            if (!cleanStaffId) return;
            
            // Check if this is from sidebar (staff-item)
            const staffItem = document.querySelector(`.staff-item[data-staff-id="${cleanStaffId}"]`);
            
            if (staffItem) {
                // Show modal for level selection
                const staffName = staffItem.getAttribute('data-staff-name');
                const staffPosition = staffItem.getAttribute('data-staff-position');
                const parentId = staffItem.getAttribute('data-parent-id') || null;
                const level = parseInt(staffItem.getAttribute('data-level') || 0);
                
                showAddStaffModal(cleanStaffId, staffName, staffPosition, parentId, level);
            }
        }
        
        function showAddStaffModal(staffId, staffName, staffPosition, parentId, level) {
            currentStaffToAdd = {
                id: staffId,
                name: staffName,
                position: staffPosition,
                parentId: parentId,
                level: level
            };
            
            document.getElementById('modalStaffName').value = staffName + ' - ' + staffPosition;
            document.getElementById('modalParentId').value = parentId || '';
            updateLevelFromParent();
            document.getElementById('addStaffModal').classList.add('show');
        }
        
        function closeAddStaffModal(event) {
            if (!event || event.target.id === 'addStaffModal') {
                document.getElementById('addStaffModal').classList.remove('show');
                currentStaffToAdd = null;
            }
        }
        
        function updateLevelFromParent() {
            const parentSelect = document.getElementById('modalParentId');
            const levelInput = document.getElementById('modalLevel');
            const selectedOption = parentSelect.options[parentSelect.selectedIndex];
            
            if (selectedOption.value) {
                const parentLevel = parseInt(selectedOption.getAttribute('data-level') || 0);
                levelInput.value = parentLevel + 1;
            } else {
                levelInput.value = 0;
            }
        }
        
        function confirmAddStaff() {
            if (!currentStaffToAdd) return;
            
            const parentId = document.getElementById('modalParentId').value;
            const level = parseInt(document.getElementById('modalLevel').value || 0);
            
            addToChart(currentStaffToAdd.id, parentId || null, level);
            closeAddStaffModal();
        }
        
        // Update level when parent changes
        document.addEventListener('DOMContentLoaded', function() {
            const parentSelect = document.getElementById('modalParentId');
            if (parentSelect) {
                parentSelect.addEventListener('change', updateLevelFromParent);
            }
        });
        
        function setupOrgTreeSortable(container) {
            // Setup sortable for each level
            const childrenContainers = container.querySelectorAll('.org-children');
            childrenContainers.forEach(childrenContainer => {
                const containerLevel = parseInt(childrenContainer.getAttribute('data-level') || 0);
                
                new Sortable(childrenContainer, {
                    group: 'org-chart',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    onEnd: function(evt) {
                        // Update levels when items are moved
                        const movedNode = evt.item;
                        const newParent = movedNode.closest('.org-children');
                        const newParentLevel = newParent ? parseInt(newParent.getAttribute('data-level') || 0) : -1;
                        const newLevel = newParentLevel + 1;
                        
                        // Update the moved node's level
                        movedNode.setAttribute('data-level', newLevel);
                        const movedCard = movedNode.querySelector('.org-card');
                        if (movedCard) {
                            movedCard.className = movedCard.className.replace(/level-\d+/, 'level-' + newLevel);
                        }
                        
                        // Update all children's levels recursively
                        function updateChildrenLevels(node, parentLevel) {
                            const childLevel = parentLevel + 1;
                            const childCard = node.querySelector('.org-card');
                            if (childCard) {
                                childCard.className = childCard.className.replace(/level-\d+/, 'level-' + childLevel);
                            }
                            
                            const children = node.querySelectorAll(':scope > .org-children > .org-node');
                            children.forEach(child => {
                                child.setAttribute('data-level', childLevel);
                                updateChildrenLevels(child, childLevel);
                            });
                        }
                        
                        updateChildrenLevels(movedNode, newLevel);
                        
                        buildStructure();
                    }
                });
            });
            
            // Make cards droppable
            const cards = container.querySelectorAll('.org-card');
            cards.forEach(card => {
                card.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                    this.style.borderColor = '#1a4d7a';
                });
                
                card.addEventListener('dragleave', function(e) {
                    this.style.borderColor = '';
                });
                
                card.addEventListener('drop', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.style.borderColor = '';
                    
                    let staffId = e.dataTransfer.getData('text/plain') || e.dataTransfer.getData('staff-id');
                    if (!staffId || !staffId.trim()) return;
                    
                    // Clean staffId - remove any HTML content
                    staffId = staffId.trim().replace(/[^0-9]/g, '');
                    if (!staffId) return;
                    
                    const node = this.closest('.org-node');
                    const parentId = node ? node.getAttribute('data-staff-id') : null;
                    const parentLevel = node ? parseInt(node.getAttribute('data-level') || 0) : -1;
                    const level = parentLevel + 1; // Child level is parent level + 1
                    
                    // Check if this is from sidebar (staff-item) or already in chart
                    const staffItem = document.querySelector(`.staff-item[data-staff-id="${staffId}"]`);
                    if (staffItem) {
                        addToChart(staffId, parentId, level);
                    }
                });
            });
        }
        
        function addToChart(staffId, parentId, level) {
            if (!staffId) {
                console.error('Staff ID is missing');
                return;
            }
            
            // Ensure staffId is a number
            staffId = parseInt(staffId);
            if (isNaN(staffId)) {
                console.error('Invalid Staff ID:', staffId);
                return;
            }
            
            // Ensure level is a number
            level = parseInt(level) || 0;
            
            // Ensure parentId is a number or null
            parentId = parentId ? parseInt(parentId) : null;
            if (parentId !== null && isNaN(parentId)) {
                parentId = null;
            }
            
            console.log('Adding staff to chart:', { staffId, parentId, level });
            
            fetch('organization-chart.php?action=add_staff', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    staff_id: staffId,
                    parent_id: parentId,
                    level: level
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Response:', data);
                if (data.success) {
                    // Reload page to show updated structure
                    location.reload();
                } else {
                    alert('Hata: ' + (data.message || 'Bilinmeyen hata'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Bir hata oluştu: ' + error.message);
            });
        }
        
        function removeFromChart(staffId) {
            if (!staffId) {
                console.error('Staff ID is missing');
                return;
            }
            
            if (confirm('Bu personeli organizasyon şemasından çıkarmak istediğinize emin misiniz? Alt personelleri de çıkarılacak.')) {
                console.log('Removing staff from chart:', staffId);
                
                fetch('organization-chart.php?action=remove_staff', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        staff_id: parseInt(staffId)
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response:', data);
                    if (data.success) {
                        // Reload page to show updated structure
                        location.reload();
                    } else {
                        alert('Hata: ' + (data.message || 'Bilinmeyen hata'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Bir hata oluştu: ' + error.message);
                });
            }
        }
        
        function buildStructure() {
            orgStructure = {};
            const orgTree = document.getElementById('orgTree');
            if (!orgTree) return;
            
            function traverse(node, parentId = null, level = 0, sortOrder = 0) {
                const staffId = node.dataset.staffId;
                if (!staffId) return;
                
                orgStructure[staffId] = {
                    id: parseInt(staffId),
                    parent_id: parentId ? parseInt(parentId) : null,
                    level: level,
                    sort_order: sortOrder
                };
                
                // Get direct children (siblings at same level)
                const childrenContainer = node.querySelector(':scope > .org-children');
                if (childrenContainer) {
                    const children = childrenContainer.querySelectorAll(':scope > .org-node');
                    children.forEach((child, index) => {
                        traverse(child, staffId, level + 1, index);
                    });
                }
            }
            
            // Find root nodes (top level)
            const rootNodes = [];
            const directRootNodes = orgTree.querySelectorAll(':scope > .org-node');
            directRootNodes.forEach(node => rootNodes.push(node));
            
            const rootChildren = orgTree.querySelector(':scope > .org-children');
            if (rootChildren) {
                const rootChildrenNodes = rootChildren.querySelectorAll(':scope > .org-node');
                rootChildrenNodes.forEach(node => rootNodes.push(node));
            }
            
            rootNodes.forEach((node, index) => {
                traverse(node, null, 0, index);
            });
        }
        
        function saveChart() {
            buildStructure();
            
            const structure = Object.values(orgStructure);
            
            fetch('organization-chart.php?action=update_structure', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ structure: structure })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Organizasyon yapısı başarıyla kaydedildi!');
                    location.reload();
                } else {
                    alert('Hata: ' + data.message);
                }
            })
            .catch(error => {
                alert('Bir hata oluştu: ' + error);
            });
        }
        
        function resetChart() {
            if (confirm('Organizasyon şemasını sıfırlamak istediğinize emin misiniz? Tüm yapı silinecek.')) {
                if (confirm('Bu işlem geri alınamaz. Devam etmek istiyor musunuz?')) {
                    // Clear all parent_id and level
                    fetch('organization-chart.php?action=reset_structure', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({})
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Hata: ' + data.message);
                        }
                    });
                }
            }
        }
    </script>
</body>
</html>

