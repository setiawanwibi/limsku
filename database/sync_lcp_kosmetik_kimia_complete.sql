-- Sinkronisasi Lengkap Mapping master_metode_kosmetik (Bidang Kimia -> KOS-KIM-01 s.d. KOS-KIM-10)
-- 1. Perbaiki baris Mikrobiologi yang salah masuk ke bidang = 'Kimia'
UPDATE master_metode_kosmetik
SET bidang = 'Mikrobiologi'
WHERE bidang = 'Kimia'
  AND (
      parameter_uji LIKE '%Candida albicans%'
      OR parameter_uji LIKE '%Pseudomonas aeruginosa%'
      OR parameter_uji LIKE '%Angka Kapang Khamir%'
      OR parameter_uji LIKE '%Angka Lempeng Total%'
      OR parameter_uji LIKE '%Staphylococcus aureus%'
  );

-- 2. Mapping KOS-KIM-02 (HPLC Pewarna)
UPDATE master_metode_kosmetik m
JOIN form_templates ft ON ft.kode_template = 'KOS-KIM-02'
SET m.template_id = ft.id
WHERE m.bidang = 'Kimia' AND m.template_id IS NULL
  AND (
      LOWER(m.parameter_uji) LIKE '%allura red%'
      OR LOWER(m.parameter_uji) LIKE '%pewarna%'
      OR LOWER(m.parameter_uji) LIKE '%merah k%'
      OR LOWER(m.parameter_uji) LIKE '%jingga k%'
      OR LOWER(m.parameter_uji) LIKE '%methanil%'
  );

-- 3. Mapping KOS-KIM-07 (GC-MS Penetapan Kadar EG, DEG, 1,4-dioxane)
UPDATE master_metode_kosmetik m
JOIN form_templates ft ON ft.kode_template = 'KOS-KIM-07'
SET m.template_id = ft.id
WHERE m.bidang = 'Kimia' AND m.template_id IS NULL
  AND (
      LOWER(m.parameter_uji) LIKE '%1,4-dioxane%'
      OR LOWER(m.parameter_uji) LIKE '%1,4- dioxane%'
      OR LOWER(m.parameter_uji) LIKE '%diethylene glycol%'
      OR LOWER(m.parameter_uji) LIKE '%dietilen glikol%'
      OR LOWER(m.parameter_uji) LIKE '%etilen glikol%'
  );

-- 4. Mapping KOS-KIM-06 (GC-MS Identifikasi: benzena, toluena)
UPDATE master_metode_kosmetik m
JOIN form_templates ft ON ft.kode_template = 'KOS-KIM-06'
SET m.template_id = ft.id
WHERE m.bidang = 'Kimia' AND m.template_id IS NULL
  AND (
      LOWER(m.parameter_uji) LIKE '%benzena%'
      OR LOWER(m.parameter_uji) LIKE '%toluena%'
  );

-- 5. Mapping KOS-KIM-10 (ICP-MS: Logam As, Antimoni, dll.)
UPDATE master_metode_kosmetik m
JOIN form_templates ft ON ft.kode_template = 'KOS-KIM-10'
SET m.template_id = ft.id
WHERE m.bidang = 'Kimia' AND m.template_id IS NULL
  AND (
      LOWER(m.parameter_uji) LIKE '%logam as%'
      OR LOWER(m.parameter_uji) LIKE '%antimoni%'
      OR LOWER(m.parameter_uji) LIKE '%arsen%'
  );

-- 6. Mapping KOS-KIM-05 (KLT: Bithionol)
UPDATE master_metode_kosmetik m
JOIN form_templates ft ON ft.kode_template = 'KOS-KIM-05'
SET m.template_id = ft.id
WHERE m.bidang = 'Kimia' AND m.template_id IS NULL
  AND LOWER(m.parameter_uji) LIKE '%bithionol%';

-- 7. Mapping KOS-KIM-09 (GC: Metanol/Etanol/Isopropanol)
UPDATE master_metode_kosmetik m
JOIN form_templates ft ON ft.kode_template = 'KOS-KIM-09'
SET m.template_id = ft.id
WHERE m.bidang = 'Kimia' AND m.template_id IS NULL
  AND (
      LOWER(m.parameter_uji) LIKE '%etanol%'
      OR LOWER(m.parameter_uji) LIKE '%isopropil%'
  );

-- 8. Mapping KOS-KIM-01 (HPLC/KCKT: Tabir Surya, Pengawet, Triklosan, Asam Salisilat, Niacinamide, dll.)
UPDATE master_metode_kosmetik m
JOIN form_templates ft ON ft.kode_template = 'KOS-KIM-01'
SET m.template_id = ft.id
WHERE m.bidang = 'Kimia' AND m.template_id IS NULL;
