<?php
$pageTitle = "Arama Sonuçları";
include 'includes/page-header.php';
include 'includes/header.php';

require_once 'config/database.php';
require_once 'config/translations.php';

$currentLang = getLanguage();
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$searchScope = isset($_GET['scope']) ? $_GET['scope'] : 'page';

// Determine search scope
$searchAll = ($searchScope === 'all') || (basename($_SERVER['PHP_SELF']) === 'index.php' && $searchScope !== 'page');

$pdo = getDBConnection();
$results = [];

if (!empty($searchQuery)) {
    $searchTerm = '%' . $searchQuery . '%';
    
    if ($searchAll) {
        // Search across all content types (news, announcements, events)
        $queries = [
            'news' => "
                SELECT 'news' as type, id, title_$currentLang as title, 
                       summary_$currentLang as summary, 
                       content_$currentLang as content,
                       created_at, 'haber-detay.php?id=' as url_prefix
                FROM news 
                WHERE status = 'active' 
                AND (title_$currentLang LIKE :term1 OR summary_$currentLang LIKE :term2 OR content_$currentLang LIKE :term3)
                ORDER BY created_at DESC
                LIMIT 20
            ",
            'announcements' => "
                SELECT 'announcement' as type, id, title_$currentLang as title, 
                       summary_$currentLang as summary, 
                       content_$currentLang as content,
                       created_at, 'duyuru-detay.php?id=' as url_prefix
                FROM announcements 
                WHERE status = 'active' 
                AND (title_$currentLang LIKE :term1 OR summary_$currentLang LIKE :term2 OR content_$currentLang LIKE :term3)
                ORDER BY created_at DESC
                LIMIT 20
            ",
            'events' => "
                SELECT 'event' as type, id, title_$currentLang as title, 
                       summary_$currentLang as summary, 
                       content_$currentLang as content,
                       created_at, 'etkinlik-detay.php?id=' as url_prefix
                FROM events 
                WHERE status = 'active' 
                AND (title_$currentLang LIKE :term1 OR summary_$currentLang LIKE :term2 OR content_$currentLang LIKE :term3)
                ORDER BY created_at DESC
                LIMIT 20
            "
        ];
        
        foreach ($queries as $type => $query) {
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':term1' => $searchTerm,
                ':term2' => $searchTerm,
                ':term3' => $searchTerm
            ]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($items as $item) {
                $results[] = $item;
            }
        }
    } else {
        // Search only in current page content
        $currentPage = basename($_SERVER['PHP_SELF']);
        
        if ($currentPage === 'haberler.php' || $currentPage === 'haber-detay.php') {
            $query = "
                SELECT 'news' as type, id, title_$currentLang as title, 
                       summary_$currentLang as summary, 
                       content_$currentLang as content,
                       created_at, 'haber-detay.php?id=' as url_prefix
                FROM news 
                WHERE status = 'active' 
                AND (title_$currentLang LIKE :term1 OR summary_$currentLang LIKE :term2 OR content_$currentLang LIKE :term3)
                ORDER BY created_at DESC
                LIMIT 20
            ";
        } elseif ($currentPage === 'duyurular.php' || $currentPage === 'duyuru-detay.php') {
            $query = "
                SELECT 'announcement' as type, id, title_$currentLang as title, 
                       summary_$currentLang as summary, 
                       content_$currentLang as content,
                       created_at, 'duyuru-detay.php?id=' as url_prefix
                FROM announcements 
                WHERE status = 'active' 
                AND (title_$currentLang LIKE :term1 OR summary_$currentLang LIKE :term2 OR content_$currentLang LIKE :term3)
                ORDER BY created_at DESC
                LIMIT 20
            ";
        } elseif ($currentPage === 'etkinlikler.php' || $currentPage === 'etkinlik-detay.php') {
            $query = "
                SELECT 'event' as type, id, title_$currentLang as title, 
                       summary_$currentLang as summary, 
                       content_$currentLang as content,
                       created_at, 'etkinlik-detay.php?id=' as url_prefix
                FROM events 
                WHERE status = 'active' 
                AND (title_$currentLang LIKE :term1 OR summary_$currentLang LIKE :term2 OR content_$currentLang LIKE :term3)
                ORDER BY created_at DESC
                LIMIT 20
            ";
        } else {
            // Default: search in news
            $query = "
                SELECT 'news' as type, id, title_$currentLang as title, 
                       summary_$currentLang as summary, 
                       content_$currentLang as content,
                       created_at, 'haber-detay.php?id=' as url_prefix
                FROM news 
                WHERE status = 'active' 
                AND (title_$currentLang LIKE :term1 OR summary_$currentLang LIKE :term2 OR content_$currentLang LIKE :term3)
                ORDER BY created_at DESC
                LIMIT 20
            ";
        }
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':term1' => $searchTerm,
            ':term2' => $searchTerm,
            ':term3' => $searchTerm
        ]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<main class="search-results-page">
    <div class="container">
        <div class="search-results-header">
            <h1 class="search-results-title"><?php echo t('arama'); ?></h1>
            <div class="search-results-query">
                <?php if (!empty($searchQuery)): ?>
                    <p class="search-query-text">
                        <strong>"<?php echo htmlspecialchars($searchQuery); ?>"</strong> için 
                        <strong><?php echo count($results); ?></strong> sonuç bulundu
                    </p>
                <?php else: ?>
                    <p class="search-query-text">Lütfen bir arama terimi girin.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($searchQuery)): ?>
            <?php if (count($results) > 0): ?>
                <div class="search-results-list">
                    <?php foreach ($results as $result): ?>
                        <div class="search-result-item" data-url="<?php echo htmlspecialchars($result['url_prefix'] . $result['id']); ?>">
                            <div class="search-result-type">
                                <?php 
                                $typeLabels = [
                                    'news' => ['tr' => 'Haber', 'en' => 'News'],
                                    'announcement' => ['tr' => 'Duyuru', 'en' => 'Announcement'],
                                    'event' => ['tr' => 'Etkinlik', 'en' => 'Event']
                                ];
                                echo $typeLabels[$result['type']][$currentLang] ?? $result['type'];
                                ?>
                            </div>
                            <h3 class="search-result-title">
                                <a href="<?php echo htmlspecialchars($result['url_prefix'] . $result['id']); ?>">
                                    <?php echo htmlspecialchars($result['title']); ?>
                                </a>
                            </h3>
                            <?php if (!empty($result['summary'])): ?>
                                <p class="search-result-summary">
                                    <?php 
                                    $summary = strip_tags($result['summary']);
                                    $summary = mb_substr($summary, 0, 200);
                                    echo htmlspecialchars($summary);
                                    if (mb_strlen($result['summary']) > 200) echo '...';
                                    ?>
                                </p>
                            <?php endif; ?>
                            <div class="search-result-meta">
                                <span class="search-result-date">
                                    <?php echo date('d.m.Y', strtotime($result['created_at'])); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="search-no-results">
                    <i class="fas fa-search"></i>
                    <p>Sonuç bulunamadı. Lütfen farklı bir arama terimi deneyin.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<style>
.search-results-page {
    padding: 60px 0;
    min-height: 60vh;
}

.search-results-header {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--border-color);
}

.search-results-title {
    font-size: 32px;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 16px;
}

.search-query-text {
    font-size: 16px;
    color: var(--text-light);
}

.search-results-list {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.search-result-item {
    background: var(--bg-white);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 24px;
    transition: var(--transition);
    cursor: pointer;
}

.search-result-item:hover {
    box-shadow: var(--shadow-md);
    border-color: var(--primary-color);
    transform: translateY(-2px);
}

.search-result-type {
    display: inline-block;
    background: var(--gradient-primary);
    color: var(--bg-white);
    padding: 4px 12px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.search-result-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 12px;
}

.search-result-title a {
    color: var(--primary-color);
    text-decoration: none;
    transition: var(--transition);
}

.search-result-title a:hover {
    color: var(--accent-color);
}

.search-result-summary {
    color: var(--text-light);
    line-height: 1.7;
    margin-bottom: 12px;
}

.search-result-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    font-size: 14px;
    color: var(--text-lighter);
}

.search-no-results {
    text-align: center;
    padding: 80px 20px;
}

.search-no-results i {
    font-size: 64px;
    color: var(--text-lighter);
    margin-bottom: 24px;
}

.search-no-results p {
    font-size: 18px;
    color: var(--text-light);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.search-result-item').forEach(function(item) {
        const url = item.getAttribute('data-url');
        if (!url) return;
        item.addEventListener('click', function(e) {
            const target = e.target;
            if (target && target.closest && target.closest('a')) {
                return;
            }
            window.location.href = url;
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>

