<?php
$p = 'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Obat\Kimia\POM-06.02_CFM.01_SOP.01_F.01A.02_LCP_KERAGAMAN BOBOT.xlsx';
$z = new ZipArchive();
$z->open($p);
for ($i = 0; $i < $z->numFiles; $i++) {
    echo $z->getNameIndex($i) . "\n";
}
echo "--- comments/notes if any ---\n";
for ($i = 0; $i < $z->numFiles; $i++) {
    $n = $z->getNameIndex($i);
    if (strpos($n, 'sheet') !== false || strpos($n, 'comment') !== false || strpos($n, 'workbook') !== false) {
        if ($n === 'xl/worksheets/sheet1.xml') continue;
        echo "=== $n ===\n" . $z->getFromName($n) . "\n";
    }
}
