<?php
/**
 * Web Content Importer
 * https://www.kmtso.org.tr/ sitesinden içerikleri çekip sisteme aktarır
 */

require_once 'config/database.php';
require_once 'config/config.php';

// Hata raporlamayı aç
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Base URL
define('SOURCE_URL', 'https://www.kmtso.org.tr/');

// Rate limiting için bekleme süresi (saniye)
define('REQUEST_DELAY', 2);

/**
 * URL'den içerik çek
 */
function fetchContent($url) {
    $ch = curl_init();
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_ENCODING => 'gzip, deflate',
        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: tr-TR,tr;q=0.9,en-US;q=0.8,en;q=0.7',
        ]
    ]);
    
    $html = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['error' => $error, 'html' => null];
    }
    
    if ($httpCode !== 200) {
        return ['error' => "HTTP $httpCode", 'html' => null];
    }
    
    return ['error' => null, 'html' => $html];
}

/**
 * HTML içeriğini temizle ve çıkar
 */
function extractContent($html, $url) {
    if (!$html) {
        return null;
    }
    
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    $dom->encoding = 'UTF-8';
    
    $xpath = new DOMXPath($dom);
    
    // Sayfa başlığını bul
    $titleNode = $xpath->query('//title')->item(0);
    $title = $titleNode ? trim($titleNode->textContent) : '';
    
    // Ana içerik alanını bul - önce özel içerik alanlarını dene
    $contentSelectors = [
        '//div[@id="icerik"]',
        '//div[@id="ic"]',
        '//div[contains(@class, "icerikmargin")]',
        '//div[contains(@class, "page-content")]',
        '//main',
        '//article',
        '//div[@class="content"]',
        '//div[@id="content"]',
    ];
    
    $content = '';
    $contentNode = null;
    
    foreach ($contentSelectors as $selector) {
        $nodes = $xpath->query($selector);
        if ($nodes->length > 0) {
            $contentNode = $nodes->item(0);
            break;
        }
    }
    
    if ($contentNode) {
        // İstenmeyen elementleri kaldır
        $removeSelectors = [
            './/script',
            './/style',
            './/nav',
            './/header',
            './/footer',
            './/aside',
            './/form',
            './/iframe',
            './/div[@id="header"]',
            './/div[contains(@class, "header")]',
            './/div[contains(@class, "footer")]',
            './/div[contains(@class, "fotter")]',
            './/div[contains(@class, "buton-pd")]',
            './/div[contains(@class, "sharethis")]',
            './/div[contains(@class, "left-menu")]',
            './/div[contains(@class, "solmenupadding")]',
            './/div[contains(@class, "icsayfasolmenu")]',
            './/ul[contains(@class, "uk-slider")]',
            './/div[contains(@class, "uk-slider")]',
            './/link',
        ];
        
        foreach ($removeSelectors as $selector) {
            $nodes = $xpath->query($selector, $contentNode);
            foreach ($nodes as $node) {
                if ($node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }
        
        // Sadece paragraf, başlık ve temel içerik elementlerini al
        $allowedTags = ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'strong', 'em', 'b', 'i', 'u', 'br', 'ul', 'ol', 'li', 'a', 'img', 'table', 'tr', 'td', 'th', 'tbody', 'thead'];
        $innerHTML = '';
        
        foreach ($contentNode->childNodes as $child) {
            if ($child->nodeType === XML_ELEMENT_NODE) {
                $innerHTML .= $dom->saveHTML($child);
            } elseif ($child->nodeType === XML_TEXT_NODE) {
                $text = trim($child->textContent);
                if (!empty($text)) {
                    $innerHTML .= '<p>' . htmlspecialchars($text) . '</p>';
                }
            }
        }
        
        $content = $innerHTML;
        
        // Bağlantıları düzelt
        $content = preg_replace('/href="https?:\/\/[^"]+"/', 'href="#"', $content);
        $content = preg_replace('/src="https?:\/\/[^"]+"/', 'src="#"', $content);
        
        // Gereksiz class ve id'leri temizle
        $content = preg_replace('/\s+class="[^"]*"/', '', $content);
        $content = preg_replace('/\s+id="[^"]*"/', '', $content);
        $content = preg_replace('/\s+uk-[^=]*="[^"]*"/', '', $content);
        $content = preg_replace('/\s+style="[^"]*"/', '', $content);
        
        // Gereksiz boşlukları temizle
        $content = preg_replace('/\s+/', ' ', $content);
        $content = preg_replace('/>\s+</', '><', $content);
        $content = trim($content);
        
        // Eğer içerik çok kısaysa, muhtemelen yanlış alan seçilmiş
        if (strlen(strip_tags($content)) < 50) {
            // Body'den tekrar dene
            $bodyNodes = $xpath->query('//body');
            if ($bodyNodes->length > 0) {
                $bodyNode = $bodyNodes->item(0);
                // Sadece text içeriği al
                $textContent = $bodyNode->textContent;
                $textContent = preg_replace('/\s+/', ' ', $textContent);
                $textContent = trim($textContent);
                if (strlen($textContent) > 100) {
                    $content = '<p>' . htmlspecialchars($textContent) . '</p>';
                }
            }
        }
    }
    
    return [
        'title' => $title,
        'content' => $content
    ];
}

/**
 * Sayfa dosyasını güncelle
 */
function updatePageFile($filename, $title, $content) {
    $filePath = __DIR__ . '/' . $filename;
    
    // Dosya yoksa oluştur
    if (!file_exists($filePath)) {
        // Template'den başla
        $template = file_get_contents(__DIR__ . '/template-page.php');
        $pageContent = $template;
    } else {
        $pageContent = file_get_contents($filePath);
    }
    
    // Başlığı güncelle
    $pageContent = preg_replace(
        '/\$pageTitle\s*=\s*"[^"]*";/',
        '$pageTitle = "' . addslashes($title) . '";',
        $pageContent
    );
    
    // İçeriği güncelle
    $newContent = '<div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">' . "\n";
    $newContent .= '                ' . $content . "\n";
    $newContent .= '            </div>';
    
    // İçerik alanını bul ve değiştir
    if (preg_match('/<!-- İçerik buraya gelecek -->.*?<div[^>]*>.*?<\/div>/s', $pageContent, $matches)) {
        $pageContent = preg_replace(
            '/<!-- İçerik buraya gelecek -->.*?<div[^>]*>.*?<\/div>/s',
            '<!-- İçerik buraya gelecek -->' . "\n" . '            ' . $newContent,
            $pageContent
        );
    } else {
        // Eğer bulunamazsa, sayfa sonuna ekle
        $pageContent = str_replace(
            '<?php include \'includes/footer.php\'; ?>',
            $newContent . "\n\n    <?php include 'includes/footer.php'; ?>",
            $pageContent
        );
    }
    
    // Dosyayı kaydet
    return file_put_contents($filePath, $pageContent) !== false;
}

/**
 * URL'den dosya adını çıkar
 */
function urlToFilename($url) {
    $parsed = parse_url($url);
    $path = isset($parsed['path']) ? trim($parsed['path'], '/') : '';
    
    if (empty($path) || $path === 'index' || $path === 'index.php') {
        return 'index.php';
    }
    
    // PHP uzantısı yoksa ekle
    if (!preg_match('/\.(php|html)$/i', $path)) {
        $path .= '.php';
    }
    
    return $path;
}

// Sayfa URL'leri ve dosya eşleştirmeleri
$pages = [
    'https://www.kmtso.org.tr/kahramanmaras-hakkinda' => 'kahramanmaras-hakkinda.php',
    'https://www.kmtso.org.tr/vizyon-misyon' => 'vizyon-misyon.php',
    'https://www.kmtso.org.tr/kalite-politikamiz' => 'kalite-politikamiz.php',
    'https://www.kmtso.org.tr/akreditasyon' => 'akreditasyon.php',
    'https://www.kmtso.org.tr/organizasyon-yapisi' => 'organizasyon-yapisi.php',
    'https://www.kmtso.org.tr/uye-sorumluluklari' => 'uye-sorumluluklari.php',
    'https://www.kmtso.org.tr/uye-avantajlari' => 'uye-avantajlari.php',
    'https://www.kmtso.org.tr/ticaret-sicili' => 'ticaret-sicili.php',
    'https://www.kmtso.org.tr/meslek-komiteleri' => 'meslek-komiteleri.php',
    'https://www.kmtso.org.tr/k-yetki-belgesi' => 'k-yetki-belgesi.php',
    'https://www.kmtso.org.tr/sigorta-uygunluk-belgesi' => 'sigorta-uygunluk-belgesi.php',
    'https://www.kmtso.org.tr/kapasite-raporu' => 'kapasite-raporu.php',
    'https://www.kmtso.org.tr/yerli-mali-belgesi' => 'yerli-mali-belgesi.php',
    'https://www.kmtso.org.tr/is-makinesi-tescili' => 'is-makinesi-tescili.php',
    'https://www.kmtso.org.tr/tse' => 'tse.php',
    'https://www.kmtso.org.tr/uluslararasi-ticaret' => 'uluslararasi-ticaret.php',
    'https://www.kmtso.org.tr/proje' => 'proje.php',
    'https://www.kmtso.org.tr/sayisal-takograf' => 'sayisal-takograf.php',
    'https://www.kmtso.org.tr/online-hizmetler' => 'online-hizmetler.php',
    'https://www.kmtso.org.tr/guncel-mevzuatlar' => 'guncel-mevzuatlar.php',
    'https://www.kmtso.org.tr/girisimci-rehberi' => 'girisimci-rehberi.php',
    'https://www.kmtso.org.tr/yayinlar-ve-raporlar' => 'yayinlar-ve-raporlar.php',
    'https://www.kmtso.org.tr/zaman-tuneli' => 'zaman-tuneli.php',
    'https://www.kmtso.org.tr/iletisim-bilgileri' => 'iletisim-bilgileri.php',
    'https://www.kmtso.org.tr/sss' => 'sss.php',
];

// CLI veya web arayüzü
$isCli = php_sapi_name() === 'cli';

if (!$isCli) {
    ?>
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>İçerik İçe Aktarma</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 1200px;
                margin: 0 auto;
                padding: 20px;
                background: #f5f5f5;
            }
            .container {
                background: white;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #1a4d7a;
                margin-bottom: 30px;
            }
            .status {
                padding: 15px;
                margin: 10px 0;
                border-radius: 5px;
                border-left: 4px solid;
            }
            .status.success {
                background: #d4edda;
                border-color: #28a745;
                color: #155724;
            }
            .status.error {
                background: #f8d7da;
                border-color: #dc3545;
                color: #721c24;
            }
            .status.info {
                background: #d1ecf1;
                border-color: #17a2b8;
                color: #0c5460;
            }
            .progress {
                margin: 20px 0;
                padding: 15px;
                background: #f8f9fa;
                border-radius: 5px;
            }
            button {
                background: #1a4d7a;
                color: white;
                border: none;
                padding: 12px 24px;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px;
                margin: 10px 5px;
            }
            button:hover {
                background: #2c6a9e;
            }
            button:disabled {
                background: #ccc;
                cursor: not-allowed;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>İçerik İçe Aktarma</h1>
            <?php
}

// İşlemi başlat
$total = count($pages);
$success = 0;
$errors = [];

echo $isCli ? "Toplam $total sayfa işlenecek...\n\n" : "<div class='progress'>Toplam $total sayfa işlenecek...</div>";

foreach ($pages as $url => $filename) {
    $pageTitle = basename($url, '.php');
    
    echo $isCli ? "İşleniyor: $url -> $filename\n" : "<div class='status info'>İşleniyor: $url -> $filename</div>";
    
    // İçeriği çek
    $result = fetchContent($url);
    
    if ($result['error']) {
        $errorMsg = "$url: " . $result['error'];
        $errors[] = $errorMsg;
        echo $isCli ? "  HATA: {$result['error']}\n" : "<div class='status error'>HATA: {$result['error']}</div>";
        sleep(REQUEST_DELAY);
        continue;
    }
    
    // İçeriği çıkar
    $extracted = extractContent($result['html'], $url);
    
    if (!$extracted || empty($extracted['content'])) {
        $errorMsg = "$url: İçerik çıkarılamadı";
        $errors[] = $errorMsg;
        echo $isCli ? "  UYARI: İçerik çıkarılamadı\n" : "<div class='status error'>UYARI: İçerik çıkarılamadı</div>";
        sleep(REQUEST_DELAY);
        continue;
    }
    
    // Dosyayı güncelle
    $title = $extracted['title'] ?: $pageTitle;
    $updated = updatePageFile($filename, $title, $extracted['content']);
    
    if ($updated) {
        $success++;
        echo $isCli ? "  ✓ Başarılı\n" : "<div class='status success'>✓ Başarılı: $filename güncellendi</div>";
    } else {
        $errorMsg = "$url: Dosya güncellenemedi";
        $errors[] = $errorMsg;
        echo $isCli ? "  HATA: Dosya güncellenemedi\n" : "<div class='status error'>HATA: Dosya güncellenemedi</div>";
    }
    
    // Rate limiting
    sleep(REQUEST_DELAY);
}

// Özet
echo $isCli ? "\n" : "<div class='progress'>";
echo $isCli ? "=== ÖZET ===\n" : "<h2>Özet</h2>";
echo $isCli ? "Başarılı: $success/$total\n" : "<p><strong>Başarılı:</strong> $success/$total</p>";

if (!empty($errors)) {
    echo $isCli ? "Hatalar:\n" : "<p><strong>Hatalar:</strong></p><ul>";
    foreach ($errors as $error) {
        echo $isCli ? "  - $error\n" : "<li>$error</li>";
    }
    echo $isCli ? "" : "</ul>";
}

echo $isCli ? "\n" : "</div>";

if (!$isCli) {
    ?>
        </div>
    </body>
    </html>
    <?php
}
?>

