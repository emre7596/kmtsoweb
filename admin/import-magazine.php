<?php
// Increase PHP limits for large file uploads
@ini_set('upload_max_filesize', '100M');
@ini_set('post_max_size', '100M');
@ini_set('max_file_uploads', '1000');
@ini_set('max_execution_time', '600');
@ini_set('max_input_time', '600');
@ini_set('memory_limit', '512M');

session_start();
require_once '../config/database.php';

// Check if user is logged in (add your auth check here)
// if (!isset($_SESSION['admin_logged_in'])) {
//     die('Unauthorized');
// }

$pdo = getDBConnection();

// Create tables if not exist
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazines (
            id INT AUTO_INCREMENT PRIMARY KEY,
            issue_number INT NOT NULL,
            title_tr VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            cover_image VARCHAR(500),
            html_path VARCHAR(500) COMMENT 'HTML dergi dosyasının yolu (index.html)',
            publication_date DATE,
            description_tr TEXT,
            description_en TEXT,
            sort_order INT DEFAULT 0,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_issue_number (issue_number),
            INDEX idx_status (status),
            INDEX idx_sort_order (sort_order),
            UNIQUE KEY unique_issue_number (issue_number)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    
    // Add html_path column if table exists
    try {
        $pdo->exec("ALTER TABLE women_entrepreneurs_magazines ADD COLUMN html_path VARCHAR(500) AFTER cover_image");
    } catch (PDOException $e) {
        // Column might already exist, ignore
    }
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS women_entrepreneurs_magazine_pages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            magazine_id INT NOT NULL,
            page_number INT NOT NULL,
            image_url VARCHAR(500) NOT NULL,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_magazine_id (magazine_id),
            INDEX idx_page_number (page_number),
            INDEX idx_sort_order (sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}

// Recursive directory copy function
function copyDirectory($source, $dest) {
    if (!is_dir($dest)) {
        mkdir($dest, 0755, true);
    }
    
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    foreach ($iterator as $item) {
        $destPath = $dest . DIRECTORY_SEPARATOR . $iterator->getSubPathName();
        
        if ($item->isDir()) {
            if (!is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
        } else {
            copy($item, $destPath);
        }
    }
    
    return true;
}

// Recursive directory delete function
function deleteDirectory($dir) {
    if (!is_dir($dir)) {
        return false;
    }
    
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    
    foreach ($files as $fileinfo) {
        $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
        $todo($fileinfo->getRealPath());
    }
    
    return rmdir($dir);
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import'])) {
    $issueNumber = intval($_POST['issue_number'] ?? 1);
    $titleTr = $_POST['title_tr'] ?? '';
    $titleEn = $_POST['title_en'] ?? '';
    $publicationDate = $_POST['publication_date'] ?? date('Y-m-d');
    $uploadMethod = $_POST['upload_method'] ?? 'folder';
    
    // Create temporary directory to extract uploaded files
    $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'magazine_import_' . uniqid();
    if (!mkdir($tempDir, 0755, true)) {
        $error = 'Geçici klasör oluşturulamadı';
    } else {
        try {
            $uploadedFiles = [];
            $debugInfo = [];
            
            if ($uploadMethod === 'zip') {
                // Handle ZIP file upload
                if (!isset($_FILES['magazine_zip']) || $_FILES['magazine_zip']['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Lütfen bir ZIP dosyası seçin';
                    deleteDirectory($tempDir);
                } else {
                    $zipFile = $_FILES['magazine_zip']['tmp_name'];
                    
                    // Check if ZipArchive is available
                    if (!class_exists('ZipArchive')) {
                        throw new Exception("ZIP desteği aktif değil. Lütfen PHP'de ZipArchive extension'ını etkinleştirin.");
                    }
                    
                    $zip = new ZipArchive();
                    
                    if ($zip->open($zipFile) === TRUE) {
                        // Extract all files to temp directory
                        $zip->extractTo($tempDir);
                        $zip->close();
                        
                        $debugInfo[] = "ZIP dosyası başarıyla açıldı ve $tempDir dizinine çıkarıldı";
                        
                        // List extracted files
                        $iterator = new RecursiveIteratorIterator(
                            new RecursiveDirectoryIterator($tempDir, RecursiveDirectoryIterator::SKIP_DOTS),
                            RecursiveIteratorIterator::SELF_FIRST
                        );
                        
                        foreach ($iterator as $file) {
                            if ($file->isFile()) {
                                $relativePath = str_replace($tempDir . DIRECTORY_SEPARATOR, '', $file->getPathname());
                                $uploadedFiles[] = $relativePath;
                            }
                        }
                        
                        $debugInfo[] = "ZIP'ten " . count($uploadedFiles) . " dosya çıkarıldı";
                    } else {
                        throw new Exception("ZIP dosyası açılamadı. Lütfen geçerli bir ZIP dosyası seçin.");
                    }
                }
            } else {
                // Handle folder upload (existing code)
                // Check if files were uploaded
                if (!isset($_FILES['magazine_folder'])) {
                    $error = 'Lütfen bir klasör seçin';
                    deleteDirectory($tempDir);
                } else {
                    // Check upload errors
                    $uploadError = $_FILES['magazine_folder']['error'];
                    if (is_array($uploadError)) {
                        // Multiple files - check if any file has error
                        $hasError = false;
                        foreach ($uploadError as $err) {
                            if ($err !== UPLOAD_ERR_OK) {
                                $hasError = true;
                                break;
                            }
                        }
                        if ($hasError) {
                            $error = 'Dosya yükleme hatası oluştu';
                        }
                    } else {
                        if ($uploadError !== UPLOAD_ERR_OK) {
                            $error = 'Dosya yükleme hatası: ' . $uploadError;
                        }
                    }
                    
                    if (empty($error)) {
                        // Process uploaded files
                        if (isset($_FILES['magazine_folder']['tmp_name'])) {
                            $files = $_FILES['magazine_folder'];
                            
                            // Check if it's a single file or multiple files
                            if (is_array($files['tmp_name'])) {
                                $fileCount = count($files['tmp_name']);
                            } else {
                                $fileCount = 1;
                            }
                            
                            // Check max_file_uploads limit
                            $maxFileUploads = ini_get('max_file_uploads');
                            if ($fileCount > $maxFileUploads) {
                                throw new Exception("Çok fazla dosya yüklenmeye çalışılıyor. Maksimum: $maxFileUploads, Yüklenen: $fileCount. Lütfen php.ini dosyasında 'max_file_uploads' değerini artırın.");
                            }
                            
                            // Create directory structure
                            $successCount = 0;
                            $errorCount = 0;
                            
                            for ($i = 0; $i < $fileCount; $i++) {
                                $tmpName = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
                                $name = is_array($files['name']) ? $files['name'][$i] : $files['name'];
                                $error = is_array($files['error']) ? $files['error'][$i] : $files['error'];
                                
                                // Skip if upload error
                                if ($error !== UPLOAD_ERR_OK) {
                                    $errorCount++;
                                    $debugInfo[] = "Hata: $name (Error code: $error)";
                                    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
                                        throw new Exception("Dosya boyutu çok büyük. Lütfen php.ini dosyasında 'upload_max_filesize' ve 'post_max_size' değerlerini artırın.");
                                    }
                                    continue;
                                }
                                
                                // Normalize path separators
                                $name = str_replace('\\', DIRECTORY_SEPARATOR, $name);
                                
                                // Build target path
                                $targetPath = $tempDir . DIRECTORY_SEPARATOR . $name;
                                
                                // Debug: log index.html specifically
                                if (strtolower(basename($name)) === 'index.html') {
                                    $debugInfo[] = "index.html yolu: $name -> $targetPath";
                                }
                                
                                // Create directory if needed
                                $targetDir = dirname($targetPath);
                                
                                // Special handling for root files
                                if ($targetDir === '.' || $targetDir === $tempDir || !is_dir($targetDir)) {
                                    if (strpos($name, DIRECTORY_SEPARATOR) === false) {
                                        $targetDir = $tempDir;
                                        $targetPath = $tempDir . DIRECTORY_SEPARATOR . $name;
                                    } else {
                                        if (!is_dir($targetDir)) {
                                            if (!mkdir($targetDir, 0755, true)) {
                                                $errorCount++;
                                                $debugInfo[] = "Klasör oluşturulamadı: $targetDir";
                                                continue;
                                            }
                                        }
                                    }
                                }
                                
                                // Verify tmp file exists before moving
                                if (!file_exists($tmpName)) {
                                    $errorCount++;
                                    $debugInfo[] = "Geçici dosya bulunamadı: $tmpName (Dosya: $name)";
                                    continue;
                                }
                                
                                // Move uploaded file
                                if (move_uploaded_file($tmpName, $targetPath)) {
                                    $uploadedFiles[] = $name;
                                    $successCount++;
                                    if (strtolower(basename($name)) === 'index.html') {
                                        $debugInfo[] = "✓ index.html yüklendi: $name -> $targetPath";
                                    }
                                } else {
                                    $errorCount++;
                                    $debugInfo[] = "Yükleme başarısız: $name -> $targetPath";
                                }
                            }
                            
                            if ($successCount === 0) {
                                $debugMsg = !empty($debugInfo) ? '<br>Debug: ' . implode('<br>', array_slice($debugInfo, 0, 10)) : '';
                                throw new Exception("Hiçbir dosya yüklenemedi. Lütfen PHP ayarlarını kontrol edin." . $debugMsg);
                            }
                            
                            // Log summary
                            $debugInfo[] = "Toplam: $fileCount dosya, Başarılı: $successCount, Hatalı: $errorCount";
                            
                            if ($errorCount > 0) {
                                $debugInfo[] = "Uyarı: $errorCount dosya yüklenemedi, ancak $successCount dosya başarıyla yüklendi.";
                            }
                        } else {
                            throw new Exception("Dosya yükleme hatası. Lütfen klasörü tekrar seçin.");
                        }
                    }
                }
            }
            
            // Continue with index.html check for both methods
            if (empty($error)) {
                // Check if index.html exists (search recursively)
                $indexFile = null;
                
                // First, verify tempDir exists and has files
                if (!is_dir($tempDir)) {
                    throw new Exception("Geçici dizin oluşturulamadı: $tempDir");
                }
                
                // List all files in tempDir for debugging
                $tempDirFiles = [];
                if (is_dir($tempDir)) {
                    $tempDirFiles = array_diff(scandir($tempDir), ['.', '..']);
                }
                
                $debugInfo[] = "Geçici dizin: $tempDir";
                $debugInfo[] = "Geçici dizin içeriği: " . implode(', ', $tempDirFiles);
                
                // Check root directory first (multiple case variations)
                $possiblePaths = [
                    $tempDir . DIRECTORY_SEPARATOR . 'index.html',
                    $tempDir . DIRECTORY_SEPARATOR . 'INDEX.html',
                    $tempDir . DIRECTORY_SEPARATOR . 'Index.html',
                    $tempDir . DIRECTORY_SEPARATOR . 'index.HTML',
                ];
                
                foreach ($possiblePaths as $path) {
                    if (file_exists($path) && is_file($path)) {
                        $indexFile = $path;
                        $debugInfo[] = "✓ index.html bulundu (root): $path";
                        break;
                    }
                }
                
                // If not found in root, search in subdirectories recursively
                if (!$indexFile) {
                    if (is_dir($tempDir)) {
                        $iterator = new RecursiveIteratorIterator(
                            new RecursiveDirectoryIterator($tempDir, RecursiveDirectoryIterator::SKIP_DOTS),
                            RecursiveIteratorIterator::SELF_FIRST
                        );
                        
                        foreach ($iterator as $file) {
                            if ($file->isFile()) {
                                $fileName = strtolower($file->getFilename());
                                if ($fileName === 'index.html') {
                                    $indexFile = $file->getPathname();
                                    $relativePath = str_replace($tempDir . DIRECTORY_SEPARATOR, '', $indexFile);
                                    $debugInfo[] = "✓ index.html bulundu (alt klasör): $relativePath";
                                    break;
                                }
                            }
                        }
                    }
                }
                
                    if (!$indexFile) {
                    // List some files for debugging
                    $allFiles = [];
                    $htmlFiles = [];
                    if (is_dir($tempDir)) {
                        $iterator = new RecursiveIteratorIterator(
                            new RecursiveDirectoryIterator($tempDir, RecursiveDirectoryIterator::SKIP_DOTS),
                            RecursiveIteratorIterator::SELF_FIRST
                        );
                        
                        foreach ($iterator as $file) {
                            if ($file->isFile()) {
                                $relativePath = str_replace($tempDir . DIRECTORY_SEPARATOR, '', $file->getPathname());
                                $allFiles[] = $relativePath;
                                
                                // Check for any HTML files
                                if (strtolower($file->getExtension()) === 'html') {
                                    $htmlFiles[] = $relativePath;
                                }
                            }
                        }
                    }
                    
                    $fileList = count($allFiles) > 0 
                        ? 'Yüklenen dosyalar (' . count($allFiles) . '): ' . implode(', ', array_slice($allFiles, 0, 30)) . 
                          (count($allFiles) > 30 ? ' ... ve ' . (count($allFiles) - 30) . ' dosya daha' : '')
                        : 'Hiçbir dosya yüklenemedi.';
                    
                    $htmlList = count($htmlFiles) > 0
                        ? '<br><br><strong>HTML dosyaları bulundu:</strong> ' . implode(', ', $htmlFiles)
                        : '<br><br><strong style="color: #dc3545;">Hiçbir HTML dosyası bulunamadı!</strong>';
                    
                    $debugMsg = !empty($debugInfo) ? '<br><br><strong>Debug bilgisi:</strong><br>' . implode('<br>', array_slice($debugInfo, 0, 20)) : '';
                    
                    // Check if tempDir exists and has content
                    $tempDirInfo = '';
                    if (is_dir($tempDir)) {
                        $tempDirContents = scandir($tempDir);
                        $tempDirFiles = array_filter($tempDirContents, function($item) use ($tempDir) {
                            return $item !== '.' && $item !== '..' && is_file($tempDir . DIRECTORY_SEPARATOR . $item);
                        });
                        $tempDirInfo = '<br><br><strong>Geçici dizin içeriği:</strong> ' . implode(', ', $tempDirFiles);
                    }
                    
                    $error = 'index.html dosyası bulunamadı.<br><br>' . $fileList . $htmlList . $tempDirInfo . $debugMsg . '<br><br>Lütfen klasörün içinde index.html olduğundan emin olun.';
                    // Clean up temp directory
                    deleteDirectory($tempDir);
                } else {
                    // Check if magazine already exists
                    $stmt = $pdo->prepare("SELECT id FROM women_entrepreneurs_magazines WHERE issue_number = ?");
                    $stmt->execute([$issueNumber]);
                    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($existing) {
                        $magazineId = $existing['id'];
                        // Update magazine
                        $stmt = $pdo->prepare("UPDATE women_entrepreneurs_magazines SET title_tr = ?, title_en = ?, publication_date = ? WHERE id = ?");
                        $stmt->execute([$titleTr ?: "Kadın Girişimciler Dergisi $issueNumber. Sayı", 
                                       $titleEn ?: "Women Entrepreneurs Magazine Issue $issueNumber", 
                                       $publicationDate, 
                                       $magazineId]);
                    } else {
                        // Create new magazine
                        $stmt = $pdo->prepare("INSERT INTO women_entrepreneurs_magazines (issue_number, title_tr, title_en, publication_date, sort_order, status) VALUES (?, ?, ?, ?, ?, 'active')");
                        $stmt->execute([$issueNumber, 
                                       $titleTr ?: "Kadın Girişimciler Dergisi $issueNumber. Sayı", 
                                       $titleEn ?: "Women Entrepreneurs Magazine Issue $issueNumber", 
                                       $publicationDate, 
                                       $issueNumber]);
                        $magazineId = $pdo->lastInsertId();
                    }
                    
                    // Create upload directory for this magazine
                    $uploadDir = __DIR__ . '/../uploads/women-entrepreneurs-magazines/issues/' . $magazineId . '/';
                    
                    // Remove old directory if exists
                    if (is_dir($uploadDir)) {
                        // Delete old files
                        $files = new RecursiveIteratorIterator(
                            new RecursiveDirectoryIterator($uploadDir, RecursiveDirectoryIterator::SKIP_DOTS),
                            RecursiveIteratorIterator::CHILD_FIRST
                        );
                        
                        foreach ($files as $fileinfo) {
                            $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                            $todo($fileinfo->getRealPath());
                        }
                        rmdir($uploadDir);
                    }
                    
                    // Copy entire directory structure from temp to upload directory
                    if (copyDirectory($tempDir, $uploadDir)) {
                        // Find index.html in the copied directory (it might be in a subdirectory)
                        $copiedIndexFile = null;
                        $iterator = new RecursiveIteratorIterator(
                            new RecursiveDirectoryIterator($uploadDir, RecursiveDirectoryIterator::SKIP_DOTS),
                            RecursiveIteratorIterator::SELF_FIRST
                        );
                        
                        foreach ($iterator as $file) {
                            if ($file->isFile() && strtolower($file->getFilename()) === 'index.html') {
                                $copiedIndexFile = $file->getPathname();
                                break;
                            }
                        }
                        
                        if (!$copiedIndexFile) {
                            throw new Exception("index.html dosyası kopyalanamadı veya bulunamadı.");
                        }
                        
                        // Set HTML path relative to root (convert backslashes to forward slashes)
                        $htmlPath = str_replace(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR, '', $copiedIndexFile);
                        $htmlPath = str_replace('\\', '/', $htmlPath);
                        
                        // Try to find cover image (shot.png or first page)
                        $coverImage = null;
                        $shotFile = $uploadDir . 'files' . DIRECTORY_SEPARATOR . 'shot.png';
                        $pageDir = $uploadDir . 'files' . DIRECTORY_SEPARATOR . 'page';
                        
                        if (file_exists($shotFile)) {
                            $coverDir = __DIR__ . '/../uploads/women-entrepreneurs-magazines/covers/';
                            if (!is_dir($coverDir)) {
                                mkdir($coverDir, 0755, true);
                            }
                            $coverFileName = 'cover-' . $magazineId . '-' . uniqid() . '.png';
                            $coverDest = $coverDir . $coverFileName;
                            
                            if (copy($shotFile, $coverDest)) {
                                $coverImage = 'uploads/women-entrepreneurs-magazines/covers/' . $coverFileName;
                            }
                        } elseif (is_dir($pageDir)) {
                            // Use first page as cover
                            $jpgFiles = glob($pageDir . DIRECTORY_SEPARATOR . '*.jpg');
                            if (!empty($jpgFiles)) {
                                natsort($jpgFiles);
                                $firstPage = reset($jpgFiles);
                                
                                $coverDir = __DIR__ . '/../uploads/women-entrepreneurs-magazines/covers/';
                                if (!is_dir($coverDir)) {
                                    mkdir($coverDir, 0755, true);
                                }
                                $coverFileName = 'cover-' . $magazineId . '-' . uniqid() . '.jpg';
                                $coverDest = $coverDir . $coverFileName;
                                
                                if (copy($firstPage, $coverDest)) {
                                    $coverImage = 'uploads/women-entrepreneurs-magazines/covers/' . $coverFileName;
                                }
                            }
                        }
                        
                        // Update magazine with HTML path and cover
                        $stmt = $pdo->prepare("UPDATE women_entrepreneurs_magazines SET html_path = ?, cover_image = ? WHERE id = ?");
                        $stmt->execute([$htmlPath, $coverImage, $magazineId]);
                        
                        $message = "Başarıyla yüklendi! Tüm dergi dosyaları (HTML, JavaScript, CSS, resimler) içe aktarıldı. Dergi artık tam özellikli olarak görüntülenebilir.";
                        
                        // Clean up temp directory
                        deleteDirectory($tempDir);
                    } else {
                        $error = 'Dosyalar kopyalanırken hata oluştu';
                        deleteDirectory($tempDir);
                    }
                }
            }
        } catch (Exception $e) {
            $error = 'Hata: ' . $e->getMessage();
            if (isset($tempDir) && is_dir($tempDir)) {
                deleteDirectory($tempDir);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dergi İçe Aktarma</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 40px;
        }
        h1 {
            color: #1a4d7a;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: #1a4d7a;
        }
        input[type="file"] {
            cursor: pointer;
        }
        .btn {
            background: #1a4d7a;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #153d5f;
        }
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .info-box strong {
            color: #1a4d7a;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-upload"></i> Dijital Dergi İçe Aktarma (HTML)</h1>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="info-box">
            <strong><i class="fas fa-info-circle"></i> Bilgi:</strong><br>
            Bu araç, tüm dergi klasörünü (HTML, JavaScript, CSS, resimler) sisteme yükler.<br>
            <strong>Gereksinim:</strong> Klasörün içinde <code>index.html</code> dosyası olmalıdır.<br>
            <strong>Yükleme Yöntemleri:</strong><br>
            • <strong>ZIP Dosyası Yükle (Önerilen):</strong> Klasörü ZIP olarak sıkıştırıp yükleyin. Tüm dosyalar (index.html dahil) garantili olarak yüklenir.<br>
            • <strong>Klasör Seç:</strong> Doğrudan klasör seçin. Bazı tarayıcılarda ana dizindeki dosyalar seçilmeyebilir.<br>
            <strong>Not:</strong> Tüm klasör yapısı korunur, animasyonlar ve interaktif özellikler çalışır.
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Yükleme Yöntemi *</label>
                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="radio" name="upload_method" value="folder" id="method_folder" checked onchange="toggleUploadMethod()">
                        <span>Klasör Seç</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="radio" name="upload_method" value="zip" id="method_zip" onchange="toggleUploadMethod()">
                        <span>ZIP Dosyası Yükle (Önerilen)</span>
                    </label>
                </div>
            </div>
            
            <div class="form-group" id="folder-upload-section">
                <label for="magazine_folder">Dergi Klasörü Seç *</label>
                <input type="file" id="magazine_folder" name="magazine_folder" 
                       webkitdirectory directory multiple
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; cursor: pointer;">
                <small style="color: #666; font-size: 12px; display: block; margin-top: 5px;">
                    <i class="fas fa-folder-open"></i> Dergi klasörünü seçin (index.html içeren klasör). 
                    <strong style="color: #dc3545;">Not:</strong> Bazı tarayıcılarda ana dizindeki dosyalar seçilmeyebilir. Bu durumda ZIP yükleme yöntemini kullanın.
                </small>
                <div id="selected-folder" style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 6px; display: none;">
                    <strong>Seçilen klasör:</strong> <span id="folder-name"></span>
                </div>
            </div>
            
            <div class="form-group" id="zip-upload-section" style="display: none;">
                <label for="magazine_zip">ZIP Dosyası Seç *</label>
                <input type="file" id="magazine_zip" name="magazine_zip" 
                       accept=".zip"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; cursor: pointer;">
                <small style="color: #666; font-size: 12px; display: block; margin-top: 5px;">
                    <i class="fas fa-file-archive"></i> Dergi klasörünü ZIP olarak sıkıştırın ve yükleyin. Tüm dosyalar (index.html dahil) korunur.
                    <br><strong>Nasıl yapılır:</strong> Klasöre sağ tıklayın → "Sıkıştır" veya "ZIP'e gönder" → Oluşan ZIP dosyasını seçin.
                </small>
                <div id="selected-zip" style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 6px; display: none;">
                    <strong>Seçilen dosya:</strong> <span id="zip-name"></span>
                </div>
            </div>
            
            <div class="form-group">
                <label for="issue_number">Dergi Sayısı *</label>
                <input type="number" id="issue_number" name="issue_number" value="2" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="title_tr">Başlık (Türkçe)</label>
                <input type="text" id="title_tr" name="title_tr" 
                       placeholder="Otomatik: Kadın Girişimciler Dergisi X. Sayı">
            </div>
            
            <div class="form-group">
                <label for="title_en">Başlık (İngilizce)</label>
                <input type="text" id="title_en" name="title_en" 
                       placeholder="Otomatik: Women Entrepreneurs Magazine Issue X">
            </div>
            
            <div class="form-group">
                <label for="publication_date">Yayın Tarihi</label>
                <input type="date" id="publication_date" name="publication_date" 
                       value="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <button type="submit" name="import" class="btn">
                <i class="fas fa-upload"></i> Dergiyi İçe Aktar (Tüm Dosyalar)
            </button>
        </form>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
            <a href="pages.php?action=edit&file=kadin-girisimciler.php" style="color: #1a4d7a; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Dergi Yönetimine Dön
            </a>
        </div>
    </div>
    
    <script>
        function toggleUploadMethod() {
            const method = document.querySelector('input[name="upload_method"]:checked').value;
            const folderSection = document.getElementById('folder-upload-section');
            const zipSection = document.getElementById('zip-upload-section');
            const folderInput = document.getElementById('magazine_folder');
            const zipInput = document.getElementById('magazine_zip');
            
            if (method === 'zip') {
                folderSection.style.display = 'none';
                zipSection.style.display = 'block';
                folderInput.removeAttribute('required');
                zipInput.setAttribute('required', 'required');
            } else {
                folderSection.style.display = 'block';
                zipSection.style.display = 'none';
                zipInput.removeAttribute('required');
                folderInput.setAttribute('required', 'required');
            }
        }
        
        document.getElementById('magazine_zip').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                document.getElementById('zip-name').textContent = file.name + ' (' + fileSize + ' MB)';
                document.getElementById('selected-zip').style.display = 'block';
            } else {
                document.getElementById('selected-zip').style.display = 'none';
            }
        });
        
        document.getElementById('magazine_folder').addEventListener('change', function(e) {
            const files = e.target.files;
            if (files.length > 0) {
                // Get folder name from first file's path
                const firstFile = files[0];
                const path = firstFile.webkitRelativePath || firstFile.name;
                const folderName = path.split('/')[0] || path.split('\\')[0];
                
                // Check if index.html is in the file list and find its location
                let hasIndexHtml = false;
                let indexHtmlPath = '';
                let rootFiles = [];
                
                for (let i = 0; i < files.length; i++) {
                    const filePath = files[i].webkitRelativePath || files[i].name;
                    const fileName = filePath.split('/').pop() || filePath.split('\\').pop();
                    
                    if (fileName.toLowerCase() === 'index.html') {
                        hasIndexHtml = true;
                        indexHtmlPath = filePath;
                    }
                    
                    // Check if it's a root file (no subdirectory or just filename)
                    // webkitdirectory gives paths like "filename" for root files or "folder/filename" for subdirectory files
                    const pathParts = filePath.split('/').length > 1 ? filePath.split('/') : filePath.split('\\');
                    if (pathParts.length === 1) {
                        // Root level file
                        rootFiles.push(fileName);
                    }
                }
                
                let statusText = folderName;
                if (!hasIndexHtml) {
                    statusText += ' <span style="color: #dc3545;">⚠️ index.html bulunamadı!</span>';
                } else {
                    // Check if index.html is in root or subdirectory
                    const isInRoot = indexHtmlPath.indexOf('/') === -1 && indexHtmlPath.indexOf('\\') === -1;
                    if (isInRoot) {
                        statusText += ' <span style="color: #28a745;">✓ index.html bulundu (ana dizinde)</span>';
                    } else {
                        statusText += ' <span style="color: #ff9800;">⚠️ index.html bulundu ama alt klasörde: ' + indexHtmlPath + '</span>';
                    }
                }
                
                if (rootFiles.length > 0) {
                    statusText += '<br><small>Ana dizin dosyaları (' + rootFiles.length + '): ' + rootFiles.slice(0, 5).join(', ') + (rootFiles.length > 5 ? '...' : '') + '</small>';
                } else if (hasIndexHtml) {
                    // If index.html found but no root files, it might be in a subdirectory
                    statusText += '<br><small style="color: #666;">Ana dizinde dosya görünmüyor, ancak index.html bulundu. Dosyalar alt klasörlerde olabilir.</small>';
                } else {
                    statusText += '<br><small style="color: #dc3545;">⚠️ Ana dizinde dosya görünmüyor. Klasörü tekrar seçin ve tüm dosyaların seçildiğinden emin olun.</small>';
                }
                
                document.getElementById('folder-name').innerHTML = statusText;
                document.getElementById('selected-folder').style.display = 'block';
            } else {
                document.getElementById('selected-folder').style.display = 'none';
            }
        });
    </script>
</body>
</html>
