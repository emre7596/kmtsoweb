# Header ve Footer Kullanım Kılavuzu

## Yapılan Değişiklikler

1. **Header** (`includes/header.php`) - Tüm sayfalarda aynı header kullanılıyor
2. **Footer** (`includes/footer.php`) - Tüm sayfalarda aynı footer kullanılıyor
3. **index.html** → **index.php** - PHP include kullanabilmek için PHP'ye çevrildi

## Yeni Sayfa Oluşturma

Yeni bir sayfa oluştururken şu şablonu kullanın:

```php
<?php
session_start();
$pageTitle = "Sayfa Başlığı";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - KMTSO</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Sayfa İçeriği -->
    <section class="page-content" style="padding: 80px 0;">
        <div class="container">
            <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
            <!-- İçerik buraya -->
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="js/api.js"></script>
    <script src="js/language-manager.js"></script>
    <script src="js/animations.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
```

## Menü Yönetimi

Menüler artık **PHP ile doğrudan veritabanından** yükleniyor. Admin panelden eklediğiniz menüler otomatik olarak header'da görünecek.

### Menü Özellikleri:
- Ana menüler ve alt menüler destekleniyor
- Aktif sayfa otomatik işaretleniyor
- Çoklu dil desteği (TR/EN)
- Responsive tasarım

## Örnek Sayfalar

- `index.php` - Ana sayfa
- `haberler.php` - Haberler listesi (örnek)
- `template-page.php` - Boş sayfa şablonu

## Notlar

1. Tüm sayfalar `.php` uzantılı olmalı (header/footer include için)
2. `session_start()` her sayfanın başında olmalı
3. `$pageTitle` değişkenini her sayfada tanımlayın
4. Menüler admin panelden yönetiliyor





