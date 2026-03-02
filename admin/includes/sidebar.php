<aside class="admin-sidebar">
    <?php
    if (!function_exists('hasPermission')) {
        function hasPermission($permKey) { return true; }
    }
    function canAccess($permKey) {
        return hasPermission($permKey);
    }
    ?>
    <nav class="sidebar-nav">
        <?php if (canAccess('admin.dashboard')): ?>
        <a href="index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.menus')): ?>
        <a href="menus.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'menus.php' ? 'active' : ''; ?>">
            <i class="fas fa-bars"></i> Menüler
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.sliders')): ?>
        <a href="sliders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'sliders.php' ? 'active' : ''; ?>">
            <i class="fas fa-images"></i> Sliderlar
        </a>
        <?php endif; ?>

        <!-- Birimlerimiz Grubu -->
        <?php
        $unitsPages = ['trade-registry.php', 'professional-committees.php', 'k-authorization.php'];
        $isUnitsPageActive = in_array(basename($_SERVER['PHP_SELF']), $unitsPages);
        $unitsNavExpanded = $isUnitsPageActive ? 'expanded' : '';
        $unitsVisible = canAccess('admin.trade_registry') || canAccess('admin.professional_committees') || canAccess('admin.k_authorization');
        ?>
        <?php if ($unitsVisible): ?>
        <div class="nav-group <?php echo $unitsNavExpanded; ?>">
            <div class="nav-group-header" onclick="toggleNavGroup(this)">
                <i class="fas fa-briefcase"></i>
                <span>Birimlerimiz</span>
                <i class="fas fa-chevron-down nav-group-chevron"></i>
            </div>
            <div class="nav-group-items">
                <?php if (canAccess('admin.trade_registry')): ?>
                <a href="trade-registry.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'trade-registry.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-signature"></i> Ticaret Sicili
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.professional_committees')): ?>
                <a href="professional-committees.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'professional-committees.php' ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group"></i> Meslek Komiteleri
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.k_authorization')): ?>
                <a href="k-authorization.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'k-authorization.php' ? 'active' : ''; ?>">
                    <i class="fas fa-id-card"></i> K Yetki Belgesi
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Kurumsal Yapı Grubu -->
        <?php
        // Aktif sayfa kontrolü - Kurumsal Yapı altındaki sayfalardan biri aktifse grup açık olsun
        $corporatePages = ['president.php', 'board-members.php', 'assembly-board-members.php', 'assembly-members.php', 'professional-committee-members.php', 'staff.php', 'organization-chart.php', 'former-presidents.php'];
        $isCorporatePageActive = in_array(basename($_SERVER['PHP_SELF']), $corporatePages);
        $navGroupExpanded = $isCorporatePageActive ? 'expanded' : '';
        $corporateVisible = canAccess('admin.president') || canAccess('admin.board_members') || canAccess('admin.assembly_board_members') || canAccess('admin.assembly_members') || canAccess('admin.professional_committee_members') || canAccess('admin.staff') || canAccess('admin.organization_chart') || canAccess('admin.former_presidents');
        ?>
        <?php if ($corporateVisible): ?>
        <div class="nav-group <?php echo $navGroupExpanded; ?>">
            <div class="nav-group-header" onclick="toggleNavGroup(this)">
                <i class="fas fa-building"></i>
                <span>Kurumsal Yapı</span>
                <i class="fas fa-chevron-down nav-group-chevron"></i>
            </div>
            <div class="nav-group-items">
                <?php if (canAccess('admin.president')): ?>
                <a href="president.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'president.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-tie"></i> Başkan Bilgileri
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.board_members')): ?>
                <a href="board-members.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'board-members.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Yönetim Kurulu
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.assembly_board_members')): ?>
                <a href="assembly-board-members.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'assembly-board-members.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-friends"></i> Meclis Divan Kurulu
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.assembly_members')): ?>
                <a href="assembly-members.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'assembly-members.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Meclis Üyeleri
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.professional_committee_members')): ?>
                <a href="professional-committee-members.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'professional-committee-members.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-cog"></i> Meslek Komite Üyeleri
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.staff')): ?>
                <a href="staff.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'staff.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-tie"></i> Personel
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.organization_chart')): ?>
                <a href="organization-chart.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'organization-chart.php' ? 'active' : ''; ?>">
                    <i class="fas fa-sitemap"></i> Organizasyon Şeması
                </a>
                <?php endif; ?>
                <?php if (canAccess('admin.former_presidents')): ?>
                <a href="former-presidents.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'former-presidents.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-clock"></i> Eski Başkanlar
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (canAccess('admin.news')): ?>
        <a href="news.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : ''; ?>">
            <i class="fas fa-newspaper"></i> Haberler
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.announcements')): ?>
        <a href="announcements.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'announcements.php' ? 'active' : ''; ?>">
            <i class="fas fa-bullhorn"></i> Duyurular
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.events')): ?>
        <a href="events.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'events.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar"></i> Etkinlikler
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.exporter_companies')): ?>
        <a href="exporter-companies.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'exporter-companies.php' ? 'active' : ''; ?>">
            <i class="fas fa-list"></i> İhracatçı Firma Listesi
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.member_distributions')): ?>
        <a href="member-distributions.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'member-distributions.php' ? 'active' : ''; ?>">
            <i class="fas fa-table"></i> Üye Dağılımları
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.contact_messages')): ?>
        <a href="contact-messages.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'contact-messages.php' ? 'active' : ''; ?>">
            <i class="fas fa-envelope-open-text"></i> İletişim Mesajları
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.job_applications')): ?>
        <a href="job-applications.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'job-applications.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-signature"></i> İş Başvuruları
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.complaints')): ?>
        <a href="complaints.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'complaints.php' ? 'active' : ''; ?>">
            <i class="fas fa-comment-dots"></i> Dilek & Şikayet
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.ai_chat_logs')): ?>
        <a href="ai-chat-logs.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'ai-chat-logs.php' ? 'active' : ''; ?>">
            <i class="fas fa-robot"></i> AI Sohbet Kayıtları
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.ai_faq')): ?>
        <a href="ai-faq.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'ai-faq.php' ? 'active' : ''; ?>">
            <i class="fas fa-brain"></i> AI Soru-Cevap Bankası
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.timeline')): ?>
        <a href="timeline.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'timeline.php' ? 'active' : ''; ?>">
            <i class="fas fa-stream"></i> Zaman Tüneli
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.statistics')): ?>
        <a href="statistics.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'statistics.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar"></i> İstatistikler
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.analytics')): ?>
        <a href="analytics.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i> Analitik
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.member_surveys')): ?>
        <a href="member-surveys.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'member-surveys.php' ? 'active' : ''; ?>">
            <i class="fas fa-clipboard-list"></i> Üye Memnuniyet Anketleri
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.pages')): ?>
        <a href="pages.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'pages.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-alt"></i> Sayfalar
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.quick_links')): ?>
        <a href="quick-links.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'quick-links.php' ? 'active' : ''; ?>">
            <i class="fas fa-link"></i> Hızlı Linkler
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.partners')): ?>
        <a href="partners.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'partners.php' ? 'active' : ''; ?>">
            <i class="fas fa-handshake"></i> Partnerler
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.istirakler')): ?>
        <a href="istirakler.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'istirakler.php' ? 'active' : ''; ?>">
            <i class="fas fa-building"></i> İştirakler
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.gallery')): ?>
        <a href="gallery.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>">
            <i class="fas fa-images"></i> Galeri
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.city_indicators')): ?>
        <a href="city-indicators.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'city-indicators.php' ? 'active' : ''; ?>">
            <i class="fas fa-map-marked-alt"></i> Şehir Göstergeleri
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.users')): ?>
        <a href="users.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users-cog"></i> Kullanıcı Yetkileri
        </a>
        <?php endif; ?>
        <?php if (canAccess('admin.settings')): ?>
        <a href="settings.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i> Ayarlar
        </a>
        <?php endif; ?>
    </nav>
</aside>

