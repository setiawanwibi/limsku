-- Sinkronisasi Form Templates LCP Kosmetik Kimia Part 2 (KOS-KIM-03 s/d KOS-KIM-07)
-- Sumber: Reaksi Warna.xlsx, Titrasi.xls, KLT.xlsx, Ident GCMS.xlsx, PK GCMS.xlsx

-- KOS-KIM-03: Reaksi Warna / Pengendapan Kosmetik (MA 53/KO/13 - F.01A.01)
INSERT INTO form_templates (kode_template, nama_template, kategori, komoditi, skema_form)
VALUES (
    'KOS-KIM-03',
    'LCP Reaksi Warna / Pengendapan Kosmetik (MA 53/KO/13)',
    'Kimia',
    'kosmetik',
    '{
        "sections": [
            {
                "id": "baku_uji_reaksi_warna",
                "title": "1. Data Penimbangan, Pereaksi & Pengamatan (Reaksi Warna / Pengendapan)",
                "fields": [
                    {"id": "analit_uji", "label": "Zat yang Diuji", "type": "text", "default": "Raksa (HgCl2)"},
                    {
                        "id": "tabel_reaksi_warna",
                        "label": "Baku Pembanding, Zat Uji Duplo & Spiked Sample",
                        "type": "table",
                        "columns": [
                            {"id": "kelompok", "label": "Kelompok", "type": "text"},
                            {"id": "nama_zat", "label": "Nama Zat / Keterangan", "type": "text"},
                            {"id": "wadah_zat", "label": "W+Z (g)", "type": "number"},
                            {"id": "wadah_sisa", "label": "W+S (g)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot (g)", "type": "number", "readonly": true},
                            {"id": "pereaksi", "label": "Pereaksi", "type": "text"},
                            {"id": "pengamatan", "label": "Pengamatan", "type": "text"},
                            {"id": "hasil", "label": "Hasil (Positif/Negatif)", "type": "select", "options": ["Negatif", "Positif", "-"]}
                        ],
                        "rows": [
                            {"kelompok": "Baku Pembanding", "nama_zat": "Mercury Clorida (HgCl2)", "pereaksi": "HCl 6 N", "pengamatan": "Terbentuk warna perak mengkilap pada batang tembaga", "hasil": "Positif"},
                            {"kelompok": "Zat Uji 1", "nama_zat": "Sampel Bagian 1", "pereaksi": "HCl 6 N", "pengamatan": "Tidak terbentuk warna perak mengkilap pada batang tembaga", "hasil": "Negatif"},
                            {"kelompok": "Zat Uji 2", "nama_zat": "Sampel Bagian 2", "pereaksi": "HCl 6 N", "pengamatan": "Tidak terbentuk warna perak mengkilap pada batang tembaga", "hasil": "Negatif"},
                            {"kelompok": "Spiked Sample", "nama_zat": "Zat Uji + 70 µL Larutan B Baku", "pereaksi": "HCl 6 N", "pengamatan": "Terbentuk warna perak mengkilap pada batang tembaga", "hasil": "Positif"}
                        ]
                    }
                ]
            },
            {
                "id": "hasil_kesimpulan_rw",
                "title": "2. Hasil Pengamatan, LOD, Pustaka & Kesimpulan (F.01A.01)",
                "fields": [
                    {"id": "hasil_pengamatan_teks", "label": "Hasil Pengamatan", "type": "textarea", "default": "Sampel tidak mengandung Raksa"},
                    {"id": "lod_nilai", "label": "LOD (µg/g)", "type": "text", "default": "413,65 µg/g"},
                    {"id": "pustaka_metode", "label": "Pustaka Metode", "type": "text", "default": "MA 53/KO/13"},
                    {"id": "pustaka_persyaratan", "label": "Pustaka Persyaratan", "type": "text", "default": "PerBPOM No. 25 Tahun 2025"},
                    {"id": "syarat_teks", "label": "Syarat", "type": "text", "default": "Negatif"},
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

-- KOS-KIM-04: Titrimetri Kosmetik (MA 12/KO/05 - F.01A.07)
INSERT INTO form_templates (kode_template, nama_template, kategori, komoditi, skema_form)
VALUES (
    'KOS-KIM-04',
    'LCP Titrimetri Kosmetik - Penetapan Kadar (MA 12/KO/05)',
    'Kimia',
    'kosmetik',
    '{
        "sections": [
            {
                "id": "kondisi_titrasi",
                "title": "1. Kondisi Instrumen Titrasi & Pembakuan Titran (F.01A.07)",
                "fields": [
                    {"id": "instrumen_titrasi", "label": "Instrumen Titrasi", "type": "select", "options": ["Buret 50 mL", "Potensiometri", "Karl Fischer"], "default": "Buret 50 mL"},
                    {"id": "merk_alat", "label": "Merk Alat", "type": "text", "default": "Iwaki"},
                    {"id": "tipe_seri", "label": "Tipe / Seri", "type": "text", "default": "50 ml"},
                    {"id": "kondisi_analisis", "label": "Kondisi Analisis", "type": "select", "options": ["Sesuai prosedur", "Adjusment"], "default": "Sesuai prosedur"},
                    {"id": "titran_nama", "label": "Titran", "type": "text", "default": "KMnO4"},
                    {"id": "titran_normalitas_teori", "label": "Normalitas / Molaritas Teoritis (N/M)", "type": "number", "default": "0.1"},
                    {"id": "tanggal_pembakuan", "label": "Tanggal Pembakuan", "type": "date"},
                    {"id": "hasil_pembakuan_n", "label": "Hasil Pembakuan Titran (N/M)", "type": "number", "default": "0.1002"},
                    {"id": "kesetaraan_n_acuan", "label": "Normalitas Acuan Kesetaraan", "type": "number", "default": "0.1"},
                    {"id": "kesetaraan_mg", "label": "Faktor Kesetaraan (1 mL titran setara mg zat)", "type": "number", "default": "1.701"},
                    {"id": "indikator", "label": "Indikator", "type": "text", "default": "-"}
                ]
            },
            {
                "id": "tabel_titrasi_sec",
                "title": "2. Penimbangan & Volume Titran (Baku, Blanko & Zat Uji Duplo)",
                "fields": [
                    {
                        "id": "tabel_zat_uji",
                        "label": "Data Titrasi (Rumus: % Kadar = (V x N x Kesetaraan x 100%) / (W(mg) x N_acuan))",
                        "type": "table",
                        "columns": [
                            {"id": "bagian", "label": "Kelompok / Uji", "type": "text"},
                            {"id": "wadah_zat", "label": "Wadah + Zat (mg)", "type": "number"},
                            {"id": "wadah_sisa", "label": "Wadah + Sisa (mg)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot W (mg)", "type": "number", "readonly": true},
                            {"id": "faktor_pengenceran", "label": "Faktor Pengenceran", "type": "number"},
                            {"id": "volume_titran", "label": "Titran V (mL)", "type": "number"},
                            {"id": "kadar_persen", "label": "Kadar (%)", "type": "number", "readonly": true}
                        ],
                        "rows": [
                            {"bagian": "Blanko", "faktor_pengenceran": "0", "volume_titran": "0"},
                            {"bagian": "Zat Uji 1", "faktor_pengenceran": "20"},
                            {"bagian": "Zat Uji 2", "faktor_pengenceran": "20"}
                        ]
                    },
                    {"id": "kadar1_sampel", "label": "Kadar I (%)", "type": "text", "readonly": true},
                    {"id": "kadar2_sampel", "label": "Kadar II (%)", "type": "text", "readonly": true},
                    {"id": "rata_kadar_sampel", "label": "Rata-rata Kadar (%)", "type": "text", "readonly": true},
                    {"id": "nilai_rpd", "label": "RPD / RSD (%)", "type": "text", "readonly": true},
                    {"id": "syarat_horwitz", "label": "Syarat RPD < (1/2 CV Horwitz %)", "type": "text", "readonly": true}
                ]
            },
            {
                "id": "kesimpulan_titrasi",
                "title": "3. Pustaka, Persyaratan & Kesimpulan",
                "fields": [
                    {"id": "pustaka_metode", "label": "Pustaka Metode", "type": "text", "default": "MA 12/KO/05"},
                    {"id": "pustaka_persyaratan", "label": "Pustaka Persyaratan", "type": "text", "default": "PerBPOM No. 25 Tahun 2025"},
                    {"id": "syarat_teks", "label": "Syarat", "type": "text", "default": "< 12%"},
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

-- KOS-KIM-05: KLT Kosmetik (MA 07/KO/11 - F.01A.10)
INSERT INTO form_templates (kode_template, nama_template, kategori, komoditi, skema_form)
VALUES (
    'KOS-KIM-05',
    'LCP KLT Kosmetik - Identifikasi (MA 07/KO/11)',
    'Kimia',
    'kosmetik',
    '{
        "sections": [
            {
                "id": "kondisi_klt_kos",
                "title": "1. Kondisi Kromatografi Lapis Tipis (F.01A.10)",
                "fields": [
                    {"id": "kondisi_analisis", "label": "Kondisi Analisis", "type": "select", "options": ["Sesuai prosedur", "Adjusment"], "default": "Sesuai prosedur"},
                    {"id": "pelarut", "label": "Pelarut", "type": "text", "default": "Metanol"},
                    {"id": "fase_diam", "label": "Fase Diam", "type": "text", "default": "Silika gel 60 F254"},
                    {"id": "lempeng_klt", "label": "Lempeng Lapis Tipis", "type": "select", "options": ["Kaca", "Alumunium"], "default": "Kaca"},
                    {"id": "fase_gerak_1", "label": "Fase Gerak 1 (FG 1)", "type": "text", "default": "Toluen : AAG (80 : 20)"},
                    {"id": "fase_gerak_2", "label": "Fase Gerak 2 (FG 2)", "type": "text", "default": "-"},
                    {"id": "teknik_pengembangan", "label": "Teknik Pengembangan", "type": "text", "default": "Menaik / Jenuh"},
                    {"id": "jarak_rambat", "label": "Jarak Rambat (cm)", "type": "number", "default": "15"},
                    {"id": "pengamatan", "label": "Pengamatan", "type": "text", "default": "UV 254 nm"},
                    {"id": "penampak_bercak", "label": "Penampak Bercak", "type": "text", "default": "Cahaya Ultraviolet 254 nm, bercak berfluoresensi ungu"},
                    {"id": "baku_pembanding", "label": "Baku Pembanding", "type": "text", "default": "Bitionol (No. Kontrol: B0114319Sp)"}
                ]
            },
            {
                "id": "tabel_klt_kos",
                "title": "2. Penimbangan, Penotolan & Perhitungan Rf (Rf = Jarak Bercak / Jarak Rambat)",
                "fields": [
                    {
                        "id": "tabel_klt",
                        "label": "Baku Pembanding, Zat Uji Duplo & Spiked Sample",
                        "type": "table",
                        "columns": [
                            {"id": "kelompok", "label": "Kelompok", "type": "text"},
                            {"id": "wadah_zat", "label": "Wadah + Zat (mg)", "type": "number"},
                            {"id": "wadah_sisa", "label": "Wadah + Sisa (mg)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot Zat (mg)", "type": "number", "readonly": true},
                            {"id": "pengenceran", "label": "Pengenceran (mL)", "type": "number"},
                            {"id": "konsentrasi", "label": "Kons. (µg/mL)", "type": "number", "readonly": true},
                            {"id": "vol_penotolan", "label": "Vol. Totol (µL)", "type": "number"},
                            {"id": "jarak_bercak_1", "label": "Jarak Bercak FG1 (cm)", "type": "number"},
                            {"id": "rf_1", "label": "Rf FG1", "type": "number", "readonly": true},
                            {"id": "jarak_bercak_2", "label": "Jarak Bercak FG2 (cm)", "type": "number"},
                            {"id": "rf_2", "label": "Rf FG2", "type": "number", "readonly": true}
                        ],
                        "rows": [
                            {"kelompok": "Baku Pembanding", "pengenceran": "25", "vol_penotolan": "20"},
                            {"kelompok": "Zat Uji 1", "pengenceran": "25", "vol_penotolan": "20"},
                            {"kelompok": "Zat Uji 2", "pengenceran": "25", "vol_penotolan": "20"},
                            {"kelompok": "Spiked Sample (Zat Uji + Baku)", "pengenceran": "25", "vol_penotolan": "20"}
                        ]
                    }
                ]
            },
            {
                "id": "kesimpulan_klt_kos",
                "title": "3. Hasil Pengamatan, LOD & Kesimpulan",
                "fields": [
                    {"id": "hasil_pengamatan", "label": "Hasil Pengamatan", "type": "textarea", "default": "Tidak ada bercak sampel yang sejajar dengan baku dan spiked sample"},
                    {"id": "hasil_uji_teks", "label": "Hasil Uji", "type": "text", "default": "Sampel tidak mengandung zat yang diuji"},
                    {"id": "lod_nilai", "label": "LOD (µg/g)", "type": "text", "default": "9,68 µg/g"},
                    {"id": "pustaka_metode", "label": "Pustaka Metode", "type": "text", "default": "MA 07/KO/11"},
                    {"id": "pustaka_persyaratan", "label": "Pustaka Persyaratan", "type": "text", "default": "PerBPOM No. 25 Tahun 2025"},
                    {"id": "syarat_teks", "label": "Syarat", "type": "text", "default": "Negatif"},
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

-- KOS-KIM-06: GC-MS Identifikasi Kosmetik (42/KO/MA-PPPOMN/18 - F.01A.17)
INSERT INTO form_templates (kode_template, nama_template, kategori, komoditi, skema_form)
VALUES (
    'KOS-KIM-06',
    'LCP GC-MS Kosmetik - Identifikasi & Ion Ratio (42/KO/MA-PPPOMN/18)',
    'Kimia',
    'kosmetik',
    '{
        "sections": [
            {
                "id": "kondisi_gcms_ident",
                "title": "1. Kondisi Instrumen GC-MS Headspace & Akuisisi MS (F.01A.17)",
                "fields": [
                    {"id": "merk_alat", "label": "Merk Alat", "type": "text", "default": "Agilent"},
                    {"id": "tipe_seri", "label": "Tipe / Seri GC", "type": "text", "default": "GC : 7890B"},
                    {"id": "detektor", "label": "Detektor MS", "type": "text", "default": "MS : 5977B"},
                    {"id": "gas_pembawa", "label": "Gas Pembawa", "type": "text", "default": "Helium"},
                    {"id": "pelarut", "label": "Pelarut", "type": "text", "default": "Air"},
                    {"id": "suhu_injektor", "label": "Suhu Injektor / Kolom / Detektor", "type": "text", "default": "Injektor 140 °C | Kolom 35 °C | Detektor 230 °C"},
                    {"id": "headspace_info", "label": "Autosampler Headspace", "type": "text", "default": "Inkubasi 105 °C selama 45 menit"},
                    {"id": "kolom_laju", "label": "Kolom, Split & Laju Alir", "type": "text", "default": "DB-wax | Vol 1000 µL | Split 10:1 | Laju Alir 0,8 mL/menit"},
                    {"id": "ion_source_info", "label": "Ion Source / Transferline / Solvent Cut", "type": "text", "default": "Ion Source 230 °C | Transferline 250 °C | Solvent Cut 2,5 menit"},
                    {"id": "baku_pembanding", "label": "Baku Pembanding (No. Kontrol & Kadar)", "type": "text", "default": "Metanol (No. Kontrol: B0123740, Kadar: 99,96%)"},
                    {"id": "baku_internal", "label": "Baku Internal (No. Kontrol & Kadar)", "type": "text", "default": "1-Propanol (No. Kontrol: K52972497, Kadar: 99,9%)"}
                ]
            },
            {
                "id": "tabel_gcms_ident_sec",
                "title": "2. Quantifier & Qualifier Ion Ratio (B/A, C/A, D/A)",
                "fields": [
                    {
                        "id": "tabel_gcms_uji",
                        "label": "Baku, Zat Uji Duplo & Spiked Sample",
                        "type": "table",
                        "columns": [
                            {"id": "kelompok", "label": "Kelompok", "type": "text"},
                            {"id": "wadah_zat", "label": "W+Z (g)", "type": "number"},
                            {"id": "wadah_sisa", "label": "W+S (g)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot (g)", "type": "number", "readonly": true},
                            {"id": "faktor_pengenceran", "label": "FP", "type": "number"},
                            {"id": "konsentrasi", "label": "Kons. (µg/mL)", "type": "number"},
                            {"id": "rt", "label": "Rt (menit)", "type": "text"},
                            {"id": "area_a", "label": "Quantifier A", "type": "number"},
                            {"id": "area_b", "label": "Qualifier B", "type": "number"},
                            {"id": "area_c", "label": "Qualifier C", "type": "number"},
                            {"id": "rasio_b_a", "label": "Rasio 1 (B/A %)", "type": "number", "readonly": true},
                            {"id": "rasio_c_a", "label": "Rasio 2 (C/A %)", "type": "number", "readonly": true}
                        ],
                        "rows": [
                            {"kelompok": "Baku Pembanding (50 µL)", "faktor_pengenceran": "2500", "konsentrasi": "15.84"},
                            {"kelompok": "Baku Internal (1-Propanol)", "faktor_pengenceran": "10000", "konsentrasi": "4.015"},
                            {"kelompok": "Zat Uji 1", "faktor_pengenceran": "5"},
                            {"kelompok": "Zat Uji 2", "faktor_pengenceran": "5"},
                            {"kelompok": "Spiked Sample", "faktor_pengenceran": "5", "konsentrasi": "15.84"}
                        ]
                    }
                ]
            },
            {
                "id": "kesimpulan_gcms_ident",
                "title": "3. Hasil Identifikasi, Pustaka & Kesimpulan",
                "fields": [
                    {"id": "hasil_identifikasi", "label": "Hasil (Identifikasi)", "type": "text", "default": "Negatif Metanol"},
                    {"id": "syarat_ion_ratio", "label": "Syarat Keberterimaan Ion Ratio", "type": "text", "default": "± 40 % atau sesuai tabel rentang baku"},
                    {"id": "pustaka_metode", "label": "Pustaka Metode", "type": "text", "default": "42/KO/MA-PPPOMN/18"},
                    {"id": "pustaka_persyaratan", "label": "Pustaka Persyaratan", "type": "text", "default": "Per BPOM No. 25 Tahun 2025"},
                    {"id": "syarat_teks", "label": "Syarat", "type": "text", "default": "Negatif"},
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

-- KOS-KIM-07: GC-MS Penetapan Kadar EG & DEG Kosmetik (04-07/KO/MA-PPPOMN/23 - F.01A.17)
INSERT INTO form_templates (kode_template, nama_template, kategori, komoditi, skema_form)
VALUES (
    'KOS-KIM-07',
    'LCP GC-MS Kosmetik - Penetapan Kadar EG & DEG (MA-PPPOMN/23)',
    'Kimia',
    'kosmetik',
    '{
        "sections": [
            {
                "id": "kondisi_gcms_pk",
                "title": "1. Kondisi Instrumen GC-MS & Identitas Baku Internal (F.01A.17)",
                "fields": [
                    {"id": "merk_alat", "label": "Merk / Seri GC-MS", "type": "text", "default": "Shimadzu Nexis GC-2030 / MS GCMS-QP2020 NX"},
                    {"id": "kolom_kondisi", "label": "Kolom & Kondisi Analisis", "type": "text", "default": "DB-wax | Gas Helium | Pelarut Metanol | Injektor 250°C | Split 5:1 | Laju 1,0 mL/menit | Solvent Cut 6 menit"},
                    {"id": "analit_utama", "label": "Analit Utama Dihitung", "type": "select", "options": ["Dietilen Glikol (DEG)", "Etilen Glikol (EG)"], "default": "Dietilen Glikol (DEG)"},
                    {"id": "baku_bobot_induk", "label": "Bobot Bersih Baku Utama (mg)", "type": "number", "default": "6.674"},
                    {"id": "baku_vol_induk", "label": "Vol. Pengenceran Baku Induk (mL)", "type": "number", "default": "50"},
                    {"id": "baku_kadar_fraksi", "label": "Kadar Baku (fraksi, mis. 0.9888)", "type": "number", "default": "0.9888"},
                    {"id": "baku_sp_fraksi", "label": "Susut Pengeringan / Kadar Air (fraksi, mis. 0.0044)", "type": "number", "default": "0.0044"}
                ]
            },
            {
                "id": "kalibrasi_gcms_pk",
                "title": "2. Kurva Kalibrasi 6 Seri (Rasio Area Analit / Internal Standard Trikloroetanol)",
                "fields": [
                    {
                        "id": "tabel_kalibrasi_gcms",
                        "label": "Deret Kalibrasi Seri 1 s/d Seri 6",
                        "type": "table",
                        "columns": [
                            {"id": "seri", "label": "Seri", "type": "text"},
                            {"id": "vol_pipet", "label": "Vol. Pipet ke 25 mL", "type": "number"},
                            {"id": "konsentrasi", "label": "Kadar (µg/mL)", "type": "number", "readonly": true},
                            {"id": "area_analit", "label": "Area Analit", "type": "number"},
                            {"id": "area_is", "label": "Area Trikloroetanol (IS)", "type": "number"},
                            {"id": "rasio_area", "label": "Rasio Area (Analit/IS)", "type": "number", "readonly": true}
                        ],
                        "rows": [
                            {"seri": "Seri 1", "vol_pipet": "0.5"},
                            {"seri": "Seri 2", "vol_pipet": "1"},
                            {"seri": "Seri 3", "vol_pipet": "2"},
                            {"seri": "Seri 4", "vol_pipet": "3"},
                            {"seri": "Seri 5", "vol_pipet": "4"},
                            {"seri": "Seri 6", "vol_pipet": "5"}
                        ]
                    },
                    {"id": "regresi_slope", "label": "Slope (b)", "type": "text", "readonly": true},
                    {"id": "regresi_intercept", "label": "Intercept (a)", "type": "text", "readonly": true},
                    {"id": "regresi_r", "label": "Koefisien Korelasi (r)", "type": "text", "readonly": true}
                ]
            },
            {
                "id": "zat_uji_gcms_pk",
                "title": "3. Zat Uji Duplo & Perhitungan Kadar (%)",
                "fields": [
                    {
                        "id": "tabel_zat_uji",
                        "label": "Zat Uji Duplo (Rumus Excel: % Kadar = ((RasioArea - a)/b) * (FP / W) / 10000 * KadarBaku)",
                        "type": "table",
                        "columns": [
                            {"id": "replikasi", "label": "Bagian", "type": "text"},
                            {"id": "wadah_zat", "label": "W+Z (g)", "type": "number"},
                            {"id": "wadah_sisa", "label": "W+S (g)", "type": "number"},
                            {"id": "bobot_bersih", "label": "Bobot W (g)", "type": "number", "readonly": true},
                            {"id": "faktor_pengenceran", "label": "FP (mL)", "type": "number"},
                            {"id": "area_analit", "label": "Area Analit", "type": "number"},
                            {"id": "area_is", "label": "Area IS", "type": "number"},
                            {"id": "rasio_area", "label": "Rasio Area", "type": "number", "readonly": true},
                            {"id": "kadar_persen", "label": "Kadar (%)", "type": "number", "readonly": true}
                        ],
                        "rows": [
                            {"replikasi": "Uji 1", "faktor_pengenceran": "25"},
                            {"replikasi": "Uji 2", "faktor_pengenceran": "25"}
                        ]
                    },
                    {"id": "kadar1_sampel", "label": "Kadar 1 (%)", "type": "text", "readonly": true},
                    {"id": "kadar2_sampel", "label": "Kadar 2 (%)", "type": "text", "readonly": true},
                    {"id": "rata_kadar_sampel", "label": "Rata-rata Kadar (%)", "type": "text", "readonly": true},
                    {"id": "nilai_rpd", "label": "RPD (%)", "type": "text", "readonly": true},
                    {"id": "syarat_horwitz", "label": "Syarat RPD (1/2 CV Horwitz %)", "type": "text", "readonly": true}
                ]
            },
            {
                "id": "kesimpulan_gcms_pk",
                "title": "4. Hasil Uji, Pustaka & Kesimpulan",
                "fields": [
                    {"id": "hasil_uji_teks", "label": "Hasil ± Ketidakpastian", "type": "textarea", "default": "EG = Tidak terdeteksi | DEG = ..."},
                    {"id": "pustaka_metode", "label": "Pustaka Metode", "type": "text", "default": "04/KO/MA-PPPOMN/23; 05/KO/MA-PPPOMN/23; 06/KO/MA-PPPOMN/23; 07/KO/MA-PPPOMN/23"},
                    {"id": "pustaka_persyaratan", "label": "Pustaka Persyaratan", "type": "text", "default": "Per BPOM No. 16 Tahun 2024"},
                    {"id": "syarat_teks", "label": "Syarat", "type": "text", "default": "DEG < 0,1%"},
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
