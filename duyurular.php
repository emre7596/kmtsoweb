<?php
$pageTitle = "Duyurular";
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pageHeroTitle = $currentLang === 'tr' ? 'Duyurular' : 'Announcements';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$searchQuery = trim($_GET['q'] ?? '');
$order = strtolower($_GET['order'] ?? 'desc');
$order = in_array($order, ['asc', 'desc'], true) ? $order : 'desc';

$announcements = [];
try {
    $pdo = getDBConnection();

    $tableExists = false;
    try {
        $checkStmt = $pdo->query("SHOW TABLES LIKE 'announcements_images'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $tableExists = false;
    }

    $baseSelect = $tableExists
        ? "SELECT a.id, a.title_{$currentLang} as title, a.summary_{$currentLang} as summary, a.content_{$currentLang} as content,
                  a.image_url, a.created_at, COALESCE(cover_img.image_url, a.image_url) as cover_image
           FROM announcements a
           LEFT JOIN announcements_images cover_img ON a.id = cover_img.announcement_id AND cover_img.is_cover = 1"
        : "SELECT id, title_{$currentLang} as title, summary_{$currentLang} as summary, content_{$currentLang} as content,
                  image_url, created_at, image_url as cover_image
           FROM announcements";

    $where = " WHERE status = 'active'";
    if ($currentLang === 'en') {
        $where .= " AND (title_en <> '' OR summary_en <> '' OR content_en <> '')";
    }
    $params = [];
    if ($searchQuery !== '') {
        $where .= " AND (title_{$currentLang} LIKE :q1 OR summary_{$currentLang} LIKE :q2 OR content_{$currentLang} LIKE :q3)";
        $params[':q1'] = '%' . $searchQuery . '%';
        $params[':q2'] = '%' . $searchQuery . '%';
        $params[':q3'] = '%' . $searchQuery . '%';
    }

    $sql = $baseSelect . $where . " ORDER BY created_at " . strtoupper($order);
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $announcements = $stmt->fetchAll();
} catch (Exception $e) {
    $announcements = [];
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .announcements-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .announcements-header {
        text-align: center;
        margin-bottom: 32px;
    }
    .announcements-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .announcements-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .announcements-toolbar {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        background: #fff;
        padding: 16px;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
    }
    .announcements-search {
        display: flex;
        gap: 10px;
    }
    .announcements-search input {
        flex: 1;
        padding: 10px 12px;
        border: 1px solid #d9e1ea;
        border-radius: 10px;
        font-size: 14px;
    }
    .announcements-search button {
        padding: 10px 14px;
        border: none;
        border-radius: 10px;
        background: var(--primary-color);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }
    .announcements-sort select {
        padding: 10px 12px;
        border: 1px solid #d9e1ea;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        min-width: 180px;
    }
    .announcements-grid {
        display: grid;
        gap: 16px;
    }
    .announcement-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        padding: 18px;
        display: grid;
        grid-template-columns: 160px 1fr;
        gap: 16px;
        align-items: center;
        box-shadow: var(--shadow-sm);
    }
    .announcement-card img {
        width: 160px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
        background: #f2f4f7;
    }
    .announcement-card .meta {
        font-size: 12.5px;
        color: #6b7280;
        margin-bottom: 6px;
    }
    .announcement-card h3 {
        margin: 0 0 8px 0;
        font-size: 18px;
        color: #111827;
    }
    .announcement-card p {
        margin: 0;
        color: #4b5563;
        font-size: 14px;
        line-height: 1.6;
    }
    .announcement-card a {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .announcement-placeholder {
        width: 160px;
        height: 110px;
        border-radius: 10px;
        background: #f2f4f7;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 24px;
    }
    @media (max-width: 768px) {
        .announcement-card {
            grid-template-columns: 1fr;
        }
        .announcement-card img,
        .announcement-placeholder {
            width: 100%;
            height: 180px;
        }
        .announcements-toolbar {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="announcements-page">
    <div class="container">
        <div class="announcements-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Tüm duyurular aşağıda listelenmiştir. Arama yapabilir ve tarihe göre sıralayabilirsiniz.'
                    : 'All announcements are listed below. You can search and sort by date.'); ?>
            </p>
        </div>

        <form class="announcements-toolbar" method="GET" action="">
            <div class="announcements-search">
                <input type="text" name="q" placeholder="<?php echo htmlspecialchars($currentLang === 'tr' ? 'Duyuru ara...' : 'Search announcements...'); ?>" value="<?php echo htmlspecialchars($searchQuery); ?>">
                <button type="submit"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Ara' : 'Search'); ?></button>
            </div>
            <div class="announcements-sort">
                <select name="order" onchange="this.form.submit()">
                    <option value="desc" <?php echo $order === 'desc' ? 'selected' : ''; ?>><?php echo htmlspecialchars($currentLang === 'tr' ? 'Tarihe göre: Yeni → Eski' : 'Date: New → Old'); ?></option>
                    <option value="asc" <?php echo $order === 'asc' ? 'selected' : ''; ?>><?php echo htmlspecialchars($currentLang === 'tr' ? 'Tarihe göre: Eski → Yeni' : 'Date: Old → New'); ?></option>
                </select>
            </div>
        </form>

        <div class="announcements-grid">
            <?php if (empty($announcements)): ?>
                <div style="background: #fff; padding: 24px; border-radius: 12px; border: 1px solid #eef2f6; text-align: center; color: #6b7280;">
                    <?php echo htmlspecialchars($currentLang === 'tr' ? 'Gösterilecek duyuru bulunamadı.' : 'No announcements found.'); ?>
                </div>
            <?php else: ?>
                <?php foreach ($announcements as $item): ?>
                    <?php
                    $date = $item['created_at'] ? date('d.m.Y', strtotime($item['created_at'])) : '';
                    $summary = $item['summary'] ?: strip_tags($item['content'] ?? '');
                    $summary = mb_strlen($summary) > 180 ? mb_substr($summary, 0, 180) . '...' : $summary;
                    $detailUrl = 'duyuru-detay.php?id=' . (int)$item['id'];
                    ?>
                    <div class="announcement-card">
                        <?php if (!empty($item['cover_image'])): ?>
                            <a href="<?php echo htmlspecialchars($detailUrl); ?>" aria-label="<?php echo htmlspecialchars($item['title']); ?>">
                                <img src="<?php echo htmlspecialchars($item['cover_image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            </a>
                        <?php else: ?>
                            <a href="<?php echo htmlspecialchars($detailUrl); ?>" aria-label="<?php echo htmlspecialchars($item['title']); ?>">
                                <div class="announcement-placeholder"><i class="fas fa-bullhorn"></i></div>
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo htmlspecialchars($detailUrl); ?>">
                            <div class="meta"><?php echo htmlspecialchars($date); ?></div>
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p><?php echo htmlspecialchars($summary); ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>