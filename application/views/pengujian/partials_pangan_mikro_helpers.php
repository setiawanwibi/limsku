<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shared setup & helpers untuk 7 View Cetak LCP Mikrobiologi Pangan
 * (POM-06.02/CFM.01/SOP.01/F.01B.05, .06, .07, .08, .10, .11, .12)
 */

$status_sesi = $sesi['status'] ?? 'Draft';
$p = !empty($hasil['data_hasil']) ? json_decode($hasil['data_hasil'], true) : array();
if (isset($p['parameter_values']) && is_array($p['parameter_values'])) {
    $p = array_merge($p, $p['parameter_values']);
}

$is_checked = function($val) {
    return ($val === true || $val === 'true' || $val === '1' || $val === 1 || $val === 'on' || $val === '☑');
};

$cb = function($checked) use ($is_checked) {
    $ok = is_bool($checked) ? $checked : $is_checked($checked);
    return '<span class="cb-box">' . ($ok ? '&#9745;' : '&#9744;') . '</span>';
};

$resolve_ttd = function($sig) {
    if (empty($sig) || empty($sig['signature_file'])) {
        return '';
    }
    $clean = str_replace(array('../', '..\\'), '', $sig['signature_file']);
    $rel   = (strpos($clean, 'uploads/signatures/') === 0) ? $clean : ('uploads/signatures/' . ltrim($clean, '/\\'));
    $full  = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $rel);
    return (file_exists($full) && is_file($full)) ? base_url($rel) : '';
};

$ttd_penguji_img  = $resolve_ttd($signature_penguji ?? null);
$ttd_penyelia_img = $resolve_ttd($signature_verifier ?? null);
$ttd_approver_img = $resolve_ttd($signature_approver ?? null);

$nama_sampel = $sampel['nama_sampel'] ?? '-';
$kode_sampel = !empty($sampel['kode_sampel']) ? $sampel['kode_sampel']
    : (!empty($sampel['kode_sampel_manual']) ? $sampel['kode_sampel_manual']
    : (!empty($sampel['no']) ? 'NO-' . $sampel['no'] : 'SMP-' . ($sampel['id'] ?? '-')));
$tgl_terima  = !empty($sampel['tanggal_sampling']) ? date('d-m-Y', strtotime($sampel['tanggal_sampling']))
    : (!empty($sampel['created_at']) ? date('d-m-Y', strtotime($sampel['created_at'])) : '-');
$tgl_mulai   = !empty($sesi['waktu_mulai']) ? date('d-m-Y', strtotime($sesi['waktu_mulai'])) : date('d-m-Y');
$nama_penguji = $penguji['nama_lengkap'] ?? ($sesi['nama_penguji'] ?? '-');
$nama_penyelia = $verifier['nama_lengkap'] ?? ($sesi['nama_verifier'] ?? 'Penyelia');
$tgl_selesai = !empty($sesi['waktu_selesai']) ? date('d-m-Y', strtotime($sesi['waktu_selesai'])) : date('d-m-Y');
$tgl_verif   = !empty($sesi['waktu_verifikasi']) ? date('d-m-Y', strtotime($sesi['waktu_verifikasi'])) : '-';

$lokasi_lab  = !empty($p['lokasi_lab']) ? $p['lokasi_lab'] : 'Laboratorium Mikrobiologi Balai Besar POM di Bandar Lampung';
$pustaka_val = !empty($p['pustaka_metode']) ? $p['pustaka_metode']
    : (!empty($p['_meta_pangan']['metode_analisa']) ? $p['_meta_pangan']['metode_analisa']
    : (!empty($hasil['metode_analisa']) ? $hasil['metode_analisa'] : (!empty($hasil['pustaka_acuan']) ? $hasil['pustaka_acuan'] : '-')));

$syarat_raw  = (string)(!empty($p['_meta_pangan']['syarat_batas']) ? $p['_meta_pangan']['syarat_batas']
    : (!empty($hasil['tolerance_limit']) ? $hasil['tolerance_limit'] : ($hasil['persyaratan'] ?? '')));
$reg_raw     = (string)(!empty($p['_meta_pangan']['referensi_regulasi']) ? $p['_meta_pangan']['referensi_regulasi'] : ($hasil['pustaka_acuan'] ?? ''));

$sy_n = $p['syarat_n'] ?? '';
$sy_c = $p['syarat_c'] ?? '';
$sy_m = $p['syarat_m'] ?? '';
$sy_M = $p['syarat_M_besar'] ?? '';
if ($sy_n === '' && preg_match('/\bn\s*=\s*([^;\s]+)/i', $syarat_raw, $mm)) $sy_n = $mm[1];
if ($sy_c === '' && preg_match('/\bc\s*=\s*([^;\s]+)/i', $syarat_raw, $mm)) $sy_c = $mm[1];
if ($sy_m === '' && preg_match('/\bm\s*=\s*([^;]+)/i', $syarat_raw, $mm)) $sy_m = trim($mm[1]);
if ($sy_M === '' && preg_match('/\bM\s*=\s*([^;]+)/', $syarat_raw, $mm)) $sy_M = trim($mm[1]);

$sy_sumber   = $p['syarat_sumber'] ?? ((stripos($reg_raw, 'BPOM') !== false || $reg_raw === '') ? 'Peraturan BPOM' : 'Lainnya');
$sy_bpom_no  = $p['syarat_bpom_no'] ?? '';
$sy_bpom_th  = $p['syarat_bpom_th'] ?? '';
if ($sy_bpom_no === '' && preg_match('/No\.?\s*([0-9]+)/i', $reg_raw, $rm)) $sy_bpom_no = $rm[1];
if ($sy_bpom_th === '' && preg_match('/Tahun\s*([0-9]{4})/i', $reg_raw, $rm)) $sy_bpom_th = $rm[1];
if ($sy_bpom_no === '') $sy_bpom_no = '13';
if ($sy_bpom_th === '') $sy_bpom_th = '2019';
$sy_lain_txt = !empty($p['syarat_lainnya_txt']) ? $p['syarat_lainnya_txt'] : ($sy_sumber === 'Lainnya' ? $reg_raw : '');

$kesimpulan_val = $hasil['kesimpulan'] ?? 'Belum Disimpulkan';

$fmt_tgl = function($v) {
    if (empty($v)) return '';
    $ts = strtotime((string)$v);
    return $ts ? date('d/m/y', $ts) : (string)$v;
};

$render_header_info = function($nama_sampel, $kode_sampel, $tgl_terima, $tgl_mulai, $nama_penguji) {
    ob_start(); ?>
    <table class="info-tbl">
        <colgroup>
            <col style="width: 17%;">
            <col style="width: 31%;">
            <col style="width: 18%;">
            <col style="width: 17%;">
            <col style="width: 17%;">
        </colgroup>
        <tr>
            <td class="b-tl text-bold">Nama Sampel Uji :</td>
            <td class="b-tr text-bold">No. Kode Sampel Uji :</td>
            <td class="b-top b-right text-bold">Tanggal Diterima</td>
            <td class="b-top" colspan="2">: <?php echo html_escape($tgl_terima); ?></td>
        </tr>
        <tr>
            <td class="b-bl" rowspan="2" style="vertical-align: top; padding-top: 2px;" colspan="1"><?php echo html_escape($nama_sampel); ?></td>
            <td class="b-br" rowspan="2" style="vertical-align: top; padding-top: 2px;"><?php echo html_escape($kode_sampel); ?></td>
            <td class="b-right text-bold">Tanggal Mulai Uji</td>
            <td colspan="2">: <?php echo html_escape($tgl_mulai); ?></td>
        </tr>
        <tr>
            <td class="b-br text-bold">Penguji</td>
            <td class="b-bot" colspan="2">: <?php echo html_escape($nama_penguji); ?></td>
        </tr>
    </table>
    <?php
    return ob_get_clean();
};

$render_pustaka_kesimpulan_ttd = function($doc_code, $page_label) use (
    $cb, $pustaka_val, $sy_sumber, $sy_bpom_no, $sy_bpom_th, $sy_lain_txt,
    $sy_n, $sy_c, $sy_m, $sy_M, $kesimpulan_val,
    $ttd_penguji_img, $ttd_penyelia_img, $nama_penguji, $nama_penyelia,
    $status_sesi, $tgl_selesai, $tgl_verif
) {
    $is_ms   = ($kesimpulan_val === 'Memenuhi Syarat (MS)');
    $is_tms  = ($kesimpulan_val === 'Tidak Memenuhi Syarat (TMS)');
    $is_hpst = (stripos($kesimpulan_val, 'HPST') !== false || stripos($kesimpulan_val, 'Seperti Tersebut') !== false);
    $verif_shown = ($status_sesi === 'Approved / Final' || $status_sesi === 'Menunggu Approval');
    ob_start(); ?>
    <table class="grid-tbl" style="margin-top: 4px;">
        <colgroup>
            <col style="width: 44%;">
            <col style="width: 30%;">
            <col style="width: 26%;">
        </colgroup>
        <tr>
            <td rowspan="2" style="vertical-align: top;">
                <strong>Pustaka / Metode Acuan :</strong><br>
                <?php echo html_escape($pustaka_val); ?>
            </td>
            <td style="vertical-align: top;">
                <strong>Syarat :</strong>
                <?php echo $cb($sy_sumber === 'Peraturan BPOM'); ?> Peraturan BPOM No. <?php echo html_escape($sy_bpom_no ?: '...'); ?> Th. <?php echo html_escape($sy_bpom_th ?: '...'); ?>
            </td>
            <td rowspan="2" style="vertical-align: top;">
                n : <?php echo html_escape($sy_n !== '' ? $sy_n : '...'); ?> ;
                c : <?php echo html_escape($sy_c !== '' ? $sy_c : '...'); ?> ;<br>
                m : <?php echo html_escape($sy_m !== '' ? $sy_m : '...'); ?> ;
                M : <?php echo html_escape($sy_M !== '' ? $sy_M : '...'); ?>
            </td>
        </tr>
        <tr>
            <td style="vertical-align: top;">
                <?php echo $cb($sy_sumber === 'Lainnya'); ?> Lainnya : <?php echo html_escape($sy_lain_txt ?: '...'); ?>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="padding: 4px 6px;">
                <strong>Kesimpulan :</strong> &nbsp;
                <span class="<?php echo $is_ms ? 'kesimpulan-aktif' : 'kesimpulan-coret'; ?>">Memenuhi Syarat (MS)</span> /
                <span class="<?php echo $is_tms ? 'kesimpulan-aktif' : 'kesimpulan-coret'; ?>">Tidak Memenuhi Syarat (TMS)</span> /
                <span class="<?php echo $is_hpst ? 'kesimpulan-aktif' : 'kesimpulan-coret'; ?>">Hasil Pengujian Seperti Tersebut (HPST)</span> *)
            </td>
        </tr>
    </table>

    <table class="grid-tbl" style="margin-top: 4px;">
        <colgroup>
            <col style="width: 50%;">
            <col style="width: 50%;">
        </colgroup>
        <tr>
            <td class="text-bold">Tanda tangan penguji :</td>
            <td class="text-bold">Diperiksa Oleh :</td>
        </tr>
        <tr style="height: 44pt;">
            <td class="text-center" style="vertical-align: middle;">
                <?php if (!empty($ttd_penguji_img)): ?>
                    <img src="<?php echo $ttd_penguji_img; ?>" style="max-height: 36px; max-width: 130px; object-fit: contain;" alt="TTD Penguji"><br>
                <?php else: ?>
                    <span style="font-size: 7pt; color: #198754; font-weight: bold;">[ TERCATAT DIGITAL ]</span><br>
                <?php endif; ?>
                <span style="font-size: 7pt; font-weight: bold;"><?php echo html_escape($nama_penguji); ?></span>
            </td>
            <td class="text-center" style="vertical-align: middle;">
                <?php if ($verif_shown): ?>
                    <?php if (!empty($ttd_penyelia_img)): ?>
                        <img src="<?php echo $ttd_penyelia_img; ?>" style="max-height: 36px; max-width: 130px; object-fit: contain;" alt="TTD Penyelia"><br>
                    <?php else: ?>
                        <span style="font-size: 7pt; color: #198754; font-weight: bold;">[ VERIFIED DIGITAL ]</span><br>
                    <?php endif; ?>
                    <span style="font-size: 7pt; font-weight: bold;"><?php echo html_escape($nama_penyelia); ?></span>
                <?php else: ?>
                    <span style="font-size: 7pt; color: #777; font-style: italic;">(Menunggu Verifikasi Penyelia)</span><br>
                    <span style="font-size: 6.8pt; color: #444;">(Nama, TTD)</span>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td>Tanggal : &nbsp;<?php echo html_escape($tgl_selesai); ?></td>
            <td>Tanggal : &nbsp;<?php echo $verif_shown ? html_escape($tgl_verif) : '-'; ?></td>
        </tr>
    </table>

    <table class="no-border-tbl" style="margin-top: 3px;">
        <tr>
            <td style="font-size: 7pt; font-weight: bold;"><?php echo html_escape($doc_code); ?></td>
            <td style="font-size: 7pt; text-align: right;"><?php echo html_escape($page_label); ?></td>
        </tr>
    </table>
    <?php
    return ob_get_clean();
};
