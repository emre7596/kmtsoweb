<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError('Method not allowed', 405);
}

try {
    $pdo = getDBConnection();
    $input = json_decode(file_get_contents('php://input'), true);
    
    $pageUrl = $input['page_url'] ?? $_SERVER['HTTP_REFERER'] ?? '';
    $pageTitle = $input['page_title'] ?? '';
    $isUnique = $input['is_unique'] ?? false;
    
    if (empty($pageUrl)) {
        jsonError('Page URL is required', 400);
    }
    
    // Get or create page view record
    $stmt = $pdo->prepare("
        SELECT id, views, unique_views 
        FROM page_views 
        WHERE page_url = :page_url
    ");
    $stmt->execute([':page_url' => $pageUrl]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update existing record
        $newViews = $existing['views'] + 1;
        $newUniqueViews = $isUnique ? $existing['unique_views'] + 1 : $existing['unique_views'];
        
        $stmt = $pdo->prepare("
            UPDATE page_views 
            SET views = :views, 
                unique_views = :unique_views,
                last_viewed_at = NOW(),
                updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            ':views' => $newViews,
            ':unique_views' => $newUniqueViews,
            ':id' => $existing['id']
        ]);
    } else {
        // Create new record
        $stmt = $pdo->prepare("
            INSERT INTO page_views (page_url, page_title, views, unique_views, last_viewed_at)
            VALUES (:page_url, :page_title, 1, :unique_views, NOW())
        ");
        $stmt->execute([
            ':page_url' => $pageUrl,
            ':page_title' => $pageTitle,
            ':unique_views' => $isUnique ? 1 : 0
        ]);
    }
    
    // Update daily analytics
    $today = date('Y-m-d');
    $uniqueViewsValue = $isUnique ? 1 : 0;
    $stmt = $pdo->prepare("
        INSERT INTO daily_analytics (date, page_url, views, unique_views)
        VALUES (:date, :page_url, 1, :unique_views)
        ON DUPLICATE KEY UPDATE
            views = views + 1,
            unique_views = unique_views + :unique_views_update
    ");
    $stmt->execute([
        ':date' => $today,
        ':page_url' => $pageUrl,
        ':unique_views' => $uniqueViewsValue,
        ':unique_views_update' => $uniqueViewsValue
    ]);
    
    jsonSuccess('Page view tracked', ['page_url' => $pageUrl]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>


