<?php
/**
 * Personel Verilerini Veritabanına Aktarma Scripti
 * https://www.kmtso.org.tr/personel adresinden alınan bilgiler
 */

require_once 'config/database.php';

$pdo = getDBConnection();

// Personel bilgileri - web sitesinden alınan veriler
$staffMembers = [
    // Level 0 - En Üst Seviye (Genel Sekreter)
    [
        'name_tr' => 'Yunus ATMALI',
        'name_en' => 'Yunus ATMALI',
        'position_tr' => 'Genel Sekreter',
        'position_en' => 'General Secretary',
        'department_tr' => '',
        'department_en' => '',
        'parent_id' => null,
        'level' => 0,
        'phone' => '0 344 235 32 20',
        'phone2' => '0 344 235 32 30',
        'extension' => '140',
        'email' => 'yunus.atmali@kmtso.org.tr',
        'sort_order' => 1
    ],
    
    // Level 1 - Genel Sekreter Yardımcıları
    [
        'name_tr' => 'Serdal ŞERBETÇİOĞLU',
        'name_en' => 'Serdal ŞERBETÇİOĞLU',
        'position_tr' => 'Genel Sekreter Yrd.',
        'position_en' => 'Deputy General Secretary',
        'department_tr' => '',
        'department_en' => '',
        'parent_id' => null, // Will be set to Yunus ATMALI's ID
        'level' => 1,
        'phone' => '0 344 235 32 20',
        'phone2' => '0 344 235 32 30',
        'extension' => '137',
        'email' => 's.serbetcioglu@kmtso.org.tr',
        'sort_order' => 2
    ],
    [
        'name_tr' => 'Fehmi ÇAKIROĞLU',
        'name_en' => 'Fehmi ÇAKIROĞLU',
        'position_tr' => 'Genel Sekreter Yrd.',
        'position_en' => 'Deputy General Secretary',
        'department_tr' => '',
        'department_en' => '',
        'parent_id' => null, // Will be set to Yunus ATMALI's ID
        'level' => 1,
        'phone' => '0 344 235 32 20',
        'phone2' => '0 344 235 32 30',
        'extension' => '150',
        'email' => 'f.cakiroglu@kmtso.org.tr',
        'sort_order' => 3
    ],
    
    // Level 1 - Müdürler
    [
        'name_tr' => 'Tolga TEMİZYÜREK',
        'name_en' => 'Tolga TEMİZYÜREK',
        'position_tr' => 'Uluslararası Ticaret Müdürü',
        'position_en' => 'International Trade Manager',
        'department_tr' => 'Uluslararası Ticaret',
        'department_en' => 'International Trade',
        'parent_id' => null, // Will be set to Yunus ATMALI's ID
        'level' => 1,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'tolga@kmtso.org.tr',
        'sort_order' => 4
    ],
    [
        'name_tr' => 'Fatma KAYA',
        'name_en' => 'Fatma KAYA',
        'position_tr' => 'Ticaret Sicili Müdürü',
        'position_en' => 'Trade Registry Manager',
        'department_tr' => 'Ticaret Sicili',
        'department_en' => 'Trade Registry',
        'parent_id' => null, // Will be set to Yunus ATMALI's ID
        'level' => 1,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'kahramanmarastsm46@gmail.com',
        'sort_order' => 5
    ],
    [
        'name_tr' => 'Burak BERKTAŞ',
        'name_en' => 'Burak BERKTAŞ',
        'position_tr' => 'Muhasebe Müdürü',
        'position_en' => 'Accounting Manager',
        'department_tr' => 'Muhasebe',
        'department_en' => 'Accounting',
        'parent_id' => null, // Will be set to Yunus ATMALI's ID
        'level' => 1,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'b.berktas@kmtso.org.tr',
        'sort_order' => 6
    ],
    
    // Level 2 - Sorumlular ve Personel
    [
        'name_tr' => 'Şebnem TAŞKIRAN',
        'name_en' => 'Şebnem TAŞKIRAN',
        'position_tr' => 'Saha Sorumlusu',
        'position_en' => 'Field Supervisor',
        'department_tr' => 'Akreditasyon',
        'department_en' => 'Accreditation',
        'parent_id' => null, // Will be set to appropriate manager
        'level' => 2,
        'phone' => '0344 325 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'akrediasyon@kmtso.org.tr',
        'sort_order' => 7
    ],
    [
        'name_tr' => 'Özlem AVGIN',
        'name_en' => 'Özlem AVGIN',
        'position_tr' => 'Meslek Komiteleri Sorumlusu',
        'position_en' => 'Professional Committees Supervisor',
        'department_tr' => 'Meslek Komiteleri',
        'department_en' => 'Professional Committees',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'o.avgin@kmtso.org.tr',
        'sort_order' => 8
    ],
    [
        'name_tr' => 'Mustafa Ö.Ertuğrul',
        'name_en' => 'Mustafa Ö.Ertuğrul',
        'position_tr' => 'Sayısal Takoğraf ve K Belge M.',
        'position_en' => 'Digital Tachograph and K Document Manager',
        'department_tr' => 'Sayısal Takoğraf',
        'department_en' => 'Digital Tachograph',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'm.ertugrul@kmtso.org.tr',
        'sort_order' => 9
    ],
    [
        'name_tr' => 'Elçin Akpınar Bozdoğan',
        'name_en' => 'Elçin Akpınar Bozdoğan',
        'position_tr' => 'Sigortacılık Hizmetleri',
        'position_en' => 'Insurance Services',
        'department_tr' => 'Sigortacılık',
        'department_en' => 'Insurance',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'e.bozdogan@kmtso.org.tr',
        'sort_order' => 10
    ],
    [
        'name_tr' => 'Harun Muhammet Narlı',
        'name_en' => 'Harun Muhammet Narlı',
        'position_tr' => 'Kapasite Raporları ve iş Makinaları Tescilleri',
        'position_en' => 'Capacity Reports and Machinery Registrations',
        'department_tr' => 'Kapasite Raporları',
        'department_en' => 'Capacity Reports',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'h.narli@kmtso.org.tr',
        'sort_order' => 11
    ],
    [
        'name_tr' => 'Ali Şirikçi',
        'name_en' => 'Ali Şirikçi',
        'position_tr' => 'Kapasite Raporları ve iş Makinaları Tescilleri',
        'position_en' => 'Capacity Reports and Machinery Registrations',
        'department_tr' => 'Kapasite Raporları',
        'department_en' => 'Capacity Reports',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'a.sirikci@kmtso.org.tr',
        'sort_order' => 12
    ],
    [
        'name_tr' => 'Selin Balı',
        'name_en' => 'Selin Balı',
        'position_tr' => 'Vezne Personeli',
        'position_en' => 'Cashier',
        'department_tr' => 'Vezne',
        'department_en' => 'Cashier',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 's.bali@kmtso.org.tr',
        'sort_order' => 13
    ],
    [
        'name_tr' => 'Derya Doğan',
        'name_en' => 'Derya Doğan',
        'position_tr' => 'Üyelik ve Belgelendirme Hizmetleri',
        'position_en' => 'Membership and Certification Services',
        'department_tr' => 'Üyelik ve Belgelendirme',
        'department_en' => 'Membership and Certification',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'd.dogan@kmtso.org.tr',
        'sort_order' => 14
    ],
    [
        'name_tr' => 'M.Raşit Ertürkmen',
        'name_en' => 'M.Raşit Ertürkmen',
        'position_tr' => 'Üyelik ve Belgelendirme Hizmetleri',
        'position_en' => 'Membership and Certification Services',
        'department_tr' => 'Üyelik ve Belgelendirme',
        'department_en' => 'Membership and Certification',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'r.ertürkmen@kmtso.org.tr',
        'sort_order' => 15
    ],
    [
        'name_tr' => 'Semih Bayazıt',
        'name_en' => 'Semih Bayazıt',
        'position_tr' => 'Ticaret Sicili Personeli',
        'position_en' => 'Trade Registry Staff',
        'department_tr' => 'Ticaret Sicili',
        'department_en' => 'Trade Registry',
        'parent_id' => null, // Will be set to Fatma KAYA's ID
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 's.bayazit@kmtso.org.tr',
        'sort_order' => 16
    ],
    [
        'name_tr' => 'Ayşegül Aslantürk',
        'name_en' => 'Ayşegül Aslantürk',
        'position_tr' => 'Ticaret Sicili Personeli',
        'position_en' => 'Trade Registry Staff',
        'department_tr' => 'Ticaret Sicili',
        'department_en' => 'Trade Registry',
        'parent_id' => null, // Will be set to Fatma KAYA's ID
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => '',
        'sort_order' => 17
    ],
    [
        'name_tr' => 'Murat Sürücü',
        'name_en' => 'Murat Sürücü',
        'position_tr' => 'Tic. Sicil Personeli',
        'position_en' => 'Trade Registry Staff',
        'department_tr' => 'Ticaret Sicili',
        'department_en' => 'Trade Registry',
        'parent_id' => null, // Will be set to Fatma KAYA's ID
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'm.sürücü@kmtso.org.tr',
        'sort_order' => 18
    ],
    [
        'name_tr' => 'Fatoş Gülperi Kabalcı',
        'name_en' => 'Fatoş Gülperi Kabalcı',
        'position_tr' => 'Özel Kalem',
        'position_en' => 'Private Secretary',
        'department_tr' => 'Genel Sekreterlik',
        'department_en' => 'General Secretariat',
        'parent_id' => null, // Will be set to Yunus ATMALI's ID
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'ozelkalem@kmtso.org.tr',
        'sort_order' => 19
    ],
    [
        'name_tr' => 'Mine Sevran',
        'name_en' => 'Mine Sevran',
        'position_tr' => 'Kigem Proje Koordinatörü',
        'position_en' => 'Kigem Project Coordinator',
        'department_tr' => 'Proje',
        'department_en' => 'Project',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'm.sevran@kmtso.org.tr',
        'sort_order' => 20
    ],
    [
        'name_tr' => 'İrem Kılıç',
        'name_en' => 'İrem Kılıç',
        'position_tr' => 'Proje Uzman Yrd.',
        'position_en' => 'Assistant Project Specialist',
        'department_tr' => 'Proje',
        'department_en' => 'Project',
        'parent_id' => null, // Will be set to Mine Sevran's ID if needed
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'i.kilic@kmtso.org.tr',
        'sort_order' => 21
    ],
    [
        'name_tr' => 'Deniz Taşcı',
        'name_en' => 'Deniz Taşcı',
        'position_tr' => 'Organizasyon - Eğitim Sorumlusu',
        'position_en' => 'Organization - Training Supervisor',
        'department_tr' => 'Organizasyon ve Eğitim',
        'department_en' => 'Organization and Training',
        'parent_id' => null,
        'level' => 2,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => 'd.taşcı@kmtso.org.tr',
        'sort_order' => 22
    ],
    
    // Level 3 - Diğer Personel
    [
        'name_tr' => 'Hacı Ali Güzelçiftçi',
        'name_en' => 'Hacı Ali Güzelçiftçi',
        'position_tr' => 'Makam Şoförü',
        'position_en' => 'Official Driver',
        'department_tr' => 'Genel Sekreterlik',
        'department_en' => 'General Secretariat',
        'parent_id' => null,
        'level' => 3,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => '',
        'sort_order' => 23
    ],
    [
        'name_tr' => 'Ali Fincan',
        'name_en' => 'Ali Fincan',
        'position_tr' => 'Makam Şoförü',
        'position_en' => 'Official Driver',
        'department_tr' => 'Genel Sekreterlik',
        'department_en' => 'General Secretariat',
        'parent_id' => null,
        'level' => 3,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => '',
        'sort_order' => 24
    ],
    [
        'name_tr' => 'Halil Konuş',
        'name_en' => 'Halil Konuş',
        'position_tr' => 'Makam Şoförü',
        'position_en' => 'Official Driver',
        'department_tr' => 'Genel Sekreterlik',
        'department_en' => 'General Secretariat',
        'parent_id' => null,
        'level' => 3,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => '',
        'sort_order' => 25
    ],
    [
        'name_tr' => 'Hacı İbrahim Yüce',
        'name_en' => 'Hacı İbrahim Yüce',
        'position_tr' => 'Hizmetli',
        'position_en' => 'Custodian',
        'department_tr' => 'Genel Hizmetler',
        'department_en' => 'General Services',
        'parent_id' => null,
        'level' => 3,
        'phone' => '',
        'phone2' => '',
        'extension' => '',
        'email' => '',
        'sort_order' => 26
    ],
    [
        'name_tr' => 'Akif Eroğlu',
        'name_en' => 'Akif Eroğlu',
        'position_tr' => 'Hizmetli',
        'position_en' => 'Custodian',
        'department_tr' => 'Genel Hizmetler',
        'department_en' => 'General Services',
        'parent_id' => null,
        'level' => 3,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => '',
        'sort_order' => 27
    ],
    [
        'name_tr' => 'Mustafa Gök',
        'name_en' => 'Mustafa Gök',
        'position_tr' => 'Servis Personeli',
        'position_en' => 'Service Staff',
        'department_tr' => 'Genel Hizmetler',
        'department_en' => 'General Services',
        'parent_id' => null,
        'level' => 3,
        'phone' => '344 235 32 20',
        'phone2' => '',
        'extension' => '',
        'email' => '',
        'sort_order' => 28
    ]
];

try {
    $pdo->beginTransaction();
    
    // Önce tüm personeli ekle (parent_id olmadan)
    $insertedIds = [];
    
    foreach ($staffMembers as $index => $member) {
        $stmt = $pdo->prepare("
            INSERT INTO staff 
            (name_tr, name_en, position_tr, position_en, department_tr, department_en, 
             parent_id, level, phone, phone2, extension, email, sort_order, status) 
            VALUES 
            (:name_tr, :name_en, :position_tr, :position_en, :department_tr, :department_en, 
             :parent_id, :level, :phone, :phone2, :extension, :email, :sort_order, 'active')
            ON DUPLICATE KEY UPDATE
                name_en = VALUES(name_en),
                position_tr = VALUES(position_tr),
                position_en = VALUES(position_en),
                department_tr = VALUES(department_tr),
                department_en = VALUES(department_en),
                level = VALUES(level),
                phone = VALUES(phone),
                phone2 = VALUES(phone2),
                extension = VALUES(extension),
                email = VALUES(email),
                sort_order = VALUES(sort_order),
                status = 'active'
        ");
        
        $stmt->execute([
            ':name_tr' => $member['name_tr'],
            ':name_en' => $member['name_en'],
            ':position_tr' => $member['position_tr'],
            ':position_en' => $member['position_en'],
            ':department_tr' => $member['department_tr'],
            ':department_en' => $member['department_en'],
            ':parent_id' => null, // İlk önce null, sonra güncellenecek
            ':level' => $member['level'],
            ':phone' => $member['phone'],
            ':phone2' => $member['phone2'],
            ':extension' => $member['extension'],
            ':email' => $member['email'],
            ':sort_order' => $member['sort_order']
        ]);
        
        $insertedIds[$index] = $pdo->lastInsertId();
        echo "✓ " . $member['name_tr'] . " (" . $member['position_tr'] . ") eklendi/güncellendi<br>";
    }
    
    // Şimdi parent_id'leri ayarla
    // Yunus ATMALI (index 0) - Genel Sekreter
    $generalSecretaryId = $insertedIds[0];
    
    // Genel Sekreter Yardımcıları (index 1, 2)
    if (isset($insertedIds[1])) {
        $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = 1 WHERE id = :id");
        $stmt->execute([':parent_id' => $generalSecretaryId, ':id' => $insertedIds[1]]);
        echo "✓ Serdal ŞERBETÇİOĞLU parent_id güncellendi<br>";
    }
    if (isset($insertedIds[2])) {
        $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = 1 WHERE id = :id");
        $stmt->execute([':parent_id' => $generalSecretaryId, ':id' => $insertedIds[2]]);
        echo "✓ Fehmi ÇAKIROĞLU parent_id güncellendi<br>";
    }
    
    // Müdürler (index 3, 4, 5) - Genel Sekreter'e bağlı
    for ($i = 3; $i <= 5; $i++) {
        if (isset($insertedIds[$i])) {
            $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = 1 WHERE id = :id");
            $stmt->execute([':parent_id' => $generalSecretaryId, ':id' => $insertedIds[$i]]);
            echo "✓ " . $staffMembers[$i]['name_tr'] . " parent_id güncellendi<br>";
        }
    }
    
    // Fatma KAYA (index 4) - Ticaret Sicili Müdürü
    $ticaretSiciliManagerId = $insertedIds[4];
    
    // Ticaret Sicili Personeli (index 15, 16, 17) - Fatma KAYA'ya bağlı
    for ($i = 15; $i <= 17; $i++) {
        if (isset($insertedIds[$i])) {
            $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = 2 WHERE id = :id");
            $stmt->execute([':parent_id' => $ticaretSiciliManagerId, ':id' => $insertedIds[$i]]);
            echo "✓ " . $staffMembers[$i]['name_tr'] . " parent_id güncellendi<br>";
        }
    }
    
    // Fatoş Gülperi Kabalcı (index 18) - Özel Kalem, Genel Sekreter'e bağlı
    if (isset($insertedIds[18])) {
        $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = 2 WHERE id = :id");
        $stmt->execute([':parent_id' => $generalSecretaryId, ':id' => $insertedIds[18]]);
        echo "✓ Fatoş Gülperi Kabalcı parent_id güncellendi<br>";
    }
    
    // Mine Sevran (index 19) - Proje Koordinatörü
    $projectCoordinatorId = $insertedIds[19];
    
    // İrem Kılıç (index 20) - Proje Uzman Yrd., Mine Sevran'a bağlı
    if (isset($insertedIds[20])) {
        $stmt = $pdo->prepare("UPDATE staff SET parent_id = :parent_id, level = 2 WHERE id = :id");
        $stmt->execute([':parent_id' => $projectCoordinatorId, ':id' => $insertedIds[20]]);
        echo "✓ İrem Kılıç parent_id güncellendi<br>";
    }
    
    $pdo->commit();
    
    echo "<br><br><strong>İşlem Tamamlandı!</strong><br>";
    echo "Toplam " . count($staffMembers) . " personel eklendi/güncellendi.<br>";
    echo "<br><a href='admin/staff.php'>Admin Panelinde Görüntüle</a><br>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<br><strong>HATA:</strong> " . $e->getMessage();
    echo "<br>İşlem geri alındı.";
}



