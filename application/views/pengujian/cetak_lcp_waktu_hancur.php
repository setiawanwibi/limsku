<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * View Cetak / Simpan PDF Lembar Catatan Pengujian (LCP)
 * WAKTU HANCUR (Bidang Kimia - POM-06.02/CFM.01/SOP.01/F.01A.04)
 */

$p = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (isset($p['parameter_values']) && is_array($p['parameter_values'])) {
    $p = array_merge($p, $p['parameter_values']);
}

$tabel_hancur = isset($p['tabel_hasil_hancur']) && is_array($p['tabel_hasil_hancur']) ? $p['tabel_hasil_hancur'] : array();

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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak LCP - WAKTU HANCUR - <?php echo html_escape($sampel['nama_sampel'] ?? 'Sampel'); ?></title>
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
        .tb { font-weight: bold; }

        .body-section { padding: 10px 14px; }
        .suhu-box { display: inline-block; border: 1px solid #000; min-width: 65px; padding: 1px 6px; text-align: center; }

        .obs-table { width: 68%; border-collapse: collapse; font-size: 9.5pt; margin: 8px 0 18px 0; }
        .obs-table th, .obs-table td { border: 1px solid #000; padding: 4px 6px; }
        .obs-table th { font-weight: normal; text-align: center; background: #fff; }
        .tc { text-align: center; }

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
                    <div class="kop-title2">WAKTU HANCUR</div>
                    <div class="kop-sub">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
                </div>
                <div style="width:72px;"></div>
            </div>

            <!-- IDENTITAS SAMPEL -->
            <table class="info-table row-border-bottom">
                <tr>
                    <td style="width:18%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($sampel['nama_sampel'] ?? '-'); ?></td>
                    <td style="width:18%;border-left:1px solid #000;">No Kode Sampel</td><td style="width:2%;">:</td><td style="width:28%;" class="tb"><?php echo html_escape($sampel['kode_sampel_manual'] ?? '-'); ?></td>
                </tr>
                <tr>
                    <td></td><td></td><td></td>
                    <td style="border-left:1px solid #000;">No. Bets</td><td>:</td><td><?php echo html_escape($sampel['no_bets'] ?? '-'); ?></td>
                </tr>
                <tr>
                    <td>Bentuk Sediaan</td><td>:</td><td><?php echo html_escape($p['bentuk_sediaan'] ?? ($sampel['bentuk_sediaan'] ?? '-')); ?></td>
                    <td style="border-left:1px solid #000;">Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
                </tr>
            </table>

            <!-- ALAT -->
            <table class="info-table row-border-bottom">
                <tr>
                    <td style="width:18%;">Merk Alat</td><td style="width:2%;">:</td><td style="width:32%;"><?php echo html_escape($p['merk_alat'] ?? '-'); ?></td>
                    <td style="width:18%;border-left:1px solid #000;">Tipe / Seri</td><td style="width:2%;">:</td><td style="width:28%;"><?php echo html_escape($p['tipe_seri'] ?? '-'); ?></td>
                </tr>
            </table>

            <!-- TANGGAL KALIBRASI -->
            <table class="info-table row-border-bottom">
                <tr>
                    <td style="width:18%;">Tanggal Kalibrasi</td><td style="width:2%;">:</td>
                    <td><?php echo html_escape($p['tanggal_kalibrasi_awal'] ?? ($p['tanggal_kalibrasi'] ?? '-')); ?> &nbsp;&nbsp; s.d &nbsp;&nbsp; <?php echo html_escape($p['tanggal_kalibrasi_akhir'] ?? '-'); ?></td>
                </tr>
            </table>

            <!-- ISI PENGUJIAN -->
            <div class="body-section">
                <table class="info-table">
                    <tr>
                        <td style="width:18%;">Media Uji</td><td style="width:2%;">:</td><td style="width:30%;"><?php echo html_escape($p['media_uji'] ?? '-'); ?></td>
                        <td style="width:50%;">
                            Suhu <span class="suhu-box"><?php echo html_escape($p['suhu'] ?? '-'); ?></span> &nbsp;&nbsp; Syarat Suhu : 37 &plusmn; 2 &deg;C
                        </td>
                    </tr>
                </table>

                <div style="margin-top:10px;margin-bottom:4px;">Hasil Uji</div>
                <table class="obs-table">
                    <thead>
                        <tr>
                            <th style="width:18%;">Sampel</th>
                            <th style="width:82%;">Pengamatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < 6; $i++): ?>
                            <?php $row = $tabel_hancur[$i] ?? array(); ?>
                            <tr>
                                <td class="tc"><?php echo ($i + 1); ?></td>
                                <td><?php echo html_escape($row['pengamatan'] ?? ($row['waktu'] ?? '')); ?></td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>

                <table class="info-table">
                    <tr>
                        <td style="width:20%;">Pustaka Metode</td><td style="width:2%;">:</td><td colspan="4"><?php echo html_escape($p['pustaka_metode'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Pustaka Persyaratan</td><td>:</td><td style="width:30%;"><?php echo html_escape($p['pustaka_persyaratan'] ?? '-'); ?></td>
                        <td style="width:10%;">Syarat:</td><td colspan="2"><?php echo html_escape($p['syarat_kadar'] ?? ($p['syarat'] ?? '-')); ?></td>
                    </tr>
                </table>
            </div>

            <!-- KESIMPULAN -->
            <div class="kesimpulan-box">
                <table class="info-table">
                    <tr>
                        <td style="width:18%;">Kesimpulan</td><td style="width:2%;">:</td>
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
            <div>POM-06.02/CFM.01/SOP.01/F.01A.04</div>
            <div>Lembar ………. dari ………. Halaman</div>
        </div>
    </div>
</body>
</html>
