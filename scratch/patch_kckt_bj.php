<?php
$path = 'c:/xampp/htdocs/LIMSKU/application/views/pengujian/cetak_lcp_kckt.php';
$c = file_get_contents($path);
$eol = strpos($c, "\r\n") !== false ? "\r\n" : "\n";

$replace = implode($eol, [
    '        <?php elseif (!$is_identifikasi && $mode_kadar === \'sirup\'): ?>',
    '            <?php $bj_val_cetak = (!empty($p[\'bobot_jenis\']) && (float)str_replace(\',\', \'.\', (string)$p[\'bobot_jenis\']) > 0) ? (float)str_replace(\',\', \'.\', (string)$p[\'bobot_jenis\']) : 1.0; ?>',
    '            <code>Kadar Rata-rata = (Lu / Lb) &times; (Bb / Bu) &times; (Fu / Fb) &times; ((<?php echo $vol_etiket; ?><?php if ($bj_val_cetak != 1.0): ?> &times; <?php echo html_escape($p[\'bobot_jenis\']); ?><?php endif; ?>) / Ke) &times; Kb <?php if (!empty($p[\'faktor_konversi_bm\']) && $p[\'faktor_konversi_bm\'] !== \'1.0\' && $p[\'faktor_konversi_bm\'] !== \'1\'): ?>&times; (<?php echo html_escape($p[\'faktor_konversi_bm\']); ?>) <?php endif; ?>&times; 100%</code><br>',
    '            <div style="font-size: 7.2pt; color: #1e40af; font-weight: 600; margin: 3px 0;">',
    '                Keterangan Rumus Sirup / Suspensi: Pada penetapan kadar sediaan sirup / suspensi / cairan oral, pengujian menggunakan pemipetan/penimbangan sampel uji per takaran saji <?php echo $vol_etiket; ?> mL<?php if ($bj_val_cetak != 1.0): ?> dengan Bobot Jenis (BJ = <?php echo html_escape($p[\'bobot_jenis\']); ?> g/mL)<?php endif; ?> (bagian wadah zat dan wadah sisa digabung).',
    '            </div>',
    '            <span style="font-size: 6.8pt; color: #555;">',
    '                Lu = Respon Puncak Uji | Lb = Respon Puncak Baku | Bb = Bobot Baku (mg) | Bu/Vu = Bobot/Volume Sampel Uji | Fu = FP Uji | Fb = FP Baku | V_etiket = Takaran Saji (<strong><?php echo $vol_etiket; ?> mL</strong>)<?php if ($bj_val_cetak != 1.0): ?> | BJ = <strong><?php echo html_escape($p[\'bobot_jenis\']); ?> g/mL</strong><?php endif; ?> | Ke = Klaim Etiket (<strong><?php echo html_escape($p[\'klaim_etiket\'] ?? \'-\'); ?> mg per <?php echo $vol_etiket; ?> mL</strong>) | Kb = Kadar Baku Terkoreksi (<strong><?php echo html_escape($p[\'baku_kadar_terkoreksi\'] ?? \'-\'); ?>%</strong>)<?php if (!empty($p[\'faktor_konversi_bm\']) && $p[\'faktor_konversi_bm\'] !== \'1.0\' && $p[\'faktor_konversi_bm\'] !== \'1\'): ?> | Faktor Koreksi BM/BR = <strong><?php echo html_escape($p[\'faktor_konversi_bm\']); ?></strong><?php endif; ?> [Metode: Sirup / Suspensi / Cairan Oral]',
    '            </span>',
]);

$pattern = '/(?<=<!-- RUMUS DAN DETAIL PERHITUNGAN -->).*?[ \t]*<\?php elseif \(!\$is_identifikasi && \$mode_kadar === \'sirup\'\): \?>.*?\[Metode: Sirup \/ Cairan Oral\]\s*<\/span>/s';
// Match specifically inside rumus-box:
$pattern = '/[ \t]*<\?php elseif \(!\$is_identifikasi && \$mode_kadar === \'sirup\'\): \?>\s*<code>Kadar Rata-rata = \(Lu \/ Lb\).*?\[Metode: Sirup \/ Cairan Oral\]\s*<\/span>/s';
$c2 = preg_replace($pattern, $replace, $c, 1, $cnt);
echo "cnt=$cnt\n";
if ($cnt === 1) {
    file_put_contents($path, $c2);
    echo "UPDATED cetak_lcp_kckt.php OK\n";
}
