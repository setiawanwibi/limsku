-- =============================================================================
-- Sinkronisasi LCP Mikrobiologi Komoditi Obat Tradisional (OT-MIK-01 s.d. OT-MIK-05)
-- Mengacu pada 5 File Resmi: Format Parameter Pengujian\Obat Tradisional\Mikrobiologi
-- =============================================================================
SET NAMES utf8mb4;

-- OT-MIK-01: Angka Lempeng Total Sediaan Farmasi (F.01B.02)
DELETE FROM `form_templates` WHERE `kode_template` = 'OT-MIK-01';
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`)
SELECT 'OT-MIK-01', 'Uji Angka Lempeng Total Sediaan Farmasi (OT)', 'Mikrobiologi', 'herbal', NULL, NULL, `skema_form`, 'Aktif'
FROM `form_templates` WHERE `kode_template` = 'OB-MIK-01' LIMIT 1;

-- OT-MIK-02: Angka Kapang Khamir Sediaan Farmasi (F.01B.04)
DELETE FROM `form_templates` WHERE `kode_template` = 'OT-MIK-02';
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`)
SELECT 'OT-MIK-02', 'Uji Angka Kapang Khamir Sediaan Farmasi (OT)', 'Mikrobiologi', 'herbal', NULL, NULL, `skema_form`, 'Aktif'
FROM `form_templates` WHERE `kode_template` = 'OB-MIK-02' LIMIT 1;

-- OT-MIK-03: Cemaran Mikroba Semi Kuantitatif Sediaan Farmasi (F.01B.09)
DELETE FROM `form_templates` WHERE `kode_template` = 'OT-MIK-03';
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`) VALUES (
  'OT-MIK-03',
  'Cemaran Mikroba Semi Kuantitatif Sediaan Farmasi (OT)',
  'Mikrobiologi',
  'herbal',
  NULL,
  NULL,
  '{
    "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.09",
    "judul": "CEMARAN MIKROBA SEMI KUANTITATIF PADA SEDIAAN FARMASI",
    "kategori": "Mikrobiologi",
    "sections": [
      {
        "id": "identitas_target",
        "title": "Target Pengujian & Kesesuaian Metode",
        "fields": [
          {"id": "target_parameter", "label": "Target Parameter", "type": "select", "options": ["ANGKA MUNGKIN E.COLI", "ANGKA MUNGKIN ENTEROBACTERIACEAE", "Lainnya"], "default": "ANGKA MUNGKIN E.COLI"},
          {"id": "pelarut_sesuai", "label": "Pelarut yang Sesuai", "type": "select", "options": ["TSB", "TSB + 30 g/L polysorbate 80", "TSB + 30 g/L polysorbate 80 + 3 g/L Lesitin", "Lainnya"], "default": "TSB"},
          {"id": "mikroba_baku", "label": "Mikroba Baku", "type": "text", "default": "Escherichia coli ATCC / WDCM"},
          {"id": "bobot_sampel", "label": "Penimbangan/Pemipetan Contoh (g atau mL)", "type": "number", "step": "any", "default": "10"},
          {"id": "vol_pelarut", "label": "Volume Pelarut (mL)", "type": "number", "step": "any", "default": "90"},
          {"id": "inokulum_ecoli", "label": "Volume Inokulum E. coli (mL & pengenceran)", "type": "text", "placeholder": "Contoh: 0,1 mL dari pengenceran 10^-5"}
        ]
      },
      {
        "id": "tabel_pengamatan_semi",
        "title": "Tahapan Uji & Pengamatan (0,1; 0,01; 0,001; 0,0001 g/mL)",
        "fields": [
          {
            "id": "tabel_tahapan",
            "label": "Tahapan Pengujian",
            "type": "table",
            "columns": [
              {"id": "tanggal", "label": "Tanggal", "type": "text"},
              {"id": "tahapan", "label": "Tahapan Uji", "type": "text"},
              {"id": "media", "label": "Media", "type": "text"},
              {"id": "suhu_waktu", "label": "Inkubasi (Suhu/Waktu)", "type": "text"},
              {"id": "kesesuaian", "label": "Kesesuaian Metode", "type": "text"},
              {"id": "kontrol_positif", "label": "Kontrol Positif", "type": "text"},
              {"id": "kontrol_media", "label": "Kontrol Media", "type": "text"},
              {"id": "porsi_01", "label": "0,1 g/mL", "type": "text"},
              {"id": "porsi_001", "label": "0,01 g/mL", "type": "text"},
              {"id": "porsi_0001", "label": "0,001 g/mL", "type": "text"},
              {"id": "porsi_00001", "label": "0,0001 g/mL", "type": "text"}
            ],
            "default_rows": [
              {"tahapan": "Pra Pengayaan", "media": "Sesuai pelarut homogenisasi", "suhu_waktu": "20-25 °C / 2-5 jam", "kontrol_positif": "Keruh"},
              {"tahapan": "Pengayaan / Pengayaan Selektif", "media": "TSB / EEB-Mossel", "suhu_waktu": "30-35 °C / 18-48 jam", "kontrol_positif": "Keruh"},
              {"tahapan": "Seleksi", "media": "MCB", "suhu_waktu": "42-44 °C / 24-48 jam", "kontrol_positif": "Keruh / Perubahan warna"},
              {"tahapan": "Sub Kultur / Isolasi", "media": "MCA / VRBGA", "suhu_waktu": "30-35 °C / 18-72 jam", "kontrol_positif": "Koloni merah"},
              {"tahapan": "Konfirmasi", "media": "Biokimia Kit / Konvensional (IMViC / Sitokrom / Glucose OF)", "suhu_waktu": "30-37 °C / 18-24 jam"}
            ]
          }
        ]
      },
      {
        "id": "hasil_kesimpulan",
        "title": "Hasil Angka Mungkin, Pustaka & Kesimpulan",
        "fields": [
          {"id": "hasil_angka_mungkin", "label": "Hasil Angka Mungkin", "type": "text", "placeholder": "Contoh: < 10 / g atau mL"},
          {"id": "pustaka_metode", "label": "Pustaka / Metode Acuan", "type": "text", "default": "Farmakope Indonesia / PerBPOM"},
          {"id": "syarat", "label": "Syarat", "type": "text", "placeholder": "Contoh: <= 10^2 koloni/g"},
          {"id": "kesimpulan", "label": "Kesimpulan", "type": "select", "options": ["Memenuhi Syarat (MS)", "Tidak Memenuhi Syarat (TMS)", "Hasil Pengujian Seperti Tersebut (HPST)"], "default": "Memenuhi Syarat (MS)"}
        ]
      }
    ]
  }',
  'Aktif'
);

-- OT-MIK-04: Cemaran Mikroba Kualitatif Sediaan Farmasi (F.01B.13)
DELETE FROM `form_templates` WHERE `kode_template` = 'OT-MIK-04';
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`)
SELECT 'OT-MIK-04', 'Uji Cemaran Mikroba Kualitatif Sediaan Farmasi (OT)', 'Mikrobiologi', 'herbal', NULL, NULL, `skema_form`, 'Aktif'
FROM `form_templates` WHERE `kode_template` = 'OB-MIK-04' LIMIT 1;

-- OT-MIK-05: Deteksi Clostridia Sediaan Farmasi (F.01B.14)
DELETE FROM `form_templates` WHERE `kode_template` = 'OT-MIK-05';
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`) VALUES (
  'OT-MIK-05',
  'Deteksi Clostridia Sediaan Farmasi (OT)',
  'Mikrobiologi',
  'herbal',
  NULL,
  NULL,
  '{
    "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.14",
    "judul": "DETEKSI CLOSTRIDIA SEDIAAN FARMASI",
    "kategori": "Mikrobiologi",
    "sections": [
      {
        "id": "identitas_clostridia",
        "title": "Kesesuaian Metode & Homogenisasi Awal",
        "fields": [
          {"id": "pelarut_sesuai", "label": "Pelarut yang Sesuai", "type": "select", "options": ["TSB", "TSB + 30 g/L polysorbate 80", "TSB + 30 g/L polysorbate 80 + 3 g/L Lesitin", "Lainnya"], "default": "TSB"},
          {"id": "mikroba_baku", "label": "Mikroba Baku", "type": "text", "default": "Clostridium sporogenes ATCC / WDCM"},
          {"id": "bobot_sampel", "label": "Penimbangan/Pemipetan Sampel (g atau mL)", "type": "number", "step": "any", "default": "10"},
          {"id": "vol_pelarut", "label": "Volume Pelarut (mL)", "type": "number", "step": "any", "default": "90"}
        ]
      },
      {
        "id": "tabel_clostridia",
        "title": "Hasil Pengamatan (Dengan Pemanasan vs Tanpa Pemanasan)",
        "fields": [
          {
            "id": "tabel_pengamatan",
            "label": "Tahapan Pengujian Clostridia",
            "type": "table",
            "columns": [
              {"id": "tanggal", "label": "Tanggal", "type": "text"},
              {"id": "tahapan", "label": "Tahapan Uji", "type": "text"},
              {"id": "vol_inokulasi", "label": "Vol. Inokulasi", "type": "text"},
              {"id": "media", "label": "Media", "type": "text"},
              {"id": "inkubasi", "label": "Inkubasi (Suhu/Waktu)", "type": "text"},
              {"id": "km_pemanasan", "label": "KM (Pemanasan)", "type": "text"},
              {"id": "km_tanpa", "label": "KM (Tanpa)", "type": "text"},
              {"id": "kp_pemanasan", "label": "K+ (Pemanasan)", "type": "text"},
              {"id": "kp_tanpa", "label": "K+ (Tanpa)", "type": "text"},
              {"id": "uji_pemanasan", "label": "Uji (Pemanasan)", "type": "text"},
              {"id": "uji_tanpa", "label": "Uji (Tanpa)", "type": "text"}
            ],
            "default_rows": [
              {"tahapan": "Preparasi Sampel", "vol_inokulasi": "-", "media": "Sesuai pelarut homogenisasi", "inkubasi": "80 °C / 10 menit", "kp_pemanasan": "Keruh", "kp_tanpa": "Keruh"},
              {"tahapan": "Pengayaan", "vol_inokulasi": "10 mL / 100 mL", "media": "RCM / Cooked Meat", "inkubasi": "30-35 °C / 48 jam (anaerob)", "kp_pemanasan": "Positif Clostridia sp", "kp_tanpa": "Positif Clostridia sp"},
              {"tahapan": "Isolasi / Subkultur", "vol_inokulasi": "1 Ose", "media": "Columbia Agar / Agar Darah 5%", "inkubasi": "30-35 °C / 48-72 jam (anaerob)"},
              {"tahapan": "Konfirmasi", "vol_inokulasi": "1 Ose", "media": "Uji Katalase (H2O2 3%) & Pewarnaan Gram / Spora", "inkubasi": "-"}
            ]
          }
        ]
      },
      {
        "id": "hasil_kesimpulan",
        "title": "Hasil Uji, Pustaka & Kesimpulan",
        "fields": [
          {"id": "hasil_uji", "label": "Hasil Uji", "type": "text", "default": "Negatif Clostridia / g"},
          {"id": "pustaka_metode", "label": "Pustaka / Metode", "type": "text", "default": "BP 2018 / MA 13/MBM/MA-PPPOMN/23"},
          {"id": "syarat", "label": "Syarat", "type": "text", "default": "Negatif / g"},
          {"id": "kesimpulan", "label": "Kesimpulan", "type": "select", "options": ["Memenuhi Syarat (MS)", "Tidak Memenuhi Syarat (TMS)", "Hasil Pengujian Seperti Tersebut (HPST)"], "default": "Memenuhi Syarat (MS)"}
        ]
      }
    ]
  }',
  'Aktif'
);
