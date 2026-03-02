<?php
/**
 * XLSX Şablon Oluşturma Scripti
 * Bu scripti bir kez çalıştırarak hazır XLSX şablon dosyası oluşturabilirsiniz
 */

// PhpSpreadsheet kontrolü
if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    die("PhpSpreadsheet kütüphanesi bulunamadı. Lütfen 'composer require phpoffice/phpspreadsheet' komutu ile kurun.\n");
}

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

try {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Meslek Komite Üyeleri');
    
    // Başlık satırı
    $headers = ['Komite', 'Pozisyon', 'İsim', 'Şirket', 'E-posta'];
    $sheet->fromArray($headers, null, 'A1');
    
    // Başlık stilini ayarla
    $headerStyle = [
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'],
            'size' => 12
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1976D2'] // Mavi
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000']
            ]
        ]
    ];
    $sheet->getStyle('A1:E1')->applyFromArray($headerStyle);
    
    // Sütun genişliklerini ayarla
    $sheet->getColumnDimension('A')->setWidth(12); // Komite
    $sheet->getColumnDimension('B')->setWidth(25); // Pozisyon
    $sheet->getColumnDimension('C')->setWidth(30); // İsim
    $sheet->getColumnDimension('D')->setWidth(50); // Şirket
    $sheet->getColumnDimension('E')->setWidth(30); // E-posta
    
    // Dosyayı kaydet
    $templateFile = 'templates/meslek-komite-uyeleri-sablon.xlsx';
    if (!is_dir('templates')) {
        mkdir('templates', 0755, true);
    }
    
    $writer = new Xlsx($spreadsheet);
    $writer->save($templateFile);
    
    echo "✓ XLSX şablon dosyası başarıyla oluşturuldu: $templateFile\n";
    echo "Dosya boyutu: " . filesize($templateFile) . " bytes\n";
    
} catch (Exception $e) {
    echo "HATA: " . $e->getMessage() . "\n";
    exit(1);
}




