<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    
    $stmt = $pdo->prepare("
        SELECT id, title_$lang as title, image_url, description_$lang as description, sort_order 
        FROM gallery 
        WHERE status = 'active' 
        ORDER BY sort_order ASC, id ASC 
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Ensure image URLs are absolute
    foreach ($gallery as &$item) {
        if (!empty($item['image_url'])) {
            if (strpos($item['image_url'], 'http') === false && strpos($item['image_url'], 'data:') === false) {
                if (strpos($item['image_url'], 'uploads/') === 0) {
                    $item['image_url'] = SITE_URL . '/' . $item['image_url'];
                } elseif (strpos($item['image_url'], '/') !== 0) {
                    $item['image_url'] = SITE_URL . '/' . $item['image_url'];
                } else {
                    $item['image_url'] = SITE_URL . $item['image_url'];
                }
            }
        }
    }
    unset($item);
    
    jsonSuccess('Gallery loaded', ['gallery' => $gallery]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>

