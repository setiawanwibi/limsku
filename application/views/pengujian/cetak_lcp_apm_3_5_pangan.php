<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require VIEWPATH . 'pengujian/partials_pangan_mikro_helpers.php';
/**
 * LCP Mikrobiologi Pangan: ANGKA PALING MUNGKIN (APM/MPN) METODE 3 / 5 TABUNG (PANG-MIK-03)
 * Replikasi presisi 100% file Excel resmi: POM-06.02/CFM.01/SOP.01/F.01B.07 (Sheet: Rapih)
 */
$t_awal = isset($p['tabel_apm_awal']) && is_array($p['tabel_apm_awal']) ? $p['tabel_apm_awal'] : array();
$t_peneg = isset($p['tabel_apm_penegasan']) && is_array($p['tabel_apm_penegasan']) ? $p['tabel_apm_penegasan'] : array();
$t_hitung = isset($p['tabel_perhitungan_apm']) && is_array($p['tabel_perhitungan_apm']) ? $p['tabel_perhitungan_apm'] : array();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP F.01B.07 - APM/MPN 3/5 Tabung - <?php echo html_escape($nama_sampel); ?></title>
    <style>
        @page { size: A4 portrait; margin: 7mm 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 14px 0; background: #525659; font-family: "Times New Roman", Times, serif; font-size: 6.9pt; color: #000; line-height: 1.15; }
        .no-print { position: fixed; top: 12px; right: 20px; z-index: 9999; display: flex; gap: 8px; background: rgba(255,255,255,.95); padding: 6px 12px; border-radius: 6px; box-shadow: 0 3px 12px rgba(0,0,0,.25); }
        .btn-action { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border: none; border-radius: 5px; font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-print { background: #198754; color: #fff; } .btn-close { background: #6c757d; color: #fff; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto 14px; padding: 8mm 8mm; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,.3); }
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
    <div class="hdr-title" style="font-size: 9.2pt;">ANGKA PALING MUNGKIN (APM/MPN) METODE 3 / 5 TABUNG SEDIAAN PANGAN</div>
    <div class="text-center" style="font-size: 7.5pt; margin-top: 2px;">
        <strong>Metode:</strong> <?php echo html_escape($p['metode_jumlah_tabung'] ?? '3 Tabung'); ?> &nbsp;|&nbsp;
        <?php echo $cb($p['target_ecoli'] ?? false); ?> <strong>ESCHERICHIA COLI</strong> &nbsp;&nbsp;
        <?php echo $cb($p['target_entero'] ?? false); ?> <strong>ENTEROBACTERIACEAE</strong> &nbsp;&nbsp;
        <?php echo $cb($p['target_koliform'] ?? false); ?> <strong>KOLIFORM</strong> &nbsp;&nbsp;
        <?php echo $cb($p['target_lainnya_chk'] ?? false); ?> <strong>Lainnya :</strong> <?php echo html_escape($p['target_lainnya_txt'] ?? '...'); ?>
    </div>
    <div class="hdr-sub"><?php echo html_escape($lokasi_lab); ?></div>

    <?php echo $render_header_info($nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji); ?>

    <table class="grid-tbl" style="margin-top: 3px;">
        <colgroup><col style="width: 26%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 11%;"><col style="width: 19%;"></colgroup>
        <tr><td colspan="7" class="bg-gray text-bold">Homogenisasi sampel (Pengenceran Awal)</td></tr>
        <tr>
            <td class="text-bold">Penimbangan/Pemipetan Contoh</td>
            <td class="text-center">n1: <?php echo html_escape($p['bobot_n1'] ?? '25,0'); ?></td>
            <td class="text-center">n2: <?php echo html_escape($p['bobot_n2'] ?? '25,0'); ?></td>
            <td class="text-center">n3: <?php echo html_escape($p['bobot_n3'] ?? '25,0'); ?></td>
            <td class="text-center">n4: <?php echo html_escape($p['bobot_n4'] ?? '25,0'); ?></td>
            <td class="text-center">n5: <?php echo html_escape($p['bobot_n5'] ?? '25,0'); ?></td>
            <td><?php echo $cb(($p['satuan_contoh'] ?? 'g') === 'g'); ?> g / <?php echo $cb(($p['satuan_contoh'] ?? '') === 'mL'); ?> mL</td>
        </tr>
        <tr>
            <td class="text-bold">Pelarut / Pengencer</td>
            <td colspan="4"><?php echo html_escape($p['volume_pelarut'] ?? '225'); ?> mL</td>
            <td colspan="2"><?php echo $cb(($p['jenis_pelarut'] ?? '') === 'PSS'); ?> PSS &nbsp; <?php echo $cb(($p['jenis_pelarut'] ?? 'BPW') === 'BPW'); ?> BPW &nbsp; <?php echo $cb(($p['jenis_pelarut'] ?? '') === 'Lainnya'); ?> <?php echo html_escape($p['pelarut_lainnya'] ?? 'Lainnya'); ?></td>
        </tr>
        <tr>
            <td class="text-bold">Pengenceran seri selanjutnya</td>
            <td colspan="4"><?php echo html_escape($p['seri_pengenceran'] ?? '1 dalam 9'); ?> (<?php echo html_escape($p['volume_seri'] ?? '9'); ?> mL)</td>
            <td colspan="2"><?php echo $cb(($p['pelarut_seri'] ?? '') === 'PSS'); ?> PSS &nbsp; <?php echo $cb(($p['pelarut_seri'] ?? 'BPW') === 'BPW'); ?> BPW &nbsp; <?php echo $cb(($p['pelarut_seri'] ?? '') === 'Lainnya'); ?> <?php echo html_escape($p['pelarut_seri_lainnya'] ?? 'Lainnya'); ?></td>
        </tr>
    </table>

    <!-- TABEL TAHAP AWAL & PENEGASAN -->
    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.4pt;">
        <colgroup>
            <col style="width: 7%;"><col style="width: 15%;"><col style="width: 11%;"><col style="width: 17%;"><col style="width: 7%;"><col style="width: 7%;">
            <col style="width: 5%;"><col style="width: 5%;"><col style="width: 5%;"><col style="width: 5%;"><col style="width: 5%;"><col style="width: 11%;">
        </colgroup>
        <thead>
            <tr class="bg-gray text-center text-bold">
                <th rowspan="2">Tanggal</th><th rowspan="2">Tahapan</th><th rowspan="2">Volume Inokulasi</th><th rowspan="2">Media</th>
                <th colspan="2">Inkubasi</th><th colspan="5">Pengamatan</th>
                <th>Kontrol Positif</th>
            </tr>
            <tr class="bg-gray text-center text-bold">
                <th>Suhu (°C)</th><th>Waktu (Jam)</th><th>n1</th><th>n2</th><th>n3</th><th>n4</th><th>n5</th>
                <th style="font-size: 5.8pt;">Kultur: <?php echo html_escape($p['kultur_kerja'] ?? '-'); ?> / <?php echo html_escape($p['kultur_atcc'] ?? '-'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($t_awal as $rIdxA => $row): ?>
            <tr>
                <td class="text-center"><?php echo html_escape($fmt_tgl($row['tanggal'] ?? '')); ?></td>
                <td style="font-size: 5.8pt;">
                    <?php if ($rIdxA === 0): ?>
                        <?php echo $cb(($p['tahap1_opt'] ?? '') === 'Pengkayaan Selektif'); ?> Pengkayaan Selektif<br>
                        <?php echo $cb(($p['tahap1_opt'] ?? 'Penduga') === 'Penduga'); ?> Penduga<br>
                        <?php echo $cb(($p['tahap1_opt'] ?? '') === 'Lainnya'); ?> Lainnya
                    <?php else: ?>
                        <?php echo html_escape($row['tahap'] ?? ''); ?>
                    <?php endif; ?>
                </td>
                <td class="text-center"><?php echo html_escape($row['volume'] ?? ''); ?></td>
                <td style="font-size: 5.8pt;">
                    <?php if ($rIdxA === 0): ?>
                        <?php echo $cb(($p['media1_10ml_opt'] ?? '10 mL LSB / MMGM Double Strength') === '10 mL LSB / MMGM Double Strength'); ?> 10 mL LSB / MMGM *) DS<br>
                        <?php echo $cb(($p['media1_10ml_opt'] ?? '') === '9 mL LSB / MCB Single Strength'); ?> 9 mL LSB / MCB *) SS<br>
                        <?php echo $cb(($p['media1_10ml_opt'] ?? '') === 'Lainnya'); ?> Lainnya
                    <?php else: ?>
                        <?php echo $cb(($p['media1_1ml_opt'] ?? '9 mL LSB / MMGM / MCB Single Strength') === '9 mL LSB / MMGM / MCB Single Strength'); ?> 9 mL LSB/MMGM/MCB *) SS<br>
                        <?php echo $cb(($p['media1_1ml_opt'] ?? '') === '9 mL BPW'); ?> 9 mL BPW
                    <?php endif; ?>
                </td>
                <td class="text-center" style="font-size: 5.8pt;">
                    <?php if ($rIdxA === 0): ?>
                        <?php echo $cb(($p['suhu1_opt'] ?? '') === '37.0'); ?> 37.0<br>
                        <?php echo $cb(($p['suhu1_opt'] ?? '37 ± 1') === '37 ± 1'); ?> 37 ± 1<br>
                        <?php echo $cb(($p['suhu1_opt'] ?? '') === '36 ± 1'); ?> 36 ± 1
                    <?php else: ?><?php echo html_escape($row['suhu'] ?? ''); ?><?php endif; ?>
                </td>
                <td class="text-center" style="font-size: 5.8pt;">
                    <?php if ($rIdxA === 0): ?>
                        <?php echo $cb(($p['waktu1_opt'] ?? '24-48') === '24-48'); ?> 24-48<br>
                        <?php echo $cb(($p['waktu1_opt'] ?? '') === '24 ± 2'); ?> 24 ± 2
                    <?php else: ?><?php echo html_escape($row['waktu'] ?? ''); ?><?php endif; ?>
                </td>
                <td class="text-center"><?php echo html_escape($row['n1'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n2'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n3'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n4'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n5'] ?? ''); ?></td>
                <td class="text-center" style="font-size: 5.4pt;"><?php echo ($rIdxA === 0) ? 'Keruh/Berkabut/Gas *)<br>' : ''; ?><strong><?php echo html_escape($row['kontrol'] ?? ''); ?></strong></td>
            </tr>
            <?php endforeach; ?>
            <?php foreach ($t_peneg as $rIdxP => $row):
                $medText = (string)($row['media'] ?? '');
                $kpDesc = '';
                $medCheck = '';
                if (stripos($medText, 'ECB') !== false) { $medCheck = $cb($p['media2_ecb'] ?? false) . ' '; $kpDesc = 'ECB : Terbentuk Gas'; }
                elseif (stripos($medText, 'BGLB') !== false) { $medCheck = $cb($p['media2_bglb'] ?? false) . ' '; $kpDesc = 'BGLB : Terbentuk Gas'; }
                elseif (stripos($medText, 'TBX') !== false) { $medCheck = $cb($p['media2_tbx'] ?? false) . ' '; $kpDesc = 'TBX Agar : koloni biru'; }
                elseif (stripos($medText, 'VRBGA') !== false) { $medCheck = $cb($p['media2_vrbga'] ?? false) . ' '; $kpDesc = 'VRBGA : merah/ungu'; }
                elseif (stripos($medText, 'TSA') !== false) { $kpDesc = 'Tumbuh Koloni'; }
                elseif (stripos($medText, 'Pepton') !== false) { $medCheck = $cb($p['konf_pepton'] ?? false) . ' '; $kpDesc = 'Pepton +Kovacs : Merah'; }
                elseif (stripos($medText, 'Oksidase') !== false) { $medCheck = $cb($p['konf_oksi_of'] ?? false) . ' '; $kpDesc = 'Oksidase: tdk biru tua; OF: kuning'; }
            ?>
            <tr>
                <td class="text-center"><?php echo html_escape($fmt_tgl($row['tanggal'] ?? '')); ?></td>
                <td><?php echo html_escape($row['tahap'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['volume'] ?? ''); ?></td>
                <td><?php echo $medCheck . html_escape($medText); ?></td>
                <td class="text-center"><?php echo html_escape($row['suhu'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['waktu'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n1'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n2'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n3'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n4'] ?? ''); ?></td>
                <td class="text-center"><?php echo html_escape($row['n5'] ?? ''); ?></td>
                <td class="text-center" style="font-size: 5.4pt;"><?php echo $kpDesc !== '' ? html_escape($kpDesc) . ' ' : ''; ?><strong><?php echo html_escape($row['kontrol'] ?? ''); ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- KETERANGAN & PERHITUNGAN APM -->
    <table class="grid-tbl" style="margin-top: 4px; font-size: 6.5pt;">
        <colgroup><col style="width: 38%;"><col style="width: 24%;"><col style="width: 7.6%;"><col style="width: 7.6%;"><col style="width: 7.6%;"><col style="width: 7.6%;"><col style="width: 7.6%;"></colgroup>
        <tr>
            <td rowspan="5" style="vertical-align: top;">
                <strong>Keterangan :</strong><br>
                <?php echo $cb(true); ?> : tandai salah satu sesuai pilihan, atau isi lainnya<br>
                (+) : hasil sesuai dengan kontrol positif<br>
                (-) : hasil tidak sesuai dengan kontrol positif<br>
                N/A : tidak dilakukan<br>
                *) : coret yang tidak perlu<br>
                <strong>Basis Porsi:</strong> <?php echo html_escape($p['basis_porsi'] ?? '-'); ?>
            </td>
            <td class="bg-gray text-bold">PERHITUNGAN : Porsi Uji</td>
            <td colspan="5" class="bg-gray text-center text-bold">Jumlah tabung yang positif (n1 s/d n5)</td>
        </tr>
        <?php for ($ri = 0; $ri < 4; $ri++): $hr = $t_hitung[$ri] ?? array(); $is_final = ($ri === 3); ?>
        <tr class="<?php echo $is_final ? 'bg-gray text-bold' : ''; ?>">
            <td><?php echo html_escape($hr['porsi_uji'] ?? ''); ?></td>
            <td class="text-center"><?php echo html_escape($hr['n1'] ?? ''); ?></td>
            <td class="text-center"><?php echo html_escape($hr['n2'] ?? ''); ?></td>
            <td class="text-center"><?php echo html_escape($hr['n3'] ?? ''); ?></td>
            <td class="text-center"><?php echo html_escape($hr['n4'] ?? ''); ?></td>
            <td class="text-center"><?php echo html_escape($hr['n5'] ?? ''); ?></td>
        </tr>
        <?php endfor; ?>
        <tr>
            <td colspan="7"><strong>Pustaka Tabel Acuan :</strong> <?php echo html_escape($p['pustaka_tabel_acuan'] ?? 'ISO 7251:2005 / FDA BAM Chapter 4'); ?></td>
        </tr>
    </table>

    <?php echo $render_pustaka_kesimpulan_ttd('POM-06.02/CFM.01/SOP.01/F.01B.07', 'Lembar 1 dari 1 halaman'); ?>
</div>
<?php
$lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? '');
if (!empty($lampiran_alat)) {
    $this->load->view('pengujian/partials_lampiran_lcp', compact('lampiran_alat', 'sampel', 'hasil', 'penguji', 'verifier', 'ttd_penguji_img', 'ttd_penyelia_img', 'status_sesi'));
}
?>
</body>
</html>
