<?php
$files = [
    "application/models/Model_Metode.php",
    "application/controllers/Pengujian.php",
    "application/views/pengujian/proses_sesi.php",
    "application/views/pengujian/pilih_form.php",
    "application/views/metode/automap.php"
];

foreach ($files as $f) {
    $c = file_get_contents($f);
    $c = preg_replace('/(?<![A-Z0-9-])MIK-0([1-6])\b/', 'OB-MIK-0$1', $c);
    $c = preg_replace('/(?<![A-Z0-9-])KIM-(0[1-9]|1[0-2])\b/', 'OB-KIM-$1', $c);
    $c = str_replace(
        ['PANG-KIM-AAS', 'PNG-KCKT-01', 'PNG-KCKT-02', 'PNG-ICPMS-01', 'PNG-ICPMS-02'],
        ['PANG-KIM-04', 'PANG-KIM-05', 'PANG-KIM-06', 'PANG-KIM-07', 'PANG-KIM-08'],
        $c
    );
    file_put_contents($f, $c);
    echo "Updated $f\n";
}
