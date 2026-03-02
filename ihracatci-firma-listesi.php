<?php
$pageTitle = "İhracatçı Firma Listesi";
require_once 'config/translations.php';
require_once 'config/database.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'İhracatçı Firma Listesi' : 'List of Exporting Companies';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'

CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="content-block">
    <h2>List of Exporting Companies</h2>
    <p>The exporter companies list can be shared below.</p>
</div>

<div class="content-block">
    <h2>List</h2>
    <div class="info-note">
        The exporter companies list will be announced on this page.
    </div>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

$headers = [];
$rows = [];
try {
    $pdo = getDBConnection();
    $checkStmt = $pdo->query("SHOW TABLES LIKE 'exporter_company_lists'");
    if ($checkStmt->rowCount() > 0) {
        $stmt = $pdo->query("SELECT headers_json, rows_json FROM exporter_company_lists WHERE id = 1");
        $list = $stmt->fetch();
        if ($list) {
            $headers = json_decode($list['headers_json'], true) ?: [];
            $rows = json_decode($list['rows_json'], true) ?: [];
        }
    }
} catch (Exception $e) {
    $headers = [];
    $rows = [];
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .document-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .document-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .document-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .document-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .document-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-md);
        padding: 32px;
        border: 1px solid #eef2f6;
    }
    .content-block {
        margin-bottom: 26px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eef2f6;
    }
    .content-block:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: 0;
    }
    .content-block h2 {
        margin: 0 0 12px 0;
        font-size: 20px;
        color: #111827;
    }
    .content-block p {
        margin: 0 0 12px 0;
        color: #4b5563;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .info-note {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #7c2d12;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.6;
    }
    .table-wrap {
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }
    th, td {
        text-align: left;
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13.5px;
        vertical-align: top;
    }
    th {
        background: #f3f6fb;
        color: #1f2937;
        font-weight: 700;
    }
    tbody tr:nth-child(even) td {
        background: #fafbff;
    }
</style>

<section class="document-page">
    <div class="container">
        <div class="document-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'İhracatçı firmalara ilişkin bilgiler ve liste duyuruları burada paylaşılır.'
                    : 'Exporter company information and lists are published here.'); ?>
            </p>
        </div>

        <div class="document-card">
            <!-- ADMIN_CONTENT_START -->
            <?php echo $activeContent; ?>
            <!-- ADMIN_CONTENT_END -->

            <div class="content-block" style="margin-top: 30px;">
                <h2><?php echo htmlspecialchars($currentLang === 'tr' ? 'İhracatçı Firma Listesi' : 'Exporter Company Table'); ?></h2>
                <?php if (empty($headers) || empty($rows)): ?>
                    <div class="info-note">
                        <?php echo htmlspecialchars($currentLang === 'tr'
                            ? 'Henüz liste yüklenmedi. Lütfen admin panelden Excel/CSV yükleyin.'
                            : 'No list uploaded yet. Please upload Excel/CSV from the admin panel.'); ?>
                    </div>
                <?php else: ?>
                    <div class="table-wrap" style="margin-top: 10px;">
                        <table>
                            <thead>
                                <tr>
                                    <?php foreach ($headers as $header): ?>
                                        <th><?php echo htmlspecialchars($header); ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $cell): ?>
                                            <td><?php echo htmlspecialchars((string)$cell); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>