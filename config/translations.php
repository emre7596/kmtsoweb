<?php
// Translation System
// Get current language
require_once __DIR__ . '/database.php';
$currentLang = getLanguage();

// Translations array
$translations = [
    'tr' => [
        // Top Bar
        'kvkk' => 'Kvkk',
        'sik_sorular' => 'Sık Sorular',
        'iletisim' => 'İletişim',
        'online_islemler' => 'ONLINE İŞLEMLER',
        
        // Header Default Menus
        'ana_sayfa' => 'Ana Sayfa',
        'hakkimizda' => 'Hakkımızda',
        'hizmetler' => 'Hizmetler',
        'haberler' => 'Haberler',
        
        // Footer
        'iletisim_baslik' => 'İletişim',
        'kisa_yollar' => 'Kısa Yollar',
        'iletisime_gec' => 'İletişime Geç',
        'aylik_ekonomi_bulteni' => 'Aylık Ekonomi Bülteni',
        'stratejik_plan' => 'Stratejik Plan',
        'faaliyet_raporu' => 'Faaliyet Raporu',
        'guncel_mevzuatlar' => 'Güncel Mevzuatlar',
        'biz_ulasalim' => 'BİZ ULAŞALIM',
        'biz_ulasalim_aciklama' => 'Sana ulaşmamız için aşağıya e-posta adresini bırakman yeterli olacak.',
        'eposta_adresiniz' => 'E-posta adresiniz',
        'gonder' => 'Gönder',
        'sayfa_goruntulenme' => 'Sayfa Görüntülenme',
        'bu_sayfa' => 'Bu Sayfa',
        'kep' => 'Kep',
        
        // Index Page
        'haberler' => 'HABERLER',
        'duyurular' => 'DUYURULAR',
        'etkinlikler' => 'ETKİNLİKLER',
        'tum_haberleri_gor' => 'Tüm Haberleri Gör',
        'tum_duyurulari_gor' => 'Tüm Duyuruları Gör',
        'tum_etkinlikleri_gor' => 'Tüm Etkinlikleri Gör',
        'etkinlik_takvimi' => 'Etkinlik Takvimi',
        'tum_etkinlikler' => '| Tüm Etkinlikler |',
        'istiraklerimiz' => 'İŞTİRAKLERİMİZ',
        'kahramanmarasin_guzellikleri' => 'KAHRAMANMARAŞ\'IN GÜZELLİKLERİ',
        'ebulten' => 'E-Bülten',
        'uye_anketi' => 'Üye Anketi',
        'baskanin_mesaji' => 'Başkanın Mesajı',
        'baskanin_konusmalari' => 'Başkanın Konuşmaları',
        'yukleniyor' => 'Yükleniyor...',
        'goruntulenme' => 'Görüntülenme',
        'arama' => 'Arama',
        'arama_yap' => 'Arama yap',

        // Service Logos
        'kmtso_akademi' => 'KMTSO Akademi',
        'kampanya' => 'Kampanya',
        'egitimler' => 'Eğitimler',
        'sertifikalar' => 'Sertifikalar',
        
        // Months
        'ocak' => 'Ocak',
        'subat' => 'Şubat',
        'mart' => 'Mart',
        'nisan' => 'Nisan',
        'mayis' => 'Mayıs',
        'haziran' => 'Haziran',
        'temmuz' => 'Temmuz',
        'agustos' => 'Ağustos',
        'eylul' => 'Eylül',
        'ekim' => 'Ekim',
        'kasim' => 'Kasım',
        'aralik' => 'Aralık',
    ],
    'en' => [
        // Top Bar
        'kvkk' => 'GDPR',
        'sik_sorular' => 'FAQ',
        'iletisim' => 'Contact',
        'online_islemler' => 'ONLINE SERVICES',
        
        // Header Default Menus
        'ana_sayfa' => 'Home',
        'hakkimizda' => 'About Us',
        'hizmetler' => 'Services',
        'haberler' => 'News',
        
        // Footer
        'iletisim_baslik' => 'Contact',
        'kisa_yollar' => 'Quick Links',
        'iletisime_gec' => 'Get in Touch',
        'aylik_ekonomi_bulteni' => 'Monthly Economy Bulletin',
        'stratejik_plan' => 'Strategic Plan',
        'faaliyet_raporu' => 'Activity Report',
        'guncel_mevzuatlar' => 'Current Regulations',
        'biz_ulasalim' => 'REACH US',
        'biz_ulasalim_aciklama' => 'Just leave your email address below and we will reach you.',
        'eposta_adresiniz' => 'Your email address',
        'gonder' => 'Send',
        'sayfa_goruntulenme' => 'Page Views',
        'bu_sayfa' => 'This Page',
        'kep' => 'KEP',
        
        // Index Page
        'haberler' => 'NEWS',
        'duyurular' => 'ANNOUNCEMENTS',
        'etkinlikler' => 'EVENTS',
        'tum_haberleri_gor' => 'View All News',
        'tum_duyurulari_gor' => 'View All Announcements',
        'tum_etkinlikleri_gor' => 'View All Events',
        'etkinlik_takvimi' => 'Event Calendar',
        'tum_etkinlikler' => '| All Events |',
        'istiraklerimiz' => 'OUR SUBSIDIARIES',
        'kahramanmarasin_guzellikleri' => 'BEAUTIES OF KAHRAMANMARAŞ',
        'ebulten' => 'E-Newsletter',
        'uye_anketi' => 'Member Survey',
        'baskanin_mesaji' => 'President\'s Message',
        'baskanin_konusmalari' => 'President\'s Speeches',
        'yukleniyor' => 'Loading...',
        'goruntulenme' => 'Views',
        'arama' => 'Search',
        'arama_yap' => 'Search',

        // Service Logos
        'kmtso_akademi' => 'KMTSO Academy',
        'kampanya' => 'Campaigns',
        'egitimler' => 'Trainings',
        'sertifikalar' => 'Certificates',
        
        // Months
        'ocak' => 'January',
        'subat' => 'February',
        'mart' => 'March',
        'nisan' => 'April',
        'mayis' => 'May',
        'haziran' => 'June',
        'temmuz' => 'July',
        'agustos' => 'August',
        'eylul' => 'September',
        'ekim' => 'October',
        'kasim' => 'November',
        'aralik' => 'December',
    ]
];

// Translation function
function t($key, $lang = null) {
    global $translations, $currentLang;
    $lang = $lang ?: $currentLang;
    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

// Get current language translations
$t = $translations[$currentLang];
?>

