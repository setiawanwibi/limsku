<?php
$p = 'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Obat\Kimia\POM-06.02_CFM.01_SOP.01_F.01A.17_LCP_KROMATOGRAFI GAS SPEKTROMETRI MASSA.xlsx';
$z = new ZipArchive();
$z->open($p);
$ws = simplexml_load_string($z->getFromName('xl/worksheets/sheet1.xml'));
echo "=== FORMULAS ===\n";
foreach ($ws->sheetData->row as $r) {
    foreach ($r->c as $c) {
        if (isset($c->f)) echo $c['r'] . ' = ' . $c->f . " (v=" . ($c->v ?? '') . ")\n";
    }
}
echo "=== MERGES (rows 45-75) ===\n";
if (isset($ws->mergeCells)) {
    foreach ($ws->mergeCells->mergeCell as $mc) {
        $ref = (string)$mc['ref'];
        if (preg_match('/(\d+)/', $ref, $m) && (int)$m[1] >= 45 && (int)$m[1] <= 75) {
            echo $ref . "\n";
        }
    }
}
