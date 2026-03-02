<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError('Method not allowed', 405);
}

try {
    $pdo = getDBConnection();
    
    // Get current page views
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'page_views'");
    $stmt->execute();
    $result = $stmt->fetch();
    
    $currentViews = $result ? (int)$result['setting_value'] : 0;
    $newViews = $currentViews + 1;
    
    // Update page views
    $stmt = $pdo->prepare("UPDATE settings SET setting_value = :value WHERE setting_key = 'page_views'");
    $stmt->execute([':value' => $newViews]);
    
    jsonSuccess('Page views updated', ['views' => $newViews]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>





