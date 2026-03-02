<header class="admin-header">
    <div class="header-content">
        <div class="header-left">
            <h2>KMTSO Admin Panel</h2>
        </div>
        <div class="header-right">
            <a href="../index.php" target="_blank" class="btn btn-sm btn-primary" style="margin-right: 10px;">
                <i class="fas fa-external-link-alt"></i> Siteyi Gör
            </a>
            <span class="admin-name"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
            <a href="logout.php" class="btn btn-sm btn-danger">Çıkış</a>
        </div>
    </div>
</header>


