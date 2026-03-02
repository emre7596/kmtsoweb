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
    
    $filePath = $input['file_path'] ?? '';
    $fileName = $input['file_name'] ?? basename($filePath);
    $fileType = $input['file_type'] ?? '';
    $fileSize = $input['file_size'] ?? 0;
    $pageUrl = $input['page_url'] ?? $_SERVER['HTTP_REFERER'] ?? '';
    
    if (empty($filePath)) {
        jsonError('File path is required', 400);
    }
    
    // Get or create file download record
    $stmt = $pdo->prepare("
        SELECT id, downloads 
        FROM file_downloads 
        WHERE file_path = :file_path
    ");
    $stmt->execute([':file_path' => $filePath]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update existing record
        $stmt = $pdo->prepare("
            UPDATE file_downloads 
            SET downloads = downloads + 1,
                last_downloaded_at = NOW(),
                updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([':id' => $existing['id']]);
    } else {
        // Create new record
        $stmt = $pdo->prepare("
            INSERT INTO file_downloads (file_path, file_name, file_type, file_size, page_url, downloads, last_downloaded_at)
            VALUES (:file_path, :file_name, :file_type, :file_size, :page_url, 1, NOW())
        ");
        $stmt->execute([
            ':file_path' => $filePath,
            ':file_name' => $fileName,
            ':file_type' => $fileType,
            ':file_size' => $fileSize,
            ':page_url' => $pageUrl
        ]);
    }
    
    // Update daily analytics
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        INSERT INTO daily_analytics (date, page_url, file_downloads)
        VALUES (:date, :page_url, 1)
        ON DUPLICATE KEY UPDATE
            file_downloads = file_downloads + 1
    ");
    $stmt->execute([
        ':date' => $today,
        ':page_url' => $pageUrl
    ]);
    
    jsonSuccess('File download tracked', ['file_path' => $filePath]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>




