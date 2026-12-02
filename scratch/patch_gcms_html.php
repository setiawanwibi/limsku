<?php
$path = 'c:/xampp/htdocs/LIMSKU/application/views/pengujian/proses_sesi.php';
$c = file_get_contents($path);
$eol = strpos($c, "\r\n") !== false ? "\r\n" : "\n";

$pattern = '/([ \t]*)\$existing_rows = !empty\(\$raw_val\) && is_array\(\$raw_val\).*?<\?php endforeach; \?>\s*<\/tbody>/s';

$replacement = <<<'PHP'
$1$existing_rows = !empty($raw_val) && is_array($raw_val)
$1    ? $raw_val
$1    : (isset($fld['default_rows']) ? $fld['default_rows'] : array(array()));

$1// Khusus tabel_gcms: pastikan baris 'Baku Terkoreksi' selalu ada tepat di bawah 'Baku Pembanding'
$1if ($fld_id === 'tabel_gcms' && is_array($existing_rows)) {
$1    $has_baku_terkoreksi = false;
$1    foreach ($existing_rows as $er) {
$1        if (stripos((string)($er['kategori'] ?? ''), 'baku terkoreksi') !== false) {
$1            $has_baku_terkoreksi = true;
$1            break;
$1        }
$1    }
$1    if (!$has_baku_terkoreksi && !empty($existing_rows)) {
$1        $new_gcms_rows = array();
$1        foreach ($existing_rows as $er) {
$1            $new_gcms_rows[] = $er;
$1            if (stripos((string)($er['kategori'] ?? ''), 'baku pembanding') !== false) {
$1                $bt_row = array_fill_keys(array_keys($er), '');
$1                $bt_row['kategori'] = 'Baku Terkoreksi';
$1                $new_gcms_rows[] = $bt_row;
$1            }
$1        }
$1        $existing_rows = $new_gcms_rows;
$1    }
$1}

$1// Khusus tabel_penimbangan (Bobot Jenis OB-KIM-12): pastikan minimal 3 baris W0, W1, W2 selalu ada
$1if ($fld_id === 'tabel_penimbangan' && isset($fld['default_rows']) && count($existing_rows) < count($fld['default_rows'])) {
$1    foreach ($fld['default_rows'] as $def_idx => $def_r) {
$1        if (!isset($existing_rows[$def_idx])) {
$1            $existing_rows[$def_idx] = $def_r;
$1        }
$1    }
$1    ksort($existing_rows);
$1}
                                                                                        }
                                                                                    ?>
                                                                                    <?php
                                                                                        $gcms_vertical_merge_cols = array('faktor_pengenceran', 'konsentrasi', 'waktu_retensi', 'area_quantifier', 'area_qualifier_1', 'area_qualifier_2', 'area_qualifier_3', 'rasio_ion_1', 'rasio_ion_2', 'rasio_ion_3', 'rasio_area_internal');
                                                                                    ?>
                                                                                    <?php foreach ($existing_rows as $r_idx => $row_data): ?>
                                                                                        <?php
                                                                                            $row_kat_str = (string)($row_data['kategori'] ?? ($row_data['nama_zat'] ?? ''));
                                                                                            $is_gcms_tbl = ($fld_id === 'tabel_gcms');
                                                                                            $is_gcms_spike_row = ($is_gcms_tbl && stripos($row_kat_str, 'spiked') !== false);
                                                                                            $is_gcms_spike_top = ($is_gcms_spike_row && stripos($row_kat_str, 'uji') !== false);
                                                                                            $is_gcms_spike_bottom = ($is_gcms_spike_row && stripos($row_kat_str, 'baku') !== false);
                                                                                        ?>
                                                                                        <tr <?php echo $is_gcms_spike_row ? 'data-gcms-spike="1"' : ''; ?> <?php echo $is_gcms_tbl ? 'data-gcms-row="1"' : ''; ?>>
                                                                                            <?php foreach ($fld['columns'] as $col): ?>
                                                                                                <?php
                                                                                                    $c_id = $col['id'];
                                                                                                    if ($is_gcms_spike_bottom && in_array($c_id, $gcms_vertical_merge_cols, true)) {
                                                                                                        continue;
                                                                                                    }
                                                                                                    $c_val = isset($row_data[$c_id]) ? $row_data[$c_id] : '';
                                                                                                    $is_forced_editable_col = in_array($c_id, array('bobot_bersih', 'bobot_zat', 'konsentrasi', 'respon_puncak', 'wadah_zat', 'wadah_sisa', 'kadar_mg', 'kadar_persen', 'faktor_pengenceran', 'rata_rata'), true);
                                                                                                    $c_readonly = !empty($col['readonly']) && !$is_forced_editable_col;
                                                                                                    $is_gcms_bobot_col = ($is_gcms_tbl && in_array($c_id, array('wadah_zat', 'wadah_sisa', 'bobot_bersih'), true));
                                                                                                    $c_type = ($is_identifikasi || $is_gcms_bobot_col) ? 'text' : (isset($col['type']) && $col['type'] === 'date' ? 'date' : 'text');
                                                                                                    $td_rowspan_attr = ($is_gcms_spike_top && in_array($c_id, $gcms_vertical_merge_cols, true)) ? 'rowspan="2" style="vertical-align: middle;"' : '';
                                                                                                ?>
                                                                                                <td data-col-id="<?php echo html_escape($c_id); ?>" <?php echo $td_rowspan_attr; ?>>
                                                                                                    <?php if ($c_readonly && !$is_identifikasi): ?>
                                                                                                        <div class="px-2 py-1 bg-light border rounded text-dark fw-semibold small" style="white-space: normal; word-break: break-word; line-height: 1.35; min-width: 130px;">
                                                                                                            <?php echo html_escape((string)$c_val); ?>
                                                                                                        </div>
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>][<?php echo $r_idx; ?>][<?php echo $c_id; ?>]"
                                                                                                            value="<?php echo html_escape((string)$c_val); ?>"
                                                                                                        >
                                                                                                    <?php else: ?>
                                                                                                        <?php if ($is_gcms_spike_row && $c_id === 'wadah_zat'): ?>
                                                                                                            <div class="input-group input-group-sm">
                                                                                                                <input
                                                                                                                    type="text"
                                                                                                                    class="form-control form-control-sm"
                                                                                                                    name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>][<?php echo $r_idx; ?>][<?php echo $c_id; ?>]"
                                                                                                                    value="<?php echo html_escape((string)$c_val); ?>"
                                                                                                                    placeholder="Isi teks (atau klik 3 Kolom untuk angka)..."
                                                                                                                >
                                                                                                                <button type="button" class="btn btn-outline-secondary btn-toggle-gcms-spike-mode" title="Ubah mode Teks (Merge) / 3 Kolom Angka" style="font-size: 0.7rem; padding: 0 6px;">3 Kolom</button>
                                                                                                            </div>
                                                                                                        <?php else: ?>
                                                                                                            <input
                                                                                                                type="<?php echo $c_type; ?>"
                                                                                                                class="form-control form-control-sm"
                                                                                                                name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>][<?php echo $r_idx; ?>][<?php echo $c_id; ?>]"
                                                                                                                value="<?php echo html_escape((string)$c_val); ?>"
                                                                                                                placeholder="<?php echo ($is_identifikasi || $is_gcms_bobot_col) ? 'Input teks/angka...' : ''; ?>"
                                                                                                            >
                                                                                                        <?php endif; ?>
                                                                                                    <?php endif; ?>
                                                                                                </td>
                                                                                            <?php endforeach; ?>
                                                                                        </tr>
                                                                                    <?php endforeach; ?>
                                                                                </tbody>
PHP;
$replacement = str_replace("\n", $eol, $replacement);
$c2 = preg_replace($pattern, $replacement, $c, 1, $cnt);
echo "cnt=$cnt\n";
if ($cnt === 1) {
    file_put_contents($path, $c2);
    echo "UPDATED proses_sesi.php HTML OK\n";
}
