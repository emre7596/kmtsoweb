<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$targetSlug = 'kurulus-istenen-evraklar-anonim';
$targetDirRelative = 'uploads/trade-registry/anonim-kurulus';
$targetDirAbsolute = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetDirRelative);

$files = [
    [
        'label' => 'Örnek Belge (bgf.doc)',
        'url' => 'https://www.kmtso.org.tr/wp-content/uploads/2020/07/bgf.doc',
    ],
    [
        'label' => 'Yeni Kayıt Evrakları (Tic_sicil_tuzel-1.doc)',
        'url' => 'https://www.kmtso.org.tr/wp-content/uploads/2021/11/Tic_sicil_tuzel-1.doc',
    ],
    [
        'label' => 'Ortak Harici Yönetim Üye Kabul (as_ortakharici_yonetimuyekabul.doc)',
        'url' => 'https://www.kmtso.org.tr/wp-content/uploads/2022/01/as_ortakharici_yonetimuyekabul.doc',
    ],
    [
        'label' => 'İştirak Kararı Örnek Belge (as_istirak_karar.doc)',
        'url' => 'https://www.kmtso.org.tr/wp-content/uploads/2020/07/as_istirak_karar.doc',
    ],
];

if (!is_dir($targetDirAbsolute) && !mkdir($targetDirAbsolute, 0755, true) && !is_dir($targetDirAbsolute)) {
    fwrite(STDERR, "Cannot create target directory: {$targetDirAbsolute}\n");
    exit(1);
}

function downloadFile(string $url, string $targetPath): bool
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 30,
            'follow_location' => 1,
            'max_redirects' => 5,
            'header' => "User-Agent: KMTSO-Importer/1.0\r\n",
        ],
    ]);
    $content = @file_get_contents($url, false, $context);
    if ($content === false || $content === '') {
        return false;
    }
    return file_put_contents($targetPath, $content) !== false;
}

try {
    $pdo = getDBConnection();
    $pdo->beginTransaction();

    $localLinks = [];
    foreach ($files as $file) {
        $fileName = basename(parse_url($file['url'], PHP_URL_PATH) ?? '');
        $localRelative = $targetDirRelative . '/' . $fileName;
        $localAbsolute = $targetDirAbsolute . DIRECTORY_SEPARATOR . $fileName;

        if (!is_file($localAbsolute)) {
            if (!downloadFile($file['url'], $localAbsolute)) {
                throw new RuntimeException("Failed to download file: {$file['url']}");
            }
        }

        $localLinks[] = [
            'label' => $file['label'],
            'href' => $localRelative,
        ];
    }

    $stmt = $pdo->prepare("SELECT id, content_tr FROM trade_registry_sections WHERE slug = :slug LIMIT 1");
    $stmt->execute([':slug' => $targetSlug]);
    $section = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$section) {
        throw new RuntimeException("Section not found for slug: {$targetSlug}");
    }

    $content = (string)$section['content_tr'];
    $startMarker = '<!-- START ANONIM_KURULUS_FILES -->';
    $endMarker = '<!-- END ANONIM_KURULUS_FILES -->';

    if (str_contains($content, $startMarker) && str_contains($content, $endMarker)) {
        $content = preg_replace(
            '/' . preg_quote($startMarker, '/') . '.*?' . preg_quote($endMarker, '/') . '/s',
            '',
            $content
        ) ?? $content;
    }

    $listHtml = $startMarker . "\n";
    $listHtml .= '<h4>İlgili Dosyalar</h4>' . "\n";
    $listHtml .= "<ul>\n";
    foreach ($localLinks as $link) {
        $label = htmlspecialchars($link['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $href = htmlspecialchars($link['href'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $listHtml .= '  <li><a href="' . $href . '" target="_blank" rel="noopener noreferrer">' . $label . "</a></li>\n";
    }
    $listHtml .= "</ul>\n";
    $listHtml .= $endMarker;

    $content = rtrim($content) . "\n\n" . $listHtml;

    $update = $pdo->prepare("UPDATE trade_registry_sections SET content_tr = :content_tr, updated_at = NOW() WHERE id = :id");
    $update->execute([
        ':id' => (int)$section['id'],
        ':content_tr' => $content,
    ]);

    $pdo->commit();
    echo "Imported files and updated section content for slug {$targetSlug}.\n";
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Import failed: " . $e->getMessage() . "\n");
    exit(1);
}
