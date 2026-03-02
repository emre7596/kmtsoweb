<?php
$pageTitle = "Etkinlik Detayı";
include 'includes/page-header.php';

require_once 'config/config.php';
require_once 'config/database.php';
$pdo = getDBConnection();
$currentLang = getLanguage();

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$eventId) {
    header('Location: etkinlikler.php');
    exit;
}

// Check if events_images table exists
$tableExists = false;
try {
    $checkStmt = $pdo->query("SHOW TABLES LIKE 'events_images'");
    $tableExists = $checkStmt->rowCount() > 0;
} catch (Exception $e) {
    $tableExists = false;
}

if ($tableExists) {
    $stmt = $pdo->prepare("
        SELECT e.id, e.title_$currentLang as title, e.content_$currentLang as content, e.summary_$currentLang as summary, 
               e.image_url, e.event_date, e.event_time, e.location, e.author, e.views, e.created_at, e.file_url,
               COALESCE(cover_img.image_url, e.image_url) as cover_image
        FROM events e
        LEFT JOIN events_images cover_img ON e.id = cover_img.event_id AND cover_img.is_cover = 1
        WHERE e.id = :id AND e.status = 'active'
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT id, title_$currentLang as title, content_$currentLang as content, summary_$currentLang as summary, 
               image_url, event_date, event_time, location, author, views, created_at, file_url,
               image_url as cover_image
        FROM events 
        WHERE id = :id AND status = 'active'
    ");
}

$stmt->bindValue(':id', $eventId, PDO::PARAM_INT);
$stmt->execute();
$event = $stmt->fetch();

if (!$event) {
    header('Location: etkinlikler.php');
    exit;
}

if ($currentLang === 'en') {
    $hasEn = trim($event['title'] ?? '') !== '' || trim($event['content'] ?? '') !== '' || trim($event['summary'] ?? '') !== '';
    if (!$hasEn) {
        header('Location: etkinlik-detay.php?id=' . $eventId . '&lang=tr');
        exit;
    }
}

// Update view count
$updateStmt = $pdo->prepare("UPDATE events SET views = views + 1 WHERE id = :id");
$updateStmt->bindValue(':id', $eventId, PDO::PARAM_INT);
$updateStmt->execute();

// Get previous and next events
$prevStmt = $pdo->prepare("
    SELECT id, title_$currentLang as title 
    FROM events 
    WHERE id < :id AND status = 'active' 
    ORDER BY id DESC 
    LIMIT 1
");
$prevStmt->bindValue(':id', $eventId, PDO::PARAM_INT);
$prevStmt->execute();
$prevEvent = $prevStmt->fetch();

$nextStmt = $pdo->prepare("
    SELECT id, title_$currentLang as title 
    FROM events 
    WHERE id > :id AND status = 'active' 
    ORDER BY id ASC 
    LIMIT 1
");
$nextStmt->bindValue(':id', $eventId, PDO::PARAM_INT);
$nextStmt->execute();
$nextEvent = $nextStmt->fetch();

// Format date/time
$eventDate = $event['event_date'] ? date('d.m.Y', strtotime($event['event_date'])) : '';
$eventTime = $event['event_time'] ? date('H:i', strtotime($event['event_time'])) : '';

// Get cover image URL
$coverImage = $event['cover_image'] ?? $event['image_url'] ?? '';
if ($coverImage && strpos($coverImage, 'http') === false && strpos($coverImage, 'data:') === false) {
    if (strpos($coverImage, 'uploads/') === 0) {
        $coverImage = SITE_URL . '/' . $coverImage;
    } elseif (strpos($coverImage, '/') !== 0) {
        $coverImage = SITE_URL . '/' . $coverImage;
    } else {
        $coverImage = SITE_URL . $coverImage;
    }
}

// Normalize file URL if exists
$fileUrl = $event['file_url'] ?? '';
if ($fileUrl && strpos($fileUrl, 'http') === false && strpos($fileUrl, 'data:') === false) {
    if (strpos($fileUrl, 'uploads/') === 0) {
        $fileUrl = SITE_URL . '/' . $fileUrl;
    } elseif (strpos($fileUrl, '/') !== 0) {
        $fileUrl = SITE_URL . '/' . $fileUrl;
    } else {
        $fileUrl = SITE_URL . $fileUrl;
    }
}

include 'includes/header.php';
?>

<style>
    .news-detail-section { padding: 44px 0 70px; background: #f5f7fb; }
    .news-detail-wrap { max-width: 1080px; margin: 0 auto; }
    .news-back-link {
        display: inline-flex; align-items: center; gap: 8px; text-decoration: none;
        color: var(--primary-color); font-weight: 700; margin-bottom: 18px; padding: 8px 0;
    }
    .news-detail-card {
        background: #fff; border-radius: 18px; border: 1px solid #e6edf5;
        box-shadow: 0 12px 40px rgba(16, 42, 67, 0.08); overflow: hidden;
    }
    .news-detail-head { padding: 32px 34px 22px; background: linear-gradient(180deg, #ffffff, #f9fbff); border-bottom: 1px solid #ecf1f6; }
    .news-meta { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .news-meta-chip {
        display: inline-flex; align-items: center; gap: 7px; font-size: 13px; color: #52657a;
        background: #eef4fb; border: 1px solid #dce7f4; border-radius: 999px; padding: 7px 12px;
    }
    .news-detail-title { margin: 0; font-size: clamp(28px, 3.2vw, 40px); line-height: 1.2; color: #183b5b; font-weight: 800; }
    .news-summary {
        margin-top: 18px; font-size: 17px; line-height: 1.65; color: #314659;
        background: #f7fbff; border: 1px solid #deebf7; border-radius: 12px; padding: 16px 18px;
    }
    .news-cover img { width: 100%; max-height: 520px; object-fit: cover; display: block; }
    .news-detail-body { padding: 30px 34px; }
    .news-content {
        color: #223649; font-size: 17px; line-height: 1.9; letter-spacing: 0.1px;
    }
    .news-content p { margin: 0 0 16px; }
    .news-detail-block { margin-top: 28px; padding-top: 24px; border-top: 1px solid #e8edf3; }
    .news-block-title { margin: 0 0 14px; font-size: 19px; color: #183b5b; font-weight: 700; }
    .news-file-link {
        display: inline-flex; align-items: center; gap: 12px; text-decoration: none; color: #1f3346;
        border: 1px solid #dde6f0; border-radius: 10px; background: #fbfdff; padding: 12px 14px;
    }
    .news-file-link i { color: var(--primary-color); }
    .news-share { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .news-share-label { font-weight: 700; color: #274966; font-size: 14px; margin-right: 4px; }
    .news-share-link {
        width: 38px; height: 38px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
        color: #fff; text-decoration: none; box-shadow: 0 4px 14px rgba(0,0,0,.12);
    }
    .news-share-link.facebook { background: #1877f2; }
    .news-share-link.twitter { background: #1da1f2; }
    .news-share-link.linkedin { background: #0077b5; }
    .news-share-link.whatsapp { background: #25d366; }
    .news-nav-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 10px; }
    .news-nav-card {
        border: 1px solid #dfe8f1; border-radius: 12px; background: #f8fbff; text-decoration: none; color: #1e3246;
        padding: 14px 16px; min-height: 92px; display: flex; align-items: center; gap: 12px;
    }
    .news-nav-card.next { text-align: right; justify-content: flex-end; }
    .news-nav-caption { font-size: 12px; color: #6b8097; font-weight: 700; margin-bottom: 4px; text-transform: uppercase; letter-spacing: .4px; }
    .news-nav-title { color: #194265; font-weight: 700; line-height: 1.35; }
    .news-nav-empty { border: 1px dashed #dbe6f0; border-radius: 12px; min-height: 92px; background: #fbfdff; }
    @media (max-width: 768px) {
        .news-detail-section { padding: 24px 0 48px; }
        .news-detail-head, .news-detail-body { padding: 22px 18px; }
        .news-nav-grid { grid-template-columns: 1fr; }
        .news-nav-card.next { justify-content: flex-start; text-align: left; }
    }
</style>

<?php $currentUrl = SITE_URL . $_SERVER['REQUEST_URI']; ?>
<section class="news-detail-section">
    <div class="container">
        <div class="news-detail-wrap">
            <a href="etkinlikler.php" class="news-back-link">
                <i class="fas fa-arrow-left"></i> <?php echo htmlspecialchars($currentLang === 'tr' ? 'Etkinlikler' : 'Events'); ?> Listesine Dön
            </a>

            <article class="news-detail-card">
                <header class="news-detail-head">
                    <div class="news-meta">
                        <?php if ($eventDate): ?>
                            <span class="news-meta-chip"><i class="far fa-calendar"></i> <?php echo htmlspecialchars($eventDate); ?></span>
                        <?php endif; ?>
                        <?php if ($eventTime): ?>
                            <span class="news-meta-chip"><i class="far fa-clock"></i> <?php echo htmlspecialchars($eventTime); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($event['location'])): ?>
                            <span class="news-meta-chip"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($event['author'])): ?>
                            <span class="news-meta-chip"><i class="far fa-user"></i> <?php echo htmlspecialchars($event['author']); ?></span>
                        <?php endif; ?>
                        <span class="news-meta-chip"><i class="far fa-eye"></i> <?php echo number_format($event['views']); ?> <?php echo htmlspecialchars($currentLang === 'tr' ? 'görüntülenme' : 'views'); ?></span>
                    </div>
                    <h1 class="news-detail-title"><?php echo htmlspecialchars($event['title']); ?></h1>
                    <?php if (!empty($event['summary'])): ?>
                        <div class="news-summary"><?php echo htmlspecialchars($event['summary']); ?></div>
                    <?php endif; ?>
                </header>

                <?php if ($coverImage): ?>
                    <figure class="news-cover">
                        <img src="<?php echo htmlspecialchars($coverImage); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                    </figure>
                <?php endif; ?>

                <div class="news-detail-body">
                    <div class="news-content">
                        <?php
                        $content = $event['content'];
                        if (strip_tags($content) !== $content) {
                            echo $content;
                        } else {
                            echo nl2br(htmlspecialchars($content));
                        }
                        ?>
                    </div>

                    <?php if ($fileUrl): ?>
                        <section class="news-detail-block">
                            <h2 class="news-block-title">Ek Dosya</h2>
                            <a class="news-file-link" href="<?php echo htmlspecialchars($fileUrl); ?>" target="_blank" rel="noopener">
                                <i class="fas fa-download"></i> Dosyayı İndir
                            </a>
                        </section>
                    <?php endif; ?>

                    <section class="news-detail-block">
                        <div class="news-share">
                            <span class="news-share-label">Paylaş:</span>
                            <a class="news-share-link facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($currentUrl); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                            <a class="news-share-link twitter" href="https://twitter.com/intent/tweet?url=<?php echo urlencode($currentUrl); ?>&text=<?php echo urlencode($event['title']); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                            <a class="news-share-link linkedin" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($currentUrl); ?>&title=<?php echo urlencode($event['title']); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                            <a class="news-share-link whatsapp" href="https://api.whatsapp.com/send?text=<?php echo urlencode($event['title'] . ' - ' . $currentUrl); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </section>

                    <section class="news-detail-block">
                        <div class="news-nav-grid">
                            <?php if ($prevEvent): ?>
                                <a class="news-nav-card prev" href="etkinlik-detay.php?id=<?php echo $prevEvent['id']; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                    <div>
                                        <div class="news-nav-caption">Önceki Etkinlik</div>
                                        <div class="news-nav-title"><?php echo htmlspecialchars(mb_substr($prevEvent['title'], 0, 70) . (mb_strlen($prevEvent['title']) > 70 ? '...' : '')); ?></div>
                                    </div>
                                </a>
                            <?php else: ?>
                                <div class="news-nav-empty"></div>
                            <?php endif; ?>

                            <?php if ($nextEvent): ?>
                                <a class="news-nav-card next" href="etkinlik-detay.php?id=<?php echo $nextEvent['id']; ?>">
                                    <div>
                                        <div class="news-nav-caption">Sonraki Etkinlik</div>
                                        <div class="news-nav-title"><?php echo htmlspecialchars(mb_substr($nextEvent['title'], 0, 70) . (mb_strlen($nextEvent['title']) > 70 ? '...' : '')); ?></div>
                                    </div>
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php else: ?>
                                <div class="news-nav-empty"></div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>
            </article>
        </div>
    </div>
</section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>


