<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    
    $langFilter = $lang === 'en' ? " AND (title_en <> '' AND title_en IS NOT NULL)" : '';
    $stmt = $pdo->prepare("
        SELECT id, title_$lang as title, url, icon, sort_order 
        FROM quick_links 
        WHERE status = 'active' $langFilter
        ORDER BY sort_order ASC, id ASC
    ");
    $stmt->execute();
    $quick_links = $stmt->fetchAll();
    
    jsonSuccess('Quick links loaded', ['quick_links' => $quick_links]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>





