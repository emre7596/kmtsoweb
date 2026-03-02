<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$sections = [
    'sicil-mudurlugu' => [
        'title_tr' => 'Sicil Müdürlüğü',
        'content_tr' => <<<HTML
<h3>TİCARET SİCİLİ MÜDÜRLÜĞÜ</h3>
<p>Müdürlük, il merkezindeki ticaret ve sanayi odaları veya ticaret odalarında faaliyet gösterecek şekilde Bakanlık tarafından kurulur. Bakanlık il merkezleri dışındaki odalarda da müdürlük kurabilir. İlimizde <strong>Afşin</strong> ve <strong>Elbistan</strong> ilçelerinde ayrı müdürlük bulunmaktadır. Ayrıca oda yönetim kurulunun teklifi ve Bakanlığın onayı ile müdürlüğe bağlı şubeler ve temsilcilikler kurulabilir.</p>
<p>İlimizin Onikişubat, Dulkadiroğlu, Andırın, Çağlayancerit, Göksun, Türkoğlu, Pazarcık ilçeleri Müdürlüğümüz işlem çevresi içerisindedir.</p>
<p>Müdürlük; müdür, müdür yardımcıları ve diğer personelden oluşur. Tescil işlemleri müdür, müdür yardımcısı ve diğer personel arasından atanacak olan tescile yetkili personel tarafından 6102 sayılı Türk Ticaret Kanunu hükümlerine, Ticaret Sicili Yönetmeliğine, tebliğler ve genelgelere göre yapılır.</p>
<h4>ÖNEMLİ NOT</h4>
<ul>
  <li><strong>KURULUŞ, BİRLEŞME, BÖLÜNME VE TÜR DEĞİŞİKLİĞİ</strong> işlemleri ile ilgili ön inceleme yapılabilmesi için, talep numarası ve bu işlemlere ilişkin kararları/belgeleri <strong>kahramanmarastsm@gmail.com</strong> adresine gönderdikten sonra Müdürlüğümüzden veya <strong>0344 235 32 20 / 138</strong> numaralı telefondan randevu alınması gerekmektedir.</li>
  <li>Yukarıda sayılan işlemler harici karar incelemesi yapılmayacaktır. Tescil yaptıracak üyelerimizin şirket yetkilisi adına e-Devlet şifresi ile MERSİS girişi yapmaları, MERSİS programından müracaat tamamlandığını gösterir talep numarası ve tescil için gerekli evraklarla Müdürlüğümüze 13:00-16:00 saatleri arasında bizzat gelmeleri halinde tescil işlemi gerçekleştirilecektir. Yeni şirket kuruluşu ve tür değişikliği işlemlerinde mutlaka randevu alınmalıdır.</li>
  <li>Ticaret Sicil işlemleri için gereken tüm işlem listeleri, örnek evraklar ve doldurulmaya hazır MS-Word belgeleri ilgili işlem başlıklarında yer almaktadır.</li>
  <li>01.03.2022 tarihinden itibaren Ticaret Sicili Müdürlüğüne imza beyannamesi vermesi gereken gerçek kişilerden yeni kimlik kartı olanların imza beyannameleri ile görevi kabul yazıları MERSİS üzerinden elektronik ortamda temin edildiğinden ayrıca görev kabul yazısı ve imza beyannamesi vermelerine gerek bulunmamaktadır (6102 sayılı Kanun madde 40).</li>
  <li>Yeni kimlik kartı sahibi olmayan yetkililer imza beyannamesi ve görevi kabul yazısını eski usulde vermeye devam edecektir.</li>
  <li>Yeni uygulamalara ilişkin yardım dokümanlarına <a href="https://mersis.ticaret.gov.tr/Portal/Home/Index" target="_blank" rel="noopener noreferrer">MERSİS</a> ana sayfasındaki “Kullanım Kılavuzu &gt; Dijital İmza Beyanı İşlemleri” adımları veya MERSİS kullanıcı girişi sonrası “Yardım - Videolar &gt; Dijital İmza İşlemleri” adımları ile ulaşılabilir.</li>
</ul>
HTML
    ],
    'sicil-mudurlugu-gorevleri' => [
        'title_tr' => 'Sicil Müdürlüğü Görevleri',
        'content_tr' => <<<HTML
<p>Tescil işlemleri; 6102 sayılı Türk Ticaret Kanunu, Ticaret Sicili Yönetmeliği, ilgili tebliğ ve genelgeler kapsamında yürütülür.</p>
<ul>
  <li>Tescile tabi işlemlerin mevzuata uygunluğunun kontrolü</li>
  <li>MERSİS talep süreçlerinin değerlendirilmesi</li>
  <li>Tescil, ilan ve sicil kayıtlarının güncel tutulması</li>
  <li>Üyelere işlem süreçleri ve evrak gereklilikleri hakkında bilgilendirme</li>
</ul>
HTML
    ],
    'mersis' => [
        'title_tr' => 'MERSİS',
        'content_tr' => <<<HTML
<p>MERSİS üzerinden başvuru süreçleri yürütülmektedir. Tescil yaptıracak üyelerimizin, şirket yetkilisi adına e-Devlet şifresi ile sisteme giriş yaparak işlem talep numarası oluşturması gerekmektedir.</p>
<p>Yardım dokümanları ve dijital imza işlemlerine ilişkin videolara <a href="https://mersis.ticaret.gov.tr/Portal/Home/Index" target="_blank" rel="noopener noreferrer">MERSİS portalı</a> üzerinden erişebilirsiniz.</p>
HTML
    ],
    'yurt-disi-merkezli-sirketin-sube-acilisi' => [
        'title_tr' => 'Yurt Dışı Merkezli Şirketin Şube Açılışı',
        'content_tr' => '<p>Yurt dışı merkezli şirketlerin şube açılış süreçlerinde gerekli evraklar ve adımlar için Müdürlüğümüz ile iletişime geçiniz. İşlem öncesi MERSİS talep numarası oluşturulması gerekmektedir.</p>'
    ],
    'sicilden-alinacak-belgeler' => [
        'title_tr' => 'Sicilden Alınacak Belgeler',
        'content_tr' => '<p>Sicilden alınabilecek belge türleri ve başvuru usulleri için ilgili işlem başlıklarını inceleyiniz. Belge talepleri işlem yoğunluğuna göre değerlendirilmektedir.</p>'
    ],
    'istenen-evraklar-anonim' => [
        'title_tr' => 'İstenen Evraklar - Anonim Şirketi',
        'content_tr' => <<<HTML
<p>Aşağıdaki işlem başlıkları için ilgili evrak listelerini kullanabilirsiniz:</p>
<ul>
  <li>KURULUŞ</li>
  <li>ADRES DEĞİŞİKLİĞİ</li>
  <li>SINIRLI YETKİ İLE İLGİLİ İŞLEMLER</li>
  <li>SINIRLI YETKİLİ ATANMASINA İLİŞKİN İÇ YÖNERGE TESCİLİ</li>
  <li>SINIRLI YETKİLİ ATANMASI / İSTİFASI</li>
  <li>YÖNETİM KURULU ÜYESİ İSTİFA</li>
  <li>ANA SÖZLEŞME DEĞİŞİKLİĞİ</li>
  <li>MERKEZ NAKLİ (GELEN / GİDEN)</li>
  <li>SERMAYE (ARTIRIM / AZALTIM)</li>
  <li>GENEL KURUL (TESCİLE TABİ OLMAYAN DAHİL)</li>
  <li>DENETÇİ SEÇİMİ</li>
  <li>ŞUBE AÇILIŞI / KAPANIŞI</li>
  <li>TASFİYEYE GİRİŞ / TASFİYE SONU / TASFİYEDEN DÖNÜLMESİ / EK TASFİYE</li>
  <li>SİGORTA ACENTELİK / FESİH</li>
  <li>TEK ORTAKLIK İŞLEMLERİ</li>
  <li>DAHASI (İSİM-SOYİSİM DEĞİŞİKLİĞİ, İHYA, YABANCI YETKİLİ/ORTAK İŞLEMLERİ)</li>
</ul>
HTML
    ],
    'istenen-evraklar-limited' => [
        'title_tr' => 'İstenen Evraklar - Limited ŞTİ.',
        'content_tr' => <<<HTML
<p>Aşağıdaki işlem başlıkları için ilgili evrak listelerini kullanabilirsiniz:</p>
<ul>
  <li>KURULUŞ</li>
  <li>ADRES DEĞİŞİKLİĞİ</li>
  <li>HİSSE DEVRİ / VERASETEN HİSSE DEVRİ</li>
  <li>MÜDÜR ATAMASI (YETKİ İŞLEMİ)</li>
  <li>SINIRLI YETKİLİ İLE İLGİLİ İÇ YÖNERGE TESCİLİ</li>
  <li>ANA SÖZLEŞME DEĞİŞİKLİĞİ</li>
  <li>MERKEZ NAKLİ (GELEN / GİDEN)</li>
  <li>SERMAYE (ARTIRIM / AZALTIM)</li>
  <li>GENEL KURUL (TESCİLE TABİ OLMAYAN DAHİL)</li>
  <li>ŞUBE AÇILIŞI / KAPANIŞI</li>
  <li>TASFİYE VE EK TASFİYE</li>
  <li>SİGORTA ACENTELİĞİ / FESİH</li>
  <li>DAHASI (AD-SOYAD DEĞİŞİKLİĞİ, İHYA, YABANCI ORTAK-YETKİLİ İŞLEMLERİ)</li>
</ul>
HTML
    ],
    'istenen-evraklar-bolunme' => [
        'title_tr' => 'İstenen Evraklar - Bölünme',
        'content_tr' => '<ul><li>GENEL BİLGİ</li><li>TAM BÖLÜNME İÇİN İSTENEN EVRAKLAR</li><li>KISMİ BÖLÜNME İÇİN İSTENEN EVRAKLAR</li></ul>'
    ],
    'istenen-evraklar-birlesme' => [
        'title_tr' => 'İstenen Evraklar - Birleşme',
        'content_tr' => '<ul><li>GENEL BİLGİ</li><li>ŞAHIS İLE ŞİRKET BİRLEŞMESİ</li><li>ŞİRKET İLE ŞİRKET BİRLEŞMESİ</li><li>KOLAYLAŞTIRILMIŞ BİRLEŞME</li></ul>'
    ],
    'istenen-evraklar-tur-degisikligi' => [
        'title_tr' => 'İstenen Evraklar - Tür Değişikliği',
        'content_tr' => '<ul><li>ŞAHISTAN ŞİRKETE DÖNÜŞME</li><li>LİMİTED ŞİRKETTEN ŞAHSA DÖNÜŞME</li><li>ANONİM ŞİRKETTEN ŞAHSA DÖNÜŞME</li><li>LİMİTED ŞİRKETTEN ANONİM ŞİRKETE DÖNÜŞME</li><li>ANONİM ŞİRKETTEN LİMİTED ŞİRKETE DÖNÜŞME</li></ul>'
    ],
    'iktisadi-isletme-acilisi' => [
        'title_tr' => 'İstenen Evraklar - İktisadi İşletme Açılışı',
        'content_tr' => '<p>İktisadi işletme açılışı için gerekli evraklar ilgili işlem başlığında yer almaktadır.</p>'
    ],
    'is-ortakligi' => [
        'title_tr' => 'İstenen Evraklar – İş Ortaklığı (Tüzel Kişiler)',
        'content_tr' => '<p>İş ortaklığı (tüzel kişiler) işlemleri için gerekli evraklar ilgili işlem başlığında yer almaktadır.</p>'
    ],
    'amac-konu-ornekleri' => [
        'title_tr' => 'Amaç Konu Örnekleri',
        'content_tr' => '<p>Şirket kuruluş ve değişiklik işlemlerinde kullanılabilecek amaç-konu örnekleri bu başlık altında sunulmaktadır.</p>'
    ],
];

try {
    $pdo = getDBConnection();
    $pdo->beginTransaction();

    $findStmt = $pdo->prepare("SELECT id FROM trade_registry_sections WHERE slug = :slug LIMIT 1");
    $updateStmt = $pdo->prepare("
        UPDATE trade_registry_sections
        SET title_tr = :title_tr,
            content_tr = :content_tr,
            status = 'active'
        WHERE id = :id
    ");
    $insertStmt = $pdo->prepare("
        INSERT INTO trade_registry_sections (parent_id, slug, title_tr, title_en, content_tr, content_en, sort_order, status)
        VALUES (NULL, :slug, :title_tr, :title_en, :content_tr, :content_en, :sort_order, 'active')
    ");

    $updated = 0;
    $inserted = 0;
    $order = 1;
    foreach ($sections as $slug => $row) {
        $titleTr = $row['title_tr'];
        $contentTr = $row['content_tr'];
        $titleEn = $row['title_en'] ?? $titleTr;
        $contentEn = $row['content_en'] ?? '<p>Content will be updated by the administration.</p>';

        $findStmt->execute([':slug' => $slug]);
        $id = (int)$findStmt->fetchColumn();
        if ($id > 0) {
            $updateStmt->execute([
                ':id' => $id,
                ':title_tr' => $titleTr,
                ':content_tr' => $contentTr,
            ]);
            $updated++;
        } else {
            $insertStmt->execute([
                ':slug' => $slug,
                ':title_tr' => $titleTr,
                ':title_en' => $titleEn,
                ':content_tr' => $contentTr,
                ':content_en' => $contentEn,
                ':sort_order' => $order,
            ]);
            $inserted++;
        }
        $order++;
    }

    $pdo->commit();
    echo "Trade registry content populated. Updated: {$updated}, Inserted: {$inserted}\n";
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Failed: " . $e->getMessage() . "\n");
    exit(1);
}
