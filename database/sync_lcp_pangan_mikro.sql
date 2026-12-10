-- =============================================================================
-- Sinkronisasi Resmi LCP Mikrobiologi Pangan (PANG-MIK-01 s/d PANG-MIK-07)
-- Mengacu 100% pada 7 File Resmi Format Parameter Pengujian\Pangan\Mikrobiologi
-- =============================================================================
USE `limsku`;


-- Template: PANG-MIK-01 (Angka Mikroba Spesifik Sediaan Pangan)
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`, `created_at`, `updated_at`)
SELECT 'PANG-MIK-01', 'Angka Mikroba Spesifik Sediaan Pangan', 'Mikrobiologi', 'pangan', NULL, NULL, '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.05",
  "judul": "ANGKA MIKROBA SPESIFIK SEDIAAN PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Angka Mikroba Spesifik & Identitas Laboratorium",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.05",
      "fields": [
        {
          "id": "target_sa",
          "label": "ANGKA STAPHYLOCOCCUS AUREUS",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_bc",
          "label": "ANGKA BACILLUS CEREUS",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lm",
          "label": "ANGKA LISTERIA MONOCYTOGENES",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya (mis. Enterobacteriaceae / E. coli / Clostridium perfringens / ALT / AKK)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Sebutkan Parameter Lainnya",
          "type": "text",
          "placeholder": "Contoh: Angka Enterobacteriaceae"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel (Pengenceran Awal)",
      "description": "Penimbangan/pemipetan contoh (n1 - n5), pelarut homogenisasi, pengenceran seri, dan mikroba baku.",
      "fields": [
        {
          "id": "bobot_n1",
          "label": "Penimbangan/Pemipetan n1",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n2",
          "label": "Penimbangan/Pemipetan n2",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n3",
          "label": "Penimbangan/Pemipetan n3",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n4",
          "label": "Penimbangan/Pemipetan n4",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n5",
          "label": "Penimbangan/Pemipetan n5",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Contoh",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "PSS",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text",
          "placeholder": "Jika dipilih Lainnya..."
        },
        {
          "id": "pengenceran_seri_ket",
          "label": "Pengenceran Seri Selanjutnya",
          "type": "text",
          "default": "1 dalam 9"
        },
        {
          "id": "volume_pengenceran_seri",
          "label": "Volume Tabung Pengenceran Seri (mL)",
          "type": "text",
          "default": "9"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku",
          "type": "text",
          "placeholder": "Contoh: Staphylococcus aureus"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text",
          "placeholder": "Contoh: ATCC 25923"
        }
      ]
    },
    {
      "id": "kondisi_media_inkubasi",
      "title": "Media & Kondisi Inkubasi Pengamatan Cawan",
      "description": "Pilih media isolasi, suhu inkubasi (°C), dan lama waktu inkubasi (Jam).",
      "fields": [
        {
          "id": "media_bpa",
          "label": "Media: BPA (Baird-Parker Agar)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_tsca",
          "label": "Media: TSCA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_aloa",
          "label": "Media: ALOA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_tbx",
          "label": "Media: TBX",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_mypa",
          "label": "Media: MYPA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_vrbga",
          "label": "Media: VRBGA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_lainnya_chk",
          "label": "Media: Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_lainnya_txt",
          "label": "Nama Media Lainnya",
          "type": "text",
          "placeholder": "Misal: PCA / PDA / DRBC"
        },
        {
          "id": "suhu_inkubasi",
          "label": "Suhu Inkubasi (°C)",
          "type": "radio",
          "options": [
            "37 ± 1",
            "20 ± 2",
            "44 ± 1",
            "30",
            "Lainnya"
          ],
          "default": "37 ± 1"
        },
        {
          "id": "suhu_inkubasi_lainnya",
          "label": "Suhu Lainnya (°C)",
          "type": "text"
        },
        {
          "id": "waktu_inkubasi",
          "label": "Waktu Inkubasi (Jam)",
          "type": "radio",
          "options": [
            "48±2",
            "24±2",
            "18-24",
            "24",
            "Lainnya"
          ],
          "default": "48±2"
        },
        {
          "id": "waktu_inkubasi_lainnya",
          "label": "Waktu Lainnya (Jam)",
          "type": "text"
        }
      ]
    },
    {
      "id": "pengamatan_n1",
      "title": "Pengamatan & Perhitungan Ulangan n1",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n1.",
      "fields": [
        {
          "id": "tabel_pengamatan_n1",
          "label": "Tabel Pengamatan Cawan n1",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n1",
          "label": "Rumus Perhitungan n1",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n1",
          "label": "Hasil Ulangan n1 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n2",
      "title": "Pengamatan & Perhitungan Ulangan n2",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n2.",
      "fields": [
        {
          "id": "tabel_pengamatan_n2",
          "label": "Tabel Pengamatan Cawan n2",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n2",
          "label": "Rumus Perhitungan n2",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n2",
          "label": "Hasil Ulangan n2 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n3",
      "title": "Pengamatan & Perhitungan Ulangan n3",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n3.",
      "fields": [
        {
          "id": "tabel_pengamatan_n3",
          "label": "Tabel Pengamatan Cawan n3",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n3",
          "label": "Rumus Perhitungan n3",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n3",
          "label": "Hasil Ulangan n3 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n4",
      "title": "Pengamatan & Perhitungan Ulangan n4",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n4.",
      "fields": [
        {
          "id": "tabel_pengamatan_n4",
          "label": "Tabel Pengamatan Cawan n4",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n4",
          "label": "Rumus Perhitungan n4",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n4",
          "label": "Hasil Ulangan n4 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n5",
      "title": "Pengamatan & Perhitungan Ulangan n5",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n5.",
      "fields": [
        {
          "id": "tabel_pengamatan_n5",
          "label": "Tabel Pengamatan Cawan n5",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n5",
          "label": "Rumus Perhitungan n5",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n5",
          "label": "Hasil Ulangan n5 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "konfirmasi_koloni",
      "title": "Tahap Konfirmasi (Kultivasi, Konvensional & Alternatif) n1 – n5",
      "description": "Pencatatan konfirmasi koloni terduga per ulangan n1 s/d n5 sesuai tabel Excel resmi. Jika Koloni 1..10 diisi (+ / -), rumus ISO otomatis menghitung proporsi koloni terkonfirmasi.",
      "fields": [
        {
          "id": "konf_kultivasi_media",
          "label": "Kultivasi/Perbanyakan - Media",
          "type": "text",
          "placeholder": "Misal: TSA / TSYEA / NA"
        },
        {
          "id": "konf_kultivasi_suhu",
          "label": "Kultivasi - Suhu (°C)",
          "type": "text",
          "placeholder": "Misal: 37 ± 1"
        },
        {
          "id": "konf_kultivasi_waktu",
          "label": "Kultivasi - Waktu (Jam)",
          "type": "text",
          "placeholder": "Misal: 18-24"
        },
        {
          "id": "konf_kultivasi_pengenceran",
          "label": "Kultivasi - Pengenceran",
          "type": "text",
          "default": "10^-1"
        },
        {
          "id": "konf_kultivasi_jenis",
          "label": "Kultivasi - Jenis Koloni",
          "type": "radio",
          "options": [
            "Spesifik",
            "Non Spesifik"
          ],
          "default": "Spesifik"
        },
        {
          "id": "konf_metode_konvensional",
          "label": "Gunakan Uji Konvensional",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_konv_uji1_nama",
          "label": "Konvensional Uji 1 (Nama / Media / Suhu / Waktu)",
          "type": "text",
          "placeholder": "Misal: Koagulase / Plasma Kelinci / 37±1°C / 4-6 jam"
        },
        {
          "id": "konf_konv_uji1_pengenceran",
          "label": "Uji 1 - Pengenceran",
          "type": "text",
          "default": "10^-1"
        },
        {
          "id": "konf_konv_uji1_jenis",
          "label": "Uji 1 - Jenis Koloni",
          "type": "radio",
          "options": [
            "Spesifik",
            "Non Spesifik"
          ],
          "default": "Spesifik"
        },
        {
          "id": "konf_konv_uji2_nama",
          "label": "Konvensional Uji 2 (Nama / Media / Suhu / Waktu)",
          "type": "text",
          "placeholder": "Misal: Pewarnaan Gram / Katalase / Hemolisis"
        },
        {
          "id": "konf_konv_uji2_pengenceran",
          "label": "Uji 2 - Pengenceran",
          "type": "text",
          "default": "10^-2"
        },
        {
          "id": "konf_konv_uji2_jenis",
          "label": "Uji 2 - Jenis Koloni",
          "type": "radio",
          "options": [
            "Spesifik",
            "Non Spesifik"
          ],
          "default": "Spesifik"
        },
        {
          "id": "konf_metode_alternatif",
          "label": "Gunakan Uji Alternatif",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_kit_chk",
          "label": "Alternatif: Kit Uji Biokimia (API)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_kit_nama",
          "label": "Nama Kit Biokimia (mis. API Staph / VITEK)",
          "type": "text"
        },
        {
          "id": "konf_kit_predikat",
          "label": "Kategori Hasil Kontrol Positif Kit",
          "type": "select",
          "options": [
            "1. Excellent Ident",
            "2. Very Good Ident",
            "3. Good Ident",
            "4. Acceptable Ident"
          ],
          "default": "1. Excellent Ident"
        },
        {
          "id": "konf_pcr_chk",
          "label": "Alternatif: PCR",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_pcr_gen",
          "label": "Gen Target PCR",
          "type": "text"
        },
        {
          "id": "konf_pcr_hasil",
          "label": "Status Kontrol Positif PCR",
          "type": "select",
          "options": [
            "Terdeteksi",
            "Tidak Terdeteksi"
          ],
          "default": "Terdeteksi"
        },
        {
          "id": "konf_lainnya_chk",
          "label": "Alternatif: Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_lainnya_nama",
          "label": "Keterangan Alternatif Lainnya",
          "type": "text"
        },
        {
          "id": "tabel_konfirmasi_n",
          "label": "Hasil Konfirmasi per Ulangan (n1 s/d n5) & Koloni ke-1 s/d 10 (isi ''+'' / ''-'' atau nilai kit)",
          "type": "table",
          "columns": [
            {
              "id": "ulangan",
              "label": "Ulangan",
              "type": "text",
              "readonly": true,
              "width": "60px"
            },
            {
              "id": "koloni_diambil",
              "label": "Diambil (koloni & pengenceran)",
              "type": "text",
              "width": "175px"
            },
            {
              "id": "kultivasi_ket",
              "label": "Kultivasi (+/-)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konv_uji_ket",
              "label": "Konvensional (+/-)",
              "type": "text",
              "width": "125px"
            },
            {
              "id": "alt_hasil",
              "label": "Kit/PCR (%ID/Hasil)",
              "type": "text",
              "width": "135px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "k1",
              "label": "1",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k2",
              "label": "2",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k3",
              "label": "text",
              "width": "48px"
            },
            {
              "id": "k4",
              "label": "4",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k5",
              "label": "5",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k6",
              "label": "6",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k7",
              "label": "7",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k8",
              "label": "8",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k9",
              "label": "9",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k10",
              "label": "10",
              "type": "text",
              "width": "48px"
            }
          ],
          "default_rows": [
            {
              "ulangan": "n1",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n2",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n3",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n4",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n5",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "description": "Digunakan untuk evaluasi 2-kelas / 3-kelas ICMSF dan pencetakan LCP.",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text",
          "placeholder": "Misal: SNI ISO 6888-1:2012"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text"
        }
      ]
    }
  ]
}', 'Aktif', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-01');

UPDATE `form_templates`
SET `nama_template` = 'Angka Mikroba Spesifik Sediaan Pangan',
    `kategori` = 'Mikrobiologi',
    `komoditi` = 'pangan',
    `skema_form` = '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.05",
  "judul": "ANGKA MIKROBA SPESIFIK SEDIAAN PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Angka Mikroba Spesifik & Identitas Laboratorium",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.05",
      "fields": [
        {
          "id": "target_sa",
          "label": "ANGKA STAPHYLOCOCCUS AUREUS",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_bc",
          "label": "ANGKA BACILLUS CEREUS",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lm",
          "label": "ANGKA LISTERIA MONOCYTOGENES",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya (mis. Enterobacteriaceae / E. coli / Clostridium perfringens / ALT / AKK)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Sebutkan Parameter Lainnya",
          "type": "text",
          "placeholder": "Contoh: Angka Enterobacteriaceae"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel (Pengenceran Awal)",
      "description": "Penimbangan/pemipetan contoh (n1 - n5), pelarut homogenisasi, pengenceran seri, dan mikroba baku.",
      "fields": [
        {
          "id": "bobot_n1",
          "label": "Penimbangan/Pemipetan n1",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n2",
          "label": "Penimbangan/Pemipetan n2",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n3",
          "label": "Penimbangan/Pemipetan n3",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n4",
          "label": "Penimbangan/Pemipetan n4",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n5",
          "label": "Penimbangan/Pemipetan n5",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Contoh",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "PSS",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text",
          "placeholder": "Jika dipilih Lainnya..."
        },
        {
          "id": "pengenceran_seri_ket",
          "label": "Pengenceran Seri Selanjutnya",
          "type": "text",
          "default": "1 dalam 9"
        },
        {
          "id": "volume_pengenceran_seri",
          "label": "Volume Tabung Pengenceran Seri (mL)",
          "type": "text",
          "default": "9"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku",
          "type": "text",
          "placeholder": "Contoh: Staphylococcus aureus"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text",
          "placeholder": "Contoh: ATCC 25923"
        }
      ]
    },
    {
      "id": "kondisi_media_inkubasi",
      "title": "Media & Kondisi Inkubasi Pengamatan Cawan",
      "description": "Pilih media isolasi, suhu inkubasi (°C), dan lama waktu inkubasi (Jam).",
      "fields": [
        {
          "id": "media_bpa",
          "label": "Media: BPA (Baird-Parker Agar)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_tsca",
          "label": "Media: TSCA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_aloa",
          "label": "Media: ALOA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_tbx",
          "label": "Media: TBX",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_mypa",
          "label": "Media: MYPA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_vrbga",
          "label": "Media: VRBGA",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_lainnya_chk",
          "label": "Media: Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media_lainnya_txt",
          "label": "Nama Media Lainnya",
          "type": "text",
          "placeholder": "Misal: PCA / PDA / DRBC"
        },
        {
          "id": "suhu_inkubasi",
          "label": "Suhu Inkubasi (°C)",
          "type": "radio",
          "options": [
            "37 ± 1",
            "20 ± 2",
            "44 ± 1",
            "30",
            "Lainnya"
          ],
          "default": "37 ± 1"
        },
        {
          "id": "suhu_inkubasi_lainnya",
          "label": "Suhu Lainnya (°C)",
          "type": "text"
        },
        {
          "id": "waktu_inkubasi",
          "label": "Waktu Inkubasi (Jam)",
          "type": "radio",
          "options": [
            "48±2",
            "24±2",
            "18-24",
            "24",
            "Lainnya"
          ],
          "default": "48±2"
        },
        {
          "id": "waktu_inkubasi_lainnya",
          "label": "Waktu Lainnya (Jam)",
          "type": "text"
        }
      ]
    },
    {
      "id": "pengamatan_n1",
      "title": "Pengamatan & Perhitungan Ulangan n1",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n1.",
      "fields": [
        {
          "id": "tabel_pengamatan_n1",
          "label": "Tabel Pengamatan Cawan n1",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n1",
          "label": "Rumus Perhitungan n1",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n1",
          "label": "Hasil Ulangan n1 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n2",
      "title": "Pengamatan & Perhitungan Ulangan n2",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n2.",
      "fields": [
        {
          "id": "tabel_pengamatan_n2",
          "label": "Tabel Pengamatan Cawan n2",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n2",
          "label": "Rumus Perhitungan n2",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n2",
          "label": "Hasil Ulangan n2 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n3",
      "title": "Pengamatan & Perhitungan Ulangan n3",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n3.",
      "fields": [
        {
          "id": "tabel_pengamatan_n3",
          "label": "Tabel Pengamatan Cawan n3",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n3",
          "label": "Rumus Perhitungan n3",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n3",
          "label": "Hasil Ulangan n3 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n4",
      "title": "Pengamatan & Perhitungan Ulangan n4",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n4.",
      "fields": [
        {
          "id": "tabel_pengamatan_n4",
          "label": "Tabel Pengamatan Cawan n4",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n4",
          "label": "Rumus Perhitungan n4",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n4",
          "label": "Hasil Ulangan n4 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "pengamatan_n5",
      "title": "Pengamatan & Perhitungan Ulangan n5",
      "description": "Input jumlah koloni Pengamatan I & II (0.1 / 0.3 / 0.3 / 0.4 / 1 mL) untuk unit sampel n5.",
      "fields": [
        {
          "id": "tabel_pengamatan_n5",
          "label": "Tabel Pengamatan Cawan n5",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Blanko",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "jenis_koloni",
              "label": "Jenis Koloni",
              "type": "select",
              "options": [
                "Spesifik",
                "Non spesifik",
                "-"
              ],
              "width": "110px"
            },
            {
              "id": "p1_01",
              "label": "I: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03a",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_03b",
              "label": "I: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_04",
              "label": "I: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p1_1ml",
              "label": "I: 1 mL",
              "type": "text",
              "width": "65px"
            },
            {
              "id": "p2_01",
              "label": "II: 0.1",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03a",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_03b",
              "label": "II: 0.3",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_04",
              "label": "II: 0.4",
              "type": "text",
              "width": "60px"
            },
            {
              "id": "p2_1ml",
              "label": "II: 1 mL",
              "type": "text",
              "width": "65px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-3",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-4",
              "jenis_koloni": "Non spesifik",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Pengencer",
              "jenis_koloni": "-",
              "p1_01": "",
              "p1_03a": "",
              "p1_03b": "",
              "p1_04": "",
              "p1_1ml": "",
              "p2_01": "",
              "p2_03a": "",
              "p2_03b": "",
              "p2_04": "",
              "p2_1ml": ""
            }
          ]
        },
        {
          "id": "perhitungan_rumus_n5",
          "label": "Rumus Perhitungan n5",
          "type": "text",
          "placeholder": "Otomatis dari cawan terpilih atau isi manual..."
        },
        {
          "id": "hasil_angka_n5",
          "label": "Hasil Ulangan n5 (koloni/g atau koloni/mL)",
          "type": "text",
          "placeholder": "Contoh: < 1 x 10^1 atau 1,6 x 10^3"
        }
      ]
    },
    {
      "id": "konfirmasi_koloni",
      "title": "Tahap Konfirmasi (Kultivasi, Konvensional & Alternatif) n1 – n5",
      "description": "Pencatatan konfirmasi koloni terduga per ulangan n1 s/d n5 sesuai tabel Excel resmi. Jika Koloni 1..10 diisi (+ / -), rumus ISO otomatis menghitung proporsi koloni terkonfirmasi.",
      "fields": [
        {
          "id": "konf_kultivasi_media",
          "label": "Kultivasi/Perbanyakan - Media",
          "type": "text",
          "placeholder": "Misal: TSA / TSYEA / NA"
        },
        {
          "id": "konf_kultivasi_suhu",
          "label": "Kultivasi - Suhu (°C)",
          "type": "text",
          "placeholder": "Misal: 37 ± 1"
        },
        {
          "id": "konf_kultivasi_waktu",
          "label": "Kultivasi - Waktu (Jam)",
          "type": "text",
          "placeholder": "Misal: 18-24"
        },
        {
          "id": "konf_kultivasi_pengenceran",
          "label": "Kultivasi - Pengenceran",
          "type": "text",
          "default": "10^-1"
        },
        {
          "id": "konf_kultivasi_jenis",
          "label": "Kultivasi - Jenis Koloni",
          "type": "radio",
          "options": [
            "Spesifik",
            "Non Spesifik"
          ],
          "default": "Spesifik"
        },
        {
          "id": "konf_metode_konvensional",
          "label": "Gunakan Uji Konvensional",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_konv_uji1_nama",
          "label": "Konvensional Uji 1 (Nama / Media / Suhu / Waktu)",
          "type": "text",
          "placeholder": "Misal: Koagulase / Plasma Kelinci / 37±1°C / 4-6 jam"
        },
        {
          "id": "konf_konv_uji1_pengenceran",
          "label": "Uji 1 - Pengenceran",
          "type": "text",
          "default": "10^-1"
        },
        {
          "id": "konf_konv_uji1_jenis",
          "label": "Uji 1 - Jenis Koloni",
          "type": "radio",
          "options": [
            "Spesifik",
            "Non Spesifik"
          ],
          "default": "Spesifik"
        },
        {
          "id": "konf_konv_uji2_nama",
          "label": "Konvensional Uji 2 (Nama / Media / Suhu / Waktu)",
          "type": "text",
          "placeholder": "Misal: Pewarnaan Gram / Katalase / Hemolisis"
        },
        {
          "id": "konf_konv_uji2_pengenceran",
          "label": "Uji 2 - Pengenceran",
          "type": "text",
          "default": "10^-2"
        },
        {
          "id": "konf_konv_uji2_jenis",
          "label": "Uji 2 - Jenis Koloni",
          "type": "radio",
          "options": [
            "Spesifik",
            "Non Spesifik"
          ],
          "default": "Spesifik"
        },
        {
          "id": "konf_metode_alternatif",
          "label": "Gunakan Uji Alternatif",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_kit_chk",
          "label": "Alternatif: Kit Uji Biokimia (API)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_kit_nama",
          "label": "Nama Kit Biokimia (mis. API Staph / VITEK)",
          "type": "text"
        },
        {
          "id": "konf_kit_predikat",
          "label": "Kategori Hasil Kontrol Positif Kit",
          "type": "select",
          "options": [
            "1. Excellent Ident",
            "2. Very Good Ident",
            "3. Good Ident",
            "4. Acceptable Ident"
          ],
          "default": "1. Excellent Ident"
        },
        {
          "id": "konf_pcr_chk",
          "label": "Alternatif: PCR",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_pcr_gen",
          "label": "Gen Target PCR",
          "type": "text"
        },
        {
          "id": "konf_pcr_hasil",
          "label": "Status Kontrol Positif PCR",
          "type": "select",
          "options": [
            "Terdeteksi",
            "Tidak Terdeteksi"
          ],
          "default": "Terdeteksi"
        },
        {
          "id": "konf_lainnya_chk",
          "label": "Alternatif: Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_lainnya_nama",
          "label": "Keterangan Alternatif Lainnya",
          "type": "text"
        },
        {
          "id": "tabel_konfirmasi_n",
          "label": "Hasil Konfirmasi per Ulangan (n1 s/d n5) & Koloni ke-1 s/d 10 (isi ''+'' / ''-'' atau nilai kit)",
          "type": "table",
          "columns": [
            {
              "id": "ulangan",
              "label": "Ulangan",
              "type": "text",
              "readonly": true,
              "width": "60px"
            },
            {
              "id": "koloni_diambil",
              "label": "Diambil (koloni & pengenceran)",
              "type": "text",
              "width": "175px"
            },
            {
              "id": "kultivasi_ket",
              "label": "Kultivasi (+/-)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konv_uji_ket",
              "label": "Konvensional (+/-)",
              "type": "text",
              "width": "125px"
            },
            {
              "id": "alt_hasil",
              "label": "Kit/PCR (%ID/Hasil)",
              "type": "text",
              "width": "135px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "k1",
              "label": "1",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k2",
              "label": "2",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k3",
              "label": "text",
              "width": "48px"
            },
            {
              "id": "k4",
              "label": "4",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k5",
              "label": "5",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k6",
              "label": "6",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k7",
              "label": "7",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k8",
              "label": "8",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k9",
              "label": "9",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k10",
              "label": "10",
              "type": "text",
              "width": "48px"
            }
          ],
          "default_rows": [
            {
              "ulangan": "n1",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n2",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n3",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n4",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n5",
              "koloni_diambil": "",
              "kultivasi_ket": "",
              "konv_uji_ket": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "description": "Digunakan untuk evaluasi 2-kelas / 3-kelas ICMSF dan pencetakan LCP.",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text",
          "placeholder": "Misal: SNI ISO 6888-1:2012"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text"
        }
      ]
    }
  ]
}',
    `status` = 'Aktif',
    `updated_at` = NOW()
WHERE `kode_template` = 'PANG-MIK-01';


-- Template: PANG-MIK-02 (Uji Angka (Mikroba Spesifik) Dengan Metode Penyaringan Pada Pangan)
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`, `created_at`, `updated_at`)
SELECT 'PANG-MIK-02', 'Uji Angka (Mikroba Spesifik) Dengan Metode Penyaringan Pada Pangan', 'Mikrobiologi', 'pangan', NULL, NULL, '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.06",
  "judul": "UJI ANGKA (MIKROBA SPESIFIK) DENGAN METODE PENYARINGAN PADA PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji Penyaringan & Informasi Sampel",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.06",
      "fields": [
        {
          "id": "target_ec",
          "label": "Angka Escherichia coli",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_pa",
          "label": "Angka Pseudomonas aeruginosa",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_ent",
          "label": "Angka Enterococci",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_kol",
          "label": "Angka Koliform",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_anaerob",
          "label": "Angka Bakteri Anaerob Pereduksi Sulfit Pembentuk Spora",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Sebutkan Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        }
      ]
    },
    {
      "id": "kondisi_penyaringan",
      "title": "Penyaringan Contoh, Perlakuan Khusus, Media, Inkubasi & Mikroba Baku",
      "fields": [
        {
          "id": "volume_penyaringan",
          "label": "Penyaringan Contoh",
          "type": "radio",
          "options": [
            "50 mL",
            "100 mL",
            "250 mL",
            "Lainnya"
          ],
          "default": "250 mL"
        },
        {
          "id": "volume_penyaringan_lainnya",
          "label": "Volume Penyaringan Lainnya",
          "type": "text"
        },
        {
          "id": "perlakuan_pemanasan",
          "label": "Perlakuan Khusus: Pemanasan",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "perlakuan_suhu",
          "label": "Suhu Pemanasan (°C)",
          "type": "text",
          "placeholder": "Contoh: 75 °C"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku",
          "type": "text",
          "placeholder": "Contoh: Pseudomonas aeruginosa / E. coli"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC",
          "type": "text",
          "placeholder": "Contoh: ATCC 9027"
        },
        {
          "id": "membran_default",
          "label": "Membran Penyaringan Utama",
          "type": "radio",
          "options": [
            "0,2 μm",
            "0,45 μm",
            "Lainnya"
          ],
          "default": "0,45 μm"
        },
        {
          "id": "membran_lainnya",
          "label": "Membran Lainnya (μm)",
          "type": "text"
        },
        {
          "id": "media_penyaringan",
          "label": "Media Penyaringan Utama",
          "type": "radio",
          "options": [
            "CCA",
            "PSA",
            "Slanetz & Bartley",
            "TSCA",
            "Lainnya"
          ],
          "default": "CCA"
        },
        {
          "id": "media_penyaringan_lainnya",
          "label": "Media Lainnya",
          "type": "text"
        },
        {
          "id": "suhu_penyaringan",
          "label": "Suhu Inkubasi Utama (°C)",
          "type": "radio",
          "options": [
            "36±2",
            "36±1",
            "37±1",
            "Lainnya"
          ],
          "default": "36±2"
        },
        {
          "id": "suhu_penyaringan_lainnya",
          "label": "Suhu Penyaringan Lainnya (°C)",
          "type": "text"
        },
        {
          "id": "waktu_penyaringan",
          "label": "Waktu Inkubasi Utama (Jam)",
          "type": "radio",
          "options": [
            "44±4",
            "21±3",
            "20±4",
            "Lainnya"
          ],
          "default": "44±4"
        },
        {
          "id": "waktu_penyaringan_lainnya",
          "label": "Waktu Penyaringan Lainnya (Jam)",
          "type": "text"
        },
        {
          "id": "label_warna_1",
          "label": "Header Warna Koloni 1",
          "type": "text",
          "placeholder": "Misal: Biru/Hijau atau Merah muda"
        },
        {
          "id": "label_warna_2",
          "label": "Header Warna Koloni 2",
          "type": "text",
          "placeholder": "Misal: Biru tua/Ungu"
        },
        {
          "id": "label_warna_3",
          "label": "Header Warna Koloni 3",
          "type": "text",
          "placeholder": "Misal: Cokelat kemerahan"
        },
        {
          "id": "label_warna_4",
          "label": "Header Warna Koloni 4",
          "type": "text",
          "placeholder": "Misal: Hitam / Non tipikal"
        }
      ]
    },
    {
      "id": "ulangan_n1",
      "title": "Pengamatan Penyaringan Ulangan 1 (n1) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n1",
          "label": "Tabel Penyaringan & Pengamatan Koloni n1",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n1",
          "label": "Perhitungan Ulangan n1 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n2",
      "title": "Pengamatan Penyaringan Ulangan 2 (n2) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n2",
          "label": "Tabel Penyaringan & Pengamatan Koloni n2",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n2",
          "label": "Perhitungan Ulangan n2 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n3",
      "title": "Pengamatan Penyaringan Ulangan 3 (n3) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n3",
          "label": "Tabel Penyaringan & Pengamatan Koloni n3",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n3",
          "label": "Perhitungan Ulangan n3 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n4",
      "title": "Pengamatan Penyaringan Ulangan 4 (n4) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n4",
          "label": "Tabel Penyaringan & Pengamatan Koloni n4",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n4",
          "label": "Perhitungan Ulangan n4 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n5",
      "title": "Pengamatan Penyaringan Ulangan 5 (n5) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n5",
          "label": "Tabel Penyaringan & Pengamatan Koloni n5",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n5",
          "label": "Perhitungan Ulangan n5 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "konfirmasi_penyaringan",
      "title": "Konfirmasi Koloni Terduga (n1 s/d n5)",
      "fields": [
        {
          "id": "konf_kultivasi_media",
          "label": "Kultivasi/Perbanyakan",
          "type": "radio",
          "options": [
            "TSA",
            "NA",
            "Lainnya"
          ],
          "default": "TSA"
        },
        {
          "id": "konf_kultivasi_lainnya",
          "label": "Media Kultivasi Lainnya",
          "type": "text"
        },
        {
          "id": "konf_metode_konv",
          "label": "Metode Konvensional",
          "type": "checkbox",
          "default": true
        },
        {
          "id": "konf_uji_1",
          "label": "Uji Konvensional 1",
          "type": "text",
          "placeholder": "Contoh: Uji Oksidase"
        },
        {
          "id": "konf_uji_2",
          "label": "Uji Konvensional 2",
          "type": "text",
          "placeholder": "Contoh: Acetamide / King''s B / Bile Aesculin Azide"
        },
        {
          "id": "konf_metode_alt",
          "label": "Metode Alternatif",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_biokimia_chk",
          "label": "Uji Biokimia (API / VITEK)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_biokimia_predikat",
          "label": "Kontrol Positif Uji Biokimia",
          "type": "select",
          "options": [
            "1. Excellent Ident",
            "2. Very Good Ident",
            "3. Good Ident",
            "4. Acceptable Ident"
          ],
          "default": "1. Excellent Ident"
        },
        {
          "id": "konf_alt_ket",
          "label": "Keterangan Alternatif / Lainnya",
          "type": "text"
        },
        {
          "id": "tabel_konfirmasi_n",
          "label": "Tabel Konfirmasi Ulangan n1 s/d n5 (Koloni 1 s/d 10)",
          "type": "table",
          "columns": [
            {
              "id": "ulangan",
              "label": "Ulangan",
              "type": "text",
              "readonly": true,
              "width": "60px"
            },
            {
              "id": "diambil_ket",
              "label": "Diambil (koloni & pengenceran)",
              "type": "text",
              "width": "170px"
            },
            {
              "id": "kultivasi_hasil",
              "label": "Kultivasi",
              "type": "text",
              "width": "100px"
            },
            {
              "id": "konv_hasil",
              "label": "Uji Konvensional",
              "type": "text",
              "width": "125px"
            },
            {
              "id": "alt_hasil",
              "label": "Biokimia / Alt",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "k1",
              "label": "1",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k2",
              "label": "2",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k3",
              "label": "3",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k4",
              "label": "4",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k5",
              "label": "5",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k6",
              "label": "6",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k7",
              "label": "7",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k8",
              "label": "8",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k9",
              "label": "9",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k10",
              "label": "10",
              "type": "text",
              "width": "48px"
            }
          ],
          "default_rows": [
            {
              "ulangan": "n1",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n2",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n3",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n4",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n5",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            }
          ]
        }
      ]
    },
    {
      "id": "keterangan_penyaringan",
      "title": "Pedoman Interpretasi Koloni (Sesuai Form F.01B.06)",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Total Bakteri Koliform",
          "kriteria": {
            "CCA / Membran": "Jumlah seluruh koloni berwarna merah muda hingga merah yang negatif oksidase dan jumlah seluruh koloni berwarna biru tua hingga ungu."
          }
        },
        {
          "mikroba": "Pseudomonas aeruginosa",
          "kriteria": {
            "CN Agar (Biru/Hijau)": "Tidak diuji Amonia dari Acetamide, Produksi oksidase, dan Pendaran King''s B — langsung terkonfirmasi P. aeruginosa.",
            "CN Agar (Berpendar non-biru/hijau)": "Diuji Amonia dari Acetamide; hasil positif terkonfirmasi P. aeruginosa.",
            "CN Agar (Cokelat kemerahan)": "Diuji Amonia dari Acetamide, Oksidase, dan Pendaran King''s B; ketiganya positif terkonfirmasi P. aeruginosa."
          }
        },
        {
          "mikroba": "Enterococci",
          "kriteria": {
            "Slanetz & Bartley": "Koloni berwarna merah, marun, atau merah muda (tengah/keseluruhan) sebagai koloni tipikal Enterococci.",
            "Bile Aesculin Azide": "Warna cokelat kehitaman di sekitar koloni dinyatakan reaksi positif dan dihitung sebagai Enterococci intestinal."
          }
        },
        {
          "mikroba": "Bakteri Anaerob Pereduksi Sulfit",
          "kriteria": {
            "TSCA": "Koloni berwarna hitam sebagai bakteri anaerob pereduksi sulfit pembentuk spora."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text",
          "default": "SNI 3554"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "0/250 mL"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}', 'Aktif', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-02');

UPDATE `form_templates`
SET `nama_template` = 'Uji Angka (Mikroba Spesifik) Dengan Metode Penyaringan Pada Pangan',
    `kategori` = 'Mikrobiologi',
    `komoditi` = 'pangan',
    `skema_form` = '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.06",
  "judul": "UJI ANGKA (MIKROBA SPESIFIK) DENGAN METODE PENYARINGAN PADA PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji Penyaringan & Informasi Sampel",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.06",
      "fields": [
        {
          "id": "target_ec",
          "label": "Angka Escherichia coli",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_pa",
          "label": "Angka Pseudomonas aeruginosa",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_ent",
          "label": "Angka Enterococci",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_kol",
          "label": "Angka Koliform",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_anaerob",
          "label": "Angka Bakteri Anaerob Pereduksi Sulfit Pembentuk Spora",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Sebutkan Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        }
      ]
    },
    {
      "id": "kondisi_penyaringan",
      "title": "Penyaringan Contoh, Perlakuan Khusus, Media, Inkubasi & Mikroba Baku",
      "fields": [
        {
          "id": "volume_penyaringan",
          "label": "Penyaringan Contoh",
          "type": "radio",
          "options": [
            "50 mL",
            "100 mL",
            "250 mL",
            "Lainnya"
          ],
          "default": "250 mL"
        },
        {
          "id": "volume_penyaringan_lainnya",
          "label": "Volume Penyaringan Lainnya",
          "type": "text"
        },
        {
          "id": "perlakuan_pemanasan",
          "label": "Perlakuan Khusus: Pemanasan",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "perlakuan_suhu",
          "label": "Suhu Pemanasan (°C)",
          "type": "text",
          "placeholder": "Contoh: 75 °C"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku",
          "type": "text",
          "placeholder": "Contoh: Pseudomonas aeruginosa / E. coli"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC",
          "type": "text",
          "placeholder": "Contoh: ATCC 9027"
        },
        {
          "id": "membran_default",
          "label": "Membran Penyaringan Utama",
          "type": "radio",
          "options": [
            "0,2 μm",
            "0,45 μm",
            "Lainnya"
          ],
          "default": "0,45 μm"
        },
        {
          "id": "membran_lainnya",
          "label": "Membran Lainnya (μm)",
          "type": "text"
        },
        {
          "id": "media_penyaringan",
          "label": "Media Penyaringan Utama",
          "type": "radio",
          "options": [
            "CCA",
            "PSA",
            "Slanetz & Bartley",
            "TSCA",
            "Lainnya"
          ],
          "default": "CCA"
        },
        {
          "id": "media_penyaringan_lainnya",
          "label": "Media Lainnya",
          "type": "text"
        },
        {
          "id": "suhu_penyaringan",
          "label": "Suhu Inkubasi Utama (°C)",
          "type": "radio",
          "options": [
            "36±2",
            "36±1",
            "37±1",
            "Lainnya"
          ],
          "default": "36±2"
        },
        {
          "id": "suhu_penyaringan_lainnya",
          "label": "Suhu Penyaringan Lainnya (°C)",
          "type": "text"
        },
        {
          "id": "waktu_penyaringan",
          "label": "Waktu Inkubasi Utama (Jam)",
          "type": "radio",
          "options": [
            "44±4",
            "21±3",
            "20±4",
            "Lainnya"
          ],
          "default": "44±4"
        },
        {
          "id": "waktu_penyaringan_lainnya",
          "label": "Waktu Penyaringan Lainnya (Jam)",
          "type": "text"
        },
        {
          "id": "label_warna_1",
          "label": "Header Warna Koloni 1",
          "type": "text",
          "placeholder": "Misal: Biru/Hijau atau Merah muda"
        },
        {
          "id": "label_warna_2",
          "label": "Header Warna Koloni 2",
          "type": "text",
          "placeholder": "Misal: Biru tua/Ungu"
        },
        {
          "id": "label_warna_3",
          "label": "Header Warna Koloni 3",
          "type": "text",
          "placeholder": "Misal: Cokelat kemerahan"
        },
        {
          "id": "label_warna_4",
          "label": "Header Warna Koloni 4",
          "type": "text",
          "placeholder": "Misal: Hitam / Non tipikal"
        }
      ]
    },
    {
      "id": "ulangan_n1",
      "title": "Pengamatan Penyaringan Ulangan 1 (n1) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n1",
          "label": "Tabel Penyaringan & Pengamatan Koloni n1",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n1",
          "label": "Perhitungan Ulangan n1 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n2",
      "title": "Pengamatan Penyaringan Ulangan 2 (n2) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n2",
          "label": "Tabel Penyaringan & Pengamatan Koloni n2",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n2",
          "label": "Perhitungan Ulangan n2 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n3",
      "title": "Pengamatan Penyaringan Ulangan 3 (n3) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n3",
          "label": "Tabel Penyaringan & Pengamatan Koloni n3",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n3",
          "label": "Perhitungan Ulangan n3 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n4",
      "title": "Pengamatan Penyaringan Ulangan 4 (n4) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n4",
          "label": "Tabel Penyaringan & Pengamatan Koloni n4",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n4",
          "label": "Perhitungan Ulangan n4 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "ulangan_n5",
      "title": "Pengamatan Penyaringan Ulangan 5 (n5) & Perhitungan",
      "fields": [
        {
          "id": "tabel_penyaringan_n5",
          "label": "Tabel Penyaringan & Pengamatan Koloni n5",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "pengenceran",
              "label": "Pengenceran / Kontrol",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "membran",
              "label": "Membran Penyaringan",
              "type": "select",
              "options": [
                "0,2 μm",
                "0,45 μm",
                "Lainnya",
                "-"
              ],
              "width": "105px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "select",
              "options": [
                "CCA",
                "PSA",
                "Slanetz & Bartley",
                "TSCA",
                "Lainnya",
                "-"
              ],
              "width": "125px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "w1",
              "label": "Warna Koloni 1",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w2",
              "label": "Warna Koloni 2",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w3",
              "label": "Warna Koloni 3",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "w4",
              "label": "Warna Koloni 4",
              "type": "text",
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "pengenceran": "10^0",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-1",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "10^-2",
              "membran": "0,45 μm",
              "media": "CCA",
              "suhu": "36±2",
              "waktu": "44±4",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Blanko Media",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            },
            {
              "tanggal": "",
              "pengenceran": "Kontrol Positif",
              "membran": "-",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "w1": "",
              "w2": "",
              "w3": "",
              "w4": ""
            }
          ]
        },
        {
          "id": "perhitungan_n5",
          "label": "Perhitungan Ulangan n5 (koloni / volume tersaring)",
          "type": "text",
          "placeholder": "Otomatis atau input manual (mis. 0/250 mL)"
        }
      ]
    },
    {
      "id": "konfirmasi_penyaringan",
      "title": "Konfirmasi Koloni Terduga (n1 s/d n5)",
      "fields": [
        {
          "id": "konf_kultivasi_media",
          "label": "Kultivasi/Perbanyakan",
          "type": "radio",
          "options": [
            "TSA",
            "NA",
            "Lainnya"
          ],
          "default": "TSA"
        },
        {
          "id": "konf_kultivasi_lainnya",
          "label": "Media Kultivasi Lainnya",
          "type": "text"
        },
        {
          "id": "konf_metode_konv",
          "label": "Metode Konvensional",
          "type": "checkbox",
          "default": true
        },
        {
          "id": "konf_uji_1",
          "label": "Uji Konvensional 1",
          "type": "text",
          "placeholder": "Contoh: Uji Oksidase"
        },
        {
          "id": "konf_uji_2",
          "label": "Uji Konvensional 2",
          "type": "text",
          "placeholder": "Contoh: Acetamide / King''s B / Bile Aesculin Azide"
        },
        {
          "id": "konf_metode_alt",
          "label": "Metode Alternatif",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_biokimia_chk",
          "label": "Uji Biokimia (API / VITEK)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_biokimia_predikat",
          "label": "Kontrol Positif Uji Biokimia",
          "type": "select",
          "options": [
            "1. Excellent Ident",
            "2. Very Good Ident",
            "3. Good Ident",
            "4. Acceptable Ident"
          ],
          "default": "1. Excellent Ident"
        },
        {
          "id": "konf_alt_ket",
          "label": "Keterangan Alternatif / Lainnya",
          "type": "text"
        },
        {
          "id": "tabel_konfirmasi_n",
          "label": "Tabel Konfirmasi Ulangan n1 s/d n5 (Koloni 1 s/d 10)",
          "type": "table",
          "columns": [
            {
              "id": "ulangan",
              "label": "Ulangan",
              "type": "text",
              "readonly": true,
              "width": "60px"
            },
            {
              "id": "diambil_ket",
              "label": "Diambil (koloni & pengenceran)",
              "type": "text",
              "width": "170px"
            },
            {
              "id": "kultivasi_hasil",
              "label": "Kultivasi",
              "type": "text",
              "width": "100px"
            },
            {
              "id": "konv_hasil",
              "label": "Uji Konvensional",
              "type": "text",
              "width": "125px"
            },
            {
              "id": "alt_hasil",
              "label": "Biokimia / Alt",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "k1",
              "label": "1",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k2",
              "label": "2",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k3",
              "label": "3",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k4",
              "label": "4",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k5",
              "label": "5",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k6",
              "label": "6",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k7",
              "label": "7",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k8",
              "label": "8",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k9",
              "label": "9",
              "type": "text",
              "width": "48px"
            },
            {
              "id": "k10",
              "label": "10",
              "type": "text",
              "width": "48px"
            }
          ],
          "default_rows": [
            {
              "ulangan": "n1",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n2",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n3",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n4",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            },
            {
              "ulangan": "n5",
              "diambil_ket": "",
              "kultivasi_hasil": "",
              "konv_hasil": "",
              "alt_hasil": "",
              "kontrol_positif": "",
              "k1": "",
              "k2": "",
              "k3": "",
              "k4": "",
              "k5": "",
              "k6": "",
              "k7": "",
              "k8": "",
              "k9": "",
              "k10": ""
            }
          ]
        }
      ]
    },
    {
      "id": "keterangan_penyaringan",
      "title": "Pedoman Interpretasi Koloni (Sesuai Form F.01B.06)",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Total Bakteri Koliform",
          "kriteria": {
            "CCA / Membran": "Jumlah seluruh koloni berwarna merah muda hingga merah yang negatif oksidase dan jumlah seluruh koloni berwarna biru tua hingga ungu."
          }
        },
        {
          "mikroba": "Pseudomonas aeruginosa",
          "kriteria": {
            "CN Agar (Biru/Hijau)": "Tidak diuji Amonia dari Acetamide, Produksi oksidase, dan Pendaran King''s B — langsung terkonfirmasi P. aeruginosa.",
            "CN Agar (Berpendar non-biru/hijau)": "Diuji Amonia dari Acetamide; hasil positif terkonfirmasi P. aeruginosa.",
            "CN Agar (Cokelat kemerahan)": "Diuji Amonia dari Acetamide, Oksidase, dan Pendaran King''s B; ketiganya positif terkonfirmasi P. aeruginosa."
          }
        },
        {
          "mikroba": "Enterococci",
          "kriteria": {
            "Slanetz & Bartley": "Koloni berwarna merah, marun, atau merah muda (tengah/keseluruhan) sebagai koloni tipikal Enterococci.",
            "Bile Aesculin Azide": "Warna cokelat kehitaman di sekitar koloni dinyatakan reaksi positif dan dihitung sebagai Enterococci intestinal."
          }
        },
        {
          "mikroba": "Bakteri Anaerob Pereduksi Sulfit",
          "kriteria": {
            "TSCA": "Koloni berwarna hitam sebagai bakteri anaerob pereduksi sulfit pembentuk spora."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text",
          "default": "SNI 3554"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "0/250 mL"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}',
    `status` = 'Aktif',
    `updated_at` = NOW()
WHERE `kode_template` = 'PANG-MIK-02';


-- Template: PANG-MIK-03 (Angka Paling Mungkin (APM/MPN) Metode 3 atau 5 Tabung Sediaan Pangan)
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`, `created_at`, `updated_at`)
SELECT 'PANG-MIK-03', 'Angka Paling Mungkin (APM/MPN) Metode 3 atau 5 Tabung Sediaan Pangan', 'Mikrobiologi', 'pangan', NULL, NULL, '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.07",
  "judul": "ANGKA PALING MUNGKIN (APM/MPN) METODE 3 / 5 TABUNG SEDIAAN PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter APM/MPN & Pilihan Kondisi Media (Sesuai Excel Rapih F.01B.07)",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.07",
      "fields": [
        {
          "id": "metode_jumlah_tabung",
          "label": "Jumlah Tabung Metode APM/MPN",
          "type": "radio",
          "options": [
            "3 Tabung",
            "5 Tabung"
          ],
          "default": "3 Tabung"
        },
        {
          "id": "target_ecoli",
          "label": "ESCHERICHIA COLI",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_entero",
          "label": "ENTEROBACTERIACEAE",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_koliform",
          "label": "KOLIFORM",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Sebutkan Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "tahap1_opt",
          "label": "Tahap 1 yang Dilakukan",
          "type": "radio",
          "options": [
            "Pengkayaan Selektif",
            "Penduga",
            "Lainnya"
          ],
          "default": "Penduga"
        },
        {
          "id": "media1_10ml_opt",
          "label": "Media 10 mL (10^-1)",
          "type": "radio",
          "options": [
            "10 mL LSB / MMGM Double Strength",
            "9 mL LSB / MCB Single Strength",
            "Lainnya"
          ],
          "default": "10 mL LSB / MMGM Double Strength"
        },
        {
          "id": "media1_1ml_opt",
          "label": "Media 1 mL (10^-1 / 10^-2)",
          "type": "radio",
          "options": [
            "9 mL LSB / MMGM / MCB Single Strength",
            "9 mL BPW",
            "Lainnya"
          ],
          "default": "9 mL LSB / MMGM / MCB Single Strength"
        },
        {
          "id": "suhu1_opt",
          "label": "Suhu Inkubasi Tahap 1 (°C)",
          "type": "radio",
          "options": [
            "37.0",
            "37 ± 1",
            "36 ± 1",
            "Lainnya"
          ],
          "default": "37 ± 1"
        },
        {
          "id": "waktu1_opt",
          "label": "Waktu Inkubasi Tahap 1 (Jam)",
          "type": "radio",
          "options": [
            "24-48",
            "24 ± 2",
            "Lainnya"
          ],
          "default": "24-48"
        },
        {
          "id": "tahap2_opt",
          "label": "Tahap 2 yang Dilakukan",
          "type": "radio",
          "options": [
            "Penduga",
            "Penegasan",
            "Lainnya"
          ],
          "default": "Penegasan"
        },
        {
          "id": "media2_ecb",
          "label": "Media Penegasan: ECB (44.0°C / 24-48 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media2_bglb",
          "label": "Media Penegasan: BGLB (36 ± 1°C / 22 ± 2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media2_tbx",
          "label": "Media Penegasan: TBX AGAR (44 ± 1°C / 18 ± 2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media2_vrbga",
          "label": "Media Penegasan: VRBGA (37.0°C)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_pepton",
          "label": "Konfirmasi: Pepton Water (+ Kovacs) (44.0°C / 48±2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_oksi_of",
          "label": "Konfirmasi: 1. Kertas Oksidase & 2. Glucose OF Medium (37.0°C / 24±2 jam)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel (Pengenceran Awal)",
      "fields": [
        {
          "id": "bobot_n1",
          "label": "Penimbangan/Pemipetan n1",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n2",
          "label": "Penimbangan/Pemipetan n2",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n3",
          "label": "Penimbangan/Pemipetan n3",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n4",
          "label": "Penimbangan/Pemipetan n4",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n5",
          "label": "Penimbangan/Pemipetan n5",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer Awal",
          "type": "radio",
          "options": [
            "PSS",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Awal Lainnya",
          "type": "text"
        },
        {
          "id": "seri_pengenceran",
          "label": "Pengenceran Seri Selanjutnya",
          "type": "text",
          "default": "1 dalam 9"
        },
        {
          "id": "volume_seri",
          "label": "Volume Seri Pengenceran (mL)",
          "type": "text",
          "default": "9"
        },
        {
          "id": "pelarut_seri",
          "label": "Pelarut Seri",
          "type": "radio",
          "options": [
            "PSS",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_seri_lainnya",
          "label": "Pelarut Seri Lainnya",
          "type": "text"
        },
        {
          "id": "kultur_kerja",
          "label": "Kultur Kerja / Mikroba Baku",
          "type": "text",
          "placeholder": "Contoh: Escherichia coli"
        },
        {
          "id": "kultur_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text",
          "placeholder": "Contoh: ATCC 25922"
        }
      ]
    },
    {
      "id": "pengamatan_penduga",
      "title": "Tabel Pengamatan Tahap Awal (Pengkayaan Selektif / Penduga)",
      "description": "Catat jumlah tabung positif atau kode (+/-) pada tiap pengenceran untuk n1 s/d n5.",
      "fields": [
        {
          "id": "tabel_apm_awal",
          "label": "Tahap Inokulasi Awal (10 mL 10^-1, 1 mL 10^-1, 1 mL 10^-2)",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "tahap",
              "label": "Tahapan",
              "type": "text",
              "width": "145px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "text",
              "width": "175px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "kontrol",
              "label": "Kontrol Positif",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A",
                "Keruh",
                "Jernih",
                "Gas (+)",
                "Gas (-)"
              ],
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "tahap": "Pengkayaan Selektif / Penduga",
              "volume": "10 mL (10^-1)",
              "media": "10 mL LSB / MMGM Double Strength",
              "suhu": "37.0",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penduga",
              "volume": "1 mL (10^-1)",
              "media": "9 mL LSB / MMGM / MCB Single Strength",
              "suhu": "37 ± 1",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penduga / BPW",
              "volume": "1 mL (10^-2)",
              "media": "9 mL LSB / MMGM / MCB / BPW Single Strength",
              "suhu": "36 ± 1",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_penegasan",
      "title": "Tabel Tahap Penduga / Penegasan / Perbanyakan / Konfirmasi",
      "fields": [
        {
          "id": "tabel_apm_penegasan",
          "label": "Tahap Penegasan & Konfirmasi Biokimia (ECB / BGLB / TBX / VRBGA / Pepton Water / Oksidase / Glucose OF)",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "tahap",
              "label": "Tahapan",
              "type": "text",
              "width": "145px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "text",
              "width": "175px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "kontrol",
              "label": "Kontrol Positif",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A",
                "Keruh",
                "Jernih",
                "Gas (+)",
                "Gas (-)"
              ],
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "tahap": "Penduga (ECB)",
              "volume": "1 ose",
              "media": "ECB",
              "suhu": "44.0",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penegasan (BGLB)",
              "volume": "1 ose",
              "media": "BGLB",
              "suhu": "36 ± 1",
              "waktu": "22 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penegasan (TBX Agar)",
              "volume": "1 ose",
              "media": "TBX AGAR",
              "suhu": "44 ± 1",
              "waktu": "18 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penegasan (VRBGA)",
              "volume": "1 ose",
              "media": "VRBGA",
              "suhu": "37.0",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Perbanyakan Koloni",
              "volume": "Koloni tunggal",
              "media": "TSA / NA miring",
              "suhu": "35 - 37",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Konfirmasi (E. coli)",
              "volume": "1 ose",
              "media": "Pepton Water (+ Kovacs)",
              "suhu": "44.0",
              "waktu": "48 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Konfirmasi (Enterobacteriaceae)",
              "volume": "1 ose",
              "media": "1. Kertas Oksidase; 2. Glucose OF Medium",
              "suhu": "37.0",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Konfirmasi Lainnya",
              "volume": "1 ose",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            }
          ]
        }
      ]
    },
    {
      "id": "perhitungan_apm",
      "title": "Perhitungan Jumlah Tabung Positif & Tabel Hasil APM",
      "description": "Masukkan jumlah tabung positif per porsi uji (mis. 3 - 2 - 1 atau 0 - 0 - 0); Nilai APM/g atau mL dihitung otomatis sesuai ISO 7251 / FDA BAM.",
      "fields": [
        {
          "id": "basis_porsi",
          "label": "Basis Porsi Pengenceran",
          "type": "radio",
          "options": [
            "1 / 0.1 / 0.01 (Pengenceran 10^0 - 10^-2)",
            "0.1 / 0.01 / 0.001 (Pengenceran 10^-1 - 10^-3)"
          ],
          "default": "0.1 / 0.01 / 0.001 (Pengenceran 10^-1 - 10^-3)"
        },
        {
          "id": "tabel_perhitungan_apm",
          "label": "Tabel Perhitungan APM (n1 s/d n5)",
          "type": "table",
          "columns": [
            {
              "id": "porsi_uji",
              "label": "Porsi Uji / Hasil",
              "type": "text",
              "readonly": true,
              "width": "220px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "text",
              "width": "90px"
            }
          ],
          "default_rows": [
            {
              "porsi_uji": "1 / 0.1 *) g atau mL sampel",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            },
            {
              "porsi_uji": "0.1 / 0.01 *) g atau mL sampel",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            },
            {
              "porsi_uji": "0.01 / 0.001 *) g atau mL sampel",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            },
            {
              "porsi_uji": "TABEL HASIL APM (APM / g atau mL)",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            }
          ]
        },
        {
          "id": "pustaka_tabel_acuan",
          "label": "Pustaka Tabel Acuan APM",
          "type": "text",
          "default": "ISO 7251:2005 / FDA BAM Chapter 4"
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text"
        }
      ]
    }
  ]
}', 'Aktif', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-03');

UPDATE `form_templates`
SET `nama_template` = 'Angka Paling Mungkin (APM/MPN) Metode 3 atau 5 Tabung Sediaan Pangan',
    `kategori` = 'Mikrobiologi',
    `komoditi` = 'pangan',
    `skema_form` = '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.07",
  "judul": "ANGKA PALING MUNGKIN (APM/MPN) METODE 3 / 5 TABUNG SEDIAAN PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter APM/MPN & Pilihan Kondisi Media (Sesuai Excel Rapih F.01B.07)",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.07",
      "fields": [
        {
          "id": "metode_jumlah_tabung",
          "label": "Jumlah Tabung Metode APM/MPN",
          "type": "radio",
          "options": [
            "3 Tabung",
            "5 Tabung"
          ],
          "default": "3 Tabung"
        },
        {
          "id": "target_ecoli",
          "label": "ESCHERICHIA COLI",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_entero",
          "label": "ENTEROBACTERIACEAE",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_koliform",
          "label": "KOLIFORM",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Sebutkan Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "tahap1_opt",
          "label": "Tahap 1 yang Dilakukan",
          "type": "radio",
          "options": [
            "Pengkayaan Selektif",
            "Penduga",
            "Lainnya"
          ],
          "default": "Penduga"
        },
        {
          "id": "media1_10ml_opt",
          "label": "Media 10 mL (10^-1)",
          "type": "radio",
          "options": [
            "10 mL LSB / MMGM Double Strength",
            "9 mL LSB / MCB Single Strength",
            "Lainnya"
          ],
          "default": "10 mL LSB / MMGM Double Strength"
        },
        {
          "id": "media1_1ml_opt",
          "label": "Media 1 mL (10^-1 / 10^-2)",
          "type": "radio",
          "options": [
            "9 mL LSB / MMGM / MCB Single Strength",
            "9 mL BPW",
            "Lainnya"
          ],
          "default": "9 mL LSB / MMGM / MCB Single Strength"
        },
        {
          "id": "suhu1_opt",
          "label": "Suhu Inkubasi Tahap 1 (°C)",
          "type": "radio",
          "options": [
            "37.0",
            "37 ± 1",
            "36 ± 1",
            "Lainnya"
          ],
          "default": "37 ± 1"
        },
        {
          "id": "waktu1_opt",
          "label": "Waktu Inkubasi Tahap 1 (Jam)",
          "type": "radio",
          "options": [
            "24-48",
            "24 ± 2",
            "Lainnya"
          ],
          "default": "24-48"
        },
        {
          "id": "tahap2_opt",
          "label": "Tahap 2 yang Dilakukan",
          "type": "radio",
          "options": [
            "Penduga",
            "Penegasan",
            "Lainnya"
          ],
          "default": "Penegasan"
        },
        {
          "id": "media2_ecb",
          "label": "Media Penegasan: ECB (44.0°C / 24-48 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media2_bglb",
          "label": "Media Penegasan: BGLB (36 ± 1°C / 22 ± 2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media2_tbx",
          "label": "Media Penegasan: TBX AGAR (44 ± 1°C / 18 ± 2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "media2_vrbga",
          "label": "Media Penegasan: VRBGA (37.0°C)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_pepton",
          "label": "Konfirmasi: Pepton Water (+ Kovacs) (44.0°C / 48±2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_oksi_of",
          "label": "Konfirmasi: 1. Kertas Oksidase & 2. Glucose OF Medium (37.0°C / 24±2 jam)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel (Pengenceran Awal)",
      "fields": [
        {
          "id": "bobot_n1",
          "label": "Penimbangan/Pemipetan n1",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n2",
          "label": "Penimbangan/Pemipetan n2",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n3",
          "label": "Penimbangan/Pemipetan n3",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n4",
          "label": "Penimbangan/Pemipetan n4",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n5",
          "label": "Penimbangan/Pemipetan n5",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer Awal",
          "type": "radio",
          "options": [
            "PSS",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Awal Lainnya",
          "type": "text"
        },
        {
          "id": "seri_pengenceran",
          "label": "Pengenceran Seri Selanjutnya",
          "type": "text",
          "default": "1 dalam 9"
        },
        {
          "id": "volume_seri",
          "label": "Volume Seri Pengenceran (mL)",
          "type": "text",
          "default": "9"
        },
        {
          "id": "pelarut_seri",
          "label": "Pelarut Seri",
          "type": "radio",
          "options": [
            "PSS",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_seri_lainnya",
          "label": "Pelarut Seri Lainnya",
          "type": "text"
        },
        {
          "id": "kultur_kerja",
          "label": "Kultur Kerja / Mikroba Baku",
          "type": "text",
          "placeholder": "Contoh: Escherichia coli"
        },
        {
          "id": "kultur_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text",
          "placeholder": "Contoh: ATCC 25922"
        }
      ]
    },
    {
      "id": "pengamatan_penduga",
      "title": "Tabel Pengamatan Tahap Awal (Pengkayaan Selektif / Penduga)",
      "description": "Catat jumlah tabung positif atau kode (+/-) pada tiap pengenceran untuk n1 s/d n5.",
      "fields": [
        {
          "id": "tabel_apm_awal",
          "label": "Tahap Inokulasi Awal (10 mL 10^-1, 1 mL 10^-1, 1 mL 10^-2)",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "tahap",
              "label": "Tahapan",
              "type": "text",
              "width": "145px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "text",
              "width": "175px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "kontrol",
              "label": "Kontrol Positif",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A",
                "Keruh",
                "Jernih",
                "Gas (+)",
                "Gas (-)"
              ],
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "tahap": "Pengkayaan Selektif / Penduga",
              "volume": "10 mL (10^-1)",
              "media": "10 mL LSB / MMGM Double Strength",
              "suhu": "37.0",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penduga",
              "volume": "1 mL (10^-1)",
              "media": "9 mL LSB / MMGM / MCB Single Strength",
              "suhu": "37 ± 1",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penduga / BPW",
              "volume": "1 mL (10^-2)",
              "media": "9 mL LSB / MMGM / MCB / BPW Single Strength",
              "suhu": "36 ± 1",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_penegasan",
      "title": "Tabel Tahap Penduga / Penegasan / Perbanyakan / Konfirmasi",
      "fields": [
        {
          "id": "tabel_apm_penegasan",
          "label": "Tahap Penegasan & Konfirmasi Biokimia (ECB / BGLB / TBX / VRBGA / Pepton Water / Oksidase / Glucose OF)",
          "type": "table",
          "columns": [
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "tahap",
              "label": "Tahapan",
              "type": "text",
              "width": "145px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "120px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "text",
              "width": "175px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "85px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "kontrol",
              "label": "Kontrol Positif",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A",
                "Keruh",
                "Jernih",
                "Gas (+)",
                "Gas (-)"
              ],
              "width": "95px"
            }
          ],
          "default_rows": [
            {
              "tanggal": "",
              "tahap": "Penduga (ECB)",
              "volume": "1 ose",
              "media": "ECB",
              "suhu": "44.0",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penegasan (BGLB)",
              "volume": "1 ose",
              "media": "BGLB",
              "suhu": "36 ± 1",
              "waktu": "22 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penegasan (TBX Agar)",
              "volume": "1 ose",
              "media": "TBX AGAR",
              "suhu": "44 ± 1",
              "waktu": "18 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Penegasan (VRBGA)",
              "volume": "1 ose",
              "media": "VRBGA",
              "suhu": "37.0",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Perbanyakan Koloni",
              "volume": "Koloni tunggal",
              "media": "TSA / NA miring",
              "suhu": "35 - 37",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Konfirmasi (E. coli)",
              "volume": "1 ose",
              "media": "Pepton Water (+ Kovacs)",
              "suhu": "44.0",
              "waktu": "48 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Konfirmasi (Enterobacteriaceae)",
              "volume": "1 ose",
              "media": "1. Kertas Oksidase; 2. Glucose OF Medium",
              "suhu": "37.0",
              "waktu": "24 ± 2",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tanggal": "",
              "tahap": "Konfirmasi Lainnya",
              "volume": "1 ose",
              "media": "-",
              "suhu": "-",
              "waktu": "-",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            }
          ]
        }
      ]
    },
    {
      "id": "perhitungan_apm",
      "title": "Perhitungan Jumlah Tabung Positif & Tabel Hasil APM",
      "description": "Masukkan jumlah tabung positif per porsi uji (mis. 3 - 2 - 1 atau 0 - 0 - 0); Nilai APM/g atau mL dihitung otomatis sesuai ISO 7251 / FDA BAM.",
      "fields": [
        {
          "id": "basis_porsi",
          "label": "Basis Porsi Pengenceran",
          "type": "radio",
          "options": [
            "1 / 0.1 / 0.01 (Pengenceran 10^0 - 10^-2)",
            "0.1 / 0.01 / 0.001 (Pengenceran 10^-1 - 10^-3)"
          ],
          "default": "0.1 / 0.01 / 0.001 (Pengenceran 10^-1 - 10^-3)"
        },
        {
          "id": "tabel_perhitungan_apm",
          "label": "Tabel Perhitungan APM (n1 s/d n5)",
          "type": "table",
          "columns": [
            {
              "id": "porsi_uji",
              "label": "Porsi Uji / Hasil",
              "type": "text",
              "readonly": true,
              "width": "220px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "text",
              "width": "90px"
            }
          ],
          "default_rows": [
            {
              "porsi_uji": "1 / 0.1 *) g atau mL sampel",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            },
            {
              "porsi_uji": "0.1 / 0.01 *) g atau mL sampel",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            },
            {
              "porsi_uji": "0.01 / 0.001 *) g atau mL sampel",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            },
            {
              "porsi_uji": "TABEL HASIL APM (APM / g atau mL)",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": ""
            }
          ]
        },
        {
          "id": "pustaka_tabel_acuan",
          "label": "Pustaka Tabel Acuan APM",
          "type": "text",
          "default": "ISO 7251:2005 / FDA BAM Chapter 4"
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text"
        }
      ]
    }
  ]
}',
    `status` = 'Aktif',
    `updated_at` = NOW()
WHERE `kode_template` = 'PANG-MIK-03';


-- Template: PANG-MIK-04 (Cemaran Mikroba Semi Kuantitatif (APM/MPN) 10 Tabung Pada Pangan)
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`, `created_at`, `updated_at`)
SELECT 'PANG-MIK-04', 'Cemaran Mikroba Semi Kuantitatif (APM/MPN) 10 Tabung Pada Pangan', 'Mikrobiologi', 'pangan', NULL, NULL, '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.08",
  "judul": "CEMARAN MIKROBA SEMI KUANTITATIF (APM/MPN) 10 TABUNG PADA PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter APM 10 Tabung, Kondisi Tahap & Penyiapan Sampel",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.08",
      "fields": [
        {
          "id": "target_ecoli",
          "label": "ESCHERICHIA COLI",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_koliform",
          "label": "KOLIFORM",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "volume_penyiapan",
          "label": "Penyiapan Sampel (mL)",
          "type": "text",
          "default": "100,0"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "ATCC / WDCM",
          "type": "text"
        },
        {
          "id": "media_penduga",
          "label": "Media Tahap Penduga (10 mL)",
          "type": "radio",
          "options": [
            "LSTB - DS",
            "Lainnya"
          ],
          "default": "LSTB - DS"
        },
        {
          "id": "media_penduga_lainnya",
          "label": "Media Penduga Lainnya",
          "type": "text"
        },
        {
          "id": "suhu_penduga_opt",
          "label": "Suhu Penduga (°C)",
          "type": "radio",
          "options": [
            "36 ± 1",
            "35 ± 0,5"
          ],
          "default": "36 ± 1"
        },
        {
          "id": "media_penegasan",
          "label": "Media Tahap Penegasan",
          "type": "radio",
          "options": [
            "ECB (44,5±1°C)",
            "BGLB (35±0,5°C)",
            "Lainnya"
          ],
          "default": "BGLB (35±0,5°C)"
        },
        {
          "id": "media_penegasan_lainnya",
          "label": "Media Penegasan Lainnya",
          "type": "text"
        },
        {
          "id": "media_pelengkap_opt",
          "label": "Media Pelengkap",
          "type": "radio",
          "options": [
            "LEMB Agar (36 ± 1°C / 18 - 24 jam)",
            "Lainnya"
          ],
          "default": "LEMB Agar (36 ± 1°C / 18 - 24 jam)"
        },
        {
          "id": "perbanyakan_tanggal",
          "label": "Tanggal Perbanyakan Koloni (TSA / NA miring 36±1°C, 18-24 jam)",
          "type": "date"
        },
        {
          "id": "perbanyakan_hasil",
          "label": "Pengamatan Perbanyakan Koloni (Tabung +)",
          "type": "text",
          "default": "Tumbuh koloni"
        },
        {
          "id": "konf_metode_opt",
          "label": "Metode Konfirmasi",
          "type": "radio",
          "options": [
            "Konvensional (IMViC)",
            "Lainnya"
          ],
          "default": "Konvensional (IMViC)"
        }
      ]
    },
    {
      "id": "tabel_pengamatan_10tab",
      "title": "Tabel Pengamatan 10 Tabung per Tahapan (Penduga, Penegasan, Pelengkap, Konfirmasi)",
      "description": "Tandai (+) untuk tabung positif, (-) untuk negatif, atau N/A bila tahapan tidak dilakukan.",
      "fields": [
        {
          "id": "tabel_apm_10tabung",
          "label": "Matriks Pengamatan 10 Tabung (n1 s/d n5)",
          "type": "table",
          "columns": [
            {
              "id": "tahapan",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "110px"
            },
            {
              "id": "tabung",
              "label": "Tabung",
              "type": "text",
              "readonly": true,
              "width": "60px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "text",
              "width": "165px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "kontrol",
              "label": "Kontrol Positif",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "85px"
            }
          ],
          "default_rows": [
            {
              "tahapan": "Penduga",
              "tabung": "1",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "2",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "3",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "4",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "5",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "6",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "7",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "8",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "9",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "10",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "1",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "2",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "3",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "4",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "5",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "6",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "7",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "8",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "9",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "10",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "1",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "2",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "3",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "4",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "5",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "6",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "7",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "8",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "9",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "10",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "1",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "2",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "3",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "4",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "5",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "6",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "7",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "8",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "9",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "10",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            }
          ]
        }
      ]
    },
    {
      "id": "perhitungan_apm_10",
      "title": "Perhitungan Jumlah Tabung Positif & Tabel Hasil APM / 100 mL",
      "fields": [
        {
          "id": "jml_pos_n1",
          "label": "Jumlah Tabung Positif n1",
          "type": "text"
        },
        {
          "id": "jml_pos_n2",
          "label": "Jumlah Tabung Positif n2",
          "type": "text"
        },
        {
          "id": "jml_pos_n3",
          "label": "Jumlah Tabung Positif n3",
          "type": "text"
        },
        {
          "id": "jml_pos_n4",
          "label": "Jumlah Tabung Positif n4",
          "type": "text"
        },
        {
          "id": "jml_pos_n5",
          "label": "Jumlah Tabung Positif n5",
          "type": "text"
        },
        {
          "id": "apm_100ml_n1",
          "label": "Hasil APM / 100 mL (n1)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n2",
          "label": "Hasil APM / 100 mL (n2)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n3",
          "label": "Hasil APM / 100 mL (n3)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n4",
          "label": "Hasil APM / 100 mL (n4)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n5",
          "label": "Hasil APM / 100 mL (n5)",
          "type": "text"
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text"
        }
      ]
    }
  ]
}', 'Aktif', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-04');

UPDATE `form_templates`
SET `nama_template` = 'Cemaran Mikroba Semi Kuantitatif (APM/MPN) 10 Tabung Pada Pangan',
    `kategori` = 'Mikrobiologi',
    `komoditi` = 'pangan',
    `skema_form` = '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.08",
  "judul": "CEMARAN MIKROBA SEMI KUANTITATIF (APM/MPN) 10 TABUNG PADA PANGAN",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter APM 10 Tabung, Kondisi Tahap & Penyiapan Sampel",
      "description": "Sesuai Form Resmi BPOM POM-06.02/CFM.01/SOP.01/F.01B.08",
      "fields": [
        {
          "id": "target_ecoli",
          "label": "ESCHERICHIA COLI",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_koliform",
          "label": "KOLIFORM",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "volume_penyiapan",
          "label": "Penyiapan Sampel (mL)",
          "type": "text",
          "default": "100,0"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "ATCC / WDCM",
          "type": "text"
        },
        {
          "id": "media_penduga",
          "label": "Media Tahap Penduga (10 mL)",
          "type": "radio",
          "options": [
            "LSTB - DS",
            "Lainnya"
          ],
          "default": "LSTB - DS"
        },
        {
          "id": "media_penduga_lainnya",
          "label": "Media Penduga Lainnya",
          "type": "text"
        },
        {
          "id": "suhu_penduga_opt",
          "label": "Suhu Penduga (°C)",
          "type": "radio",
          "options": [
            "36 ± 1",
            "35 ± 0,5"
          ],
          "default": "36 ± 1"
        },
        {
          "id": "media_penegasan",
          "label": "Media Tahap Penegasan",
          "type": "radio",
          "options": [
            "ECB (44,5±1°C)",
            "BGLB (35±0,5°C)",
            "Lainnya"
          ],
          "default": "BGLB (35±0,5°C)"
        },
        {
          "id": "media_penegasan_lainnya",
          "label": "Media Penegasan Lainnya",
          "type": "text"
        },
        {
          "id": "media_pelengkap_opt",
          "label": "Media Pelengkap",
          "type": "radio",
          "options": [
            "LEMB Agar (36 ± 1°C / 18 - 24 jam)",
            "Lainnya"
          ],
          "default": "LEMB Agar (36 ± 1°C / 18 - 24 jam)"
        },
        {
          "id": "perbanyakan_tanggal",
          "label": "Tanggal Perbanyakan Koloni (TSA / NA miring 36±1°C, 18-24 jam)",
          "type": "date"
        },
        {
          "id": "perbanyakan_hasil",
          "label": "Pengamatan Perbanyakan Koloni (Tabung +)",
          "type": "text",
          "default": "Tumbuh koloni"
        },
        {
          "id": "konf_metode_opt",
          "label": "Metode Konfirmasi",
          "type": "radio",
          "options": [
            "Konvensional (IMViC)",
            "Lainnya"
          ],
          "default": "Konvensional (IMViC)"
        }
      ]
    },
    {
      "id": "tabel_pengamatan_10tab",
      "title": "Tabel Pengamatan 10 Tabung per Tahapan (Penduga, Penegasan, Pelengkap, Konfirmasi)",
      "description": "Tandai (+) untuk tabung positif, (-) untuk negatif, atau N/A bila tahapan tidak dilakukan.",
      "fields": [
        {
          "id": "tabel_apm_10tabung",
          "label": "Matriks Pengamatan 10 Tabung (n1 s/d n5)",
          "type": "table",
          "columns": [
            {
              "id": "tahapan",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "110px"
            },
            {
              "id": "tabung",
              "label": "Tabung",
              "type": "text",
              "readonly": true,
              "width": "60px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "media",
              "label": "Media",
              "type": "text",
              "width": "165px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "90px"
            },
            {
              "id": "n1",
              "label": "n1",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n2",
              "label": "n2",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n3",
              "label": "n3",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n4",
              "label": "n4",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "n5",
              "label": "n5",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "75px"
            },
            {
              "id": "kontrol",
              "label": "Kontrol Positif",
              "type": "select",
              "options": [
                "",
                "(+)",
                "(-)",
                "N/A"
              ],
              "width": "85px"
            }
          ],
          "default_rows": [
            {
              "tahapan": "Penduga",
              "tabung": "1",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "2",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "3",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "4",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "5",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "6",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "7",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "8",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "9",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penduga",
              "tabung": "10",
              "tanggal": "",
              "media": "LSTB-DS",
              "suhu": "36 ± 1",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "1",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "2",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "3",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "4",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "5",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "6",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "7",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "8",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "9",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Penegasan",
              "tabung": "10",
              "tanggal": "",
              "media": "ECB / BGLB",
              "suhu": "44,5 ± 1 / 35 ± 0,5",
              "waktu": "24 - 48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "1",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "2",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "3",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "4",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "5",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "6",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "7",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "8",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "9",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Pelengkap",
              "tabung": "10",
              "tanggal": "",
              "media": "LEMB Agar",
              "suhu": "36 ± 1",
              "waktu": "18 - 24",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "1",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "2",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "3",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "4",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "5",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "6",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "7",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "8",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "9",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            },
            {
              "tahapan": "Konfirmasi",
              "tabung": "10",
              "tanggal": "",
              "media": "IMViC (Indol/MR/VP/Sitrat)",
              "suhu": "36 ± 1",
              "waktu": "24-48",
              "n1": "",
              "n2": "",
              "n3": "",
              "n4": "",
              "n5": "",
              "kontrol": ""
            }
          ]
        }
      ]
    },
    {
      "id": "perhitungan_apm_10",
      "title": "Perhitungan Jumlah Tabung Positif & Tabel Hasil APM / 100 mL",
      "fields": [
        {
          "id": "jml_pos_n1",
          "label": "Jumlah Tabung Positif n1",
          "type": "text"
        },
        {
          "id": "jml_pos_n2",
          "label": "Jumlah Tabung Positif n2",
          "type": "text"
        },
        {
          "id": "jml_pos_n3",
          "label": "Jumlah Tabung Positif n3",
          "type": "text"
        },
        {
          "id": "jml_pos_n4",
          "label": "Jumlah Tabung Positif n4",
          "type": "text"
        },
        {
          "id": "jml_pos_n5",
          "label": "Jumlah Tabung Positif n5",
          "type": "text"
        },
        {
          "id": "apm_100ml_n1",
          "label": "Hasil APM / 100 mL (n1)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n2",
          "label": "Hasil APM / 100 mL (n2)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n3",
          "label": "Hasil APM / 100 mL (n3)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n4",
          "label": "Hasil APM / 100 mL (n4)",
          "type": "text"
        },
        {
          "id": "apm_100ml_n5",
          "label": "Hasil APM / 100 mL (n5)",
          "type": "text"
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text"
        }
      ]
    }
  ]
}',
    `status` = 'Aktif',
    `updated_at` = NOW()
WHERE `kode_template` = 'PANG-MIK-04';


-- Template: PANG-MIK-05 (Cemaran Mikroba Kualitatif Sediaan Pangan (n=5))
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`, `created_at`, `updated_at`)
SELECT 'PANG-MIK-05', 'Cemaran Mikroba Kualitatif Sediaan Pangan (n=5)', 'Mikrobiologi', 'pangan', NULL, NULL, '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.10",
  "judul": "CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=5)",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji, Media & Konfirmasi (POM-06.02/CFM.01/SOP.01/F.01B.10)",
      "fields": [
        {
          "id": "target_salmonella",
          "label": "Deteksi Salmonella sp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_listeria",
          "label": "Deteksi Listeria monocytogenes",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "kit_biokimia_nama",
          "label": "Nama Kit Biokimia (bila digunakan)",
          "type": "text",
          "placeholder": "Misal: API 20E / API Listeria / VITEK"
        },
        {
          "id": "kit_biokimia_id",
          "label": "Komentar / % ID Kit Biokimia",
          "type": "text"
        },
        {
          "id": "satuan_hasil_bobot",
          "label": "Basis Penimbangan Hasil (/ .... g atau mL sampel)",
          "type": "text",
          "default": "25 g"
        },
        {
          "id": "pra_tahap_opt",
          "label": "Tahap Pra-Pengayaan / Primer",
          "type": "radio",
          "options": [
            "Pra-Pengayaan",
            "Pengayaan Primer",
            "Lainnya"
          ],
          "default": "Pengayaan Primer"
        },
        {
          "id": "pra_media_opt",
          "label": "Media Pra-Pengayaan",
          "type": "radio",
          "options": [
            "Half Fraser Broth + supp",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pengayaan_tahap_opt",
          "label": "Tahap Pengayaan / Sekunder",
          "type": "radio",
          "options": [
            "Pengayaan",
            "Pengayaan Sekunder",
            "Lainnya"
          ],
          "default": "Pengayaan"
        },
        {
          "id": "pengayaan_media_rvs",
          "label": "Media Pengayaan: 10 mL RVS / MSRV plate (41,5±1°C / 24±3 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_mkttn",
          "label": "Media Pengayaan: 10 mL MKTTn (37±1°C / 24±2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_fraser",
          "label": "Media Pengayaan: 10 mL Fraser Broth + supp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "isolasi_media_opt",
          "label": "Media Isolasi",
          "type": "radio",
          "options": [
            "BGA dan XLD (37°C / 24±3 jam)",
            "ALOA dan Palcam (37°C / 48±2 jam)",
            "Lainnya"
          ],
          "default": "BGA dan XLD (37°C / 24±3 jam)"
        },
        {
          "id": "perbanyakan_vol_opt",
          "label": "Koloni Perbanyakan",
          "type": "radio",
          "options": [
            "1 koloni terduga",
            "≤5 koloni terduga",
            "Lainnya"
          ],
          "default": "1 koloni terduga"
        },
        {
          "id": "perbanyakan_media_opt",
          "label": "Media Perbanyakan",
          "type": "radio",
          "options": [
            "TSA / NA (34-38°C / 21±3 jam)",
            "TSYEA (35-37°C / 18-24 jam)",
            "Lainnya"
          ],
          "default": "TSA / NA (34-38°C / 21±3 jam)"
        },
        {
          "id": "konf_kit_chk",
          "label": "Konfirmasi: Kit Biokimia",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_salmo_chk",
          "label": "Konfirmasi Konvensional: Salmonella spp (Gram, TSIA, UA, LDC, Serologi)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_list_chk",
          "label": "Konfirmasi Konvensional: L. monocytogenes (Gram, Xylose, Rhamnose, Hemolisis, CAMP, Katalase, Motilitas)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel & Mikroba Baku",
      "fields": [
        {
          "id": "bobot_n1",
          "label": "Penimbangan/Pemipetan n1",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n2",
          "label": "Penimbangan/Pemipetan n2",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n3",
          "label": "Penimbangan/Pemipetan n3",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n4",
          "label": "Penimbangan/Pemipetan n4",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n5",
          "label": "Penimbangan/Pemipetan n5",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Bobot/Volume",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "Half Fraser Broth",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku Kontrol Positif",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text"
        }
      ]
    },
    {
      "id": "tahapan_pengujian",
      "title": "Tanggal, Media, Suhu, Waktu Inkubasi & Kontrol Positif per Tahap",
      "description": "Catat tanggal mulai masing-masing tahap, media/pereaksi terpilih, suhu/waktu inkubasi, dan hasil Kontrol Positif.",
      "fields": [
        {
          "id": "tabel_tahapan_kondisi",
          "label": "Protokol Kondisi Tahapan Uji & Kontrol Positif",
          "type": "table",
          "columns": [
            {
              "id": "tahap",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "150px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "150px"
            },
            {
              "id": "media",
              "label": "Media / Pereaksi",
              "type": "text",
              "width": "200px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "145px"
            }
          ],
          "default_rows": [
            {
              "tahap": "Pra-Pengayaan / Pengayaan Primer",
              "tanggal": "",
              "volume": "Homogenisasi awal diinkubasi seluruhnya",
              "media": "BPW / Half Fraser Broth + supp",
              "suhu": "34 - 38 / 30 ± 1",
              "waktu": "18 ± 2 / 25 ± 1",
              "kontrol_positif": "Keruh"
            },
            {
              "tahap": "Pengayaan / Pengayaan Sekunder",
              "tanggal": "",
              "volume": "0,1 mL / 1 mL",
              "media": "RVS / MSRV plate & MKTTn / Fraser Broth + supp",
              "suhu": "41,5 ± 1 / 37 ± 1",
              "waktu": "24 ± 3 / 24 ± 2",
              "kontrol_positif": "Keruh / Kuning"
            },
            {
              "tahap": "Isolasi",
              "tanggal": "",
              "volume": "1 Ose",
              "media": "BGA dan XLD / ALOA dan Palcam",
              "suhu": "37",
              "waktu": "24 ± 3 / 48 ± 2",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Perbanyakan Koloni",
              "tanggal": "",
              "volume": "1 / ≤5 koloni terduga",
              "media": "TSA / NA / TSYEA",
              "suhu": "34 - 38 / 35 - 37",
              "waktu": "21 ± 3 / 18 - 24",
              "kontrol_positif": "Tumbuh Koloni"
            },
            {
              "tahap": "Konfirmasi",
              "tanggal": "",
              "volume": "Sesuai manual kit / 1 Ose",
              "media": "Kit Biokimia / Konvensional Salmonella spp & L. monocytogenes",
              "suhu": "sesuai masing-masing uji",
              "waktu": "sesuai masing-masing uji",
              "kontrol_positif": "Positif"
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_unit",
      "title": "Hasil Pengamatan per Unit Sampel (n1 s/d n5)",
      "description": "Isi hasil pengamatan masing-masing tahap dan Hasil Akhir (Positif/Negatif) untuk seluruh 5 unit sampel.",
      "fields": [
        {
          "id": "tabel_unit_pengamatan",
          "label": "Matriks Pengamatan Unit n1 s/d n5",
          "type": "table",
          "columns": [
            {
              "id": "unit",
              "label": "Unit",
              "type": "text",
              "readonly": true,
              "width": "55px"
            },
            {
              "id": "bobot",
              "label": "Bobot (g/mL)",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "pra_pengayaan",
              "label": "Pra-Pengayaan",
              "type": "select",
              "options": [
                "",
                "Keruh",
                "Jernih",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "100px"
            },
            {
              "id": "pengayaan",
              "label": "Pengayaan",
              "type": "select",
              "options": [
                "",
                "Positif / Keruh",
                "Negatif",
                "Kuning/Keruh",
                "Abu-abu Keruh",
                "Kehitaman",
                "N/A"
              ],
              "width": "115px"
            },
            {
              "id": "isolasi",
              "label": "Isolasi",
              "type": "select",
              "options": [
                "",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "90px"
            },
            {
              "id": "perbanyakan",
              "label": "Perbanyakan",
              "type": "select",
              "options": [
                "",
                "Tumbuh Koloni",
                "Tidak Tumbuh",
                "N/A"
              ],
              "width": "110px"
            },
            {
              "id": "konfirmasi_kit",
              "label": "Kit Biokimia (%ID)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konfirmasi_konv",
              "label": "Konvensional",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "hasil_akhir",
              "label": "HASIL AKHIR",
              "type": "select",
              "options": [
                "",
                "Negatif",
                "Positif"
              ],
              "width": "105px"
            }
          ],
          "default_rows": [
            {
              "unit": "n1",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n2",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n3",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n4",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n5",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pedoman_positif",
      "title": "Pedoman Koloni & Reaksi Positif",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Salmonella spp",
          "kriteria": {
            "XLD": "Koloni merah dengan atau tanpa bintik hitam di tengah.",
            "BGA": "Koloni transparan, tidak berwarna, atau pink atau putih keruh dengan zona merah muda hingga merah di sekelilingnya.",
            "Biokimia Konvensional": "1. Gram negatif batang; 2. TSIA slant merah butt kuning ± H2S; 3. UA tidak berubah; 4. LDC ungu keruh; 5. Serologi aglutinasi."
          }
        },
        {
          "mikroba": "Listeria monocytogenes",
          "kriteria": {
            "ALOA": "Koloni berwarna biru kehijauan dikelilingi oleh halo yang keruh.",
            "Palcam": "Koloni berwarna hitam dan dikelilingi zona berwarna abu-abu.",
            "Biokimia Konvensional": "1. Gram positif batang; 2. D-Xylose tidak berubah (-); 3. L-Rhamnose kuning (+); 4. Beta-Hemolisis zona sempit jernih; 5. CAMP (+ S. aureus); 6. Katalase (+ gas); 7. Motilitas tumbling."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "negatif/ 25 g"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}', 'Aktif', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-05');

UPDATE `form_templates`
SET `nama_template` = 'Cemaran Mikroba Kualitatif Sediaan Pangan (n=5)',
    `kategori` = 'Mikrobiologi',
    `komoditi` = 'pangan',
    `skema_form` = '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.10",
  "judul": "CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=5)",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji, Media & Konfirmasi (POM-06.02/CFM.01/SOP.01/F.01B.10)",
      "fields": [
        {
          "id": "target_salmonella",
          "label": "Deteksi Salmonella sp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_listeria",
          "label": "Deteksi Listeria monocytogenes",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "kit_biokimia_nama",
          "label": "Nama Kit Biokimia (bila digunakan)",
          "type": "text",
          "placeholder": "Misal: API 20E / API Listeria / VITEK"
        },
        {
          "id": "kit_biokimia_id",
          "label": "Komentar / % ID Kit Biokimia",
          "type": "text"
        },
        {
          "id": "satuan_hasil_bobot",
          "label": "Basis Penimbangan Hasil (/ .... g atau mL sampel)",
          "type": "text",
          "default": "25 g"
        },
        {
          "id": "pra_tahap_opt",
          "label": "Tahap Pra-Pengayaan / Primer",
          "type": "radio",
          "options": [
            "Pra-Pengayaan",
            "Pengayaan Primer",
            "Lainnya"
          ],
          "default": "Pengayaan Primer"
        },
        {
          "id": "pra_media_opt",
          "label": "Media Pra-Pengayaan",
          "type": "radio",
          "options": [
            "Half Fraser Broth + supp",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pengayaan_tahap_opt",
          "label": "Tahap Pengayaan / Sekunder",
          "type": "radio",
          "options": [
            "Pengayaan",
            "Pengayaan Sekunder",
            "Lainnya"
          ],
          "default": "Pengayaan"
        },
        {
          "id": "pengayaan_media_rvs",
          "label": "Media Pengayaan: 10 mL RVS / MSRV plate (41,5±1°C / 24±3 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_mkttn",
          "label": "Media Pengayaan: 10 mL MKTTn (37±1°C / 24±2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_fraser",
          "label": "Media Pengayaan: 10 mL Fraser Broth + supp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "isolasi_media_opt",
          "label": "Media Isolasi",
          "type": "radio",
          "options": [
            "BGA dan XLD (37°C / 24±3 jam)",
            "ALOA dan Palcam (37°C / 48±2 jam)",
            "Lainnya"
          ],
          "default": "BGA dan XLD (37°C / 24±3 jam)"
        },
        {
          "id": "perbanyakan_vol_opt",
          "label": "Koloni Perbanyakan",
          "type": "radio",
          "options": [
            "1 koloni terduga",
            "≤5 koloni terduga",
            "Lainnya"
          ],
          "default": "1 koloni terduga"
        },
        {
          "id": "perbanyakan_media_opt",
          "label": "Media Perbanyakan",
          "type": "radio",
          "options": [
            "TSA / NA (34-38°C / 21±3 jam)",
            "TSYEA (35-37°C / 18-24 jam)",
            "Lainnya"
          ],
          "default": "TSA / NA (34-38°C / 21±3 jam)"
        },
        {
          "id": "konf_kit_chk",
          "label": "Konfirmasi: Kit Biokimia",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_salmo_chk",
          "label": "Konfirmasi Konvensional: Salmonella spp (Gram, TSIA, UA, LDC, Serologi)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_list_chk",
          "label": "Konfirmasi Konvensional: L. monocytogenes (Gram, Xylose, Rhamnose, Hemolisis, CAMP, Katalase, Motilitas)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel & Mikroba Baku",
      "fields": [
        {
          "id": "bobot_n1",
          "label": "Penimbangan/Pemipetan n1",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n2",
          "label": "Penimbangan/Pemipetan n2",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n3",
          "label": "Penimbangan/Pemipetan n3",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n4",
          "label": "Penimbangan/Pemipetan n4",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "bobot_n5",
          "label": "Penimbangan/Pemipetan n5",
          "type": "text",
          "default": "25,0"
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Bobot/Volume",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "Half Fraser Broth",
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku Kontrol Positif",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text"
        }
      ]
    },
    {
      "id": "tahapan_pengujian",
      "title": "Tanggal, Media, Suhu, Waktu Inkubasi & Kontrol Positif per Tahap",
      "description": "Catat tanggal mulai masing-masing tahap, media/pereaksi terpilih, suhu/waktu inkubasi, dan hasil Kontrol Positif.",
      "fields": [
        {
          "id": "tabel_tahapan_kondisi",
          "label": "Protokol Kondisi Tahapan Uji & Kontrol Positif",
          "type": "table",
          "columns": [
            {
              "id": "tahap",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "150px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "150px"
            },
            {
              "id": "media",
              "label": "Media / Pereaksi",
              "type": "text",
              "width": "200px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "145px"
            }
          ],
          "default_rows": [
            {
              "tahap": "Pra-Pengayaan / Pengayaan Primer",
              "tanggal": "",
              "volume": "Homogenisasi awal diinkubasi seluruhnya",
              "media": "BPW / Half Fraser Broth + supp",
              "suhu": "34 - 38 / 30 ± 1",
              "waktu": "18 ± 2 / 25 ± 1",
              "kontrol_positif": "Keruh"
            },
            {
              "tahap": "Pengayaan / Pengayaan Sekunder",
              "tanggal": "",
              "volume": "0,1 mL / 1 mL",
              "media": "RVS / MSRV plate & MKTTn / Fraser Broth + supp",
              "suhu": "41,5 ± 1 / 37 ± 1",
              "waktu": "24 ± 3 / 24 ± 2",
              "kontrol_positif": "Keruh / Kuning"
            },
            {
              "tahap": "Isolasi",
              "tanggal": "",
              "volume": "1 Ose",
              "media": "BGA dan XLD / ALOA dan Palcam",
              "suhu": "37",
              "waktu": "24 ± 3 / 48 ± 2",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Perbanyakan Koloni",
              "tanggal": "",
              "volume": "1 / ≤5 koloni terduga",
              "media": "TSA / NA / TSYEA",
              "suhu": "34 - 38 / 35 - 37",
              "waktu": "21 ± 3 / 18 - 24",
              "kontrol_positif": "Tumbuh Koloni"
            },
            {
              "tahap": "Konfirmasi",
              "tanggal": "",
              "volume": "Sesuai manual kit / 1 Ose",
              "media": "Kit Biokimia / Konvensional Salmonella spp & L. monocytogenes",
              "suhu": "sesuai masing-masing uji",
              "waktu": "sesuai masing-masing uji",
              "kontrol_positif": "Positif"
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_unit",
      "title": "Hasil Pengamatan per Unit Sampel (n1 s/d n5)",
      "description": "Isi hasil pengamatan masing-masing tahap dan Hasil Akhir (Positif/Negatif) untuk seluruh 5 unit sampel.",
      "fields": [
        {
          "id": "tabel_unit_pengamatan",
          "label": "Matriks Pengamatan Unit n1 s/d n5",
          "type": "table",
          "columns": [
            {
              "id": "unit",
              "label": "Unit",
              "type": "text",
              "readonly": true,
              "width": "55px"
            },
            {
              "id": "bobot",
              "label": "Bobot (g/mL)",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "pra_pengayaan",
              "label": "Pra-Pengayaan",
              "type": "select",
              "options": [
                "",
                "Keruh",
                "Jernih",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "100px"
            },
            {
              "id": "pengayaan",
              "label": "Pengayaan",
              "type": "select",
              "options": [
                "",
                "Positif / Keruh",
                "Negatif",
                "Kuning/Keruh",
                "Abu-abu Keruh",
                "Kehitaman",
                "N/A"
              ],
              "width": "115px"
            },
            {
              "id": "isolasi",
              "label": "Isolasi",
              "type": "select",
              "options": [
                "",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "90px"
            },
            {
              "id": "perbanyakan",
              "label": "Perbanyakan",
              "type": "select",
              "options": [
                "",
                "Tumbuh Koloni",
                "Tidak Tumbuh",
                "N/A"
              ],
              "width": "110px"
            },
            {
              "id": "konfirmasi_kit",
              "label": "Kit Biokimia (%ID)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konfirmasi_konv",
              "label": "Konvensional",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "hasil_akhir",
              "label": "HASIL AKHIR",
              "type": "select",
              "options": [
                "",
                "Negatif",
                "Positif"
              ],
              "width": "105px"
            }
          ],
          "default_rows": [
            {
              "unit": "n1",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n2",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n3",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n4",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n5",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pedoman_positif",
      "title": "Pedoman Koloni & Reaksi Positif",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Salmonella spp",
          "kriteria": {
            "XLD": "Koloni merah dengan atau tanpa bintik hitam di tengah.",
            "BGA": "Koloni transparan, tidak berwarna, atau pink atau putih keruh dengan zona merah muda hingga merah di sekelilingnya.",
            "Biokimia Konvensional": "1. Gram negatif batang; 2. TSIA slant merah butt kuning ± H2S; 3. UA tidak berubah; 4. LDC ungu keruh; 5. Serologi aglutinasi."
          }
        },
        {
          "mikroba": "Listeria monocytogenes",
          "kriteria": {
            "ALOA": "Koloni berwarna biru kehijauan dikelilingi oleh halo yang keruh.",
            "Palcam": "Koloni berwarna hitam dan dikelilingi zona berwarna abu-abu.",
            "Biokimia Konvensional": "1. Gram positif batang; 2. D-Xylose tidak berubah (-); 3. L-Rhamnose kuning (+); 4. Beta-Hemolisis zona sempit jernih; 5. CAMP (+ S. aureus); 6. Katalase (+ gas); 7. Motilitas tumbling."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "5"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "negatif/ 25 g"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}',
    `status` = 'Aktif',
    `updated_at` = NOW()
WHERE `kode_template` = 'PANG-MIK-05';


-- Template: PANG-MIK-06 (Cemaran Mikroba Kualitatif Sediaan Pangan (n=10))
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`, `created_at`, `updated_at`)
SELECT 'PANG-MIK-06', 'Cemaran Mikroba Kualitatif Sediaan Pangan (n=10)', 'Mikrobiologi', 'pangan', NULL, NULL, '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.11",
  "judul": "CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=10)",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji, Media & Konfirmasi (POM-06.02/CFM.01/SOP.01/F.01B.11)",
      "fields": [
        {
          "id": "target_entero",
          "label": "Deteksi Enterobacteriaceae",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_salmonella",
          "label": "Deteksi Salmonella sp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "kit_biokimia_nama",
          "label": "Nama Kit Biokimia (bila digunakan)",
          "type": "text",
          "placeholder": "Misal: API 20E / API Listeria / VITEK"
        },
        {
          "id": "kit_biokimia_id",
          "label": "Komentar / % ID Kit Biokimia",
          "type": "text"
        },
        {
          "id": "satuan_hasil_bobot",
          "label": "Basis Penimbangan Hasil (/ .... g atau mL sampel)",
          "type": "text",
          "default": "25 g"
        },
        {
          "id": "pra_media_opt",
          "label": "Media Pra Pengayaan",
          "type": "radio",
          "options": [
            "BPW (37.0°C / 18±2 jam)",
            "Lainnya"
          ],
          "default": "BPW (37.0°C / 18±2 jam)"
        },
        {
          "id": "pengayaan_media_rvs",
          "label": "Media Pengayaan: 10 mL RVS / MSRV (41,5±1°C / 24±3 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_mkttn",
          "label": "Media Pengayaan: 10 mL MKTTn (37±1°C)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "isolasi_media_opt",
          "label": "Media Isolasi",
          "type": "radio",
          "options": [
            "VRBGA (37.0°C / 24±2 jam)",
            "BGA dan XLD",
            "Lainnya"
          ],
          "default": "VRBGA (37.0°C / 24±2 jam)"
        },
        {
          "id": "perbanyakan_media_opt",
          "label": "Media Perbanyakan Koloni",
          "type": "radio",
          "options": [
            "TSA / NA (35-37°C / 18-24 jam)",
            "Lainnya"
          ],
          "default": "TSA / NA (35-37°C / 18-24 jam)"
        },
        {
          "id": "konf_kit_chk",
          "label": "Konfirmasi: Biokimia Kit",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_entero_chk",
          "label": "Konfirmasi Konvensional: Enterobacteriaceae (1. Fermentasi Glucose OF + mineral oil; 2. Uji Oksidase kertas sitokrom)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_salmo_chk",
          "label": "Konfirmasi Konvensional: Salmonella spp. (Gram, TSIA, Urea Agar, LDC, Serologi)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel & Mikroba Baku",
      "fields": [
        {
          "id": "bobot_per_unit",
          "label": "Penimbangan/Pemipetan Standar tiap Unit (n1..n10)",
          "type": "text",
          "default": "25,0 (atau 10,0 g)"
        },
        {
          "id": "bobot_daftar_custom",
          "label": "Detail Bobot per Unit (jika berbeda-beda untuk n1..n10)",
          "type": "text",
          "placeholder": "Kosongkan jika sama semua..."
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Bobot/Volume",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku Kontrol Positif",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text"
        }
      ]
    },
    {
      "id": "tahapan_pengujian",
      "title": "Tanggal, Media, Suhu, Waktu Inkubasi & Kontrol Positif per Tahap",
      "description": "Catat tanggal mulai masing-masing tahap, media/pereaksi terpilih, suhu/waktu inkubasi, dan hasil Kontrol Positif.",
      "fields": [
        {
          "id": "tabel_tahapan_kondisi",
          "label": "Protokol Kondisi Tahapan Uji & Kontrol Positif",
          "type": "table",
          "columns": [
            {
              "id": "tahap",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "150px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "150px"
            },
            {
              "id": "media",
              "label": "Media / Pereaksi",
              "type": "text",
              "width": "200px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "145px"
            }
          ],
          "default_rows": [
            {
              "tahap": "Pra Pengayaan",
              "tanggal": "",
              "volume": "Homogenisasi awal diinkubasi seluruhnya",
              "media": "BPW",
              "suhu": "37.0",
              "waktu": "18 ± 2",
              "kontrol_positif": "Keruh"
            },
            {
              "tahap": "Pengayaan",
              "tanggal": "",
              "volume": "0,1 mL / 1 mL",
              "media": "RVS / MSRV* & MKTTn",
              "suhu": "41,5 ± 1 / 37 ± 1",
              "waktu": "24 ± 3",
              "kontrol_positif": "Keruh / Kuning"
            },
            {
              "tahap": "Isolasi",
              "tanggal": "",
              "volume": "1 Ose",
              "media": "VRBGA / BGA dan XLD",
              "suhu": "37.0",
              "waktu": "24 ± 2",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Perbanyakan Koloni",
              "tanggal": "",
              "volume": "1 Koloni terduga",
              "media": "TSA / NA *)",
              "suhu": "35 - 37",
              "waktu": "18 - 24",
              "kontrol_positif": "Tumbuh koloni"
            },
            {
              "tahap": "Konfirmasi",
              "tanggal": "",
              "volume": "Sesuai manual kit / 1 Ose",
              "media": "Enterobacteriaceae (Glucose OF, Oksidase) / Salmonella (Gram, TSIA, UA, LDC, Serologi)",
              "suhu": "sesuai masing-masing uji",
              "waktu": "sesuai masing-masing uji",
              "kontrol_positif": "Positif"
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_unit",
      "title": "Hasil Pengamatan per Unit Sampel (n1 s/d n10)",
      "description": "Isi hasil pengamatan masing-masing tahap dan Hasil Akhir (Positif/Negatif) untuk seluruh 10 unit sampel.",
      "fields": [
        {
          "id": "tabel_unit_pengamatan",
          "label": "Matriks Pengamatan Unit n1 s/d n10",
          "type": "table",
          "columns": [
            {
              "id": "unit",
              "label": "Unit",
              "type": "text",
              "readonly": true,
              "width": "55px"
            },
            {
              "id": "bobot",
              "label": "Bobot (g/mL)",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "pra_pengayaan",
              "label": "Pra-Pengayaan",
              "type": "select",
              "options": [
                "",
                "Keruh",
                "Jernih",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "100px"
            },
            {
              "id": "pengayaan",
              "label": "Pengayaan",
              "type": "select",
              "options": [
                "",
                "Positif / Keruh",
                "Negatif",
                "Kuning/Keruh",
                "Abu-abu Keruh",
                "Kehitaman",
                "N/A"
              ],
              "width": "115px"
            },
            {
              "id": "isolasi",
              "label": "Isolasi",
              "type": "select",
              "options": [
                "",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "90px"
            },
            {
              "id": "perbanyakan",
              "label": "Perbanyakan",
              "type": "select",
              "options": [
                "",
                "Tumbuh Koloni",
                "Tidak Tumbuh",
                "N/A"
              ],
              "width": "110px"
            },
            {
              "id": "konfirmasi_kit",
              "label": "Kit Biokimia (%ID)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konfirmasi_konv",
              "label": "Konvensional",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "hasil_akhir",
              "label": "HASIL AKHIR",
              "type": "select",
              "options": [
                "",
                "Negatif",
                "Positif"
              ],
              "width": "105px"
            }
          ],
          "default_rows": [
            {
              "unit": "n1",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n2",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n3",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n4",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n5",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n6",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n7",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n8",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n9",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n10",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pedoman_positif",
      "title": "Pedoman Koloni & Reaksi Positif",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Salmonella spp",
          "kriteria": {
            "XLD": "Koloni merah dengan atau tanpa bintik hitam di tengah.",
            "BGA": "Koloni transparan, tidak berwarna, atau pink atau putih keruh dengan zona merah muda hingga merah di sekelilingnya."
          }
        },
        {
          "mikroba": "Enterobacteriaceae",
          "kriteria": {
            "VRBGA": "Koloni berwarna merah sampai ungu, diameter 0,5 mm atau lebih besar, dengan atau tanpa zona presipitasi.",
            "Biokimia Konvensional": "1. Media Glucose OF berubah menjadi kuning; 2. Tidak terbentuk warna ungu dgn cepat 5-10 detik pada kertas sitokrom oksidase."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "10"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "negatif/ 25 g"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}', 'Aktif', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-06');

UPDATE `form_templates`
SET `nama_template` = 'Cemaran Mikroba Kualitatif Sediaan Pangan (n=10)',
    `kategori` = 'Mikrobiologi',
    `komoditi` = 'pangan',
    `skema_form` = '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.11",
  "judul": "CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=10)",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji, Media & Konfirmasi (POM-06.02/CFM.01/SOP.01/F.01B.11)",
      "fields": [
        {
          "id": "target_entero",
          "label": "Deteksi Enterobacteriaceae",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_salmonella",
          "label": "Deteksi Salmonella sp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "kit_biokimia_nama",
          "label": "Nama Kit Biokimia (bila digunakan)",
          "type": "text",
          "placeholder": "Misal: API 20E / API Listeria / VITEK"
        },
        {
          "id": "kit_biokimia_id",
          "label": "Komentar / % ID Kit Biokimia",
          "type": "text"
        },
        {
          "id": "satuan_hasil_bobot",
          "label": "Basis Penimbangan Hasil (/ .... g atau mL sampel)",
          "type": "text",
          "default": "25 g"
        },
        {
          "id": "pra_media_opt",
          "label": "Media Pra Pengayaan",
          "type": "radio",
          "options": [
            "BPW (37.0°C / 18±2 jam)",
            "Lainnya"
          ],
          "default": "BPW (37.0°C / 18±2 jam)"
        },
        {
          "id": "pengayaan_media_rvs",
          "label": "Media Pengayaan: 10 mL RVS / MSRV (41,5±1°C / 24±3 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_mkttn",
          "label": "Media Pengayaan: 10 mL MKTTn (37±1°C)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "isolasi_media_opt",
          "label": "Media Isolasi",
          "type": "radio",
          "options": [
            "VRBGA (37.0°C / 24±2 jam)",
            "BGA dan XLD",
            "Lainnya"
          ],
          "default": "VRBGA (37.0°C / 24±2 jam)"
        },
        {
          "id": "perbanyakan_media_opt",
          "label": "Media Perbanyakan Koloni",
          "type": "radio",
          "options": [
            "TSA / NA (35-37°C / 18-24 jam)",
            "Lainnya"
          ],
          "default": "TSA / NA (35-37°C / 18-24 jam)"
        },
        {
          "id": "konf_kit_chk",
          "label": "Konfirmasi: Biokimia Kit",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_entero_chk",
          "label": "Konfirmasi Konvensional: Enterobacteriaceae (1. Fermentasi Glucose OF + mineral oil; 2. Uji Oksidase kertas sitokrom)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_salmo_chk",
          "label": "Konfirmasi Konvensional: Salmonella spp. (Gram, TSIA, Urea Agar, LDC, Serologi)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel & Mikroba Baku",
      "fields": [
        {
          "id": "bobot_per_unit",
          "label": "Penimbangan/Pemipetan Standar tiap Unit (n1..n10)",
          "type": "text",
          "default": "25,0 (atau 10,0 g)"
        },
        {
          "id": "bobot_daftar_custom",
          "label": "Detail Bobot per Unit (jika berbeda-beda untuk n1..n10)",
          "type": "text",
          "placeholder": "Kosongkan jika sama semua..."
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Bobot/Volume",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku Kontrol Positif",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text"
        }
      ]
    },
    {
      "id": "tahapan_pengujian",
      "title": "Tanggal, Media, Suhu, Waktu Inkubasi & Kontrol Positif per Tahap",
      "description": "Catat tanggal mulai masing-masing tahap, media/pereaksi terpilih, suhu/waktu inkubasi, dan hasil Kontrol Positif.",
      "fields": [
        {
          "id": "tabel_tahapan_kondisi",
          "label": "Protokol Kondisi Tahapan Uji & Kontrol Positif",
          "type": "table",
          "columns": [
            {
              "id": "tahap",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "150px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "150px"
            },
            {
              "id": "media",
              "label": "Media / Pereaksi",
              "type": "text",
              "width": "200px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "145px"
            }
          ],
          "default_rows": [
            {
              "tahap": "Pra Pengayaan",
              "tanggal": "",
              "volume": "Homogenisasi awal diinkubasi seluruhnya",
              "media": "BPW",
              "suhu": "37.0",
              "waktu": "18 ± 2",
              "kontrol_positif": "Keruh"
            },
            {
              "tahap": "Pengayaan",
              "tanggal": "",
              "volume": "0,1 mL / 1 mL",
              "media": "RVS / MSRV* & MKTTn",
              "suhu": "41,5 ± 1 / 37 ± 1",
              "waktu": "24 ± 3",
              "kontrol_positif": "Keruh / Kuning"
            },
            {
              "tahap": "Isolasi",
              "tanggal": "",
              "volume": "1 Ose",
              "media": "VRBGA / BGA dan XLD",
              "suhu": "37.0",
              "waktu": "24 ± 2",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Perbanyakan Koloni",
              "tanggal": "",
              "volume": "1 Koloni terduga",
              "media": "TSA / NA *)",
              "suhu": "35 - 37",
              "waktu": "18 - 24",
              "kontrol_positif": "Tumbuh koloni"
            },
            {
              "tahap": "Konfirmasi",
              "tanggal": "",
              "volume": "Sesuai manual kit / 1 Ose",
              "media": "Enterobacteriaceae (Glucose OF, Oksidase) / Salmonella (Gram, TSIA, UA, LDC, Serologi)",
              "suhu": "sesuai masing-masing uji",
              "waktu": "sesuai masing-masing uji",
              "kontrol_positif": "Positif"
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_unit",
      "title": "Hasil Pengamatan per Unit Sampel (n1 s/d n10)",
      "description": "Isi hasil pengamatan masing-masing tahap dan Hasil Akhir (Positif/Negatif) untuk seluruh 10 unit sampel.",
      "fields": [
        {
          "id": "tabel_unit_pengamatan",
          "label": "Matriks Pengamatan Unit n1 s/d n10",
          "type": "table",
          "columns": [
            {
              "id": "unit",
              "label": "Unit",
              "type": "text",
              "readonly": true,
              "width": "55px"
            },
            {
              "id": "bobot",
              "label": "Bobot (g/mL)",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "pra_pengayaan",
              "label": "Pra-Pengayaan",
              "type": "select",
              "options": [
                "",
                "Keruh",
                "Jernih",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "100px"
            },
            {
              "id": "pengayaan",
              "label": "Pengayaan",
              "type": "select",
              "options": [
                "",
                "Positif / Keruh",
                "Negatif",
                "Kuning/Keruh",
                "Abu-abu Keruh",
                "Kehitaman",
                "N/A"
              ],
              "width": "115px"
            },
            {
              "id": "isolasi",
              "label": "Isolasi",
              "type": "select",
              "options": [
                "",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "90px"
            },
            {
              "id": "perbanyakan",
              "label": "Perbanyakan",
              "type": "select",
              "options": [
                "",
                "Tumbuh Koloni",
                "Tidak Tumbuh",
                "N/A"
              ],
              "width": "110px"
            },
            {
              "id": "konfirmasi_kit",
              "label": "Kit Biokimia (%ID)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konfirmasi_konv",
              "label": "Konvensional",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "hasil_akhir",
              "label": "HASIL AKHIR",
              "type": "select",
              "options": [
                "",
                "Negatif",
                "Positif"
              ],
              "width": "105px"
            }
          ],
          "default_rows": [
            {
              "unit": "n1",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n2",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n3",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n4",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n5",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n6",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n7",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n8",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n9",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n10",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pedoman_positif",
      "title": "Pedoman Koloni & Reaksi Positif",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Salmonella spp",
          "kriteria": {
            "XLD": "Koloni merah dengan atau tanpa bintik hitam di tengah.",
            "BGA": "Koloni transparan, tidak berwarna, atau pink atau putih keruh dengan zona merah muda hingga merah di sekelilingnya."
          }
        },
        {
          "mikroba": "Enterobacteriaceae",
          "kriteria": {
            "VRBGA": "Koloni berwarna merah sampai ungu, diameter 0,5 mm atau lebih besar, dengan atau tanpa zona presipitasi.",
            "Biokimia Konvensional": "1. Media Glucose OF berubah menjadi kuning; 2. Tidak terbentuk warna ungu dgn cepat 5-10 detik pada kertas sitokrom oksidase."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "10"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "negatif/ 25 g"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}',
    `status` = 'Aktif',
    `updated_at` = NOW()
WHERE `kode_template` = 'PANG-MIK-06';


-- Template: PANG-MIK-07 (Cemaran Mikroba Kualitatif Sediaan Pangan (n=30))
INSERT INTO `form_templates` (`kode_template`, `nama_template`, `kategori`, `komoditi`, `method_id`, `parameter_id`, `skema_form`, `status`, `created_at`, `updated_at`)
SELECT 'PANG-MIK-07', 'Cemaran Mikroba Kualitatif Sediaan Pangan (n=30)', 'Mikrobiologi', 'pangan', NULL, NULL, '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.12",
  "judul": "CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=30)",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji, Media & Konfirmasi (POM-06.02/CFM.01/SOP.01/F.01B.12)",
      "fields": [
        {
          "id": "target_cronobacter",
          "label": "Deteksi Cronobacter sakazakii",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_salmonella",
          "label": "Deteksi Salmonella sp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "kit_biokimia_nama",
          "label": "Nama Kit Biokimia (bila digunakan)",
          "type": "text",
          "placeholder": "Misal: API 20E / API Listeria / VITEK"
        },
        {
          "id": "kit_biokimia_id",
          "label": "Komentar / % ID Kit Biokimia",
          "type": "text"
        },
        {
          "id": "satuan_hasil_bobot",
          "label": "Basis Penimbangan Hasil (/ .... g atau mL sampel)",
          "type": "text",
          "default": "10 g"
        },
        {
          "id": "pra_media_opt",
          "label": "Media Pra Pengayaan",
          "type": "radio",
          "options": [
            "BPW (37.0 / 34-38°C / 18±2 jam)",
            "Lainnya"
          ],
          "default": "BPW (37.0 / 34-38°C / 18±2 jam)"
        },
        {
          "id": "pengayaan_media_rvs",
          "label": "Media Pengayaan: 10 mL RVS / MSRV (41,5±1°C / 24±3 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_mkttn",
          "label": "Media Pengayaan: 10 mL MKTTn (37±1°C / 24±2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_csb",
          "label": "Media Pengayaan: 10 mL CSB",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "isolasi_media_opt",
          "label": "Media Isolasi",
          "type": "radio",
          "options": [
            "CCIA (37.0°C / 24±2 jam)",
            "BGA dan XLD (34-38°C / 21±3 jam)",
            "Lainnya"
          ],
          "default": "CCIA (37.0°C / 24±2 jam)"
        },
        {
          "id": "perbanyakan_vol_opt",
          "label": "Koloni Perbanyakan",
          "type": "radio",
          "options": [
            "1 Koloni terduga",
            "≤ 5 koloni terduga",
            "Lainnya"
          ],
          "default": "1 Koloni terduga"
        },
        {
          "id": "perbanyakan_media_opt",
          "label": "Media Perbanyakan Koloni",
          "type": "radio",
          "options": [
            "TSA / NA (35-37°C / 18-24 jam)",
            "Lainnya"
          ],
          "default": "TSA / NA (35-37°C / 18-24 jam)"
        },
        {
          "id": "konf_kit_chk",
          "label": "Konfirmasi: Biokimia Kit",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_crono_chk",
          "label": "Konfirmasi Konvensional: C. sakazakii (Oksidase, PNP α-D-glucopyranoside, LDC, L-ornithine, Arabitol/Sorbitol/Sucrose)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_salmo_chk",
          "label": "Konfirmasi Konvensional: Salmonella sp (Gram, TSIA, Urea Agar, LDC, Serologi)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel & Mikroba Baku",
      "fields": [
        {
          "id": "bobot_per_unit",
          "label": "Penimbangan/Pemipetan Standar tiap Unit (n1..n30)",
          "type": "text",
          "default": "25,0 (atau 10,0 g)"
        },
        {
          "id": "bobot_daftar_custom",
          "label": "Detail Bobot per Unit (jika berbeda-beda untuk n1..n30)",
          "type": "text",
          "placeholder": "Kosongkan jika sama semua..."
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Bobot/Volume",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku Kontrol Positif",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text"
        }
      ]
    },
    {
      "id": "tahapan_pengujian",
      "title": "Tanggal, Media, Suhu, Waktu Inkubasi & Kontrol Positif per Tahap",
      "description": "Catat tanggal mulai masing-masing tahap, media/pereaksi terpilih, suhu/waktu inkubasi, dan hasil Kontrol Positif.",
      "fields": [
        {
          "id": "tabel_tahapan_kondisi",
          "label": "Protokol Kondisi Tahapan Uji & Kontrol Positif",
          "type": "table",
          "columns": [
            {
              "id": "tahap",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "150px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "150px"
            },
            {
              "id": "media",
              "label": "Media / Pereaksi",
              "type": "text",
              "width": "200px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "145px"
            }
          ],
          "default_rows": [
            {
              "tahap": "Pra Pengayaan",
              "tanggal": "",
              "volume": "Homogenisasi awal diinkubasi seluruhnya",
              "media": "BPW",
              "suhu": "37.0 / 34 - 38",
              "waktu": "18 ± 2",
              "kontrol_positif": "Keruh"
            },
            {
              "tahap": "Pengayaan",
              "tanggal": "",
              "volume": "0,1 mL / 1 mL / 10 mL",
              "media": "RVS / MSRV*, MKTTn, CSB",
              "suhu": "41,5 ± 1 / 37 ± 1",
              "waktu": "24 ± 3 / 24 ± 2",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Isolasi",
              "tanggal": "",
              "volume": "1 Ose",
              "media": "CCIA / BGA dan XLD",
              "suhu": "37.0 / 34 - 38",
              "waktu": "24 ± 2 / 21 ± 3",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Perbanyakan Koloni",
              "tanggal": "",
              "volume": "1 / ≤ 5 koloni terduga",
              "media": "TSA / NA *)",
              "suhu": "35 - 37",
              "waktu": "18 - 24",
              "kontrol_positif": "Tumbuh koloni"
            },
            {
              "tahap": "Konfirmasi",
              "tanggal": "",
              "volume": "Sesuai manual kit / 1 Ose",
              "media": "C. sakazakii / Salmonella sp",
              "suhu": "sesuai masing-masing uji",
              "waktu": "sesuai masing-masing uji",
              "kontrol_positif": "Positif"
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_unit",
      "title": "Hasil Pengamatan per Unit Sampel (n1 s/d n30)",
      "description": "Isi hasil pengamatan masing-masing tahap dan Hasil Akhir (Positif/Negatif) untuk seluruh 30 unit sampel.",
      "fields": [
        {
          "id": "tabel_unit_pengamatan",
          "label": "Matriks Pengamatan Unit n1 s/d n30",
          "type": "table",
          "columns": [
            {
              "id": "unit",
              "label": "Unit",
              "type": "text",
              "readonly": true,
              "width": "55px"
            },
            {
              "id": "bobot",
              "label": "Bobot (g/mL)",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "pra_pengayaan",
              "label": "Pra-Pengayaan",
              "type": "select",
              "options": [
                "",
                "Keruh",
                "Jernih",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "100px"
            },
            {
              "id": "pengayaan",
              "label": "Pengayaan",
              "type": "select",
              "options": [
                "",
                "Positif / Keruh",
                "Negatif",
                "Kuning/Keruh",
                "Abu-abu Keruh",
                "Kehitaman",
                "N/A"
              ],
              "width": "115px"
            },
            {
              "id": "isolasi",
              "label": "Isolasi",
              "type": "select",
              "options": [
                "",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "90px"
            },
            {
              "id": "perbanyakan",
              "label": "Perbanyakan",
              "type": "select",
              "options": [
                "",
                "Tumbuh Koloni",
                "Tidak Tumbuh",
                "N/A"
              ],
              "width": "110px"
            },
            {
              "id": "konfirmasi_kit",
              "label": "Kit Biokimia (%ID)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konfirmasi_konv",
              "label": "Konvensional",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "hasil_akhir",
              "label": "HASIL AKHIR",
              "type": "select",
              "options": [
                "",
                "Negatif",
                "Positif"
              ],
              "width": "105px"
            }
          ],
          "default_rows": [
            {
              "unit": "n1",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n2",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n3",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n4",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n5",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n6",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n7",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n8",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n9",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n10",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n11",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n12",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n13",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n14",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n15",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n16",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n17",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n18",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n19",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n20",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n21",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n22",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n23",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n24",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n25",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n26",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n27",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n28",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n29",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n30",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pedoman_positif",
      "title": "Pedoman Koloni & Reaksi Positif",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Salmonella spp",
          "kriteria": {
            "XLD": "Koloni merah dengan atau tanpa bintik hitam di tengah.",
            "BGA": "Koloni transparan, tidak berwarna, atau pink atau putih keruh dengan zona merah muda hingga merah di sekelilingnya."
          }
        },
        {
          "mikroba": "Cronobacter sakazakii",
          "kriteria": {
            "CCIA": "Koloni kecil (1-3 mm), berwarna biru sampai biru kehijauan.",
            "Biokimia Konvensional": "Oksidase: (- tidak ungu dlm 5-10 dtk); PNP α-D-glucopyranoside: (+) kuning; LDC: (- tidak ungu); L-ornithine: (+ ungu keruh); D-Arabitol: (+ tidak kuning); D-Sorbitol: (- tidak kuning); D-Sucrose: (+ kuning)."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "30"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "negatif/ 25 g"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}', 'Aktif', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-07');

UPDATE `form_templates`
SET `nama_template` = 'Cemaran Mikroba Kualitatif Sediaan Pangan (n=30)',
    `kategori` = 'Mikrobiologi',
    `komoditi` = 'pangan',
    `skema_form` = '{
  "kode_dokumen": "POM-06.02/CFM.01/SOP.01/F.01B.12",
  "judul": "CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=30)",
  "kategori": "Mikrobiologi",
  "sections": [
    {
      "id": "parameter_identitas",
      "title": "Target Parameter Uji, Media & Konfirmasi (POM-06.02/CFM.01/SOP.01/F.01B.12)",
      "fields": [
        {
          "id": "target_cronobacter",
          "label": "Deteksi Cronobacter sakazakii",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_salmonella",
          "label": "Deteksi Salmonella sp",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_chk",
          "label": "Lainnya",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "target_lainnya_txt",
          "label": "Parameter Lainnya",
          "type": "text"
        },
        {
          "id": "lokasi_lab",
          "label": "Laboratorium Penguji",
          "type": "text",
          "default": "Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung"
        },
        {
          "id": "kit_biokimia_nama",
          "label": "Nama Kit Biokimia (bila digunakan)",
          "type": "text",
          "placeholder": "Misal: API 20E / API Listeria / VITEK"
        },
        {
          "id": "kit_biokimia_id",
          "label": "Komentar / % ID Kit Biokimia",
          "type": "text"
        },
        {
          "id": "satuan_hasil_bobot",
          "label": "Basis Penimbangan Hasil (/ .... g atau mL sampel)",
          "type": "text",
          "default": "10 g"
        },
        {
          "id": "pra_media_opt",
          "label": "Media Pra Pengayaan",
          "type": "radio",
          "options": [
            "BPW (37.0 / 34-38°C / 18±2 jam)",
            "Lainnya"
          ],
          "default": "BPW (37.0 / 34-38°C / 18±2 jam)"
        },
        {
          "id": "pengayaan_media_rvs",
          "label": "Media Pengayaan: 10 mL RVS / MSRV (41,5±1°C / 24±3 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_mkttn",
          "label": "Media Pengayaan: 10 mL MKTTn (37±1°C / 24±2 jam)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "pengayaan_media_csb",
          "label": "Media Pengayaan: 10 mL CSB",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "isolasi_media_opt",
          "label": "Media Isolasi",
          "type": "radio",
          "options": [
            "CCIA (37.0°C / 24±2 jam)",
            "BGA dan XLD (34-38°C / 21±3 jam)",
            "Lainnya"
          ],
          "default": "CCIA (37.0°C / 24±2 jam)"
        },
        {
          "id": "perbanyakan_vol_opt",
          "label": "Koloni Perbanyakan",
          "type": "radio",
          "options": [
            "1 Koloni terduga",
            "≤ 5 koloni terduga",
            "Lainnya"
          ],
          "default": "1 Koloni terduga"
        },
        {
          "id": "perbanyakan_media_opt",
          "label": "Media Perbanyakan Koloni",
          "type": "radio",
          "options": [
            "TSA / NA (35-37°C / 18-24 jam)",
            "Lainnya"
          ],
          "default": "TSA / NA (35-37°C / 18-24 jam)"
        },
        {
          "id": "konf_kit_chk",
          "label": "Konfirmasi: Biokimia Kit",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_crono_chk",
          "label": "Konfirmasi Konvensional: C. sakazakii (Oksidase, PNP α-D-glucopyranoside, LDC, L-ornithine, Arabitol/Sorbitol/Sucrose)",
          "type": "checkbox",
          "default": false
        },
        {
          "id": "konf_salmo_chk",
          "label": "Konfirmasi Konvensional: Salmonella sp (Gram, TSIA, Urea Agar, LDC, Serologi)",
          "type": "checkbox",
          "default": false
        }
      ]
    },
    {
      "id": "homogenisasi_sampel",
      "title": "Homogenisasi Sampel & Mikroba Baku",
      "fields": [
        {
          "id": "bobot_per_unit",
          "label": "Penimbangan/Pemipetan Standar tiap Unit (n1..n30)",
          "type": "text",
          "default": "25,0 (atau 10,0 g)"
        },
        {
          "id": "bobot_daftar_custom",
          "label": "Detail Bobot per Unit (jika berbeda-beda untuk n1..n30)",
          "type": "text",
          "placeholder": "Kosongkan jika sama semua..."
        },
        {
          "id": "satuan_contoh",
          "label": "Satuan Bobot/Volume",
          "type": "radio",
          "options": [
            "g",
            "mL"
          ],
          "default": "g"
        },
        {
          "id": "volume_pelarut",
          "label": "Volume Pelarut / Pengencer (mL)",
          "type": "text",
          "default": "225"
        },
        {
          "id": "jenis_pelarut",
          "label": "Pelarut / Pengencer",
          "type": "radio",
          "options": [
            "BPW",
            "Lainnya"
          ],
          "default": "BPW"
        },
        {
          "id": "pelarut_lainnya",
          "label": "Pelarut Lainnya",
          "type": "text"
        },
        {
          "id": "mikroba_baku",
          "label": "Mikroba Baku Kontrol Positif",
          "type": "text"
        },
        {
          "id": "mikroba_atcc",
          "label": "No. ATCC / WDCM",
          "type": "text"
        }
      ]
    },
    {
      "id": "tahapan_pengujian",
      "title": "Tanggal, Media, Suhu, Waktu Inkubasi & Kontrol Positif per Tahap",
      "description": "Catat tanggal mulai masing-masing tahap, media/pereaksi terpilih, suhu/waktu inkubasi, dan hasil Kontrol Positif.",
      "fields": [
        {
          "id": "tabel_tahapan_kondisi",
          "label": "Protokol Kondisi Tahapan Uji & Kontrol Positif",
          "type": "table",
          "columns": [
            {
              "id": "tahap",
              "label": "Tahapan Uji",
              "type": "text",
              "readonly": true,
              "width": "150px"
            },
            {
              "id": "tanggal",
              "label": "Tanggal",
              "type": "date",
              "width": "120px"
            },
            {
              "id": "volume",
              "label": "Volume Inokulasi",
              "type": "text",
              "width": "150px"
            },
            {
              "id": "media",
              "label": "Media / Pereaksi",
              "type": "text",
              "width": "200px"
            },
            {
              "id": "suhu",
              "label": "Suhu (°C)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "waktu",
              "label": "Waktu (Jam)",
              "type": "text",
              "width": "95px"
            },
            {
              "id": "kontrol_positif",
              "label": "Kontrol Positif",
              "type": "text",
              "width": "145px"
            }
          ],
          "default_rows": [
            {
              "tahap": "Pra Pengayaan",
              "tanggal": "",
              "volume": "Homogenisasi awal diinkubasi seluruhnya",
              "media": "BPW",
              "suhu": "37.0 / 34 - 38",
              "waktu": "18 ± 2",
              "kontrol_positif": "Keruh"
            },
            {
              "tahap": "Pengayaan",
              "tanggal": "",
              "volume": "0,1 mL / 1 mL / 10 mL",
              "media": "RVS / MSRV*, MKTTn, CSB",
              "suhu": "41,5 ± 1 / 37 ± 1",
              "waktu": "24 ± 3 / 24 ± 2",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Isolasi",
              "tanggal": "",
              "volume": "1 Ose",
              "media": "CCIA / BGA dan XLD",
              "suhu": "37.0 / 34 - 38",
              "waktu": "24 ± 2 / 21 ± 3",
              "kontrol_positif": "Positif"
            },
            {
              "tahap": "Perbanyakan Koloni",
              "tanggal": "",
              "volume": "1 / ≤ 5 koloni terduga",
              "media": "TSA / NA *)",
              "suhu": "35 - 37",
              "waktu": "18 - 24",
              "kontrol_positif": "Tumbuh koloni"
            },
            {
              "tahap": "Konfirmasi",
              "tanggal": "",
              "volume": "Sesuai manual kit / 1 Ose",
              "media": "C. sakazakii / Salmonella sp",
              "suhu": "sesuai masing-masing uji",
              "waktu": "sesuai masing-masing uji",
              "kontrol_positif": "Positif"
            }
          ]
        }
      ]
    },
    {
      "id": "pengamatan_unit",
      "title": "Hasil Pengamatan per Unit Sampel (n1 s/d n30)",
      "description": "Isi hasil pengamatan masing-masing tahap dan Hasil Akhir (Positif/Negatif) untuk seluruh 30 unit sampel.",
      "fields": [
        {
          "id": "tabel_unit_pengamatan",
          "label": "Matriks Pengamatan Unit n1 s/d n30",
          "type": "table",
          "columns": [
            {
              "id": "unit",
              "label": "Unit",
              "type": "text",
              "readonly": true,
              "width": "55px"
            },
            {
              "id": "bobot",
              "label": "Bobot (g/mL)",
              "type": "text",
              "width": "80px"
            },
            {
              "id": "pra_pengayaan",
              "label": "Pra-Pengayaan",
              "type": "select",
              "options": [
                "",
                "Keruh",
                "Jernih",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "100px"
            },
            {
              "id": "pengayaan",
              "label": "Pengayaan",
              "type": "select",
              "options": [
                "",
                "Positif / Keruh",
                "Negatif",
                "Kuning/Keruh",
                "Abu-abu Keruh",
                "Kehitaman",
                "N/A"
              ],
              "width": "115px"
            },
            {
              "id": "isolasi",
              "label": "Isolasi",
              "type": "select",
              "options": [
                "",
                "Positif",
                "Negatif",
                "N/A"
              ],
              "width": "90px"
            },
            {
              "id": "perbanyakan",
              "label": "Perbanyakan",
              "type": "select",
              "options": [
                "",
                "Tumbuh Koloni",
                "Tidak Tumbuh",
                "N/A"
              ],
              "width": "110px"
            },
            {
              "id": "konfirmasi_kit",
              "label": "Kit Biokimia (%ID)",
              "type": "text",
              "width": "110px"
            },
            {
              "id": "konfirmasi_konv",
              "label": "Konvensional",
              "type": "text",
              "width": "115px"
            },
            {
              "id": "hasil_akhir",
              "label": "HASIL AKHIR",
              "type": "select",
              "options": [
                "",
                "Negatif",
                "Positif"
              ],
              "width": "105px"
            }
          ],
          "default_rows": [
            {
              "unit": "n1",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n2",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n3",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n4",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n5",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n6",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n7",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n8",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n9",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n10",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n11",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n12",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n13",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n14",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n15",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n16",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n17",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n18",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n19",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n20",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n21",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n22",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n23",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n24",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n25",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n26",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n27",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n28",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n29",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            },
            {
              "unit": "n30",
              "bobot": "",
              "pra_pengayaan": "",
              "pengayaan": "",
              "isolasi": "",
              "perbanyakan": "",
              "konfirmasi_kit": "",
              "konfirmasi_konv": "",
              "hasil_akhir": ""
            }
          ]
        }
      ]
    },
    {
      "id": "pedoman_positif",
      "title": "Pedoman Koloni & Reaksi Positif",
      "type": "reference_guide",
      "items": [
        {
          "mikroba": "Salmonella spp",
          "kriteria": {
            "XLD": "Koloni merah dengan atau tanpa bintik hitam di tengah.",
            "BGA": "Koloni transparan, tidak berwarna, atau pink atau putih keruh dengan zona merah muda hingga merah di sekelilingnya."
          }
        },
        {
          "mikroba": "Cronobacter sakazakii",
          "kriteria": {
            "CCIA": "Koloni kecil (1-3 mm), berwarna biru sampai biru kehijauan.",
            "Biokimia Konvensional": "Oksidase: (- tidak ungu dlm 5-10 dtk); PNP α-D-glucopyranoside: (+) kuning; LDC: (- tidak ungu); L-ornithine: (+ ungu keruh); D-Arabitol: (+ tidak kuning); D-Sorbitol: (- tidak kuning); D-Sucrose: (+ kuning)."
          }
        }
      ]
    },
    {
      "id": "pustaka_syarat_pangan",
      "title": "Pustaka / Metode Acuan & Persyaratan (n, c, m, M)",
      "fields": [
        {
          "id": "pustaka_metode",
          "label": "Pustaka / Metode Acuan",
          "type": "text"
        },
        {
          "id": "syarat_sumber",
          "label": "Sumber Persyaratan",
          "type": "radio",
          "options": [
            "Peraturan BPOM",
            "Lainnya"
          ],
          "default": "Peraturan BPOM"
        },
        {
          "id": "syarat_bpom_no",
          "label": "Peraturan BPOM No.",
          "type": "text",
          "default": "13"
        },
        {
          "id": "syarat_bpom_th",
          "label": "Tahun",
          "type": "text",
          "default": "2019"
        },
        {
          "id": "syarat_lainnya_txt",
          "label": "Persyaratan Lainnya",
          "type": "text"
        },
        {
          "id": "syarat_n",
          "label": "Nilai n",
          "type": "text",
          "default": "30"
        },
        {
          "id": "syarat_c",
          "label": "Nilai c",
          "type": "text",
          "default": "0"
        },
        {
          "id": "syarat_m",
          "label": "Batas m",
          "type": "text",
          "default": "negatif/ 25 g"
        },
        {
          "id": "syarat_M_besar",
          "label": "Batas M",
          "type": "text",
          "default": "NA"
        }
      ]
    }
  ]
}',
    `status` = 'Aktif',
    `updated_at` = NOW()
WHERE `kode_template` = 'PANG-MIK-07';


-- =============================================================================
-- Pemetaan 100% master_metode_pangan_olahan (bidang = 'Mikrobiologi')
-- =============================================================================

UPDATE `master_metode_pangan_olahan`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-02' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND (LOWER(`cara_uji`) LIKE '%penyaringan%');

UPDATE `master_metode_pangan_olahan`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-03' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND `template_id` IS NULL
  AND (
      LOWER(`cara_uji`) LIKE '%semikuantitatif%'
      OR LOWER(`cara_uji`) LIKE '%semik uantitaif%'
      OR LOWER(`syarat_batas`) LIKE '%apm%'
      OR `metode_analisa` LIKE '%7251%'
      OR `metode_analisa` LIKE '%BAM Chapter 4%'
  );

UPDATE `master_metode_pangan_olahan`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-07' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND TRIM(`n`) = '30'
  AND (
      LOWER(`cara_uji`) LIKE '%kualitatif%'
      OR LOWER(`parameter_uji`) LIKE '%cronobacter%'
      OR LOWER(`parameter_uji`) LIKE '%salmonella%'
  );

UPDATE `master_metode_pangan_olahan`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-06' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND TRIM(`n`) = '10'
  AND (
      LOWER(`cara_uji`) LIKE '%kualitatif%'
      OR LOWER(`parameter_uji`) LIKE '%salmonella%'
      OR LOWER(`parameter_uji`) LIKE '%enterobacter%'
  );

UPDATE `master_metode_pangan_olahan`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-05' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND TRIM(`n`) NOT IN ('10', '30')
  AND (
      LOWER(TRIM(`cara_uji`)) = 'kualitatif'
      OR LOWER(`parameter_uji`) LIKE '%salmonella%'
      OR LOWER(`parameter_uji`) LIKE '%porcine%'
  );

UPDATE `master_metode_pangan_olahan`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-01' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND `template_id` IS NULL;

-- =============================================================================
-- Pemetaan 100% master_metode_pangan_pirt (bidang = 'Mikrobiologi')
-- =============================================================================
UPDATE `master_metode_pangan_pirt`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-03' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND (LOWER(`syarat_batas`) LIKE '%apm%' OR `metode_analisa` LIKE '%7251%');

UPDATE `master_metode_pangan_pirt`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-05' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND (LOWER(`parameter_uji`) LIKE '%salmonel%' OR LOWER(`syarat_batas`) LIKE '%negatif%');

UPDATE `master_metode_pangan_pirt`
SET `template_id` = (SELECT `id` FROM `form_templates` WHERE `kode_template` = 'PANG-MIK-01' LIMIT 1)
WHERE `bidang` = 'Mikrobiologi'
  AND `template_id` IS NULL;
