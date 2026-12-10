<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require VIEWPATH . 'pengujian/partials_pangan_mikro_helpers.php';
/**
 * LCP Mikrobiologi Pangan: CEMARAN MIKROBA SEMI KUANTITATIF (APM/MPN) 10 TABUNG (PANG-MIK-04)
 * Replikasi presisi 100% file Excel resmi: POM-06.02/CFM.01/SOP.01/F.01B.08 (Sheet: Rapih)
 */
$t10 = isset($p['tabel_apm_10tabung']) && is_array($p['tabel_apm_10tabung']) ? $p['tabel_apm_10tabung'] : array();
$by_stage = array('Penduga' => array(), 'Penegasan' => array(), 'Pelengkap' => array(), 'Konfirmasi' => array());
foreach ($t10 as $row) {
    $st = $row['tahapan'] ?? '';
    if (isset($by_stage[$st])) $by_stage[$st][] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP F.01B.08 - APM/MPN 10 Tabung - <?php echo html_escape($nama_sampel); ?></title>
    <style>
        @page { size: A4 portrait; margin: 6mm 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 14px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 6.4pt; color: #000; line-height: 1.12; }
        .no-print { position: fixed; top: 12px; right: 20px; z-index: 9999; display: flex; gap: 8px; background: rgba(255,255,255,.95); padding: 6px 12px; border-radius: 6px; box-shadow: 0 3px 12px rgba(0,0,0,.25); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border: none; border-radius: 5px; font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-print { background: #198754; color: #fff; } .btn-close { background: #6c757d; color: #fff; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto 14px; padding: 6mm 8mm; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,.3); }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .grid-tbl td, .grid-tbl th, .info-tbl td { border: 0.75pt solid #000; padding: 1.5px 2.5px; vertical-align: middle; word-wrap: break-word; }
        .no-border-tbl td { border: none; padding: 1px 2px; }
        .text-center { text-align: center; } .text-bold { font-weight: bold; } .bg-gray { background: #f2f2f2; }
        .hdr-title { text-align: center; font-weight: bold; font-size: 9.5pt; margin: 0; }
        .hdr-sub { text-align: center; font-size: 7.5pt; margin: 2px 0 4px; border-bottom: 1.2pt solid #000; padding-bottom: 3px; }
        .cb-box { font-size: 8pt; font-family: "DejaVu Sans", Arial, sans-serif; }
        .kesimpulan-aktif { font-weight: bold; text-decoration: underline; } .kesimpulan-coret { text-decoration: line-through; color: #666; }
        @media print {
            body { background: none; padding: 0; } .no-print { display: none !important; }
            .sheet { width: 100%; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
<div class="no-print">
    <button class="btn-action btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    <button class="btn-action btn-close" onclick="window.close()">Tutup</button>
</div>
<div class="sheet">
    <div class="hdr-title">LAMPIRAN CATATAN PENGUJIAN</div>
    <div class="hdr-title" style="font-size: 8.8pt;">CEMARAN MIKROBA SEMI KUANTITATIF (APM/MPN) 10 TABUNG PADA PANGAN</div>
    <div class="text-center" style="font-size: 7.2pt; margin-top: 2px;">
        <?php echo $cb($p['target_ecoli'] ?? false); ?> <strong>ESCHERICHIA COLI</strong> &nbsp;&nbsp;
        <?php echo $cb($p['target_koliform'] ?? false); ?> <strong>KOLIFORM</strong> &nbsp;&nbsp;
        <?php echo $cb($p['target_lainnya_chk'] ?? false); ?> <strong>Lainnya:</strong> <?php echo html_escape($p['target_lainnya_txt'] ?? '...'); ?>
    </div>
    <div class="hdr-sub"><?php echo html_escape($lokasi_lab); ?></div>

    <?php echo $render_header_info($nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji); ?>

    <table class="grid-tbl" style="margin-top: 2px;">
        <tr>
            <td><strong>Penyiapan Sampel :</strong> <?php echo html_escape($p['volume_penyiapan'] ?? '100,0'); ?> mL</td>
            <td><strong>Mikroba Baku :</strong> <?php echo html_escape($p['mikroba_baku'] ?? '-'); ?> &nbsp;|&nbsp; <strong>ATCC/WDCM :</strong> <?php echo html_escape($p['mikroba_atcc'] ?? '-'); ?></td>
        </tr>
    </table>

    <table class="grid-tbl" style="margin-top: 3px; font-size: 6pt;">
        <colgroup>
            <col style="width: 7%;"><col style="width: 11%;"><col style="width: 8%;"><col style="width: 17%;"><col style="width: 5%;"><col style="width: 7%;"><col style="width: 7%;">
            <col style="width: 4.5%;"><col style="width: 4.5%;"><col style="width: 4.5%;"><col style="width: 4.5%;"><col style="width: 4.5%;">
            <col style="width: 15.5%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="2">Tanggal</th><th rowspan="2">Tahapan Uji</th><th rowspan="2">Volume Inokulasi</th><th rowspan="2">Media</th><th rowspan="2">Tabung</th>
                <th colspan="2">Inkubasi</th><th colspan="5">Pengamatan</th><th rowspan="2">Kontrol Positif</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th>Suhu (°C)</th><th>Waktu (Jam)</th><th>n1</th><th>n2</th><th>n3</th><th>n4</th><th>n5</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stage_meta = array(
                'Penduga' => array('vol' => '10 mL sampel', 'ket_kp' => 'Keruh, Terbentuk Gas'),
                'Penegasan' => array('vol' => '1 Ose', 'ket_kp' => 'Terbentuk Gas'),
                'Pelengkap' => array('vol' => '1 Ose', 'ket_kp' => 'E.coli LEMB Agar: koloni bulat gelap dgn/tanpa hijau metalik'),
                'Konfirmasi' => array('vol' => '1 Ose', 'ket_kp' => 'i. Indol: merah; ii. MR: merah; iii. VP: tdk berubah; iv. Sitrat: biru'),
            );
            foreach (array('Penduga', 'Penegasan', 'Pelengkap') as $stName):
                $stRows = $by_stage[$stName];
                for ($ti = 0; $ti < 10; $ti++):
                    $rr = $stRows[$ti] ?? array('tabung' => ($ti + 1));
            ?>
            <tr>
                <?php if ($ti === 0): ?>
                    <td rowspan="10" class="text-center"><?php echo html_escape($fmt_tgl($rr['tanggal'] ?? '')); ?></td>
                    <td rowspan="10" class="text-center text-bold"><?php echo html_escape($stName); ?></td>
                    <td rowspan="10" class="text-center"><?php echo html_escape($stage_meta[$stName]['vol']); ?></td>
                    <td rowspan="10">
                        <?php if ($stName === 'Penduga'): ?>
                            <?php echo $cb(($p['media_penduga'] ?? 'LSTB - DS') === 'LSTB - DS'); ?> 10 mL LSTB-DS<br>
                            <?php echo $cb(($p['media_penduga'] ?? '') === 'Lainnya'); ?> <?php echo html_escape($p['media_penduga_lainnya'] ?? 'Lainnya'); ?><br>
                            Suhu: <?php echo $cb(($p['suhu_penduga_opt'] ?? '36 ± 1') === '36 ± 1'); ?> 36±1 <?php echo $cb(($p['suhu_penduga_opt'] ?? '') === '35 ± 0,5'); ?> 35±0,5
                        <?php elseif ($stName === 'Penegasan'): ?>
                            <?php echo $cb(strpos($p['media_penegasan'] ?? '', 'ECB') !== false); ?> 10 mL ECB (44,5±1°C)<br>
                            <?php echo $cb(strpos($p['media_penegasan'] ?? 'BGLB', 'BGLB') !== false); ?> 10 mL BGLB (35±0,5°C)<br>
                            <?php echo $cb(($p['media_penegasan'] ?? '') === 'Lainnya'); ?> <?php echo html_escape($p['media_penegasan_lainnya'] ?? 'Lainnya'); ?>
                        <?php else: ?>
                            <?php echo $cb(strpos($p['media_pelengkap_opt'] ?? 'LEMB', 'LEMB') !== false); ?> LEMB Agar (36±1°C, 18-24 jam)<br>
                            <?php echo $cb(($p['media_pelengkap_opt'] ?? '') === 'Lainnya'); ?> Lainnya
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
                <td class="text-center text-bold"><?php echo html_escape($rr['tabung'] ?? ($ti + 1)); ?></td>
                <?php if ($ti === 0): ?>
                    <td rowspan="10" class="text-center"><?php echo html_escape($rr['suhu'] ?? '36 ± 1'); ?></td>
                    <td rowspan="10" class="text-center"><?php echo html_escape($rr['waktu'] ?? '24 - 48'); ?></td>
                <?php endif; ?>
                <td class="text-center"><?php echo html_escape($rr['n1'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n2'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n3'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n4'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n5'] ?? ''); ?></td>
                <?php if ($ti === 0): ?>
                    <td rowspan="10" style="font-size: 5.8pt; vertical-align: middle;"><?php echo html_escape($stage_meta[$stName]['ket_kp']); ?><br>Hasil KP: <strong><?php echo html_escape($rr['kontrol'] ?? ''); ?></strong></td>
                <?php endif; ?>
            </tr>
            <?php endfor;
            if ($stName === 'Pelengkap'): ?>
            <tr class="bg-gray">
                <td class="text-center"><?php echo html_escape($fmt_tgl($p['perbanyakan_tanggal'] ?? '')); ?></td>
                <td class="text-bold">Perbanyakan koloni</td>
                <td class="text-center">1 koloni tunggal</td>
                <td>TSA / NA miring</td>
                <td class="text-center">1-10 (+)</td>
                <td class="text-center">36 ± 1</td>
                <td class="text-center">18 - 24</td>
                <td colspan="5" class="text-center"><?php echo html_escape($p['perbanyakan_hasil'] ?? 'Tumbuh koloni'); ?></td>
                <td class="text-center">Tumbuh koloni</td>
            </tr>
            <?php endif; endforeach; ?>
            <?php $stRows = $by_stage['Konfirmasi']; for ($ti = 0; $ti < 10; $ti++): $rr = $stRows[$ti] ?? array('tabung' => ($ti + 1)); ?>
            <tr>
                <?php if ($ti === 0): ?>
                    <td rowspan="10" class="text-center"><?php echo html_escape($fmt_tgl($rr['tanggal'] ?? '')); ?></td>
                    <td rowspan="10" class="text-center text-bold">Konfirmasi</td>
                    <td rowspan="10" class="text-center">1 Ose</td>
                    <td rowspan="10" style="font-size: 5.7pt;">Biokimia Konvensional:<br>i. Tryptone Broth<br>ii. MR<br>iii. VP<br>iv. Simmon sitrat</td>
                <?php endif; ?>
                <td class="text-center text-bold"><?php echo html_escape($rr['tabung'] ?? ($ti + 1)); ?></td>
                <?php if ($ti === 0): ?>
                    <td rowspan="10" class="text-center">36 ± 1</td>
                    <td rowspan="10" class="text-center">i,iv: 24±2<br>ii,iii: 48±2</td>
                <?php endif; ?>
                <td class="text-center"><?php echo html_escape($rr['n1'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n2'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n3'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n4'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['n5'] ?? ''); ?></td>
                <?php if ($ti === 0): ?>
                    <td rowspan="10" style="font-size: 5.7pt;"><?php echo html_escape($stage_meta['Konfirmasi']['ket_kp']); ?><br>Hasil KP: <strong><?php echo html_escape($rr['kontrol'] ?? ''); ?></strong></td>
                <?php endif; ?>
            </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <!-- PERHITUNGAN -->
    <table class="grid-tbl" style="margin-top: 3px; font-size: 6.3pt;">
        <colgroup><col style="width: 38%;"><col style="width: 24%;"><col style="width: 7.6%;"><col style="width: 7.6%;"><col style="width: 7.6%;"><col style="width: 7.6%;"><col style="width: 7.6%;"></colgroup>
        <tr>
            <td rowspan="2" style="vertical-align: top;">
                <strong>Keterangan :</strong> <?php echo $cb(true); ?> tandai sesuai pilihan &nbsp;|&nbsp; (+): sesuai kontrol positif | (-): tidak sesuai | N/A: tidak dilakukan | *): coret yg tidak perlu
            </td>
            <td class="bg-gray text-bold">PERHITUNGAN : Jml Tabung (+)</td>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <td class="text-center text-bold"><?php echo html_escape($p['jml_pos_n' . $i] ?? '-'); ?></td>
            <?php endfor; ?>
        </tr>
        <tr class="bg-gray text-bold">
            <td>TABEL HASIL APM (APM / 100 mL)</td>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <td class="text-center"><?php echo html_escape($p['apm_100ml_n' . $i] ?? '-'); ?></td>
            <?php endfor; ?>
        </tr>
    </table>

    <?php echo $render_pustaka_kesimpulan_ttd('POM-06.02/CFM.01/SOP.01/F.01B.08', 'Lembar 1 dari 1 halaman'); ?>
</div>
<?php
$lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? '');
if (!empty($lampiran_alat)) {
    $this->load->view('pengujian/partials_lampiran_lcp', compact('lampiran_alat', 'sampel', 'hasil', 'penguji', 'verifier', 'ttd_penguji_img', 'ttd_penyelia_img', 'status_sesi'));
}
?>
</body>
</html>
