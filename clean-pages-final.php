<?php
/**
 * Final Sayfa Temizleme Scripti
 * İçe aktarılan sayfalardaki gereksiz HTML kodlarını tamamen temizler
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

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

function cleanPageContent($filePath) {
    if (!file_exists($filePath)) {
        return ['success' => false, 'message' => 'Dosya bulunamadı'];
    }
    
    $content = file_get_contents($filePath);
    
    // DOM ile parse et
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $content);
    $dom->encoding = 'UTF-8';
    
    $xpath = new DOMXPath($dom);
    
    // İçerik bölümünü bul
    $contentNodes = $xpath->query('//div[@id="icerik"] | //div[@id="ic"] | //div[contains(@class, "icerikmargin")]');
    
    $cleanContent = '';
    
    if ($contentNodes->length > 0) {
        $contentNode = $contentNodes->item(0);
        
        // İçerik node'unun içindeki tüm paragraf, başlık, liste ve resim elementlerini al
        $textNodes = $xpath->query('.//p | .//h1 | .//h2 | .//h3 | .//h4 | .//h5 | .//h6 | .//ul | .//ol | .//li | .//img | .//div[contains(@class, "fs16")]', $contentNode);
        
        foreach ($textNodes as $node) {
            $tagName = $node->nodeName;
            
            // Boş div'leri atla
            if ($tagName === 'div' && trim($node->textContent) === '') {
                continue;
            }
            
            // Sadece içerik dolu elementleri al
            if (trim($node->textContent) !== '' || $tagName === 'img') {
                $nodeHTML = $dom->saveHTML($node);
                
                // Gereksiz attribute'ları temizle
                $nodeHTML = preg_replace('/\s+uk-[^=]*="[^"]*"/', '', $nodeHTML);
                $nodeHTML = preg_replace('/\s+id="[^"]*"/', '', $nodeHTML);
                $nodeHTML = preg_replace('/\s+class="[^"]*"/', '', $nodeHTML);
                $nodeHTML = preg_replace('/\s+style="[^"]*"/', '', $nodeHTML);
                $nodeHTML = preg_replace('/\s+aria-[^=]*="[^"]*"/', '', $nodeHTML);
                $nodeHTML = preg_replace('/\s+data-[^=]*="[^"]*"/', '', $nodeHTML);
                $nodeHTML = preg_replace('/\s+width="[^"]*"/', '', $nodeHTML);
                $nodeHTML = preg_replace('/\s+height="[^"]*"/', '', $nodeHTML);
                
                // Boş span'ları kaldır
                $nodeHTML = preg_replace('/<span[^>]*>\s*<\/span>/', '', $nodeHTML);
                
                $cleanContent .= $nodeHTML . "\n";
            }
        }
    }
    
    // Eğer içerik bulunamazsa, text içeriğini al
    if (empty(trim(strip_tags($cleanContent)))) {
        $bodyNodes = $xpath->query('//body');
        if ($bodyNodes->length > 0) {
            $textContent = $bodyNodes->item(0)->textContent;
            $textContent = preg_replace('/\s+/', ' ', $textContent);
            $textContent = trim($textContent);
            
            // Gereksiz metinleri filtrele
            $textContent = preg_replace('/Sayfa Görüntülenme.*?$/i', '', $textContent);
            $textContent = preg_replace('/Anasayfa.*?Kvkk.*?İletişim/i', '', $textContent);
            $textContent = preg_replace('/03442353220/i', '', $textContent);
            $textContent = preg_replace('/kmtso@hs01\.kep\.tr/i', '', $textContent);
            $textContent = preg_replace('/info@kmtso\.org\.tr/i', '', $textContent);
            
            if (strlen($textContent) > 50) {
                $paragraphs = preg_split('/\.\s+/', $textContent);
                foreach ($paragraphs as $para) {
                    $para = trim($para);
                    if (strlen($para) > 10 && !preg_match('/^(Anasayfa|Kvkk|İletişim|0344|Kep|info@|Oda Bilgileri|Kurumsal Yapı)/i', $para)) {
                        $cleanContent .= '<p>' . htmlspecialchars($para) . '</p>' . "\n";
                    }
                }
            }
        }
    }
    
    $cleanContent = trim($cleanContent);
    
    // Boş div'leri temizle
    $cleanContent = preg_replace('/<div[^>]*>\s*<\/div>/i', '', $cleanContent);
    $cleanContent = preg_replace('/<div[^>]*>\s*<div[^>]*>\s*<\/div>\s*<\/div>/i', '', $cleanContent);
    
    // Gereksiz boşlukları temizle
    $cleanContent = preg_replace('/\s+/', ' ', $cleanContent);
    $cleanContent = preg_replace('/>\s+</', '><', $cleanContent);
    $cleanContent = trim($cleanContent);
    
    // Eğer içerik hala çok kısaysa, sayfayı olduğu gibi bırak
    if (strlen(strip_tags($cleanContent)) < 20) {
        return ['success' => false, 'message' => 'İçerik çok kısa, temizlenmedi'];
    }
    
    // İçeriği güncelle - sadece içerik div'ini değiştir
    $newContentDiv = '<div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">' . "\n";
    $newContentDiv .= '                ' . $cleanContent . "\n";
    $newContentDiv .= '            </div>';
    
    // İçerik bölümünü bul ve değiştir
    // Önce başlangıç noktasını bul
    $startPos = strpos($content, '<!-- İçerik buraya gelecek -->');
    if ($startPos === false) {
        return ['success' => false, 'message' => 'İçerik bölümü bulunamadı'];
    }
    
    // İçerik bölümünden önceki kısmı al
    $beforeContent = substr($content, 0, $startPos);
    
    // İçerik bölümünden sonraki kısmı bul ve temizle
    $afterContent = substr($content, $startPos);
    
    // İçerik div'ini değiştir
    $afterContent = preg_replace(
        '/<!-- İçerik buraya gelecek -->.*?<div[^>]*>.*?<\/div>/s',
        '<!-- İçerik buraya gelecek -->' . "\n            " . $newContentDiv,
        $afterContent,
        1
    );
    
    // İçerik div'inden sonraki tüm gereksiz kodları kaldır
    // İçerik div'inin kapanış tag'ini bul
    $contentDivEnd = strpos($afterContent, '</div>', strpos($afterContent, $newContentDiv) + strlen($newContentDiv));
    
    if ($contentDivEnd !== false) {
        // İçerik div'inden önceki kısmı al
        $contentPart = substr($afterContent, 0, $contentDivEnd + 6); // +6 for </div>
        
        // İçerik div'inden sonraki tüm gereksiz kodları kaldır
        // Sadece gerekli kapanış tag'lerini bırak: </div> (içerik) </div> (container) </section>
        $afterContent = $contentPart . "\n        </div>\n    </section>";
    } else {
        // Fallback: regex ile temizle
        $afterContent = preg_replace(
            '/<\/div>\s*<\/div>.*?<\/section>/s',
            '</div>' . "\n        </div>\n    </section>",
            $afterContent,
            1
        );
    }
    
    // Eğer hala gereksiz kodlar varsa (</div> </div> </section> sonrası), onları da temizle
    $afterContent = preg_replace(
        '/<\/section>.*$/s',
        '</section>',
        $afterContent,
        1
    );
    
    // İçerikteki tekrarları temizle
    $cleanContent = preg_replace('/(<p>.*?<\/p>)\1+/s', '$1', $cleanContent);
    
    // Footer include'larını kontrol et ve ekle
    $footerInclude = "\n\n    <?php include 'includes/footer.php'; ?>\n    <?php include 'includes/page-footer.php'; ?>";
    if (strpos($afterContent, "<?php include 'includes/footer.php'; ?>") === false) {
        $afterContent = str_replace('</section>', '</section>' . $footerInclude, $afterContent);
    }
    
    $content = $beforeContent . $afterContent;
    
    // Dosyayı kaydet
    if (file_put_contents($filePath, $content)) {
        return ['success' => true, 'message' => 'Sayfa temizlendi'];
    } else {
        return ['success' => false, 'message' => 'Dosya kaydedilemedi'];
    }
}

$isCli = php_sapi_name() === 'cli';

if (!$isCli) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Sayfa Temizleme</title></head><body>";
}

$total = count($pagesToClean);
$success = 0;
$errors = [];

echo $isCli ? "Toplam $total sayfa temizlenecek...\n\n" : "<h1>Toplam $total sayfa temizlenecek...</h1>";

foreach ($pagesToClean as $filename) {
    $filePath = __DIR__ . '/' . $filename;
    
    echo $isCli ? "Temizleniyor: $filename\n" : "<p>Temizleniyor: $filename</p>";
    
    $result = cleanPageContent($filePath);
    
    if ($result['success']) {
        $success++;
        echo $isCli ? "  ✓ Başarılı\n" : "<p style='color:green'>✓ Başarılı</p>";
    } else {
        $errors[] = "$filename: {$result['message']}";
        echo $isCli ? "  ✗ {$result['message']}\n" : "<p style='color:red'>✗ {$result['message']}</p>";
    }
}

echo $isCli ? "\n=== ÖZET ===\nBaşarılı: $success/$total\n" : "<h2>Özet: Başarılı: $success/$total</h2>";

if (!$isCli) {
    echo "</body></html>";
}
?>

