<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();

// Get date range filter
$dateFrom = $_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
$dateTo = $_GET['date_to'] ?? date('Y-m-d');
$pageFilter = $_GET['page'] ?? '';

// Get summary statistics
$summary = [];
try {
    // Total page views
    $stmt = $pdo->query("SELECT SUM(views) as total FROM page_views");
    $result = $stmt->fetch();
    $summary['total_views'] = $result['total'] ?? 0;
    
    // Total unique views
    $stmt = $pdo->query("SELECT SUM(unique_views) as total FROM page_views");
    $result = $stmt->fetch();
    $summary['total_unique_views'] = $result['total'] ?? 0;
    
    // Total link clicks
    $stmt = $pdo->query("SELECT SUM(clicks) as total FROM link_clicks");
    $result = $stmt->fetch();
    $summary['total_link_clicks'] = $result['total'] ?? 0;
    
    // Total file downloads
    $stmt = $pdo->query("SELECT SUM(downloads) as total FROM file_downloads");
    $result = $stmt->fetch();
    $summary['total_downloads'] = $result['total'] ?? 0;
} catch (Exception $e) {
    // Tables might not exist
    $summary = [
        'total_views' => 0,
        'total_unique_views' => 0,
        'total_link_clicks' => 0,
        'total_downloads' => 0
    ];
}

// Get page views
$pageViews = [];
try {
    $sql = "SELECT page_url, page_title, views, unique_views, last_viewed_at, created_at 
            FROM page_views 
            WHERE 1=1";
    $params = [];
    
    if ($pageFilter) {
        $sql .= " AND page_url LIKE :page_filter";
        $params[':page_filter'] = '%' . $pageFilter . '%';
    }
    
    $sql .= " ORDER BY views DESC LIMIT 100";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $pageViews = $stmt->fetchAll();
} catch (Exception $e) {
    $pageViews = [];
}

// Get top link clicks
$linkClicks = [];
try {
    $sql = "SELECT link_url, link_text, page_url, clicks, last_clicked_at 
            FROM link_clicks 
            WHERE 1=1";
    $params = [];
    
    if ($pageFilter) {
        $sql .= " AND page_url LIKE :page_filter";
        $params[':page_filter'] = '%' . $pageFilter . '%';
    }
    
    $sql .= " ORDER BY clicks DESC LIMIT 50";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $linkClicks = $stmt->fetchAll();
} catch (Exception $e) {
    $linkClicks = [];
}

// Get top file downloads
$fileDownloads = [];
try {
    $sql = "SELECT file_path, file_name, file_type, file_size, page_url, downloads, last_downloaded_at 
            FROM file_downloads 
            WHERE 1=1";
    $params = [];
    
    if ($pageFilter) {
        $sql .= " AND page_url LIKE :page_filter";
        $params[':page_filter'] = '%' . $pageFilter . '%';
    }
    
    $sql .= " ORDER BY downloads DESC LIMIT 50";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $fileDownloads = $stmt->fetchAll();
} catch (Exception $e) {
    $fileDownloads = [];
}

// Get daily analytics
$dailyAnalytics = [];
try {
    $stmt = $pdo->prepare("
        SELECT date, 
               SUM(views) as total_views,
               SUM(unique_views) as total_unique_views,
               SUM(link_clicks) as total_link_clicks,
               SUM(file_downloads) as total_file_downloads
        FROM daily_analytics
        WHERE date BETWEEN :date_from AND :date_to
        GROUP BY date
        ORDER BY date DESC
        LIMIT 30
    ");
    $stmt->execute([
        ':date_from' => $dateFrom,
        ':date_to' => $dateTo
    ]);
    $dailyAnalytics = $stmt->fetchAll();
} catch (Exception $e) {
    $dailyAnalytics = [];
}

// Get weekly comparison
$weeklyComparison = [];
try {
    $currentWeekStart = date('Y-m-d', strtotime('monday this week'));
    $lastWeekStart = date('Y-m-d', strtotime('monday last week'));
    $lastWeekEnd = date('Y-m-d', strtotime('sunday last week'));
    
    $stmt = $pdo->prepare("
        SELECT 
            SUM(CASE WHEN date >= :current_week THEN views ELSE 0 END) as current_week_views,
            SUM(CASE WHEN date >= :last_week_start AND date <= :last_week_end THEN views ELSE 0 END) as last_week_views,
            SUM(CASE WHEN date >= :current_week THEN unique_views ELSE 0 END) as current_week_unique,
            SUM(CASE WHEN date >= :last_week_start AND date <= :last_week_end THEN unique_views ELSE 0 END) as last_week_unique
        FROM daily_analytics
        WHERE date >= :last_week_start
    ");
    $stmt->execute([
        ':current_week' => $currentWeekStart,
        ':last_week_start' => $lastWeekStart,
        ':last_week_end' => $lastWeekEnd
    ]);
    $weeklyComparison = $stmt->fetch();
} catch (Exception $e) {
    $weeklyComparison = ['current_week_views' => 0, 'last_week_views' => 0, 'current_week_unique' => 0, 'last_week_unique' => 0];
}

// Get monthly comparison
$monthlyComparison = [];
try {
    $currentMonthStart = date('Y-m-01');
    $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
    $lastMonthEnd = date('Y-m-t', strtotime('last month'));
    
    $stmt = $pdo->prepare("
        SELECT 
            SUM(CASE WHEN date >= :current_month THEN views ELSE 0 END) as current_month_views,
            SUM(CASE WHEN date >= :last_month_start AND date <= :last_month_end THEN views ELSE 0 END) as last_month_views,
            SUM(CASE WHEN date >= :current_month THEN unique_views ELSE 0 END) as current_month_unique,
            SUM(CASE WHEN date >= :last_month_start AND date <= :last_month_end THEN unique_views ELSE 0 END) as last_month_unique
        FROM daily_analytics
        WHERE date >= :last_month_start
    ");
    $stmt->execute([
        ':current_month' => $currentMonthStart,
        ':last_month_start' => $lastMonthStart,
        ':last_month_end' => $lastMonthEnd
    ]);
    $monthlyComparison = $stmt->fetch();
} catch (Exception $e) {
    $monthlyComparison = ['current_month_views' => 0, 'last_month_views' => 0, 'current_month_unique' => 0, 'last_month_unique' => 0];
}

// Get top performing pages (with conversion rate)
$topPages = [];
try {
    $stmt = $pdo->query("
        SELECT 
            pv.page_url,
            pv.page_title,
            pv.views,
            pv.unique_views,
            COALESCE(SUM(lc.clicks), 0) as total_clicks,
            COALESCE(SUM(fd.downloads), 0) as total_downloads,
            CASE 
                WHEN pv.views > 0 THEN ROUND((COALESCE(SUM(lc.clicks), 0) / pv.views) * 100, 2)
                ELSE 0 
            END as click_rate
        FROM page_views pv
        LEFT JOIN link_clicks lc ON pv.page_url = lc.page_url
        LEFT JOIN file_downloads fd ON pv.page_url = fd.page_url
        GROUP BY pv.id, pv.page_url, pv.page_title, pv.views, pv.unique_views
        ORDER BY pv.views DESC
        LIMIT 20
    ");
    $topPages = $stmt->fetchAll();
} catch (Exception $e) {
    $topPages = [];
}

// Get file type statistics
$fileTypeStats = [];
try {
    $stmt = $pdo->query("
        SELECT 
            file_type,
            COUNT(*) as file_count,
            SUM(downloads) as total_downloads,
            AVG(file_size) as avg_size
        FROM file_downloads
        WHERE file_type IS NOT NULL AND file_type != ''
        GROUP BY file_type
        ORDER BY total_downloads DESC
    ");
    $fileTypeStats = $stmt->fetchAll();
} catch (Exception $e) {
    $fileTypeStats = [];
}

// Calculate growth rates
$viewsGrowth = 0;
$uniqueGrowth = 0;
if ($weeklyComparison['last_week_views'] > 0) {
    $viewsGrowth = (($weeklyComparison['current_week_views'] - $weeklyComparison['last_week_views']) / $weeklyComparison['last_week_views']) * 100;
}
if ($weeklyComparison['last_week_unique'] > 0) {
    $uniqueGrowth = (($weeklyComparison['current_week_unique'] - $weeklyComparison['last_week_unique']) / $weeklyComparison['last_week_unique']) * 100;
}

// Get average views per page
$avgViewsPerPage = 0;
if (count($pageViews) > 0) {
    $totalViews = array_sum(array_column($pageViews, 'views'));
    $avgViewsPerPage = $totalViews / count($pageViews);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analitik - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #1a4d7a 0%, #2c6a9e 100%);
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 11px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .stat-card h3 i {
            font-size: 13px;
            color: #1a4d7a;
        }
        .stat-card .value {
            font-size: 28px;
            font-weight: 800;
            color: #1a4d7a;
            line-height: 1.1;
            margin-bottom: 6px;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }
        .filter-form {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            align-items: flex-end;
            flex-wrap: wrap;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
        }
        .filter-form .form-group {
            flex: 1;
            min-width: 200px;
        }
        .filter-form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 10px;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .filter-form input, .filter-form select {
            width: 100%;
            padding: 8px 12px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 12px;
            transition: all 0.3s ease;
        }
        .filter-form input:focus, .filter-form select:focus {
            outline: none;
            border-color: #1a4d7a;
            box-shadow: 0 0 0 3px rgba(26, 77, 122, 0.1);
        }
        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            border-bottom: 2px solid #e5e7eb;
            background: white;
            padding: 8px;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .tab-btn {
            padding: 10px 16px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            font-weight: 600;
            color: #6b7280;
            transition: all 0.3s;
            border-radius: 6px 6px 0 0;
            font-size: 11px;
        }
        .tab-btn:hover {
            background: #f3f4f6;
            color: #1a4d7a;
        }
        .tab-btn.active {
            color: #1a4d7a;
            border-bottom-color: #1a4d7a;
            background: #f0f7ff;
        }
        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .tab-content.active {
            display: block;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .table-container {
            overflow-x: auto;
            background: white;
            border-radius: 12px;
            padding: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        table th {
            background: linear-gradient(135deg, #1a4d7a 0%, #2c6a9e 100%);
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 12px;
            color: #374151;
        }
        table tbody tr {
            transition: all 0.2s ease;
        }
        table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }
        table tbody tr:last-child td {
            border-bottom: none;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        .badge-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        code {
            background: #f3f4f6;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
            color: #1a4d7a;
            font-weight: 600;
        }
        .page-header h1 {
            color: #1a4d7a;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 0;
        }
        .stat-change {
            margin-top: 8px;
            font-size: 10px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            background: #f3f4f6;
            border-radius: 4px;
            width: fit-content;
        }
        .stat-change.positive {
            color: #059669;
            background: #d1fae5;
        }
        .stat-change.negative {
            color: #dc2626;
            background: #fee2e2;
        }
        .stat-change i {
            font-size: 9px;
        }
        .stat-change span {
            font-size: 10px;
        }
        .stat-card .stat-change {
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Analitik ve İstatistikler</h1>
            </div>
            
            <!-- Summary Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><i class="fas fa-eye"></i> Toplam Görüntülenme</h3>
                    <div class="value"><?php echo number_format($summary['total_views'], 0, ',', '.'); ?></div>
                    <?php if ($viewsGrowth != 0): ?>
                        <div class="stat-change <?php echo $viewsGrowth > 0 ? 'positive' : 'negative'; ?>">
                            <i class="fas fa-arrow-<?php echo $viewsGrowth > 0 ? 'up' : 'down'; ?>"></i>
                            <?php echo number_format(abs($viewsGrowth), 1); ?>% (Bu Hafta)
                        </div>
                    <?php endif; ?>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-user-check"></i> Benzersiz Görüntülenme</h3>
                    <div class="value"><?php echo number_format($summary['total_unique_views'], 0, ',', '.'); ?></div>
                    <?php if ($uniqueGrowth != 0): ?>
                        <div class="stat-change <?php echo $uniqueGrowth > 0 ? 'positive' : 'negative'; ?>">
                            <i class="fas fa-arrow-<?php echo $uniqueGrowth > 0 ? 'up' : 'down'; ?>"></i>
                            <?php echo number_format(abs($uniqueGrowth), 1); ?>% (Bu Hafta)
                        </div>
                    <?php endif; ?>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-mouse-pointer"></i> Link Tıklaması</h3>
                    <div class="value"><?php echo number_format($summary['total_link_clicks'], 0, ',', '.'); ?></div>
                    <?php if ($summary['total_views'] > 0): ?>
                        <div class="stat-change">
                            <?php echo number_format(($summary['total_link_clicks'] / $summary['total_views']) * 100, 2); ?>% Tıklama Oranı
                        </div>
                    <?php endif; ?>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-download"></i> Dosya İndirme</h3>
                    <div class="value"><?php echo number_format($summary['total_downloads'], 0, ',', '.'); ?></div>
                    <?php if (count($fileTypeStats) > 0): ?>
                        <div class="stat-change">
                            <?php echo count($fileTypeStats); ?> Farklı Dosya Tipi
                        </div>
                    <?php endif; ?>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-percentage"></i> Benzersizlik Oranı</h3>
                    <div class="value">
                        <?php 
                        if ($summary['total_views'] > 0) {
                            echo number_format(($summary['total_unique_views'] / $summary['total_views']) * 100, 1);
                        } else {
                            echo '0';
                        }
                        ?>%
                    </div>
                    <div class="stat-change">
                        Yeni Ziyaretçi Oranı
                    </div>
                </div>
            </div>
            
            <!-- Comparison Cards -->
            <div class="stats-grid" style="margin-top: 16px;">
                <div class="stat-card">
                    <h3><i class="fas fa-calendar-week"></i> Bu Hafta</h3>
                    <div class="value" style="font-size: 22px;"><?php echo number_format($weeklyComparison['current_week_views'] ?? 0, 0, ',', '.'); ?></div>
                    <div class="stat-change">
                        Geçen Hafta: <?php echo number_format($weeklyComparison['last_week_views'] ?? 0, 0, ',', '.'); ?>
                    </div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-calendar-alt"></i> Bu Ay</h3>
                    <div class="value" style="font-size: 22px;"><?php echo number_format($monthlyComparison['current_month_views'] ?? 0, 0, ',', '.'); ?></div>
                    <div class="stat-change">
                        Geçen Ay: <?php echo number_format($monthlyComparison['last_month_views'] ?? 0, 0, ',', '.'); ?>
                    </div>
                </div>
            </div>
            
            <!-- Ortalama Sayfa Görüntülenme -->
            <div class="stats-grid" style="margin-top: 16px;">
                <div class="stat-card">
                    <h3><i class="fas fa-chart-line"></i> Ortalama Sayfa Görüntülenme</h3>
                    <div class="value"><?php echo number_format($avgViewsPerPage, 0, ',', '.'); ?></div>
                    <div class="stat-change">
                        <?php echo count($pageViews); ?> Aktif Sayfa
                    </div>
                </div>
            </div>
            
            <!-- Filters -->
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label>Tarih Başlangıç</label>
                    <input type="date" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>">
                </div>
                <div class="form-group">
                    <label>Tarih Bitiş</label>
                    <input type="date" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>">
                </div>
                <div class="form-group">
                    <label>Sayfa Filtresi</label>
                    <input type="text" name="page" value="<?php echo htmlspecialchars($pageFilter); ?>" placeholder="Sayfa URL'si...">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Filtrele</button>
                    <a href="analytics.php" class="btn btn-secondary">Temizle</a>
                </div>
            </form>
            
            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" onclick="showTab('page-views')">Sayfa Görüntülenmeleri</button>
                <button class="tab-btn" onclick="showTab('top-pages')">En Popüler Sayfalar</button>
                <button class="tab-btn" onclick="showTab('link-clicks')">Link Tıklamaları</button>
                <button class="tab-btn" onclick="showTab('file-downloads')">Dosya İndirmeleri</button>
                <button class="tab-btn" onclick="showTab('file-types')">Dosya Tipi Analizi</button>
                <button class="tab-btn" onclick="showTab('daily')">Günlük Rapor</button>
                <button class="tab-btn" onclick="showTab('trends')">Trend Analizi</button>
            </div>
            
            <!-- Page Views Tab -->
            <div id="page-views" class="tab-content active">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Sayfa URL</th>
                                <th>Sayfa Başlığı</th>
                                <th>Görüntülenme</th>
                                <th>Benzersiz</th>
                                <th>Son Görüntülenme</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pageViews)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px;">Henüz veri bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pageViews as $view): ?>
                                    <tr>
                                        <td><code><?php echo htmlspecialchars($view['page_url']); ?></code></td>
                                        <td><?php echo htmlspecialchars($view['page_title'] ?? '-'); ?></td>
                                        <td><strong><?php echo number_format($view['views'], 0, ',', '.'); ?></strong></td>
                                        <td><span class="badge badge-success"><?php echo number_format($view['unique_views'], 0, ',', '.'); ?></span></td>
                                        <td><?php echo $view['last_viewed_at'] ? date('d.m.Y H:i', strtotime($view['last_viewed_at'])) : '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Link Clicks Tab -->
            <div id="link-clicks" class="tab-content">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Link URL</th>
                                <th>Link Metni</th>
                                <th>Sayfa</th>
                                <th>Tıklama</th>
                                <th>Son Tıklama</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($linkClicks)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px;">Henüz veri bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($linkClicks as $click): ?>
                                    <tr>
                                        <td><code style="max-width: 300px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($click['link_url']); ?></code></td>
                                        <td><?php echo htmlspecialchars($click['link_text'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($click['page_url'] ?? '-'); ?></td>
                                        <td><strong><?php echo number_format($click['clicks'], 0, ',', '.'); ?></strong></td>
                                        <td><?php echo $click['last_clicked_at'] ? date('d.m.Y H:i', strtotime($click['last_clicked_at'])) : '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- File Downloads Tab -->
            <div id="file-downloads" class="tab-content">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Dosya Adı</th>
                                <th>Dosya Tipi</th>
                                <th>Boyut</th>
                                <th>Sayfa</th>
                                <th>İndirme</th>
                                <th>Son İndirme</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($fileDownloads)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px;">Henüz veri bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($fileDownloads as $download): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($download['file_name']); ?></strong></td>
                                        <td><span class="badge"><?php echo strtoupper(htmlspecialchars($download['file_type'] ?? '-')); ?></span></td>
                                        <td><?php echo $download['file_size'] ? number_format($download['file_size'] / 1024, 2) . ' KB' : '-'; ?></td>
                                        <td><?php echo htmlspecialchars($download['page_url'] ?? '-'); ?></td>
                                        <td><strong><?php echo number_format($download['downloads'], 0, ',', '.'); ?></strong></td>
                                        <td><?php echo $download['last_downloaded_at'] ? date('d.m.Y H:i', strtotime($download['last_downloaded_at'])) : '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Top Pages Tab -->
            <div id="top-pages" class="tab-content">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Sıra</th>
                                <th>Sayfa URL</th>
                                <th>Sayfa Başlığı</th>
                                <th>Görüntülenme</th>
                                <th>Benzersiz</th>
                                <th>Link Tıklama</th>
                                <th>Dosya İndirme</th>
                                <th>Tıklama Oranı</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topPages)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 40px;">Henüz veri bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($topPages as $index => $page): ?>
                                    <tr>
                                        <td><strong>#<?php echo $index + 1; ?></strong></td>
                                        <td><code><?php echo htmlspecialchars($page['page_url']); ?></code></td>
                                        <td><?php echo htmlspecialchars($page['page_title'] ?? '-'); ?></td>
                                        <td><strong><?php echo number_format($page['views'], 0, ',', '.'); ?></strong></td>
                                        <td><span class="badge badge-success"><?php echo number_format($page['unique_views'], 0, ',', '.'); ?></span></td>
                                        <td><?php echo number_format($page['total_clicks'], 0, ',', '.'); ?></td>
                                        <td><?php echo number_format($page['total_downloads'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge" style="background: <?php echo $page['click_rate'] > 10 ? '#4caf50' : ($page['click_rate'] > 5 ? '#ff9800' : '#f44336'); ?>; color: white;">
                                                <?php echo number_format($page['click_rate'], 2); ?>%
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- File Types Tab -->
            <div id="file-types" class="tab-content">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Dosya Tipi</th>
                                <th>Dosya Sayısı</th>
                                <th>Toplam İndirme</th>
                                <th>Ortalama Boyut</th>
                                <th>Ortalama İndirme/Sayfa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($fileTypeStats)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px;">Henüz veri bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($fileTypeStats as $stat): ?>
                                    <tr>
                                        <td><strong><?php echo strtoupper(htmlspecialchars($stat['file_type'])); ?></strong></td>
                                        <td><?php echo number_format($stat['file_count'], 0, ',', '.'); ?></td>
                                        <td><strong><?php echo number_format($stat['total_downloads'], 0, ',', '.'); ?></strong></td>
                                        <td><?php echo $stat['avg_size'] ? number_format($stat['avg_size'] / 1024, 2) . ' KB' : '-'; ?></td>
                                        <td><?php echo number_format($stat['total_downloads'] / max($stat['file_count'], 1), 1); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Daily Analytics Tab -->
            <div id="daily" class="tab-content">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tarih</th>
                                <th>Görüntülenme</th>
                                <th>Benzersiz</th>
                                <th>Link Tıklama</th>
                                <th>Dosya İndirme</th>
                                <th>Toplam Etkileşim</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dailyAnalytics)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px;">Henüz veri bulunmamaktadır.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dailyAnalytics as $daily): ?>
                                    <tr>
                                        <td><strong><?php echo date('d.m.Y', strtotime($daily['date'])); ?></strong></td>
                                        <td><?php echo number_format($daily['total_views'], 0, ',', '.'); ?></td>
                                        <td><span class="badge badge-success"><?php echo number_format($daily['total_unique_views'], 0, ',', '.'); ?></span></td>
                                        <td><?php echo number_format($daily['total_link_clicks'], 0, ',', '.'); ?></td>
                                        <td><?php echo number_format($daily['total_file_downloads'], 0, ',', '.'); ?></td>
                                        <td><strong><?php echo number_format($daily['total_views'] + $daily['total_link_clicks'] + $daily['total_file_downloads'], 0, ',', '.'); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Trends Tab -->
            <div id="trends" class="tab-content">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div class="stat-card">
                        <h3><i class="fas fa-chart-line"></i> Günlük Trend Grafiği</h3>
                        <canvas id="dailyTrendChart" style="max-height: 300px;"></canvas>
                    </div>
                    <div class="stat-card">
                        <h3><i class="fas fa-chart-pie"></i> Dosya Tipi Dağılımı</h3>
                        <canvas id="fileTypeChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
                <div class="stat-card">
                    <h3><i class="fas fa-chart-bar"></i> En Popüler 10 Sayfa</h3>
                    <canvas id="topPagesChart" style="max-height: 400px;"></canvas>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        // Daily analytics data for charts
        const dailyData = <?php echo json_encode(array_reverse($dailyAnalytics)); ?>;
        const fileTypeData = <?php echo json_encode($fileTypeStats); ?>;
        const topPagesData = <?php echo json_encode(array_slice($topPages, 0, 10)); ?>;
        
        let dailyChart = null;
        let fileTypeChart = null;
        let topPagesChart = null;
        
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked button
            event.target.classList.add('active');
            
            // Initialize charts when trends tab is shown
            if (tabName === 'trends') {
                setTimeout(() => {
                    initCharts();
                }, 100);
            }
        }
        
        function initCharts() {
            // Daily Trend Chart
            if (dailyChart) dailyChart.destroy();
            const dailyCtx = document.getElementById('dailyTrendChart');
            if (dailyCtx && dailyData.length > 0) {
                dailyChart = new Chart(dailyCtx, {
                    type: 'line',
                    data: {
                        labels: dailyData.map(d => new Date(d.date).toLocaleDateString('tr-TR', { day: '2-digit', month: '2-digit' })),
                        datasets: [{
                            label: 'Görüntülenme',
                            data: dailyData.map(d => d.total_views),
                            borderColor: '#1a4d7a',
                            backgroundColor: 'rgba(26, 77, 122, 0.1)',
                            tension: 0.4
                        }, {
                            label: 'Benzersiz',
                            data: dailyData.map(d => d.total_unique_views),
                            borderColor: '#2e7d32',
                            backgroundColor: 'rgba(46, 125, 50, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            
            // File Type Chart
            if (fileTypeChart) fileTypeChart.destroy();
            const fileTypeCtx = document.getElementById('fileTypeChart');
            if (fileTypeCtx && fileTypeData.length > 0) {
                fileTypeChart = new Chart(fileTypeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: fileTypeData.map(d => d.file_type.toUpperCase()),
                        datasets: [{
                            data: fileTypeData.map(d => d.total_downloads),
                            backgroundColor: [
                                '#1a4d7a',
                                '#2e7d32',
                                '#f59e0b',
                                '#ef4444',
                                '#8b5cf6',
                                '#06b6d4',
                                '#ec4899',
                                '#84cc16'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            }
            
            // Top Pages Chart
            if (topPagesChart) topPagesChart.destroy();
            const topPagesCtx = document.getElementById('topPagesChart');
            if (topPagesCtx && topPagesData.length > 0) {
                topPagesChart = new Chart(topPagesCtx, {
                    type: 'bar',
                    data: {
                        labels: topPagesData.map((p, i) => `#${i+1} ${(p.page_title || p.page_url).substring(0, 30)}`),
                        datasets: [{
                            label: 'Görüntülenme',
                            data: topPagesData.map(p => p.views),
                            backgroundColor: '#1a4d7a'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>

