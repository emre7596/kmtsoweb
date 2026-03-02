<?php
require_once 'auth.php';
requireLogin();

require_once '../config/database.php';
$pdo = getDBConnection();

// Create table if not exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS member_satisfaction_surveys (
        id INT AUTO_INCREMENT PRIMARY KEY,
        member_name VARCHAR(255) NOT NULL,
        company_name VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(50),
        service_quality INT NOT NULL,
        staff_courtesy INT NOT NULL,
        response_time INT NOT NULL,
        information_access INT NOT NULL,
        overall_satisfaction INT NOT NULL,
        suggestions TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';
$messageType = '';
$filters = [
    'q' => trim($_GET['q'] ?? ''),
    'date_from' => $_GET['date_from'] ?? '',
    'date_to' => $_GET['date_to'] ?? '',
    'overall_min' => $_GET['overall_min'] ?? '',
    'service_min' => $_GET['service_min'] ?? '',
    'staff_min' => $_GET['staff_min'] ?? '',
    'response_min' => $_GET['response_min'] ?? '',
    'info_min' => $_GET['info_min'] ?? '',
    'has_suggestions' => $_GET['has_suggestions'] ?? ''
];
$sort = $_GET['sort'] ?? 'date_desc';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPageOptions = [10, 25, 50, 100];
$perPage = (int)($_GET['per_page'] ?? 25);
if (!in_array($perPage, $perPageOptions, true)) {
    $perPage = 25;
}

// Delete survey
if ($action === 'delete' && $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM member_satisfaction_surveys WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Anket kaydı başarıyla silindi.';
        $messageType = 'success';
        $action = 'list';
    } catch (PDOException $e) {
        $message = 'Silme işlemi sırasında bir hata oluştu.';
        $messageType = 'error';
    }
}

function buildSurveyWhere(array $filters, array &$params) {
    $where = [];
    if ($filters['q'] !== '') {
        $where[] = "(member_name LIKE :q OR company_name LIKE :q OR email LIKE :q OR phone LIKE :q OR suggestions LIKE :q)";
        $params[':q'] = '%' . $filters['q'] . '%';
    }
    if ($filters['date_from'] !== '') {
        $where[] = "created_at >= :date_from";
        $params[':date_from'] = $filters['date_from'] . ' 00:00:00';
    }
    if ($filters['date_to'] !== '') {
        $where[] = "created_at <= :date_to";
        $params[':date_to'] = $filters['date_to'] . ' 23:59:59';
    }
    if ($filters['overall_min'] !== '') {
        $where[] = "overall_satisfaction >= :overall_min";
        $params[':overall_min'] = (int)$filters['overall_min'];
    }
    if ($filters['service_min'] !== '') {
        $where[] = "service_quality >= :service_min";
        $params[':service_min'] = (int)$filters['service_min'];
    }
    if ($filters['staff_min'] !== '') {
        $where[] = "staff_courtesy >= :staff_min";
        $params[':staff_min'] = (int)$filters['staff_min'];
    }
    if ($filters['response_min'] !== '') {
        $where[] = "response_time >= :response_min";
        $params[':response_min'] = (int)$filters['response_min'];
    }
    if ($filters['info_min'] !== '') {
        $where[] = "information_access >= :info_min";
        $params[':info_min'] = (int)$filters['info_min'];
    }
    if ($filters['has_suggestions'] === 'yes') {
        $where[] = "(suggestions IS NOT NULL AND suggestions <> '')";
    } elseif ($filters['has_suggestions'] === 'no') {
        $where[] = "(suggestions IS NULL OR suggestions = '')";
    }
    return $where ? implode(' AND ', $where) : '';
}

function fetchSurveyStats(PDO $pdo, $whereSql, array $params) {
    $sql = "SELECT 
        COUNT(*) AS total,
        AVG(service_quality) AS avg_service_quality,
        AVG(staff_courtesy) AS avg_staff_courtesy,
        AVG(response_time) AS avg_response_time,
        AVG(information_access) AS avg_information_access,
        AVG(overall_satisfaction) AS avg_overall_satisfaction
        FROM member_satisfaction_surveys";
    if ($whereSql) {
        $sql .= " WHERE " . $whereSql;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return [
            'total' => 0,
            'avg_service_quality' => 0,
            'avg_staff_courtesy' => 0,
            'avg_response_time' => 0,
            'avg_information_access' => 0,
            'avg_overall_satisfaction' => 0
        ];
    }
    return [
        'total' => (int)($row['total'] ?? 0),
        'avg_service_quality' => round((float)($row['avg_service_quality'] ?? 0), 2),
        'avg_staff_courtesy' => round((float)($row['avg_staff_courtesy'] ?? 0), 2),
        'avg_response_time' => round((float)($row['avg_response_time'] ?? 0), 2),
        'avg_information_access' => round((float)($row['avg_information_access'] ?? 0), 2),
        'avg_overall_satisfaction' => round((float)($row['avg_overall_satisfaction'] ?? 0), 2)
    ];
}

$params = [];
$whereSql = buildSurveyWhere($filters, $params);
$sortMap = [
    'date_desc' => 'created_at DESC',
    'date_asc' => 'created_at ASC',
    'overall_desc' => 'overall_satisfaction DESC, created_at DESC',
    'overall_asc' => 'overall_satisfaction ASC, created_at DESC',
    'service_desc' => 'service_quality DESC, created_at DESC',
    'service_asc' => 'service_quality ASC, created_at DESC'
];
$orderBy = $sortMap[$sort] ?? $sortMap['date_desc'];
$hasFilters = (bool)array_filter($filters, function($value) {
    return $value !== '' && $value !== null;
});

// Export CSV / XLSX / JSON
if (in_array($action, ['export', 'export_xlsx', 'export_json'], true)) {
    $sql = "SELECT * FROM member_satisfaction_surveys";
    if ($whereSql) {
        $sql .= " WHERE " . $whereSql;
    }
    $sql .= " ORDER BY " . $orderBy;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($action === 'export') {
        $filename = 'uye-memnuniyet-anketleri-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF";
        $output = fopen('php://output', 'w');
        fputcsv($output, [
            'ID', 'Ad Soyad', 'Firma', 'E-posta', 'Telefon',
            'Hizmet Kalitesi', 'Personel Nezaketi', 'Yanıt Süresi',
            'Bilgi Erişimi', 'Genel Memnuniyet', 'Öneriler', 'Tarih'
        ]);
        foreach ($rows as $row) {
            fputcsv($output, [
                $row['id'],
                $row['member_name'],
                $row['company_name'],
                $row['email'],
                $row['phone'],
                $row['service_quality'],
                $row['staff_courtesy'],
                $row['response_time'],
                $row['information_access'],
                $row['overall_satisfaction'],
                $row['suggestions'],
                $row['created_at']
            ]);
        }
        fclose($output);
        exit;
    }

    if ($action === 'export_xlsx') {
        if (!class_exists('ZipArchive')) {
            header('Content-Type: text/plain; charset=utf-8');
            echo 'ZipArchive etkin değil. XLSX indirme için PHP ZipArchive eklentisi gerekir.';
            exit;
        }
        $headers = [
            'ID', 'Ad Soyad', 'Firma', 'E-posta', 'Telefon',
            'Hizmet Kalitesi', 'Personel Nezaketi', 'Yanıt Süresi',
            'Bilgi Erişimi', 'Genel Memnuniyet', 'Öneriler', 'Tarih'
        ];
        $dataRows = [];
        foreach ($rows as $row) {
            $dataRows[] = [
                $row['id'],
                $row['member_name'],
                $row['company_name'],
                $row['email'],
                $row['phone'],
                $row['service_quality'],
                $row['staff_courtesy'],
                $row['response_time'],
                $row['information_access'],
                $row['overall_satisfaction'],
                $row['suggestions'],
                $row['created_at']
            ];
        }
        $tmpFile = buildXlsxFile($headers, $dataRows);
        $filename = 'uye-memnuniyet-anketleri-' . date('Ymd-His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($tmpFile));
        readfile($tmpFile);
        unlink($tmpFile);
        exit;
    }

    if ($action === 'export_json') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'headers' => [
                'ID', 'Ad Soyad', 'Firma', 'E-posta', 'Telefon',
                'Hizmet Kalitesi', 'Personel Nezaketi', 'Yanıt Süresi',
                'Bilgi Erişimi', 'Genel Memnuniyet', 'Öneriler', 'Tarih'
            ],
            'rows' => array_map(function($row) {
                return [
                    $row['id'],
                    $row['member_name'],
                    $row['company_name'],
                    $row['email'],
                    $row['phone'],
                    $row['service_quality'],
                    $row['staff_courtesy'],
                    $row['response_time'],
                    $row['information_access'],
                    $row['overall_satisfaction'],
                    $row['suggestions'],
                    $row['created_at']
                ];
            }, $rows)
        ]);
        exit;
    }
}

// Get surveys and stats
$surveys = [];
$statsOverall = [
    'total' => 0,
    'avg_service_quality' => 0,
    'avg_staff_courtesy' => 0,
    'avg_response_time' => 0,
    'avg_information_access' => 0,
    'avg_overall_satisfaction' => 0
];
$statsFiltered = $statsOverall;
$ratingDistribution = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
$timeSeries = [];
$totalFiltered = 0;
$totalPages = 1;

try {
    $statsOverall = fetchSurveyStats($pdo, '', []);
    $statsFiltered = fetchSurveyStats($pdo, $whereSql, $params);
    $totalFiltered = $statsFiltered['total'];
    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $ratingDistribution = fetchRatingDistribution($pdo, 'overall_satisfaction', $whereSql, $params);
    $timeSeries = fetchTimeSeries($pdo, $whereSql, $params);

    $sql = "SELECT * FROM member_satisfaction_surveys";
    if ($whereSql) {
        $sql .= " WHERE " . $whereSql;
    }
    $sql .= " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $surveys = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $surveys = [];
}

$timeLabels = [];
$timeCounts = [];
foreach ($timeSeries as $item) {
    $timeLabels[] = $item['d'];
    $timeCounts[] = (int)$item['c'];
}

// Get single survey for detail view
$survey = null;
if ($action === 'view' && $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM member_satisfaction_surveys WHERE id = ?");
        $stmt->execute([$id]);
        $survey = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = 'Anket kaydı bulunamadı.';
        $messageType = 'error';
    }
}

function getRatingLabel($rating) {
    $labels = [
        1 => ['tr' => 'Çok Kötü', 'en' => 'Very Poor'],
        2 => ['tr' => 'Kötü', 'en' => 'Poor'],
        3 => ['tr' => 'Orta', 'en' => 'Average'],
        4 => ['tr' => 'İyi', 'en' => 'Good'],
        5 => ['tr' => 'Mükemmel', 'en' => 'Excellent']
    ];
    return $labels[$rating] ?? ['tr' => 'Bilinmiyor', 'en' => 'Unknown'];
}

function getRatingColor($rating) {
    $colors = [
        1 => '#dc3545',
        2 => '#fd7e14',
        3 => '#ffc107',
        4 => '#28a745',
        5 => '#20c997'
    ];
    return $colors[$rating] ?? '#6c757d';
}

function fetchRatingDistribution(PDO $pdo, $column, $whereSql, array $params) {
    $sql = "SELECT {$column} AS rating, COUNT(*) AS cnt FROM member_satisfaction_surveys";
    if ($whereSql) {
        $sql .= " WHERE " . $whereSql;
    }
    $sql .= " GROUP BY {$column}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $dist = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
    foreach ($rows as $row) {
        $rating = (int)($row['rating'] ?? 0);
        if ($rating >= 1 && $rating <= 5) {
            $dist[$rating] = (int)$row['cnt'];
        }
    }
    return $dist;
}

function fetchTimeSeries(PDO $pdo, $whereSql, array $params) {
    $sql = "SELECT DATE(created_at) AS d, COUNT(*) AS c FROM member_satisfaction_surveys";
    if ($whereSql) {
        $sql .= " WHERE " . $whereSql;
    }
    $sql .= " GROUP BY DATE(created_at) ORDER BY d ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function xmlEscape($value) {
    return htmlspecialchars((string)$value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
}

function colLetter($index) {
    $index++;
    $letter = '';
    while ($index > 0) {
        $mod = ($index - 1) % 26;
        $letter = chr(65 + $mod) . $letter;
        $index = intdiv($index - 1, 26);
    }
    return $letter;
}

function buildXlsxFile(array $headers, array $rows) {
    $sheetData = '<sheetData>';
    $rowIndex = 1;
    $sheetData .= '<row r="1">';
    foreach ($headers as $i => $header) {
        $cellRef = colLetter($i) . $rowIndex;
        $sheetData .= '<c r="' . $cellRef . '" t="inlineStr"><is><t>' . xmlEscape($header) . '</t></is></c>';
    }
    $sheetData .= '</row>';
    $rowIndex++;
    foreach ($rows as $row) {
        $sheetData .= '<row r="' . $rowIndex . '">';
        foreach (array_values($row) as $i => $value) {
            $cellRef = colLetter($i) . $rowIndex;
            $sheetData .= '<c r="' . $cellRef . '" t="inlineStr"><is><t>' . xmlEscape($value) . '</t></is></c>';
        }
        $sheetData .= '</row>';
        $rowIndex++;
    }
    $sheetData .= '</sheetData>';

    $sheetXml = '<?xml version="1.0" encoding="UTF-8"?>' .
        '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' .
        $sheetData . '</worksheet>';

    $workbookXml = '<?xml version="1.0" encoding="UTF-8"?>' .
        '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" ' .
        'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' .
        '<sheets><sheet name="Surveys" sheetId="1" r:id="rId1"/></sheets>' .
        '</workbook>';

    $relsXml = '<?xml version="1.0" encoding="UTF-8"?>' .
        '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
        '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' .
        '</Relationships>';

    $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8"?>' .
        '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
        '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>' .
        '</Relationships>';

    $contentTypesXml = '<?xml version="1.0" encoding="UTF-8"?>' .
        '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' .
        '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' .
        '<Default Extension="xml" ContentType="application/xml"/>' .
        '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' .
        '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' .
        '</Types>';

    $tmpFile = tempnam(sys_get_temp_dir(), 'xlsx');
    $zip = new ZipArchive();
    $zip->open($tmpFile, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml', $contentTypesXml);
    $zip->addFromString('_rels/.rels', $relsXml);
    $zip->addFromString('xl/workbook.xml', $workbookXml);
    $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
    $zip->close();

    return $tmpFile;
}

function buildExportUrl(array $filters, $sort, $action) {
    $query = array_filter(array_merge($filters, ['sort' => $sort, 'action' => $action]));
    return 'member-surveys.php?' . http_build_query($query);
}

function buildPageUrl(array $filters, $sort, $page, $perPage) {
    $query = array_filter(array_merge($filters, ['sort' => $sort, 'page' => $page, 'per_page' => $perPage]));
    return 'member-surveys.php?' . http_build_query($query);
}
$exportCsvUrl = buildExportUrl($filters, $sort, 'export');
$exportXlsxUrl = buildExportUrl($filters, $sort, 'export_xlsx');
$exportJsonUrl = buildExportUrl($filters, $sort, 'export_json');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Üye Memnuniyet Anketleri - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .filter-panel {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            align-items: end;
        }
        .filter-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #666;
            margin-bottom: 6px;
        }
        .filter-input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
        }
        .filter-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        .filter-actions .btn {
            text-decoration: none;
        }
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        .chart-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .chart-card h3 {
            font-size: 14px;
            margin: 0 0 12px 0;
            color: #555;
            font-weight: 600;
        }
        .pagination {
            display: flex;
            gap: 6px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #ddd;
            text-decoration: none;
            font-size: 13px;
            color: #333;
            background: white;
        }
        .pagination .active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        .pagination .disabled {
            opacity: 0.5;
            pointer-events: none;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            font-size: 14px;
            color: #666;
            margin: 0 0 10px 0;
            font-weight: 600;
        }
        .stat-card .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }
        .stat-card .stat-label {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        .stat-card .stat-sub {
            font-size: 11px;
            color: #777;
            margin-top: 4px;
        }
        .rating-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            color: white;
        }
        .survey-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .survey-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .survey-table th {
            background: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        .survey-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .survey-table tr:hover {
            background: #f8f9fa;
        }
        .survey-table tr:last-child td {
            border-bottom: none;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .btn-view {
            background: var(--primary-color);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-view:hover {
            background: var(--primary-dark);
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: none;
            cursor: pointer;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .detail-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .detail-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .detail-section:last-child {
            border-bottom: none;
        }
        .detail-section h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 18px;
        }
        .detail-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 15px;
            margin-bottom: 12px;
            align-items: start;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #ddd;
        }
        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>
                    <i class="fas fa-clipboard-list"></i> Üye Memnuniyet Anketleri
                </h1>
                <?php if ($action === 'view'): ?>
                    <a href="member-surveys.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Listeye Dön
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($action === 'list'): ?>
                <div class="filter-panel">
                    <form method="get" action="member-surveys.php">
                        <div class="filter-grid">
                            <div class="filter-group">
                                <label>Arama</label>
                                <input type="text" name="q" class="filter-input" value="<?php echo htmlspecialchars($filters['q']); ?>" placeholder="Ad, firma, e-posta, not...">
                            </div>
                            <div class="filter-group">
                                <label>Tarih (Başlangıç)</label>
                                <input type="date" name="date_from" class="filter-input" value="<?php echo htmlspecialchars($filters['date_from']); ?>">
                            </div>
                            <div class="filter-group">
                                <label>Tarih (Bitiş)</label>
                                <input type="date" name="date_to" class="filter-input" value="<?php echo htmlspecialchars($filters['date_to']); ?>">
                            </div>
                            <div class="filter-group">
                                <label>Genel Memnuniyet (Min)</label>
                                <select name="overall_min" class="filter-input">
                                    <option value="">Tümü</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $filters['overall_min'] == (string)$i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>+
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Hizmet Kalitesi (Min)</label>
                                <select name="service_min" class="filter-input">
                                    <option value="">Tümü</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $filters['service_min'] == (string)$i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>+
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Personel Nezaketi (Min)</label>
                                <select name="staff_min" class="filter-input">
                                    <option value="">Tümü</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $filters['staff_min'] == (string)$i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>+
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Yanıt Süresi (Min)</label>
                                <select name="response_min" class="filter-input">
                                    <option value="">Tümü</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $filters['response_min'] == (string)$i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>+
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Bilgi Erişimi (Min)</label>
                                <select name="info_min" class="filter-input">
                                    <option value="">Tümü</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $filters['info_min'] == (string)$i ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>+
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Öneri/Görüş</label>
                                <select name="has_suggestions" class="filter-input">
                                    <option value="">Tümü</option>
                                    <option value="yes" <?php echo $filters['has_suggestions'] === 'yes' ? 'selected' : ''; ?>>Var</option>
                                    <option value="no" <?php echo $filters['has_suggestions'] === 'no' ? 'selected' : ''; ?>>Yok</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Sıralama</label>
                                <select name="sort" class="filter-input">
                                    <option value="date_desc" <?php echo $sort === 'date_desc' ? 'selected' : ''; ?>>Tarih (Yeni → Eski)</option>
                                    <option value="date_asc" <?php echo $sort === 'date_asc' ? 'selected' : ''; ?>>Tarih (Eski → Yeni)</option>
                                    <option value="overall_desc" <?php echo $sort === 'overall_desc' ? 'selected' : ''; ?>>Genel Memnuniyet (Yüksek → Düşük)</option>
                                    <option value="overall_asc" <?php echo $sort === 'overall_asc' ? 'selected' : ''; ?>>Genel Memnuniyet (Düşük → Yüksek)</option>
                                    <option value="service_desc" <?php echo $sort === 'service_desc' ? 'selected' : ''; ?>>Hizmet Kalitesi (Yüksek → Düşük)</option>
                                    <option value="service_asc" <?php echo $sort === 'service_asc' ? 'selected' : ''; ?>>Hizmet Kalitesi (Düşük → Yüksek)</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Sayfa Boyutu</label>
                                <select name="per_page" class="filter-input">
                                    <?php foreach ($perPageOptions as $opt): ?>
                                        <option value="<?php echo $opt; ?>" <?php echo $perPage === $opt ? 'selected' : ''; ?>>
                                            <?php echo $opt; ?> kayıt
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filtrele
                            </button>
                            <a href="member-surveys.php" class="btn btn-secondary">
                                <i class="fas fa-eraser"></i> Temizle
                            </a>
                            <a href="<?php echo htmlspecialchars($exportCsvUrl); ?>" class="btn btn-success">
                                <i class="fas fa-download"></i> CSV
                            </a>
                            <a href="<?php echo htmlspecialchars($exportXlsxUrl); ?>" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> XLSX
                            </a>
                            <button type="button" class="btn btn-success" onclick="downloadPdfReport()">
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                        </div>
                    </form>
                </div>
                <div class="charts-grid">
                    <div class="chart-card">
                        <h3>Genel Memnuniyet Dağılımı</h3>
                        <canvas id="overallChart" height="140"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>Başvuru Zaman Serisi</h3>
                        <canvas id="timeChart" height="140"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>Ortalama Puanlar</h3>
                        <canvas id="avgChart" height="140"></canvas>
                    </div>
                </div>
                <!-- Statistics -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Toplam Anket</h3>
                        <p class="stat-value"><?php echo $statsFiltered['total']; ?></p>
                        <?php if ($hasFilters): ?>
                            <p class="stat-sub">Genel: <?php echo $statsOverall['total']; ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="stat-card">
                        <h3>Hizmet Kalitesi (Ort.)</h3>
                        <p class="stat-value"><?php echo $statsFiltered['avg_service_quality']; ?>/5</p>
                        <p class="stat-label">Ortalama Puan</p>
                        <?php if ($hasFilters): ?>
                            <p class="stat-sub">Genel: <?php echo $statsOverall['avg_service_quality']; ?>/5</p>
                        <?php endif; ?>
                    </div>
                    <div class="stat-card">
                        <h3>Personel Nezaketi (Ort.)</h3>
                        <p class="stat-value"><?php echo $statsFiltered['avg_staff_courtesy']; ?>/5</p>
                        <p class="stat-label">Ortalama Puan</p>
                        <?php if ($hasFilters): ?>
                            <p class="stat-sub">Genel: <?php echo $statsOverall['avg_staff_courtesy']; ?>/5</p>
                        <?php endif; ?>
                    </div>
                    <div class="stat-card">
                        <h3>Yanıt Süresi (Ort.)</h3>
                        <p class="stat-value"><?php echo $statsFiltered['avg_response_time']; ?>/5</p>
                        <p class="stat-label">Ortalama Puan</p>
                        <?php if ($hasFilters): ?>
                            <p class="stat-sub">Genel: <?php echo $statsOverall['avg_response_time']; ?>/5</p>
                        <?php endif; ?>
                    </div>
                    <div class="stat-card">
                        <h3>Bilgi Erişimi (Ort.)</h3>
                        <p class="stat-value"><?php echo $statsFiltered['avg_information_access']; ?>/5</p>
                        <p class="stat-label">Ortalama Puan</p>
                        <?php if ($hasFilters): ?>
                            <p class="stat-sub">Genel: <?php echo $statsOverall['avg_information_access']; ?>/5</p>
                        <?php endif; ?>
                    </div>
                    <div class="stat-card">
                        <h3>Genel Memnuniyet (Ort.)</h3>
                        <p class="stat-value"><?php echo $statsFiltered['avg_overall_satisfaction']; ?>/5</p>
                        <p class="stat-label">Ortalama Puan</p>
                        <?php if ($hasFilters): ?>
                            <p class="stat-sub">Genel: <?php echo $statsOverall['avg_overall_satisfaction']; ?>/5</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Surveys List -->
                <?php if (empty($surveys)): ?>
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <h3>Henüz anket kaydı bulunmuyor</h3>
                        <p>Üyeler anket formunu doldurdukça burada görünecektir.</p>
                    </div>
                <?php else: ?>
                    <div class="survey-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ad Soyad</th>
                                    <th>Firma</th>
                                    <th>İletişim</th>
                                    <th>Hizmet Kalitesi</th>
                                    <th>Personel</th>
                                    <th>Yanıt Süresi</th>
                                    <th>Bilgi Erişimi</th>
                                    <th>Genel Memnuniyet</th>
                                    <th>Öneri</th>
                                    <th>Tarih</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($surveys as $s): ?>
                                    <tr>
                                        <td><?php echo $s['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($s['member_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($s['company_name'] ?: '-'); ?></td>
                                        <td>
                                            <?php if ($s['email']): ?>
                                                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($s['email']); ?><br>
                                            <?php endif; ?>
                                            <?php if ($s['phone']): ?>
                                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($s['phone']); ?>
                                            <?php endif; ?>
                                            <?php if (!$s['email'] && !$s['phone']): ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="rating-badge" style="background: <?php echo getRatingColor($s['service_quality']); ?>">
                                                <?php echo $s['service_quality']; ?> - <?php echo getRatingLabel($s['service_quality'])['tr']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="rating-badge" style="background: <?php echo getRatingColor($s['staff_courtesy']); ?>">
                                                <?php echo $s['staff_courtesy']; ?> - <?php echo getRatingLabel($s['staff_courtesy'])['tr']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="rating-badge" style="background: <?php echo getRatingColor($s['response_time']); ?>">
                                                <?php echo $s['response_time']; ?> - <?php echo getRatingLabel($s['response_time'])['tr']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="rating-badge" style="background: <?php echo getRatingColor($s['information_access']); ?>">
                                                <?php echo $s['information_access']; ?> - <?php echo getRatingLabel($s['information_access'])['tr']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="rating-badge" style="background: <?php echo getRatingColor($s['overall_satisfaction']); ?>">
                                                <?php echo $s['overall_satisfaction']; ?> - <?php echo getRatingLabel($s['overall_satisfaction'])['tr']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($s['suggestions'])): ?>
                                                <i class="fas fa-comment-dots"></i> Var
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d.m.Y H:i', strtotime($s['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?action=view&id=<?php echo $s['id']; ?>" class="btn-view">
                                                    <i class="fas fa-eye"></i> Detay
                                                </a>
                                                <a href="?action=delete&id=<?php echo $s['id']; ?>" 
                                                   class="btn-delete"
                                                   onclick="return confirm('Bu anket kaydını silmek istediğinize emin misiniz?');">
                                                    <i class="fas fa-trash"></i> Sil
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php
                            $prevPage = max(1, $page - 1);
                            $nextPage = min($totalPages, $page + 1);
                            $startPage = max(1, $page - 2);
                            $endPage = min($totalPages, $page + 2);
                            ?>
                            <a class="<?php echo $page <= 1 ? 'disabled' : ''; ?>" href="<?php echo htmlspecialchars(buildPageUrl($filters, $sort, $prevPage, $perPage)); ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <?php if ($startPage > 1): ?>
                                <a href="<?php echo htmlspecialchars(buildPageUrl($filters, $sort, 1, $perPage)); ?>">1</a>
                                <?php if ($startPage > 2): ?>
                                    <span class="disabled">...</span>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                                <?php if ($p == $page): ?>
                                    <span class="active"><?php echo $p; ?></span>
                                <?php else: ?>
                                    <a href="<?php echo htmlspecialchars(buildPageUrl($filters, $sort, $p, $perPage)); ?>"><?php echo $p; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            <?php if ($endPage < $totalPages): ?>
                                <?php if ($endPage < $totalPages - 1): ?>
                                    <span class="disabled">...</span>
                                <?php endif; ?>
                                <a href="<?php echo htmlspecialchars(buildPageUrl($filters, $sort, $totalPages, $perPage)); ?>"><?php echo $totalPages; ?></a>
                            <?php endif; ?>
                            <a class="<?php echo $page >= $totalPages ? 'disabled' : ''; ?>" href="<?php echo htmlspecialchars(buildPageUrl($filters, $sort, $nextPage, $perPage)); ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                
            <?php elseif ($action === 'view' && $survey): ?>
                <!-- Survey Detail -->
                <div class="detail-card">
                    <div class="detail-section">
                        <h3><i class="fas fa-user"></i> Kişisel Bilgiler</h3>
                        <div class="detail-row">
                            <div class="detail-label">Ad Soyad:</div>
                            <div class="detail-value"><strong><?php echo htmlspecialchars($survey['member_name']); ?></strong></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Firma/Şirket:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($survey['company_name'] ?: '-'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">E-posta:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($survey['email'] ?: '-'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Telefon:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($survey['phone'] ?: '-'); ?></div>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h3><i class="fas fa-star"></i> Değerlendirmeler</h3>
                        <div class="detail-row">
                            <div class="detail-label">Hizmet Kalitesi:</div>
                            <div class="detail-value">
                                <span class="rating-badge" style="background: <?php echo getRatingColor($survey['service_quality']); ?>">
                                    <?php echo $survey['service_quality']; ?> - <?php echo getRatingLabel($survey['service_quality'])['tr']; ?>
                                </span>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Personel Nezaketi:</div>
                            <div class="detail-value">
                                <span class="rating-badge" style="background: <?php echo getRatingColor($survey['staff_courtesy']); ?>">
                                    <?php echo $survey['staff_courtesy']; ?> - <?php echo getRatingLabel($survey['staff_courtesy'])['tr']; ?>
                                </span>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Yanıt Süresi:</div>
                            <div class="detail-value">
                                <span class="rating-badge" style="background: <?php echo getRatingColor($survey['response_time']); ?>">
                                    <?php echo $survey['response_time']; ?> - <?php echo getRatingLabel($survey['response_time'])['tr']; ?>
                                </span>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Bilgi Erişimi:</div>
                            <div class="detail-value">
                                <span class="rating-badge" style="background: <?php echo getRatingColor($survey['information_access']); ?>">
                                    <?php echo $survey['information_access']; ?> - <?php echo getRatingLabel($survey['information_access'])['tr']; ?>
                                </span>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Genel Memnuniyet:</div>
                            <div class="detail-value">
                                <span class="rating-badge" style="background: <?php echo getRatingColor($survey['overall_satisfaction']); ?>">
                                    <?php echo $survey['overall_satisfaction']; ?> - <?php echo getRatingLabel($survey['overall_satisfaction'])['tr']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($survey['suggestions']): ?>
                        <div class="detail-section">
                            <h3><i class="fas fa-comments"></i> Öneriler ve Görüşler</h3>
                            <div class="detail-value" style="background: #f8f9fa; padding: 20px; border-radius: 8px; line-height: 1.8; white-space: pre-wrap;">
                                <?php echo nl2br(htmlspecialchars($survey['suggestions'])); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="detail-section">
                        <div class="detail-row">
                            <div class="detail-label">Gönderim Tarihi:</div>
                            <div class="detail-value"><?php echo date('d.m.Y H:i:s', strtotime($survey['created_at'])); ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.5.25/dist/jspdf.plugin.autotable.min.js"></script>
    <script>
        const ratingLabels = ['1', '2', '3', '4', '5'];
        const ratingData = <?php echo json_encode(array_values($ratingDistribution)); ?>;
        const timeLabels = <?php echo json_encode($timeLabels); ?>;
        const timeCounts = <?php echo json_encode($timeCounts); ?>;
        const avgLabels = ['Hizmet', 'Personel', 'Yanıt', 'Bilgi', 'Genel'];
        const avgData = [
            <?php echo json_encode($statsFiltered['avg_service_quality']); ?>,
            <?php echo json_encode($statsFiltered['avg_staff_courtesy']); ?>,
            <?php echo json_encode($statsFiltered['avg_response_time']); ?>,
            <?php echo json_encode($statsFiltered['avg_information_access']); ?>,
            <?php echo json_encode($statsFiltered['avg_overall_satisfaction']); ?>
        ];

        const overallCtx = document.getElementById('overallChart');
        if (overallCtx) {
            new Chart(overallCtx, {
                type: 'bar',
                data: {
                    labels: ratingLabels,
                    datasets: [{
                        label: 'Adet',
                        data: ratingData,
                        backgroundColor: '#1a4d7a'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const timeCtx = document.getElementById('timeChart');
        if (timeCtx) {
            new Chart(timeCtx, {
                type: 'line',
                data: {
                    labels: timeLabels,
                    datasets: [{
                        label: 'Kayıt',
                        data: timeCounts,
                        borderColor: '#20c997',
                        backgroundColor: 'rgba(32,201,151,0.15)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const avgCtx = document.getElementById('avgChart');
        if (avgCtx) {
            new Chart(avgCtx, {
                type: 'bar',
                data: {
                    labels: avgLabels,
                    datasets: [{
                        label: 'Ortalama',
                        data: avgData,
                        backgroundColor: '#ffc107'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, max: 5 } }
                }
            });
        }

        async function downloadPdfReport() {
            try {
                const response = await fetch('<?php echo htmlspecialchars($exportJsonUrl); ?>');
                if (!response.ok) {
                    alert('PDF verisi alınamadı.');
                    return;
                }
                const data = await response.json();
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('l', 'mm', 'a4');
                doc.setFontSize(14);
                doc.text('Üye Memnuniyet Anketleri Raporu', 14, 12);
                doc.setFontSize(10);
                doc.text('Tarih: ' + new Date().toLocaleString('tr-TR'), 14, 18);
                doc.autoTable({
                    head: [data.headers],
                    body: data.rows,
                    startY: 22,
                    styles: { fontSize: 7, cellPadding: 2 },
                    headStyles: { fillColor: [26, 77, 122] }
                });
                doc.save('uye-memnuniyet-anketleri.pdf');
            } catch (err) {
                alert('PDF oluşturulurken hata oluştu.');
            }
        }
    </script>
</body>
</html>


