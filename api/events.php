<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    
    // Check if events_images table exists
    $tableExists = false;
    try {
        $checkStmt = $pdo->query("SHOW TABLES LIKE 'events_images'");
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $tableExists = false;
    }
    
    $langFilter = $lang === 'en'
        ? " AND (e.title_en <> '' OR e.summary_en <> '' OR e.content_en <> '')"
        : '';

    if ($tableExists) {
        $stmt = $pdo->prepare("
            SELECT e.id, e.title_$lang as title, e.content_$lang as content, e.summary_$lang as summary, 
                   e.image_url, e.event_date, e.event_time, e.location, e.author, e.views, e.created_at,
                   COALESCE(cover_img.image_url, e.image_url) as cover_image
            FROM events e
            LEFT JOIN events_images cover_img ON e.id = cover_img.event_id AND cover_img.is_cover = 1
            WHERE e.status = 'active' $langFilter
            ORDER BY e.event_date DESC, e.created_at DESC 
            LIMIT :limit
        ");
    } else {
        // Fallback to old image_url if table doesn't exist
        $stmt = $pdo->prepare("
            SELECT id, title_$lang as title, content_$lang as content, summary_$lang as summary, 
                   image_url, event_date, event_time, location, author, views, created_at,
                   image_url as cover_image
            FROM events 
            WHERE status = 'active' " . ($lang === 'en' ? " AND (title_en <> '' OR summary_en <> '' OR content_en <> '')" : "") . "
            ORDER BY event_date DESC, created_at DESC 
            LIMIT :limit
        ");
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $events = $stmt->fetchAll();
    
    // Ensure cover_image URLs are absolute
    require_once '../config/config.php';
    foreach ($events as &$item) {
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
    
    jsonSuccess('Events loaded', ['events' => $events]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>

