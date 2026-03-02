<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    
    $stmt = $pdo->prepare("
        SELECT id, title_$lang as title, url, parent_id, sort_order 
        FROM menus 
        WHERE status = 'active' 
        ORDER BY sort_order ASC, id ASC
    ");
    $stmt->execute();
    $menus = $stmt->fetchAll();
    
    jsonSuccess('Menus loaded', ['menus' => $menus]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>





