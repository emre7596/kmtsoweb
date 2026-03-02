<?php
$pageTitle = "Zaman Tüneli";
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pageHeroTitle = $currentLang === 'tr' ? 'Zaman Tüneli' : 'Timeline';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$timelineItems = [];
try {
    $pdo = getDBConnection();
    $checkStmt = $pdo->query("SHOW TABLES LIKE 'timeline_events'");
    if ($checkStmt->rowCount() > 0) {
        $stmt = $pdo->prepare("
            SELECT year, title_$currentLang as title, description_$currentLang as description
            FROM timeline_events
            WHERE status = 'active'
            ORDER BY year DESC, sort_order ASC, id DESC
        ");
        $stmt->execute();
        $timelineItems = $stmt->fetchAll();
    }
} catch (Exception $e) {
    $timelineItems = [];
}

if (empty($timelineItems)) {
    $timelineItems = [
        ['year' => '1926', 'title' => $currentLang === 'tr' ? 'Kurul Tarihi' : 'Establishment', 'description' => $currentLang === 'tr' ? "KMTSO'nun Doğuşu!" : 'KMTSO was founded.'],
        ['year' => '2023', 'title' => $currentLang === 'tr' ? 'Deprem' : 'Earthquake', 'description' => $currentLang === 'tr' ? '2023 Büyük Deprem' : 'Major earthquake in 2023.'],
        ['year' => '2025', 'title' => $currentLang === 'tr' ? 'Genel Kurul' : 'General Assembly', 'description' => $currentLang === 'tr' ? '2025 Genel Kurul' : 'General assembly in 2025.']
    ];
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .timeline-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .timeline-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .timeline-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .timeline-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .timeline {
        position: relative;
        max-width: 900px;
        margin: 0 auto;
        padding-left: 20px;
    }
    .timeline::before {
        content: "";
        position: absolute;
        left: 14px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dbe6f3;
    }
    .timeline-item {
        position: relative;
        padding: 0 0 30px 30px;
    }
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    .timeline-dot {
        position: absolute;
        left: 6px;
        top: 6px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--primary-color);
        box-shadow: 0 0 0 6px rgba(26, 77, 122, 0.12);
    }
    .timeline-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
    }
    .timeline-year {
        font-size: 14px;
        font-weight: 700;
        color: #1f4e79;
        margin-bottom: 6px;
    }
    .timeline-title {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 6px;
    }
    .timeline-desc {
        color: #4b5563;
        font-size: 14.5px;
        line-height: 1.6;
        margin: 0;
    }
</style>

<section class="timeline-page">
    <div class="container">
        <div class="timeline-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? "KMTSO'nun gelişim ve ilerleyişi..."
                    : 'KMTSO history and milestones.'); ?>
            </p>
        </div>

        <div class="timeline">
            <?php foreach ($timelineItems as $item): ?>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-card">
                        <div class="timeline-year"><?php echo htmlspecialchars($item['year']); ?></div>
                        <div class="timeline-title"><?php echo htmlspecialchars($item['title']); ?></div>
                        <p class="timeline-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>