<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDBConnection();
    $lang = getLanguage();
    
    // Get base path from SITE_URL (e.g., /kmtsowebphp)
    $siteUrl = defined('SITE_URL') ? SITE_URL : 'http://localhost/kmtsowebphp';
    $basePath = parse_url($siteUrl, PHP_URL_PATH);
    if (!$basePath || $basePath === '/') {
        $basePath = '';
    }
    
    // Get regular sliders
    $stmt = $pdo->prepare("
        SELECT id, title_$lang as title, description_$lang as description, image_url, link_url, sort_order 
        FROM sliders 
        WHERE status = 'active' 
        ORDER BY sort_order ASC, id ASC
    ");
    $stmt->execute();
    $sliders = $stmt->fetchAll();
    
    // Get featured news (manşet haberler)
    $newsTableExists = false;
    try {
        $checkStmt = $pdo->query("SHOW TABLES LIKE 'news_images'");
        $newsTableExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $newsTableExists = false;
    }
    
    $featuredNews = [];
    if ($newsTableExists) {
        // Check if is_featured column exists
        $columnExists = false;
        try {
            $colCheck = $pdo->query("SHOW COLUMNS FROM news LIKE 'is_featured'");
            $columnExists = $colCheck->rowCount() > 0;
        } catch (Exception $e) {
            $columnExists = false;
        }
        
        if ($columnExists) {
            $newsStmt = $pdo->prepare("
                SELECT n.id, n.title_$lang as title, n.summary_$lang as description,
                       COALESCE(cover_img.image_url, n.image_url) as image_url,
                       CONCAT('haber-detay.php?id=', n.id) as link_url,
                       n.created_at as sort_order
                FROM news n
                LEFT JOIN news_images cover_img ON n.id = cover_img.news_id AND cover_img.is_cover = 1
                WHERE n.status = 'active' AND n.is_featured = 1
                ORDER BY n.created_at DESC
            ");
            $newsStmt->execute();
            $featuredNews = $newsStmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    
    // Merge sliders and featured news
    $allSliders = array_merge($sliders, $featuredNews);
    
    // Fix image URLs - ensure they're accessible
    foreach ($allSliders as &$slider) {
        if (!empty($slider['image_url'])) {
            // If it's already a full URL or data URI, keep it
            if (strpos($slider['image_url'], 'http') === 0 || strpos($slider['image_url'], 'data:') === 0) {
                // Already a full URL or data URI, keep as is
                continue;
            }
            
            // If it's a relative path, add base path
            if (strpos($slider['image_url'], '/') === 0) {
                // Already starts with /, prepend base path
                $slider['image_url'] = $basePath . $slider['image_url'];
            } else {
                // Relative path without /, add base path and /
                $slider['image_url'] = $basePath . '/' . $slider['image_url'];
            }
        }
        
        // Ensure link_url is absolute for featured news
        if (!empty($slider['link_url']) && strpos($slider['link_url'], 'http') !== 0 && strpos($slider['link_url'], 'haber-detay.php') === 0) {
            $slider['link_url'] = $basePath . '/' . $slider['link_url'];
        }
    }
    unset($slider); // Break reference
    
    // Sort by sort_order (for regular sliders) or created_at (for featured news)
    usort($allSliders, function($a, $b) {
        $aOrder = isset($a['sort_order']) ? (is_numeric($a['sort_order']) ? $a['sort_order'] : strtotime($a['sort_order'])) : 0;
        $bOrder = isset($b['sort_order']) ? (is_numeric($b['sort_order']) ? $b['sort_order'] : strtotime($b['sort_order'])) : 0;
        return $aOrder <=> $bOrder;
    });
    
    jsonSuccess('Sliders loaded', ['sliders' => $allSliders]);
} catch (Exception $e) {
    jsonError($e->getMessage(), 500);
}
?>

