<?php
require_once 'auth.php';
requireLogin();

$pdo = getDBConnection();
ensureRbacSchema($pdo);

$defaultRoles = [
    ['slug' => 'admin', 'name' => 'Admin'],
    ['slug' => 'trade_registry', 'name' => 'Ticaret Sicili'],
    ['slug' => 'press', 'name' => 'Basın'],
    ['slug' => 'editor', 'name' => 'Editör'],
    ['slug' => 'user', 'name' => 'User']
];

$permissionsCatalog = [
    'Genel' => [
        ['key' => 'admin.dashboard', 'label' => 'Dashboard']
    ],
    'Yönetim' => [
        ['key' => 'admin.users', 'label' => 'Kullanıcı Yönetimi'],
        ['key' => 'admin.settings', 'label' => 'Ayarlar'],
        ['key' => 'admin.menus', 'label' => 'Menüler'],
        ['key' => 'admin.pages', 'label' => 'Sayfalar'],
        ['key' => 'admin.quick_links', 'label' => 'Hızlı Linkler']
    ],
    'Birimlerimiz' => [
        ['key' => 'admin.trade_registry', 'label' => 'Ticaret Sicili'],
        ['key' => 'admin.professional_committees', 'label' => 'Meslek Komiteleri'],
        ['key' => 'admin.k_authorization', 'label' => 'K Yetki Belgesi']
    ],
    'İçerik' => [
        ['key' => 'admin.news', 'label' => 'Haberler'],
        ['key' => 'admin.announcements', 'label' => 'Duyurular'],
        ['key' => 'admin.events', 'label' => 'Etkinlikler'],
        ['key' => 'admin.sliders', 'label' => 'Sliderlar'],
        ['key' => 'admin.gallery', 'label' => 'Galeri'],
        ['key' => 'admin.timeline', 'label' => 'Zaman Tüneli'],
        ['key' => 'admin.statistics', 'label' => 'İstatistikler'],
        ['key' => 'admin.analytics', 'label' => 'Analitik'],
        ['key' => 'admin.partners', 'label' => 'Partnerler'],
        ['key' => 'admin.istirakler', 'label' => 'İştirakler'],
        ['key' => 'admin.city_indicators', 'label' => 'Şehir Göstergeleri']
    ],
    'Kurumsal Yapı' => [
        ['key' => 'admin.president', 'label' => 'Başkan Bilgileri'],
        ['key' => 'admin.board_members', 'label' => 'Yönetim Kurulu'],
        ['key' => 'admin.assembly_board_members', 'label' => 'Meclis Divan Kurulu'],
        ['key' => 'admin.assembly_members', 'label' => 'Meclis Üyeleri'],
        ['key' => 'admin.professional_committee_members', 'label' => 'Meslek Komite Üyeleri'],
        ['key' => 'admin.staff', 'label' => 'Personel'],
        ['key' => 'admin.organization_chart', 'label' => 'Organizasyon Şeması'],
        ['key' => 'admin.former_presidents', 'label' => 'Eski Başkanlar']
    ],
    'Formlar' => [
        ['key' => 'admin.contact_messages', 'label' => 'İletişim Mesajları'],
        ['key' => 'admin.job_applications', 'label' => 'İş Başvuruları'],
        ['key' => 'admin.complaints', 'label' => 'Dilek & Şikayet']
    ],
    'AI' => [
        ['key' => 'admin.ai_chat_logs', 'label' => 'AI Sohbet Kayıtları'],
        ['key' => 'admin.ai_faq', 'label' => 'AI Soru-Cevap Bankası']
    ]
];

foreach ($defaultRoles as $role) {
    $stmt = $pdo->prepare("SELECT id FROM roles WHERE slug = ? LIMIT 1");
    $stmt->execute([$role['slug']]);
    if (!$stmt->fetchColumn()) {
        $pdo->prepare("INSERT INTO roles (slug, name) VALUES (?, ?)")->execute([$role['slug'], $role['name']]);
    }
}

$permInsert = $pdo->prepare("INSERT INTO permissions (perm_key, label, group_name, sort_order) VALUES (:perm_key, :label, :group_name, :sort_order)");
foreach ($permissionsCatalog as $group => $items) {
    foreach ($items as $index => $perm) {
        $stmt = $pdo->prepare("SELECT id FROM permissions WHERE perm_key = ? LIMIT 1");
        $stmt->execute([$perm['key']]);
        if (!$stmt->fetchColumn()) {
            $permInsert->execute([
                ':perm_key' => $perm['key'],
                ':label' => $perm['label'],
                ':group_name' => $group,
                ':sort_order' => $index
            ]);
        }
    }
}

// Seed default permissions for roles if none exist
$roleRows = $pdo->query("SELECT id, slug FROM roles")->fetchAll(PDO::FETCH_ASSOC);
$permissionMap = $pdo->query("SELECT perm_key, id FROM permissions")->fetchAll(PDO::FETCH_KEY_PAIR);

foreach ($roleRows as $role) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM role_permissions WHERE role_id = ?");
    $stmt->execute([$role['id']]);
    $count = (int)$stmt->fetchColumn();
    if ($count > 0) {
        continue;
    }
    $defaultKeys = [];
    switch ($role['slug']) {
        case 'press':
            $defaultKeys = ['admin.dashboard', 'admin.news', 'admin.announcements', 'admin.events', 'admin.sliders'];
            break;
        case 'trade_registry':
            $defaultKeys = ['admin.dashboard', 'admin.trade_registry'];
            break;
        case 'editor':
            $defaultKeys = ['admin.dashboard', 'admin.pages', 'admin.menus', 'admin.quick_links', 'admin.gallery'];
            break;
        case 'user':
            $defaultKeys = ['admin.dashboard'];
            break;
        case 'admin':
        default:
            $defaultKeys = array_keys($permissionMap);
            break;
    }
    $insert = $pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
    foreach ($defaultKeys as $key) {
        if (!isset($permissionMap[$key])) {
            continue;
        }
        $insert->execute([$role['id'], $permissionMap[$key]]);
    }
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_admin'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $roleId = (int)($_POST['role_id'] ?? 0);
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        if ($username === '' || $password === '' || $fullName === '' || $email === '' || $roleId <= 0) {
            $message = 'Lütfen tüm alanları doldurun.';
            $messageType = 'error';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn()) {
                $message = 'Bu kullanıcı adı zaten mevcut.';
                $messageType = 'error';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    INSERT INTO admins (username, password, email, full_name, status, role_id)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$username, $hash, $email, $fullName, $status, $roleId]);
                $message = 'Kullanıcı oluşturuldu.';
                $messageType = 'success';
            }
        }
    } elseif (isset($_POST['update_admin'])) {
        $adminId = (int)($_POST['admin_id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $roleId = (int)($_POST['role_id'] ?? 0);
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
        $password = $_POST['password'] ?? '';

        if ($adminId <= 0 || $username === '' || $fullName === '' || $email === '' || $roleId <= 0) {
            $message = 'Lütfen tüm alanları doldurun.';
            $messageType = 'error';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ? AND id != ? LIMIT 1");
            $stmt->execute([$username, $adminId]);
            if ($stmt->fetchColumn()) {
                $message = 'Bu kullanıcı adı zaten mevcut.';
                $messageType = 'error';
            } else {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("
                    UPDATE admins
                    SET username = ?, full_name = ?, email = ?, status = ?, role_id = ?
                    WHERE id = ?
                ");
                $stmt->execute([$username, $fullName, $email, $status, $roleId, $adminId]);
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
                    $stmt->execute([$hash, $adminId]);
                }
                $pdo->commit();
                $message = 'Kullanıcı güncellendi.';
                $messageType = 'success';
            }
        }
    } elseif (isset($_POST['delete_admin'])) {
        $adminId = (int)($_POST['admin_id'] ?? 0);
        if ($adminId <= 0) {
            $message = 'Geçersiz kullanıcı.';
            $messageType = 'error';
        } elseif ((int)$_SESSION['admin_id'] === $adminId) {
            $message = 'Kendi hesabınızı silemezsiniz.';
            $messageType = 'error';
        } else {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->execute([$adminId]);
            $message = 'Kullanıcı silindi.';
            $messageType = 'success';
        }
    } elseif (isset($_POST['update_admin_roles'])) {
        foreach ($_POST['admin_role'] ?? [] as $adminId => $roleId) {
            $stmt = $pdo->prepare("UPDATE admins SET role_id = ? WHERE id = ?");
            $stmt->execute([(int)$roleId, (int)$adminId]);
        }
        $message = 'Kullanıcı rolleri güncellendi.';
        $messageType = 'success';
    } elseif (isset($_POST['update_role_permissions'])) {
        $roleId = (int)($_POST['role_id'] ?? 0);
        $selectedPermissions = array_map('intval', $_POST['permissions'] ?? []);
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM role_permissions WHERE role_id = ?")->execute([$roleId]);
        $insert = $pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
        foreach ($selectedPermissions as $permId) {
            $insert->execute([$roleId, $permId]);
        }
        $pdo->commit();
        $message = 'Rol yetkileri güncellendi.';
        $messageType = 'success';
    }
}

$admins = $pdo->query("SELECT id, username, email, full_name, status, role_id FROM admins ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$roles = $pdo->query("SELECT id, slug, name FROM roles ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$rolesById = [];
foreach ($roles as $role) {
    $rolesById[$role['id']] = $role;
}

$permissions = $pdo->query("SELECT id, perm_key, label, group_name, sort_order FROM permissions ORDER BY group_name ASC, sort_order ASC")->fetchAll(PDO::FETCH_ASSOC);
$permissionsByGroup = [];
foreach ($permissions as $perm) {
    $permissionsByGroup[$perm['group_name']][] = $perm;
}

$selectedRoleId = (int)($_POST['role_id'] ?? ($roles[0]['id'] ?? 0));
$rolePermissionIds = [];
if ($selectedRoleId) {
    $stmt = $pdo->prepare("SELECT permission_id FROM role_permissions WHERE role_id = ?");
    $stmt->execute([$selectedRoleId]);
    $rolePermissionIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .permission-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
        }
        .permission-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px;
            background: #f9fafb;
        }
        .permission-card h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        .permission-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 13px;
        }
        .form-row-inline {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="admin-main">
            <div class="page-header">
                <h1>Kullanıcı Yetki Yönetimi</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="form-container" style="margin-bottom: 20px;">
                <h3>Yeni Kullanıcı Ekle</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Kullanıcı Adı</label>
                            <input type="text" name="username" required>
                        </div>
                        <div class="form-group">
                            <label>Şifre</label>
                            <input type="password" name="password" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Ad Soyad</label>
                            <input type="text" name="full_name" required>
                        </div>
                        <div class="form-group">
                            <label>E-posta</label>
                            <input type="email" name="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Rol</label>
                            <select name="role_id" required>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>">
                                        <?php echo htmlspecialchars($role['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Durum</label>
                            <select name="status">
                                <option value="active">Aktif</option>
                                <option value="inactive">Pasif</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <button type="submit" name="create_admin" class="btn btn-success">Kullanıcı Ekle</button>
                    </div>
                </form>
            </div>

            <div class="table-container" style="margin-bottom: 20px;">
                <h3>Admin Kullanıcıları</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kullanıcı</th>
                            <th>Ad Soyad</th>
                            <th>E-posta</th>
                            <th>Durum</th>
                            <th>Rol</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <form method="POST">
                                    <td><?php echo $admin['id']; ?></td>
                                    <td>
                                        <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
                                    </td>
                                    <td>
                                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($admin['full_name']); ?>" required>
                                    </td>
                                    <td>
                                        <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                                    </td>
                                    <td>
                                        <select name="status">
                                            <option value="active" <?php echo $admin['status'] === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                            <option value="inactive" <?php echo $admin['status'] === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="role_id">
                                            <?php foreach ($roles as $role): ?>
                                                <option value="<?php echo $role['id']; ?>" <?php echo ((int)$admin['role_id'] === (int)$role['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($role['name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td style="min-width: 240px;">
                                        <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                        <input type="password" name="password" placeholder="Yeni şifre (opsiyonel)" style="width: 170px;">
                                        <button type="submit" name="update_admin" class="btn btn-sm btn-primary">Kaydet</button>
                                        <?php if ((int)$_SESSION['admin_id'] !== (int)$admin['id']): ?>
                                            <button type="submit" name="delete_admin" class="btn btn-sm btn-danger" onclick="return confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?');">Sil</button>
                                        <?php endif; ?>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="form-container">
                <h3>Rol Yetkileri</h3>
                <form method="POST">
                    <div class="form-row-inline" style="margin-bottom: 12px;">
                        <label>Rol Seç:</label>
                        <select name="role_id" onchange="this.form.submit()">
                            <?php foreach ($roles as $role): ?>
                                <option value="<?php echo $role['id']; ?>" <?php echo ($selectedRoleId === (int)$role['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($role['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="permission-grid">
                        <?php foreach ($permissionsByGroup as $group => $items): ?>
                            <div class="permission-card">
                                <h4><?php echo htmlspecialchars($group); ?></h4>
                                <?php foreach ($items as $perm): ?>
                                    <label class="permission-item">
                                        <input type="checkbox" name="permissions[]" value="<?php echo $perm['id']; ?>"
                                            <?php echo in_array($perm['id'], $rolePermissionIds, true) ? 'checked' : ''; ?>>
                                        <?php echo htmlspecialchars($perm['label']); ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top: 12px;">
                        <button type="submit" name="update_role_permissions" class="btn btn-success">Yetkileri Kaydet</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
