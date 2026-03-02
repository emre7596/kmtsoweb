<?php
require_once '../config/config.php';
require_once '../config/database.php';

ob_start();
ini_set('display_errors', '0');
error_reporting(0);

header('Content-Type: application/json; charset=utf-8');

function translateError($message) {
    http_response_code(200);
    echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    translateError('Yetkisiz erişim.');
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$text = trim($payload['text'] ?? '');
$source = trim($payload['source'] ?? 'tr');
$target = trim($payload['target'] ?? 'en');
$format = trim($payload['format'] ?? 'html');

if ($text === '') {
    translateError('Çeviri metni boş olamaz.');
}
if ($source === $target) {
    jsonSuccess('Çeviri tamamlandı.', ['translated' => $text]);
}

function getSettingValueLocal($pdo, $key, $default = '') {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = :key LIMIT 1");
    $stmt->execute([':key' => $key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? $val : $default;
}

function callGeminiTranslate($apiKey, $prompt) {
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . urlencode($apiKey);
    $payload = json_encode([
        'contents' => [
            ['parts' => [['text' => $prompt]]]
        ],
        'generationConfig' => [
            'temperature' => 0.1,
            'maxOutputTokens' => 800
        ]
    ], JSON_UNESCAPED_UNICODE);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 20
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
            'timeout' => 20
        ]
    ]);
    $resp = @file_get_contents($url, false, $context);
    if ($resp === false) {
        return ['ok' => false, 'error' => 'HTTP request failed'];
    }
    return ['ok' => true, 'body' => $resp];
}

function callLibreTranslate($text, $source, $target, $format) {
    $url = 'https://libretranslate.de/translate';
    $payload = json_encode([
        'q' => $text,
        'source' => $source,
        'target' => $target,
        'format' => $format
    ], JSON_UNESCAPED_UNICODE);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 20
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
            'timeout' => 20
        ]
    ]);
    $resp = @file_get_contents($url, false, $context);
    if ($resp === false) {
        return ['ok' => false, 'error' => 'HTTP request failed'];
    }
    return ['ok' => true, 'body' => $resp];
}

function protectHtmlTags($text) {
    $map = [];
    $i = 0;
    $protected = preg_replace_callback('/<[^>]+>/', function($m) use (&$map, &$i) {
        $key = '[[[TAG' . $i . ']]]';
        $map[$key] = $m[0];
        $i++;
        return $key;
    }, $text);
    return [$protected, $map];
}

function restoreHtmlTags($text, $map) {
    if (empty($map)) {
        return $text;
    }
    return str_replace(array_keys($map), array_values($map), $text);
}

function splitTextChunks($text, $maxLen = 2000) {
    $chunks = [];
    $current = '';
    $parts = preg_split('/(\r?\n)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $part) {
        if (strlen($current) + strlen($part) > $maxLen && $current !== '') {
            $chunks[] = $current;
            $current = '';
        }
        $current .= $part;
    }
    if ($current !== '') {
        $chunks[] = $current;
    }
    return $chunks;
}

function callGoogleTranslate($text, $source, $target) {
    $chunks = splitTextChunks($text, 2000);
    $out = '';
    foreach ($chunks as $chunk) {
        $url = 'https://translate.googleapis.com/translate_a/single?client=gtx'
            . '&sl=' . urlencode($source)
            . '&tl=' . urlencode($target)
            . '&dt=t&q=' . urlencode($chunk);
        $resp = @file_get_contents($url);
        if ($resp === false) {
            return ['ok' => false, 'error' => 'Google Translate isteği başarısız'];
        }
        $json = json_decode($resp, true);
        if (!is_array($json) || !isset($json[0])) {
            return ['ok' => false, 'error' => 'Google Translate yanıtı okunamadı'];
        }
        $translatedChunk = '';
        foreach ($json[0] as $row) {
            $translatedChunk .= $row[0] ?? '';
        }
        $out .= $translatedChunk;
    }
    return ['ok' => true, 'text' => $out];
}

try {
    $pdo = getDBConnection();
    $apiKey = '';
    try {
        $apiKey = trim(getSettingValueLocal($pdo, 'ai_gemini_api_key', ''));
    } catch (Exception $inner) {
        $apiKey = '';
    }

    if ($apiKey !== '') {
        $prompt = "Translate the following text from Turkish to English. Preserve HTML tags and line breaks. Return only the translated text, no quotes or explanations.\n\nTEXT:\n" . $text;
        $resp = callGeminiTranslate($apiKey, $prompt);
        if ($resp['ok']) {
            $json = json_decode($resp['body'], true);
            $translated = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
            $translated = trim($translated);
            if ($translated !== '') {
                ob_clean();
                jsonSuccess('Çeviri tamamlandı.', ['translated' => $translated]);
            }
        }
    }

    $resp = callLibreTranslate($text, $source, $target, $format);
    if ($resp['ok']) {
        $json = json_decode($resp['body'], true);
        $translated = $json['translatedText'] ?? '';
        if (trim($translated) !== '') {
            ob_clean();
            jsonSuccess('Çeviri tamamlandı.', ['translated' => $translated]);
        }
    }

    $fallbackText = $text;
    $map = [];
    if ($format === 'html') {
        [$fallbackText, $map] = protectHtmlTags($text);
    }
    $google = callGoogleTranslate($fallbackText, $source, $target);
    if ($google['ok']) {
        $translated = $google['text'];
        if ($format === 'html') {
            $translated = restoreHtmlTags($translated, $map);
        }
        $translated = trim($translated);
        if ($translated !== '') {
            ob_clean();
            jsonSuccess('Çeviri tamamlandı.', ['translated' => $translated]);
        }
    }

    translateError('Çeviri yapılamadı. Lütfen daha sonra tekrar deneyin.');
} catch (Exception $e) {
    translateError('Çeviri sırasında hata oluştu: ' . $e->getMessage());
}

