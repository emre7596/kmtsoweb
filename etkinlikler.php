<?php
$pageTitle = "Etkinlikler";
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pageHeroTitle = $currentLang === 'tr' ? 'Etkinlikler' : 'Events';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$searchQuery = trim($_GET['q'] ?? '');
$order = strtolower($_GET['order'] ?? 'desc');
$order = in_array($order, ['asc', 'desc'], true) ? $order : 'desc';

$events = [];
try {
    $pdo = getDBConnection();

    $tableExists = false;
    try {
        $checkStmt = $pdo->query("SHOW TABLES LIKE 'events_images'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $tableExists = false;
    }

    $baseSelect = $tableExists
        ? "SELECT e.id, e.title_{$currentLang} as title, e.summary_{$currentLang} as summary, e.content_{$currentLang} as content,
                  e.image_url, e.event_date, e.event_time, e.location, e.created_at,
                  COALESCE(cover_img.image_url, e.image_url) as cover_image
           FROM events e
           LEFT JOIN events_images cover_img ON e.id = cover_img.event_id AND cover_img.is_cover = 1"
        : "SELECT id, title_{$currentLang} as title, summary_{$currentLang} as summary, content_{$currentLang} as content,
                  image_url, event_date, event_time, location, created_at,
                  image_url as cover_image
           FROM events";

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

    $sql = $baseSelect . $where . " ORDER BY event_date " . strtoupper($order) . ", created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $events = $stmt->fetchAll();
} catch (Exception $e) {
    $events = [];
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .events-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .events-header {
        text-align: center;
        margin-bottom: 32px;
    }
    .events-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .events-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .events-toolbar {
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
    .events-search {
        display: flex;
        gap: 10px;
    }
    .events-search input {
        flex: 1;
        padding: 10px 12px;
        border: 1px solid #d9e1ea;
        border-radius: 10px;
        font-size: 14px;
    }
    .events-search button {
        padding: 10px 14px;
        border: none;
        border-radius: 10px;
        background: var(--primary-color);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }
    .events-sort select {
        padding: 10px 12px;
        border: 1px solid #d9e1ea;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        min-width: 180px;
    }
    .events-grid {
        display: grid;
        gap: 16px;
    }
    .event-card {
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
    .event-card img {
        width: 160px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
        background: #f2f4f7;
    }
    .event-card .meta {
        font-size: 12.5px;
        color: #6b7280;
        margin-bottom: 6px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }
    .event-card h3 {
        margin: 0 0 8px 0;
        font-size: 18px;
        color: #111827;
    }
    .event-card p {
        margin: 0;
        color: #4b5563;
        font-size: 14px;
        line-height: 1.6;
    }
    .event-placeholder {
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
        .event-card {
            grid-template-columns: 1fr;
        }
        .event-card img,
        .event-placeholder {
            width: 100%;
            height: 180px;
        }
        .events-toolbar {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="events-page">
    <div class="container">
        <div class="events-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Tüm etkinlikler aşağıda listelenmiştir. Arama yapabilir ve tarihe göre sıralayabilirsiniz.'
                    : 'All events are listed below. You can search and sort by date.'); ?>
            </p>
        </div>

        <form class="events-toolbar" method="GET" action="">
            <div class="events-search">
                <input type="text" name="q" placeholder="<?php echo htmlspecialchars($currentLang === 'tr' ? 'Etkinlik ara...' : 'Search events...'); ?>" value="<?php echo htmlspecialchars($searchQuery); ?>">
                <button type="submit"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Ara' : 'Search'); ?></button>
            </div>
            <div class="events-sort">
                <select name="order" onchange="this.form.submit()">
                    <option value="desc" <?php echo $order === 'desc' ? 'selected' : ''; ?>><?php echo htmlspecialchars($currentLang === 'tr' ? 'Tarihe göre: Yeni → Eski' : 'Date: New → Old'); ?></option>
                    <option value="asc" <?php echo $order === 'asc' ? 'selected' : ''; ?>><?php echo htmlspecialchars($currentLang === 'tr' ? 'Tarihe göre: Eski → Yeni' : 'Date: Old → New'); ?></option>
                </select>
            </div>
        </form>

        <div class="events-grid">
            <?php if (empty($events)): ?>
                <div style="background: #fff; padding: 24px; border-radius: 12px; border: 1px solid #eef2f6; text-align: center; color: #6b7280;">
                    <?php echo htmlspecialchars($currentLang === 'tr' ? 'Gösterilecek etkinlik bulunamadı.' : 'No events found.'); ?>
                </div>
            <?php else: ?>
                <?php foreach ($events as $item): ?>
                    <?php
                    $eventDate = $item['event_date'] ? date('d.m.Y', strtotime($item['event_date'])) : '';
                    $eventTime = $item['event_time'] ? date('H:i', strtotime($item['event_time'])) : '';
                    $summary = $item['summary'] ?: strip_tags($item['content'] ?? '');
                    $summary = mb_strlen($summary) > 180 ? mb_substr($summary, 0, 180) . '...' : $summary;

                    $coverImage = $item['cover_image'] ?? '';
                    if ($coverImage && strpos($coverImage, 'http') === false && strpos($coverImage, 'data:') === false) {
                        if (strpos($coverImage, 'uploads/') === 0) {
                            $coverImage = SITE_URL . '/' . $coverImage;
                        } elseif (strpos($coverImage, '/') !== 0) {
                            $coverImage = SITE_URL . '/' . $coverImage;
                        } else {
                            $coverImage = SITE_URL . $coverImage;
                        }
                    }
                    ?>
                    <a class="event-card" href="etkinlik-detay.php?id=<?php echo (int)$item['id']; ?>" style="text-decoration: none; color: inherit;">
                        <?php if (!empty($coverImage)): ?>
                            <img src="<?php echo htmlspecialchars($coverImage); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        <?php else: ?>
                            <div class="event-placeholder"><i class="fas fa-calendar-alt"></i></div>
                        <?php endif; ?>
                        <div>
                            <div class="meta">
                                <?php if ($eventDate): ?>
                                    <span><i class="far fa-calendar"></i> <?php echo htmlspecialchars($eventDate); ?></span>
                                <?php endif; ?>
                                <?php if ($eventTime): ?>
                                    <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($eventTime); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($item['location'])): ?>
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($item['location']); ?></span>
                                <?php endif; ?>
                            </div>
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p><?php echo htmlspecialchars($summary); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>