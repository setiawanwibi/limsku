<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require VIEWPATH . 'pengujian/partials_pangan_mikro_helpers.php';
/**
 * LCP Mikrobiologi Pangan: CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=10) (PANG-MIK-06)
 * Replikasi presisi 100% file Excel resmi: POM-06.02/CFM.01/SOP.01/F.01B.11 (Rapih hal.1 & hal.2 - Landscape)
 */
$t_kond = isset($p['tabel_tahapan_kondisi']) && is_array($p['tabel_tahapan_kondisi']) ? $p['tabel_tahapan_kondisi'] : array();
$t_unit = isset($p['tabel_unit_pengamatan']) && is_array($p['tabel_unit_pengamatan']) ? $p['tabel_unit_pengamatan'] : array();
$hal1_stages = array('pra_pengayaan', 'pengayaan', 'isolasi', 'perbanyakan');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP F.01B.11 - Cemaran Mikroba Kualitatif (n=10) - <?php echo html_escape($nama_sampel); ?></title>
    <style>
        @page { size: A4 landscape; margin: 7mm 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 14px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 6.9pt; color: #000; line-height: 1.15; }
        .no-print { position: fixed; top: 12px; right: 20px; z-index: 9999; display: flex; gap: 8px; background: rgba(255,255,255,.95); padding: 6px 12px; border-radius: 6px; box-shadow: 0 3px 12px rgba(0,0,0,.25); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border: none; border-radius: 5px; font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-print { background: #198754; color: #fff; } .btn-close { background: #6c757d; color: #fff; }
        .sheet { width: 297mm; min-height: 210mm; margin: 0 auto 14px; padding: 7mm 8mm; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,.3); page-break-after: always; }
        .sheet:last-of-type { page-break-after: auto; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .grid-tbl td, .grid-tbl th, .info-tbl td { border: 0.75pt solid #000; padding: 2px 3px; vertical-align: middle; word-wrap: break-word; }
        .no-border-tbl td { border: none; padding: 1px 2px; }
        .text-center { text-align: center; } .text-bold { font-weight: bold; } .bg-gray { background: #f2f2f2; }
        .hdr-title { text-align: center; font-weight: bold; font-size: 10pt; margin: 0; }
        .hdr-sub { text-align: center; font-size: 8pt; margin: 2px 0 4px; border-bottom: 1.2pt solid #000; padding-bottom: 3px; }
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
<?php
$render_header_n10 = function() use ($cb, $p, $lokasi_lab, $render_header_info, $nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji) {
    ob_start(); ?>
    <div class="hdr-title">LAMPIRAN CATATAN PENGUJIAN</div>
    <div class="hdr-title" style="font-size: 9.2pt;">CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN ( n = 10 )</div>
    <div class="text-center" style="font-size: 7.4pt; margin-top: 2px;">
        <?php echo $cb($p['target_entero'] ?? false); ?> <strong>Deteksi Enterobacteriaceae</strong> &nbsp;&nbsp;&nbsp;
        <?php echo $cb($p['target_salmonella'] ?? false); ?> <strong>Deteksi <em>Salmonella</em> sp</strong> &nbsp;&nbsp;&nbsp;
        <?php echo $cb($p['target_lainnya_chk'] ?? false); ?> <strong>Lainnya :</strong> <?php echo html_escape($p['target_lainnya_txt'] ?? '...'); ?>
    </div>
    <div class="hdr-sub"><?php echo html_escape($lokasi_lab); ?></div>
    <?php echo $render_header_info($nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji); ?>
    <?php return ob_get_clean();
};
?>
<!-- HALAMAN 1 -->
<div class="sheet">
    <?php echo $render_header_n10(); ?>
    <table class="grid-tbl" style="margin-top: 3px;">
        <colgroup><col style="width: 18%;"><?php for ($i=0; $i<10; $i++) echo '<col style="width: 6.5%;">'; ?><col style="width: 17%;"></colgroup>
        <tr><td colspan="12" class="bg-gray text-bold">Homogenisasi Sampel</td></tr>
        <tr>
            <td class="text-bold">Penimbangan / Pemipetan *)</td>
            <?php for ($i = 1; $i <= 10; $i++): $bU = $t_unit[$i-1]['bobot'] ?? ($p['bobot_per_unit'] ?? '25,0'); ?>
                <td class="text-center"><strong>n<?php echo $i; ?></strong><br><?php echo html_escape($bU); ?></td>
            <?php endfor; ?>
            <td><?php echo $cb(($p['satuan_contoh'] ?? 'g') === 'g'); ?> g &nbsp; <?php echo $cb(($p['satuan_contoh'] ?? '') === 'mL'); ?> mL</td>
        </tr>
        <tr>
            <td class="text-bold">Pelarut / Pengencer</td>
            <td colspan="5">Volume: <strong><?php echo html_escape($p['volume_pelarut'] ?? '225'); ?> mL</strong></td>
            <td colspan="6"><?php echo $cb(($p['jenis_pelarut'] ?? 'BPW') === 'BPW'); ?> BPW &nbsp; <?php echo $cb(($p['jenis_pelarut'] ?? '') === 'Lainnya'); ?> Lainnya: <?php echo html_escape($p['pelarut_lainnya'] ?? '...'); ?></td>
        </tr>
    </table>

    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.3pt;">
        <colgroup>
            <col style="width: 6.5%;"><col style="width: 12%;"><col style="width: 9%;"><col style="width: 14.5%;"><col style="width: 6%;"><col style="width: 6%;">
            <?php for ($i=0; $i<10; $i++) echo '<col style="width: 3.5%;">'; ?>
            <col style="width: 11%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="3">Tanggal</th><th rowspan="3">Tahapan Uji</th><th rowspan="3">Volume Inokulasi</th><th rowspan="3">Media / Pereaksi</th>
                <th colspan="2">Inkubasi</th><th colspan="10">Pengamatan SAMPEL UJI</th><th rowspan="2">KONTROL POSITIF</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="2">Suhu (°C)</th><th rowspan="2">Waktu (Jam)</th><th colspan="10">n1 s/d n10</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <?php for ($i=1; $i<=10; $i++) echo "<th>n{$i}</th>"; ?>
                <th style="font-size: 5.5pt;"><?php echo html_escape(($p['mikroba_baku'] ?? '-') . ' / ' . ($p['mikroba_atcc'] ?? '-')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hal1_stages as $si => $stKey): $kr = $t_kond[$si] ?? array(); ?>
            <tr>
                <td class="text-center"><?php echo html_escape($fmt_tgl($kr['tanggal'] ?? '')); ?></td>
                <td class="text-bold"><?php echo html_escape($kr['tahap'] ?? ''); ?></td>
                <td><?php echo html_escape($kr['volume'] ?? ''); ?></td>
                <td style="font-size: 5.8pt;">
                    <?php if ($stKey === 'pra_pengayaan'): ?>
                        <?php echo $cb(strpos($p['pra_media_opt'] ?? 'BPW', 'BPW') !== false); ?> BPW (37.0°C, 18±2 jam)
                    <?php elseif ($stKey === 'pengayaan'): ?>
                        <?php echo $cb($p['pengayaan_media_rvs'] ?? false); ?> 10 mL RVS / MSRV* (41,5±1°C, 24±3j)<br>
                        <?php echo $cb($p['pengayaan_media_mkttn'] ?? false); ?> 10 mL MKTTn (37±1°C)
                    <?php elseif ($stKey === 'isolasi'): ?>
                        <?php echo $cb(strpos($p['isolasi_media_opt'] ?? 'VRBGA', 'VRBGA') !== false); ?> VRBGA (37.0°C, 24±2j)<br>
                        <?php echo $cb(strpos($p['isolasi_media_opt'] ?? '', 'BGA') !== false); ?> BGA dan XLD
                    <?php else: ?>
                        <?php echo $cb(strpos($p['perbanyakan_media_opt'] ?? 'TSA', 'TSA') !== false); ?> TSA / NA *) (35-37°C, 18-24j)
                    <?php endif; ?>
                </td>
                <td class="text-center"><?php echo html_escape($kr['suhu'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($kr['waktu'] ?? ''); ?></td>
                <?php for ($ui = 0; $ui < 10; $ui++): ?>
                    <td class="text-center"><?php echo html_escape($t_unit[$ui][$stKey] ?? ''); ?></td>
                <?php endfor; ?>
                <td class="text-center"><?php echo html_escape($kr['kontrol_positif'] ?? ''); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="grid-tbl" style="margin-top: 8px;">
        <colgroup><col style="width: 50%;"><col style="width: 50%;"></colgroup>
        <tr><td class="text-bold">Penguji :</td><td class="text-bold">Diperiksa Oleh :</td></tr>
        <tr style="height: 44pt;">
            <td class="text-center">
                <?php if (!empty($ttd_penguji_img)): ?><img src="<?php echo $ttd_penguji_img; ?>" style="max-height: 36px;" alt="TTD"><br><?php endif; ?>
                <strong><?php echo html_escape($nama_penguji); ?></strong>
            </td>
            <td class="text-center">
                <?php if ($status_sesi === 'Approved / Final' || $status_sesi === 'Menunggu Approval'): ?>
                    <?php if (!empty($ttd_penyelia_img)): ?><img src="<?php echo $ttd_penyelia_img; ?>" style="max-height: 36px;" alt="TTD"><br><?php endif; ?>
                    <strong><?php echo html_escape($nama_penyelia); ?></strong>
                <?php else: ?>
                    <span style="color:#777; font-style:italic;">(TTD, Nama)</span>
                <?php endif; ?>
            </td>
        </tr>
        <tr><td>Tanggal : <?php echo html_escape($tgl_selesai); ?></td><td>Tanggal : <?php echo ($status_sesi === 'Approved / Final' || $status_sesi === 'Menunggu Approval') ? html_escape($tgl_verif) : '-'; ?></td></tr>
    </table>
    <table class="no-border-tbl" style="margin-top: 4px;">
        <tr><td style="font-size: 7pt; font-weight: bold;">POM-06.02/CFM.01/SOP.01/F.01B.11</td><td style="font-size: 7pt; text-align: right;">Lembar 1 dari 2 halaman</td></tr>
    </table>
</div>

<!-- HALAMAN 2 -->
<div class="sheet">
    <?php echo $render_header_n10(); ?>
    <?php $kr_konf = $t_kond[4] ?? array(); ?>
    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.3pt;">
        <colgroup>
            <col style="width: 6.5%;"><col style="width: 12%;"><col style="width: 9%;"><col style="width: 14.5%;"><col style="width: 6%;"><col style="width: 6%;">
            <?php for ($i=0; $i<10; $i++) echo '<col style="width: 3.5%;">'; ?>
            <col style="width: 11%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="2">Tanggal</th><th rowspan="2">KONFIRMASI</th><th rowspan="2">Volume Inokulasi</th><th rowspan="2">Media / Pereaksi</th>
                <th>Suhu (°C)</th><th>Waktu (Jam)</th><th colspan="10">Pengamatan SAMPEL UJI (n1 s/d n10)</th><th>KONTROL POSITIF</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th colspan="2">sesuai masing-masing uji</th>
                <?php for ($i=1; $i<=10; $i++) echo "<th>n{$i}</th>"; ?>
                <th><?php echo html_escape($kr_konf['kontrol_positif'] ?? 'Positif'); ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center"><?php echo html_escape($fmt_tgl($kr_konf['tanggal'] ?? '')); ?></td>
                <td class="text-bold"><?php echo $cb($p['konf_kit_chk'] ?? false); ?> Biokimia Kit</td>
                <td>sesuai manual kit</td>
                <td>Kit: <strong><?php echo html_escape($p['kit_biokimia_nama'] ?? '-'); ?></strong><br>%ID: <?php echo html_escape($p['kit_biokimia_id'] ?? '-'); ?></td>
                <td class="text-center" colspan="2">sesuai kit</td>
                <?php for ($ui = 0; $ui < 10; $ui++): ?>
                    <td class="text-center"><?php echo html_escape($t_unit[$ui]['konfirmasi_kit'] ?? ''); ?></td>
                <?php endfor; ?>
                <td class="text-center">-</td>
            </tr>
            <tr>
                <td class="text-center"><?php echo html_escape($fmt_tgl($kr_konf['tanggal'] ?? '')); ?></td>
                <td style="font-size: 5.8pt;">
                    <strong>Biokimia Konvensional:</strong><br>
                    <?php echo $cb($p['konf_entero_chk'] ?? false); ?> <strong>Enterobacteriaceae</strong> (1. Fermentasi, 2. Oksidase)<br>
                    <?php echo $cb($p['konf_salmo_chk'] ?? false); ?> <strong><em>Salmonella</em> spp.</strong> (1. Gram, 2. TSIA, 3. Urea, 4. LDC, 5. Serologi*)
                </td>
                <td>1 Ose</td>
                <td style="font-size: 5.7pt;">
                    • <strong>Enterobacteriaceae:</strong> 1. Glucose OF (+ mineral oil), 2. kertas sitokrom oksidase<br>
                    • <strong>Salmonella:</strong> 1. Set Pewarnaan Gram, 2. TSIA, 3. Urea Agar + supp, 4. LDC Broth, 5. Antisera polivalen O,H,Vi *)
                </td>
                <td class="text-center" colspan="2">sesuai uji</td>
                <?php for ($ui = 0; $ui < 10; $ui++): ?>
                    <td class="text-center"><?php echo html_escape($t_unit[$ui]['konfirmasi_konv'] ?? ''); ?></td>
                <?php endfor; ?>
                <td class="text-center"><?php echo html_escape($kr_konf['kontrol_positif'] ?? ''); ?></td>
            </tr>
            <tr class="bg-gray text-bold">
                <td colspan="4">Keterangan : <?php echo $cb(true); ?> tandai sesuai pilihan | *) coret yg tdk perlu</td>
                <td colspan="2" class="text-center">HASIL</td>
                <?php for ($ui = 0; $ui < 10; $ui++): ?>
                    <td class="text-center"><?php echo html_escape($t_unit[$ui]['hasil_akhir'] ?? '-'); ?></td>
                <?php endfor; ?>
                <td class="text-center">/ <?php echo html_escape($p['satuan_hasil_bobot'] ?? '25 g'); ?></td>
            </tr>
        </tbody>
    </table>

    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.2pt;">
        <colgroup><col style="width: 50%;"><col style="width: 50%;"></colgroup>
        <tr class="bg-gray text-bold"><td>Positif <em>Salmonella</em> spp * :</td><td>Positif <em>Enterobacteriaceae</em> * :</td></tr>
        <tr>
            <td>• <strong>XLD :</strong> Koloni merah dengan/tanpa bintik hitam di tengah. &nbsp;|&nbsp; • <strong>BGA :</strong> Koloni transparan/pink/putih keruh zona merah muda-merah.</td>
            <td>• <strong>VRBGA :</strong> Koloni merah-ungu diameter ≥ 0,5 mm dengan/tanpa zona presipitasi.</td>
        </tr>
    </table>

    <?php echo $render_pustaka_kesimpulan_ttd('POM-06.02/CFM.01/SOP.01/F.01B.11', 'Lembar 2 dari 2 halaman'); ?>
</div>
<?php
$lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? '');
if (!empty($lampiran_alat)) {
    $this->load->view('pengujian/partials_lampiran_lcp', compact('lampiran_alat', 'sampel', 'hasil', 'penguji', 'verifier', 'ttd_penguji_img', 'ttd_penyelia_img', 'status_sesi'));
}
?>
</body>
</html>
