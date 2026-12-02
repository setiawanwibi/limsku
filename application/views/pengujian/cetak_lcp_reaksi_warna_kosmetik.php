<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$d = isset($hasil['data_pengujian']) && is_array($hasil['data_pengujian']) ? $hasil['data_pengujian'] : (isset($hasil['hasil']) && is_array($hasil['hasil']) ? $hasil['hasil'] : array());
$val = function ($key, $default = '') use ($d) {
    return (!isset($d[$key]) || $d[$key] === '' || $d[$key] === null) ? $default : $d[$key];
};

$nama_sampel  = $sesi['nama_sampel'] ?? ($hasil['nama_sampel'] ?? '-');
$no_kode      = $sesi['kode_sampel'] ?? ($sesi['no_kode_sampel'] ?? '-');
$no_bets      = $sesi['no_bets'] ?? ($d['no_bets'] ?? '-');
$zat_uji_nama = $hasil['nama_pengujian'] ?? ($sesi['nama_pengujian'] ?? 'Identifikasi Reaksi Warna / Pengendapan');
$tgl_uji_raw  = $hasil['tanggal_uji'] ?? ($sesi['tanggal_uji'] ?? ($sesi['created_at'] ?? ''));
$tgl_uji      = !empty($tgl_uji_raw) ? date('d-m-Y', strtotime($tgl_uji_raw)) : '-';

$rows_rw = isset($d['tabel_reaksi_warna']) && is_array($d['tabel_reaksi_warna']) ? $d['tabel_reaksi_warna'] : array();
$nama_analis   = $sesi['nama_analis'] ?? ($hasil['nama_analis'] ?? '-');
$nip_analis    = $sesi['nip_analis'] ?? '';
$nama_penyelia = $sesi['nama_penyelia'] ?? ($hasil['nama_penyelia'] ?? '-');
$nip_penyelia  = $sesi['nip_penyelia'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP Reaksi Warna Kosmetik - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 8mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 8.5pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
        .no-print { width: 210mm; margin: 0 auto 10px auto; display: flex; justify-content: flex-end; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 8mm 10mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: transparent; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; width: 100%; min-height: auto; padding: 0; margin: 0; } }
        .header-kop { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 8px; }
        .header-kop .logo { width: 68px; text-align: left; }
        .header-kop .logo img { max-width: 60px; max-height: 48px; }
        .header-kop .titles { flex: 1; text-align: center; }
        .header-kop .doc-no { font-size: 7.5pt; text-align: right; font-weight: bold; }
        .header-kop .title-1 { font-size: 10.5pt; font-weight: bold; }
        .header-kop .title-2 { font-size: 11pt; font-weight: bold; margin-top: 2px; }
        .table-info { width: 100%; border-collapse: collapse; font-size: 8pt; margin-bottom: 6px; }
        .table-info td { padding: 2px 4px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 8pt; margin: 6px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 4px 6px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tb { font-weight: bold; } .tc { text-align: center; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 8.5pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px; }
    </style>
</head>
<body>
    <div class="no-print"><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="page-container">
        <div class="header-kop">
            <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
            <div class="titles">
                <div class="doc-no">POM-06.02/CFM.01/SOP.01/F.01A.08</div>
                <div class="title-1">LAMPIRAN CATATAN PENGUJIAN</div>
                <div class="title-2">IDENTIFIKASI REAKSI WARNA / PENGENDAPAN — KOSMETIK</div>
            </div>
            <div style="width:68px;"></div>
        </div>

        <table class="table-info">
            <tr>
                <td style="width:18%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:30%;" class="tb"><?php echo html_escape($nama_sampel); ?></td>
                <td style="width:18%;">No. Kode Sampel</td><td style="width:2%;">:</td><td style="width:30%;" class="tb"><?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td>Zat yang diuji</td><td>:</td><td class="tb"><?php echo html_escape($zat_uji_nama); ?></td>
                <td>No. Bets</td><td>:</td><td><?php echo html_escape($no_bets); ?></td>
            </tr>
            <tr>
                <td>Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
                <td>Baku Pembanding</td><td>:</td><td><?php echo html_escape($val('baku_pembanding', '-')); ?></td>
            </tr>
        </table>

        <table class="table-grid">
            <thead>
                <tr>
                    <th style="width:6%;">No</th>
                    <th style="width:24%;">Zat / Pereaksi</th>
                    <th style="width:24%;">Pengamatan Baku / Kontrol (+)</th>
                    <th style="width:24%;">Pengamatan Sampel</th>
                    <th style="width:22%;">Hasil / Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows_rw)): ?>
                    <?php foreach ($rows_rw as $idx => $rw): ?>
                        <tr>
                            <td class="tc"><?php echo $idx + 1; ?></td>
                            <td class="tb"><?php echo html_escape($rw['pereaksi'] ?? ($rw['tahap'] ?? ($rw['parameter'] ?? '-'))); ?></td>
                            <td><?php echo html_escape($rw['baku'] ?? ($rw['kontrol_positif'] ?? '-')); ?></td>
                            <td><?php echo html_escape($rw['sampel'] ?? ($rw['pengamatan'] ?? '-')); ?></td>
                            <td class="tc tb"><?php echo html_escape($rw['hasil'] ?? ($rw['keterangan'] ?? '-')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="tc">-</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="table-grid">
            <tr><td style="width:30%;" class="tb">Hasil Uji (Identifikasi)</td><td><?php echo html_escape($val('hasil_uji_identifikasi', $val('hasil_uji_kadar_akhir', '-'))); ?></td></tr>
            <tr><td class="tb">Pustaka Metode / Persyaratan</td><td><?php echo html_escape($val('pustaka_metode', '-')); ?> | <?php echo html_escape($val('pustaka_persyaratan', '-')); ?></td></tr>
            <tr><td class="tb">Syarat</td><td><?php echo nl2br(html_escape($val('syarat', '-'))); ?></td></tr>
            <tr><td class="tb">Kesimpulan</td><td class="tb" style="font-size:9pt;"><?php echo html_escape($val('kesimpulan', $hasil['kesimpulan'] ?? '-')); ?></td></tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>Mengetahui,<br>Penyelia / Pengawas Mutu<div style="height:50px;"></div><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_penyelia); ?></div><?php if (!empty($nip_penyelia)): ?><div>NIP. <?php echo html_escape($nip_penyelia); ?></div><?php endif; ?></td>
                <td>Bandar Lampung, <?php echo html_escape($tgl_uji); ?><br>Analis Penguji<div style="height:50px;"></div><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_analis); ?></div><?php if (!empty($nip_analis)): ?><div>NIP. <?php echo html_escape($nip_analis); ?></div><?php endif; ?></td>
            </tr>
        </table>
    </div>
</body>
</html>
