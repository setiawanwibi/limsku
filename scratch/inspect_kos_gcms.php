<?php
foreach ([
    'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Kosmetik\Kimia\Ident GCMS.xlsx',
    'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Kosmetik\Kimia\PK GCMS.xlsx'
] as $p) {
    echo "================ " . basename($p) . " ================\n";
    $z = new ZipArchive();
    if ($z->open($p) !== true) { echo "FAILED\n"; continue; }
    $ss = [];
    if (($xml = $z->getFromName('xl/sharedStrings.xml')) !== false) {
        $s = simplexml_load_string($xml);
        foreach ($s->si as $si) {
            if (isset($si->t)) $ss[] = (string)$si->t;
            else { $t = ''; foreach ($si->r as $r) $t .= (string)$r->t; $ss[] = $t; }
        }
    }
    $ws = simplexml_load_string($z->getFromName('xl/worksheets/sheet1.xml'));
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
