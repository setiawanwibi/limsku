-- Hybrid Auto-Map Default untuk Master Metode Pangan (Olahan & PIRT)
-- Analis tetap bebas memilih/mengganti template lain (mis. ICP-MS PANG-KIM-07/08) di halaman pilih_form.

-- 1. PANG-KIM-01: Pemanis Simultan (16/PA/13)
UPDATE master_metode_pangan_olahan
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-01' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Pemanis%' OR parameter_uji LIKE '%Asesulfam%' OR parameter_uji LIKE '%Aspartam%' OR parameter_uji LIKE '%Sakarin%');

UPDATE master_metode_pangan_pirt
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-01' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Pemanis%' OR parameter_uji LIKE '%Asesulfam%' OR parameter_uji LIKE '%Aspartam%' OR parameter_uji LIKE '%Sakarin%');

-- 2. PANG-KIM-02: Pengawet Simultan (08/PA/13)
UPDATE master_metode_pangan_olahan
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-02' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Pengawet%' OR parameter_uji LIKE '%Benzoat%' OR parameter_uji LIKE '%Sorbat%');

UPDATE master_metode_pangan_pirt
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-02' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Pengawet%' OR parameter_uji LIKE '%Benzoat%' OR parameter_uji LIKE '%Sorbat%');

-- 3. PANG-KIM-03: Siklamat (53/PA/16)
UPDATE master_metode_pangan_olahan
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-03' LIMIT 1)
WHERE bidang = 'Kimia'
  AND parameter_uji LIKE '%Siklamat%';

UPDATE master_metode_pangan_pirt
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-03' LIMIT 1)
WHERE bidang = 'Kimia'
  AND parameter_uji LIKE '%Siklamat%';

-- 4. PANG-KIM-04: Cemaran Logam AAS (As, Cd, Hg, Pb, Sn) - Default (bisa diganti ke ICP-MS PANG-KIM-07/08 di UI)
UPDATE master_metode_pangan_olahan
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-04' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Cemaran As%' OR parameter_uji LIKE '%Cemaran Cd%' OR parameter_uji LIKE '%Cemaran Hg%' OR parameter_uji LIKE '%Cemaran Pb%' OR parameter_uji LIKE '%Cemaran Sn%');

UPDATE master_metode_pangan_pirt
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-04' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Cemaran As%' OR parameter_uji LIKE '%Cemaran Cd%' OR parameter_uji LIKE '%Cemaran Hg%' OR parameter_uji LIKE '%Cemaran Pb%' OR parameter_uji LIKE '%Cemaran Sn%');

-- 5. PANG-KIM-05: KCKT Kafein (21/PA/15)
UPDATE master_metode_pangan_olahan
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-05' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Kafein%' OR parameter_uji LIKE '%Kofein%');

UPDATE master_metode_pangan_pirt
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-05' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%Kafein%' OR parameter_uji LIKE '%Kofein%');

-- 6. PANG-KIM-06: KCKT Pewarna Simultan (67/PA/17)
UPDATE master_metode_pangan_olahan
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-06' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%PK Pewarna%' OR parameter_uji LIKE '%Tartrazin%' OR parameter_uji LIKE '%Ponceau%' OR parameter_uji LIKE '%Kuning FCF%' OR parameter_uji LIKE '%Allura%' OR parameter_uji LIKE '%Karmoisin%' OR parameter_uji LIKE '%Carmoisin%' OR parameter_uji LIKE '%Biru Berlian%' OR parameter_uji LIKE '%Coklat HT%' OR parameter_uji LIKE '%Eritrosin%')
  AND parameter_uji NOT LIKE 'Identifikasi%';

UPDATE master_metode_pangan_pirt
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'PANG-KIM-06' LIMIT 1)
WHERE bidang = 'Kimia'
  AND (parameter_uji LIKE '%PK Pewarna%' OR parameter_uji LIKE '%Tartrazin%' OR parameter_uji LIKE '%Ponceau%' OR parameter_uji LIKE '%Kuning FCF%' OR parameter_uji LIKE '%Allura%' OR parameter_uji LIKE '%Karmoisin%' OR parameter_uji LIKE '%Carmoisin%' OR parameter_uji LIKE '%Biru Berlian%' OR parameter_uji LIKE '%Coklat HT%' OR parameter_uji LIKE '%Eritrosin%')
  AND parameter_uji NOT LIKE 'Identifikasi%';
