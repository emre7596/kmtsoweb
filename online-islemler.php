<?php
$pageTitle = "Online İşlemler";
require_once 'config/translations.php';
$currentLang = getLanguage();

$pageHeroTitle = $currentLang === 'tr' ? 'Online İşlemler' : 'Online Services';
$pageHeroBreadcrumb = [
    ['label' => $pageHeroTitle]
];

$contentTr = <<<'CONTENT_TR'
<div class="online-intro">
    <h2>Hızlı İşlemler</h2>
    <p>
        Online işlem sistemine hızlı erişim sağlayan işlemler aşağıda listelenmiştir.
        İstediğiniz butonları yönetim panelinden ekleyip çıkarabilirsiniz.
    </p>
</div>

<div class="online-grid">
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-user-plus"></i></div>
        <h3>Online İşlem Sistemine Kayıt</h3>
        <p>Online işlem sistemine kayıt oluşturun.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-right-to-bracket"></i></div>
        <h3>Online İşlem Giriş Sistemi</h3>
        <p>Online işlem sistemine giriş yapın.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-receipt"></i></div>
        <h3>Aidat Sorgulama / Ödeme</h3>
        <p>Aidatınızı sorgulayın ve ödeyin.</p>
    </a>
    <a class="online-card" href="uye-sorgulama.php">
        <div class="online-icon"><i class="fas fa-id-card"></i></div>
        <h3>Üye Bilgileri Sorgulama</h3>
        <p>Üyelik bilgilerinizi görüntüleyin.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-file-lines"></i></div>
        <h3>Online TSM Evrak İşlemleri</h3>
        <p>Evrak işlemlerini online yönetin.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-pen-to-square"></i></div>
        <h3>Bilgi Güncelleme Formu</h3>
        <p>Üye bilgilerinizi güncelleyin.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-code-branch"></i></div>
        <h3>Nace Kodu Değişikliği</h3>
        <p>NACE kodu değişiklik başvurusu yapın.</p>
    </a>
</div>

<div class="online-help">
    <div>
        <h3>Yardım mı gerekiyor?</h3>
        <p>İşlemler sırasında destek için bizimle iletişime geçebilirsiniz.</p>
    </div>
    <a class="online-btn" href="iletisim-bilgileri.php">İletişim Bilgileri</a>
</div>
CONTENT_TR;

$contentEn = <<<'CONTENT_EN'
<div class="online-intro">
    <h2>Quick Transactions</h2>
    <p>
        The most used online services are listed below. You can add or remove buttons from the admin panel.
    </p>
</div>

<div class="online-grid">
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-user-plus"></i></div>
        <h3>Online System Registration</h3>
        <p>Create a registration for the online system.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-right-to-bracket"></i></div>
        <h3>Online System Login</h3>
        <p>Log in to the online system.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-receipt"></i></div>
        <h3>Fee Inquiry / Payment</h3>
        <p>Check and pay your membership fees.</p>
    </a>
    <a class="online-card" href="uye-sorgulama.php">
        <div class="online-icon"><i class="fas fa-id-card"></i></div>
        <h3>Member Information Inquiry</h3>
        <p>View your membership details.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-file-lines"></i></div>
        <h3>Online TSM Document Services</h3>
        <p>Manage your documents online.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-pen-to-square"></i></div>
        <h3>Information Update Form</h3>
        <p>Update your member information.</p>
    </a>
    <a class="online-card" href="#">
        <div class="online-icon"><i class="fas fa-code-branch"></i></div>
        <h3>NACE Code Change</h3>
        <p>Apply for NACE code changes.</p>
    </a>
</div>

<div class="online-help">
    <div>
        <h3>Need Help?</h3>
        <p>Contact us for support during your online transactions.</p>
    </div>
    <a class="online-btn" href="iletisim-bilgileri.php">Contact Information</a>
</div>
CONTENT_EN;

$activeContent = $currentLang === 'tr' ? $contentTr : $contentEn;

include 'includes/page-header.php';
include 'includes/header.php';
?>

<style>
    .online-page {
        padding: 80px 0;
        background: #f8f9fb;
        min-height: 60vh;
    }
    .online-intro {
        text-align: center;
        margin-bottom: 32px;
    }
    .online-intro h2 {
        font-size: 32px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    .online-intro p {
        color: #5f6b7a;
        font-size: 16px;
        line-height: 1.7;
        max-width: 820px;
        margin: 0 auto;
    }
    .online-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
    }
    .online-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        text-decoration: none;
        color: inherit;
        box-shadow: var(--shadow-sm);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        display: block;
        position: relative;
        overflow: hidden;
        animation: cardIn 0.5s ease both;
    }
    .online-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-md);
        border-color: rgba(26, 77, 122, 0.3);
    }
    .online-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(26, 77, 122, 0.12);
        color: var(--primary-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        font-size: 18px;
        transition: transform 0.25s ease, background 0.25s ease;
    }
    .online-card:hover .online-icon {
        transform: scale(1.08) rotate(-2deg);
        background: rgba(26, 77, 122, 0.18);
    }
    .online-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(26, 77, 122, 0.08), transparent 55%);
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .online-card:hover::after {
        opacity: 1;
    }
    .online-card h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 6px;
    }
    .online-card p {
        color: #6b7280;
        font-size: 13px;
        line-height: 1.6;
    }
    .online-help {
        margin-top: 32px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: var(--shadow-sm);
    }
    .online-help h3 {
        margin: 0 0 6px;
        font-size: 18px;
        color: #111827;
    }
    .online-help p {
        margin: 0;
        color: #6b7280;
    }
    .online-btn {
        background: var(--primary-color);
        color: #fff;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
    }
    @keyframes cardIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .online-grid .online-card:nth-child(1) { animation-delay: 0.02s; }
    .online-grid .online-card:nth-child(2) { animation-delay: 0.06s; }
    .online-grid .online-card:nth-child(3) { animation-delay: 0.1s; }
    .online-grid .online-card:nth-child(4) { animation-delay: 0.14s; }
    .online-grid .online-card:nth-child(5) { animation-delay: 0.18s; }
    .online-grid .online-card:nth-child(6) { animation-delay: 0.22s; }
    .online-grid .online-card:nth-child(7) { animation-delay: 0.26s; }
    @media (max-width: 768px) {
        .online-help {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<section class="online-page">
    <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Online İşlemler' : 'Online İşlemler');
                ?>
            </h1>
            

        <div class="document-card">
            <!-- ADMIN_CONTENT_START -->
<div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<div class="online-intro">
<h2>Hızlı İşlemler</h2>
<p>Online işlem sistemine hızlı erişim sağlayan işlemler aşağıda listelenmiştir. İstediğiniz butonları y&ouml;netim panelinden ekleyip &ccedil;ıkarabilirsiniz.</p>
</div>
<div class="online-grid"><a class="online-card" href="https://uye.tobb.org.tr/organizasyon/getInfo.jsp">
<div class="online-icon">&nbsp;</div>
<h3>Online İşlem Sistemine Kayıt</h3>
<p>Online işlem sistemine kayıt oluşturun.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Online İşlem Giriş Sistemi</h3>
<p>Online işlem sistemine giriş yapın.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Aidat Sorgulama / &Ouml;deme</h3>
<p>Aidatınızı sorgulayın ve &ouml;deyin.</p>
</a><a class="online-card" href="https://ub.tobb.org.tr/firmasorgula">
<div class="online-icon">&nbsp;</div>
<h3>&Uuml;ye Bilgileri Sorgulama</h3>
<p>&Uuml;yelik bilgilerinizi g&ouml;r&uuml;nt&uuml;leyin.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Online TSM Evrak İşlemleri</h3>
<p>Evrak işlemlerini online y&ouml;netin.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Bilgi G&uuml;ncelleme Formu</h3>
<p>&Uuml;ye bilgilerinizi g&uuml;ncelleyin.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Nace Kodu Değişikliği</h3>
<p>NACE kodu değişiklik başvurusu yapın.</p>
</a></div>
<div class="online-help">
<div>
<h3>Yardım mı gerekiyor?</h3>
<p>İşlemler sırasında destek i&ccedil;in bizimle iletişime ge&ccedil;ebilirsiniz.</p>
</div>
<a class="online-btn" href="iletisim-bilgileri.php">İletişim Bilgileri</a></div>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<div class="online-intro">
<h2>Quick Transactions</h2>
<p>The most used online services are listed below. You can add or remove buttons from the admin panel.</p>
</div>
<div class="online-grid"><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Online System Registration</h3>
<p>Create a registration for the online system.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Online System Login</h3>
<p>Log in to the online system.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Fee Inquiry / Payment</h3>
<p>Check and pay your membership fees.</p>
</a><a class="online-card" href="uye-sorgulama.php">
<div class="online-icon">&nbsp;</div>
<h3>Member Information Inquiry</h3>
<p>View your membership details.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Online TSM Document Services</h3>
<p>Manage your documents online.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>Information Update Form</h3>
<p>Update your member information.</p>
</a><a class="online-card" href="#">
<div class="online-icon">&nbsp;</div>
<h3>NACE Code Change</h3>
<p>Apply for NACE code changes.</p>
</a></div>
<div class="online-help">
<div>
<h3>Need Help?</h3>
<p>Contact us for support during your online transactions.</p>
</div>
<a class="online-btn" href="iletisim-bilgileri.php">Contact Information</a></div>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
<!-- ADMIN_CONTENT_END -->
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const iconMap = [
            { match: ['kayıt', 'kayit', 'registration'], icon: 'fa-user-plus' },
            { match: ['giriş', 'giris', 'login'], icon: 'fa-right-to-bracket' },
            { match: ['aidat', 'payment', 'ödeme', 'odeme'], icon: 'fa-receipt' },
            { match: ['üye bilgileri', 'uye bilgileri', 'member information'], icon: 'fa-id-card' },
            { match: ['tsm', 'evrak', 'document'], icon: 'fa-file-lines' },
            { match: ['bilgi güncelleme', 'bilgi guncelleme', 'update'], icon: 'fa-pen-to-square' },
            { match: ['nace', 'code'], icon: 'fa-code-branch' }
        ];

        document.querySelectorAll('.online-card').forEach(function(card) {
            const titleEl = card.querySelector('h3');
            const title = titleEl ? titleEl.textContent.toLowerCase() : '';
            let iconClass = 'fa-bolt';
            iconMap.some(function(item) {
                return item.match.some(function(key) {
                    if (title.includes(key)) {
                        iconClass = item.icon;
                        return true;
                    }
                    return false;
                });
            });

            let iconWrap = card.querySelector('.online-icon');
            if (!iconWrap) {
                iconWrap = document.createElement('div');
                iconWrap.className = 'online-icon';
                if (titleEl) {
                    card.insertBefore(iconWrap, titleEl);
                } else {
                    card.prepend(iconWrap);
                }
            }
            if (!iconWrap.querySelector('i')) {
                const i = document.createElement('i');
                i.className = 'fas ' + iconClass;
                iconWrap.innerHTML = '';
                iconWrap.appendChild(i);
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/page-footer.php'; ?>

