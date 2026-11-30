<?php
define('BASEPATH', '.');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$c = $db['default'];
$m = new mysqli($c['hostname'], $c['username'], $c['password'], $c['database']);
$m->set_charset('utf8mb4');
$r = $m->query("SELECT id, kode_template, nama_template, skema_form FROM form_templates WHERE kode_template LIKE 'PANG-KIM-%' ORDER BY kode_template");
while ($row = $r->fetch_assoc()) {
    echo "==========================================================\n";
    echo "{$row['id']} | {$row['kode_template']} | {$row['nama_template']}\n";
    $s = json_decode($row['skema_form'], true);
    if (!$s) { echo "  [INVALID JSON]\n"; continue; }
    foreach (($s['sections'] ?? []) as $sec) {
        $type = $sec['type'] ?? 'fields';
        $sid  = $sec['id'] ?? '';
        $title = $sec['title'] ?? '';
        echo "  - [$type] $sid : $title\n";
        if (!empty($sec['fields'])) {
            $fnames = array_map(fn($f) => ($f['id'] ?? $f['name'] ?? '?') . (!empty($f['readonly']) ? '(RO)' : ''), $sec['fields']);
            echo "      fields: " . implode(', ', $fnames) . "\n";
        }
        if (!empty($sec['columns'])) {
            $cnames = array_map(fn($col) => ($col['id'] ?? $col['name'] ?? '?') . (!empty($col['readonly']) ? '(RO)' : ''), $sec['columns']);
            echo "      cols: " . implode(', ', $cnames) . "\n";
        }
        if (!empty($sec['rows'])) {
            echo "      rows: " . count($sec['rows']) . "\n";
        }
    }
}
