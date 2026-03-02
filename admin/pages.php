<?php
require_once 'auth.php';
requireLogin();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$pageFile = $_GET['file'] ?? null;
$message = '';
$messageType = '';

// Get all PHP pages in root directory
function getAllPages() {
    $pages = [];
    $rootDir = __DIR__ . '/../';
    $excludedFiles = [
        'index.php',
        'template-page.php',
        'import-content.php',
        'setup_password.php',
        'arama.php',
        'haberler.php',
        'haber-detay.php',
        'duyurular.php',
        'etkinlikler.php',
    ];
    
    $excludedDirs = ['admin', 'api', 'config', 'css', 'js', 'includes', 'functions', 'uploads'];
    
    $files = glob($rootDir . '*.php');
    
    foreach ($files as $file) {
        $filename = basename($file);
        
        if (!in_array($filename, $excludedFiles) && !in_array($filename, $excludedDirs)) {
            $pages[] = [
                'filename' => $filename,
                'path' => $file,
                'size' => filesize($file),
                'modified' => filemtime($file)
            ];
        }
    }
    
    // Sort by modified date (newest first)
    usort($pages, function($a, $b) {
        return $b['modified'] - $a['modified'];
    });
    
    return $pages;
}

// Get page content
function getPageContent($filename) {
    $filePath = __DIR__ . '/../' . $filename;
    
    if (!file_exists($filePath)) {
        return null;
    }
    
    $content = file_get_contents($filePath);
    
    // Extract page title ($pageTitle variable)
    preg_match('/\$pageTitle\s*=\s*"([^"]*)";/', $content, $titleMatch);
    $title = $titleMatch[1] ?? '';
    
    // Extract H1 heading (page heading) - try to find the echo statement
    preg_match('/echo htmlspecialchars\(\$currentLang === [\'"]tr[\'"] \? [\'"]([^\'"]*)[\'"] : [\'"]([^\'"]*)[\'"]\);/s', $content, $h1Match);
    $h1TitleTr = $h1Match[1] ?? '';
    $h1TitleEn = $h1Match[2] ?? '';
    
    // If still not found, use pageTitle as fallback
    if (empty($h1TitleTr)) {
        $h1TitleTr = $title;
        $h1TitleEn = $title;
    }
    
    // Extract content - check if it's multilingual (has PHP language check)
    $contentTr = '';
    $contentEn = '';
    
    // If a page provides admin markers, extract content inside markers first
    if (preg_match('/<!-- ADMIN_CONTENT_START -->(.*?)<!-- ADMIN_CONTENT_END -->/s', $content, $adminBlockMatch)) {
        $adminBlock = $adminBlockMatch[1];
        if (preg_match('/\$contentTr\s*=\s*<<<\s*[\'"]?CONTENT_TR[\'"]?\s*\n(.*?)\nCONTENT_TR\s*;/s', $adminBlock, $heredocTrMatch) &&
            preg_match('/\$contentEn\s*=\s*<<<\s*[\'"]?CONTENT_EN[\'"]?\s*\n(.*?)\nCONTENT_EN\s*;/s', $adminBlock, $heredocEnMatch)) {
            $contentTr = $heredocTrMatch[1];
            $contentEn = $heredocEnMatch[1];
        }
    }

    // Try to find multilingual content pattern - look for heredoc syntax first
    // Pattern: $contentTr = <<<'CONTENT_TR' ... CONTENT_TR;
    if (preg_match('/\$contentTr\s*=\s*<<<\s*[\'"]?CONTENT_TR[\'"]?\s*\n(.*?)\nCONTENT_TR\s*;/s', $content, $heredocTrMatch) &&
        preg_match('/\$contentEn\s*=\s*<<<\s*[\'"]?CONTENT_EN[\'"]?\s*\n(.*?)\nCONTENT_EN\s*;/s', $content, $heredocEnMatch)) {
        // Heredoc format found
        $contentTr = $heredocTrMatch[1];
        $contentEn = $heredocEnMatch[1];
        
        // Preserve dynamic placeholders for faaliyet-raporu.php
        if (strpos($filename, 'faaliyet-raporu.php') !== false) {
            // Keep placeholders as they are - they will be replaced at runtime
            // No need to modify them here
        }
    } else {
        // Try to find echo statement with language check
        // Pattern: echo $currentLang === 'tr' ? '...' : '...';
        preg_match('/echo\s+\$currentLang\s*===\s*[\'"]tr[\'"]\s*\?\s*[\'"](.*?)[\'"]\s*:\s*[\'"](.*?)[\'"]\s*;/s', $content, $echoMatch);
        
        if (!empty($echoMatch[1]) && !empty($echoMatch[2])) {
            // Multilingual content found - decode escaped characters
            $contentTr = stripcslashes($echoMatch[1]);
            $contentEn = stripcslashes($echoMatch[2]);
        } else {
            // Try to find echo with variables
            // Pattern: echo $currentLang === 'tr' ? $contentTr : $contentEn;
            if (preg_match('/\$contentTr\s*=\s*[\'"](.*?)[\'"]\s*;/s', $content, $varTrMatch) &&
                preg_match('/\$contentEn\s*=\s*[\'"](.*?)[\'"]\s*;/s', $content, $varEnMatch)) {
                $contentTr = stripcslashes($varTrMatch[1]);
                $contentEn = stripcslashes($varEnMatch[1]);
            } else {
                // Single language content - extract normally
                preg_match('/<!-- İçerik buraya gelecek -->\s*<div[^>]*>\s*(.*?)\s*<\/div>/s', $content, $contentMatch);
                $pageContent = $contentMatch[1] ?? '';
                
                // If content not found, try alternative pattern
                if (empty($pageContent)) {
                    preg_match('/<!-- İçerik buraya gelecek -->\s*(.*?)\s*<\/div>\s*<\/div>\s*<\/section>/s', $content, $contentMatch);
                    $pageContent = $contentMatch[1] ?? '';
                    // Remove the outer div wrapper
                    $pageContent = preg_replace('/^<div[^>]*>/', '', $pageContent);
                    $pageContent = preg_replace('/<\/div>\s*<\/div>\s*<\/section>.*$/s', '', $pageContent);
                }
                
                // Clean up the content
                $pageContent = trim($pageContent);
                
                // Use same content for both languages
                $contentTr = $pageContent;
                $contentEn = $pageContent;
            }
        }
    }
    
    // Helper function to clean content
    function cleanContent($content) {
        $content = trim($content);
        
        // Remove broken HTML tags first
        $content = preg_replace('/<divuk-[^>]*>/i', '', $content);
        $content = preg_replace('/<div[^>]*>\s*<\/div>/i', '', $content);
        $content = preg_replace('/<[^>]*style=\'[^\']*\'[^>]*>/i', '', $content);
        
        // Use DOM to properly parse and clean content
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $content);
        libxml_clear_errors();
        $dom->encoding = 'UTF-8';
        
        $xpath = new DOMXPath($dom);
        $allElements = $xpath->query('//p | //h1 | //h2 | //h3 | //h4 | //h5 | //h6 | //ul | //ol | //li | //img | //div[p or h1 or h2 or h3 or h4 or h5 or h6]');
        
        $seenTexts = [];
        $cleanedElements = [];
        
        foreach ($allElements as $element) {
            $text = trim($element->textContent);
            $text = preg_replace('/\s+/', ' ', $text);
            
            // Skip empty elements (except images)
            if (empty($text) && $element->nodeName !== 'img') {
                continue;
            }
            
            // For images, keep them
            if ($element->nodeName === 'img') {
                $imgHTML = $dom->saveHTML($element);
                // Clean up image attributes
                $imgHTML = preg_replace('/\s+width="[^"]*"/i', '', $imgHTML);
                $imgHTML = preg_replace('/\s+height="[^"]*"/i', '', $imgHTML);
                $imgHTML = preg_replace('/\s+class="[^"]*"/i', '', $imgHTML);
                $cleanedElements[] = $imgHTML;
                continue;
            }
            
            // Check for duplicates (90% similarity threshold)
            $isDuplicate = false;
            foreach ($seenTexts as $seenText) {
                if (strlen($text) > 20 && strlen($seenText) > 20) {
                    similar_text($text, $seenText, $percent);
                    if ($percent > 90) {
                        $isDuplicate = true;
                        break;
                    }
                } elseif ($text === $seenText && strlen($text) > 10) {
                    $isDuplicate = true;
                    break;
                }
            }
            
            if (!$isDuplicate && strlen($text) > 5) {
                $seenTexts[] = $text;
                $elementHTML = $dom->saveHTML($element);
                // Clean up attributes
                $elementHTML = preg_replace('/\s+style="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+class="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+id="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+font-family="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+font-size="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+font-weight="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+color="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+background-color="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+margin-[^=]*="[^"]*"/i', '', $elementHTML);
                $elementHTML = preg_replace('/\s+padding-[^=]*="[^"]*"/i', '', $elementHTML);
                $cleanedElements[] = $elementHTML;
            }
        }
        
        $content = implode("\n", $cleanedElements);
        
        // Final cleanup
        $content = preg_replace('/\s+/', ' ', $content);
        $content = preg_replace('/>\s+</', '><', $content);
        $content = trim($content);
        
        return $content;
    }
    
    // Clean up both contents unless the page requires structured HTML
    $skipCleanFiles = ['kapasite-raporu.php', 'yerli-mali-belgesi.php', 'is-makinesi-tescili.php', 'tse.php', 'uluslararasi-ticaret.php', 'sayisal-takograf.php', 'proje.php', 'girisimci-rehberi.php', 'egitimler.php', 'guncel-mevzuatlar.php', 'kampanya.php', 'kmtso-akademi.php', 'kvkk.php', 'online-hizmetler.php', 'online-islemler.php', 'sertifikalar.php', 'kahramanmaras-hakkinda.php', 'sss.php', 'ihracatci-firma-listesi.php', 'uye-dagilimlari.php', 'iletisim-formu.php', 'is-basvuru-formu.php'];
    if (!in_array($filename, $skipCleanFiles, true)) {
        $contentTr = cleanContent($contentTr);
        $contentEn = cleanContent($contentEn);
    }
    
    $sidebarTr = '';
    $mainTr = $contentTr;
    $sidebarEn = '';
    $mainEn = $contentEn;
    if ($filename === 'kapasite-raporu.php') {
        if (preg_match('/<!-- SIDEBAR_START -->(.*?)<!-- SIDEBAR_END -->/s', $contentTr, $m)) {
            $sidebarTr = trim($m[1]);
        }
        if (preg_match('/<!-- MAIN_START -->(.*?)<!-- MAIN_END -->/s', $contentTr, $m)) {
            $mainTr = trim($m[1]);
        }
        if (preg_match('/<!-- SIDEBAR_START -->(.*?)<!-- SIDEBAR_END -->/s', $contentEn, $m)) {
            $sidebarEn = trim($m[1]);
        }
        if (preg_match('/<!-- MAIN_START -->(.*?)<!-- MAIN_END -->/s', $contentEn, $m)) {
            $mainEn = trim($m[1]);
        }
    }

    return [
        'title' => $title,
        'h1_title_tr' => $h1TitleTr,
        'h1_title_en' => $h1TitleEn,
        'content_tr' => $contentTr,
        'content_en' => $contentEn,
        'content' => $contentTr, // Keep for backward compatibility
        'full_content' => $content,
        'sidebar_tr' => $sidebarTr,
        'sidebar_en' => $sidebarEn,
        'main_tr' => $mainTr,
        'main_en' => $mainEn
    ];
}

// Save page content
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    $filename = $_POST['filename'] ?? '';
    $title = $_POST['title'] ?? '';
    $h1TitleTr = $_POST['h1_title_tr'] ?? '';
    $h1TitleEn = $_POST['h1_title_en'] ?? '';
    $contentTr = $_POST['content_tr'] ?? '';
    $contentEn = $_POST['content_en'] ?? '';
    // Backward compatibility
    $content = $_POST['content'] ?? $contentTr;
    $mainTr = $_POST['main_tr'] ?? '';
    $mainEn = $_POST['main_en'] ?? '';
    $sidebarTr = $_POST['sidebar_tr'] ?? '';
    $sidebarEn = $_POST['sidebar_en'] ?? '';
    
    if ($filename && file_exists(__DIR__ . '/../' . $filename)) {
        $filePath = __DIR__ . '/../' . $filename;
        $fileContent = file_get_contents($filePath);
        
        // Update $pageTitle variable
        $fileContent = preg_replace(
            '/\$pageTitle\s*=\s*"[^"]*";/',
            '$pageTitle = "' . addslashes($title) . '";',
            $fileContent
        );
        
        // Update H1 heading (both TR and EN)
        // First, try to find and replace just the echo statement inside H1
        $h1EchoPattern = '/echo htmlspecialchars\(\$currentLang === [\'"]tr[\'"] \? [\'"]([^\'"]*)[\'"] : [\'"]([^\'"]*)[\'"]\);/s';
        if (preg_match($h1EchoPattern, $fileContent)) {
            $fileContent = preg_replace(
                $h1EchoPattern,
                'echo htmlspecialchars($currentLang === \'tr\' ? \'' . addslashes($h1TitleTr) . '\' : \'' . addslashes($h1TitleEn) . '\');',
                $fileContent
            );
        } else {
            // If echo statement not found, try to replace entire H1 block
            $h1FullPattern = '/<h1[^>]*>.*?<\/h1>/s';
            $h1Replacement = '<h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">' . "\n";
            $h1Replacement .= '                <?php ' . "\n";
            $h1Replacement .= '                require_once \'config/translations.php\';' . "\n";
            $h1Replacement .= '                $currentLang = getLanguage();' . "\n";
            $h1Replacement .= '                echo htmlspecialchars($currentLang === \'tr\' ? \'' . addslashes($h1TitleTr) . '\' : \'' . addslashes($h1TitleEn) . '\');' . "\n";
            $h1Replacement .= '                ?>' . "\n";
            $h1Replacement .= '            </h1>';
            
            if (preg_match($h1FullPattern, $fileContent)) {
                $fileContent = preg_replace($h1FullPattern, $h1Replacement, $fileContent, 1);
            } else {
                // If H1 not found at all, insert it before content section
                $h1Insert = '            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">' . "\n";
                $h1Insert .= '                <?php ' . "\n";
                $h1Insert .= '                require_once \'config/translations.php\';' . "\n";
                $h1Insert .= '                $currentLang = getLanguage();' . "\n";
                $h1Insert .= '                echo htmlspecialchars($currentLang === \'tr\' ? \'' . addslashes($h1TitleTr) . '\' : \'' . addslashes($h1TitleEn) . '\');' . "\n";
                $h1Insert .= '                ?>' . "\n";
                $h1Insert .= '            </h1>' . "\n";
                $h1Insert .= '            ' . "\n";
                
                // Insert before <!-- İçerik buraya gelecek --> or before first content div
                if (strpos($fileContent, '<!-- İçerik buraya gelecek -->') !== false) {
                    $fileContent = preg_replace(
                        '/(<!-- İçerik buraya gelecek -->)/',
                        $h1Insert . '$1',
                        $fileContent,
                        1
                    );
                } else {
                    $fileContent = preg_replace(
                        '/(<div class="container">)/',
                        '$1' . "\n" . $h1Insert,
                        $fileContent,
                        1
                    );
                }
            }
        }
        
        // Update content - multilingual
        // Use heredoc syntax for better handling of long HTML content
        // Generate unique identifiers for heredoc
        $heredocIdTr = 'CONTENT_TR';
        $heredocIdEn = 'CONTENT_EN';

        if ($filename === 'kapasite-raporu.php') {
            $mainTr = $mainTr !== '' ? $mainTr : $contentTr;
            $mainEn = $mainEn !== '' ? $mainEn : $contentEn;
            $contentTr = "<!-- SIDEBAR_START -->\n" . $sidebarTr . "\n<!-- SIDEBAR_END -->\n\n<!-- MAIN_START -->\n" . $mainTr . "\n<!-- MAIN_END -->";
            $contentEn = "<!-- SIDEBAR_START -->\n" . $sidebarEn . "\n<!-- SIDEBAR_END -->\n\n<!-- MAIN_START -->\n" . $mainEn . "\n<!-- MAIN_END -->";
        }
        
        // Escape content for heredoc
        $contentTrEscaped = str_replace(['$', '<<<', '<<<CONTENT_TR', '<<<CONTENT_EN'], ['\$', '&lt;&lt;&lt;', '&lt;&lt;&lt;CONTENT_TR', '&lt;&lt;&lt;CONTENT_EN'], $contentTr);
        $contentEnEscaped = str_replace(['$', '<<<', '<<<CONTENT_TR', '<<<CONTENT_EN'], ['\$', '&lt;&lt;&lt;', '&lt;&lt;&lt;CONTENT_TR', '&lt;&lt;&lt;CONTENT_EN'], $contentEn);
        
        $newContentDiv = '<div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">' . "\n";
        $newContentDiv .= '                <?php ' . "\n";
        $newContentDiv .= '                require_once \'config/translations.php\';' . "\n";
        $newContentDiv .= '                $currentLang = getLanguage();' . "\n";
        $newContentDiv .= '                ' . "\n";
        $newContentDiv .= '                $contentTr = <<<' . $heredocIdTr . "\n";
        $newContentDiv .= $contentTr . "\n";
        $newContentDiv .= $heredocIdTr . ";\n";
        $newContentDiv .= '                ' . "\n";
        $newContentDiv .= '                $contentEn = <<<' . $heredocIdEn . "\n";
        $newContentDiv .= $contentEn . "\n";
        $newContentDiv .= $heredocIdEn . ";\n";
        $newContentDiv .= '                ' . "\n";
        $newContentDiv .= '                echo $currentLang === \'tr\' ? $contentTr : $contentEn;' . "\n";
        $newContentDiv .= '                ?>' . "\n";
        $newContentDiv .= '            </div>';
        
        // Try multiple patterns to find and replace content
        $replaced = false;

        $heredocUpdateFiles = ['kapasite-raporu.php', 'yerli-mali-belgesi.php', 'is-makinesi-tescili.php', 'tse.php', 'uluslararasi-ticaret.php', 'sayisal-takograf.php', 'proje.php', 'girisimci-rehberi.php', 'egitimler.php', 'guncel-mevzuatlar.php', 'kampanya.php', 'kmtso-akademi.php', 'kvkk.php', 'online-hizmetler.php', 'sertifikalar.php', 'kahramanmaras-hakkinda.php', 'sss.php', 'ihracatci-firma-listesi.php'];
        if (in_array($filename, $heredocUpdateFiles, true)) {
            $contentTrDef = '$contentTr = <<<' . $heredocIdTr . "\n" . $contentTr . "\n" . $heredocIdTr . ";\n";
            $contentEnDef = '$contentEn = <<<' . $heredocIdEn . "\n" . $contentEn . "\n" . $heredocIdEn . ";\n";
            $fileContent = preg_replace(
                '/\$contentTr\s*=\s*<<<\s*[\'"]?CONTENT_TR[\'"]?\s*\n.*?\nCONTENT_TR\s*;/s',
                $contentTrDef,
                $fileContent,
                1
            );
            $fileContent = preg_replace(
                '/\$contentEn\s*=\s*<<<\s*[\'"]?CONTENT_EN[\'"]?\s*\n.*?\nCONTENT_EN\s*;/s',
                $contentEnDef,
                $fileContent,
                1
            );
            $replaced = true;
        }

        // If admin markers exist, replace the marked block first
        if (!$replaced && preg_match('/<!-- ADMIN_CONTENT_START -->(.*?)<!-- ADMIN_CONTENT_END -->/s', $fileContent)) {
            $fileContent = preg_replace(
                '/<!-- ADMIN_CONTENT_START -->(.*?)<!-- ADMIN_CONTENT_END -->/s',
                '<!-- ADMIN_CONTENT_START -->' . "\n" . $newContentDiv . "\n" . '<!-- ADMIN_CONTENT_END -->',
                $fileContent,
                1
            );
            $replaced = true;
        }
        
        // Pattern 1: Look for <!-- İçerik buraya gelecek --> followed by div with PHP content
        // Match more specifically - from comment to closing div tag (non-greedy, stop at first closing div)
        if (preg_match('/<!-- İçerik buraya gelecek -->\s*\n\s*<div[^>]*>.*?<\/div>/s', $fileContent)) {
            $fileContent = preg_replace(
                '/<!-- İçerik buraya gelecek -->\s*\n\s*<div[^>]*>.*?<\/div>/s',
                '<!-- İçerik buraya gelecek -->' . "\n" . '            ' . $newContentDiv,
                $fileContent,
                1
            );
            $replaced = true;
        }
        // Pattern 2: Look for existing heredoc content blocks inside div (more specific)
        // Match div containing heredoc blocks
        elseif (preg_match('/<div[^>]*style="[^"]*background:\s*white[^"]*"[^>]*>.*?\$contentTr\s*=\s*<<<[\'"]?CONTENT_TR[\'"]?\s*\n.*?\nCONTENT_TR\s*;.*?\$contentEn\s*=\s*<<<[\'"]?CONTENT_EN[\'"]?\s*\n.*?\nCONTENT_EN\s*;.*?echo.*?\?>.*?<\/div>/s', $fileContent)) {
            $fileContent = preg_replace(
                '/<div[^>]*style="[^"]*background:\s*white[^"]*"[^>]*>.*?\$contentTr\s*=\s*<<<[\'"]?CONTENT_TR[\'"]?\s*\n.*?\nCONTENT_TR\s*;.*?\$contentEn\s*=\s*<<<[\'"]?CONTENT_EN[\'"]?\s*\n.*?\nCONTENT_EN\s*;.*?echo.*?\?>.*?<\/div>/s',
                $newContentDiv,
                $fileContent,
                1
            );
            $replaced = true;
        }
        // Pattern 2b: Look for any div containing heredoc blocks (fallback)
        elseif (preg_match('/<div[^>]*>.*?\$contentTr\s*=\s*<<<[\'"]?CONTENT_TR[\'"]?\s*\n.*?\nCONTENT_TR\s*;.*?\$contentEn\s*=\s*<<<[\'"]?CONTENT_EN[\'"]?\s*\n.*?\nCONTENT_EN\s*;.*?echo.*?\?>.*?<\/div>/s', $fileContent)) {
            $fileContent = preg_replace(
                '/<div[^>]*>.*?\$contentTr\s*=\s*<<<[\'"]?CONTENT_TR[\'"]?\s*\n.*?\nCONTENT_TR\s*;.*?\$contentEn\s*=\s*<<<[\'"]?CONTENT_EN[\'"]?\s*\n.*?\nCONTENT_EN\s*;.*?echo.*?\?>.*?<\/div>/s',
                $newContentDiv,
                $fileContent,
                1
            );
            $replaced = true;
        }
        // Pattern 3: Look for div with style containing PHP echo
        elseif (preg_match('/<div[^>]*style="[^"]*background:\s*white[^"]*"[^>]*>.*?<\?php.*?echo.*?\?>.*?<\/div>/s', $fileContent)) {
            $fileContent = preg_replace(
                '/<div[^>]*style="[^"]*background:\s*white[^"]*"[^>]*>.*?<\?php.*?echo.*?\?>.*?<\/div>/s',
                $newContentDiv,
                $fileContent,
                1
            );
            $replaced = true;
        }
        
        // If no pattern matched, try to insert before footer
        if (!$replaced) {
            // Find the last content div before footer
            if (preg_match('/(.*)(<\?php include [\'"]includes\/footer\.php[\'"]; \?>)/s', $fileContent, $matches)) {
                $fileContent = $matches[1] . $newContentDiv . "\n\n    " . $matches[2];
            } else {
                $fileContent = str_replace(
                    '<?php include \'includes/footer.php\'; ?>',
                    $newContentDiv . "\n\n    <?php include 'includes/footer.php'; ?>",
                    $fileContent
                );
            }
        }
        
        // Debug: Log what we're trying to save
        error_log("Saving file: $filePath");
        error_log("Content length: " . strlen($fileContent));
        
        // Check if directory is writable
        $dir = dirname($filePath);
        if (!is_writable($dir)) {
            $message = 'Dosya dizini yazılabilir değil! Lütfen dosya izinlerini kontrol edin.';
            $messageType = 'error';
        } elseif (file_put_contents($filePath, $fileContent)) {
            $message = 'Sayfa başarıyla güncellendi!';
            $messageType = 'success';
        } else {
            $message = 'Sayfa güncellenirken bir hata oluştu! Dosya yazma izni olmayabilir.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz dosya!';
        $messageType = 'error';
    }
}

// Handle activity reports file management (AJAX)
// Handle GET requests for AJAX endpoints
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action === 'get_women_magazine') {
        header('Content-Type: application/json; charset=utf-8');
        $id = intval($_GET['id'] ?? 0);
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM women_entrepreneurs_magazines WHERE id = ?");
            $stmt->execute([$id]);
            $magazine = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($magazine) {
                echo json_encode(['success' => true, 'magazine' => $magazine]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Dergi bulunamadı']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && !isset($_POST['save_page'])) {
    header('Content-Type: application/json');
    
    // Check if activity_reports table exists, create if not
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS activity_reports (
                id INT AUTO_INCREMENT PRIMARY KEY,
                year INT NOT NULL,
                title_tr VARCHAR(255) NOT NULL,
                title_en VARCHAR(255) NOT NULL,
                file_url VARCHAR(500) NOT NULL,
                sort_order INT DEFAULT 0,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_year (year),
                INDEX idx_status (status),
                INDEX idx_sort_order (sort_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    } catch (PDOException $e) {
        // Table might already exist, ignore
    }
    
    if ($_POST['action'] === 'add_activity_report') {
        $year = intval($_POST['year'] ?? date('Y'));
        $titleTr = $_POST['title_tr'] ?? '';
        $titleEn = $_POST['title_en'] ?? '';
        $fileUrl = $_POST['file_url'] ?? '';
        
        if (empty($fileUrl)) {
            echo json_encode(['success' => false, 'error' => 'Dosya URL\'si gerekli']);
            exit;
        }
        
        if (empty($titleTr)) {
            $titleTr = $year . ' Yılı Faaliyet Raporu';
        }
        if (empty($titleEn)) {
            $titleEn = $year . ' Annual Activity Report';
        }
        
        // Get max sort_order for this year
        $stmt = $pdo->prepare("SELECT MAX(sort_order) as max_order FROM activity_reports WHERE year = ?");
        $stmt->execute([$year]);
        $maxOrder = $stmt->fetch(PDO::FETCH_ASSOC)['max_order'] ?? 0;
        
        $stmt = $pdo->prepare("
            INSERT INTO activity_reports (year, title_tr, title_en, file_url, sort_order, status)
            VALUES (?, ?, ?, ?, ?, 'active')
        ");
        
        if ($stmt->execute([$year, $titleTr, $titleEn, $fileUrl, $maxOrder + 1])) {
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
        }
        exit;
    }
    
    if ($_POST['action'] === 'delete_activity_report') {
        $id = intval($_POST['id'] ?? 0);
        
        $stmt = $pdo->prepare("SELECT file_url FROM activity_reports WHERE id = ?");
        $stmt->execute([$id]);
        $report = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($report) {
            // Delete file
            $filePath = __DIR__ . '/../' . $report['file_url'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM activity_reports WHERE id = ?");
            if ($stmt->execute([$id])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Rapor bulunamadı']);
        }
        exit;
    }
    
    if ($_POST['action'] === 'update_activity_report') {
        $id = intval($_POST['id'] ?? 0);
        $year = intval($_POST['year'] ?? date('Y'));
        $titleTr = $_POST['title_tr'] ?? '';
        $titleEn = $_POST['title_en'] ?? '';
        $fileUrl = $_POST['file_url'] ?? '';
        $sortOrder = intval($_POST['sort_order'] ?? 0);
        
        $stmt = $pdo->prepare("
            UPDATE activity_reports 
            SET year = ?, title_tr = ?, title_en = ?, file_url = ?, sort_order = ?
            WHERE id = ?
        ");
        
        if ($stmt->execute([$year, $titleTr, $titleEn, $fileUrl, $sortOrder, $id])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
        }
        exit;
    }
    
    if ($_POST['action'] === 'upload_activity_report_file') {
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'error' => 'Dosya yüklenemedi']);
            exit;
        }
        
        $file = $_FILES['file'];
        $allowedTypes = ['application/pdf'];
        $maxSize = 50 * 1024 * 1024; // 50MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['success' => false, 'error' => 'Sadece PDF dosyaları yüklenebilir']);
            exit;
        }
        
        if ($file['size'] > $maxSize) {
            echo json_encode(['success' => false, 'error' => 'Dosya boyutu 50MB\'dan büyük olamaz']);
            exit;
        }
        
        $uploadDir = __DIR__ . '/../uploads/activity-reports/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = 'faaliyet-raporu-' . date('Y') . '-' . uniqid() . '.pdf';
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $fileUrl = 'uploads/activity-reports/' . $fileName;
            echo json_encode(['success' => true, 'url' => $fileUrl, 'filename' => $fileName]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Dosya kaydedilemedi']);
        }
        exit;
    }
    
    // Monthly Bulletins Management
    if ($_POST['action'] === 'add_monthly_bulletin') {
        $year = intval($_POST['year'] ?? date('Y'));
        $month = intval($_POST['month'] ?? 1);
        $fileUrl = $_POST['file_url'] ?? '';
        
        $monthNamesTr = ['', 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
        $monthNamesEn = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        if (empty($fileUrl) || $month < 1 || $month > 12) {
            echo json_encode(['success' => false, 'error' => 'Geçersiz veri']);
            exit;
        }
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS monthly_bulletins (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    year INT NOT NULL,
                    month INT NOT NULL,
                    month_name_tr VARCHAR(50) NOT NULL,
                    month_name_en VARCHAR(50) NOT NULL,
                    file_url VARCHAR(500) NOT NULL,
                    sort_order INT DEFAULT 0,
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_year (year),
                    INDEX idx_month (month),
                    INDEX idx_status (status),
                    INDEX idx_sort_order (sort_order),
                    UNIQUE KEY unique_year_month (year, month)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            $stmt = $pdo->prepare("
                INSERT INTO monthly_bulletins (year, month, month_name_tr, month_name_en, file_url, sort_order, status)
                VALUES (?, ?, ?, ?, ?, ?, 'active')
                ON DUPLICATE KEY UPDATE 
                    file_url = VALUES(file_url),
                    month_name_tr = VALUES(month_name_tr),
                    month_name_en = VALUES(month_name_en),
                    status = 'active'
            ");
            
            if ($stmt->execute([$year, $month, $monthNamesTr[$month], $monthNamesEn[$month], $fileUrl, $month])) {
                echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'delete_monthly_bulletin') {
        $id = intval($_POST['id'] ?? 0);
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS monthly_bulletins (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    year INT NOT NULL,
                    month INT NOT NULL,
                    month_name_tr VARCHAR(50) NOT NULL,
                    month_name_en VARCHAR(50) NOT NULL,
                    file_url VARCHAR(500) NOT NULL,
                    sort_order INT DEFAULT 0,
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_year (year),
                    INDEX idx_month (month),
                    INDEX idx_status (status),
                    INDEX idx_sort_order (sort_order),
                    UNIQUE KEY unique_year_month (year, month)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            $stmt = $pdo->prepare("SELECT file_url FROM monthly_bulletins WHERE id = ?");
            $stmt->execute([$id]);
            $bulletin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($bulletin) {
                $filePath = __DIR__ . '/../' . $bulletin['file_url'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
                
                $stmt = $pdo->prepare("DELETE FROM monthly_bulletins WHERE id = ?");
                if ($stmt->execute([$id])) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Bülten bulunamadı']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'upload_monthly_bulletin_file') {
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'error' => 'Dosya yüklenemedi']);
            exit;
        }
        
        $file = $_FILES['file'];
        $allowedTypes = ['application/pdf'];
        $maxSize = 50 * 1024 * 1024; // 50MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['success' => false, 'error' => 'Sadece PDF dosyaları yüklenebilir']);
            exit;
        }
        
        if ($file['size'] > $maxSize) {
            echo json_encode(['success' => false, 'error' => 'Dosya boyutu 50MB\'dan büyük olamaz']);
            exit;
        }
        
        $year = intval($_POST['year'] ?? date('Y'));
        $month = intval($_POST['month'] ?? date('m'));
        
        $uploadDir = __DIR__ . '/../uploads/bulletins/' . $year . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $fileUrl = 'uploads/bulletins/' . $year . '/' . $fileName;
            echo json_encode(['success' => true, 'url' => $fileUrl, 'filename' => $fileName]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Dosya kaydedilemedi']);
        }
        exit;
    }
    
    // E-Bulletins Management
    if ($_POST['action'] === 'add_ebulletin') {
        $issueNumber = intval($_POST['issue_number'] ?? 1);
        $titleTr = $_POST['title_tr'] ?? '';
        $titleEn = $_POST['title_en'] ?? '';
        $fileUrl = $_POST['file_url'] ?? '';
        
        if (empty($fileUrl)) {
            echo json_encode(['success' => false, 'error' => 'Dosya URL\'si gerekli']);
            exit;
        }
        
        if (empty($titleTr)) {
            $titleTr = 'E-Bülten ' . $issueNumber . '. Sayı';
        }
        if (empty($titleEn)) {
            $titleEn = 'E-Bulletin Issue ' . $issueNumber;
        }
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS e_bulletins (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    issue_number INT NOT NULL,
                    title_tr VARCHAR(255) NOT NULL,
                    title_en VARCHAR(255) NOT NULL,
                    file_url VARCHAR(500) NOT NULL,
                    sort_order INT DEFAULT 0,
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_issue_number (issue_number),
                    INDEX idx_status (status),
                    INDEX idx_sort_order (sort_order),
                    UNIQUE KEY unique_issue_number (issue_number)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            $stmt = $pdo->prepare("
                INSERT INTO e_bulletins (issue_number, title_tr, title_en, file_url, sort_order, status)
                VALUES (?, ?, ?, ?, ?, 'active')
                ON DUPLICATE KEY UPDATE 
                    title_tr = VALUES(title_tr),
                    title_en = VALUES(title_en),
                    file_url = VALUES(file_url),
                    status = 'active'
            ");
            
            if ($stmt->execute([$issueNumber, $titleTr, $titleEn, $fileUrl, $issueNumber])) {
                echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'delete_ebulletin') {
        $id = intval($_POST['id'] ?? 0);
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS e_bulletins (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    issue_number INT NOT NULL,
                    title_tr VARCHAR(255) NOT NULL,
                    title_en VARCHAR(255) NOT NULL,
                    file_url VARCHAR(500) NOT NULL,
                    sort_order INT DEFAULT 0,
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_issue_number (issue_number),
                    INDEX idx_status (status),
                    INDEX idx_sort_order (sort_order),
                    UNIQUE KEY unique_issue_number (issue_number)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            $stmt = $pdo->prepare("SELECT file_url FROM e_bulletins WHERE id = ?");
            $stmt->execute([$id]);
            $ebulletin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($ebulletin) {
                $filePath = __DIR__ . '/../' . $ebulletin['file_url'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
                
                $stmt = $pdo->prepare("DELETE FROM e_bulletins WHERE id = ?");
                if ($stmt->execute([$id])) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'E-Bülten bulunamadı']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'upload_ebulletin_file') {
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'error' => 'Dosya yüklenemedi']);
            exit;
        }
        
        $file = $_FILES['file'];
        $allowedTypes = ['application/pdf'];
        $maxSize = 50 * 1024 * 1024; // 50MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['success' => false, 'error' => 'Sadece PDF dosyaları yüklenebilir']);
            exit;
        }
        
        if ($file['size'] > $maxSize) {
            echo json_encode(['success' => false, 'error' => 'Dosya boyutu 50MB\'dan büyük olamaz']);
            exit;
        }
        
        $uploadDir = __DIR__ . '/../uploads/ebulletin/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = 'ebulletin-' . uniqid() . '.pdf';
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $fileUrl = 'uploads/ebulletin/' . $fileName;
            echo json_encode(['success' => true, 'url' => $fileUrl, 'filename' => $fileName]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Dosya kaydedilemedi']);
        }
        exit;
    }
    
    // Women Entrepreneurs Digital Magazine Management
    if ($_POST['action'] === 'add_women_magazine') {
        $issueNumber = intval($_POST['issue_number'] ?? 1);
        $titleTr = $_POST['title_tr'] ?? '';
        $titleEn = $_POST['title_en'] ?? '';
        $coverImage = $_POST['cover_image'] ?? '';
        $publicationDate = $_POST['publication_date'] ?? date('Y-m-d');
        $descriptionTr = $_POST['description_tr'] ?? '';
        $descriptionEn = $_POST['description_en'] ?? '';
        
        if (empty($titleTr)) {
            $titleTr = 'Kadın Girişimciler Dergisi ' . $issueNumber . '. Sayı';
        }
        if (empty($titleEn)) {
            $titleEn = 'Women Entrepreneurs Magazine Issue ' . $issueNumber;
        }
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazines (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    issue_number INT NOT NULL,
                    title_tr VARCHAR(255) NOT NULL,
                    title_en VARCHAR(255) NOT NULL,
                    cover_image VARCHAR(500),
                    html_path VARCHAR(500) COMMENT 'HTML dergi dosyasının yolu (index.html)',
                    publication_date DATE,
                    description_tr TEXT,
                    description_en TEXT,
                    sort_order INT DEFAULT 0,
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_issue_number (issue_number),
                    INDEX idx_status (status),
                    INDEX idx_sort_order (sort_order),
                    UNIQUE KEY unique_issue_number (issue_number)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            // Add html_path column if table exists
            try {
                $pdo->exec("ALTER TABLE women_entrepreneurs_magazines ADD COLUMN html_path VARCHAR(500) AFTER cover_image");
            } catch (PDOException $e) {
                // Column might already exist, ignore
            }
            
            // Check if magazine with this issue number already exists
            $checkStmt = $pdo->prepare("SELECT id FROM women_entrepreneurs_magazines WHERE issue_number = ?");
            $checkStmt->execute([$issueNumber]);
            $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existing) {
                // Update existing magazine
                $stmt = $pdo->prepare("
                    UPDATE women_entrepreneurs_magazines 
                    SET title_tr = ?, title_en = ?, cover_image = ?, publication_date = ?, description_tr = ?, description_en = ?, status = 'active'
                    WHERE id = ?
                ");
                if ($stmt->execute([$titleTr, $titleEn, $coverImage, $publicationDate, $descriptionTr, $descriptionEn, $existing['id']])) {
                    echo json_encode(['success' => true, 'id' => $existing['id'], 'message' => 'Dergi güncellendi']);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Güncelleme hatası']);
                }
            } else {
                // Insert new magazine
                $stmt = $pdo->prepare("
                    INSERT INTO women_entrepreneurs_magazines (issue_number, title_tr, title_en, cover_image, publication_date, description_tr, description_en, sort_order, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')
                ");
                
                if ($stmt->execute([$issueNumber, $titleTr, $titleEn, $coverImage, $publicationDate, $descriptionTr, $descriptionEn, $issueNumber])) {
                    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
                }
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'update_women_magazine') {
        $id = intval($_POST['id'] ?? 0);
        $titleTr = $_POST['title_tr'] ?? '';
        $titleEn = $_POST['title_en'] ?? '';
        $publicationDate = $_POST['publication_date'] ?? date('Y-m-d');
        $descriptionTr = $_POST['description_tr'] ?? '';
        $descriptionEn = $_POST['description_en'] ?? '';
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazines (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    issue_number INT NOT NULL,
                    title_tr VARCHAR(255) NOT NULL,
                    title_en VARCHAR(255) NOT NULL,
                    cover_image VARCHAR(500),
                    html_path VARCHAR(500) COMMENT 'HTML dergi dosyasının yolu (index.html)',
                    publication_date DATE,
                    description_tr TEXT,
                    description_en TEXT,
                    sort_order INT DEFAULT 0,
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_issue_number (issue_number),
                    INDEX idx_status (status),
                    INDEX idx_sort_order (sort_order),
                    UNIQUE KEY unique_issue_number (issue_number)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            // Add description columns if they don't exist
            try {
                $pdo->exec("ALTER TABLE women_entrepreneurs_magazines ADD COLUMN description_tr TEXT AFTER publication_date");
            } catch (PDOException $e) {
                // Column might already exist, ignore
            }
            try {
                $pdo->exec("ALTER TABLE women_entrepreneurs_magazines ADD COLUMN description_en TEXT AFTER description_tr");
            } catch (PDOException $e) {
                // Column might already exist, ignore
            }
            
            // Handle cover image upload
            $coverImage = null;
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['cover_image'];
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                $maxSize = 5 * 1024 * 1024; // 5MB
                
                if (in_array($file['type'], $allowedTypes) && $file['size'] <= $maxSize) {
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $coverDir = __DIR__ . '/../uploads/women-entrepreneurs-magazines/covers/';
                    if (!is_dir($coverDir)) {
                        mkdir($coverDir, 0755, true);
                    }
                    $coverFileName = 'cover-' . $id . '-' . uniqid() . '.' . $ext;
                    $coverPath = $coverDir . $coverFileName;
                    
                    if (move_uploaded_file($file['tmp_name'], $coverPath)) {
                        $coverImage = 'uploads/women-entrepreneurs-magazines/covers/' . $coverFileName;
                        
                        // Delete old cover if exists
                        $stmt = $pdo->prepare("SELECT cover_image FROM women_entrepreneurs_magazines WHERE id = ?");
                        $stmt->execute([$id]);
                        $oldMagazine = $stmt->fetch(PDO::FETCH_ASSOC);
                        if ($oldMagazine && $oldMagazine['cover_image']) {
                            $oldCoverPath = __DIR__ . '/../' . $oldMagazine['cover_image'];
                            if (file_exists($oldCoverPath)) {
                                @unlink($oldCoverPath);
                            }
                        }
                    }
                }
            }
            
            // Update magazine
            if ($coverImage) {
                $stmt = $pdo->prepare("
                    UPDATE women_entrepreneurs_magazines 
                    SET title_tr = ?, title_en = ?, publication_date = ?, description_tr = ?, description_en = ?, cover_image = ?
                    WHERE id = ?
                ");
                $stmt->execute([$titleTr, $titleEn, $publicationDate, $descriptionTr, $descriptionEn, $coverImage, $id]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE women_entrepreneurs_magazines 
                    SET title_tr = ?, title_en = ?, publication_date = ?, description_tr = ?, description_en = ?
                    WHERE id = ?
                ");
                $stmt->execute([$titleTr, $titleEn, $publicationDate, $descriptionTr, $descriptionEn, $id]);
            }
            
            if ($stmt->rowCount() > 0 || $stmt->errorCode() === '00000') {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Güncelleme yapılamadı']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'delete_women_magazine') {
        $id = intval($_POST['id'] ?? 0);
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazines (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    issue_number INT NOT NULL,
                    title_tr VARCHAR(255) NOT NULL,
                    title_en VARCHAR(255) NOT NULL,
                    cover_image VARCHAR(500),
                    html_path VARCHAR(500) COMMENT 'HTML dergi dosyasının yolu (index.html)',
                    publication_date DATE,
                    description_tr TEXT,
                    description_en TEXT,
                    sort_order INT DEFAULT 0,
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_issue_number (issue_number),
                    INDEX idx_status (status),
                    INDEX idx_sort_order (sort_order),
                    UNIQUE KEY unique_issue_number (issue_number)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            // Add html_path column if table exists
            try {
                $pdo->exec("ALTER TABLE women_entrepreneurs_magazines ADD COLUMN html_path VARCHAR(500) AFTER cover_image");
            } catch (PDOException $e) {
                // Column might already exist, ignore
            }
            
            // Get magazine pages to delete images
            $stmt = $pdo->prepare("SELECT image_url FROM women_entrepreneurs_magazine_pages WHERE magazine_id = ?");
            $stmt->execute([$id]);
            $pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($pages as $page) {
                $filePath = __DIR__ . '/../' . $page['image_url'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
            
            // Delete cover image
            $stmt = $pdo->prepare("SELECT cover_image FROM women_entrepreneurs_magazines WHERE id = ?");
            $stmt->execute([$id]);
            $magazine = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($magazine && $magazine['cover_image']) {
                $coverPath = __DIR__ . '/../' . $magazine['cover_image'];
                if (file_exists($coverPath)) {
                    @unlink($coverPath);
                }
            }
            
            // Delete from database (CASCADE will delete pages)
            $stmt = $pdo->prepare("DELETE FROM women_entrepreneurs_magazines WHERE id = ?");
            if ($stmt->execute([$id])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'upload_magazine_cover') {
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'error' => 'Dosya yüklenemedi']);
            exit;
        }
        
        $file = $_FILES['file'];
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $maxSize = 10 * 1024 * 1024; // 10MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['success' => false, 'error' => 'Sadece resim dosyaları yüklenebilir (JPG, PNG, WEBP)']);
            exit;
        }
        
        if ($file['size'] > $maxSize) {
            echo json_encode(['success' => false, 'error' => 'Dosya boyutu 10MB\'dan büyük olamaz']);
            exit;
        }
        
        $uploadDir = __DIR__ . '/../uploads/women-entrepreneurs-magazines/covers/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'cover-' . uniqid() . '.' . $ext;
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $fileUrl = 'uploads/women-entrepreneurs-magazines/covers/' . $fileName;
            echo json_encode(['success' => true, 'url' => $fileUrl, 'filename' => $fileName]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Dosya kaydedilemedi']);
        }
        exit;
    }
    
    if ($_POST['action'] === 'upload_magazine_pages') {
        if (!isset($_FILES['files']) || (is_array($_FILES['files']['name']) && empty($_FILES['files']['name'][0])) || (!is_array($_FILES['files']['name']) && empty($_FILES['files']['name']))) {
            echo json_encode(['success' => false, 'error' => 'Dosya yüklenemedi']);
            exit;
        }
        
        $magazineId = intval($_POST['magazine_id'] ?? 0);
        if (!$magazineId) {
            echo json_encode(['success' => false, 'error' => 'Dergi ID gerekli']);
            exit;
        }
        
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $maxSize = 10 * 1024 * 1024; // 10MB per file
        $uploadDir = __DIR__ . '/../uploads/women-entrepreneurs-magazines/issues/' . $magazineId . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadedFiles = [];
        $errors = [];
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazine_pages (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    magazine_id INT NOT NULL,
                    page_number INT NOT NULL,
                    image_url VARCHAR(500) NOT NULL,
                    sort_order INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_magazine_id (magazine_id),
                    INDEX idx_page_number (page_number),
                    INDEX idx_sort_order (sort_order)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            // Get max page number for this magazine
            $stmt = $pdo->prepare("SELECT MAX(page_number) as max_page FROM women_entrepreneurs_magazine_pages WHERE magazine_id = ?");
            $stmt->execute([$magazineId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $currentPageNumber = ($result['max_page'] ?? 0) + 1;
            
            // Handle multiple files
            // PHP receives files[] as $_FILES['files'] with array structure
            if (!isset($_FILES['files']) || !is_array($_FILES['files']['name'])) {
                echo json_encode(['success' => false, 'error' => 'Dosya formatı hatası']);
                exit;
            }
            
            $files = $_FILES['files'];
            $fileCount = count($files['name']);
            
            for ($key = 0; $key < $fileCount; $key++) {
                $name = $files['name'][$key];
                $type = $files['type'][$key];
                $tmpName = $files['tmp_name'][$key];
                $size = $files['size'][$key];
                $error = $files['error'][$key];
                
                if ($error !== UPLOAD_ERR_OK) {
                    $errors[] = $name . ': Yükleme hatası';
                    continue;
                }
                
                if (!in_array($type, $allowedTypes)) {
                    $errors[] = $name . ': Geçersiz dosya tipi';
                    continue;
                }
                
                if ($size > $maxSize) {
                    $errors[] = $name . ': Dosya boyutu çok büyük';
                    continue;
                }
                
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $fileName = 'page-' . str_pad($currentPageNumber, 3, '0', STR_PAD_LEFT) . '-' . uniqid() . '.' . $ext;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($tmpName, $filePath)) {
                    $fileUrl = 'uploads/women-entrepreneurs-magazines/issues/' . $magazineId . '/' . $fileName;
                    
                    // Insert into database
                    $stmt = $pdo->prepare("INSERT INTO women_entrepreneurs_magazine_pages (magazine_id, page_number, image_url, sort_order) VALUES (?, ?, ?, ?)");
                    if ($stmt->execute([$magazineId, $currentPageNumber, $fileUrl, $currentPageNumber])) {
                        $uploadedFiles[] = [
                            'url' => $fileUrl,
                            'page_number' => $currentPageNumber,
                            'id' => $pdo->lastInsertId()
                        ];
                        $currentPageNumber++;
                    }
                } else {
                    $errors[] = $name . ': Dosya kaydedilemedi';
                }
            }
            
            echo json_encode([
                'success' => count($uploadedFiles) > 0,
                'uploaded' => $uploadedFiles,
                'errors' => $errors,
                'message' => count($uploadedFiles) . ' dosya yüklendi' . (count($errors) > 0 ? ', ' . count($errors) . ' hata' : '')
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
    
    if ($_POST['action'] === 'delete_magazine_page') {
        $id = intval($_POST['id'] ?? 0);
        
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazine_pages (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    magazine_id INT NOT NULL,
                    page_number INT NOT NULL,
                    image_url VARCHAR(500) NOT NULL,
                    sort_order INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_magazine_id (magazine_id),
                    INDEX idx_page_number (page_number),
                    INDEX idx_sort_order (sort_order)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
            
            $stmt = $pdo->prepare("SELECT image_url FROM women_entrepreneurs_magazine_pages WHERE id = ?");
            $stmt->execute([$id]);
            $page = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($page) {
                $filePath = __DIR__ . '/../' . $page['image_url'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
                
                $stmt = $pdo->prepare("DELETE FROM women_entrepreneurs_magazine_pages WHERE id = ?");
                if ($stmt->execute([$id])) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Sayfa bulunamadı']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $e->getMessage()]);
        }
        exit;
    }
}

// Handle get magazine pages (for modal) - must be before HTML output
if ($action === 'get_magazine_pages' && isset($_GET['magazine_id'])) {
    header('Content-Type: text/html; charset=utf-8');
    $magazineId = intval($_GET['magazine_id']);
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazine_pages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                magazine_id INT NOT NULL,
                page_number INT NOT NULL,
                image_url VARCHAR(500) NOT NULL,
                sort_order INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_magazine_id (magazine_id),
                INDEX idx_page_number (page_number),
                INDEX idx_sort_order (sort_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        
        $stmt = $pdo->prepare("SELECT * FROM women_entrepreneurs_magazine_pages WHERE magazine_id = ? ORDER BY page_number ASC");
        $stmt->execute([$magazineId]);
        $pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo '<div style="margin-bottom: 20px; padding: 20px; background: #f8f9fa; border-radius: 8px;">';
        echo '<label style="display: block; margin-bottom: 10px; font-weight: 600; color: #333;">Sayfaları Yükle (Çoklu Seçim - Birden fazla dosya seçebilirsiniz)</label>';
        echo '<input type="file" id="magazine_pages_files" name="pages[]" accept="image/*" multiple style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 10px;">';
        echo '<button type="button" id="uploadPagesBtn" onclick="uploadMagazinePages()" class="btn btn-primary">';
        echo '<i class="fas fa-upload"></i> Sayfaları Yükle';
        echo '</button>';
        echo '<small style="display: block; margin-top: 8px; color: #666;">Not: Birden fazla sayfa seçerek toplu yükleme yapabilirsiniz. Sayfalar sırayla numaralandırılacaktır.</small>';
        echo '</div>';
        
        if (!empty($pages)) {
            echo '<h4 style="font-size: 16px; margin-bottom: 15px; color: #333;">Mevcut Sayfalar (' . count($pages) . ')</h4>';
            echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-top: 20px;">';
            foreach ($pages as $page) {
                echo '<div style="position: relative; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white;">';
                echo '<img src="../' . htmlspecialchars($page['image_url']) . '" alt="Sayfa ' . $page['page_number'] . '" style="width: 100%; height: 200px; object-fit: cover;">';
                echo '<div style="padding: 8px; background: #f8f9fa; text-align: center; font-size: 12px; color: #666;">Sayfa ' . $page['page_number'] . '</div>';
                echo '<button type="button" onclick="deleteMagazinePage(' . $page['id'] . ')" style="position: absolute; top: 5px; right: 5px; background: rgba(220, 53, 69, 0.9); color: white; border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center;">';
                echo '<i class="fas fa-times"></i>';
                echo '</button>';
                echo '</div>';
            }
            echo '</div>';
        } else {
            echo '<div style="padding: 20px; text-align: center; color: #666; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; margin-top: 20px;">';
            echo '<i class="fas fa-info-circle"></i> Henüz sayfa eklenmemiş. Yukarıdaki formdan sayfaları yükleyebilirsiniz.';
            echo '</div>';
        }
        exit;
    } catch (PDOException $e) {
        echo '<div style="padding: 20px; text-align: center; color: #dc3545; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px;">Hata: ' . htmlspecialchars($e->getMessage()) . '</div>';
        exit;
    }
}

$pages = getAllPages();
$pageData = null;
$activityReports = [];
// Load women entrepreneurs magazines (always, not just when editing kadin-girisimciler.php)
$womenMagazines = [];
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazines (
            id INT AUTO_INCREMENT PRIMARY KEY,
            issue_number INT NOT NULL,
            title_tr VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            cover_image VARCHAR(500),
            html_path VARCHAR(500) COMMENT 'HTML dergi dosyasının yolu (index.html)',
            publication_date DATE,
            description_tr TEXT,
            description_en TEXT,
            sort_order INT DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_issue_number (issue_number),
            INDEX idx_status (status),
            INDEX idx_sort_order (sort_order),
            UNIQUE KEY unique_issue_number (issue_number)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    
    $stmt = $pdo->query("SELECT * FROM women_entrepreneurs_magazines WHERE status = 'active' ORDER BY issue_number DESC");
    $womenMagazines = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Load pages for each magazine
    foreach ($womenMagazines as &$magazine) {
        $stmt = $pdo->prepare("SELECT * FROM women_entrepreneurs_magazine_pages WHERE magazine_id = ? ORDER BY page_number ASC");
        $stmt->execute([$magazine['id']]);
        $magazine['pages'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    unset($magazine); // Break reference
} catch (PDOException $e) {
    $womenMagazines = [];
}

// Get view mode from session or default to 'grid'
$viewMode = $_SESSION['pages_view_mode'] ?? 'grid';

// Handle view mode change
if (isset($_GET['view_mode'])) {
    $viewMode = $_GET['view_mode'] === 'list' ? 'list' : 'grid';
    $_SESSION['pages_view_mode'] = $viewMode;
}

// Filter pages by search query
$searchQuery = $_GET['search'] ?? '';
$filteredPages = $pages;
if (!empty($searchQuery)) {
    $searchQueryLower = mb_strtolower($searchQuery, 'UTF-8');
    $filteredPages = array_filter($pages, function($page) use ($searchQueryLower) {
        return strpos(mb_strtolower($page['filename'], 'UTF-8'), $searchQueryLower) !== false;
    });
}

if ($action === 'edit' && $pageFile) {
    $pageData = getPageContent($pageFile);
    if (!$pageData) {
        $message = 'Sayfa bulunamadı!';
        $messageType = 'error';
        $action = 'list';
    } else {
        // Load activity reports if editing faaliyet-raporu.php
        if ($pageFile === 'faaliyet-raporu.php') {
            try {
                // Check if table exists
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS activity_reports (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        year INT NOT NULL,
                        title_tr VARCHAR(255) NOT NULL,
                        title_en VARCHAR(255) NOT NULL,
                        file_url VARCHAR(500) NOT NULL,
                        sort_order INT DEFAULT 0,
                        status ENUM('active', 'inactive') DEFAULT 'active',
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        INDEX idx_year (year),
                        INDEX idx_status (status),
                        INDEX idx_sort_order (sort_order)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
                
                $stmt = $pdo->query("SELECT * FROM activity_reports WHERE status = 'active' ORDER BY year DESC, sort_order ASC");
                $activityReports = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $activityReports = [];
            }
        }
        
        // Women entrepreneurs magazines are already loaded above (always loaded)
        
        // Load monthly bulletins if editing aylik-bulten.php
        if ($pageFile === 'aylik-bulten.php') {
            try {
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS monthly_bulletins (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        year INT NOT NULL,
                        month INT NOT NULL,
                        month_name_tr VARCHAR(50) NOT NULL,
                        month_name_en VARCHAR(50) NOT NULL,
                        file_url VARCHAR(500) NOT NULL,
                        sort_order INT DEFAULT 0,
                        status ENUM('active', 'inactive') DEFAULT 'active',
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        INDEX idx_year (year),
                        INDEX idx_month (month),
                        INDEX idx_status (status),
                        INDEX idx_sort_order (sort_order),
                        UNIQUE KEY unique_year_month (year, month)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
                
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS e_bulletins (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        issue_number INT NOT NULL,
                        title_tr VARCHAR(255) NOT NULL,
                        title_en VARCHAR(255) NOT NULL,
                        file_url VARCHAR(500) NOT NULL,
                        sort_order INT DEFAULT 0,
                        status ENUM('active', 'inactive') DEFAULT 'active',
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        INDEX idx_issue_number (issue_number),
                        INDEX idx_status (status),
                        INDEX idx_sort_order (sort_order),
                        UNIQUE KEY unique_issue_number (issue_number)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
                
                $stmt = $pdo->query("SELECT * FROM monthly_bulletins WHERE status = 'active' ORDER BY year DESC, month DESC");
                $monthlyBulletins = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $stmt = $pdo->query("SELECT * FROM e_bulletins WHERE status = 'active' ORDER BY issue_number DESC");
                $eBulletins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $monthlyBulletins = [];
                $eBulletins = [];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayfa Yönetimi - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/rvryxlmepf4h35dd0q605g85zer0i89x8uattjttooykyf5p/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        .pages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .pages-list {
            margin-top: 20px;
        }
        .pages-list table {
            width: 100%;
        }
        .pages-list table tbody tr:hover {
            background: #f8f9fa !important;
        }
        .page-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .page-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        .page-card h3 {
            margin: 0 0 10px 0;
            color: #1a4d7a;
            font-size: 18px;
        }
        .page-card .page-info {
            color: #666;
            font-size: 12px;
            margin: 10px 0;
        }
        .page-card .page-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        .editor-container {
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .tox-tinymce {
            border: 1px solid #ddd !important;
            border-radius: 4px !important;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Sayfa Yönetimi</h1>
                <?php if ($action === 'edit'): ?>
                    <a href="pages.php" class="btn btn-primary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <!-- Search and View Controls -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 300px; max-width: 500px;">
                        <form method="GET" action="" style="display: flex; gap: 10px;">
                            <input type="hidden" name="action" value="list">
                            <input type="text" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Sayfa ara..." style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Ara
                            </button>
                            <?php if (!empty($searchQuery)): ?>
                                <a href="pages.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Temizle
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <span style="color: #666; font-size: 14px;">Görünüm:</span>
                        <div style="display: flex; border: 1px solid #ddd; border-radius: 4px; overflow: hidden;">
                            <a href="?action=list&view_mode=grid<?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>" 
                               class="btn <?php echo $viewMode === 'grid' ? 'btn-primary' : 'btn-secondary'; ?>" 
                               style="border-radius: 0; border-right: 1px solid #ddd; padding: 8px 15px;">
                                <i class="fas fa-th"></i> Kart
                            </a>
                            <a href="?action=list&view_mode=list<?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>" 
                               class="btn <?php echo $viewMode === 'list' ? 'btn-primary' : 'btn-secondary'; ?>" 
                               style="border-radius: 0; padding: 8px 15px;">
                                <i class="fas fa-list"></i> Liste
                            </a>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($searchQuery)): ?>
                    <div style="margin-bottom: 20px; padding: 10px; background: #e7f3ff; border-left: 4px solid #1a4d7a; border-radius: 4px;">
                        <i class="fas fa-info-circle"></i> 
                        <strong><?php echo count($filteredPages); ?></strong> sayfa bulundu: "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"
                    </div>
                <?php endif; ?>
                
                <?php if ($viewMode === 'grid'): ?>
                    <div class="pages-grid">
                        <?php if (empty($filteredPages)): ?>
                            <div class="page-card">
                                <p style="text-align: center; color: #666;">
                                    <?php echo !empty($searchQuery) ? 'Arama sonucu bulunamadı.' : 'Henüz sayfa bulunmamaktadır.'; ?>
                                </p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($filteredPages as $page): ?>
                                <div class="page-card">
                                    <h3>
                                        <i class="fas fa-file-alt"></i> 
                                        <?php echo htmlspecialchars($page['filename']); ?>
                                    </h3>
                                    <div class="page-info">
                                        <div><i class="fas fa-calendar"></i> Son Değişiklik: <?php echo date('d.m.Y H:i', $page['modified']); ?></div>
                                        <div><i class="fas fa-file"></i> Boyut: <?php echo number_format($page['size'] / 1024, 2); ?> KB</div>
                                    </div>
                                    <div class="page-actions">
                                        <a href="?action=edit&file=<?php echo urlencode($page['filename']); ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i> Düzenle
                                        </a>
                                        <a href="../<?php echo htmlspecialchars($page['filename']); ?>" target="_blank" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-external-link-alt"></i> Görüntüle
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="pages-list">
                        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <thead>
                                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: #333;">Dosya Adı</th>
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: #333;">Son Değişiklik</th>
                                    <th style="padding: 15px; text-align: left; font-weight: 600; color: #333;">Boyut</th>
                                    <th style="padding: 15px; text-align: center; font-weight: 600; color: #333;">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($filteredPages)): ?>
                                    <tr>
                                        <td colspan="4" style="padding: 30px; text-align: center; color: #666;">
                                            <?php echo !empty($searchQuery) ? 'Arama sonucu bulunamadı.' : 'Henüz sayfa bulunmamaktadır.'; ?>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($filteredPages as $page): ?>
                                        <tr style="border-bottom: 1px solid #f0f0f0; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                            <td style="padding: 15px;">
                                                <div style="display: flex; align-items: center; gap: 10px;">
                                                    <i class="fas fa-file-alt" style="color: #1a4d7a; font-size: 18px;"></i>
                                                    <strong style="color: #333;"><?php echo htmlspecialchars($page['filename']); ?></strong>
                                                </div>
                                            </td>
                                            <td style="padding: 15px; color: #666;">
                                                <i class="fas fa-calendar" style="margin-right: 5px; color: #999;"></i>
                                                <?php echo date('d.m.Y H:i', $page['modified']); ?>
                                            </td>
                                            <td style="padding: 15px; color: #666;">
                                                <i class="fas fa-file" style="margin-right: 5px; color: #999;"></i>
                                                <?php echo number_format($page['size'] / 1024, 2); ?> KB
                                            </td>
                                            <td style="padding: 15px; text-align: center;">
                                                <div style="display: flex; gap: 8px; justify-content: center;">
                                                    <a href="?action=edit&file=<?php echo urlencode($page['filename']); ?>" class="btn btn-primary btn-sm" style="padding: 6px 12px; font-size: 12px;">
                                                        <i class="fas fa-edit"></i> Düzenle
                                                    </a>
                                                    <a href="../<?php echo htmlspecialchars($page['filename']); ?>" target="_blank" class="btn btn-secondary btn-sm" style="padding: 6px 12px; font-size: 12px;">
                                                        <i class="fas fa-external-link-alt"></i> Görüntüle
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php elseif ($action === 'edit' && $pageData): ?>
                <form method="POST" action="" class="editor-container">
                    <input type="hidden" name="filename" value="<?php echo htmlspecialchars($pageFile); ?>">
                    <input type="hidden" name="save_page" value="1">
                    
                    <div class="form-group">
                        <label for="title">Sayfa Başlığı (Title Tag)</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($pageData['title'] ?? ''); ?>" required>
                        <small style="color: #666; font-size: 12px;">Bu başlık tarayıcı sekmesinde görünür</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="h1_title_tr">Sayfa Başlığı (H1) - Türkçe</label>
                        <input type="text" id="h1_title_tr" name="h1_title_tr" value="<?php echo htmlspecialchars($pageData['h1_title_tr'] ?? $pageData['title'] ?? ''); ?>" required>
                        <small style="color: #666; font-size: 12px;">Sayfa üzerinde görünen ana başlık (Türkçe)</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="h1_title_en">Sayfa Başlığı (H1) - İngilizce</label>
                        <input type="text" id="h1_title_en" name="h1_title_en" value="<?php echo htmlspecialchars($pageData['h1_title_en'] ?? $pageData['title'] ?? ''); ?>" required>
                        <small style="color: #666; font-size: 12px;">Sayfa üzerinde görünen ana başlık (İngilizce)</small>
                    </div>
                    
                    <?php if ($pageFile === 'kapasite-raporu.php'): ?>
                        <div class="form-group">
                            <label for="content_tr">Ana İçerik - Türkçe</label>
                            <textarea id="content_tr" name="main_tr" rows="20"><?php echo htmlspecialchars($pageData['main_tr'] ?? $pageData['content_tr'] ?? $pageData['content'] ?? ''); ?></textarea>
                            <small style="color: #666; font-size: 12px;">Ana içerik (Türkçe)</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="content_en">Ana İçerik - İngilizce</label>
                            <textarea id="content_en" name="main_en" rows="20"><?php echo htmlspecialchars($pageData['main_en'] ?? $pageData['content_en'] ?? $pageData['content'] ?? ''); ?></textarea>
                            <small style="color: #666; font-size: 12px;">Ana içerik (İngilizce)</small>
                        </div>

                        <div class="form-group" style="margin-top: 30px;">
                            <label for="sidebar_tr">Hızlı Menü (Sidebar) - Türkçe</label>
                            <textarea id="sidebar_tr" name="sidebar_tr" rows="10"><?php echo htmlspecialchars($pageData['sidebar_tr'] ?? ''); ?></textarea>
                            <small style="color: #666; font-size: 12px;">Sidebar içeriği (Türkçe)</small>
                        </div>

                        <div class="form-group">
                            <label for="sidebar_en">Hızlı Menü (Sidebar) - İngilizce</label>
                            <textarea id="sidebar_en" name="sidebar_en" rows="10"><?php echo htmlspecialchars($pageData['sidebar_en'] ?? ''); ?></textarea>
                            <small style="color: #666; font-size: 12px;">Sidebar içeriği (İngilizce)</small>
                        </div>
                    <?php else: ?>
                        <div class="form-group">
                            <label for="content_tr">Sayfa İçeriği - Türkçe</label>
                            <textarea id="content_tr" name="content_tr" rows="20"><?php echo htmlspecialchars($pageData['content_tr'] ?? $pageData['content'] ?? ''); ?></textarea>
                            <small style="color: #666; font-size: 12px;">Sayfa içeriği (Türkçe) - Tablo, resim, dosya, ikon ve formatlama özellikleri mevcuttur</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="content_en">Sayfa İçeriği - İngilizce</label>
                            <textarea id="content_en" name="content_en" rows="20"><?php echo htmlspecialchars($pageData['content_en'] ?? $pageData['content'] ?? ''); ?></textarea>
                            <small style="color: #666; font-size: 12px;">Sayfa içeriği (İngilizce) - Tablo, resim, dosya, ikon ve formatlama özellikleri mevcuttur</small>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Kaydet
                        </button>
                        <a href="pages.php" class="btn btn-secondary">İptal</a>
                        <a href="../<?php echo htmlspecialchars($pageFile); ?>" target="_blank" class="btn btn-secondary">
                            <i class="fas fa-external-link-alt"></i> Önizleme
                        </a>
                    </div>
                </form>
                
                <?php if ($pageFile === 'faaliyet-raporu.php'): ?>
                <!-- Activity Reports File Management -->
                <div class="file-management-section" style="margin-top: 40px; padding-top: 40px; border-top: 2px solid #e0e0e0;">
                    <h2 style="font-size: 24px; color: #1a4d7a; margin-bottom: 20px;">
                        <i class="fas fa-file-pdf"></i> Faaliyet Raporları Dosya Yönetimi
                    </h2>
                    
                    <!-- Add New Report -->
                    <div class="add-report-form" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Yeni Rapor Ekle</h3>
                        <form id="addReportForm" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Yıl</label>
                                <input type="number" id="report_year" name="year" value="<?php echo date('Y'); ?>" min="2000" max="2100" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Başlık (TR)</label>
                                <input type="text" id="report_title_tr" name="title_tr" placeholder="Otomatik doldurulacak" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Dosya</label>
                                <input type="file" id="report_file" name="file" accept=".pdf" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <button type="button" onclick="uploadAndAddReport()" class="btn btn-primary" style="width: 100%;">
                                    <i class="fas fa-upload"></i> Yükle ve Ekle
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Reports List -->
                    <div class="reports-list">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Mevcut Raporlar</h3>
                        <div id="reportsContainer" style="display: grid; gap: 15px;">
                            <?php if (empty($activityReports)): ?>
                                <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; text-align: center; color: #856404;">
                                    <i class="fas fa-info-circle"></i> Henüz rapor eklenmemiş.
                                </div>
                            <?php else: ?>
                                <?php foreach ($activityReports as $report): ?>
                                    <div class="report-item" data-id="<?php echo $report['id']; ?>" style="background: white; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                                        <div style="flex: 1;">
                                            <div style="font-weight: 600; font-size: 16px; color: #333; margin-bottom: 5px;">
                                                <?php echo htmlspecialchars($report['year']); ?> - <?php echo htmlspecialchars($report['title_tr']); ?>
                                            </div>
                                            <div style="font-size: 12px; color: #666;">
                                                <a href="../<?php echo htmlspecialchars($report['file_url']); ?>" target="_blank" style="color: #1a4d7a; text-decoration: none;">
                                                    <i class="fas fa-file-pdf"></i> <?php echo htmlspecialchars($report['file_url']); ?>
                                                </a>
                                            </div>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <button type="button" onclick="editReport(<?php echo $report['id']; ?>)" class="btn btn-sm btn-secondary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" onclick="deleteReport(<?php echo $report['id']; ?>)" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <script>
                    function uploadAndAddReport() {
                        const fileInput = document.getElementById('report_file');
                        const year = document.getElementById('report_year').value;
                        const titleTr = document.getElementById('report_title_tr').value;
                        
                        if (!fileInput.files[0]) {
                            alert('Lütfen bir dosya seçin');
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'upload_activity_report_file');
                        formData.append('file', fileInput.files[0]);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Add report to database
                                const addFormData = new FormData();
                                addFormData.append('action', 'add_activity_report');
                                addFormData.append('year', year);
                                addFormData.append('title_tr', titleTr || year + ' Yılı Faaliyet Raporu');
                                addFormData.append('title_en', year + ' Annual Activity Report');
                                addFormData.append('file_url', data.url);
                                
                                return fetch('pages.php', {
                                    method: 'POST',
                                    body: addFormData
                                });
                            } else {
                                throw new Error(data.error || 'Dosya yüklenemedi');
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Rapor başarıyla eklendi!');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function deleteReport(id) {
                        if (!confirm('Bu raporu silmek istediğinizden emin misiniz?')) {
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'delete_activity_report');
                        formData.append('id', id);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Rapor başarıyla silindi!');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function editReport(id) {
                        // Get report data
                        const reportItem = document.querySelector(`.report-item[data-id="${id}"]`);
                        if (!reportItem) return;
                        
                        const title = reportItem.querySelector('div > div:first-child').textContent.trim();
                        const parts = title.split(' - ');
                        const year = parts[0];
                        const titleTr = parts.slice(1).join(' - ');
                        
                        // Create edit modal
                        const modal = document.createElement('div');
                        modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; display: flex; align-items: center; justify-content: center;';
                        modal.innerHTML = `
                            <div style="background: white; padding: 30px; border-radius: 8px; max-width: 500px; width: 90%;">
                                <h3 style="margin-bottom: 20px; color: #1a4d7a;">Raporu Düzenle</h3>
                                <form id="editReportForm">
                                    <input type="hidden" name="id" value="${id}">
                                    <div style="margin-bottom: 15px;">
                                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Yıl</label>
                                        <input type="number" id="edit_year" name="year" value="${year}" min="2000" max="2100" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Başlık (TR)</label>
                                        <input type="text" id="edit_title_tr" name="title_tr" value="${titleTr}" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Başlık (EN)</label>
                                        <input type="text" id="edit_title_en" name="title_en" value="${year} Annual Activity Report" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                                        <button type="button" onclick="saveEditReport(${id})" class="btn btn-primary">Kaydet</button>
                                        <button type="button" onclick="closeEditModal()" class="btn btn-secondary">İptal</button>
                                    </div>
                                </form>
                            </div>
                        `;
                        document.body.appendChild(modal);
                        
                        window.closeEditModal = function() {
                            document.body.removeChild(modal);
                        };
                        
                        window.saveEditReport = function(reportId) {
                            const formData = new FormData();
                            formData.append('action', 'update_activity_report');
                            formData.append('id', reportId);
                            formData.append('year', document.getElementById('edit_year').value);
                            formData.append('title_tr', document.getElementById('edit_title_tr').value);
                            formData.append('title_en', document.getElementById('edit_title_en').value);
                            formData.append('sort_order', 0);
                            
                            fetch('pages.php', {
                                method: 'POST',
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert('Rapor başarıyla güncellendi!');
                                    location.reload();
                                } else {
                                    alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                                }
                            })
                            .catch(error => {
                                alert('Hata: ' + error.message);
                            });
                        };
                    }
                </script>
                <?php endif; ?>
                
                <?php if ($pageFile === 'aylik-bulten.php'): ?>
                <!-- Monthly Bulletins File Management -->
                <div class="file-management-section" style="margin-top: 40px; padding-top: 40px; border-top: 2px solid #e0e0e0;">
                    <h2 style="font-size: 24px; color: #1a4d7a; margin-bottom: 20px;">
                        <i class="fas fa-file-pdf"></i> Aylık Bülten Dosya Yönetimi
                    </h2>
                    
                    <!-- Add New Monthly Bulletin -->
                    <div class="add-bulletin-form" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Yeni Aylık Bülten Ekle</h3>
                        <form id="addMonthlyBulletinForm" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Yıl</label>
                                <input type="number" id="bulletin_year" name="year" value="<?php echo date('Y'); ?>" min="2000" max="2100" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Ay</label>
                                <select id="bulletin_month" name="month" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                    <option value="1">Ocak</option>
                                    <option value="2">Şubat</option>
                                    <option value="3">Mart</option>
                                    <option value="4">Nisan</option>
                                    <option value="5">Mayıs</option>
                                    <option value="6">Haziran</option>
                                    <option value="7">Temmuz</option>
                                    <option value="8">Ağustos</option>
                                    <option value="9">Eylül</option>
                                    <option value="10">Ekim</option>
                                    <option value="11">Kasım</option>
                                    <option value="12">Aralık</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Dosya</label>
                                <input type="file" id="bulletin_file" name="file" accept=".pdf" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <button type="button" onclick="uploadAndAddMonthlyBulletin()" class="btn btn-primary" style="width: 100%;">
                                    <i class="fas fa-upload"></i> Yükle ve Ekle
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Monthly Bulletins List -->
                    <div class="bulletins-list" style="margin-bottom: 40px;">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Mevcut Aylık Bültenler</h3>
                        <div id="bulletinsContainer" style="display: grid; gap: 15px;">
                            <?php 
                            if (!empty($monthlyBulletins)) {
                                $groupedByYear = [];
                                foreach ($monthlyBulletins as $bulletin) {
                                    $groupedByYear[$bulletin['year']][] = $bulletin;
                                }
                                krsort($groupedByYear);
                                
                                foreach ($groupedByYear as $year => $bulletins) {
                                    echo '<div style="background: white; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; margin-bottom: 15px;">';
                                    echo '<h4 style="font-size: 16px; font-weight: 600; color: #333; margin-bottom: 10px;">' . $year . ' Yılı</h4>';
                                    echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">';
                                    foreach ($bulletins as $bulletin) {
                                        echo '<div style="background: #f8f9fa; padding: 10px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center;">';
                                        echo '<div>';
                                        echo '<div style="font-weight: 600; font-size: 14px; color: #333;">' . htmlspecialchars($bulletin['month_name_tr']) . '</div>';
                                        echo '<a href="../' . htmlspecialchars($bulletin['file_url']) . '" target="_blank" style="font-size: 12px; color: #1a4d7a; text-decoration: none;">Dosyayı Görüntüle</a>';
                                        echo '</div>';
                                        echo '<button type="button" onclick="deleteMonthlyBulletin(' . $bulletin['id'] . ')" class="btn btn-sm btn-danger" style="padding: 4px 8px; font-size: 12px;">';
                                        echo '<i class="fas fa-trash"></i>';
                                        echo '</button>';
                                        echo '</div>';
                                    }
                                    echo '</div>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; text-align: center; color: #856404;">';
                                echo '<i class="fas fa-info-circle"></i> Henüz aylık bülten eklenmemiş.';
                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>
                    
                    <!-- Add New E-Bulletin -->
                    <div class="add-ebulletin-form" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Yeni E-Bülten Ekle</h3>
                        <form id="addEBulletinForm" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Sayı</label>
                                <input type="number" id="ebulletin_number" name="issue_number" min="1" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Başlık (TR)</label>
                                <input type="text" id="ebulletin_title_tr" name="title_tr" placeholder="Otomatik doldurulacak" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Dosya</label>
                                <input type="file" id="ebulletin_file" name="file" accept=".pdf" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <button type="button" onclick="uploadAndAddEBulletin()" class="btn btn-primary" style="width: 100%;">
                                    <i class="fas fa-upload"></i> Yükle ve Ekle
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- E-Bulletins List -->
                    <div class="ebulletins-list">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Mevcut E-Bültenler</h3>
                        <div id="ebulletinsContainer" style="display: grid; gap: 15px;">
                            <?php if (empty($eBulletins)): ?>
                                <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; text-align: center; color: #856404;">
                                    <i class="fas fa-info-circle"></i> Henüz E-Bülten eklenmemiş.
                                </div>
                            <?php else: ?>
                                <?php foreach ($eBulletins as $ebulletin): ?>
                                    <div class="ebulletin-item" data-id="<?php echo $ebulletin['id']; ?>" style="background: white; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                                        <div style="flex: 1;">
                                            <div style="font-weight: 600; font-size: 16px; color: #333; margin-bottom: 5px;">
                                                <?php echo htmlspecialchars($ebulletin['title_tr']); ?>
                                            </div>
                                            <div style="font-size: 12px; color: #666;">
                                                <a href="../<?php echo htmlspecialchars($ebulletin['file_url']); ?>" target="_blank" style="color: #1a4d7a; text-decoration: none;">
                                                    <i class="fas fa-file-pdf"></i> <?php echo htmlspecialchars($ebulletin['file_url']); ?>
                                                </a>
                                            </div>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <button type="button" onclick="deleteEBulletin(<?php echo $ebulletin['id']; ?>)" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <script>
                    function uploadAndAddMonthlyBulletin() {
                        const fileInput = document.getElementById('bulletin_file');
                        const year = document.getElementById('bulletin_year').value;
                        const month = document.getElementById('bulletin_month').value;
                        
                        if (!fileInput.files[0]) {
                            alert('Lütfen bir dosya seçin');
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'upload_monthly_bulletin_file');
                        formData.append('file', fileInput.files[0]);
                        formData.append('year', year);
                        formData.append('month', month);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const addFormData = new FormData();
                                addFormData.append('action', 'add_monthly_bulletin');
                                addFormData.append('year', year);
                                addFormData.append('month', month);
                                addFormData.append('file_url', data.url);
                                
                                return fetch('pages.php', {
                                    method: 'POST',
                                    body: addFormData
                                });
                            } else {
                                throw new Error(data.error || 'Dosya yüklenemedi');
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Aylık bülten başarıyla eklendi!');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function deleteMonthlyBulletin(id) {
                        if (!confirm('Bu aylık bülteni silmek istediğinizden emin misiniz?')) {
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'delete_monthly_bulletin');
                        formData.append('id', id);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Aylık bülten başarıyla silindi!');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function uploadAndAddEBulletin() {
                        const fileInput = document.getElementById('ebulletin_file');
                        const issueNumber = document.getElementById('ebulletin_number').value;
                        const titleTr = document.getElementById('ebulletin_title_tr').value;
                        
                        if (!fileInput.files[0]) {
                            alert('Lütfen bir dosya seçin');
                            return;
                        }
                        
                        if (!issueNumber) {
                            alert('Lütfen sayı girin');
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'upload_ebulletin_file');
                        formData.append('file', fileInput.files[0]);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const addFormData = new FormData();
                                addFormData.append('action', 'add_ebulletin');
                                addFormData.append('issue_number', issueNumber);
                                addFormData.append('title_tr', titleTr || 'E-Bülten ' + issueNumber + '. Sayı');
                                addFormData.append('title_en', 'E-Bulletin Issue ' + issueNumber);
                                addFormData.append('file_url', data.url);
                                
                                return fetch('pages.php', {
                                    method: 'POST',
                                    body: addFormData
                                });
                            } else {
                                throw new Error(data.error || 'Dosya yüklenemedi');
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('E-Bülten başarıyla eklendi!');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function deleteEBulletin(id) {
                        if (!confirm('Bu E-Bülteni silmek istediğinizden emin misiniz?')) {
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'delete_ebulletin');
                        formData.append('id', id);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('E-Bülten başarıyla silindi!');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                </script>
                <?php endif; ?>
                
                <?php if ($pageFile === 'kadin-girisimciler.php'): ?>
                <!-- Women Entrepreneurs Digital Magazine Management -->
                <div class="file-management-section" style="margin-top: 40px; padding-top: 40px; border-top: 2px solid #e0e0e0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h2 style="font-size: 24px; color: #1a4d7a; margin: 0;">
                            <i class="fas fa-book"></i> Dijital Dergi Yönetimi
                        </h2>
                        <a href="import-magazine.php" class="btn btn-success" style="padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fas fa-upload"></i> Toplu İçe Aktarma
                        </a>
                    </div>
                    
                    <!-- Add New Magazine -->
                    <div class="add-magazine-form" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Yeni Dergi Ekle</h3>
                        <form id="addMagazineForm" onsubmit="return addNewMagazine(event);" style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr auto; gap: 15px; align-items: end;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Sayı</label>
                                <input type="number" id="magazine_issue" name="issue_number" min="1" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Başlık (TR)</label>
                                <input type="text" id="magazine_title_tr" name="title_tr" placeholder="Otomatik doldurulacak" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Yayın Tarihi</label>
                                <input type="date" id="magazine_date" name="publication_date" value="<?php echo date('Y-m-d'); ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #555;">Kapak Resmi</label>
                                <input type="file" id="magazine_cover" name="cover" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary" style="width: 100%;">
                                    <i class="fas fa-plus"></i> Dergi Ekle
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Magazines List -->
                    <div class="magazines-list" style="margin-bottom: 30px;">
                        <h3 style="font-size: 18px; margin-bottom: 15px; color: #333;">Mevcut Dergiler</h3>
                        <div id="magazinesContainer" style="display: grid; gap: 20px;">
                            <?php if (empty($womenMagazines)): ?>
                                <div style="padding: 20px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; text-align: center; color: #856404;">
                                    <i class="fas fa-info-circle"></i> Henüz dergi eklenmemiş.
                                </div>
                            <?php else: ?>
                                <?php foreach ($womenMagazines as $magazine): ?>
                                    <div class="magazine-item" data-id="<?php echo $magazine['id']; ?>" style="background: white; border: 1px solid #dee2e6; border-radius: 8px; padding: 20px;">
                                        <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                                            <?php if ($magazine['cover_image']): ?>
                                                <img src="../<?php echo htmlspecialchars($magazine['cover_image']); ?>" alt="Kapak" style="width: 150px; height: 200px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                            <?php else: ?>
                                                <div style="width: 150px; height: 200px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd;">
                                                    <i class="fas fa-image" style="font-size: 48px; color: #ccc;"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div style="flex: 1;">
                                                <h4 style="font-size: 20px; font-weight: 600; color: #333; margin-bottom: 10px;">
                                                    <?php echo htmlspecialchars($magazine['title_tr']); ?>
                                                </h4>
                                                <div style="color: #666; margin-bottom: 10px;">
                                                    <i class="fas fa-calendar"></i> Yayın Tarihi: <?php echo $magazine['publication_date'] ? date('d.m.Y', strtotime($magazine['publication_date'])) : '-'; ?>
                                                </div>
                                                <div style="color: #666; margin-bottom: 15px;">
                                                    <i class="fas fa-file-image"></i> Sayfa Sayısı: <?php echo count($magazine['pages'] ?? []); ?>
                                                </div>
                                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                                    <button type="button" onclick="editMagazine(<?php echo $magazine['id']; ?>)" class="btn btn-warning btn-sm" style="background: #ffc107; color: #000; border: none;">
                                                        <i class="fas fa-edit"></i> Düzenle
                                                    </button>
                                                    <button type="button" onclick="manageMagazinePages(<?php echo $magazine['id']; ?>)" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-images"></i> Sayfaları Yönet
                                                    </button>
                                                    <button type="button" onclick="deleteMagazine(<?php echo $magazine['id']; ?>)" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Sil
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Magazine Edit Modal -->
                <div id="editMagazineModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10001; overflow-y: auto;">
                    <div style="background: white; margin: 50px auto; max-width: 700px; padding: 30px; border-radius: 8px; position: relative;">
                        <button onclick="closeEditMagazineModal()" style="position: absolute; top: 15px; right: 15px; background: #f0f0f0; border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; font-size: 18px;">
                            <i class="fas fa-times"></i>
                        </button>
                        <h3 style="font-size: 20px; margin-bottom: 20px; color: #1a4d7a;">
                            <i class="fas fa-edit"></i> Dergi Düzenle
                        </h3>
                        <form id="editMagazineForm" enctype="multipart/form-data">
                            <input type="hidden" id="edit_magazine_id" name="id">
                            
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Başlık (Türkçe) *</label>
                                <input type="text" id="edit_title_tr" name="title_tr" required 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                            </div>
                            
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Başlık (İngilizce)</label>
                                <input type="text" id="edit_title_en" name="title_en" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                            </div>
                            
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Açıklama (Türkçe)</label>
                                <textarea id="edit_description_tr" name="description_tr" rows="4" 
                                          style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; resize: vertical;"></textarea>
                            </div>
                            
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Açıklama (İngilizce)</label>
                                <textarea id="edit_description_en" name="description_en" rows="4" 
                                          style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; resize: vertical;"></textarea>
                            </div>
                            
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Yayın Tarihi *</label>
                                <input type="date" id="edit_publication_date" name="publication_date" required 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                            </div>
                            
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Kapak Resmi</label>
                                <div id="edit_cover_preview" style="margin-bottom: 10px;">
                                    <img id="edit_cover_image_preview" src="" alt="Kapak Önizleme" 
                                         style="max-width: 200px; max-height: 250px; border: 1px solid #ddd; border-radius: 4px; display: none;">
                                </div>
                                <input type="file" id="edit_cover_image" name="cover_image" accept="image/*" 
                                       onchange="previewEditCoverImage(this)" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                <small style="display: block; margin-top: 5px; color: #666;">Yeni kapak resmi yüklemek için dosya seçin. Boş bırakırsanız mevcut kapak korunur.</small>
                            </div>
                            
                            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                                <button type="button" onclick="closeEditMagazineModal()" 
                                        style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
                                    <i class="fas fa-times"></i> İptal
                                </button>
                                <button type="submit" 
                                        style="padding: 10px 20px; background: #1a4d7a; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
                                    <i class="fas fa-save"></i> Kaydet
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Magazine Pages Management Modal -->
                <div id="pagesModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; overflow-y: auto;">
                    <div style="background: white; margin: 50px auto; max-width: 900px; padding: 30px; border-radius: 8px; position: relative;">
                        <button onclick="closePagesModal()" style="position: absolute; top: 15px; right: 15px; background: #f0f0f0; border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; font-size: 18px;">
                            <i class="fas fa-times"></i>
                        </button>
                        <h3 style="font-size: 20px; margin-bottom: 20px; color: #1a4d7a;">Dergi Sayfalarını Yönet</h3>
                        <div id="pagesModalContent">
                            <!-- Content will be loaded dynamically -->
                        </div>
                    </div>
                </div>
                
                <script>
                    let currentMagazineId = null;
                    
                    let isAddingMagazine = false; // Prevent double submission
                    
                    function addNewMagazine(e) {
                        if (e) {
                            e.preventDefault();
                            e.stopPropagation();
                        }
                        
                        if (isAddingMagazine) {
                            console.log('Already processing, ignoring duplicate call');
                            return false; // Already processing
                        }
                        
                        const issueNumber = document.getElementById('magazine_issue').value;
                        const titleTr = document.getElementById('magazine_title_tr').value;
                        const publicationDate = document.getElementById('magazine_date').value;
                        const coverFile = document.getElementById('magazine_cover').files[0];
                        
                        if (!issueNumber) {
                            alert('Lütfen sayı girin');
                            return false;
                        }
                        
                        isAddingMagazine = true;
                        const submitBtn = document.querySelector('#addMagazineForm button[type="submit"]');
                        const originalBtnText = submitBtn.innerHTML;
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ekleniyor...';
                        
                        let coverImageUrl = '';
                        
                        // Upload cover if provided
                        if (coverFile) {
                            const formData = new FormData();
                            formData.append('action', 'upload_magazine_cover');
                            formData.append('file', coverFile);
                            
                            fetch('pages.php', {
                                method: 'POST',
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    coverImageUrl = data.url;
                                    addMagazineToDatabase(issueNumber, titleTr, publicationDate, coverImageUrl);
                                } else {
                                    isAddingMagazine = false;
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnText;
                                    alert('Kapak resmi yüklenemedi: ' + (data.error || 'Bilinmeyen hata'));
                                }
                            })
                            .catch(error => {
                                isAddingMagazine = false;
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalBtnText;
                                alert('Hata: ' + error.message);
                            });
                        } else {
                            addMagazineToDatabase(issueNumber, titleTr, publicationDate, coverImageUrl);
                        }
                        
                        return false;
                    }
                    
                    function addMagazineToDatabase(issueNumber, titleTr, publicationDate, coverImageUrl) {
                        const formData = new FormData();
                        formData.append('action', 'add_women_magazine');
                        formData.append('issue_number', issueNumber);
                        formData.append('title_tr', titleTr || 'Kadın Girişimciler Dergisi ' + issueNumber + '. Sayı');
                        formData.append('title_en', 'Women Entrepreneurs Magazine Issue ' + issueNumber);
                        formData.append('cover_image', coverImageUrl);
                        formData.append('publication_date', publicationDate);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            isAddingMagazine = false;
                            const submitBtn = document.querySelector('#addMagazineForm button[type="submit"]');
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fas fa-plus"></i> Dergi Ekle';
                            
                            if (data.success) {
                                alert('Dergi başarıyla eklendi! Şimdi sayfaları yükleyebilirsiniz.');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            isAddingMagazine = false;
                            const submitBtn = document.querySelector('#addMagazineForm button[type="submit"]');
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fas fa-plus"></i> Dergi Ekle';
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function manageMagazinePages(magazineId) {
                        currentMagazineId = magazineId;
                        const modal = document.getElementById('pagesModal');
                        const content = document.getElementById('pagesModalContent');
                        
                        // Load current pages
                        fetch(`pages.php?action=get_magazine_pages&magazine_id=${magazineId}`)
                            .then(response => response.text())
                            .then(html => {
                                content.innerHTML = html;
                                modal.style.display = 'block';
                            })
                            .catch(error => {
                                alert('Sayfalar yüklenirken hata oluştu: ' + error.message);
                            });
                    }
                    
                    function closePagesModal() {
                        document.getElementById('pagesModal').style.display = 'none';
                        currentMagazineId = null;
                    }
                    
                    function uploadMagazinePages() {
                        const fileInput = document.getElementById('magazine_pages_files');
                        if (!fileInput || !fileInput.files.length) {
                            alert('Lütfen en az bir dosya seçin');
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'upload_magazine_pages');
                        formData.append('magazine_id', currentMagazineId);
                        
                        // Append all files
                        for (let i = 0; i < fileInput.files.length; i++) {
                            formData.append('files[]', fileInput.files[i]);
                        }
                        
                        const uploadBtn = document.getElementById('uploadPagesBtn');
                        if (uploadBtn) {
                            uploadBtn.disabled = true;
                            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Yükleniyor...';
                        }
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (uploadBtn) {
                                uploadBtn.disabled = false;
                                uploadBtn.innerHTML = '<i class="fas fa-upload"></i> Sayfaları Yükle';
                            }
                            
                            if (data.success) {
                                alert(data.message || 'Sayfalar başarıyla yüklendi!');
                                manageMagazinePages(currentMagazineId); // Reload pages
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            if (uploadBtn) {
                                uploadBtn.disabled = false;
                                uploadBtn.innerHTML = '<i class="fas fa-upload"></i> Sayfaları Yükle';
                            }
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function deleteMagazinePage(pageId) {
                        if (!confirm('Bu sayfayı silmek istediğinizden emin misiniz?')) {
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'delete_magazine_page');
                        formData.append('id', pageId);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Sayfa başarıyla silindi!');
                                manageMagazinePages(currentMagazineId); // Reload pages
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                    
                    function editMagazine(id) {
                        // Fetch magazine data
                        fetch('pages.php?action=get_women_magazine&id=' + id)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success && data.magazine) {
                                    const mag = data.magazine;
                                    document.getElementById('edit_magazine_id').value = mag.id;
                                    document.getElementById('edit_title_tr').value = mag.title_tr || '';
                                    document.getElementById('edit_title_en').value = mag.title_en || '';
                                    document.getElementById('edit_description_tr').value = mag.description_tr || '';
                                    document.getElementById('edit_description_en').value = mag.description_en || '';
                                    document.getElementById('edit_publication_date').value = mag.publication_date || '';
                                    
                                    // Show cover preview if exists
                                    const coverPreview = document.getElementById('edit_cover_image_preview');
                                    if (mag.cover_image) {
                                        coverPreview.src = '../' + mag.cover_image;
                                        coverPreview.style.display = 'block';
                                    } else {
                                        coverPreview.style.display = 'none';
                                    }
                                    
                                    // Show modal
                                    document.getElementById('editMagazineModal').style.display = 'block';
                                } else {
                                    alert('Hata: Dergi bilgileri yüklenemedi');
                                }
                            })
                            .catch(error => {
                                alert('Hata: ' + error.message);
                            });
                    }
                    
                    function closeEditMagazineModal() {
                        document.getElementById('editMagazineModal').style.display = 'none';
                        document.getElementById('editMagazineForm').reset();
                        document.getElementById('edit_cover_image_preview').style.display = 'none';
                    }
                    
                    function previewEditCoverImage(input) {
                        if (input.files && input.files[0]) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const preview = document.getElementById('edit_cover_image_preview');
                                preview.src = e.target.result;
                                preview.style.display = 'block';
                            };
                            reader.readAsDataURL(input.files[0]);
                        }
                    }
                    
                    // Handle edit form submission
                    document.getElementById('editMagazineForm').addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        formData.append('action', 'update_women_magazine');
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Dergi başarıyla güncellendi!');
                                closeEditMagazineModal();
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    });
                    
                    function deleteMagazine(id) {
                        if (!confirm('Bu dergiyi ve tüm sayfalarını silmek istediğinizden emin misiniz?')) {
                            return;
                        }
                        
                        const formData = new FormData();
                        formData.append('action', 'delete_women_magazine');
                        formData.append('id', id);
                        
                        fetch('pages.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Dergi başarıyla silindi!');
                                location.reload();
                            } else {
                                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
                            }
                        })
                        .catch(error => {
                            alert('Hata: ' + error.message);
                        });
                    }
                </script>
                <?php endif; ?>
                
                <style>
                    .tox-tinymce {
                        border: 1px solid #ddd !important;
                        border-radius: 4px !important;
                    }
                    .tox .tox-toolbar {
                        background: #f8f9fa !important;
                    }
                </style>
                <script>
                    // TinyMCE Configuration (TinyMCE 6.0 compatible)
                    var tinymceConfig = {
                        selector: '#content_tr, #content_en, #sidebar_tr, #sidebar_en',
                        height: 600,
                        language: 'tr',
                        menubar: 'file edit view insert format table tools help',
                        plugins: [
                            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                            'insertdatetime', 'media', 'table', 'help', 'wordcount',
                            'emoticons', 'nonbreaking', 'pagebreak', 'quickbars', 'directionality'
                        ],
                        toolbar: 'undo redo | blocks | ' +
                            'bold italic underline strikethrough | forecolor backcolor | ' +
                            'alignleft aligncenter alignright alignjustify | ' +
                            'bullist numlist outdent indent | ' +
                            'removeformat | ' +
                            'link image media table | ' +
                            'code fullscreen preview | ' +
                            'emoticons charmap | ' +
                            'searchreplace',
                        content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; }',
                        block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Heading 5=h5; Heading 6=h6; Preformatted=pre',
                        image_advtab: true,
                        file_picker_types: 'image file',
                        file_picker_callback: function(callback, value, meta) {
                            if (meta.filetype === 'image') {
                                var input = document.createElement('input');
                                input.setAttribute('type', 'file');
                                input.setAttribute('accept', 'image/*');
                                input.onchange = function() {
                                    var file = this.files[0];
                                    var formData = new FormData();
                                    formData.append('file', file);
                                    formData.append('type', 'page_content');
                                    
                                    fetch('media-handler.php?action=upload_image', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            callback(data.url, {alt: file.name});
                                        } else {
                                            alert('Resim yüklenemedi: ' + (data.error || 'Bilinmeyen hata'));
                                        }
                                    })
                                    .catch(error => {
                                        alert('Resim yüklenirken bir hata oluştu: ' + error);
                                    });
                                };
                                input.click();
                            } else if (meta.filetype === 'file') {
                                var input = document.createElement('input');
                                input.setAttribute('type', 'file');
                                input.setAttribute('accept', '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar');
                                input.onchange = function() {
                                    var file = this.files[0];
                                    var formData = new FormData();
                                    formData.append('file', file);
                                    formData.append('type', 'page_content');
                                    
                                    fetch('media-handler.php?action=upload_file', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            callback(data.url, {text: file.name});
                                        } else {
                                            alert('Dosya yüklenemedi: ' + (data.error || 'Bilinmeyen hata'));
                                        }
                                    })
                                    .catch(error => {
                                        alert('Dosya yüklenirken bir hata oluştu: ' + error);
                                    });
                                };
                                input.click();
                            }
                        },
                        images_upload_handler: function(blobInfo, progress) {
                            return new Promise(function(resolve, reject) {
                                var formData = new FormData();
                                var xhr = new XMLHttpRequest();
                                xhr.withCredentials = false;
                                xhr.open('POST', 'media-handler.php?action=upload_image');
                                
                                xhr.upload.onprogress = function(e) {
                                    progress(e.loaded / e.total * 100);
                                };
                                
                                xhr.onload = function() {
                                    if (xhr.status === 403) {
                                        reject({message: 'HTTP Error: ' + xhr.status, remove: true});
                                        return;
                                    }
                                    
                                    if (xhr.status < 200 || xhr.status >= 300) {
                                        reject('HTTP Error: ' + xhr.status);
                                        return;
                                    }
                                    
                                    var json = JSON.parse(xhr.responseText);
                                    
                                    if (!json || typeof json.url !== 'string') {
                                        reject('Invalid JSON: ' + xhr.responseText);
                                        return;
                                    }
                                    
                                    resolve(json.url);
                                };
                                
                                xhr.onerror = function() {
                                    reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
                                };
                                
                                formData.append('file', blobInfo.blob(), blobInfo.filename());
                                formData.append('type', 'page_content');
                                xhr.send(formData);
                            });
                        },
                        paste_data_images: true,
                        automatic_uploads: true,
                        branding: false,
                        promotion: false,
                        setup: function(editor) {
                            // Add icon picker button
                            editor.ui.registry.addButton('iconpicker', {
                                text: 'İkon',
                                tooltip: 'İkon Ekle',
                                onAction: function() {
                                    editor.windowManager.open({
                                        title: 'İkon Seç',
                                        body: {
                                            type: 'panel',
                                            items: [
                                                {
                                                    type: 'htmlpanel',
                                                    html: '<div style="max-height: 400px; overflow-y: auto; padding: 10px;">' +
                                                        '<div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px;">' +
                                                        generateIconGrid() +
                                                        '</div></div>'
                                                },
                                                {
                                                    type: 'input',
                                                    name: 'icon_class',
                                                    label: 'Font Awesome Sınıfı',
                                                    placeholder: 'Örn: fas fa-home'
                                                }
                                            ]
                                        },
                                        buttons: [
                                            {
                                                type: 'custom',
                                                text: 'Ekle',
                                                primary: true,
                                                onAction: function(api) {
                                                    var iconClass = api.getData().icon_class;
                                                    if (iconClass) {
                                                        editor.insertContent('<i class="' + iconClass + '"></i>');
                                                        api.close();
                                                    }
                                                }
                                            },
                                            {
                                                type: 'cancel',
                                                text: 'İptal'
                                            }
                                        ]
                                    });
                                }
                            });
                            
                            // Add table tools
                            editor.ui.registry.addButton('tableinsert', {
                                text: 'Tablo',
                                tooltip: 'Tablo Ekle',
                                onAction: function() {
                                    editor.execCommand('mceInsertTable');
                                }
                            });
                        }
                    };
                    
                    // Generate icon grid HTML
                    function generateIconGrid() {
                        var icons = [
                            'fa-home', 'fa-user', 'fa-envelope', 'fa-phone', 'fa-map-marker-alt',
                            'fa-calendar', 'fa-clock', 'fa-file', 'fa-folder', 'fa-image',
                            'fa-video', 'fa-music', 'fa-download', 'fa-upload', 'fa-share',
                            'fa-heart', 'fa-star', 'fa-thumbs-up', 'fa-comment', 'fa-search',
                            'fa-settings', 'fa-cog', 'fa-edit', 'fa-trash', 'fa-save',
                            'fa-print', 'fa-pdf', 'fa-word', 'fa-excel', 'fa-powerpoint',
                            'fa-check', 'fa-times', 'fa-plus', 'fa-minus', 'fa-arrow-right',
                            'fa-arrow-left', 'fa-arrow-up', 'fa-arrow-down', 'fa-external-link', 'fa-link'
                        ];
                        
                        var html = '';
                        icons.forEach(function(icon) {
                            html += '<div style="text-align: center; padding: 10px; border: 1px solid #ddd; cursor: pointer; border-radius: 4px;" ' +
                                'onclick="insertIcon(\'' + icon + '\')" ' +
                                'onmouseover="this.style.background=\'#f0f0f0\'" ' +
                                'onmouseout="this.style.background=\'white\'">' +
                                '<i class="fas ' + icon + '" style="font-size: 24px;"></i><br>' +
                                '<small>' + icon.replace('fa-', '') + '</small>' +
                                '</div>';
                        });
                        return html;
                    }
                    
                    function insertIcon(iconClass) {
                        tinymce.activeEditor.insertContent('<i class="fas ' + iconClass + '"></i>');
                    }
                    
                    // Initialize TinyMCE
                    tinymce.init(tinymceConfig);
                    
                    // Update textareas before form submit
                    document.querySelector('form').addEventListener('submit', function(e) {
                        tinymce.triggerSave();
                    });
                </script>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
        // Auto-save draft (optional)
        let saveTimeout;
        document.querySelector('form')?.addEventListener('input', function() {
            clearTimeout(saveTimeout);
            // Could implement auto-save to localStorage here
        });
    </script>
</body>
</html>


