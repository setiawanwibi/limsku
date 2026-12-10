<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require VIEWPATH . 'pengujian/partials_pangan_mikro_helpers.php';
/**
 * LCP Mikrobiologi Pangan: CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=5) (PANG-MIK-05)
 * Replikasi presisi 100% file Excel resmi: POM-06.02/CFM.01/SOP.01/F.01B.10 (Sheet: Rapih)
 */
$t_kond = isset($p['tabel_tahapan_kondisi']) && is_array($p['tabel_tahapan_kondisi']) ? $p['tabel_tahapan_kondisi'] : array();
$t_unit = isset($p['tabel_unit_pengamatan']) && is_array($p['tabel_unit_pengamatan']) ? $p['tabel_unit_pengamatan'] : array();
$u_by_stage = array('pra_pengayaan', 'pengayaan', 'isolasi', 'perbanyakan', 'konfirmasi_konv');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP F.01B.10 - Cemaran Mikroba Kualitatif (n=5) - <?php echo html_escape($nama_sampel); ?></title>
    <style>
        @page { size: A4 portrait; margin: 7mm 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 14px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 6.8pt; color: #000; line-height: 1.15; }
        .no-print { position: fixed; top: 12px; right: 20px; z-index: 9999; display: flex; gap: 8px; background: rgba(255,255,255,.95); padding: 6px 12px; border-radius: 6px; box-shadow: 0 3px 12px rgba(0,0,0,.25); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border: none; border-radius: 5px; font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-print { background: #198754; color: #fff; } .btn-close { background: #6c757d; color: #fff; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto 14px; padding: 7mm 8mm; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,.3); }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .grid-tbl td, .grid-tbl th, .info-tbl td { border: 0.75pt solid #000; padding: 2px 3px; vertical-align: middle; word-wrap: break-word; }
        .no-border-tbl td { border: none; padding: 1px 2px; }
        .text-center { text-align: center; } .text-bold { font-weight: bold; } .bg-gray { background: #f2f2f2; }
        .hdr-title { text-align: center; font-weight: bold; font-size: 9.8pt; margin: 0; }
        .hdr-sub { text-align: center; font-size: 7.8pt; margin: 2px 0 4px; border-bottom: 1.2pt solid #000; padding-bottom: 3px; }
        .cb-box { font-size: 8.5pt; font-family: "DejaVu Sans", Arial, sans-serif; }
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
    <div class="hdr-title" style="font-size: 9.2pt;">CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN ( n = 5 )</div>
    <div class="text-center" style="font-size: 7.4pt; margin-top: 2px;">
        <?php echo $cb($p['target_salmonella'] ?? false); ?> <strong>Deteksi <em>Salmonella</em> sp</strong> &nbsp;&nbsp;&nbsp;
        <?php echo $cb($p['target_listeria'] ?? false); ?> <strong>Deteksi <em>Listeria monocytogenes</em></strong> &nbsp;&nbsp;&nbsp;
        <?php echo $cb($p['target_lainnya_chk'] ?? false); ?> <strong>Lainnya :</strong> <?php echo html_escape($p['target_lainnya_txt'] ?? '...'); ?>
    </div>
    <div class="hdr-sub"><?php echo html_escape($lokasi_lab); ?></div>

    <?php echo $render_header_info($nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji); ?>

    <table class="grid-tbl" style="margin-top: 3px;">
        <colgroup><col style="width: 24%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 21%;"></colgroup>
        <tr><td colspan="7" class="bg-gray text-bold">Homogenisasi Sampel</td></tr>
        <tr>
            <td class="text-bold">Penimbangan / Pemipetan *)</td>
            <?php for ($i = 1; $i <= 5; $i++): $bU = $t_unit[$i-1]['bobot'] ?? ($p['bobot_n'.$i] ?? '25,0'); ?>
                <td class="text-center"><strong>n<?php echo $i; ?>:</strong> <?php echo html_escape($bU); ?></td>
            <?php endfor; ?>
            <td><?php echo $cb(($p['satuan_contoh'] ?? 'g') === 'g'); ?> g &nbsp; <?php echo $cb(($p['satuan_contoh'] ?? '') === 'mL'); ?> mL</td>
        </tr>
        <tr>
            <td class="text-bold">Pelarut / Pengencer</td>
            <td colspan="3">Volume: <strong><?php echo html_escape($p['volume_pelarut'] ?? '225'); ?> mL</strong></td>
            <td colspan="3">
                <?php echo $cb(($p['jenis_pelarut'] ?? '') === 'Half Fraser Broth'); ?> Half Fraser Broth &nbsp;
                <?php echo $cb(($p['jenis_pelarut'] ?? 'BPW') === 'BPW'); ?> BPW &nbsp;
                <?php echo $cb(($p['jenis_pelarut'] ?? '') === 'Lainnya'); ?> <?php echo html_escape($p['pelarut_lainnya'] ?? 'Lainnya'); ?>
            </td>
        </tr>
    </table>

    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.2pt;">
        <colgroup>
            <col style="width: 7%;"><col style="width: 14%;"><col style="width: 11%;"><col style="width: 17%;"><col style="width: 8%;"><col style="width: 8%;">
            <col style="width: 4.5%;"><col style="width: 4.5%;"><col style="width: 4.5%;"><col style="width: 4.5%;"><col style="width: 4.5%;">
            <col style="width: 12.5%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="3">Tanggal</th><th rowspan="3">Tahapan Uji</th><th rowspan="3">Volume Inokulasi</th><th rowspan="3">Media / Pereaksi</th>
                <th colspan="2">Inkubasi</th><th colspan="5">Pengamatan SAMPEL UJI</th><th rowspan="2">KONTROL POSITIF</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="2">Suhu (°C)</th><th rowspan="2">Waktu (Jam)</th><th colspan="5">n1 s/d n5</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th>n1</th><th>n2</th><th>n3</th><th>n4</th><th>n5</th>
                <th style="font-size: 5.6pt;"><?php echo html_escape(($p['mikroba_baku'] ?? '-') . ' / ' . ($p['mikroba_atcc'] ?? '-')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($u_by_stage as $si => $stKey):
                $kr = $t_kond[$si] ?? array();
            ?>
            <tr>
                <td class="text-center"><?php echo html_escape($fmt_tgl($kr['tanggal'] ?? '')); ?></td>
                <td style="font-size: 5.8pt;">
                    <?php if ($stKey === 'pra_pengayaan'): ?>
                        <?php echo $cb(($p['pra_tahap_opt'] ?? '') === 'Pra-Pengayaan'); ?> Pra-Pengayaan<br>
                        <?php echo $cb(($p['pra_tahap_opt'] ?? 'Pengayaan Primer') === 'Pengayaan Primer'); ?> Pengayaan Primer
                    <?php elseif ($stKey === 'pengayaan'): ?>
                        <?php echo $cb(($p['pengayaan_tahap_opt'] ?? 'Pengayaan') === 'Pengayaan'); ?> Pengayaan<br>
                        <?php echo $cb(($p['pengayaan_tahap_opt'] ?? '') === 'Pengayaan Sekunder'); ?> Pengayaan Sekunder
                    <?php elseif ($stKey === 'konfirmasi_konv'): ?>
                        <strong>KONFIRMASI</strong><br>
                        <?php echo $cb($p['konf_kit_chk'] ?? false); ?> Kit Biokimia<br>
                        <strong>Biokimia Konvensional:</strong><br>
                        <?php echo $cb($p['konf_salmo_chk'] ?? false); ?> <em>Salmonella</em> spp<br>
                        <?php echo $cb($p['konf_list_chk'] ?? false); ?> <em>L. monocytogenes</em>
                    <?php else: ?>
                        <strong><?php echo html_escape($kr['tahap'] ?? ''); ?></strong>
                    <?php endif; ?>
                </td>
                <td style="font-size: 5.8pt;">
                    <?php if ($stKey === 'perbanyakan'): ?>
                        <?php echo $cb(($p['perbanyakan_vol_opt'] ?? '1 koloni terduga') === '1 koloni terduga'); ?> 1 koloni terduga<br>
                        <?php echo $cb(($p['perbanyakan_vol_opt'] ?? '') === '≤5 koloni terduga'); ?> ≤5 koloni terduga
                    <?php else: ?><?php echo html_escape($kr['volume'] ?? ''); ?><?php endif; ?>
                </td>
                <td style="font-size: 5.7pt;">
                    <?php if ($stKey === 'pra_pengayaan'): ?>
                        <?php echo $cb(($p['pra_media_opt'] ?? '') === 'Half Fraser Broth + supp'); ?> Half Fraser Broth + supp (30±1°C, 25±1j)<br>
                        <?php echo $cb(($p['pra_media_opt'] ?? 'BPW') === 'BPW'); ?> BPW (34-38°C, 18±2j)
                    <?php elseif ($stKey === 'pengayaan'): ?>
                        <?php echo $cb($p['pengayaan_media_rvs'] ?? false); ?> 10 mL RVS / MSRV plate *) (41,5±1°C, 24±3j)<br>
                        <?php echo $cb($p['pengayaan_media_mkttn'] ?? false); ?> 10 mL MKTTn (37±1°C, 24±2j)<br>
                        <?php echo $cb($p['pengayaan_media_fraser'] ?? false); ?> 10 mL Fraser Broth + supp
                    <?php elseif ($stKey === 'isolasi'): ?>
                        <?php echo $cb(strpos($p['isolasi_media_opt'] ?? 'BGA', 'BGA') !== false); ?> BGA dan XLD (37°C, 24±3j)<br>
                        <?php echo $cb(strpos($p['isolasi_media_opt'] ?? '', 'ALOA') !== false); ?> ALOA dan Palcam (37°C, 48±2j)
                    <?php elseif ($stKey === 'perbanyakan'): ?>
                        <?php echo $cb(strpos($p['perbanyakan_media_opt'] ?? 'TSA', 'TSA') !== false); ?> TSA / NA *) (34-38°C, 21±3j)<br>
                        <?php echo $cb(strpos($p['perbanyakan_media_opt'] ?? '', 'TSYEA') !== false); ?> TSYEA (35-37°C, 18-24j)
                    <?php elseif ($stKey === 'konfirmasi_konv'): ?>
                        Kit: <strong><?php echo html_escape($p['kit_biokimia_nama'] ?? '-'); ?></strong> (%ID: <?php echo html_escape($p['kit_biokimia_id'] ?? '-'); ?>)<br>
                        • Salmonella: 1. Gram, 2. TSIA, 3. Urea Agar, 4. LDC, 5. Serologi<br>
                        • Listeria: 1. Gram, 2. D-Xylose, 3. L-Rhamnose, 4. Hemolisis, 5. CAMP, 6. Katalase, 7. Motilitas
                    <?php endif; ?>
                </td>
                <td class="text-center"><?php echo html_escape($kr['suhu'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($kr['waktu'] ?? ''); ?></td>
                <?php for ($ui = 0; $ui < 5; $ui++):
                    $val_cell = $t_unit[$ui][$stKey] ?? '';
                    if ($stKey === 'konfirmasi_konv' && !empty($t_unit[$ui]['konfirmasi_kit'])) {
                        $val_cell = trim($val_cell . ' / ' . $t_unit[$ui]['konfirmasi_kit'], ' /');
                    }
                ?>
                    <td class="text-center"><?php echo html_escape($val_cell); ?></td>
                <?php endfor; ?>
                <td class="text-center"><?php echo html_escape($kr['kontrol_positif'] ?? ''); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="5"><strong>Keterangan :</strong> <?php echo $cb(true); ?> tandai sesuai pilihan &nbsp;|&nbsp; *) coret yg tidak perlu | N/A: tidak dilakukan</td>
                <td class="bg-gray text-bold text-center">HASIL</td>
                <?php for ($ui = 0; $ui < 5; $ui++): $ha = $t_unit[$ui]['hasil_akhir'] ?? '-'; ?>
                    <td class="text-center text-bold"><?php echo html_escape($ha); ?></td>
                <?php endfor; ?>
                <td class="text-center">/ <?php echo html_escape($p['satuan_hasil_bobot'] ?? '25 g'); ?> sampel</td>
            </tr>
        </tbody>
    </table>

    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.2pt;">
        <colgroup><col style="width: 50%;"><col style="width: 50%;"></colgroup>
        <tr class="bg-gray text-bold"><td>Positif <em>Salmonella</em> spp * :</td><td>Positif <em>Listeria monocytogenes</em> * :</td></tr>
        <tr>
            <td style="vertical-align: top;">
                • <strong>XLD :</strong> Koloni merah dengan atau tanpa bintik hitam di tengah.<br>
                • <strong>BGA :</strong> Koloni transparan, tidak berwarna, atau pink atau putih keruh dengan zona merah muda hingga merah di sekelilingnya.
            </td>
            <td style="vertical-align: top;">
                • <strong>ALOA :</strong> Koloni berwarna biru kehijauan dikelilingi oleh halo yang keruh.<br>
                • <strong>Palcam :</strong> Koloni berwarna hitam dan dikelilingi zona berwarna abu-abu.
            </td>
        </tr>
    </table>

    <?php echo $render_pustaka_kesimpulan_ttd('POM-06.02/CFM.01/SOP.01/F.01B.10', 'Lembar 1 dari 1 halaman'); ?>
</div>
<?php
$lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? '');
if (!empty($lampiran_alat)) {
    $this->load->view('pengujian/partials_lampiran_lcp', compact('lampiran_alat', 'sampel', 'hasil', 'penguji', 'verifier', 'ttd_penguji_img', 'ttd_penyelia_img', 'status_sesi'));
}
?>
</body>
</html>
