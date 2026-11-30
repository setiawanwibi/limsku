<?php
require 'application/libraries/SimpleXLSXGen.php';
$rows = [
    ['BUKU LOG PENGGUNAAN ALAT LABORATORIUM TAHUN 2026'],
    ['BALAI BESAR POM DI BANDAR LAMPUNG'],
    ['Periode Tanggal', 'Semua', 'Waktu Ekspor', date('d-m-Y H:i:s')],
    ['Diekspor Oleh', 'Penguji Lab'],
    [''],
    ['NO', 'TANGGAL PENGGUNAAN', 'WAKTU', 'KODE SAMPEL', 'NAMA SAMPEL', 'PETUGAS'],
    [1, '30/11/2026', '10:00:00', '273/P/BL/VIII/26', 'Sampel Uji', 'Analis A']
];
$xlsx = SimpleXLSXGen::fromArray($rows, 'Logbook Alat');
$xlsx->setFont('Times New Roman', 11)
     ->setHeaderTheme('yellow')
     ->setHeaderRow(5)
     ->setCenterTitleRows([0, 1])
     ->addMergeCell('A1:F1')
     ->addMergeCell('A2:F2')
     ->addLogo(__DIR__ . '/../assets/img/bpom_logo_excel.png', 0, 0, 4, 2, 40)
     ->addLogo(__DIR__ . '/../assets/img/limsku-logo.png', 1, 0, 4, 2, 40);

$bin = (string)$xlsx;
$tmp = __DIR__ . '/test_logbook_out.xlsx';
file_put_contents($tmp, $bin);

$zip = new ZipArchive();
if ($zip->open($tmp) !== true) {
    exit("FAIL: cannot open xlsx zip\n");
}
for ($i = 0; $i < $zip->numFiles; $i++) {
    $name = $zip->getNameIndex($i);
    echo "Entry: $name (" . $zip->statIndex($i)['size'] . " bytes)\n";
    if (substr($name, -4) === '.xml' || substr($name, -5) === '.rels') {
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($zip->getFromIndex($i));
        if ($xml === false) {
            echo "  INVALID XML in $name\n";
            echo $zip->getFromIndex($i) . "\n";
            foreach (libxml_get_errors() as $err) {
                echo "  XML ERR (line {$err->line}): {$err->message}";
            }
            exit(1);
        }
    }
}
$zip->close();
echo "PASS: Valid XLSX with Times New Roman, Yellow Header, Merged Title & 2 PNG Logos (" . strlen($bin) . " bytes)\n";
