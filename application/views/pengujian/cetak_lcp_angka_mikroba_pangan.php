<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require VIEWPATH . 'pengujian/partials_pangan_mikro_helpers.php';
/**
 * LCP Mikrobiologi Pangan: ANGKA MIKROBA SPESIFIK SEDIAAN PANGAN (PANG-MIK-01)
 * Replikasi presisi 100% file Excel resmi: POM-06.02/CFM.01/SOP.01/F.01B.05 (Sheet: Rapih full)
 */
$media_sel = array(
    'bpa' => $is_checked($p['media_bpa'] ?? false),
    'tsca' => $is_checked($p['media_tsca'] ?? false),
    'aloa' => $is_checked($p['media_aloa'] ?? false),
    'tbx' => $is_checked($p['media_tbx'] ?? false),
    'mypa' => $is_checked($p['media_mypa'] ?? false),
    'vrbga' => $is_checked($p['media_vrbga'] ?? false),
    'lain' => $is_checked($p['media_lainnya_chk'] ?? false),
);
$suhu_sel = $p['suhu_inkubasi'] ?? '37 ± 1';
$waktu_sel = $p['waktu_inkubasi'] ?? '48±2';
$konf_rows = isset($p['tabel_konfirmasi_n']) && is_array($p['tabel_konfirmasi_n']) ? $p['tabel_konfirmasi_n'] : array();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP F.01B.05 - Angka Mikroba Spesifik Pangan - <?php echo html_escape($nama_sampel); ?></title>
    <style>
        @page { size: A4 portrait; margin: 7mm 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 14px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 7pt; color: #000; line-height: 1.15; }
        .no-print { position: fixed; top: 12px; right: 20px; z-index: 9999; display: flex; gap: 8px; background: rgba(255,255,255,.95); padding: 6px 12px; border-radius: 6px; box-shadow: 0 3px 12px rgba(0,0,0,.25); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border: none; border-radius: 5px; font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn-print { background: #198754; color: #fff; }
        .btn-close { background: #6c757d; color: #fff; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto 14px; padding: 8mm 8mm; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,.3); }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .grid-tbl td, .grid-tbl th, .info-tbl td { border: 0.75pt solid #000; padding: 2px 3px; vertical-align: middle; word-wrap: break-word; }
        .no-border-tbl td { border: none; padding: 1px 2px; }
        .text-center { text-align: center; } .text-right { text-align: right; } .text-bold { font-weight: bold; }
        .hdr-title { text-align: center; font-weight: bold; font-size: 10pt; margin: 0; }
        .hdr-sub { text-align: center; font-size: 8pt; margin: 2px 0 4px; border-bottom: 1.2pt solid #000; padding-bottom: 3px; }
        .cb-box { font-size: 8.5pt; font-family: "DejaVu Sans", Arial, sans-serif; }
        .bg-gray { background: #f2f2f2; }
        .kesimpulan-aktif { font-weight: bold; text-decoration: underline; }
        .kesimpulan-coret { text-decoration: line-through; color: #666; }
        .rep-block { page-break-inside: avoid; margin-top: 5px; }
        @media print {
            body { background: none; padding: 0; }
            .no-print { display: none !important; }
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
    <div class="hdr-title" style="font-size: 9.5pt;">ANGKA MIKROBA SPESIFIK SEDIAAN PANGAN</div>
    <table class="no-border-tbl" style="margin: 3px auto; width: 92%;">
        <tr>
            <td><?php echo $cb($p['target_sa'] ?? false); ?> <strong>ANGKA STAPHYLOCOCCUS AUREUS</strong></td>
            <td><?php echo $cb($p['target_lm'] ?? false); ?> <strong>ANGKA LISTERIA MONOCYTOGENES</strong></td>
        </tr>
        <tr>
            <td><?php echo $cb($p['target_bc'] ?? false); ?> <strong>ANGKA BACILLUS CEREUS</strong></td>
            <td><?php echo $cb($p['target_lainnya_chk'] ?? false); ?> <strong>Lainnya :</strong> <?php echo html_escape($p['target_lainnya_txt'] ?? '...........................'); ?></td>
        </tr>
    </table>
    <div class="hdr-sub"><?php echo html_escape($lokasi_lab); ?></div>

    <table class="info-tbl">
        <colgroup><col style="width: 32%;"><col style="width: 34%;"><col style="width: 14%;"><col style="width: 20%;"></colgroup>
        <tr>
            <td><strong>Nama Sampel Uji :</strong><br><?php echo html_escape($nama_sampel); ?></td>
            <td><strong>No. Kode Sampel Uji :</strong><br><?php echo html_escape($kode_sampel); ?></td>
            <td colspan="2">
                <strong>Tanggal Terima :</strong> <?php echo html_escape($tgl_terima); ?><br>
                <strong>Tanggal Mulai Uji :</strong> <?php echo html_escape($tgl_mulai); ?><br>
                <strong>Penguji :</strong> <?php echo html_escape($nama_penguji); ?>
            </td>
        </tr>
    </table>

    <table class="grid-tbl" style="margin-top: 3px;">
        <colgroup><col style="width: 26%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 19%;"></colgroup>
        <tr>
            <td class="text-bold">Penimbangan/Pemipetan Sampel</td>
            <td class="text-center"><strong>n1:</strong> <?php echo html_escape($p['bobot_n1'] ?? '25,0'); ?></td>
            <td class="text-center"><strong>n2:</strong> <?php echo html_escape($p['bobot_n2'] ?? '25,0'); ?></td>
            <td class="text-center"><strong>n3:</strong> <?php echo html_escape($p['bobot_n3'] ?? '25,0'); ?></td>
            <td class="text-center"><strong>n4:</strong> <?php echo html_escape($p['bobot_n4'] ?? '25,0'); ?></td>
            <td class="text-center"><strong>n5:</strong> <?php echo html_escape($p['bobot_n5'] ?? '25,0'); ?></td>
            <td><?php echo $cb(($p['satuan_contoh'] ?? 'g') === 'g'); ?> g &nbsp; <?php echo $cb(($p['satuan_contoh'] ?? '') === 'mL'); ?> mL</td>
        </tr>
        <tr>
            <td class="text-bold">Pelarut / Pengencer</td>
            <td colspan="4">Volume: <strong><?php echo html_escape($p['volume_pelarut'] ?? '225'); ?> mL</strong></td>
            <td colspan="2">
                <?php echo $cb(($p['jenis_pelarut'] ?? '') === 'PSS'); ?> PSS &nbsp;
                <?php echo $cb(($p['jenis_pelarut'] ?? 'BPW') === 'BPW'); ?> BPW &nbsp;
                <?php echo $cb(($p['jenis_pelarut'] ?? '') === 'Lainnya'); ?> Lainnya: <?php echo html_escape($p['pelarut_lainnya'] ?? '...'); ?>
            </td>
        </tr>
        <tr>
            <td class="text-bold">Pengenceran seri selanjutnya</td>
            <td colspan="4"><?php echo html_escape($p['pengenceran_seri_ket'] ?? '1 dalam 9'); ?> &nbsp;|&nbsp; <?php echo html_escape($p['volume_pengenceran_seri'] ?? '9'); ?> mL</td>
            <td colspan="2"><strong>Mikroba Baku:</strong> <?php echo html_escape($p['mikroba_baku'] ?? '-'); ?> (ATCC: <?php echo html_escape($p['mikroba_atcc'] ?? '-'); ?>)</td>
        </tr>
    </table>

    <?php for ($rep = 1; $rep <= 5; $rep++):
        $rows_rep = isset($p['tabel_pengamatan_n' . $rep]) && is_array($p['tabel_pengamatan_n' . $rep]) ? $p['tabel_pengamatan_n' . $rep] : array();
        // Kelompokkan baris per pengenceran (2 baris Spesifik / Non spesifik per pengenceran atau Blanko)
        $grouped = array();
        foreach ($rows_rep as $rr) {
            $pk = trim((string)($rr['pengenceran'] ?? ''));
            if ($pk === '') continue;
            $grouped[$pk][] = $rr;
        }
        if (empty($grouped)) {
            $grouped = array(
                '10^-1' => array(array('jenis_koloni' => 'Spesifik'), array('jenis_koloni' => 'Non spesifik')),
                '10^-2' => array(array('jenis_koloni' => 'Spesifik'), array('jenis_koloni' => 'Non spesifik')),
                '10^-3' => array(array('jenis_koloni' => 'Spesifik'), array('jenis_koloni' => 'Non spesifik')),
                '10^-4' => array(array('jenis_koloni' => 'Spesifik'), array('jenis_koloni' => 'Non spesifik')),
                'Blanko Media' => array(array('jenis_koloni' => '-')),
                'Blanko Pengencer' => array(array('jenis_koloni' => '-')),
            );
        }
        $kr = $konf_rows[$rep - 1] ?? array();
    ?>
    <div class="rep-block">
        <table class="grid-tbl" style="font-size: 6.3pt;">
            <colgroup>
                <col style="width: 7%;"><col style="width: 8%;"><col style="width: 9%;"><col style="width: 8%;"><col style="width: 8%;">
                <col style="width: 8%;">
                <col style="width: 3.6%;"><col style="width: 3.6%;"><col style="width: 3.6%;"><col style="width: 3.6%;"><col style="width: 4.1%;">
                <col style="width: 3.6%;"><col style="width: 3.6%;"><col style="width: 3.6%;"><col style="width: 3.6%;"><col style="width: 4.1%;">
                <col style="width: 15%;">
            </colgroup>
            <thead>
                <tr class="bg-gray text-center text-bold">
                    <th rowspan="3">Tanggal</th>
                    <th rowspan="3">Pengenceran</th>
                    <th rowspan="3">Media</th>
                    <th colspan="2">Inkubasi</th>
                    <th rowspan="3">Jenis Koloni</th>
                    <th colspan="10">Pengamatan n<?php echo $rep; ?></th>
                    <th rowspan="3">Perhitungan n<?php echo $rep; ?></th>
                </tr>
                <tr class="bg-gray text-center text-bold">
                    <th rowspan="2">Suhu (°C)</th>
                    <th rowspan="2">Waktu (Jam)</th>
                    <th colspan="5">I</th>
                    <th colspan="5">II</th>
                </tr>
                <tr class="bg-gray text-center text-bold">
                    <th>0.1</th><th>0.3</th><th>0.3</th><th>0.4</th><th>1 mL</th>
                    <th>0.1</th><th>0.3</th><th>0.3</th><th>0.4</th><th>1 mL</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_rows_rep = 0;
                foreach ($grouped as $list_rr) $total_rows_rep += count($list_rr);
                $first_rep_row = true;
                $media_str = implode(', ', array_filter(array(
                    $media_sel['bpa'] ? 'BPA' : '',
                    $media_sel['tsca'] ? 'TSCA' : '',
                    $media_sel['aloa'] ? 'ALOA' : '',
                    $media_sel['tbx'] ? 'TBX' : '',
                    $media_sel['mypa'] ? 'MYPA' : '',
                    $media_sel['vrbga'] ? 'VRBGA' : '',
                    $media_sel['lain'] ? ($p['media_lainnya_txt'] ?? 'Lainnya') : ''
                )));
                $suhu_disp = ($suhu_sel === 'Lainnya') ? ($p['suhu_inkubasi_lainnya'] ?? '') : $suhu_sel;
                $waktu_disp = ($waktu_sel === 'Lainnya') ? ($p['waktu_inkubasi_lainnya'] ?? '') : $waktu_sel;
                $tgl_rep_disp = '';
                foreach ($grouped as $list_rr) {
                    foreach ($list_rr as $rr) { if (!empty($rr['tanggal'])) { $tgl_rep_disp = $fmt_tgl($rr['tanggal']); break 2; } }
                }
                foreach ($grouped as $peng_lbl => $list_rr):
                    foreach ($list_rr as $idx_sub => $rr):
                ?>
                <tr>
                    <?php if ($first_rep_row): ?>
                        <td rowspan="<?php echo $total_rows_rep; ?>" class="text-center"><?php echo html_escape($tgl_rep_disp ?: $tgl_mulai); ?></td>
                    <?php endif; ?>
                    <?php if ($idx_sub === 0): ?>
                        <td rowspan="<?php echo count($list_rr); ?>" class="text-center text-bold"><?php echo html_escape($peng_lbl); ?></td>
                    <?php endif; ?>
                    <?php if ($first_rep_row): ?>
                        <td rowspan="<?php echo $total_rows_rep; ?>" style="font-size: 6pt;">
                            <?php echo $cb($media_sel['bpa']); ?> BPA<br>
                            <?php echo $cb($media_sel['tsca']); ?> TSCA<br>
                            <?php echo $cb($media_sel['aloa']); ?> ALOA<br>
                            <?php echo $cb($media_sel['tbx']); ?> TBX<br>
                            <?php echo $cb($media_sel['mypa']); ?> MYPA<br>
                            <?php echo $cb($media_sel['vrbga']); ?> VRBGA<br>
                            <?php echo $cb($media_sel['lain']); ?> <?php echo html_escape($p['media_lainnya_txt'] ?? 'Lainnya'); ?>
                        </td>
                        <td rowspan="<?php echo $total_rows_rep; ?>" style="font-size: 6pt;">
                            <?php echo $cb($suhu_sel === '37 ± 1'); ?> 37 ± 1<br>
                            <?php echo $cb($suhu_sel === '20 ± 2'); ?> 20 ± 2<br>
                            <?php echo $cb($suhu_sel === '44 ± 1'); ?> 44 ± 1<br>
                            <?php echo $cb($suhu_sel === '30'); ?> 30<br>
                            <?php echo $cb($suhu_sel === 'Lainnya'); ?> <?php echo html_escape($p['suhu_inkubasi_lainnya'] ?? '...'); ?>
                        </td>
                        <td rowspan="<?php echo $total_rows_rep; ?>" style="font-size: 6pt;">
                            <?php echo $cb($waktu_sel === '48±2'); ?> 48±2<br>
                            <?php echo $cb($waktu_sel === '24±2'); ?> 24±2<br>
                            <?php echo $cb($waktu_sel === '18-24'); ?> 18-24<br>
                            <?php echo $cb($waktu_sel === '24'); ?> 24<br>
                            <?php echo $cb($waktu_sel === 'Lainnya'); ?> <?php echo html_escape($p['waktu_inkubasi_lainnya'] ?? '...'); ?>
                        </td>
                    <?php endif; ?>
                    <td><?php echo html_escape($rr['jenis_koloni'] ?? '-'); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p1_01'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p1_03a'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p1_03b'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p1_04'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p1_1ml'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p2_01'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p2_03a'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p2_03b'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p2_04'] ?? ''); ?></td>
                    <td class="text-center"><?php echo html_escape($rr['p2_1ml'] ?? ''); ?></td>
                    <?php if ($first_rep_row): ?>
                        <td rowspan="<?php echo $total_rows_rep; ?>" style="vertical-align: top; font-size: 6.5pt;">
                            <div><strong>Rumus:</strong><br><?php echo html_escape($p['perhitungan_rumus_n' . $rep] ?? '-'); ?></div>
                            <div style="margin-top: 6px;"><strong>Hasil n<?php echo $rep; ?>:</strong><br><span style="font-size: 7.5pt; font-weight: bold;"><?php echo html_escape($p['hasil_angka_n' . $rep] ?? '-'); ?></span> kol/<?php echo html_escape($p['satuan_contoh'] ?? 'g'); ?></div>
                        </td>
                    <?php $first_rep_row = false; endif; ?>
                </tr>
                <?php endforeach; endforeach; ?>
                <!-- KONFIRMASI n_k (Sesuai Rapih full F.01B.05) -->
                <tr class="bg-gray">
                    <td colspan="6" class="text-bold">KONFIRMASI n<?php echo $rep; ?></td>
                    <td colspan="11">Diambil: <strong><?php echo html_escape($kr['koloni_diambil'] ?? '........ koloni dari 10^-....'); ?></strong></td>
                </tr>
                <tr class="bg-gray text-bold text-center">
                    <td>Metode</td>
                    <td colspan="2">Media, Suhu Inkubasi, Waktu</td>
                    <td>Pengenceran</td>
                    <td>Jenis koloni</td>
                    <td>Kontrol positif</td>
                    <?php for ($k = 1; $k <= 10; $k++): ?><td><?php echo $k; ?></td><?php endfor; ?>
                    <td>Ket / Hasil</td>
                </tr>
                <tr>
                    <td class="text-bold">Kultivasi / Perbanyakan</td>
                    <td colspan="2">Media: <?php echo html_escape($p['konf_kultivasi_media'] ?? '...'); ?> | <?php echo html_escape($p['konf_kultivasi_suhu'] ?? '...'); ?>°C | <?php echo html_escape($p['konf_kultivasi_waktu'] ?? '...'); ?> jam</td>
                    <td class="text-center"><?php echo html_escape($p['konf_kultivasi_pengenceran'] ?? '10^-...'); ?></td>
                    <td><?php echo $cb(($p['konf_kultivasi_jenis'] ?? 'Spesifik') === 'Spesifik'); ?> Spesifik<br><?php echo $cb(($p['konf_kultivasi_jenis'] ?? '') === 'Non Spesifik'); ?> Non Spesifik</td>
                    <td class="text-center"><?php echo html_escape($kr['kontrol_positif'] ?? '-'); ?></td>
                    <?php for ($k = 1; $k <= 10; $k++): ?><td rowspan="4" class="text-center text-bold" style="vertical-align: middle;"><?php echo html_escape($kr['k' . $k] ?? ''); ?></td><?php endfor; ?>
                    <td class="text-center"><?php echo html_escape($kr['kultivasi_ket'] ?? '-'); ?></td>
                </tr>
                <tr>
                    <td rowspan="2" style="vertical-align: top;"><?php echo $cb($p['konf_metode_konvensional'] ?? false); ?> <strong>Konvensional</strong></td>
                    <td colspan="2"><strong>Uji 1:</strong> <?php echo html_escape($p['konf_konv_uji1_nama'] ?? '-'); ?></td>
                    <td class="text-center"><?php echo html_escape($p['konf_konv_uji1_pengenceran'] ?? '10^-...'); ?></td>
                    <td><?php echo $cb(($p['konf_konv_uji1_jenis'] ?? 'Spesifik') === 'Spesifik'); ?> Spesifik<br><?php echo $cb(($p['konf_konv_uji1_jenis'] ?? '') === 'Non Spesifik'); ?> Non Spesifik</td>
                    <td rowspan="2" class="text-center"><?php echo html_escape($kr['kontrol_positif'] ?? '-'); ?></td>
                    <td rowspan="2" class="text-center"><?php echo html_escape($kr['konv_uji_ket'] ?? '-'); ?></td>
                </tr>
                <tr>
                    <td colspan="2"><strong>Uji 2:</strong> <?php echo html_escape($p['konf_konv_uji2_nama'] ?? '-'); ?></td>
                    <td class="text-center"><?php echo html_escape($p['konf_konv_uji2_pengenceran'] ?? '10^-...'); ?></td>
                    <td><?php echo $cb(($p['konf_konv_uji2_jenis'] ?? 'Spesifik') === 'Spesifik'); ?> Spesifik<br><?php echo $cb(($p['konf_konv_uji2_jenis'] ?? '') === 'Non Spesifik'); ?> Non Spesifik</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;"><?php echo $cb($p['konf_metode_alternatif'] ?? false); ?> <strong>Alternatif</strong></td>
                    <td colspan="2" style="font-size: 5.8pt;">
                        <?php echo $cb($p['konf_kit_chk'] ?? false); ?> Kit Uji Biokimia (<?php echo html_escape($p['konf_kit_nama'] ?? 'API...'); ?>)<br>
                        <?php echo $cb($p['konf_pcr_chk'] ?? false); ?> PCR (Gen: <?php echo html_escape($p['konf_pcr_gen'] ?? '...'); ?>)<br>
                        <?php echo $cb($p['konf_lainnya_chk'] ?? false); ?> Lainnya: <?php echo html_escape($p['konf_lainnya_nama'] ?? '...'); ?>
                    </td>
                    <td class="text-center" style="font-size: 5.8pt;">10^-1 / 10^-2</td>
                    <td style="font-size: 5.8pt;">Spesifik / Non Spesifik</td>
                    <td style="font-size: 5.4pt;">1. Excellent Ident<br>2. Very Good Ident<br>3. Good Ident<br>4. Acceptable Ident<br>PCR: <?php echo html_escape($p['konf_pcr_hasil'] ?? 'Terdeteksi'); ?></td>
                    <td class="text-center"><?php echo html_escape($kr['alt_hasil'] ?? '-'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php endfor; ?>

    <div style="font-size: 6.5pt; margin-top: 3px;">
        <strong>Ket :</strong> <?php echo $cb(true); ?> : tandai pilihan atau isi "Lainnya" jika diperlukan &nbsp;|&nbsp;
        <strong>*)</strong> : coret yang tidak diperlukan / lingkari salah satu yang digunakan.
    </div>

    <?php echo $render_pustaka_kesimpulan_ttd('POM-06.02/CFM.01/SOP.01/F.01B.05', 'Lembar 1 dari 1 halaman'); ?>
</div>
<?php
$lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? '');
if (!empty($lampiran_alat)) {
    $this->load->view('pengujian/partials_lampiran_lcp', compact('lampiran_alat', 'sampel', 'hasil', 'penguji', 'verifier', 'ttd_penguji_img', 'ttd_penyelia_img', 'status_sesi'));
}
?>
</body>
</html>
