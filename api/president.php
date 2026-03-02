<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    
    $stmt = $pdo->prepare("
        SELECT name_$lang as name, title_$lang as title, image_url, message_$lang as message 
        FROM president 
        ORDER BY id DESC 
        LIMIT 1
    ");
    $stmt->execute();
    $president = $stmt->fetch();
    
    if (!$president) {
        $president = [
            'name' => 'Mustafa Buluntu',
            'title' => 'KMTSO Yönetim Kurulu Başkanı',
            'image_url' => null,
            'message' => null
        ];
    }
    
    jsonSuccess('President loaded', ['president' => $president]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>





