<?php
$mysqli = new mysqli('localhost', 'root', '', 'limsku');
if ($mysqli->connect_error) { die("Connect failed: " . $mysqli->connect_error); }
$mysqli->set_charset('utf8mb4');

$res = $mysqli->query("SELECT id, skema_form FROM form_templates WHERE kode_template = 'OB-KIM-09' LIMIT 1");
$row = $res->fetch_assoc();
if (!$row) { die("OB-KIM-09 not found\n"); }
$tplId = (int)$row['id'];
$skema = json_decode($row['skema_form'], true);
if (!is_array($skema)) { die("Invalid JSON\n"); }

foreach ($skema['sections'] as &$sec) {
    if ($sec['id'] === 'akuisisi_ms_baku') {
        $newFields = [];
        $hasKb = false;
        foreach ($sec['fields'] as $f) {
            if ($f['id'] === 'baku_kadar_terkoreksi') $hasKb = true;
        }
        foreach ($sec['fields'] as $f) {
            $newFields[] = $f;
            if ($f['id'] === 'baku_sp' && !$hasKb) {
                $newFields[] = [
                    'id' => 'baku_kadar_terkoreksi',
                    'label' => 'Kadar Terkoreksi Baku (Kb) (%)',
                    'type' => 'number',
                    'step' => 'any',
                    'readonly' => true,
                    'placeholder' => 'Auto: (100 - SP) * Kadar Baku / 100',
                    'keterangan' => 'Dihitung otomatis: (100 - Susut Pengeringan) * Kadar Baku / 100'
                ];
            }
            if ($f['id'] === 'tabel_regresi_kurva_baku') {
                $lastIdx = count($newFields) - 1;
                $newFields[$lastIdx]['columns'] = [
                    ['id' => 'kalibrasi', 'label' => 'Kalibrasi', 'type' => 'text', 'readonly' => true],
                    ['id' => 'waktu_retensi_rt', 'label' => 'Rt', 'type' => 'number', 'step' => 'any'],
                    ['id' => 'area', 'label' => 'Area', 'type' => 'number', 'step' => 'any'],
                    ['id' => 'vol_pengenceran', 'label' => 'Vol. Pengenceran Induk (mL)', 'type' => 'number', 'step' => 'any'],
                    ['id' => 'vol_pemipetan', 'label' => 'Vol. Pemipetan (mL)', 'type' => 'number', 'step' => 'any'],
                    ['id' => 'vol_labu', 'label' => 'Vol. Labu (mL)', 'type' => 'number', 'step' => 'any'],
                    ['id' => 'kadar_ug_ml', 'label' => 'Kadar (ug/mL)', 'type' => 'number', 'step' => 'any'],
                ];
                $newFields[$lastIdx]['default_rows'] = [
                    ['kalibrasi' => 'Seri 1', 'waktu_retensi_rt' => '', 'area' => '', 'vol_pengenceran' => '50', 'vol_pemipetan' => '0.5', 'vol_labu' => '25', 'kadar_ug_ml' => ''],
                    ['kalibrasi' => 'Seri 2', 'waktu_retensi_rt' => '', 'area' => '', 'vol_pengenceran' => '50', 'vol_pemipetan' => '1', 'vol_labu' => '25', 'kadar_ug_ml' => ''],
                    ['kalibrasi' => 'Seri 3', 'waktu_retensi_rt' => '', 'area' => '', 'vol_pengenceran' => '50', 'vol_pemipetan' => '2', 'vol_labu' => '25', 'kadar_ug_ml' => ''],
                    ['kalibrasi' => 'Seri 4', 'waktu_retensi_rt' => '', 'area' => '', 'vol_pengenceran' => '50', 'vol_pemipetan' => '3', 'vol_labu' => '25', 'kadar_ug_ml' => ''],
                    ['kalibrasi' => 'Seri 5', 'waktu_retensi_rt' => '', 'area' => '', 'vol_pengenceran' => '50', 'vol_pemipetan' => '4', 'vol_labu' => '25', 'kadar_ug_ml' => ''],
                ];
            }
        }
        $sec['fields'] = $newFields;
    }

    if ($sec['id'] === 'tabel_pengujian_gcms') {
        foreach ($sec['fields'] as &$f) {
            if ($f['id'] === 'tabel_gcms') {
                foreach ($f['columns'] as &$col) {
                    if ($col['id'] === 'area_qualifier_2') $col['label'] = 'Qualifier Ion 1 (B)';
                    if ($col['id'] === 'area_qualifier_3') $col['label'] = 'Qualifier Ion 2 (C)';
                }
                unset($col);

                $emptyRow = [
                    'kategori' => '', 'wadah_zat' => '', 'wadah_sisa' => '', 'bobot_bersih' => '',
                    'faktor_pengenceran' => '', 'konsentrasi' => '', 'waktu_retensi' => '',
                    'area_quantifier' => '', 'area_qualifier_1' => '', 'area_qualifier_2' => '',
                    'area_qualifier_3' => '', 'rasio_ion_1' => '', 'rasio_ion_2' => '',
                    'rasio_ion_3' => '', 'rasio_area_internal' => ''
                ];
                $cats = [
                    'Baku Pembanding',
                    'Baku Terkoreksi',
                    'Baku Internal',
                    '1. Zat Uji',
                    '   Baku Internal Zat Uji 1',
                    '2. Zat Uji',
                    '   Baku Internal Zat Uji 2',
                    'Spiked Sample: Zat Uji',
                    'Spiked Sample: Baku'
                ];
                $f['default_rows'] = [];
                foreach ($cats as $cat) {
                    $r = $emptyRow;
                    $r['kategori'] = $cat;
                    $f['default_rows'][] = $r;
                }
            }
        }
        unset($f);
    }

    if ($sec['id'] === 'evaluasi_rasio_ion') {
        $sec['fields'] = [
            ['id' => 'rasio_ion_1_eg_baku', 'label' => 'Rasio Ion 1 Etilen Glikol - Baku (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_1_eg_uji1', 'label' => 'Rasio Ion 1 Etilen Glikol - Zat Uji 1 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_1_eg_uji2', 'label' => 'Rasio Ion 1 Etilen Glikol - Zat Uji 2 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_1_eg_rentang_baku', 'label' => 'Rasio Ion 1 Etilen Glikol - Rentang Toleransi (±15%)', 'type' => 'text', 'placeholder' => 'Auto: (0.85*Baku) - (1.15*Baku)'],
            ['id' => 'rasio_ion_1_eg_kesimpulan', 'label' => 'Rasio Ion 1 Etilen Glikol - Kesimpulan', 'type' => 'select', 'options' => ['MS', 'TMS'], 'default' => 'MS'],

            ['id' => 'rasio_ion_1_baku', 'label' => 'Rasio Ion 1 - Baku (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_1_uji1', 'label' => 'Rasio Ion 1 - Zat Uji 1 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_1_uji2', 'label' => 'Rasio Ion 1 - Zat Uji 2 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_1_rentang_baku', 'label' => 'Rasio Ion 1 - Rentang Toleransi Baku', 'type' => 'text', 'placeholder' => 'Auto: 0.85*Baku - 1.15*Baku'],
            ['id' => 'rasio_ion_1_kesimpulan', 'label' => 'Rasio Ion 1 - Kesimpulan', 'type' => 'select', 'options' => ['MS', 'TMS'], 'default' => 'MS'],

            ['id' => 'rasio_ion_2_baku', 'label' => 'Rasio Ion 2 - Baku (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_2_uji1', 'label' => 'Rasio Ion 2 - Zat Uji 1 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_2_uji2', 'label' => 'Rasio Ion 2 - Zat Uji 2 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_2_rentang_baku', 'label' => 'Rasio Ion 2 - Rentang Toleransi Baku', 'type' => 'text'],
            ['id' => 'rasio_ion_2_kesimpulan', 'label' => 'Rasio Ion 2 - Kesimpulan', 'type' => 'select', 'options' => ['MS', 'TMS'], 'default' => 'MS'],

            ['id' => 'rasio_ion_3_baku', 'label' => 'Rasio Ion 3 - Baku (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_3_uji1', 'label' => 'Rasio Ion 3 - Zat Uji 1 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_3_uji2', 'label' => 'Rasio Ion 3 - Zat Uji 2 (Auto)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'rasio_ion_3_rentang_baku', 'label' => 'Rasio Ion 3 - Rentang Toleransi Baku', 'type' => 'text'],
            ['id' => 'rasio_ion_3_kesimpulan', 'label' => 'Rasio Ion 3 - Kesimpulan', 'type' => 'select', 'options' => ['MS', 'TMS'], 'default' => 'MS'],

            ['id' => 'rumus_perhitungan', 'label' => 'Rumus Perhitungan', 'type' => 'textarea', 'placeholder' => 'Kadar = (Lu / Lb) x (Bb / Bu) x ...'],
            ['id' => 'hasil_identifikasi', 'label' => 'Hasil Uji (Identifikasi)', 'type' => 'select', 'options' => ['Positif', 'Negatif', 'Sesuai', 'Tidak Sesuai'], 'default' => 'Positif'],
            ['id' => 'hasil_ketidakpastian', 'label' => 'Hasil ± Ketidakpastian', 'type' => 'text', 'placeholder' => 'Contoh: 98.50 ± 1.20 %'],
            ['id' => 'decision_rule', 'label' => 'Aturan Keputusan (Decision Rule)', 'type' => 'select', 'options' => ['Simple Acceptance', 'Guard Band'], 'default' => 'Simple Acceptance'],
            ['id' => 'nilai_rpd', 'label' => 'Nilai RPD / RSD (%)', 'type' => 'number', 'step' => 'any'],
            ['id' => 'syarat_rpd', 'label' => 'Syarat RPD / RSD', 'type' => 'text'],
            ['id' => 'lod_loq', 'label' => 'LOD / LOQ', 'type' => 'text'],
        ];
    }
}
unset($sec);

$json = json_encode($skema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$stmt = $mysqli->prepare("UPDATE form_templates SET skema_form = ? WHERE id = ?");
$stmt->bind_param('si', $json, $tplId);
$stmt->execute();
echo "Updated OB-KIM-09 (id=$tplId), affected=" . $stmt->affected_rows . "\n";

// Add Identifikasi Etilen Glikol & Identifikasi Dietilen Glikol to methods (Obat Kimia, template_id = $tplId, Pustaka Suplemen III FI VI)
$params = [
    [
        'kode_metode' => 'MET-OB-EG-01',
        'nama_metode' => 'Identifikasi Etilen Glikol (GC-MS)',
        'nama_zat_aktif' => 'Etilen Glikol',
        'parameter_uji' => 'Identifikasi Etilen Glikol',
        'metode_analisa' => 'Kromatografi Gas Spektrometri Massa (GC-MS)',
        'persyaratan' => 'Negatif / Tidak Terdeteksi (atau sesuai batas monografi)',
        'pustaka_acuan' => 'Suplemen III FI VI',
    ],
    [
        'kode_metode' => 'MET-OB-DEG-01',
        'nama_metode' => 'Identifikasi Dietilen Glikol (GC-MS)',
        'nama_zat_aktif' => 'Dietilen Glikol',
        'parameter_uji' => 'Identifikasi Dietilen Glikol',
        'metode_analisa' => 'Kromatografi Gas Spektrometri Massa (GC-MS)',
        'persyaratan' => 'Negatif / Tidak Terdeteksi (atau sesuai batas monografi)',
        'pustaka_acuan' => 'Suplemen III FI VI',
    ],
];

foreach ($params as $pm) {
    $hash = md5($pm['kode_metode'] . '|' . $pm['parameter_uji']);
    $chk = $mysqli->prepare("SELECT id FROM methods WHERE kode_metode = ? LIMIT 1");
    $chk->bind_param('s', $pm['kode_metode']);
    $chk->execute();
    $exists = $chk->get_result()->fetch_assoc();
    if ($exists) {
        $u = $mysqli->prepare("UPDATE methods SET nama_metode=?, nama_zat_aktif=?, parameter_uji=?, metode_analisa=?, persyaratan=?, pustaka_acuan=?, template_id=?, bidang_pengujian='Kimia', kategori='Kimia', komoditi='obat', status='Aktif' WHERE id=?");
        $u->bind_param('ssssssii', $pm['nama_metode'], $pm['nama_zat_aktif'], $pm['parameter_uji'], $pm['metode_analisa'], $pm['persyaratan'], $pm['pustaka_acuan'], $tplId, $exists['id']);
        $u->execute();
        echo "Updated method {$pm['kode_metode']}\n";
    } else {
        $ins = $mysqli->prepare("INSERT INTO methods (kode_metode, nama_metode, nama_zat_aktif, jenis_sediaan, bentuk_sediaan, pustaka_acuan, parameter_uji, metode_analisa, persyaratan, bidang_pengujian, template_id, komoditi, composite_hash, kategori, status, created_at, updated_at) VALUES (?, ?, ?, 'Sediaan Cair Oral / Sirup', 'Cairan Oral', ?, ?, ?, ?, 'Kimia', ?, 'obat', ?, 'Kimia', 'Aktif', NOW(), NOW())");
        $ins->bind_param('sssssssis', $pm['kode_metode'], $pm['nama_metode'], $pm['nama_zat_aktif'], $pm['pustaka_acuan'], $pm['parameter_uji'], $pm['metode_analisa'], $pm['persyaratan'], $tplId, $hash);
        $ins->execute();
        echo "Inserted method {$pm['kode_metode']}\n";
    }
}
