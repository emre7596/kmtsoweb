<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

set_time_limit(0);
date_default_timezone_set('Europe/Istanbul');

$rootDir = realpath(__DIR__ . '/..');
if ($rootDir === false) {
    fwrite(STDERR, "Project root not found.\n");
    exit(1);
}

$uploadsDir = $rootDir . DIRECTORY_SEPARATOR . 'uploads';
$legacyBaseUrl = 'https://www.kmtso.org.tr/img/haberler/';
if (!is_dir($uploadsDir)) {
    fwrite(STDERR, "Uploads directory not found: {$uploadsDir}\n");
    exit(1);
}

/**
 * Build a lowercase-basename => absolute path index for files in uploads directory.
 * If duplicate basenames exist, the first discovered path is retained.
 */
function buildUploadsIndex(string $uploadsDir): array
{
    $index = [];
    $flags = FilesystemIterator::SKIP_DOTS | FilesystemIterator::CURRENT_AS_FILEINFO;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($uploadsDir, $flags),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }
        $basename = strtolower($fileInfo->getBasename());
        if ($basename === '' || isset($index[$basename])) {
            continue;
        }
        $index[$basename] = $fileInfo->getPathname();
    }

    return $index;
}

function normalizeDbPath(string $dbPath): string
{
    $path = trim($dbPath);
    $path = str_replace('\\', '/', $path);
    $path = preg_replace('#/+#', '/', $path) ?? $path;
    return ltrim($path, '/');
}

function isSkippablePath(string $path): bool
{
    $lower = strtolower($path);
    return $path === ''
        || str_starts_with($lower, 'http://')
        || str_starts_with($lower, 'https://')
        || str_starts_with($lower, 'data:');
}

function ensureDirectory(string $path): bool
{
    $dir = dirname($path);
    if (is_dir($dir)) {
        return true;
    }
    return mkdir($dir, 0755, true);
}

function relativePath(string $absolutePath, string $rootDir): string
{
    $normalizedRoot = rtrim(str_replace('\\', '/', $rootDir), '/') . '/';
    $normalizedPath = str_replace('\\', '/', $absolutePath);
    if (str_starts_with($normalizedPath, $normalizedRoot)) {
        return substr($normalizedPath, strlen($normalizedRoot));
    }
    return $normalizedPath;
}

function getResponseHeaderValue(array $headers, string $name): ?string
{
    $needle = strtolower($name) . ':';
    foreach ($headers as $line) {
        if (str_starts_with(strtolower($line), $needle)) {
            return trim(substr($line, strlen($needle)));
        }
    }
    return null;
}

function downloadToPath(string $url, string $targetAbsPath): array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_USERAGENT => 'KMTSO-Media-Migrator/1.0',
            CURLOPT_HEADER => true,
        ]);
        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            curl_close($ch);
            return [false, 'curl_' . ($err !== '' ? $err : 'exec_failed')];
        }
        $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $contentType = strtolower((string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE));
        curl_close($ch);

        $body = (string)substr($raw, $headerSize);
        if ($statusCode !== 200) {
            return [false, "http_{$statusCode}"];
        }
        if ($contentType !== '' && str_contains($contentType, 'text/html')) {
            return [false, 'html_response'];
        }
        if ($body === '') {
            return [false, 'empty_body'];
        }
        if (!ensureDirectory($targetAbsPath)) {
            return [false, 'mkdir_failed'];
        }
        $bytes = @file_put_contents($targetAbsPath, $body);
        if ($bytes === false || $bytes === 0) {
            return [false, 'write_failed'];
        }
        return [true, 'downloaded'];
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 25,
            'follow_location' => 1,
            'max_redirects' => 5,
            'header' => "User-Agent: KMTSO-Media-Migrator/1.0\r\n",
        ],
    ]);

    $body = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];
    $statusLine = $headers[0] ?? '';
    $statusCode = 0;
    if (preg_match('#\s(\d{3})\s#', $statusLine, $m)) {
        $statusCode = (int)$m[1];
    }
    $contentType = strtolower((string)getResponseHeaderValue($headers, 'Content-Type'));

    if ($body === false || $statusCode !== 200) {
        return [false, "http_{$statusCode}"];
    }
    if ($contentType !== '' && str_contains($contentType, 'text/html')) {
        return [false, 'html_response'];
    }
    if ($body === '') {
        return [false, 'empty_body'];
    }
    if (!ensureDirectory($targetAbsPath)) {
        return [false, 'mkdir_failed'];
    }
    $bytes = @file_put_contents($targetAbsPath, $body);
    if ($bytes === false || $bytes === 0) {
        return [false, 'write_failed'];
    }
    return [true, 'downloaded'];
}

try {
    $pdo = getDBConnection();
} catch (Throwable $e) {
    fwrite(STDERR, "DB connection failed: " . $e->getMessage() . "\n");
    exit(1);
}

$sql = "
    SELECT 'news' AS source_table, id AS source_id, 'image_url' AS source_column, image_url AS media_path
    FROM news WHERE image_url IS NOT NULL AND TRIM(image_url) <> ''
    UNION ALL
    SELECT 'news' AS source_table, id AS source_id, 'file_url' AS source_column, file_url AS media_path
    FROM news WHERE file_url IS NOT NULL AND TRIM(file_url) <> ''
    UNION ALL
    SELECT 'announcements' AS source_table, id AS source_id, 'image_url' AS source_column, image_url AS media_path
    FROM announcements WHERE image_url IS NOT NULL AND TRIM(image_url) <> ''
    UNION ALL
    SELECT 'announcements' AS source_table, id AS source_id, 'file_url' AS source_column, file_url AS media_path
    FROM announcements WHERE file_url IS NOT NULL AND TRIM(file_url) <> ''
";

$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$index = buildUploadsIndex($uploadsDir);

$stats = [
    'total_rows' => count($rows),
    'skipped' => 0,
    'already_exists' => 0,
    'copied' => 0,
    'downloaded' => 0,
    'missing_source' => 0,
    'download_failed' => 0,
    'copy_errors' => 0,
];

$missingExamples = [];
$copiedExamples = [];

foreach ($rows as $row) {
    $rawPath = (string)$row['media_path'];
    if (isSkippablePath($rawPath)) {
        $stats['skipped']++;
        continue;
    }

    $normalizedPath = normalizeDbPath($rawPath);
    $targetAbsPath = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalizedPath);

    if (is_file($targetAbsPath)) {
        $stats['already_exists']++;
        continue;
    }

    $originalFilename = basename($normalizedPath);
    $filenameKey = strtolower($originalFilename);
    if ($originalFilename === '' || !isset($index[$filenameKey])) {
        $candidates = array_values(array_unique([
            $originalFilename,
            strtolower($originalFilename),
            strtoupper($originalFilename),
            preg_replace('/\\.JPG$/', '.jpg', $originalFilename) ?? $originalFilename,
            preg_replace('/\\.jpg$/', '.JPG', $originalFilename) ?? $originalFilename,
            preg_replace('/\\.JPEG$/', '.jpeg', $originalFilename) ?? $originalFilename,
            preg_replace('/\\.jpeg$/', '.JPEG', $originalFilename) ?? $originalFilename,
        ]));
        $ok = false;
        $reason = 'not_tried';
        $downloadUrl = '';
        foreach ($candidates as $candidate) {
            $downloadUrl = $legacyBaseUrl . rawurlencode($candidate);
            [$ok, $reason] = downloadToPath($downloadUrl, $targetAbsPath);
            if ($ok) {
                break;
            }
        }
        if ($ok) {
            $stats['downloaded']++;
            if (count($copiedExamples) < 25) {
                $copiedExamples[] = sprintf(
                    "%s#%s %s: %s -> %s",
                    $row['source_table'],
                    $row['source_id'],
                    $row['source_column'],
                    $downloadUrl,
                    $normalizedPath
                );
            }
            continue;
        }

        $stats['missing_source']++;
        $stats['download_failed']++;
        if (count($missingExamples) < 25) {
            $missingExamples[] = sprintf(
                "%s#%s %s -> %s (download: %s)",
                $row['source_table'],
                $row['source_id'],
                $row['source_column'],
                $normalizedPath,
                $reason
            );
        }
        continue;
    }

    $sourceAbsPath = $index[$filenameKey];
    if (!ensureDirectory($targetAbsPath)) {
        $stats['copy_errors']++;
        continue;
    }

    if (@copy($sourceAbsPath, $targetAbsPath)) {
        $stats['copied']++;
        if (count($copiedExamples) < 25) {
            $copiedExamples[] = sprintf(
                "%s#%s %s: %s -> %s",
                $row['source_table'],
                $row['source_id'],
                $row['source_column'],
                relativePath($sourceAbsPath, $rootDir),
                $normalizedPath
            );
        }
    } else {
        $stats['copy_errors']++;
    }
}

echo "Legacy media migration completed.\n";
echo "Timestamp: " . date('Y-m-d H:i:s') . "\n";
echo "Rows scanned: {$stats['total_rows']}\n";
echo "Already exists: {$stats['already_exists']}\n";
echo "Copied: {$stats['copied']}\n";
echo "Downloaded: {$stats['downloaded']}\n";
echo "Missing source: {$stats['missing_source']}\n";
echo "Download failed: {$stats['download_failed']}\n";
echo "Copy errors: {$stats['copy_errors']}\n";
echo "Skipped: {$stats['skipped']}\n";

if (!empty($copiedExamples)) {
    echo "\nCopied examples:\n";
    foreach ($copiedExamples as $line) {
        echo "- {$line}\n";
    }
}

if (!empty($missingExamples)) {
    echo "\nMissing source examples:\n";
    foreach ($missingExamples as $line) {
        echo "- {$line}\n";
    }
}

exit(0);
