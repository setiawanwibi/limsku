-- Sinkronisasi Form Templates LCP Kosmetik Kimia (KOS-KIM-01 & KOS-KIM-02)
-- Sumber: 29 September 2026 tabir surya.xlsx (MA 28/KO/16) & September Pewarna.xlsx (MA 29/KO/16)

INSERT INTO form_templates (kode_template, nama_template, kategori, komoditi, skema_form)
VALUES (
    'KOS-KIM-01',
    'LCP KCKT / HPLC Kosmetik - Tabir Surya Simultan (MA 28/KO/16)',
    'Kimia',
    'kosmetik',
    '{
        "sections": [
            {
                "id": "kondisi_alat_kromatografi",
                "title": "Kondisi Instrumen HPLC & Parameter Analisis (MA 28/KO/16)",
                "fields": [
                    {"id": "zat_diuji_daftar", "label": "Zat yang Diuji (Simultan)", "type": "text", "default": "OMS, Oksibenzon, Metilbenziliden Champor, Homosalat, Oktil Salisilat, Butil Metoksidibenzoilmetan"},
                    {"id": "merk_alat", "label": "Merk Alat", "type": "text", "default": "Shimadzu"},
                    {"id": "tipe_seri", "label": "Tipe / Seri", "type": "text", "default": "Prominence LC20AD"},
                    {"id": "detektor", "label": "Detektor", "type": "text", "default": "PDA"},
                    {"id": "kondisi_analisis", "label": "Kondisi Analisis", "type": "select", "options": ["Sesuai prosedur", "Adjusment"], "default": "Sesuai prosedur"},
                    {"id": "adj_penimbangan_baku", "label": "Adjustment Penimbangan Baku", "type": "text", "default": "Sesuai MA: X mg | Pengujian: 0,25X mg"},
                    {"id": "adj_pengenceran", "label": "Adjustment Pengenceran", "type": "text", "default": "Sesuai MA: 10000 | Pengujian: 2500"},
                    {"id": "pelarut", "label": "Pelarut", "type": "text", "default": "Metanol"},
                    {"id": "suhu_opt", "label": "Suhu Kolom", "type": "text", "default": "Kamar / 40 °C"},
                    {"id": "kolom_dimensi", "label": "Kolom", "type": "text", "default": "C-18, 5 µm (4,6 mm x 25 cm)"},
                    {"id": "tipe_elusi", "label": "Tipe Elusi", "type": "select", "options": ["Isokratik", "Gradient"], "default": "Isokratik"},
                    {"id": "fase_gerak_komposisi", "label": "Komposisi Fase Gerak", "type": "text", "default": "Asetonitril : As. formiat 0,1% pH 2,7 (80:20)"},
                    {"id": "laju_alir_umum", "label": "Laju Aliran (mL/menit)", "type": "text", "default": "1"},
                    {"id": "panjang_gelombang", "label": "λ Uji (nm)", "type": "text", "default": "287, 308, dan 357 nm"},
                    {"id": "kromatogram_uks", "label": "Kromatogram UKS", "type": "text", "default": "terlampir"},
                    {"id": "kromatogram_baku_sampel", "label": "Kromatogram Baku, Sampel & Spiked", "type": "text", "default": "terlampir"}
                ]
            },
            {
                "id": "baku_pembanding_kosmetik",
                "title": "1. Baku Pembanding (6 Analit Tabir Surya) & Baku Seri Kalibrasi",
                "fields": [
                    {
                        "id": "tabel_baku_tabir_surya",
                        "label": "Data Penimbangan & Kadar Baku Pembanding",
                        "type": "table",
                        "columns": [
                            {"id": "nama_zat", "label": "Nama Zat", "type": "text"},
                            {"id": "no_kontrol", "label": "No. Kontrol", "type": "text"},
                            {"id": "kadar_baku", "label": "Kb (%)", "type": "number"},
                            {"id": "susut_pengeringan", "label": "SP (%)", "type": "number"},
                            {"id": "wadah_zat", "label": "W+Z (mg)", "type": "number"},
                            {"id": "wadah_sisa", "label": "W+S (mg)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot (mg)", "type": "number", "readonly": true},
                            {"id": "faktor_pengenceran", "label": "FP (mL)", "type": "text"},
                            {"id": "konsentrasi", "label": "Kons. (µg/mL)", "type": "number", "readonly": true},
                            {"id": "rt", "label": "RT", "type": "text"},
                            {"id": "respon_puncak", "label": "Area", "type": "number"},
                            {"id": "lambda_nm", "label": "λ (nm)", "type": "text"}
                        ],
                        "rows": [
                            {"nama_zat": "OMS", "no_kontrol": "", "kadar_baku": "100.62", "susut_pengeringan": "0", "faktor_pengenceran": "100*25/3"},
                            {"nama_zat": "Oksibenzon", "no_kontrol": "", "kadar_baku": "100.09", "susut_pengeringan": "0.02", "faktor_pengenceran": "100*25/3"},
                            {"nama_zat": "Metilbenziliden Champor", "no_kontrol": "", "kadar_baku": "99.41", "susut_pengeringan": "0.05", "faktor_pengenceran": "100*25/3"},
                            {"nama_zat": "Homosalat", "no_kontrol": "", "kadar_baku": "99.54", "susut_pengeringan": "0.03", "faktor_pengenceran": "100*25/3"},
                            {"nama_zat": "Oktil Salisilat", "no_kontrol": "", "kadar_baku": "99.69", "susut_pengeringan": "0", "faktor_pengenceran": "100*25/3"},
                            {"nama_zat": "Butil Metoksidibenzoilmetan", "no_kontrol": "", "kadar_baku": "97.61", "susut_pengeringan": "0.19", "faktor_pengenceran": "100*25/3"}
                        ]
                    },
                    {
                        "id": "tabel_baku_kurva",
                        "label": "Deret Kurva Kalibrasi Analit Utama (5 Titik)",
                        "type": "table",
                        "columns": [
                            {"id": "label", "label": "Titik Baku", "type": "text"},
                            {"id": "faktor_pengenceran", "label": "F2 (25/1..25/5)", "type": "text"},
                            {"id": "konsentrasi", "label": "Kadar (µg/mL)", "type": "number"},
                            {"id": "rt", "label": "RT", "type": "text"},
                            {"id": "respon_puncak", "label": "Area (Y)", "type": "number"}
                        ],
                        "rows": [
                            {"label": "Baku 1", "faktor_pengenceran": "25/1"},
                            {"label": "Baku 2", "faktor_pengenceran": "25/2"},
                            {"label": "Baku 3", "faktor_pengenceran": "25/3"},
                            {"label": "Baku 4", "faktor_pengenceran": "25/4"},
                            {"label": "Baku 5", "faktor_pengeringan": "25/5"}
                        ]
                    },
                    {"id": "regresi_slope", "label": "Slope (b)", "type": "text", "readonly": true},
                    {"id": "regresi_intercept", "label": "Intercept (a)", "type": "text", "readonly": true},
                    {"id": "regresi_r", "label": "Koefisien Korelasi (r)", "type": "text", "readonly": true}
                ]
            },
            {
                "id": "zat_uji_kosmetik_tabir",
                "title": "2. Zat Uji (Duplo) & Hasil Perhitungan Kadar",
                "fields": [
                    {
                        "id": "tabel_zat_uji",
                        "label": "Penimbangan & Penyuntikan Zat Uji",
                        "type": "table",
                        "columns": [
                            {"id": "replikasi", "label": "Uji", "type": "text"},
                            {"id": "analit", "label": "Analit", "type": "text"},
                            {"id": "wadah_zat", "label": "W+Z (g)", "type": "number"},
                            {"id": "wadah_sisa", "label": "W+S (g)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot m (g)", "type": "number", "readonly": true},
                            {"id": "faktor_pengenceran", "label": "Fu (mL)", "type": "number"},
                            {"id": "rt", "label": "RT", "type": "text"},
                            {"id": "lambda_nm", "label": "λ (nm)", "type": "text"},
                            {"id": "respon_puncak", "label": "Area Uji", "type": "number"},
                            {"id": "kadar_persen", "label": "Kadar (%)", "type": "number", "readonly": true}
                        ],
                        "rows": [
                            {"replikasi": "1", "analit": "OMS", "faktor_pengenceran": "250"},
                            {"replikasi": "2", "analit": "OMS", "faktor_pengenceran": "250"}
                        ]
                    },
                    {"id": "kadar1_sampel", "label": "Kadar Replikasi 1 (%)", "type": "text", "readonly": true},
                    {"id": "kadar2_sampel", "label": "Kadar Replikasi 2 (%)", "type": "text", "readonly": true},
                    {"id": "rata_kadar_sampel", "label": "Rata-rata Kadar (%)", "type": "text", "readonly": true},
                    {"id": "nilai_rpd", "label": "RPD (%)", "type": "text", "readonly": true},
                    {"id": "syarat_horwitz", "label": "Syarat RPD (1/2 CV Horwitz %)", "type": "text", "readonly": true},
                    {"id": "lod_loq_teks", "label": "LOD / LOQ (Miller & IUPAC)", "type": "textarea"}
                ]
            },
            {
                "id": "kesimpulan_legalitas_kosmetik",
                "title": "3. Pustaka, Persyaratan & Kesimpulan",
                "fields": [
                    {"id": "pustaka_metode", "label": "Pustaka Metode", "type": "text", "default": "MA 28/KO/16"},
                    {"id": "pustaka_persyaratan", "label": "Pustaka Persyaratan", "type": "text", "default": "Per BPOM No. 25 Tahun 2025"},
                    {"id": "syarat_teks", "label": "Syarat Batas Maksimal", "type": "textarea", "default": "OMS <= 10%; Oksibenzon <= 6%; Metilbenziliden Champor <= 4%; Homosalat <= 10%; Oktil Salisilat <= 5%; Butil Metoksidibenzoilmetan <= 5%"},
                    {"id": "kesimpulan_akhir", "label": "Kesimpulan", "type": "select", "options": ["Memenuhi Syarat", "Tidak Memenuhi Syarat"], "default": "Memenuhi Syarat"}
                ]
            }
        ]
    }'
)
ON DUPLICATE KEY UPDATE
    nama_template = VALUES(nama_template),
    kategori = VALUES(kategori),
    komoditi = VALUES(komoditi),
    skema_form = VALUES(skema_form);

INSERT INTO form_templates (kode_template, nama_template, kategori, komoditi, skema_form)
VALUES (
    'KOS-KIM-02',
    'LCP KCKT / HPLC Kosmetik - Pewarna Simultan 8 Zat (MA 29/KO/16)',
    'Kimia',
    'kosmetik',
    '{
        "sections": [
            {
                "id": "kondisi_alat_kromatografi",
                "title": "Kondisi Instrumen HPLC & Parameter Analisis (MA 29/KO/16)",
                "fields": [
                    {"id": "merk_alat", "label": "Merk Alat", "type": "text", "default": "Shimadzu"},
                    {"id": "tipe_seri", "label": "Tipe / Seri", "type": "text", "default": "Prominence LC20AD"},
                    {"id": "detektor", "label": "Detektor", "type": "text", "default": "PDA"},
                    {"id": "kondisi_analisis", "label": "Kondisi Analisis", "type": "select", "options": ["Sesuai prosedur", "Adjusment"], "default": "Sesuai prosedur"},
                    {"id": "pelarut", "label": "Pelarut", "type": "text", "default": "Pelarut 1: Asam orto fosfat - DMF (5:95) | Pelarut 2: Asetonitril : Metanol (50:50)"},
                    {"id": "suhu_opt", "label": "Suhu Kolom", "type": "text", "default": "Kamar / 40 °C"},
                    {"id": "kolom_dimensi", "label": "Kolom", "type": "text", "default": "C18, 5 µm (4,6 mm x 25 cm)"},
                    {"id": "tipe_elusi", "label": "Tipe Elusi", "type": "select", "options": ["Gradient", "Isokratik"], "default": "Gradient"},
                    {"id": "fase_gerak_komposisi", "label": "Fase Gerak Gradient", "type": "text", "default": "C: Asetonitril | D: Dapar Fosfat pH 3,74 (0-3 min 40:60, 4.01-29 min 55:45, 29.01-35 min 40:60)"},
                    {"id": "laju_alir_umum", "label": "Laju Aliran (mL/menit)", "type": "text", "default": "1"},
                    {"id": "panjang_gelombang", "label": "λ Uji Multi-Wavelength (nm)", "type": "text", "default": "AO7/MK3/JK1 (483 nm), Violamin R (531 nm), MY (418 nm), MK10 (554 nm), Fat Brown B (404 nm), Napthol BB (618 nm)"},
                    {"id": "kromatogram_uks", "label": "Kromatogram UKS", "type": "text", "default": "terlampir"},
                    {"id": "kromatogram_baku_sampel", "label": "Kromatogram Baku, Sampel & Spiked", "type": "text", "default": "terlampir"}
                ]
            },
            {
                "id": "baku_pembanding_pewarna",
                "title": "1. Baku Pembanding 8 Zat Pewarna Simultan",
                "fields": [
                    {
                        "id": "tabel_baku_pewarna",
                        "label": "Data Penimbangan & Penyuntikan Baku Pembanding",
                        "type": "table",
                        "columns": [
                            {"id": "nama_zat", "label": "Nama Zat Pewarna", "type": "text"},
                            {"id": "no_kontrol", "label": "No. Kontrol", "type": "text"},
                            {"id": "kadar_baku", "label": "Kadar", "type": "text"},
                            {"id": "wadah_zat", "label": "W+Z (mg)", "type": "number"},
                            {"id": "wadah_sisa", "label": "W+S (mg)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot (mg)", "type": "number", "readonly": true},
                            {"id": "faktor_pengenceran", "label": "FP (mL)", "type": "number"},
                            {"id": "konsentrasi", "label": "Kons. (µg/mL)", "type": "number", "readonly": true},
                            {"id": "rt", "label": "RT", "type": "text"},
                            {"id": "respon_puncak", "label": "Respon Puncak", "type": "number"},
                            {"id": "lambda_nm", "label": "λ (nm)", "type": "text"}
                        ],
                        "rows": [
                            {"nama_zat": "Acid Oranye 7 (CI 15510)", "no_kontrol": "BR0114304", "kadar_baku": "-", "faktor_pengenceran": "50"},
                            {"nama_zat": "Merah K3 (CI 15585)", "no_kontrol": "110390", "kadar_baku": "-", "faktor_pengenceran": "50"},
                            {"nama_zat": "Jingga K1 (CI 12075)", "no_kontrol": "B0114264", "kadar_baku": "0.9947", "faktor_pengenceran": "50"},
                            {"nama_zat": "Violamin R", "no_kontrol": "B0114351", "kadar_baku": "-", "faktor_pengenceran": "50"},
                            {"nama_zat": "Methanil Yellow (CI 13065)", "no_kontrol": "W100007", "kadar_baku": "0.8881", "faktor_pengenceran": "50"},
                            {"nama_zat": "Merah K10 (CI 45170)", "no_kontrol": "110393", "kadar_baku": "0.9104", "faktor_pengenceran": "500"},
                            {"nama_zat": "Fat Brown B (CI 12010)", "no_kontrol": "W100005", "kadar_baku": "0.6735", "faktor_pengenceran": "50"},
                            {"nama_zat": "Napthol Blue Black", "no_kontrol": "B0117524", "kadar_baku": "0.9102", "faktor_pengenceran": "50"}
                        ]
                    }
                ]
            },
            {
                "id": "zat_uji_dan_spike_pewarna",
                "title": "2. Zat Uji (Duplo) & Spiked Sample",
                "fields": [
                    {
                        "id": "tabel_zat_uji",
                        "label": "Penimbangan & Penyuntikan Zat Uji (Duplo)",
                        "type": "table",
                        "columns": [
                            {"id": "replikasi", "label": "Bagian", "type": "text"},
                            {"id": "wadah_zat", "label": "W+Z (g)", "type": "number"},
                            {"id": "wadah_sisa", "label": "W+S (g)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot (g)", "type": "number", "readonly": true},
                            {"id": "faktor_pengenceran", "label": "FP (mL)", "type": "number"},
                            {"id": "zat_terdeteksi", "label": "Zat Terdeteksi", "type": "text"},
                            {"id": "rt", "label": "RT", "type": "text"},
                            {"id": "respon_puncak", "label": "Respon Puncak", "type": "number"},
                            {"id": "lambda_nm", "label": "λ (nm)", "type": "text"}
                        ],
                        "rows": [
                            {"replikasi": "1", "faktor_pengenceran": "25"},
                            {"replikasi": "2", "faktor_pengenceran": "25"}
                        ]
                    },
                    {
                        "id": "tabel_spiked_sample",
                        "label": "Spiked Sample (+ 0,5 mL Larutan Baku)",
                        "type": "table",
                        "columns": [
                            {"id": "nama_zat", "label": "Nama Zat", "type": "text"},
                            {"id": "konsentrasi_spike", "label": "Kons. Spike (µg/mL)", "type": "number", "readonly": true},
                            {"id": "rt", "label": "RT", "type": "text"},
                            {"id": "respon_puncak", "label": "Respon Puncak", "type": "number"},
                            {"id": "lambda_nm", "label": "λ (nm)", "type": "text"}
                        ],
                        "rows": [
                            {"nama_zat": "Acid Oranye 7"},
                            {"nama_zat": "Merah K3"},
                            {"nama_zat": "Jingga K1"},
                            {"nama_zat": "Violamin R"},
                            {"nama_zat": "Methanil Yellow"},
                            {"nama_zat": "Merah K10"},
                            {"nama_zat": "Fat Brown B"},
                            {"nama_zat": "Napthol Blue Black"}
                        ]
                    }
                ]
            },
            {
                "id": "hasil_identifikasi_pewarna",
                "title": "3. Hasil Identifikasi, LOD & Kesimpulan",
                "fields": [
                    {"id": "hasil_identifikasi", "label": "Hasil Uji (Identifikasi)", "type": "textarea", "default": "Sampel tidak mengandung Acid Orange 7, Merah K3, Jingga K1, Violamin R, Methanil Yellow, Merah K10, Fat Brown B, dan Napthol Blue Black."},
                    {"id": "lod_teks", "label": "LOD (µg/g)", "type": "textarea", "default": "Acid Oranye 7: 2,63 | Merah K3: 10,71 | Jingga K1: 16,31 | Violamin R: 6,90 | Methanil Yellow: 4,75 | Merah K10: 0,93 | Fat Brown B: 7,35 | Napthol Blue Black: 10,66"},
                    {"id": "pustaka_metode", "label": "Pustaka Metode", "type": "text", "default": "MA 29/KO/16"},
                    {"id": "pustaka_persyaratan", "label": "Pustaka Persyaratan", "type": "text", "default": "Per BPOM No. 25 Tahun 2025"},
                    {"id": "syarat_teks", "label": "Syarat", "type": "textarea", "default": "MK3, JK1, MY, MK10: Negatif; Acid Oranye 7: boleh kecuali sekitar mata; Fat Brown B: tidak kontak membran mukosa; Violamin R & Napthol BB: kontak kulit waktu singkat"},
                    {"id": "kesimpulan_akhir", "label": "Kesimpulan", "type": "select", "options": ["Memenuhi Syarat", "Tidak Memenuhi Syarat"], "default": "Memenuhi Syarat"}
                ]
            }
        ]
    }'
)
ON DUPLICATE KEY UPDATE
    nama_template = VALUES(nama_template),
    kategori = VALUES(kategori),
    komoditi = VALUES(komoditi),
    skema_form = VALUES(skema_form);
