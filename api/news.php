<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    
    // Check if news_images table exists
    $tableExists = false;
    try {
        $checkStmt = $pdo->query("SHOW TABLES LIKE 'news_images'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $tableExists = false;
    }
    
    $langFilter = $lang === 'en'
        ? " AND (n.title_en <> '' OR n.summary_en <> '' OR n.content_en <> '')"
        : '';

    if ($tableExists) {
        $stmt = $pdo->prepare("
            SELECT n.id, n.title_$lang as title, n.content_$lang as content, n.summary_$lang as summary, 
                   n.image_url, n.author, n.views, n.created_at,
                   COALESCE(cover_img.image_url, n.image_url) as cover_image
            FROM news n
            LEFT JOIN news_images cover_img ON n.id = cover_img.news_id AND cover_img.is_cover = 1
            WHERE n.status = 'active' $langFilter
            ORDER BY n.created_at DESC 
            LIMIT :limit
        ");
    } else {
        // Fallback to old image_url if table doesn't exist
        $stmt = $pdo->prepare("
            SELECT id, title_$lang as title, content_$lang as content, summary_$lang as summary, 
                   image_url, author, views, created_at,
                   image_url as cover_image
            FROM news 
            WHERE status = 'active' " . ($lang === 'en' ? " AND (title_en <> '' OR summary_en <> '' OR content_en <> '')" : "") . "
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $news = $stmt->fetchAll();
    
    // Ensure cover_image URLs are absolute
    require_once '../config/config.php';
    foreach ($news as &$item) {
        if (!empty($item['cover_image'])) {
            if (strpos($item['cover_image'], 'http') === false && strpos($item['cover_image'], 'data:') === false) {
                if (strpos($item['cover_image'], 'uploads/') === 0) {
                    $item['cover_image'] = SITE_URL . '/' . $item['cover_image'];
                } elseif (strpos($item['cover_image'], '/') !== 0) {
                    $item['cover_image'] = SITE_URL . '/' . $item['cover_image'];
                } else {
                    $item['cover_image'] = SITE_URL . $item['cover_image'];
                }
            }
        }
    }
    unset($item);
    
    jsonSuccess('News loaded', ['news' => $news]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>

