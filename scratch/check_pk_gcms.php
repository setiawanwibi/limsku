<?php
$z = new ZipArchive();
$z->open('C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Kosmetik\Kimia\PK GCMS.xlsx');
$ss = [];
$s = simplexml_load_string($z->getFromName('xl/sharedStrings.xml'));
foreach ($s->si as $si) $ss[] = isset($si->t) ? (string)$si->t : '';
$ws = simplexml_load_string($z->getFromName('xl/worksheets/sheet1.xml'));
foreach ($ws->sheetData->row as $row) {
    $rn = (int)$row['r'];
    if ($rn >= 90 && $rn <= 101) {
        $out = [];
        foreach ($row->c as $c) {
            $f = isset($c->f) ? '=' . (string)$c->f : '';
            $v = isset($c->v) ? (string)$c->v : '';
            if ((string)$c['t'] === 's' && $v !== '') $v = $ss[(int)$v] ?? $v;
            if ($f || $v !== '') $out[] = $c['r'] . ':' . ($f ? "$f [$v]" : $v);
        }
        if ($out) echo implode(' | ', $out) . "\n";
    }
}
