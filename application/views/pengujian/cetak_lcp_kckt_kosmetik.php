<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$dh = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (!is_array($dh)) $dh = array();
if (isset($dh['parameter_values']) && is_array($dh['parameter_values'])) {
    $dh = array_merge($dh, $dh['parameter_values']);
}

$kode = strtoupper($hasil['kode_template'] ?? 'KOS-KIM-01');
$isPewarna = ($kode === 'KOS-KIM-02');

$val = function ($k, $default = '-') use ($dh) {
    if (!isset($dh[$k]) || $dh[$k] === '' || $dh[$k] === null) return $default;
    return is_scalar($dh[$k]) ? (string)$dh[$k] : $default;
};

$nama_sampel  = $sampel['nama_sampel'] ?? '-';
$no_kode      = $sampel['kode_sampel_manual'] ?? '-';
$no_bets      = $sampel['no_bets'] ?? '-';
$tgl_uji      = !empty($sesi['tanggal_mulai']) ? date('d-m-Y', strtotime($sesi['tanggal_mulai'])) : date('d-m-Y');
$zat_uji_nama = $hasil['parameter_uji'] ?? ($isPewarna ? 'Pewarna Simultan Kosmetik' : 'Tabir Surya Simultan Kosmetik');
$sop_no       = $hasil['sop_number'] ?? 'POM-06.02/CFM.01/SOP.01/F.01A.12';

$kondisi_raw = strtolower($val('kondisi_analisis', ''));
$is_sesuai   = (strpos($kondisi_raw, 'sesuai') !== false);
$is_adj      = (strpos($kondisi_raw, 'adj') !== false);

$suhu_raw    = strtolower($val('suhu_opt', ''));
$is_kamar    = (strpos($suhu_raw, 'kamar') !== false);

$elusi_raw   = strtolower($val('tipe_elusi', ''));
$is_isokrat  = (strpos($elusi_raw, 'iso') !== false);
$is_grad     = (strpos($elusi_raw, 'grad') !== false);

$cb = function ($checked) {
    return '<span class="cb">' . ($checked ? 'X' : '&nbsp;') . '</span>';
};

$rows_baku = $isPewarna
    ? (isset($dh['tabel_baku_pewarna']) && is_array($dh['tabel_baku_pewarna']) ? $dh['tabel_baku_pewarna'] : array())
    : (isset($dh['tabel_baku_tabir_surya']) && is_array($dh['tabel_baku_tabir_surya']) ? $dh['tabel_baku_tabir_surya'] : array());
$rows_uji  = isset($dh['tabel_zat_uji']) && is_array($dh['tabel_zat_uji']) ? $dh['tabel_zat_uji'] : array();
$rows_spk  = isset($dh['tabel_spiked_sample']) && is_array($dh['tabel_spiked_sample']) ? $dh['tabel_spiked_sample'] : array();

$nama_analis   = $penguji['nama_lengkap'] ?? ($sesi['nama_analis'] ?? '-');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_penyelia'] ?? '-');
$ttd_analis    = !empty($signature_penguji['signature_image']) ? $signature_penguji['signature_image'] : '';
$ttd_penyelia  = !empty($signature_verifier['signature_image']) ? $signature_verifier['signature_image'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP KCKT Kosmetik - <?php echo html_escape($kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 8mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 8.2pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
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
        .table-info { width: 100%; border-collapse: collapse; font-size: 8pt; margin-bottom: 4px; }
        .table-info td { padding: 1.5px 3px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 7.4pt; margin: 4px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 2px 3px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tc { text-align: center; } .tr { text-align: right; } .tb { font-weight: bold; }
        .cb { display: inline-block; width: 12px; height: 11px; border: 1px solid #000; text-align: center; line-height: 10px; font-size: 7.5pt; font-weight: bold; margin: 0 3px; vertical-align: middle; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 8.2pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px; }
    </style>
</head>
<body>
    <div class="no-print"><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="page-container">
        <div class="header-kop">
            <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
            <div class="titles">
                <div class="doc-no"><?php echo html_escape($sop_no); ?></div>
                <div class="title-1">LAMPIRAN CATATAN PENGUJIAN</div>
                <div class="title-2">KROMATOGRAFI CAIR KINERJA TINGGI</div>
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
                <td style="width:22%;">Merk Alat</td><td style="width:2%;">:</td><td style="width:30%;"><?php echo html_escape($val('merk_alat', '-')); ?></td>
                <td style="width:14%;">Detektor</td><td style="width:2%;">:</td><td style="width:30%;"><?php echo html_escape($val('detektor', 'PDA')); ?></td>
            </tr>
            <tr>
                <td>Tipe / seri</td><td>:</td><td colspan="4"><?php echo html_escape($val('tipe_seri', '-')); ?></td>
            </tr>
            <tr>
                <td>Kondisi Analisis</td><td>:</td>
                <td colspan="4">
                    <?php echo $cb($is_sesuai); ?> Sesuai prosedur &nbsp;&nbsp;/&nbsp;&nbsp; <?php echo $cb($is_adj); ?> Adjustment
                </td>
            </tr>
            <tr>
                <td>Kondisi adjustment</td><td>:</td><td colspan="4"><?php echo html_escape($val('kondisi_adjustment', '-')); ?></td>
            </tr>
            <tr>
                <td>Pelarut</td><td>:</td><td><?php echo html_escape($val('pelarut', '-')); ?></td>
                <td>Suhu</td><td>:</td><td><?php echo $cb($is_kamar); ?> Kamar &nbsp;/&nbsp; <?php echo html_escape($val('suhu_opt', '-')); ?></td>
            </tr>
            <tr>
                <td>Kolom</td><td>:</td><td colspan="4"><?php echo html_escape($val('kolom_dimensi', '-')); ?></td>
            </tr>
            <tr>
                <td>Fase Gerak</td><td>:</td>
                <td colspan="4">
                    <?php echo $cb($is_isokrat); ?> Isokratik &nbsp;&nbsp;/&nbsp;&nbsp; <?php echo $cb($is_grad); ?> Gradient : <?php echo html_escape($val('fase_gerak_komposisi', '-')); ?>
                </td>
            </tr>
            <tr>
                <td>Laju Aliran</td><td>:</td><td colspan="4"><?php echo html_escape($val('laju_alir_umum', '-')); ?> mL/menit</td>
            </tr>
            <tr>
                <td>&lambda; uji</td><td>:</td><td colspan="4"><?php echo html_escape($val('panjang_gelombang', '-')); ?></td>
            </tr>
            <tr>
                <td>Baku pembanding</td><td>:</td>
                <td colspan="4">
                    No. Kontrol : <?php echo html_escape($val('no_kontrol_baku', '-')); ?> &nbsp;|&nbsp;
                    Kadar : <?php echo html_escape($val('kadar_baku', '-')); ?> % &nbsp;|&nbsp;
                    Susut Pengeringan/Kadar Air : <?php echo html_escape($val('susut_pengeringan', '-')); ?>
                </td>
            </tr>
            <tr>
                <td>Baku Internal</td><td>:</td><td colspan="4"><?php echo html_escape($val('baku_internal', '-')); ?></td>
            </tr>
            <tr>
                <td>Kromatogram UKS</td><td>:</td><td colspan="4"><?php echo html_escape($val('kromatogram_uks', 'terlampir')); ?></td>
            </tr>
            <tr>
                <td>Kromatogram Baku, Sampel &amp; Spiked</td><td>:</td><td colspan="4"><?php echo html_escape($val('kromatogram_baku_sampel', 'terlampir')); ?></td>
            </tr>
            <tr>
                <td>Regresi Kurva Baku &amp; Perhitungan</td><td>:</td><td colspan="4"><?php echo html_escape($val('regresi_perhitungan', 'terlampir')); ?></td>
            </tr>
        </table>

        <table class="table-grid">
            <thead>
                <tr>
                    <th rowspan="3" style="width:18%;">Nama Zat</th>
                    <th colspan="3">Bobot (mg / g)</th>
                    <th rowspan="3" style="width:10%;">Faktor Pengenceran</th>
                    <th rowspan="3" style="width:11%;">Konsentrasi (&mu;g/mL)</th>
                    <th rowspan="3" style="width:8%;">Vol. Penyuntikan (&mu;L)</th>
                    <th rowspan="3" style="width:7%;">RT</th>
                    <th rowspan="3" style="width:9%;">Area</th>
                    <th rowspan="3" style="width:7%;">&lambda; (nm)</th>
                </tr>
                <tr>
                    <th style="width:7%;">Wadah</th>
                    <th style="width:7%;">Wadah</th>
                    <th style="width:7%;">Bobot</th>
                </tr>
                <tr>
                    <th>+ zat</th>
                    <th>+ sisa</th>
                    <th>bersih</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="10" class="tb" style="background:#f9fafb;">Baku Pembanding :</td></tr>
                <?php if (!empty($rows_baku)): ?>
                    <?php foreach ($rows_baku as $r): ?>
                        <tr>
                            <td><?php echo html_escape($r['nama_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_sisa'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['bobot_bersih'] ?? ($r['bobot'] ?? '-')); ?></td>
                            <td class="tc"><?php echo html_escape($r['fp'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['konsentrasi'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($r['vol_suntik'] ?? '20'); ?></td>
                            <td class="tr"><?php echo html_escape($r['rt'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['area'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($r['lambda'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                <?php endif; ?>

                <tr><td colspan="10" class="tb" style="background:#f9fafb;">Zat Uji :</td></tr>
                <?php if (!empty($rows_uji)): ?>
                    <?php foreach ($rows_uji as $idx => $r): ?>
                        <tr>
                            <td><?php echo html_escape($r['nama_zat'] ?? ('Replikasi ' . ($idx + 1))); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_sisa'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['bobot_bersih'] ?? ($r['bobot'] ?? '-')); ?></td>
                            <td class="tc"><?php echo html_escape($r['fp'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['konsentrasi'] ?? ($r['kadar_terhitung'] ?? '-')); ?></td>
                            <td class="tc"><?php echo html_escape($r['vol_suntik'] ?? '20'); ?></td>
                            <td class="tr"><?php echo html_escape($r['rt'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['area'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($r['lambda'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td>1</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                    <tr><td>2</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                <?php endif; ?>

                <tr><td colspan="10" class="tb" style="background:#f9fafb;">Spiked Sample :</td></tr>
                <?php if (!empty($rows_spk)): ?>
                    <?php foreach ($rows_spk as $r): ?>
                        <tr>
                            <td><?php echo html_escape($r['nama_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_zat'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['wadah_sisa'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['bobot_bersih'] ?? ($r['bobot'] ?? '-')); ?></td>
                            <td class="tc"><?php echo html_escape($r['fp'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['konsentrasi'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($r['vol_suntik'] ?? '20'); ?></td>
                            <td class="tr"><?php echo html_escape($r['rt'] ?? '-'); ?></td>
                            <td class="tr"><?php echo html_escape($r['area'] ?? '-'); ?></td>
                            <td class="tc"><?php echo html_escape($r['lambda'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td><td class="tc">-</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <table class="table-grid">
            <tr>
                <td style="width:26%;" class="tb">Hasil Uji / Kadar</td>
                <td><?php echo html_escape($val('hasil_uji', $val('kadar_rata_rata', '-'))); ?></td>
            </tr>
            <tr>
                <td class="tb">Pustaka Metode / Persyaratan</td>
                <td><?php echo html_escape($val('pustaka_metode', '-')); ?></td>
            </tr>
            <tr>
                <td class="tb">Syarat</td>
                <td><?php echo html_escape($val('syarat_kriteria', '-')); ?></td>
            </tr>
            <tr>
                <td class="tb">Kesimpulan</td>
                <td class="tb"><?php echo html_escape($hasil['kesimpulan'] ?? 'Belum Disimpulkan'); ?></td>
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
