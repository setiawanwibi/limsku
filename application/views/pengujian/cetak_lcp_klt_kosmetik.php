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
    return (!isset($d[$key]) || $d[$key] === '' || $d[$key] === null) ? $default : $d[$key];
};

$nama_sampel  = $sampel['nama_sampel'] ?? ($sesi['nama_sampel'] ?? ($hasil['nama_sampel'] ?? '-'));
$no_kode      = $sampel['kode_sampel_manual'] ?? ($sampel['kode_sampel'] ?? ($sesi['kode_sampel'] ?? '-'));
$no_bets      = $sampel['no_bets'] ?? ($sesi['no_bets'] ?? ($d['no_bets'] ?? '-'));
$zat_uji_nama = $hasil['parameter_uji'] ?? ($hasil['nama_pengujian'] ?? ($sesi['nama_pengujian'] ?? $val('zat_diuji', 'Identifikasi KLT')));
$tgl_uji_raw  = $hasil['tanggal_uji'] ?? ($sesi['tanggal_mulai'] ?? ($sesi['tanggal_uji'] ?? ($sesi['created_at'] ?? '')));
$tgl_uji      = !empty($tgl_uji_raw) ? date('d-m-Y', strtotime($tgl_uji_raw)) : '-';

$rows_klt = isset($d['tabel_klt']) && is_array($d['tabel_klt']) ? $d['tabel_klt'] : array();
$nama_analis   = $penguji['nama_lengkap'] ?? ($sesi['nama_analis'] ?? ($hasil['nama_analis'] ?? '-'));
$nip_analis    = $penguji['nip'] ?? ($sesi['nip_analis'] ?? '');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_penyelia'] ?? ($hasil['nama_penyelia'] ?? '-'));
$nip_penyelia  = $verifier['nip'] ?? ($sesi['nip_penyelia'] ?? '');
$ttd_analis    = !empty($signature_penguji['signature_image']) ? $signature_penguji['signature_image'] : '';
$ttd_penyelia  = !empty($signature_verifier['signature_image']) ? $signature_verifier['signature_image'] : '';

$lempeng = strtolower((string)$val('lempeng_lapis_tipis', ''));
$teknik  = strtolower((string)$val('teknik_pengembangan', ''));
$pengamatan = strtolower((string)$val('pengamatan', ''));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP KLT Kosmetik - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 8mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 8.2pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
        .no-print { width: 210mm; margin: 0 auto 10px auto; display: flex; justify-content: flex-end; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 8mm 10mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: transparent; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; width: 100%; min-height: auto; padding: 0; margin: 0; } }
        .header-kop { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 6px; }
        .header-kop .logo { width: 68px; text-align: left; }
        .header-kop .logo img { max-width: 60px; max-height: 48px; }
        .header-kop .titles { flex: 1; text-align: center; }
        .header-kop .title-1 { font-size: 10pt; font-weight: bold; }
        .header-kop .title-2 { font-size: 10.5pt; font-weight: bold; margin-top: 1px; }
        .header-kop .title-sub { font-size: 8pt; font-style: italic; margin-top: 1px; }
        .table-info { width: 100%; border-collapse: collapse; font-size: 7.8pt; margin-bottom: 4px; }
        .table-info td { padding: 1.5px 3px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 7.5pt; margin: 4px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 2.5px 4px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tb { font-weight: bold; } .tc { text-align: center; } .tr { text-align: right; }
        .cb { display: inline-block; width: 14px; height: 11px; border: 1px solid #000; text-align: center; line-height: 10px; font-size: 7pt; margin: 0 3px; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 8pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px; }
        .doc-footer { font-size: 7pt; margin-top: 8px; display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <div class="no-print"><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="page-container">
        <div class="header-kop">
            <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
            <div class="titles">
                <div class="title-1">LAMPIRAN CATATAN PENGUJIAN</div>
                <div class="title-2">KROMATOGRAFI LAPIS TIPIS</div>
                <div class="title-sub">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
            </div>
            <div style="width:68px;"></div>
        </div>

        <table class="table-info" style="border:1px solid #000;">
            <tr>
                <td style="width:18%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($nama_sampel); ?></td>
                <td style="width:16%;">No. Kode Sampel</td><td style="width:2%;">:</td><td style="width:30%;" class="tb"><?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td></td><td></td><td></td>
                <td>No. Bets</td><td>:</td><td><?php echo html_escape($no_bets); ?></td>
            </tr>
            <tr>
                <td>Zat yang diuji</td><td>:</td><td class="tb"><?php echo html_escape($zat_uji_nama); ?></td>
                <td>Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
            </tr>
        </table>

        <table class="table-info" style="border:1px solid #000;">
            <tr>
                <td style="width:20%;">Kondisi analisis</td><td style="width:2%;">:</td>
                <td colspan="4"><?php echo html_escape($val('kondisi_analisis', 'Sesuai prosedur / Adjusment')); ?></td>
            </tr>
            <tr>
                <td></td><td></td>
                <td colspan="4">Kondisi adjusment : <?php echo html_escape($val('kondisi_adjustment', '-')); ?></td>
            </tr>
            <tr>
                <td>Pelarut</td><td>:</td><td colspan="4"><?php echo html_escape($val('pelarut', '-')); ?></td>
            </tr>
            <tr>
                <td>Fase Diam</td><td>:</td><td style="width:30%;"><?php echo html_escape($val('fase_diam', '-')); ?></td>
                <td style="width:18%;">Ukuran lempeng</td><td style="width:2%;">:</td><td><?php echo html_escape($val('ukuran_lempeng', '-')); ?></td>
            </tr>
            <tr>
                <td>Lempeng Lapis Tipis</td><td>:</td>
                <td colspan="4">
                    Kaca <span class="cb"><?php echo (strpos($lempeng, 'kaca') !== false) ? 'X' : '&nbsp;'; ?></span>
                    &nbsp;&nbsp;&nbsp; Aluminium <span class="cb"><?php echo (strpos($lempeng, 'alum') !== false) ? 'X' : '&nbsp;'; ?></span>
                </td>
            </tr>
            <tr>
                <td>Fase Gerak (FG)</td><td>:</td>
                <td colspan="4">
                    1. <?php echo html_escape($val('fase_gerak', $val('fase_gerak_1', '-'))); ?><br>
                    2. <?php echo html_escape($val('fase_gerak_2', '-')); ?><br>
                    3. <?php echo html_escape($val('fase_gerak_3', '-')); ?>
                </td>
            </tr>
            <tr>
                <td>Teknik Pengembangan</td><td>:</td>
                <td colspan="4">
                    Menaik <span class="cb"><?php echo (strpos($teknik, 'menaik') !== false) ? 'X' : '&nbsp;'; ?></span>
                    &nbsp;&nbsp; Jenuh <span class="cb"><?php echo (strpos($teknik, 'jenuh') !== false) ? 'X' : '&nbsp;'; ?></span>
                    &nbsp;&nbsp; Impregnasi <span class="cb"><?php echo (strpos($teknik, 'impreg') !== false) ? 'X' : '&nbsp;'; ?></span>
                </td>
            </tr>
            <tr>
                <td>Jarak Rambat*</td><td>:</td><td colspan="4"><?php echo html_escape($val('jarak_rambat', '-')); ?></td>
            </tr>
            <tr>
                <td>Pengamatan</td><td>:</td>
                <td colspan="4">
                    cahaya tampak <span class="cb"><?php echo (strpos($pengamatan, 'tampak') !== false) ? 'X' : '&nbsp;'; ?></span>
                    &nbsp;&nbsp; UV 254 nm <span class="cb"><?php echo (strpos($pengamatan, '254') !== false) ? 'X' : '&nbsp;'; ?></span>
                    &nbsp;&nbsp; UV 366 nm <span class="cb"><?php echo (strpos($pengamatan, '366') !== false) ? 'X' : '&nbsp;'; ?></span>
                </td>
            </tr>
            <tr>
                <td>Penampak Bercak</td><td>:</td><td colspan="4"><?php echo html_escape($val('penampak_bercak', '-')); ?></td>
            </tr>
            <tr>
                <td>Baku Pembanding</td><td>:</td>
                <td colspan="4">
                    <?php echo html_escape($val('baku_pembanding', '-')); ?>
                    &nbsp;&nbsp; No.Kontrol : <?php echo html_escape($val('baku_no_kontrol', '-')); ?>
                    &nbsp;&nbsp; SP : <?php echo html_escape($val('baku_sp', '-')); ?> %
                    &nbsp;&nbsp; Kadar : <?php echo html_escape($val('baku_kadar', '-')); ?> %
                </td>
            </tr>
        </table>

        <table class="table-grid">
            <thead>
                <tr>
                    <th rowspan="2" style="width:20%;">Nama Zat</th>
                    <th colspan="3">Bobot (mg)</th>
                    <th rowspan="2">Pengenceran</th>
                    <th rowspan="2">Konsentrasi<br>(µg/mL)</th>
                    <th rowspan="2">Vol.<br>Penotolan (µL)</th>
                    <th colspan="3">Rf</th>
                </tr>
                <tr>
                    <th>Wadah + zat</th><th>Wadah + sisa</th><th>Zat</th>
                    <th>FG 1</th><th>FG 2</th><th>FG 3</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows_klt)): ?>
                    <?php foreach ($rows_klt as $rk): ?>
                        <tr>
                            <td class="tb"><?php echo html_escape($rk['larutan'] ?? ($rk['nama_zat'] ?? ($rk['tahap'] ?? '-'))); ?></td>
                            <td class="tr"><?php echo html_escape($rk['wadah_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($rk['wadah_sisa'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($rk['bobot_bersih'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($rk['pengenceran'] ?? ($rk['faktor_pengenceran'] ?? '-')); ?></td>
                            <td class="tr"><?php echo html_escape($rk['konsentrasi'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($rk['vol_penotolan'] ?? ($rk['vol_suntik'] ?? '-')); ?></td>
                            <td class="tc tb"><?php echo html_escape($rk['rf_1'] ?? ($rk['rf_fg1'] ?? ($rk['rf'] ?? '-'))); ?></td>
                            <td class="tc"><?php echo html_escape($rk['rf_2'] ?? ($rk['rf_fg2'] ?? '-')); ?></td>
                            <td class="tc"><?php echo html_escape($rk['rf_fg3'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td class="tb">Baku Pembanding</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td></tr>
                    <tr><td class="tb">Zat Uji 1</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td></tr>
                    <tr><td class="tb">Zat Uji 2</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td></tr>
                    <tr><td class="tb">Spiked Sample</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="table-grid">
            <tr><td style="width:28%;" class="tb">Hasil Uji (Identifikasi)</td><td><?php echo html_escape($val('hasil_uji_teks', $val('hasil_uji_identifikasi', $val('hasil_pengamatan', '-')))); ?></td></tr>
            <tr><td class="tb">LOD (µg/g)</td><td><?php echo html_escape($val('lod_nilai', '-')); ?></td></tr>
            <tr><td class="tb">Pustaka Metode</td><td><?php echo html_escape($val('pustaka_metode', '-')); ?></td></tr>
            <tr><td class="tb">Pustaka Persyaratan</td><td><?php echo html_escape($val('pustaka_persyaratan', '-')); ?></td></tr>
            <tr><td class="tb">Syarat</td><td><?php echo nl2br(html_escape($val('syarat_teks', $val('syarat', '-')))); ?></td></tr>
            <tr><td class="tb">Kesimpulan</td><td class="tb" style="font-size:8.5pt;"><?php echo html_escape($val('kesimpulan_akhir', $val('kesimpulan', $hasil['kesimpulan'] ?? '-'))); ?></td></tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>Mengetahui,<br>Diperiksa penyelia/Verifikator :<?php if (!empty($ttd_penyelia)): ?><img src="<?php echo html_escape($ttd_penyelia); ?>" style="max-height:46px;max-width:140px;display:block;margin:4px auto;" alt="TTD Penyelia"><?php else: ?><div style="height:46px;"></div><?php endif; ?><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_penyelia); ?></div><?php if (!empty($nip_penyelia)): ?><div>NIP. <?php echo html_escape($nip_penyelia); ?></div><?php endif; ?></td>
                <td>Bandar Lampung, <?php echo html_escape($tgl_uji); ?><br>Penguji :<?php if (!empty($ttd_analis)): ?><img src="<?php echo html_escape($ttd_analis); ?>" style="max-height:46px;max-width:140px;display:block;margin:4px auto;" alt="TTD Analis"><?php else: ?><div style="height:46px;"></div><?php endif; ?><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_analis); ?></div><?php if (!empty($nip_analis)): ?><div>NIP. <?php echo html_escape($nip_analis); ?></div><?php endif; ?></td>
            </tr>
        </table>
        <div class="doc-footer"><span>POM-06.02/CFM.01/SOP.01/F.01A.10</span><span>Ket: *Coret yang tidak perlu</span></div>
        <?php
        $lampiran_path = APPPATH . 'views/pengujian/partials_lampiran_lcp.php';
        if (file_exists($lampiran_path)) {
            include $lampiran_path;
        }
        ?>
    </div>
</body>
</html>
