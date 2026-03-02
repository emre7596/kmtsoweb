<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$committeeFilter = trim((string)($_GET['committee'] ?? ($_POST['committee_filter'] ?? '')));
$searchQuery = trim((string)($_GET['q'] ?? ($_POST['search_q'] ?? '')));
$statusFilter = trim((string)($_GET['status'] ?? ($_POST['status_filter'] ?? '')));
$committeeFilter = preg_replace('/[^0-9]/', '', $committeeFilter);
if ($committeeFilter !== '') {
    $committeeFilter = str_pad((string)((int)$committeeFilter), 2, '0', STR_PAD_LEFT);
}
if (!in_array($statusFilter, ['', 'active', 'inactive'], true)) {
    $statusFilter = '';
}
$message = '';
$messageType = '';

function buildMembersListUrl($message = '', $messageType = '', $committeeFilter = '', $searchQuery = '', $statusFilter = '')
{
    $query = ['action' => 'list'];
    if ($committeeFilter !== '') {
        $query['committee'] = $committeeFilter;
    }
    if ($searchQuery !== '') {
        $query['q'] = $searchQuery;
    }
    if ($statusFilter !== '') {
        $query['status'] = $statusFilter;
    }
    if ($message !== '') {
        $query['msg'] = $message;
    }
    if ($messageType !== '') {
        $query['mt'] = $messageType;
    }
    return 'professional-committee-members.php?' . http_build_query($query);
}

if ($message === '' && isset($_GET['msg'])) {
    $message = (string)$_GET['msg'];
    $messageType = (string)($_GET['mt'] ?? 'success');
    if (!in_array($messageType, ['success', 'error', 'info', 'warning'], true)) {
        $messageType = 'success';
    }
}

// Handle file upload for member image
$uploadedImageUrl = '';
if (isset($_FILES['member_image']) && $_FILES['member_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/professional-committee-members/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['member_image'];
    $fileType = $file['type'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($fileExt, $allowedExtensions) && in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
        $newFileName = 'committee_member_' . uniqid() . '_' . time() . '.' . $fileExt;
        $uploadPath = $uploadDir . $newFileName;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $uploadedImageUrl = 'uploads/professional-committee-members/' . $newFileName;
        } else {
            $message = 'Resim yüklenirken bir hata oluştu.';
            $messageType = 'error';
        }
    } else {
        $message = 'Geçersiz dosya formatı veya dosya boyutu çok büyük. İzin verilen formatlar: JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)';
        $messageType = 'error';
    }
}

// Handle Excel/CSV import
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_excel'])) {
    if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['excel_file'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($fileExt, ['csv', 'xls', 'xlsx'])) {
            $tmpPath = $file['tmp_name'];
            $importedCount = 0;
            $errorCount = 0;
            
            try {
                $pdo->beginTransaction();
                
                if ($fileExt === 'csv') {
                    // CSV import
                    $handle = fopen($tmpPath, 'r');
                    $header = fgetcsv($handle); // Skip header
                    
                    while (($data = fgetcsv($handle)) !== false) {
                        if (count($data) >= 4) {
                            // Expected format: Komite, Pozisyon, İsim, Şirket, E-posta (optional)
                            $committeeNumber = trim($data[0] ?? '');
                            $position = trim($data[1] ?? '');
                            $name = trim($data[2] ?? '');
                            $company = trim($data[3] ?? '');
                            $email = trim($data[4] ?? '');
                            
                            if (!empty($name) && !empty($committeeNumber)) {
                                // Extract committee name from number
                                $committeeName = '';
                                if (strpos($committeeNumber, '01') !== false || $committeeNumber === '01') {
                                    $committeeName = 'İplik Sanayi';
                                } elseif (strpos($committeeNumber, '02') !== false || $committeeNumber === '02') {
                                    $committeeName = 'Dokuma ve Boya Kasar Sanayi';
                                } elseif (strpos($committeeNumber, '03') !== false || $committeeNumber === '03') {
                                    $committeeName = 'Örme ve Konfeksiyon Sanayi';
                                }
                                // Add more committee mappings as needed
                                
                                $stmt = $pdo->prepare("
                                    INSERT INTO professional_committee_members 
                                    (name_tr, name_en, position_tr, position_en, committee_number, committee_tr, committee_en, company_tr, company_en, email, status) 
                                    VALUES 
                                    (:name_tr, :name_en, :position_tr, :position_en, :committee_number, :committee_tr, :committee_en, :company_tr, :company_en, :email, 'active')
                                    ON DUPLICATE KEY UPDATE
                                        position_tr = VALUES(position_tr),
                                        position_en = VALUES(position_en),
                                        committee_number = VALUES(committee_number),
                                        committee_tr = VALUES(committee_tr),
                                        company_tr = VALUES(company_tr),
                                        email = VALUES(email)
                                ");
                                
                                $stmt->execute([
                                    ':name_tr' => $name,
                                    ':name_en' => $name,
                                    ':position_tr' => $position ?: 'Meslek Komite Üyesi',
                                    ':position_en' => $position ?: 'Professional Committee Member',
                                    ':committee_number' => $committeeNumber,
                                    ':committee_tr' => $committeeNumber . '. KOMİTE - ' . $committeeName,
                                    ':committee_en' => $committeeNumber . '. COMMITTEE - ' . $committeeName,
                                    ':company_tr' => $company,
                                    ':company_en' => $company,
                                    ':email' => $email
                                ]);
                                
                                $importedCount++;
                            }
                        }
                    }
                    fclose($handle);
                } else {
                    // Excel import (XLS/XLSX)
                    $committeeMap = [
                        '01' => 'İplik Sanayi',
                        '02' => 'Dokuma ve Boya Kasar Sanayi',
                        '03' => 'Örme ve Konfeksiyon Sanayi',
                        '04' => 'Hazır Giyim Sanayi',
                        '05' => 'Deri ve Deri Ürünleri Sanayi',
                        '06' => 'Gıda Sanayi',
                        '07' => 'İnşaat Sanayi',
                        '08' => 'Mobilya Sanayi',
                        '09' => 'Yapı Sanayi',
                        '10' => 'Metal Sanayi',
                        '11' => 'Makine Sanayi',
                        '12' => 'Elektrik Elektronik Sanayi',
                        '13' => 'Kimya Sanayi',
                        '14' => 'Kağıt ve Basım Sanayi',
                        '15' => 'Plastik Sanayi',
                        '16' => 'Cam ve Seramik Sanayi',
                        '17' => 'Tarımsal Ürünler Ticareti',
                        '18' => 'Toptan Ticaret',
                        '19' => 'Perakende Ticaret',
                        '20' => 'Otomotiv ve Yan Ürünleri Ticareti',
                        '21' => 'Otomotiv ve Yan Ürünleri Ticareti',
                        '22' => 'Lojistik ve Taşımacılık',
                        '23' => 'Turizm ve Konaklama',
                        '24' => 'Reklam ve Tanıtım',
                        '25' => 'Sağlık Kuruluşları',
                        '26' => 'Eğitim Kuruluşları',
                        '27' => 'Hizmet Kuruluşları',
                        '28' => 'Yiyecek İçecek Hizmetleri',
                        '29' => 'Mühendislik Mimarlık Faaliyetleri'
                    ];
                    
                    // PhpSpreadsheet ile XLSX okuma
                    if (class_exists('PhpOffice\PhpSpreadsheet\IOFactory')) {
                        try {
                            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($tmpPath);
                            $reader->setReadDataOnly(true);
                            $spreadsheet = $reader->load($tmpPath);
                            $worksheet = $spreadsheet->getActiveSheet();
                            $highestRow = $worksheet->getHighestRow();
                            
                            // İlk satırı atla (başlık)
                            for ($row = 2; $row <= $highestRow; $row++) {
                                $committeeNumber = trim($worksheet->getCell('A' . $row)->getValue() ?? '');
                                $position = trim($worksheet->getCell('B' . $row)->getValue() ?? '');
                                $name = trim($worksheet->getCell('C' . $row)->getValue() ?? '');
                                $company = trim($worksheet->getCell('D' . $row)->getValue() ?? '');
                                $email = trim($worksheet->getCell('E' . $row)->getValue() ?? '');
                                
                                if (!empty($name) && !empty($committeeNumber)) {
                                    $cleanNumber = preg_replace('/[^0-9]/', '', $committeeNumber);
                                    $committeeName = $committeeMap[$cleanNumber] ?? '';
                                    
                                    $stmt = $pdo->prepare("
                                        INSERT INTO professional_committee_members 
                                        (name_tr, name_en, position_tr, position_en, committee_number, committee_tr, committee_en, company_tr, company_en, email, status) 
                                        VALUES 
                                        (:name_tr, :name_en, :position_tr, :position_en, :committee_number, :committee_tr, :committee_en, :company_tr, :company_en, :email, 'active')
                                        ON DUPLICATE KEY UPDATE
                                            position_tr = VALUES(position_tr),
                                            position_en = VALUES(position_en),
                                            committee_number = VALUES(committee_number),
                                            committee_tr = VALUES(committee_tr),
                                            company_tr = VALUES(company_tr),
                                            email = VALUES(email)
                                    ");
                                    
                                    $stmt->execute([
                                        ':name_tr' => $name,
                                        ':name_en' => $name,
                                        ':position_tr' => $position ?: 'Meslek Komite Üyesi',
                                        ':position_en' => $position ?: 'Professional Committee Member',
                                        ':committee_number' => $cleanNumber,
                                        ':committee_tr' => $cleanNumber . '. KOMİTE - ' . $committeeName,
                                        ':committee_en' => $cleanNumber . '. COMMITTEE - ' . $committeeName,
                                        ':company_tr' => $company,
                                        ':company_en' => $company,
                                        ':email' => $email
                                    ]);
                                    
                                    $importedCount++;
                                }
                            }
                        } catch (Exception $e) {
                            throw new Exception('Excel dosyası okunamadı: ' . $e->getMessage());
                        }
                    } else {
                        // PhpSpreadsheet yoksa, basit XLSX okuma (ZIP tabanlı)
                        if ($fileExt === 'xlsx' && class_exists('ZipArchive')) {
                            $zip = new ZipArchive();
                            if ($zip->open($tmpPath) === TRUE) {
                                // sharedStrings.xml'i oku
                                $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
                                $sharedStrings = [];
                                if ($sharedStringsXml) {
                                    $xml = simplexml_load_string($sharedStringsXml);
                                    if ($xml) {
                                        foreach ($xml->si as $si) {
                                            $sharedStrings[] = (string)$si->t;
                                        }
                                    }
                                }
                                
                                // sheet1.xml'i oku
                                $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
                                if ($sheetXml) {
                                    $xml = simplexml_load_string($sheetXml);
                                    if ($xml && isset($xml->sheetData->row)) {
                                        $rowIndex = 0;
                                        foreach ($xml->sheetData->row as $row) {
                                            $rowIndex++;
                                            if ($rowIndex == 1) continue; // Başlık satırını atla
                                            
                                            $cells = [];
                                            foreach ($row->c as $cell) {
                                                $cellRef = (string)$cell['r'];
                                                $cellValue = '';
                                                
                                                if (isset($cell->v)) {
                                                    $value = (string)$cell->v;
                                                    // Eğer t="s" ise shared string index'i
                                                    if (isset($cell['t']) && $cell['t'] == 's') {
                                                        $index = (int)$value;
                                                        $cellValue = $sharedStrings[$index] ?? '';
                                                    } else {
                                                        $cellValue = $value;
                                                    }
                                                }
                                                
                                                // Hücre referansından sütun numarasını çıkar (A=0, B=1, vb.)
                                                preg_match('/([A-Z]+)(\d+)/', $cellRef, $matches);
                                                if (isset($matches[1])) {
                                                    $col = 0;
                                                    for ($i = 0; $i < strlen($matches[1]); $i++) {
                                                        $col = $col * 26 + (ord($matches[1][$i]) - ord('A') + 1);
                                                    }
                                                    $cells[$col - 1] = $cellValue;
                                                }
                                            }
                                            
                                            if (count($cells) >= 3) {
                                                $committeeNumber = trim($cells[0] ?? '');
                                                $position = trim($cells[1] ?? '');
                                                $name = trim($cells[2] ?? '');
                                                $company = trim($cells[3] ?? '');
                                                $email = trim($cells[4] ?? '');
                                                
                                                if (!empty($name) && !empty($committeeNumber)) {
                                                    $cleanNumber = preg_replace('/[^0-9]/', '', $committeeNumber);
                                                    $committeeName = $committeeMap[$cleanNumber] ?? '';
                                                    
                                                    $stmt = $pdo->prepare("
                                                        INSERT INTO professional_committee_members 
                                                        (name_tr, name_en, position_tr, position_en, committee_number, committee_tr, committee_en, company_tr, company_en, email, status) 
                                                        VALUES 
                                                        (:name_tr, :name_en, :position_tr, :position_en, :committee_number, :committee_tr, :committee_en, :company_tr, :company_en, :email, 'active')
                                                        ON DUPLICATE KEY UPDATE
                                                            position_tr = VALUES(position_tr),
                                                            position_en = VALUES(position_en),
                                                            committee_number = VALUES(committee_number),
                                                            committee_tr = VALUES(committee_tr),
                                                            company_tr = VALUES(company_tr),
                                                            email = VALUES(email)
                                                    ");
                                                    
                                                    $stmt->execute([
                                                        ':name_tr' => $name,
                                                        ':name_en' => $name,
                                                        ':position_tr' => $position ?: 'Meslek Komite Üyesi',
                                                        ':position_en' => $position ?: 'Professional Committee Member',
                                                        ':committee_number' => $cleanNumber,
                                                        ':committee_tr' => $cleanNumber . '. KOMİTE - ' . $committeeName,
                                                        ':committee_en' => $cleanNumber . '. COMMITTEE - ' . $committeeName,
                                                        ':company_tr' => $company,
                                                        ':company_en' => $company,
                                                        ':email' => $email
                                                    ]);
                                                    
                                                    $importedCount++;
                                                }
                                            }
                                        }
                                    }
                                }
                                $zip->close();
                            } else {
                                throw new Exception('XLSX dosyası açılamadı. Lütfen dosyanın geçerli bir XLSX dosyası olduğundan emin olun.');
                            }
                        } else {
                            // XLS veya eski format - CSV olarak okumayı dene
                            $handle = @fopen($tmpPath, 'r');
                            if ($handle) {
                                $header = fgetcsv($handle); // Skip header
                                
                                while (($data = fgetcsv($handle)) !== false) {
                                    if (count($data) >= 4) {
                                        $committeeNumber = trim($data[0] ?? '');
                                        $position = trim($data[1] ?? '');
                                        $name = trim($data[2] ?? '');
                                        $company = trim($data[3] ?? '');
                                        $email = trim($data[4] ?? '');
                                        
                                        if (!empty($name) && !empty($committeeNumber)) {
                                            $cleanNumber = preg_replace('/[^0-9]/', '', $committeeNumber);
                                            $committeeName = $committeeMap[$cleanNumber] ?? '';
                                            
                                            $stmt = $pdo->prepare("
                                                INSERT INTO professional_committee_members 
                                                (name_tr, name_en, position_tr, position_en, committee_number, committee_tr, committee_en, company_tr, company_en, email, status) 
                                                VALUES 
                                                (:name_tr, :name_en, :position_tr, :position_en, :committee_number, :committee_tr, :committee_en, :company_tr, :company_en, :email, 'active')
                                                ON DUPLICATE KEY UPDATE
                                                    position_tr = VALUES(position_tr),
                                                    position_en = VALUES(position_en),
                                                    committee_number = VALUES(committee_number),
                                                    committee_tr = VALUES(committee_tr),
                                                    company_tr = VALUES(company_tr),
                                                    email = VALUES(email)
                                            ");
                                            
                                            $stmt->execute([
                                                ':name_tr' => $name,
                                                ':name_en' => $name,
                                                ':position_tr' => $position ?: 'Meslek Komite Üyesi',
                                                ':position_en' => $position ?: 'Professional Committee Member',
                                                ':committee_number' => $cleanNumber,
                                                ':committee_tr' => $cleanNumber . '. KOMİTE - ' . $committeeName,
                                                ':committee_en' => $cleanNumber . '. COMMITTEE - ' . $committeeName,
                                                ':company_tr' => $company,
                                                ':company_en' => $company,
                                                ':email' => $email
                                            ]);
                                            
                                            $importedCount++;
                                        }
                                    }
                                }
                                fclose($handle);
                            } else {
                                throw new Exception('Excel dosyası okunamadı. Lütfen CSV formatına dönüştürün veya PhpSpreadsheet kütüphanesi kurun.');
                            }
                        }
                    }
                }
                
                $pdo->commit();
                $message = "Excel/CSV import tamamlandı. $importedCount üye eklendi/güncellendi.";
                $messageType = 'success';
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = 'Import hatası: ' . $e->getMessage();
                $messageType = 'error';
            }
        } else {
            $message = 'Geçersiz dosya formatı. Sadece CSV, XLS, XLSX dosyaları desteklenir.';
            $messageType = 'error';
        }
    }
}

// Handle AJAX update order request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'update_order') {
    header('Content-Type: application/json');
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        if (isset($input['members']) && is_array($input['members'])) {
            $pdo->beginTransaction();
            foreach ($input['members'] as $member) {
                $stmt = $pdo->prepare("UPDATE professional_committee_members SET sort_order = :sort_order WHERE id = :id");
                $stmt->execute([
                    ':sort_order' => $member['sort_order'],
                    ':id' => $member['id']
                ]);
            }
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Sıralama güncellendi']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        // Get image URL to delete file
        $stmt = $pdo->prepare("SELECT image_url FROM professional_committee_members WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $member = $stmt->fetch();
        
        if ($member && $member['image_url']) {
            $filePath = '../' . $member['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM professional_committee_members WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        $message = 'Meslek komite üyesi başarıyla silindi.';
        $messageType = 'success';
        $redirectUrl = buildMembersListUrl(
            $message,
            $messageType,
            $committeeFilter,
            trim((string)($_POST['search_q'] ?? $searchQuery)),
            trim((string)($_POST['status_filter'] ?? $statusFilter))
        );
        header('Location: ' . $redirectUrl);
        exit;
    } elseif (isset($_POST['save'])) {
        $imageUrl = $uploadedImageUrl ?: ($_POST['image_url'] ?? '');
        
        $data = [
            ':name_tr' => $_POST['name_tr'],
            ':name_en' => $_POST['name_en'],
            ':position_tr' => $_POST['position_tr'] ?? 'Meslek Komite Üyesi',
            ':position_en' => $_POST['position_en'] ?? 'Professional Committee Member',
            ':committee_number' => $_POST['committee_number'] ?? '',
            ':committee_tr' => $_POST['committee_tr'] ?? '',
            ':committee_en' => $_POST['committee_en'] ?? '',
            ':company_tr' => $_POST['company_tr'] ?? '',
            ':company_en' => $_POST['company_en'] ?? '',
            ':image_url' => $imageUrl,
            ':bio_tr' => $_POST['bio_tr'] ?? '',
            ':bio_en' => $_POST['bio_en'] ?? '',
            ':email' => $_POST['email'] ?? '',
            ':phone' => $_POST['phone'] ?? '',
            ':phone2' => $_POST['phone2'] ?? '',
            ':sort_order' => $_POST['sort_order'] ?? 0,
            ':status' => $_POST['status'] ?? 'active'
        ];
        
        if ($id) {
            // Update existing member
            if ($imageUrl) {
                // Delete old image if new one is uploaded
                $stmt = $pdo->prepare("SELECT image_url FROM professional_committee_members WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $oldMember = $stmt->fetch();
                if ($oldMember && $oldMember['image_url'] && $oldMember['image_url'] !== $imageUrl) {
                    $oldFilePath = '../' . $oldMember['image_url'];
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            } else {
                // Keep existing image
                $stmt = $pdo->prepare("SELECT image_url FROM professional_committee_members WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $oldMember = $stmt->fetch();
                $data[':image_url'] = $oldMember['image_url'] ?? '';
            }
            
            $data[':id'] = $id;
            $stmt = $pdo->prepare("UPDATE professional_committee_members SET name_tr = :name_tr, name_en = :name_en, position_tr = :position_tr, position_en = :position_en, committee_number = :committee_number, committee_tr = :committee_tr, committee_en = :committee_en, company_tr = :company_tr, company_en = :company_en, image_url = :image_url, bio_tr = :bio_tr, bio_en = :bio_en, email = :email, phone = :phone, phone2 = :phone2, sort_order = :sort_order, status = :status WHERE id = :id");
            $message = 'Meslek komite üyesi başarıyla güncellendi.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO professional_committee_members (name_tr, name_en, position_tr, position_en, committee_number, committee_tr, committee_en, company_tr, company_en, image_url, bio_tr, bio_en, email, phone, phone2, sort_order, status) VALUES (:name_tr, :name_en, :position_tr, :position_en, :committee_number, :committee_tr, :committee_en, :company_tr, :company_en, :image_url, :bio_tr, :bio_en, :email, :phone, :phone2, :sort_order, :status)");
            $message = 'Meslek komite üyesi başarıyla eklendi.';
        }
        
        $stmt->execute($data);
        $messageType = 'success';
        $redirectUrl = buildMembersListUrl(
            $message,
            $messageType,
            trim((string)($_POST['committee_filter'] ?? $committeeFilter)),
            trim((string)($_POST['search_q'] ?? $searchQuery)),
            trim((string)($_POST['status_filter'] ?? $statusFilter))
        );
        header('Location: ' . $redirectUrl);
        exit;
    }
}

// Get member for edit
$member = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM professional_committee_members WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $member = $stmt->fetch();
    if (!$member) {
        $action = 'list';
    }
}

// Get all members for list - komiteye göre grupla
$members = [];
$committeeOptions = [];
if ($action === 'list') {
    $committeeOptions = $pdo->query("
        SELECT DISTINCT committee_number
        FROM professional_committee_members
        WHERE committee_number IS NOT NULL AND committee_number != ''
        ORDER BY CAST(committee_number AS UNSIGNED), committee_number
    ")->fetchAll(PDO::FETCH_COLUMN);

    $sql = "SELECT * FROM professional_committee_members WHERE 1=1";
    $params = [];
    if ($committeeFilter !== '') {
        $sql .= " AND (committee_number = :c1 OR committee_number = :c2)";
        $params[':c1'] = $committeeFilter;
        $params[':c2'] = (string)((int)$committeeFilter);
    }
    if ($searchQuery !== '') {
        $sql .= " AND (name_tr LIKE :q OR name_en LIKE :q OR company_tr LIKE :q OR position_tr LIKE :q OR email LIKE :q)";
        $params[':q'] = '%' . $searchQuery . '%';
    }
    if ($statusFilter !== '') {
        $sql .= " AND status = :status";
        $params[':status'] = $statusFilter;
    }
    $sql .= " ORDER BY CAST(committee_number AS UNSIGNED) ASC, committee_number ASC,
        CASE
            WHEN position_tr LIKE '%Başkan%' AND position_tr NOT LIKE '%Yardımcı%' THEN 1
            WHEN position_tr LIKE '%Başkan Yardımcı%' OR position_tr LIKE '%Bşk.Yrd%' THEN 2
            ELSE 3
        END,
        sort_order ASC, name_tr ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $members = $stmt->fetchAll();
}

$listFilters = array_filter([
    'committee' => $committeeFilter,
    'q' => $searchQuery,
    'status' => $statusFilter
], static function ($v) {
    return $v !== '' && $v !== null;
});
$listFilterQuery = http_build_query($listFilters);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meslek Komite Üyeleri - KMTSO Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <style>
        .committee-filter-wrap {
            margin-bottom: 12px;
        }
        .committee-filter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            padding: 12px;
        }
        .committee-filter-select {
            min-width: 160px;
            height: 44px;
            border: 1px solid #d0dbe8;
            border-radius: 12px;
            padding: 0 12px;
            background: #fff;
            color: #1f2937;
            font-size: 14px;
        }
        .committee-filter-input {
            min-width: 280px;
            flex: 1;
            height: 44px;
            border-radius: 12px;
        }
        @media (max-width: 768px) {
            .committee-filter-select,
            .committee-filter-input,
            .committee-filter-form .btn {
                width: 100%;
                min-width: 0;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Meslek Komite Üyeleri</h1>
                <?php if ($action === 'list'): ?>
                    <div style="display: flex; gap: 10px;">
                        <a href="?action=add<?php echo $listFilterQuery !== '' ? '&' . $listFilterQuery : ''; ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Yeni Üye Ekle
                        </a>
                        <div style="display: flex; gap: 10px;">
                            <a href="download-committee-template.php" class="btn btn-info">
                                <i class="fas fa-download"></i> Excel Şablonu İndir (XLSX)
                            </a>
                            <button type="button" class="btn btn-success" onclick="document.getElementById('excelImportModal').style.display='block'">
                                <i class="fas fa-file-excel"></i> Excel'den Yükle
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="professional-committee-members.php<?php echo $listFilterQuery !== '' ? '?' . $listFilterQuery : ''; ?>" class="btn btn-secondary">Listeye Dön</a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="table-container committee-filter-wrap">
                    <form method="GET" action="" class="admin-search-form committee-filter-form">
                        <input type="hidden" name="action" value="list">
                        <select name="committee" class="committee-filter-select">
                            <option value="">Tum Komiteler</option>
                            <?php foreach ($committeeOptions as $opt): ?>
                                <?php $normalizedOpt = str_pad((string)((int)$opt), 2, '0', STR_PAD_LEFT); ?>
                                <option value="<?php echo htmlspecialchars($normalizedOpt); ?>" <?php echo $committeeFilter === $normalizedOpt ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($normalizedOpt); ?>. Komite
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="status" class="committee-filter-select">
                            <option value="">Tum Durumlar</option>
                            <option value="active" <?php echo $statusFilter === 'active' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="inactive" <?php echo $statusFilter === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                        </select>
                        <input
                            type="text"
                            name="q"
                            value="<?php echo htmlspecialchars($searchQuery); ?>"
                            placeholder="Isim, pozisyon, sirket, e-posta ara..."
                            class="admin-search-input committee-filter-input"
                        >
                        <button type="submit" class="btn btn-primary admin-search-button"><i class="fas fa-search"></i> Filtrele</button>
                        <?php if ($listFilterQuery !== ''): ?>
                            <a href="professional-committee-members.php?action=list" class="btn btn-secondary admin-search-clear">Temizle</a>
                        <?php endif; ?>
                    </form>
                </div>
                <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                    <i class="fas fa-info-circle" style="color: #856404; margin-right: 8px;"></i>
                    <strong>Sürükle-Bırak ile Sıralama:</strong> Üyeleri sürükleyip bırakarak sıralamalarını değiştirebilirsiniz. Üyeler komiteye göre gruplandırılır.
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;"><i class="fas fa-grip-vertical"></i></th>
                                <th>Sıra</th>
                                <th>Fotoğraf</th>
                                <th>İsim</th>
                                <th>Komite</th>
                                <th>Pozisyon</th>
                                <th>Şirket</th>
                                <th>E-posta</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody id="committeeMembersSortable">
                            <?php if (empty($members)): ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; padding: 40px;">
                                        Henüz meslek komite üyesi eklenmemiş.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $currentCommittee = '';
                                foreach ($members as $m): 
                                    $committee = ($m['committee_number'] ?: '') . ' - ' . ($m['committee_tr'] ?: 'Komite Bilgisi Yok');
                                    if ($committee !== $currentCommittee):
                                        $currentCommittee = $committee;
                                ?>
                                    <tr style="background: linear-gradient(90deg, #e3f2fd 0%, transparent 100%); height: 3px;" class="committee-separator">
                                        <td colspan="10" style="padding: 0;"></td>
                                    </tr>
                                    <tr style="background: #f0f7ff; font-weight: 700; color: var(--primary-color);">
                                        <td colspan="10" style="padding: 12px 15px;">
                                            <i class="fas fa-users-cog" style="margin-right: 8px;"></i>
                                            <?php echo htmlspecialchars($committee); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                    <tr class="sortable-item" data-id="<?php echo $m['id']; ?>" style="cursor: move;">
                                        <td style="text-align: center; color: #999;">
                                            <i class="fas fa-grip-vertical"></i>
                                        </td>
                                        <td><?php echo htmlspecialchars($m['sort_order']); ?></td>
                                        <td>
                                            <?php if ($m['image_url']): ?>
                                                <img src="../<?php echo htmlspecialchars($m['image_url']); ?>" 
                                                     alt="<?php echo htmlspecialchars($m['name_tr']); ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; background: #e0e0e0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user" style="color: #999;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($m['name_tr']); ?></td>
                                        <td><?php echo htmlspecialchars($m['committee_number'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($m['position_tr'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($m['company_tr'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($m['email'] ?: '-'); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $m['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                <?php echo $m['status'] === 'active' ? 'Aktif' : 'Pasif'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?action=edit&id=<?php echo $m['id']; ?><?php echo $listFilterQuery !== '' ? '&' . $listFilterQuery : ''; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Düzenle
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Bu üyeyi silmek istediğinize emin misiniz?');">
                                                <input type="hidden" name="delete" value="1">
                                                <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                                <input type="hidden" name="committee_filter" value="<?php echo htmlspecialchars($committeeFilter); ?>">
                                                <input type="hidden" name="search_q" value="<?php echo htmlspecialchars($searchQuery); ?>">
                                                <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($statusFilter); ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Sil
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Excel Import Modal -->
                <div id="excelImportModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
                    <div style="background: white; margin: 5% auto; padding: 30px; border-radius: 12px; width: 90%; max-width: 600px; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h2 style="margin: 0; color: var(--primary-color);">
                                <i class="fas fa-file-excel"></i> Excel/CSV'den Yükle
                            </h2>
                            <button onclick="document.getElementById('excelImportModal').style.display='none'" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #999;">&times;</button>
                        </div>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="import_excel" value="1">
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Excel/CSV Dosyası Seç</label>
                                <input type="file" name="excel_file" accept=".csv,.xls,.xlsx" required style="width: 100%; padding: 10px; border: 2px dashed #ddd; border-radius: 8px;">
                                <small style="color: #666; display: block; margin-top: 5px;">
                                    Desteklenen formatlar: CSV, XLS, XLSX<br>
                                    CSV formatı: Komite, Pozisyon, İsim, Şirket, E-posta (opsiyonel)
                                </small>
                            </div>
                            <div style="background: #f0f7ff; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                <strong style="color: var(--primary-color);">
                                    <i class="fas fa-info-circle"></i> Excel/CSV Formatı:
                                </strong>
                                <p style="margin: 10px 0 5px 0; color: #333;">
                                    Excel şablonunu indirip doldurarak yükleyebilirsiniz. Format aşağıdaki gibi olmalıdır:
                                </p>
                                <div style="background: white; padding: 10px; border-radius: 4px; margin-top: 10px; overflow-x: auto;">
                                    <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
                                        <thead>
                                            <tr style="background: #e3f2fd;">
                                                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Komite</th>
                                                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Pozisyon</th>
                                                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">İsim</th>
                                                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Şirket</th>
                                                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">E-posta</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="border: 1px solid #ddd; padding: 8px;">01</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;">Mes.Kom.Bşk</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;">MAHMUT ARIKAN</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;">ARIKAN MENSUCAT...</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;">email@example.com</td>
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #ddd; padding: 8px;">01</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;">Mes.Kom.Bşk.Yrd</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;">HARUN ALKAP</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;">ALKAPLAR İPLİK...</td>
                                                <td style="border: 1px solid #ddd; padding: 8px;"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #b3d9ff;">
                                    <strong style="color: #1976d2;">Pozisyon Örnekleri:</strong>
                                    <ul style="margin: 5px 0 0 20px; font-size: 11px; color: #555;">
                                        <li>Mes.Kom.Bşk (Meslek Komite Başkanı)</li>
                                        <li>Mes.Kom.Bşk.Yrd (Meslek Komite Başkan Yardımcısı)</li>
                                        <li>Mes.Kom.Üyesi (Meslek Komite Üyesi)</li>
                                        <li>Meslek Komite Başkanı</li>
                                        <li>Meslek Komite Üyesi</li>
                                    </ul>
                                </div>
                                <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #b3d9ff;">
                                    <strong style="color: #1976d2;">Komite Numaraları:</strong>
                                    <span style="font-size: 11px; color: #555; margin-left: 5px;">
                                        01, 02, 03, 04, 05, 06, 07, 08, 09, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29
                                    </span>
                                </div>
                            </div>
                            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                                <button type="button" onclick="document.getElementById('excelImportModal').style.display='none'" class="btn btn-secondary">İptal</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Yükle
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <style>
                    .sortable-item {
                        cursor: move;
                        transition: background-color 0.2s;
                    }
                    .sortable-item:hover {
                        background-color: #f5f5f5;
                    }
                    .sortable-ghost {
                        opacity: 0.4;
                        background-color: #e3f2fd !important;
                    }
                    .sortable-chosen {
                        background-color: #fff3cd !important;
                    }
                    .sortable-drag {
                        opacity: 0.8;
                    }
                </style>
                
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const tbody = document.getElementById('committeeMembersSortable');
                        if (!tbody) return;
                        
                        const sortable = Sortable.create(tbody, {
                            animation: 150,
                            ghostClass: 'sortable-ghost',
                            chosenClass: 'sortable-chosen',
                            dragClass: 'sortable-drag',
                            filter: '.committee-separator, tr:not(.sortable-item)',
                            onEnd: function(evt) {
                                const rows = tbody.querySelectorAll('tr.sortable-item');
                                const members = [];
                                
                                rows.forEach((row, index) => {
                                    const id = row.getAttribute('data-id');
                                    if (id) {
                                        members.push({
                                            id: parseInt(id),
                                            sort_order: index
                                        });
                                    }
                                });
                                
                                // Update order via AJAX
                                fetch('?action=update_order', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json'
                                    },
                                    body: JSON.stringify({ members: members })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        // Update sort_order values in table
                                        rows.forEach((row, index) => {
                                            const sortOrderCell = row.querySelector('td:nth-child(2)');
                                            if (sortOrderCell) {
                                                sortOrderCell.textContent = index;
                                            }
                                        });
                                        
                                        // Show success message
                                        const alertDiv = document.createElement('div');
                                        alertDiv.className = 'alert alert-success';
                                        alertDiv.style.marginTop = '10px';
                                        alertDiv.textContent = 'Sıralama başarıyla güncellendi!';
                                        document.querySelector('.page-header').after(alertDiv);
                                        setTimeout(() => alertDiv.remove(), 3000);
                                    } else {
                                        alert('Sıralama güncellenirken bir hata oluştu: ' + (data.message || 'Bilinmeyen hata'));
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('Sıralama güncellenirken bir hata oluştu.');
                                });
                            }
                        });
                    });
                </script>
            <?php elseif ($action === 'add' || $action === 'edit'): ?>
                <form method="POST" enctype="multipart/form-data" class="form-container">
                    <input type="hidden" name="save" value="1">
                    <input type="hidden" name="committee_filter" value="<?php echo htmlspecialchars($committeeFilter); ?>">
                    <input type="hidden" name="search_q" value="<?php echo htmlspecialchars($searchQuery); ?>">
                    <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($statusFilter); ?>">
                    
                    <div class="form-group">
                        <label>İsim (Türkçe) *</label>
                        <input type="text" name="name_tr" value="<?php echo htmlspecialchars($member['name_tr'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>İsim (İngilizce) *</label>
                        <input type="text" name="name_en" value="<?php echo htmlspecialchars($member['name_en'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Komite Numarası *</label>
                        <input type="text" name="committee_number" value="<?php echo htmlspecialchars($member['committee_number'] ?? $committeeFilter); ?>" required placeholder="Örn: 01, 02, 03">
                        <small style="color: #666;">Komite numarası (01, 02, 03, vb.)</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Komite Adı (Türkçe) *</label>
                        <input type="text" name="committee_tr" value="<?php echo htmlspecialchars($member['committee_tr'] ?? ''); ?>" required placeholder="Örn: 01. KOMİTE - İPLİK SANAYİ">
                    </div>
                    
                    <div class="form-group">
                        <label>Komite Adı (İngilizce)</label>
                        <input type="text" name="committee_en" value="<?php echo htmlspecialchars($member['committee_en'] ?? ''); ?>" placeholder="Committee name in English">
                    </div>
                    
                    <div class="form-group">
                        <label>Pozisyon (Türkçe)</label>
                        <input type="text" name="position_tr" value="<?php echo htmlspecialchars($member['position_tr'] ?? 'Meslek Komite Üyesi'); ?>" placeholder="Örn: Mes.Kom.Bşk, Mes.Kom.Bşk.Yrd, Mes.Kom.Üyesi">
                    </div>
                    
                    <div class="form-group">
                        <label>Pozisyon (İngilizce)</label>
                        <input type="text" name="position_en" value="<?php echo htmlspecialchars($member['position_en'] ?? 'Professional Committee Member'); ?>" placeholder="Position in English">
                    </div>
                    
                    <div class="form-group">
                        <label>Şirket (Türkçe)</label>
                        <input type="text" name="company_tr" value="<?php echo htmlspecialchars($member['company_tr'] ?? ''); ?>" placeholder="Şirket adı">
                    </div>
                    
                    <div class="form-group">
                        <label>Şirket (İngilizce)</label>
                        <input type="text" name="company_en" value="<?php echo htmlspecialchars($member['company_en'] ?? ''); ?>" placeholder="Company name">
                    </div>
                    
                    <div class="form-group">
                        <label>Fotoğraf</label>
                        <?php if ($member && $member['image_url']): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="../<?php echo htmlspecialchars($member['image_url']); ?>" 
                                     alt="Mevcut Fotoğraf" 
                                     style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #ddd;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="member_image" accept="image/*">
                        <small style="color: #666; display: block; margin-top: 5px;">JPEG, PNG, GIF, SVG, WEBP (Maks: 5MB)</small>
                        <?php if ($member && $member['image_url']): ?>
                            <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($member['image_url']); ?>">
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Biyografi (Türkçe)</label>
                        <textarea name="bio_tr" rows="4" placeholder="Kısa biyografi..."><?php echo htmlspecialchars($member['bio_tr'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Biyografi (İngilizce)</label>
                        <textarea name="bio_en" rows="4" placeholder="Short biography..."><?php echo htmlspecialchars($member['bio_en'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($member['email'] ?? ''); ?>" placeholder="email@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Telefon</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($member['phone'] ?? ''); ?>" placeholder="0 (344) 123 45 67">
                    </div>
                    
                    <div class="form-group">
                        <label>Telefon 2</label>
                        <input type="text" name="phone2" value="<?php echo htmlspecialchars($member['phone2'] ?? ''); ?>" placeholder="0 (344) 123 45 68">
                    </div>
                    
                    <div class="form-group">
                        <label>Sıralama</label>
                        <input type="number" name="sort_order" value="<?php echo htmlspecialchars($member['sort_order'] ?? 0); ?>" min="0">
                        <small style="color: #666;">Düşük sayı önce gösterilir. Sürükle-bırak ile de değiştirebilirsiniz.</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Durum</label>
                        <select name="status">
                            <option value="active" <?php echo ($member['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="inactive" <?php echo ($member['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Pasif</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Kaydet
                        </button>
                        <a href="professional-committee-members.php<?php echo $committeeFilter !== '' ? '?committee=' . urlencode($committeeFilter) : ''; ?>" class="btn btn-secondary">İptal</a>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

