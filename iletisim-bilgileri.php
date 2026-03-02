<?php
$pageTitle = "İletişim Bilgileri";
include 'includes/page-header.php';
// Leaflet CSS for map
echo '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>';
include 'includes/header.php';
require_once 'config/translations.php';
$currentLang = getLanguage();
?>

    <!-- Page Content -->
    <section class="page-content" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <h1 style="font-size: 42px; color: var(--primary-color); margin-bottom: 30px; font-weight: 800;">
                <?php echo htmlspecialchars($currentLang === 'tr' ? 'İletişim Bilgileri' : 'Contact Information'); ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <?php 
                $contentTr = <<<'CONTENT_TR'
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 30px;">
                    <!-- Fatura Bilgileri -->
                    <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; background: #f9f9f9;">
                        <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                            <i class="fas fa-file-invoice" style="margin-right: 10px;"></i>Fatura Bilgileri
                        </h2>
                        <div style="line-height: 1.8;">
                            <p style="margin-bottom: 10px; font-weight: 600; color: #333;">Kahramanmaraş Ticaret ve Sanayi Odası</p>
                            <p style="margin-bottom: 5px; color: #666;">
                                <i class="fas fa-map-marker-alt" style="color: var(--primary-color); margin-right: 8px;"></i>
                                İstasyon Mah. İlahiyat Cad. No:6<br>
                                Dulkadiroğlu / Kahramanmaraş
                            </p>
                            <p style="margin-top: 15px; color: #666;">
                                <i class="fas fa-id-card" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>Vergi Dairesi:</strong> Aksu VD<br>
                                <strong>Vergi No:</strong> 844 006 1733
                            </p>
                        </div>
                    </div>

                    <!-- Banka Bilgileri -->
                    <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; background: #f9f9f9;">
                        <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                            <i class="fas fa-university" style="margin-right: 10px;"></i>Banka Bilgileri
                        </h2>
                        <div style="line-height: 1.8;">
                            <p style="margin-bottom: 10px; font-weight: 600; color: #333;">Kahramanmaraş Ticaret ve Sanayi Odası</p>
                            <p style="margin-bottom: 5px; color: #666;">
                                <i class="fas fa-building" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>Banka:</strong> Halk Bankası<br>
                                <strong>Şube:</strong> Kahramanmaraş Ticari Şubesi
                            </p>
                            <p style="margin-top: 15px; color: #666;">
                                <i class="fas fa-credit-card" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>IBAN:</strong><br>
                                <span style="font-family: monospace; font-size: 16px; letter-spacing: 1px; color: #000;">TR70 0001 2001 3510 0016 1000 01</span>
                            </p>
                        </div>
                    </div>

                    <!-- İletişim Bilgileri -->
                    <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; background: #f9f9f9;">
                        <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                            <i class="fas fa-address-card" style="margin-right: 10px;"></i>İletişim Bilgileri
                        </h2>
                        <div style="line-height: 1.8;">
                            <p style="margin-bottom: 10px; color: #666;">
                                <i class="fas fa-map-marker-alt" style="color: var(--primary-color); margin-right: 8px;"></i>
                                İstasyon Mah. İlahiyat Cad. No:6<br>
                                Dulkadiroğlu / Kahramanmaraş<br>
                                Onikişubat / Kahramanmaraş
                            </p>
                            <p style="margin-top: 15px; margin-bottom: 10px; color: #666;">
                                <i class="fas fa-phone" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <a href="tel:03442353220" style="color: #333; text-decoration: none; font-weight: 600;">0 (344) 235 32 20</a>
                            </p>
                            <p style="margin-bottom: 10px; color: #666;">
                                <i class="fas fa-envelope" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <a href="mailto:info@kmtso.org.tr" style="color: #333; text-decoration: none;">info@kmtso.org.tr</a>
                            </p>
                            <p style="margin-top: 10px; color: #666;">
                                <i class="fas fa-envelope-open-text" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>KEP Adresi:</strong><br>
                                <a href="mailto:kmtso@hs01.kep.tr" style="color: #333; text-decoration: none;">kmtso@hs01.kep.tr</a>
                            </p>
                        </div>
                    </div>
                </div>
CONTENT_TR;

                $contentEn = <<<'CONTENT_EN'
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 30px;">
                    <!-- Invoice Information -->
                    <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; background: #f9f9f9;">
                        <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                            <i class="fas fa-file-invoice" style="margin-right: 10px;"></i>Invoice Information
                        </h2>
                        <div style="line-height: 1.8;">
                            <p style="margin-bottom: 10px; font-weight: 600; color: #333;">Kahramanmaraş Chamber of Commerce and Industry</p>
                            <p style="margin-bottom: 5px; color: #666;">
                                <i class="fas fa-map-marker-alt" style="color: var(--primary-color); margin-right: 8px;"></i>
                                İstasyon Mah. İlahiyat Cad. No:6<br>
                                Dulkadiroğlu / Kahramanmaraş
                            </p>
                            <p style="margin-top: 15px; color: #666;">
                                <i class="fas fa-id-card" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>Tax Office:</strong> Aksu VD<br>
                                <strong>Tax No:</strong> 844 006 1733
                            </p>
                        </div>
                    </div>

                    <!-- Bank Information -->
                    <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; background: #f9f9f9;">
                        <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                            <i class="fas fa-university" style="margin-right: 10px;"></i>Bank Information
                        </h2>
                        <div style="line-height: 1.8;">
                            <p style="margin-bottom: 10px; font-weight: 600; color: #333;">Kahramanmaraş Chamber of Commerce and Industry</p>
                            <p style="margin-bottom: 5px; color: #666;">
                                <i class="fas fa-building" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>Bank:</strong> Halk Bankası<br>
                                <strong>Branch:</strong> Kahramanmaraş Ticari Şubesi
                            </p>
                            <p style="margin-top: 15px; color: #666;">
                                <i class="fas fa-credit-card" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>IBAN:</strong><br>
                                <span style="font-family: monospace; font-size: 16px; letter-spacing: 1px; color: #000;">TR70 0001 2001 3510 0016 1000 01</span>
                            </p>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 25px; background: #f9f9f9;">
                        <h2 style="font-size: 24px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                            <i class="fas fa-address-card" style="margin-right: 10px;"></i>Contact Information
                        </h2>
                        <div style="line-height: 1.8;">
                            <p style="margin-bottom: 10px; color: #666;">
                                <i class="fas fa-map-marker-alt" style="color: var(--primary-color); margin-right: 8px;"></i>
                                İstasyon Mah. İlahiyat Cad. No:6<br>
                                Dulkadiroğlu / Kahramanmaraş<br>
                                Onikişubat / Kahramanmaraş
                            </p>
                            <p style="margin-top: 15px; margin-bottom: 10px; color: #666;">
                                <i class="fas fa-phone" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <a href="tel:03442353220" style="color: #333; text-decoration: none; font-weight: 600;">0 (344) 235 32 20</a>
                            </p>
                            <p style="margin-bottom: 10px; color: #666;">
                                <i class="fas fa-envelope" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <a href="mailto:info@kmtso.org.tr" style="color: #333; text-decoration: none;">info@kmtso.org.tr</a>
                            </p>
                            <p style="margin-top: 10px; color: #666;">
                                <i class="fas fa-envelope-open-text" style="color: var(--primary-color); margin-right: 8px;"></i>
                                <strong>KEP Address:</strong><br>
                                <a href="mailto:kmtso@hs01.kep.tr" style="color: #333; text-decoration: none;">kmtso@hs01.kep.tr</a>
                            </p>
                        </div>
                    </div>
                </div>
CONTENT_EN;

                echo $currentLang === 'tr' ? $contentTr : $contentEn;
                ?>
                
                <!-- Harita Bölümü -->
                <div style="margin-top: 40px;">
                    <h2 style="font-size: 28px; color: var(--primary-color); margin-bottom: 20px; font-weight: 700; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                        <i class="fas fa-map-marked-alt" style="margin-right: 10px;"></i>
                        <?php echo $currentLang === 'tr' ? 'Konum' : 'Location'; ?>
                    </h2>
                    <div id="map" style="width: 100%; height: 500px; border-radius: 8px; border: 1px solid #e0e0e0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"></div>
                    <p style="margin-top: 15px; color: #666; font-size: 14px;">
                        <i class="fas fa-info-circle" style="color: var(--primary-color); margin-right: 8px;"></i>
                        <?php echo $currentLang === 'tr' ? 'Haritada konumumuzu görebilir, yol tarifi alabilirsiniz.' : 'You can see our location on the map and get directions.'; ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        // Harita başlatma - Google Maps koordinatlarına göre güncellendi
        var map = L.map('map').setView([37.563411, 36.938418], 14);
        
        // OpenStreetMap tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Marker ekleme - Google Maps koordinatlarına göre güncellendi
        var marker = L.marker([37.563411, 36.938418]).addTo(map);
        
        // Popup içeriği
        var popupContent = '<div style="padding: 10px;">' +
            '<h3 style="margin: 0 0 10px 0; color: var(--primary-color); font-size: 18px; font-weight: 700;">' +
            '<?php echo htmlspecialchars($currentLang === "tr" ? "Kahramanmaraş Ticaret ve Sanayi Odası" : "Kahramanmaraş Chamber of Commerce and Industry"); ?>' +
            '</h3>' +
            '<p style="margin: 5px 0; color: #666;">' +
            '<i class="fas fa-map-marker-alt" style="color: var(--primary-color); margin-right: 5px;"></i>' +
            'İstasyon Mah. İlahiyat Cad. No:6<br>' +
            'Dulkadiroğlu / Kahramanmaraş' +
            '</p>' +
            '<p style="margin: 5px 0; color: #666;">' +
            '<i class="fas fa-phone" style="color: var(--primary-color); margin-right: 5px;"></i>' +
            '<a href="tel:03442353220" style="color: #333; text-decoration: none;">0 (344) 235 32 20</a>' +
            '</p>' +
            '<p style="margin: 5px 0; color: #666;">' +
            '<i class="fas fa-envelope" style="color: var(--primary-color); margin-right: 5px;"></i>' +
            '<a href="mailto:info@kmtso.org.tr" style="color: #333; text-decoration: none;">info@kmtso.org.tr</a>' +
            '</p>' +
            '<div style="margin-top: 10px;">' +
            '<a href="https://www.google.com/maps/dir/?api=1&destination=37.563411,36.938418" target="_blank" ' +
            'style="display: inline-block; padding: 8px 15px; background: var(--primary-color); color: white; ' +
            'text-decoration: none; border-radius: 4px; font-size: 14px; font-weight: 600;">' +
            '<i class="fas fa-directions" style="margin-right: 5px;"></i>' +
            '<?php echo htmlspecialchars($currentLang === "tr" ? "Yol Tarifi Al" : "Get Directions"); ?>' +
            '</a>' +
            '</div>' +
            '</div>';
        
        marker.bindPopup(popupContent).openPopup();
        
        // Harita yüklendiğinde popup'ı aç
        map.on('load', function() {
            marker.openPopup();
        });
    </script>
    <?php include 'includes/page-footer.php'; ?>
