<?php
define('BASEPATH', '.');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$c = $db['default'];
$m = new mysqli($c['hostname'], $c['username'], $c['password'], $c['database']);
$m->set_charset('utf8mb4');

$row = $m->query("SELECT id, skema_form FROM form_templates WHERE kode_template = 'OB-KIM-08' LIMIT 1")->fetch_assoc();
if (!$row) exit("OB-KIM-08 not found\n");

$skema = json_decode($row['skema_form'], true);
foreach ($skema['sections'] as &$sec) {
    if (($sec['id'] ?? '') === 'baku_pembanding_section') {
        $newFields = [];
        $hasBb = false;
        foreach ($sec['fields'] as $f) {
            if (($f['id'] ?? '') === 'bobot_baku_mg') $hasBb = true;
        }
        foreach ($sec['fields'] as $f) {
            $fid = $f['id'] ?? '';
            if ($fid === 'baku_kadar') {
                $f['label'] = 'Kadar Baku (%)';
                $f['placeholder'] = 'Contoh: 99.88';
            } elseif ($fid === 'baku_sp') {
                $f['label'] = 'Susut Pengeringan / Kadar Air (%)';
                $f['placeholder'] = 'Contoh: 0.06';
            } elseif ($fid === 'baku_kadar_terkoreksi') {
                $f['label'] = 'Kadar Terkoreksi Baku (Kb) (%)';
                $f['placeholder'] = 'Auto: (100 - SP) * Kadar Baku / 100';
                $f['keterangan'] = 'Dihitung otomatis: (100 - Susut Pengeringan) * Kadar Baku / 100';
            }
            $newFields[] = $f;
            if ($fid === 'baku_kadar_terkoreksi' && !$hasBb) {
                $newFields[] = [
                    'id' => 'bobot_baku_mg',
                    'label' => 'Bobot Baku (Bb) (mg)',
                    'type' => 'number',
                    'step' => 'any',
                    'placeholder' => 'Contoh: 4.934'
                ];
                $hasBb = true;
            }
        }
        $sec['fields'] = $newFields;
    }
}
unset($sec);

$json = json_encode($skema, JSON_UNESCAPED_UNICODE);
$escJson = $m->real_escape_string($json);
$sql = "-- Tambahkan 4 kolom Baku Pembanding seragam (Kadar Baku, Susut Pengeringan, Kb Terkoreksi, Bobot Baku Bb mg) ke OB-KIM-08\n"
     . "UPDATE form_templates SET skema_form = '$escJson' WHERE kode_template = 'OB-KIM-08';\n";
file_put_contents('database/sync_ob_kim_08_baku_4kolom.sql', $sql);

if (!$m->query("UPDATE form_templates SET skema_form = '$escJson' WHERE kode_template = 'OB-KIM-08'")) {
    exit("SQL Error: " . $m->error . "\n");
}
echo "Updated OB-KIM-08 successfully (" . strlen($json) . " bytes)\n";
