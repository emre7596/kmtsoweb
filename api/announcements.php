<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    
    // Check if announcements_images table exists
    $tableExists = false;
    try {
        $checkStmt = $pdo->query("SHOW TABLES LIKE 'announcements_images'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $tableExists = false;
    }
    
    $langFilter = $lang === 'en'
        ? " AND (a.title_en <> '' OR a.summary_en <> '' OR a.content_en <> '')"
        : '';

    if ($tableExists) {
        $stmt = $pdo->prepare("
            SELECT a.id, a.title_$lang as title, a.content_$lang as content, a.summary_$lang as summary, 
                   a.image_url, a.author, a.views, a.created_at,
                   COALESCE(cover_img.image_url, a.image_url) as cover_image
            FROM announcements a
            LEFT JOIN announcements_images cover_img ON a.id = cover_img.announcement_id AND cover_img.is_cover = 1
            WHERE a.status = 'active' $langFilter
            ORDER BY a.created_at DESC 
            LIMIT :limit
        ");
    } else {
        // Fallback to old image_url if table doesn't exist
        $stmt = $pdo->prepare("
            SELECT id, title_$lang as title, content_$lang as content, summary_$lang as summary, 
                   image_url, author, views, created_at,
                   image_url as cover_image
            FROM announcements 
            WHERE status = 'active' " . ($lang === 'en' ? " AND (title_en <> '' OR summary_en <> '' OR content_en <> '')" : "") . "
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $announcements = $stmt->fetchAll();
    
    // Ensure cover_image URLs are absolute
    require_once '../config/config.php';
    foreach ($announcements as &$item) {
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
    
    jsonSuccess('Announcements loaded', ['announcements' => $announcements]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>

