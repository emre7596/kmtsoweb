<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $pageUrl = $_GET['page_url'] ?? '';
    
    if (empty($pageUrl)) {
        jsonError('Page URL is required', 400);
    }
    
    // Get page views for specific page
    $stmt = $pdo->prepare("
        SELECT views, unique_views, last_viewed_at 
        FROM page_views 
        WHERE page_url = :page_url
    ");
    $stmt->execute([':page_url' => $pageUrl]);
    $result = $stmt->fetch();
    
    if ($result) {
        jsonSuccess('Page views retrieved', [
            'views' => (int)$result['views'],
            'unique_views' => (int)$result['unique_views'],
            'last_viewed_at' => $result['last_viewed_at']
        ]);
    } else {
        jsonSuccess('Page views retrieved', [
            'views' => 0,
            'unique_views' => 0,
            'last_viewed_at' => null
        ]);
    }
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>




