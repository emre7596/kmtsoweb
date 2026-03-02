<?php
/**
 * Meclis Divan Kurulu Üyelerini Veritabanına Aktarma Scripti
 * https://www.kmtso.org.tr/meclis-divan-kurulu-uyeleri adresinden alınan bilgiler
 */

require_once 'config/database.php';

$pdo = getDBConnection();

// Meclis Divan Kurulu üyeleri bilgileri
$assemblyMembers = [
    [
        'name_tr' => 'Mehmet Hanefi ÖKSÜZ',
        'name_en' => 'Mehmet Hanefi ÖKSÜZ',
        'position_tr' => 'Meclis Başkanı',
        'position_en' => 'Assembly President',
        'committee_tr' => '17. Komite – Tarımsal Ürünler Ticareti',
        'committee_en' => '17. Committee – Agricultural Products Trade',
        'company_tr' => 'KİPAŞ TARIM İŞLETMELERİ SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'company_en' => 'KİPAŞ TARIM İŞLETMELERİ SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'email' => 'mhoksuz@kipas.com.tr',
        'sort_order' => 1
    ],
    [
        'name_tr' => 'Mahmut ARIKAN',
        'name_en' => 'Mahmut ARIKAN',
        'position_tr' => 'Meclis Başkan Yrd.',
        'position_en' => 'Vice President',
        'committee_tr' => '01.Komite – İplik Sanayi',
        'committee_en' => '01. Committee – Yarn Industry',
        'company_tr' => 'ARIKAN MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'company_en' => 'ARIKAN MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'email' => '',
        'sort_order' => 2
    ],
    [
        'name_tr' => 'Fethi NARLI',
        'name_en' => 'Fethi NARLI',
        'position_tr' => 'Meclis Başkan Yrd.',
        'position_en' => 'Vice President',
        'committee_tr' => '17. Komite – Tarımsal Ürünler Ticareti',
        'committee_en' => '17. Committee – Agricultural Products Trade',
        'company_tr' => 'NAR ÇİFTLİĞİ TARIM SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'company_en' => 'NAR ÇİFTLİĞİ TARIM SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'email' => '',
        'sort_order' => 3
    ],
    [
        'name_tr' => 'Haluk ŞERBETÇİ',
        'name_en' => 'Haluk ŞERBETÇİ',
        'position_tr' => 'Meclis Katip Üye',
        'position_en' => 'Secretary',
        'committee_tr' => '21. Komite – Otomotiv ve Yan Ürünleri Ticareti',
        'committee_en' => '21. Committee – Automotive and Related Products Trade',
        'company_tr' => 'ELİS OTOMOTİV PETROL ÜRÜNLERİ İNŞAAT TURİZM SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'company_en' => 'ELİS OTOMOTİV PETROL ÜRÜNLERİ İNŞAAT TURİZM SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'email' => '',
        'sort_order' => 4
    ]
];

try {
    $pdo->beginTransaction();
    
    $updateStmt = $pdo->prepare("
        UPDATE assembly_board_members 
        SET name_en = :name_en, 
            position_tr = :position_tr, 
            position_en = :position_en, 
            committee_tr = :committee_tr, 
            committee_en = :committee_en, 
            company_tr = :company_tr, 
            company_en = :company_en, 
            email = :email, 
            sort_order = :sort_order,
            status = 'active'
        WHERE name_tr = :name_tr
    ");
    
    $insertStmt = $pdo->prepare("
        INSERT INTO assembly_board_members 
        (name_tr, name_en, position_tr, position_en, committee_tr, committee_en, company_tr, company_en, email, sort_order, status) 
        VALUES 
        (:name_tr, :name_en, :position_tr, :position_en, :committee_tr, :committee_en, :company_tr, :company_en, :email, :sort_order, 'active')
    ");
    
    $successCount = 0;
    
    foreach ($assemblyMembers as $member) {
        // Önce güncellemeyi dene
        $updateStmt->execute([
            ':name_tr' => $member['name_tr'],
            ':name_en' => $member['name_en'],
            ':position_tr' => $member['position_tr'],
            ':position_en' => $member['position_en'],
            ':committee_tr' => $member['committee_tr'],
            ':committee_en' => $member['committee_en'],
            ':company_tr' => $member['company_tr'],
            ':company_en' => $member['company_en'],
            ':email' => $member['email'],
            ':sort_order' => $member['sort_order']
        ]);
        
        // Eğer hiçbir satır etkilenmediyse ekle
        if ($updateStmt->rowCount() === 0) {
            $insertStmt->execute([
                ':name_tr' => $member['name_tr'],
                ':name_en' => $member['name_en'],
                ':position_tr' => $member['position_tr'],
                ':position_en' => $member['position_en'],
                ':committee_tr' => $member['committee_tr'],
                ':committee_en' => $member['committee_en'],
                ':company_tr' => $member['company_tr'],
                ':company_en' => $member['company_en'],
                ':email' => $member['email'],
                ':sort_order' => $member['sort_order']
            ]);
        }
        
        $successCount++;
        echo "✓ " . $member['name_tr'] . " eklendi/güncellendi<br>";
    }
    
    $pdo->commit();
    
    echo "<br><br><strong>İşlem Tamamlandı!</strong><br>";
    echo "Başarılı: $successCount<br>";
    echo "<br>Toplam " . count($assemblyMembers) . " üye işlendi.<br>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<br><strong>HATA:</strong> " . $e->getMessage();
    echo "<br>İşlem geri alındı.";
}




