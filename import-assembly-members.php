<?php
/**
 * Meclis Üyelerini Veritabanına Aktarma Scripti
 * https://www.kmtso.org.tr/meclis-uyeleri adresinden alınan bilgiler
 */

require_once 'config/database.php';

$pdo = getDBConnection();

// Meclis üyeleri bilgileri - komiteye göre gruplandırılmış
$assemblyMembers = [
    // 01. Komite – İplik Sanayi
    ['name_tr' => 'Mahmut ARIKAN', 'name_en' => 'Mahmut ARIKAN', 'committee_tr' => '01.Komite – İplik Sanayi', 'committee_en' => '01. Committee – Yarn Industry', 'company_tr' => 'ARIKAN MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'ARIKAN MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'Şakir KÜTÜKÇÜ', 'name_en' => 'Şakir KÜTÜKÇÜ', 'committee_tr' => '01.Komite – İplik Sanayi', 'committee_en' => '01. Committee – Yarn Industry', 'company_tr' => 'KÜTÜKÇÜOĞLU MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'KÜTÜKÇÜOĞLU MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 2],
    
    // 02. Komite – Dokuma ve Boya Kasar Sanayi
    ['name_tr' => 'Ali KARAFİLİK', 'name_en' => 'Ali KARAFİLİK', 'committee_tr' => '02. Komite – Dokuma ve Boya Kasar Sanayi', 'committee_en' => '02. Committee – Weaving and Dyeing Industry', 'company_tr' => 'KOTON İNŞAAT TURİZM MENSUCAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'KOTON İNŞAAT TURİZM MENSUCAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'Bünyamin DOKUMACI', 'name_en' => 'Bünyamin DOKUMACI', 'committee_tr' => '02. Komite – Dokuma ve Boya Kasar Sanayi', 'committee_en' => '02. Committee – Weaving and Dyeing Industry', 'company_tr' => 'DOKUBOY DOKUMACILAR TEKSTİL MADENCİLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'DOKUBOY DOKUMACILAR TEKSTİL MADENCİLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => 'b.dokumaci@kmtso.org.tr', 'sort_order' => 2],
    
    // 09.KOMİTE - YAPI SANAYİ
    ['name_tr' => 'Yahya BERK', 'name_en' => 'Yahya BERK', 'committee_tr' => '09.KOMİTE - YAPI SANAYİ', 'committee_en' => '09. COMMITTEE - CONSTRUCTION INDUSTRY', 'company_tr' => 'BERKMERSAN MADENCİLİK İNŞAAT TAŞIMACILIK TEMİZLİK GIDA SANAYİ VE TİCARET LTD.ŞTİ.', 'company_en' => 'BERKMERSAN MADENCİLİK İNŞAAT TAŞIMACILIK TEMİZLİK GIDA SANAYİ VE TİCARET LTD.ŞTİ.', 'email' => '', 'sort_order' => 1],
    
    // 25. Komite - Sağlık Kuruluşları
    ['name_tr' => 'Şeyma EDİKLİ MAHMUTOĞLU', 'name_en' => 'Şeyma EDİKLİ MAHMUTOĞLU', 'committee_tr' => '25. Komite - Sağlık Kuruluşları', 'committee_en' => '25. Committee - Health Institutions', 'company_tr' => 'DENTOCARE SAĞLIK HİZMETLERİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'DENTOCARE SAĞLIK HİZMETLERİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    
    // 26. Komite - Eğitim Kuruluşları
    ['name_tr' => 'Mehmet Sait YILMAZ', 'name_en' => 'Mehmet Sait YILMAZ', 'committee_tr' => '26. Komite - Eğitim Kuruluşları', 'committee_en' => '26. Committee - Educational Institutions', 'company_tr' => 'MESA VİP EĞİTİM SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'MESA VİP EĞİTİM SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'Uğur AKSU', 'name_en' => 'Uğur AKSU', 'committee_tr' => '26. Komite - Eğitim Kuruluşları', 'committee_en' => '26. Committee - Educational Institutions', 'company_tr' => 'KAHRAMANMARAŞ GELİŞİM ÖZEL EĞİTİM VE REHABİLİTASYON MERKEZİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'KAHRAMANMARAŞ GELİŞİM ÖZEL EĞİTİM VE REHABİLİTASYON MERKEZİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 2],
    
    // 27. Komite - Hizmet Kuruluşları
    ['name_tr' => 'İsmail DİNÇER', 'name_en' => 'İsmail DİNÇER', 'committee_tr' => '27. Komite - Hizmet Kuruluşları', 'committee_en' => '27. Committee - Service Institutions', 'company_tr' => 'İSFA MADENCİLİK BİLGİSAYAR YAZILIM TELEKOMÜNİKASYON PAZARLAMA SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'İSFA MADENCİLİK BİLGİSAYAR YAZILIM TELEKOMÜNİKASYON PAZARLAMA SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'Hasan Esat IŞIK', 'name_en' => 'Hasan Esat IŞIK', 'committee_tr' => '27. Komite - Hizmet Kuruluşları', 'committee_en' => '27. Committee - Service Institutions', 'company_tr' => 'HASAN ESAT IŞIK-HSN EĞİTİM VE DANIŞMANLIK HİZMETLERİ', 'company_en' => 'HASAN ESAT IŞIK-HSN EĞİTİM VE DANIŞMANLIK HİZMETLERİ', 'email' => '', 'sort_order' => 2],
    
    // 28. Komite - Yiyecek İçecek Hizmetleri
    ['name_tr' => 'Erdal KANBUR', 'name_en' => 'Erdal KANBUR', 'committee_tr' => '28. Komite - Yiyecek İçecek Hizmetleri', 'committee_en' => '28. Committee - Food and Beverage Services', 'company_tr' => 'ERDAL KANBUR - YAŞAR PASTANESİ', 'company_en' => 'ERDAL KANBUR - YAŞAR PASTANESİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'Serdar ŞAVKILI', 'name_en' => 'Serdar ŞAVKILI', 'committee_tr' => '28. Komite - Yiyecek İçecek Hizmetleri', 'committee_en' => '28. Committee - Food and Beverage Services', 'company_tr' => 'SERDAR ŞAVKILI İNŞAAT GIDA TEKSTİL TARIM HAYVANCILIK TEMİZLİK TAŞIMACILIK TURİZM SANAYİ VE TİCARET L', 'company_en' => 'SERDAR ŞAVKILI İNŞAAT GIDA TEKSTİL TARIM HAYVANCILIK TEMİZLİK TAŞIMACILIK TURİZM SANAYİ VE TİCARET L', 'email' => '', 'sort_order' => 2],
    
    // 29. Komite - Mühendislik Mimarlık Faaliyetleri
    ['name_tr' => 'Kemal Kubilay KESKİN', 'name_en' => 'Kemal Kubilay KESKİN', 'committee_tr' => '29. Komite - Mühendislik Mimarlık Faaliyetleri', 'committee_en' => '29. Committee - Engineering and Architecture Activities', 'company_tr' => 'KMS HARİTA MİMARLIK MÜHENDİSLİK YAPI SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'KMS HARİTA MİMARLIK MÜHENDİSLİK YAPI SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'Yunus Emre KAÇAMAZ', 'name_en' => 'Yunus Emre KAÇAMAZ', 'committee_tr' => '29. Komite - Mühendislik Mimarlık Faaliyetleri', 'committee_en' => '29. Committee - Engineering and Architecture Activities', 'company_tr' => 'YUNUS EMRE KAÇAMAZ', 'company_en' => 'YUNUS EMRE KAÇAMAZ', 'email' => '', 'sort_order' => 2],
    ['name_tr' => 'Süleyman ŞENEL', 'name_en' => 'Süleyman ŞENEL', 'committee_tr' => '29. Komite - Mühendislik Mimarlık Faaliyetleri', 'committee_en' => '29. Committee - Engineering and Architecture Activities', 'company_tr' => 'M TASARIM MÜHENDİSLİK MİMARLIK İNŞAAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'M TASARIM MÜHENDİSLİK MİMARLIK İNŞAAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 3],
];

try {
    $pdo->beginTransaction();
    
    $updateStmt = $pdo->prepare("
        UPDATE assembly_members 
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
        INSERT INTO assembly_members 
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
            ':position_tr' => $member['position_tr'] ?? 'Meclis Üyesi',
            ':position_en' => $member['position_en'] ?? 'Assembly Member',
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
                ':position_tr' => $member['position_tr'] ?? 'Meclis Üyesi',
                ':position_en' => $member['position_en'] ?? 'Assembly Member',
                ':committee_tr' => $member['committee_tr'],
                ':committee_en' => $member['committee_en'],
                ':company_tr' => $member['company_tr'],
                ':company_en' => $member['company_en'],
                ':email' => $member['email'],
                ':sort_order' => $member['sort_order']
            ]);
        }
        
        $successCount++;
        echo "✓ " . $member['name_tr'] . " (" . $member['committee_tr'] . ") eklendi/güncellendi<br>";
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




