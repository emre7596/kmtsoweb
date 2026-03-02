# KMTSO Website - PHP Admin Panel

Kahramanmaraş Ticaret ve Sanayi Odası (KMTSO) web sitesi ve admin paneli.

## Kurulum

### 1. Veritabanı Kurulumu

1. XAMPP'ı başlatın ve MySQL servisini çalıştırın
2. phpMyAdmin'e gidin (http://localhost/phpmyadmin)
3. `database.sql` dosyasını içe aktarın veya SQL komutlarını çalıştırın

### 2. Veritabanı Ayarları

`config/database.php` dosyasını düzenleyin ve veritabanı bilgilerinizi güncelleyin:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kmtso_db');
```

### 3. Dosya Yapısı

```
kmtsowebphp/
├── admin/              # Admin panel dosyaları
│   ├── assets/        # CSS, JS dosyaları
│   ├── includes/      # Header, sidebar gibi include dosyaları
│   ├── index.php      # Dashboard
│   ├── login.php      # Giriş sayfası
│   └── ...
├── api/               # API endpoint'leri
├── config/            # Yapılandırma dosyaları
├── css/               # Frontend CSS
├── js/                # Frontend JavaScript
├── index.html         # Ana sayfa
└── database.sql       # Veritabanı yapısı
```

## Kullanım

### Admin Panel Girişi

1. Tarayıcınızda şu adrese gidin: `http://localhost/kmtsowebphp/admin/login.php`
2. Varsayılan giriş bilgileri:
   - **Kullanıcı Adı:** admin
   - **Şifre:** admin123

### Frontend

Ana sayfa: `http://localhost/kmtsowebphp/index.html`

## Özellikler

### Frontend
- ✅ Responsive tasarım
- ✅ Çoklu dil desteği (TR/EN)
- ✅ Slider yönetimi
- ✅ Haberler, Duyurular, Etkinlikler
- ✅ İstatistikler
- ✅ Galeri
- ✅ İştirakler ve Partnerler
- ✅ Etkinlik takvimi

### Admin Panel
- ✅ Kullanıcı girişi ve oturum yönetimi
- ✅ Dashboard
- ✅ Menü yönetimi
- ✅ Slider yönetimi
- ✅ Başkan bilgileri yönetimi
- ✅ Haber yönetimi (CRUD)
- ✅ Duyuru yönetimi (CRUD)
- ✅ Etkinlik yönetimi (CRUD)
- ✅ İstatistik yönetimi
- ✅ Hızlı linkler yönetimi
- ✅ Partner yönetimi
- ✅ İştirakler yönetimi
- ✅ Galeri yönetimi
- ✅ Site ayarları

## API Endpoints

Tüm API endpoint'leri `api/` klasöründe bulunur:

- `settings.php` - Site ayarları
- `menus.php` - Menüler
- `sliders.php` - Sliderlar
- `president.php` - Başkan bilgileri
- `news.php` - Haberler
- `announcements.php` - Duyurular
- `events.php` - Etkinlikler
- `statistics.php` - İstatistikler
- `partners.php` - Partnerler
- `istirakler.php` - İştirakler
- `gallery.php` - Galeri
- `quick-links.php` - Hızlı linkler
- `page-views.php` - Sayfa görüntülenme sayacı

## Güvenlik Notları

1. **Şifre Değiştirme:** İlk girişten sonra admin şifresini değiştirin
2. **HTTPS:** Production ortamında HTTPS kullanın
3. **Session Güvenliği:** `config/config.php` dosyasında session ayarlarını kontrol edin
4. **SQL Injection:** Tüm sorgular PDO prepared statements kullanıyor
5. **XSS:** Tüm kullanıcı girdileri `htmlspecialchars()` ile temizleniyor

## Geliştirme

### Yeni Özellik Ekleme

1. Veritabanı tablosu oluşturun (`database.sql`)
2. API endpoint oluşturun (`api/`)
3. Admin panel sayfası oluşturun (`admin/`)
4. Frontend'de kullanın (`js/` ve `index.html`)

## Destek

Sorunlar için issue açabilir veya iletişime geçebilirsiniz.

## Lisans

Bu proje özel kullanım içindir.





