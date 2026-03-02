<?php
$pageTitle = "Haber Detayı";
include 'includes/page-header.php';

require_once 'config/config.php';
require_once 'config/database.php';
$pdo = getDBConnection();
$currentLang = getLanguage();

$newsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$newsId) {
    header('Location: haberler.php');
    exit;
}

// Check if news_images table exists
$tableExists = false;
try {
    $checkStmt = $pdo->query("SHOW TABLES LIKE 'news_images'");
    $tableExists = $checkStmt->rowCount() > 0;
} catch (Exception $e) {
    $tableExists = false;
}

// Check if news_files table exists
$filesTableExists = false;
try {
    $checkStmt = $pdo->query("SHOW TABLES LIKE 'news_files'");
    $filesTableExists = $checkStmt->rowCount() > 0;
} catch (Exception $e) {
    $filesTableExists = false;
}

if ($tableExists) {
    $stmt = $pdo->prepare("
        SELECT n.id, n.title_$currentLang as title, n.content_$currentLang as content, n.summary_$currentLang as summary, 
               n.image_url, n.author, n.views, n.created_at,
               COALESCE(cover_img.image_url, n.image_url) as cover_image
        FROM news n
        LEFT JOIN news_images cover_img ON n.id = cover_img.news_id AND cover_img.is_cover = 1
        WHERE n.id = :id AND n.status = 'active'
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT id, title_$currentLang as title, content_$currentLang as content, summary_$currentLang as summary, 
               image_url, author, views, created_at,
               image_url as cover_image
        FROM news 
        WHERE id = :id AND status = 'active'
    ");
}

$stmt->bindValue(':id', $newsId, PDO::PARAM_INT);
$stmt->execute();
$news = $stmt->fetch();

if (!$news) {
    header('Location: haberler.php');
    exit;
}

if ($currentLang === 'en') {
    $hasEn = trim($news['title'] ?? '') !== '' || trim($news['content'] ?? '') !== '' || trim($news['summary'] ?? '') !== '';
    if (!$hasEn) {
        header('Location: haber-detay.php?id=' . $newsId . '&lang=tr');
        exit;
    }
}

// Update view count
$updateStmt = $pdo->prepare("UPDATE news SET views = views + 1 WHERE id = :id");
$updateStmt->bindValue(':id', $newsId, PDO::PARAM_INT);
$updateStmt->execute();

// Get previous and next news
$prevStmt = $pdo->prepare("
    SELECT id, title_$currentLang as title 
    FROM news 
    WHERE id < :id AND status = 'active' 
    ORDER BY id DESC 
    LIMIT 1
");
$prevStmt->bindValue(':id', $newsId, PDO::PARAM_INT);
$prevStmt->execute();
$prevNews = $prevStmt->fetch();

$nextStmt = $pdo->prepare("
    SELECT id, title_$currentLang as title 
    FROM news 
    WHERE id > :id AND status = 'active' 
    ORDER BY id ASC 
    LIMIT 1
");
$nextStmt->bindValue(':id', $newsId, PDO::PARAM_INT);
$nextStmt->execute();
$nextNews = $nextStmt->fetch();

// Format date
$date = new DateTime($news['created_at']);
$dayNames = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
$monthNames = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
$formattedDate = $date->format('d') . ' ' . $monthNames[(int)$date->format('m') - 1] . ' ' . $date->format('Y') . ' ' . $dayNames[(int)$date->format('w')];

// Get cover image URL
$coverImage = $news['cover_image'] ?? $news['image_url'] ?? '';
if ($coverImage && strpos($coverImage, 'http') === false && strpos($coverImage, 'data:') === false) {
    if (strpos($coverImage, 'uploads/') === 0) {
        $coverImage = SITE_URL . '/' . $coverImage;
    } elseif (strpos($coverImage, '/') !== 0) {
        $coverImage = SITE_URL . '/' . $coverImage;
    } else {
        $coverImage = SITE_URL . $coverImage;
    }
}

// Get gallery images (exclude cover)
$galleryImages = [];
if ($tableExists) {
    $stmt = $pdo->prepare("
        SELECT image_url, is_cover
        FROM news_images
        WHERE news_id = :id
        ORDER BY is_cover DESC, sort_order ASC, id ASC
    ");
    $stmt->bindValue(':id', $newsId, PDO::PARAM_INT);
    $stmt->execute();
    $galleryImages = $stmt->fetchAll();
}

if (!empty($galleryImages)) {
    foreach ($galleryImages as &$img) {
        $imgUrl = $img['image_url'] ?? '';
        if ($imgUrl && strpos($imgUrl, 'http') === false && strpos($imgUrl, 'data:') === false) {
            if (strpos($imgUrl, 'uploads/') === 0) {
                $imgUrl = SITE_URL . '/' . $imgUrl;
            } elseif (strpos($imgUrl, '/') !== 0) {
                $imgUrl = SITE_URL . '/' . $imgUrl;
            } else {
                $imgUrl = SITE_URL . $imgUrl;
            }
        }
        $img['image_url'] = $imgUrl;
    }
    unset($img);
}

// Get attached files
$newsFiles = [];
if ($filesTableExists) {
    $stmt = $pdo->prepare("
        SELECT file_url, file_name, file_size
        FROM news_files
        WHERE news_id = :id
        ORDER BY sort_order ASC, id ASC
    ");
    $stmt->bindValue(':id', $newsId, PDO::PARAM_INT);
    $stmt->execute();
    $newsFiles = $stmt->fetchAll();
}

if (!empty($newsFiles)) {
    foreach ($newsFiles as &$file) {
        $fileUrl = $file['file_url'] ?? '';
        if ($fileUrl && strpos($fileUrl, 'http') === false && strpos($fileUrl, 'data:') === false) {
            if (strpos($fileUrl, 'uploads/') === 0) {
                $fileUrl = SITE_URL . '/' . $fileUrl;
            } elseif (strpos($fileUrl, '/') !== 0) {
                $fileUrl = SITE_URL . '/' . $fileUrl;
            } else {
                $fileUrl = SITE_URL . $fileUrl;
            }
        }
        $file['file_url'] = $fileUrl;
    }
    unset($file);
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
    .news-content h2, .news-content h3, .news-content h4 { color: #143d63; margin: 28px 0 14px; }
    .news-detail-block { margin-top: 28px; padding-top: 24px; border-top: 1px solid #e8edf3; }
    .news-block-title { margin: 0 0 14px; font-size: 19px; color: #183b5b; font-weight: 700; }
    .news-gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
    .news-gallery-item { border-radius: 12px; overflow: hidden; border: 1px solid #e1e8f0; background: #f8fafc; }
    .news-gallery-item img { width: 100%; height: 180px; object-fit: cover; display: block; transition: transform .25s ease; }
    .news-gallery-item:hover img { transform: scale(1.04); }
    .news-files-list { display: grid; gap: 10px; }
    .news-file-link {
        display: flex; align-items: center; gap: 12px; text-decoration: none; color: #1f3346;
        border: 1px solid #dde6f0; border-radius: 10px; background: #fbfdff; padding: 12px 14px;
    }
    .news-file-link i { color: var(--primary-color); }
    .news-file-name { flex: 1; font-weight: 600; }
    .news-file-size { font-size: 12px; color: #688099; }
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
            <a href="haberler.php" class="news-back-link">
                <i class="fas fa-arrow-left"></i> <?php echo t('haberler'); ?> Listesine Dön
            </a>

            <article class="news-detail-card">
                <header class="news-detail-head">
                    <div class="news-meta">
                        <span class="news-meta-chip"><i class="far fa-calendar"></i> <?php echo htmlspecialchars($formattedDate); ?></span>
                        <?php if ($news['author']): ?>
                            <span class="news-meta-chip"><i class="far fa-user"></i> <?php echo htmlspecialchars($news['author']); ?></span>
                        <?php endif; ?>
                        <span class="news-meta-chip"><i class="far fa-eye"></i> <?php echo number_format($news['views']); ?> <?php echo t('goruntulenme'); ?></span>
                    </div>
                    <h1 class="news-detail-title"><?php echo htmlspecialchars($news['title']); ?></h1>
                    <?php if ($news['summary']): ?>
                        <div class="news-summary"><?php echo htmlspecialchars($news['summary']); ?></div>
                    <?php endif; ?>
                </header>

                <?php if ($coverImage): ?>
                    <figure class="news-cover">
                        <img src="<?php echo htmlspecialchars($coverImage); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                    </figure>
                <?php endif; ?>

                <div class="news-detail-body">
                    <div class="news-content">
                        <?php
                        $content = $news['content'];
                        if (strip_tags($content) !== $content) {
                            echo $content;
                        } else {
                            echo nl2br(htmlspecialchars($content));
                        }
                        ?>
                    </div>

                    <?php if (!empty($galleryImages)): ?>
                        <section class="news-detail-block">
                            <h2 class="news-block-title">Galeri</h2>
                            <div class="news-gallery-grid">
                                <?php foreach ($galleryImages as $img): ?>
                                    <?php if (!empty($img['image_url'])): ?>
                                        <div class="news-gallery-item">
                                            <img src="<?php echo htmlspecialchars($img['image_url']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php if (!empty($newsFiles)): ?>
                        <section class="news-detail-block">
                            <h2 class="news-block-title">Ek Dosyalar</h2>
                            <div class="news-files-list">
                                <?php foreach ($newsFiles as $file): ?>
                                    <?php if (!empty($file['file_url'])): ?>
                                        <a class="news-file-link" href="<?php echo htmlspecialchars($file['file_url']); ?>" download="<?php echo htmlspecialchars($file['file_name'] ?? basename($file['file_url'])); ?>">
                                            <i class="fas fa-file-alt"></i>
                                            <span class="news-file-name"><?php echo htmlspecialchars($file['file_name'] ?? basename($file['file_url'])); ?></span>
                                            <?php if (!empty($file['file_size'])): ?>
                                                <span class="news-file-size"><?php echo number_format($file['file_size'] / 1024, 2); ?> KB</span>
                                            <?php endif; ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <section class="news-detail-block">
                        <div class="news-share">
                            <span class="news-share-label">Paylaş:</span>
                            <a class="news-share-link facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($currentUrl); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                            <a class="news-share-link twitter" href="https://twitter.com/intent/tweet?url=<?php echo urlencode($currentUrl); ?>&text=<?php echo urlencode($news['title']); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                            <a class="news-share-link linkedin" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($currentUrl); ?>&title=<?php echo urlencode($news['title']); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                            <a class="news-share-link whatsapp" href="https://api.whatsapp.com/send?text=<?php echo urlencode($news['title'] . ' - ' . $currentUrl); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </section>

                    <section class="news-detail-block">
                        <div class="news-nav-grid">
                            <?php if ($prevNews): ?>
                                <a class="news-nav-card prev" href="haber-detay.php?id=<?php echo $prevNews['id']; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                    <div>
                                        <div class="news-nav-caption">Önceki Haber</div>
                                        <div class="news-nav-title"><?php echo htmlspecialchars(mb_substr($prevNews['title'], 0, 70) . (mb_strlen($prevNews['title']) > 70 ? '...' : '')); ?></div>
                                    </div>
                                </a>
                            <?php else: ?>
                                <div class="news-nav-empty"></div>
                            <?php endif; ?>

                            <?php if ($nextNews): ?>
                                <a class="news-nav-card next" href="haber-detay.php?id=<?php echo $nextNews['id']; ?>">
                                    <div>
                                        <div class="news-nav-caption">Sonraki Haber</div>
                                        <div class="news-nav-title"><?php echo htmlspecialchars(mb_substr($nextNews['title'], 0, 70) . (mb_strlen($nextNews['title']) > 70 ? '...' : '')); ?></div>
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

