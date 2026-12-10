<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$d = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (!is_array($d)) $d = array();
if (isset($d['parameter_values']) && is_array($d['parameter_values'])) {
    $d = array_merge($d, $d['parameter_values']);
}
if (empty($d) && isset($hasil['data_pengujian']) && is_array($hasil['data_pengujian'])) {
    $d = $hasil['data_pengujian'];
} elseif (empty($d) && isset($hasil['hasil']) && is_array($hasil['hasil'])) {
    $d = $hasil['hasil'];
}

$val = function ($key, $default = '') use ($d) {
    if (!isset($d[$key]) || $d[$key] === '' || $d[$key] === null) return $default;
    return $d[$key];
};

$nama_sampel  = $sampel['nama_sampel'] ?? ($sesi['nama_sampel'] ?? ($hasil['nama_sampel'] ?? '-'));
$no_kode      = $sampel['kode_sampel_manual'] ?? ($sampel['kode_sampel'] ?? ($sesi['kode_sampel'] ?? '-'));
$no_bets      = $sampel['no_bets'] ?? ($sesi['no_bets'] ?? ($d['no_bets'] ?? '-'));
$zat_uji_nama = $hasil['parameter_uji'] ?? ($hasil['nama_pengujian'] ?? ($sesi['nama_pengujian'] ?? 'PK Metanol, Etanol & Isopropanol'));
$tgl_uji_raw  = $hasil['tanggal_uji'] ?? ($sesi['tanggal_mulai'] ?? ($sesi['tanggal_uji'] ?? ($sesi['created_at'] ?? '')));
$tgl_uji      = !empty($tgl_uji_raw) ? date('d-m-Y', strtotime($tgl_uji_raw)) : '-';

$rows_uks   = isset($d['tabel_uks_gc']) && is_array($d['tabel_uks_gc']) ? $d['tabel_uks_gc'] : array();
$rows_kurva = isset($d['tabel_kurva_gc']) && is_array($d['tabel_kurva_gc']) ? $d['tabel_kurva_gc'] : array();
$rows_uji   = isset($d['tabel_zat_uji']) && is_array($d['tabel_zat_uji']) ? $d['tabel_zat_uji'] : array();

$nama_analis   = $penguji['nama_lengkap'] ?? ($sesi['nama_analis'] ?? ($hasil['nama_analis'] ?? '-'));
$nip_analis    = $penguji['nip'] ?? ($sesi['nip_analis'] ?? '');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_penyelia'] ?? ($hasil['nama_penyelia'] ?? '-'));
$nip_penyelia  = $verifier['nip'] ?? ($sesi['nip_penyelia'] ?? '');
$ttd_analis    = !empty($signature_penguji['signature_image']) ? $signature_penguji['signature_image'] : '';
$ttd_penyelia  = !empty($signature_verifier['signature_image']) ? $signature_verifier['signature_image'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP GC Kosmetik - <?php echo html_escape($no_kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 8mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", Times, serif; font-size: 7.8pt; color: #000; background: #525659; margin: 0; padding: 15px 0; }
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
        .table-info { width: 100%; border-collapse: collapse; font-size: 7.5pt; margin-bottom: 5px; }
        .table-info td { padding: 1.5px 3px; vertical-align: top; }
        .table-grid { width: 100%; border-collapse: collapse; font-size: 7pt; margin: 4px 0; }
        .table-grid th, .table-grid td { border: 1px solid #000; padding: 2px 3px; vertical-align: middle; }
        .table-grid th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .tc { text-align: center; } .tr { text-align: right; } .tb { font-weight: bold; }
        .sec-title { font-weight: bold; font-size: 7.8pt; margin-top: 5px; margin-bottom: 2px; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 8pt; }
        .ttd-table td { width: 50%; text-align: center; vertical-align: top; padding: 4px; }
    </style>
</head>
<body>
    <div class="no-print"><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="page-container">
        <div class="header-kop">
            <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
            <div class="titles">
                <div class="doc-no">Form 7.8/F29 | rev (00). 07.05.18</div>
                <div class="title-1">BALAI BESAR PENGAWAS OBAT DAN MAKANAN DI BANDAR LAMPUNG</div>
                <div class="title-2">LAMPIRAN CATATAN PENGUJIAN : PERHITUNGAN (GC)</div>
            </div>
            <div style="width:68px;"></div>
        </div>

        <table class="table-info">
            <tr>
                <td style="width:16%;">Nama Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($nama_sampel); ?></td>
                <td style="width:16%;">No. Kode Sampel</td><td style="width:2%;">:</td><td style="width:32%;" class="tb"><?php echo html_escape($no_kode); ?></td>
            </tr>
            <tr>
                <td>Zat yang diuji</td><td>:</td><td class="tb"><?php echo html_escape($zat_uji_nama); ?></td>
                <td>No. Bets</td><td>:</td><td><?php echo html_escape($no_bets); ?></td>
            </tr>
            <tr>
                <td>Tanggal Uji</td><td>:</td><td><?php echo html_escape($tgl_uji); ?></td>
                <td>Alat / Detektor</td><td>:</td><td><?php echo html_escape($val('alat_merk', 'Agilent') . ' ' . $val('alat_tipe', '7890A') . ' / ' . $val('detektor', 'FID')); ?></td>
            </tr>
            <tr>
                <td>Kolom / Laju Alir</td><td>:</td><td><?php echo html_escape($val('kolom', '-') . ' / ' . $val('laju_aliran', '-')); ?></td>
                <td>Suhu Inj / Det</td><td>:</td><td><?php echo html_escape($val('suhu_injektor', '200°C') . ' / ' . $val('suhu_detektor', '220°C')); ?></td>
            </tr>
        </table>

        <div class="sec-title">1. Data Uji Kesesuaian Sistem (UKS)</div>
        <table class="table-grid">
            <thead><tr><th>Analit</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>RSD (%)</th><th>LoD (3×SD)</th></tr></thead>
            <tbody>
                <?php foreach ($rows_uks as $ruks): ?>
                    <tr>
                        <td class="tb"><?php echo html_escape($ruks['analit'] ?? ''); ?></td>
                        <td class="tr"><?php echo html_escape($ruks['u1'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($ruks['u2'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($ruks['u3'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($ruks['u4'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($ruks['u5'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($ruks['u6'] ?? '-'); ?></td>
                        <td class="tr tb"><?php echo html_escape($ruks['rsd'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($ruks['lod_uks'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="sec-title">2. Kurva Kalibrasi (Rasio Area Analit / Area n-propanol)</div>
        <table class="table-grid">
            <thead><tr><th>Analit / Baris</th><th>T1</th><th>T2</th><th>T3</th><th>T4</th><th>T5</th><th>Slope (b)</th><th>Intercept (a)</th><th>r</th></tr></thead>
            <tbody>
                <?php foreach ($rows_kurva as $rk): ?>
                    <tr>
                        <td class="tb"><?php echo html_escape($rk['analit'] ?? ''); ?></td>
                        <td class="tr"><?php echo html_escape($rk['t1'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($rk['t2'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($rk['t3'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($rk['t4'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($rk['t5'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($rk['slope_b'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($rk['intercept_a'] ?? '-'); ?></td>
                        <td class="tr tb"><?php echo html_escape($rk['r_val'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="sec-title">3. Data Zat Uji (Duplo) &amp; Hasil Perhitungan</div>
        <table class="table-grid">
            <thead><tr><th>Replikasi</th><th>Bobot w (g/mL)</th><th>Fu</th><th>Area Metanol</th><th>Area Etanol</th><th>Area Isopropanol</th><th>Area n-propanol</th></tr></thead>
            <tbody>
                <?php foreach ($rows_uji as $ru): ?>
                    <tr>
                        <td class="tb"><?php echo html_escape($ru['replikasi'] ?? ''); ?></td>
                        <td class="tr"><?php echo html_escape($ru['bobot_g'] ?? '-'); ?></td><td class="tc"><?php echo html_escape($ru['fu'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($ru['area_metanol'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($ru['area_etanol'] ?? '-'); ?></td>
                        <td class="tr"><?php echo html_escape($ru['area_isopropanol'] ?? '-'); ?></td><td class="tr"><?php echo html_escape($ru['area_bi'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <table class="table-grid" style="margin-top:5px;">
            <tr><td style="width:35%;" class="tb">Rata-rata Kadar Metanol / RPD</td><td><?php echo html_escape($val('kadar_metanol_rata', '-')); ?> % (RPD: <?php echo html_escape($val('rpd_metanol', '-')); ?> %)</td></tr>
            <tr><td class="tb">Rata-rata Kadar Etanol / RPD</td><td><?php echo html_escape($val('kadar_etanol_rata', '-')); ?> % (RPD: <?php echo html_escape($val('rpd_etanol', '-')); ?> %)</td></tr>
            <tr><td class="tb">Rata-rata Kadar Isopropanol / RPD</td><td><?php echo html_escape($val('kadar_isopropanol_rata', '-')); ?> % (RPD: <?php echo html_escape($val('rpd_isopropanol', '-')); ?> %)</td></tr>
            <tr><td class="tb">Ratio Metanol vs Etanol / Isopropanol (Syarat ≤ 5%)</td><td class="tb"><?php echo html_escape($val('ratio_metanol_etanol', '-')); ?> &nbsp;|&nbsp; <?php echo html_escape($val('ratio_metanol_isopropanol', '-')); ?></td></tr>
            <tr><td class="tb">LOD / LOQ</td><td><?php echo html_escape($val('lod_loq_ringkasan', '-')); ?></td></tr>
            <tr><td class="tb">Pustaka Metode / Persyaratan</td><td><?php echo html_escape($val('pustaka_metode', '15/KO/10')); ?> | <?php echo html_escape($val('pustaka_persyaratan', 'PerBPOM No. 25 tahun 2025')); ?></td></tr>
            <tr><td class="tb">Syarat</td><td><?php echo nl2br(html_escape($val('syarat', '-'))); ?></td></tr>
            <tr><td class="tb">Kesimpulan</td><td class="tb" style="font-size:8.5pt;"><?php echo html_escape($val('kesimpulan', $hasil['kesimpulan'] ?? '-')); ?></td></tr>
        </table>

        <table class="ttd-table">
            <tr>
                <td>Mengetahui,<br>Penyelia / Pengawas Mutu<?php if (!empty($ttd_penyelia)): ?><img src="<?php echo html_escape($ttd_penyelia); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Penyelia"><?php else: ?><div style="height:48px;"></div><?php endif; ?><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_penyelia); ?></div><?php if (!empty($nip_penyelia)): ?><div>NIP. <?php echo html_escape($nip_penyelia); ?></div><?php endif; ?></td>
                <td>Bandar Lampung, <?php echo html_escape($tgl_uji); ?><br>Analis Penguji<?php if (!empty($ttd_analis)): ?><img src="<?php echo html_escape($ttd_analis); ?>" style="max-height:48px;max-width:140px;display:block;margin:4px auto;" alt="TTD Analis"><?php else: ?><div style="height:48px;"></div><?php endif; ?><div class="tb" style="text-decoration:underline;"><?php echo html_escape($nama_analis); ?></div><?php if (!empty($nip_analis)): ?><div>NIP. <?php echo html_escape($nip_analis); ?></div><?php endif; ?></td>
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
