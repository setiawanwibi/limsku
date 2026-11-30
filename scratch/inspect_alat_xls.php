<?php
$p = 'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Master Alat Laboratorium\laporan_data_alat2026_11_30.xls';
$html = file_get_contents($p);
$dom = new DOMDocument();
@$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
$trs = $dom->getElementsByTagName('tr');
echo "Total TRs: " . $trs->length . "\n";
$headers = [];
$kondisiCounts = [];
$rowsSample = [];
foreach ($trs as $i => $tr) {
    $cells = [];
    foreach ($tr->childNodes as $child) {
        if ($child->nodeName === 'th' || $child->nodeName === 'td') {
            $cells[] = trim(preg_replace('/\s+/', ' ', $child->textContent));
        }
    }
    if ($i === 0) {
        $headers = $cells;
        echo "Headers (" . count($headers) . "):\n";
        foreach ($headers as $idx => $h) echo "  [$idx] $h\n";
    } else if (!empty($cells)) {
        if (count($rowsSample) < 5) $rowsSample[] = $cells;
        foreach ($headers as $idx => $h) {
            if (stripos($h, 'kondisi') !== false || stripos($h, 'status') !== false || stripos($h, 'keterangan') !== false) {
                $val = $cells[$idx] ?? '';
                $kondisiCounts[$h][$val] = ($kondisiCounts[$h][$val] ?? 0) + 1;
            }
        }
    }
}
echo "\nSample rows:\n";
foreach ($rowsSample as $r) echo "  " . implode(" | ", $r) . "\n";
echo "\nKondisi/Status/Keterangan breakdown:\n";
print_r($kondisiCounts);
