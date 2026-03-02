<?php
$pageTitle = "Eski Başkanlarımız";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';

$currentLang = getLanguage();

// Veritabanından eski başkanları çek
require_once 'config/database.php';
$pdo = getDBConnection();

// Check if table exists, if not create it
try {
    $pdo->query("SELECT 1 FROM former_presidents LIMIT 1");
} catch (PDOException $e) {
    // Table doesn't exist, create it
    $createTableSQL = "
    CREATE TABLE IF NOT EXISTS former_presidents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name_tr VARCHAR(100) NOT NULL,
        name_en VARCHAR(100) NOT NULL,
        position_tr VARCHAR(100) DEFAULT 'Yönetim Kurulu Başkanı',
        position_en VARCHAR(100) DEFAULT 'Board of Directors President',
        period_tr VARCHAR(100) NOT NULL,
        period_en VARCHAR(100) NOT NULL,
        image_url VARCHAR(255) DEFAULT NULL,
        sort_order INT DEFAULT 0,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $pdo->exec($createTableSQL);
    
    // Insert default data (only if table is empty)
    $checkStmt = $pdo->query("SELECT COUNT(*) as count FROM former_presidents");
    $count = $checkStmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($count == 0) {
        $insertSQL = "
        INSERT INTO former_presidents (name_tr, name_en, position_tr, position_en, period_tr, period_en, sort_order, status) VALUES
        ('Şahin BALCIOĞLU', 'Şahin BALCIOĞLU', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2020-2022', '2020-2022', 1, 'active'),
        ('Serdar ZABUN', 'Serdar ZABUN', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2016-2020', '2016-2020', 2, 'active'),
        ('Kemal KARAKÜÇÜK', 'Kemal KARAKÜÇÜK', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '2011-2013 / 2013-2016', '2011-2013 / 2013-2016', 3, 'active'),
        ('Mehmet BALDUK', 'Mehmet BALDUK', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1995-1999 / 1999-2005 / 2005-2009 / 2009-2011', '1995-1999 / 1999-2005 / 2005-2009 / 2009-2011', 4, 'active'),
        ('Ahmet EVLİYA', 'Ahmet EVLİYA', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1981-1984 / 1987-1992 / 1992-1995', '1981-1984 / 1987-1992 / 1992-1995', 5, 'active'),
        ('Yılmaz TEMİZKAN', 'Yılmaz TEMİZKAN', 'Yönetim Kurulu Başkanı', 'Board of Directors President', '1984-1987', '1984-1987', 6, 'active');
        ";
        $pdo->exec($insertSQL);
    }
}

$stmt = $pdo->prepare("
    SELECT id, name_tr, name_en, position_tr, position_en, period_tr, period_en, image_url, sort_order
    FROM former_presidents 
    WHERE status = 'active' 
    ORDER BY sort_order ASC, id DESC
");
$stmt->execute();
$formerPresidents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Eğer veritabanında veri yoksa, fallback olarak boş array kullan
if (empty($formerPresidents)) {
    $formerPresidents = [];
}
?>

<style>
.former-presidents-section {
    padding: 80px 0;
    min-height: 60vh;
    background: #f8f9fa;
}

.former-presidents-header {
    text-align: center;
    margin-bottom: 50px;
}

.former-presidents-header h1 {
    font-size: 42px;
    color: var(--primary-color);
    margin-bottom: 15px;
    font-weight: 800;
}

.former-presidents-header p {
    font-size: 16px;
    color: var(--text-light);
    max-width: 600px;
    margin: 0 auto;
}

.former-presidents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.president-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.president-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.president-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

.president-card:hover::before {
    transform: scaleX(1);
}

.president-card-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.president-image {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 36px;
    font-weight: 700;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(26, 77, 122, 0.3);
}

.president-info {
    flex: 1;
}

.president-name {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 5px;
}

.president-position {
    font-size: 14px;
    color: var(--text-light);
    font-weight: 500;
}

.president-period {
    background: linear-gradient(135deg, rgba(26, 77, 122, 0.05), rgba(26, 77, 122, 0.1));
    padding: 12px 16px;
    border-radius: 8px;
    margin-top: 15px;
}

.president-period-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin-bottom: 5px;
    font-weight: 600;
}

.president-period-value {
    font-size: 14px;
    color: var(--primary-color);
    font-weight: 600;
}

@media (max-width: 768px) {
    .former-presidents-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .former-presidents-header h1 {
        font-size: 32px;
    }
    
    .president-card {
        padding: 20px;
    }
}
</style>

<!-- Page Content -->
<section class="former-presidents-section">
    <div class="container">
        <div class="former-presidents-header">
            <h1>
                <?php 
                echo htmlspecialchars($currentLang === 'tr' ? 'Eski Başkanlarımız' : 'Former Presidents');
                ?>
            </h1>
            <p>
                <?php 
                echo htmlspecialchars($currentLang === 'tr' 
                    ? 'Kahramanmaraş Ticaret ve Sanayi Odası\'nın geçmiş dönem başkanları' 
                    : 'Former presidents of Kahramanmaraş Chamber of Commerce and Industry');
                ?>
            </p>
        </div>
        
        <div class="former-presidents-grid">
            <?php foreach ($formerPresidents as $president): ?>
                <div class="president-card">
                    <div class="president-card-header">
                        <div class="president-image">
                            <?php 
                            if (!empty($president['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($president['image_url']); ?>" alt="<?php echo htmlspecialchars($currentLang === 'tr' ? $president['name_tr'] : $president['name_en']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            <?php else:
                                $nameToUse = $currentLang === 'tr' ? $president['name_tr'] : $president['name_en'];
                                $initials = '';
                                $nameParts = explode(' ', $nameToUse);
                                if (count($nameParts) >= 2) {
                                    $initials = mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[1], 0, 1);
                                } else {
                                    $initials = mb_substr($nameToUse, 0, 2);
                                }
                                echo htmlspecialchars(strtoupper($initials));
                            endif;
                            ?>
                        </div>
                        <div class="president-info">
                            <div class="president-name">
                                <?php echo htmlspecialchars($currentLang === 'tr' ? $president['name_tr'] : $president['name_en']); ?>
                            </div>
                            <div class="president-position">
                                <?php echo htmlspecialchars($currentLang === 'tr' ? $president['position_tr'] : $president['position_en']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="president-period">
                        <div class="president-period-label">
                            <?php echo htmlspecialchars($currentLang === 'tr' ? 'Görev Süresi' : 'Term'); ?>
                        </div>
                        <div class="president-period-value">
                            <?php echo htmlspecialchars($currentLang === 'tr' ? $president['period_tr'] : $president['period_en']); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>
