<?php
require_once 'auth.php';
requireLogin();

$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

function clearOutputBuffers()
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
}

function outputCsvFallback()
{
    clearOutputBuffers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="meslek-komite-uyeleri-sablon.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');
    echo "\xEF\xBB\xBF";
    echo "Komite,Pozisyon,İsim,Şirket,E-posta\n";
    echo "01,Mes.Kom.Bşk,ÖRNEK İSİM 1,ÖRNEK ŞİRKET ADI,ornek1@example.com\n";
    echo "01,Mes.Kom.Bşk.Yrd,ÖRNEK İSİM 2,ÖRNEK ŞİRKET ADI,ornek2@example.com\n";
    echo "02,Mes.Kom.Üyesi,ÖRNEK İSİM 3,ÖRNEK ŞİRKET ADI,\n";
    exit;
}

if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    outputCsvFallback();
}

    try {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Meslek Komite Uyeleri');
        
        $headers = ['Komite', 'Pozisyon', 'İsim', 'Şirket', 'E-posta'];
        $sheet->fromArray($headers, null, 'A1');
        
    $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            'size' => 12,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1976D2'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => '000000'],
            ],
        ],
    ]);

    $sheet->getColumnDimension('A')->setWidth(12);
    $sheet->getColumnDimension('B')->setWidth(25);
    $sheet->getColumnDimension('C')->setWidth(30);
    $sheet->getColumnDimension('D')->setWidth(50);
    $sheet->getColumnDimension('E')->setWidth(30);

        $exampleData = [
            ['01', 'Mes.Kom.Bşk', 'ÖRNEK İSİM 1', 'ÖRNEK ŞİRKET ADI', 'ornek1@example.com'],
            ['01', 'Mes.Kom.Bşk.Yrd', 'ÖRNEK İSİM 2', 'ÖRNEK ŞİRKET ADI', 'ornek2@example.com'],
        ['02', 'Mes.Kom.Üyesi', 'ÖRNEK İSİM 3', 'ÖRNEK ŞİRKET ADI', ''],
        ];
        $sheet->fromArray($exampleData, null, 'A2');
        
    clearOutputBuffers();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="meslek-komite-uyeleri-sablon.xlsx"');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: public');
    header('Expires: 0');
    
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
} catch (Throwable $e) {
    outputCsvFallback();
}
