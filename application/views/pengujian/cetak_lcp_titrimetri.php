<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$d = array();
if (!empty($hasil['data_json'])) {
    $decoded = json_decode($hasil['data_json'], TRUE);
    if (is_array($decoded)) {
        $d = $decoded;
    }
}

$g = function($key, $default = '') use ($d) {
    return isset($d[$key]) && $d[$key] !== '' ? $d[$key] : $default;
};

$fmt = function($val, $dec = 2) {
    if ($val === '' || $val === null || !is_numeric($val)) {
        return $val === '' || $val === null ? '-' : html_escape((string)$val);
    }
    return number_format((float)$val, $dec, '.', '');
};

$nama_sampel   = !empty($sampel['nama_sampel']) ? $sampel['nama_sampel'] : (!empty($hasil['nama_sampel']) ? $hasil['nama_sampel'] : '-');
$kode_sampel   = !empty($sampel['kode_sampel']) ? $sampel['kode_sampel'] : (!empty($hasil['kode_sampel']) ? $hasil['kode_sampel'] : '-');
$no_bets       = !empty($sampel['no_bets']) ? $sampel['no_bets'] : $g('no_bets', '-');
$zat_diuji     = $g('zat_diuji', !empty($hasil['zat_aktif']) ? $hasil['zat_aktif'] : (!empty($hasil['nama_uji']) ? $hasil['nama_uji'] : '-'));
$tanggal_uji   = !empty($hasil['tanggal_mulai']) ? date('d/m/Y', strtotime($hasil['tanggal_mulai'])) : date('d/m/Y');
$tgl_laporan   = !empty($hasil['tanggal_selesai']) ? date('d/m/Y', strtotime($hasil['tanggal_selesai'])) : $tanggal_uji;

$instrumen     = strtolower($g('instrumen_titrasi', 'buret'));
$merk_alat     = $g('merk_alat', '-');
$tipe_seri     = $g('tipe_seri', '-');
$kondisi       = $g('kondisi_analisis', 'Sesuai prosedur');
$kondisi_adj   = $g('kondisi_adjusment', '-');

$titran        = $g('titran', '-');
$titran_kons   = $g('titran_konsentrasi', '-');
$pembakuan_tgl = $g('pembakuan_tanggal', $tanggal_uji);
$hasil_pemb    = $g('hasil_pembakuan', $titran_kons);
$kes_titran    = $g('kesetaraan_titran', '-');
$kes_nilai     = $g('kesetaraan_nilai', '-');
$kes_zat       = $g('kesetaraan_zat', $zat_diuji);
$indikator     = $g('indikator', '-');
$baku_nama     = $g('baku_pembanding', '-');
$baku_kontrol  = $g('baku_nomor_kontrol', '-');
$baku_kadar    = $g('baku_kadar', '-');
$baku_susut    = $g('baku_susut', '-');

// Bobot & Titran
$baku_fp_1     = $g('baku_fp_1', '1');
$baku_titran_1 = $g('baku_titran_1', '');
$baku_fp_2     = $g('baku_fp_2', '1');
$baku_titran_2 = $g('baku_titran_2', '');

$wz1 = $g('uji_wadah_zat_1', '');
$ws1 = $g('uji_wadah_sisa_1', '');
$bu1 = $g('uji_bobot_1', (is_numeric($wz1) && is_numeric($ws1)) ? (float)$wz1 - (float)$ws1 : '');
$fu1 = $g('uji_fp_1', '1');
$vt1 = $g('uji_titran_1', '');

$wz2 = $g('uji_wadah_zat_2', '');
$ws2 = $g('uji_wadah_sisa_2', '');
$bu2 = $g('uji_bobot_2', (is_numeric($wz2) && is_numeric($ws2)) ? (float)$wz2 - (float)$ws2 : '');
$fu2 = $g('uji_fp_2', $fu1);
$vt2 = $g('uji_titran_2', '');

$n_setara = $g('n_setara', '0.05');
$br       = $g('br', '');
$ke       = $g('ke', '');

$calc_kadar = function($vedta, $vzn, $nedta, $nzn, $ns, $fu, $kes, $bu, $br_v, $ke_v) {
    if (!is_numeric($vedta) || !is_numeric($vzn) || !is_numeric($nedta) || !is_numeric($nzn) || !is_numeric($ns) || (float)$ns == 0 || !is_numeric($bu) || (float)$bu == 0 || !is_numeric($ke_v) || (float)$ke_v == 0) {
        return '';
    }
    $fu_v = is_numeric($fu) ? (float)$fu : 1;
    $kes_v = is_numeric($kes) ? (float)$kes : 1;
    $br_num = is_numeric($br_v) ? (float)$br_v : 1;
    return (((float)$vedta * (float)$nedta) - ((float)$vzn * (float)$nzn)) / (float)$ns * $kes_v / (float)$bu * $br_num / (float)$ke_v * $fu_v * 100;
};

$kadar_1 = $g('kadar_1', $calc_kadar($baku_titran_1, $vt1, $hasil_pemb, $titran_kons, $n_setara, $fu1, $kes_nilai, $bu1, $br, $ke));
$kadar_2 = $g('kadar_2', $calc_kadar($baku_titran_2, $vt2, $hasil_pemb, $titran_kons, $n_setara, $fu2, $kes_nilai, $bu2, $br, $ke));

$kadar_rata_persen = $g('kadar_rata_persen', (is_numeric($kadar_1) && is_numeric($kadar_2)) ? (((float)$kadar_1 + (float)$kadar_2) / 2) : '');
$kadar_rata_mg     = $g('kadar_rata_mg', (is_numeric($kadar_rata_persen) && is_numeric($ke)) ? ((float)$kadar_rata_persen / 100 * (float)$ke) : '');

$rpd = $g('rpd', (is_numeric($kadar_1) && is_numeric($kadar_2) && is_numeric($kadar_rata_persen) && (float)$kadar_rata_persen != 0) ? (abs((float)$kadar_1 - (float)$kadar_2) / (float)$kadar_rata_persen * 100) : '');
$syarat_rpd = $g('syarat_rpd', (is_numeric($kadar_rata_persen) && (float)$kadar_rata_persen > 0) ? (0.5 * pow(2, (1 - (0.5 * log10((float)$kadar_rata_persen / 100))))) : '');
$lod_loq = $g('lod_loq', '-');

$pustaka_metode = !empty($hasil['pustaka_metode']) ? $hasil['pustaka_metode'] : $g('pustaka_metode', '-');
$syarat_kadar   = $g('syarat_kadar', !empty($hasil['acceptance_limit']) ? $hasil['acceptance_limit'] : '-');
$pustaka_syarat = $g('pustaka_syarat', $pustaka_metode);
$kesimpulan     = !empty($hasil['kesimpulan']) ? $hasil['kesimpulan'] : $g('kesimpulan', '-');

$nama_penguji  = !empty($penguji['nama_lengkap']) ? $penguji['nama_lengkap'] : '-';
$nama_penyelia = !empty($penyelia['nama_lengkap']) ? $penyelia['nama_lengkap'] : '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>LCP Titrimetri - <?= html_escape($kode_sampel) ?></title>
<style>
    @page { size: A4 portrait; margin: 12mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: #000; margin: 0; padding: 12px; }
    .no-print { text-align: right; margin-bottom: 10px; }
    .btn-print { padding: 6px 14px; background: #0f766e; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
    @media print { .no-print { display: none; } body { padding: 0; } }
    .hdr { text-align: center; font-weight: bold; margin-bottom: 8px; }
    .hdr .t1 { font-size: 13px; letter-spacing: 0.5px; }
    .hdr .t2 { font-size: 12px; margin-top: 2px; }
    .hdr .t3 { font-size: 11px; margin-top: 2px; font-weight: normal; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
    td, th { padding: 3px 5px; vertical-align: top; }
    .tbl-grid td, .tbl-grid th { border: 1px solid #000; }
    .tbl-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .bold { font-weight: bold; }
    .cb { display: inline-block; width: 11px; height: 11px; border: 1px solid #000; text-align: center; line-height: 11px; font-size: 9px; margin-right: 3px; }
    .sig-box { height: 48px; }
    .footer-note { font-size: 9px; margin-top: 6px; }
</style>
</head>
<body>
<div class="no-print">
    <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="hdr">
    <div class="t1">LAMPIRAN CATATAN PENGUJIAN</div>
    <div class="t2">TITRIMETRI</div>
    <div class="t3">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
</div>

<table>
    <tr>
        <td width="18%">Nama Sampel</td><td width="2%">:</td><td width="35%" class="bold"><?= html_escape($nama_sampel) ?></td>
        <td width="18%">No Kode Sampel</td><td width="2%">:</td><td width="25%" class="bold"><?= html_escape($kode_sampel) ?></td>
    </tr>
    <tr>
        <td></td><td></td><td></td>
        <td>No Bets</td><td>:</td><td><?= html_escape($no_bets) ?></td>
    </tr>
    <tr>
        <td>Zat yang Diuji</td><td>:</td><td class="bold"><?= html_escape($zat_diuji) ?></td>
        <td>Tanggal Uji</td><td>:</td><td><?= html_escape($tanggal_uji) ?></td>
    </tr>
    <tr>
        <td>Instrumen Titrasi</td><td>:</td>
        <td colspan="4">
            <span class="cb"><?= strpos($instrumen, 'buret') !== false ? 'v' : '&nbsp;' ?></span> Buret &nbsp;&nbsp;&nbsp;&nbsp;
            <span class="cb"><?= strpos($instrumen, 'potensiometri') !== false ? 'v' : '&nbsp;' ?></span> Potensiometri &nbsp;&nbsp;&nbsp;&nbsp;
            <span class="cb"><?= strpos($instrumen, 'karl') !== false ? 'v' : '&nbsp;' ?></span> Karl Fischer
        </td>
    </tr>
    <tr>
        <td>Merk Alat</td><td>:</td><td><?= html_escape($merk_alat) ?></td>
        <td>Tipe / Seri</td><td>:</td><td><?= html_escape($tipe_seri) ?></td>
    </tr>
    <tr>
        <td>Kondisi Analisis</td><td>:</td>
        <td colspan="4"><?= html_escape($kondisi) ?> &nbsp;&nbsp; | &nbsp;&nbsp; Kondisi adjusment : <?= html_escape($kondisi_adj) ?></td>
    </tr>
</table>

<table>
    <tr>
        <td width="18%">Titran</td><td width="2%">:</td><td width="35%"><?= html_escape($titran) ?> &nbsp;&nbsp; <?= html_escape($titran_kons) ?> N / M</td>
        <td width="18%">Pembakuan Tanggal</td><td width="2%">:</td><td width="25%"><?= html_escape($pembakuan_tgl) ?></td>
    </tr>
    <tr>
        <td>Hasil Pembakuan</td><td>:</td><td><?= html_escape($hasil_pemb) ?> N / M</td>
        <td colspan="3"><i>(Perhitungan pembakuan terlampir)</i></td>
    </tr>
    <tr>
        <td>Kesetaraan</td><td>:</td>
        <td colspan="4"><?= html_escape($kes_titran) ?> N / M setara dengan <b><?= html_escape($kes_nilai) ?></b> mg <?= html_escape($kes_zat) ?></td>
    </tr>
    <tr>
        <td>Indikator</td><td>:</td><td colspan="4"><?= html_escape($indikator) ?></td>
    </tr>
    <tr>
        <td>Baku Pembanding</td><td>:</td>
        <td colspan="4">
            <?= html_escape($baku_nama) ?> &nbsp;&nbsp;
            Nomor Kontrol: <?= html_escape($baku_kontrol) ?> &nbsp;&nbsp;
            Kadar: <?= html_escape($baku_kadar) ?> &nbsp;&nbsp;
            Susut Pengeringan/Kadar Air: <?= html_escape($baku_susut) ?>
        </td>
    </tr>
</table>

<table class="tbl-grid">
    <thead>
        <tr>
            <th rowspan="2" width="18%">Nama Zat</th>
            <th colspan="3">Bobot (satuan)</th>
            <th rowspan="2" width="14%">Faktor Pengenceran</th>
            <th rowspan="2" width="14%">Titran (ml)</th>
        </tr>
        <tr>
            <th width="18%">Wadah + Zat</th>
            <th width="18%">Wadah + Sisa</th>
            <th width="18%">Zat</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td rowspan="2" class="bold">Baku Pembanding</td>
            <td class="text-center">-</td>
            <td class="text-center">-</td>
            <td class="text-center">-</td>
            <td class="text-center"><?= html_escape($baku_fp_1) ?></td>
            <td class="text-center"><?= $fmt($baku_titran_1, 2) ?></td>
        </tr>
        <tr>
            <td class="text-center">-</td>
            <td class="text-center">-</td>
            <td class="text-center">-</td>
            <td class="text-center"><?= html_escape($baku_fp_2) ?></td>
            <td class="text-center"><?= $fmt($baku_titran_2, 2) ?></td>
        </tr>
        <tr>
            <td colspan="6" class="bold">Zat Uji</td>
        </tr>
        <tr>
            <td class="text-center">1.</td>
            <td class="text-center"><?= $fmt($wz1, 2) ?></td>
            <td class="text-center"><?= $fmt($ws1, 2) ?></td>
            <td class="text-center"><?= $fmt($bu1, 2) ?></td>
            <td class="text-center"><?= html_escape($fu1) ?></td>
            <td class="text-center"><?= $fmt($vt1, 2) ?></td>
        </tr>
        <tr>
            <td class="text-center">2.</td>
            <td class="text-center"><?= $fmt($wz2, 2) ?></td>
            <td class="text-center"><?= $fmt($ws2, 2) ?></td>
            <td class="text-center"><?= $fmt($bu2, 2) ?></td>
            <td class="text-center"><?= html_escape($fu2) ?></td>
            <td class="text-center"><?= $fmt($vt2, 2) ?></td>
        </tr>
    </tbody>
</table>

<table>
    <tr>
        <td width="18%" class="bold">Rumus Perhitungan</td><td width="2%">:</td>
        <td>Kadar = ((V EDTA x N EDTA) - (V ZnSO4 x N ZnSO4)) / N~ x <?= html_escape($kes_nilai) ?> / BU x BR / Ke x Fu x 100%</td>
    </tr>
</table>

<table class="tbl-grid">
    <thead>
        <tr>
            <th>No.</th>
            <th>V EDTA</th>
            <th>V ZnSO4</th>
            <th>N EDTA</th>
            <th>N ZnSO4</th>
            <th>N~</th>
            <th>Fu</th>
            <th>~</th>
            <th>Bu</th>
            <th>Br</th>
            <th>Ke</th>
            <th>Kadar (%)</th>
        </tr>
    </thead>
    <tbody>
        <tr class="text-center">
            <td>1</td>
            <td><?= $fmt($baku_titran_1, 2) ?></td>
            <td><?= $fmt($vt1, 2) ?></td>
            <td><?= html_escape($hasil_pemb) ?></td>
            <td><?= html_escape($titran_kons) ?></td>
            <td><?= html_escape($n_setara) ?></td>
            <td><?= html_escape($fu1) ?></td>
            <td><?= html_escape($kes_nilai) ?></td>
            <td><?= $fmt($bu1, 2) ?></td>
            <td><?= html_escape($br) ?></td>
            <td><?= html_escape($ke) ?></td>
            <td class="bold"><?= $fmt($kadar_1, 2) ?></td>
        </tr>
        <tr class="text-center">
            <td>2</td>
            <td><?= $fmt($baku_titran_2, 2) ?></td>
            <td><?= $fmt($vt2, 2) ?></td>
            <td><?= html_escape($hasil_pemb) ?></td>
            <td><?= html_escape($titran_kons) ?></td>
            <td><?= html_escape($n_setara) ?></td>
            <td><?= html_escape($fu2) ?></td>
            <td><?= html_escape($kes_nilai) ?></td>
            <td><?= $fmt($bu2, 2) ?></td>
            <td><?= html_escape($br) ?></td>
            <td><?= html_escape($ke) ?></td>
            <td class="bold"><?= $fmt($kadar_2, 2) ?></td>
        </tr>
    </tbody>
</table>

<table>
    <tr>
        <td width="22%">Hasil Uji &plusmn; Ketidakpastian</td><td width="2%">:</td>
        <td width="20%">Kadar rata-rata</td><td width="2%">=</td>
        <td width="24%" class="bold"><?= $fmt($kadar_rata_persen, 2) ?> %</td>
        <td width="30%">Simple Acceptance/Guard Band*</td>
    </tr>
    <tr>
        <td></td><td></td><td></td><td>=</td>
        <td class="bold"><?= $fmt($kadar_rata_mg, 2) ?> mg/tablet</td><td></td>
    </tr>
    <tr>
        <td>RPD/RSD*</td><td>:</td><td colspan="4"><?= $fmt($rpd, 2) ?> %</td>
    </tr>
    <tr>
        <td>Syarat RPD / RSD*</td><td>:</td><td colspan="4">(Syarat (1/2 CV Horwitch) &lt; <?= $fmt($syarat_rpd, 2) ?> %)</td>
    </tr>
    <tr>
        <td>LOD / LOQ</td><td>:</td><td colspan="4"><?= html_escape($lod_loq) ?></td>
    </tr>
    <tr>
        <td>Pustaka metode</td><td>:</td><td colspan="2"><?= html_escape($pustaka_metode) ?></td>
        <td colspan="2">Syarat : <?= html_escape($syarat_kadar) ?></td>
    </tr>
    <tr>
        <td>Pustaka persyaratan</td><td>:</td><td colspan="4"><?= html_escape($pustaka_syarat) ?></td>
    </tr>
    <tr>
        <td class="bold">Kesimpulan</td><td>:</td><td colspan="4" class="bold"><?= html_escape($kesimpulan) ?></td>
    </tr>
</table>

<table style="margin-top: 10px;">
    <tr>
        <td width="50%">Penguji :</td>
        <td width="50%">Diperiksa Penyelia/Verifikator :</td>
    </tr>
    <tr>
        <td class="sig-box">
            <?php if (!empty($ttd_penguji_data)): ?>
                <img src="<?= $ttd_penguji_data ?>" style="max-height:42px;">
            <?php endif; ?>
        </td>
        <td class="sig-box">
            <?php if (!empty($ttd_penyelia_data)): ?>
                <img src="<?= $ttd_penyelia_data ?>" style="max-height:42px;">
            <?php endif; ?>
        </td>
    </tr>
    <tr>
        <td>Nama dan Paraf : <b><?= html_escape($nama_penguji) ?></b></td>
        <td>Nama dan Paraf : <b><?= html_escape($nama_penyelia) ?></b></td>
    </tr>
    <tr>
        <td>Tanggal Laporan : <?= html_escape($tgl_laporan) ?></td>
        <td>Tanggal : <?= html_escape($tgl_laporan) ?></td>
    </tr>
</table>

<div class="footer-note">
    <table style="margin:0;">
        <tr>
            <td width="60%">Ket: *Coret yang tidak perlu</td>
            <td width="40%" class="text-right">Lembar...&hellip;dari...&hellip;.halaman</td>
        </tr>
        <tr>
            <td colspan="2" class="bold">POM-06.02/CFM.01/SOP.01/F.01A.07</td>
        </tr>
    </table>
</div>
</body>
</html>
