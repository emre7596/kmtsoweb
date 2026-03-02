<?php
$pageTitle = "Haberler";
include 'includes/page-header.php';

require_once 'config/config.php';
require_once 'config/database.php';
$pdo = getDBConnection();
$currentLang = getLanguage();

$searchQuery = trim($_GET['q'] ?? '');
$order = strtolower($_GET['order'] ?? 'desc');
$order = in_array($order, ['asc', 'desc'], true) ? $order : 'desc';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Check if news_images table exists
$tableExists = false;
try {
    $checkStmt = $pdo->query("SHOW TABLES LIKE 'news_images'");
    $tableExists = $checkStmt->rowCount() > 0;
} catch (Exception $e) {
    $tableExists = false;
}

// Build search clause
$where = " WHERE n.status = 'active'";
$langFilter = $currentLang === 'en'
    ? " AND (n.title_en <> '' OR n.summary_en <> '' OR n.content_en <> '')"
    : '';
$where .= $langFilter;
$params = [];
if ($searchQuery !== '') {
    $where .= " AND (n.title_{$currentLang} LIKE :q1 OR n.summary_{$currentLang} LIKE :q2 OR n.content_{$currentLang} LIKE :q3)";
    $params[':q1'] = '%' . $searchQuery . '%';
    $params[':q2'] = '%' . $searchQuery . '%';
    $params[':q3'] = '%' . $searchQuery . '%';
}

if ($tableExists) {
    $stmt = $pdo->prepare("
        SELECT n.id, n.title_$currentLang as title, n.content_$currentLang as content, n.summary_$currentLang as summary, 
               n.image_url, n.author, n.views, n.created_at,
               COALESCE(cover_img.image_url, n.image_url) as cover_image
        FROM news n
        LEFT JOIN news_images cover_img ON n.id = cover_img.news_id AND cover_img.is_cover = 1
        {$where}
        ORDER BY n.created_at " . strtoupper($order) . " 
        LIMIT :limit OFFSET :offset
    ");
} else {
    // Fallback to old image_url if table doesn't exist
    $stmt = $pdo->prepare("
        SELECT id, title_$currentLang as title, content_$currentLang as content, summary_$currentLang as summary, 
               image_url, author, views, created_at,
               image_url as cover_image
        FROM news 
        WHERE status = 'active' " . ($currentLang === 'en' ? " AND (title_en <> '' OR summary_en <> '' OR content_en <> '')" : "") . "
        " . ($searchQuery !== '' ? " AND (title_{$currentLang} LIKE :q1 OR summary_{$currentLang} LIKE :q2 OR content_{$currentLang} LIKE :q3)" : "") . "
        ORDER BY created_at " . strtoupper($order) . " 
        LIMIT :limit OFFSET :offset
    ");
}
if ($searchQuery !== '') {
    $stmt->bindValue(':q1', $params[':q1']);
    $stmt->bindValue(':q2', $params[':q2']);
    $stmt->bindValue(':q3', $params[':q3']);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$news = $stmt->fetchAll();

// Get total count
$countSql = "SELECT COUNT(*) FROM news WHERE status = 'active'";
if ($currentLang === 'en') {
    $countSql .= " AND (title_en <> '' OR summary_en <> '' OR content_en <> '')";
}
$countParams = [];
if ($searchQuery !== '') {
    $countSql .= " AND (title_{$currentLang} LIKE :q1 OR summary_{$currentLang} LIKE :q2 OR content_{$currentLang} LIKE :q3)";
    $countParams[':q1'] = '%' . $searchQuery . '%';
    $countParams[':q2'] = '%' . $searchQuery . '%';
    $countParams[':q3'] = '%' . $searchQuery . '%';
}
$totalStmt = $pdo->prepare($countSql);
$totalStmt->execute($countParams);
$totalNews = (int)$totalStmt->fetchColumn();
$totalPages = ceil($totalNews / $perPage);

include 'includes/header.php';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; background: var(--bg-light);">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 24px; font-weight: 800; text-align: center;">
                <?php echo htmlspecialchars($pageTitle); ?>
            </h1>
            
            <form method="GET" action="" style="display: grid; grid-template-columns: 1fr auto; gap: 12px; background: #fff; padding: 16px; border-radius: 14px; border: 1px solid #eef2f6; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="q" placeholder="<?php echo htmlspecialchars($currentLang === 'tr' ? 'Haber ara...' : 'Search news...'); ?>" value="<?php echo htmlspecialchars($searchQuery); ?>" style="flex: 1; padding: 10px 12px; border: 1px solid #d9e1ea; border-radius: 10px; font-size: 14px;">
                    <button type="submit" style="padding: 10px 14px; border: none; border-radius: 10px; background: var(--primary-color); color: #fff; font-weight: 600; cursor: pointer;">
                        <?php echo htmlspecialchars($currentLang === 'tr' ? 'Ara' : 'Search'); ?>
                    </button>
                </div>
                <div>
                    <select name="order" onchange="this.form.submit()" style="padding: 10px 12px; border: 1px solid #d9e1ea; border-radius: 10px; font-size: 14px; background: #fff; min-width: 180px;">
                        <option value="desc" <?php echo $order === 'desc' ? 'selected' : ''; ?>><?php echo htmlspecialchars($currentLang === 'tr' ? 'Tarihe göre: Yeni → Eski' : 'Date: New → Old'); ?></option>
                        <option value="asc" <?php echo $order === 'asc' ? 'selected' : ''; ?>><?php echo htmlspecialchars($currentLang === 'tr' ? 'Tarihe göre: Eski → Yeni' : 'Date: Old → New'); ?></option>
                    </select>
                </div>
            </form>
            
            <?php if (empty($news)): ?>
                <div style="background: white; padding: 60px; border-radius: 16px; box-shadow: var(--shadow-md); text-align: center;">
                    <p style="font-size: 18px; color: var(--text-light);">Henüz haber bulunmamaktadır.</p>
                </div>
            <?php else: ?>
                <div class="news-grid" style="margin-bottom: 40px;">
                    <?php foreach ($news as $item): ?>
                        <div class="news-item">
                            <?php 
                            $coverImage = $item['cover_image'] ?? $item['image_url'] ?? '';
                            $detailUrl = 'haber-detay.php?id=' . (int)$item['id'];
                            if ($coverImage): 
                                // Make sure URL is absolute
                                if (strpos($coverImage, 'http') === false && strpos($coverImage, 'data:') === false) {
                                    if (strpos($coverImage, 'uploads/') === 0) {
                                        $coverImage = SITE_URL . '/' . $coverImage;
                                    } elseif (strpos($coverImage, '/') !== 0) {
                                        $coverImage = SITE_URL . '/' . $coverImage;
                                    } else {
                                        $coverImage = SITE_URL . $coverImage;
                                    }
                                }
                            ?>
                                <a href="<?php echo htmlspecialchars($detailUrl); ?>" aria-label="<?php echo htmlspecialchars($item['title']); ?>">
                                    <img src="<?php echo htmlspecialchars($coverImage); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" style="width: 100%; height: 220px; object-fit: cover; border-radius: 8px 8px 0 0;" onerror="console.error('Image load error for: <?php echo htmlspecialchars($coverImage); ?>'); this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22220%22%3E%3Crect fill=%22%23e0e0e0%22 width=%22400%22 height=%22220%22/%3E%3Ctext fill=%22%23999%22 font-family=%22Arial%22 font-size=%2214%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22%3EResim Yok%3C/text%3E%3C/svg%3E';">
                                </a>
                            <?php else: ?>
                                <a href="<?php echo htmlspecialchars($detailUrl); ?>" aria-label="<?php echo htmlspecialchars($item['title']); ?>">
                                    <div style="width: 100%; height: 220px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; border-radius: 8px 8px 0 0;">
                                        <i class="fas fa-image" style="font-size: 48px; color: rgba(255,255,255,0.5);"></i>
                                    </div>
                                </a>
                            <?php endif; ?>
                            <div class="news-item-content">
                                <h3>
                                    <a href="<?php echo htmlspecialchars($detailUrl); ?>" style="color: inherit; text-decoration: none;">
                                        <?php echo htmlspecialchars($item['title']); ?>
                                    </a>
                                </h3>
                                <p><?php echo htmlspecialchars($item['summary'] ?: mb_substr(strip_tags($item['content']), 0, 150) . '...'); ?></p>
                                <div class="news-item-date">
                                    <i class="far fa-calendar"></i>
                                    <?php echo date('d.m.Y', strtotime($item['created_at'])); ?>
                                    <?php if ($item['author']): ?>
                                        <span style="margin-left: 15px;">
                                            <i class="far fa-user"></i> <?php echo htmlspecialchars($item['author']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <a href="<?php echo htmlspecialchars($detailUrl); ?>" style="margin-top: 15px; display: inline-block; color: var(--primary-color); font-weight: 600;">
                                    Devamını Oku <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($totalPages > 1): ?>
                    <div style="text-align: center; margin-top: 40px;">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php
                            $queryParams = [];
                            if ($searchQuery !== '') {
                                $queryParams['q'] = $searchQuery;
                            }
                            if ($order !== 'desc') {
                                $queryParams['order'] = $order;
                            }
                            $queryParams['page'] = $i;
                            $pageUrl = '?' . http_build_query($queryParams);
                            ?>
                            <a href="<?php echo htmlspecialchars($pageUrl); ?>" 
                               style="display: inline-block; padding: 10px 16px; margin: 0 4px; background: <?php echo $i === $page ? 'var(--primary-color)' : 'white'; ?>; color: <?php echo $i === $page ? 'white' : 'var(--primary-color)'; ?>; text-decoration: none; border-radius: 8px; font-weight: 600; border: 2px solid var(--primary-color);">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>

