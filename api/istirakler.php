<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    
    $stmt = $pdo->query("
        SELECT id, name, logo_url, website_url, sort_order 
        FROM istirakler 
        WHERE status = 'active' 
        ORDER BY sort_order ASC, id ASC
    ");
    $istirakler = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Ensure logo URLs are absolute
    foreach ($istirakler as &$item) {
        if (!empty($item['logo_url'])) {
            if (strpos($item['logo_url'], 'http') === false && strpos($item['logo_url'], 'data:') === false) {
                if (strpos($item['logo_url'], 'uploads/') === 0) {
                    $item['logo_url'] = SITE_URL . '/' . $item['logo_url'];
                } elseif (strpos($item['logo_url'], '/') !== 0) {
                    $item['logo_url'] = SITE_URL . '/' . $item['logo_url'];
                } else {
                    $item['logo_url'] = SITE_URL . $item['logo_url'];
                }
            }
        }
    }
    unset($item);
    
    jsonSuccess('İştirakler loaded', ['istirakler' => $istirakler]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>

