<?php
$pageTitle = "Kadın Girişimciler";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';
require_once 'config/database.php';

$currentLang = getLanguage();
$pdo = getDBConnection();

// Check if tables exist, create if not
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazines (
            id INT AUTO_INCREMENT PRIMARY KEY,
            issue_number INT NOT NULL,
            title_tr VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            cover_image VARCHAR(500),
            publication_date DATE,
            description_tr TEXT,
            description_en TEXT,
            sort_order INT DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_issue_number (issue_number),
            INDEX idx_status (status),
            INDEX idx_sort_order (sort_order),
            UNIQUE KEY unique_issue_number (issue_number)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazine_pages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            magazine_id INT NOT NULL,
            page_number INT NOT NULL,
            image_url VARCHAR(500) NOT NULL,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_magazine_id (magazine_id),
            INDEX idx_page_number (page_number),
            INDEX idx_sort_order (sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
} catch (PDOException $e) {
    // Tables might already exist, ignore
}

// Fetch magazines from database
try {
    // Add html_path column if not exists
    try {
        $pdo->exec("ALTER TABLE women_entrepreneurs_magazines ADD COLUMN html_path VARCHAR(500) AFTER cover_image");
    } catch (PDOException $e) {
        // Column might already exist, ignore
    }
    
    $stmt = $pdo->query("SELECT * FROM women_entrepreneurs_magazines WHERE status = 'active' ORDER BY issue_number DESC");
    $magazines = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Load pages for each magazine
    foreach ($magazines as &$magazine) {
        $stmt = $pdo->prepare("SELECT * FROM women_entrepreneurs_magazine_pages WHERE magazine_id = ? ORDER BY page_number ASC");
        $stmt->execute([$magazine['id']]);
        $magazine['pages'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $magazines = [];
}
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Kadın Girişimciler' : 'Women Entrepreneurs');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
    <i class="fas fa-users" style="margin-right: 10px;"></i>
    Kadın Girişimciler
</h2>

<p style="margin-bottom: 30px; line-height: 1.8; color: #555;">
    Kahramanmaraş Ticaret ve Sanayi Odası olarak, kadın girişimcilerin iş dünyasında daha aktif rol almalarını desteklemek ve onların başarılarına katkıda bulunmak amacıyla çeşitli programlar ve hizmetler sunmaktayız. Kadın girişimcilerimizin ekonomik hayata katılımını artırmak ve işletmelerini büyütmelerine yardımcı olmak için çalışmalarımızı sürdürmekteyiz.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Kadın Girişimciler İçin Hizmetlerimiz
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Odamız, kadın girişimcilere yönelik aşağıdaki hizmetleri sunmaktadır:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>İş kurma ve geliştirme danışmanlığı</li>
    <li>Eğitim ve seminer programları</li>
    <li>Networking ve işbirliği fırsatları</li>
    <li>Finansman ve destek programları bilgilendirmesi</li>
    <li>Mentorluk ve koçluk hizmetleri</li>
    <li>Ulusal ve uluslararası fuar katılım desteği</li>
    <li>Dijital dönüşüm ve teknoloji kullanımı eğitimleri</li>
    <li>Markalaşma ve pazarlama stratejileri</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Dijital Dergi
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Kadın girişimcilerimizin başarı hikayeleri, haberler ve güncel gelişmeler dijital dergimizde yayınlanmaktadır.
</p>

<div class="digital-magazines" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; margin-top: 30px;">
CONTENT_TR;
                
                // Add magazines dynamically
                if (!empty($magazines)) {
                    foreach ($magazines as $magazine) {
                        $hasHtml = !empty($magazine['html_path']);
                        $contentTr .= '<div class="magazine-card" onclick="openMagazine(' . $magazine['id'] . ', ' . ($hasHtml ? 'true' : 'false') . ')" style="background: white; border: 1px solid #dee2e6; border-radius: 12px; overflow: hidden; cursor: pointer; transition: all 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">';
                        if ($magazine['cover_image']) {
                            $contentTr .= '<img src="' . htmlspecialchars($magazine['cover_image']) . '" alt="' . htmlspecialchars($magazine['title_tr']) . '" style="width: 100%; height: 320px; object-fit: cover;">';
                        } else {
                            $contentTr .= '<div style="width: 100%; height: 320px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">';
                            $contentTr .= '<i class="fas fa-book"></i>';
                            $contentTr .= '</div>';
                        }
                        $contentTr .= '<div style="padding: 20px;">';
                        $contentTr .= '<h4 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">' . htmlspecialchars($magazine['title_tr']) . '</h4>';
                        if ($magazine['publication_date']) {
                            $contentTr .= '<div style="font-size: 14px; color: #666; margin-bottom: 10px;">';
                            $contentTr .= '<i class="fas fa-calendar"></i> ' . date('d.m.Y', strtotime($magazine['publication_date']));
                            $contentTr .= '</div>';
                        }
                        if ($hasHtml) {
                            $contentTr .= '<div style="font-size: 14px; color: #28a745; font-weight: 600; margin-bottom: 5px;">';
                            $contentTr .= '<i class="fas fa-check-circle"></i> İnteraktif Dergi';
                            $contentTr .= '</div>';
                        }
                        $contentTr .= '<div style="font-size: 14px; color: #1a4d7a; font-weight: 600;">';
                        $contentTr .= '<i class="fas fa-file-image"></i> ' . count($magazine['pages'] ?? []) . ' Sayfa';
                        $contentTr .= '</div>';
                        $contentTr .= '</div>';
                        $contentTr .= '</div>';
                    }
                } else {
                    $contentTr .= '<div style="grid-column: 1 / -1; padding: 40px; text-align: center; background: #f8f9fa; border-radius: 12px; color: #666;">';
                    $contentTr .= '<i class="fas fa-book" style="font-size: 48px; margin-bottom: 15px; color: #ccc;"></i>';
                    $contentTr .= '<p>Henüz dijital dergi eklenmemiş.</p>';
                    $contentTr .= '</div>';
                }
                
                $contentTr .= '</div>';

                $contentTr .= <<<CONTENT_TR

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Başarı Hikayeleri
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Bölgemizdeki kadın girişimcilerimizin başarı hikayelerini paylaşarak, diğer kadın girişimcilere ilham vermeyi ve onları cesaretlendirmeyi hedefliyoruz.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Etkinlikler ve Programlar
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Kadın girişimcilerimize yönelik düzenli olarak eğitim programları, seminerler, networking etkinlikleri ve iş geliştirme atölyeleri düzenlemekteyiz.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    İletişim
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Kadın girişimciler ile ilgili sorularınız ve destek talepleriniz için lütfen bizimle iletişime geçiniz.
</p>

<p style="margin-bottom: 0; line-height: 1.8; color: #555;">
    <strong>Telefon:</strong> 0 (344) 235 32 20<br>
    <strong>E-posta:</strong> info@kmtso.org.tr<br>
    <strong>Adres:</strong> İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş
</p>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
    <i class="fas fa-users" style="margin-right: 10px;"></i>
    Women Entrepreneurs
</h2>

<p style="margin-bottom: 30px; line-height: 1.8; color: #555;">
    As Kahramanmaraş Chamber of Commerce and Industry, we offer various programs and services to support women entrepreneurs in taking a more active role in the business world and contribute to their success. We continue our work to increase the participation of our women entrepreneurs in economic life and help them grow their businesses.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Our Services for Women Entrepreneurs
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Our chamber offers the following services for women entrepreneurs:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>Business establishment and development consultancy</li>
    <li>Training and seminar programs</li>
    <li>Networking and collaboration opportunities</li>
    <li>Information on financing and support programs</li>
    <li>Mentoring and coaching services</li>
    <li>National and international fair participation support</li>
    <li>Digital transformation and technology use training</li>
    <li>Branding and marketing strategies</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Digital Magazine
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Success stories, news and current developments of our women entrepreneurs are published in our digital magazine.
</p>

<div class="digital-magazines" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; margin-top: 30px;">
CONTENT_EN;
                
                // Add magazines dynamically (English)
                if (!empty($magazines)) {
                    foreach ($magazines as $magazine) {
                        $hasHtml = !empty($magazine['html_path']);
                        $contentEn .= '<div class="magazine-card" onclick="openMagazine(' . $magazine['id'] . ', ' . ($hasHtml ? 'true' : 'false') . ')" style="background: white; border: 1px solid #dee2e6; border-radius: 12px; overflow: hidden; cursor: pointer; transition: all 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">';
                        if ($magazine['cover_image']) {
                            $contentEn .= '<img src="' . htmlspecialchars($magazine['cover_image']) . '" alt="' . htmlspecialchars($magazine['title_en']) . '" style="width: 100%; height: 320px; object-fit: cover;">';
                        } else {
                            $contentEn .= '<div style="width: 100%; height: 320px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">';
                            $contentEn .= '<i class="fas fa-book"></i>';
                            $contentEn .= '</div>';
                        }
                        $contentEn .= '<div style="padding: 20px;">';
                        $contentEn .= '<h4 style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 10px;">' . htmlspecialchars($magazine['title_en']) . '</h4>';
                        if ($magazine['publication_date']) {
                            $contentEn .= '<div style="font-size: 14px; color: #666; margin-bottom: 10px;">';
                            $contentEn .= '<i class="fas fa-calendar"></i> ' . date('d.m.Y', strtotime($magazine['publication_date']));
                            $contentEn .= '</div>';
                        }
                        if ($hasHtml) {
                            $contentEn .= '<div style="font-size: 14px; color: #28a745; font-weight: 600; margin-bottom: 5px;">';
                            $contentEn .= '<i class="fas fa-check-circle"></i> Interactive Magazine';
                            $contentEn .= '</div>';
                        }
                        $contentEn .= '<div style="font-size: 14px; color: #1a4d7a; font-weight: 600;">';
                        $contentEn .= '<i class="fas fa-file-image"></i> ' . count($magazine['pages'] ?? []) . ' Pages';
                        $contentEn .= '</div>';
                        $contentEn .= '</div>';
                        $contentEn .= '</div>';
                    }
                } else {
                    $contentEn .= '<div style="grid-column: 1 / -1; padding: 40px; text-align: center; background: #f8f9fa; border-radius: 12px; color: #666;">';
                    $contentEn .= '<i class="fas fa-book" style="font-size: 48px; margin-bottom: 15px; color: #ccc;"></i>';
                    $contentEn .= '<p>No digital magazines have been added yet.</p>';
                    $contentEn .= '</div>';
                }
                
                $contentEn .= '</div>';

                $contentEn .= <<<CONTENT_EN

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Success Stories
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    We aim to inspire and encourage other women entrepreneurs by sharing the success stories of women entrepreneurs in our region.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Events and Programs
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    We regularly organize training programs, seminars, networking events and business development workshops for our women entrepreneurs.
</p>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Contact
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Please contact us for questions and support requests regarding women entrepreneurs.
</p>

<p style="margin-bottom: 0; line-height: 1.8; color: #555;">
    <strong>Phone:</strong> 0 (344) 235 32 20<br>
    <strong>Email:</strong> info@kmtso.org.tr<br>
    <strong>Address:</strong> İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş
</p>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <!-- Magazine Viewer Modal -->
    <div id="magazineViewer" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 10000; overflow-y: auto;">
        <div style="position: relative; max-width: 1200px; margin: 0 auto; padding: 20px;">
            <button onclick="closeMagazineViewer()" style="position: fixed; top: 20px; right: 20px; background: rgba(255,255,255,0.2); color: white; border: 2px solid white; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 24px; z-index: 10001;">
                <i class="fas fa-times"></i>
            </button>
            <div id="magazineViewerContent" style="display: flex; flex-direction: column; align-items: center; gap: 20px; padding: 40px 0;">
                <!-- Pages will be loaded here -->
            </div>
            <div style="position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.7); padding: 15px 30px; border-radius: 30px; display: flex; gap: 20px; align-items: center; z-index: 10001;">
                <button onclick="previousPage()" class="btn btn-light" style="padding: 10px 20px;">
                    <i class="fas fa-chevron-left"></i> Önceki
                </button>
                <span id="pageIndicator" style="color: white; font-weight: 600; min-width: 100px; text-align: center;">1 / 1</span>
                <button onclick="nextPage()" class="btn btn-light" style="padding: 10px 20px;">
                    Sonraki <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    <style>
        .magazine-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2) !important;
        }
        
        #magazineViewer img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .digital-magazines {
                grid-template-columns: 1fr !important;
            }
            
            .magazine-card {
                max-width: 100%;
            }
        }
    </style>

    <script>
        const magazinesData = <?php echo json_encode($magazines); ?>;
        let currentMagazine = null;
        let currentPageIndex = 0;
        
        function openMagazine(magazineId, hasHtml = false) {
            currentMagazine = magazinesData.find(m => m.id == magazineId);
            if (!currentMagazine) {
                alert('Dergi bulunamadı.');
                return;
            }
            
            // If HTML path exists, open in new window/fullscreen
            if (hasHtml && currentMagazine.html_path) {
                // Open in new window with fullscreen-like experience
                const width = window.screen.width;
                const height = window.screen.height;
                const left = 0;
                const top = 0;
                
                const newWindow = window.open(
                    currentMagazine.html_path,
                    'magazine_' + magazineId,
                    `width=${width},height=${height},left=${left},top=${top},toolbar=no,menubar=no,scrollbars=yes,resizable=yes,location=no,status=no`
                );
                
                if (newWindow) {
                    newWindow.focus();
                } else {
                    // If popup blocked, open in iframe modal
                    openMagazineInModal();
                }
            } else if (currentMagazine.pages && currentMagazine.pages.length > 0) {
                // Use image viewer
                currentPageIndex = 0;
                displayMagazine();
                document.getElementById('magazineViewer').style.display = 'block';
                document.body.style.overflow = 'hidden';
            } else {
                alert('Bu dergide henüz içerik bulunmamaktadır.');
            }
        }
        
        function openMagazineInModal() {
            if (!currentMagazine || !currentMagazine.html_path) return;
            
            const viewer = document.getElementById('magazineViewer');
            const content = document.getElementById('magazineViewerContent');
            
            content.innerHTML = '<iframe src="' + currentMagazine.html_path + '" style="width: 100%; height: 90vh; border: none; border-radius: 8px;"></iframe>';
            viewer.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        
        function closeMagazineViewer() {
            document.getElementById('magazineViewer').style.display = 'none';
            document.body.style.overflow = 'auto';
            currentMagazine = null;
            currentPageIndex = 0;
        }
        
        function displayMagazine() {
            const content = document.getElementById('magazineViewerContent');
            const indicator = document.getElementById('pageIndicator');
            
            content.innerHTML = '';
            
            if (currentMagazine && currentMagazine.pages) {
                currentMagazine.pages.forEach((page, index) => {
                    const img = document.createElement('img');
                    img.src = page.image_url;
                    img.alt = 'Sayfa ' + page.page_number;
                    img.style.display = index === currentPageIndex ? 'block' : 'none';
                    img.id = 'magazine-page-' + index;
                    content.appendChild(img);
                });
                
                indicator.textContent = (currentPageIndex + 1) + ' / ' + currentMagazine.pages.length;
            }
        }
        
        function nextPage() {
            if (currentMagazine && currentMagazine.pages) {
                if (currentPageIndex < currentMagazine.pages.length - 1) {
                    document.getElementById('magazine-page-' + currentPageIndex).style.display = 'none';
                    currentPageIndex++;
                    document.getElementById('magazine-page-' + currentPageIndex).style.display = 'block';
                    document.getElementById('pageIndicator').textContent = (currentPageIndex + 1) + ' / ' + currentMagazine.pages.length;
                    
                    // Scroll to top of page
                    document.getElementById('magazine-page-' + currentPageIndex).scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }
        
        function previousPage() {
            if (currentMagazine && currentMagazine.pages) {
                if (currentPageIndex > 0) {
                    document.getElementById('magazine-page-' + currentPageIndex).style.display = 'none';
                    currentPageIndex--;
                    document.getElementById('magazine-page-' + currentPageIndex).style.display = 'block';
                    document.getElementById('pageIndicator').textContent = (currentPageIndex + 1) + ' / ' + currentMagazine.pages.length;
                    
                    // Scroll to top of page
                    document.getElementById('magazine-page-' + currentPageIndex).scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }
        
        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (document.getElementById('magazineViewer').style.display === 'block') {
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    nextPage();
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    previousPage();
                } else if (e.key === 'Escape') {
                    closeMagazineViewer();
                }
            }
        });
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
