<?php
define('BASEPATH', '.');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$c = $db['default'];
$m = new mysqli($c['hostname'], $c['username'], $c['password'], $c['database']);
$m->set_charset('utf8mb4');

echo "=== 0. KOMODITI BREAKDOWN IN methods ===\n";
$r0 = $m->query("SELECT komoditi, bidang_pengujian, COUNT(*) cnt FROM methods GROUP BY komoditi, bidang_pengujian");
while ($row = $r0->fetch_assoc()) echo "{$row['komoditi']} | {$row['bidang_pengujian']} | {$row['cnt']}\n";

echo "\n=== 1. OBAT MIKRO PUSTAKA_ACUAN != 'Suplemen 1 FI VI' ===\n";
$r = $m->query("SELECT id, nama_zat_aktif, bentuk_sediaan, parameter_uji, persyaratan, pustaka_acuan FROM methods WHERE komoditi='Obat' AND bidang_pengujian='Mikrobiologi' AND (pustaka_acuan IS NULL OR pustaka_acuan != 'Suplemen 1 FI VI')");
while ($row = $r->fetch_assoc()) {
    echo "{$row['id']} | {$row['nama_zat_aktif']} | {$row['bentuk_sediaan']} | {$row['parameter_uji']} | {$row['persyaratan']} | {$row['pustaka_acuan']}\n";
}

echo "\n=== 2. ZAT AKTIF OBAT KIMIA YANG BELUM ADA DI OBAT MIKROBIOLOGI ===\n";
$r2 = $m->query("SELECT k.nama_zat_aktif, GROUP_CONCAT(DISTINCT k.bentuk_sediaan SEPARATOR '; ') AS sediaan FROM methods k WHERE k.komoditi='Obat' AND k.bidang_pengujian='Kimia' AND TRIM(LOWER(k.nama_zat_aktif)) NOT IN (SELECT DISTINCT TRIM(LOWER(nama_zat_aktif)) FROM methods WHERE komoditi='Obat' AND bidang_pengujian='Mikrobiologi') GROUP BY k.nama_zat_aktif ORDER BY k.nama_zat_aktif");
while ($row = $r2->fetch_assoc()) {
    echo "{$row['nama_zat_aktif']} | {$row['sediaan']}\n";
}

echo "\n=== 3. OBAT MIKRO E.COLI / STAPH / PSEUDO / SPESIFIK YANG PERSYARATANNYA != 'Negatif per gram atau per mL' ===\n";
$r3 = $m->query("SELECT id, nama_zat_aktif, bentuk_sediaan, parameter_uji, persyaratan FROM methods WHERE komoditi='Obat' AND bidang_pengujian='Mikrobiologi' AND (parameter_uji LIKE '%coli%' OR parameter_uji LIKE '%staph%' OR parameter_uji LIKE '%pseudo%' OR parameter_uji LIKE '%spesifik%') AND persyaratan != 'Negatif per gram atau per mL'");
while ($row = $r3->fetch_assoc()) {
    echo "{$row['id']} | {$row['nama_zat_aktif']} | {$row['bentuk_sediaan']} | {$row['parameter_uji']} | {$row['persyaratan']}\n";
}

echo "\n=== 4. CEK ALT & AKK PERSYARATAN OBAT MIKRO ===\n";
$r4 = $m->query("SELECT parameter_uji, persyaratan, GROUP_CONCAT(DISTINCT bentuk_sediaan SEPARATOR ', ') AS sediaan, COUNT(*) cnt FROM methods WHERE komoditi='Obat' AND bidang_pengujian='Mikrobiologi' AND (parameter_uji LIKE '%ALT%' OR parameter_uji LIKE '%AKK%' OR parameter_uji LIKE '%Lempeng%' OR parameter_uji LIKE '%Kapang%') GROUP BY parameter_uji, persyaratan ORDER BY parameter_uji, cnt DESC");
while ($row = $r4->fetch_assoc()) {
    echo "{$row['parameter_uji']} | {$row['persyaratan']} | {$row['cnt']} | [{$row['sediaan']}]\n";
}
