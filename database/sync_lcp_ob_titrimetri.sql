-- Sinkronisasi Template LCP Titrimetri Obat (F.01A.07) -> OB-KIM-13
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `nomor_dokumen`, `schema_json`, `is_active`)
SELECT 'OB-KIM-13', 'LCP Titrimetri (F.01A.07)', 'Kimia', 'obat', 'POM-06.02/CFM.01/SOP.01/F.01A.07',
'{
  "sections": [
    {
      "title": "Informasi Instrumen & Kondisi Analisis",
      "fields": [
        {"name": "zat_diuji", "label": "Zat yang Diuji", "type": "text", "placeholder": "Contoh: Al(OH)3"},
        {"name": "instrumen_titrasi", "label": "Instrumen Titrasi", "type": "select", "options": ["Buret", "Potensiometri", "Karl Fischer"]},
        {"name": "merk_alat", "label": "Merk Alat", "type": "text", "placeholder": "Contoh: Pyrex"},
        {"name": "tipe_seri", "label": "Tipe / Seri", "type": "text"},
        {"name": "kondisi_analisis", "label": "Kondisi Analisis", "type": "select", "options": ["Sesuai prosedur", "Adjusment"]},
        {"name": "kondisi_adjusment", "label": "Kondisi Adjusment", "type": "text"}
      ]
    },
    {
      "title": "Titran, Pembakuan & Baku Pembanding",
      "fields": [
        {"name": "titran", "label": "Titran", "type": "text", "placeholder": "Contoh: ZnSO4"},
        {"name": "titran_konsentrasi", "label": "Konsentrasi Titran (N / M)", "type": "text"},
        {"name": "pembakuan_tanggal", "label": "Pembakuan Tanggal", "type": "date"},
        {"name": "hasil_pembakuan", "label": "Hasil Pembakuan (N / M)", "type": "text"},
        {"name": "kesetaraan_titran", "label": "Kesetaraan (1 ml titran ... N/M)", "type": "text", "placeholder": "Contoh: 1 ml ZnSO4 0.05 N/M"},
        {"name": "kesetaraan_nilai", "label": "Setara dengan (mg)", "type": "text", "placeholder": "Contoh: 3.9"},
        {"name": "kesetaraan_zat", "label": "Zat Kesetaraan", "type": "text", "placeholder": "Contoh: Al(OH)3"},
        {"name": "indikator", "label": "Indikator", "type": "text", "placeholder": "Contoh: Ditizon"},
        {"name": "baku_pembanding", "label": "Baku Pembanding", "type": "text", "placeholder": "Contoh: EDTA"},
        {"name": "baku_nomor_kontrol", "label": "Nomor Kontrol Baku", "type": "text"},
        {"name": "baku_kadar", "label": "Kadar Baku", "type": "text"},
        {"name": "baku_susut", "label": "Susut Pengeringan / Kadar Air", "type": "text"}
      ]
    },
    {
      "title": "Data Penimbangan & Titrasi",
      "fields": [
        {"name": "baku_fp_1", "label": "Baku 1 - Faktor Pengenceran", "type": "text", "default": "1"},
        {"name": "baku_titran_1", "label": "Baku 1 - Titran (ml)", "type": "text"},
        {"name": "baku_fp_2", "label": "Baku 2 - Faktor Pengenceran", "type": "text", "default": "1"},
        {"name": "baku_titran_2", "label": "Baku 2 - Titran (ml)", "type": "text"},
        {"name": "uji_wadah_zat_1", "label": "Zat Uji 1 - Wadah + Zat", "type": "text"},
        {"name": "uji_wadah_sisa_1", "label": "Zat Uji 1 - Wadah + Sisa", "type": "text"},
        {"name": "uji_bobot_1", "label": "Zat Uji 1 - Bobot Zat (Bu)", "type": "text"},
        {"name": "uji_fp_1", "label": "Zat Uji 1 - Faktor Pengenceran (Fu)", "type": "text"},
        {"name": "uji_titran_1", "label": "Zat Uji 1 - Titran (ml)", "type": "text"},
        {"name": "uji_wadah_zat_2", "label": "Zat Uji 2 - Wadah + Zat", "type": "text"},
        {"name": "uji_wadah_sisa_2", "label": "Zat Uji 2 - Wadah + Sisa", "type": "text"},
        {"name": "uji_bobot_2", "label": "Zat Uji 2 - Bobot Zat (Bu)", "type": "text"},
        {"name": "uji_fp_2", "label": "Zat Uji 2 - Faktor Pengenceran (Fu)", "type": "text"},
        {"name": "uji_titran_2", "label": "Zat Uji 2 - Titran (ml)", "type": "text"}
      ]
    },
    {
      "title": "Perhitungan & Evaluasi Hasil",
      "fields": [
        {"name": "n_setara", "label": "N~ (Normalitas/Molaritas Setara)", "type": "text", "default": "0.05"},
        {"name": "br", "label": "Br (Bobot Rata-rata)", "type": "text"},
        {"name": "ke", "label": "Ke (Kesetaraan/Klaim)", "type": "text"},
        {"name": "kadar_1", "label": "Kadar 1 (%)", "type": "text"},
        {"name": "kadar_2", "label": "Kadar 2 (%)", "type": "text"},
        {"name": "kadar_rata_persen", "label": "Kadar Rata-rata (%)", "type": "text"},
        {"name": "kadar_rata_mg", "label": "Kadar Rata-rata (mg/tablet)", "type": "text"},
        {"name": "rpd", "label": "RPD / RSD (%)", "type": "text"},
        {"name": "syarat_rpd", "label": "Syarat RPD / RSD (%)", "type": "text"},
        {"name": "lod_loq", "label": "LOD / LOQ", "type": "text"},
        {"name": "syarat_kadar", "label": "Syarat Kadar", "type": "text", "placeholder": "Contoh: 90.0-110.0 %"}
      ]
    }
  ]
}', 1
WHERE NOT EXISTS (
    SELECT 1 FROM `form_templates` WHERE `kode_template` = 'OB-KIM-13'
);
