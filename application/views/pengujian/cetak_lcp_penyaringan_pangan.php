<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require VIEWPATH . 'pengujian/partials_pangan_mikro_helpers.php';
/**
 * LCP Mikrobiologi Pangan: UJI ANGKA (MIKROBA SPESIFIK) DENGAN METODE PENYARINGAN PADA PANGAN (PANG-MIK-02)
 * Replikasi presisi 100% file Excel resmi: POM-06.02/CFM.01/SOP.01/F.01B.06 (Rapih hal.1 & hal.2)
 */
$vol_sel = $p['volume_penyaringan'] ?? '250 mL';
$mem_sel = $p['membran_default'] ?? '0,45 μm';
$med_sel = $p['media_penyaringan'] ?? 'CCA';
$konf_rows = isset($p['tabel_konfirmasi_n']) && is_array($p['tabel_konfirmasi_n']) ? $p['tabel_konfirmasi_n'] : array();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP F.01B.06 - Metode Penyaringan Pangan - <?php echo html_escape($nama_sampel); ?></title>
    <style>
        @page { size: A4 portrait; margin: 7mm 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 14px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 7pt; color: #000; line-height: 1.15; }
        .no-print { position: fixed; top: 12px; right: 20px; z-index: 9999; display: flex; gap: 8px; background: rgba(255,255,255,.95); padding: 6px 12px; border-radius: 6px; box-shadow: 0 3px 12px rgba(0,0,0,.25); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border: none; border-radius: 5px; font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-print { background: #198754; color: #fff; } .btn-close { background: #6c757d; color: #fff; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto 14px; padding: 8mm 8mm; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,.3); page-break-after: always; }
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
$render_top_penyaringan = function() use ($cb, $p, $lokasi_lab, $nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji) {
    ob_start(); ?>
    <div class="hdr-title">LAMPIRAN CATATAN PENGUJIAN</div>
    <div class="hdr-title" style="font-size: 9pt;">UJI ANGKA (MIKROBA SPESIFIK) DENGAN METODE PENYARINGAN PADA PANGAN</div>
    <table class="no-border-tbl" style="margin: 2px auto; width: 96%;">
        <tr>
            <td><?php echo $cb($p['target_ec'] ?? false); ?> Angka <em>Escherichia coli</em></td>
            <td><?php echo $cb($p['target_pa'] ?? false); ?> Angka <em>Pseudomonas aeruginosa</em></td>
        </tr>
        <tr>
            <td><?php echo $cb($p['target_ent'] ?? false); ?> Angka Enterococci</td>
            <td><?php echo $cb($p['target_anaerob'] ?? false); ?> Angka Bakteri Anaerob Pereduksi Sulfit Pembentuk Spora</td>
        </tr>
        <tr>
            <td><?php echo $cb($p['target_kol'] ?? false); ?> Angka Koliform</td>
            <td><?php echo $cb($p['target_lainnya_chk'] ?? false); ?> <?php echo html_escape($p['target_lainnya_txt'] ?? '........................................'); ?></td>
        </tr>
    </table>
    <div class="hdr-sub"><?php echo html_escape($lokasi_lab); ?></div>
    <table class="info-tbl">
        <colgroup><col style="width: 32%;"><col style="width: 34%;"><col style="width: 34%;"></colgroup>
        <tr>
            <td><strong>Nama Sampel Uji :</strong><br><?php echo html_escape($nama_sampel); ?></td>
            <td><strong>No. Kode Sampel Uji :</strong><br><?php echo html_escape($kode_sampel); ?></td>
            <td><strong>Tanggal diterima :</strong> <?php echo html_escape($tgl_terima); ?><br><strong>Tanggal mulai uji :</strong> <?php echo html_escape($tgl_mulai); ?><br><strong>Penguji :</strong> <?php echo html_escape($nama_penguji); ?></td>
        </tr>
    </table>
    <?php return ob_get_clean();
};
$render_ulangan_peny = function($rep) use ($cb, $p, $vol_sel, $mem_sel, $med_sel, $konf_rows, $fmt_tgl, $tgl_mulai) {
    $rows_rep = isset($p['tabel_penyaringan_n' . $rep]) && is_array($p['tabel_penyaringan_n' . $rep]) ? $p['tabel_penyaringan_n' . $rep] : array();
    if (empty($rows_rep)) {
        $rows_rep = array(
            array('pengenceran' => '10^0'), array('pengenceran' => '10^-1'), array('pengenceran' => '10^-2'),
            array('pengenceran' => 'Blanko Media'), array('pengenceran' => 'Kontrol Positif')
        );
    }
    $kr = $konf_rows[$rep - 1] ?? array();
    ob_start(); ?>
    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.3pt;">
        <colgroup>
            <col style="width: 7%;"><col style="width: 10%;"><col style="width: 8%;"><col style="width: 12%;"><col style="width: 8%;"><col style="width: 8%;">
            <col style="width: 8%;"><col style="width: 8%;"><col style="width: 8%;"><col style="width: 8%;"><col style="width: 15%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Membran Penyaringan</th>
                <th rowspan="2">Pengenceran</th>
                <th rowspan="2">Media</th>
                <th colspan="2">Inkubasi</th>
                <th colspan="4">Ulangan <?php echo $rep; ?> (n<?php echo $rep; ?>) Warna koloni</th>
                <th rowspan="2">Perhitungan :</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th>Suhu (°C)</th><th>Waktu (Jam)</th>
                <th><?php echo html_escape($p['label_warna_1'] ?? 'Warna 1'); ?></th>
                <th><?php echo html_escape($p['label_warna_2'] ?? 'Warna 2'); ?></th>
                <th><?php echo html_escape($p['label_warna_3'] ?? 'Warna 3'); ?></th>
                <th><?php echo html_escape($p['label_warna_4'] ?? 'Warna 4'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $row_c = count($rows_rep);
            $suhu_utama = $p['suhu_penyaringan'] ?? '36±2';
            $waktu_utama = $p['waktu_penyaringan'] ?? '44±4';
            foreach ($rows_rep as $ri => $rr): ?>
            <tr>
                <td class="text-center"><?php echo !empty($rr['tanggal']) ? html_escape($fmt_tgl($rr['tanggal'])) : ($ri === 0 ? html_escape($tgl_mulai) : ''); ?></td>
                <?php if ($ri === 0): ?>
                <td rowspan="<?php echo $row_c; ?>" style="font-size: 5.8pt; vertical-align: top;">
                    <?php echo $cb($mem_sel === '0,2 μm'); ?> 0,2 μm<br>
                    <?php echo $cb($mem_sel === '0,45 μm'); ?> 0,45 μm<br>
                    <?php echo $cb($mem_sel === 'Lainnya'); ?> <?php echo html_escape($p['membran_lainnya'] ?? '... μm'); ?><br>
                    Blanko Media<br>
                    Kontrol Positif
                </td>
                <?php endif; ?>
                <td class="text-center text-bold"><?php echo html_escape($rr['pengenceran'] ?? '-'); ?></td>
                <?php if ($ri === 0): ?>
                <td rowspan="<?php echo $row_c; ?>" style="font-size: 5.8pt; vertical-align: top;">
                    <?php echo $cb($med_sel === 'CCA'); ?> CCA<br>
                    <?php echo $cb($med_sel === 'PSA'); ?> PSA<br>
                    <?php echo $cb($med_sel === 'Slanetz & Bartley'); ?> Slanetz &amp; Bartley<br>
                    <?php echo $cb($med_sel === 'TSCA'); ?> TSCA<br>
                    <?php echo $cb($med_sel === 'Lainnya'); ?> <?php echo html_escape($p['media_penyaringan_lainnya'] ?? 'Lainnya'); ?>
                </td>
                <td rowspan="<?php echo $row_c; ?>" style="font-size: 5.8pt; vertical-align: top;">
                    <?php echo $cb($suhu_utama === '36±2'); ?> 36±2<br>
                    <?php echo $cb($suhu_utama === '36±1'); ?> 36±1<br>
                    <?php echo $cb($suhu_utama === '37±1'); ?> 37±1<br>
                    <?php echo $cb($suhu_utama === 'Lainnya'); ?> <?php echo html_escape($p['suhu_penyaringan_lainnya'] ?? '...'); ?>
                </td>
                <td rowspan="<?php echo $row_c; ?>" style="font-size: 5.8pt; vertical-align: top;">
                    <?php echo $cb($waktu_utama === '44±4'); ?> 44±4<br>
                    <?php echo $cb($waktu_utama === '21±3'); ?> 21±3<br>
                    <?php echo $cb($waktu_utama === '20±4'); ?> 20±4<br>
                    <?php echo $cb($waktu_utama === 'Lainnya'); ?> <?php echo html_escape($p['waktu_penyaringan_lainnya'] ?? '...'); ?>
                </td>
                <?php endif; ?>
                <td class="text-center"><?php echo html_escape($rr['w1'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['w2'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['w3'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($rr['w4'] ?? ''); ?></td>
                <?php if ($ri === 0): ?>
                    <td rowspan="<?php echo $row_c; ?>" style="vertical-align: middle; text-align: center; font-weight: bold; font-size: 7pt;">
                        <?php echo html_escape($p['perhitungan_n' . $rep] ?? '-'); ?>
                    </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            <tr class="bg-gray">
                <td colspan="4" class="text-bold">KONFIRMASI n<?php echo $rep; ?></td>
                <td colspan="7">Diambil: <strong><?php echo html_escape($kr['diambil_ket'] ?? '........ koloni dari 10^-....'); ?></strong></td>
            </tr>
            <tr>
                <td colspan="2" style="font-size: 5.8pt;">
                    <strong>Kultivasi/Perbanyakan:</strong><br>
                    <?php echo $cb(($p['konf_kultivasi_media'] ?? 'TSA') === 'TSA'); ?> TSA &nbsp;
                    <?php echo $cb(($p['konf_kultivasi_media'] ?? '') === 'NA'); ?> NA &nbsp;
                    <?php echo $cb(($p['konf_kultivasi_media'] ?? '') === 'Lainnya'); ?> <?php echo html_escape($p['konf_kultivasi_lainnya'] ?? '...'); ?>
                </td>
                <td colspan="2" style="font-size: 5.8pt;">
                    <?php echo $cb($p['konf_metode_konv'] ?? true); ?> Konvensional (Uji: <?php echo html_escape($p['konf_uji_1'] ?? '-'); ?>; <?php echo html_escape($p['konf_uji_2'] ?? '-'); ?>) => <strong><?php echo html_escape($kr['konv_hasil'] ?? '-'); ?></strong><br>
                    <?php echo $cb($p['konf_metode_alt'] ?? false); ?> Alternatif &nbsp; <?php echo $cb($p['konf_biokimia_chk'] ?? false); ?> Uji Biokimia (<strong><?php echo html_escape($kr['alt_hasil'] ?? '-'); ?></strong>)
                </td>
                <td colspan="6" style="font-size: 5.8pt;">
                    <strong>Koloni ke 1..10:</strong>
                    <?php
                    $ks = array();
                    for ($k = 1; $k <= 10; $k++) $ks[] = $k . ':' . ($kr['k' . $k] ?? '-');
                    echo html_escape(implode(' | ', $ks));
                    ?>
                </td>
                <td style="font-size: 5.3pt;">
                    <strong>KP:</strong> <?php echo html_escape($kr['kontrol_positif'] ?? '-'); ?><br>
                    1. Excellent Ident<br>2. Very Good Ident<br>3. Good Ident<br>4. Acceptable Ident
                </td>
            </tr>
        </tbody>
    </table>
    <?php return ob_get_clean();
};
?>
<!-- HALAMAN 1 -->
<div class="sheet">
    <?php echo $render_top_penyaringan(); ?>
    <table class="grid-tbl" style="margin-top: 3px;">
        <colgroup><col style="width: 22%;"><col style="width: 78%;"></colgroup>
        <tr>
            <td class="text-bold">Penyaringan contoh :</td>
            <td>
                <?php echo $cb($vol_sel === '50 mL'); ?> 50 mL &nbsp;
                <?php echo $cb($vol_sel === '100 mL'); ?> 100 mL &nbsp;
                <?php echo $cb($vol_sel === '250 mL'); ?> 250 mL &nbsp;
                <?php echo $cb($vol_sel === 'Lainnya'); ?> Lainnya: <?php echo html_escape($p['volume_penyaringan_lainnya'] ?? '...'); ?>
            </td>
        </tr>
        <tr>
            <td class="text-bold">Perlakuan khusus :</td>
            <td><?php echo $cb($p['perlakuan_pemanasan'] ?? false); ?> Pemanasan &nbsp;|&nbsp; Suhu: <?php echo html_escape($p['perlakuan_suhu'] ?? '...'); ?></td>
        </tr>
        <tr>
            <td class="text-bold">Mikroba Baku :</td>
            <td><?php echo html_escape($p['mikroba_baku'] ?? '-'); ?> &nbsp;|&nbsp; <strong>ATCC :</strong> <?php echo html_escape($p['mikroba_atcc'] ?? '-'); ?></td>
        </tr>
    </table>
    <?php for ($r = 1; $r <= 3; $r++) echo $render_ulangan_peny($r); ?>
    <table class="no-border-tbl" style="margin-top: 6px;">
        <tr><td style="font-size: 7pt; font-weight: bold;">POM-06.02/CFM.01/SOP.01/F.01B.06</td><td style="font-size: 7pt; text-align: right;">Lembar 1 dari 2 halaman</td></tr>
    </table>
</div>

<!-- HALAMAN 2 -->
<div class="sheet">
    <?php echo $render_top_penyaringan(); ?>
    <?php for ($r = 4; $r <= 5; $r++) echo $render_ulangan_peny($r); ?>
    <table class="grid-tbl" style="margin-top: 5px; font-size: 6.3pt;">
        <tr><td class="bg-gray text-bold">Keterangan Interpretasi Koloni :</td></tr>
        <tr><td>
            • Total bakteri koliform adalah jumlah seluruh koloni berwarna merah muda hingga merah yang negatif oksidase dan jumlah seluruh koloni berwarna biru tua hingga ungu.<br>
            • Koloni berwarna biru/hijau pada CN agar: tidak diuji Amonia dari Acetamide, Produksi oksidase & Pendaran King's B — terkonfirmasi sebagai <em>Pseudomonas aeruginosa</em>.<br>
            • Koloni berpendar (bukan biru/hijau) pada CN agar: diuji Amonia dari Acetamide; hasil positif terkonfirmasi sebagai <em>Pseudomonas aeruginosa</em>.<br>
            • Koloni cokelat kemerahan pada CN agar: diuji Amonia dari Acetamide, Oksidase, & Pendaran King's B; ketiganya positif terkonfirmasi <em>Pseudomonas aeruginosa</em>.<br>
            • Koloni merah/marun/merah muda pada Slanetz &amp; Bartley sebagai koloni tipikal Enterococci; cokelat kehitaman pada Bile Aesculin Azide sebagai Enterococci intestinal.<br>
            • Koloni berwarna hitam pada media TSCA sebagai bakteri anaerob pereduksi sulfit pembentuk spora.
        </td></tr>
    </table>
    <?php echo $render_pustaka_kesimpulan_ttd('POM-06.02/CFM.01/SOP.01/F.01B.06', 'Lembar 2 dari 2 halaman'); ?>
</div>
<?php
$lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? '');
if (!empty($lampiran_alat)) {
    $this->load->view('pengujian/partials_lampiran_lcp', compact('lampiran_alat', 'sampel', 'hasil', 'penguji', 'verifier', 'ttd_penguji_img', 'ttd_penyelia_img', 'status_sesi'));
}
?>
</body>
</html>
