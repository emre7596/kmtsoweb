<?php
/**
 * Automatic page creator for menu items
 * Creates pages when menus are added/updated
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Generate a URL slug from title
 */
function generateSlug($title) {
    // Turkish character replacements
    $turkish = ['ş', 'Ş', 'ı', 'İ', 'ğ', 'Ğ', 'ü', 'Ü', 'ö', 'Ö', 'ç', 'Ç'];
    $english = ['s', 's', 'i', 'i', 'g', 'g', 'u', 'u', 'o', 'o', 'c', 'c'];
    $title = str_replace($turkish, $english, $title);
    
    // Convert to lowercase
    $title = mb_strtolower($title, 'UTF-8');
    
    // Remove special characters
    $title = preg_replace('/[^a-z0-9\s-]/', '', $title);
    
    // Replace spaces with hyphens
    $title = preg_replace('/[\s-]+/', '-', $title);
    
    // Remove leading/trailing hyphens
    $title = trim($title, '-');
    
    return $title;
}

/**
 * Create or update a page file for a menu item
 */
function createPageForMenu($menuId, $titleTr, $titleEn, $url = null) {
    $pdo = getDBConnection();
    
    // If URL is provided and it's an external URL, don't create a page
    if ($url && (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0)) {
        return false;
    }
    
    // If URL is provided and it's not .html, don't create a page (assume it's a route)
    if ($url && !preg_match('/\.(html|php)$/i', $url)) {
        return false;
    }
    
    // Generate filename from URL or title
    if ($url && preg_match('/\.(html|php)$/i', $url)) {
        $filename = $url;
    } else {
        // Generate from title
        $slug = generateSlug($titleTr);
        $filename = $slug . '.php';
    }
    
    // Ensure filename doesn't start with /
    $filename = ltrim($filename, '/');
    
    // Don't overwrite existing important files
    $protectedFiles = ['index.php', 'haberler.php', 'haber-detay.php', 'arama.php', 'template-page.php'];
    if (in_array($filename, $protectedFiles)) {
        return false;
    }
    
    $filePath = __DIR__ . '/../' . $filename;
    
    // Get current language for title
    require_once __DIR__ . '/../config/translations.php';
    $currentLang = getLanguage();
    $pageTitle = $currentLang === 'tr' ? $titleTr : $titleEn;
    
    // Create page content
    $pageContent = <<<PHP
<?php
\$pageTitle = "$pageTitle";
include 'includes/page-header.php';
include 'includes/header.php';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                \$currentLang = getLanguage();
                echo htmlspecialchars(\$currentLang === 'tr' ? '$titleTr' : '$titleEn');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <p>Sayfa içeriği buraya gelecek...</p>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
PHP;
    
    // Write file
    $result = file_put_contents($filePath, $pageContent);
    
    if ($result !== false) {
        // Update menu URL if it was auto-generated
        if (!$url || !preg_match('/\.(html|php)$/i', $url)) {
            $stmt = $pdo->prepare("UPDATE menus SET url = :url WHERE id = :id");
            $stmt->execute([
                ':url' => $filename,
                ':id' => $menuId
            ]);
        }
        
        // Create initial page view record for analytics
        try {
            $stmt = $pdo->prepare("
                INSERT INTO page_views (page_url, page_title, views, unique_views)
                VALUES (:page_url, :page_title, 0, 0)
                ON DUPLICATE KEY UPDATE page_title = :page_title
            ");
            $stmt->execute([
                ':page_url' => '/' . $filename,
                ':page_title' => $titleTr
            ]);
        } catch (Exception $e) {
            // Table might not exist yet, ignore error
            error_log('Error creating page view record: ' . $e->getMessage());
        }
        
        return true;
    }
    
    return false;
}

/**
 * Delete page file when menu is deleted
 */
function deletePageForMenu($url) {
    // Only delete if it's a local file
    if (!$url || strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
        return false;
    }
    
    // Don't delete protected files
    $protectedFiles = ['index.php', 'haberler.php', 'haber-detay.php', 'arama.php', 'template-page.php'];
    if (in_array($url, $protectedFiles)) {
        return false;
    }
    
    $filePath = __DIR__ . '/../' . ltrim($url, '/');
    
    if (file_exists($filePath) && is_file($filePath)) {
        return unlink($filePath);
    }
    
    return false;
}


