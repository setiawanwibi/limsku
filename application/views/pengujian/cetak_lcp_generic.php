<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$dh = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], TRUE) : array();
if (!is_array($dh)) {
    $dh = array();
}
$param_values = isset($dh['parameter_values']) && is_array($dh['parameter_values']) ? $dh['parameter_values'] : $dh;

$resolve_ttd = function($sig) {
    if (empty($sig) || empty($sig['signature_file'])) {
        return '';
    }
    $clean = str_replace(array('../', '..\\'), '', $sig['signature_file']);
    $rel   = (strpos($clean, 'uploads/signatures/') === 0) ? $clean : ('uploads/signatures/' . ltrim($clean, '/\\'));
    $full  = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $rel);
    return (file_exists($full) && is_file($full)) ? base_url($rel) : '';
};

$ttd_penguji_img  = $resolve_ttd($signature_penguji ?? NULL);
$ttd_penyelia_img = $resolve_ttd($signature_verifier ?? NULL);

$no_kode = !empty($sampel['kode_sampel_manual'])
    ? $sampel['kode_sampel_manual']
    : (!empty($sampel['no']) ? 'NO-' . $sampel['no'] : 'SMP-' . ($sampel['id'] ?? '-'));
$param_nama = !empty($hasil['parameter_uji'])
    ? $hasil['parameter_uji']
    : (!empty($hasil['nama_template']) ? $hasil['nama_template'] : 'Parameter Pengujian');
$tgl_uji = !empty($sesi['waktu_mulai']) ? date('d M Y', strtotime($sesi['waktu_mulai'])) : date('d M Y');
$tgl_lap = !empty($param_values['tanggal_laporan'])
    ? date('d M Y', strtotime($param_values['tanggal_laporan']))
    : (!empty($hasil['updated_at']) ? date('d M Y', strtotime($hasil['updated_at'])) : date('d M Y'));
$lampiran_alat = !empty($hasil['lampiran_alat'])
    ? $hasil['lampiran_alat']
    : (!empty($dh['lampiran_alat']) ? $dh['lampiran_alat'] : '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP - <?php echo html_escape($param_nama); ?> - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 12px 0; background: #525659; font-family: Arial, Helvetica, sans-serif; font-size: 8.5pt; color: #000; line-height: 1.3; }
        .no-print { position: fixed; top: 12px; right: 12px; z-index: 9999; background: #fff; padding: 8px 12px; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.25); display: flex; gap: 8px; }
        .no-print button { background: #004b87; color: #fff; border: none; padding: 6px 12px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 10mm 12mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: none; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; margin: 0; width: 100%; } }
        .header-box { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 8px; }
        .header-box .logo { width: 64px; text-align: center; }
        .header-box .logo img { width: 54px; height: auto; }
        .header-box .titles { flex: 1; text-align: center; }
        .header-box h3 { margin: 0; font-size: 11pt; }
        .header-box p { margin: 2px 0 0; font-size: 8.5pt; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #000; padding: 3px 5px; font-size: 8.2pt; vertical-align: top; }
        th { background: #f1f5f9; font-weight: bold; text-align: center; }
        .meta-table td { border: none; padding: 2px 4px; }
        .sec-title { font-weight: bold; background: #e2e8f0; padding: 4px 6px; border: 1px solid #000; font-size: 8.5pt; margin-top: 8px; margin-bottom: 4px; }
        .ttd-grid { width: 100%; margin-top: 16px; border-collapse: collapse; }
        .ttd-grid td { border: none; width: 50%; text-align: center; vertical-align: top; padding: 4px; }
        .sig-img { height: 48px; max-width: 140px; object-fit: contain; display: block; margin: 4px auto; }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="page-container">
        <div class="header-box">
            <div class="logo">
                <img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM">
            </div>
            <div class="titles">
                <h3>LEMBAR CATATAN PENGUJIAN (LCP)</h3>
                <p>BALAI BESAR POM DI BANDAR LAMPUNG</p>
                <p><?php echo html_escape(strtoupper($hasil['nama_template'] ?? $param_nama)); ?></p>
            </div>
            <div style="width:64px; text-align:right; font-size:7pt; font-weight:bold;">
                <?php echo html_escape($hasil['kode_template'] ?? ''); ?>
            </div>
        </div>

        <table class="meta-table">
            <tr>
                <td style="width:18%;"><b>Nama Sampel</b></td>
                <td style="width:36%;">: <?php echo html_escape($sampel['nama_sampel'] ?? '-'); ?></td>
                <td style="width:18%;"><b>Kode Sampel</b></td>
                <td style="width:28%;">: <?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td><b>Parameter Uji</b></td>
                <td>: <?php echo html_escape($param_nama); ?></td>
                <td><b>Tanggal Uji</b></td>
                <td>: <?php echo html_escape($tgl_uji); ?></td>
            </tr>
            <tr>
                <td><b>Metode Analisa</b></td>
                <td>: <?php echo html_escape($hasil['metode_analisa'] ?? ($hasil['nama_metode'] ?? '-')); ?></td>
                <td><b>Pustaka</b></td>
                <td>: <?php echo html_escape($hasil['pustaka_acuan'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td><b>Persyaratan</b></td>
                <td>: <?php echo html_escape($hasil['persyaratan'] ?? '-'); ?></td>
                <td><b>Kesimpulan</b></td>
                <td>: <b><?php echo html_escape($hasil['kesimpulan'] ?? '-'); ?></b></td>
            </tr>
        </table>

        <div class="sec-title">DATA HASIL PENGAMATAN &amp; PENGUJIAN</div>
        <table>
            <thead>
                <tr>
                    <th style="width:34%;">Komponen / Variabel</th>
                    <th>Nilai / Hasil Pengamatan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $shown_any = FALSE;
                foreach ($param_values as $k => $v):
                    if ($k === 'csrf_token' || $k === 'lampiran_alat') continue;
                    $shown_any = TRUE;
                    $label = ucwords(str_replace('_', ' ', (string)$k));
                ?>
                    <tr>
                        <td><strong><?php echo html_escape($label); ?></strong></td>
                        <td>
                            <?php if (is_array($v)): ?>
                                <?php if (!empty($v) && isset($v[0]) && is_array($v[0])): ?>
                                    <?php $sub_cols = array_keys($v[0]); ?>
                                    <table style="width:100%; border-collapse:collapse; margin:2px 0; font-size:7.6pt;">
                                        <thead>
                                            <tr>
                                                <?php foreach ($sub_cols as $sc): ?>
                                                    <th style="border:1px solid #94a3b8; background:#f8fafc; padding:2px 4px;"><?php echo html_escape(ucwords(str_replace('_', ' ', (string)$sc))); ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($v as $sr): ?>
                                                <tr>
                                                    <?php foreach ($sub_cols as $sc): ?>
                                                        <td style="border:1px solid #cbd5e1; padding:2px 4px;"><?php echo html_escape(is_scalar($sr[$sc] ?? '') ? (string)($sr[$sc] ?? '') : json_encode($sr[$sc], JSON_UNESCAPED_UNICODE)); ?></td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php elseif (!empty($v)): ?>
                                    <ul style="margin:0; padding-left:14px;">
                                        <?php foreach ($v as $sk => $sv): ?>
                                            <li>
                                                <?php if (!is_int($sk)): ?><strong><?php echo html_escape(ucwords(str_replace('_', ' ', (string)$sk))); ?>:</strong> <?php endif; ?>
                                                <?php echo html_escape(is_scalar($sv) ? (string)$sv : json_encode($sv, JSON_UNESCAPED_UNICODE)); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            <?php else: ?>
                                <?php echo nl2br(html_escape((string)($v !== '' ? $v : '-'))); ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$shown_any): ?>
                    <tr>
                        <td colspan="2" style="text-align:center; color:#64748b;">Belum ada data pengamatan yang tersimpan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="ttd-grid">
            <tr>
                <td>
                    <div>Bandar Lampung, <?php echo html_escape($tgl_lap); ?></div>
                    <div><strong>Penguji,</strong></div>
                    <?php if ($ttd_penguji_img): ?>
                        <img src="<?php echo $ttd_penguji_img; ?>" alt="TTD Penguji" class="sig-img">
                    <?php else: ?>
                        <div style="height:52px;"></div>
                    <?php endif; ?>
                    <div><strong><u><?php echo html_escape($penguji['nama_lengkap'] ?? '-'); ?></u></strong></div>
                    <div>NIP. <?php echo html_escape($penguji['nip'] ?? '-'); ?></div>
                </td>
                <td>
                    <div>&nbsp;</div>
                    <div><strong>Penyelia,</strong></div>
                    <?php if ($ttd_penyelia_img && in_array($sesi['status'] ?? '', array('Menunggu Approval', 'Approved / Final'), TRUE)): ?>
                        <img src="<?php echo $ttd_penyelia_img; ?>" alt="TTD Penyelia" class="sig-img">
                    <?php else: ?>
                        <div style="height:52px;"></div>
                    <?php endif; ?>
                    <div><strong><u><?php echo html_escape($verifier['nama_lengkap'] ?? '-'); ?></u></strong></div>
                    <div>NIP. <?php echo html_escape($verifier['nip'] ?? '-'); ?></div>
                </td>
            </tr>
        </table>

        <?php
        if (!empty($lampiran_alat)) {
            $this->load->view('pengujian/partials_lampiran_lcp', array('lampiran_alat' => $lampiran_alat));
        }
        ?>
    </div>
</body>
</html>
