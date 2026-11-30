-- Revisi 100% Notulensi Mikrobiologi 09 November 2026 (Komoditi Obat)

-- 1. Perbaiki orphan template_id = 33 (Batas mikroba / ALT <= 100 cfu/mL) -> OB-MIK-01
UPDATE methods
SET template_id = (SELECT id FROM form_templates WHERE kode_template = 'OB-MIK-01' LIMIT 1)
WHERE komoditi = 'obat'
  AND bidang_pengujian = 'Mikrobiologi'
  AND template_id = 33;

-- 2. Poin 3 Notulensi: Seragamkan persyaratan parameter E. coli / Staphylococcus / Pseudomonas / Spesifik -> 'Negatif per gram atau per mL'
UPDATE methods
SET persyaratan = 'Negatif per gram atau per mL'
WHERE komoditi = 'obat'
  AND bidang_pengujian = 'Mikrobiologi'
  AND (parameter_uji LIKE '%coli%' OR parameter_uji LIKE '%staph%' OR parameter_uji LIKE '%pseudo%' OR parameter_uji LIKE '%spesifik%')
  AND persyaratan != 'Negatif per gram atau per mL';

-- 3. Rapikan typo bentuk_sediaan 'Supositor ia' / 'Suppositor ia' -> 'Supositoria'
UPDATE methods
SET bentuk_sediaan = 'Supositoria'
WHERE komoditi = 'obat'
  AND bidang_pengujian = 'Mikrobiologi'
  AND bentuk_sediaan IN ('Supositor ia', 'Suppositor ia');

-- 4. Poin 4 Notulensi: Tambahkan 2 zat aktif Kimia (Injeksi/Steril) yang belum ada di Mikrobiologi
INSERT INTO methods (
    kode_metode, komoditi, kategori, bidang_pengujian, kelas_terapi_id,
    nama_zat_aktif, jenis_sediaan, bentuk_sediaan, parameter_uji,
    metode_analisa, persyaratan, pustaka_acuan, template_id, status
)
SELECT
    'MET-MIK-KCL-01', 'obat', 'Mikrobiologi', 'Mikrobiologi', 4,
    'POTASSIUM CHLORIDE IN SODIUM', 'Steril', 'Injeksi', 'Uji Endotoksin Bakteri',
    'Metode Gel Clot (LAL)', 'Sesuai Monografi FI VI', 'Suplemen 1 FI VI',
    (SELECT id FROM form_templates WHERE kode_template = 'OB-MIK-05' LIMIT 1), 'Aktif'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM methods
    WHERE komoditi = 'obat' AND bidang_pengujian = 'Mikrobiologi'
      AND TRIM(LOWER(nama_zat_aktif)) = 'potassium chloride in sodium'
);

INSERT INTO methods (
    kode_metode, komoditi, kategori, bidang_pengujian, kelas_terapi_id,
    nama_zat_aktif, jenis_sediaan, bentuk_sediaan, parameter_uji,
    metode_analisa, persyaratan, pustaka_acuan, template_id, status
)
SELECT
    'MET-MIK-VEC-01', 'obat', 'Mikrobiologi', 'Mikrobiologi', 7,
    'VECURONIUM BROMIDE', 'Steril', 'Serbuk Injeksi', 'Uji Endotoksin Bakteri',
    'Metode Gel Clot (LAL)', 'Sesuai Monografi FI VI', 'Suplemen 1 FI VI',
    (SELECT id FROM form_templates WHERE kode_template = 'OB-MIK-05' LIMIT 1), 'Aktif'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM methods
    WHERE komoditi = 'obat' AND bidang_pengujian = 'Mikrobiologi'
      AND TRIM(LOWER(nama_zat_aktif)) = 'vecuronium bromide'
);
