<?php
/**
 * Meslek Komite Üyelerini Veritabanına Aktarma Scripti
 * https://www.kmtso.org.tr/meslek-komite-uyeleri adresinden alınan bilgiler
 */

require_once 'config/database.php';

$pdo = getDBConnection();

// Meslek komite üyeleri bilgileri - web arama sonuçlarından
$committeeMembers = [
    // 01. KOMİTE - İPLİK SANAYİ
    ['name_tr' => 'MAHMUT ARIKAN', 'name_en' => 'MAHMUT ARIKAN', 'position_tr' => 'Mes.Kom.Bşk', 'position_en' => 'Committee President', 'committee_number' => '01', 'committee_tr' => '01. KOMİTE - İPLİK SANAYİ', 'committee_en' => '01. COMMITTEE - YARN INDUSTRY', 'company_tr' => 'ARIKAN MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'ARIKAN MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'HARUN ALKAP', 'name_en' => 'HARUN ALKAP', 'position_tr' => 'Mes.Kom.Bşk.Yrd', 'position_en' => 'Vice President', 'committee_number' => '01', 'committee_tr' => '01. KOMİTE - İPLİK SANAYİ', 'committee_en' => '01. COMMITTEE - YARN INDUSTRY', 'company_tr' => 'ALKAPLAR İPLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'ALKAPLAR İPLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 2],
    ['name_tr' => 'ADNAN GEMCİ', 'name_en' => 'ADNAN GEMCİ', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '01', 'committee_tr' => '01. KOMİTE - İPLİK SANAYİ', 'committee_en' => '01. COMMITTEE - YARN INDUSTRY', 'company_tr' => 'MİKS İPLİK TEKSTİL SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'MİKS İPLİK TEKSTİL SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 3],
    ['name_tr' => 'ŞAKİR KÜTÜKÇÜ', 'name_en' => 'ŞAKİR KÜTÜKÇÜ', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '01', 'committee_tr' => '01. KOMİTE - İPLİK SANAYİ', 'committee_en' => '01. COMMITTEE - YARN INDUSTRY', 'company_tr' => 'KÜTÜKÇÜOĞLU MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'KÜTÜKÇÜOĞLU MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 4],
    ['name_tr' => 'KAMİL ARIKAN', 'name_en' => 'KAMİL ARIKAN', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '01', 'committee_tr' => '01. KOMİTE - İPLİK SANAYİ', 'committee_en' => '01. COMMITTEE - YARN INDUSTRY', 'company_tr' => 'ARKUM TEKSTİL PAZARLAMA SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'ARKUM TEKSTİL PAZARLAMA SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 5],
    
    // 02. KOMİTE - DOKUMA BOYA KASAR SANAYİ
    ['name_tr' => 'LEVENT ALAYBEYOĞLU', 'name_en' => 'LEVENT ALAYBEYOĞLU', 'position_tr' => 'Mes.Kom.Bşk', 'position_en' => 'Committee President', 'committee_number' => '02', 'committee_tr' => '02. KOMİTE - DOKUMA BOYA KASAR SANAYİ', 'committee_en' => '02. COMMITTEE - WEAVING DYEING FINISHING INDUSTRY', 'company_tr' => 'BEY-DAĞ TEKSTİL SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'BEY-DAĞ TEKSTİL SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'ESHABİL KIRICI', 'name_en' => 'ESHABİL KIRICI', 'position_tr' => 'Mes.Kom.Bşk.Yrd', 'position_en' => 'Vice President', 'committee_number' => '02', 'committee_tr' => '02. KOMİTE - DOKUMA BOYA KASAR SANAYİ', 'committee_en' => '02. COMMITTEE - WEAVING DYEING FINISHING INDUSTRY', 'company_tr' => 'KIRTEKS TEKSTİL SANAYİ VE TİCARET A.Ş.', 'company_en' => 'KIRTEKS TEKSTİL SANAYİ VE TİCARET A.Ş.', 'email' => '', 'sort_order' => 2],
    ['name_tr' => 'ALİ KARAFİLİK', 'name_en' => 'ALİ KARAFİLİK', 'position_tr' => 'Meslek Komite Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '02', 'committee_tr' => '02. KOMİTE - DOKUMA BOYA KASAR SANAYİ', 'committee_en' => '02. COMMITTEE - WEAVING DYEING FINISHING INDUSTRY', 'company_tr' => 'KOTON İNŞAAT TURİZM MENSUCAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'KOTON İNŞAAT TURİZM MENSUCAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 3],
    ['name_tr' => 'BÜNYAMİN DOKUMACI', 'name_en' => 'BÜNYAMİN DOKUMACI', 'position_tr' => 'Meslek Komite Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '02', 'committee_tr' => '02. KOMİTE - DOKUMA BOYA KASAR SANAYİ', 'committee_en' => '02. COMMITTEE - WEAVING DYEING FINISHING INDUSTRY', 'company_tr' => 'DOKUBOY DOKUMACILAR TEKSTİL MADENCİLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'company_en' => 'DOKUBOY DOKUMACILAR TEKSTİL MADENCİLİK SANAYİ VE TİCARET ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 4],
    ['name_tr' => 'NURETTİN DOKUMACI', 'name_en' => 'NURETTİN DOKUMACI', 'position_tr' => 'Meslek Komite Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '02', 'committee_tr' => '02. KOMİTE - DOKUMA BOYA KASAR SANAYİ', 'committee_en' => '02. COMMITTEE - WEAVING DYEING FINISHING INDUSTRY', 'company_tr' => 'MADOSA TEKSTİL VE GIDA SANAYİ VE TİCARET A.Ş.', 'company_en' => 'MADOSA TEKSTİL VE GIDA SANAYİ VE TİCARET A.Ş.', 'email' => '', 'sort_order' => 5],
    
    // 03. KOMİTE - ÖRME VE KONFEKSİYON SANAYİ
    ['name_tr' => 'MESUT ALKAP', 'name_en' => 'MESUT ALKAP', 'position_tr' => 'Meslek Komite Bşk.', 'position_en' => 'Committee President', 'committee_number' => '03', 'committee_tr' => '03. KOMİTE - ÖRME VE KONFEKSİYON SANAYİ', 'committee_en' => '03. COMMITTEE - KNITTING AND GARMENT INDUSTRY', 'company_tr' => 'DAMA ALKAPLAR ÖRME KUMAŞ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'DAMA ALKAPLAR ÖRME KUMAŞ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'HALİL İBRAHİM MÜŞTEKİN', 'name_en' => 'HALİL İBRAHİM MÜŞTEKİN', 'position_tr' => 'Mes.Kom.Bşk.Yrd', 'position_en' => 'Vice President', 'committee_number' => '03', 'committee_tr' => '03. KOMİTE - ÖRME VE KONFEKSİYON SANAYİ', 'committee_en' => '03. COMMITTEE - KNITTING AND GARMENT INDUSTRY', 'company_tr' => 'HİMTEKS MENSUCAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'HİMTEKS MENSUCAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 2],
    ['name_tr' => 'HİKMET GÜMÜŞER', 'name_en' => 'HİKMET GÜMÜŞER', 'position_tr' => 'Mes.Kom.Bşk.Yrd', 'position_en' => 'Vice President', 'committee_number' => '03', 'committee_tr' => '03. KOMİTE - ÖRME VE KONFEKSİYON SANAYİ', 'committee_en' => '03. COMMITTEE - KNITTING AND GARMENT INDUSTRY', 'company_tr' => 'BOZKURT KONFEKSİYON SANAYİ ANONİM ŞİRKETİ', 'company_en' => 'BOZKURT KONFEKSİYON SANAYİ ANONİM ŞİRKETİ', 'email' => '', 'sort_order' => 3],
    ['name_tr' => 'HARUN ÇİÇEKÇİ', 'name_en' => 'HARUN ÇİÇEKÇİ', 'position_tr' => 'Meslek Komite Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '03', 'committee_tr' => '03. KOMİTE - ÖRME VE KONFEKSİYON SANAYİ', 'committee_en' => '03. COMMITTEE - KNITTING AND GARMENT INDUSTRY', 'company_tr' => 'SAF MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ KAHRAMANMARAŞ ŞUBESİ', 'company_en' => 'SAF MENSUCAT SANAYİ VE TİCARET ANONİM ŞİRKETİ KAHRAMANMARAŞ ŞUBESİ', 'email' => '', 'sort_order' => 4],
    ['name_tr' => 'UĞUR KISAKÜREK', 'name_en' => 'UĞUR KISAKÜREK', 'position_tr' => 'Meslek Komite Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '03', 'committee_tr' => '03. KOMİTE - ÖRME VE KONFEKSİYON SANAYİ', 'committee_en' => '03. COMMITTEE - KNITTING AND GARMENT INDUSTRY', 'company_tr' => 'ATLAS GİYİM', 'company_en' => 'ATLAS GİYİM', 'email' => '', 'sort_order' => 5],
    
    // 25. KOMİTE - SAĞLIK KURULUŞLARI
    ['name_tr' => 'ŞEYMA EDİKLİ MAHMUTOĞLU', 'name_en' => 'ŞEYMA EDİKLİ MAHMUTOĞLU', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '25', 'committee_tr' => '25. KOMİTE - SAĞLIK KURULUŞLARI', 'committee_en' => '25. COMMITTEE - HEALTH INSTITUTIONS', 'company_tr' => 'DENTOCARE SAĞLIK HİZMETLERİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'DENTOCARE SAĞLIK HİZMETLERİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    
    // 26. KOMİTE - EĞİTİM KURULUŞLARI
    ['name_tr' => 'UĞUR AKSU', 'name_en' => 'UĞUR AKSU', 'position_tr' => 'Meslek Komite Başkanı', 'position_en' => 'Committee President', 'committee_number' => '26', 'committee_tr' => '26. KOMİTE - EĞİTİM KURULUŞLARI', 'committee_en' => '26. COMMITTEE - EDUCATIONAL INSTITUTIONS', 'company_tr' => 'KAHRAMANMARAŞ GELİŞİM ÖZEL EĞİTİM VE REHABİLİTASYON MERKEZİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'KAHRAMANMARAŞ GELİŞİM ÖZEL EĞİTİM VE REHABİLİTASYON MERKEZİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'OKTAY ÖZGER', 'name_en' => 'OKTAY ÖZGER', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '26', 'committee_tr' => '26. KOMİTE - EĞİTİM KURULUŞLARI', 'committee_en' => '26. COMMITTEE - EDUCATIONAL INSTITUTIONS', 'company_tr' => 'ASÇAY ÖZEL EĞİTİM VE ÖĞRETİM KURUMLARI DANIŞMANLIK HİZMETLERİ İNŞAAT TAAHHÜT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'ASÇAY ÖZEL EĞİTİM VE ÖĞRETİM KURUMLARI DANIŞMANLIK HİZMETLERİ İNŞAAT TAAHHÜT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 2],
    
    // 27. KOMİTE - HİZMET KURULUŞLARI
    ['name_tr' => 'MUSTAFA BALTACI', 'name_en' => 'MUSTAFA BALTACI', 'position_tr' => 'Meslek Komite Başkanı', 'position_en' => 'Committee President', 'committee_number' => '27', 'committee_tr' => '27. KOMİTE - HİZMET KURULUŞLARI', 'committee_en' => '27. COMMITTEE - SERVICE INSTITUTIONS', 'company_tr' => 'MUSTAFA BALTACI-MUSTAFA STAR ORGANİZASYON', 'company_en' => 'MUSTAFA BALTACI-MUSTAFA STAR ORGANİZASYON', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'NUMAN DEDEOĞLU', 'name_en' => 'NUMAN DEDEOĞLU', 'position_tr' => 'Mes.Kom.Bşk.Yrd.', 'position_en' => 'Vice President', 'committee_number' => '27', 'committee_tr' => '27. KOMİTE - HİZMET KURULUŞLARI', 'committee_en' => '27. COMMITTEE - SERVICE INSTITUTIONS', 'company_tr' => 'AKD ANALİTİK KURUMSAL DANIŞMANLIK DENETİM MÜŞAVİRLİK MÜHENDİSLİK VE EĞİTİM ÖĞRETİM HİZMETLERİ TİCARET', 'company_en' => 'AKD ANALİTİK KURUMSAL DANIŞMANLIK DENETİM MÜŞAVİRLİK MÜHENDİSLİK VE EĞİTİM ÖĞRETİM HİZMETLERİ TİCARET', 'email' => '', 'sort_order' => 2],
    ['name_tr' => 'İSMAİL DİNÇER', 'name_en' => 'İSMAİL DİNÇER', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '27', 'committee_tr' => '27. KOMİTE - HİZMET KURULUŞLARI', 'committee_en' => '27. COMMITTEE - SERVICE INSTITUTIONS', 'company_tr' => 'İSFA MADENCİLİK BİLGİSAYAR YAZILIM TELEKOMÜNİKASYON PAZARLAMA SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'İSFA MADENCİLİK BİLGİSAYAR YAZILIM TELEKOMÜNİKASYON PAZARLAMA SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 3],
    ['name_tr' => 'HASAN ESAT IŞIK', 'name_en' => 'HASAN ESAT IŞIK', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '27', 'committee_tr' => '27. KOMİTE - HİZMET KURULUŞLARI', 'committee_en' => '27. COMMITTEE - SERVICE INSTITUTIONS', 'company_tr' => 'HASAN ESAT IŞIK-HSN EĞİTİM VE DANIŞMANLIK HİZMETLERİ', 'company_en' => 'HASAN ESAT IŞIK-HSN EĞİTİM VE DANIŞMANLIK HİZMETLERİ', 'email' => '', 'sort_order' => 4],
    ['name_tr' => 'RABİA YURTSEVER', 'name_en' => 'RABİA YURTSEVER', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '27', 'committee_tr' => '27. KOMİTE - HİZMET KURULUŞLARI', 'committee_en' => '27. COMMITTEE - SERVICE INSTITUTIONS', 'company_tr' => 'RABİA YURTSEVER- RA POZİTİF DANIŞMANLIK', 'company_en' => 'RABİA YURTSEVER- RA POZİTİF DANIŞMANLIK', 'email' => '', 'sort_order' => 5],
    
    // 28. KOMİTE - YİYECEK İÇECEK HİZMETLERİ
    ['name_tr' => 'SERDAR ŞAVKILI', 'name_en' => 'SERDAR ŞAVKILI', 'position_tr' => 'Meslek Komite Başkanı', 'position_en' => 'Committee President', 'committee_number' => '28', 'committee_tr' => '28. KOMİTE - YİYECEK İÇECEK HİZMETLERİ', 'committee_en' => '28. COMMITTEE - FOOD AND BEVERAGE SERVICES', 'company_tr' => 'SERDAR ŞAVKILI İNŞAAT GIDA TEKSTİL TARIM HAYVANCILIK TEMİZLİK TAŞIMACILIK TURİZM SANAYİ VE TİCARET L', 'company_en' => 'SERDAR ŞAVKILI İNŞAAT GIDA TEKSTİL TARIM HAYVANCILIK TEMİZLİK TAŞIMACILIK TURİZM SANAYİ VE TİCARET L', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'MEHMET ÇULLU', 'name_en' => 'MEHMET ÇULLU', 'position_tr' => 'Mes.Kom.Bşk.Yrd', 'position_en' => 'Vice President', 'committee_number' => '28', 'committee_tr' => '28. KOMİTE - YİYECEK İÇECEK HİZMETLERİ', 'committee_en' => '28. COMMITTEE - FOOD AND BEVERAGE SERVICES', 'company_tr' => 'MEHMET ÇULLU-MC HAYVANCILIK TARIM PROJE VE DANIŞMANLIK FİRMASI', 'company_en' => 'MEHMET ÇULLU-MC HAYVANCILIK TARIM PROJE VE DANIŞMANLIK FİRMASI', 'email' => '', 'sort_order' => 2],
    ['name_tr' => 'ERDAL KANBUR', 'name_en' => 'ERDAL KANBUR', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '28', 'committee_tr' => '28. KOMİTE - YİYECEK İÇECEK HİZMETLERİ', 'committee_en' => '28. COMMITTEE - FOOD AND BEVERAGE SERVICES', 'company_tr' => 'ERDAL KANBUR – YAŞAR PASTANESİ', 'company_en' => 'ERDAL KANBUR – YAŞAR PASTANESİ', 'email' => '', 'sort_order' => 3],
    ['name_tr' => 'VEYSEL ULURAK', 'name_en' => 'VEYSEL ULURAK', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '28', 'committee_tr' => '28. KOMİTE - YİYECEK İÇECEK HİZMETLERİ', 'committee_en' => '28. COMMITTEE - FOOD AND BEVERAGE SERVICES', 'company_tr' => 'AGV GIDA YEMEKÇİLİK TEMİZLİK İNŞAAT TAŞIMACILIK TURİZM SANAYİ TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'AGV GIDA YEMEKÇİLİK TEMİZLİK İNŞAAT TAŞIMACILIK TURİZM SANAYİ TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 4],
    
    // 29. KOMİTE - MÜHENDİSLİK MİMARLIK FAALİYETLERİ
    ['name_tr' => 'CEMİL TUĞRUL ÖZDÖŞEMECİ', 'name_en' => 'CEMİL TUĞRUL ÖZDÖŞEMECİ', 'position_tr' => 'Meslek Komite Başkanı', 'position_en' => 'Committee President', 'committee_number' => '29', 'committee_tr' => '29. KOMİTE - MÜHENDİSLİK MİMARLIK FAALİYETLERİ', 'committee_en' => '29. COMMITTEE - ENGINEERING AND ARCHITECTURE ACTIVITIES', 'company_tr' => 'BCE GÜVEN YAPI DENETİM LİMİTED ŞİRKETİ', 'company_en' => 'BCE GÜVEN YAPI DENETİM LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 1],
    ['name_tr' => 'KEMAL KUBİLAY KESKİN', 'name_en' => 'KEMAL KUBİLAY KESKİN', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '29', 'committee_tr' => '29. KOMİTE - MÜHENDİSLİK MİMARLIK FAALİYETLERİ', 'committee_en' => '29. COMMITTEE - ENGINEERING AND ARCHITECTURE ACTIVITIES', 'company_tr' => 'KMS HARİTA MİMARLIK MÜHENDİSLİK YAPI SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'KMS HARİTA MİMARLIK MÜHENDİSLİK YAPI SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 2],
    ['name_tr' => 'YUNUS EMRE KAÇAMAZ', 'name_en' => 'YUNUS EMRE KAÇAMAZ', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '29', 'committee_tr' => '29. KOMİTE - MÜHENDİSLİK MİMARLIK FAALİYETLERİ', 'committee_en' => '29. COMMITTEE - ENGINEERING AND ARCHITECTURE ACTIVITIES', 'company_tr' => 'YUNUS EMRE KAÇAMAZ', 'company_en' => 'YUNUS EMRE KAÇAMAZ', 'email' => '', 'sort_order' => 3],
    ['name_tr' => 'SÜLEYMAN ŞENEL', 'name_en' => 'SÜLEYMAN ŞENEL', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '29', 'committee_tr' => '29. KOMİTE - MÜHENDİSLİK MİMARLIK FAALİYETLERİ', 'committee_en' => '29. COMMITTEE - ENGINEERING AND ARCHITECTURE ACTIVITIES', 'company_tr' => 'M TASARIM MÜHENDİSLİK MİMARLIK İNŞAAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'M TASARIM MÜHENDİSLİK MİMARLIK İNŞAAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 4],
    ['name_tr' => 'HÜLYA KAPTANOĞLU', 'name_en' => 'HÜLYA KAPTANOĞLU', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '29', 'committee_tr' => '29. KOMİTE - MÜHENDİSLİK MİMARLIK FAALİYETLERİ', 'committee_en' => '29. COMMITTEE - ENGINEERING AND ARCHITECTURE ACTIVITIES', 'company_tr' => 'KAPTAN DİZAYN ENDÜSTRİYEL ÜRÜNLER MİMARLIK MÜHENDİSLİK İNŞAAT TAAHHÜT PAZARLAMA SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'KAPTAN DİZAYN ENDÜSTRİYEL ÜRÜNLER MİMARLIK MÜHENDİSLİK İNŞAAT TAAHHÜT PAZARLAMA SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 5],
    ['name_tr' => 'AYKUT BAŞTUHAN', 'name_en' => 'AYKUT BAŞTUHAN', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '29', 'committee_tr' => '29. KOMİTE - MÜHENDİSLİK MİMARLIK FAALİYETLERİ', 'committee_en' => '29. COMMITTEE - ENGINEERING AND ARCHITECTURE ACTIVITIES', 'company_tr' => 'MAVİ DENİZ ELEKTRİK ELEKTRONİK MÜHENDİSLİĞİ İNŞAAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'company_en' => 'MAVİ DENİZ ELEKTRİK ELEKTRONİK MÜHENDİSLİĞİ İNŞAAT SANAYİ VE TİCARET LİMİTED ŞİRKETİ', 'email' => '', 'sort_order' => 6],
    
    // 09. KOMİTE - YAPI SANAYİ
    ['name_tr' => 'YAHYA BERK', 'name_en' => 'YAHYA BERK', 'position_tr' => 'Mes.Kom.Üyesi', 'position_en' => 'Committee Member', 'committee_number' => '09', 'committee_tr' => '09. KOMİTE - YAPI SANAYİ', 'committee_en' => '09. COMMITTEE - CONSTRUCTION INDUSTRY', 'company_tr' => 'BERKMERSAN MADENCİLİK İNŞAAT TAŞIMACILIK TEMİZLİK GIDA SANAYİ VE TİCARET LTD.ŞTİ.', 'company_en' => 'BERKMERSAN MADENCİLİK İNŞAAT TAŞIMACILIK TEMİZLİK GIDA SANAYİ VE TİCARET LTD.ŞTİ.', 'email' => '', 'sort_order' => 1],
];

try {
    $pdo->beginTransaction();
    
    $updateStmt = $pdo->prepare("
        UPDATE professional_committee_members 
        SET name_en = :name_en, 
            position_tr = :position_tr, 
            position_en = :position_en, 
            committee_number = :committee_number, 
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
        INSERT INTO professional_committee_members 
        (name_tr, name_en, position_tr, position_en, committee_number, committee_tr, committee_en, company_tr, company_en, email, sort_order, status) 
        VALUES 
        (:name_tr, :name_en, :position_tr, :position_en, :committee_number, :committee_tr, :committee_en, :company_tr, :company_en, :email, :sort_order, 'active')
    ");
    
    $successCount = 0;
    
    foreach ($committeeMembers as $member) {
        // Önce güncellemeyi dene
        $updateStmt->execute([
            ':name_tr' => $member['name_tr'],
            ':name_en' => $member['name_en'],
            ':position_tr' => $member['position_tr'],
            ':position_en' => $member['position_en'],
            ':committee_number' => $member['committee_number'],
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
                ':committee_number' => $member['committee_number'],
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
    echo "<br>Toplam " . count($committeeMembers) . " üye işlendi.<br>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<br><strong>HATA:</strong> " . $e->getMessage();
    echo "<br>İşlem geri alındı.";
}




