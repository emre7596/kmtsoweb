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
                echo htmlspecialchars($currentLang === 'tr' ? 'Vizyon & Misyon' : 'Vision and Mission');
                ?>
            </h1>
            
            <!-- İçerik buraya gelecek -->
            <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: var(--shadow-md);">
                <p>Vizyon &amp; MisyonAmaç (Misyon)Kahramanmaraş’ta ekonomik sürdürülebilirliği ve refahı artırmak.VizyonKahramanmaraş’ın 2035 yılına kadar kişi başına düşen milli gelir seviyesinde ilk 10 il içerisinde olmasını sağlamak.Amaç (Misyon)Kahramanmaraş’ta ekonomik sürdürülebilirliği ve refahı artırmak.VizyonKahramanmaraş’ın 2035 yılına kadar kişi başına düşen milli gelir seviyesinde ilk 10 il içerisinde olmasını sağlamakAmaç (Misyon)Kahramanmaraş’ta ekonomik sürdürülebilirliği ve refahı artırmak.VizyonKahramanmaraş’ın 2035 yılına kadar kişi başına düşen milli gelir seviyesinde ilk 10 il içerisinde olmasını sağlamakAmaç (Misyon)Kahramanmaraş’ta ekonomik sürdürülebilirliği ve refahı artırmak.VizyonKahramanmaraş’ın 2035 yılına kadar kişi başına düşen milli gelir seviyesinde ilk 10 il içerisinde olmasını sağlamak</p><p>Amaç (Misyon)Kahramanmaraş’ta ekonomik sürdürülebilirliği ve refahı artırmak.VizyonKahramanmaraş’ın 2035 yılına kadar kişi başına düşen milli gelir seviyesinde ilk 10 il içerisinde olmasını sağlamak</p><p>Amaç (Misyon)Kahramanmaraş’ta ekonomik sürdürülebilirliği ve refahı artırmak.VizyonKahramanmaraş’ın 2035 yılına kadar kişi başına düşen milli gelir seviyesinde ilk 10 il içerisinde olmasını sağlamak.</p>
            </div><p>Amaç (Misyon)</p><p>Kahramanmaraş’ta ekonomik sürdürülebilirliği ve refahı artırmak.</p><p>Vizyon</p><p>Kahramanmaraş’ın 2035 yılına kadar kişi başına düşen milli gelir seviyesinde ilk 10 il içerisinde olmasını sağlamak.</p>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/page-footer.php'; ?>