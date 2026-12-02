<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$dh = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (!is_array($dh)) $dh = array();
$kode = strtoupper($hasil['kode_template'] ?? 'KOS-KIM-01');
$isPewarna = ($kode === 'KOS-KIM-02');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LCP KCKT Kosmetik - <?php echo html_escape($kode); ?></title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 10pt; color: #000; margin: 0; padding: 12px; }
        .no-print { text-align: right; margin-bottom: 10px; }
        .btn-print { background: #1e3a8a; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 12px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
        .header-box { display: flex; align-items: center; margin-bottom: 8px; border-bottom: 2px solid #000; padding-bottom: 6px; }
        .header-box .logo { width: 68px; text-align: center; }
        .header-box .logo img { width: 58px; height: auto; }
        .header-box .titles { flex: 1; text-align: center; }
        .header-box h3 { margin: 0; font-size: 12pt; letter-spacing: 0.4px; }
        .header-box p { margin: 2px 0 0; font-size: 9.5pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #000; padding: 3px 5px; font-size: 9pt; vertical-align: top; }
        th { background: #f3f4f6; font-weight: bold; text-align: center; }
        .no-border td { border: none; padding: 2px 4px; }
        .sec-title { font-weight: bold; background: #e5e7eb; padding: 4px 6px; border: 1px solid #000; font-size: 9.5pt; margin-top: 8px; }
        .ttd-grid { width: 100%; margin-top: 16px; border: none; }
        .ttd-grid td { border: none; width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header-box">
        <div class="logo"><img src="<?php echo base_url('assets/img/bpom_logo_excel.png'); ?>" alt="BADAN POM"></div>
        <div class="titles">
            <h3>LAMPIRAN CATATAN PENGUJIAN — KROMATOGRAFI CAIR KINERJA TINGGI</h3>
            <p>Laboratorium Kimia Balai Besar POM di Bandar Lampung (<?php echo html_escape($kode); ?>)</p>
        </div>
        <div style="width:68px;"></div>
    </div>

    <table class="no-border">
        <tr>
            <td style="width:18%;"><b>Nama Sampel</b></td>
            <td style="width:35%;">: <?php echo html_escape($sampel['nama_sampel'] ?? '-'); ?></td>
            <td style="width:18%;"><b>No. Kode Sampel</b></td>
            <td style="width:29%;">: <?php echo html_escape($sampel['kode_sampel_manual'] ?? '-'); ?></td>
        </tr>
        <tr>
            <td><b>No. Bets</b></td>
            <td>: <?php echo html_escape($sampel['no_bets'] ?? '-'); ?></td>
            <td><b>Tanggal Uji</b></td>
            <td>: <?php echo !empty($sesi['tanggal_mulai']) ? date('d M Y', strtotime($sesi['tanggal_mulai'])) : date('d M Y'); ?></td>
        </tr>
        <tr>
            <td><b>Parameter Uji</b></td>
            <td>: <?php echo html_escape($hasil['parameter_uji'] ?? ($isPewarna ? 'Pewarna Simultan Kosmetik' : 'Tabir Surya Simultan Kosmetik')); ?></td>
            <td><b>SOP / Form</b></td>
            <td>: <?php echo html_escape($hasil['sop_number'] ?? 'POM-06.02/CFM.01/SOP.01/F.01A.12'); ?></td>
        </tr>
    </table>

    <div class="sec-title">A. Kondisi Instrumen &amp; Parameter Analisis</div>
    <table>
        <tr>
            <td style="width:22%;"><b>Merk / Tipe Alat</b></td>
            <td style="width:28%;"><?php echo html_escape(($dh['merk_alat'] ?? '-') . ' / ' . ($dh['tipe_seri'] ?? '-')); ?></td>
            <td style="width:20%;"><b>Detektor</b></td>
            <td style="width:30%;"><?php echo html_escape($dh['detektor'] ?? 'PDA'); ?></td>
        </tr>
        <tr>
            <td><b>Pelarut</b></td>
            <td><?php echo html_escape($dh['pelarut'] ?? '-'); ?></td>
            <td><b>Suhu / Kolom</b></td>
            <td><?php echo html_escape(($dh['suhu_opt'] ?? '-') . ' | ' . ($dh['kolom_dimensi'] ?? '-')); ?></td>
        </tr>
        <tr>
            <td><b>Fase Gerak (<?php echo html_escape($dh['tipe_elusi'] ?? '-'); ?>)</b></td>
            <td><?php echo html_escape($dh['fase_gerak_komposisi'] ?? '-'); ?></td>
            <td><b>Laju Aliran / λ Uji</b></td>
            <td><?php echo html_escape(($dh['laju_alir_umum'] ?? '1') . ' mL/menit | ' . ($dh['panjang_gelombang'] ?? '-')); ?></td>
        </tr>
    </table>

    <?php if ($isPewarna): ?>
        <div class="sec-title">B. Baku Pembanding 8 Zat Pewarna Simultan</div>
        <table>
            <thead>
                <tr>
                    <th>Nama Zat</th><th>No. Kontrol</th><th>Kadar</th><th>W+Z (mg)</th><th>W+S (mg)</th><th>Bobot (mg)</th><th>FP</th><th>Kons. (µg/mL)</th><th>RT</th><th>Area</th><th>λ (nm)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($dh['tabel_baku_pewarna'] ?? array()) as $r): ?>
                <tr>
                    <td><?php echo html_escape($r['nama_zat'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['no_kontrol'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['kadar_baku'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['wadah_zat'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['wadah_sisa'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['bobot_bersih'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['faktor_pengenceran'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['konsentrasi'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['rt'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['respon_puncak'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['lambda_nm'] ?? ''); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="sec-title">B. Baku Pembanding &amp; Kurva Kalibrasi</div>
        <table>
            <thead>
                <tr>
                    <th>Nama Zat</th><th>No. Kontrol</th><th>Kb (%)</th><th>SP (%)</th><th>Bobot (mg)</th><th>FP</th><th>Kons. (µg/mL)</th><th>RT</th><th>Area</th><th>λ (nm)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($dh['tabel_baku_tabir_surya'] ?? array()) as $r): ?>
                <tr>
                    <td><?php echo html_escape($r['nama_zat'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['no_kontrol'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['kadar_baku'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['susut_pengeringan'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['bobot_bersih'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['faktor_pengenceran'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['konsentrasi'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['rt'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['respon_puncak'] ?? ''); ?></td>
                    <td><?php echo html_escape($r['lambda_nm'] ?? ''); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p style="font-size:9pt; margin:4px 0;"><b>Regresi Linear:</b> Slope (b) = <?php echo html_escape($dh['regresi_slope'] ?? '-'); ?> | Intercept (a) = <?php echo html_escape($dh['regresi_intercept'] ?? '-'); ?> | r = <?php echo html_escape($dh['regresi_r'] ?? '-'); ?></p>
    <?php endif; ?>

    <div class="sec-title">C. Zat Uji &amp; Hasil Akhir</div>
    <table>
        <thead>
            <tr>
                <th>Bagian</th><th>W+Z (g)</th><th>W+S (g)</th><th>Bobot (g)</th><th>FP</th><th>RT</th><th>Area</th><th>λ (nm)</th>
                <?php if (!$isPewarna): ?><th>Kadar (%)</th><?php else: ?><th>Zat Terdeteksi</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($dh['tabel_zat_uji'] ?? array()) as $r): ?>
            <tr>
                <td><?php echo html_escape($r['replikasi'] ?? ''); ?></td>
                <td><?php echo html_escape($r['wadah_zat'] ?? ''); ?></td>
                <td><?php echo html_escape($r['wadah_sisa'] ?? ''); ?></td>
                <td><?php echo html_escape($r['bobot_bersih'] ?? ''); ?></td>
                <td><?php echo html_escape($r['faktor_pengenceran'] ?? ''); ?></td>
                <td><?php echo html_escape($r['rt'] ?? ''); ?></td>
                <td><?php echo html_escape($r['respon_puncak'] ?? ''); ?></td>
                <td><?php echo html_escape($r['lambda_nm'] ?? ''); ?></td>
                <td><?php echo html_escape($isPewarna ? ($r['zat_terdeteksi'] ?? '-') : ($r['kadar_persen'] ?? '-')); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table>
        <?php if (!$isPewarna): ?>
        <tr>
            <td style="width:25%;"><b>Rata-rata Kadar (%)</b></td>
            <td style="width:25%;"><?php echo html_escape($dh['rata_kadar_sampel'] ?? '-'); ?></td>
            <td style="width:25%;"><b>RPD / 1/2 CV Horwitz</b></td>
            <td style="width:25%;"><?php echo html_escape(($dh['nilai_rpd'] ?? '-') . '% / ' . ($dh['syarat_horwitz'] ?? '-') . '%'); ?></td>
        </tr>
        <?php else: ?>
        <tr>
            <td style="width:25%;"><b>Hasil Identifikasi</b></td>
            <td colspan="3"><?php echo html_escape($dh['hasil_identifikasi'] ?? '-'); ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td><b>Pustaka Metode</b></td>
            <td><?php echo html_escape($dh['pustaka_metode'] ?? '-'); ?></td>
            <td><b>Pustaka Persyaratan</b></td>
            <td><?php echo html_escape($dh['pustaka_persyaratan'] ?? '-'); ?></td>
        </tr>
        <tr>
            <td><b>Syarat</b></td>
            <td colspan="3"><?php echo html_escape($dh['syarat_teks'] ?? '-'); ?></td>
        </tr>
        <tr>
            <td><b>Kesimpulan</b></td>
            <td colspan="3"><b><?php echo html_escape($dh['kesimpulan_akhir'] ?? ($hasil['kesimpulan'] ?? 'Memenuhi Syarat')); ?></b></td>
        </tr>
    </table>

    <table class="ttd-grid">
        <tr>
            <td>
                Penguji,<br><br><br>
                <u><?php echo html_escape($penguji['nama_lengkap'] ?? '-'); ?></u>
            </td>
            <td>
                Diperiksa Penyelia / Verifikator,<br><br><br>
                <u><?php echo html_escape($verifier['nama_lengkap'] ?? '-'); ?></u>
            </td>
        </tr>
    </table>
</body>
</html>
