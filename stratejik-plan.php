<?php
$pageTitle = "Stratejik Plan";
include 'includes/page-header.php';
include 'includes/header.php';
require_once 'config/translations.php';

$currentLang = getLanguage();
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Stratejik Plan' : 'Strategic Plan');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
    <i class="fas fa-file-alt" style="margin-right: 10px;"></i>
    Stratejik Plan Belgeleri
</h2>

<p style="margin-bottom: 30px; line-height: 1.8; color: #555;">
    Kahramanmaraş Ticaret ve Sanayi Odası olarak, stratejik planımız ile kurumsal hedeflerimizi, misyonumuzu, vizyonumuzu ve temel değerlerimizi belirleyerek, üyelerimize ve bölgemize en iyi hizmeti sunmayı amaçlıyoruz. Stratejik planımız, odamızın gelecek dönemlerdeki yol haritasını oluşturmaktadır.
</p>

<div class="document-list" style="display: grid; gap: 15px; margin-top: 30px;">
    <div style="padding: 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px;">
        <p style="margin: 0; color: #666; font-style: italic;">
            <i class="fas fa-info-circle" style="margin-right: 8px; color: var(--primary-color);"></i>
            Stratejik plan belgeleri hazırlandıkça bu sayfada yayınlanacaktır.
        </p>
    </div>
</div>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Stratejik Planın Amacı
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Stratejik planımız, Kahramanmaraş Ticaret ve Sanayi Odası'nın:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>Kurumsal hedeflerini ve önceliklerini belirlemek</li>
    <li>Hizmet kalitesini sürekli iyileştirmek</li>
    <li>Üyelerimize daha etkin ve verimli hizmet sunmak</li>
    <li>Bölgesel kalkınmaya katkıda bulunmak</li>
    <li>Şeffaflık ve hesap verebilirlik ilkelerini güçlendirmek</li>
    <li>Kurumsal kapasiteyi artırmak</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Stratejik Planın Kapsamı
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Stratejik planımız aşağıdaki konuları kapsamaktadır:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>Misyon, Vizyon ve Temel Değerler</li>
    <li>Durum Analizi ve SWOT Analizi</li>
    <li>Stratejik Amaçlar ve Hedefler</li>
    <li>Faaliyet Planları</li>
    <li>Performans Göstergeleri</li>
    <li>Kaynak Planlaması</li>
    <li>İzleme ve Değerlendirme Mekanizmaları</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    İletişim
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Stratejik plan ile ilgili sorularınız için lütfen bizimle iletişime geçiniz.
</p>

<p style="margin-bottom: 0; line-height: 1.8; color: #555;">
    <strong>Telefon:</strong> 0 (344) 235 32 20<br>
    <strong>E-posta:</strong> info@kmtso.org.tr<br>
    <strong>Adres:</strong> İstasyon Mah. İlahiyat Cad. No:6 Dulkadiroğlu / Kahramanmaraş
</p>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
    <i class="fas fa-file-alt" style="margin-right: 10px;"></i>
    Strategic Plan Documents
</h2>

<p style="margin-bottom: 30px; line-height: 1.8; color: #555;">
    As Kahramanmaraş Chamber of Commerce and Industry, we aim to provide the best service to our members and our region by determining our corporate goals, mission, vision and core values through our strategic plan. Our strategic plan forms the roadmap for our chamber in future periods.
</p>

<div class="document-list" style="display: grid; gap: 15px; margin-top: 30px;">
    <div style="padding: 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px;">
        <p style="margin: 0; color: #666; font-style: italic;">
            <i class="fas fa-info-circle" style="margin-right: 8px; color: var(--primary-color);"></i>
            Strategic plan documents will be published on this page as they are prepared.
        </p>
    </div>
</div>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Purpose of the Strategic Plan
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Our strategic plan aims to:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>Determine corporate goals and priorities</li>
    <li>Continuously improve service quality</li>
    <li>Provide more effective and efficient service to our members</li>
    <li>Contribute to regional development</li>
    <li>Strengthen transparency and accountability principles</li>
    <li>Increase institutional capacity</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Scope of the Strategic Plan
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    Our strategic plan covers the following topics:
</p>

<ul style="margin-bottom: 30px; line-height: 1.8; color: #555; padding-left: 25px;">
    <li>Mission, Vision and Core Values</li>
    <li>Situation Analysis and SWOT Analysis</li>
    <li>Strategic Objectives and Goals</li>
    <li>Activity Plans</li>
    <li>Performance Indicators</li>
    <li>Resource Planning</li>
    <li>Monitoring and Evaluation Mechanisms</li>
</ul>

<h3 style="font-size: 24px; color: var(--primary-color); margin-top: 40px; margin-bottom: 20px; font-weight: 600;">
    Contact
</h3>

<p style="margin-bottom: 20px; line-height: 1.8; color: #555;">
    For questions about the strategic plan, please contact us.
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

    <style>
        .document-item {
            transition: all 0.3s ease;
        }
        
        .document-item:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 768px) {
            .document-item {
                padding: 15px !important;
            }
        }
    </style>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>



