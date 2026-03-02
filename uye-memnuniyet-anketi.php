<?php
$pageTitle = "Üye Memnuniyet Anketi";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';

$currentLang = getLanguage();
$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_survey'])) {
    require_once 'config/database.php';
    $pdo = getDBConnection();
    
    try {
        // Create table if not exists
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS member_satisfaction_surveys (
                id INT AUTO_INCREMENT PRIMARY KEY,
                member_name VARCHAR(255) NOT NULL,
                company_name VARCHAR(255),
                email VARCHAR(255),
                phone VARCHAR(50),
                service_quality INT NOT NULL,
                staff_courtesy INT NOT NULL,
                response_time INT NOT NULL,
                information_access INT NOT NULL,
                overall_satisfaction INT NOT NULL,
                suggestions TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        
        $stmt = $pdo->prepare("
            INSERT INTO member_satisfaction_surveys 
            (member_name, company_name, email, phone, service_quality, staff_courtesy, response_time, information_access, overall_satisfaction, suggestions)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $_POST['member_name'] ?? '',
            $_POST['company_name'] ?? '',
            $_POST['email'] ?? '',
            $_POST['phone'] ?? '',
            intval($_POST['service_quality'] ?? 0),
            intval($_POST['staff_courtesy'] ?? 0),
            intval($_POST['response_time'] ?? 0),
            intval($_POST['information_access'] ?? 0),
            intval($_POST['overall_satisfaction'] ?? 0),
            $_POST['suggestions'] ?? ''
        ]);
        
        $message = $currentLang === 'tr' 
            ? 'Anketiniz başarıyla gönderildi. Değerli görüşleriniz için teşekkür ederiz!'
            : 'Your survey has been successfully submitted. Thank you for your valuable feedback!';
        $messageType = 'success';
        
        // Clear POST data
        $_POST = [];
    } catch (PDOException $e) {
        $message = $currentLang === 'tr' 
            ? 'Bir hata oluştu. Lütfen tekrar deneyin.'
            : 'An error occurred. Please try again.';
        $messageType = 'error';
    }
}
?>

<style>
.survey-page {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 70vh;
}

.survey-container {
    max-width: 900px;
    margin: 0 auto;
}

.survey-header {
    text-align: center;
    margin-bottom: 50px;
}

.survey-header h1 {
    font-size: 42px;
    color: var(--primary-color);
    font-weight: 800;
    margin-bottom: 15px;
}

.survey-header p {
    font-size: 18px;
    color: #666;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.8;
}

.survey-form-card {
    background: white;
    padding: 50px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid #f0f0f0;
}

.form-section:last-child {
    border-bottom: none;
}

.section-title {
    font-size: 24px;
    color: var(--primary-color);
    margin-bottom: 25px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-title i {
    font-size: 28px;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
    font-size: 15px;
}

.form-group label .required {
    color: #dc3545;
    margin-left: 3px;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="tel"],
.form-group textarea {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 15px;
    transition: all 0.3s;
    font-family: inherit;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(26, 77, 122, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.rating-group {
    margin-bottom: 30px;
}

.rating-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    font-weight: 600;
    color: #333;
}

.rating-label .required {
    color: #dc3545;
}

.rating-options {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.rating-option {
    flex: 1;
    min-width: 100px;
    position: relative;
}

.rating-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.rating-option label {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 15px 10px;
    background: #f8f9fa;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
    text-align: center;
    font-weight: 600;
    color: #666;
    font-size: 14px;
}

.rating-option label .rating-value {
    font-size: 24px;
    margin-bottom: 5px;
    color: var(--primary-color);
}

.rating-option label .rating-text {
    font-size: 12px;
}

.rating-option input[type="radio"]:checked + label {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(26, 77, 122, 0.3);
}

.rating-option input[type="radio"]:checked + label .rating-value {
    color: white;
}

.rating-option label:hover {
    border-color: var(--primary-color);
    background: #e7f3ff;
}

.submit-section {
    text-align: center;
    margin-top: 40px;
    padding-top: 30px;
    border-top: 2px solid #f0f0f0;
}

.submit-btn {
    background: var(--gradient-primary);
    color: white;
    padding: 18px 50px;
    border: none;
    border-radius: 12px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(26, 77, 122, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 12px;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(26, 77, 122, 0.4);
}

.submit-btn:active {
    transform: translateY(0);
}

.alert {
    padding: 20px 25px;
    border-radius: 12px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 15px;
    font-weight: 600;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 2px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 2px solid #f5c6cb;
}

.info-box {
    background: #e7f3ff;
    border-left: 5px solid var(--primary-color);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.info-box p {
    margin: 0;
    color: #555;
    line-height: 1.8;
}

@media (max-width: 768px) {
    .survey-form-card {
        padding: 30px 20px;
    }
    
    .rating-options {
        flex-direction: column;
    }
    
    .rating-option {
        width: 100%;
    }
    
    .rating-option label {
        flex-direction: row;
        justify-content: space-between;
        text-align: left;
    }
    
    .rating-option label .rating-value {
        margin-bottom: 0;
        margin-right: 15px;
    }
}
</style>

    <!-- Page Content -->
    <section class="survey-page">
        <div class="container">
            <div class="survey-container">
                <div class="survey-header">
                    <h1>
                        <?php 
                        echo htmlspecialchars($currentLang === 'tr' ? 'Üye Memnuniyet Anketi' : 'Member Satisfaction Survey');
                        ?>
                    </h1>
                    <p>
                        <?php 
                        echo $currentLang === 'tr' 
                            ? 'Değerli üyelerimiz, hizmetlerimizi sürekli iyileştirmek için görüşlerinize ihtiyacımız var. Lütfen aşağıdaki anketi doldurarak bizimle paylaşın.'
                            : 'Dear members, we need your feedback to continuously improve our services. Please fill out the survey below and share it with us.';
                        ?>
                    </p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <div class="info-box">
                    <p>
                        <i class="fas fa-info-circle" style="color: var(--primary-color); margin-right: 8px;"></i>
                        <?php 
                        echo $currentLang === 'tr' 
                            ? 'Bu anket tamamen anonimdir. Kişisel bilgileriniz gizli tutulacaktır ve sadece hizmet kalitesini artırmak amacıyla kullanılacaktır.'
                            : 'This survey is completely anonymous. Your personal information will be kept confidential and will only be used to improve service quality.';
                        ?>
                    </p>
                </div>
                
                <form method="POST" class="survey-form-card" id="satisfactionSurvey">
                    <input type="hidden" name="submit_survey" value="1">
                    
                    <!-- Kişisel Bilgiler -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-user"></i>
                            <?php echo $currentLang === 'tr' ? 'Kişisel Bilgiler' : 'Personal Information'; ?>
                        </h2>
                        
                        <div class="form-group">
                            <label>
                                <?php echo $currentLang === 'tr' ? 'Ad Soyad' : 'Full Name'; ?>
                                <span class="required">*</span>
                            </label>
                            <input type="text" name="member_name" required 
                                   value="<?php echo htmlspecialchars($_POST['member_name'] ?? ''); ?>"
                                   placeholder="<?php echo $currentLang === 'tr' ? 'Adınız ve soyadınız' : 'Your name and surname'; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <?php echo $currentLang === 'tr' ? 'Firma/Şirket Adı' : 'Company Name'; ?>
                            </label>
                            <input type="text" name="company_name" 
                                   value="<?php echo htmlspecialchars($_POST['company_name'] ?? ''); ?>"
                                   placeholder="<?php echo $currentLang === 'tr' ? 'Firma veya şirket adınız (opsiyonel)' : 'Your company name (optional)'; ?>">
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>
                                    <?php echo $currentLang === 'tr' ? 'E-posta' : 'Email'; ?>
                                </label>
                                <input type="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                       placeholder="email@example.com">
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    <?php echo $currentLang === 'tr' ? 'Telefon' : 'Phone'; ?>
                                </label>
                                <input type="tel" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                       placeholder="<?php echo $currentLang === 'tr' ? '05XX XXX XX XX' : '05XX XXX XX XX'; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Değerlendirme Soruları -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-star"></i>
                            <?php echo $currentLang === 'tr' ? 'Hizmet Değerlendirmesi' : 'Service Evaluation'; ?>
                        </h2>
                        
                        <p style="color: #666; margin-bottom: 30px; font-size: 14px;">
                            <?php 
                            echo $currentLang === 'tr' 
                                ? 'Lütfen aşağıdaki kriterleri 1 (Çok Kötü) ile 5 (Mükemmel) arasında değerlendirin:'
                                : 'Please rate the following criteria from 1 (Very Poor) to 5 (Excellent):';
                            ?>
                        </p>
                        
                        <!-- Hizmet Kalitesi -->
                        <div class="rating-group">
                            <div class="rating-label">
                                <span>
                                    <?php echo $currentLang === 'tr' ? 'Hizmet Kalitesi' : 'Service Quality'; ?>
                                    <span class="required">*</span>
                                </span>
                            </div>
                            <div class="rating-options">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-option">
                                        <input type="radio" name="service_quality" value="<?php echo $i; ?>" id="sq_<?php echo $i; ?>" required>
                                        <label for="sq_<?php echo $i; ?>">
                                            <span class="rating-value"><?php echo $i; ?></span>
                                            <span class="rating-text">
                                                <?php 
                                                if ($currentLang === 'tr') {
                                                    echo $i === 1 ? 'Çok Kötü' : ($i === 2 ? 'Kötü' : ($i === 3 ? 'Orta' : ($i === 4 ? 'İyi' : 'Mükemmel')));
                                                } else {
                                                    echo $i === 1 ? 'Very Poor' : ($i === 2 ? 'Poor' : ($i === 3 ? 'Average' : ($i === 4 ? 'Good' : 'Excellent')));
                                                }
                                                ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <!-- Personel Nezaketi -->
                        <div class="rating-group">
                            <div class="rating-label">
                                <span>
                                    <?php echo $currentLang === 'tr' ? 'Personel Nezaketi ve Yardımseverliği' : 'Staff Courtesy and Helpfulness'; ?>
                                    <span class="required">*</span>
                                </span>
                            </div>
                            <div class="rating-options">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-option">
                                        <input type="radio" name="staff_courtesy" value="<?php echo $i; ?>" id="sc_<?php echo $i; ?>" required>
                                        <label for="sc_<?php echo $i; ?>">
                                            <span class="rating-value"><?php echo $i; ?></span>
                                            <span class="rating-text">
                                                <?php 
                                                if ($currentLang === 'tr') {
                                                    echo $i === 1 ? 'Çok Kötü' : ($i === 2 ? 'Kötü' : ($i === 3 ? 'Orta' : ($i === 4 ? 'İyi' : 'Mükemmel')));
                                                } else {
                                                    echo $i === 1 ? 'Very Poor' : ($i === 2 ? 'Poor' : ($i === 3 ? 'Average' : ($i === 4 ? 'Good' : 'Excellent')));
                                                }
                                                ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <!-- Yanıt Süresi -->
                        <div class="rating-group">
                            <div class="rating-label">
                                <span>
                                    <?php echo $currentLang === 'tr' ? 'Yanıt ve İşlem Süresi' : 'Response and Processing Time'; ?>
                                    <span class="required">*</span>
                                </span>
                            </div>
                            <div class="rating-options">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-option">
                                        <input type="radio" name="response_time" value="<?php echo $i; ?>" id="rt_<?php echo $i; ?>" required>
                                        <label for="rt_<?php echo $i; ?>">
                                            <span class="rating-value"><?php echo $i; ?></span>
                                            <span class="rating-text">
                                                <?php 
                                                if ($currentLang === 'tr') {
                                                    echo $i === 1 ? 'Çok Kötü' : ($i === 2 ? 'Kötü' : ($i === 3 ? 'Orta' : ($i === 4 ? 'İyi' : 'Mükemmel')));
                                                } else {
                                                    echo $i === 1 ? 'Very Poor' : ($i === 2 ? 'Poor' : ($i === 3 ? 'Average' : ($i === 4 ? 'Good' : 'Excellent')));
                                                }
                                                ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <!-- Bilgi Erişimi -->
                        <div class="rating-group">
                            <div class="rating-label">
                                <span>
                                    <?php echo $currentLang === 'tr' ? 'Bilgi ve Duyuru Erişimi' : 'Information and Announcement Access'; ?>
                                    <span class="required">*</span>
                                </span>
                            </div>
                            <div class="rating-options">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-option">
                                        <input type="radio" name="information_access" value="<?php echo $i; ?>" id="ia_<?php echo $i; ?>" required>
                                        <label for="ia_<?php echo $i; ?>">
                                            <span class="rating-value"><?php echo $i; ?></span>
                                            <span class="rating-text">
                                                <?php 
                                                if ($currentLang === 'tr') {
                                                    echo $i === 1 ? 'Çok Kötü' : ($i === 2 ? 'Kötü' : ($i === 3 ? 'Orta' : ($i === 4 ? 'İyi' : 'Mükemmel')));
                                                } else {
                                                    echo $i === 1 ? 'Very Poor' : ($i === 2 ? 'Poor' : ($i === 3 ? 'Average' : ($i === 4 ? 'Good' : 'Excellent')));
                                                }
                                                ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <!-- Genel Memnuniyet -->
                        <div class="rating-group">
                            <div class="rating-label">
                                <span>
                                    <?php echo $currentLang === 'tr' ? 'Genel Memnuniyet' : 'Overall Satisfaction'; ?>
                                    <span class="required">*</span>
                                </span>
                            </div>
                            <div class="rating-options">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-option">
                                        <input type="radio" name="overall_satisfaction" value="<?php echo $i; ?>" id="os_<?php echo $i; ?>" required>
                                        <label for="os_<?php echo $i; ?>">
                                            <span class="rating-value"><?php echo $i; ?></span>
                                            <span class="rating-text">
                                                <?php 
                                                if ($currentLang === 'tr') {
                                                    echo $i === 1 ? 'Çok Kötü' : ($i === 2 ? 'Kötü' : ($i === 3 ? 'Orta' : ($i === 4 ? 'İyi' : 'Mükemmel')));
                                                } else {
                                                    echo $i === 1 ? 'Very Poor' : ($i === 2 ? 'Poor' : ($i === 3 ? 'Average' : ($i === 4 ? 'Good' : 'Excellent')));
                                                }
                                                ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Öneriler ve Görüşler -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-comments"></i>
                            <?php echo $currentLang === 'tr' ? 'Öneriler ve Görüşler' : 'Suggestions and Comments'; ?>
                        </h2>
                        
                        <div class="form-group">
                            <label>
                                <?php echo $currentLang === 'tr' ? 'Görüş, Öneri ve Şikayetleriniz' : 'Your Opinions, Suggestions and Complaints'; ?>
                            </label>
                            <textarea name="suggestions" 
                                      placeholder="<?php echo $currentLang === 'tr' ? 'Lütfen görüş, öneri veya şikayetlerinizi buraya yazın...' : 'Please write your opinions, suggestions or complaints here...'; ?>"><?php echo htmlspecialchars($_POST['suggestions'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="submit-section">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i>
                            <?php echo $currentLang === 'tr' ? 'Anketi Gönder' : 'Submit Survey'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
    // Form validation and enhancement
    document.getElementById('satisfactionSurvey').addEventListener('submit', function(e) {
        // Check if all required ratings are selected
        const requiredRatings = ['service_quality', 'staff_courtesy', 'response_time', 'information_access', 'overall_satisfaction'];
        let allSelected = true;
        
        requiredRatings.forEach(function(name) {
            const selected = document.querySelector('input[name="' + name + '"]:checked');
            if (!selected) {
                allSelected = false;
            }
        });
        
        if (!allSelected) {
            e.preventDefault();
            alert('<?php echo $currentLang === 'tr' ? 'Lütfen tüm değerlendirme sorularını cevaplayın.' : 'Please answer all evaluation questions.'; ?>');
            return false;
        }
    });
    
    // Add visual feedback on rating selection
    document.querySelectorAll('.rating-option input[type="radio"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            // Remove active class from siblings
            const siblings = this.closest('.rating-options').querySelectorAll('.rating-option');
            siblings.forEach(function(sibling) {
                sibling.classList.remove('selected');
            });
            // Add active class to selected
            this.closest('.rating-option').classList.add('selected');
        });
    });
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>

