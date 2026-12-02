<?php
$p = 'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Obat\Kimia\POM-06.02_CFM.01_SOP.01_F.01A.17_LCP_KROMATOGRAFI GAS SPEKTROMETRI MASSA.xlsx';
$z = new ZipArchive();
if ($z->open($p) !== true) { echo "FAILED OPEN\n"; exit(1); }
$ss = [];
if (($xml = $z->getFromName('xl/sharedStrings.xml')) !== false) {
    $s = simplexml_load_string($xml);
    foreach ($s->si as $si) {
        if (isset($si->t)) $ss[] = (string)$si->t;
        else { $t = ''; foreach ($si->r as $r) $t .= (string)$r->t; $ss[] = $t; }
    }
}
for ($idx = 1; $idx <= 5; $idx++) {
    $sname = "xl/worksheets/sheet{$idx}.xml";
    $xml = $z->getFromName($sname);
    if ($xml === false) break;
    echo "=== SHEET $idx ===\n";
    $ws = simplexml_load_string($xml);
    foreach ($ws->sheetData->row as $row) {
        $out = [];
        foreach ($row->c as $c) {
            $f = isset($c->f) ? '=' . (string)$c->f : '';
            $v = isset($c->v) ? (string)$c->v : '';
            if ((string)$c['t'] === 's' && $v !== '') $v = $ss[(int)$v] ?? $v;
            if ($f || $v !== '') $out[] = $c['r'] . ':' . ($f ? "$f [$v]" : preg_replace('/\s+/', ' ', trim($v)));
        }
        if ($out) echo implode(' | ', $out) . "\n";
    }
}
