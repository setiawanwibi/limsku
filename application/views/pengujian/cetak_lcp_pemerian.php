<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * View Cetak / Simpan PDF Lembar Catatan Pengujian (LCP)
 * PEMERIAN (Organoleptis) - Bidang Kimia (POM-06.02/CFM.01/SOP.01/F.01A.25)
 */

$p = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (isset($p['parameter_values']) && is_array($p['parameter_values'])) {
    $p = array_merge($p, $p['parameter_values']);
}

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
    <title>Cetak LCP - PEMERIAN - <?php echo html_escape($sampel['nama_sampel'] ?? 'Sampel'); ?></title>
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

        .body-section { padding: 18px 16px 24px 16px; }
        .pemerian-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        .pemerian-table td { padding: 8px 4px; vertical-align: top; }

        .ttd-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; border-top: 1px solid #000; }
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
                    <div class="kop-title2">PEMERIAN</div>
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
                    <td>Zat yang diuji</td><td>:</td><td class="tb"><?php echo html_escape($p['zat_uji'] ?? ($sampel['zat_aktif'] ?? ($sampel['komposisi'] ?? ($sampel['nama_sampel'] ?? '-')))); ?></td>
                    <td style="border-left:1px solid #000;">Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
                </tr>
            </table>

            <!-- ISI PEMERIAN -->
            <div class="body-section">
                <table class="pemerian-table">
                    <tr>
                        <td style="width:18%;">Bentuk</td>
                        <td style="width:2%;">:</td>
                        <td><?php echo html_escape($p['bentuk'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Warna</td>
                        <td>:</td>
                        <td><?php echo html_escape($p['warna'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Bau</td>
                        <td>:</td>
                        <td><?php echo html_escape($p['bau'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Rasa</td>
                        <td>:</td>
                        <td><?php echo html_escape($p['rasa'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Penandaan</td>
                        <td>:</td>
                        <td><?php echo nl2br(html_escape($p['penandaan'] ?? '-')); ?></td>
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
            <div>POM-06.02/CFM.01/SOP.01/F.01A.25</div>
            <div>Lembar ………. dari ………. Halaman</div>
        </div>
    </div>
</body>
</html>
