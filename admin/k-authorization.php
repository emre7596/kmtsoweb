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
    CREATE TABLE IF NOT EXISTS k_authorization_sections (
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
$columns = $pdo->query("SHOW COLUMNS FROM k_authorization_sections")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('parent_id', $columns, true)) {
    $pdo->exec("ALTER TABLE k_authorization_sections ADD COLUMN parent_id INT NULL AFTER id");
    $pdo->exec("ALTER TABLE k_authorization_sections ADD INDEX idx_parent_id (parent_id)");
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
        $sql = "SELECT id FROM k_authorization_sections WHERE slug = ?".($id ? " AND id != ?" : "");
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'update_tree') {
        header('Content-Type: application/json');
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!isset($input['nodes']) || !is_array($input['nodes'])) {
                echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
                exit;
            }
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("UPDATE k_authorization_sections SET parent_id = :parent_id, sort_order = :sort_order WHERE id = :id");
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
        $stmt = $pdo->prepare("DELETE FROM k_authorization_sections WHERE id = :id");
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
            $stmt = $pdo->prepare("UPDATE k_authorization_sections SET slug = :slug, parent_id = :parent_id, title_tr = :title_tr, title_en = :title_en, content_tr = :content_tr, content_en = :content_en, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Bölüm başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO k_authorization_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status) VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, :status)");
            $message = 'Bölüm başarıyla eklendi.';
        }

        $stmt->execute($data);
        $messageType = 'success';
        $action = 'list';
    }
}

$sectionItem = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM k_authorization_sections WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $sectionItem = $stmt->fetch();
    if (!$sectionItem) {
        $action = 'list';
    }
}

$sectionsList = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM k_authorization_sections ORDER BY sort_order ASC, id ASC");
    $sectionsList = $stmt->fetchAll();
}
$parentOptions = $pdo->query("SELECT id, title_tr FROM k_authorization_sections WHERE parent_id IS NULL ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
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
    echo '<ul class="k-cert-tree" data-parent-id="' . (int)$parentId . '">';
    foreach ($sectionsByParent[$parentId] as $item) {
        echo '<li class="k-cert-node" data-id="' . (int)$item['id'] . '">';
        echo '<div class="k-cert-node-row">';
        echo '<span class="k-cert-handle"><i class="fas fa-grip-vertical"></i></span>';
        echo '<span class="k-cert-title">' . htmlspecialchars($item['title_tr']) . '</span>';
        echo '<span class="k-cert-slug">' . htmlspecialchars($item['slug']) . '</span>';
        echo '<a class="btn btn-sm btn-primary" href="?action=edit&id=' . (int)$item['id'] . '">Düzenle</a>';
        echo '</div>';
        renderSectionTree($item['id'], $sectionsByParent);
        echo '</li>';
    }
    echo '</ul>';
}

$count = (int)$pdo->query("SELECT COUNT(*) FROM k_authorization_sections")->fetchColumn();
if ($count === 0) {
    $noticeTr = <<<HTML
<h6><strong>Değerli Üyelerimiz;</strong></h6>
<p>K Belgesi Duyuruları</p>
<p>K1 yetki belgesi almış ve alacak olan gerçek kişiler için istenen asgari kapasite şartı 25 tondur. (Bu asgari kapasite hesabı muafiyet kapsamında gerçek kişi olarak K1 yetki belgesi almış ve geçerli belgesi olanları kapsamamaktadır.)</p>
<p>K1 yetki belgesi almış tüzel kişilikler (şirketler) için 50 ton (toplam ağırlık) ve ODY-4, ODY-3 veya ÜDY-3, ÜDY4 mesleki yeterlilik belgesine sahip olmaları veya bu belgeye sahip kişileri şirket bünyelerinde istihdam etmeleri gerekmektedir.</p>
<p>K3 Asgari kapasite şartı 35 tondur.</p>
<p>K belgelerinde asgari kapasite çok önemlidir.</p>
<p>K belgesi sahipleri, K belgesi alındıktan sonra taşıt belgelerinde kayıtlı taşıtlarının kazaya uğraması, yanması, hurdaya ayrılması veya başka bir mücbir sebepten dolayı iş göremez duruma gelmesi veya taşıt satışı yapmış olmaları halinde, bu durumları değişikliğin meydana geldiği tarihten itibaren 90 gün içinde Bakanlığa (Odamıza) bildirirler. Aksi halde uyarı (para) cezası uygulanmaktadır.</p>
<p>Bahsedilen şekillerde yönetmelikteki asgari kapasitenin altına düşülmesi halinde; kapasite altına düşüldüğü tarihten itibaren, 630 gün içinde bu yönetmelikte öngörülen asgari kapasiteyi tamamlamak üzere yeterli sayıda/kapasitede taşıtı, K belgelerine kayıt ettirmek zorundadırlar. Aksi halde K belgeleri iptal olur. (Uyarı: 630 günlük kapasite altında kalınan bu süre, 5 yıllık K belgesi süresinde yalnızca bir defa kullanılabilecektir.)</p>
<p>K2, K2*(yıldızlı K2), K1*(yıldızlı K1) belgelerinde ise asgari kapasite 1 birim taşıttır. Daima bir araç her zaman bu belgelerde kayıtlı olmak zorundadır. Son kalan taşıtın satışında veya hurdaya ayrılan taşıtlarda hurdaya ayrılış tarihinden itibaren 630 gün içerisinde yeni taşıt alınarak bu belgelere eklenmediği takdirde belgeleri de iptal durumuna düşmektedir. (Uyarı: 630 günlük kapasite altında kalınan bu süre, 5 yıllık K belgesi süresinde yalnızca bir defa kullanılabilecektir.)</p>
<p>Yetki belgesi sahibinin talebi üzerine birinci derece yakınlarından birine düzenlenirken adına belge düzenlenen kişinin yönetmelikte öngörülen tüm şartları sağlar durumda olması gerekmektedir.</p>
<p>Yetki belgesi sahibinin talebi üzerine %25 oranında hisse sahibi olduğu bir tüzel kişilik adına belge düzenlenirken adına yetki belgesi düzenlenecek tüzel kişiliğin devredilecek yetki belgesi için belirtilen tüm yönetmelik şartlarını sağlar durumda olması gerekmektedir.</p>
<p>Asgari kapasite şartının kaybedilmesi ile ilgili yapılan değişiklik ile asgari kapasite kaybı sonrasında, asgari kapasitelerin kaybedildiği sürelerin toplamı 5 yıllık yetki belgesi süresi boyunca 630 takvim gününden fazla olamaz şeklinde düzeltilmiştir.</p>
<p><strong>Söz konusu yönetmelik değişikliği ve ilgili mevzuat hükümleri <a href="https://uhdgm.uab.gov.tr/" target="_blank" rel="noopener">https://uhdgm.uab.gov.tr/</a> adresinde bulunmaktadır. Üyelerimize ve yetki belgesi sahiplerine önemle duyurulur.</strong></p>
HTML;

    $feesTr = <<<HTML
<p>K Yetki Belgesi ile ilgili ücret ve dilekçelere aşağıdan ulaşabilirsiniz.</p>
<div class="k-doc-grid">
  <a class="k-doc-card" href="#"><span>K Belge Ücretleri</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>Belge Yenileme Dilekçesi</span><i class="fas fa-download"></i></a>
</div>
HTML;

    $requiredTr = <<<HTML
<p>İstenen evraklar listesine aşağıdan ulaşabilirsiniz.</p>
<div class="k-doc-grid">
  <a class="k-doc-card" href="#"><span>K1 İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K1 Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K1* İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K1* Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2 İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2 Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2* İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K2* Dilekçe</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K3 İstenen Evraklar Listesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K3 Dilekçe</span><i class="fas fa-download"></i></a>
</div>
HTML;

    $otherTr = <<<HTML
<p>Diğer evrakları aşağıdan indirebilirsiniz.</p>
<div class="k-doc-grid">
  <a class="k-doc-card" href="#"><span>K Taşıt Düşüm Dilekçesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K Taşıt Ekleme Dilekçesi</span><i class="fas fa-download"></i></a>
  <a class="k-doc-card" href="#"><span>K Taşıt Ekleme ve Düşüm Dilekçesi</span><i class="fas fa-download"></i></a>
</div>
HTML;

    $seed = [
        [
            'slug' => 'genel-bilgiler',
            'title_tr' => 'Genel Bilgiler',
            'title_en' => 'Overview',
            'content_tr' => '<p>K Yetki Belgesi süreçleri ve gerekli evraklar için bu sayfadaki bölümleri inceleyebilirsiniz.</p>',
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 1,
            'parent_id' => null
        ],
        [
            'slug' => 'ucretler-ve-dilekceler',
            'title_tr' => 'Ücret ve Dilekçeler',
            'title_en' => 'Fees and Petitions',
            'content_tr' => $feesTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 2,
            'parent_id' => null
        ],
        [
            'slug' => 'istenen-evraklar',
            'title_tr' => 'İstenen Evraklar',
            'title_en' => 'Required Documents',
            'content_tr' => $requiredTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 3,
            'parent_id' => null
        ],
        [
            'slug' => 'diger-evraklar',
            'title_tr' => 'Diğer Evraklar',
            'title_en' => 'Other Documents',
            'content_tr' => $otherTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 4,
            'parent_id' => null
        ],
        [
            'slug' => 'duyurular',
            'title_tr' => 'Duyurular ve Önemli Notlar',
            'title_en' => 'Notices and Important Notes',
            'content_tr' => $noticeTr,
            'content_en' => '<p>Content will be updated by the administration.</p>',
            'sort_order' => 5,
            'parent_id' => null
        ]
    ];
    $stmt = $pdo->prepare("
        INSERT INTO k_authorization_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (:parent_id, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");
    foreach ($seed as $row) {
        $stmt->execute($row);
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K Yetki Belgesi - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.7.0/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        .k-cert-tree {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .k-cert-node {
            margin: 6px 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #fff;
        }
        .k-cert-node-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
        }
        .k-cert-tree .k-cert-tree {
            margin: 6px 0 10px 24px;
            padding-left: 10px;
            border-left: 2px solid #e5e7eb;
        }
        .k-cert-handle {
            cursor: grab;
            color: #6b7280;
        }
        .k-cert-title {
            font-weight: 600;
            color: #111827;
        }
        .k-cert-slug {
            font-size: 12px;
            color: #6b7280;
            margin-left: auto;
            margin-right: 10px;
        }
        .k-cert-node.sortable-ghost {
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
                <h1>K Yetki Belgesi Yönetimi</h1>
                <?php if ($action === 'list'): ?>
                    <a href="?action=add" class="btn btn-primary">Yeni Bölüm Ekle</a>
                <?php else: ?>
                    <a href="k-authorization.php" class="btn btn-primary">Listeye Dön</a>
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
                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <button type="button" id="undoKCertSort" class="btn btn-secondary" disabled>
                        <i class="fas fa-undo"></i> Geri Al
                    </button>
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
                                    <td colspan="6" style="text-align: center; padding: 40px;">Henüz bölüm bulunmamaktadır.</td>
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
                            <a href="k-authorization.php" class="btn btn-danger">İptal</a>
                        </div>
                    </form>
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

        const maxDepth = 3;
        let lastNodes = null;
        let isUndoReady = false;

        function getListDepth(list) {
            let depth = 0;
            let current = list;
            while (current) {
                if (current.classList && current.classList.contains('k-cert-tree')) {
                    depth += 1;
                }
                current = current.parentElement ? current.parentElement.closest('.k-cert-tree') : null;
            }
            return depth;
        }

        function getSubtreeDepth(item) {
            let max = 1;
            item.querySelectorAll('.k-cert-tree').forEach(function(list) {
                let depth = 1;
                let current = list;
                while (current && current !== item) {
                    if (current.classList && current.classList.contains('k-cert-tree')) {
                        depth += 1;
                    }
                    current = current.parentElement;
                }
                if (depth > max) {
                    max = depth;
                }
            });
            return max;
        }

        function setUndoState(enabled) {
            const btn = document.getElementById('undoKCertSort');
            if (!btn) return;
            btn.disabled = !enabled;
            isUndoReady = enabled;
        }

        function initNestedSortable() {
            document.querySelectorAll('.k-cert-tree').forEach(function(list) {
                Sortable.create(list, {
                    group: 'k-cert-tree',
                    animation: 150,
                    handle: '.k-cert-handle',
                    ghostClass: 'sortable-ghost',
                    fallbackOnBody: true,
                    swapThreshold: 0.65,
                    onStart: function() {
                        lastNodes = buildTreeNodes();
                        setUndoState(true);
                    },
                    onMove: function(evt) {
                        const targetList = evt.to;
                        const targetDepth = getListDepth(targetList);
                        const subtreeDepth = getSubtreeDepth(evt.dragged);
                        if (targetDepth + (subtreeDepth - 1) > maxDepth) {
                            return false;
                        }
                        return true;
                    },
                    onEnd: function() {
                        updateTreeOrder();
                    }
                });
            });
        }

        function buildTreeNodes() {
            const nodes = [];
            document.querySelectorAll('.k-cert-tree').forEach(function(list) {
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
            fetch('k-authorization.php?action=update_tree', {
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

        const undoButton = document.getElementById('undoKCertSort');
        if (undoButton) {
            undoButton.addEventListener('click', function() {
                if (!isUndoReady || !lastNodes) {
                    return;
                }
                fetch('k-authorization.php?action=update_tree', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nodes: lastNodes })
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          location.reload();
                      } else {
                          alert('Geri alma başarısız: ' + (data.message || 'Bilinmeyen hata'));
                      }
                  })
                  .catch(() => {
                      alert('Geri alma sırasında hata oluştu.');
                  });
            });
        }

        initNestedSortable();
    </script>
</body>
</html>



