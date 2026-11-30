<?php
$c = file_get_contents('application/views/pengujian/proses_sesi.php');
if (preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $c, $m)) {
    foreach ($m[1] as $i => $s) {
        $s = preg_replace('/<\?php.*?\?>/s', 'null', $s);
        $s = preg_replace('/<\?=.*?\?>/s', 'null', $s);
        $f = "scratch/js_$i.js";
        file_put_contents($f, $s);
        echo "Checking $f (" . strlen($s) . " bytes):\n";
        passthru("node --check $f 2>&1");
    }
}
