<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * View Cetak / Simpan PDF Lembar Catatan Pengujian (LCP) Pangan
 * KROMATOGRAFI CAIR KINERJA TINGGI (HPLC / KCKT) - Pangan (Siklamat & BTP)
 * Replikasi presisi format resmi BPOM: POM-06.02/CFM.01/SOP.01/F.01A.12 (siklamat.xlsx)
 */

$p = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (isset($p['parameter_values']) && is_array($p['parameter_values'])) {
    $p = array_merge($p, $p['parameter_values']);
}

$resolve_ttd = function($sig) {
    if (empty($sig) || empty($sig['signature_file'])) return '';
    $clean = str_replace(array('../', '..\\'), '', $sig['signature_file']);
    $rel   = (strpos($clean, 'uploads/signatures/') === 0) ? $clean : ('uploads/signatures/' . ltrim($clean, '/\\'));
    $full  = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $rel);
    return (file_exists($full) && is_file($full)) ? base_url($rel) : '';
};

$ttd_penguji_img  = $resolve_ttd($signature_penguji ?? null);
$ttd_penyelia_img = $resolve_ttd($signature_verifier ?? null);
$tgl_lap = !empty($p['tanggal_laporan']) ? date('d F Y', strtotime($p['tanggal_laporan'])) : date('d F Y', strtotime($hasil['updated_at'] ?? 'now'));
$tgl_uji = !empty($sesi['waktu_mulai']) ? date('d F Y', strtotime($sesi['waktu_mulai'])) : date('d F Y');

$tabel_gradient = isset($p['tabel_gradient']) && is_array($p['tabel_gradient']) ? $p['tabel_gradient'] : array();
$tabel_baku     = isset($p['tabel_baku_kurva']) && is_array($p['tabel_baku_kurva']) ? $p['tabel_baku_kurva'] : array();
$tabel_zat_uji  = isset($p['tabel_zat_uji']) && is_array($p['tabel_zat_uji']) ? $p['tabel_zat_uji'] : array();
$tabel_spike    = isset($p['tabel_spiked_sample']) && is_array($p['tabel_spiked_sample']) ? $p['tabel_spiked_sample'] : array();

$gunakan_spike_cetak = (($p['gunakan_spike'] ?? '') === 'Ya') || (!isset($p['gunakan_spike']) && (!empty($p['recovery_1']) || !empty($p['kadar1_spike'])));

// Kumpulkan titik kurva baku untuk SVG grafik (lewati Baku Induk & Baku Antara)
$pts = array();
foreach ($tabel_baku as $rIdx => $r) {
    $t_low = strtolower((string)($r['tahap'] ?? ''));
    if (strpos($t_low, 'induk') !== false || strpos($t_low, 'antara') !== false) continue;
    $cx = (float)str_replace(',', '.', (string)($r['konsentrasi'] ?? 0));
    $cy = (float)str_replace(',', '.', (string)($r['respon_puncak'] ?? 0));
    if ($cx > 0 && isset($r['respon_puncak']) && trim((string)$r['respon_puncak']) !== '') {
        $pts[] = array('x' => $cx, 'y' => $cy);
    }
}
$slope     = (float)str_replace(',', '.', (string)($p['regresi_slope'] ?? 0));
$intercept = (float)str_replace(',', '.', (string)($p['regresi_intercept'] ?? 0));
$r_val     = (string)($p['regresi_r'] ?? '-');
$bm_raw    = (string)($p['faktor_konversi_bm'] ?? '179.24/201.22');
$bm_parts  = explode('/', $bm_raw);
$bm_num    = trim($bm_parts[0] ?? '179.24');
$bm_den    = trim($bm_parts[1] ?? '201.22');

$suhu_is_kamar = (($p['suhu_opt'] ?? '') === 'Suhu Kamar');
$suhu_custom   = $p['suhu_custom'] ?? '35';
$tipe_elusi    = $p['tipe_elusi'] ?? 'Isokratik';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak LCP Pangan HPLC - <?php echo html_escape($sampel['nama_sampel'] ?? 'Sampel'); ?></title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        *, *::before, *::after { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { margin: 0; padding: 12px 0; background: #525659; font-family: Arial, Helvetica, sans-serif; font-size: 7.3pt; color: #000; line-height: 1.25; }
        .no-print { position: fixed; top: 12px; right: 12px; z-index: 9999; background: #fff; padding: 8px 12px; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.25); display: flex; gap: 8px; }
        .no-print button { background: #004b87; color: #fff; border: none; padding: 6px 12px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 8mm 10mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: none; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; margin: 0; } }
        .header-title { text-align: center; margin-bottom: 6px; }
        .header-title .l1 { font-size: 9.5pt; font-weight: bold; letter-spacing: 0.4px; }
        .header-title .l2 { font-size: 8.5pt; font-weight: bold; }
        .header-title .l3 { font-size: 8pt; font-weight: normal; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .meta-tbl td { padding: 1.3px 3px; vertical-align: top; }
        .grid-tbl th, .grid-tbl td { border: 1px solid #000; padding: 1.8px 3px; font-size: 6.8pt; }
        .grid-tbl th { background: #f2f4f7; text-align: center; font-weight: bold; }
        .sub-hdr-row td { background: #f8f9fa; font-weight: bold; }
        .num { text-align: right; }
        .ctr { text-align: center; }
        .frac { display: inline-block; text-align: center; vertical-align: middle; font-size: 6.7pt; line-height: 1.1; }
        .frac > span { display: block; padding: 0 3px; }
        .frac > span.den { border-top: 1px solid #000; }
        .ttd-img { max-height: 32px; max-width: 90px; display: block; margin: 2px auto; }
        .strike { text-decoration: line-through; color: #777; }
        .footer-row { font-size: 6.8pt; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="page-container">
        <div class="header-title">
            <div class="l1">LAMPIRAN CATATAN PENGUJIAN</div>
            <div class="l2">KROMATOGRAFI CAIR KINERJA TINGGI</div>
            <div class="l3">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
        </div>

        <!-- Identitas Sampel -->
        <table class="meta-tbl" style="margin-top: 4px;">
            <tr>
                <td width="19%">Nama Sampel</td><td width="2%">:</td><td width="34%"><strong><?php echo html_escape($sampel['nama_sampel'] ?? '-'); ?></strong></td>
                <td width="16%">No Kode Sampel</td><td width="2%">:</td><td width="27%"><?php echo html_escape($sampel['kode_sampel_manual'] ?: ($sampel['no_sampel'] ?? '-')); ?></td>
            </tr>
            <tr>
                <td></td><td></td><td></td>
                <td>No Bets</td><td>:</td><td><?php echo html_escape($sampel['no_bets'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Zat yang diuji</td><td>:</td><td><strong><?php echo html_escape($hasil['parameter_uji'] ?? ($metode['nama_metode'] ?? '-')); ?></strong></td>
                <td>Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
            </tr>
        </table>

        <!-- Kondisi Instrumen & Analisis -->
        <table class="meta-tbl" style="margin-top: 2px;">
            <tr>
                <td width="19%">Merk Alat</td><td width="2%">:</td><td width="34%"><?php echo html_escape($p['merk_alat'] ?? '-'); ?></td>
                <td width="16%">Detektor</td><td width="2%">:</td><td width="27%"><?php echo html_escape($p['detektor'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Tipe / seri</td><td>:</td><td colspan="4"><?php echo html_escape($p['tipe_seri'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Kondisi Analisis</td><td>:</td><td colspan="4"><strong><?php echo html_escape($p['kondisi_analisis'] ?? 'Sesuai prosedur'); ?></strong> / <span class="strike">Adjusment *</span></td>
            </tr>
            <tr>
                <td>Pelarut</td><td>:</td><td width="34%"><?php echo html_escape($p['pelarut'] ?? '-'); ?></td>
                <td width="16%">Suhu</td><td width="2%">:</td><td width="27%"><span class="<?php echo $suhu_is_kamar ? '' : 'strike'; ?>">Kamar</span> / <?php echo html_escape($suhu_custom); ?> °C</td>
            </tr>
            <tr>
                <td>Kolom</td><td>:</td><td colspan="4"><?php echo html_escape($p['kolom_dimensi'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Fase Gerak</td><td>:</td>
                <td colspan="4">
                    <?php echo ($tipe_elusi === 'Isokratik') ? '<strong>Isokratik</strong>' : '<span class="strike">Isokratik</span>'; ?> : <?php echo html_escape($p['fase_gerak_komposisi'] ?? '-'); ?><br>
                    <?php echo ($tipe_elusi === 'Gradient') ? '<strong>Gradient</strong>' : '<span class="strike">Gradient</span>'; ?> :
                    <?php if (!empty($tabel_gradient)): ?>
                        <table class="grid-tbl" style="width: 58%; margin: 2px 0 2px 0;">
                            <thead>
                                <tr><th>waktu (menit)</th><th>% A</th><th>% B</th><th>% C</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tabel_gradient as $g): ?>
                                    <?php if (trim((string)($g['waktu_menit'] ?? '')) === '' && trim((string)($g['fase_a'] ?? '')) === '' && trim((string)($g['fase_b'] ?? '')) === '') continue; ?>
                                    <tr>
                                        <td class="ctr"><?php echo html_escape($g['waktu_menit'] ?? ''); ?></td>
                                        <td class="ctr"><?php echo html_escape($g['fase_a'] ?? ''); ?></td>
                                        <td class="ctr"><?php echo html_escape($g['fase_b'] ?? ''); ?></td>
                                        <td class="ctr"><?php echo html_escape($g['fase_c'] ?? ''); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Laju Aliran</td><td>:</td><td><?php echo html_escape($p['laju_alir_umum'] ?? '1'); ?> mL/menit</td>
                <td>Eksitasi uji</td><td>:</td><td><?php echo html_escape($p['eksitasi_uji'] ?? '-'); ?><?php echo (!empty($p['eksitasi_uji']) && $p['eksitasi_uji'] !== '-') ? ' nm' : ''; ?></td>
            </tr>
            <tr>
                <td>λ uji</td><td>:</td><td><?php echo html_escape($p['panjang_gelombang'] ?? '314'); ?> nm</td>
                <td>Emisi uji</td><td>:</td><td><?php echo html_escape($p['emisi_uji'] ?? '-'); ?><?php echo (!empty($p['emisi_uji']) && $p['emisi_uji'] !== '-') ? ' nm' : ''; ?></td>
            </tr>
            <tr>
                <td>Baku pembanding</td><td>:</td>
                <td colspan="4">
                    <strong><?php echo html_escape($p['baku_nama'] ?? 'Na. Siklamat'); ?></strong>
                    &nbsp;|&nbsp; Nomor Kontrol : <?php echo html_escape($p['baku_no_kontrol'] ?? '-'); ?>
                    &nbsp;|&nbsp; Kadar : <?php echo html_escape($p['baku_kadar'] ?? '-'); ?>
                    &nbsp;|&nbsp; Susut Pengeringan/Kadar Air : <?php echo html_escape($p['baku_sp'] ?? '-'); ?>
                </td>
            </tr>
            <tr>
                <td>Baku Internal</td><td>:</td>
                <td colspan="4">
                    <?php echo html_escape($p['baku_internal_nama'] ?? '-'); ?>
                    <?php if (!empty($p['baku_tambahan_nama'])): ?>
                        &nbsp;|&nbsp; <em>Baku Tambahan:</em> <?php echo html_escape($p['baku_tambahan_nama']); ?> (No. Kontrol: <?php echo html_escape($p['baku_tambahan_no_kontrol'] ?? '-'); ?>, Kadar: <?php echo html_escape($p['baku_tambahan_kadar'] ?? '-'); ?>)
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Kromatogram UKS</td><td>:</td><td colspan="4"><?php echo html_escape($p['kromatogram_uks'] ?? 'terlampir'); ?></td>
            </tr>
            <tr>
                <td>Kromatogram Baku, Sampel dan/Spiked sample</td><td>:</td><td colspan="4"><?php echo html_escape($p['kromatogram_baku_sampel'] ?? 'terlampir'); ?></td>
            </tr>
            <tr>
                <td>Regresi Kurva Baku dan Perhitungan</td><td>:</td><td colspan="4">terlampir</td>
            </tr>
        </table>

        <!-- TABEL UTAMA PENIMBANGAN & PENGUKURAN (FORMAT SIKLAMAT.XLSX) -->
        <table class="grid-tbl" style="margin-top: 3px;">
            <thead>
                <tr>
                    <th rowspan="3" style="width: 15%;">Nama Zat</th>
                    <th colspan="3">Bobot</th>
                    <th rowspan="3" style="width: 11%;">Faktor Pengenceran</th>
                    <th rowspan="3" style="width: 12%;">Konsentrasi<br>(µg/mL)</th>
                    <th rowspan="3" style="width: 8%;">Vol.<br>Penyuntikan<br>(µL)</th>
                    <th rowspan="3" style="width: 8%;">RT</th>
                    <th rowspan="3" style="width: 11%;">Respon<br>Puncak</th>
                    <th rowspan="3" style="width: 7%;">λ (nm)</th>
                </tr>
                <tr>
                    <th rowspan="2" style="width: 9%;">Wadah<br>+zat</th>
                    <th rowspan="2" style="width: 9%;">Wadah<br>+sisa</th>
                    <th rowspan="2" style="width: 10%;">Bobot<br>bersih</th>
                </tr>
                <tr></tr>
            </thead>
            <tbody>
                <tr class="sub-hdr-row">
                    <td colspan="10">Baku Pembanding : (mg)</td>
                </tr>
                <?php
                $bk_kerja_idxs = array();
                foreach ($tabel_baku as $bi => $br) {
                    $tl = strtolower((string)($br['tahap'] ?? ''));
                    if (strpos($tl, 'induk') === false && strpos($tl, 'antara') === false) {
                        $bk_kerja_idxs[] = $bi;
                    }
                }
                $first_bk_idx = !empty($bk_kerja_idxs) ? $bk_kerja_idxs[0] : -1;
                $cnt_bk_kerja = count($bk_kerja_idxs);
                ?>
                <?php foreach ($tabel_baku as $bi => $b): ?>
                <?php
                    $tl = strtolower((string)($b['tahap'] ?? ''));
                    $is_induk_antara = (strpos($tl, 'induk') !== false || strpos($tl, 'antara') !== false);
                ?>
                <tr>
                    <td><?php echo html_escape($b['tahap'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($b['wadah_zat'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($b['wadah_sisa'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($b['bobot_bersih'] ?? ''); ?></td>
                    <td class="ctr"><?php echo html_escape($b['faktor_pengenceran'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($b['konsentrasi'] ?? ''); ?></td>
                    <?php if ($is_induk_antara): ?>
                        <td class="ctr" style="background:#f1f3f5; color:#888;">-</td>
                        <td class="ctr" style="background:#f1f3f5; color:#888;">-</td>
                        <td class="ctr" style="background:#f1f3f5; color:#888;">-</td>
                        <td class="ctr" style="background:#f1f3f5; color:#888;">-</td>
                    <?php else: ?>
                        <td class="ctr"><?php echo html_escape($b['vol_injeksi'] ?? ''); ?></td>
                        <td class="ctr"><?php echo html_escape($b['waktu_retensi'] ?? ''); ?></td>
                        <td class="num"><?php echo html_escape($b['respon_puncak'] ?? ''); ?></td>
                        <?php if ($cnt_bk_kerja <= 1 || $bi === $first_bk_idx): ?>
                            <td class="ctr" <?php echo ($cnt_bk_kerja > 1) ? 'rowspan="' . (int)$cnt_bk_kerja . '" style="vertical-align: middle;"' : ''; ?>><?php echo html_escape($b['lambda_nm'] ?? ''); ?></td>
                        <?php endif; ?>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>

                <tr>
                    <td>Baku Internal :</td>
                    <td class="ctr">-</td><td class="ctr">-</td><td class="ctr">-</td>
                    <td colspan="6"></td>
                </tr>

                <tr class="sub-hdr-row">
                    <td colspan="10">Zat Uji (gram) :</td>
                </tr>
                <?php $cnt_zu = count($tabel_zat_uji); ?>
                <?php foreach ($tabel_zat_uji as $zi => $z): ?>
                <tr>
                    <td><?php echo html_escape($z['tahap'] ?? ('Zat Uji ' . ($zi + 1))); ?></td>
                    <td class="num"><?php echo html_escape($z['wadah_zat'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($z['wadah_sisa'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($z['bobot_bersih'] ?? ''); ?></td>
                    <td class="ctr"><?php echo html_escape($z['faktor_pengenceran'] ?? ''); ?></td>
                    <td class="ctr">-</td>
                    <td class="ctr"><?php echo html_escape($z['vol_injeksi'] ?? ''); ?></td>
                    <td class="ctr"><?php echo html_escape($z['waktu_retensi'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($z['respon_puncak'] ?? ''); ?></td>
                    <?php if ($cnt_zu <= 1 || $zi === 0): ?>
                        <td class="ctr" <?php echo ($cnt_zu > 1) ? 'rowspan="' . (int)$cnt_zu . '" style="vertical-align: middle;"' : ''; ?>><?php echo html_escape($z['lambda_nm'] ?? ''); ?></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>

                <?php if ($gunakan_spike_cetak): ?>
                <tr class="sub-hdr-row">
                    <td colspan="10">Spiked Sample — Zat Uji (gram) :</td>
                </tr>
                <?php $cnt_sp = count($tabel_spike); ?>
                <?php foreach ($tabel_spike as $si => $sp): ?>
                <tr>
                    <td><?php echo html_escape($sp['tahap'] ?? ('Spiked Sample ' . ($si + 1))); ?></td>
                    <td class="num"><?php echo html_escape($sp['wadah_zat'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($sp['wadah_sisa'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($sp['bobot_bersih'] ?? ''); ?></td>
                    <td class="ctr"><?php echo html_escape($sp['faktor_pengenceran'] ?? ''); ?></td>
                    <td class="ctr">-</td>
                    <td class="ctr"><?php echo html_escape($sp['vol_injeksi'] ?? ''); ?></td>
                    <td class="ctr"><?php echo html_escape($sp['waktu_retensi'] ?? ''); ?></td>
                    <td class="num"><?php echo html_escape($sp['respon_puncak'] ?? ''); ?></td>
                    <?php if ($cnt_sp <= 1 || $si === 0): ?>
                        <td class="ctr" <?php echo ($cnt_sp > 1) ? 'rowspan="' . (int)$cnt_sp . '" style="vertical-align: middle;"' : ''; ?>><?php echo html_escape($sp['lambda_nm'] ?? ''); ?></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- RUMUS & PERHITUNGAN REGRESI KURVA BAKU -->
        <table class="grid-tbl">
            <tr>
                <td width="58%" style="vertical-align: middle; padding: 3px 5px;">
                    <strong>Rumus Perhitungan :</strong>
                    Kadar =
                    <span class="frac"><span>C<sub>sp</sub> &times; F</span><span class="den">w</span></span>
                    &times;
                    <span class="frac"><span><?php echo html_escape($bm_num); ?></span><span class="den"><?php echo html_escape($bm_den); ?></span></span>
                    &nbsp;<span style="font-size: 6.4pt; color: #333;">(Ket: 1 µg/g = 1 mg/kg)</span><br>
                    <strong>Persamaan Regresi Linier:</strong>
                    <code>y = <?php echo $slope ? number_format($slope, 4, '.', '') : '-'; ?>x <?php echo ($intercept >= 0 ? '+ ' : '- ') . number_format(abs($intercept), 4, '.', ''); ?></code>
                    &nbsp;|&nbsp; <strong>r =</strong> <code><?php echo html_escape($r_val); ?></code>
                    (Syarat r: <?php echo html_escape($p['syarat_r'] ?? '≥ 0,998'); ?>)
                </td>
                <td width="42%" class="ctr" style="padding: 2px;">
                    <?php if (count($pts) >= 2):
                        $w = 225; $h = 66; $pad = 12;
                        $xs = array_column($pts, 'x'); $ys = array_column($pts, 'y');
                        $minX = min($xs); $maxX = max($xs); $minY = min($ys); $maxY = max($ys);
                        $dx = ($maxX - $minX) ?: 1; $dy = ($maxY - $minY) ?: 1;
                        $mapX = function($x) use ($minX, $dx, $w, $pad) { return $pad + (($x - $minX) / $dx) * ($w - 2 * $pad); };
                        $mapY = function($y) use ($minY, $dy, $h, $pad) { return ($h - $pad) - (($y - $minY) / $dy) * ($h - 2 * $pad); };
                        $x1 = $mapX($minX); $y1 = $mapY($slope * $minX + $intercept);
                        $x2 = $mapX($maxX); $y2 = $mapY($slope * $maxX + $intercept);
                    ?>
                    <svg width="<?php echo $w; ?>" height="<?php echo $h; ?>" viewBox="0 0 <?php echo $w; ?> <?php echo $h; ?>" style="background:#fafbfc; border:1px solid #ddd;">
                        <line x1="<?php echo $pad; ?>" y1="<?php echo $h-$pad; ?>" x2="<?php echo $w-$pad; ?>" y2="<?php echo $h-$pad; ?>" stroke="#999" stroke-width="0.8"/>
                        <line x1="<?php echo $pad; ?>" y1="<?php echo $pad; ?>" x2="<?php echo $pad; ?>" y2="<?php echo $h-$pad; ?>" stroke="#999" stroke-width="0.8"/>
                        <line x1="<?php echo round($x1,1); ?>" y1="<?php echo round($y1,1); ?>" x2="<?php echo round($x2,1); ?>" y2="<?php echo round($y2,1); ?>" stroke="#198754" stroke-width="1.3"/>
                        <?php foreach ($pts as $pt): ?>
                            <circle cx="<?php echo round($mapX($pt['x']),1); ?>" cy="<?php echo round($mapY($pt['y']),1); ?>" r="2.3" fill="#0d6efd"/>
                        <?php endforeach; ?>
                    </svg>
                    <?php else: ?>
                        <span style="color:#777;">Grafik Kurva Baku (minimal 2 titik Bk Kerja)</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <!-- PERHITUNGAN KADAR SAMPEL (TANPA SPIKE) -->
        <table class="grid-tbl">
            <tr class="sub-hdr-row"><td colspan="2">Perhitungan Kadar Sampel (Tanpa Spike)</td></tr>
            <tr>
                <td width="55%">
                    Konsentrasi Sampel 1 (X1) = <strong><?php echo html_escape($p['x1_sampel'] ?? '0'); ?></strong> µg/mL &nbsp;|&nbsp;
                    Kadar 1 = <strong><?php echo html_escape($p['kadar1_sampel'] ?? '0'); ?></strong> mg/kg<br>
                    Konsentrasi Sampel 2 (X2) = <strong><?php echo html_escape($p['x2_sampel'] ?? '0'); ?></strong> µg/mL &nbsp;|&nbsp;
                    Kadar 2 = <strong><?php echo html_escape($p['kadar2_sampel'] ?? '0'); ?></strong> mg/kg<br>
                    <strong>Rata-rata Kadar Sampel = <?php echo html_escape($p['rata_kadar_sampel'] ?? '0'); ?> mg/kg</strong>
                </td>
                <td width="45%">
                    <strong>RPD / RSD* :</strong> <?php echo html_escape($p['nilai_rpd'] ?? '-'); ?> % (Syarat 1/2 CV Horwitz &lt; <?php echo html_escape($p['syarat_horwitz'] ?? '-'); ?> %)<br>
                    <strong>LOD / LOQ :</strong> <?php echo html_escape(($p['lod_nilai'] ?? '-') . ' ' . ($p['lod_satuan'] ?? 'mg/kg')); ?> / <?php echo html_escape(($p['loq_nilai'] ?? '-') . ' ' . ($p['loq_satuan'] ?? 'mg/kg')); ?><br>
                    <strong>Hasil Uji ± Ketidakpastian :</strong> <?php echo html_escape($p['ketidakpastian_teks'] ?? '-'); ?> (<?php echo html_escape($p['decision_rule'] ?? 'Simple Acceptance'); ?>)
                </td>
            </tr>
        </table>

        <?php if ($gunakan_spike_cetak): ?>
        <!-- PERHITUNGAN SPIKED SAMPLE & RECOVERY -->
        <table class="grid-tbl">
            <tr class="sub-hdr-row"><td colspan="2">Perhitungan Spiked Sample &amp; Recovery</td></tr>
            <tr>
                <td width="55%">
                    Konsentrasi Baku yang Ditambahkan: <?php echo html_escape($p['spike_sumber_konsentrasi'] ?? '-'); ?> µg/mL
                    (<?php echo html_escape($p['spike_vol_ml'] ?? '-'); ?> mL ke <?php echo html_escape($p['spike_berat_sampel'] ?? '-'); ?> g = <strong><?php echo html_escape($p['kadar_baku_ditambahkan'] ?? '-'); ?> mg/kg</strong>)<br>
                    Kadar Sampel Tanpa Spike = <strong><?php echo html_escape($p['kadar_tanpa_spike'] ?? ($p['rata_kadar_sampel'] ?? '0')); ?> mg/kg</strong><br>
                    Konsentrasi Sampel Spike 1 = <?php echo html_escape($p['x1_spike'] ?? '-'); ?> µg/mL &nbsp;|&nbsp; Kadar Spike 1 = <?php echo html_escape($p['kadar1_spike'] ?? '-'); ?> mg/kg<br>
                    Konsentrasi Sampel Spike 2 = <?php echo html_escape($p['x2_spike'] ?? '-'); ?> µg/mL &nbsp;|&nbsp; Kadar Spike 2 = <?php echo html_escape($p['kadar2_spike'] ?? '-'); ?> mg/kg
                </td>
                <td width="45%">
                    <strong>Rata-rata Kadar + Spike = <?php echo html_escape($p['rata_kadar_spike'] ?? '-'); ?> mg/kg</strong><br>
                    <strong>Recovery 1 = <?php echo html_escape($p['recovery_1'] ?? '-'); ?> %</strong><br>
                    <strong>Recovery 2 = <?php echo html_escape($p['recovery_2'] ?? '-'); ?> %</strong> (Syarat: <?php echo html_escape($p['syarat_recovery'] ?? '90 - 107 %'); ?>)<br>
                    <strong>RPD Spike :</strong> <?php echo html_escape($p['nilai_rpd_spike'] ?? '-'); ?> % (Syarat 1/2 CV Horwitz &lt; <?php echo html_escape($p['syarat_horwitz_spike'] ?? '-'); ?> %)
                </td>
            </tr>
        </table>
        <?php endif; ?>

        <!-- PUSTAKA, SYARAT & KESIMPULAN -->
        <table class="grid-tbl">
            <tr>
                <td width="50%">
                    <strong>Hasil Uji (Identifikasi) :</strong> <?php echo html_escape($p['hasil_identifikasi'] ?? '-'); ?><br>
                    <strong>Pustaka metode :</strong> <?php echo html_escape($p['pustaka_metode'] ?? 'MA PPOM 53/PA/16'); ?><br>
                    <strong>Pustaka persyaratan :</strong> <?php echo html_escape($p['pustaka_persyaratan'] ?? 'PerBPOM No. 11 Tahun 2019'); ?>
                </td>
                <td width="50%">
                    <strong>Syarat — Tolerance Limit :</strong> <?php echo html_escape($p['tolerance_limit'] ?? '-'); ?><br>
                    <strong>Acceptance Limit :</strong> <?php echo html_escape($p['acceptance_limit'] ?? '-'); ?><br>
                    <strong>Kesimpulan :</strong> <strong><?php echo html_escape($hasil['kesimpulan'] ?? ($sesi['kesimpulan'] ?? '-')); ?></strong>
                </td>
            </tr>
        </table>

        <!-- TANDA TANGAN -->
        <table class="meta-tbl" style="margin-top: 6px;">
            <tr>
                <td width="50%" class="ctr">
                    Penguji :<br>
                    <?php if ($ttd_penguji_img): ?><img src="<?php echo $ttd_penguji_img; ?>" class="ttd-img"><?php else: ?><div style="height:32px;"></div><?php endif; ?>
                    <strong><?php echo html_escape($penguji['nama_lengkap'] ?? '-'); ?></strong><br>
                    <span style="font-size:6.5pt;">Nama dan Paraf</span><br>
                    Tanggal Laporan : <?php echo html_escape($tgl_lap); ?>
                </td>
                <td width="50%" class="ctr">
                    Diperiksa penyelia/Verifikator :<br>
                    <?php if ($ttd_penyelia_img): ?><img src="<?php echo $ttd_penyelia_img; ?>" class="ttd-img"><?php else: ?><div style="height:32px;"></div><?php endif; ?>
                    <strong><?php echo html_escape($verifier['nama_lengkap'] ?? '-'); ?></strong><br>
                    <span style="font-size:6.5pt;">Nama dan Paraf</span><br>
                    Tanggal : <?php echo html_escape(!empty($sesi['waktu_verifikasi']) ? date('d F Y', strtotime($sesi['waktu_verifikasi'])) : '-'); ?>
                </td>
            </tr>
        </table>

        <div class="footer-row" style="text-align: right;">Lembar.....dari.....halaman</div>
        <div class="footer-row" style="display: flex; justify-content: space-between;">
            <span>Ket: *Coret yang tidak perlu</span>
            <span>POM-06.02/CFM.01/SOP.01/F.01A.12</span>
        </div>
    </div>

    <?php
    $lampiran_alat = $p['lampiran_alat'] ?? ($p['file_lampiran_alat'] ?? ($hasil['lampiran_alat'] ?? ''));
    if (!empty($lampiran_alat)) {
        $this->load->view('pengujian/partials_lampiran_lcp', array(
            'lampiran_alat' => $lampiran_alat,
        ));
    }
    ?>
</body>
</html>
