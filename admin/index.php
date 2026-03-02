<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();

// Get statistics
$stats = [
    'news' => $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn(),
    'announcements' => $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn(),
    'events' => $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
    'sliders' => $pdo->query("SELECT COUNT(*) FROM sliders")->fetchColumn(),
    'menus' => $pdo->query("SELECT COUNT(*) FROM menus")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Dashboard</h1>
                <p>Hoş geldiniz, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['news']; ?></h3>
                        <p>Haberler</p>
                    </div>
                    <a href="news.php" class="stat-link">Yönet <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-bullhorn"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['announcements']; ?></h3>
                        <p>Duyurular</p>
                    </div>
                    <a href="announcements.php" class="stat-link">Yönet <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['events']; ?></h3>
                        <p>Etkinlikler</p>
                    </div>
                    <a href="events.php" class="stat-link">Yönet <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-images"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['sliders']; ?></h3>
                        <p>Sliderlar</p>
                    </div>
                    <a href="sliders.php" class="stat-link">Yönet <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-bars"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['menus']; ?></h3>
                        <p>Menüler</p>
                    </div>
                    <a href="menus.php" class="stat-link">Yönet <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Hızlı İşlemler</h2>
                <div class="action-buttons">
                    <a href="news.php?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Yeni Haber
                    </a>
                    <a href="announcements.php?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Yeni Duyuru
                    </a>
                    <a href="events.php?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Yeni Etkinlik
                    </a>
                    <a href="sliders.php?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Yeni Slider
                    </a>
                </div>
            </div>
        </main>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>





