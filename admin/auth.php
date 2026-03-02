<?php
require_once '../config/config.php';
require_once '../config/database.php';

function ensureRbacSchema(PDO $pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS roles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            slug VARCHAR(50) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS permissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            perm_key VARCHAR(100) NOT NULL UNIQUE,
            label VARCHAR(150) NOT NULL,
            group_name VARCHAR(100) NOT NULL,
            sort_order INT DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS role_permissions (
            role_id INT NOT NULL,
            permission_id INT NOT NULL,
            PRIMARY KEY (role_id, permission_id),
            FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
            FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $columns = $pdo->query("SHOW COLUMNS FROM admins")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('role_id', $columns, true)) {
        $pdo->exec("ALTER TABLE admins ADD COLUMN role_id INT NULL AFTER id");
        $pdo->exec("ALTER TABLE admins ADD INDEX idx_admin_role_id (role_id)");
    }

    $stmt = $pdo->prepare("SELECT id FROM roles WHERE slug = ? LIMIT 1");
    $stmt->execute(['admin']);
    $adminRoleId = (int)$stmt->fetchColumn();
    if (!$adminRoleId) {
        $pdo->prepare("INSERT INTO roles (slug, name) VALUES (?, ?)")->execute(['admin', 'Admin']);
        $adminRoleId = (int)$pdo->lastInsertId();
    }
    $pdo->prepare("UPDATE admins SET role_id = ? WHERE role_id IS NULL")->execute([$adminRoleId]);
}

function getPagePermissionKey($filename) {
    $map = [
        'index.php' => 'admin.dashboard',
        'menus.php' => 'admin.menus',
        'sliders.php' => 'admin.sliders',
        'trade-registry.php' => 'admin.trade_registry',
        'professional-committees.php' => 'admin.professional_committees',
        'k-authorization.php' => 'admin.k_authorization',
        'president.php' => 'admin.president',
        'board-members.php' => 'admin.board_members',
        'assembly-board-members.php' => 'admin.assembly_board_members',
        'assembly-members.php' => 'admin.assembly_members',
        'professional-committee-members.php' => 'admin.professional_committee_members',
        'staff.php' => 'admin.staff',
        'organization-chart.php' => 'admin.organization_chart',
        'former-presidents.php' => 'admin.former_presidents',
        'news.php' => 'admin.news',
        'announcements.php' => 'admin.announcements',
        'events.php' => 'admin.events',
        'exporter-companies.php' => 'admin.exporter_companies',
        'member-distributions.php' => 'admin.member_distributions',
        'contact-messages.php' => 'admin.contact_messages',
        'job-applications.php' => 'admin.job_applications',
        'complaints.php' => 'admin.complaints',
        'ai-chat-logs.php' => 'admin.ai_chat_logs',
        'ai-faq.php' => 'admin.ai_faq',
        'timeline.php' => 'admin.timeline',
        'statistics.php' => 'admin.statistics',
        'analytics.php' => 'admin.analytics',
        'member-surveys.php' => 'admin.member_surveys',
        'pages.php' => 'admin.pages',
        'quick-links.php' => 'admin.quick_links',
        'partners.php' => 'admin.partners',
        'istirakler.php' => 'admin.istirakler',
        'gallery.php' => 'admin.gallery',
        'city-indicators.php' => 'admin.city_indicators',
        'settings.php' => 'admin.settings',
        'users.php' => 'admin.users'
    ];
    return $map[$filename] ?? null;
}

function loadAdminPermissions(PDO $pdo, $adminId) {
    $stmt = $pdo->prepare("
        SELECT r.slug AS role_slug, r.id AS role_id
        FROM admins a
        LEFT JOIN roles r ON r.id = a.role_id
        WHERE a.id = :id
        LIMIT 1
    ");
    $stmt->execute([':id' => $adminId]);
    $role = $stmt->fetch(PDO::FETCH_ASSOC);
    $roleSlug = $role['role_slug'] ?? 'admin';
    $roleId = (int)($role['role_id'] ?? 0);

    $_SESSION['admin_role'] = $roleSlug;
    $_SESSION['admin_role_id'] = $roleId;

    if ($roleSlug === 'admin') {
        $_SESSION['admin_permissions'] = ['*'];
        return;
    }

    $stmt = $pdo->prepare("
        SELECT p.perm_key
        FROM role_permissions rp
        JOIN permissions p ON p.id = rp.permission_id
        WHERE rp.role_id = :role_id
    ");
    $stmt->execute([':role_id' => $roleId]);
    $_SESSION['admin_permissions'] = $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
}

function hasPermission($permKey) {
    if (!isLoggedIn()) {
        return false;
    }
    if (!empty($_SESSION['admin_permissions']) && in_array('*', $_SESSION['admin_permissions'], true)) {
        return true;
    }
    return !empty($permKey) && !empty($_SESSION['admin_permissions']) && in_array($permKey, $_SESSION['admin_permissions'], true);
}

function requirePermission($permKey) {
    if (!hasPermission($permKey)) {
        http_response_code(403);
        echo '<div style="padding:40px;font-family:Arial;">Yetkisiz erişim.</div>';
        exit;
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
    $pdo = getDBConnection();
    ensureRbacSchema($pdo);
    if (empty($_SESSION['admin_permissions'])) {
        loadAdminPermissions($pdo, $_SESSION['admin_id']);
    }
    $permKey = getPagePermissionKey(basename($_SERVER['PHP_SELF']));
    if ($permKey) {
        requirePermission($permKey);
    }
}

// Login function
function login($username, $password) {
    $pdo = getDBConnection();
    ensureRbacSchema($pdo);
    
    $stmt = $pdo->prepare("SELECT id, username, password, full_name, status FROM admins WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        if ($admin['status'] === 'active') {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['full_name'];
            loadAdminPermissions($pdo, $admin['id']);
            
            // Update last login
            $stmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = :id");
            $stmt->execute([':id' => $admin['id']]);
            
            return true;
        }
    }
    
    return false;
}

// Logout function
function logout() {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>





