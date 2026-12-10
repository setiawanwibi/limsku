<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require VIEWPATH . 'pengujian/partials_pangan_mikro_helpers.php';
/**
 * LCP Mikrobiologi Pangan: CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN (n=30) (PANG-MIK-07)
 * Replikasi presisi 100% file Excel resmi: POM-06.02/CFM.01/SOP.01/F.01B.12 (Rapih hal.1 & hal.2 - Landscape)
 */
$t_kond = isset($p['tabel_tahapan_kondisi']) && is_array($p['tabel_tahapan_kondisi']) ? $p['tabel_tahapan_kondisi'] : array();
$t_unit = isset($p['tabel_unit_pengamatan']) && is_array($p['tabel_unit_pengamatan']) ? $p['tabel_unit_pengamatan'] : array();
$hal1_stages = array('pra_pengayaan', 'pengayaan', 'isolasi', 'perbanyakan');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP F.01B.12 - Cemaran Mikroba Kualitatif (n=30) - <?php echo html_escape($nama_sampel); ?></title>
    <style>
        @page { size: A4 landscape; margin: 6mm 7mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 14px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 6.4pt; color: #000; line-height: 1.12; }
        .no-print { position: fixed; top: 12px; right: 20px; z-index: 9999; display: flex; gap: 8px; background: rgba(255,255,255,.95); padding: 6px 12px; border-radius: 6px; box-shadow: 0 3px 12px rgba(0,0,0,.25); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border: none; border-radius: 5px; font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-print { background: #198754; color: #fff; } .btn-close { background: #6c757d; color: #fff; }
        .sheet { width: 297mm; min-height: 210mm; margin: 0 auto 14px; padding: 6mm 7mm; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,.3); page-break-after: always; }
        .sheet:last-of-type { page-break-after: auto; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .grid-tbl td, .grid-tbl th, .info-tbl td { border: 0.75pt solid #000; padding: 1.5px 2.5px; vertical-align: middle; word-wrap: break-word; }
        .no-border-tbl td { border: none; padding: 1px 2px; }
        .text-center { text-align: center; } .text-bold { font-weight: bold; } .bg-gray { background: #f2f2f2; }
        .hdr-title { text-align: center; font-weight: bold; font-size: 9.6pt; margin: 0; }
        .hdr-sub { text-align: center; font-size: 7.6pt; margin: 2px 0 3px; border-bottom: 1.2pt solid #000; padding-bottom: 2px; }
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
<?php
$render_header_n30 = function() use ($cb, $p, $lokasi_lab, $render_header_info, $nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji) {
    ob_start(); ?>
    <div class="hdr-title">LAMPIRAN CATATAN PENGUJIAN</div>
    <div class="hdr-title" style="font-size: 9pt;">CEMARAN MIKROBA KUALITATIF SEDIAAN PANGAN ( n = 30 )</div>
    <div class="text-center" style="font-size: 7.2pt; margin-top: 2px;">
        <?php echo $cb($p['target_cronobacter'] ?? false); ?> <strong>Deteksi <em>Cronobacter sakazakii</em></strong> &nbsp;&nbsp;&nbsp;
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
    <?php echo $render_header_n30(); ?>
    <table class="grid-tbl" style="margin-top: 2px;">
        <colgroup><col style="width: 17%;"><?php for ($i=0; $i<10; $i++) echo '<col style="width: 6.6%;">'; ?><col style="width: 17%;"></colgroup>
        <tr><td colspan="12" class="bg-gray text-bold">Homogenisasi Sampel (n1 s/d n30)</td></tr>
        <?php for ($grp = 0; $grp < 3; $grp++): $base = $grp * 10; ?>
        <tr>
            <?php if ($grp === 0): ?><td rowspan="3" class="text-bold">Penimbangan / Pemipetan *)</td><?php endif; ?>
            <?php for ($j = 1; $j <= 10; $j++): $idxU = $base + $j; $bU = $t_unit[$idxU-1]['bobot'] ?? ($p['bobot_per_unit'] ?? '10,0'); ?>
                <td class="text-center"><strong>n<?php echo $idxU; ?>:</strong> <?php echo html_escape($bU); ?></td>
            <?php endfor; ?>
            <td><?php echo $cb(($p['satuan_contoh'] ?? 'g') === 'g'); ?> g / <?php echo $cb(($p['satuan_contoh'] ?? '') === 'mL'); ?> mL</td>
        </tr>
        <?php endfor; ?>
        <tr>
            <td class="text-bold">Pelarut / Pengencer</td>
            <td colspan="5">Volume: <strong><?php echo html_escape($p['volume_pelarut'] ?? '225'); ?> mL</strong></td>
            <td colspan="6"><?php echo $cb(($p['jenis_pelarut'] ?? 'BPW') === 'BPW'); ?> BPW &nbsp; <?php echo $cb(($p['jenis_pelarut'] ?? '') === 'Lainnya'); ?> Lainnya: <?php echo html_escape($p['pelarut_lainnya'] ?? '...'); ?></td>
        </tr>
    </table>

    <table class="grid-tbl" style="margin-top: 3px; font-size: 5.9pt;">
        <colgroup>
            <col style="width: 6%;"><col style="width: 11%;"><col style="width: 8.5%;"><col style="width: 14%;"><col style="width: 5.5%;"><col style="width: 5.5%;">
            <?php for ($i=0; $i<10; $i++) echo '<col style="width: 3.8%;">'; ?>
            <col style="width: 11.5%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="2">Tanggal</th><th rowspan="2">Tahapan Uji</th><th rowspan="2">Volume</th><th rowspan="2">Media / Pereaksi</th>
                <th>Suhu (°C)</th><th>Waktu (Jam)</th><th colspan="10">Pengamatan SAMPEL UJI (Baris 1: n1..10 | Baris 2: n11..20 | Baris 3: n21..30)</th><th>KONTROL POSITIF</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th colspan="2">Inkubasi</th><th colspan="10">Unit ke-1 s/d 30</th>
                <th style="font-size: 5.4pt;"><?php echo html_escape(($p['mikroba_baku'] ?? '-') . ' / ' . ($p['mikroba_atcc'] ?? '-')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hal1_stages as $si => $stKey): $kr = $t_kond[$si] ?? array(); ?>
                <?php for ($grp = 0; $grp < 3; $grp++): $base = $grp * 10; ?>
                <tr>
                    <?php if ($grp === 0): ?>
                        <td rowspan="3" class="text-center"><?php echo html_escape($fmt_tgl($kr['tanggal'] ?? '')); ?></td>
                        <td rowspan="3" class="text-bold"><?php echo html_escape($kr['tahap'] ?? ''); ?></td>
                        <td rowspan="3"><?php echo html_escape($kr['volume'] ?? ''); ?></td>
                        <td rowspan="3" style="font-size: 5.5pt;">
                            <?php if ($stKey === 'pra_pengayaan'): ?>
                                <?php echo $cb(strpos($p['pra_media_opt'] ?? 'BPW', 'BPW') !== false); ?> BPW (37.0/34-38°C, 18±2j)
                            <?php elseif ($stKey === 'pengayaan'): ?>
                                <?php echo $cb($p['pengayaan_media_rvs'] ?? false); ?> RVS/MSRV* (41,5±1°C)<br>
                                <?php echo $cb($p['pengayaan_media_mkttn'] ?? false); ?> MKTTn (37±1°C)<br>
                                <?php echo $cb($p['pengayaan_media_csb'] ?? false); ?> 10 mL CSB
                            <?php elseif ($stKey === 'isolasi'): ?>
                                <?php echo $cb(strpos($p['isolasi_media_opt'] ?? 'CCIA', 'CCIA') !== false); ?> CCIA (37.0°C, 24±2j)<br>
                                <?php echo $cb(strpos($p['isolasi_media_opt'] ?? '', 'BGA') !== false); ?> BGA dan XLD (34-38°C, 21±3j)
                            <?php else: ?>
                                <?php echo $cb(strpos($p['perbanyakan_media_opt'] ?? 'TSA', 'TSA') !== false); ?> TSA / NA *) (35-37°C, 18-24j)
                            <?php endif; ?>
                        </td>
                        <td rowspan="3" class="text-center"><?php echo html_escape($kr['suhu'] ?? ''); ?></td>
                        <td rowspan="3" class="text-center"><?php echo html_escape($kr['waktu'] ?? ''); ?></td>
                    <?php endif; ?>
                    <?php for ($j = 1; $j <= 10; $j++): $idxU = $base + $j; ?>
                        <td class="text-center"><span style="color:#666; font-size:5pt;">n<?php echo $idxU; ?>:</span><br><strong><?php echo html_escape($t_unit[$idxU-1][$stKey] ?? ''); ?></strong></td>
                    <?php endfor; ?>
                    <?php if ($grp === 0): ?>
                        <td rowspan="3" class="text-center"><?php echo html_escape($kr['kontrol_positif'] ?? ''); ?></td>
                    <?php endif; ?>
                </tr>
                <?php endfor; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table class="grid-tbl" style="margin-top: 5px;">
        <colgroup><col style="width: 50%;"><col style="width: 50%;"></colgroup>
        <tr><td class="text-bold">Penguji :</td><td class="text-bold">Diperiksa Oleh :</td></tr>
        <tr style="height: 34pt;">
            <td class="text-center"><?php if (!empty($ttd_penguji_img)): ?><img src="<?php echo $ttd_penguji_img; ?>" style="max-height: 28px;" alt="TTD"><br><?php endif; ?><strong><?php echo html_escape($nama_penguji); ?></strong></td>
            <td class="text-center"><?php if ($status_sesi === 'Approved / Final' || $status_sesi === 'Menunggu Approval'): ?><?php if (!empty($ttd_penyelia_img)): ?><img src="<?php echo $ttd_penyelia_img; ?>" style="max-height: 28px;" alt="TTD Penyelia"><br><?php endif; ?><strong><?php echo html_escape($nama_penyelia); ?></strong><?php else: ?>(TTD, Nama)<?php endif; ?></td>
        </tr>
        <tr><td>Tanggal : <?php echo html_escape($tgl_selesai); ?></td><td>Tanggal : <?php echo ($status_sesi === 'Approved / Final' || $status_sesi === 'Menunggu Approval') ? html_escape($tgl_verif) : '-'; ?></td></tr>
    </table>
    <table class="no-border-tbl" style="margin-top: 2px;">
        <tr><td style="font-size: 7pt; font-weight: bold;">POM-06.02/CFM.01/SOP.01/F.01B.12</td><td style="font-size: 7pt; text-align: right;">Lembar 1 dari 2 halaman</td></tr>
    </table>
</div>

<!-- HALAMAN 2 -->
<div class="sheet">
    <?php echo $render_header_n30(); ?>
    <?php $kr_konf = $t_kond[4] ?? array(); ?>
    <table class="grid-tbl" style="margin-top: 3px; font-size: 5.9pt;">
        <colgroup>
            <col style="width: 6%;"><col style="width: 11%;"><col style="width: 8.5%;"><col style="width: 15%;"><col style="width: 10%;">
            <?php for ($i=0; $i<10; $i++) echo '<col style="width: 3.8%;">'; ?>
            <col style="width: 11.5%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th>Tanggal</th><th>KONFIRMASI</th><th>Volume</th><th>Media / Pereaksi</th><th>Inkubasi</th>
                <th colspan="10">Pengamatan SAMPEL UJI (n1..n10 / n11..n20 / n21..n30)</th><th>KONTROL POSITIF</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($grp = 0; $grp < 3; $grp++): $base = $grp * 10; ?>
            <tr>
                <?php if ($grp === 0): ?>
                    <td rowspan="3" class="text-center"><?php echo html_escape($fmt_tgl($kr_konf['tanggal'] ?? '')); ?></td>
                    <td rowspan="3" class="text-bold">Biokimia Kit / Konvensional<br>(<em>C. sakazakii</em> / <em>Salmonella</em> sp)</td>
                    <td rowspan="3">Sesuai kit / 1 Ose</td>
                    <td rowspan="3" style="font-size: 5.3pt;">
                        <?php echo $cb($p['konf_kit_chk'] ?? false); ?> <strong>Kit:</strong> <?php echo html_escape($p['kit_biokimia_nama'] ?? '-'); ?> (%ID: <?php echo html_escape($p['kit_biokimia_id'] ?? '-'); ?>)<br>
                        <?php echo $cb($p['konf_crono_chk'] ?? false); ?> <strong>C. sakazakii:</strong> Oksidase, Hydrolysis of 4-Nitrophenyl (PNP) α-D-glucopyranoside, LDC, L-ornithine, D-Arabitol, D-Sorbitol, D-Sucrose<br>
                        <?php echo $cb($p['konf_salmo_chk'] ?? false); ?> <strong>Salmonella:</strong> 1. Gram, 2. TSIA, 3. Urea Agar, 4. LDC, 5. Serologi *)
                    </td>
                    <td rowspan="3" class="text-center">sesuai masing-masing uji</td>
                <?php endif; ?>
                <?php for ($j = 1; $j <= 10; $j++): $idxU = $base + $j; $vK = trim(($t_unit[$idxU-1]['konfirmasi_konv'] ?? '') . ' ' . ($t_unit[$idxU-1]['konfirmasi_kit'] ?? '')); ?>
                    <td class="text-center"><span style="color:#666; font-size:5pt;">n<?php echo $idxU; ?>:</span><br><?php echo html_escape($vK); ?></td>
                <?php endfor; ?>
                <?php if ($grp === 0): ?>
                    <td rowspan="3" class="text-center"><?php echo html_escape($kr_konf['kontrol_positif'] ?? ''); ?></td>
                <?php endif; ?>
            </tr>
            <?php endfor; ?>
            <?php for ($grp = 0; $grp < 3; $grp++): $base = $grp * 10; ?>
            <tr class="bg-gray">
                <?php if ($grp === 0): ?><td colspan="5" rowspan="3"><strong>HASIL AKHIR (n1 s/d n30)</strong><br>Keterangan: <?php echo $cb(true); ?> tandai sesuai pilihan | *) coret yg tdk perlu</td><?php endif; ?>
                <?php for ($j = 1; $j <= 10; $j++): $idxU = $base + $j; ?>
                    <td class="text-center text-bold"><span style="font-size:5pt;">n<?php echo $idxU; ?>:</span> <?php echo html_escape($t_unit[$idxU-1]['hasil_akhir'] ?? '-'); ?></td>
                <?php endfor; ?>
                <?php if ($grp === 0): ?><td rowspan="3" class="text-center text-bold">/ <?php echo html_escape($p['satuan_hasil_bobot'] ?? '10 g'); ?> sampel</td><?php endif; ?>
            </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <table class="grid-tbl" style="margin-top: 3px; font-size: 5.9pt;">
        <colgroup><col style="width: 45%;"><col style="width: 55%;"></colgroup>
        <tr class="bg-gray text-bold"><td>Positif <em>Salmonella</em> spp * :</td><td>Positif <em>C. sakazakii</em> * :</td></tr>
        <tr>
            <td>• <strong>XLD :</strong> Koloni merah dengan/tanpa bintik hitam di tengah.<br>• <strong>BGA :</strong> Koloni transparan, tidak berwarna/pink/putih keruh dgn zona merah muda-merah.</td>
            <td>• <strong>CCIA :</strong> Koloni kecil (1-3 mm) biru sampai biru kehijauan.<br>• <strong>Oksidase:</strong> (-) tdk ungu 5-10 dtk | <strong>PNP α-D-glucopyranoside:</strong> (+) kuning | <strong>LDC:</strong> (-) | <strong>L-ornithine:</strong> (+) ungu keruh | <strong>D-Arabitol / D-Sucrose:</strong> (+) | <strong>D-Sorbitol:</strong> (-).</td>
        </tr>
    </table>

    <?php echo $render_pustaka_kesimpulan_ttd('POM-06.02/CFM.01/SOP.01/F.01B.12', 'Lembar 2 dari 2 halaman'); ?>
</div>
<?php
$lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? '');
if (!empty($lampiran_alat)) {
    $this->load->view('pengujian/partials_lampiran_lcp', compact('lampiran_alat', 'sampel', 'hasil', 'penguji', 'verifier', 'ttd_penguji_img', 'ttd_penyelia_img', 'status_sesi'));
}
?>
</body>
</html>
