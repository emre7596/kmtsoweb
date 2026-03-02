<?php
require_once 'auth.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$rememberedUsername = $_COOKIE['remember_username'] ?? '';
$rememberedPassword = $_COOKIE['remember_password'] ?? '';
$prefillUsername = $_POST['username'] ?? $rememberedUsername;
$rememberChecked = !empty($_POST['remember']) || ($rememberedUsername !== '' && $rememberedPassword !== '');
$prefillPassword = $rememberChecked ? ($_POST['password'] ?? $rememberedPassword) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (login($username, $password)) {
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
        $cookieOptions = [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'secure' => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax'
        ];

        if (!empty($_POST['remember'])) {
            setcookie('remember_username', $username, $cookieOptions);
            setcookie('remember_password', $password, $cookieOptions);
        } else {
            setcookie('remember_username', '', ['expires' => time() - 3600, 'path' => '/']);
            setcookie('remember_password', '', ['expires' => time() - 3600, 'path' => '/']);
        }

        header('Location: index.php');
        exit;
    } else {
        $error = 'Kullanıcı adı veya şifre hatalı!';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Girişi - KMTSO</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="login-page">
    <div class="login-shell">
        <div class="login-card">
            <div class="login-header">
                <div class="login-badge">KMTSO</div>
                <h1 class="login-title">Admin Paneli</h1>
                <p class="login-subtitle">Lütfen hesabınızla giriş yapın</p>
            </div>
            <form method="POST" action="">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="login-field">
                    <label for="username">Kullanıcı Adı</label>
                    <input class="login-input" type="text" id="username" name="username" placeholder="admin" value="<?php echo htmlspecialchars($prefillUsername); ?>" required autofocus>
                </div>

                <div class="login-field">
                    <label for="password">Şifre</label>
                    <input class="login-input" type="password" id="password" name="password" placeholder="••••••••" value="<?php echo htmlspecialchars($prefillPassword); ?>" required>
                </div>

                <label class="login-remember">
                    <input type="checkbox" name="remember" value="1" <?php echo $rememberChecked ? 'checked' : ''; ?>>
                    <span>Beni hatırla</span>
                </label>

                <div class="login-actions">
                    <button type="submit" class="btn btn-primary btn-block">Giriş Yap</button>
                </div>
            </form>
            <p class="login-info">Varsayılan: admin / password</p>
        </div>
        <div class="login-footer">KMTSO Yönetim Sistemi</div>
    </div>
</body>
</html>





