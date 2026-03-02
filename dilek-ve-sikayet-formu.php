<?php
$pageTitle = "Dilek Ve Şikayet Formu";
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pageHeroTitle = $currentLang === 'tr' ? 'Dilek ve Şikayet Formu' : 'Complaint and Suggestion Form';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$message = '';
$messageType = '';

try {
    $pdo = getDBConnection();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS complaint_forms (
            id INT AUTO_INCREMENT PRIMARY KEY,
            subject_type VARCHAR(50) NOT NULL,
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
    $subjectType = trim($_POST['subject_type'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $messageBody = trim($_POST['message'] ?? '');

    if ($subjectType === '' || $fullName === '' || $email === '' || $messageBody === '') {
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
            INSERT INTO complaint_forms (subject_type, full_name, email, phone, message, ip_address, user_agent)
            VALUES (:subject_type, :full_name, :email, :phone, :message, :ip_address, :user_agent)
        ");
        $stmt->execute([
            ':subject_type' => $subjectType,
            ':full_name' => $fullName,
            ':email' => $email,
            ':phone' => $phone,
            ':message' => $messageBody,
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            ':user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
        ]);

        $message = $currentLang === 'tr'
            ? 'Formunuz başarıyla iletildi. Teşekkür ederiz.'
            : 'Your form has been submitted successfully. Thank you.';
        $messageType = 'success';
        $_POST = [];
    }
}

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    :root {
        --complaint-accent: #f59e0b;
        --complaint-accent-soft: rgba(245, 158, 11, 0.12);
        --complaint-surface: #ffffff;
        --complaint-text: #0f172a;
        --complaint-muted: #5f6b7a;
    }
    .complaint-page {
        padding: 90px 0;
        background: radial-gradient(circle at top, #fff7ed 0%, #f8fafc 55%, #f1f5f9 100%);
        min-height: 60vh;
        overflow: hidden;
        position: relative;
    }
    .complaint-page::before,
    .complaint-page::after {
        content: '';
        position: absolute;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: var(--complaint-accent-soft);
        filter: blur(10px);
        animation: floatGlow 8s ease-in-out infinite;
        z-index: 0;
    }
    .complaint-page::before {
        top: -80px;
        left: -60px;
    }
    .complaint-page::after {
        bottom: -100px;
        right: -40px;
        animation-delay: 2s;
    }
    .complaint-header {
        text-align: center;
        margin-bottom: 36px;
        position: relative;
        z-index: 1;
        animation: fadeUp 0.6s ease-out;
    }
    .complaint-header h1 {
        font-size: 38px;
        font-weight: 800;
        color: var(--complaint-text);
        margin-bottom: 12px;
        letter-spacing: -0.5px;
    }
    .complaint-header p {
        font-size: 16px;
        color: var(--complaint-muted);
        max-width: 920px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .complaint-card {
        background: var(--complaint-surface);
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
        padding: 36px;
        border: 1px solid rgba(148, 163, 184, 0.3);
        max-width: 860px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
        animation: fadeUp 0.7s ease-out;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .complaint-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 26px 60px rgba(15, 23, 42, 0.16);
    }
    .complaint-card::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 20px;
        border: 1px solid transparent;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.3), rgba(59, 130, 246, 0.15)) border-box;
        -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
    }
    .form-grid {
        display: grid;
        gap: 18px;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--complaint-text);
        font-size: 14px;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid #d9e1ea;
        font-size: 14px;
        outline: none;
        background: #fff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--complaint-accent);
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
        transform: translateY(-1px);
    }
    .form-group textarea {
        min-height: 140px;
        resize: vertical;
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 6px;
    }
    .submit-btn {
        padding: 12px 22px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #f59e0b, #f97316);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(249, 115, 22, 0.28);
    }
    .submit-btn i {
        transition: transform 0.2s ease;
    }
    .submit-btn:hover i {
        transform: translateX(4px);
    }
    .alert {
        padding: 12px 14px;
        border-radius: 12px;
        margin-bottom: 16px;
        font-size: 14px;
        animation: fadeUp 0.4s ease-out;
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
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes floatGlow {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(18px);
        }
    }
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        .complaint-card {
            padding: 28px;
        }
    }
</style>

<section class="complaint-page">
    <div class="container">
        <div class="complaint-header">
            <h1><?php echo htmlspecialchars($pageHeroTitle); ?></h1>
            <p>
                <?php echo htmlspecialchars($currentLang === 'tr'
                    ? 'Bizimle paylaşın, sorununuzu birlikte çözelim.'
                    : 'Share with us and let’s solve your issue together.'); ?>
            </p>
        </div>

        <div class="complaint-card">
            <?php if ($message): ?>
                <div class="alert <?php echo htmlspecialchars($messageType); ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label for="subject_type"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Dilek / Şikayet / Öneri' : 'Request / Complaint / Suggestion'); ?> *</label>
                    <select id="subject_type" name="subject_type" required>
                        <option value=""><?php echo htmlspecialchars($currentLang === 'tr' ? 'Seçiniz' : 'Select'); ?></option>
                        <option value="Dilek" <?php echo (($_POST['subject_type'] ?? '') === 'Dilek') ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($currentLang === 'tr' ? 'Dilek' : 'Request'); ?>
                        </option>
                        <option value="Şikayet" <?php echo (($_POST['subject_type'] ?? '') === 'Şikayet') ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($currentLang === 'tr' ? 'Şikayet' : 'Complaint'); ?>
                        </option>
                        <option value="Öneri" <?php echo (($_POST['subject_type'] ?? '') === 'Öneri') ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($currentLang === 'tr' ? 'Öneri' : 'Suggestion'); ?>
                        </option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name"><?php echo htmlspecialchars($currentLang === 'tr' ? 'İsim Soyisim' : 'Full Name'); ?> *</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?php echo htmlspecialchars($currentLang === 'tr' ? 'E-posta Adresi' : 'Email Address'); ?> *</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Telefon Numarası' : 'Phone Number'); ?></label>
                        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="message"><?php echo htmlspecialchars($currentLang === 'tr' ? 'Mesajınız' : 'Your Message'); ?> *</label>
                        <textarea id="message" name="message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-btn">
                        <?php echo htmlspecialchars($currentLang === 'tr' ? 'Dilek Şikayet Formunu Gönder' : 'Submit Form'); ?>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>