<?php
$mysqli = new mysqli('localhost', 'root', '', 'limsku');
if ($mysqli->connect_error) { die("Connect failed: " . $mysqli->connect_error); }
$mysqli->set_charset('utf8mb4');

$res = $mysqli->query("SELECT id, skema_form FROM form_templates WHERE kode_template = 'OB-KIM-08' LIMIT 1");
$row = $res->fetch_assoc();
if (!$row) { die("OB-KIM-08 not found\n"); }
$tplId = (int)$row['id'];
$skema = json_decode($row['skema_form'], true);
if (!is_array($skema)) { die("Invalid JSON\n"); }

foreach ($skema['sections'] as &$sec) {
    if ($sec['id'] === 'tabel_penimbangan_hplc') {
        $hasBj = false;
        foreach ($sec['fields'] as $f) {
            if ($f['id'] === 'bobot_jenis') $hasBj = true;
        }
        if (!$hasBj) {
            $newFields = [];
            foreach ($sec['fields'] as $f) {
                $newFields[] = $f;
                if ($f['id'] === 'faktor_konversi_bm') {
                    $newFields[] = [
                        'id' => 'bobot_jenis',
                        'label' => 'Bobot Jenis (BJ) (g/mL)',
                        'type' => 'number',
                        'step' => 'any',
                        'default' => '1.0',
                        'placeholder' => 'Contoh: 1.05 (Untuk Sirup / Suspensi)',
                        'keterangan' => 'Khusus sediaan Sirup / Suspensi (konversi bobot sampel g ke volume mL). Default: 1.0'
                    ];
                }
            }
            $sec['fields'] = $newFields;
        }
    }
}
unset($sec);

$json = json_encode($skema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$stmt = $mysqli->prepare("UPDATE form_templates SET skema_form = ? WHERE id = ?");
$stmt->bind_param('si', $json, $tplId);
$stmt->execute();
echo "Updated OB-KIM-08 (id=$tplId), affected=" . $stmt->affected_rows . "\n";
