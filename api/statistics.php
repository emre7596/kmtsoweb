<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    
    $stmt = $pdo->prepare("
        SELECT id, label_$lang as label, value, icon, sort_order 
        FROM statistics 
        WHERE status = 'active' 
        ORDER BY sort_order ASC, id ASC
    ");
    $stmt->execute();
    $statistics = $stmt->fetchAll();
    
    jsonSuccess('Statistics loaded', ['statistics' => $statistics]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>





