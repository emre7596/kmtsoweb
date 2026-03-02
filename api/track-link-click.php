<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError('Method not allowed', 405);
}

try {
    $pdo = getDBConnection();
    $input = json_decode(file_get_contents('php://input'), true);
    
    $linkUrl = $input['link_url'] ?? '';
    $linkText = $input['link_text'] ?? '';
    $pageUrl = $input['page_url'] ?? $_SERVER['HTTP_REFERER'] ?? '';
    
    if (empty($linkUrl)) {
        jsonError('Link URL is required', 400);
    }
    
    // Get or create link click record
    $stmt = $pdo->prepare("
        SELECT id, clicks 
        FROM link_clicks 
        WHERE link_url = :link_url AND page_url = :page_url
    ");
    $stmt->execute([
        ':link_url' => $linkUrl,
        ':page_url' => $pageUrl
    ]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update existing record
        $stmt = $pdo->prepare("
            UPDATE link_clicks 
            SET clicks = clicks + 1,
                last_clicked_at = NOW(),
                updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([':id' => $existing['id']]);
    } else {
        // Create new record
        $stmt = $pdo->prepare("
            INSERT INTO link_clicks (link_url, link_text, page_url, clicks, last_clicked_at)
            VALUES (:link_url, :link_text, :page_url, 1, NOW())
        ");
        $stmt->execute([
            ':link_url' => $linkUrl,
            ':link_text' => $linkText,
            ':page_url' => $pageUrl
        ]);
    }
    
    // Update daily analytics
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        INSERT INTO daily_analytics (date, page_url, link_clicks)
        VALUES (:date, :page_url, 1)
        ON DUPLICATE KEY UPDATE
            link_clicks = link_clicks + 1
    ");
    $stmt->execute([
        ':date' => $today,
        ':page_url' => $pageUrl
    ]);
    
    jsonSuccess('Link click tracked', ['link_url' => $linkUrl]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>




