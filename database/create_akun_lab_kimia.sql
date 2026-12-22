-- =============================================================================
-- Pembuatan Akun Laboratorium Kimia (Analis / Penguji & Penyelia Kimia)
-- Default Password: Kimia123! (Hash BCrypt standar PHP)
-- =============================================================================
SET NAMES utf8mb4;

-- Akun Penguji / Analis Laboratorium Kimia
INSERT INTO `users` (`username`, `nip`, `password`, `nama_lengkap`, `email`, `role_id`, `laboratory_id`, `komoditi_akses`, `status`)
SELECT
    'analis_kimia',
    '199001012020121001',
    '$2y$10$GFxZBcrLc/Bsqc7M6qgTRuQw2kqAOzzpAMi1vQDm8U/YaCcKK9cqK',
    'Analis Laboratorium Kimia',
    'analis.kimia@bbpom-bandarlampung.go.id',
    COALESCE((SELECT `id` FROM `roles` WHERE `nama_role` LIKE '%Penguji%' OR `nama_role` LIKE '%Analis%' ORDER BY `id` ASC LIMIT 1), 3),
    (SELECT `id` FROM `laboratories` WHERE `nama_lab` LIKE '%Kimia%' OR `kode_lab` LIKE '%KIM%' ORDER BY `id` ASC LIMIT 1),
    '["obat","pangan","herbal","kosmetik","suplemen"]',
    'Aktif'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'analis_kimia');

-- Akun Penyelia Laboratorium Kimia
INSERT INTO `users` (`username`, `nip`, `password`, `nama_lengkap`, `email`, `role_id`, `laboratory_id`, `komoditi_akses`, `status`)
SELECT
    'penyelia_kimia',
    '198501012015032001',
    '$2y$10$GFxZBcrLc/Bsqc7M6qgTRuQw2kqAOzzpAMi1vQDm8U/YaCcKK9cqK',
    'Penyelia Laboratorium Kimia',
    'penyelia.kimia@bbpom-bandarlampung.go.id',
    COALESCE((SELECT `id` FROM `roles` WHERE `nama_role` LIKE '%Penyelia%' OR `nama_role` LIKE '%Verifikator%' ORDER BY `id` ASC LIMIT 1), 4),
    (SELECT `id` FROM `laboratories` WHERE `nama_lab` LIKE '%Kimia%' OR `kode_lab` LIKE '%KIM%' ORDER BY `id` ASC LIMIT 1),
    '["obat","pangan","herbal","kosmetik","suplemen"]',
    'Aktif'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'penyelia_kimia');
