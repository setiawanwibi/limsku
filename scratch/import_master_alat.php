<?php
define('BASEPATH', '.');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';

$xlsPath = 'C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Master Alat Laboratorium\laporan_data_alat2026_11_30.xls';
$html = file_get_contents($xlsPath);
$dom = new DOMDocument();
@$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
$trs = $dom->getElementsByTagName('tr');

$headers = [];
$totalRows = 0;
$skippedEmpty = 0;
$skippedRusakBerat = 0;
$validRows = [];
$usedCodes = [];
$autoIdx = 1;

foreach ($trs as $i => $tr) {
    $cells = [];
    foreach ($tr->childNodes as $child) {
        if ($child->nodeName === 'th' || $child->nodeName === 'td') {
            $cells[] = trim(preg_replace('/\s+/', ' ', $child->textContent));
        }
    }
    if ($i === 0) {
        $headers = $cells;
        continue;
    }
    if (empty($cells)) continue;
    $totalRows++;

    $nama = trim($cells[2] ?? '');
    if ($nama === '') {
        $skippedEmpty++;
        continue;
    }

    $kondisi    = trim($cells[16] ?? '');
    $catatan    = trim($cells[17] ?? '');
    $keterangan = trim($cells[25] ?? '');

    if (
        stripos($kondisi, 'rusak berat') !== false ||
        stripos($catatan, 'rusak berat') !== false ||
        stripos($keterangan, 'rusak berat') !== false
    ) {
        $skippedRusakBerat++;
        continue;
    }

    $merek = trim($cells[5] ?? '');
    $tipe  = trim($cells[6] ?? '');
    $merkParts = [];
    if ($merek !== '' && $merek !== '-') $merkParts[] = $merek;
    if ($tipe !== '' && $tipe !== '-')   $merkParts[] = $tipe;
    $merkTipe = !empty($merkParts) ? mb_substr(implode(' / ', $merkParts), 0, 150, 'UTF-8') : null;

    $noSeri = trim($cells[7] ?? '');
    $noSeri = ($noSeri !== '' && $noSeri !== '-') ? mb_substr($noSeri, 0, 100, 'UTF-8') : null;

    $bmn      = trim($cells[8] ?? '');
    $kodeAlat = trim($cells[9] ?? '');
    $rawKode  = '';
    if ($kodeAlat !== '' && $kodeAlat !== '-') {
        $rawKode = $kodeAlat;
    } elseif ($bmn !== '' && $bmn !== '-') {
        $rawKode = $bmn;
    } else {
        $rawKode = 'ALT-' . str_pad($autoIdx++, 4, '0', STR_PAD_LEFT);
    }
    $rawKode = mb_substr($rawKode, 0, 44, 'UTF-8');
    $kodeBarang = $rawKode;
    $suffix = 2;
    while (isset($usedCodes[strtoupper($kodeBarang)])) {
        $kodeBarang = $rawKode . '-' . $suffix++;
    }
    $usedCodes[strtoupper($kodeBarang)] = true;

    $tahun = trim($cells[14] ?? '');
    $tglPerolehan = preg_match('/^\d{4}$/', $tahun) ? ($tahun . '-01-01') : null;

    $kondisiAdm = $kondisi !== '' ? $kondisi : 'Baik';
    if ($keterangan !== '' && $keterangan !== '-') {
        $kondisiAdm .= ' (' . $keterangan . ')';
    }
    $kondisiAdm = mb_substr($kondisiAdm, 0, 100, 'UTF-8');

    $labPemakaian = trim($cells[10] ?? '');
    $ruangan      = trim($cells[11] ?? '');
    $namaRuangan  = $ruangan !== '' ? $ruangan : ($labPemakaian !== '' ? $labPemakaian : null);
    if ($namaRuangan !== null) {
        $namaRuangan = mb_substr($namaRuangan, 0, 150, 'UTF-8');
    }

    $ctx = strtolower(($ruangan . ' ' . $labPemakaian . ' ' . $keterangan));
    if (strpos($ctx, 'pangan') !== false) {
        $komoditi = 'pangan';
    } elseif (strpos($ctx, 'kosmetik') !== false) {
        $komoditi = 'kosmetik';
    } elseif (strpos($ctx, 'teranokoko') !== false || strpos($ctx, 'nappza') !== false || strpos($ctx, 'obat') !== false) {
        $komoditi = 'obat';
    } else {
        $komoditi = 'semua';
    }

    $validRows[] = [
        'kode_barang'       => $kodeBarang,
        'nama_barang'       => mb_substr($nama, 0, 150, 'UTF-8'),
        'merk_tipe'         => $merkTipe,
        'nomor_seri'        => $noSeri,
        'tanggal_perolehan' => $tglPerolehan,
        'kondisi_adm'       => $kondisiAdm,
        'nama_ruangan'      => $namaRuangan,
        'komoditi'          => $komoditi,
        'status'            => 'Aktif'
    ];
}

$c = $db['default'];
$m = new mysqli($c['hostname'], $c['username'], $c['password'], $c['database']);
$m->set_charset('utf8mb4');

$sqlLines = [];
$sqlLines[] = "-- Master Alat Laboratorium Terbaru (Sumber: laporan_data_alat2026_11_30.xls)";
$sqlLines[] = "-- Kecuali alat dengan keterangan/kondisi Rusak Berat";
$sqlLines[] = "SET FOREIGN_KEY_CHECKS = 0;";
$sqlLines[] = "TRUNCATE TABLE instruments;";

foreach ($validRows as $r) {
    $esc = function($v) use ($m) {
        return $v === null ? 'NULL' : "'" . $m->real_escape_string($v) . "'";
    };
    $sqlLines[] = sprintf(
        "INSERT INTO instruments (kode_barang, nama_barang, merk_tipe, nomor_seri, tanggal_perolehan, kondisi_adm, nama_ruangan, komoditi, status) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s);",
        $esc($r['kode_barang']),
        $esc($r['nama_barang']),
        $esc($r['merk_tipe']),
        $esc($r['nomor_seri']),
        $esc($r['tanggal_perolehan']),
        $esc($r['kondisi_adm']),
        $esc($r['nama_ruangan']),
        $esc($r['komoditi']),
        $esc($r['status'])
    );
}
$sqlLines[] = "DELETE FROM instrument_logbooks WHERE instrument_id NOT IN (SELECT id FROM instruments);";
$sqlLines[] = "SET FOREIGN_KEY_CHECKS = 1;";

$sqlPath = __DIR__ . '/../database/sync_master_alat_2026_11_30.sql';
file_put_contents($sqlPath, implode("\n", $sqlLines) . "\n");

echo "Parsed total data rows : $totalRows\n";
echo "Skipped empty rows     : $skippedEmpty\n";
echo "Skipped Rusak Berat    : $skippedRusakBerat\n";
echo "Inserted valid alat    : " . count($validRows) . "\n";
echo "Saved SQL              : database/sync_master_alat_2026_11_30.sql\n";
