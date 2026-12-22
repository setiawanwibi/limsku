-- Revisi OB-KIM-08 (LCP Penetapan Kadar / KCKT) secara aman tanpa menimpa field tambahan yang sudah ada:
-- 1. Bobot Baku (Bb) (mg) dibuat readonly karena nilainya otomatis diambil dari tabel
-- 2. Satuan tabel pengukuran diganti ke (mL)
-- 3. Menambahkan kolom Rumus Faktor Pengenceran di sebelah Faktor Pengenceran
UPDATE `form_templates`
SET `skema_form` = REPLACE(
    REPLACE(
        REPLACE(
            REPLACE(
                REPLACE(
                    `skema_form`,
                    '"id":"bobot_baku_mg","label":"Bobot Baku (Bb) (mg)","type":"number","step":"any"',
                    '"id":"bobot_baku_mg","label":"Bobot Baku (Bb) (mg)","type":"number","step":"any","readonly":true'
                ),
                '"label":"Wadah + Zat (g)"',
                '"label":"Wadah + Zat (mL)"'
            ),
            '"label":"Wadah + Sisa (g)"',
            '"label":"Wadah + Sisa (mL)"'
        ),
        '"label":"Bobot Bersih (g)"',
        '"label":"Bobot Bersih (mL)"'
    ),
    '{"id":"faktor_pengenceran","label":"Faktor Pengenceran","type":"number","step":"any"}',
    '{"id":"faktor_pengenceran","label":"Faktor Pengenceran","type":"text"},{"id":"rumus_faktor_pengenceran","label":"Rumus Faktor Pengenceran","type":"text","placeholder":"Contoh: 100/5 atau (50/5)*(25/5)"}'
)
WHERE `kode_template` = 'OB-KIM-08'
  AND `skema_form` NOT LIKE '%rumus_faktor_pengenceran%';
