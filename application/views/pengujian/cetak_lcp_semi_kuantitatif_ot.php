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
$no_kode      = $sampel['kode_sampel_manual'] ?? ($sampel['kode_sampel'] ?? '-');
$tgl_terima   = !empty($sampel['tanggal_terima']) ? date('d-m-Y', strtotime($sampel['tanggal_terima'])) : '-';
$tgl_uji      = !empty($sesi['tanggal_mulai']) ? date('d-m-Y', strtotime($sesi['tanggal_mulai'])) : date('d-m-Y');
$rows_tahapan = isset($d['tabel_tahapan']) && is_array($d['tabel_tahapan']) ? $d['tabel_tahapan'] : array();

$nama_analis   = $penguji['nama_lengkap'] ?? ($sesi['nama_analis'] ?? '-');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_penyelia'] ?? '-');
$ttd_analis    = !empty($signature_penguji['signature_image']) ? $signature_penguji['signature_image'] : '';
$ttd_penyelia  = !empty($signature_verifier['signature_image']) ? $signature_verifier['signature_image'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP Cemaran Mikroba Semi Kuantitatif OT - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 landscape; margin: 8mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 8pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
        .no-print { width: 297mm; margin: 0 auto 10px auto; display: flex; justify-content: flex-end; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 297mm; min-height: 210mm; margin: 0 auto; background: #fff; padding: 8mm 10mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: transparent; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; width: 100%; min-height: auto; padding: 0; margin: 0; } }
        .header-kop { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 6px; }
        .header-kop .logo { width: 68px; text-align: center; }
        .header-kop .logo img { width: 58px; height: auto; }
        .header-kop .titles { flex: 1; text-align: center; }
        .header-kop .doc-no { font-size: 7.5pt; text-align: right; font-weight: bold; }
        .header-kop .title-1 { font-size: 10pt; font-weight: bold; }
        .header-kop .title-2 { font-size: 10.5pt; font-weight: bold; margin-top: 2px; }
        .table-info { width: 100%; border-collapse: collapse; font-size: 7.8pt; margin-bottom: 5px; }
        .table-info td { padding: 1.5px 4px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 7.2pt; margin: 5px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 2.5px 4px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tc { text-align: center; } .tb { font-weight: bold; }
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
                <div class="doc-no">POM-06.02/CFM.01/SOP.01/F.01B.09</div>
                <div class="title-1">LAMPIRAN CATATAN PENGUJIAN</div>
                <div class="title-2">CEMARAN MIKROBA SEMI KUANTITATIF PADA SEDIAAN FARMASI</div>
                <div style="font-size:8.2pt;font-weight:bold;">Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung</div>
            </div>
            <div style="width:68px;"></div>
        </div>

        <table class="table-info">
            <tr>
                <td style="width:16%;">Nama Sampel Uji</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($nama_sampel); ?></td>
                <td style="width:16%;">No. Kode Sampel Uji</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td>Target Parameter</td><td>:</td><td class="tb"><?php echo html_escape($val('target_parameter', '-')); ?></td>
                <td>Tanggal Diterima / Mulai Uji</td><td>:</td><td><?php echo html_escape($tgl_terima . ' / ' . $tgl_uji); ?></td>
            </tr>
            <tr>
                <td>Pelarut / Mikroba Baku</td><td>:</td><td><?php echo html_escape($val('pelarut_sesuai', '-') . ' | ' . $val('mikroba_baku', '-')); ?></td>
                <td>Homogenisasi Awal</td><td>:</td><td><?php echo html_escape($val('bobot_sampel', '10') . ' g/mL dalam ' . $val('vol_pelarut', '90') . ' mL'); ?></td>
            </tr>
        </table>

        <table class="table-grid">
            <thead>
                <tr>
                    <th>Tanggal</th><th>Tahapan Uji</th><th>Media</th><th>Inkubasi (Suhu/Waktu)</th>
                    <th>Kesesuaian Metode</th><th>Kontrol Positif</th><th>Kontrol Media</th>
                    <th>0,1 g/mL</th><th>0,01 g/mL</th><th>0,001 g/mL</th><th>0,0001 g/mL</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows_tahapan as $r): ?>
                    <tr>
                        <td class="tc"><?php echo html_escape($r['tanggal'] ?? '-'); ?></td>
                        <td class="tb"><?php echo html_escape($r['tahapan'] ?? '-'); ?></td>
                        <td><?php echo html_escape($r['media'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['suhu_waktu'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['kesesuaian'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['kontrol_positif'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['kontrol_media'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['porsi_01'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['porsi_001'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['porsi_0001'] ?? '-'); ?></td>
                        <td class="tc"><?php echo html_escape($r['porsi_00001'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <table class="table-grid">
            <tr><td style="width:22%;" class="tb">Hasil Angka Mungkin</td><td class="tb"><?php echo html_escape($val('hasil_angka_mungkin', '-')); ?></td></tr>
            <tr><td class="tb">Pustaka / Metode Acuan</td><td><?php echo html_escape($val('pustaka_metode', '-')); ?> | Syarat: <?php echo html_escape($val('syarat', '-')); ?></td></tr>
            <tr><td class="tb">Kesimpulan</td><td class="tb"><?php echo html_escape($val('kesimpulan', $hasil['kesimpulan'] ?? '-')); ?></td></tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>Diperiksa oleh :<br>Penyelia / Pengawas Mutu<?php if (!empty($ttd_penyelia)): ?><img src="<?php echo html_escape($ttd_penyelia); ?>" style="max-height:46px;max-width:140px;display:block;margin:4px auto;" alt="TTD Penyelia"><?php else: ?><div style="height:46px;"></div><?php endif; ?><u><?php echo html_escape($nama_penyelia); ?></u></td>
                <td>Bandar Lampung, <?php echo html_escape($tgl_uji); ?><br>Penguji :<?php if (!empty($ttd_analis)): ?><img src="<?php echo html_escape($ttd_analis); ?>" style="max-height:46px;max-width:140px;display:block;margin:4px auto;" alt="TTD Analis"><?php else: ?><div style="height:46px;"></div><?php endif; ?><u><?php echo html_escape($nama_analis); ?></u></td>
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
