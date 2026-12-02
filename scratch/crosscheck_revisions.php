<?php
$mysqli = new mysqli('localhost', 'root', '', 'limsku');
if ($mysqli->connect_error) { die("Connect failed: " . $mysqli->connect_error); }
$mysqli->set_charset('utf8mb4');

echo "=== 1. CHECK OB-KIM-08 SCHEMA ===\n";
$r8 = $mysqli->query("SELECT skema_form FROM form_templates WHERE kode_template='OB-KIM-08'")->fetch_assoc();
$s8 = json_decode($r8['skema_form'], true);
foreach ($s8['sections'] as $sec) {
    if ($sec['id'] === 'tabel_penimbangan_hplc') {
        $ids = array_column($sec['fields'], 'id');
        echo "tabel_penimbangan_hplc fields: " . implode(', ', $ids) . "\n";
    }
}

echo "\n=== 2. CHECK OB-KIM-09 SCHEMA ===\n";
$r9 = $mysqli->query("SELECT skema_form FROM form_templates WHERE kode_template='OB-KIM-09'")->fetch_assoc();
$s9 = json_decode($r9['skema_form'], true);
foreach ($s9['sections'] as $sec) {
    if ($sec['id'] === 'akuisisi_ms_baku') {
        foreach ($sec['fields'] as $f) {
            if ($f['id'] === 'baku_kadar_terkoreksi') echo "Found akuisisi field: {$f['id']} ({$f['label']})\n";
            if ($f['id'] === 'tabel_regresi_kurva_baku') {
                echo "Regresi cols: " . implode(', ', array_column($f['columns'], 'id')) . "\n";
            }
        }
    }
    if ($sec['id'] === 'tabel_pengujian_gcms') {
        foreach ($sec['fields'] as $f) {
            if ($f['id'] === 'tabel_gcms') {
                echo "GCMS cols: " . implode(', ', array_map(fn($c) => $c['id'] . ':' . $c['label'], $f['columns'])) . "\n";
                echo "GCMS rows: " . implode(' | ', array_column($f['default_rows'], 'kategori')) . "\n";
            }
        }
    }
    if ($sec['id'] === 'evaluasi_rasio_ion') {
        echo "Evaluasi Rasio fields: " . implode(', ', array_column($sec['fields'], 'id')) . "\n";
    }
}

echo "\n=== 3. CHECK EG / DEG METHODS ===\n";
$resM = $mysqli->query("SELECT m.id, m.kode_metode, m.parameter_uji, m.pustaka_acuan, m.template_id, ft.kode_template FROM methods m LEFT JOIN form_templates ft ON ft.id = m.template_id WHERE m.kode_metode IN ('MET-OB-EG-01', 'MET-OB-DEG-01')");
while ($mr = $resM->fetch_assoc()) {
    echo json_encode($mr) . "\n";
}
