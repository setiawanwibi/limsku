<?php
$dir = 'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Kosmetik\Kimia';
$files = glob($dir . '\*.xlsx');
foreach ($files as $path) {
    echo "==================================================\n";
    echo "FILE: " . basename($path) . "\n";
    $zip = new ZipArchive();
    if ($zip->open($path) !== true) { echo "  Cannot open\n"; continue; }
    $ss = [];
    if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
        $s = @simplexml_load_string($xml);
        if ($s) {
            foreach ($s->si as $si) {
                if (isset($si->t)) $ss[] = (string)$si->t;
                else {
                    $t = '';
                    foreach ($si->r as $r) $t .= (string)$r->t;
                    $ss[] = $t;
                }
            }
        }
    }
    $wb = @simplexml_load_string($zip->getFromName('xl/workbook.xml'));
    $rels = @simplexml_load_string($zip->getFromName('xl/_rels/workbook.xml.rels'));
    $relMap = [];
    if ($rels) {
        foreach ($rels->Relationship as $rel) {
            $relMap[(string)$rel['Id']] = (string)$rel['Target'];
        }
    }
    if ($wb) {
        foreach ($wb->sheets->sheet as $sheet) {
            $name = (string)$sheet['name'];
            $rid = (string)$sheet->attributes('r', true)->id;
            $target = ltrim($relMap[$rid] ?? '', '/');
            if (strpos($target, 'xl/') !== 0) $target = 'xl/' . $target;
            echo "  -- SHEET: $name ($target)\n";
            $sxml = $zip->getFromName($target);
            if (!$sxml) continue;
            $ws = @simplexml_load_string($sxml);
            if (!$ws || !isset($ws->sheetData)) continue;
            $rowCount = 0;
            foreach ($ws->sheetData->row as $row) {
                $cells = [];
                foreach ($row->c as $c) {
                    $ref = (string)$c['r'];
                    $type = (string)$c['t'];
                    $f = isset($c->f) ? '=' . (string)$c->f : '';
                    $v = isset($c->v) ? (string)$c->v : '';
                    if ($type === 's' && $v !== '') $v = $ss[(int)$v] ?? $v;
                    elseif ($type === 'inlineStr' && isset($c->is->t)) $v = (string)$c->is->t;
                    $disp = $f ? "$f [val:$v]" : $v;
                    $disp = preg_replace('/\s+/', ' ', trim($disp));
                    if ($disp !== '') $cells[] = "$ref:$disp";
                }
                if ($cells) {
                    echo "    " . implode(" | ", array_slice($cells, 0, 10)) . (count($cells) > 10 ? " | ..." : "") . "\n";
                    $rowCount++;
                    if ($rowCount > 90) { echo "    ... (truncated)\n"; break; }
                }
            }
        }
    }
    $zip->close();
}
