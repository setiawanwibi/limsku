<?php
$path = 'c:/xampp/htdocs/LIMSKU/application/views/pengujian/cetak_lcp_kckt.php';
$c = file_get_contents($path);
$eol = strpos($c, "\r\n") !== false ? "\r\n" : "\n";

$c = str_replace(
    "<?php if (\$mode_kadar === 'tablet_cemplung'): ?>",
    "<?php if (!\$is_identifikasi && \$mode_kadar === 'tablet_cemplung'): ?>",
    $c,
    $cnt1
);
$c = str_replace(
    "<?php elseif (\$mode_kadar === 'sirup'): ?>",
    "<?php elseif (!\$is_identifikasi && \$mode_kadar === 'sirup'): ?>",
    $c,
    $cnt2
);

$replaceBlock = implode($eol, [
    '                $raw_wz = trim((string)($r[\'wadah_zat\'] ?? \'\'));',
    '                $raw_ws = trim((string)($r[\'wadah_sisa\'] ?? \'\'));',
    '                $raw_bb = trim((string)($r[\'bobot_bersih\'] ?? \'\'));',
    '                $is_num_like = function($s) {',
    '                    if ($s === \'\' || $s === \'-\') return false;',
    '                    return is_numeric(str_replace(\',\', \'.\', $s));',
    '                };',
    '                $is_text_bobot = ($raw_wz !== \'\' && $raw_wz !== \'-\' && !$is_num_like($raw_wz))',
    '                              || ($raw_bb !== \'\' && $raw_bb !== \'-\' && !$is_num_like($raw_bb));',
    '                $is_spike_row = (stripos($kat, \'spike\') !== false);',
    '',
    '                $w_zat = ($raw_wz !== \'\') ? $raw_wz : \'-\';',
    '                $w_sisa = ($raw_ws !== \'\') ? $raw_ws : \'-\';',
    '',
    '                $b_bersih = \'-\';',
    '                if ($raw_bb !== \'\') {',
    '                    $b_bersih = $raw_bb;',
    '                } elseif ($is_num_like($raw_wz) && $is_num_like($raw_ws)) {',
    '                    $b_bersih = (string)((float)str_replace(\',\', \'.\', $raw_wz) - (float)str_replace(\',\', \'.\', $raw_ws));',
    '                }',
    '',
    '                $fp = isset($r[\'faktor_pengenceran\']) && $r[\'faktor_pengenceran\'] !== \'\'',
    '                    ? (is_numeric($r[\'faktor_pengenceran\']) ? (float)$r[\'faktor_pengenceran\'] : $r[\'faktor_pengenceran\'])',
    '                    : \'-\';',
    '                $kons = (isset($r[\'konsentrasi\']) && trim((string)$r[\'konsentrasi\']) !== \'\') ? (string)$r[\'konsentrasi\'] : \'-\';',
    '                $vol = isset($r[\'vol_injeksi\']) && $r[\'vol_injeksi\'] !== \'\' ? $r[\'vol_injeksi\'] : \'20\';',
    '                $rt = isset($r[\'waktu_retensi\']) && $r[\'waktu_retensi\'] !== \'\' ? $r[\'waktu_retensi\'] : \'-\';',
    '                $respon = isset($r[\'respon_puncak\']) && $r[\'respon_puncak\'] !== \'\' ? (string)$r[\'respon_puncak\'] : \'-\';',
    '                $lmbd = isset($r[\'lambda_nm\']) && $r[\'lambda_nm\'] !== \'\' ? $r[\'lambda_nm\'] : ($p[\'panjang_gelombang\'] ?? \'-\');',
    '            ?>',
    '            <tr>',
    '                <td><strong><?php echo html_escape($kat); ?></strong></td>',
    '                <?php if (!$is_identifikasi && $is_uji && $mode_kadar === \'tablet_cemplung\'): ?>',
    '                    <td colspan="3" class="text-center" style="font-size: 7.2pt; background-color: #fbfbfb;">',
    '                        <strong>1 Tablet Utuh</strong> (Direct Dissolution)',
    '                    </td>',
    '                <?php elseif (!$is_identifikasi && $is_uji && $mode_kadar === \'sirup\'): ?>',
    '                    <td colspan="2" class="text-center" style="font-size: 7.2pt; background-color: #fbfbfb;">',
    '                        <?php if (!empty($r[\'wadah_zat\'])): ?>',
    '                            <strong><?php echo html_escape((string)$r[\'wadah_zat\']); ?></strong>',
    '                        <?php else: ?>',
    '                            Volume Pipet (Vu): <strong><?php echo html_escape(!empty($r[\'bobot_bersih\']) ? $r[\'bobot_bersih\'] : ($vol_etiket ?: \'5.0\')); ?> mL</strong>',
    '                        <?php endif; ?>',
    '                    </td>',
    '                    <td class="text-right text-bold"><?php echo html_escape(!empty($r[\'bobot_bersih\']) ? $r[\'bobot_bersih\'] : (!empty($r[\'wadah_zat\']) ? $r[\'wadah_zat\'] : ($vol_etiket ?: \'5.0\'))); ?></td>',
    '                <?php elseif ($is_text_bobot): ?>',
    '                    <?php $merged_text = ($raw_wz !== \'\' && $raw_wz !== \'-\' && !$is_num_like($raw_wz)) ? $raw_wz : $raw_bb; ?>',
    '                    <td colspan="3" class="text-center"><?php echo html_escape($merged_text); ?></td>',
    '                <?php elseif ($is_spike_row && $raw_wz === \'\' && $raw_ws === \'\' && $raw_bb === \'\'): ?>',
    '                    <td colspan="3" class="text-center">-</td>',
    '                <?php else: ?>',
    '                    <td class="text-right"><?php echo html_escape($w_zat); ?></td>',
    '                    <td class="text-right"><?php echo html_escape($w_sisa); ?></td>',
    '                    <td class="text-right text-bold"><?php echo html_escape($b_bersih); ?></td>',
    '                <?php endif; ?>',
    '                <td class="text-center"><?php echo html_escape($fp); ?></td>',
    '                <td class="text-center"><?php echo html_escape($kons); ?></td>',
]);

$pattern = '/[ \t]*\$w_zat = .*?<td class="text-center"><\?php echo html_escape\(\$r\[\'konsentrasi\'\] \?\? \'-\'\); \?><\/td>/s';
$c2 = preg_replace($pattern, $replaceBlock, $c, 1, $cnt3);
echo "cnt1=$cnt1 cnt2=$cnt2 cnt3=$cnt3\n";
if ($cnt3 === 1) {
    file_put_contents($path, $c2);
    echo "UPDATED OK\n";
}
