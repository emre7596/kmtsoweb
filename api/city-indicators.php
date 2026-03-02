<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    
    $stmt = $pdo->prepare("
        SELECT id, indicator_key, label_$lang as label, value, unit, max_value, sort_order 
        FROM city_indicators 
        WHERE status = 'active' 
        ORDER BY sort_order ASC, id ASC
    ");
    $stmt->execute();
    $indicators = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    jsonSuccess('City indicators loaded', ['indicators' => $indicators]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>





