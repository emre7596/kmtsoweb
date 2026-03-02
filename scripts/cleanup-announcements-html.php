<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function normalizeAnnouncementText(string $value): string
{
    $text = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/<\s*br\s*\/?>/i', "\n", $text);
    $text = preg_replace('/<\/p\s*>/i', "\n\n", $text);
    $text = strip_tags($text);
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $text = str_replace("\xC2\xA0", ' ', $text);
    $text = preg_replace('/[ \t]+/u', ' ', $text);
    $text = preg_replace('/\n{3,}/u', "\n\n", $text);
    return trim($text);
}

try {
    $pdo = getDBConnection();
    $pdo->beginTransaction();

    $rows = $pdo->query("SELECT id, content_tr, content_en, summary_tr, summary_en FROM announcements")->fetchAll(PDO::FETCH_ASSOC);
    $updateStmt = $pdo->prepare("
        UPDATE announcements
        SET content_tr = :content_tr,
            content_en = :content_en,
            summary_tr = :summary_tr,
            summary_en = :summary_en
        WHERE id = :id
    ");

    $updated = 0;
    foreach ($rows as $row) {
        $cleanContentTr = normalizeAnnouncementText((string)$row['content_tr']);
        $cleanContentEn = normalizeAnnouncementText((string)$row['content_en']);
        $cleanSummaryTr = normalizeAnnouncementText((string)$row['summary_tr']);
        $cleanSummaryEn = normalizeAnnouncementText((string)$row['summary_en']);

        $hasChange = $cleanContentTr !== (string)$row['content_tr']
            || $cleanContentEn !== (string)$row['content_en']
            || $cleanSummaryTr !== (string)$row['summary_tr']
            || $cleanSummaryEn !== (string)$row['summary_en'];

        if (!$hasChange) {
            continue;
        }

        $updateStmt->execute([
            ':id' => (int)$row['id'],
            ':content_tr' => $cleanContentTr,
            ':content_en' => $cleanContentEn,
            ':summary_tr' => $cleanSummaryTr,
            ':summary_en' => $cleanSummaryEn,
        ]);
        $updated++;
    }

    $pdo->commit();
    echo "Cleanup completed. Updated rows: {$updated}\n";
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Cleanup failed: " . $e->getMessage() . "\n");
    exit(1);
}
