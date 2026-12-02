<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$dh = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (!is_array($dh)) $dh = array();
$kode = strtoupper($hasil['kode_template'] ?? 'KOS-KIM-03');
$sopMap = array(
    'KOS-KIM-03' => array('REAKSI WARNA / PENGENDAPAN', 'POM-06.02/CFM.01/SOP.01/F.01A.01'),
    'KOS-KIM-04' => array('TITRIMETRI', 'POM-06.02/CFM.01/SOP.01/F.01A.07'),
    'KOS-KIM-05' => array('KROMATOGRAFI LAPIS TIPIS', 'POM-06.02/CFM.01/SOP.01/F.01A.10'),
    'KOS-KIM-06' => array('KROMATOGRAFI GAS SPEKTROMETRI MASSA', 'POM-06.02/CFM.01/SOP.01/F.01A.17'),
    'KOS-KIM-07' => array('KROMATOGRAFI GAS SPEKTROMETRI MASSA (PK)', 'POM-06.02/CFM.01/SOP.01/F.01A.17'),
);
$meta = $sopMap[$kode] ?? array('PENGUJIAN KOSMETIK', 'POM-06.02/CFM.01/SOP.01');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP <?php echo html_escape($kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 10pt; color: #000; margin: 0; padding: 12px; }
        .no-print { text-align: right; margin-bottom: 10px; }
        .btn-print { background: #1e3a8a; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 12px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
        .header-box { display: flex; align-items: center; margin-bottom: 8px; border-bottom: 2px solid #000; padding-bottom: 6px; }
        .header-box .logo { width: 68px; text-align: center; }
        .header-box .logo img { width: 58px; height: auto; }
        .header-box .titles { flex: 1; text-align: center; }
        .header-box h3 { margin: 0; font-size: 12pt; }
        .header-box p { margin: 2px 0 0; font-size: 9.5pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #000; padding: 3px 5px; font-size: 9pt; vertical-align: top; }
        th { background: #f3f4f6; font-weight: bold; text-align: center; }
        .no-border td { border: none; padding: 2px 4px; }
        .sec-title { font-weight: bold; background: #e5e7eb; padding: 4px 6px; border: 1px solid #000; font-size: 9.5pt; margin-top: 8px; }
        .ttd-grid { width: 100%; margin-top: 16px; border: none; }
        .ttd-grid td { border: none; width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="no-print"><button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="header-box">
        <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
        <div class="titles">
            <h3>LAMPIRAN CATATAN PENGUJIAN — <?php echo html_escape($meta[0]); ?></h3>
            <p>Laboratorium Kimia Balai Besar POM di Bandar Lampung (<?php echo html_escape($kode . ' • ' . $meta[1]); ?>)</p>
        </div>
        <div style="width:68px;"></div>
    </div>

    <table class="no-border">
        <tr>
            <td style="width:18%;"><b>Nama Sampel</b></td><td style="width:35%;">: <?php echo html_escape($sampel['nama_sampel'] ?? '-'); ?></td>
            <td style="width:18%;"><b>No. Kode Sampel</b></td><td style="width:29%;">: <?php echo html_escape($sampel['kode_sampel_manual'] ?? '-'); ?></td>
        </tr>
        <tr>
            <td><b>No. Bets</b></td><td>: <?php echo html_escape($sampel['no_bets'] ?? '-'); ?></td>
            <td><b>Tanggal Uji</b></td><td>: <?php echo !empty($sesi['tanggal_mulai']) ? date('d M Y', strtotime($sesi['tanggal_mulai'])) : date('d M Y'); ?></td>
        </tr>
    </table>

    <?php foreach ($dh as $key => $val): ?>
        <?php if (is_array($val) && !empty($val) && isset($val[0]) && is_array($val[0])): ?>
            <div class="sec-title"><?php echo html_escape(ucwords(str_replace('_', ' ', $key))); ?></div>
            <table>
                <thead><tr><?php foreach (array_keys($val[0]) as $col): ?><th><?php echo html_escape(ucwords(str_replace('_', ' ', $col))); ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                    <?php foreach ($val as $row): ?>
                    <tr><?php foreach ($row as $cell): ?><td><?php echo html_escape(is_scalar($cell) ? (string)$cell : ''); ?></td><?php endforeach; ?></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="sec-title">Ringkasan Hasil, Pustaka &amp; Kesimpulan</div>
    <table>
        <?php foreach ($dh as $key => $val): ?>
            <?php if (!is_array($val) && $key !== 'alat_ids' && trim((string)$val) !== ''): ?>
            <tr>
                <td style="width:30%;"><b><?php echo html_escape(ucwords(str_replace('_', ' ', $key))); ?></b></td>
                <td><?php echo nl2br(html_escape((string)$val)); ?></td>
            </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>

    <table class="ttd-grid">
        <tr>
            <td>Penguji,<br><br><br><u><?php echo html_escape($penguji['nama_lengkap'] ?? '-'); ?></u></td>
            <td>Diperiksa Penyelia / Verifikator,<br><br><br><u><?php echo html_escape($verifier['nama_lengkap'] ?? '-'); ?></u></td>
        </tr>
    </table>
</body>
</html>
