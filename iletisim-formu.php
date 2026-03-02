<?php
$pageTitle = "İletişim Formu";
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pageHeroTitle = $currentLang === 'tr' ? 'İletişim Formu' : 'Contact Form';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$message = '';
$messageType = '';

try {
    $pdo = getDBConnection();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_form_submissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50),
            message TEXT NOT NULL,
            ip_address VARCHAR(45),
            user_agent VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
} catch (Exception $e) {
    $pdo = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $body = trim($_POST['message'] ?? '');

    if ($fullName === '' || $email === '' || $body === '') {
        $message = $currentLang === 'tr' ? 'Lütfen zorunlu alanları doldurun.' : 'Please fill in required fields.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = $currentLang === 'tr' ? 'E-posta adresi geçerli değil.' : 'Invalid email address.';
        $messageType = 'error';
    } elseif ($pdo === null) {
        $message = $currentLang === 'tr' ? 'Kayıt sırasında bir hata oluştu.' : 'An error occurred while saving.';
        $messageType = 'error';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO contact_form_submissions (full_name, email, phone, message, ip_address, user_agent)
            VALUES (:full_name, :email, :phone, :message, :ip, :agent)
        ");
        $stmt->execute([
            ':full_name' => $fullName,
            ':email' => $email,
            ':phone' => $phone,
            ':message' => $body,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            ':agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
        ]);

        $message = $currentLang === 'tr' ? 'Mesajınız başarıyla gönderildi.' : 'Your message has been sent.';
        $messageType = 'success';
    }
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .contact-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .contact-header {
        text-align: center;
        margin-bottom: 32px;
    }
    .contact-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 12px;
    }
    .contact-header p {
        font-size: 16px;
        color: #5f6b7a;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .contact-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-md);
        padding: 32px;
        border: 1px solid #eef2f6;
        max-width: 900px;
        margin: 0 auto;
    }
    .form-grid {
        display: grid;
        gap: 16px;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #111827;
        font-size: 14px;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #d9e1ea;
        font-size: 14px;
        outline: none;
    }
    .form-group textarea {
        min-height: 140px;
        resize: vertical;
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
    }
    .submit-btn {
        padding: 12px 20px;
        border-radius: 10px;
        border: none;
        background: var(--primary-color);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .alert {
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 14px;
    }
    .alert.success {
        background: #ecfdf3;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .alert.error {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="contact-page">
    <div class="container">
        <div class="contact-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Sorularınız ve talepleriniz için formu doldurabilirsiniz.'
                    : 'Please fill out the form for your questions and requests.'); ?>
            </p>
        </div>

        <div class="contact-card">
            <?php if ($message): ?>
                <div class="alert <?php echo htmlspecialchars($messageType); ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="form-grid">
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name"><?php echo htmlspecialchars($currentLang === 'tr' ? 'İsim Soyisim' : 'Full Name'); ?> *</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?php echo htmlspecialchars($currentLang === 'tr' ? 'E-posta Adresi' : 'Email Address'); ?> *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="phone"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Telefon Numarası' : 'Phone Number'); ?></label>
                    <input type="text" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="message"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Mesajınız' : 'Your Message'); ?> *</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="submit-btn">
                        <?php echo htmlspecialchars($currentLang === 'tr' ? 'İletişim Formunu Gönder' : 'Send Message'); ?>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>