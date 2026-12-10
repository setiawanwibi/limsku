<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$d = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (!is_array($d)) $d = array();
if (isset($d['parameter_values']) && is_array($d['parameter_values'])) {
    $d = array_merge($d, $d['parameter_values']);
}

$kode = strtoupper($hasil['kode_template'] ?? 'KOS-KIM-06');

$val = function ($k, $default = '-') use ($d) {
    if (!isset($d[$k]) || $d[$k] === '' || $d[$k] === null) return $default;
    return is_scalar($d[$k]) ? (string)$d[$k] : $default;
};

$nama_sampel  = $sampel['nama_sampel'] ?? '-';
$no_kode      = $sampel['kode_sampel_manual'] ?? '-';
$no_bets      = $sampel['no_bets'] ?? '-';
$tgl_uji      = !empty($sesi['tanggal_mulai']) ? date('d-m-Y', strtotime($sesi['tanggal_mulai'])) : date('d-m-Y');
$zat_uji_nama = $hasil['parameter_uji'] ?? ($kode === 'KOS-KIM-07' ? 'Etilen Glikol & Dietilen Glikol (GC-MS)' : 'Identifikasi GC-MS');

$kondisi_raw = strtolower($val('kondisi_analisis', ''));
$is_sesuai   = (strpos($kondisi_raw, 'sesuai') !== false);
$is_adj      = (strpos($kondisi_raw, 'adj') !== false);

$mode_raw    = strtolower($val('mode_penyuntikan', ''));
$is_split    = (strpos($mode_raw, 'split') !== false && strpos($mode_raw, 'splitless') === false);
$is_splitless = (strpos($mode_raw, 'splitless') !== false);

$cb = function ($checked) {
    return '<span class="cb">' . ($checked ? 'X' : '&nbsp;') . '</span>';
};

$rows_prog = isset($d['tabel_program_suhu']) && is_array($d['tabel_program_suhu']) ? $d['tabel_program_suhu'] : array();
$rows_baku = isset($d['tabel_baku_pembanding']) && is_array($d['tabel_baku_pembanding']) ? $d['tabel_baku_pembanding'] : array();
$rows_uji  = isset($d['tabel_zat_uji']) && is_array($d['tabel_zat_uji']) ? $d['tabel_zat_uji'] : array();

$nama_analis   = $penguji['nama_lengkap'] ?? ($sesi['nama_analis'] ?? '-');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_penyelia'] ?? '-');
$ttd_analis    = !empty($signature_penguji['signature_image']) ? $signature_penguji['signature_image'] : '';
$ttd_penyelia  = !empty($signature_verifier['signature_image']) ? $signature_verifier['signature_image'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP GC-MS Kosmetik - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 8mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 8pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
        .no-print { width: 210mm; margin: 0 auto 10px auto; display: flex; justify-content: flex-end; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 7px 14px; font-size: 11px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .page-container { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 8mm 10mm; box-shadow: 0 0 10px rgba(0,0,0,0.3); }
        @media print { body { background: transparent; padding: 0; } .no-print { display: none !important; } .page-container { box-shadow: none; width: 100%; min-height: auto; padding: 0; margin: 0; } }
        .header-kop { display: flex; align-items: center; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 6px; }
        .header-kop .logo { width: 68px; text-align: center; }
        .header-kop .logo img { width: 58px; height: auto; }
        .header-kop .titles { flex: 1; text-align: center; }
        .header-kop .doc-no { font-size: 7.5pt; text-align: right; font-weight: bold; margin-bottom: 2px; }
        .header-kop .title-1 { font-size: 10pt; font-weight: bold; }
        .header-kop .title-2 { font-size: 10.5pt; font-weight: bold; margin-top: 2px; }
        .header-kop .subtitle { font-size: 8.5pt; font-weight: bold; margin-top: 2px; }
        .table-info { width: 100%; border-collapse: collapse; font-size: 7.8pt; margin-bottom: 4px; }
        .table-info td { padding: 1.5px 3px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 7.3pt; margin: 4px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 2px 4px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tc { text-align: center; } .tr { text-align: right; } .tb { font-weight: bold; }
        .cb { display: inline-block; width: 12px; height: 11px; border: 1px solid #000; text-align: center; line-height: 10px; font-size: 7.5pt; font-weight: bold; margin: 0 3px; vertical-align: middle; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 8pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px; }
    </style>
</head>
<body>
    <div class="no-print"><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="page-container">
        <div class="header-kop">
            <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
            <div class="titles">
                <div class="doc-no">POM-06.02/CFM.01/SOP.01/F.01A.17</div>
                <div class="title-1">LAMPIRAN CATATAN PENGUJIAN</div>
                <div class="title-2">KROMATOGRAFI GAS SPEKTROMETRI MASSA</div>
                <div class="subtitle">Laboratorium Kimia Balai Besar POM di Bandar Lampung</div>
            </div>
            <div style="width:68px;"></div>
        </div>

        <table class="table-info">
            <tr>
                <td style="width:18%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($nama_sampel); ?></td>
                <td style="width:16%;">No. Kode Sampel</td><td style="width:2%;">:</td><td style="width:30%;" class="tb"><?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td>No. Bets</td><td>:</td><td><?php echo html_escape($no_bets); ?></td>
                <td>Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
            </tr>
            <tr>
                <td>Zat yang diuji</td><td>:</td><td colspan="4" class="tb"><?php echo html_escape($zat_uji_nama); ?></td>
            </tr>
        </table>

        <table class="table-info" style="border-top: 1px solid #000; border-bottom: 1px solid #000; padding: 3px 0;">
            <tr>
                <td style="width:22%;">Merk Alat</td><td style="width:2%;">:</td><td style="width:28%;"><?php echo html_escape($val('merk_alat', '-')); ?></td>
                <td style="width:16%;">Detektor</td><td style="width:2%;">:</td><td style="width:30%;"><?php echo html_escape($val('detektor', '-')); ?></td>
            </tr>
            <tr>
                <td>Tipe / Seri</td><td>:</td><td colspan="4"><?php echo html_escape($val('tipe_seri', '-')); ?></td>
            </tr>
            <tr>
                <td>Kondisi Analisis</td><td>:</td>
                <td colspan="4"><?php echo $cb($is_sesuai); ?> Sesuai prosedur &nbsp;/&nbsp; <?php echo $cb($is_adj); ?> Adjustment</td>
            </tr>
            <tr>
                <td>Kondisi adjustment</td><td>:</td><td colspan="4"><?php echo html_escape($val('kondisi_adjustment', '-')); ?></td>
            </tr>
            <tr>
                <td>Gas Pembawa</td><td>:</td><td><?php echo html_escape($val('gas_pembawa', 'Helium')); ?></td>
                <td>Pelarut</td><td>:</td><td><?php echo html_escape($val('pelarut', '-')); ?></td>
            </tr>
            <tr>
                <td>Suhu Injektor</td><td>:</td><td><?php echo html_escape($val('suhu_injektor', '-')); ?></td>
                <td>Suhu Kolom</td><td>:</td><td><?php echo html_escape($val('suhu_kolom', '-')); ?></td>
            </tr>
            <tr>
                <td>Suhu Detektor</td><td>:</td><td><?php echo html_escape($val('suhu_detektor', '-')); ?></td>
                <td>Kolom</td><td>:</td><td><?php echo html_escape($val('kolom', '-')); ?></td>
            </tr>
            <tr>
                <td>Autosampler Headspace</td><td>:</td>
                <td colspan="4">
                    Suhu inkubasi : <?php echo html_escape($val('suhu_inkubasi', '-')); ?> °C &nbsp;|&nbsp;
                    Waktu inkubasi : <?php echo html_escape($val('waktu_inkubasi', '-')); ?> menit &nbsp;|&nbsp;
                    Agitator speed : <?php echo html_escape($val('agitator_speed', '-')); ?> rpm &nbsp;|&nbsp;
                    Suhu syringe : <?php echo html_escape($val('suhu_syringe', '-')); ?>
                </td>
            </tr>
            <tr>
                <td>Volume penyuntikan</td><td>:</td><td><?php echo html_escape($val('vol_penyuntikan', '-')); ?></td>
                <td>Laju Alir / Pressure</td><td>:</td><td><?php echo html_escape($val('laju_alir', '-')); ?></td>
            </tr>
            <tr>
                <td>Mode penyuntikan</td><td>:</td>
                <td colspan="4"><?php echo $cb($is_split); ?> Split &nbsp;/&nbsp; <?php echo $cb($is_splitless); ?> Splitless &nbsp;|&nbsp; Split ratio : <?php echo html_escape($val('split_ratio', '-')); ?></td>
            </tr>
            <tr>
                <td>Suhu Ion Source</td><td>:</td><td><?php echo html_escape($val('suhu_ion_source', '-')); ?></td>
                <td>Suhu Interface</td><td>:</td><td><?php echo html_escape($val('suhu_interface', '-')); ?></td>
            </tr>
            <tr>
                <td>Solvent Cut Time</td><td>:</td><td colspan="4"><?php echo html_escape($val('solvent_cut_time', '-')); ?></td>
            </tr>
        </table>

        <table class="table-grid">
            <thead>
                <tr>
                    <th colspan="4">Program Suhu Kolom</th>
                </tr>
                <tr>
                    <th>Suhu Awal (°C)</th>
                    <th>Kenaikan Suhu (°C/menit)</th>
                    <th>Suhu Akhir (°C)</th>
                    <th>Waktu (menit)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows_prog)): ?>
                    <?php foreach ($rows_prog as $rp): ?>
                        <tr>
                            <td class="tc"><?php echo html_escape($rp['suhu_awal'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($rp['kenaikan'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($rp['suhu_akhir'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($rp['waktu'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="table-grid">
            <thead>
                <tr>
                    <th rowspan="2" style="width:22%;">Nama Zat</th>
                    <th colspan="3">Bobot (mg / g)</th>
                    <th rowspan="2" style="width:12%;">Faktor Pengenceran</th>
                    <th rowspan="2" style="width:14%;">Konsentrasi</th>
                    <th rowspan="2" style="width:10%;">RT</th>
                    <th rowspan="2" style="width:12%;">Area / Hasil</th>
                </tr>
                <tr>
                    <th style="width:10%;">Wadah + zat</th>
                    <th style="width:10%;">Wadah + sisa</th>
                    <th style="width:10%;">Bobot bersih</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="8" class="tb" style="background:#f9fafb;">Baku Pembanding :</td></tr>
                <?php if (!empty($rows_baku)): ?>
                    <?php foreach ($rows_baku as $r): ?>
                        <tr>
                            <td><?php echo html_escape($r['nama_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_sisa'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['bobot_bersih'] ?? ($r['bobot'] ?? '-')); ?></td>
                            <td class="tc"><?php echo html_escape($r['fp'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['konsentrasi'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['rt'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['area'] ?? ($r['hasil'] ?? '-')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                <?php endif; ?>

                <tr><td colspan="8" class="tb" style="background:#f9fafb;">Zat Uji :</td></tr>
                <?php if (!empty($rows_uji)): ?>
                    <?php foreach ($rows_uji as $idx => $r): ?>
                        <tr>
                            <td><?php echo html_escape($r['nama_zat'] ?? ('Replikasi ' . ($idx + 1))); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_sisa'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['bobot_bersih'] ?? ($r['bobot'] ?? '-')); ?></td>
                            <td class="tc"><?php echo html_escape($r['fp'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['konsentrasi'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['rt'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['area'] ?? ($r['hasil'] ?? '-')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td>1</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                    <tr><td>2</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="table-grid">
            <tr>
                <td style="width:28%;" class="tb">Hasil Uji</td>
                <td><?php echo html_escape($val('hasil_uji_teks', $val('hasil_identifikasi', $val('hasil_uji', '-')))); ?></td>
            </tr>
            <tr>
                <td class="tb">Pustaka Metode / Persyaratan</td>
                <td><?php echo html_escape($val('pustaka_metode', '-')); ?> | <?php echo html_escape($val('pustaka_persyaratan', '-')); ?></td>
            </tr>
            <tr>
                <td class="tb">Syarat</td>
                <td><?php echo html_escape($val('syarat_teks', $val('syarat_kriteria', '-'))); ?></td>
            </tr>
            <tr>
                <td class="tb">Kesimpulan</td>
                <td class="tb"><?php echo html_escape($val('kesimpulan_akhir', $hasil['kesimpulan'] ?? 'Belum Disimpulkan')); ?></td>
            </tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>
                    Mengetahui,<br>Penyelia / Pengawas Mutu
                    <?php if (!empty($ttd_penyelia)): ?><img src="<?php echo html_escape($ttd_penyelia); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Penyelia"><?php else: ?><div style="height:48px;"></div><?php endif; ?>
                    <u><?php echo html_escape($nama_penyelia); ?></u>
                </td>
                <td>
                    Bandar Lampung, <?php echo html_escape($tgl_uji); ?><br>Analis Penguji
                    <?php if (!empty($ttd_analis)): ?><img src="<?php echo html_escape($ttd_analis); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Analis"><?php else: ?><div style="height:48px;"></div><?php endif; ?>
                    <u><?php echo html_escape($nama_analis); ?></u>
                </td>
            </tr>
        </table>
        <?php
        $lampiran_path = APPPATH . 'views/pengujian/partials_lampiran_lcp.php';
        if (file_exists($lampiran_path)) {
            include $lampiran_path;
        }
        ?>
    </div>
</body>
</html>
