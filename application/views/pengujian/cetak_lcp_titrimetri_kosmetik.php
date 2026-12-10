<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$d = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (!is_array($d)) $d = array();
if (isset($d['parameter_values']) && is_array($d['parameter_values'])) {
    $d = array_merge($d, $d['parameter_values']);
}

$val = function ($k, $default = '-') use ($d) {
    if (!isset($d[$k]) || $d[$k] === '' || $d[$k] === null) return $default;
    return is_scalar($d[$k]) ? (string)$d[$k] : $default;
};

$nama_sampel  = $sampel['nama_sampel'] ?? '-';
$no_kode      = $sampel['kode_sampel_manual'] ?? '-';
$no_bets      = $sampel['no_bets'] ?? '-';
$tgl_uji      = !empty($sesi['tanggal_mulai']) ? date('d-m-Y', strtotime($sesi['tanggal_mulai'])) : date('d-m-Y');
$zat_uji_nama = $hasil['parameter_uji'] ?? 'Titrimetri';

$rows_titrasi = isset($d['tabel_titrasi']) && is_array($d['tabel_titrasi']) ? $d['tabel_titrasi'] : array();
$rows_baku    = isset($d['tabel_baku_pembanding']) && is_array($d['tabel_baku_pembanding']) ? $d['tabel_baku_pembanding'] : array();
$rows_uji     = isset($d['tabel_zat_uji']) && is_array($d['tabel_zat_uji']) ? $d['tabel_zat_uji'] : array();

$nama_analis   = $penguji['nama_lengkap'] ?? ($sesi['nama_analis'] ?? '-');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_penyelia'] ?? '-');
$ttd_analis    = !empty($signature_penguji['signature_image']) ? $signature_penguji['signature_image'] : '';
$ttd_penyelia  = !empty($signature_verifier['signature_image']) ? $signature_verifier['signature_image'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP Titrimetri Kosmetik - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 10mm 12mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 9pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
        .no-print { width: 210mm; margin: 0 auto 10px auto; display: flex; justify-content: flex-end; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 10mm 12mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: transparent; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; width: 100%; min-height: auto; padding: 0; margin: 0; } }
        .header-kop { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 8px; }
        .header-kop .logo { width: 68px; text-align: center; }
        .header-kop .logo img { width: 58px; height: auto; }
        .header-kop .titles { flex: 1; text-align: center; }
        .header-kop .doc-no { font-size: 7.5pt; text-align: right; font-weight: bold; margin-bottom: 2px; }
        .header-kop .title-1 { font-size: 10.5pt; font-weight: bold; }
        .header-kop .title-2 { font-size: 11pt; font-weight: bold; margin-top: 2px; }
        .header-kop .subtitle { font-size: 8.5pt; font-weight: bold; margin-top: 2px; }
        .table-info { width: 100%; border-collapse: collapse; font-size: 8.5pt; margin-bottom: 8px; }
        .table-info td { padding: 2px 4px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 8pt; margin: 6px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 3px 5px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tc { text-align: center; } .tr { text-align: right; } .tb { font-weight: bold; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 18px; font-size: 8.5pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px; }
    </style>
</head>
<body>
    <div class="no-print"><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="page-container">
        <div class="header-kop">
            <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
            <div class="titles">
                <div class="doc-no">POM-06.02/CFM.01/SOP.01/F.01A.07</div>
                <div class="title-1">LAMPIRAN CATATAN PENGUJIAN</div>
                <div class="title-2">TITRIMETRI</div>
                <div class="subtitle">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
            </div>
            <div style="width:68px;"></div>
        </div>

        <table class="table-info">
            <tr>
                <td style="width:18%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($nama_sampel); ?></td>
                <td style="width:18%;">No. Kode Sampel</td><td style="width:2%;">:</td><td style="width:28%;" class="tb"><?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td>No. Bets</td><td>:</td><td><?php echo html_escape($no_bets); ?></td>
                <td>Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
            </tr>
            <tr>
                <td>Zat yang diuji</td><td>:</td><td colspan="4" class="tb"><?php echo html_escape($zat_uji_nama); ?></td>
            </tr>
        </table>

        <table class="table-info" style="border-top: 1px solid #000; border-bottom: 1px solid #000; padding: 4px 0;">
            <tr>
                <td style="width:22%;">Metode / Instrumen Titrasi</td><td style="width:2%;">:</td><td style="width:28%;"><?php echo html_escape($val('instrumen_titrasi', $val('metode_titrasi', '-'))); ?></td>
                <td style="width:18%;">Titran</td><td style="width:2%;">:</td><td style="width:28%;"><?php echo html_escape($val('titran_nama', $val('titran', '-'))); ?></td>
            </tr>
            <tr>
                <td>Normalitas / Pembakuan</td><td>:</td><td><?php echo html_escape($val('hasil_pembakuan_n', $val('normalitas', '-'))); ?> N/M</td>
                <td>Indikator</td><td>:</td><td><?php echo html_escape($val('indikator', '-')); ?></td>
            </tr>
            <tr>
                <td>Merk / Tipe Alat</td><td>:</td><td><?php echo html_escape($val('merk_alat', '-') . ' / ' . $val('tipe_seri', '-')); ?></td>
                <td>Kesetaraan</td><td>:</td><td><?php echo html_escape($val('kesetaraan_mg', $val('kesetaraan', '-'))); ?> mg/mL</td>
            </tr>
        </table>

        <table class="table-grid">
            <thead>
                <tr>
                    <th rowspan="2" style="width:24%;">Keterangan / Replikasi</th>
                    <th colspan="3">Bobot Sampel (g / mg)</th>
                    <th rowspan="2" style="width:14%;">Volume Titran (mL)</th>
                    <th rowspan="2" style="width:14%;">Volume Blanko (mL)</th>
                    <th rowspan="2" style="width:14%;">Kadar (%)</th>
                </tr>
                <tr>
                    <th style="width:11%;">Wadah + zat</th>
                    <th style="width:11%;">Wadah + sisa</th>
                    <th style="width:12%;">Bobot bersih</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $all_rows = !empty($rows_titrasi) ? $rows_titrasi : (!empty($rows_uji) ? $rows_uji : array());
                if (!empty($all_rows)):
                    foreach ($all_rows as $idx => $r):
                ?>
                    <tr>
                        <td><?php echo html_escape($r['bagian'] ?? ($r['keterangan'] ?? ($r['nama_zat'] ?? ('Replikasi ' . ($idx + 1))))); ?></td>
                        <td class="tr"><?php echo html_escape($r['wadah_zat'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($r['wadah_sisa'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($r['bobot_bersih'] ?? ($r['bobot'] ?? '-')); ?></td>
                        <td class="tr"><?php echo html_escape($r['volume_titran'] ?? ($r['vol_titran'] ?? ($r['volume'] ?? '-'))); ?></td>
                        <td class="tr"><?php echo html_escape($r['faktor_pengenceran'] ?? ($r['vol_blanko'] ?? '-')); ?></td>
                        <td class="tr tb"><?php echo html_escape($r['kadar_persen'] ?? ($r['kadar'] ?? '-')); ?></td>
                    </tr>
                <?php
                    endforeach;
                else:
                ?>
                    <tr><td>Replikasi 1</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                    <tr><td>Replikasi 2</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="table-grid" style="margin-top:8px;">
            <tr>
                <td style="width:28%;" class="tb">Kadar Rata-rata / RPD</td>
                <td><?php echo html_escape($val('rata_kadar_sampel', $val('kadar_rata_rata', $val('hasil_uji', '-')))); ?> % (RPD: <?php echo html_escape($val('nilai_rpd', '-')); ?> % | Syarat: <?php echo html_escape($val('syarat_horwitz', '-')); ?> %)</td>
            </tr>
            <tr>
                <td class="tb">Pustaka Metode / Persyaratan</td>
                <td><?php echo html_escape($val('pustaka_metode', '-')); ?> | <?php echo html_escape($val('pustaka_persyaratan', '-')); ?></td>
            </tr>
            <tr>
                <td class="tb">Syarat</td>
                <td><?php echo html_escape($val('syarat_teks', $val('syarat_kriteria', '-'))); ?></td>
            </tr>
            <tr>
                <td class="tb">Kesimpulan</td>
                <td class="tb"><?php echo html_escape($val('kesimpulan_akhir', $hasil['kesimpulan'] ?? 'Belum Disimpulkan')); ?></td>
            </tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>
                    Mengetahui,<br>Penyelia / Pengawas Mutu
                    <?php if (!empty($ttd_penyelia)): ?><img src="<?php echo html_escape($ttd_penyelia); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Penyelia"><?php else: ?><div style="height:48px;"></div><?php endif; ?>
                    <u><?php echo html_escape($nama_penyelia); ?></u>
                </td>
                <td>
                    Bandar Lampung, <?php echo html_escape($tgl_uji); ?><br>Analis Penguji
                    <?php if (!empty($ttd_analis)): ?><img src="<?php echo html_escape($ttd_analis); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Analis"><?php else: ?><div style="height:48px;"></div><?php endif; ?>
                    <u><?php echo html_escape($nama_analis); ?></u>
                </td>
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
