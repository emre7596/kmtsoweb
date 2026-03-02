-- Oda Tarihçesi Menü Ekleme
-- Bu SQL dosyasını çalıştırarak "Oda Tarihçesi" menüsünü ekleyebilirsiniz

-- Önce "Oda Bilgileri" menüsünün ID'sini bulalım
SET @oda_bilgileri_id = (SELECT id FROM menus WHERE title_tr = 'Oda Bilgileri' OR title_en = 'Chamber Information' LIMIT 1);

-- Eğer "Oda Bilgileri" menüsü yoksa, önce onu oluşturalım
INSERT INTO menus (title_tr, title_en, url, parent_id, sort_order, status)
SELECT 'Oda Bilgileri', 'Chamber Information', '#', NULL, 1, 'active'
WHERE NOT EXISTS (SELECT 1 FROM menus WHERE title_tr = 'Oda Bilgileri' OR title_en = 'Chamber Information');

-- "Oda Bilgileri" ID'sini tekrar alalım
SET @oda_bilgileri_id = (SELECT id FROM menus WHERE title_tr = 'Oda Bilgileri' OR title_en = 'Chamber Information' LIMIT 1);

-- "Kurumsal Yapı" menüsünün ID'sini bulalım (eğer varsa)
SET @kurumsal_yapi_id = (SELECT id FROM menus WHERE title_tr = 'Kurumsal Yapı' AND parent_id = @oda_bilgileri_id LIMIT 1);

-- Eğer "Kurumsal Yapı" menüsü yoksa, onu oluşturalım
INSERT INTO menus (title_tr, title_en, url, parent_id, sort_order, status)
SELECT 'Kurumsal Yapı', 'Corporate Structure', '#', @oda_bilgileri_id, 1, 'active'
WHERE NOT EXISTS (SELECT 1 FROM menus WHERE title_tr = 'Kurumsal Yapı' AND parent_id = @oda_bilgileri_id);

-- "Kurumsal Yapı" ID'sini tekrar alalım
SET @kurumsal_yapi_id = (SELECT id FROM menus WHERE title_tr = 'Kurumsal Yapı' AND parent_id = @oda_bilgileri_id LIMIT 1);

-- "Oda Tarihçesi" menüsünü ekle (eğer yoksa)
INSERT INTO menus (title_tr, title_en, url, parent_id, sort_order, status)
SELECT 'Oda Tarihçesi', 'Chamber History', 'oda-tarihcesi.php', @kurumsal_yapi_id, 2, 'active'
WHERE NOT EXISTS (SELECT 1 FROM menus WHERE title_tr = 'Oda Tarihçesi' AND url = 'oda-tarihcesi.php');

-- Sonuçları kontrol et
SELECT 'Menü eklendi!' as Sonuc, 
       (SELECT COUNT(*) FROM menus WHERE title_tr = 'Oda Tarihçesi') as Oda_Tarihcesi_Sayisi,
       (SELECT id FROM menus WHERE title_tr = 'Oda Tarihçesi' LIMIT 1) as Oda_Tarihcesi_ID;



