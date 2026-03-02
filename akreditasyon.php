<?php
$pageTitle = "Akreditasyon";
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
                echo htmlspecialchars($currentLang === 'tr' ? 'Akreditasyon' : 'Accreditation');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                
                $contentTr = <<<CONTENT_TR
<!-- Prosedürler Bölümü -->
<div style="margin-bottom: 50px;">
    <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
        <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
        Kalite Yönetim Sistemi Prosedürleri
    </h2>
    
    <div class="document-list" style="display: grid; gap: 15px;">
        <a href="img/baskanlar/678e987b3e0befg880a.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.01 Dokümanların ve Kayıtların Kontrolü Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e98cee3154th4145.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.02 İnsan Kaynakları ve Eğitim Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e99426c00blu9773.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.03 Verilen Hizmetin Denetimi Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e996d3ada0cv7121.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.04 Uygun Olmayan Hizmetin Kontrolü Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e99b14050ber2484.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.05 Hizmet Tanımı, Sunumu, İzlenebilirliği Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9a1844e8acv9894.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.06 İç Tetkik Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9a3ca1687cv1299.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.07 Düzeltici ve İyileştirici Faaliyet Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9a5f33422fg6873.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.08 Yönetimin Gözden Geçirmesi Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9aacc2d54er558.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.09 İstatistik Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9abef1d0fcv8168.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.10 Risk ve Fırsatlar Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9ae27fb3blu5768.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.11 Dışardan Sağlanan Ürün-Hizmet ve Dış Sağlayıcı Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9afd6dd61cv4604.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.12 Bakım Prosedürü</div>
                <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
    </div>
</div>

<!-- Üye El Kitabı Bölümü -->
<div style="margin-bottom: 50px;">
    <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
        <i class="fas fa-book" style="margin-right: 10px;"></i>
        Üye El Kitabı
    </h2>
    
    <a href="img/baskanlar/6837f7469a398er10715.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
        <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
        <div style="flex: 1;">
            <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">Üye El Kitabı 2025</div>
            <div style="font-size: 12px; color: #666;">PDF Dosyası</div>
        </div>
        <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
    </a>
</div>

<!-- Sertifikalar Bölümü -->
<div>
    <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
        <i class="fas fa-certificate" style="margin-right: 10px;"></i>
        Akreditasyon Sertifikaları
    </h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 30px;">
        <div style="text-align: center;">
            <img src="img/baskanlar/678e8280c6bb4cv7248.webp" 
                 alt="Akreditasyon Sertifikası" 
                 style="max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer;"
                 onmouseover="this.style.transform='scale(1.05)'"
                 onmouseout="this.style.transform='scale(1)'"
                 onclick="window.open(this.src, '_blank')">
        </div>
        
        <div style="text-align: center;">
            <img src="img/baskanlar/678e83bf4f1calu3858.webp" 
                 alt="Akreditasyon Sertifikası" 
                 style="max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer;"
                 onmouseover="this.style.transform='scale(1.05)'"
                 onmouseout="this.style.transform='scale(1)'"
                 onclick="window.open(this.src, '_blank')">
        </div>
    </div>
</div>
CONTENT_TR;
                
                $contentEn = <<<CONTENT_EN
<!-- Procedures Section -->
<div style="margin-bottom: 50px;">
    <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
        <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>
        Quality Management System Procedures
    </h2>
    
    <div class="document-list" style="display: grid; gap: 15px;">
        <a href="img/baskanlar/678e987b3e0befg880a.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.01 Control of Documents and Records Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e98cee3154th4145.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.02 Human Resources and Training Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e99426c00blu9773.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.03 Service Delivery Monitoring Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e996d3ada0cv7121.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.04 Control of Nonconforming Service Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e99b14050ber2484.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.05 Service Definition, Delivery, Traceability Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9a1844e8acv9894.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.06 Internal Audit Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9a3ca1687cv1299.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.07 Corrective and Preventive Action Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9a5f33422fg6873.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.08 Management Review Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9aacc2d54er558.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.09 Statistics Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9abef1d0fcv8168.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.10 Risks and Opportunities Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9ae27fb3blu5768.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.11 Externally Provided Products-Services and External Provider Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
        
        <a href="img/baskanlar/678e9afd6dd61cv4604.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
            <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
            <div style="flex: 1;">
                <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">KMTSO-P.12 Maintenance Procedure</div>
                <div style="font-size: 12px; color: #666;">PDF File</div>
            </div>
            <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
        </a>
    </div>
</div>

<!-- Member Handbook Section -->
<div style="margin-bottom: 50px;">
    <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
        <i class="fas fa-book" style="margin-right: 10px;"></i>
        Member Handbook
    </h2>
    
    <a href="img/baskanlar/6837f7469a398er10715.pdf" target="_blank" class="document-item" style="display: flex; align-items: center; padding: 15px 20px; background: #f8f9fa; border-left: 4px solid var(--primary-color); border-radius: 8px; text-decoration: none; color: #333; transition: all 0.3s;">
        <i class="fas fa-file-pdf" style="font-size: 24px; color: #dc3545; margin-right: 15px; min-width: 30px;"></i>
        <div style="flex: 1;">
            <div style="font-weight: 600; font-size: 16px; margin-bottom: 5px;">Member Handbook 2025</div>
            <div style="font-size: 12px; color: #666;">PDF File</div>
        </div>
        <i class="fas fa-external-link-alt" style="color: var(--primary-color); margin-left: 10px;"></i>
    </a>
</div>

<!-- Certificates Section -->
<div>
    <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 3px solid var(--primary-color);">
        <i class="fas fa-certificate" style="margin-right: 10px;"></i>
        Accreditation Certificates
    </h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 30px;">
        <div style="text-align: center;">
            <img src="img/baskanlar/678e8280c6bb4cv7248.webp" 
                 alt="Accreditation Certificate" 
                 style="max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer;"
                 onmouseover="this.style.transform='scale(1.05)'"
                 onmouseout="this.style.transform='scale(1)'"
                 onclick="window.open(this.src, '_blank')">
        </div>
        
        <div style="text-align: center;">
            <img src="img/baskanlar/678e83bf4f1calu3858.webp" 
                 alt="Accreditation Certificate" 
                 style="max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer;"
                 onmouseover="this.style.transform='scale(1.05)'"
                 onmouseout="this.style.transform='scale(1)'"
                 onclick="window.open(this.src, '_blank')">
        </div>
    </div>
</div>
CONTENT_EN;
                
                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
            </div>
        </div>
    </section>

    <style>
        .document-item:hover {
            background: #e9ecef !important;
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 768px) {
            .document-item {
                padding: 12px 15px !important;
            }
            
            .document-item div {
                font-size: 14px !important;
            }
        }
    </style>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>
