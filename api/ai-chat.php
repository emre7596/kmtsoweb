<?php
require_once '../config/database.php';
require_once '../config/translations.php';

ini_set('display_errors', '0');
error_reporting(0);
ob_start();
header('Content-Type: application/json; charset=utf-8');

function aiJsonResponse($ok, $data = [], $status = 200) {
    if (ob_get_length()) {
        ob_clean();
    }
    http_response_code($status);
    echo json_encode(array_merge(['ok' => $ok], $data), JSON_UNESCAPED_UNICODE);
    exit;
}

function normalizeText($text) {
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/u', ' ', $text);
    return trim($text);
}

function extractAdminContent($raw) {
    if (preg_match('/<!--\s*ADMIN_CONTENT_START\s*-->(.*?)<!--\s*ADMIN_CONTENT_END\s*-->/s', $raw, $m)) {
        return $m[1];
    }
    return $raw;
}

function extractHeredocContent($raw, $lang) {
    $lang = strtolower($lang) === 'en' ? 'en' : 'tr';
    if ($lang === 'en') {
        if (preg_match("/\\$contentEn\\s*=\\s*<<<\\s*'CONTENT_EN'\\s*(.*?)\\s*CONTENT_EN;?/s", $raw, $m)) {
            return $m[1];
        }
    } else {
        if (preg_match("/\\$contentTr\\s*=\\s*<<<\\s*'CONTENT_TR'\\s*(.*?)\\s*CONTENT_TR;?/s", $raw, $m)) {
            return $m[1];
        }
    }
    return '';
}

function safeLower($text) {
    return function_exists('mb_strtolower') ? mb_strtolower($text) : strtolower($text);
}

function safeStripos($haystack, $needle) {
    if ($needle === '') {
        return false;
    }
    return function_exists('mb_stripos') ? mb_stripos($haystack, $needle) : stripos($haystack, $needle);
}

function safeSubstr($text, $start, $length = null) {
    if (function_exists('mb_substr')) {
        return $length === null ? mb_substr($text, $start) : mb_substr($text, $start, $length);
    }
    return $length === null ? substr($text, $start) : substr($text, $start, $length);
}

function safeStrlen($text) {
    return function_exists('mb_strlen') ? mb_strlen($text) : strlen($text);
}

function slugifyText($text) {
    $text = safeLower($text);
    $map = ['ğ' => 'g', 'ü' => 'u', 'ş' => 's', 'ı' => 'i', 'ö' => 'o', 'ç' => 'c'];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = trim($text);
    $text = preg_replace('/\s+/', '-', $text);
    return $text;
}

function extractHeadings($raw) {
    $headings = [];
    if (preg_match_all('/<h[2-5][^>]*>(.*?)<\/h[2-5]>/is', $raw, $matches)) {
        foreach ($matches[1] as $h) {
            $text = normalizeText(strip_tags($h));
            if ($text !== '') {
                $headings[] = $text;
            }
        }
    }
    return array_values(array_unique($headings));
}

function extractSnippet($text, $query, $length = 260) {
    $text = normalizeText($text);
    if ($text === '') {
        return '';
    }
    $terms = array_filter(preg_split('/\s+/u', safeLower($query)));
    $pos = null;
    foreach ($terms as $term) {
        $p = safeStripos($text, $term);
        if ($p !== false) {
            $pos = $p;
            break;
        }
    }
    if ($pos === null) {
        return safeSubstr($text, 0, $length) . (safeStrlen($text) > $length ? '...' : '');
    }
    $start = max(0, $pos - (int)($length / 2));
    $snippet = safeSubstr($text, $start, $length);
    if ($start > 0) {
        $snippet = '...' . $snippet;
    }
    if (($start + $length) < safeStrlen($text)) {
        $snippet .= '...';
    }
    return $snippet;
}

function ensureTables($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS ai_documents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255),
            content LONGTEXT,
            url VARCHAR(255),
            source_type VARCHAR(50),
            headings_json LONGTEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS ai_chat_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            question TEXT NOT NULL,
            answer TEXT NOT NULL,
            sources_json LONGTEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ip_address VARCHAR(45)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    try {
        $pdo->exec("ALTER TABLE ai_chat_logs ADD COLUMN provider VARCHAR(50) NULL");
    } catch (Exception $e) {
        // Ignore if already exists
    }
    try {
        $pdo->exec("ALTER TABLE ai_chat_logs ADD COLUMN source_type VARCHAR(50) NULL");
    } catch (Exception $e) {
        // Ignore if already exists
    }
    try {
        $pdo->exec("ALTER TABLE ai_chat_logs ADD COLUMN prompt_key VARCHAR(100) NULL");
    } catch (Exception $e) {
        // Ignore if already exists
    }
    try {
        $pdo->exec("ALTER TABLE ai_chat_logs ADD COLUMN source_url VARCHAR(255) NULL");
    } catch (Exception $e) {
        // Ignore if already exists
    }
    try {
        $pdo->exec("ALTER TABLE ai_chat_logs ADD COLUMN focus_key VARCHAR(120) NULL");
    } catch (Exception $e) {
        // Ignore if already exists
    }
    try {
        $pdo->exec("ALTER TABLE ai_chat_logs ADD COLUMN approved TINYINT(1) NOT NULL DEFAULT 0");
    } catch (Exception $e) {
        // Ignore if already exists
    }
    try {
        $pdo->exec("ALTER TABLE ai_documents ADD FULLTEXT KEY ai_fulltext (title, content)");
    } catch (Exception $e) {
        // Ignore if FULLTEXT is unsupported or already exists
    }
    try {
        $pdo->exec("ALTER TABLE ai_documents ADD COLUMN headings_json LONGTEXT NULL");
    } catch (Exception $e) {
        // Ignore if already exists
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS ai_focus_map (
            id INT AUTO_INCREMENT PRIMARY KEY,
            term VARCHAR(120) NOT NULL,
            url VARCHAR(255) NOT NULL,
            focus_key VARCHAR(120) NOT NULL,
            weight INT DEFAULT 1,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_term_url_focus (term, url, focus_key)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS ai_faq (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            match_text VARCHAR(255) NOT NULL,
            keywords VARCHAR(255),
            answer TEXT NOT NULL,
            source_url VARCHAR(255),
            focus_key VARCHAR(120),
            priority INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function tableExists($pdo, $table) {
    $stmt = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($table));
    return $stmt->rowCount() > 0;
}

function getSettingValue($pdo, $key, $default = '') {
    try {
        if (!tableExists($pdo, 'settings')) {
            return $default;
        }
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1");
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch();
        return $row ? $row['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function getGeminiApiKey($pdo) {
    $key = trim(getSettingValue($pdo, 'ai_gemini_api_key', ''));
    if ($key !== '') {
        return $key;
    }
    $envKey = trim($_ENV['GEMINI_API_KEY'] ?? $_SERVER['GEMINI_API_KEY'] ?? '');
    if ($envKey !== '') {
        return $envKey;
    }
    $fallbackKey = trim($_ENV['GOOGLE_API_KEY'] ?? $_SERVER['GOOGLE_API_KEY'] ?? '');
    return $fallbackKey;
}

function parseWhitelist($raw) {
    $lines = preg_split('/\r\n|\r|\n/', (string)$raw);
    $paths = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $paths[] = $line;
    }
    return $paths;
}

function isUrlAllowed($url, $whitelist) {
    if (empty($whitelist)) {
        return true;
    }
    foreach ($whitelist as $allowed) {
        if ($allowed === $url) {
            return true;
        }
        if ($allowed !== '' && strpos($url, $allowed) === 0) {
            return true;
        }
    }
    return false;
}

function detectSourceType($results) {
    if (empty($results)) {
        return 'page';
    }
    $counts = [];
    foreach ($results as $row) {
        $type = $row['source_type'] ?? 'page';
        $counts[$type] = ($counts[$type] ?? 0) + 1;
    }
    arsort($counts);
    return array_key_first($counts) ?: 'page';
}

function detectFollowUps($message, $sourceType) {
    $msg = safeLower($message);
    $followUps = [];
    $hasKurulus = strpos($msg, 'kuruluş') !== false || strpos($msg, 'kurulus') !== false || strpos($msg, 'şirket') !== false || strpos($msg, 'sirket') !== false;
    if ($hasKurulus) {
        $followUps = [
            [
                'label' => 'Anonim şirket (A.Ş.) kuruluş işlemleri',
                'url' => '/ticaret-sicili.php?section=kurulus'
            ],
            [
                'label' => 'Limited şirket (Ltd.) kuruluş işlemleri',
                'url' => '/ticaret-sicili.php?section=kurulus-istenen-evraklar-limited'
            ],
            [
                'label' => 'Şahıs şirketi kuruluş işlemleri',
                'url' => '/ticaret-sicili.php?section=kurulus-istenen-evraklar-sahis'
            ]
        ];
    }
    if ($sourceType === 'trade_registry' && empty($followUps)) {
        $followUps = [
            [
                'label' => 'Sicilden alınacak belgeler',
                'url' => '/ticaret-sicili.php?section=sicilden-alinacak-belgeler'
            ],
            [
                'label' => 'Adres değişikliği işlemleri',
                'url' => '/ticaret-sicili.php?section=adres-degisikligi'
            ],
            [
                'label' => 'Şube kuruluş işlemleri',
                'url' => '/ticaret-sicili.php?section=sube'
            ]
        ];
    }
    return $followUps;
}

function selectFocusFromHeadings($message, $headings) {
    if (empty($headings)) {
        return '';
    }
    $msg = safeLower($message);
    $best = '';
    $bestScore = 0;
    foreach ($headings as $h) {
        $hLower = safeLower($h);
        $score = 0;
        $terms = array_filter(preg_split('/\s+/u', $msg));
        foreach ($terms as $t) {
            if ($t !== '' && strpos($hLower, $t) !== false) {
                $score++;
            }
        }
        if ($score > $bestScore) {
            $bestScore = $score;
            $best = $h;
        }
    }
    if ($bestScore === 0) {
        return '';
    }
    return slugifyText($best);
}

function normalizeUrlWithoutFocus($url) {
    if (!$url) {
        return '';
    }
    $parts = parse_url($url);
    if (!$parts) {
        return $url;
    }
    $path = $parts['path'] ?? '';
    if (empty($parts['query'])) {
        return $path;
    }
    parse_str($parts['query'], $query);
    unset($query['focus']);
    $queryStr = http_build_query($query);
    return $queryStr ? ($path . '?' . $queryStr) : $path;
}

function applyFocusToUrl($url, $focusKey) {
    if ($url === '' || $focusKey === '') {
        return $url;
    }
    $sep = strpos($url, '?') === false ? '?' : '&';
    return $url . $sep . 'focus=' . urlencode($focusKey);
}

function extractTerms($message, $maxTerms = 8) {
    $msg = safeLower($message);
    $msg = preg_replace('/[^a-z0-9ğüşiöç\s-]/u', ' ', $msg);
    $parts = preg_split('/\s+/u', $msg);
    $terms = [];
    foreach ($parts as $p) {
        $p = trim($p);
        if ($p === '' || safeStrlen($p) < 3) {
            continue;
        }
        $terms[] = $p;
        if (count($terms) >= $maxTerms) {
            break;
        }
    }
    return array_values(array_unique($terms));
}

function normalizeQuery($message) {
    $msg = safeLower(trim($message));
    $msg = preg_replace('/[^a-z0-9ğüşiöç\s-]/u', ' ', $msg);
    $msg = preg_replace('/\s+/u', ' ', $msg);
    return trim($msg);
}

function matchFaq($pdo, $message) {
    try {
        $stmt = $pdo->query("SELECT * FROM ai_faq WHERE is_active = 1 ORDER BY priority DESC, id DESC");
        $rows = $stmt->fetchAll();
        if (!$rows) {
            return null;
        }
        $normalized = normalizeQuery($message);
        $terms = extractTerms($normalized);
        $best = null;
        $bestScore = 0;
        foreach ($rows as $row) {
            $score = 0;
            $matchText = normalizeQuery($row['match_text'] ?? '');
            if ($matchText !== '' && strpos($normalized, $matchText) !== false) {
                $score += 5;
            }
            $keywords = normalizeQuery($row['keywords'] ?? '');
            if ($keywords !== '') {
                foreach (explode(' ', $keywords) as $kw) {
                    if ($kw !== '' && strpos($normalized, $kw) !== false) {
                        $score += 2;
                    }
                }
            }
            foreach ($terms as $t) {
                if ($t !== '' && ($matchText !== '' && strpos($matchText, $t) !== false)) {
                    $score += 1;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $row;
            }
        }
        if ($bestScore >= 3) {
            return $best;
        }
        return null;
    } catch (Exception $e) {
        return null;
    }
}

function matchApprovedLog($pdo, $message) {
    try {
        $terms = extractTerms($message, 5);
        if (empty($terms)) {
            return null;
        }
        $like = '%' . normalizeQuery($message) . '%';
        $stmt = $pdo->prepare("
            SELECT * FROM ai_chat_logs
            WHERE approved = 1 AND (LOWER(question) LIKE LOWER(?) OR LOWER(answer) LIKE LOWER(?))
            ORDER BY id DESC
            LIMIT 1
        ");
        $stmt->execute([$like, $like]);
        $row = $stmt->fetch();
        if ($row) {
            return $row;
        }
        return null;
    } catch (Exception $e) {
        return null;
    }
}

function detectSmallTalk($message) {
    $msg = safeLower(trim($message));
    if ($msg === '') {
        return '';
    }
    $greetings = ['merhaba', 'selam', 'selamlar', 'iyi gunler', 'iyi günler', 'günaydın', 'iyi aksamlar', 'iyi akşamlar', 'nasilsin', 'nasılsın', 'naber', 'kolay gelsin'];
    foreach ($greetings as $greet) {
        if (strpos($msg, $greet) !== false) {
            return 'Merhaba! KMTSO ile ilgili hangi konuda yardımcı olabilirim? Örneğin: şirket kuruluşu, ticaret sicili, belge işlemleri.';
        }
    }
    return '';
}

function updateFocusMap($pdo, $message, $url, $focusKey) {
    $url = normalizeUrlWithoutFocus($url);
    if ($url === '' || $focusKey === '') {
        return;
    }
    $terms = extractTerms($message);
    if (empty($terms)) {
        return;
    }
    $stmt = $pdo->prepare("
        INSERT INTO ai_focus_map (term, url, focus_key, weight)
        VALUES (:term, :url, :focus_key, 1)
        ON DUPLICATE KEY UPDATE weight = weight + 1, updated_at = CURRENT_TIMESTAMP
    ");
    foreach ($terms as $term) {
        $stmt->execute([
            ':term' => $term,
            ':url' => $url,
            ':focus_key' => $focusKey
        ]);
    }
}

function getFocusSuggestion($pdo, $message) {
    $terms = extractTerms($message);
    if (empty($terms)) {
        return null;
    }
    $placeholders = implode(',', array_fill(0, count($terms), '?'));
    $stmt = $pdo->prepare("
        SELECT url, focus_key, SUM(weight) AS score
        FROM ai_focus_map
        WHERE term IN ($placeholders)
        GROUP BY url, focus_key
        ORDER BY score DESC
        LIMIT 1
    ");
    $stmt->execute($terms);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }
    return [
        'url' => $row['url'],
        'focus_key' => $row['focus_key']
    ];
}

function detectDeepLink($message) {
    $msg = safeLower($message);
    if (strpos($msg, 'merkez nakli') !== false || strpos($msg, 'merkez nakil') !== false) {
        $focus = 'merkez-nakli';
        if (strpos($msg, 'anonim') !== false || strpos($msg, 'a.ş') !== false || strpos($msg, 'aş') !== false || strpos($msg, 'a.s') !== false) {
            return '/ticaret-sicili.php?section=kurulus&focus=' . $focus;
        }
        if (strpos($msg, 'limited') !== false || strpos($msg, 'ltd') !== false) {
            return '/ticaret-sicili.php?section=kurulus-istenen-evraklar-limited&focus=' . $focus;
        }
        if (strpos($msg, 'şahıs') !== false || strpos($msg, 'sahis') !== false) {
            return '/ticaret-sicili.php?section=kurulus-istenen-evraklar-sahis&focus=' . $focus;
        }
    }
    return '';
}
function getPromptByType($pdo, $sourceType) {
    $map = [
        'news' => 'ai_prompt_news',
        'announcements' => 'ai_prompt_announcements',
        'events' => 'ai_prompt_events',
        'trade_registry' => 'ai_prompt_trade_registry',
        'committees' => 'ai_prompt_committees',
        'k_authorization' => 'ai_prompt_k_authorization',
        'page' => 'ai_prompt_pages'
    ];
    $key = $map[$sourceType] ?? 'ai_prompt_default';
    $prompt = trim(getSettingValue($pdo, $key, ''));
    if ($prompt === '') {
        $key = 'ai_prompt_default';
        $prompt = trim(getSettingValue($pdo, $key, ''));
    }
    return [$key, $prompt];
}

function callGemini($apiKey, $prompt) {
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . urlencode($apiKey);
    $payload = json_encode([
        'contents' => [
            ['parts' => [['text' => $prompt]]]
        ],
        'generationConfig' => [
            'temperature' => 0.2,
            'maxOutputTokens' => 500
        ]
    ], JSON_UNESCAPED_UNICODE);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 15
        ]);
        $resp = curl_exec($ch);
        $err = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($resp === false || $code >= 400) {
            return ['ok' => false, 'error' => $err ?: ('HTTP ' . $code)];
        }
        return ['ok' => true, 'body' => $resp];
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => $payload,
            'timeout' => 15
        ]
    ]);
    $resp = @file_get_contents($url, false, $context);
    if ($resp === false) {
        return ['ok' => false, 'error' => 'HTTP request failed'];
    }
    return ['ok' => true, 'body' => $resp];
}

function shouldSkipPath($path) {
    $skipDirs = ['admin', 'api', 'includes', 'config', 'functions', 'uploads', 'vendor', 'js', 'css', 'templates'];
    foreach ($skipDirs as $dir) {
        if (strpos($path, DIRECTORY_SEPARATOR . $dir . DIRECTORY_SEPARATOR) !== false) {
            return true;
        }
    }
    return false;
}

function buildIndex($pdo, $whitelist = []) {
    $pdo->exec("DELETE FROM ai_documents");

    $root = realpath(__DIR__ . '/..');
    $lang = getLanguage();
    $skipPrefixes = ['import-', 'clean-', 'setup_', 'template-'];
    $skipFiles = ['index.php', 'php-config-check.php', 'create-xlsx-template.php'];

    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
    foreach ($iterator as $fileInfo) {
        if ($fileInfo->isDir()) {
            continue;
        }
        $file = $fileInfo->getPathname();
        if (shouldSkipPath($file)) {
            continue;
        }
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($ext, ['php', 'html', 'htm'], true)) {
            continue;
        }

        $base = basename($file);
        if (in_array($base, $skipFiles, true)) {
            continue;
        }
        foreach ($skipPrefixes as $prefix) {
            if (strpos($base, $prefix) === 0) {
                continue 2;
            }
        }

        $raw = file_get_contents($file);
        if ($raw === false) {
            continue;
        }
        $sourceHtml = extractAdminContent($raw);
        $heredocHtml = extractHeredocContent($raw, $lang);
        if ($heredocHtml !== '') {
            $sourceHtml = $heredocHtml;
        }
        $headings = extractHeadings($sourceHtml);
        $title = '';
        if (preg_match('/\$pageTitle\s*=\s*[\'"]([^\'"]+)[\'"]/', $raw, $m)) {
            $title = trim($m[1]);
        }
        if ($title === '') {
            $title = ucwords(str_replace(['-', '.php'], [' ', ''], $base));
        }

        $text = preg_replace('/<\?php.*?\?>/s', ' ', $sourceHtml);
        $text = preg_replace('/<script\b[^>]*>.*?<\/script>/is', ' ', $text);
        $text = preg_replace('/<style\b[^>]*>.*?<\/style>/is', ' ', $text);
        $text = strip_tags($text);
        $text = normalizeText($text);
        if (safeStrlen($text) < 200) {
            continue;
        }

        $relative = str_replace($root, '', $file);
        $relative = str_replace(DIRECTORY_SEPARATOR, '/', $relative);
        $url = '/' . ltrim($relative, '/');
        if (!isUrlAllowed($url, $whitelist)) {
            continue;
        }

        $stmt = $pdo->prepare("
            INSERT INTO ai_documents (title, content, url, source_type, headings_json)
            VALUES (:title, :content, :url, :source_type, :headings_json)
        ");
        $stmt->execute([
            ':title' => $title,
            ':content' => $text,
            ':url' => $url,
            ':source_type' => 'page',
            ':headings_json' => json_encode($headings, JSON_UNESCAPED_UNICODE)
        ]);
    }

    if (tableExists($pdo, 'news')) {
        try {
            $stmt = $pdo->prepare("SELECT id, title_$lang AS title, content_$lang AS content FROM news WHERE status = 'active'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $row) {
                $url = '/haber-detay.php?id=' . (int)$row['id'];
                if (!isUrlAllowed($url, $whitelist)) {
                    continue;
                }
                $stmtIns = $pdo->prepare("INSERT INTO ai_documents (title, content, url, source_type, headings_json) VALUES (:title, :content, :url, :source_type, :headings_json)");
                $stmtIns->execute([
                    ':title' => $row['title'],
                    ':content' => normalizeText(strip_tags($row['content'] ?? '')),
                    ':url' => $url,
                    ':source_type' => 'news',
                    ':headings_json' => json_encode([$row['title']], JSON_UNESCAPED_UNICODE)
                ]);
            }
        } catch (Exception $e) {
            // Skip if schema differs
        }
    }

    if (tableExists($pdo, 'announcements')) {
        try {
            $stmt = $pdo->prepare("SELECT id, title_$lang AS title, content_$lang AS content FROM announcements WHERE status = 'active'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $row) {
                $url = '/duyuru-detay.php?id=' . (int)$row['id'];
                if (!isUrlAllowed($url, $whitelist)) {
                    continue;
                }
                $stmtIns = $pdo->prepare("INSERT INTO ai_documents (title, content, url, source_type, headings_json) VALUES (:title, :content, :url, :source_type, :headings_json)");
                $stmtIns->execute([
                    ':title' => $row['title'],
                    ':content' => normalizeText(strip_tags($row['content'] ?? '')),
                    ':url' => $url,
                    ':source_type' => 'announcements',
                    ':headings_json' => json_encode([$row['title']], JSON_UNESCAPED_UNICODE)
                ]);
            }
        } catch (Exception $e) {
            // Skip if schema differs
        }
    }

    if (tableExists($pdo, 'events')) {
        try {
            $stmt = $pdo->prepare("SELECT id, title_$lang AS title, content_$lang AS content FROM events WHERE status = 'active'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $row) {
                $url = '/etkinlik-detay.php?id=' . (int)$row['id'];
                if (!isUrlAllowed($url, $whitelist)) {
                    continue;
                }
                $stmtIns = $pdo->prepare("INSERT INTO ai_documents (title, content, url, source_type, headings_json) VALUES (:title, :content, :url, :source_type, :headings_json)");
                $stmtIns->execute([
                    ':title' => $row['title'],
                    ':content' => normalizeText(strip_tags($row['content'] ?? '')),
                    ':url' => $url,
                    ':source_type' => 'events',
                    ':headings_json' => json_encode([$row['title']], JSON_UNESCAPED_UNICODE)
                ]);
            }
        } catch (Exception $e) {
            // Skip if schema differs
        }
    }

    if (tableExists($pdo, 'trade_registry_sections')) {
        try {
            $stmt = $pdo->prepare("SELECT id, title_$lang AS title, content_$lang AS content FROM trade_registry_sections WHERE status = 'active'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $row) {
                $url = '/ticaret-sicili.php';
                if (!isUrlAllowed($url, $whitelist)) {
                    continue;
                }
                $stmtIns = $pdo->prepare("INSERT INTO ai_documents (title, content, url, source_type, headings_json) VALUES (:title, :content, :url, :source_type, :headings_json)");
                $stmtIns->execute([
                    ':title' => $row['title'],
                    ':content' => normalizeText(strip_tags($row['content'] ?? '')),
                    ':url' => $url,
                    ':source_type' => 'trade_registry',
                    ':headings_json' => json_encode([$row['title']], JSON_UNESCAPED_UNICODE)
                ]);
            }
        } catch (Exception $e) {
            // Skip if schema differs
        }
    }

    if (tableExists($pdo, 'professional_committee_sections')) {
        try {
            $stmt = $pdo->prepare("SELECT id, title_$lang AS title, content_$lang AS content FROM professional_committee_sections WHERE status = 'active'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $row) {
                $url = '/meslek-komiteleri.php';
                if (!isUrlAllowed($url, $whitelist)) {
                    continue;
                }
                $stmtIns = $pdo->prepare("INSERT INTO ai_documents (title, content, url, source_type, headings_json) VALUES (:title, :content, :url, :source_type, :headings_json)");
                $stmtIns->execute([
                    ':title' => $row['title'],
                    ':content' => normalizeText(strip_tags($row['content'] ?? '')),
                    ':url' => $url,
                    ':source_type' => 'committees',
                    ':headings_json' => json_encode([$row['title']], JSON_UNESCAPED_UNICODE)
                ]);
            }
        } catch (Exception $e) {
            // Skip if schema differs
        }
    }

    if (tableExists($pdo, 'k_authorization_sections')) {
        try {
            $stmt = $pdo->prepare("SELECT id, title_$lang AS title, content_$lang AS content FROM k_authorization_sections WHERE status = 'active'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $row) {
                $url = '/k-yetki-belgesi.php';
                if (!isUrlAllowed($url, $whitelist)) {
                    continue;
                }
                $stmtIns = $pdo->prepare("INSERT INTO ai_documents (title, content, url, source_type, headings_json) VALUES (:title, :content, :url, :source_type, :headings_json)");
                $stmtIns->execute([
                    ':title' => $row['title'],
                    ':content' => normalizeText(strip_tags($row['content'] ?? '')),
                    ':url' => $url,
                    ':source_type' => 'k_authorization',
                    ':headings_json' => json_encode([$row['title']], JSON_UNESCAPED_UNICODE)
                ]);
            }
        } catch (Exception $e) {
            // Skip if schema differs
        }
    }
}

function searchDocuments($pdo, $query) {
    $results = [];
    $query = trim($query);
    if ($query === '') {
        return $results;
    }
    try {
        $stmt = $pdo->prepare("
            SELECT id, title, content, url, headings_json, source_type,
                   MATCH(title, content) AGAINST (:q1 IN BOOLEAN MODE) AS score
            FROM ai_documents
            WHERE MATCH(title, content) AGAINST (:q2 IN BOOLEAN MODE)
            ORDER BY score DESC
            LIMIT 5
        ");
        $stmt->execute([$query, $query]);
        $results = $stmt->fetchAll();
    } catch (Exception $e) {
        $results = [];
    }
    if (!$results) {
        $stmt = $pdo->prepare("
            SELECT id, title, content, url, headings_json, source_type
            FROM ai_documents
            WHERE title LIKE ? OR content LIKE ?
            ORDER BY updated_at DESC
            LIMIT 5
        ");
        $like = '%' . $query . '%';
        $stmt->execute([$like, $like]);
        $results = $stmt->fetchAll();
    }
    return $results ?: [];
}

$input = json_decode(file_get_contents('php://input'), true);
$message = trim($input['message'] ?? ($_POST['message'] ?? ''));
$rebuild = isset($_GET['rebuild']) && $_GET['rebuild'] === '1';
$debugMode = isset($_GET['debug']) && $_GET['debug'] === '1';

if ($message === '' && !$rebuild) {
    aiJsonResponse(false, ['error' => 'Mesaj boş olamaz.'], 400);
}

try {
    $pdo = getDBConnection();
    ensureTables($pdo);
    $whitelist = parseWhitelist(getSettingValue($pdo, 'ai_source_whitelist', ''));

    $faqMatch = matchFaq($pdo, $message);
    if ($faqMatch) {
        $sourceUrl = $faqMatch['source_url'] ?? '';
        $focusKey = $faqMatch['focus_key'] ?? '';
        if ($focusKey !== '' && $sourceUrl !== '') {
            $sourceUrl = applyFocusToUrl($sourceUrl, $focusKey);
        }
        aiJsonResponse(true, [
            'answer' => $faqMatch['answer'],
            'sources' => [],
            'suggestions' => [],
            'follow_ups' => [],
            'source_url' => $sourceUrl
        ]);
    }

    $approvedMatch = matchApprovedLog($pdo, $message);
    if ($approvedMatch) {
        $sourceUrl = $approvedMatch['source_url'] ?? '';
        $focusKey = $approvedMatch['focus_key'] ?? '';
        if ($focusKey !== '' && $sourceUrl !== '') {
            $sourceUrl = applyFocusToUrl($sourceUrl, $focusKey);
        }
        aiJsonResponse(true, [
            'answer' => $approvedMatch['answer'],
            'sources' => [],
            'suggestions' => [],
            'follow_ups' => [],
            'source_url' => $sourceUrl
        ]);
    }

    $count = $pdo->query("SELECT COUNT(*) FROM ai_documents")->fetchColumn();
    if ($rebuild || (int)$count === 0) {
        buildIndex($pdo, $whitelist);
    }

    if ($rebuild && $message === '') {
        aiJsonResponse(true, ['answer' => 'İndeks yenilendi.', 'sources' => []]);
    }

    $smallTalkReply = detectSmallTalk($message);
    if ($smallTalkReply !== '') {
        $logEnabled = getSettingValue($pdo, 'ai_log_enabled', '0') === '1';
        if ($logEnabled) {
            $stmtLog = $pdo->prepare("INSERT INTO ai_chat_logs (question, answer, sources_json, ip_address, provider, source_type, prompt_key, source_url, focus_key) VALUES (:q, :a, :s, :ip, :provider, :source_type, :prompt_key, :source_url, :focus_key)");
            $stmtLog->execute([
                ':q' => $message,
                ':a' => $smallTalkReply,
                ':s' => json_encode([], JSON_UNESCAPED_UNICODE),
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                ':provider' => 'smalltalk',
                ':source_type' => 'smalltalk',
                ':prompt_key' => 'smalltalk',
                ':source_url' => '',
                ':focus_key' => ''
            ]);
        }
        aiJsonResponse(true, [
            'answer' => $smallTalkReply,
            'sources' => [],
            'suggestions' => [],
            'follow_ups' => [],
            'source_url' => ''
        ]);
    }

    $results = searchDocuments($pdo, $message);
    if (!empty($whitelist)) {
        $results = array_values(array_filter($results, function ($row) use ($whitelist) {
            return isUrlAllowed($row['url'] ?? '', $whitelist);
        }));
    }

    if (empty($results)) {
        $answer = 'Bu konuda netleşmek için biraz daha detay verebilir misiniz?';
        aiJsonResponse(true, ['answer' => $answer, 'sources' => [], 'suggestions' => [], 'follow_ups' => []]);
    }

    $snippets = [];
    $sources = [];
    $suggestions = [];
    $headingsByUrl = [];
    foreach ($results as $row) {
        $snippets[] = $row['title'] . ': ' . extractSnippet($row['content'], $message);
        $sources[] = [
            'title' => $row['title'],
            'url' => $row['url'],
            'type' => $row['source_type'] ?? 'page'
        ];
        if (!empty($row['headings_json'])) {
            $headings = json_decode($row['headings_json'], true);
            if (is_array($headings)) {
                $headingsByUrl[$row['url']] = $headings;
            }
        }
        if (count($suggestions) < 3) {
            $suggestions[] = $row['title'];
        }
    }

    $provider = strtolower(trim(getSettingValue($pdo, 'ai_chat_provider', 'hybrid')));
    $apiKey = getGeminiApiKey($pdo);
    $useGemini = $apiKey !== '' && ($provider === 'hybrid' || $provider === 'gemini');
    $sourceType = detectSourceType($results);
    [$promptKey, $typePrompt] = getPromptByType($pdo, $sourceType);
    $heuristicFollowUps = detectFollowUps($message, $sourceType);
    $deepLink = detectDeepLink($message);
    if ($deepLink === '') {
        $suggested = getFocusSuggestion($pdo, $message);
        if ($suggested && !empty($suggested['url']) && !empty($suggested['focus_key'])) {
            $deepLink = applyFocusToUrl($suggested['url'], $suggested['focus_key']);
        }
    }

    $trimmed = trim($message);
    if (safeStrlen($trimmed) < 4) {
        $answer = 'Tam olarak hangi işlem hakkında bilgi istersiniz?';
        aiJsonResponse(true, [
            'answer' => $answer,
            'sources' => [],
            'suggestions' => [],
            'follow_ups' => $heuristicFollowUps,
            'source_url' => ''
        ]);
    }

    if (!$useGemini && $provider === 'gemini') {
        aiJsonResponse(false, ['error' => 'Gemini API anahtarı yapılandırılmadı. Yönetim panelinden ayarlayın veya GEMINI_API_KEY ortam değişkenini tanımlayın.'], 500);
    }

    if ($useGemini) {
        $contextLines = [];
        foreach ($snippets as $idx => $snippet) {
            $contextLines[] = ($idx + 1) . ') ' . $snippet;
        }
        $headingsList = [];
        if (!empty($sources[0]['url']) && isset($headingsByUrl[$sources[0]['url']])) {
            $headingsList = $headingsByUrl[$sources[0]['url']];
        }
        $prompt = "Sen KMTSO yapay zeka asistanısın. Sadece aşağıdaki içeriklere dayanarak yanıt ver.\n"
            . "Kullanıcı sorusuna net, kısa ve tek paragraf cevap ver. Gereksiz bilgi ekleme.\n"
            . "Cevap yeterli değilse \"KMTSO içeriklerinde doğrudan bilgi bulamadım\" de.\n"
            . "Soru çok genel veya belirsizse (ör. sadece 'kuruluş' gibi), tek cümlelik netleştirme sorusu sor ve follow_ups ile seçenek sun.\n"
            . "En fazla 3 adet netleştirici soru öner.\n"
            . "Yanıtını şu JSON formatında ver: {\"answer\":\"...\",\"follow_ups\":[\"...\",\"...\"],\"source_url\":\"/ilgili-sayfa.php\",\"focus_key\":\"merkez-nakli\"}\n"
            . "source_url mutlaka tek bir KMTSO sayfası olsun ve mümkünse en ilgili kaynak URL'sini seç.\n\n"
            . ($typePrompt !== '' ? "Özel Talimatlar:\n" . $typePrompt . "\n\n" : "")
            . "Soru: {$message}\n\n"
            . "Kaynaklar:\n" . implode("\n", $contextLines) . "\n\n"
            . (!empty($headingsList) ? "Bu sayfadaki başlıklar:\n- " . implode("\n- ", $headingsList) . "\n" : "");

        $geminiResp = callGemini($apiKey, $prompt);
        if ($geminiResp['ok']) {
            $json = json_decode($geminiResp['body'], true);
            $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
            $parsed = json_decode($text, true);
            if (is_array($parsed) && isset($parsed['answer'])) {
                $sourceUrl = isset($parsed['source_url']) && is_string($parsed['source_url']) ? trim($parsed['source_url']) : '';
                if ($sourceUrl === '' && !empty($sources)) {
                    $sourceUrl = $sources[0]['url'] ?? '';
                }
                $focusKey = isset($parsed['focus_key']) && is_string($parsed['focus_key']) ? trim($parsed['focus_key']) : '';
                if ($focusKey !== '' && $sourceUrl !== '') {
                    $sep = strpos($sourceUrl, '?') === false ? '?' : '&';
                    $sourceUrl = $sourceUrl . $sep . 'focus=' . urlencode($focusKey);
                }
                if ($deepLink !== '') {
                    $sourceUrl = $deepLink;
                }
        $payload = [
                    'answer' => $parsed['answer'],
                    'sources' => $sources,
                    'suggestions' => $suggestions,
                    'follow_ups' => isset($parsed['follow_ups']) && is_array($parsed['follow_ups']) ? $parsed['follow_ups'] : $heuristicFollowUps,
                    'source_url' => $sourceUrl
        ];
        $logEnabled = getSettingValue($pdo, 'ai_log_enabled', '0') === '1';
        $focusKeyUsed = '';
        if (!empty($payload['source_url']) && strpos($payload['source_url'], 'focus=') !== false) {
            parse_str(parse_url($payload['source_url'], PHP_URL_QUERY), $qs);
            $focusKeyUsed = $qs['focus'] ?? '';
        }
        if ($logEnabled) {
            $stmtLog = $pdo->prepare("INSERT INTO ai_chat_logs (question, answer, sources_json, ip_address, provider, source_type, prompt_key, source_url, focus_key) VALUES (:q, :a, :s, :ip, :provider, :source_type, :prompt_key, :source_url, :focus_key)");
            $stmtLog->execute([
                ':q' => $message,
                ':a' => $payload['answer'],
                ':s' => json_encode($sources, JSON_UNESCAPED_UNICODE),
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                ':provider' => $provider,
                ':source_type' => $sourceType,
                ':prompt_key' => $promptKey,
                ':source_url' => $payload['source_url'] ?? '',
                ':focus_key' => $focusKeyUsed
            ]);
        }
        if (!empty($payload['source_url']) && !empty($focusKeyUsed)) {
            updateFocusMap($pdo, $message, $payload['source_url'], $focusKeyUsed);
        }
        aiJsonResponse(true, $payload);
            }
        }
    }

    $top = $snippets[0] ?? '';
    $answer = $top;
    $topUrl = $sources[0]['url'] ?? '';
    $topHeadings = $topUrl && isset($headingsByUrl[$topUrl]) ? $headingsByUrl[$topUrl] : [];
    $focusKey = selectFocusFromHeadings($message, $topHeadings);
    $sourceUrl = $deepLink !== '' ? $deepLink : $topUrl;
    if ($focusKey !== '' && $sourceUrl !== '') {
        $sep = strpos($sourceUrl, '?') === false ? '?' : '&';
        $sourceUrl = $sourceUrl . $sep . 'focus=' . urlencode($focusKey);
    }
    $payload = [
        'answer' => $answer,
        'sources' => $sources,
        'suggestions' => $suggestions,
        'follow_ups' => $heuristicFollowUps,
        'source_url' => $sourceUrl
    ];
    $logEnabled = getSettingValue($pdo, 'ai_log_enabled', '0') === '1';
    $focusKeyUsed = '';
    if (!empty($payload['source_url']) && strpos($payload['source_url'], 'focus=') !== false) {
        parse_str(parse_url($payload['source_url'], PHP_URL_QUERY), $qs);
        $focusKeyUsed = $qs['focus'] ?? '';
    }
    if ($logEnabled) {
        $stmtLog = $pdo->prepare("INSERT INTO ai_chat_logs (question, answer, sources_json, ip_address, provider, source_type, prompt_key, source_url, focus_key) VALUES (:q, :a, :s, :ip, :provider, :source_type, :prompt_key, :source_url, :focus_key)");
        $stmtLog->execute([
            ':q' => $message,
            ':a' => $payload['answer'],
            ':s' => json_encode($sources, JSON_UNESCAPED_UNICODE),
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            ':provider' => 'local',
            ':source_type' => $sourceType,
            ':prompt_key' => $promptKey,
            ':source_url' => $payload['source_url'] ?? '',
            ':focus_key' => $focusKeyUsed
        ]);
    }
    if (!empty($payload['source_url']) && !empty($focusKeyUsed)) {
        updateFocusMap($pdo, $message, $payload['source_url'], $focusKeyUsed);
    }
    aiJsonResponse(true, $payload);
} catch (Exception $e) {
    $payload = ['error' => 'Yanıt alınırken bir hata oluştu.'];
    if ($debugMode) {
        $payload['debug'] = $e->getMessage();
    }
    aiJsonResponse(false, $payload, 500);
}

