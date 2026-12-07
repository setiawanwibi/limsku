<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * View Cetak / Simpan PDF Lembar Catatan Pengujian (LCP)
 * BOBOT JENIS - Bidang Kimia (POM-06.02/CFM.01/SOP.01/F.01A.28)
 */

$p = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (isset($p['parameter_values']) && is_array($p['parameter_values'])) {
    $p = array_merge($p, $p['parameter_values']);
}

$tabel = isset($p['tabel_penimbangan']) && is_array($p['tabel_penimbangan']) ? $p['tabel_penimbangan'] : array();

$resolve_ttd = function($sig) {
    if (empty($sig) || empty($sig['signature_file'])) return '';
    $clean = str_replace(array('../', '..\\'), '', $sig['signature_file']);
    $rel = (strpos($clean, 'uploads/signatures/') === 0) ? $clean : ('uploads/signatures/' . ltrim($clean, '/\\'));
    $full = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $rel);
    return (file_exists($full) && is_file($full)) ? base_url($rel) : '';
};

$ttd_penguji_img  = $resolve_ttd($signature_penguji ?? null);
$ttd_penyelia_img = $resolve_ttd($signature_verifier ?? null);
$tgl_lap = !empty($p['tanggal_laporan']) ? date('d F Y', strtotime($p['tanggal_laporan'])) : date('d F Y', strtotime($hasil['updated_at'] ?? 'now'));
$tgl_uji = !empty($sesi['tanggal_mulai']) ? date('d F Y', strtotime($sesi['tanggal_mulai'])) : $tgl_lap;

$get_row_vals = function($idx) use ($tabel) {
    $r = $tabel[$idx] ?? array();
    $b1 = isset($r['bobot_1']) && $r['bobot_1'] !== '' ? $r['bobot_1'] : '-';
    $b2 = isset($r['bobot_2']) && $r['bobot_2'] !== '' ? $r['bobot_2'] : '-';
    $avg = isset($r['rata_rata']) && $r['rata_rata'] !== '' ? $r['rata_rata'] : (is_numeric($b1) && is_numeric($b2) ? (($b1 + $b2) / 2) : (is_numeric($b1) ? $b1 : '-'));
    return array($b1, $b2, $avg);
};

list($w0_1, $w0_2, $w0) = $get_row_vals(0);
list($w1_1, $w1_2, $w1) = $get_row_vals(1);
list($w2_1, $w2_2, $w2) = $get_row_vals(2);

$bobot_zat = (is_numeric($w1) && is_numeric($w0)) ? ((float)$w1 - (float)$w0) : (isset($p['bobot_zat_bersih']) && is_numeric($p['bobot_zat_bersih']) ? (float)$p['bobot_zat_bersih'] : null);
$bobot_air = (is_numeric($w2) && is_numeric($w0)) ? ((float)$w2 - (float)$w0) : (isset($p['bobot_air_bersih']) && is_numeric($p['bobot_air_bersih']) ? (float)$p['bobot_air_bersih'] : null);
$bj_val = ($bobot_zat !== null && $bobot_air !== null && $bobot_zat > 0) ? ($bobot_air / $bobot_zat) : (isset($p['nilai_bobot_jenis']) && is_numeric($p['nilai_bobot_jenis']) ? (float)$p['nilai_bobot_jenis'] : null);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak LCP - BOBOT JENIS - <?php echo html_escape($sampel['nama_sampel'] ?? 'Sampel'); ?></title>
    <style>
        @page { size: A4 portrait; margin: 10mm 12mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 15px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 9.5pt; color: #000; line-height: 1.3; }
        .no-print { width: 210mm; margin: 0 auto 10px auto; display: flex; justify-content: flex-end; gap: 8px; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; font-family: Arial, sans-serif; }
        .btn-close { background: #6c757d; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; font-family: Arial, sans-serif; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 10mm 12mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: transparent; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; width: 100%; min-height: auto; padding: 0; margin: 0; } }

        .outer-box { border: 1px solid #000; }
        .kop-row { display: flex; align-items: center; border-bottom: 1px solid #000; padding: 6px 10px; }
        .kop-logo { width: 72px; text-align: center; }
        .kop-logo img { width: 62px; height: auto; }
        .kop-text { flex: 1; text-align: center; }
        .kop-title1 { font-size: 11pt; font-weight: bold; }
        .kop-title2 { font-size: 11pt; font-weight: bold; margin-top: 1px; }
        .kop-sub { font-size: 10pt; font-weight: bold; margin-top: 4px; }

        .info-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        .info-table td { padding: 2px 6px; vertical-align: top; }
        .row-border-bottom { border-bottom: 1px solid #000; }

        .weigh-wrap { padding: 14px 18px 8px 18px; }
        .weigh-table { width: 78%; border-collapse: collapse; font-size: 9.5pt; }
        .weigh-table th, .weigh-table td { border: 1px solid #000; padding: 4px 8px; }
        .weigh-table th { font-weight: normal; text-align: center; background: #fff; }
        .tc { text-align: center; }
        .tb { font-weight: bold; }

        .calc-row { padding: 10px 18px; display: flex; align-items: center; font-size: 9.5pt; }
        .frac { display: inline-block; text-align: center; vertical-align: middle; margin: 0 8px; }
        .frac .num { border-bottom: 1px solid #000; padding: 1px 10px; }
        .frac .den { padding: 1px 10px; }

        .meta-row { padding: 4px 18px 10px 18px; }
        .kesimpulan-box { border-top: 1px solid #000; border-bottom: 1px solid #000; padding: 4px 8px; font-size: 9.5pt; }

        .ttd-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        .ttd-table td { width: 50%; padding: 4px 8px; vertical-align: top; }
        .ttd-left { border-right: 1px solid #000; }
        .ttd-img { max-height: 44px; max-width: 130px; display: block; margin: 4px 0; }

        .footer-bar { display: flex; justify-content: space-between; font-size: 8.5pt; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
    </div>

    <div class="page-container">
        <div class="outer-box">
            <!-- HEADER KOP -->
            <div class="kop-row">
                <div class="kop-logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
                <div class="kop-text">
                    <div class="kop-title1">LAMPIRAN CATATAN PENGUJIAN</div>
                    <div class="kop-title2">BOBOT JENIS</div>
                    <div class="kop-sub">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
                </div>
                <div style="width:72px;"></div>
            </div>

            <!-- IDENTITAS SAMPEL -->
            <table class="info-table row-border-bottom">
                <tr>
                    <td style="width:15%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:35%;" class="tb"><?php echo html_escape($sampel['nama_sampel'] ?? '-'); ?></td>
                    <td style="width:18%;border-left:1px solid #000;">No Kode Sampel</td><td style="width:2%;">:</td><td style="width:28%;" class="tb"><?php echo html_escape($sampel['kode_sampel_manual'] ?? '-'); ?></td>
                </tr>
                <tr>
                    <td></td><td></td><td></td>
                    <td style="border-left:1px solid #000;">No Bets</td><td>:</td><td><?php echo html_escape($sampel['no_bets'] ?? '-'); ?></td>
                </tr>
                <tr>
                    <td>Zat yang diuji</td><td>:</td><td class="tb"><?php echo html_escape($metode['parameter_uji'] ?? ($hasil['nama_metode'] ?? 'Bobot Jenis')); ?></td>
                    <td style="border-left:1px solid #000;">Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
                </tr>
            </table>

            <!-- ALAT -->
            <table class="info-table row-border-bottom">
                <tr>
                    <td style="width:15%;">Merk Alat</td><td style="width:2%;">:</td><td style="width:35%;"><?php echo html_escape($p['merk_alat'] ?? '-'); ?></td>
                    <td style="width:18%;border-left:1px solid #000;">Tipe / Seri</td><td style="width:2%;">:</td><td style="width:28%;"><?php echo html_escape($p['tipe_seri'] ?? '-'); ?></td>
                </tr>
            </table>

            <!-- TABEL PENIMBANGAN -->
            <div class="weigh-wrap">
                <table class="weigh-table">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width:42%;">Yang Ditimbang</th>
                            <th colspan="3">Bobot (g)</th>
                        </tr>
                        <tr>
                            <th style="width:18%;">1</th>
                            <th style="width:18%;">2</th>
                            <th style="width:22%;">Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Piknometer Kosong</td>
                            <td class="tc"><?php echo html_escape($w0_1); ?></td>
                            <td class="tc"><?php echo html_escape($w0_2); ?></td>
                            <td class="tc"><?php echo is_numeric($w0) ? number_format((float)$w0, 4, ',', '.') : '-'; ?></td>
                        </tr>
                        <tr>
                            <td>Piknometer + Zat</td>
                            <td class="tc"><?php echo html_escape($w1_1); ?></td>
                            <td class="tc"><?php echo html_escape($w1_2); ?></td>
                            <td class="tc"><?php echo is_numeric($w1) ? number_format((float)$w1, 4, ',', '.') : '-'; ?></td>
                        </tr>
                        <tr>
                            <td>Piknometer + Air</td>
                            <td class="tc"><?php echo html_escape($w2_1); ?></td>
                            <td class="tc"><?php echo html_escape($w2_2); ?></td>
                            <td class="tc"><?php echo is_numeric($w2) ? number_format((float)$w2, 4, ',', '.') : '-'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- PERHITUNGAN -->
            <div class="calc-row">
                <span class="tb" style="min-width:120px;">PERHITUNGAN :</span>
                <span>BJ &nbsp;=</span>
                <span class="frac">
                    <div class="num"><?php echo is_numeric($w1) ? number_format((float)$w1, 4, ',', '.') : '-'; ?> &nbsp;-&nbsp; <?php echo is_numeric($w0) ? number_format((float)$w0, 4, ',', '.') : '-'; ?></div>
                    <div class="den"><?php echo is_numeric($w2) ? number_format((float)$w2, 4, ',', '.') : '-'; ?> &nbsp;-&nbsp; <?php echo is_numeric($w0) ? number_format((float)$w0, 4, ',', '.') : '-'; ?></div>
                </span>
                <span>= &nbsp;<strong><?php echo ($bj_val !== null) ? number_format($bj_val, 4, ',', '.') : '-'; ?></strong></span>
            </div>

            <!-- PUSTAKA & SYARAT -->
            <div class="meta-row">
                <table class="info-table">
                    <tr>
                        <td style="width:15%;">Pustaka</td><td style="width:2%;">:</td><td style="width:35%;"><?php echo html_escape($p['pustaka_metode'] ?? 'FI VI'); ?></td>
                        <td style="width:12%;">Syarat</td><td style="width:2%;">:</td><td style="width:34%;"><?php echo html_escape($p['syarat_kadar'] ?? ($p['syarat'] ?? '-')); ?></td>
                    </tr>
                </table>
            </div>

            <!-- KESIMPULAN -->
            <div class="kesimpulan-box">
                <table class="info-table">
                    <tr>
                        <td style="width:15%;">Kesimpulan</td><td style="width:2%;">:</td>
                        <td class="tb"><?php echo html_escape($hasil['kesimpulan'] ?? 'Belum Disimpulkan'); ?></td>
                    </tr>
                </table>
            </div>

            <!-- TANDA TANGAN -->
            <table class="ttd-table">
                <tr>
                    <td class="ttd-left">
                        Penguji<br>
                        Nama dan Paraf &nbsp;: &nbsp;<?php echo html_escape($penguji['nama_lengkap'] ?? '-'); ?>
                        <?php if ($ttd_penguji_img): ?>
                            <img src="<?php echo $ttd_penguji_img; ?>" alt="TTD Penguji" class="ttd-img">
                        <?php else: ?>
                            <div style="height:44px;"></div>
                        <?php endif; ?>
                        Tanggal Laporan &nbsp;: &nbsp;<?php echo html_escape($tgl_lap); ?>
                    </td>
                    <td>
                        Diperiksa Penyelia/Verifikator<br>
                        Nama dan Paraf &nbsp;: &nbsp;<?php echo html_escape($verifier['nama_lengkap'] ?? '-'); ?>
                        <?php if ($ttd_penyelia_img): ?>
                            <img src="<?php echo $ttd_penyelia_img; ?>" alt="TTD Penyelia" class="ttd-img">
                        <?php else: ?>
                            <div style="height:44px;"></div>
                        <?php endif; ?>
                        Tanggal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;<?php echo !empty($verifier['nama_lengkap']) ? html_escape($tgl_lap) : '-'; ?>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer-bar">
            <div>POM-06.02/CFM.01/SOP.01/F.01A.28</div>
            <div>Lembar ………. dari ………. Halaman</div>
        </div>
    </div>
</body>
</html>
