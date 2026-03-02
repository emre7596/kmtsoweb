<?php
/**
 * Yönetim Kurulu Üyelerini Veritabanına Aktarma Scripti
 * https://www.kmtso.org.tr/yonetim-kurulu adresinden alınan bilgiler
 */

require_once 'config/database.php';

$pdo = getDBConnection();

// Yönetim Kurulu üyeleri bilgileri
$boardMembers = [
    [
        'name_tr' => 'Mustafa BULUNTU',
        'name_en' => 'Mustafa BULUNTU',
        'position_tr' => 'Yönetim Kurulu Başkanı',
        'position_en' => 'Board President',
        'company_tr' => 'PELLE TEKSTİL MÜMESSİLLİK İÇ VE DIŞ TİCARET SANAYİ LİMİTED ŞİRKETİ KAHRAMANMARAŞ ŞUBESİ',
        'company_en' => 'PELLE TEKSTİL MÜMESSİLLİK İÇ VE DIŞ TİCARET SANAYİ LİMİTED ŞİRKETİ KAHRAMANMARAŞ ŞUBESİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'm.buluntu@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 1
    ],
    [
        'name_tr' => 'Hikmet GÜMÜŞER',
        'name_en' => 'Hikmet GÜMÜŞER',
        'position_tr' => 'Yönetim Kurulu Başkan Yrd.',
        'position_en' => 'Vice President',
        'company_tr' => 'BOZKURT KONFEKSİYON SANAYİ ANONİM ŞİRKETİ',
        'company_en' => 'BOZKURT KONFEKSİYON SANAYİ ANONİM ŞİRKETİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'h.gumuser@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 2
    ],
    [
        'name_tr' => 'Ahmet Gaffar AKARCA',
        'name_en' => 'Ahmet Gaffar AKARCA',
        'position_tr' => 'Yönetim Kurulu Sayman Üyesi',
        'position_en' => 'Treasurer',
        'company_tr' => 'HİSARMAK MAKİNE ENERJİ TESİSAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ',
        'company_en' => 'HİSARMAK MAKİNE ENERJİ TESİSAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'g.akarca@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 3
    ],
    [
        'name_tr' => 'Bünyamin DOKUMACI',
        'name_en' => 'Bünyamin DOKUMACI',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'DOKUBOY DOKUMACILAR TEKSTİL MADENCİLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'company_en' => 'DOKUBOY DOKUMACILAR TEKSTİL MADENCİLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'b.dokumaci@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 4
    ],
    [
        'name_tr' => 'Barbaros SEZAL',
        'name_en' => 'Barbaros SEZAL',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'KEMAL SEZAL VE OĞULLARI KOLLEKTİF ŞİRKETİ',
        'company_en' => 'KEMAL SEZAL VE OĞULLARI KOLLEKTİF ŞİRKETİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'b.sezal@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 5
    ],
    [
        'name_tr' => 'Harun ÇİÇEKÇİ',
        'name_en' => 'Harun ÇİÇEKÇİ',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'SAF MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ KAHRAMANMARAŞ ŞUBESİ',
        'company_en' => 'SAF MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ KAHRAMANMARAŞ ŞUBESİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'h.cicekci@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 6
    ],
    [
        'name_tr' => 'Fehmi ARIKAN',
        'name_en' => 'Fehmi ARIKAN',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'MARGAZ LPG DOLUM TEVZİİ TİCARET VE SANAYİ A.Ş.',
        'company_en' => 'MARGAZ LPG DOLUM TEVZİİ TİCARET VE SANAYİ A.Ş.',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'f.arikan@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 7
    ],
    [
        'name_tr' => 'Sadi KIR',
        'name_en' => 'Sadi KIR',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'DOST POMPA DİZEL YAKIT SİSTEMLERİ OTOMOTİV PETROL TAŞIMACILIK TEKSTİL SANAYİ VE TİCARET LTD.ŞTİ.',
        'company_en' => 'DOST POMPA DİZEL YAKIT SİSTEMLERİ OTOMOTİV PETROL TAŞIMACILIK TEKSTİL SANAYİ VE TİCARET LTD.ŞTİ.',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 's.kir@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 8
    ],
    [
        'name_tr' => 'Mehmet Fatih DERTLİ',
        'name_en' => 'Mehmet Fatih DERTLİ',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'SARPEL OTOMOTİV İNŞAAT TAAHHÜT VE MÜHENDİSLİK HİZMETLERİ SANAYİ TİCARET LİMİTED ŞİRKETİ',
        'company_en' => 'SARPEL OTOMOTİV İNŞAAT TAAHHÜT VE MÜHENDİSLİK HİZMETLERİ SANAYİ TİCARET LİMİTED ŞİRKETİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'm.dertli@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 9
    ],
    [
        'name_tr' => 'Şeyma EDİKLİ MAHMUTOĞLU',
        'name_en' => 'Şeyma EDİKLİ MAHMUTOĞLU',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'DENTOCARE SAĞLIK HİZMETLERİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ',
        'company_en' => 'DENTOCARE SAĞLIK HİZMETLERİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 's.mahmutoglu@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 10
    ],
    [
        'name_tr' => 'Muhittin ÇINAR',
        'name_en' => 'Muhittin ÇINAR',
        'position_tr' => 'Yönetim Kurulu Üyesi',
        'position_en' => 'Board Member',
        'company_tr' => 'KAHRAMANKENT OTOMOTİV TAŞIMACILIK PETROL KARGO LOJİSTİK HİZMETLERİ ORGANİZASYON PAZARLAMA SANAYİ TİC',
        'company_en' => 'KAHRAMANKENT OTOMOTİV TAŞIMACILIK PETROL KARGO LOJİSTİK HİZMETLERİ ORGANİZASYON PAZARLAMA SANAYİ TİC',
        'title_tr' => 'İşletmeci',
        'title_en' => 'Businessman',
        'email' => 'm.cinar@kmtso.org.tr',
        'phone' => '0 (344) 235 32 20',
        'phone2' => '0 (344) 235 32 30',
        'sort_order' => 11
    ]
];

try {
    $pdo->beginTransaction();
    
    // Önce mevcut kayıtları kontrol et ve güncelle veya ekle
    $stmt = $pdo->prepare("
        INSERT INTO board_members 
        (name_tr, name_en, position_tr, position_en, company_tr, company_en, title_tr, title_en, email, phone, phone2, sort_order, status) 
        VALUES 
        (:name_tr, :name_en, :position_tr, :position_en, :company_tr, :company_en, :title_tr, :title_en, :email, :phone, :phone2, :sort_order, 'active')
        ON DUPLICATE KEY UPDATE
            name_tr = VALUES(name_tr),
            name_en = VALUES(name_en),
            position_tr = VALUES(position_tr),
            position_en = VALUES(position_en),
            company_tr = VALUES(company_tr),
            company_en = VALUES(company_en),
            title_tr = VALUES(title_tr),
            title_en = VALUES(title_en),
            email = VALUES(email),
            phone = VALUES(phone),
            phone2 = VALUES(phone2),
            sort_order = VALUES(sort_order)
    ");
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($boardMembers as $member) {
        try {
            $stmt->execute([
                ':name_tr' => $member['name_tr'],
                ':name_en' => $member['name_en'],
                ':position_tr' => $member['position_tr'],
                ':position_en' => $member['position_en'],
                ':company_tr' => $member['company_tr'],
                ':company_en' => $member['company_en'],
                ':title_tr' => $member['title_tr'],
                ':title_en' => $member['title_en'],
                ':email' => $member['email'],
                ':phone' => $member['phone'],
                ':phone2' => $member['phone2'],
                ':sort_order' => $member['sort_order']
            ]);
            $successCount++;
            echo "✓ " . $member['name_tr'] . " eklendi/güncellendi<br>";
        } catch (Exception $e) {
            $errorCount++;
            echo "✗ " . $member['name_tr'] . " hatası: " . $e->getMessage() . "<br>";
        }
    }
    
    // Eğer email unique constraint yoksa, name_tr'ye göre güncelleme yapalım
    if ($errorCount > 0) {
        echo "<br>Alternatif yöntem deneniyor...<br>";
        
        $updateStmt = $pdo->prepare("
            UPDATE board_members 
            SET name_en = :name_en, 
                position_tr = :position_tr, 
                position_en = :position_en, 
                company_tr = :company_tr, 
                company_en = :company_en, 
                title_tr = :title_tr, 
                title_en = :title_en, 
                email = :email, 
                phone = :phone, 
                phone2 = :phone2, 
                sort_order = :sort_order,
                status = 'active'
            WHERE name_tr = :name_tr
        ");
        
        $insertStmt = $pdo->prepare("
            INSERT INTO board_members 
            (name_tr, name_en, position_tr, position_en, company_tr, company_en, title_tr, title_en, email, phone, phone2, sort_order, status) 
            VALUES 
            (:name_tr, :name_en, :position_tr, :position_en, :company_tr, :company_en, :title_tr, :title_en, :email, :phone, :phone2, :sort_order, 'active')
        ");
        
        foreach ($boardMembers as $member) {
            // Önce güncellemeyi dene
            $updateStmt->execute([
                ':name_tr' => $member['name_tr'],
                ':name_en' => $member['name_en'],
                ':position_tr' => $member['position_tr'],
                ':position_en' => $member['position_en'],
                ':company_tr' => $member['company_tr'],
                ':company_en' => $member['company_en'],
                ':title_tr' => $member['title_tr'],
                ':title_en' => $member['title_en'],
                ':email' => $member['email'],
                ':phone' => $member['phone'],
                ':phone2' => $member['phone2'],
                ':sort_order' => $member['sort_order']
            ]);
            
            // Eğer hiçbir satır etkilenmediyse ekle
            if ($updateStmt->rowCount() === 0) {
                $insertStmt->execute([
                    ':name_tr' => $member['name_tr'],
                    ':name_en' => $member['name_en'],
                    ':position_tr' => $member['position_tr'],
                    ':position_en' => $member['position_en'],
                    ':company_tr' => $member['company_tr'],
                    ':company_en' => $member['company_en'],
                    ':title_tr' => $member['title_tr'],
                    ':title_en' => $member['title_en'],
                    ':email' => $member['email'],
                    ':phone' => $member['phone'],
                    ':phone2' => $member['phone2'],
                    ':sort_order' => $member['sort_order']
                ]);
            }
        }
    }
    
    $pdo->commit();
    
    echo "<br><br><strong>İşlem Tamamlandı!</strong><br>";
    echo "Başarılı: $successCount<br>";
    echo "Hata: $errorCount<br>";
    echo "<br>Toplam " . count($boardMembers) . " üye işlendi.<br>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<br><strong>HATA:</strong> " . $e->getMessage();
    echo "<br>İşlem geri alındı.";
}




