<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$d = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (!is_array($d)) $d = array();
if (isset($d['parameter_values']) && is_array($d['parameter_values'])) {
    $d = array_merge($d, $d['parameter_values']);
}
if (empty($d) && isset($hasil['data_pengujian']) && is_array($hasil['data_pengujian'])) {
    $d = $hasil['data_pengujian'];
} elseif (empty($d) && isset($hasil['hasil']) && is_array($hasil['hasil'])) {
    $d = $hasil['hasil'];
}

$val = function ($key, $default = '') use ($d) {
    if (!isset($d[$key]) || $d[$key] === '' || $d[$key] === null) return $default;
    return $d[$key];
};
$fmt = function ($num, $dec = 4, $empty = '-') {
    if ($num === null || $num === '' || !is_numeric($num)) return $empty;
    return number_format((float)$num, $dec, '.', ',');
};

$nama_sampel  = $sampel['nama_sampel'] ?? ($sesi['nama_sampel'] ?? ($hasil['nama_sampel'] ?? '-'));
$no_kode      = $sampel['kode_sampel_manual'] ?? ($sampel['kode_sampel'] ?? ($sesi['kode_sampel'] ?? '-'));
$no_bets      = $sampel['no_bets'] ?? ($sesi['no_bets'] ?? ($d['no_bets'] ?? '-'));
$zat_uji_nama = $hasil['parameter_uji'] ?? ($hasil['nama_pengujian'] ?? ($sesi['nama_pengujian'] ?? 'Logam ' . $val('elemen', 'Hg')));
$tgl_uji_raw  = $hasil['tanggal_uji'] ?? ($sesi['tanggal_mulai'] ?? ($sesi['tanggal_uji'] ?? ($sesi['created_at'] ?? '')));
$tgl_uji      = !empty($tgl_uji_raw) ? date('d-m-Y', strtotime($tgl_uji_raw)) : '-';

$rows_kerja  = isset($d['tabel_baku_kerja']) && is_array($d['tabel_baku_kerja']) ? $d['tabel_baku_kerja'] : array();
$rows_uji    = isset($d['tabel_zat_uji']) && is_array($d['tabel_zat_uji']) ? $d['tabel_zat_uji'] : array();
$rows_spiked = isset($d['tabel_spiked_sample']) && is_array($d['tabel_spiked_sample']) ? $d['tabel_spiked_sample'] : array();

$nama_analis   = $penguji['nama_lengkap'] ?? ($sesi['nama_analis'] ?? ($hasil['nama_analis'] ?? '-'));
$nip_analis    = $penguji['nip'] ?? ($sesi['nip_analis'] ?? '');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_penyelia'] ?? ($hasil['nama_penyelia'] ?? '-'));
$nip_penyelia  = $verifier['nip'] ?? ($sesi['nip_penyelia'] ?? '');
$ttd_analis    = !empty($signature_penguji['signature_image']) ? $signature_penguji['signature_image'] : '';
$ttd_penyelia  = !empty($signature_verifier['signature_image']) ? $signature_verifier['signature_image'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP AAS Kosmetik - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 8mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 8pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
        .no-print { width: 210mm; margin: 0 auto 10px auto; display: flex; justify-content: flex-end; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 8mm 10mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: transparent; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; width: 100%; min-height: auto; padding: 0; margin: 0; } }
        .header-kop { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 6px; }
        .header-kop .logo { width: 68px; text-align: center; }
        .header-kop .logo img { width: 58px; height: auto; }
        .header-kop .titles { flex: 1; text-align: center; }
        .header-kop .doc-no { font-size: 7.5pt; text-align: right; font-weight: bold; margin-bottom: 2px; }
        .header-kop .title-1 { font-size: 10pt; font-weight: bold; }
        .header-kop .title-2 { font-size: 10.5pt; font-weight: bold; margin-top: 2px; }
        .table-info { width: 100%; border-collapse: collapse; font-size: 7.5pt; margin-bottom: 5px; }
        .table-info td { padding: 1.5px 3px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 7.2pt; margin: 4px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 2px 4px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tc { text-align: center; } .tr { text-align: right; } .tb { font-weight: bold; }
        .sec-title { font-weight: bold; font-size: 8pt; margin-top: 6px; margin-bottom: 2px; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 8pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px; }
    </style>
</head>
<body>
    <div class="no-print"><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="page-container">
        <div class="header-kop">
            <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
            <div class="titles">
                <div class="doc-no">POM-06.02/CFM.01/SOP.01/F.01A.14</div>
                <div class="title-1">LAMPIRAN CATATAN PENGUJIAN</div>
                <div class="title-2">SPEKTROFOTOMETRI SERAPAN ATOM (AAS)</div>
                <div style="font-size:8.5pt;font-weight:bold;margin-top:2px;">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
            </div>
            <div style="width:68px;"></div>
        </div>

        <table class="table-info">
            <tr>
                <td style="width:16%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($nama_sampel); ?></td>
                <td style="width:16%;">No. Kode Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td>Zat yang diuji</td><td>:</td><td class="tb"><?php echo html_escape($zat_uji_nama); ?></td>
                <td>No. Bets</td><td>:</td><td><?php echo html_escape($no_bets); ?></td>
            </tr>
            <tr>
                <td>Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
                <td>Elemen / λ</td><td>:</td><td><?php echo html_escape($val('elemen', 'Hg') . ' / ' . $val('wavelength', '253 nm')); ?></td>
            </tr>
        </table>

        <table class="table-info" style="border: 1px solid #000; padding: 3px;">
            <tr>
                <td style="width:18%;">Merk / Tipe Alat</td><td style="width:2%;">:</td>
                <td style="width:30%;"><?php echo html_escape($val('alat_merk', 'Shimadzu') . ' / ' . $val('alat_tipe', 'AA-7800')); ?></td>
                <td style="width:18%;">Metode AAS</td><td style="width:2%;">:</td>
                <td style="width:30%;"><?php echo html_escape($val('metode_aas', '-')); ?></td>
            </tr>
            <tr>
                <td>Baku Pembanding</td><td>:</td><td><?php echo html_escape($val('baku_pembanding', '-')); ?></td>
                <td>Pelarut</td><td>:</td><td><?php echo html_escape($val('pelarut', 'Akuades')); ?></td>
            </tr>
            <tr>
                <td>Larutan Pereduksi</td><td>:</td><td colspan="4"><?php echo html_escape($val('larutan_pereduksi', '-')); ?></td>
            </tr>
        </table>

        <div class="sec-title">1. Deret Baku Kerja &amp; Blanko</div>
        <table class="table-grid">
            <thead>
                <tr><th>Larutan</th><th>Faktor Pengenceran</th><th>Konsentrasi (µg/L)</th><th>Serapan (Au)</th></tr>
            </thead>
            <tbody>
                <tr><td>Blanko Baku</td><td class="tc">-</td><td class="tc">-</td><td class="tr"><?php echo html_escape($val('blanko_baku_abs', '0')); ?></td></tr>
                <tr><td class="tb">Baku Pembanding Induk</td><td class="tc">-</td><td class="tr tb"><?php echo html_escape($val('baku_induk_ugl', '1000000')); ?></td><td class="tc">-</td></tr>
                <?php foreach ($rows_kerja as $rk): ?>
                    <tr>
                        <td><?php echo html_escape($rk['tahap'] ?? ''); ?></td>
                        <td class="tc"><?php echo html_escape($rk['faktor_pengenceran'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($rk['konsentrasi'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($rk['serapan'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr><td>Blanko Sampel</td><td class="tc">-</td><td class="tc">-</td><td class="tr"><?php echo html_escape($val('blanko_sampel_abs', '0')); ?></td></tr>
            </tbody>
        </table>

        <div class="sec-title">2. Penimbangan &amp; Pengukuran Zat Uji (Duplo)</div>
        <table class="table-grid">
            <thead>
                <tr><th>Replikasi</th><th>Wadah + Zat (g)</th><th>Wadah + Sisa (g)</th><th>Bobot Bersih Bu (g)</th><th>FP (Fu)</th><th>Serapan (Au)</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows_uji as $ru): ?>
                    <tr>
                        <td class="tb"><?php echo html_escape($ru['replikasi'] ?? ''); ?></td>
                        <td class="tr"><?php echo html_escape($ru['wadah_zat'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($ru['wadah_sisa'] ?? '-'); ?></td>
                        <td class="tr tb"><?php echo html_escape($ru['bobot_bersih'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($ru['faktor_pengenceran'] ?? '-'); ?></td>
                        <td class="tr tb"><?php echo html_escape($ru['serapan'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="sec-title">3. Regresi Linear &amp; Perhitungan Kadar</div>
        <table class="table-grid">
            <tr><td style="width:35%;" class="tb">Persamaan Regresi (y = a + bx)</td><td><?php echo html_escape($val('persamaan_regresi', '-')); ?> | r = <?php echo $fmt($val('koefisien_korelasi'), 5); ?></td></tr>
            <tr><td class="tb">Rumus Kadar (mg/kg)</td><td>((Au - a) / b) × Fu × 0.001 / Bu</td></tr>
            <tr><td class="tb">Kadar Uji 1 / Uji 2</td><td><?php echo $fmt($val('kadar_replikasi_1'), 4); ?> mg/kg / <?php echo $fmt($val('kadar_replikasi_2'), 4); ?> mg/kg</td></tr>
            <tr><td class="tb">Rata-rata Kadar</td><td class="tb"><?php echo $fmt($val('kadar_rata_mg'), 4); ?> mg/kg</td></tr>
            <tr><td class="tb">RPD / Syarat 1/2 CV Horwitz</td><td><?php echo $fmt($val('rpd'), 2); ?>% / <?php echo $fmt($val('syarat_horwitz'), 2); ?>%</td></tr>
            <tr><td class="tb">Hasil Uji ± Ketidakpastian</td><td class="tb"><?php echo html_escape($val('hasil_uji_kadar_akhir', '-')); ?></td></tr>
            <tr><td class="tb">LOD / LOQ</td><td><?php echo html_escape($val('lod_nilai', '-')); ?></td></tr>
            <tr><td class="tb">Pustaka Metode / Persyaratan</td><td><?php echo html_escape($val('pustaka_metode', '-')); ?> | <?php echo html_escape($val('pustaka_persyaratan', '-')); ?></td></tr>
            <tr><td class="tb">Syarat</td><td><?php echo nl2br(html_escape($val('syarat', '-'))); ?></td></tr>
            <tr><td class="tb">Kesimpulan</td><td class="tb" style="font-size:8.5pt;"><?php echo html_escape($val('kesimpulan', $hasil['kesimpulan'] ?? '-')); ?></td></tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>Mengetahui,<br>Penyelia / Pengawas Mutu<?php if (!empty($ttd_penyelia)): ?><img src="<?php echo html_escape($ttd_penyelia); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Penyelia"><?php else: ?><div style="height:48px;"></div><?php endif; ?><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_penyelia); ?></div><?php if (!empty($nip_penyelia)): ?><div>NIP. <?php echo html_escape($nip_penyelia); ?></div><?php endif; ?></td>
                <td>Bandar Lampung, <?php echo html_escape($tgl_uji); ?><br>Analis Penguji<?php if (!empty($ttd_analis)): ?><img src="<?php echo html_escape($ttd_analis); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Analis"><?php else: ?><div style="height:48px;"></div><?php endif; ?><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_analis); ?></div><?php if (!empty($nip_analis)): ?><div>NIP. <?php echo html_escape($nip_analis); ?></div><?php endif; ?></td>
            </tr>
        </table>
        <?php
        $lampiran_path = APPPATH . 'views/pengujian/partials_lampiran_lcp.php';
        if (file_exists($lampiran_path)) {
            include $lampiran_path;
        }
        ?>
    </div>
</body>
</html>
