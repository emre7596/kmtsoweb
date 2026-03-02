<?php
$pageTitle = "KMTSO";
include 'includes/page-header.php';
include 'includes/header.php';
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php 
                require_once 'config/translations.php';
                $currentLang = getLanguage();
                echo htmlspecialchars($currentLang === 'tr' ? 'Yayınlar Ve Raporlar' : 'Publications and Reports');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <p>Ulaşmaya çalıştığınız sayfa silinmiş yada bakıma alınmış ! Sizi geldiğiniz anasayfaya yönlendiriyoruz, lütfen bekleyiniz..Ulaşmaya çalıştığınız sayfa silinmiş yada bakıma alınmış ! Sizi geldiğiniz anasayfaya yönlendiriyoruz, lütfen bekleyiniz..Akreditasyon Stratejik Plan Faaliyet Raporu Aylık Bülten Kadın Girişimciler Sigortacılık İstasyon Mahİlahiyat CadNo:6 Dulkadiroğlu / Kahramanmaraş Onikişubat / Kahramanmaraş Kep adresi: KISA YOLLAR Aylık Ekonomi Bülteni Stratejik Plan Faaliyet Raporu Güncel Mevzuatlar İLETİŞİME GEÇ   0 (344) 235 32 20   BİZ ULAŞALIM Sana ulaşmamız için aşağıya e-posta adresini bırakman yeterli olacak Ulaşmaya çalıştığınız sayfa silinmiş yada bakıma alınmış ! Sizi geldiğiniz anasayfaya yönlendiriyoruz, lütfen bekleyiniz..Akreditasyon Stratejik Plan Faaliyet Raporu Aylık Bülten Kadın Girişimciler Sigortacılık İstasyon Mahİlahiyat CadNo:6 Dulkadiroğlu / Kahramanmaraş Onikişubat / Kahramanmaraş Kep adresi: KISA YOLLAR Aylık Ekonomi Bülteni Stratejik Plan Faaliyet Raporu Güncel Mevzuatlar İLETİŞİME GEÇ   0 (344) 235 32 20   BİZ ULAŞALIM Sana ulaşmamız için aşağıya e-posta adresini bırakman yeterli olacak</p>
            </div>
        </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>