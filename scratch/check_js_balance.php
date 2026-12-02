<?php
$c = file_get_contents('application/views/pengujian/proses_sesi.php');
preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $c, $m);
foreach ($m[1] as $idx => $raw) {
    // Strip PHP tags cleanly
    $s = preg_replace('/<\?php.*?\?>/s', '0', $raw);
    $s = preg_replace('/<\?=.*?\?>/s', '0', $s);
    // Strip strings and regex/comments roughly or just count lines where brace depth changes
    $depth = 0;
    $lines = explode("\n", $s);
    foreach ($lines as $ln => $line) {
        $depth += substr_count($line, '{') - substr_count($line, '}');
        if ($depth < 0) {
            echo "Script $idx NEGATIVE depth at script-line " . ($ln + 1) . ": $line\n";
            break;
        }
    }
    echo "Script $idx final brace depth: $depth (lines: " . count($lines) . ")\n";
}
