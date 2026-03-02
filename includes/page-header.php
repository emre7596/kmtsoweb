<?php
/**
 * Common page header with meta tags, CSS, and site settings
 * Include this at the top of every page before <body>
 */
if (!isset($pageTitle)) {
    $pageTitle = 'KMTSO';
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/translations.php';

$pdo = getDBConnection();

// Get site settings
$settings = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
$settingsData = $stmt->fetchAll();
foreach ($settingsData as $setting) {
    $settings[$setting['setting_key']] = $setting['setting_value'];
}

// Get language-specific settings
$currentLang = getLanguage();
$siteTitle = $settings['site_title_' . $currentLang] ?? ($settings['site_title'] ?? 'Kahramanmaraş Ticaret ve Sanayi Odası - KMTSO');
$siteDescription = $settings['site_description_' . $currentLang] ?? ($settings['site_description'] ?? '');
$siteKeywords = $settings['site_keywords'] ?? '';
$siteFavicon = $settings['site_favicon'] ?? '';

// Build full page title
if (empty($pageTitle)) {
    $fullPageTitle = $siteTitle;
} else {
    $fullPageTitle = $pageTitle . ' - ' . $siteTitle;
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($currentLang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($fullPageTitle); ?></title>
    <?php if ($siteDescription): ?>
        <meta name="description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <?php endif; ?>
    <?php if ($siteKeywords): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($siteKeywords); ?>">
    <?php endif; ?>
    <?php if ($siteFavicon): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($siteFavicon); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

