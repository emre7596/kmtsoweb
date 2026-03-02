<?php
/**
 * Sayfa Temizleme Scripti
 * İçe aktarılan sayfalardaki gereksiz HTML kodlarını temizler
 */

// Hata raporlamayı aç
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Temizlenecek sayfalar listesi
$pagesToClean = [
    'kahramanmaras-hakkinda.php',
    'vizyon-misyon.php',
    'kalite-politikamiz.php',
    'akreditasyon.php',
    'organizasyon-yapisi.php',
    'uye-sorumluluklari.php',
    'uye-avantajlari.php',
    'ticaret-sicili.php',
    'meslek-komiteleri.php',
    'k-yetki-belgesi.php',
    'sigorta-uygunluk-belgesi.php',
    'kapasite-raporu.php',
    'yerli-mali-belgesi.php',
    'is-makinesi-tescili.php',
    'tse.php',
    'uluslararasi-ticaret.php',
    'proje.php',
    'sayisal-takograf.php',
    'online-hizmetler.php',
    'guncel-mevzuatlar.php',
    'girisimci-rehberi.php',
    'yayinlar-ve-raporlar.php',
    'zaman-tuneli.php',
    'iletisim-bilgileri.php',
    'sss.php',
];

/**
 * Sayfa içeriğini temizle
 */
function cleanPageContent($filePath) {
    if (!file_exists($filePath)) {
        return ['success' => false, 'message' => 'Dosya bulunamadı'];
    }
    
    $content = file_get_contents($filePath);
    $originalContent = $content;
    
    // İçerik bölümünü bul
    if (!preg_match('/<!-- İçerik buraya gelecek -->(.*?)<\/div>\s*<\/div>\s*<\/section>/s', $content, $matches)) {
        return ['success' => false, 'message' => 'İçerik bölümü bulunamadı'];
    }
    
    $contentSection = $matches[1];
    
    // DOM ile içeriği parse et
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $contentSection);
    $dom->encoding = 'UTF-8';
    
    $xpath = new DOMXPath($dom);
    
    // Gerçek içerik alanını bul
    $contentNodes = $xpath->query('//div[@id="icerik"] | //div[@id="ic"] | //div[contains(@class, "icerikmargin")]');
    
    $realContent = '';
    
    if ($contentNodes->length > 0) {
        $contentNode = $contentNodes->item(0);
        
        // İçerik node'unun içindeki tüm paragraf, başlık ve liste elementlerini al
        $textNodes = $xpath->query('.//p | .//h1 | .//h2 | .//h3 | .//h4 | .//h5 | .//h6 | .//ul | .//ol | .//li | .//div[contains(@class, "fs16")] | .//img', $contentNode);
        
        foreach ($textNodes as $node) {
            $nodeHTML = $dom->saveHTML($node);
            // Gereksiz attribute'ları temizle
            $nodeHTML = preg_replace('/\s+uk-[^=]*="[^"]*"/', '', $nodeHTML);
            $nodeHTML = preg_replace('/\s+id="[^"]*"/', '', $nodeHTML);
            $nodeHTML = preg_replace('/\s+class="[^"]*"/', '', $nodeHTML);
            $nodeHTML = preg_replace('/\s+style="[^"]*"/', '', $nodeHTML);
            $nodeHTML = preg_replace('/\s+aria-[^=]*="[^"]*"/', '', $nodeHTML);
            $nodeHTML = preg_replace('/\s+data-[^=]*="[^"]*"/', '', $nodeHTML);
            $realContent .= $nodeHTML . "\n";
        }
        
        // Eğer içerik bulunamazsa, text içeriğini al
        if (empty(trim(strip_tags($realContent)))) {
            $textContent = $contentNode->textContent;
            $textContent = preg_replace('/\s+/', ' ', $textContent);
            $textContent = trim($textContent);
            
            if (strlen($textContent) > 50) {
                // Paragraflara böl
                $paragraphs = preg_split('/\.\s+/', $textContent);
                foreach ($paragraphs as $para) {
                    $para = trim($para);
                    if (strlen($para) > 10) {
                        $realContent .= '<p>' . htmlspecialchars($para) . '</p>' . "\n";
                    }
                }
            }
        }
    }
    
    // Eğer hala içerik yoksa, tüm body'den text al
    if (empty(trim(strip_tags($realContent)))) {
        $bodyNodes = $xpath->query('//body');
        if ($bodyNodes->length > 0) {
            $textContent = $bodyNodes->item(0)->textContent;
            $textContent = preg_replace('/\s+/', ' ', $textContent);
            $textContent = trim($textContent);
            
            // Gereksiz metinleri filtrele
            $textContent = preg_replace('/Sayfa Görüntülenme.*?$/i', '', $textContent);
            $textContent = preg_replace('/Anasayfa.*?Kvkk.*?İletişim/i', '', $textContent);
            
            if (strlen($textContent) > 50) {
                $paragraphs = preg_split('/\.\s+/', $textContent);
                foreach ($paragraphs as $para) {
                    $para = trim($para);
                    if (strlen($para) > 10 && !preg_match('/^(Anasayfa|Kvkk|İletişim|0344|Kep|info@)/i', $para)) {
                        $realContent .= '<p>' . htmlspecialchars($para) . '</p>' . "\n";
                    }
                }
            }
        }
    }
    
    $finalContent = trim($realContent);
    
    // Eğer içerik hala çok kısaysa, orijinal temizleme yöntemini kullan
    if (strlen(strip_tags($finalContent)) < 30) {
        // Basit temizleme - sadece gereksiz elementleri kaldır
        $finalContent = $contentSection;
    
        // Gereksiz HTML elementlerini kaldır
        $patterns = [
        // Body, header, footer gibi ana yapı elementleri
        '/<body[^>]*>.*?<\/body>/is',
        '/<div[^>]*id="header"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*header[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*fotter[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*footer[^"]*"[^>]*>.*?<\/div>/is',
        '/<nav[^>]*>.*?<\/nav>/is',
        '/<header[^>]*>.*?<\/header>/is',
        '/<footer[^>]*>.*?<\/footer>/is',
        '/<aside[^>]*>.*?<\/aside>/is',
        '/<form[^>]*>.*?<\/form>/is',
        
        // Script ve style etiketleri
        '/<script[^>]*>.*?<\/script>/is',
        '/<style[^>]*>.*?<\/style>/is',
        '/<link[^>]*>/i',
        
        // Gereksiz div'ler ve container'lar
        '/<div[^>]*class="[^"]*uk-container[^"]*"[^>]*>/i',
        '/<div[^>]*class="[^"]*uk-grid[^"]*"[^>]*>/i',
        '/<div[^>]*class="[^"]*uk-slider[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*buton-pd[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*sharethis[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*left-menu[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*solmenupadding[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*icsayfasolmenu[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*header-pd[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*header-margin[^"]*"[^>]*>.*?<\/div>/is',
        '/<div[^>]*class="[^"]*logo-left-blue[^"]*"[^>]*>.*?<\/div>/is',
        
        // Gereksiz attribute'lar
        '/\s+uk-[^=]*="[^"]*"/',
        '/\s+id="[^"]*"/',
        '/\s+class="[^"]*"/',
        '/\s+style="[^"]*"/',
        '/\s+aria-[^=]*="[^"]*"/',
        '/\s+data-[^=]*="[^"]*"/',
        
        // Boş div'ler
        '/<div[^>]*>\s*<\/div>/i',
        '/<div[^>]*>\s*<div[^>]*>\s*<\/div>\s*<\/div>/i',
        
        // Gereksiz linkler ve resimler
        '/<a[^>]*href="#"[^>]*>.*?<\/a>/is',
        '/<img[^>]*src="#"[^>]*>/i',
        
        // Sayfa görüntülenme sayısı
        '/Sayfa Görüntülenme\s*:\s*\d*/i',
    ];
    
        foreach ($patterns as $pattern) {
            $finalContent = preg_replace($pattern, '', $finalContent);
        }
    }
    
    // Temizlenmiş içeriği hazırla
    $finalContent = trim($finalContent);
    $finalContent = preg_replace('/\s+/', ' ', $finalContent);
    $finalContent = preg_replace('/>\s+</', '><', $finalContent);
    
    // İçeriği güncelle
    $newContentDiv = '<div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">' . "\n";
    $newContentDiv .= '                ' . $finalContent . "\n";
    $newContentDiv .= '            </div>';
    
    $content = preg_replace(
        '/<!-- İçerik buraya gelecek -->.*?<div[^>]*>.*?<\/div>/s',
        '<!-- İçerik buraya gelecek -->' . "\n" . '            ' . $newContentDiv,
        $content
    );
    
    // Dosyayı kaydet
    if (file_put_contents($filePath, $content)) {
        return ['success' => true, 'message' => 'Sayfa temizlendi'];
    } else {
        return ['success' => false, 'message' => 'Dosya kaydedilemedi'];
    }
}

// CLI veya web arayüzü
$isCli = php_sapi_name() === 'cli';

if (!$isCli) {
    ?>
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sayfa Temizleme</title>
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
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Sayfa Temizleme</h1>
            <?php
}

$total = count($pagesToClean);
$success = 0;
$errors = [];

echo $isCli ? "Toplam $total sayfa temizlenecek...\n\n" : "<div class='status info'>Toplam $total sayfa temizlenecek...</div>";

foreach ($pagesToClean as $filename) {
    $filePath = __DIR__ . '/' . $filename;
    
    echo $isCli ? "Temizleniyor: $filename\n" : "<div class='status info'>Temizleniyor: $filename</div>";
    
    $result = cleanPageContent($filePath);
    
    if ($result['success']) {
        $success++;
        echo $isCli ? "  ✓ Başarılı\n" : "<div class='status success'>✓ Başarılı: {$result['message']}</div>";
    } else {
        $errors[] = "$filename: {$result['message']}";
        echo $isCli ? "  ✗ HATA: {$result['message']}\n" : "<div class='status error'>✗ HATA: {$result['message']}</div>";
    }
}

// Özet
echo $isCli ? "\n" : "<div style='margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px;'>";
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

