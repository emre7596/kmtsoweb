<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    
    $stmt = $pdo->query("SELECT setting_key, setting_value, setting_type FROM settings ORDER BY setting_key");
    $settings = $stmt->fetchAll();
    
    jsonSuccess('Settings loaded', ['settings' => $settings]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>





