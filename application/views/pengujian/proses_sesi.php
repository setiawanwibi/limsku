<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
    /* =========================================================
       PROSES SESI PENGUJIAN
       Visual only - tidak mengubah PHP / form logic
    ========================================================= */

    .proses-sesi-page {
        color: #294257;
        font-size: .88rem;
    }

    /* Flash Message */
    .proses-sesi-page .alert {
        border-radius: 9px;
        font-size: .80rem;
        line-height: 1.55;
        border-width: 1px;
    }

    /* Main Header */
    .proses-sesi-header {
        background: #fff;
        border: 1px solid #e0e8ed;
        border-radius: 11px;
        box-shadow: 0 5px 18px rgba(35, 58, 76, .06);
        padding: 18px 20px;
        margin-bottom: 18px;
    }

    .proses-sesi-header-main {
        min-width: 0;
    }

    .proses-sesi-title {
        margin: 0 0 5px;
        color: #294257;
        font-size: 1.05rem;
        font-weight: 700;
        line-height: 1.35;
    }

    .proses-sesi-subtitle {
        margin: 0;
        color: #728594;
        font-size: .76rem;
        line-height: 1.5;
    }

    .proses-sesi-subtitle strong {
        color: #4b6474;
        font-weight: 700;
    }

    .proses-sesi-badges {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 7px;
        flex-wrap: wrap;
    }

    .proses-sesi-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        min-height: 29px;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: .68rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .proses-sesi-badge-kimia {
        background: #e8f1fb;
        border: 1px solid #cfe0f3;
        color: #3974a8;
    }

    .proses-sesi-badge-mikro {
        background: #e8f6ed;
        border: 1px solid #cde8d7;
        color: #3d8158;
    }

    .proses-sesi-badge-form {
        background: #fff6df;
        border: 1px solid #f1dfac;
        color: #936f1c;
    }

    /* Main Form Card */
    .proses-sesi-card {
        background: #fff;
        border: 1px solid #e0e8ed;
        border-radius: 11px;
        box-shadow: 0 5px 18px rgba(35, 58, 76, .06);
        overflow: hidden;
    }

    .proses-sesi-body {
        padding: 20px;
    }

    /* Tabs */
    .proses-sesi-tabs-wrap {
        margin-bottom: 20px;
        overflow-x: auto;
        overflow-y: hidden;
        padding-bottom: 1px;
    }

    .proses-sesi-tabs {
        display: flex;
        flex-wrap: nowrap;
        gap: 4px;
        margin: 0;
        padding: 0;
        border-bottom: 1px solid #e1e8ec;
        min-width: max-content;
    }

    .proses-sesi-tabs .nav-item {
        margin-bottom: -1px;
    }

    .proses-sesi-tabs .nav-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 40px;
        padding: 9px 13px;
        border: 0;
        border-bottom: 2px solid transparent;
        border-radius: 7px 7px 0 0;
        background: transparent;
        color: #728594;
        font-size: .76rem;
        font-weight: 600;
        white-space: nowrap;
        transition: .18s ease;
    }

    .proses-sesi-tabs .nav-link:hover {
        color: #159b98;
        background: #f5fbfa;
    }

    .proses-sesi-tabs .nav-link.active {
        color: #159b98;
        background: #f2faf9;
        border-bottom-color: #159b98;
        font-weight: 700;
    }

    /* Form Test Card */
    .uji-form-card {
        margin-bottom: 18px;
        background: #fff;
        border: 1px solid #e0e8ed;
        border-radius: 9px;
        overflow: hidden;
    }

    .uji-form-header {
        min-height: 54px;
        padding: 12px 16px;
        background: #f8fafb;
        border-bottom: 1px solid #e3eaee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .uji-form-title {
        margin: 0;
        color: #294257;
        font-size: .82rem;
        font-weight: 700;
        line-height: 1.45;
    }

    .uji-form-code {
        color: #159b98;
        font-weight: 700;
    }

    .uji-form-method {
        flex-shrink: 0;
        color: #758895;
        font-size: .70rem;
        font-weight: 500;
        text-align: right;
    }

    .uji-form-method strong {
        color: #607786;
        font-weight: 700;
    }

    .uji-form-body {
        padding: 19px 18px;
    }

    /* Labels & Inputs */
    .proses-sesi-page .form-label {
        margin-bottom: 7px;
        color: #526779;
        font-size: .76rem;
        font-weight: 700;
    }

    .proses-sesi-page .form-control,
    .proses-sesi-page .form-select {
        min-height: 40px;
        padding: 8px 11px;
        border: 1px solid #dce5e9;
        border-radius: 7px;
        background: #fff;
        color: #425b6b;
        font-size: .78rem;
        box-shadow: none;
        transition: .18s ease;
    }

    .proses-sesi-page .form-control::placeholder {
        color: #a1afb8;
    }

    .proses-sesi-page .form-control:focus,
    .proses-sesi-page .form-select:focus {
        border-color: #a7d3d0;
        box-shadow: 0 0 0 3px rgba(21, 155, 152, .08);
        background: #fff;
    }

    .parameter-section {
        margin-bottom: 20px;
    }

    .parameter-section-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 13px;
        color: #526b7a;
        font-size: .74rem;
        font-weight: 700;
    }

    .parameter-section-title i {
        color: #159b98;
        font-size: .88rem;
    }

    /* Empty Schema Alert */
    .template-info-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-bottom: 18px;
        border: 1px solid #dfe8ec;
        border-radius: 8px;
        background: #f8fafb;
        color: #718491;
        font-size: .75rem;
        line-height: 1.6;
    }

    .template-info-alert i {
        flex-shrink: 0;
        margin-top: 1px;
        color: #159b98;
        font-size: .92rem;
    }

    .template-info-alert em {
        font-style: normal;
    }

    /* Conclusion Area */
    .kesimpulan-section {
        margin-top: 5px;
        padding-top: 18px;
        border-top: 1px solid #edf1f3;
    }

    .kesimpulan-title {
        margin: 0 0 14px;
        color: #526b7a;
        font-size: .75rem;
        font-weight: 700;
    }

    .required-mark {
        color: #d9534f;
        font-weight: 700;
    }

    /* Bottom Actions */
    .proses-sesi-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 22px;
        padding-top: 17px;
        border-top: 1px solid #e8eef1;
    }

    .proses-btn {
        min-height: 39px;
        padding: 8px 16px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: .76rem;
        font-weight: 700;
        text-decoration: none;
        transition: .18s ease;
    }

    .proses-btn-cancel {
        border: 1px solid #d7e0e5;
        background: #fff;
        color: #657887;
    }

    .proses-btn-cancel:hover {
        background: #f7f9fa;
        color: #526b7a;
        border-color: #c9d5db;
    }

    .proses-btn-submit {
        border: 1px solid #159b98;
        background: #159b98;
        color: #fff;
        box-shadow: 0 3px 8px rgba(21, 155, 152, .15);
    }

    .proses-btn-submit:hover {
        border-color: #118b88;
        background: #118b88;
        color: #fff;
        transform: translateY(-1px);
    }

    .proses-btn-draft {
        border: 1px solid #0284c7;
        background: #f0f9ff;
        color: #0369a1;
        box-shadow: 0 2px 6px rgba(2, 132, 199, .08);
    }

    .proses-btn-draft:hover {
        border-color: #0369a1;
        background: #e0f2fe;
        color: #0c4a6e;
        transform: translateY(-1px);
    }

    .draft-save-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        color: #64748b;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        padding: 5px 10px;
        border-radius: 6px;
    }

    .draft-save-indicator.saving {
        color: #0284c7;
        border-color: #7dd3fc;
        background: #f0f9ff;
    }

    .draft-save-indicator.saved {
        color: #15803d;
        border-color: #86efac;
        background: #f0fdf4;
    }

    /* Searchable Pickers (Alat & Reagen) */
    .searchable-picker-box {
        background: #ffffff;
        border: 1px solid #dce5e9;
        border-radius: 8px;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .searchable-picker-box:focus-within {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
    }
    .searchable-picker-search {
        position: relative;
        background: #f8fafc;
        border-bottom: 1px solid #edf2f7;
        padding: 6px 10px;
    }
    .searchable-picker-search i.search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.85rem;
        pointer-events: none;
    }
    .searchable-picker-search input.picker-search-input {
        width: 100%;
        padding: 6px 30px 6px 30px;
        font-size: 0.80rem;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .searchable-picker-search input.picker-search-input:focus {
        border-color: #0284c7;
    }
    .searchable-picker-search .btn-clear-picker-search {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: 0;
        color: #94a3b8;
        font-size: 0.95rem;
        padding: 0;
        cursor: pointer;
        display: none;
        line-height: 1;
    }
    .searchable-picker-search .btn-clear-picker-search:hover {
        color: #e11d48;
    }
    .searchable-picker-select {
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        font-size: 0.82rem;
        padding: 6px 8px;
        width: 100%;
        outline: none;
    }
    .searchable-picker-select option {
        padding: 6px 10px;
        border-radius: 4px;
        margin-bottom: 2px;
        line-height: 1.4;
    }
    .searchable-picker-select option:disabled {
        background-color: #f1f5f9 !important;
        color: #94a3b8 !important;
        cursor: not-allowed;
    }
    .searchable-picker-empty {
        padding: 12px;
        text-align: center;
        color: #94a3b8;
        font-size: 0.78rem;
        background: #ffffff;
        display: none;
    }

    /* Info cards for selected Alat & Reagen */
    .info-item-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        margin-top: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .info-item-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 6px;
        font-size: 0.82rem;
    }
    .info-item-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 6px;
        color: #64748b;
        font-size: 0.75rem;
    }
    @media (max-width: 767.98px) {
        .info-item-grid {
            grid-template-columns: 1fr;
        }
        .proses-sesi-header {
            padding: 12px 14px;
        }
        .proses-sesi-header .d-flex.justify-content-between {
            flex-direction: column !important;
            gap: 10px;
        }
        .proses-sesi-badges {
            justify-content: flex-start;
        }
        .proses-sesi-body {
            padding: 14px;
        }
        .uji-form-head {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 6px;
        }
        .uji-form-method {
            text-align: left;
        }
        .proses-sesi-actions {
            flex-direction: column-reverse !important;
            align-items: stretch !important;
            gap: 8px;
        }
        .proses-sesi-actions .btn {
            width: 100%;
        }
    }

    /* Modal & Search Picker Baku Pembanding */
    .baku-picker-group {
        position: relative;
    }
    .baku-picker-btn {
        background: #f0fdf4;
        color: #15803d;
        border-color: #bbf7d0;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .baku-picker-btn:hover {
        background: #dcfce7;
        color: #166534;
        border-color: #86efac;
    }
    .baku-info-badge {
        font-size: 0.72rem;
        padding: 3px 7px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-weight: 600;
    }
    .baku-info-badge-air {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }
    .baku-info-badge-kadar {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .baku-info-badge-loc {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
</style>

<div class="proses-sesi-page">

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('pesan_gagal')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?php echo html_escape($this->session->flashdata('pesan_gagal')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Session Header -->
    <div class="proses-sesi-header">
        <div class="row align-items-center g-3">
            <div class="col-lg">
                <div class="proses-sesi-header-main">
                    <h5 class="proses-sesi-title">
                        <?php echo ($sesi['status'] === 'Ditolak') ? 'Perbaikan &amp; Revisi Hasil Pengujian Sesi' : 'Form Input Hasil Pengujian Sesi'; ?>
                    </h5>

                    <p class="proses-sesi-subtitle">
                        Sampel:
                        <strong><?php echo html_escape($sesi['nama_sampel']); ?></strong>
                        <span class="mx-1">•</span>
                        Kode:
                        <strong>
                            <?php echo html_escape($sesi['kode_sampel_manual'] ?: 'SMP-' . $sesi['sample_id']); ?>
                        </strong>
                    </p>
                </div>
            </div>

            <div class="col-lg-auto">
                <div class="proses-sesi-badges">

                    <span class="proses-sesi-badge <?php echo ($sesi['jenis_pengujian'] === 'Kimia' ? 'proses-sesi-badge-kimia' : 'proses-sesi-badge-mikro'); ?>">
                        <i class="bi <?php echo ($sesi['jenis_pengujian'] === 'Kimia' ? 'bi-flask' : 'bi-virus'); ?>"></i>
                        Sesi: <?php echo html_escape($sesi['jenis_pengujian']); ?>
                    </span>

                    <span class="proses-sesi-badge proses-sesi-badge-form">
                        <i class="bi bi-ui-checks-grid"></i>
                        <?php echo count($hasil_forms); ?> Form Uji
                    </span>

                    <span class="draft-save-indicator" id="headerDraftIndicator" title="Data pengujian otomatis dicadangkan">
                        <i class="bi bi-cloud-check text-primary"></i>
                        <span id="headerDraftText">Tersedia Simpan Sementara</span>
                    </span>

                    <!-- Opsi Ganti Zat Aktif / Form Parameter Uji -->
                    <?php 
                        $first_za = !empty($hasil_forms[0]['nama_zat_aktif']) ? $hasil_forms[0]['nama_zat_aktif'] : '';
                        $url_ganti_pilihan = site_url('pengujian/pilih_form/' . $sesi['sample_id'] . '?jenis=' . urlencode($sesi['jenis_pengujian']) . '&session_id=' . $sesi['id'] . '&zat_aktif=' . urlencode($first_za));
                    ?>

                    <a href="<?php echo $url_ganti_pilihan; ?>" 
                       class="btn btn-sm btn-outline-primary py-1 px-2 d-inline-flex align-items-center gap-1 shadow-sm"
                       style="font-size: 0.72rem; font-weight: 600;"
                       title="Ganti zat aktif atau ubah formulir parameter pengujian untuk sesi ini tanpa kehilangan data yang sudah diisi"
                       onclick="return konfirmasiGantiZatAktif(this.href);">
                        <i class="bi bi-arrow-left-right"></i>
                        Ganti Zat Aktif / Parameter
                    </a>

                </div>
            </div>
        </div>
    </div>

    <!-- Alert Catatan Penolakan Revisi (Clean & Modern Design) -->
    <?php if ($sesi['status'] === 'Ditolak' && !empty($sesi['alasan_penolakan'])): ?>
        <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden" style="background: #fff8f8; border: 1px solid #fecaca !important;">
            <div class="p-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle bg-danger-subtle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px;">
                        <i class="bi bi-exclamation-circle text-danger" style="font-size: 0.88rem;"></i>
                    </div>
                    <div>
                        <strong class="text-danger" style="font-size: 0.88rem;">Catatan Penolakan / Poin Perbaikan:</strong>
                    </div>
                </div>
                <div class="bg-white p-3 rounded-2 border border-danger-subtle text-dark" style="font-size: 0.82rem; line-height: 1.6;">
                    <?php echo nl2br(html_escape($sesi['alasan_penolakan'])); ?>
                </div>
                <div class="text-muted d-flex align-items-center gap-1 mt-2 ps-1" style="font-size: 0.74rem;">
                    <i class="bi bi-info-circle me-1"></i> Harap perbaiki nilai perhitungan, lampiran, atau data uji sesuai dengan catatan di atas sebelum mengirim ulang.
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Form -->
    <div class="proses-sesi-card">
        <div class="proses-sesi-body">

            <form id="formProsesSesi" action="<?php echo site_url('pengujian/proses_sesi/' . $sesi['id']); ?>" method="post" enctype="multipart/form-data" novalidate>

                <input
                    type="hidden"
                    id="limskuCsrfToken"
                    name="<?php echo $this->security->get_csrf_token_name(); ?>"
                    value="<?php echo $this->security->get_csrf_hash(); ?>"
                >
                <input type="hidden" name="aksi_simpan" id="inputAksiSimpan" value="submit">

                <!-- Form Tabs Navigation -->
                <div class="proses-sesi-tabs-wrap">
                    <ul class="nav nav-tabs proses-sesi-tabs" id="formTabs" role="tablist">

                        <?php foreach ($hasil_forms as $idx => $f): ?>
                        <?php
                            $f_param_name = (!empty($f['parameter_uji']) ? $f['parameter_uji'] : (!empty($f['nama_parameter']) ? $f['nama_parameter'] : ($f['nama_metode'] ?? '')));
                            $f_tpl_name   = (!empty($f['nama_template']) ? $f['nama_template'] : ($f['kode_template'] ?? ''));
                            $f_check_text = strtolower($f_param_name . ' ' . $f_tpl_name . ' ' . ($f['nama_metode'] ?? '') . ' ' . ($f['nama_parameter'] ?? '') . ' ' . ($f['metode_analisa'] ?? '') . ' ' . ($f['persyaratan'] ?? '') . ' ' . ($f['kode_template'] ?? '') . ' ' . ($f['kode_metode'] ?? ''));
                            $is_identifikasi = (strpos($f_check_text, 'identifikasi') !== false);
                        ?>

                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link <?php echo ($idx === 0 ? 'active fw-bold' : ''); ?>"
                                    id="tab-btn-<?php echo $f['id']; ?>"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-pane-<?php echo $f['id']; ?>"
                                    type="button"
                                    role="tab"
                                >
                                    <i class="bi bi-file-earmark-text"></i>

                                    Form #<?php echo ($idx + 1); ?>:
                                    <?php echo html_escape($f['nama_template'] ?: 'Pengujian ' . $sesi['jenis_pengujian']); ?>

                                </button>

                            </li>

                        <?php endforeach; ?>

                    </ul>
                </div>

                <!-- Form Tab Panes -->
                <div class="tab-content" id="formTabsContent">

                    <?php foreach ($hasil_forms as $idx => $f): ?>
                        <?php
                            $f_param_name = (!empty($f['parameter_uji']) ? $f['parameter_uji'] : (!empty($f['nama_parameter']) ? $f['nama_parameter'] : ($f['nama_metode'] ?? '')));
                            $f_tpl_name   = (!empty($f['nama_template']) ? $f['nama_template'] : ($f['kode_template'] ?? ''));
                            $f_check_text = strtolower($f_param_name . ' ' . $f_tpl_name . ' ' . ($f['nama_metode'] ?? '') . ' ' . ($f['nama_parameter'] ?? '') . ' ' . ($f['metode_analisa'] ?? '') . ' ' . ($f['persyaratan'] ?? '') . ' ' . ($f['kode_template'] ?? '') . ' ' . ($f['kode_metode'] ?? ''));
                            $is_identifikasi = (strpos($f_check_text, 'identifikasi') !== false);
                        ?>

                        <div
                            class="tab-pane fade <?php echo ($idx === 0 ? 'show active' : ''); ?> form-tab-pane-uji"
                            id="tab-pane-<?php echo $f['id']; ?>"
                            role="tabpanel"
                            data-form-id="<?php echo $f['id']; ?>"
                            data-kode-template="<?php echo html_escape($f['kode_template'] ?: ''); ?>"
                            data-nama-template="<?php echo html_escape($f['nama_template'] ?: ''); ?>"
                            data-syarat="<?php echo html_escape($f['persyaratan'] ?: ''); ?>"
                            data-parameter="<?php echo html_escape($f['parameter_uji'] ?: (!empty($f['nama_parameter']) ? $f['nama_parameter'] : $f['nama_metode'])); ?>"
                            data-is-identifikasi="<?php echo $is_identifikasi ? '1' : '0'; ?>"
                        >

                            <div class="uji-form-card">

                                <!-- Form Header -->
                                <div class="uji-form-header">

                                    <div>
                                        <h6 class="uji-form-title">
                                            <?php echo html_escape($f['nama_template']); ?>

                                            <span class="uji-form-code">
                                                (<?php echo html_escape($f['kode_template']); ?>)
                                            </span>
                                        </h6>
                                    </div>

                                    <div class="uji-form-method">
                                        <div class="d-flex align-items-center justify-content-end gap-2 flex-wrap mb-1">
                                            <span>Parameter: <strong class="text-primary"><?php echo html_escape($f['parameter_uji'] ?: $f['nama_metode']); ?></strong></span>
                                            
                                            <!-- Opsi Ganti Form LCP untuk Parameter Ini -->
                                            <?php if (!empty($daftar_template_bidang)): ?>
                                                <div class="d-inline-flex align-items-center gap-1 ms-2 p-1 bg-white rounded border" style="font-size: 0.72rem;">
                                                    <label for="select_lcp_<?php echo $f['id']; ?>" class="text-secondary fw-semibold mb-0 text-nowrap">
                                                        <i class="bi bi-file-earmark-ruled text-primary me-1"></i>Form LCP:
                                                    </label>
                                                    <select class="form-select form-select-sm py-0 ps-2 pe-4 border-0 bg-transparent fw-bold text-dark select-ganti-lcp-direct" 
                                                            name="forms[<?php echo $f['id']; ?>][template_id]" 
                                                            id="select_lcp_<?php echo $f['id']; ?>" 
                                                            style="font-size: 0.74rem; width: auto; max-width: 250px; cursor: pointer;"
                                                            title="Ganti Formulir LCP untuk parameter ini">
                                                        <?php foreach ($daftar_template_bidang as $tpl_b): ?>
                                                            <option value="<?php echo $tpl_b['id']; ?>" <?php echo ($f['template_id'] == $tpl_b['id']) ? 'selected' : ''; ?>>
                                                                [<?php echo html_escape($tpl_b['kode_template']); ?>] <?php echo html_escape($tpl_b['nama_template']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <?php if (!empty($f['nama_zat_aktif'])): ?>
                                            <span class="d-block small text-muted">
                                                Zat: <?php echo html_escape($f['nama_zat_aktif']); ?>
                                                <?php echo !empty($f['metode_analisa']) ? ' | ' . html_escape($f['metode_analisa']) : ''; ?>
                                                <?php echo !empty($f['persyaratan']) ? ' | Spek: ' . html_escape($f['persyaratan']) : ''; ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                </div>

                                <!-- Form Body -->
                                <div class="uji-form-body">

                                    <!-- Dynamic Form Data & Skema LCP -->
                                    <?php
                                        $schema = !empty($f['skema_form'])
                                            ? json_decode($f['skema_form'], true)
                                            : array();

                                        $data_hasil = !empty($f['data_hasil'])
                                            ? json_decode($f['data_hasil'], true)
                                            : array();

                                        $saved_alat_ids = isset($data_hasil['alat_ids']) && is_array($data_hasil['alat_ids'])
                                            ? $data_hasil['alat_ids']
                                            : array();

                                        $saved_reagen_ids = isset($data_hasil['reagen_ids']) && is_array($data_hasil['reagen_ids'])
                                            ? $data_hasil['reagen_ids']
                                            : array();

                                        $saved_param_values = isset($data_hasil['parameter_values']) && is_array($data_hasil['parameter_values'])
                                            ? $data_hasil['parameter_values']
                                            : $data_hasil;
                                    ?>                                    <!-- Metadata Master Metode Monografi (Terhubung Otomatis) -->
                                    <div class="p-3 mb-4 rounded border" style="background: #f8fafc; border-left: 4px solid #0284c7 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                            <?php
                                                $mp_card = !empty($saved_param_values['_meta_pangan']) && is_array($saved_param_values['_meta_pangan'])
                                                    ? $saved_param_values['_meta_pangan']
                                                    : (!empty($data_hasil['_meta_pangan']) && is_array($data_hasil['_meta_pangan']) ? $data_hasil['_meta_pangan'] : array());
                                                $card_param   = !empty($f['parameter_uji']) ? $f['parameter_uji'] : (!empty($mp_card['parameter_uji']) ? $mp_card['parameter_uji'] : ($f['nama_metode'] ?? '-'));
                                                $card_za_pangan = !empty($mp_card['indeks_katpang']) && $mp_card['indeks_katpang'] !== '-'
                                                    ? trim($mp_card['indeks_katpang'] . (!empty($mp_card['jenis_pangan']) ? ' - ' . $mp_card['jenis_pangan'] : ''))
                                                    : (!empty($mp_card['kategori_pangan']) ? $mp_card['kategori_pangan'] : ($mp_card['parameter_uji'] ?? '-'));
                                                $card_za      = !empty($f['nama_zat_aktif']) ? $f['nama_zat_aktif'] : $card_za_pangan;
                                                $card_ma      = !empty($f['metode_analisa']) ? $f['metode_analisa'] : (!empty($mp_card['metode_analisa']) ? $mp_card['metode_analisa'] : '-');
                                                $card_pustaka = !empty($f['pustaka_acuan']) ? $f['pustaka_acuan'] : (!empty($mp_card['referensi_regulasi']) ? $mp_card['referensi_regulasi'] : '-');
                                                $card_syarat  = !empty($f['persyaratan']) ? $f['persyaratan'] : (!empty($mp_card['syarat_batas']) ? $mp_card['syarat_batas'] : '-');
                                            ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-primary px-2 py-1"><i class="bi bi-link-45deg me-1"></i> Data Master Metode Monografi Terhubung</span>
                                                <strong class="text-dark fs-6"><?php echo html_escape($card_param); ?></strong>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <?php
                                                    $tpl_kode_btn = strtoupper((string)($f['kode_template'] ?? ''));
                                                    $tpl_nama_btn = strtolower((string)($f['nama_template'] ?? ''));
                                                    $is_kckt_tpl_btn = (in_array($tpl_kode_btn, array('OB-KIM-08', 'KIM-08'), true) || strpos($tpl_nama_btn, 'kromatografi cair') !== false || strpos($tpl_nama_btn, 'kckt') !== false || strpos($tpl_nama_btn, 'hplc') !== false);
                                                ?>
                                                <?php if ($is_identifikasi && $is_kckt_tpl_btn): ?>
                                                    <button type="button" class="btn btn-xs btn-success rounded-pill px-2 py-1 btn-ambil-pk-kckt d-inline-flex align-items-center gap-1" style="font-size: 0.72rem; font-weight: 600;" data-form-id="<?php echo $f['id']; ?>" title="Ambil otomatis alat, reagen, baku, kondisi HPLC, & tabel penimbangan dari PK KCKT">
                                                        <i class="bi bi-arrow-down-circle"></i><span>Ambil Data dari PK KCKT</span>
                                                    </button>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-1 btn-open-copy-preparasi d-inline-flex align-items-center gap-1" style="font-size: 0.72rem; font-weight: 500;" data-form-id="<?php echo $f['id']; ?>" data-template-id="<?php echo !empty($f['template_id']) ? $f['template_id'] : 0; ?>" data-template-nama="<?php echo html_escape($f['nama_template'] ?: $card_param); ?>" title="Salin alat, reagen, baku, dan kondisi preparasi dari sampel lain"><i class="bi bi-copy"></i><span>Salin Preparasi</span></button>
                                                <small class="text-muted"><i class="bi bi-qr-code me-1"></i>Kode: <code><?php echo html_escape($f['kode_metode'] ?: '-'); ?></code></small>
                                            </div>
                                        </div>
                                        <div class="row g-2 small text-secondary">
                                            <div class="col-md-3">
                                                <span class="text-muted d-block"><?php echo (!empty($sesi['komoditi']) && strtolower(trim($sesi['komoditi'])) === 'pangan') ? 'Parameter Uji Pangan:' : 'Zat Aktif Monografi:'; ?></span>
                                                <strong class="text-dark"><?php echo html_escape($card_za); ?></strong>
                                            </div>
                                            <div class="col-md-3">
                                                <span class="text-muted d-block">Metode Analisa Acuan:</span>
                                                <strong class="text-dark"><?php echo html_escape($card_ma); ?></strong>
                                            </div>
                                            <div class="col-md-3">
                                                <span class="text-muted d-block">Pustaka Acuan Resmi:</span>
                                                <strong class="text-dark"><?php echo html_escape($card_pustaka); ?></strong>
                                            </div>
                                            <div class="col-md-3">
                                                <span class="text-muted d-block">Persyaratan Mutu:</span>
                                                <strong class="text-danger"><?php echo html_escape($card_syarat); ?></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pilihan Alat & Reagen dengan Live Info Panel Data Terkait -->
                                    <?php $is_alat_wajib_kimia = (stripos((string)($sesi['jenis_pengujian'] ?? ''), 'mikro') === FALSE); ?>
                                    <div class="row g-3 mb-4 p-3 bg-light rounded border">
                                        <div class="col-md-6">
                                            <label for="alat_ids_<?php echo $f['id']; ?>" class="form-label d-flex align-items-center justify-content-between mb-1">
                                                <span><i class="bi bi-tools text-primary me-1"></i> Alat Laboratorium yang Digunakan <?php if ($is_alat_wajib_kimia): ?><span class="text-danger">*</span><?php endif; ?></span>
                                                <small class="<?php echo $is_alat_wajib_kimia ? 'text-danger fw-semibold' : 'text-muted fw-normal'; ?>"><?php echo $is_alat_wajib_kimia ? 'Wajib pilih min. 1 alat' : 'Pilih satu atau lebih'; ?></small>
                                            </label>

                                            <!-- Searchable Container Alat -->
                                            <div class="searchable-picker-box mb-1" id="picker-box-alat-<?php echo $f['id']; ?>">
                                                <div class="searchable-picker-search">
                                                    <i class="bi bi-search search-icon"></i>
                                                    <input type="text" class="picker-search-input input-search-alat" placeholder="Cari nama, kode, atau merk alat..." autocomplete="off">
                                                    <button type="button" class="btn-clear-picker-search" title="Bersihkan pencarian">
                                                        <i class="bi bi-x-circle-fill"></i>
                                                    </button>
                                                </div>

                                                <select id="alat_ids_<?php echo $f['id']; ?>" class="form-select searchable-picker-select select-alat-instrument" name="forms[<?php echo $f['id']; ?>][alat_ids][]" multiple size="4" data-target-info="#info-alat-<?php echo $f['id']; ?>" <?php echo $is_alat_wajib_kimia ? 'required data-wajib-label="Alat Laboratorium yang Digunakan"' : ''; ?>>
                                                    <?php if (!empty($daftar_alat)): ?>
                                                        <?php foreach ($daftar_alat as $alat): ?>
                                                            <option value="<?php echo $alat['id']; ?>" <?php echo in_array($alat['id'], $saved_alat_ids) ? 'selected' : ''; ?>
                                                                data-kode="<?php echo html_escape($alat['kode_barang']); ?>"
                                                                data-nama="<?php echo html_escape($alat['nama_barang']); ?>"
                                                                data-merk="<?php echo html_escape($alat['merk_tipe'] ?: '-'); ?>"
                                                                data-software="<?php echo html_escape($alat['perangkat_lunak'] ?: '-'); ?>"
                                                                data-detektor="<?php echo html_escape($alat['detektor'] ?: '-'); ?>"
                                                                data-ruangan="<?php echo html_escape($alat['nama_ruangan'] ?: '-'); ?>"
                                                                data-kondisi="<?php echo html_escape($alat['kondisi_adm'] ?: '-'); ?>">
                                                                [<?php echo html_escape($alat['kode_barang']); ?>] <?php echo html_escape($alat['nama_barang']); ?> <?php echo !empty($alat['merk_tipe']) ? '(' . html_escape($alat['merk_tipe']) . ')' : ''; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <option disabled>Belum ada data alat aktif</option>
                                                    <?php endif; ?>
                                                </select>
                                                <div class="searchable-picker-empty picker-empty-alat">
                                                    <i class="bi bi-search me-1"></i> Tidak ada alat yang cocok dengan pencarian
                                                </div>
                                            </div>
                                            <small class="text-muted d-block mt-1"><i class="bi bi-cursor me-1"></i>Klik pada item untuk memilih atau membatalkan pilihan.</small>

                                            <!-- Container Detail Alat Terpilih -->
                                            <div id="info-alat-<?php echo $f['id']; ?>" class="mt-2 info-detail-container"></div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label d-flex align-items-center justify-content-between mb-1">
                                                <span><i class="bi bi-droplet-half text-info me-1"></i> Reagen yang Digunakan</span>
                                                <small class="text-muted fw-normal">Pilih satu atau lebih</small>
                                            </label>

                                            <!-- Searchable Container Reagen -->
                                            <div class="searchable-picker-box mb-1" id="picker-box-reagen-<?php echo $f['id']; ?>">
                                                <div class="searchable-picker-search">
                                                    <i class="bi bi-search search-icon"></i>
                                                    <input type="text" class="picker-search-input input-search-reagen" placeholder="Cari nama reagen, kode, katalog, merk..." autocomplete="off">
                                                    <button type="button" class="btn-clear-picker-search" title="Bersihkan pencarian">
                                                        <i class="bi bi-x-circle-fill"></i>
                                                    </button>
                                                </div>

                                                <select class="form-select searchable-picker-select select-reagen-material" name="forms[<?php echo $f['id']; ?>][reagen_ids][]" multiple size="4" data-target-info="#info-reagen-<?php echo $f['id']; ?>">
                                                    <?php if (!empty($daftar_reagen)): ?>
                                                        <?php foreach ($daftar_reagen as $rg): ?>
                                                            <?php
                                                            // Cek apakah stok kosong (0, null, atau berawalan 0)
                                                            $stok_raw = !empty($rg['stok']) ? trim($rg['stok']) : '0';
                                                            $is_stok_kosong = ($stok_raw === '' || $stok_raw === '0' || preg_match('/^0(\.0+)?(\s+.*)?$/i', $stok_raw));

                                                            // Cek apakah expired date sudah lewat
                                                            $is_expired = false;
                                                            if (!empty($rg['expired_date']) && $rg['expired_date'] !== '0000-00-00') {
                                                                $is_expired = (strtotime($rg['expired_date']) < strtotime('today'));
                                                            }

                                                            // Tetap dapat dipilih oleh penguji (fleksibel ketersediaan di lab)
                                                            $status_keterangan = '';
                                                            if ($is_expired && $is_stok_kosong) {
                                                                $status_keterangan = ' [Kedaluwarsa & Stok Gudang Kosong]';
                                                            } elseif ($is_expired) {
                                                                $status_keterangan = ' [Kedaluwarsa - ' . date('d/m/Y', strtotime($rg['expired_date'])) . ']';
                                                            } elseif ($is_stok_kosong) {
                                                                $status_keterangan = ' [Stok Gudang Kosong]';
                                                            }
                                                            $nama_tampil = !empty($rg['nama_barang']) ? $rg['nama_barang'] : $rg['nama_reagen'];
                                                            ?>
                                                            <option value="<?php echo $rg['id']; ?>" 
                                                                <?php echo in_array($rg['id'], $saved_reagen_ids) ? 'selected' : ''; ?>
                                                                data-kode="<?php echo html_escape($rg['kode_barang'] ?: '-'); ?>"
                                                                data-katalog="<?php echo html_escape($rg['katalog'] ?: '-'); ?>"
                                                                data-nama="<?php echo html_escape($nama_tampil); ?>"
                                                                data-merk="<?php echo html_escape($rg['merk'] ?: '-'); ?>"
                                                                data-stok="<?php echo html_escape($rg['stok'] ?: '-'); ?>"
                                                                data-jenis="<?php echo html_escape($rg['jenis_barang'] ?: '-'); ?>"
                                                                data-exp="<?php echo html_escape($rg['expired_date'] ?: '-'); ?>"
                                                                data-is-expired="<?php echo $is_expired ? '1' : '0'; ?>"
                                                                data-is-empty-stock="<?php echo $is_stok_kosong ? '1' : '0'; ?>">
                                                                <?php echo html_escape($nama_tampil); ?> <?php echo !empty($rg['merk']) ? '(' . html_escape($rg['merk']) . ')' : ''; ?> <?php echo !empty($rg['kemasan']) ? '[' . html_escape($rg['kemasan']) . ']' : ''; ?><?php echo $status_keterangan; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <option disabled>Belum ada data reagen aktif</option>
                                                    <?php endif; ?>
                                                </select>
                                                <div class="searchable-picker-empty picker-empty-reagen">
                                                    <i class="bi bi-search me-1"></i> Tidak ada reagen yang cocok dengan pencarian
                                                </div>
                                            </div>
                                            <small class="text-muted d-block mt-1">
                                                <i class="bi bi-cursor me-1"></i>Klik pada item untuk memilih atau membatalkan pilihan.
                                                <span class="text-secondary d-inline-block ms-1">
                                                    <i class="bi bi-info-circle me-1"></i>Reagen tetap dapat dipilih jika persediaan fisik di lab masih tersedia.
                                                </span>
                                            </small>

                                            <!-- Container Detail Reagen Terpilih -->
                                            <div id="info-reagen-<?php echo $f['id']; ?>" class="mt-2 info-detail-container"></div>
                                        </div>
                                    </div>

                                    <!-- Dynamic Form Parameter Fields -->
                                    <?php if (!empty($schema) && is_array($schema)): ?>

                                        <?php if (isset($schema['sections']) && is_array($schema['sections'])): ?>

                                            <!-- Render Skema Terstruktur Berseksi (LCP Resmi Spesifikasi) -->
                                            <?php
                                                $form_has_bobot_table = false;
                                                foreach ($schema['sections'] as $chk_sec) {
                                                    if (!empty($chk_sec['fields']) && is_array($chk_sec['fields'])) {
                                                        foreach ($chk_sec['fields'] as $chk_fld) {
                                                            if (in_array($chk_fld['id'] ?? '', array('tabel_hplc', 'tabel_preparasi'), true)) {
                                                                $form_has_bobot_table = true;
                                                                break 2;
                                                            }
                                                        }
                                                    }
                                                }
                                            ?>
                                            <?php foreach ($schema['sections'] as $sec): ?>
                                                <?php
                                                    $sec_id = $sec['id'] ?? '';
                                                    $is_kadar_sec = in_array($sec_id, array('perhitungan_kadar_hplc', 'perhitungan_kadar_dan_presisi', 'perhitungan_kadar', 'perhitungan_kadar_spektro'), true);

                                                    // Field kadar yang wajib disembunyikan pada LCP Identifikasi (Poin 1 & 3)
                                                    $kadar_exclusive_flds = array(
                                                        'metode_perhitungan_kadar', 'volume_takaran_etiket', 'bobot_rata_tablet',
                                                        'bobot_rata_rata_tablet', 'klaim_etiket', 'faktor_konversi_bm', 'bobot_jenis',
                                                        'kadar_baku_persen',
                                                        'internal_kadar', 'internal_sp', 'internal_kadar_terkoreksi',
                                                        'kadar_uji_1', 'kadar_uji_2', 'kadar_rata_rata_persen', 'kadar_rata_rata_mg',
                                                        'kadar_replikasi_1', 'kadar_replikasi_2', 'kadar_rata_persen',
                                                        'kadar_rata_mg', 'rpd_hitung', 'nilai_rpd', 'rpd',
                                                        'syarat_rpd_horwitz', 'syarat_horwitz', 'ketidakpastian_teks', 'decision_rule',
                                                        'kadar_hasil_persen', 'kadar_hasil_mg'
                                                    );

                                                    // Jika Identifikasi dan seluruh field dalam seksi ini adalah field kadar, skip seksi seutuhnya
                                                    if ($is_identifikasi && !empty($sec['fields']) && is_array($sec['fields'])) {
                                                        $rem_flds = 0;
                                                        foreach ($sec['fields'] as $cf) {
                                                            if (!in_array($cf['id'] ?? '', $kadar_exclusive_flds, true)) {
                                                                $rem_flds++;
                                                            }
                                                        }
                                                        if ($rem_flds === 0) {
                                                            continue;
                                                        }
                                                    }

                                                    $is_stage_sec = in_array($sec_id, array('tahap_2', 'data_tahap_s2', 'data_tahap_s3', 'tabel_spiked_sample_pangan'));
                                                    $stage_trigger_key = ($sec_id === 'tahap_2') ? 'lakukan_tahap2' : (($sec_id === 'data_tahap_s2') ? 'lakukan_tahap_s2' : (($sec_id === 'tabel_spiked_sample_pangan') ? 'gunakan_spike' : 'lakukan_tahap_s3'));
                                                    $stage_active = isset($saved_param_values[$stage_trigger_key]) ? ($saved_param_values[$stage_trigger_key] === 'Ya') : (isset($data_hasil[$stage_trigger_key]) ? ($data_hasil[$stage_trigger_key] === 'Ya') : false);

                                                    $sec_title = isset($sec['title']) ? $sec['title'] : 'Bagian Form';
                                                    $sec_desc  = isset($sec['description']) ? $sec['description'] : '';

                                                    // Poin 1 & 3: Sesuaikan judul & keterangan seksi hasil pengujian Identifikasi
                                                    if ($is_identifikasi && $is_kadar_sec) {
                                                        $sec_title = 'Hasil Pengujian & Pustaka Acuan (Identifikasi)';
                                                        $sec_desc  = 'Catatan hasil pengamatan uji identifikasi kualitatif dan verifikasi kesesuaian terhadap pustaka acuan resmi.';
                                                    }

                                                    // Inject Fase Gerak Table & Parameter KCKT pada LCP Disolusi (OB-KIM-06 / OB-KIM-14)
                                                    if ($sec_id === 'info_baku_dan_analisis' && !empty($sec['fields']) && is_array($sec['fields'])) {
                                                        $existing_dis_ids = array();
                                                        foreach ($sec['fields'] as $df) {
                                                            if (!empty($df['id'])) $existing_dis_ids[] = $df['id'];
                                                        }
                                                        $extra_dis_fields = array(
                                                            array('id' => 'kolom_dimensi', 'label' => 'Kolom KCKT (Ukuran partikel µm, mm x cm, material)', 'type' => 'text', 'placeholder' => 'Contoh: C18 5 µm (4.6 mm x 25 cm)'),
                                                            array('id' => 'tipe_elusi', 'label' => 'Tipe Fase Gerak', 'type' => 'select', 'options' => array('Isokratik', 'Gradient'), 'default' => 'Isokratik'),
                                                            array('id' => 'fase_gerak_isokratik', 'label' => 'Fase Gerak Isokratik / Fase Gerak', 'type' => 'text', 'placeholder' => 'Contoh: Metanol : Dapar Fosfat pH 6.8 (60 : 40)'),
                                                            array('id' => 'tabel_gradient', 'label' => 'Tabel Program Fase Gerak (seperti pada Identifikasi / KCKT)', 'type' => 'table', 'columns' => array(
                                                                array('id' => 'waktu_menit', 'label' => 'Waktu (menit)', 'type' => 'number', 'step' => 'any'),
                                                                array('id' => 'fase_a', 'label' => 'Fase Gerak A (%)', 'type' => 'number', 'step' => 'any'),
                                                                array('id' => 'fase_b', 'label' => 'Fase Gerak B (%)', 'type' => 'number', 'step' => 'any'),
                                                                array('id' => 'fase_c', 'label' => 'Fase Gerak C (%)', 'type' => 'number', 'step' => 'any'),
                                                                array('id' => 'laju_alir', 'label' => 'Laju Alir (mL/menit)', 'type' => 'number', 'step' => 'any')
                                                            ), 'default_rows' => array(
                                                                array('waktu_menit' => '0', 'fase_a' => '', 'fase_b' => '', 'fase_c' => '', 'laju_alir' => '1.0'),
                                                                array('waktu_menit' => '5', 'fase_a' => '', 'fase_b' => '', 'fase_c' => '', 'laju_alir' => '1.0'),
                                                                array('waktu_menit' => '15', 'fase_a' => '', 'fase_b' => '', 'fase_c' => '', 'laju_alir' => '1.0'),
                                                                array('waktu_menit' => '20', 'fase_a' => '', 'fase_b' => '', 'fase_c' => '', 'laju_alir' => '1.0')
                                                            )),
                                                            array('id' => 'laju_alir', 'label' => 'Laju Alir (mL/menit)', 'type' => 'number', 'step' => 'any', 'placeholder' => 'Contoh: 1.0'),
                                                            array('id' => 'pelarut_blanko', 'label' => 'Pelarut / Blanko', 'type' => 'text', 'placeholder' => 'Contoh: Media Disolusi / Fase Gerak'),
                                                            array('id' => 'kondisi_analisis', 'label' => 'Kondisi Analisis', 'type' => 'select', 'options' => array('Sesuai prosedur', 'Adjusment'), 'default' => 'Sesuai prosedur'),
                                                            array('id' => 'kondisi_adjusment', 'label' => 'Kondisi Adjusment (jika ada)', 'type' => 'text'),
                                                            array('id' => 'kromatogram_uks', 'label' => 'Kromatogram UKS', 'type' => 'select', 'options' => array('Terlampir', 'Tidak Diperlukan'), 'default' => 'Terlampir'),
                                                            array('id' => 'kromatogram_pelarut', 'label' => 'Kromatogram Pelarut', 'type' => 'select', 'options' => array('Terlampir', 'Tidak Diperlukan'), 'default' => 'Terlampir'),
                                                            array('id' => 'kromatogram_baku_bracket', 'label' => 'Kromatogram Baku Bracket', 'type' => 'select', 'options' => array('Terlampir', 'Tidak Diperlukan'), 'default' => 'Terlampir')
                                                        );
                                                        foreach ($extra_dis_fields as $edf) {
                                                            if (!in_array($edf['id'], $existing_dis_ids, true)) {
                                                                $sec['fields'][] = $edf;
                                                            }
                                                        }
                                                    }
                                                ?>
                                                <div class="parameter-section mb-4" id="sec_<?php echo $f['id']; ?>_<?php echo html_escape($sec_id); ?>" data-section-id="<?php echo html_escape($sec_id); ?>">
                                                    <div class="parameter-section-title">
                                                        <i class="bi bi-folder2-open me-1"></i>
                                                        <?php echo html_escape($sec_title); ?>
                                                    </div>

                                                    <?php if (!empty($sec_desc)): ?>
                                                        <p class="text-muted small mb-3 <?php echo ($is_kadar_sec && !$is_identifikasi) ? 'sec-desc-perhitungan-kadar' : ''; ?>"><?php echo html_escape($sec_desc); ?></p>
                                                    <?php endif; ?>

                                                    <?php if (isset($sec['type']) && $sec['type'] === 'reference_guide' && !empty($sec['items'])): ?>
                                                        <!-- Tampilan Pedoman Acuan Visual (Read-Only Guide) -->
                                                        <div class="table-responsive bg-white rounded border p-2 mb-2">
                                                            <table class="table table-sm table-bordered align-middle mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th style="width: 28%;">Mikroba Target</th>
                                                                        <th>Media &amp; Kriteria Pengamatan Karakteristik Koloni</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach ($sec['items'] as $ref): ?>
                                                                        <tr>
                                                                            <td class="fw-semibold text-primary">
                                                                                <em><?php echo html_escape($ref['mikroba']); ?></em>
                                                                            </td>
                                                                            <td>
                                                                                <ul class="list-unstyled mb-0 small">
                                                                                    <?php foreach ($ref['kriteria'] as $med => $krit): ?>
                                                                                        <li><span class="badge bg-secondary me-1"><?php echo html_escape($med); ?></span> <?php echo html_escape($krit); ?></li>
                                                                                    <?php endforeach; ?>
                                                                                </ul>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    <?php elseif (!empty($sec['fields']) && is_array($sec['fields'])): ?>
                                                        <div class="row g-3">
                                                            <?php foreach ($sec['fields'] as $fld): ?>
                                                                <?php
                                                                    $fld_id = isset($fld['id']) ? $fld['id'] : '';
                                                                    // Poin 1 & 3: Skip field kadar sediaan, bobot rata-rata, klaim, faktor koreksi BM, kadar baku internal untuk Identifikasi
                                                                    $kadar_exclusive_flds = array(
                                                                        'metode_perhitungan_kadar', 'volume_takaran_etiket', 'bobot_rata_tablet',
                                                                        'bobot_rata_rata_tablet', 'klaim_etiket', 'faktor_konversi_bm', 'bobot_jenis',
                                                                        'internal_kadar', 'internal_sp', 'internal_kadar_terkoreksi',
                                                                        'kadar_replikasi_1', 'kadar_replikasi_2', 'kadar_rata_persen',
                                                                        'kadar_rata_mg', 'rpd', 'syarat_horwitz'
                                                                    );
                                                                    if ($is_identifikasi && in_array($fld_id, $kadar_exclusive_flds, true)) {
                                                                        continue;
                                                                    }
                                                                ?>
                                                                <?php
                                                                    $fld_id = isset($fld['id']) ? $fld['id'] : '';
                                                                    if (empty($fld_id) || $fld_id === 'tolerance_limit' || stripos($fld_id, 'kesimpulan') !== false) continue;

                                                                    $fld_label = isset($fld['label']) ? $fld['label'] : ucwords(str_replace('_', ' ', $fld_id));
                                                                    $fld_type = isset($fld['type']) ? $fld['type'] : 'text';
                                                                    $fld_req = !empty($fld['required']) ? 'required' : '';
                                                                    $fld_ph = isset($fld['placeholder']) ? $fld['placeholder'] : 'Input ' . $fld_label;
                                                                    $fld_unit = isset($fld['unit']) ? ' (' . $fld['unit'] . ')' : '';

                                                                    $raw_val = isset($saved_param_values[$fld_id])
                                                                        ? $saved_param_values[$fld_id]
                                                                        : (isset($data_hasil[$fld_id]) ? $data_hasil[$fld_id] : (isset($fld['default']) ? $fld['default'] : ''));

                                                                    // Integrasi Otomatis Master Metode: Pustaka Acuan & Syarat Spesifikasi
                                                                    if ($fld_id === 'pustaka_metode' || $fld_id === 'pustaka_acuan') {
                                                                        $meta_pangan_ma = !empty($saved_param_values['_meta_pangan']['metode_analisa'])
                                                                            ? $saved_param_values['_meta_pangan']['metode_analisa']
                                                                            : (!empty($data_hasil['_meta_pangan']['metode_analisa']) ? $data_hasil['_meta_pangan']['metode_analisa'] : '');
                                                                        $sumber_pustaka = !empty($meta_pangan_ma) ? $meta_pangan_ma : (!empty($f['metode_analisa']) ? $f['metode_analisa'] : (!empty($f['pustaka_acuan']) ? $f['pustaka_acuan'] : ''));
                                                                        if (empty($sumber_pustaka) && strtolower($sesi['komoditi'] ?? '') === 'pangan' && !empty($f['template_id'])) {
                                                                            $CI =& get_instance();
                                                                            $row_pangan_tpl = $CI->db->select('metode_analisa')
                                                                                ->where('template_id', (int)$f['template_id'])
                                                                                ->where("metode_analisa IS NOT NULL AND TRIM(metode_analisa) != ''", NULL, FALSE)
                                                                                ->limit(1)
                                                                                ->get('master_metode_pangan_olahan')
                                                                                ->row_array();
                                                                            if ($row_pangan_tpl && !empty($row_pangan_tpl['metode_analisa'])) {
                                                                                $sumber_pustaka = $row_pangan_tpl['metode_analisa'];
                                                                            }
                                                                        }
                                                                        if (!empty($sumber_pustaka) && strpos($sumber_pustaka, ';') !== false) {
                                                                            $opsi_pustaka = array_values(array_filter(array_map('trim', explode(';', $sumber_pustaka))));
                                                                            if (count($opsi_pustaka) > 1) {
                                                                                $fld_type = 'select';
                                                                                $fld['options'] = $opsi_pustaka;
                                                                                if (!in_array((string)$raw_val, $opsi_pustaka, true)) {
                                                                                    $raw_val = '';
                                                                                }
                                                                            }
                                                                        } elseif (!empty($sumber_pustaka) && ($raw_val === '' || $raw_val === null || (!empty($meta_pangan_ma) && isset($fld['default']) && $raw_val === $fld['default']))) {
                                                                            $raw_val = $sumber_pustaka;
                                                                        }
                                                                    }
                                                                    if ($fld_id === 'pustaka_metode' && !empty($meta_pangan_ma)) {
                                                                        echo '<input type="hidden" name="forms[' . (int)$f['id'] . '][hasil][_meta_pangan][metode_analisa]" value="' . html_escape($meta_pangan_ma) . '">';
                                                                    }
                                                                    if (($raw_val === '' || $raw_val === null)) {
                                                                        if (($fld_id === 'pustaka_metode' || $fld_id === 'pustaka_acuan') && !empty($f['pustaka_acuan'])) {
                                                                            $raw_val = $f['pustaka_acuan'];
                                                                        } elseif (in_array($fld_id, array('syarat', 'persyaratan', 'syarat_kadar', 'syarat_mutu'), true)) {
                                                                            $sumber_syarat = !empty($saved_param_values['syarat'])
                                                                                ? $saved_param_values['syarat']
                                                                                : (!empty($saved_param_values['persyaratan'])
                                                                                    ? $saved_param_values['persyaratan']
                                                                                    : (!empty($f['persyaratan']) ? $f['persyaratan'] : (($card_syarat !== '-' && $card_syarat !== '') ? $card_syarat : '')));
                                                                            if ($sumber_syarat !== '') {
                                                                                $raw_val = $sumber_syarat;
                                                                            }
                                                                        }
                                                                    }

                                                                    // Auto-detection metode perhitungan kadar berdasarkan bentuk sediaan jika belum tersimpan
                                                                    if ($fld_id === 'metode_perhitungan_kadar' && empty($raw_val)) {
                                                                        $str_sediaan = strtolower(($f['bentuk_sediaan'] ?? '') . ' ' . ($f['jenis_sediaan'] ?? '') . ' ' . ($f['nama_metode'] ?? '') . ' ' . ($sesi['nama_sampel'] ?? ''));
                                                                        if (strpos($str_sediaan, 'sirup') !== false || strpos($str_sediaan, 'suspensi') !== false || strpos($str_sediaan, 'drops') !== false || strpos($str_sediaan, 'cair') !== false || strpos($str_sediaan, 'larutan') !== false || strpos($str_sediaan, 'eliksir') !== false) {
                                                                            $raw_val = 'Sirup / Suspensi / Cairan Oral (Volume mL)';
                                                                        } elseif (strpos($str_sediaan, 'effervescent') !== false || strpos($str_sediaan, 'cemplung') !== false) {
                                                                            $raw_val = 'Tablet Cemplung (Direct Dissolution / Effervescent)';
                                                                        } else {
                                                                            $raw_val = 'Tablet / Kapsul BR (Metode 20 Tablet Digerus)';
                                                                        }
                                                                    }

                                                                    $val_text = is_array($raw_val) ? json_encode($raw_val, JSON_UNESCAPED_UNICODE) : (string)$raw_val;

                                                                    $is_stage_control = in_array($fld_id, array('lakukan_tahap2', 'lakukan_tahap_s2', 'lakukan_tahap_s3', 'gunakan_spike'));
                                                                    $is_cond_item = ($is_stage_sec && !$is_stage_control);
                                                                    $cond_class = $is_cond_item ? 'tahap-conditional-item' : '';
                                                                    $cond_style = ($is_cond_item && !$stage_active) ? 'display: none;' : '';
                                                                ?>

                                                                <?php if ($fld_type === 'table'): ?>
                                                                    <?php
                                                                        if ($fld_id === 'tabel_hplc' && !empty($fld['columns']) && is_array($fld['columns'])) {
                                                                            $norm_cols = array();
                                                                            $has_rumus_fp_col = false;
                                                                            foreach ($fld['columns'] as $chk_c) {
                                                                                if (($chk_c['id'] ?? '') === 'rumus_faktor_pengenceran') {
                                                                                    $has_rumus_fp_col = true;
                                                                                    break;
                                                                                }
                                                                            }
                                                                            foreach ($fld['columns'] as $orig_c) {
                                                                                if (isset($orig_c['label']) && stripos($orig_c['label'], '(g)') !== false) {
                                                                                    $orig_c['label'] = str_ireplace('(g)', '(mL)', $orig_c['label']);
                                                                                }
                                                                                if (($orig_c['id'] ?? '') === 'faktor_pengenceran') {
                                                                                    $orig_c['type'] = 'text';
                                                                                }
                                                                                $norm_cols[] = $orig_c;
                                                                                if (($orig_c['id'] ?? '') === 'faktor_pengenceran' && !$has_rumus_fp_col) {
                                                                                    $norm_cols[] = array(
                                                                                        'id'          => 'rumus_faktor_pengenceran',
                                                                                        'label'       => 'Rumus Faktor Pengenceran',
                                                                                        'type'        => 'text',
                                                                                        'placeholder' => 'Contoh: 100/5 atau (50/5)*(25/5)'
                                                                                    );
                                                                                }
                                                                            }
                                                                            $fld['columns'] = $norm_cols;
                                                                        }
                                                                    ?>
                                                                    <!-- Subtabel Pengamatan (Matriks Bertahap) -->
                                                                    <div class="col-12 <?php echo $cond_class; ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <label class="form-label fw-semibold"><?php echo html_escape($fld_label); ?></label>
                                                                        <div class="table-responsive bg-white rounded border">
                                                                            <table class="table table-sm table-bordered align-middle mb-0">
                                                                                <thead class="table-light">
                                                                                    <tr>
                                                                                        <?php foreach ($fld['columns'] as $col): ?>
                                                                                            <?php $is_col_tahap = (!empty($col['readonly']) || $col['id'] === 'tahap'); ?>
                                                                                            <th class="small <?php echo $is_col_tahap ? '' : 'text-nowrap'; ?>" style="<?php echo $is_col_tahap ? 'min-width: 140px;' : (($col['id'] === 'rumus_faktor_pengenceran') ? 'min-width: 165px;' : 'min-width: 110px;'); ?>">
                                                                                                <?php echo html_escape($col['label']); ?>
                                                                                            </th>
                                                                                        <?php endforeach; ?>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <?php
                                                                                        // Poin 2: Baris tabel baku untuk Identifikasi (Baku Pembanding, Pelarut, Zat Uji, Spike)
                                                                                        if ($is_identifikasi && in_array($fld_id, array('tabel_hplc', 'tabel_preparasi', 'klt_items'), true)) {
                                                                                            $ident_categories = array('Baku Pembanding', 'Pelarut', 'Zat Uji', 'Spike');
                                                                                            
                                                                                            // Validasi apakah raw_val sudah memuat 4 kategori Identifikasi lengkap
                                                                                            $has_ident_format = false;
                                                                                            if (!empty($raw_val) && is_array($raw_val) && count($raw_val) === 4) {
                                                                                                $r1_name = strtolower($raw_val[1]['nama_zat'] ?? ($raw_val[1]['kategori'] ?? ''));
                                                                                                $r3_name = strtolower($raw_val[3]['nama_zat'] ?? ($raw_val[3]['kategori'] ?? ''));
                                                                                                if (strpos($r1_name, 'pelarut') !== false && strpos($r3_name, 'spike') !== false) {
                                                                                                    $has_ident_format = true;
                                                                                                }
                                                                                            }

                                                                                            if ($has_ident_format) {
                                                                                                $existing_rows = $raw_val;
                                                                                            } else {
                                                                                                $existing_rows = array();
                                                                                                foreach ($ident_categories as $c_idx => $c_cat) {
                                                                                                    $row_data = array('kategori' => $c_cat, 'nama_zat' => $c_cat);
                                                                                                    if (!empty($raw_val) && is_array($raw_val)) {
                                                                                                        if ($c_cat === 'Baku Pembanding' && isset($raw_val[0])) {
                                                                                                            $row_data = array_merge($raw_val[0], $row_data);
                                                                                                        } elseif ($c_cat === 'Zat Uji') {
                                                                                                            foreach ($raw_val as $old_r) {
                                                                                                                $old_name = strtolower($old_r['nama_zat'] ?? ($old_r['kategori'] ?? ''));
                                                                                                                if (strpos($old_name, 'uji') !== false) {
                                                                                                                    $row_data = array_merge($old_r, $row_data);
                                                                                                                    $row_data['nama_zat'] = 'Zat Uji';
                                                                                                                    $row_data['kategori'] = 'Zat Uji';
                                                                                                                    break;
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                    }
                                                                                                    $existing_rows[] = $row_data;
                                                                                                }
                                                                                            }
                                                                                        } else {
                                                                                            $existing_rows = !empty($raw_val) && is_array($raw_val)
                                                                                                ? $raw_val
                                                                                                : (isset($fld['default_rows']) ? $fld['default_rows'] : array(array()));

                                                                                            // Khusus tabel_gcms: pastikan baris 'Baku Terkoreksi' selalu ada tepat di bawah 'Baku Pembanding'
                                                                                            if ($fld_id === 'tabel_gcms' && is_array($existing_rows)) {
                                                                                                $has_baku_terkoreksi = false;
                                                                                                foreach ($existing_rows as $er) {
                                                                                                    if (stripos((string)($er['kategori'] ?? ''), 'baku terkoreksi') !== false) {
                                                                                                        $has_baku_terkoreksi = true;
                                                                                                        break;
                                                                                                    }
                                                                                                }
                                                                                                if (!$has_baku_terkoreksi && !empty($existing_rows)) {
                                                                                                    $new_gcms_rows = array();
                                                                                                    foreach ($existing_rows as $er) {
                                                                                                        $new_gcms_rows[] = $er;
                                                                                                        if (stripos((string)($er['kategori'] ?? ''), 'baku pembanding') !== false) {
                                                                                                            $bt_row = array_fill_keys(array_keys($er), '');
                                                                                                            $bt_row['kategori'] = 'Baku Terkoreksi';
                                                                                                            $new_gcms_rows[] = $bt_row;
                                                                                                        }
                                                                                                    }
                                                                                                    $existing_rows = $new_gcms_rows;
                                                                                                }
                                                                                            }

                                                                                            // Khusus tabel_penimbangan (Bobot Jenis OB-KIM-12): pastikan minimal 3 baris W0, W1, W2 selalu ada
                                                                                            if ($fld_id === 'tabel_penimbangan' && isset($fld['default_rows']) && count($existing_rows) < count($fld['default_rows'])) {
                                                                                                foreach ($fld['default_rows'] as $def_idx => $def_r) {
                                                                                                    if (!isset($existing_rows[$def_idx])) {
                                                                                                        $existing_rows[$def_idx] = $def_r;
                                                                                                    }
                                                                                                }
                                                                                                ksort($existing_rows);
                                                                                            }
                                                                                        }
                                                                                    ?>
                                                                                    <?php
                                                                                        $gcms_vertical_merge_cols = array('faktor_pengenceran', 'konsentrasi', 'waktu_retensi', 'area_quantifier', 'area_qualifier_1', 'area_qualifier_2', 'area_qualifier_3', 'rasio_ion_1', 'rasio_ion_2', 'rasio_ion_3', 'rasio_area_internal');
                                                                                        $is_baku_kurva_tbl = ($fld_id === 'tabel_baku_kurva');
                                                                                        $is_zat_uji_tbl    = ($fld_id === 'tabel_zat_uji');
                                                                                        $is_pang03_tpl     = (strtoupper((string)($f['kode_template'] ?? '')) === 'PANG-KIM-03');
                                                                                        if ($is_baku_kurva_tbl && $is_pang03_tpl && is_array($existing_rows)) {
                                                                                            $has_antara1 = false;
                                                                                            foreach ($existing_rows as $er_chk) {
                                                                                                if (stripos((string)($er_chk['tahap'] ?? ''), 'antara') !== false) {
                                                                                                    $has_antara1 = true;
                                                                                                    break;
                                                                                                }
                                                                                            }
                                                                                            if (!$has_antara1 && !empty($existing_rows)) {
                                                                                                $rebuilt_baku = array();
                                                                                                foreach ($existing_rows as $er_chk) {
                                                                                                    $rebuilt_baku[] = $er_chk;
                                                                                                    if (stripos((string)($er_chk['tahap'] ?? ''), 'induk') !== false) {
                                                                                                        $rebuilt_baku[] = array('tahap' => 'Baku Antara 1', 'wadah_zat' => '', 'wadah_sisa' => '', 'bobot_bersih' => '', 'faktor_pengenceran' => '', 'konsentrasi' => '', 'vol_injeksi' => '', 'waktu_retensi' => '', 'respon_puncak' => '', 'lambda_nm' => '');
                                                                                                        $rebuilt_baku[] = array('tahap' => 'Baku Antara 2', 'wadah_zat' => '', 'wadah_sisa' => '', 'bobot_bersih' => '', 'faktor_pengenceran' => '', 'konsentrasi' => '', 'vol_injeksi' => '', 'waktu_retensi' => '', 'respon_puncak' => '', 'lambda_nm' => '');
                                                                                                    }
                                                                                                }
                                                                                                $existing_rows = $rebuilt_baku;
                                                                                            }
                                                                                        }
                                                                                        $bk_kerja_indices = array();
                                                                                        if ($is_baku_kurva_tbl && is_array($existing_rows)) {
                                                                                            foreach ($existing_rows as $bki => $bkr) {
                                                                                                $t_str = strtolower((string)($bkr['tahap'] ?? ''));
                                                                                                if (strpos($t_str, 'induk') === false && strpos($t_str, 'antara') === false) {
                                                                                                    $bk_kerja_indices[] = $bki;
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                        $first_bk_kerja_idx = !empty($bk_kerja_indices) ? $bk_kerja_indices[0] : -1;
                                                                                        $bk_kerja_count     = count($bk_kerja_indices);
                                                                                        $zat_uji_row_count  = ($is_zat_uji_tbl && is_array($existing_rows)) ? count($existing_rows) : 0;
                                                                                    ?>
                                                                                    <?php foreach ($existing_rows as $r_idx => $row_data): ?>
                                                                                        <?php
                                                                                            $row_kat_str = (string)($row_data['kategori'] ?? ($row_data['nama_zat'] ?? ''));
                                                                                            $row_tahap_str = strtolower((string)($row_data['tahap'] ?? ''));
                                                                                            $is_baku_induk_antara = ($is_baku_kurva_tbl && (strpos($row_tahap_str, 'induk') !== false || strpos($row_tahap_str, 'antara') !== false));
                                                                                            $is_baku_disabled_col = ($is_baku_induk_antara);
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
                                                                                                    $is_lambda_col = ($c_id === 'lambda_nm');
                                                                                                    $is_lambda_bk_top    = ($is_baku_kurva_tbl && $is_lambda_col && $bk_kerja_count > 1 && $r_idx === $first_bk_kerja_idx);
                                                                                                    $is_lambda_bk_hidden = ($is_baku_kurva_tbl && $is_lambda_col && $bk_kerja_count > 1 && !$is_baku_induk_antara && $r_idx !== $first_bk_kerja_idx);
                                                                                                    $is_lambda_zu_top    = ($is_zat_uji_tbl && $is_lambda_col && $zat_uji_row_count > 1 && $r_idx === 0);
                                                                                                    $is_lambda_zu_hidden = ($is_zat_uji_tbl && $is_lambda_col && $zat_uji_row_count > 1 && $r_idx > 0);
                                                                                                    if ($is_lambda_bk_hidden || $is_lambda_zu_hidden) {
                                                                                                        $c_val_h = isset($row_data[$c_id]) ? $row_data[$c_id] : '';
                                                                                                        echo '<input type="hidden" class="sync-merged-lambda-target" data-tbl="' . html_escape($fld_id) . '" name="forms[' . $f['id'] . '][hasil][' . $fld_id . '][' . $r_idx . '][' . $c_id . ']" value="' . html_escape((string)$c_val_h) . '">';
                                                                                                        continue;
                                                                                                    }

                                                                                                    $c_val = isset($row_data[$c_id]) ? $row_data[$c_id] : '';
                                                                                                    $is_forced_editable_col = in_array($c_id, array('bobot_bersih', 'bobot_zat', 'konsentrasi', 'respon_puncak', 'wadah_zat', 'wadah_sisa', 'kadar_mg', 'kadar_persen', 'faktor_pengenceran', 'rata_rata'), true);
                                                                                                    $c_readonly = !empty($col['readonly']) && !$is_forced_editable_col;
                                                                                                    $is_gcms_bobot_col = ($is_gcms_tbl && in_array($c_id, array('wadah_zat', 'wadah_sisa', 'bobot_bersih'), true));
                                                                                                    $c_type = ($is_identifikasi || $is_gcms_bobot_col) ? 'text' : (isset($col['type']) && $col['type'] === 'date' ? 'date' : 'text');
                                                                                                    $td_rowspan_attr = ($is_gcms_spike_top && in_array($c_id, $gcms_vertical_merge_cols, true)) ? 'rowspan="2" style="vertical-align: middle;"' : '';
                                                                                                    if ($is_lambda_bk_top) {
                                                                                                        $td_rowspan_attr = 'rowspan="' . (int)$bk_kerja_count . '" style="vertical-align: middle;"';
                                                                                                    } elseif ($is_lambda_zu_top) {
                                                                                                        $td_rowspan_attr = 'rowspan="' . (int)$zat_uji_row_count . '" style="vertical-align: middle;"';
                                                                                                    }
                                                                                                ?>
                                                                                                <td data-col-id="<?php echo html_escape($c_id); ?>" <?php echo $td_rowspan_attr; ?>>
                                                                                                    <?php if ($is_baku_disabled_col && in_array($c_id, array('vol_injeksi', 'waktu_retensi', 'respon_puncak', 'lambda_nm'), true)): ?>
                                                                                                        <div class="px-2 py-1 rounded text-center text-muted small" style="background-color: #e9ecef; border: 1px solid #dee2e6; cursor: not-allowed;">&mdash;</div>
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>][<?php echo $r_idx; ?>][<?php echo $c_id; ?>]"
                                                                                                            value=""
                                                                                                        >
                                                                                                    <?php elseif ($c_readonly && !$is_identifikasi): ?>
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
                                                                                                                class="form-control form-control-sm <?php echo ($is_lambda_bk_top || $is_lambda_zu_top) ? 'sync-merged-lambda-source' : ''; ?> <?php echo ($c_id === 'rumus_faktor_pengenceran') ? 'input-rumus-fp' : ''; ?>"
                                                                                                                data-tbl="<?php echo html_escape($fld_id); ?>"
                                                                                                                name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>][<?php echo $r_idx; ?>][<?php echo $c_id; ?>]"
                                                                                                                value="<?php echo html_escape((string)$c_val); ?>"
                                                                                                                placeholder="<?php echo html_escape($c_id === 'rumus_faktor_pengenceran' ? 'Contoh: 100/5 atau (50/5)*(25/5)' : (($is_identifikasi || $is_gcms_bobot_col) ? 'Input teks/angka...' : '')); ?>"
                                                                                                            >
                                                                                                        <?php endif; ?>
                                                                                                    <?php endif; ?>
                                                                                                </td>
                                                                                            <?php endforeach; ?>
                                                                                        </tr>
                                                                                    <?php endforeach; ?>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                        <?php if (in_array($fld_id, array('tabel_baku_kerja', 'tabel_gradient', 'tabel_spiked_sample'), true)): ?>
                                                                            <div class="mt-1 d-flex gap-2">
                                                                                <button type="button" class="btn btn-xs btn-outline-primary btn-tambah-baris-kafein" data-field-id="<?php echo html_escape($fld_id); ?>" style="font-size: 0.75rem; padding: 2px 8px;">
                                                                                    <i class="bi bi-plus-circle me-1"></i>Tambah Baris
                                                                                </button>
                                                                                <button type="button" class="btn btn-xs btn-outline-danger btn-hapus-baris-kafein" data-field-id="<?php echo html_escape($fld_id); ?>" style="font-size: 0.75rem; padding: 2px 8px;">
                                                                                    <i class="bi bi-dash-circle me-1"></i>Hapus Baris Terakhir
                                                                                </button>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>

                                                                <?php elseif ($fld_type === 'checkbox'): ?>
                                                                    <div class="col-md-6 d-flex align-items-center <?php echo $cond_class; ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <div class="form-check mt-3">
                                                                            <input
                                                                                type="hidden"
                                                                                name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                value="0"
                                                                            >
                                                                            <input
                                                                                type="checkbox"
                                                                                class="form-check-input"
                                                                                id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                                name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                value="1"
                                                                                <?php echo (!empty($raw_val) && $raw_val !== '0' && $raw_val !== false) ? 'checked' : ''; ?>
                                                                            >
                                                                            <label class="form-check-label" for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>">
                                                                                <?php echo html_escape($fld_label); ?>
                                                                                <?php if (!empty($fld['keterangan'])): ?>
                                                                                    <small class="text-muted d-block"><?php echo html_escape($fld['keterangan']); ?></small>
                                                                                <?php endif; ?>
                                                                            </label>
                                                                        </div>
                                                                    </div>

                                                                <?php elseif ($fld_type === 'radio' && !empty($fld['options'])): ?>
                                                                    <div class="col-12 <?php echo $cond_class; ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <label class="form-label fw-semibold d-block"><?php echo html_escape($fld_label); ?></label>
                                                                        <div class="d-flex flex-wrap gap-3">
                                                                            <?php foreach ($fld['options'] as $opt_idx => $opt): ?>
                                                                                <div class="form-check">
                                                                                    <input
                                                                                        class="form-check-input"
                                                                                        type="radio"
                                                                                        name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                        id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>_<?php echo $opt_idx; ?>"
                                                                                        value="<?php echo html_escape($opt); ?>"
                                                                                        <?php echo ($raw_val === $opt) ? 'checked' : ''; ?>
                                                                                    >
                                                                                    <label class="form-check-label" for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>_<?php echo $opt_idx; ?>">
                                                                                        <?php echo html_escape($opt); ?>
                                                                                    </label>
                                                                                </div>
                                                                            <?php endforeach; ?>
                                                                        </div>
                                                                    </div>

                                                                <?php elseif ($fld_type === 'select_or_custom'): ?>
                                                                    <?php
                                                                        $soc_options = (!empty($fld['db_option_kategori']) && !empty($opsi_kromatografi_pangan[$fld['db_option_kategori']]))
                                                                            ? $opsi_kromatografi_pangan[$fld['db_option_kategori']]
                                                                            : (isset($fld['options']) && is_array($fld['options']) ? $fld['options'] : array());
                                                                        $is_in_soc = ($raw_val === '' || in_array($raw_val, $soc_options, TRUE));
                                                                    ?>
                                                                    <div class="col-md-6 <?php echo $cond_class; ?> select-or-custom-wrapper" data-field-wrapper="<?php echo html_escape($fld_id); ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <label for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>_sel" class="form-label">
                                                                            <?php echo html_escape($fld_label); ?>
                                                                            <?php if ($fld_req): ?><span class="text-danger">*</span><?php endif; ?>
                                                                        </label>
                                                                        <select class="form-select select-or-custom-dropdown mb-1" id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>_sel">
                                                                            <option value="">-- Pilih dari Database --</option>
                                                                            <?php foreach ($soc_options as $opt): ?>
                                                                                <option value="<?php echo html_escape($opt); ?>" <?php echo ($raw_val === $opt) ? 'selected' : ''; ?>>
                                                                                    <?php echo html_escape($opt); ?>
                                                                                </option>
                                                                            <?php endforeach; ?>
                                                                            <option value="__CUSTOM__" <?php echo (!$is_in_soc) ? 'selected' : ''; ?>>+ Input Manual (Kolom Baru)...</option>
                                                                        </select>
                                                                        <input
                                                                            type="text"
                                                                            class="form-control form-control-sm select-or-custom-input <?php echo ($is_in_soc && $raw_val !== '') ? 'd-none' : ''; ?>"
                                                                            id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                            name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                            value="<?php echo html_escape($val_text); ?>"
                                                                            placeholder="<?php echo html_escape($fld_ph ?: 'Ketik nilai manual...'); ?>"
                                                                            <?php echo $fld_req; ?>
                                                                        >
                                                                    </div>

                                                                <?php elseif ($fld_type === 'select'): ?>
                                                                    <?php
                                                                        $sel_options = (!empty($fld['db_option_kategori']) && !empty($opsi_kromatografi_pangan[$fld['db_option_kategori']]))
                                                                            ? $opsi_kromatografi_pangan[$fld['db_option_kategori']]
                                                                            : (isset($fld['options']) && is_array($fld['options']) ? $fld['options'] : array());
                                                                        if ($raw_val !== '' && !in_array($raw_val, $sel_options, TRUE)) {
                                                                            $sel_options[] = $raw_val;
                                                                        }
                                                                    ?>
                                                                    <?php if ($is_stage_control): ?>
                                                                        <div class="col-12">
                                                                            <div class="p-3 rounded border control-tahap-wrapper <?php echo ($raw_val === 'Ya') ? 'bg-light-primary border-primary' : 'bg-light border-secondary'; ?>">
                                                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                                                    <div>
                                                                                        <label for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>" class="form-label fw-bold mb-0">
                                                                                            <i class="bi bi-diagram-3-fill text-primary me-1"></i> <?php echo html_escape($fld_label); ?>
                                                                                        </label>
                                                                                        <?php if (!empty($fld['keterangan'])): ?>
                                                                                            <div class="small text-muted mt-1"><?php echo html_escape($fld['keterangan']); ?></div>
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                    <div style="min-width: 140px;">
                                                                                        <select
                                                                                            class="form-select fw-bold select-tahap-trigger"
                                                                                            id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                                            name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                            data-form-id="<?php echo $f['id']; ?>"
                                                                                            data-tahap-id="<?php echo $fld_id; ?>"
                                                                                            <?php echo $fld_req; ?>
                                                                                        >
                                                                                            <?php foreach ($fld['options'] as $opt): ?>
                                                                                                <option value="<?php echo html_escape($opt); ?>" <?php echo ($raw_val === $opt) ? 'selected' : ''; ?>>
                                                                                                    <?php echo html_escape($opt); ?>
                                                                                                </option>
                                                                                            <?php endforeach; ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php elseif ($fld_id === 'metode_perhitungan_kadar'): ?>
                                                                        <div class="col-12" data-field-wrapper="metode_perhitungan_kadar">
                                                                            <div class="p-3 rounded border bg-light-primary border-primary">
                                                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                                                                    <div>
                                                                                        <label for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>" class="form-label fw-bold mb-0 text-primary">
                                                                                            <i class="bi bi-calculator-fill me-1"></i> <?php echo html_escape($fld_label); ?>
                                                                                        </label>
                                                                                        <div class="small text-muted" style="font-size: 0.78rem;">Pilih rumus perhitungan penetapan kadar sesuai sediaan &amp; preparasi (FI VI &amp; BBPOM SOP).</div>
                                                                                    </div>
                                                                                    <div style="min-width: 330px;">
                                                                                        <select
                                                                                            class="form-select fw-bold border-primary select-metode-perhitungan-kadar"
                                                                                            id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                                            name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                            data-form-id="<?php echo $f['id']; ?>"
                                                                                            <?php echo $fld_req; ?>
                                                                                        >
                                                                                            <?php foreach ($fld['options'] as $opt): ?>
                                                                                                <option value="<?php echo html_escape($opt); ?>" <?php echo ($raw_val === $opt) ? 'selected' : ''; ?>>
                                                                                                    <?php echo html_escape($opt); ?>
                                                                                                </option>
                                                                                            <?php endforeach; ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="badge-rumus-kadar-container p-2 rounded bg-white border small font-monospace text-dark">
                                                                                    <i class="bi bi-info-circle-fill text-info me-1"></i>
                                                                                    <span class="text-rumus-kadar">Memuat rumus perhitungan aktif...</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <div class="col-md-6 <?php echo $cond_class; ?>" data-field-wrapper="<?php echo html_escape($fld_id); ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                            <label for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>" class="form-label">
                                                                                <?php echo html_escape($fld_label); ?>
                                                                                <?php if ($fld_req): ?><span class="text-danger">*</span><?php endif; ?>
                                                                            </label>
                                                                                <select
                                                                                    class="form-select <?php echo ($fld_id === 'jenis_alat_uji') ? 'select-jenis-alat-uji' : (($fld_id === 'metode_analisis_pilihan') ? 'select-metode-analisis-pilihan' : ''); ?>"
                                                                                    id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                                    name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                    data-saved-val="<?php echo html_escape($raw_val); ?>"
                                                                                    <?php echo $fld_req; ?>
                                                                                >
                                                                                    <option value="">-- Pilih <?php echo html_escape($fld_label); ?> --</option>
                                                                                    <?php foreach ($sel_options as $opt): ?>
                                                                                        <option value="<?php echo html_escape($opt); ?>" <?php echo ($raw_val === $opt) ? 'selected' : ''; ?>>
                                                                                            <?php echo html_escape($opt); ?>
                                                                                        </option>
                                                                                    <?php endforeach; ?>
                                                                                </select>
                                                                        </div>
                                                                    <?php endif; ?>

                                                                <?php elseif ($fld_type === 'textarea'): ?>
                                                                    <div class="col-12 <?php echo $cond_class; ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <label for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>" class="form-label">
                                                                            <?php echo html_escape($fld_label); ?>
                                                                            <?php if ($fld_req): ?><span class="text-danger">*</span><?php endif; ?>
                                                                        </label>
                                                                        <textarea
                                                                            class="form-control"
                                                                            id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                            name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                            rows="2"
                                                                            placeholder="<?php echo html_escape($fld_ph); ?>"
                                                                            <?php echo $fld_req; ?>
                                                                        ><?php echo html_escape($val_text); ?></textarea>
                                                                    </div>

                                                                <?php elseif ($fld_type === 'static_text' || $fld_type === 'display_bound'): ?>
                                                                    <div class="col-md-6 <?php echo $cond_class; ?>" data-field-wrapper="<?php echo html_escape($fld_id); ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <label class="form-label text-muted small"><?php echo html_escape($fld_label); ?></label>
                                                                        <div class="p-2 bg-light border rounded small text-dark fw-semibold">
                                                                            <?php
                                                                                if ($fld_type === 'static_text') {
                                                                                    echo html_escape(isset($fld['value']) ? $fld['value'] : '-');
                                                                                } else {
                                                                                    $src = isset($fld['source']) ? $fld['source'] : '';
                                                                                    if ($src === 'testing_sessions.waktu_selesai') {
                                                                                        echo html_escape(!empty($sesi['waktu_selesai']) ? $sesi['waktu_selesai'] : 'Otomatis saat submit');
                                                                                    } elseif ($src === 'testing_sessions.waktu_verifikasi') {
                                                                                        echo html_escape(!empty($sesi['waktu_verifikasi']) ? $sesi['waktu_verifikasi'] : 'Saat verifikasi Penyelia');
                                                                                    } else {
                                                                                        echo html_escape($this->session->userdata('nama_lengkap') ?: '-');
                                                                                    }
                                                                                }
                                                                            ?>
                                                                        </div>
                                                                    </div>

                                                                <?php elseif ($fld_type === 'file'): ?>
                                                                    <div class="col-md-6 <?php echo $cond_class; ?>" data-field-wrapper="<?php echo html_escape($fld_id); ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <label for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>" class="form-label">
                                                                            <?php echo html_escape($fld_label); ?>
                                                                            <?php if ($fld_req): ?><span class="text-danger">*</span><?php endif; ?>
                                                                        </label>
                                                                        <input
                                                                            type="file"
                                                                            class="form-control"
                                                                            id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                            name="file_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                            accept="<?php echo html_escape(isset($fld['accept']) ? $fld['accept'] : 'image/*'); ?>"
                                                                        >
                                                                        <input
                                                                            type="hidden"
                                                                            name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                            value="<?php echo html_escape($val_text); ?>"
                                                                        >
                                                                        <?php if (!empty($val_text)): ?>
                                                                            <div class="mt-2 small d-flex align-items-center gap-2">
                                                                                <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> File:</span>
                                                                                <a href="<?php echo base_url($val_text); ?>" target="_blank" class="text-primary text-decoration-underline"><?php echo html_escape(basename($val_text)); ?></a>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($fld['keterangan'])): ?>
                                                                            <small class="text-muted d-block mt-1"><?php echo html_escape($fld['keterangan']); ?></small>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                 <?php else: ?>
                                                                    <?php
                                                                        $is_baku_field = in_array($fld_id, array('baku_pembanding', 'baku_nama', 'nama_baku', 'baku_no_kontrol', 'no_kontrol_baku'));
                                                                    ?>
                                                                    <div class="col-md-6 <?php echo $cond_class; ?>" data-field-wrapper="<?php echo html_escape($fld_id); ?>" <?php echo !empty($cond_style) ? 'style="' . $cond_style . '"' : ''; ?>>
                                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                                            <label for="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>" class="form-label mb-0">
                                                                                <?php echo html_escape($fld_label . $fld_unit); ?>
                                                                                <?php if ($fld_req): ?><span class="text-danger">*</span><?php endif; ?>
                                                                            </label>
                                                                            <?php if ($is_baku_field): ?>
                                                                                <button type="button" 
                                                                                        class="btn btn-xs btn-outline-success py-0 px-2 fw-semibold btn-buka-picker-baku" 
                                                                                        data-form-id="<?php echo $f['id']; ?>"
                                                                                        data-field-id="<?php echo $fld_id; ?>"
                                                                                        style="font-size: 0.73rem; height: 22px;"
                                                                                        title="Pilih dari Data Master Baku (Otomatis isi Nama, No Kontrol, Kadar Air, & Kadar Baku)">
                                                                                    <i class="bi bi-search me-1"></i> Cari Baku
                                                                                </button>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                        
                                                                        <?php if ($is_baku_field): ?>
                                                                            <div class="input-group">
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control input-baku-field"
                                                                                    id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                                    name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                    value="<?php echo html_escape($val_text); ?>"
                                                                                    placeholder="<?php echo html_escape($fld_ph); ?>"
                                                                                    data-form-id="<?php echo $f['id']; ?>"
                                                                                    data-field-id="<?php echo $fld_id; ?>"
                                                                                    list="datalist-baku-master"
                                                                                    <?php echo $fld_req; ?>
                                                                                >
                                                                                <button type="button" 
                                                                                        class="btn btn-outline-secondary btn-buka-picker-baku"
                                                                                        data-form-id="<?php echo $f['id']; ?>"
                                                                                        data-field-id="<?php echo $fld_id; ?>"
                                                                                        title="Pilih dari Master Baku Pembanding">
                                                                                    <i class="bi bi-eyedropper text-success"></i>
                                                                                </button>
                                                                            </div>
                                                                        <?php else: ?>
                                                                            <?php
                                                                                $is_fk_final = ($fld_id === 'faktor_perkalian_final');
                                                                                $is_locked   = !empty($fld['locked_value']);
                                                                                if ($is_locked) {
                                                                                    $val_text = $fld['locked_value'];
                                                                                }
                                                                                $is_bobot_baku_auto = ($fld_id === 'bobot_baku_mg' && !empty($form_has_bobot_table));
                                                                                $is_readonly = !empty($fld['readonly']) || $is_fk_final || $is_locked || $is_bobot_baku_auto;
                                                                                $is_bm_field = ($fld_id === 'faktor_konversi_bm');
                                                                                $is_fk_tambahan = ($fld_id === 'faktor_pengali_tambahan');
                                                                                if ($is_bobot_baku_auto) {
                                                                                    $fld_ph = 'Otomatis diambil dari tabel';
                                                                                }
                                                                            ?>
                                                                            <input
                                                                                type="<?php echo ($fld_type === 'number' ? 'number' : ($fld_type === 'date' ? 'date' : 'text')); ?>"
                                                                                step="<?php echo ($fld_type === 'number' ? 'any' : ''); ?>"
                                                                                class="form-control <?php echo $is_bm_field ? 'input-faktor-bm' : ($is_fk_tambahan ? 'input-fk-tambahan' : ''); ?>"
                                                                                id="f_<?php echo $f['id']; ?>_<?php echo $fld_id; ?>"
                                                                                name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $fld_id; ?>]"
                                                                                value="<?php echo html_escape($val_text); ?>"
                                                                                placeholder="<?php echo html_escape($fld_ph); ?>"
                                                                                data-form-id="<?php echo $f['id']; ?>"
                                                                                data-field-id="<?php echo $fld_id; ?>"
                                                                                <?php echo $is_fk_final ? 'readonly style="background-color: #f0fdf4; cursor: not-allowed; font-weight: 700; color: #166534;"' : ($is_readonly ? 'readonly style="background-color: #f8fafc; cursor: not-allowed; font-weight: 600; color: #0284c7;"' : ''); ?>
                                                                                <?php echo $fld_req; ?>
                                                                            >
                                                                            <?php if (!empty($fld['keterangan'])): ?>
                                                                                <small class="text-muted d-block mt-1" style="font-size: 0.76rem;"><?php echo html_escape($fld['keterangan']); ?></small>
                                                                            <?php endif; ?>
                                                                            <?php if ($is_bm_field): ?>
                                                                                <div class="bm-calc-preview mt-1 small" style="display: none;">
                                                                                    <span class="badge bg-light text-dark border">
                                                                                        <i class="bi bi-calculator me-1 text-primary"></i>Hasil Hitung BM: <strong class="bm-eval-val text-primary">1.0000</strong>
                                                                                    </span>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <?php if ($is_fk_tambahan): ?>
                                                                                <div class="fk-tambahan-preview mt-1 small" style="display: none;">
                                                                                    <span class="badge bg-light-primary text-primary border border-primary">
                                                                                        <i class="bi bi-x-circle-fill me-1"></i>Pengali Diterapkan: <strong class="fk-tambahan-eval-val">1.0000</strong>
                                                                                    </span>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($sec_id === 'regresi_kurva_baku'): ?>
                                                        <div class="mt-3 p-3 bg-white border rounded kafein-chart-wrapper" data-form-id="<?php echo $f['id']; ?>">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <span class="fw-bold small text-dark"><i class="bi bi-graph-up text-primary me-1"></i>Kurva Kalibrasi Baku Kafein (Regresi Linear)</span>
                                                                <span class="badge bg-light text-muted border kafein-r-badge">Menunggu data deret baku...</span>
                                                            </div>
                                                            <div class="w-100 overflow-auto text-center">
                                                                <svg class="kafein-regression-svg" viewBox="0 0 640 280" style="max-width: 100%; height: auto; background: #fcfcfd; border: 1px solid #e2e8f0; border-radius: 6px;"></svg>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($sec_id === 'tabel_baku_pembanding_kurva'): ?>
                                                        <!-- Grafik Kurva Baku Otomatis (Chart.js) & Ringkasan Regresi Linier -->
                                                        <div class="mt-3 p-3 bg-white border rounded">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <span class="small fw-bold text-secondary text-uppercase">
                                                                    <i class="bi bi-graph-up text-primary me-1"></i> Grafik Kurva Baku &amp; Regresi Linier Otomatis
                                                                </span>
                                                                <span class="badge bg-light text-dark border" id="badge_regresi_<?php echo $f['id']; ?>">Menunggu data titik baku</span>
                                                            </div>
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-md-8">
                                                                    <canvas id="chart_kurva_baku_<?php echo $f['id']; ?>" height="160"></canvas>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="p-3 bg-light rounded border small" id="info_regresi_<?php echo $f['id']; ?>">
                                                                        Isi konsentrasi dan respon puncak pada baris <strong>Bk Kerja</strong> untuk menghitung regresi linier dan menggambar kurva baku otomatis.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>

                                        <?php else: ?>

                                            <!-- Fallback: Render Skema Flat Standar (Format Template Lama) -->
                                            <div class="parameter-section">
                                                <div class="parameter-section-title">
                                                    <i class="bi bi-sliders"></i>
                                                    Parameter Hasil Pengujian
                                                </div>

                                                <div class="row g-3">
                                                    <?php foreach ($schema as $key => $label): ?>
                                                        <?php
                                                            // Handle label as array/object or string safely
                                                            if (is_array($label)) {
                                                                $lbl_text = isset($label['label'])
                                                                    ? $label['label']
                                                                    : (
                                                                        isset($label['title'])
                                                                        ? $label['title']
                                                                        : ucwords(str_replace('_', ' ', $key))
                                                                    );
                                                            } else {
                                                                $lbl_text = (string)$label;
                                                            }

                                                            // Handle data_hasil value safely (prioritizing saved_param_values)
                                                            $raw_val = isset($saved_param_values[$key])
                                                                ? $saved_param_values[$key]
                                                                : (isset($data_hasil[$key]) ? $data_hasil[$key] : '');

                                                            if (is_array($raw_val)) {
                                                                $val_text = json_encode(
                                                                    $raw_val,
                                                                    JSON_UNESCAPED_UNICODE
                                                                );
                                                            } else {
                                                                $val_text = (string)$raw_val;
                                                            }
                                                        ?>

                                                        <div class="col-md-6">
                                                            <label
                                                                for="f_<?php echo $f['id']; ?>_<?php echo $key; ?>"
                                                                class="form-label"
                                                            >
                                                                <?php echo html_escape($lbl_text); ?>
                                                            </label>

                                                            <input
                                                                type="text"
                                                                class="form-control"
                                                                id="f_<?php echo $f['id']; ?>_<?php echo $key; ?>"
                                                                name="forms[<?php echo $f['id']; ?>][hasil][<?php echo $key; ?>]"
                                                                value="<?php echo html_escape($val_text); ?>"
                                                                placeholder="Input hasil <?php echo html_escape($lbl_text); ?>"
                                                            >
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <div class="template-info-alert">
                                            <i class="bi bi-info-circle"></i>
                                            <em>
                                                Template form ini merupakan acuan pengujian
                                                <?php echo html_escape($sesi['jenis_pengujian']); ?>.
                                                Detail parameter spesifik akan diisi sesuai template resmi masing-masing.
                                            </em>
                                        </div>

                                    <?php endif; ?>

                                    <!-- Kesimpulan Form -->
                                    <div class="kesimpulan-section">

                                        <div class="kesimpulan-title">
                                            <i class="bi bi-clipboard-check me-1"></i>
                                            Kesimpulan &amp; Catatan Pengujian
                                        </div>

                                        <div class="row g-3">

                                            <div class="col-md-6">

                                                <label
                                                    for="kesimpulan_<?php echo $f['id']; ?>"
                                                    class="form-label d-flex align-items-center justify-content-between"
                                                >
                                                    <span>Kesimpulan Form #<?php echo ($idx + 1); ?> <span class="required-mark">*</span></span>
                                                    <span id="badge_kesimpulan_<?php echo $f['id']; ?>" class="badge <?php echo ($f['kesimpulan'] === 'Memenuhi Syarat (MS)') ? 'bg-success' : (($f['kesimpulan'] === 'Tidak Memenuhi Syarat (TMS)') ? 'bg-danger' : 'bg-secondary'); ?>" style="font-size: 0.72rem;">
                                                        <?php echo html_escape($f['kesimpulan'] ?: 'Belum Disimpulkan'); ?>
                                                    </span>
                                                </label>

                                                <select
                                                    class="form-select select-kesimpulan-auto fw-bold"
                                                    id="kesimpulan_<?php echo $f['id']; ?>"
                                                    name="forms[<?php echo $f['id']; ?>][kesimpulan]"
                                                    data-form-id="<?php echo $f['id']; ?>"
                                                    required
                                                >

                                                    <option
                                                        value="Belum Disimpulkan"
                                                        <?php echo ($f['kesimpulan'] === 'Belum Disimpulkan' ? 'selected' : ''); ?>
                                                    >
                                                        -- Belum Disimpulkan --
                                                    </option>

                                                    <option
                                                        value="Memenuhi Syarat (MS)"
                                                        <?php echo ($f['kesimpulan'] === 'Memenuhi Syarat (MS)' ? 'selected' : ''); ?>
                                                    >
                                                        Memenuhi Syarat (MS)
                                                    </option>

                                                    <option
                                                        value="Tidak Memenuhi Syarat (TMS)"
                                                        <?php echo ($f['kesimpulan'] === 'Tidak Memenuhi Syarat (TMS)' ? 'selected' : ''); ?>
                                                    >
                                                        Tidak Memenuhi Syarat (TMS)
                                                    </option>

                                                </select>

                                                <!-- Indikator Auto Kesimpulan Kriteria -->
                                                <div id="alert_kriteria_<?php echo $f['id']; ?>" class="auto-kesimpulan-alert-box mt-2 p-2 rounded shadow-sm" style="font-size: 0.76rem; display: none;"></div>

                                                <?php if (!empty($f['persyaratan'])): ?>
                                                    <div class="form-text text-muted mt-1 d-flex align-items-center gap-1" style="font-size: 0.72rem;">
                                                        <i class="bi bi-shield-check text-primary"></i>
                                                        <span>Syarat Spesifikasi: <strong class="text-dark"><?php echo html_escape($f['persyaratan']); ?></strong></span>
                                                    </div>
                                                <?php endif; ?>

                                            </div>

                                            <div class="col-md-6">

                                                <label
                                                    for="catatan_<?php echo $f['id']; ?>"
                                                    class="form-label"
                                                >
                                                    Catatan Pengujian
                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="catatan_<?php echo $f['id']; ?>"
                                                    name="forms[<?php echo $f['id']; ?>][catatan]"
                                                    value="<?php echo html_escape($f['catatan'] ?: ''); ?>"
                                                    placeholder="Catatan pengujian jika ada"
                                                >

                                            </div>

                                            <!-- Kotak Upload Lampiran Hasil Alat Laboratorium -->
                                            <?php
                                                $cur_lampiran = !empty($data_hasil['lampiran_alat']) 
                                                    ? $data_hasil['lampiran_alat'] 
                                                    : (!empty($saved_param_values['lampiran_alat']) ? $saved_param_values['lampiran_alat'] : '');
                                                $has_lampiran = !empty($cur_lampiran) && file_exists(FCPATH . $cur_lampiran);
                                                $lampiran_ext = $has_lampiran ? strtolower(pathinfo($cur_lampiran, PATHINFO_EXTENSION)) : '';
                                                $is_lampiran_pdf = ($lampiran_ext === 'pdf');
                                            ?>
                                            <div class="col-12 mt-3 pt-3 border-top">
                                                <div class="p-3 bg-light rounded border">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <label for="lampiran_alat_<?php echo $f['id']; ?>" class="form-label fw-bold mb-0 text-dark" style="font-size: 0.82rem;">
                                                            <i class="bi bi-paperclip text-primary me-1"></i>Lampiran Hasil Alat Laboratorium (PDF, JPG, PNG)
                                                        </label>
                                                        <span class="badge bg-secondary-subtle text-secondary border" style="font-size: 0.65rem;">
                                                            Otomatis Digabung ke Halaman Akhir LCP
                                                        </span>
                                                    </div>
                                                    <p class="text-muted small mb-2" style="font-size: 0.72rem; line-height: 1.4;">
                                                        Unggah printout / scan hasil instrumen pengujian alat (contoh: kromatogram HPLC, spektrum Spektrofotometri, hasil dissolution tester, foto cawan petri, dsb). Berkas akan otomatis digabungkan pada halaman kosong terakhir cetak LCP.
                                                    </p>
                                                    <div class="row align-items-center g-2">
                                                        <div class="col-md-7">
                                                            <input
                                                                type="file"
                                                                class="form-control form-control-sm"
                                                                id="lampiran_alat_<?php echo $f['id']; ?>"
                                                                name="file_<?php echo $f['id']; ?>_lampiran_alat"
                                                                accept=".pdf,.jpg,.jpeg,.png"
                                                            >
                                                            <input
                                                                type="hidden"
                                                                name="forms[<?php echo $f['id']; ?>][hasil][lampiran_alat]"
                                                                value="<?php echo html_escape($cur_lampiran); ?>"
                                                            >
                                                        </div>
                                                        <div class="col-md-5">
                                                            <?php if ($has_lampiran): ?>
                                                                <div class="d-flex align-items-center gap-2 p-1 px-2 bg-white rounded border">
                                                                    <i class="bi <?php echo $is_lampiran_pdf ? 'bi-file-earmark-pdf text-danger' : 'bi-file-earmark-image text-success'; ?> fs-5"></i>
                                                                    <div class="flex-grow-1 overflow-hidden" style="line-height: 1.2;">
                                                                        <span class="d-block text-truncate fw-semibold text-dark" style="font-size: 0.72rem;" title="<?php echo html_escape(basename($cur_lampiran)); ?>">
                                                                            <?php echo html_escape(basename($cur_lampiran)); ?>
                                                                        </span>
                                                                        <small class="text-success" style="font-size: 0.65rem;"><i class="bi bi-check-circle-fill me-1"></i>Tersimpan</small>
                                                                    </div>
                                                                    <a href="<?php echo base_url($cur_lampiran); ?>" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 0.7rem;" title="Lihat Berkas Lampiran">
                                                                        <i class="bi bi-eye"></i>
                                                                    </a>
                                                                </div>
                                                            <?php else: ?>
                                                                <small class="text-muted fst-italic" style="font-size: 0.72rem;">
                                                                    <i class="bi bi-info-circle me-1"></i>Belum ada lampiran diunggah.
                                                                </small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

                <!-- Global Action Buttons -->
                <div class="proses-sesi-actions">

                    <a
                        href="<?php echo site_url('pengujian/antrean'); ?>"
                        class="proses-btn proses-btn-cancel"
                    >
                        <i class="bi bi-arrow-left"></i>
                        Kembali ke Antrean
                    </a>

                    <div class="d-flex align-items-center gap-2 flex-wrap">

                        <button
                            type="button"
                            id="btnSimpanSementara"
                            class="proses-btn proses-btn-draft"
                            title="Simpan progres pengisian saat ini ke database tanpa mengirim ke penyelia. Anda bisa melanjutkannya kapan saja."
                        >
                            <i class="bi bi-save2"></i>
                            <span id="btnDraftText">Simpan Sementara (Draft)</span>
                        </button>

                        <button
                            type="submit"
                            id="btnKirimVerifikasi"
                            class="proses-btn proses-btn-submit"
                            onclick="return konfirmasiKirimVerifikasi();"
                        >
                            <i class="bi bi-check2-circle"></i>
                            Simpan Seluruh Hasil Sesi &amp; Kirim Verifikasi
                        </button>

                    </div>

                </div>

            </form>

        </div>
<!-- Datalist Master Baku Pembanding untuk Quick Autocomplete -->
<datalist id="datalist-baku-master">
    <?php if (!empty($daftar_baku)): ?>
        <?php foreach ($daftar_baku as $b): ?>
            <?php 
                $label_opt = $b['nama_baku'] . (!empty($b['no_kontrol']) ? ' [No: ' . $b['no_kontrol'] . ']' : '');
                if ($b['kadar_baku'] !== null) $label_opt .= ' (KCKT: ' . number_format($b['kadar_baku'], 2) . '%)';
                if ($b['kadar_air'] !== null) $label_opt .= ' (Air: ' . number_format($b['kadar_air'], 2) . '%)';
            ?>
            <option value="<?php echo html_escape($b['nama_baku'] . (!empty($b['no_kontrol']) ? ' No. Kontrol: ' . $b['no_kontrol'] : '')); ?>" 
                    label="<?php echo html_escape($label_opt); ?>">
            </option>
        <?php endforeach; ?>
    <?php endif; ?>
</datalist>

<!-- Modal Salin Preparasi dari Riwayat Pengujian Lain (Clean & Modern Design) -->
<div class="modal fade" id="modalCopyPreparasi" tabindex="-1" aria-labelledby="modalCopyPreparasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            <!-- Header Bersih -->
            <div class="modal-header bg-white border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-copy text-primary fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="modalCopyPreparasiLabel">Salin Data Preparasi Sampel</h6>
                        <small class="text-muted" style="font-size: 0.76rem;" id="modalCopySubtitle">Pilih sampel sebelumnya untuk menyalin alat, reagen, dan baku</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-light-subtle">
                <!-- Search Box Bersih -->
                <div class="input-group mb-3 bg-white rounded-3 border shadow-sm">
                    <span class="input-group-text bg-transparent border-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                    <input type="text" id="inputCariRiwayatPreparasi" class="form-control border-0 py-2" placeholder="Cari nama sampel, kode sampel, nomor kontrol, atau tanggal..." autocomplete="off" style="font-size: 0.85rem;">
                    <button class="btn btn-link text-muted pe-3 text-decoration-none" type="button" id="btnResetSearchPreparasi" title="Reset pencarian"><i class="bi bi-x-circle"></i></button>
                </div>

                <!-- Info Banner Minimalis -->
                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-2 mb-3 bg-white border text-secondary" style="font-size: 0.76rem;">
                    <i class="bi bi-shield-check text-success fs-6"></i>
                    <span>Menyalin alat, reagen, dan kondisi baku. <strong class="text-dark">Data hasil uji sampel baru tetap dibiarkan kosong.</strong></span>
                </div>

                <!-- Loading State -->
                <div id="loadingRiwayatPreparasi" class="text-center py-5 d-none">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    <div class="small text-muted mt-2">Memuat riwayat pengujian...</div>
                </div>

                <!-- Empty State -->
                <div id="emptyRiwayatPreparasi" class="text-center py-5 text-muted bg-white rounded-3 border d-none">
                    <i class="bi bi-folder2-open fs-1 d-block mb-2 text-secondary opacity-50"></i>
                    <div class="fw-semibold text-dark small">Belum Ada Riwayat Tersedia</div>
                    <div class="small text-muted mt-1">Belum ada pengujian sebelumnya yang menggunakan parameter metode ini.</div>
                </div>

                <!-- Daftar Riwayat Sampel (Card List Clean) -->
                <div id="containerTabelPreparasi" class="overflow-auto pe-1" style="max-height: 380px;">
                    <div class="d-flex flex-column gap-2" id="tbodyModalPreparasi">
                        <!-- Diisi via JavaScript -->
                    </div>
                </div>
            </div>

            <div class="modal-footer py-2 px-4 bg-white border-top d-flex justify-content-between align-items-center">
                <span class="small text-muted" style="font-size: 0.75rem;" id="modalPreparasiCounter">Menampilkan riwayat</span>
                <button type="button" class="btn btn-light btn-sm px-3 rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Search & Pilih Master Baku Pembanding (Clean & Modern Design) -->
<div class="modal fade" id="modalPickerBaku" tabindex="-1" aria-labelledby="modalPickerBakuLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            <!-- Header Bersih & Modern -->
            <div class="modal-header bg-white border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-eyedropper text-success fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="modalPickerBakuLabel">Pilih Baku Pembanding Laboratorium</h6>
                        <small class="text-muted" style="font-size: 0.76rem;">Pilih master baku pembanding untuk mengisi otomatis nama, nomor kontrol, kadar baku, dan kadar air</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-light">
                <!-- Search Box Clean -->
                <div class="card border-0 shadow-sm rounded-3 p-2 mb-3 bg-white">
                    <div class="input-group border-0">
                        <span class="input-group-text bg-transparent border-0 text-muted ps-2"><i class="bi bi-search"></i></span>
                        <input type="text" id="inputCariModalBaku" class="form-control border-0 shadow-none ps-1" placeholder="Ketik nama baku, nomor kontrol, atau lokasi rak..." autocomplete="off" style="font-size: 0.88rem;">
                        <button class="btn btn-link text-muted pe-2 text-decoration-none" type="button" id="btnResetSearchBaku" title="Reset pencarian"><i class="bi bi-x-circle-fill"></i></button>
                    </div>
                </div>

                <!-- Card List Baku Pembanding (Clean Card List) -->
                <div id="containerListBaku" class="overflow-auto pe-1" style="max-height: 400px;">
                    <div class="d-flex flex-column gap-2" id="tbodyModalBaku">
                        <?php if (!empty($daftar_baku)): ?>
                            <?php foreach ($daftar_baku as $b): ?>
                                <div class="card border rounded-3 p-3 bg-white shadow-sm item-baris-baku"
                                    style="transition: all 0.2s ease;"
                                    data-id="<?php echo $b['id']; ?>"
                                    data-nama="<?php echo html_escape($b['nama_baku']); ?>"
                                    data-kontrol="<?php echo html_escape($b['no_kontrol'] ?: ''); ?>"
                                    data-kode="<?php echo html_escape($b['kode_posisi'] ?: ''); ?>"
                                    data-kadar="<?php echo ($b['kadar_baku'] !== null) ? number_format($b['kadar_baku'], 2, '.', '') : ''; ?>"
                                    data-air="<?php echo ($b['kadar_air'] !== null) ? number_format($b['kadar_air'], 2, '.', '') : ''; ?>"
                                    data-lokasi="<?php echo html_escape($b['lokasi_penyimpanan']); ?>"
                                    data-kemurnian="<?php echo html_escape($b['kemurnian_raw'] ?: ''); ?>"
                                    data-search="<?php echo strtolower(html_escape($b['nama_baku'] . ' ' . $b['no_kontrol'] . ' ' . $b['kode_posisi'] . ' ' . $b['lokasi_penyimpanan'])); ?>">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div style="flex: 1 1 260px;">
                                            <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                                <strong class="text-dark" style="font-size: 0.90rem;"><?php echo html_escape($b['nama_baku']); ?></strong>
                                                <?php if (!empty($b['no_kontrol'])): ?>
                                                    <span class="badge bg-secondary-subtle text-secondary font-monospace" style="font-size: 0.68rem;">
                                                        <?php echo html_escape($b['no_kontrol']); ?>
                                                    </span>
                                                <?php endif; ?>
                                                <?php if (!empty($b['kode_posisi'])): ?>
                                                    <span class="badge bg-primary-subtle text-primary font-monospace" style="font-size: 0.68rem;">
                                                        <?php echo html_escape($b['kode_posisi']); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="d-flex align-items-center flex-wrap gap-2 text-muted" style="font-size: 0.74rem;">
                                                <span><i class="bi bi-geo-alt me-1 text-secondary"></i><?php echo html_escape($b['lokasi_penyimpanan'] ?: 'Ruang Baku'); ?></span>
                                                <?php if (!empty($b['kemurnian_raw'])): ?>
                                                    <span>&bull;</span>
                                                    <span>Kemurnian: <strong class="text-dark"><?php echo html_escape($b['kemurnian_raw']); ?></strong></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <div class="text-end d-none d-sm-block me-2" style="font-size: 0.74rem;">
                                                <div class="mb-1">
                                                    Kadar: <?php if ($b['kadar_baku'] !== null): ?><strong class="text-success"><?php echo number_format($b['kadar_baku'], 2); ?>%</strong><?php else: ?><span class="text-muted">-</span><?php endif; ?>
                                                    &bull; Air: <?php if ($b['kadar_air'] !== null): ?><strong class="text-info"><?php echo number_format($b['kadar_air'], 2); ?>%</strong><?php else: ?><span class="text-muted">-</span><?php endif; ?>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-success rounded-pill px-3 py-1 btn-pilih-baku-item d-flex align-items-center gap-1 shadow-sm" title="Pilih baku ini">
                                                <i class="bi bi-check2"></i>
                                                <span>Pilih</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted bg-white rounded-3 border">Belum ada data master baku pembanding yang tersedia.</div>
                        <?php endif; ?>
                    </div>
                    <div id="emptyNoticeBaku" class="text-center py-4 text-muted bg-white rounded-3 border d-none">
                        <i class="bi bi-search me-1"></i> Tidak ditemukan baku pembanding yang sesuai.
                    </div>
                </div>
            </div>

            <div class="modal-footer py-2 px-4 bg-white border-top d-flex justify-content-between align-items-center">
                <span class="small text-muted" style="font-size: 0.75rem;" id="modalBakuCounter">Menampilkan semua data baku pembanding</span>
                <button type="button" class="btn btn-light btn-sm px-3 rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
</div>

<style>
    .info-detail-container {
        font-size: 0.78rem;
    }
    .info-item-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 6px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
        transition: all 0.15s ease;
    }
    .info-item-card:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    .info-item-card:last-child {
        margin-bottom: 0;
    }
    .info-item-card.card-alat {
        border-left: 3px solid #38bdf8;
    }
    .info-item-card.card-reagen {
        border-left: 3px solid #2dd4bf;
    }
    .info-item-title {
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px;
        font-size: 0.82rem;
    }
    .info-meta-chips {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 12px;
        font-size: 0.74rem;
        color: #64748b;
    }
    .info-meta-chips .chip-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
</style>

<div class="modal fade" id="modalKonfirmasiSubmit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg rounded-4 p-4 text-center">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width: 56px; height: 56px;">
                <i class="bi bi-send-check-fill fs-3"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Konfirmasi Pengiriman</h5>
            <p id="modalKonfirmasiSubmitMsg" class="text-muted small mb-4" style="white-space: pre-line;"></p>
            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-light border rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnKonfirmasiSubmitOk" class="btn btn-primary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Ya, Simpan &amp; Kirim
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalValidasiWajib" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg rounded-4 p-4 text-center">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 text-warning" style="width: 56px; height: 56px;">
                <i class="bi bi-exclamation-triangle-fill fs-3"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Belum Bisa Dikirim ke Penyelia</h5>
            <p class="text-muted small mb-2">Field wajib berikut belum diisi:</p>
            <ul id="modalValidasiWajibList" class="text-start small text-dark bg-light rounded-3 p-3 ps-4 mb-4"></ul>
            <div class="d-flex justify-content-center">
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">OK, Lengkapi</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk memperbarui panel info Alat Laboratorium
        function updateAlatInfo(selectElem) {
            var targetSelector = selectElem.getAttribute('data-target-info');
            if (!targetSelector) return;
            var container = document.querySelector(targetSelector);
            if (!container) return;

            var selectedOptions = Array.from(selectElem.selectedOptions);
            if (selectedOptions.length === 0) {
                container.innerHTML = '<div class="text-muted small fst-italic p-2 bg-white rounded border border-dashed"><i class="bi bi-info-circle me-1"></i>Belum ada alat laboratorium yang dipilih.</div>';
                return;
            }

            var html = '';
            selectedOptions.forEach(function(opt) {
                if (opt.disabled) return;
                var kode = opt.getAttribute('data-kode') || '-';
                var nama = opt.getAttribute('data-nama') || '-';
                var merk = opt.getAttribute('data-merk') || '-';
                var sw   = opt.getAttribute('data-software') || '-';
                var det  = opt.getAttribute('data-detektor') || '-';
                var rgn  = opt.getAttribute('data-ruangan') || '-';
                var adm  = opt.getAttribute('data-kondisi') || '-';

                html += '<div class="info-item-card card-alat">' +
                        '  <div class="info-item-title">' +
                        '    <span class="text-truncate fw-semibold"><i class="bi bi-cpu text-primary me-1"></i>' + escapeHtml(nama) + '</span>' +
                        '    <span class="badge bg-light text-muted border font-monospace flex-shrink-0" style="font-size: 0.70rem;">' + escapeHtml(kode) + '</span>' +
                        '  </div>' +
                        '  <div class="info-meta-chips">' +
                        (merk !== '-' ? '<span class="chip-item">Merk: <strong class="text-dark">' + escapeHtml(merk) + '</strong></span>' : '') +
                        (rgn !== '-' ? '<span class="chip-item">Ruang: <span class="text-dark">' + escapeHtml(rgn) + '</span></span>' : '') +
                        (sw !== '-' ? '<span class="chip-item">Software: <span class="text-dark">' + escapeHtml(sw) + '</span></span>' : '') +
                        (det !== '-' ? '<span class="chip-item">Detektor: <span class="text-dark">' + escapeHtml(det) + '</span></span>' : '') +
                        (adm !== '-' ? '<span class="chip-item">Kondisi: <span class="badge bg-success-subtle text-success py-0 px-1 border border-success-subtle">' + escapeHtml(adm) + '</span></span>' : '') +
                        '  </div>' +
                        '</div>';
            });
            container.innerHTML = html;

            // Auto-fill Merek & Tipe Alat ke field LCP (jika tersedia di tab-pane yang sama)
            var pane = selectElem.closest('.tab-pane');
            if (pane && selectedOptions.length > 0) {
                var primaryOpt = null;
                selectedOptions.forEach(function(opt) {
                    if (opt.disabled) return;
                    var nm = (opt.getAttribute('data-nama') || '').toUpperCase();
                    if (!primaryOpt || /HPLC|KCKT|GC|AAS|ICP|SPECTRO/.test(nm)) {
                        if (/HPLC|KCKT|GC|AAS|ICP|SPECTRO/.test(nm)) primaryOpt = opt;
                        else if (!primaryOpt) primaryOpt = opt;
                    }
                });
                if (primaryOpt) {
                    var rawMerk = (primaryOpt.getAttribute('data-merk') || '').trim();
                    var rawDet  = (primaryOpt.getAttribute('data-detektor') || '').trim();
                    if (rawMerk && rawMerk !== '-') {
                        var parts = rawMerk.split('/');
                        var merkVal = (parts[0] || '').trim();
                        var tipeVal = (parts.slice(1).join('/') || '').trim();
                        var inpMerk = pane.querySelector('input[name*="[merk_alat]"]');
                        var inpTipe = pane.querySelector('input[name*="[tipe_seri]"]');
                        if (inpMerk && merkVal) inpMerk.value = merkVal;
                        if (inpTipe && tipeVal) inpTipe.value = tipeVal;
                    }
                    if (rawDet && rawDet !== '-') {
                        var inpDet = pane.querySelector('select[name*="[detektor]"], input[name*="[detektor]"]');
                        if (inpDet && inpDet.tagName === 'SELECT') {
                            var matched = Array.from(inpDet.options).some(function(o) { return o.value === rawDet; });
                            if (matched) inpDet.value = rawDet;
                        } else if (inpDet) {
                            inpDet.value = rawDet;
                        }
                    }
                }
            }
        }

        // Fungsi untuk memperbarui panel info Reagen Laboratorium
        function updateReagenInfo(selectElem) {
            var targetSelector = selectElem.getAttribute('data-target-info');
            if (!targetSelector) return;
            var container = document.querySelector(targetSelector);
            if (!container) return;

            var selectedOptions = Array.from(selectElem.selectedOptions);
            if (selectedOptions.length === 0) {
                container.innerHTML = '<div class="text-muted small fst-italic p-2 bg-white rounded border border-dashed"><i class="bi bi-info-circle me-1"></i>Belum ada reagen yang dipilih.</div>';
                return;
            }

            var html = '';
            selectedOptions.forEach(function(opt) {
                if (opt.disabled) return;
                var kode    = opt.getAttribute('data-kode') || '-';
                var katalog = opt.getAttribute('data-katalog') || '-';
                var nama    = opt.getAttribute('data-nama') || '-';
                var merk    = opt.getAttribute('data-merk') || '-';
                var stok    = opt.getAttribute('data-stok') || '-';
                var jenis   = opt.getAttribute('data-jenis') || '-';
                var exp     = opt.getAttribute('data-exp') || '-';
                var isExp   = (exp !== '-' && new Date(exp) < new Date());

                html += '<div class="info-item-card card-reagen">' +
                        '  <div class="info-item-title">' +
                        '    <span class="text-truncate fw-semibold"><i class="bi bi-droplet-half text-info me-1"></i>' + escapeHtml(nama) + '</span>' +
                        (katalog !== '-' ? '<span class="badge bg-info-subtle text-info border border-info-subtle font-monospace flex-shrink-0" style="font-size: 0.70rem;">Kat: ' + escapeHtml(katalog) + '</span>' : '') +
                        '  </div>' +
                        '  <div class="info-meta-chips">' +
                        (kode !== '-' ? '<span class="chip-item">Kode: <span class="text-dark font-monospace">' + escapeHtml(kode) + '</span></span>' : '') +
                        (merk !== '-' ? '<span class="chip-item">Merk: <strong class="text-dark">' + escapeHtml(merk) + '</strong></span>' : '') +
                        (stok !== '-' ? '<span class="chip-item">Stok: <strong class="' + (stok.indexOf('0') === 0 ? 'text-secondary' : 'text-success') + '">' + escapeHtml(stok) + '</strong></span>' : '') +
                        (exp !== '-' ? '<span class="chip-item">Exp: <strong class="' + (isExp ? 'text-danger' : 'text-dark') + '">' + escapeHtml(exp) + '</strong></span>' : '') +
                        (jenis !== '-' ? '<span class="chip-item"><span class="badge bg-light text-secondary border py-0 px-1">' + escapeHtml(jenis) + '</span></span>' : '') +
                        '  </div>' +
                        '</div>';
            });
            container.innerHTML = html;

            // Auto-fill Merek & Tipe Alat ke field LCP (jika tersedia di tab-pane yang sama)
            var pane = selectElem.closest('.tab-pane');
            if (pane && selectedOptions.length > 0) {
                var primaryOpt = null;
                selectedOptions.forEach(function(opt) {
                    if (opt.disabled) return;
                    var nm = (opt.getAttribute('data-nama') || '').toUpperCase();
                    if (!primaryOpt || /HPLC|KCKT|GC|AAS|ICP|SPECTRO/.test(nm)) {
                        if (/HPLC|KCKT|GC|AAS|ICP|SPECTRO/.test(nm)) primaryOpt = opt;
                        else if (!primaryOpt) primaryOpt = opt;
                    }
                });
                if (primaryOpt) {
                    var rawMerk = (primaryOpt.getAttribute('data-merk') || '').trim();
                    var rawDet  = (primaryOpt.getAttribute('data-detektor') || '').trim();
                    if (rawMerk && rawMerk !== '-') {
                        var parts = rawMerk.split('/');
                        var merkVal = (parts[0] || '').trim();
                        var tipeVal = (parts.slice(1).join('/') || '').trim();
                        var inpMerk = pane.querySelector('input[name*="[merk_alat]"]');
                        var inpTipe = pane.querySelector('input[name*="[tipe_seri]"]');
                        if (inpMerk && merkVal) inpMerk.value = merkVal;
                        if (inpTipe && tipeVal) inpTipe.value = tipeVal;
                    }
                    if (rawDet && rawDet !== '-') {
                        var inpDet = pane.querySelector('select[name*="[detektor]"], input[name*="[detektor]"]');
                        if (inpDet && inpDet.tagName === 'SELECT') {
                            var matched = Array.from(inpDet.options).some(function(o) { return o.value === rawDet; });
                            if (matched) inpDet.value = rawDet;
                        } else if (inpDet) {
                            inpDet.value = rawDet;
                        }
                    }
                }
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // =========================================================================
        // Live Search Filter untuk Picker Alat & Reagen
        // =========================================================================
        function initSearchablePicker(box) {
            var searchInput = box.querySelector('.picker-search-input');
            var clearBtn    = box.querySelector('.btn-clear-picker-search');
            var selectElem  = box.querySelector('.searchable-picker-select');
            var emptyNotice = box.querySelector('.searchable-picker-empty');

            if (!searchInput || !selectElem) return;

            var allOptions = Array.from(selectElem.options);

            function filterOptions() {
                var query = searchInput.value.trim().toLowerCase();
                var visibleCount = 0;

                allOptions.forEach(function(opt) {
                    // Option status bawaan atau placeholder tidak difilter
                    if (opt.value === '' && opt.disabled) return;

                    var text = (opt.textContent || '').toLowerCase();
                    var match = (query === '' || text.indexOf(query) !== -1);

                    // Di multi-select standard browser, hidden / style.display = 'none' menyembunyikan option
                    if (match) {
                        opt.hidden = false;
                        opt.style.display = '';
                        visibleCount++;
                    } else {
                        opt.hidden = true;
                        opt.style.display = 'none';
                    }
                });

                if (clearBtn) {
                    clearBtn.style.display = query !== '' ? 'block' : 'none';
                }

                if (emptyNotice) {
                    emptyNotice.style.display = (visibleCount === 0 && allOptions.length > 0) ? 'block' : 'none';
                }
            }

            searchInput.addEventListener('input', filterOptions);

            if (clearBtn) {
                clearBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    searchInput.value = '';
                    searchInput.focus();
                    filterOptions();
                });
            }
        }

        // Fitur klik langsung toggle pilihan (tanpa perlu tekan Ctrl)
        function enableEasyMultiSelect(selectElem) {
            selectElem.addEventListener('mousedown', function(e) {
                var opt = e.target;
                if (!opt || opt.tagName !== 'OPTION' || opt.disabled) return;
                
                e.preventDefault(); // Mencegah perilaku default browser yang mereset pilihan lain jika tanpa Ctrl
                
                // Toggle status selected
                opt.selected = !opt.selected;
                
                // Fokuskan ke select agar keyboard navigation tetap hidup jika dibutuhkan
                selectElem.focus();
                
                // Trigger event change secara manual agar listener pembaruan panel info berjalan
                var evt = new Event('change', { bubbles: true });
                selectElem.dispatchEvent(evt);
            });
        }

        document.querySelectorAll('.select-alat-instrument, .select-reagen-material').forEach(function(el) {
            enableEasyMultiSelect(el);
        });

        // Inisialisasi semua picker alat & reagen di semua formulir
        document.querySelectorAll('.searchable-picker-box').forEach(function(box) {
            initSearchablePicker(box);
        });

        // Pasang event listener change pada semua select alat & reagen
        document.querySelectorAll('.select-alat-instrument').forEach(function(el) {
            el.addEventListener('change', function() { updateAlatInfo(this); });
            updateAlatInfo(el); // trigger awal saat halaman dimuat
        });

        document.querySelectorAll('.select-reagen-material').forEach(function(el) {
            el.addEventListener('change', function() { updateReagenInfo(this); });
            updateReagenInfo(el); // trigger awal saat halaman dimuat
        });

        // Handler combo dropdown + input manual (mis. Kolom Kromatografi)
        document.querySelectorAll('.select-or-custom-wrapper').forEach(function(wrap) {
            var sel = wrap.querySelector('.select-or-custom-dropdown');
            var inp = wrap.querySelector('.select-or-custom-input');
            if (!sel || !inp) return;
            sel.addEventListener('change', function() {
                if (this.value === '__CUSTOM__') {
                    inp.classList.remove('d-none');
                    inp.focus();
                } else {
                    inp.value = this.value;
                    if (this.value !== '') {
                        inp.classList.add('d-none');
                    }
                }
            });
        });

        // Handler cascading dropdown Jenis Alat Pengujian -> Jenis Pengujian / Metode Analisis (Poin 6 & 7)
        var alatMetodeMap = {
            'HPLC / KCKT': [
                'MA PPOM 53/PA/16 (KCKT - Siklamat)',
                'MA PPOM 16/PA/13 (KCKT UV/ELSD - Pemanis Simultan)',
                'MA PPOM 08/PA/13 (KCKT UV - Pengawet & Sakarin)',
                'KCKT - Kafein (MA PPOM 19/PA/15)',
                'KCKT - Pewarna Simultan',
                'Metode HPLC Lainnya'
            ],
            'LC-MS/MS': ['LC-MS/MS (03/PA/MA-PPPOMN/25)', 'Metode LC-MS/MS Lainnya'],
            'GC-MS': ['GC-MS (MA PPOMN)', 'Metode GC-MS Lainnya'],
            'AAS': ['AAS - Cemaran Logam', 'Metode AAS Lainnya'],
            'ICP-MS': ['ICP-MS - Cemaran Logam', 'Metode ICP-MS Lainnya'],
            'Spektrofotometri': ['Spektrofotometri UV-Vis', 'Metode Spektrofotometri Lainnya'],
            'Metode Lainnya': ['Metode Lainnya']
        };
        function syncMetodeByJenisAlat(selAlat) {
            var pane = selAlat.closest('.tab-pane');
            if (!pane) return;
            var selMetode = pane.querySelector('.select-metode-analisis-pilihan');
            if (!selMetode) return;
            var alatKey = selAlat.value || 'HPLC / KCKT';
            var opts = alatMetodeMap[alatKey] || ['Metode Lainnya'];
            var curVal = selMetode.value || selMetode.getAttribute('data-saved-val') || '';
            selMetode.innerHTML = '<option value="">-- Pilih Jenis Pengujian --</option>';
            opts.forEach(function(o) {
                var optEl = document.createElement('option');
                optEl.value = o;
                optEl.textContent = o;
                if (curVal === o) optEl.selected = true;
                selMetode.appendChild(optEl);
            });
            if (curVal && opts.indexOf(curVal) === -1 && selAlat.getAttribute('data-init-done') !== '1') {
                var extra = document.createElement('option');
                extra.value = curVal;
                extra.textContent = curVal;
                extra.selected = true;
                selMetode.appendChild(extra);
            }
            if (!selMetode.value && opts.length > 0 && selAlat.getAttribute('data-init-done') === '1') {
                selMetode.value = opts[0];
            }
            selAlat.setAttribute('data-init-done', '1');
        }
        function syncPustakaFromMetodeAnalisis(selMetode) {
            if (!selMetode) return;
            var pane = selMetode.closest('.tab-pane');
            if (!pane) return;
            var val = (selMetode.value || '').trim();
            if (!val) return;
            var extracted = val;
            if (val.indexOf('MA PPOM') !== -1) {
                var m1 = val.match(/(MA PPOM[^()]+)/i);
                if (m1) extracted = m1[1].trim();
            } else if (val.indexOf('LC-MS/MS') !== -1) {
                var m2 = val.match(/\(([^)]+)\)/);
                if (m2) extracted = m2[1].trim();
            }
            var inpPustaka = pane.querySelector('input[name*="[pustaka_metode]"]');
            if (inpPustaka) {
                inpPustaka.value = extracted;
            }
        }
        document.querySelectorAll('.select-jenis-alat-uji').forEach(function(sel) {
            sel.addEventListener('change', function() {
                syncMetodeByJenisAlat(this);
                var pane = this.closest('.tab-pane');
                var selM = pane ? pane.querySelector('.select-metode-analisis-pilihan') : null;
                if (selM) syncPustakaFromMetodeAnalisis(selM);
            });
            syncMetodeByJenisAlat(sel);
        });
        document.querySelectorAll('.select-metode-analisis-pilihan').forEach(function(selM) {
            selM.addEventListener('change', function() { syncPustakaFromMetodeAnalisis(this); });
            syncPustakaFromMetodeAnalisis(selM);
        });

        // Helper untuk parse float yang aman dari koma (format Indonesia seperti 432,49) maupun titik
        function parseNum(val) {
            if (val === undefined || val === null) return 0;
            if (typeof val === 'number') return isNaN(val) ? 0 : val;
            var str = val.toString().trim();
            if (!str) return 0;
            // Ganti koma dengan titik jika koma dipakai sebagai pemisah desimal
            str = str.replace(',', '.');
            var num = parseFloat(str);
            return isNaN(num) ? 0 : num;
        }

        // =========================================================================
        // MESIN EVALUASI KESIMPULAN OTOMATIS BERDASARKAN SPESIFIKASI & METODE
        // Otomatis menetapkan 'Memenuhi Syarat (MS)' atau 'Tidak Memenuhi Syarat (TMS)'
        // =========================================================================

        /**
         * Escape HTML string
         */
        function safeHtml(str) {
            if (!str) return '';
            // Unescape entitas lama jika sebelumnya tersimpan sebagai entity
            var unescaped = String(str)
                .replace(/&lt;/gi, '<')
                .replace(/&gt;/gi, '>')
                .replace(/&amp;/gi, '&')
                .replace(/&quot;/gi, '"')
                .replace(/&#039;/gi, "'");
            return unescaped
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        /**
         * Mengupdate nilai dropdown kesimpulan, badge status tampilan, dan box keterangan kriteria
         */
        function setKesimpulanOtomatis(formId, kesimpulan, alasan) {
            var pane = document.getElementById('tab-pane-' + formId);
            if (!pane) return;

            var selectKes = document.getElementById('kesimpulan_' + formId);
            var badgeKes = document.getElementById('badge_kesimpulan_' + formId);
            var alertBox = document.getElementById('alert_kriteria_' + formId);

            if (selectKes) {
                var prevVal = selectKes.value;
                selectKes.value = kesimpulan;

                // Visual styling pada dropdown kesimpulan
                selectKes.classList.remove('is-valid', 'is-invalid');
                if (kesimpulan === 'Memenuhi Syarat (MS)') {
                    selectKes.classList.add('is-valid');
                    selectKes.style.borderColor = '#198754';
                    selectKes.style.backgroundColor = '#f0fdf4';
                    selectKes.style.color = '#15803d';
                } else if (kesimpulan === 'Tidak Memenuhi Syarat (TMS)') {
                    selectKes.classList.add('is-invalid');
                    selectKes.style.borderColor = '#dc3545';
                    selectKes.style.backgroundColor = '#fef2f2';
                    selectKes.style.color = '#b91c1c';
                } else {
                    selectKes.style.borderColor = '';
                    selectKes.style.backgroundColor = '';
                    selectKes.style.color = '';
                }

                if (prevVal !== kesimpulan) {
                    selectKes.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            if (badgeKes) {
                badgeKes.textContent = kesimpulan;
                badgeKes.classList.remove('bg-success', 'bg-danger', 'bg-secondary', 'bg-warning');
                if (kesimpulan === 'Memenuhi Syarat (MS)') {
                    badgeKes.classList.add('bg-success');
                } else if (kesimpulan === 'Tidak Memenuhi Syarat (TMS)') {
                    badgeKes.classList.add('bg-danger');
                } else {
                    badgeKes.classList.add('bg-secondary');
                }
                if (alasan) {
                    badgeKes.setAttribute('title', alasan);
                }
            }

            // Sinkronkan juga ke select kesimpulan internal template jika ada
            var innerSelects = pane.querySelectorAll('select[name*="[kesimpulan]"]');
            innerSelects.forEach(function(sel) {
                if (sel.id !== 'kesimpulan_' + formId) {
                    sel.value = kesimpulan;
                }
            });

            // Tampilkan alert box keterangan kriteria otomatis
            if (alertBox && alasan) {
                var isMS = (kesimpulan === 'Memenuhi Syarat (MS)');
                alertBox.style.display = 'block';
                alertBox.style.backgroundColor = isMS ? '#f0fdf4' : '#fef2f2';
                alertBox.style.border = isMS ? '1px solid #bbf7d0' : '1px solid #fecaca';
                alertBox.style.color = isMS ? '#166534' : '#991b1b';
                alertBox.innerHTML = '<i class="bi ' + (isMS ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger') + ' me-1"></i> ' +
                    '<strong>Evaluasi Kriteria:</strong> ' + safeHtml(alasan);
            }
        }

        /**
         * Evaluasi kesimpulan untuk satu form tab pane berdasarkan template & persyaratan monografi
         */
        function evaluasiKesimpulanPane(pane) {
            if (!pane) return;
            var formId = pane.getAttribute('data-form-id');
            var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
            var namaTpl = (pane.getAttribute('data-nama-template') || '').toLowerCase();
            var syaratStr = (pane.getAttribute('data-syarat') || '').replace(/,/g, '.');
            var paramStr = (pane.getAttribute('data-parameter') || '').toLowerCase();

            // 0. FORM IDENTIFIKASI (Kualitatif: Positif/Negatif)
            var isIdent = (pane.getAttribute('data-is-identifikasi') === '1') || paramStr.indexOf('identifikasi') !== -1 || namaTpl.indexOf('identifikasi') !== -1;
            if (isIdent) {
                evaluasiIdentifikasi(pane, formId);
                return;
            }

            // 1. FORM DISOLUSI (OB-KIM-06 atau nama / parameter mengandung disolusi)
            if (kodeTpl === 'OB-KIM-06' || namaTpl.indexOf('disolusi') !== -1 || paramStr.indexOf('disolusi') !== -1) {
                evaluasiDisolusi(pane, formId, syaratStr);
                return;
            }

            // 2. KERAGAMAN BOBOT (OB-KIM-02) & KESERAGAMAN KANDUNGAN (OB-KIM-03)
            if (kodeTpl === 'OB-KIM-02' || kodeTpl === 'OB-KIM-03' || namaTpl.indexOf('keragaman bobot') !== -1 || namaTpl.indexOf('keseragaman kandungan') !== -1) {
                evaluasiKeseragamanSediaan(pane, formId);
                return;
            }

            // 2b. KCKT KAFEIN, PEWARNA SIMULTAN & ICP-MS PANGAN — Kesimpulan ditentukan analis berdasarkan batas cemaran/persyaratan PBPOM/SNI
            if (kodeTpl === 'PANG-KIM-05' || kodeTpl === 'PANG-KIM-06' || kodeTpl === 'PANG-KIM-07' || kodeTpl === 'PANG-KIM-08' || kodeTpl === 'KOS-KIM-08' || kodeTpl === 'KOS-KIM-09' || kodeTpl === 'KOS-KIM-10') {
                return;
            }

            // 3. PENETAPAN KADAR (OB-KIM-05 Spektro, OB-KIM-08 HPLC, OB-KIM-01 Titrimetri, atau parameter kadar)
            if (kodeTpl === 'OB-KIM-05' || kodeTpl === 'OB-KIM-08' || kodeTpl === 'OB-KIM-01' || namaTpl.indexOf('kadar') !== -1 || paramStr.indexOf('kadar') !== -1) {
                evaluasiPenetapanKadar(pane, formId, syaratStr, kodeTpl);
                return;
            }

            // 4. PENETAPAN pH (OB-KIM-11 atau parameter pH)
            if (kodeTpl === 'OB-KIM-11' || namaTpl.indexOf('ph') !== -1 || paramStr.indexOf('ph') !== -1) {
                evaluasiPH(pane, formId, syaratStr);
                return;
            }

            // 5. WAKTU HANCUR (OB-KIM-04 atau parameter waktu hancur)
            if (kodeTpl === 'OB-KIM-04' || namaTpl.indexOf('waktu hancur') !== -1 || paramStr.indexOf('waktu hancur') !== -1) {
                evaluasiWaktuHancur(pane, formId, syaratStr);
                return;
            }

            // 6. BOBOT JENIS (OB-KIM-12 atau parameter bobot jenis)
            if (kodeTpl === 'OB-KIM-12' || namaTpl.indexOf('bobot jenis') !== -1 || paramStr.indexOf('bobot jenis') !== -1) {
                evaluasiBobotJenis(pane, formId, syaratStr);
                return;
            }

            // 7. Generic Fallback Evaluasi untuk form lainnya
            evaluasiGeneric(pane, formId, syaratStr);
        }

        /**
         * Mengatur visibilitas seksi tahap pengujian opsional (Tahap 2 Keragaman Bobot, Tahap S2 Disolusi, Tahap S3 Disolusi)
         * Jika trigger dipilih 'Ya', tampilkan item kondisional; jika 'Tidak', sembunyikan.
         */
        function updateTahapVisibility(pane) {
            if (!pane) return;

            // 1. Seksi Tahap 2 (OB-KIM-02 Keragaman Bobot & OB-KIM-03 Keseragaman Kandungan)
            var secTahap2 = pane.querySelector('[data-section-id="tahap_2"]');
            if (secTahap2) {
                var trigT2 = secTahap2.querySelector('.select-tahap-trigger') || pane.querySelector('select[name*="[lakukan_tahap2]"]');
                var isAktifT2 = trigT2 && trigT2.value === 'Ya';
                var condItemsT2 = secTahap2.querySelectorAll('.tahap-conditional-item');
                condItemsT2.forEach(function(el) {
                    el.style.display = isAktifT2 ? '' : 'none';
                });
                var wrapT2 = secTahap2.querySelector('.control-tahap-wrapper');
                if (wrapT2) {
                    if (isAktifT2) {
                        wrapT2.classList.remove('bg-light', 'border-secondary');
                        wrapT2.classList.add('bg-light-primary', 'border-primary');
                    } else {
                        wrapT2.classList.remove('bg-light-primary', 'border-primary');
                        wrapT2.classList.add('bg-light', 'border-secondary');
                    }
                }
            }

            // 2. Seksi Data Tahap S2 (OB-KIM-06 Disolusi)
            var secS2 = pane.querySelector('[data-section-id="data_tahap_s2"]');
            if (secS2) {
                var trigS2 = secS2.querySelector('.select-tahap-trigger') || pane.querySelector('select[name*="[lakukan_tahap_s2]"]');
                var isAktifS2 = trigS2 && trigS2.value === 'Ya';
                var condItemsS2 = secS2.querySelectorAll('.tahap-conditional-item');
                condItemsS2.forEach(function(el) {
                    el.style.display = isAktifS2 ? '' : 'none';
                });
                var wrapS2 = secS2.querySelector('.control-tahap-wrapper');
                if (wrapS2) {
                    if (isAktifS2) {
                        wrapS2.classList.remove('bg-light', 'border-secondary');
                        wrapS2.classList.add('bg-light-primary', 'border-primary');
                    } else {
                        wrapS2.classList.remove('bg-light-primary', 'border-primary');
                        wrapS2.classList.add('bg-light', 'border-secondary');
                    }
                }
            }

            // 3. Seksi Data Tahap S3 (OB-KIM-06 Disolusi)
            var secS3 = pane.querySelector('[data-section-id="data_tahap_s3"]');
            if (secS3) {
                var trigS3 = secS3.querySelector('.select-tahap-trigger') || pane.querySelector('select[name*="[lakukan_tahap_s3]"]');
                var isAktifS3 = trigS3 && trigS3.value === 'Ya';
                var condItemsS3 = secS3.querySelectorAll('.tahap-conditional-item');
                condItemsS3.forEach(function(el) {
                    el.style.display = isAktifS3 ? '' : 'none';
                });
                var wrapS3 = secS3.querySelector('.control-tahap-wrapper');
                if (wrapS3) {
                    if (isAktifS3) {
                        wrapS3.classList.remove('bg-light', 'border-secondary');
                        wrapS3.classList.add('bg-light-primary', 'border-primary');
                    } else {
                        wrapS3.classList.remove('bg-light-primary', 'border-primary');
                        wrapS3.classList.add('bg-light', 'border-secondary');
                    }
                }
            }

            // 4. Seksi Spiked Sample Pangan (PANG-KIM-03)
            var secSpikePangan = pane.querySelector('[data-section-id="tabel_spiked_sample_pangan"]');
            if (secSpikePangan) {
                var trigSp = secSpikePangan.querySelector('.select-tahap-trigger') || pane.querySelector('select[name*="[gunakan_spike]"]');
                if (trigSp) {
                    var isAktifSp = (trigSp.value === 'Ya');
                    secSpikePangan.querySelectorAll('.tahap-conditional-item').forEach(function(el) {
                        el.style.display = isAktifSp ? '' : 'none';
                    });
                    var wrapSp = secSpikePangan.querySelector('.control-tahap-wrapper');
                    if (wrapSp) {
                        wrapSp.classList.toggle('bg-light-primary', isAktifSp);
                        wrapSp.classList.toggle('border-primary', isAktifSp);
                        wrapSp.classList.toggle('bg-light', !isAktifSp);
                        wrapSp.classList.toggle('border-secondary', !isAktifSp);
                    }
                }
            }
        }

        /**
         * Evaluasi Disolusi Bertahap (Farmakope Indonesia Edisi VI / BPOM)
         * Tahap S1 (6 bejana): Tiap unit >= Q + 5%
         * Jika S1 TMS: Otomatis tampilkan tabel Tahap S2 (Poin B.2 Notulensi 28 Okt 2026)
         * Tahap S2 (12 unit total): Rata-rata 12 unit >= Q dan tidak ada unit < Q - 15%
         * Jika S2 TMS: Otomatis tampilkan tabel Tahap S3 (Bejana 13-24)
         * Tahap S3 (24 unit total): Rata-rata 24 unit >= Q, tidak lebih dari 2 unit < Q - 15%, dan tidak ada unit < Q - 25%
         */
        /**
         * Evaluasi kesimpulan untuk Formulir Identifikasi (Kualitatif: Positif/Negatif)
         */
        function evaluasiIdentifikasi(pane, formId) {
            var valUji = pane.querySelector('select[name*="[hasil_identifikasi]"], input[name*="[hasil_identifikasi]"], select[name*="[hasil_uji]"], input[name*="[hasil_uji]"]');
            if (!valUji) return;
            var val = (valUji.value || '').trim().toLowerCase();
            if (!val) return;
            if (val === 'positif' || val === 'sesuai' || val === 'memenuhi syarat' || val === 'ms' || val.indexOf('positif') !== -1 || val.indexOf('sesuai') !== -1) {
                setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', 'Hasil pengujian identifikasi kualitatif: ' + (valUji.value || 'Positif') + ' (Memenuhi Syarat).');
            } else if (val === 'negatif' || val === 'tidak sesuai' || val === 'tidak memenuhi syarat' || val === 'tms' || val.indexOf('negatif') !== -1 || val.indexOf('tidak') !== -1) {
                setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', 'Hasil pengujian identifikasi kualitatif: ' + (valUji.value || 'Negatif') + ' (Tidak Memenuhi Syarat).');
            }
        }

        function evaluasiDisolusi(pane, formId, syaratStr) {
            // Ambil toleransi Q dari input atau teks syarat monografi
            var qInput = pane.querySelector('input[name*="[toleransi_q]"]');
            var Q = 80; // default toleransi Q = 80%
            if (qInput && qInput.value.trim() !== '') {
                var mQ = qInput.value.match(/(\d+(?:\.\d+)?)/);
                if (mQ) Q = parseFloat(mQ[1]);
            } else if (syaratStr) {
                var mQ2 = syaratStr.match(/Q\s*[:=]\s*(\d+(?:\.\d+)?)/i) || syaratStr.match(/(\d+(?:\.\d+)?)\s*%\s*\(?Q\)?/i);
                if (mQ2) Q = parseFloat(mQ2[1]);
            }

            var batasS1 = Q + 5; // Batas kriteria penerimaan S1 (tiap unit >= Q + 5%)

            // 1. Ambil data persen terlarut Tahap S1 (Bejana 1 - 6)
            var valsS1 = [];
            for (var b = 0; b < 6; b++) {
                var dxEl = pane.querySelector('input[name*="[tabel_s1][' + b + '][persen_terlarut]"]');
                if (dxEl && dxEl.value.trim() !== '') {
                    var v = parseFloat(dxEl.value.replace(',', '.'));
                    if (!isNaN(v) && v > 0) valsS1.push(v);
                }
            }

            if (valsS1.length === 0) {
                return; // Belum ada data perhitungan disolusi S1
            }

            var minValS1 = Math.min.apply(null, valsS1);
            var sumS1 = valsS1.reduce(function(a, c) { return a + c; }, 0);
            var meanValS1 = sumS1 / valsS1.length;

            // Trigger element untuk S2 & S3
            var trigS2 = pane.querySelector('select[name*="[lakukan_tahap_s2]"]');
            var trigS3 = pane.querySelector('select[name*="[lakukan_tahap_s3]"]');

            // KASUS 1: Tahap S1 Memenuhi Syarat (Seluruh 6 unit >= Q + 5%)
            if (valsS1.length >= 6 && minValS1 >= batasS1) {
                var alasanMS_S1 = 'Kriteria Tahap S1: Seluruh 6 unit terlarut memenuhi batas penerimaan ≥ Q + 5% (' + batasS1.toFixed(1) + '%, toleransi Q = ' + Q + '%). Nilai terendah: ' + minValS1.toFixed(2) + '%, Rata-rata: ' + meanValS1.toFixed(2) + '%. Status otomatis: Memenuhi Syarat (MS).';
                setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', alasanMS_S1);

                // Sesuai Poin B.3: Jika tahap 1 telah memenuhi persyaratan, tahap 2 opsional dan tidak ditampilkan
                if (trigS2 && trigS2.value !== 'Tidak') {
                    // Hanya reset jika belum ada pengisian manual S2
                    var valsS2_cek = [];
                    for (var s2 = 0; s2 < 6; s2++) {
                        var el2 = pane.querySelector('input[name*="[tabel_s2][' + s2 + '][persen_terlarut]"]');
                        if (el2 && el2.value.trim() !== '') valsS2_cek.push(parseFloat(el2.value));
                    }
                    if (valsS2_cek.length === 0) {
                        trigS2.value = 'Tidak';
                        if (trigS3) trigS3.value = 'Tidak';
                        updateTahapVisibility(pane);
                    }
                }
                return;
            }

            // KASUS 2: Tahap S1 Tidak Memenuhi Syarat (Ada unit < Q + 5%)
            if (minValS1 < batasS1) {
                // Sesuai Poin B.2: Sistem otomatis menampilkan tabel pengujian tahap S2
                if (trigS2 && trigS2.value !== 'Ya') {
                    trigS2.value = 'Ya';
                    updateTahapVisibility(pane);
                }

                // Ambil data persen terlarut Tahap S2 (Bejana 7 - 12)
                var valsS2 = [];
                for (var b2 = 0; b2 < 6; b2++) {
                    var dxEl2 = pane.querySelector('input[name*="[tabel_s2][' + b2 + '][persen_terlarut]"]');
                    if (dxEl2 && dxEl2.value.trim() !== '') {
                        var v2 = parseFloat(dxEl2.value.replace(',', '.'));
                        if (!isNaN(v2) && v2 > 0) valsS2.push(v2);
                    }
                }

                // Jika data Tahap S2 belum diisi lengkap (total 12 unit belum ada)
                if (valsS2.length < 6) {
                    var alasanTMS_S1 = 'Kriteria Tahap S1: Nilai terendah (' + minValS1.toFixed(2) + '%) tidak memenuhi batas penerimaan Q + 5% (' + batasS1.toFixed(1) + '%, toleransi Q = ' + Q + '%). Status: Tidak Memenuhi Syarat (TMS). Sistem secara otomatis mengaktifkan tabel pengujian Tahap S2 (Bejana 7 - 12). Harap lengkapi pengujian Tahap S2.';
                    setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', alasanTMS_S1);
                    return;
                }

                // Evaluasi Tahap S2 (Total 12 Unit: Bejana 1 - 12)
                var all12 = valsS1.concat(valsS2);
                var sum12 = all12.reduce(function(a, c) { return a + c; }, 0);
                var mean12 = sum12 / all12.length;
                var minVal12 = Math.min.apply(null, all12);
                var batasBawahS2 = Q - 15; // Tidak ada unit < Q - 15%

                // S2 Memenuhi Syarat: Rata-rata 12 unit >= Q DAN tidak ada unit < Q - 15%
                if (mean12 >= Q && minVal12 >= batasBawahS2) {
                    var alasanMS_S2 = 'Kriteria Tahap S2 (12 Unit): Rata-rata 12 unit (' + mean12.toFixed(2) + '%) ≥ Q (' + Q + '%) dan tidak ada unit < Q - 15% (' + batasBawahS2.toFixed(1) + '%). Nilai terendah 12 unit: ' + minVal12.toFixed(2) + '%. Status otomatis: Memenuhi Syarat (MS).';
                    setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', alasanMS_S2);

                    if (trigS3 && trigS3.value !== 'Tidak') {
                        trigS3.value = 'Tidak';
                        updateTahapVisibility(pane);
                    }
                    return;
                }

                // S2 Tidak Memenuhi Syarat: Rata-rata 12 unit < Q ATAU ada unit < Q - 15%
                // Sesuai Poin B.2: Otomatis tampilkan tabel pengujian tahap S3 (Bejana 13 - 24)
                if (trigS3 && trigS3.value !== 'Ya') {
                    trigS3.value = 'Ya';
                    updateTahapVisibility(pane);
                }

                // Ambil data persen terlarut Tahap S3 (Bejana 13 - 24)
                var valsS3 = [];
                for (var b3 = 0; b3 < 12; b3++) {
                    var dxEl3 = pane.querySelector('input[name*="[tabel_s3][' + b3 + '][persen_terlarut]"]');
                    if (dxEl3 && dxEl3.value.trim() !== '') {
                        var v3 = parseFloat(dxEl3.value.replace(',', '.'));
                        if (!isNaN(v3) && v3 > 0) valsS3.push(v3);
                    }
                }

                // Jika data Tahap S3 belum diisi lengkap (total 24 unit belum ada)
                if (valsS3.length < 12) {
                    var alasanTMS_S2 = 'Kriteria Tahap S2: Rata-rata 12 unit (' + mean12.toFixed(2) + '%) < Q (' + Q + '%) atau ada unit < Q - 15% (' + batasBawahS2.toFixed(1) + '%, nilai terendah: ' + minVal12.toFixed(2) + '%). Status: Tidak Memenuhi Syarat (TMS). Sistem secara otomatis mengaktifkan tabel pengujian Tahap S3 (Bejana 13 - 24). Harap lengkapi pengujian Tahap S3.';
                    setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', alasanTMS_S2);
                    return;
                }

                // Evaluasi Tahap S3 (Total 24 Unit: Bejana 1 - 24)
                var all24 = all12.concat(valsS3);
                var sum24 = all24.reduce(function(a, c) { return a + c; }, 0);
                var mean24 = sum24 / all24.length;
                var minVal24 = Math.min.apply(null, all24);
                var batasBawahS3_15 = Q - 15;
                var batasBawahS3_25 = Q - 25;

                var unitBawah15 = 0;
                var unitBawah25 = 0;
                for (var u = 0; u < all24.length; u++) {
                    if (all24[u] < batasBawahS3_15) unitBawah15++;
                    if (all24[u] < batasBawahS3_25) unitBawah25++;
                }

                // Kriteria S3 (FI VI):
                // 1. Rata-rata 24 unit >= Q
                // 2. Tidak lebih dari 2 unit < Q - 15%
                // 3. Tidak ada satupun unit < Q - 25%
                if (mean24 >= Q && unitBawah15 <= 2 && unitBawah25 === 0) {
                    var alasanMS_S3 = 'Kriteria Tahap S3 (24 Unit): Rata-rata 24 unit (' + mean24.toFixed(2) + '%) ≥ Q (' + Q + '%), unit < Q - 15% berjumlah ' + unitBawah15 + ' (syarat ≤ 2), dan tidak ada unit < Q - 25%. Nilai terendah: ' + minVal24.toFixed(2) + '%. Status otomatis: Memenuhi Syarat (MS).';
                    setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', alasanMS_S3);
                } else {
                    var alasanTMS_S3 = 'Kriteria Tahap S3 (24 Unit): Rata-rata 24 unit (' + mean24.toFixed(2) + '%) atau distribusi toleransi tidak memenuhi syarat (unit < Q-15%: ' + unitBawah15 + ', unit < Q-25%: ' + unitBawah25 + '). Status otomatis: Tidak Memenuhi Syarat (TMS).';
                    setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', alasanTMS_S3);
                }
            }
        }

        /**
         * Evaluasi Keragaman Bobot (OB-KIM-02) & Keseragaman Kandungan (OB-KIM-03)
         * Kriteria Penerimaan Farmakope Indonesia (Acceptance Value / AV):
         * Tahap 1 (n=10): L1 = AV <= 15.0% -> Memenuhi Syarat (MS)
         * Jika Tahap 1 AV > 15.0%: Otomatis tampilkan tabel pengujian Tahap 2 (No. 11 - 30) (Poin B.2)
         * Tahap 2 (n=30): L2 = AV <= 25.0% -> Memenuhi Syarat (MS)
         */
        function evaluasiKeseragamanSediaan(pane, formId) {
            var avInput = pane.querySelector('input[name*="[nilai_av]"]');
            if (!avInput || avInput.value.trim() === '') return;
            var AV = parseFloat(avInput.value.replace(',', '.'));
            if (isNaN(AV)) return;

            var trigT2 = pane.querySelector('select[name*="[lakukan_tahap2]"]');
            var isAktifT2 = trigT2 && trigT2.value === 'Ya';

            // Cek apakah data Tahap 2 sudah diisi (ada nilai di input x_rerata_30 atau sd_30)
            var x30Input = pane.querySelector('input[name*="[x_rerata_30]"]');
            var hasDataTahap2 = isAktifT2 && x30Input && x30Input.value.trim() !== '' && parseFloat(x30Input.value) > 0;

            if (hasDataTahap2) {
                // Evaluasi Tahap 2 (30 Satuan Sediaan)
                // Kriteria L2 Farmakope Indonesia VI: AV <= 25.0%
                if (AV <= 25.0) {
                    var alasanMS_T2 = 'Kriteria Tahap 2 (30 Satuan Sediaan): Nilai Penerimaan (AV = ' + AV.toFixed(2) + '%) ≤ 25.0% (Kriteria L2 Farmakope Indonesia Memenuhi Syarat).';
                    setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', alasanMS_T2);
                } else {
                    var alasanTMS_T2 = 'Kriteria Tahap 2 (30 Satuan Sediaan): Nilai Penerimaan (AV = ' + AV.toFixed(2) + '%) > 25.0% (Melebihi batas L2 25.0%). Status otomatis: Tidak Memenuhi Syarat (TMS).';
                    setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', alasanTMS_T2);
                }
            } else {
                // Evaluasi Tahap 1 (10 Satuan Sediaan)
                // Kriteria L1 Farmakope Indonesia VI: AV <= 15.0%
                if (AV <= 15.0) {
                    var alasanMS_T1 = 'Kriteria Tahap 1 (10 Satuan Sediaan): Nilai Penerimaan (AV = ' + AV.toFixed(2) + '%) ≤ 15.0% (Kriteria L1 Farmakope Indonesia Memenuhi Syarat).';
                    setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', alasanMS_T1);

                    // Sesuai Poin B.3: Jika tahap 1 telah memenuhi persyaratan, tahap 2 opsional dan disembunyikan
                    if (trigT2 && trigT2.value !== 'Tidak') {
                        trigT2.value = 'Tidak';
                        updateTahapVisibility(pane);
                    }
                } else {
                    // Tahap 1 TMS (AV > 15.0%)
                    // Sesuai Poin B.2: Otomatis tampilkan tabel pengujian Tahap 2 (No. 11 - 30)
                    if (trigT2 && trigT2.value !== 'Ya') {
                        trigT2.value = 'Ya';
                        updateTahapVisibility(pane);
                    }

                    var alasanTMS_T1 = 'Kriteria Tahap 1 (10 Satuan Sediaan): Nilai Penerimaan (AV = ' + AV.toFixed(2) + '%) > 15.0% (Melebihi batas toleransi L1 15.0%). Status: Tidak Memenuhi Syarat (TMS). Sistem secara otomatis mengaktifkan tabel pengujian Tahap 2 (20 satuan sediaan tambahan No. 11 - 30, total 30). Harap lengkapi pengujian Tahap 2.';
                    setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', alasanTMS_T1);
                }
            }
        }

        /**
         * Evaluasi Penetapan Kadar (Spektrofotometri, HPLC, Titrimetri)
         * Membandingkan kadar rata-rata (%) terhadap rentang spesifikasi monografi
         * dan presisi RPD terhadap Horwitz jika tersedia
         */
        function evaluasiPenetapanKadar(pane, formId, syaratStr, kodeTpl) {
            var kadarInp = pane.querySelector('input[name*="[kadar_rata_rata_persen]"], input[name*="[kadar_rata_persen]"], input[name*="[kadar_rata_rata]"], input[name*="[kadar_hasil_uji]"]');
            if (!kadarInp || kadarInp.value.trim() === '') return;
            var kadar = parseFloat(kadarInp.value.replace(',', '.'));
            if (isNaN(kadar) || kadar <= 0) return;

            // Batas default jika tidak tercantum di database
            var minKadar = 90.0;
            var maxKadar = 110.0;

            // Parsing rentang dari teks syarat monografi
            var rentangMatch = syaratStr.match(/(\d+(?:\.\d+)?)\s*(?:%|\s)*(?:-|sampai|dan|–)\s*(\d+(?:\.\d+)?)\s*%/i) ||
                               syaratStr.match(/(\d+(?:\.\d+)?)\s*(?:-|–)\s*(\d+(?:\.\d+)?)/i);
            if (rentangMatch) {
                minKadar = parseFloat(rentangMatch[1]);
                maxKadar = parseFloat(rentangMatch[2]);
            } else {
                var minMatch = syaratStr.match(/(?:tidak kurang dari|minimal|min\.?|>=|≥)\s*(\d+(?:\.\d+)?)/i);
                var maxMatch = syaratStr.match(/(?:tidak lebih dari|maksimal|maks\.?|<=|≤)\s*(\d+(?:\.\d+)?)/i);
                if (minMatch) minKadar = parseFloat(minMatch[1]);
                if (maxMatch) maxKadar = parseFloat(maxMatch[1]);
            }

            // Periksa RPD dan Horwitz jika ada
            var rpdInp = pane.querySelector('input[name*="[rpd_hitung]"], input[name*="[nilai_rpd]"]');
            var horwInp = pane.querySelector('input[name*="[syarat_rpd_horwitz]"], input[name*="[syarat_horwitz]"]');
            var rpd = (rpdInp && rpdInp.value) ? parseFloat(rpdInp.value.replace(',', '.')) : null;
            var horw = (horwInp && horwInp.value) ? parseFloat(horwInp.value.replace(',', '.')) : null;

            if (kadar < minKadar || kadar > maxKadar) {
                var alasanTMS = 'Kadar rata-rata (' + kadar.toFixed(2) + '%) berada di luar rentang spesifikasi (' + minKadar + '% - ' + maxKadar + '%). Status otomatis: Tidak Memenuhi Syarat (TMS).';
                setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', alasanTMS);
            } else {
                if (rpd !== null && horw !== null && !isNaN(rpd) && !isNaN(horw) && rpd > horw) {
                    var alasanRPD = 'Kadar rata-rata (' + kadar.toFixed(2) + '%) masuk rentang spesifikasi (' + minKadar + '% - ' + maxKadar + '%), namun presisi RPD (' + rpd.toFixed(2) + '%) melebihi batas Horwitz (' + horw.toFixed(2) + '%). Status otomatis: TMS.';
                    setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', alasanRPD);
                } else {
                    var rpdKet = (rpd !== null && !isNaN(rpd)) ? ' RPD (' + rpd.toFixed(2) + '%) memenuhi syarat.' : '';
                    var alasanMS = 'Kadar rata-rata (' + kadar.toFixed(2) + '%) memenuhi rentang spesifikasi (' + minKadar + '% - ' + maxKadar + '%).' + rpdKet + ' Status otomatis: Memenuhi Syarat (MS).';
                    setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', alasanMS);
                }
            }
        }

        /**
         * Evaluasi Penetapan pH (OB-KIM-11)
         */
        function evaluasiPH(pane, formId, syaratStr) {
            var phInp = pane.querySelector('input[name*="[ph_rata_rata]"]');
            if (!phInp || phInp.value.trim() === '') return;
            var phVal = parseFloat(phInp.value.replace(',', '.'));
            if (isNaN(phVal)) return;

            var minPH = 4.0;
            var maxPH = 7.0;
            var rentangPH = syaratStr.match(/(\d+(?:\.\d+)?)\s*(?:-|sampai|dan|–)\s*(\d+(?:\.\d+)?)/i);
            if (rentangPH) {
                minPH = parseFloat(rentangPH[1]);
                maxPH = parseFloat(rentangPH[2]);
            }

            if (phVal >= minPH && phVal <= maxPH) {
                setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', 'pH rata-rata (' + phVal.toFixed(2) + ') memenuhi rentang spesifikasi (' + minPH + ' - ' + maxPH + ').');
            } else {
                setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', 'pH rata-rata (' + phVal.toFixed(2) + ') di luar rentang spesifikasi (' + minPH + ' - ' + maxPH + ').');
            }
        }

        /**
         * Evaluasi Waktu Hancur (OB-KIM-04)
         */
        function evaluasiWaktuHancur(pane, formId, syaratStr) {
            var wInp = pane.querySelector('input[name*="[waktu_hancur]"], input[name*="[waktu_menit]"]');
            if (!wInp || wInp.value.trim() === '') return;
            var wVal = parseFloat(wInp.value.replace(',', '.'));
            if (isNaN(wVal)) return;

            var maxWaktu = 15; // default 15 menit
            var matchMax = syaratStr.match(/(?:tidak lebih dari|maksimal|maks\.?|<=|≤)\s*(\d+(?:\.\d+)?)\s*(?:menit)?/i) ||
                           syaratStr.match(/(\d+(?:\.\d+)?)\s*menit/i);
            if (matchMax) maxWaktu = parseFloat(matchMax[1]);

            if (wVal <= maxWaktu) {
                setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', 'Waktu hancur (' + wVal + ' menit) ≤ batas spesifikasi (' + maxWaktu + ' menit).');
            } else {
                setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', 'Waktu hancur (' + wVal + ' menit) melebihi batas spesifikasi (' + maxWaktu + ' menit).');
            }
        }

        /**
         * Evaluasi Penetapan Bobot Jenis (OB-KIM-12)
         */
        function evaluasiBobotJenis(pane, formId, syaratStr) {
            var bjInp = pane.querySelector('input[name*="[nilai_bobot_jenis]"]');
            if (!bjInp || bjInp.value.trim() === '') return;
            var bjVal = parseFloat(bjInp.value.replace(',', '.'));
            if (isNaN(bjVal)) return;

            var minBJ = 1.0;
            var maxBJ = 1.2;
            var matchBJ = syaratStr.match(/(\d+(?:\.\d+)?)\s*(?:-|sampai|dan|–)\s*(\d+(?:\.\d+)?)/i);
            if (matchBJ) {
                minBJ = parseFloat(matchBJ[1]);
                maxBJ = parseFloat(matchBJ[2]);
            }

            if (bjVal >= minBJ && bjVal <= maxBJ) {
                setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', 'Bobot jenis (' + bjVal.toFixed(4) + ') memenuhi rentang spesifikasi (' + minBJ + ' - ' + maxBJ + ').');
            } else {
                setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', 'Bobot jenis (' + bjVal.toFixed(4) + ') di luar rentang spesifikasi (' + minBJ + ' - ' + maxBJ + ').');
            }
        }

        /**
         * Evaluasi Generic Fallback untuk form pengujian umum berdasarkan data-syarat
         */
        function evaluasiGeneric(pane, formId, syaratStr) {
            if (!syaratStr) return;
            var numInp = pane.querySelector('input[name*="[hasil]"]:not([name*="[baku]"]):not([name*="[alat]"]), input[type="number"]:not([name*="[baku]"]):not([name*="[alat]"])');
            if (!numInp || numInp.value.trim() === '') return;
            var val = parseFloat(numInp.value.replace(',', '.'));
            if (isNaN(val)) return;

            var rentang = syaratStr.match(/(\d+(?:\.\d+)?)\s*(?:%|\s)*(?:-|sampai|dan|–)\s*(\d+(?:\.\d+)?)/i);
            if (rentang) {
                var minV = parseFloat(rentang[1]);
                var maxV = parseFloat(rentang[2]);
                if (val >= minV && val <= maxV) {
                    setKesimpulanOtomatis(formId, 'Memenuhi Syarat (MS)', 'Nilai hasil (' + val + ') memenuhi rentang spesifikasi (' + minV + ' - ' + maxV + ').');
                } else {
                    setKesimpulanOtomatis(formId, 'Tidak Memenuhi Syarat (TMS)', 'Nilai hasil (' + val + ') di luar rentang spesifikasi (' + minV + ' - ' + maxV + ').');
                }
            }
        }

        // =========================================================================
        // Auto-Calculator Engine untuk Formulir Keragaman Bobot (OB-KIM-02)
        // Sesuai Formula Resmi Farmakope Indonesia Edisi VI <911> & SOP BPOM
        // Mendukung:
        // 1. Pengisian Netto langsung atau Bruto - Cangkang
        // 2. Bobot rata-rata otomatis dihitung dari rata-rata netto jika belum diisi manual
        // 3. Deteksi cerdas Kadar Hasil Uji (% etiket atau mg/tab)
        // 4. Perhitungan otomatis % Kadar jika mg/tab dimasukkan manual, dan sebaliknya
        // 5. Rumus statistik sebenarnya untuk Rata-rata, SD (n-1), RSD, dan AV (Tahap 1 & 2)
        // =========================================================================
        function hitungKeragamanBobot() {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            panes.forEach(function(pane) {
                var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
                var namaTpl = (pane.getAttribute('data-nama-template') || '').toLowerCase();
                var paramTpl = (pane.getAttribute('data-parameter') || '').toLowerCase();
                if (kodeTpl === 'OB-KIM-02' || namaTpl.indexOf('keragaman bobot') !== -1 || paramTpl.indexOf('keragaman bobot') !== -1 || pane.querySelector('input[name*="[tabel_tahap1]"]')) {
                    hitungKeragamanBobotPane(pane);
                }
            });
        }

        function hitungKeragamanBobotPane(pane) {
            var bobotRataInput = pane.querySelector('input[name*="[bobot_rata_rata]"]');
            var kadarHasilInput = pane.querySelector('input[name*="[kadar_hasil_uji]"]');
            var etiketInput = pane.querySelector('input[name*="[etiket]"]');
            var tahap2Select = pane.querySelector('select[name*="[lakukan_tahap2]"]');

            if (!bobotRataInput && !kadarHasilInput && !etiketInput) return;

            var etiketVal = etiketInput ? parseNum(etiketInput.value) : 0; // Klaim Etiket (mg)
            var kadarHasilVal = kadarHasilInput ? parseNum(kadarHasilInput.value) : 0; // Kadar Hasil Uji (% atau mg)
            var isTahap2 = tahap2Select && tahap2Select.value === 'Ya';

            // Langkah 1: Kumpulkan seluruh nilai Netto Tahap 1 (n = 10)
            var nettosT1 = [];
            var nettoMapT1 = {};
            for (var i = 0; i < 10; i++) {
                var brutoEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][bruto]"]');
                var cangkangEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][cangkang]"]');
                var nettoEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][netto]"]');

                if (nettoEl) {
                    var bruto = brutoEl ? parseNum(brutoEl.value) : 0;
                    var cangkang = cangkangEl ? parseNum(cangkangEl.value) : 0;
                    var netto = 0;

                    if (bruto > 0) {
                        netto = bruto - cangkang;
                        if (document.activeElement !== nettoEl) {
                            nettoEl.value = parseFloat(netto.toPrecision(8)).toString();
                        }
                    } else if (nettoEl.value.trim() !== '') {
                        netto = parseNum(nettoEl.value);
                    }
                    if (netto > 0) {
                        nettosT1.push(netto);
                        nettoMapT1[i] = netto;
                    }
                }
            }

            // Langkah 2: Tentukan Bobot Rata-rata Tablet (mg) - G14
            // Jika analis menginput manual (misal penimbangan 20 tablet awal), gunakan nilai tersebut.
            // Jika kosong/nol, otomatis hitung dari rata-rata netto tablet yang ada.
            var W_bar = bobotRataInput ? parseNum(bobotRataInput.value) : 0;
            if (W_bar <= 0 && nettosT1.length > 0) {
                var sumNetto = nettosT1.reduce(function(a, b) { return a + b; }, 0);
                W_bar = sumNetto / nettosT1.length;
                if (bobotRataInput && nettosT1.length >= 10 && document.activeElement !== bobotRataInput) {
                    bobotRataInput.value = W_bar.toFixed(2);
                }
            }

            // Langkah 3: Perhitungan Baris Tahap 1 (mg/tab dan Kadar %) sesuai Rumus Resmi Excel F.01A.02:
            // H20 (mg/tab) = Netto / Bobot_rata_rata * Kadar_dari_hasil_uji
            // I20 (%)      = mg/tab / Etiket * 100
            var kadarPersenT1 = [];
            for (var i = 0; i < 10; i++) {
                var kadarMgEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][kadar_mg]"]');
                var kadarPersenEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][kadar_persen]"]');

                if (kadarMgEl || kadarPersenEl) {
                    var nVal = nettoMapT1[i] || 0;
                    var finalMg = kadarMgEl && kadarMgEl.value.trim() !== '' ? parseNum(kadarMgEl.value) : 0;

                    var basisKadar = etiketVal;
                    if (nVal > 0 && W_bar > 0 && basisKadar > 0) {
                        finalMg = (nVal / W_bar) * basisKadar;
                        if (kadarMgEl && document.activeElement !== kadarMgEl) {
                            kadarMgEl.value = finalMg.toFixed(2);
                        }
                    }

                    var finalPct = kadarPersenEl && kadarPersenEl.value.trim() !== '' ? parseNum(kadarPersenEl.value) : 0;
                    if (finalMg > 0 && etiketVal > 0) {
                        finalPct = (finalMg / etiketVal) * 100;
                        if (kadarPersenEl && document.activeElement !== kadarPersenEl) {
                            kadarPersenEl.value = finalPct.toFixed(2);
                        }
                    } else if (finalMg > 0 && etiketVal <= 0) {
                        finalPct = 0;
                        if (kadarPersenEl && document.activeElement !== kadarPersenEl) {
                            kadarPersenEl.value = '';
                        }
                    }

                    if (finalPct > 0) {
                        kadarPersenT1.push(finalPct);
                    }
                }
            }

            // Langkah 5: Statistik Tahap 1 (Rumus Sebenarnya: Mean, SD sampel n-1, RSD)
            var meanT1 = 0, sdT1 = 0, rsdT1 = 0;
            if (kadarPersenT1.length >= 2) {
                var n1 = kadarPersenT1.length;
                var sum1 = kadarPersenT1.reduce(function(a, b) { return a + b; }, 0);
                meanT1 = sum1 / n1; // X_rerata sebenarnya

                var var1 = kadarPersenT1.reduce(function(a, b) { return a + Math.pow(b - meanT1, 2); }, 0) / (n1 - 1);
                sdT1 = Math.sqrt(var1); // Sample Standard Deviation (s)
                rsdT1 = meanT1 > 0 ? (sdT1 / meanT1) * 100 : 0; // RSD (%)

                var xRerataT1Input = pane.querySelector('input[name*="[x_rerata_tahap1]"]');
                var sdT1Input = pane.querySelector('input[name*="[sd_tahap1]"]');
                var rsdT1Input = pane.querySelector('input[name*="[rsd_tahap1]"]');

                if (xRerataT1Input) xRerataT1Input.value = meanT1.toFixed(2);
                if (sdT1Input) sdT1Input.value = sdT1.toFixed(2);
                if (rsdT1Input) rsdT1Input.value = rsdT1.toFixed(2);
            }

            // Langkah 6: Baris Tahap 2 (No. 11 - 30) jika diaktifkan sesuai Rumus Resmi Excel F.01A.02
            var kadarPersenT2 = [];
            if (isTahap2) {
                for (var j = 0; j < 20; j++) {
                    var bruto2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][bruto]"]');
                    var cangkang2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][cangkang]"]');
                    var netto2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][netto]"]');
                    var kadarMg2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][kadar_mg]"]');
                    var kadarPersen2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][kadar_persen]"]');

                    var nVal2 = 0;
                    if (netto2El) {
                        var b2 = bruto2El ? parseNum(bruto2El.value) : 0;
                        var c2 = cangkang2El ? parseNum(cangkang2El.value) : 0;
                        if (b2 > 0) {
                            nVal2 = b2 - c2;
                            if (document.activeElement !== netto2El) {
                                netto2El.value = parseFloat(nVal2.toPrecision(8)).toString();
                            }
                        } else if (netto2El.value.trim() !== '') {
                            nVal2 = parseNum(netto2El.value);
                        }
                    }

                    if (kadarMg2El || kadarPersen2El) {
                        var fMg2 = kadarMg2El && kadarMg2El.value.trim() !== '' ? parseNum(kadarMg2El.value) : 0;
                        if (nVal2 > 0 && W_bar > 0 && kadarHasilVal > 0) {
                            fMg2 = (nVal2 / W_bar) * kadarHasilVal;
                            if (kadarMg2El && document.activeElement !== kadarMg2El) {
                                kadarMg2El.value = fMg2.toFixed(2);
                            }
                        }

                        var fPct2 = kadarPersen2El && kadarPersen2El.value.trim() !== '' ? parseNum(kadarPersen2El.value) : 0;
                        if (fMg2 > 0 && etiketVal > 0) {
                            fPct2 = (fMg2 / etiketVal) * 100;
                            if (kadarPersen2El && document.activeElement !== kadarPersen2El) {
                                kadarPersen2El.value = fPct2.toFixed(2);
                            }
                        } else if (fMg2 > 0 && etiketVal <= 0) {
                            fPct2 = 0;
                            if (kadarPersen2El && document.activeElement !== kadarPersen2El) {
                                kadarPersen2El.value = '';
                            }
                        }

                        if (fPct2 > 0) {
                            kadarPersenT2.push(fPct2);
                        }
                    }
                }
            }

            // Langkah 7: Statistik Gabungan 30 Data (Tahap 2)
            var all30 = kadarPersenT1.concat(kadarPersenT2);
            var mean30 = 0, sd30 = 0, rsd30 = 0;
            if (isTahap2 && all30.length >= 15) {
                var n30 = all30.length;
                var sum30 = all30.reduce(function(a, b) { return a + b; }, 0);
                mean30 = sum30 / n30; // X_rerata 30 data sebenarnya
                var var30 = all30.reduce(function(a, b) { return a + Math.pow(b - mean30, 2); }, 0) / (n30 - 1);
                sd30 = Math.sqrt(var30); // SD 30 data sebenarnya (n-1)
                rsd30 = mean30 > 0 ? (sd30 / mean30) * 100 : 0;

                var xRerata30Input = pane.querySelector('input[name*="[x_rerata_30]"]');
                var sd30Input = pane.querySelector('input[name*="[sd_30]"]');
                var rsd30Input = pane.querySelector('input[name*="[rsd_30]"]');

                if (xRerata30Input) xRerata30Input.value = mean30.toFixed(2);
                if (sd30Input) sd30Input.value = sd30.toFixed(2);
                if (rsd30Input) rsd30Input.value = rsd30.toFixed(2);
            }

            // Langkah 8: Evaluasi Acceptance Value (AV) Farmakope Indonesia VI
            var finalMean = (isTahap2 && mean30 > 0) ? mean30 : meanT1;
            var finalSD = (isTahap2 && sd30 > 0) ? sd30 : sdT1;
            var k = (isTahap2 && all30.length >= 25) ? 2.0 : 2.4;

            if (finalMean > 0) {
                var M = finalMean;
                var AV = 0;

                // Logika Matriks FI VI / Excel:
                if (finalMean >= 98.5 && finalMean <= 101.5) {
                    M = finalMean;
                    AV = k * finalSD;
                } else if (finalMean < 98.5) {
                    M = 98.5;
                    AV = (98.5 - finalMean) + (k * finalSD);
                } else {
                    M = 101.5;
                    AV = (finalMean - 101.5) + (k * finalSD);
                }

                var mInput = pane.querySelector('input[name*="[nilai_m]"]');
                var avInput = pane.querySelector('input[name*="[nilai_av]"]');
                var kInput = pane.querySelector('input[name*="[nilai_k]"]');

                if (mInput) mInput.value = M.toFixed(2);
                if (avInput) avInput.value = AV.toFixed(2);
                if (kInput) kInput.value = k.toString();

                evaluasiKesimpulanPane(pane);
            }
        }

        // Pasang listener pada perubahan input bobot dan parameter terkait
        document.addEventListener('input', function(e) {
            if (e.target && e.target.matches('input[name*="[tabel_tahap1]"], input[name*="[tabel_tahap2]"], input[name*="[bobot_rata_rata]"], input[name*="[kadar_hasil_uji]"], input[name*="[etiket]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    hitungKeragamanBobotPane(pane);
                } else {
                    hitungKeragamanBobot();
                }
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target && e.target.matches('select[name*="[lakukan_tahap2]"], input[name*="[bobot_rata_rata]"], input[name*="[kadar_hasil_uji]"], input[name*="[etiket]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    updateTahapVisibility(pane);
                    hitungKeragamanBobotPane(pane);
                } else {
                    hitungKeragamanBobot();
                }
            }
        });

        // Jalankan kalkulasi awal saat dokumen selesai dimuat
        hitungKeragamanBobot();

        // =========================================================================
        // Auto-Calculator Engine untuk Formulir Keseragaman Kandungan (OB-KIM-03)
        // Sesuai Formula Resmi Excel: POM-06.02/CFM.01/SOP.01/F.01A.03
        // Rumus Kadar (mg): E25 = C25 / $L$14 * $L$13 * $L$16 / $L$15 * $L$11
        // Rumus Kadar (%):  G25 = E25 / $E$21 * 100
        // =========================================================================
        function hitungKeseragamanKandungan() {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            panes.forEach(function(pane) {
                var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
                var namaTpl = (pane.getAttribute('data-nama-template') || '').toLowerCase();
                var paramTpl = (pane.getAttribute('data-parameter') || '').toLowerCase();
                if (kodeTpl === 'OB-KIM-03' || namaTpl.indexOf('keseragaman kandungan') !== -1 || paramTpl.indexOf('keseragaman kandungan') !== -1 || pane.querySelector('input[name*="[hasil_ukur_baku]"]') || (pane.querySelector('input[name*="[tabel_tahap1]"]') && pane.querySelector('input[name*="[area_serapan]"]'))) {
                    hitungKeseragamanKandunganPane(pane);
                }
            });
        }

        function hitungKeseragamanKandunganPane(pane) {
            if (!pane) return;

            var kbInput = pane.querySelector('input[name*="[kemurnian_baku]"]');       // L11: Kemurnian Baku (%)
            var bbInput = pane.querySelector('input[name*="[bobot_baku]"]');           // L13: Bobot Baku (mg)
            var areaBakuInput = pane.querySelector('input[name*="[hasil_ukur_baku]"]'); // L14: Hasil Ukur Baku
            var fbInput = pane.querySelector('input[name*="[faktor_pengenceran_baku]"]'); // L15: Faktor Pengenceran Baku
            var fuInput = pane.querySelector('input[name*="[faktor_pengenceran_uji]"]');  // L16: Faktor Pengenceran Uji
            var etiketInput = pane.querySelector('input[name*="[etiket]"]');           // E21: Etiket (mg/tab)
            var tahap2Select = pane.querySelector('select[name*="[lakukan_tahap2]"]');

            var L11 = kbInput ? parseNum(kbInput.value) : 0;
            var L13 = bbInput ? parseNum(bbInput.value) : 0;
            var L14 = areaBakuInput ? parseNum(areaBakuInput.value) : 0;
            var L15 = fbInput ? parseNum(fbInput.value) : 0;
            var L16 = fuInput ? parseNum(fuInput.value) : 0;
            var E21 = etiketInput ? parseNum(etiketInput.value) : 0;
            var isTahap2 = tahap2Select && tahap2Select.value === 'Ya';

            // Jika bukan form OB-KIM-03 (field area_baku / kb tidak ada), lewati
            if (!areaBakuInput && !kbInput) return;

            // 1. Hitung Tahap 1 (n = 10)
            var kadarMgT1 = [];
            var kadarPersenT1 = [];
            for (var i = 0; i < 10; i++) {
                var areaEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][area_serapan]"]');
                var kadarMgEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][kadar_mg]"]');
                var kadarPersenEl = pane.querySelector('input[name*="[tabel_tahap1][' + i + '][kadar_persen]"]');

                if (areaEl) {
                    var C25 = parseNum(areaEl.value);
                    if (C25 > 0 && L14 > 0 && L15 > 0) {
                        // Formula Excel persis: C25 / $L$14 * $L$13 * $L$16 / $L$15 * ($L$11/100)
                        var faktorKb = (L11 > 1) ? (L11 / 100) : L11;
                        var kadarMg = (C25 / L14) * L13 * (L16 / L15) * faktorKb;
                        var kadarPersen = E21 > 0 ? (kadarMg / E21) * 100 : 0;

                        if (kadarMgEl) {
                            kadarMgEl.value = kadarMg.toFixed(2);
                        }
                        if (kadarPersenEl) {
                            kadarPersenEl.value = kadarPersen.toFixed(2);
                        }

                        var finalMgVal = kadarMgEl ? (parseNum(kadarMgEl.value) || kadarMg) : kadarMg;
                        var finalPersenVal = kadarPersenEl ? (parseNum(kadarPersenEl.value) || kadarPersen) : kadarPersen;

                        kadarMgT1.push(finalMgVal);
                        kadarPersenT1.push(finalPersenVal);
                    } else if (kadarPersenEl && parseNum(kadarPersenEl.value)) {
                        kadarPersenT1.push(parseNum(kadarPersenEl.value));
                        if (kadarMgEl && parseNum(kadarMgEl.value)) {
                            kadarMgT1.push(parseNum(kadarMgEl.value));
                        }
                    }
                }
            }

            // Statistik Tahap 1
            var meanMgT1 = 0, meanPersenT1 = 0, sdT1 = 0, rsdT1 = 0;
            if (kadarPersenT1.length >= 2) {
                var n1 = kadarPersenT1.length;
                meanMgT1 = kadarMgT1.reduce(function(a, b) { return a + b; }, 0) / (kadarMgT1.length || 1);
                meanPersenT1 = kadarPersenT1.reduce(function(a, b) { return a + b; }, 0) / n1; // G35

                var var1 = kadarPersenT1.reduce(function(a, b) { return a + Math.pow(b - meanPersenT1, 2); }, 0) / (n1 - 1);
                sdT1 = Math.sqrt(var1); // G36: STDEV
                rsdT1 = meanPersenT1 > 0 ? (sdT1 / meanPersenT1) * 100 : 0; // G37: RSD

                var rerataMgInput = pane.querySelector('input[name*="[rerata_kadar_mg_t1]"]');
                var xRerataInput = pane.querySelector('input[name*="[x_rerata_tahap1]"]');
                var sdInput = pane.querySelector('input[name*="[sd_tahap1]"]');
                var rsdInput = pane.querySelector('input[name*="[rsd_tahap1]"]');

                if (rerataMgInput) rerataMgInput.value = meanMgT1.toFixed(2);
                if (xRerataInput) xRerataInput.value = meanPersenT1.toFixed(2);
                if (sdInput) sdInput.value = sdT1.toFixed(2);
                if (rsdInput) rsdInput.value = rsdT1.toFixed(2);
            }

            // 2. Hitung Tahap 2 (No. 11 - 30) jika ada
            var kadarPersenT2 = [];
            for (var j = 0; j < 20; j++) {
                var area2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][area_serapan]"]');
                var kadarMg2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][kadar_mg]"]');
                var kadarPersen2El = pane.querySelector('input[name*="[tabel_tahap2][' + j + '][kadar_persen]"]');

                if (area2El) {
                    var areaVal = parseNum(area2El.value);
                    if (areaVal > 0 && L14 > 0 && L15 > 0) {
                        var faktorKb2 = (L11 > 1) ? (L11 / 100) : L11;
                        var km2 = (areaVal / L14) * L13 * (L16 / L15) * faktorKb2;
                        var kp2 = E21 > 0 ? (km2 / E21) * 100 : 0;

                        if (kadarMg2El) {
                            kadarMg2El.value = km2.toFixed(2);
                        }
                        if (kadarPersen2El) {
                            kadarPersen2El.value = kp2.toFixed(2);
                        }

                        var finalKp2 = kadarPersen2El ? (parseNum(kadarPersen2El.value) || kp2) : kp2;
                        kadarPersenT2.push(finalKp2);
                    } else if (kadarPersen2El && parseNum(kadarPersen2El.value)) {
                        kadarPersenT2.push(parseNum(kadarPersen2El.value));
                    }
                }
            }

            // Statistik Gabungan 30 Data
            var all30 = kadarPersenT1.concat(kadarPersenT2);
            var mean30 = 0, sd30 = 0, rsd30 = 0;
            if (isTahap2 && all30.length >= 15) {
                var n30 = all30.length;
                mean30 = all30.reduce(function(a, b) { return a + b; }, 0) / n30;
                var var30 = all30.reduce(function(a, b) { return a + Math.pow(b - mean30, 2); }, 0) / (n30 - 1);
                sd30 = Math.sqrt(var30);
                rsd30 = mean30 > 0 ? (sd30 / mean30) * 100 : 0;

                var xRerata30Input = pane.querySelector('input[name*="[x_rerata_30]"]');
                var sd30Input = pane.querySelector('input[name*="[sd_30]"]');
                var rsd30Input = pane.querySelector('input[name*="[rsd_30]"]');

                if (xRerata30Input) xRerata30Input.value = mean30.toFixed(2);
                if (sd30Input) sd30Input.value = sd30.toFixed(2);
                if (rsd30Input) rsd30Input.value = rsd30.toFixed(2);
            }

            // 3. Evaluasi Acceptance Value (AV) Matriks Excel
            var finalMean = (isTahap2 && mean30 > 0) ? mean30 : meanPersenT1;
            var finalSD = (isTahap2 && sd30 > 0) ? sd30 : sdT1;
            var k = (isTahap2 && all30.length >= 25) ? 2.0 : 2.4;

            if (finalMean > 0) {
                var M = finalMean;
                var AV = 0;

                if (finalMean >= 98.5 && finalMean <= 101.5) {
                    M = finalMean;
                    AV = k * finalSD;
                } else if (finalMean < 98.5) {
                    M = 98.5;
                    AV = (98.5 - finalMean) + (k * finalSD);
                } else {
                    M = 101.5;
                    AV = (finalMean - 101.5) + (k * finalSD);
                }

                var mInput = pane.querySelector('input[name*="[nilai_m]"]');
                var avInput = pane.querySelector('input[name*="[nilai_av]"]');
                var kInput = pane.querySelector('input[name*="[nilai_k]"]');
                var kesimpulanSelect = pane.querySelector('select[name*="[kesimpulan]"]');

                if (mInput) mInput.value = M.toFixed(2);
                if (avInput) avInput.value = AV.toFixed(2);
                if (kInput) kInput.value = k.toString();

                if (kesimpulanSelect) {
                    kesimpulanSelect.value = (AV <= 15.0) ? 'Memenuhi Syarat (MS)' : 'Tidak Memenuhi Syarat (TMS)';
                }
                evaluasiKesimpulanPane(pane);
            }
        }

        // Jalankan kalkulasi awal Keseragaman Kandungan saat dokumen selesai dimuat
        hitungKeseragamanKandungan();

        // Listener untuk OB-KIM-03
        document.addEventListener('input', function(e) {
            if (e.target && e.target.matches('input[name*="[area_serapan]"], input[name*="[kadar_mg]"], input[name*="[kadar_persen]"], input[name*="[kemurnian_baku]"], input[name*="[bobot_baku]"], input[name*="[hasil_ukur_baku]"], input[name*="[faktor_pengenceran_baku]"], input[name*="[faktor_pengenceran_uji]"], input[name*="[etiket]"]')) {
                var p = e.target.closest('.form-tab-pane-uji');
                if (p) {
                    hitungKeseragamanKandunganPane(p);
                } else {
                    hitungKeseragamanKandungan();
                }
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target && e.target.matches('select[name*="[lakukan_tahap2]"], input[name*="[kemurnian_baku]"], input[name*="[bobot_baku]"], input[name*="[hasil_ukur_baku]"], input[name*="[faktor_pengenceran_baku]"], input[name*="[faktor_pengenceran_uji]"], input[name*="[etiket]"]')) {
                var p = e.target.closest('.form-tab-pane-uji');
                if (p) {
                    hitungKeseragamanKandunganPane(p);
                } else {
                    hitungKeseragamanKandungan();
                }
            }
        });

        // =========================================================================
        // Helper Multi-Metode Penetapan Kadar (FI VI & SOP BBPOM)
        // 1. Tablet / Kapsul BR: (Au/Ab) * (Bb/Bu) * (Fu/Fb) * (Br/Ke) * Kb * 100%
        // 2. Tablet Cemplung: (Au/Ab) * Bb * (Fu/Fb) * (1/Ke) * Kb * 100%
        // 3. Sirup / Cairan: (Au/Ab) * (Bb/Vu) * (Fu/Fb) * (Vetiket/Ke) * Kb * 100%
        // =========================================================================
        function getMetodeKadar(pane) {
            var sel = pane ? pane.querySelector('select[name*="[metode_perhitungan_kadar]"]') : document.querySelector('select[name*="[metode_perhitungan_kadar]"]');
            var val = sel ? sel.value.toLowerCase() : '';
            if (val.indexOf('cemplung') !== -1 || val.indexOf('effervescent') !== -1) {
                return 'tablet_cemplung';
            } else if (val.indexOf('sirup') !== -1 || val.indexOf('suspensi') !== -1 || val.indexOf('cairan') !== -1 || val.indexOf('volume') !== -1) {
                return 'sirup';
            }
            return 'tablet_br';
        }

        function updateMetodeKadarUI(pane) {
        if (!pane) return;
        var pName = (pane.getAttribute('data-parameter') || '').toLowerCase();
        var tName = (pane.getAttribute('data-nama-template') || '').toLowerCase();
        var isIdent = (pane.getAttribute('data-is-identifikasi') === '1') || pName.indexOf('identifikasi') !== -1 || tName.indexOf('identifikasi') !== -1;
        if (isIdent) {
            var mw = pane.querySelector('[data-field-wrapper="metode_perhitungan_kadar"]');
            if (mw) mw.style.display = 'none';
            return;
        }
            if (!pane) return;
            var mode = getMetodeKadar(pane);

            var wrapVol = pane.querySelector('[data-field-wrapper="volume_takaran_etiket"]');
            var wrapBr = pane.querySelector('[data-field-wrapper="bobot_rata_rata_tablet"], [data-field-wrapper="bobot_rata_tablet"]');
            var wrapBj = pane.querySelector('[data-field-wrapper="bobot_jenis"]');
            var txtRumus = pane.querySelector('.text-rumus-kadar');
            var secDescKadar = pane.querySelector('.sec-desc-perhitungan-kadar');
            var labelKe = pane.querySelector('[data-field-wrapper="klaim_etiket"] label');
            var labelKadarMg = pane.querySelector('[data-field-wrapper="kadar_rata_rata_mg"] label, [data-field-wrapper="kadar_rata_mg"] label');

            var volInp = pane.querySelector('input[name*="[volume_takaran_etiket]"]');
            var vEt = (volInp && parseFloat(volInp.value) > 0) ? volInp.value : '5.0';
            var bjInp = pane.querySelector('input[name*="[bobot_jenis]"]');
            var bjStr = (bjInp && parseNum(bjInp.value) > 0) ? bjInp.value : '1.0';

            var tableRows = pane.querySelectorAll('table tbody tr');

            if (mode === 'tablet_cemplung') {
                if (wrapVol) wrapVol.style.display = 'none';
                if (wrapBr) wrapBr.style.display = 'none';
                if (wrapBj) wrapBj.style.display = 'none';
                var wrapNCemplung = pane.querySelector('[data-field-wrapper="jumlah_tablet_cemplung"]');
                if (!wrapNCemplung && wrapBj && wrapBj.parentNode) {
                    wrapNCemplung = document.createElement('div');
                    wrapNCemplung.className = 'col-md-4';
                    wrapNCemplung.setAttribute('data-field-wrapper', 'jumlah_tablet_cemplung');
                    var tplIdx = pane.getAttribute('data-index') || '0';
                    wrapNCemplung.innerHTML = '<label class="form-label fw-semibold small text-dark">Jumlah Tablet Cemplung (n)</label><input type="number" step="1" min="1" class="form-control form-control-sm" name="hasil[' + tplIdx + '][parameter_values][jumlah_tablet_cemplung]" value="1" placeholder="Contoh: 1 atau 10">';
                    wrapBj.parentNode.insertBefore(wrapNCemplung, wrapBj.nextSibling);
                }
                if (wrapNCemplung) wrapNCemplung.style.display = '';
                var nCemplungVal = parseNum((pane.querySelector('input[name*="[jumlah_tablet_cemplung]"]') || {}).value) || 1;
                if (nCemplungVal <= 0) nCemplungVal = 1;
                if (txtRumus) {
                    txtRumus.innerHTML = '<strong>Rumus Aktif (Tablet Cemplung):</strong> Kadar (%) = (A<sub>u</sub> / A<sub>b</sub>) &times; B<sub>b</sub> &times; (F<sub>u</sub> / F<sub>b</sub>) &times; (1 / Ke) &times; (K<sub>b</sub> / ' + nCemplungVal + ') &times; [f<sub>BM</sub>] &times; 100%<div class="mt-1 text-success fw-bold" style="font-size: 0.78rem;"><i class="bi bi-info-circle-fill me-1"></i>Keterangan Rumus Tablet Cemplung: Pengujian menggunakan ' + nCemplungVal + ' tablet utuh yang dilarutkan langsung (K<sub>b</sub> / n, n = ' + nCemplungVal + ').</div>';
                }
                if (secDescKadar) {
                    secDescKadar.innerHTML = 'Rumus Aktif (Tablet Cemplung): Kadar = (L<sub>u</sub> / L<sub>b</sub>) &times; B<sub>b</sub> &times; (F<sub>u</sub> / F<sub>b</sub>) &times; (1 / Ke) &times; (K<sub>b</sub> / ' + nCemplungVal + ') &times; [f<sub>BM</sub>] &times; 100%. Dilanjutkan RPD dan batas penerimaan Horwitz.';
                }
                if (labelKe) labelKe.innerHTML = 'Klaim Etiket per Tablet (Ke) [mg]';
                if (labelKadarMg) labelKadarMg.innerHTML = 'Kadar Rata-rata per Tablet (mg/tab)';

                tableRows.forEach(function(tr) {
                    var wzTd = tr.querySelector('td[data-col-id="wadah_zat"]');
                    var wsTd = tr.querySelector('td[data-col-id="wadah_sisa"]');
                    if (wzTd && wsTd) { wzTd.colSpan = 1; wsTd.style.display = ''; }
                    var kat = (tr.querySelector('input[name*="[kategori]"], td:first-child input, td:first-child')?.value || tr.querySelector('td:first-child')?.textContent || '').toLowerCase();
                    if (kat.indexOf('uji') !== -1 || kat.indexOf('sampel') !== -1) {
                        var wZat = tr.querySelector('input[name*="[wadah_zat]"]');
                        var wSisa = tr.querySelector('input[name*="[wadah_sisa]"]');
                        var bBersih = tr.querySelector('input[name*="[bobot_bersih]"], input[name*="[bobot_zat]"]');
                        if (wZat) wZat.placeholder = "1 Tab Utuh";
                        if (wSisa) wSisa.placeholder = "(Digabung)";
                        if (bBersih) {
                            bBersih.placeholder = "1 Tab";
                            if (!bBersih.value || bBersih.value === '0') bBersih.value = "1";
                        }
                    }
                });
            } else if (mode === 'sirup') {
                if (wrapVol) wrapVol.style.display = '';
                if (wrapBr) wrapBr.style.display = 'none';
                if (wrapBj) wrapBj.style.display = '';
                if (txtRumus) {
                    txtRumus.innerHTML = '<strong>Rumus Aktif (Sirup/Suspensi):</strong> Kadar (%) = (L<sub>u</sub> / L<sub>b</sub>) &times; (B<sub>b</sub> / B<sub>u</sub>) &times; (F<sub>u</sub> / F<sub>b</sub>) &times; ((' + vEt + ' &times; BJ) / Ke) &times; K<sub>b</sub> &times; [f<sub>BM</sub>] &times; 100%<div class="mt-1 text-primary fw-bold" style="font-size: 0.78rem;"><i class="bi bi-info-circle-fill me-1"></i>Keterangan Rumus Sirup / Suspensi: Penetapan kadar sediaan sirup / suspensi / cairan oral menggunakan takaran saji ' + vEt + ' mL dengan Bobot Jenis (BJ = ' + bjStr + ' g/mL). Sel Wadah + Zat dan Wadah + Sisa pada baris Zat Uji digabung.</div>';
                }
                if (secDescKadar) {
                    secDescKadar.innerHTML = 'Rumus Aktif (Sirup / Suspensi): Kadar = (L<sub>u</sub> / L<sub>b</sub>) &times; (B<sub>b</sub> / B<sub>u</sub>) &times; (F<sub>u</sub> / F<sub>b</sub>) &times; ((' + vEt + ' &times; BJ) / Ke) &times; K<sub>b</sub> &times; [f<sub>BM</sub>] &times; 100%. Dilanjutkan RPD dan batas penerimaan Horwitz.';
                }
                if (labelKe) labelKe.innerHTML = 'Klaim Etiket per ' + vEt + ' mL (Ke) [mg]';
                if (labelKadarMg) labelKadarMg.innerHTML = 'Kadar Rata-rata (mg / ' + vEt + ' mL)';

                tableRows.forEach(function(tr) {
                    var wzTd = tr.querySelector('td[data-col-id="wadah_zat"]');
                    var wsTd = tr.querySelector('td[data-col-id="wadah_sisa"]');
                    var kat = (tr.querySelector('input[name*="[kategori]"], td:first-child input, td:first-child')?.value || tr.querySelector('td:first-child')?.textContent || '').toLowerCase();
                    if (kat.indexOf('uji') !== -1 || kat.indexOf('sampel') !== -1) {
                        if (wzTd && wsTd) {
                            wzTd.colSpan = 2;
                            wsTd.style.display = 'none';
                        }
                        var wZat = tr.querySelector('input[name*="[wadah_zat]"]');
                        var bBersih = tr.querySelector('input[name*="[bobot_bersih]"], input[name*="[bobot_zat]"]');
                        if (wZat) wZat.placeholder = "Vol. Pipet / Keterangan Uji (misal: " + vEt + " mL)";
                        if (bBersih) bBersih.placeholder = "Vu (mL) / Bu (g)";
                    } else if (wzTd && wsTd) {
                        wzTd.colSpan = 1;
                        wsTd.style.display = '';
                    }
                });
            } else { // tablet_br
                if (wrapVol) wrapVol.style.display = 'none';
                if (wrapBr) wrapBr.style.display = '';
                if (wrapBj) wrapBj.style.display = 'none';
                if (txtRumus) {
                    txtRumus.innerHTML = '<strong>Rumus Aktif (Tablet BR):</strong> Kadar (%) = (A<sub>u</sub> / A<sub>b</sub>) &times; (B<sub>b</sub> / B<sub>u</sub>) &times; (F<sub>u</sub> / F<sub>b</sub>) &times; (Br / Ke) &times; K<sub>b</sub> &times; [f<sub>BM</sub>] &times; 100%<div class="mt-1 text-secondary fw-bold" style="font-size: 0.78rem;"><i class="bi bi-info-circle-fill me-1"></i>Metode 20 Tablet Digerus: Penimbangan serbuk uji (Wadah+Zat - Wadah+Sisa) dikalikan Bobot Rata-rata 20 Tablet (Br).</div>';
                }
                if (secDescKadar) {
                    secDescKadar.innerHTML = 'Rumus Resmi (Tablet BR): Kadar = (L<sub>u</sub> / L<sub>b</sub>) &times; (B<sub>b</sub> / B<sub>u</sub>) &times; (F<sub>u</sub> / F<sub>b</sub>) &times; (Br / Ke) &times; K<sub>b</sub> &times; [f<sub>BM</sub>] &times; 100%. Dilanjutkan RPD dan batas penerimaan Horwitz.';
                }
                if (labelKe) labelKe.innerHTML = 'Klaim Etiket per Tablet (Ke) [mg]';
                if (labelKadarMg) labelKadarMg.innerHTML = 'Kadar Rata-rata per Tablet (mg/tab)';

                tableRows.forEach(function(tr) {
                    var wzTd = tr.querySelector('td[data-col-id="wadah_zat"]');
                    var wsTd = tr.querySelector('td[data-col-id="wadah_sisa"]');
                    if (wzTd && wsTd) { wzTd.colSpan = 1; wsTd.style.display = ''; }
                    var wZat = tr.querySelector('input[name*="[wadah_zat]"]');
                    var wSisa = tr.querySelector('input[name*="[wadah_sisa]"]');
                    var bBersih = tr.querySelector('input[name*="[bobot_bersih]"], input[name*="[bobot_zat]"]');
                    if (wZat) wZat.placeholder = "";
                    if (wSisa) wSisa.placeholder = "";
                    if (bBersih) bBersih.placeholder = "";
                });
            }
        }

        // =========================================================================
        // Auto-Calculator Engine untuk Formulir Spektrofotometri (OB-KIM-05)
        // Mendukung 3 Metode: Tablet BR, Tablet Cemplung, dan Sirup / Cairan
        // Sesuai Formula Resmi Excel: POM-06.02/CFM.01/SOP.01/F.01A.06
        // RPD = |Uji1 - Uji2| / Rata2 * 100%
        // Syarat Horwitz = 0.5 * (2 ^ (1 - 0.5 * LOG10(Kadar/100)))
        // =========================================================================
        function hitungSpektrofotometri() {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            panes.forEach(function(pane) {
                var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
                var namaTpl = (pane.getAttribute('data-nama-template') || '').toLowerCase();
                var paramTpl = (pane.getAttribute('data-parameter') || '').toLowerCase();
                if (kodeTpl === 'OB-KIM-05' || namaTpl.indexOf('spektro') !== -1 || paramTpl.indexOf('spektro') !== -1 || pane.querySelector('input[name*="[tabel_preparasi]"]')) {
                    hitungSpektrofotometriPane(pane);
                }
            });
        }

        function hitungSpektrofotometriPane(pane) {
            if (!pane) return;
            var pName = (pane.getAttribute('data-parameter') || '').toLowerCase();
            var tName = (pane.getAttribute('data-nama-template') || '').toLowerCase();
            var isIdent = (pane.getAttribute('data-is-identifikasi') === '1') || pName.indexOf('identifikasi') !== -1 || tName.indexOf('identifikasi') !== -1;
            if (isIdent) {
                return; // Skip hitung kadar untuk LCP Identifikasi
            }
            var kbInput = pane.querySelector('input[name*="[kadar_baku_persen]"]'); // M25
            var brInput = pane.querySelector('input[name*="[bobot_rata_rata_tablet]"], input[name*="[bobot_rata_tablet]"]'); // K46
            var keInput = pane.querySelector('input[name*="[klaim_etiket]"]'); // K47
            var bmInput = pane.querySelector('input[name*="[faktor_konversi_bm]"]');
            var metodeKadar = getMetodeKadar(pane);
            var volEtiketInput = pane.querySelector('input[name*="[volume_takaran_etiket]"]');
            var Vetiket = (volEtiketInput && parseFloat(volEtiketInput.value) > 0) ? parseFloat(volEtiketInput.value) : 5.0;

            var Kb = kbInput ? parseFloat(kbInput.value) || 0 : 0;
            var Br = brInput ? parseFloat(brInput.value) || 0 : 0;
            var Ke = keInput ? parseFloat(keInput.value) || 0 : 0;
            var bmFactor = evalMathExpression(bmInput ? bmInput.value : 1.0);
            updateBMPreviewInContainer(pane);

            // Baris 0: Baku | Baris 1: Uji 1 | Baris 2: Uji 2
            var wadahZatBaku = pane.querySelector('input[name*="[tabel_preparasi][0][wadah_zat]"]');
            var wadahSisaBaku = pane.querySelector('input[name*="[tabel_preparasi][0][wadah_sisa]"]');
            var bobotZatBakuEl = pane.querySelector('input[name*="[tabel_preparasi][0][bobot_zat]"]');
            var fbEl = pane.querySelector('input[name*="[tabel_preparasi][0][faktor_pengenceran]"]');
            var cBakuEl = pane.querySelector('input[name*="[tabel_preparasi][0][konsentrasi]"]');
            var abEl = pane.querySelector('input[name*="[tabel_preparasi][0][serapan]"]');

            var wadahZatU1 = pane.querySelector('input[name*="[tabel_preparasi][1][wadah_zat]"]');
            var wadahSisaU1 = pane.querySelector('input[name*="[tabel_preparasi][1][wadah_sisa]"]');
            var bobotZatU1El = pane.querySelector('input[name*="[tabel_preparasi][1][bobot_zat]"]');
            var fu1El = pane.querySelector('input[name*="[tabel_preparasi][1][faktor_pengenceran]"]');
            var cU1El = pane.querySelector('input[name*="[tabel_preparasi][1][konsentrasi]"]');
            var au1El = pane.querySelector('input[name*="[tabel_preparasi][1][serapan]"]');

            var wadahZatU2 = pane.querySelector('input[name*="[tabel_preparasi][2][wadah_zat]"]');
            var wadahSisaU2 = pane.querySelector('input[name*="[tabel_preparasi][2][wadah_sisa]"]');
            var bobotZatU2El = pane.querySelector('input[name*="[tabel_preparasi][2][bobot_zat]"]');
            var fu2El = pane.querySelector('input[name*="[tabel_preparasi][2][faktor_pengenceran]"]');
            var cU2El = pane.querySelector('input[name*="[tabel_preparasi][2][konsentrasi]"]');
            var au2El = pane.querySelector('input[name*="[tabel_preparasi][2][serapan]"]');

            if (!kbInput && !abEl) return;

            // 1. Hitung bobot zat = wadah+zat - wadah+sisa (presisi penuh tanpa pembulatan paksa)
            var Bb = 0, Bu1 = 0, Bu2 = 0;
            if (wadahZatBaku && wadahSisaBaku) {
                var wzb = parseFloat(wadahZatBaku.value) || 0;
                var wsb = parseFloat(wadahSisaBaku.value) || 0;
                if (wzb > 0 && wsb > 0 && wzb >= wsb) {
                    Bb = wzb - wsb;
                    if (bobotZatBakuEl && !bobotZatBakuEl.dataset.manualEdited) {
                        bobotZatBakuEl.value = parseFloat(Bb.toPrecision(12)).toString();
                    }
                } else if (bobotZatBakuEl) {
                    Bb = parseFloat(bobotZatBakuEl.value) || 0;
                }
            } else if (bobotZatBakuEl) {
                Bb = parseFloat(bobotZatBakuEl.value) || 0;
            }

            if (metodeKadar === 'tablet_cemplung') {
                Bu1 = 1.0;
                Bu2 = 1.0;
                if (bobotZatU1El && (!bobotZatU1El.value || bobotZatU1El.value === '0')) bobotZatU1El.value = "1";
                if (bobotZatU2El && (!bobotZatU2El.value || bobotZatU2El.value === '0')) bobotZatU2El.value = "1";
            } else if (metodeKadar === 'sirup') {
                if (wadahZatU1 && parseFloat(wadahZatU1.value) > 0) {
                    Bu1 = parseFloat(wadahZatU1.value);
                    if (bobotZatU1El && !bobotZatU1El.dataset.manualEdited) bobotZatU1El.value = wadahZatU1.value;
                } else if (bobotZatU1El) {
                    Bu1 = parseFloat(bobotZatU1El.value) || 0;
                }
                if (wadahZatU2 && parseFloat(wadahZatU2.value) > 0) {
                    Bu2 = parseFloat(wadahZatU2.value);
                    if (bobotZatU2El && !bobotZatU2El.dataset.manualEdited) bobotZatU2El.value = wadahZatU2.value;
                } else if (bobotZatU2El) {
                    Bu2 = parseFloat(bobotZatU2El.value) || 0;
                }
            } else {
                if (wadahZatU1 && wadahSisaU1) {
                    var wzu1 = parseFloat(wadahZatU1.value) || 0;
                    var wsu1 = parseFloat(wadahSisaU1.value) || 0;
                    if (wzu1 > 0 && wsu1 > 0 && wzu1 >= wsu1) {
                        Bu1 = wzu1 - wsu1;
                        if (bobotZatU1El && !bobotZatU1El.dataset.manualEdited) {
                            bobotZatU1El.value = parseFloat(Bu1.toPrecision(12)).toString();
                        }
                    } else if (bobotZatU1El) {
                        Bu1 = parseFloat(bobotZatU1El.value) || 0;
                    }
                } else if (bobotZatU1El) {
                    Bu1 = parseFloat(bobotZatU1El.value) || 0;
                }

                if (wadahZatU2 && wadahSisaU2) {
                    var wzu2 = parseFloat(wadahZatU2.value) || 0;
                    var wsu2 = parseFloat(wadahSisaU2.value) || 0;
                    if (wzu2 > 0 && wsu2 > 0 && wzu2 >= wsu2) {
                        Bu2 = wzu2 - wsu2;
                        if (bobotZatU2El && !bobotZatU2El.dataset.manualEdited) {
                            bobotZatU2El.value = parseFloat(Bu2.toPrecision(12)).toString();
                        }
                    } else if (bobotZatU2El) {
                        Bu2 = parseFloat(bobotZatU2El.value) || 0;
                    }
                } else if (bobotZatU2El) {
                    Bu2 = parseFloat(bobotZatU2El.value) || 0;
                }
            }

            var Ab = abEl ? parseFloat(abEl.value) || 0 : 0;
            var Fb = fbEl ? parseFloat(fbEl.value) || 1 : 1;
            var Au1 = au1El ? parseFloat(au1El.value) || 0 : 0;
            var Fu1 = fu1El ? parseFloat(fu1El.value) || 1 : 1;
            var Au2 = au2El ? parseFloat(au2El.value) || 0 : 0;
            var Fu2 = fu2El ? parseFloat(fu2El.value) || 1 : 1;

            // 1b. Hitung otomatis Konsentrasi (mcg/mL = mg * 1000 / FP) HANYA jika belum dimodifikasi manual
            if (cBakuEl && Bb > 0 && Fb > 0 && !cBakuEl.dataset.manualEdited && cBakuEl.value === '') {
                cBakuEl.value = parseFloat(((Bb * 1000) / Fb).toPrecision(8)).toString();
            }
            if (cU1El && Bu1 > 0 && Fu1 > 0 && !cU1El.dataset.manualEdited && cU1El.value === '') {
                cU1El.value = parseFloat(((Bu1 * 1000) / Fu1).toPrecision(8)).toString();
            }
            if (cU2El && Bu2 > 0 && Fu2 > 0 && !cU2El.dataset.manualEdited && cU2El.value === '') {
                cU2El.value = parseFloat(((Bu2 * 1000) / Fu2).toPrecision(8)).toString();
            }

            // 2. Hitung Kadar Uji 1 & 2 (%) berdasarkan METODE PERHITUNGAN
            var kadarU1 = 0, kadarU2 = 0;
            var faktorKb = (Kb > 1) ? (Kb / 100) : (Kb > 0 ? Kb : 1.0);

            if (Ab > 0 && Ke > 0 && Bb > 0) {
                if (metodeKadar === 'tablet_cemplung') {
                    if (Au1 > 0) kadarU1 = (Au1 / Ab) * Bb * (Fu1 / Fb) * (1.0 / Ke) * faktorKb * bmFactor * 100;
                    if (Au2 > 0) kadarU2 = (Au2 / Ab) * Bb * (Fu2 / Fb) * (1.0 / Ke) * faktorKb * bmFactor * 100;
                } else if (metodeKadar === 'sirup') {
                    if (Bu1 > 0 && Au1 > 0) kadarU1 = (Au1 / Ab) * (Bb / Bu1) * (Fu1 / Fb) * (Vetiket / Ke) * faktorKb * bmFactor * 100;
                    if (Bu2 > 0 && Au2 > 0) kadarU2 = (Au2 / Ab) * (Bb / Bu2) * (Fu2 / Fb) * (Vetiket / Ke) * faktorKb * bmFactor * 100;
                } else {
                    if (Bu1 > 0 && Au1 > 0 && Br > 0) kadarU1 = (Au1 / Ab) * (Bb / Bu1) * (Fu1 / Fb) * (Br / Ke) * faktorKb * bmFactor * 100;
                    if (Bu2 > 0 && Au2 > 0 && Br > 0) kadarU2 = (Au2 / Ab) * (Bb / Bu2) * (Fu2 / Fb) * (Br / Ke) * faktorKb * bmFactor * 100;
                }
            }

            var kadarU1Input = pane.querySelector('input[name*="[kadar_uji_1]"]');
            var kadarU2Input = pane.querySelector('input[name*="[kadar_uji_2]"]');
            var kadarRataPersenInput = pane.querySelector('input[name*="[kadar_rata_rata_persen]"]');
            var kadarRataMgInput = pane.querySelector('input[name*="[kadar_rata_rata_mg]"]');
            var rpdInput = pane.querySelector('input[name*="[rpd_hitung]"], input[name*="[nilai_rpd]"]');
            var horwitzInput = pane.querySelector('input[name*="[syarat_rpd_horwitz]"], input[name*="[syarat_horwitz]"]');

            if (kadarU1Input) kadarU1Input.value = (kadarU1 > 0) ? parseFloat(kadarU1.toPrecision(12)).toString() : '';
            if (kadarU2Input) kadarU2Input.value = (kadarU2 > 0) ? parseFloat(kadarU2.toPrecision(12)).toString() : '';

            if (kadarU1 > 0 || kadarU2 > 0) {
                var rataPersen = (kadarU1 > 0 && kadarU2 > 0) ? (kadarU1 + kadarU2) / 2 : (kadarU1 || kadarU2);
                var rataMg = Ke > 0 ? (rataPersen * Ke) / 100 : 0;

                if (kadarRataPersenInput) kadarRataPersenInput.value = parseFloat(rataPersen.toPrecision(12)).toString();
                if (kadarRataMgInput) kadarRataMgInput.value = (rataMg > 0) ? parseFloat(rataMg.toPrecision(12)).toString() : '';

                if (kadarU1 > 0 && kadarU2 > 0 && rataPersen > 0) {
                    var rpd = (Math.abs(kadarU1 - kadarU2) / rataPersen) * 100;
                    if (rpdInput) rpdInput.value = parseFloat(rpd.toPrecision(12)).toString();

                    var C_fraksi = rataPersen / 100;
                    if (C_fraksi > 0) {
                        var horw = 0.5 * Math.pow(2, (1 - 0.5 * (Math.log10(C_fraksi))));
                        if (horwitzInput) horwitzInput.value = parseFloat(horw.toPrecision(12)).toString();
                    }
                }

                evaluasiKesimpulanPane(pane);
            } else {
                if (kadarRataPersenInput && !kadarRataPersenInput.dataset.manualEdited) kadarRataPersenInput.value = '';
                if (kadarRataMgInput && !kadarRataMgInput.dataset.manualEdited) kadarRataMgInput.value = '';
                if (rpdInput && !rpdInput.dataset.manualEdited) rpdInput.value = '';
                if (horwitzInput && !horwitzInput.dataset.manualEdited) horwitzInput.value = '';
            }
        }

        // Listener untuk OB-KIM-05 Spektrofotometri & Multi-Metode Kadar
        document.addEventListener('input', function(e) {
            if (e.target && e.target.matches('input[name*="[tabel_preparasi]"], input[name*="[kadar_baku_persen]"], input[name*="[bobot_rata_rata_tablet]"], input[name*="[klaim_etiket]"], input[name*="[faktor_konversi_bm]"], input[name*="[volume_takaran_etiket]"]')) {
                hitungSpektrofotometri();
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target && e.target.matches('select[name*="[metode_perhitungan_kadar]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    updateMetodeKadarUI(pane);
                    hitungSpektrofotometri();
                    hitungHPLC();
                    evaluasiKesimpulanPane(pane);
                }
            }
        });

        // =========================================================================
        // Evaluator Ekspresi Matematika Aman untuk Faktor Koreksi BM (BM1 / BM2)
        // Menerima angka biasa (1.0, 0.896, 0,896) atau rumus pembagian (425.9/41, (314.4/350.87))
        // =========================================================================
        function evalMathExpression(expr) {
            if (expr === null || expr === undefined) return 1.0;
            var str = String(expr).trim();
            if (str === '') return 1.0;

            str = str.replace(/,/g, '.').replace(/[×xX]/g, '*').replace(/[:÷]/g, '/');

            if (!isNaN(str) && !isNaN(parseFloat(str))) {
                var num = parseFloat(str);
                return num > 0 ? num : 1.0;
            }

            if (!/^[0-9\.\s\(\)\+\-\*\/]+$/.test(str)) {
                return 1.0;
            }

            try {
                var res = Function('"use strict"; return (' + str + ');')();
                if (typeof res === 'number' && !isNaN(res) && isFinite(res) && res > 0) {
                    return res;
                }
            } catch (e) {}
            return 1.0;
        }

        function evalFPFormulaStrict(expr) {
            if (expr === null || expr === undefined) return null;
            var str = String(expr).trim();
            if (str === '') return null;
            str = str.replace(/,/g, '.').replace(/[×xX]/g, '*').replace(/[:÷]/g, '/');
            if (!/^[0-9\.\s\(\)\+\-\*\/]+$/.test(str)) return null;
            if (/[\+\-\*\/\(\.]$/.test(str)) return null;
            try {
                var res = Function('"use strict"; return (' + str + ');')();
                if (typeof res === 'number' && !isNaN(res) && isFinite(res) && res > 0) {
                    return parseFloat(res.toPrecision(12));
                }
            } catch (e) {}
            return null;
        }

        // Helper update badge live preview hasil hitung BM di formulir
        function updateBMPreviewInContainer(container) {
            if (!container) container = document;
            var bmInputs = container.querySelectorAll('.input-faktor-bm, input[name*="[faktor_konversi_bm]"]');
            bmInputs.forEach(function(bmInput) {
                var bmCol = bmInput.closest('.col-md-6') || bmInput.closest('.col-12') || bmInput.parentElement;
                if (!bmCol) return;
                var previewEl = bmCol.querySelector('.bm-calc-preview');
                if (!previewEl) return;
                var evalValEl = previewEl.querySelector('.bm-eval-val');
                var bmRaw = String(bmInput.value || '').trim();
                var bmFactor = evalMathExpression(bmRaw);
                var hasFormula = bmRaw !== '' && (bmRaw.indexOf('/') !== -1 || bmRaw.indexOf('*') !== -1 || bmRaw.indexOf('(') !== -1 || isNaN(bmRaw.replace(/,/g, '.')));
                if (hasFormula || (bmRaw !== '' && parseFloat(bmRaw) !== 1.0)) {
                    if (evalValEl) evalValEl.textContent = parseFloat(bmFactor.toPrecision(8)).toString();
                    previewEl.style.display = 'block';
                } else {
                    previewEl.style.display = 'none';
                }
            });
        }

        // Listener universal input faktor koreksi BM
        document.addEventListener('input', function(e) {
            if (e.target && e.target.matches('.input-faktor-bm, input[name*="[faktor_konversi_bm]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji') || document;
                updateBMPreviewInContainer(pane);
                hitungHPLC();
                hitungSpektrofotometri();
                hitungDisolusi();
            }
        });

        // Auto-Calculator Engine untuk Formulir Disolusi (OB-KIM-06)
        // Sesuai Formula Resmi Excel: POM-06.02/CFM.01/SOP.01/F.01A.08
        // Fk = (V * Fu * Bb * Kb * [BM1/BM2] * 100%) / (Fb * Ab * Ke)
        // % Terlarut (Dx) = Fk * Au
        // =========================================================================
        function hitungDisolusi() {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            panes.forEach(function(pane) {
                var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
                var namaTpl = (pane.getAttribute('data-nama-template') || '').toLowerCase();
                var paramTpl = (pane.getAttribute('data-parameter') || '').toLowerCase();
                if (kodeTpl === 'OB-KIM-06' || namaTpl.indexOf('disolusi') !== -1 || paramTpl.indexOf('disolusi') !== -1 || pane.querySelector('input[name*="[volume_media]"]')) {
                    hitungDisolusiPane(pane);
                }
            });
        }

        function hitungDisolusiPane(pane) {
            var vInput = pane.querySelector('input[name*="[volume_media]"]');               // P12 (V)
            var keInput = pane.querySelector('input[name*="[komposisi_etiket]"]');          // D10 (Ke)
            var kbInput = pane.querySelector('input[name*="[kadar_baku]"]');                // P18 (Kb)
            var spInput = pane.querySelector('input[name*="[susut_pengeringan]"]');         // P19
            var kbKoreksiInput = pane.querySelector('input[name*="[kadar_baku_terkoreksi]"]'); // Kb Terkoreksi (Poin 5)
            var bbInput = pane.querySelector('input[name*="[bobot_baku_mg]"]');             // P21 (Bb)
            var bmInput = pane.querySelector('input[name*="[faktor_konversi_bm]"]');        // BM1/BM2 (Poin 6)
            var abInput = pane.querySelector('input[name*="[hasil_ukur_baku_ab]"]');        // P24 (Ab)
            var fbInput = pane.querySelector('input[name*="[faktor_pengenceran_baku]"]');   // P25 (Fb)
            var fuInput = pane.querySelector('input[name*="[faktor_pengenceran_uji]"]');    // P26 (Fu)

            if (!vInput || !abInput) return;

            var parseDisNum = function(val, fallback) {
                if (val === undefined || val === null) return fallback;
                var s = String(val).trim();
                if (!s) return fallback;
                s = s.replace(/,/g, '.');
                if (/^[0-9\.\s\(\)\+\-\*\/]+$/.test(s) && /[\+\-\*\/]/.test(s)) {
                    try {
                        var ev = Function('"use strict"; return (' + s + ');')();
                        if (typeof ev === 'number' && isFinite(ev)) return ev;
                    } catch (e) {}
                }
                var n = parseFloat(s);
                return isFinite(n) ? n : fallback;
            };

            var V = parseDisNum(vInput ? vInput.value : '', 0);
            var Ke = parseDisNum(keInput ? keInput.value : '', 0);
            var rawKb = parseDisNum(kbInput ? kbInput.value : '', 100);
            var SP = parseDisNum(spInput ? spInput.value : '', 0);
            var Kb = (100 - SP) * (rawKb / 100); // Koreksi kemurnian baku: (100 - SP) * (rawKb / 100)

            // Poin 5: Tampilkan Kadar Terkoreksi Baku (Kb) secara visual ke input field
            if (kbKoreksiInput) {
                kbKoreksiInput.value = Kb.toFixed(2);
            }

            var Bb = parseDisNum(bbInput ? bbInput.value : '', 0);

            // Poin 6: Evaluasi ekspresi rumus BM1 / BM2
            var bmRaw = bmInput ? bmInput.value : '1.0';
            var bmFactor = evalMathExpression(bmRaw);

            // Update badge live preview hasil hitung BM
            var bmCol = bmInput ? bmInput.closest('.col-md-6') : null;
            if (bmCol) {
                var previewEl = bmCol.querySelector('.bm-calc-preview');
                if (previewEl) {
                    var evalValEl = previewEl.querySelector('.bm-eval-val');
                    var strClean = String(bmRaw).trim();
                    var hasFormula = strClean !== '' && (strClean.indexOf('/') !== -1 || strClean.indexOf('*') !== -1 || strClean.indexOf('(') !== -1 || isNaN(strClean.replace(/,/g, '.')));
                    if (hasFormula) {
                        if (evalValEl) evalValEl.textContent = bmFactor.toFixed(4);
                        previewEl.style.display = 'block';
                    } else {
                        previewEl.style.display = 'none';
                    }
                }
            }

            var Ab = parseDisNum(abInput ? abInput.value : '', 0);
            var Fb = parseDisNum(fbInput ? fbInput.value : '', 1);
            var Fu = parseDisNum(fuInput ? fuInput.value : '', 1);

            // Hitung Faktor Perkalian Fk
            var Fk = 0;
            var penyebut = Fb * Ab * Ke;
            if (penyebut > 0 && Bb > 0 && V > 0) {
                // (V * Fu * Bb * (Kb/100 jika persen) * bmFactor * 100%) / (Fb * Ab * Ke)
                Fk = (V * Fu * Bb * (Kb / 100) * bmFactor * 100) / penyebut;
            }

            var fkInput = pane.querySelector('input[name*="[faktor_perkalian_fk]"]');
            if (fkInput && Fk > 0) {
                fkInput.value = Fk.toFixed(4);
            } else if (fkInput && Fk <= 0) {
                Fk = parseDisNum(fkInput.value, 0);
            }

            // Faktor Pengali Tambahan Opsional (Manual / Pengenceran Bertingkat / Koreksi Khusus)
            var fTambahanInput = pane.querySelector('input[name*="[faktor_pengali_tambahan]"]');
            var fTambahanRaw = fTambahanInput ? fTambahanInput.value : '1.0';
            var fTambahan = evalMathExpression(fTambahanRaw);
            if (isNaN(fTambahan) || fTambahan <= 0) fTambahan = 1.0;

            // Update badge live preview hasil evaluasi Faktor Pengali Tambahan jika berupa pecahan (misal: 50/10)
            var fTambahanCol = fTambahanInput ? fTambahanInput.closest('.col-md-6, .col-12') : null;
            if (fTambahanCol) {
                var previewEl2 = fTambahanCol.querySelector('.fk-tambahan-preview');
                if (previewEl2) {
                    var evalValEl2 = previewEl2.querySelector('.fk-tambahan-eval-val');
                    var strClean2 = String(fTambahanRaw).trim();
                    var isCustom = strClean2 !== '' && strClean2 !== '1' && strClean2 !== '1.0' && strClean2 !== '1.00';
                    if (isCustom) {
                        if (evalValEl2) evalValEl2.textContent = fTambahan.toFixed(4);
                        previewEl2.style.display = 'block';
                    } else {
                        previewEl2.style.display = 'none';
                    }
                }
            }

            // Hitung Fk Final = Fk * Faktor Pengali Tambahan (fallback input manual Fk Final jika ada)
            var FkFinal = Fk * fTambahan;
            var fkFinalInput = pane.querySelector('input[name*="[faktor_perkalian_final]"]');
            if (fkFinalInput && FkFinal > 0) {
                fkFinalInput.value = FkFinal.toFixed(4);
            } else if (fkFinalInput && FkFinal <= 0) {
                FkFinal = parseDisNum(fkFinalInput.value, 0);
            }

            // Gunakan FkEfektif (FkFinal jika aktif, fallback Fk) untuk seluruh % zat aktif terlarut
            var FkEfektif = (FkFinal > 0) ? FkFinal : Fk;

            var calcDisTable = function(tblKey) {
                var vals = [];
                var anyAu = pane.querySelector('input[name*="[' + tblKey + ']"]');
                if (!anyAu) return vals;
                var tbl = anyAu.closest('table');
                var trs = tbl ? Array.from(tbl.querySelectorAll('tbody tr')) : [];
                trs.forEach(function(tr) {
                    var auEl = tr.querySelector('input[name*="[pengukuran_au]"]');
                    var dxEl = tr.querySelector('input[name*="[persen_terlarut]"]');
                    if (!auEl) return;
                    var Au = parseDisNum(auEl.value, 0);
                    if (Au > 0 && FkEfektif > 0) {
                        var Dx = FkEfektif * Au;
                        if (dxEl) dxEl.value = Dx.toFixed(2);
                        vals.push(Dx);
                    } else if (dxEl && parseDisNum(dxEl.value, 0) > 0) {
                        vals.push(parseDisNum(dxEl.value, 0));
                    }
                });
                return vals;
            };

            // 1. Hitung % Terlarut tiap bejana 1 - 6 (Tahap S1)
            var terlarutValsS1 = calcDisTable('tabel_s1');

            // Statistik Tahap S1 (Rata-rata & Nilai Minimum 6 Bejana)
            if (terlarutValsS1.length >= 1) {
                var sumS1 = terlarutValsS1.reduce(function(a, c) { return a + c; }, 0);
                var meanS1 = sumS1 / terlarutValsS1.length;
                var minValS1 = Math.min.apply(null, terlarutValsS1);

                var rataInputS1 = pane.querySelector('input[name*="[rata_rata_s1]"]');
                var minInputS1 = pane.querySelector('input[name*="[nilai_minimum_s1]"]');

                if (rataInputS1) rataInputS1.value = meanS1.toFixed(2);
                if (minInputS1) minInputS1.value = parseFloat(minValS1.toPrecision(10)).toString();
            }

            // 2. Hitung % Terlarut tiap bejana 7 - 12 (Tahap S2 jika aktif)
            var trigS2 = pane.querySelector('select[name*="[lakukan_tahap_s2]"]');
            var isAktifS2 = trigS2 && trigS2.value === 'Ya';
            var terlarutValsS2 = [];

            if (isAktifS2) {
                terlarutValsS2 = calcDisTable('tabel_s2');

                // Statistik Gabungan 12 Unit (S1 + S2)
                var all12 = terlarutValsS1.concat(terlarutValsS2);
                if (all12.length >= 1) {
                    var sum12 = all12.reduce(function(a, c) { return a + c; }, 0);
                    var mean12 = sum12 / all12.length;
                    var minVal12 = Math.min.apply(null, all12);

                    var rataInputS2 = pane.querySelector('input[name*="[rata_rata_s2]"], input[name*="[rata_rata_12_unit]"]');
                    var minInputS2 = pane.querySelector('input[name*="[nilai_minimum_s2]"], input[name*="[nilai_minimum_12_unit]"]');

                    if (rataInputS2) rataInputS2.value = mean12.toFixed(2);
                    if (minInputS2) minInputS2.value = parseFloat(minVal12.toPrecision(10)).toString();
                }
            }

            // 3. Hitung % Terlarut tiap bejana 13 - 24 (Tahap S3 jika aktif)
            var trigS3 = pane.querySelector('select[name*="[lakukan_tahap_s3]"]');
            var isAktifS3 = trigS3 && trigS3.value === 'Ya';
            var terlarutValsS3 = [];

            if (isAktifS3) {
                terlarutValsS3 = calcDisTable('tabel_s3');

                // Statistik Gabungan 24 Unit (S1 + S2 + S3)
                var all24 = terlarutValsS1.concat(terlarutValsS2).concat(terlarutValsS3);
                if (all24.length >= 1) {
                    var sum24 = all24.reduce(function(a, c) { return a + c; }, 0);
                    var mean24 = sum24 / all24.length;
                    var minVal24 = Math.min.apply(null, all24);

                    var rataInputS3 = pane.querySelector('input[name*="[rata_rata_s3]"], input[name*="[rata_rata_24_unit]"]');
                    var minInputS3 = pane.querySelector('input[name*="[nilai_minimum_s3]"], input[name*="[nilai_minimum_24_unit]"]');

                    if (rataInputS3) rataInputS3.value = mean24.toFixed(2);
                    if (minInputS3) minInputS3.value = parseFloat(minVal24.toPrecision(10)).toString();
                }
            }

            // Evaluasi kriteria kelulusan disolusi S1/S2/S3 otomatis
            evaluasiKesimpulanPane(pane);
        }

        // Listener untuk OB-KIM-06 Disolusi (termasuk tabel S1, S2, S3, kadar baku, susut pengeringan, rumus BM, Fk manual, & faktor pengali tambahan)
        document.addEventListener('input', function(e) {
            if (e.target && e.target.matches('input[name*="[tabel_s1]"], input[name*="[tabel_s2]"], input[name*="[tabel_s3]"], input[name*="[volume_media]"], input[name*="[komposisi_etiket]"], input[name*="[kadar_baku]"], input[name*="[susut_pengeringan]"], input[name*="[bobot_baku_mg]"], input[name*="[faktor_konversi_bm]"], input[name*="[faktor_perkalian_fk]"], input[name*="[faktor_perkalian_final]"], input[name*="[faktor_pengali_tambahan]"], input[name*="[hasil_ukur_baku_ab]"], input[name*="[faktor_pengenceran_baku]"], input[name*="[faktor_pengenceran_uji]"]')) {
                hitungDisolusi();
            }
        });
        document.addEventListener('change', function(e) {
            if (e.target && e.target.matches('input[name*="[kadar_baku]"], input[name*="[susut_pengeringan]"], input[name*="[faktor_konversi_bm]"], input[name*="[faktor_pengali_tambahan]"], select[name*="[lakukan_tahap_s2]"], select[name*="[lakukan_tahap_s3]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) updateTahapVisibility(pane);
                hitungDisolusi();
            }
        });

        // =========================================================================
        // Auto-Calculator Engine untuk Formulir KLT (OB-KIM-07)
        // Menghitung otomatis: Bobot Zat = Wadah + Zat - Wadah + Sisa
        // =========================================================================
        function hitungKLT() {
            var kltRows = document.querySelectorAll('tr:has(input[name*="[wadah_zat]"])');
            if (!kltRows || kltRows.length === 0) {
                // Alternatif fallback jika browser belum support selector :has
                var allWadahZat = document.querySelectorAll('input[name*="[wadah_zat]"]');
                allWadahZat.forEach(function(wZatInput) {
                    var tr = wZatInput.closest('tr');
                    if (tr) {
                        hitungBarisKLT(tr);
                    }
                });
                return;
            }

            kltRows.forEach(function(row) {
                hitungBarisKLT(row);
            });
        }

        function hitungBarisKLT(tr) {
            var wZatInput = tr.querySelector('input[name*="[wadah_zat]"]');
            var wSisaInput = tr.querySelector('input[name*="[wadah_sisa]"]');
            var bZatInput = tr.querySelector('input[name*="[bobot_zat]"]');

            // Jika baris ini merupakan baris tabel HPLC, lewati (ditangani oleh hitungBarisHPLC)
            if (tr.querySelector('input[name*="[bobot_bersih]"]')) {
                return;
            }

            if (wZatInput && wSisaInput && bZatInput) {
                var wZat = parseNum(wZatInput.value);
                var wSisa = parseNum(wSisaInput.value);
                if (wZat > 0 && wSisa > 0 && wZat >= wSisa) {
                    var bZat = wZat - wSisa;
                    bZatInput.value = bZat.toFixed(4);
                }
            }
        }

        document.addEventListener('input', function(e) {
            if (e.target && (e.target.name && (e.target.name.indexOf('[wadah_zat]') !== -1 || e.target.name.indexOf('[wadah_sisa]') !== -1))) {
                var tr = e.target.closest('tr');
                if (tr) {
                    hitungBarisKLT(tr);
                }
            }
        });

        // =========================================================================
        // Auto-Calculator Engine untuk Formulir HPLC / KCKT (OB-KIM-08)
        // Mendukung 3 Metode: Tablet BR, Tablet Cemplung, dan Sirup / Cairan
        // Rumus Resmi: Kadar = (Lu/Lb) * [Faktor Perkalian Sediaan] * Kb * [Faktor BM] * 100%
        // RPD = |K1 - K2| / Kadar * 100%, Horwitz = 0.5 * 2^(1 - 0.5*log10(C))
        // =========================================================================
        function hitungHPLC() {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            panes.forEach(function(pane) {
                var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
                var namaTpl = (pane.getAttribute('data-nama-template') || '').toLowerCase();
                var paramTpl = (pane.getAttribute('data-parameter') || '').toLowerCase();
                if (kodeTpl === 'KOS-KIM-01' || kodeTpl === 'KOS-KIM-02') {
                    hitungKosmetikHPLCPane(pane, kodeTpl);
                    return;
                }
                if (kodeTpl === 'KOS-KIM-03' || kodeTpl === 'KOS-KIM-04' || kodeTpl === 'KOS-KIM-05' || kodeTpl === 'KOS-KIM-06' || kodeTpl === 'KOS-KIM-07') {
                    hitungKosmetikLainnyaPane(pane, kodeTpl);
                    return;
                }
                if (kodeTpl === 'PANG-KIM-05' || kodeTpl === 'PANG-KIM-06') {
                    hitungKafeinPanganPane(pane);
                    return;
                }
                if (kodeTpl === 'PANG-KIM-07' || kodeTpl === 'PANG-KIM-08' || kodeTpl === 'KOS-KIM-10') {
                    hitungIcpMsPanganPane(pane);
                    return;
                }
                if (kodeTpl === 'KOS-KIM-08') {
                    hitungAasKosmetikPane(pane);
                    return;
                }
                if (kodeTpl === 'KOS-KIM-09') {
                    hitungGcKosmetikPane(pane);
                    return;
                }
                if (kodeTpl === 'PANG-KIM-04') {
                    hitungPanganAASPane(pane, false);
                } else if (kodeTpl.indexOf('PANG-KIM-') === 0) {
                    hitungPanganHPLCPane(pane);
                } else if (kodeTpl === 'OB-KIM-08' || namaTpl.indexOf('kckt') !== -1 || namaTpl.indexOf('hplc') !== -1 || paramTpl.indexOf('kadar') !== -1 || pane.querySelector('table input[name*="[respon_puncak]"]')) {
                    hitungHPLCPane(pane);
                }
            });
        }

        function hitungKosmetikLainnyaPane(pane, kodeTpl) {
            if (!pane) return;
            var setVal = function(namePart, val, dec) {
                var el = pane.querySelector('input[name*="[' + namePart + ']"]');
                if (!el) return;
                if (val === '' || val === null || val === undefined || (typeof val === 'number' && !isFinite(val))) {
                    el.value = '';
                } else if (typeof val === 'number') {
                    el.value = (typeof dec === 'number') ? val.toFixed(dec) : String(val);
                } else {
                    el.value = val;
                }
            };
            var calcWZWS = function(tblSelector) {
                var inps = pane.querySelectorAll(tblSelector);
                if (!inps.length) return [];
                var tbl = inps[0].closest('table');
                var trs = tbl ? Array.from(tbl.querySelectorAll('tbody tr')) : [];
                trs.forEach(function(tr) {
                    var wz = evalSafeExpr((tr.querySelector('input[name*="[wadah_zat]"]') || {}).value);
                    var ws = evalSafeExpr((tr.querySelector('input[name*="[wadah_sisa]"]') || {}).value);
                    var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                    if (isFinite(wz) && isFinite(ws) && inpBB) {
                        inpBB.value = (wz - ws).toFixed(4);
                    }
                });
                return trs;
            };

            if (kodeTpl === 'KOS-KIM-03') {
                calcWZWS('input[name*="[tabel_reaksi_warna]"]');
                return;
            }

            if (kodeTpl === 'KOS-KIM-04') {
                var trs = calcWZWS('input[name*="[tabel_zat_uji]"]');
                var nHasil = evalSafeExpr((pane.querySelector('input[name*="[hasil_pembakuan_n]"]') || {}).value);
                var nAcuan = evalSafeExpr((pane.querySelector('input[name*="[kesetaraan_n_acuan]"]') || {}).value);
                var fEq    = evalSafeExpr((pane.querySelector('input[name*="[kesetaraan_mg]"]') || {}).value);
                var vBlank = 0;
                var ujiKadars = [];
                trs.forEach(function(tr) {
                    var bag = ((tr.querySelector('input[name*="[bagian]"]') || {}).value || '').toLowerCase();
                    var w   = evalSafeExpr((tr.querySelector('input[name*="[bobot_bersih]"]') || {}).value);
                    var v   = evalSafeExpr((tr.querySelector('input[name*="[volume_titran]"]') || {}).value);
                    var inpK = tr.querySelector('input[name*="[kadar_persen]"]');
                    if (bag.indexOf('blanko') !== -1) {
                        if (isFinite(v)) vBlank = v;
                        return;
                    }
                    if (isFinite(v) && isFinite(nHasil) && isFinite(fEq) && isFinite(nAcuan) && nAcuan > 0 && isFinite(w) && w > 0) {
                        var vNet = v - vBlank;
                        var pct = ((vNet * nHasil * fEq) / (w * nAcuan)) * 100;
                        if (inpK) inpK.value = pct.toFixed(4);
                        ujiKadars.push(pct);
                    }
                });
                var k1 = isFinite(ujiKadars[0]) ? ujiKadars[0] : NaN;
                var k2 = isFinite(ujiKadars[1]) ? ujiKadars[1] : NaN;
                setVal('kadar1_sampel', k1, 4);
                setVal('kadar2_sampel', k2, 4);
                var kRata = (isFinite(k1) && isFinite(k2)) ? ((k1 + k2) / 2) : (isFinite(k1) ? k1 : k2);
                setVal('rata_kadar_sampel', kRata, 4);
                if (isFinite(k1) && isFinite(k2) && isFinite(kRata) && kRata > 0) {
                    setVal('nilai_rpd', (Math.abs(k2 - k1) / kRata) * 100, 4);
                    var cFrac = kRata / 100;
                    if (cFrac > 0) setVal('syarat_horwitz', 0.5 * Math.pow(2, 1 - 0.5 * Math.log10(cFrac)), 2);
                }
                return;
            }

            if (kodeTpl === 'KOS-KIM-05') {
                var trs = calcWZWS('input[name*="[tabel_klt]"]');
                var jRambat = evalSafeExpr((pane.querySelector('input[name*="[jarak_rambat]"]') || {}).value);
                trs.forEach(function(tr, idx) {
                    var b  = evalSafeExpr((tr.querySelector('input[name*="[bobot_bersih]"]') || {}).value);
                    var fp = evalSafeExpr((tr.querySelector('input[name*="[pengenceran]"]') || {}).value);
                    var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                    if (isFinite(b) && isFinite(fp) && fp > 0 && inpC) {
                        inpC.value = (idx === 0 ? (b / fp) * 1000 : (b / fp)).toFixed(2);
                    }
                    if (isFinite(jRambat) && jRambat > 0) {
                        var j1 = evalSafeExpr((tr.querySelector('input[name*="[jarak_bercak_1]"]') || {}).value);
                        var j2 = evalSafeExpr((tr.querySelector('input[name*="[jarak_bercak_2]"]') || {}).value);
                        var r1 = tr.querySelector('input[name*="[rf_1]"]');
                        var r2 = tr.querySelector('input[name*="[rf_2]"]');
                        if (r1 && isFinite(j1)) r1.value = (j1 / jRambat).toFixed(4);
                        if (r2 && isFinite(j2)) r2.value = (j2 / jRambat).toFixed(4);
                    }
                });
                return;
            }

            if (kodeTpl === 'KOS-KIM-06') {
                var trs = calcWZWS('input[name*="[tabel_gcms_uji]"]');
                trs.forEach(function(tr) {
                    var aA = evalSafeExpr((tr.querySelector('input[name*="[area_a]"]') || {}).value);
                    var aB = evalSafeExpr((tr.querySelector('input[name*="[area_b]"]') || {}).value);
                    var aC = evalSafeExpr((tr.querySelector('input[name*="[area_c]"]') || {}).value);
                    var rBA = tr.querySelector('input[name*="[rasio_b_a]"]');
                    var rCA = tr.querySelector('input[name*="[rasio_c_a]"]');
                    if (rBA && isFinite(aA) && aA > 0 && isFinite(aB)) rBA.value = ((aB / aA) * 100).toFixed(2);
                    if (rCA && isFinite(aA) && aA > 0 && isFinite(aC)) rCA.value = ((aC / aA) * 100).toFixed(2);
                });
                return;
            }

            if (kodeTpl === 'KOS-KIM-07') {
                var bbInduk = evalSafeExpr((pane.querySelector('input[name*="[baku_bobot_induk]"]') || {}).value);
                var volInd  = evalSafeExpr((pane.querySelector('input[name*="[baku_vol_induk]"]') || {}).value);
                var kadFr   = evalSafeExpr((pane.querySelector('input[name*="[baku_kadar_fraksi]"]') || {}).value);
                var spFr    = evalSafeExpr((pane.querySelector('input[name*="[baku_sp_fraksi]"]') || {}).value);
                if (!isFinite(kadFr)) kadFr = 1;
                if (!isFinite(spFr)) spFr = 0;

                var pts = [];
                var kalInps = pane.querySelectorAll('input[name*="[tabel_kalibrasi_gcms]"]');
                if (kalInps.length > 0) {
                    var tblKal = kalInps[0].closest('table');
                    Array.from(tblKal.querySelectorAll('tbody tr')).forEach(function(tr) {
                        var vp = evalSafeExpr((tr.querySelector('input[name*="[vol_pipet]"]') || {}).value);
                        var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                        var cVal = NaN;
                        if (isFinite(bbInduk) && isFinite(volInd) && volInd > 0 && isFinite(vp)) {
                            cVal = ((bbInduk / volInd) * vp / 25) * 1000 * (kadFr - spFr);
                            if (inpC) inpC.value = cVal.toFixed(4);
                        } else if (inpC) {
                            cVal = evalSafeExpr(inpC.value);
                        }
                        var aAn = evalSafeExpr((tr.querySelector('input[name*="[area_analit]"]') || {}).value);
                        var aIS = evalSafeExpr((tr.querySelector('input[name*="[area_is]"]') || {}).value);
                        var inpRas = tr.querySelector('input[name*="[rasio_area]"]');
                        var ras = NaN;
                        if (isFinite(aAn) && isFinite(aIS) && aIS > 0) {
                            ras = aAn / aIS;
                            if (inpRas) inpRas.value = ras.toFixed(6);
                        } else if (inpRas) {
                            ras = evalSafeExpr(inpRas.value);
                        }
                        if (isFinite(cVal) && isFinite(ras)) pts.push({ x: cVal, y: ras });
                    });
                }

                var slope = NaN, intercept = NaN, rVal = NaN;
                if (pts.length >= 2) {
                    var n = pts.length, sx = 0, sy = 0;
                    pts.forEach(function(p) { sx += p.x; sy += p.y; });
                    var mx = sx / n, my = sy / n, sxx = 0, syy = 0, sxy = 0;
                    pts.forEach(function(p) {
                        var dx = p.x - mx, dy = p.y - my;
                        sxx += dx * dx; syy += dy * dy; sxy += dx * dy;
                    });
                    if (sxx > 0) {
                        slope = sxy / sxx;
                        intercept = my - slope * mx;
                        rVal = syy > 0 ? (sxy / Math.sqrt(sxx * syy)) : NaN;
                        setVal('regresi_slope', slope, 6);
                        setVal('regresi_intercept', intercept, 6);
                        setVal('regresi_r', rVal, 6);
                    }
                }

                var trsU = calcWZWS('input[name*="[tabel_zat_uji]"]');
                var kadars = [];
                trsU.forEach(function(tr, idx) {
                    var w   = evalSafeExpr((tr.querySelector('input[name*="[bobot_bersih]"]') || {}).value);
                    var fp  = evalSafeExpr((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                    var aAn = evalSafeExpr((tr.querySelector('input[name*="[area_analit]"]') || {}).value);
                    var aIS = evalSafeExpr((tr.querySelector('input[name*="[area_is]"]') || {}).value);
                    var inpRas = tr.querySelector('input[name*="[rasio_area]"]');
                    var inpK   = tr.querySelector('input[name*="[kadar_persen]"]');
                    if (isFinite(aAn) && isFinite(aIS) && aIS > 0) {
                        var ras = aAn / aIS;
                        if (inpRas) inpRas.value = ras.toFixed(6);
                        if (isFinite(slope) && slope !== 0 && isFinite(intercept) && isFinite(fp) && isFinite(w) && w > 0) {
                            var pct = ((ras - intercept) / slope) * (fp / w) / 10000 * kadFr;
                            if (inpK) inpK.value = pct.toFixed(5);
                            kadars[idx] = pct;
                        }
                    }
                });
                var k1 = isFinite(kadars[0]) ? kadars[0] : NaN;
                var k2 = isFinite(kadars[1]) ? kadars[1] : NaN;
                setVal('kadar1_sampel', k1, 5);
                setVal('kadar2_sampel', k2, 5);
                var kRata = (isFinite(k1) && isFinite(k2)) ? ((k1 + k2) / 2) : (isFinite(k1) ? k1 : k2);
                setVal('rata_kadar_sampel', kRata, 5);
                if (isFinite(k1) && isFinite(k2) && isFinite(kRata) && kRata > 0) {
                    setVal('nilai_rpd', (Math.abs(k1 - k2) / kRata) * 100, 4);
                    var cFrac = kRata / 100;
                    if (cFrac > 0) setVal('syarat_horwitz', 0.5 * Math.pow(2, 1 - 0.5 * Math.log10(cFrac)), 2);
                }
            }
        }

        function hitungKosmetikHPLCPane(pane, kodeTpl) {
            if (!pane) return;
            var setVal = function(namePart, val, dec) {
                var el = pane.querySelector('input[name*="[' + namePart + ']"]');
                if (!el) return;
                if (val === '' || val === null || val === undefined || (typeof val === 'number' && !isFinite(val))) {
                    el.value = '';
                } else if (typeof val === 'number') {
                    el.value = (typeof dec === 'number') ? val.toFixed(dec) : String(val);
                } else {
                    el.value = val;
                }
            };

            if (kodeTpl === 'KOS-KIM-02') {
                // Pewarna Simultan Kosmetik: Bobot Bersih = WZ - WS, Kons = Bobot / FP * 1000, Spike = Kons / 5
                var bakuC = [];
                var bInputs = pane.querySelectorAll('input[name*="[tabel_baku_pewarna]"]');
                if (bInputs.length > 0) {
                    var tblB = bInputs[0].closest('table');
                    Array.from(tblB.querySelectorAll('tbody tr')).forEach(function(tr, idx) {
                        var wz = evalSafeExpr((tr.querySelector('input[name*="[wadah_zat]"]') || {}).value);
                        var ws = evalSafeExpr((tr.querySelector('input[name*="[wadah_sisa]"]') || {}).value);
                        var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                        var bb = (isFinite(wz) && isFinite(ws)) ? (wz - ws) : evalSafeExpr(inpBB ? inpBB.value : '');
                        if (isFinite(wz) && isFinite(ws) && inpBB) inpBB.value = bb.toFixed(4);
                        var fp = evalSafeExpr((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                        var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                        if (isFinite(bb) && isFinite(fp) && fp > 0) {
                            var c = (bb / fp) * 1000;
                            if (inpC) inpC.value = c.toFixed(2);
                            bakuC[idx] = c;
                        }
                    });
                }
                var uInputs = pane.querySelectorAll('input[name*="[tabel_zat_uji]"]');
                if (uInputs.length > 0) {
                    var tblU = uInputs[0].closest('table');
                    Array.from(tblU.querySelectorAll('tbody tr')).forEach(function(tr) {
                        var wz = evalSafeExpr((tr.querySelector('input[name*="[wadah_zat]"]') || {}).value);
                        var ws = evalSafeExpr((tr.querySelector('input[name*="[wadah_sisa]"]') || {}).value);
                        var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                        if (isFinite(wz) && isFinite(ws) && inpBB) inpBB.value = (wz - ws).toFixed(4);
                    });
                }
                var sInputs = pane.querySelectorAll('input[name*="[tabel_spiked_sample]"]');
                if (sInputs.length > 0) {
                    var tblS = sInputs[0].closest('table');
                    Array.from(tblS.querySelectorAll('tbody tr')).forEach(function(tr, idx) {
                        var inpCS = tr.querySelector('input[name*="[konsentrasi_spike]"]');
                        if (inpCS && isFinite(bakuC[idx])) inpCS.value = (bakuC[idx] / 5).toFixed(2);
                    });
                }
                return;
            }

            // KOS-KIM-01: Tabir Surya Simultan (MA 28/KO/16)
            var tInputs = pane.querySelectorAll('input[name*="[tabel_baku_tabir_surya]"]');
            var cUtama = NaN;
            if (tInputs.length > 0) {
                var tblT = tInputs[0].closest('table');
                Array.from(tblT.querySelectorAll('tbody tr')).forEach(function(tr, idx) {
                    var kb = evalSafeExpr((tr.querySelector('input[name*="[kadar_baku]"]') || {}).value);
                    var sp = evalSafeExpr((tr.querySelector('input[name*="[susut_pengeringan]"]') || {}).value);
                    if (!isFinite(sp)) sp = 0;
                    var wz = evalSafeExpr((tr.querySelector('input[name*="[wadah_zat]"]') || {}).value);
                    var ws = evalSafeExpr((tr.querySelector('input[name*="[wadah_sisa]"]') || {}).value);
                    var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                    var bb = (isFinite(wz) && isFinite(ws)) ? (wz - ws) : evalSafeExpr(inpBB ? inpBB.value : '');
                    if (isFinite(wz) && isFinite(ws) && inpBB) inpBB.value = bb.toFixed(4);
                    var fp = evalSafeExpr((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                    var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                    if (isFinite(bb) && isFinite(fp) && fp > 0 && isFinite(kb)) {
                        var c = (bb / fp) * 1000 * (kb / 100) * ((100 - sp) / 100);
                        if (inpC) inpC.value = c.toFixed(4);
                        if (idx === 0) cUtama = bb * (kb / 100) * ((100 - sp) / 100) * 10; // per F1=100 mL * 1000
                    }
                });
            }

            var pts = [];
            var kInputs = pane.querySelectorAll('input[name*="[tabel_baku_kurva]"]');
            if (kInputs.length > 0) {
                var tblK = kInputs[0].closest('table');
                Array.from(tblK.querySelectorAll('tbody tr')).forEach(function(tr) {
                    var f2 = evalSafeExpr((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                    var inpX = tr.querySelector('input[name*="[konsentrasi]"]');
                    var xVal = NaN;
                    if (isFinite(cUtama) && isFinite(f2) && f2 > 0) {
                        xVal = cUtama / f2;
                        if (inpX) inpX.value = xVal.toFixed(4);
                    } else if (inpX) {
                        xVal = evalSafeExpr(inpX.value);
                    }
                    var yVal = evalSafeExpr((tr.querySelector('input[name*="[respon_puncak]"]') || {}).value);
                    if (isFinite(xVal) && isFinite(yVal)) pts.push({ x: xVal, y: yVal });
                });
            }

            var slope = NaN, intercept = NaN, rVal = NaN;
            if (pts.length >= 2) {
                var n = pts.length, sx = 0, sy = 0;
                pts.forEach(function(p) { sx += p.x; sy += p.y; });
                var mx = sx / n, my = sy / n, sxx = 0, syy = 0, sxy = 0;
                pts.forEach(function(p) {
                    var dx = p.x - mx, dy = p.y - my;
                    sxx += dx * dx; syy += dy * dy; sxy += dx * dy;
                });
                if (sxx > 0) {
                    slope = sxy / sxx;
                    intercept = my - slope * mx;
                    rVal = syy > 0 ? (sxy / Math.sqrt(sxx * syy)) : NaN;
                    setVal('regresi_slope', slope, 4);
                    setVal('regresi_intercept', intercept, 4);
                    setVal('regresi_r', rVal, 5);
                }
            }

            var kadars = [];
            var zInputs = pane.querySelectorAll('input[name*="[tabel_zat_uji]"]');
            if (zInputs.length > 0) {
                var tblZ = zInputs[0].closest('table');
                Array.from(tblZ.querySelectorAll('tbody tr')).forEach(function(tr, idx) {
                    var wz = evalSafeExpr((tr.querySelector('input[name*="[wadah_zat]"]') || {}).value);
                    var ws = evalSafeExpr((tr.querySelector('input[name*="[wadah_sisa]"]') || {}).value);
                    var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                    var m = (isFinite(wz) && isFinite(ws)) ? (wz - ws) : evalSafeExpr(inpBB ? inpBB.value : '');
                    if (isFinite(wz) && isFinite(ws) && inpBB) inpBB.value = m.toFixed(4);
                    var fu = evalSafeExpr((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                    var area = evalSafeExpr((tr.querySelector('input[name*="[respon_puncak]"]') || {}).value);
                    var inpK = tr.querySelector('input[name*="[kadar_persen]"]');
                    if (isFinite(area) && isFinite(slope) && slope !== 0 && isFinite(intercept) && isFinite(fu) && isFinite(m) && m > 0) {
                        var xi = (area - intercept) / slope;
                        var pct = ((xi * fu) / (10000 * m)) * 0.01;
                        if (inpK) inpK.value = pct.toFixed(5);
                        kadars[idx] = pct;
                    }
                });
            }

            var k1 = isFinite(kadars[0]) ? kadars[0] : NaN;
            var k2 = isFinite(kadars[1]) ? kadars[1] : NaN;
            setVal('kadar1_sampel', k1, 5);
            setVal('kadar2_sampel', k2, 5);
            var kRata = (isFinite(k1) && isFinite(k2)) ? ((k1 + k2) / 2) : (isFinite(k1) ? k1 : k2);
            setVal('rata_kadar_sampel', kRata, 5);
            if (isFinite(k1) && isFinite(k2) && isFinite(kRata) && kRata > 0) {
                setVal('nilai_rpd', (Math.abs(k1 - k2) / kRata) * 100, 4);
                setVal('syarat_horwitz', 0.5 * Math.pow(2, 1 - 0.5 * Math.log10(kRata)), 4);
            }
        }

        function evalSafeExpr(raw) {
            if (raw === null || raw === undefined) return NaN;
            var s = String(raw).trim().replace(/,/g, '.');
            if (!s || s === '-') return NaN;
            if (/^[0-9+\-*/().\s]+$/.test(s)) {
                try {
                    var val = Function('"use strict"; return (' + s + ')')();
                    return (typeof val === 'number' && isFinite(val)) ? val : NaN;
                } catch (e) {
                    return NaN;
                }
            }
            return parseFloat(s);
        }

        function renderKafeinRegressionSVG(pane, pts, slope, intercept, rVal, r2Val) {
            var svg = pane.querySelector('.kafein-regression-svg');
            var badge = pane.querySelector('.kafein-r-badge');
            if (!svg) return;

            if (badge) {
                if (pts.length >= 2 && isFinite(rVal)) {
                    var pass = rVal >= 0.998;
                    badge.className = 'badge kafein-r-badge ' + (pass ? 'bg-success' : 'bg-danger');
                    badge.textContent = 'r = ' + rVal.toFixed(6) + (pass ? ' (Memenuhi r ≥ 0.998)' : ' (Tidak Memenuhi r < 0.998)');
                } else {
                    badge.className = 'badge bg-light text-muted border kafein-r-badge';
                    badge.textContent = 'Menunggu minimal 2 titik deret baku...';
                }
            }

            var W = 640, H = 280;
            var padL = 72, padR = 24, padT = 32, padB = 46;
            var plotW = W - padL - padR;
            var plotH = H - padT - padB;

            if (pts.length < 2 || !isFinite(slope) || !isFinite(intercept)) {
                svg.innerHTML = '<text x="320" y="140" text-anchor="middle" fill="#94a3b8" font-size="13">Masukkan minimal 2 titik Konsentrasi &amp; Respon Puncak untuk menampilkan kurva kalibrasi</text>';
                return;
            }

            var minX = Math.min.apply(null, pts.map(function(p) { return p.x; }));
            var maxX = Math.max.apply(null, pts.map(function(p) { return p.x; }));
            var minY = Math.min.apply(null, pts.map(function(p) { return p.y; }));
            var maxY = Math.max.apply(null, pts.map(function(p) { return p.y; }));
            if (minX > 0) minX = 0;
            if (minY > 0) minY = 0;
            if (maxX <= minX) maxX = minX + 1;
            if (maxY <= minY) maxY = minY + 1;
            maxX = maxX * 1.08;
            maxY = maxY * 1.1;

            function sx(x) { return padL + ((x - minX) / (maxX - minX)) * plotW; }
            function sy(y) { return padT + plotH - ((y - minY) / (maxY - minY)) * plotH; }

            var out = [];
            // Grid lines (5 steps)
            for (var i = 0; i <= 5; i++) {
                var gx = minX + (maxX - minX) * (i / 5);
                var gy = minY + (maxY - minY) * (i / 5);
                var px = sx(gx), py = sy(gy);
                out.push('<line x1="' + padL + '" y1="' + py.toFixed(1) + '" x2="' + (W - padR) + '" y2="' + py.toFixed(1) + '" stroke="#e2e8f0" stroke-width="1"/>');
                out.push('<line x1="' + px.toFixed(1) + '" y1="' + padT + '" x2="' + px.toFixed(1) + '" y2="' + (H - padB) + '" stroke="#f1f5f9" stroke-width="1"/>');
                out.push('<text x="' + (padL - 8) + '" y="' + (py + 4).toFixed(1) + '" text-anchor="end" fill="#64748b" font-size="10">' + Math.round(gy).toLocaleString('id-ID') + '</text>');
                out.push('<text x="' + px.toFixed(1) + '" y="' + (H - padB + 16) + '" text-anchor="middle" fill="#64748b" font-size="10">' + gx.toFixed(1) + '</text>');
            }

            // Axes
            out.push('<line x1="' + padL + '" y1="' + padT + '" x2="' + padL + '" y2="' + (H - padB) + '" stroke="#334155" stroke-width="1.5"/>');
            out.push('<line x1="' + padL + '" y1="' + (H - padB) + '" x2="' + (W - padR) + '" y2="' + (H - padB) + '" stroke="#334155" stroke-width="1.5"/>');

            // Axis labels
            out.push('<text x="' + (padL + plotW / 2) + '" y="' + (H - 8) + '" text-anchor="middle" fill="#334155" font-size="11" font-weight="600">Konsentrasi (µg/mL)</text>');
            out.push('<text x="16" y="' + (padT + plotH / 2) + '" text-anchor="middle" fill="#334155" font-size="11" font-weight="600" transform="rotate(-90 16 ' + (padT + plotH / 2) + ')">Respon Puncak (Area)</text>');

            // Trendline
            var x1 = minX, x2 = maxX * 0.96;
            var y1 = slope * x1 + intercept;
            var y2 = slope * x2 + intercept;
            out.push('<line x1="' + sx(x1).toFixed(1) + '" y1="' + sy(y1).toFixed(1) + '" x2="' + sx(x2).toFixed(1) + '" y2="' + sy(y2).toFixed(1) + '" stroke="#dc2626" stroke-width="2" stroke-dasharray="5,3"/>');

            // Points
            pts.forEach(function(p) {
                out.push('<circle cx="' + sx(p.x).toFixed(1) + '" cy="' + sy(p.y).toFixed(1) + '" r="4.5" fill="#2563eb" stroke="#ffffff" stroke-width="1.5"/>');
            });

            // Equation box
            var sign = intercept >= 0 ? ' + ' : ' - ';
            var eqText = 'y = ' + slope.toFixed(2) + 'x' + sign + Math.abs(intercept).toFixed(2) + '   |   R² = ' + r2Val.toFixed(5) + '   |   r = ' + rVal.toFixed(5);
            out.push('<text x="' + (padL + 10) + '" y="20" fill="#0f172a" font-size="11" font-weight="700">' + eqText + '</text>');

            svg.innerHTML = out.join('');
        }

        function hitungKafeinPanganPane(pane) {
            if (!pane) return;

            var setVal = function(namePart, val, dec) {
                var el = pane.querySelector('input[name*="[' + namePart + ']"]');
                if (!el) return;
                if (val === '' || val === null || val === undefined || (typeof val === 'number' && !isFinite(val))) {
                    el.value = '';
                } else if (typeof val === 'number') {
                    el.value = (typeof dec === 'number') ? val.toFixed(dec) : String(val);
                } else {
                    el.value = val;
                }
            };

            // 1. Kadar & Susut Pengeringan Baku Pembanding
            var kadarBakuRaw = evalSafeExpr((pane.querySelector('input[name*="[baku_kadar]"]') || {}).value);
            var spBakuRaw = evalSafeExpr((pane.querySelector('input[name*="[baku_sp]"]') || {}).value);
            var kadarBakuFrac = isFinite(kadarBakuRaw) ? (kadarBakuRaw > 1 ? kadarBakuRaw / 100 : kadarBakuRaw) : NaN;
            var spBakuPct = isFinite(spBakuRaw) ? spBakuRaw : 0;

            // 2. Tabel Baku Induk & Baku Antara
            var concInduk = NaN;
            var concAntara = NaN;
            var indukRows = pane.querySelectorAll('input[name*="[tabel_baku_induk_antara]"]');
            if (indukRows.length > 0) {
                var tblInduk = indukRows[0].closest('table');
                var trsInduk = tblInduk ? Array.from(tblInduk.querySelectorAll('tbody tr')) : [];
                trsInduk.forEach(function(tr, idx) {
                    var inpTahap = tr.querySelector('input[name*="[tahap]"]');
                    var label = inpTahap ? inpTahap.value.toLowerCase() : '';
                    var inpWZ = tr.querySelector('input[name*="[wadah_zat]"]');
                    var inpWS = tr.querySelector('input[name*="[wadah_sisa]"]');
                    var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                    var inpFP = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                    var inpC = tr.querySelector('input[name*="[konsentrasi]"]');

                    if (label.indexOf('induk') !== -1 || idx === 0) {
                        var wz = evalSafeExpr(inpWZ ? inpWZ.value : '');
                        var ws = evalSafeExpr(inpWS ? inpWS.value : '');
                        var bb = (isFinite(wz) && isFinite(ws)) ? (wz - ws) : evalSafeExpr(inpBB ? inpBB.value : '');
                        if (isFinite(wz) && isFinite(ws) && inpBB) {
                            inpBB.value = bb.toFixed(4);
                        }
                        var fp = evalSafeExpr(inpFP ? inpFP.value : '');
                        if (isFinite(bb) && isFinite(fp) && fp > 0 && isFinite(kadarBakuFrac)) {
                            concInduk = (bb / fp) * kadarBakuFrac * ((100 - spBakuPct) / 100) * 1000;
                            if (inpC) inpC.value = concInduk.toFixed(4);
                        } else if (inpC && isFinite(evalSafeExpr(inpC.value))) {
                            concInduk = evalSafeExpr(inpC.value);
                        }
                    } else if (label.indexOf('antara') !== -1 || idx === 1) {
                        var fpA = evalSafeExpr(inpFP ? inpFP.value : '');
                        if (isFinite(concInduk) && isFinite(fpA) && fpA > 0) {
                            concAntara = concInduk / fpA;
                            if (inpC) inpC.value = concAntara.toFixed(4);
                        } else if (inpC && isFinite(evalSafeExpr(inpC.value))) {
                            concAntara = evalSafeExpr(inpC.value);
                        }
                    }
                });
            }

            // 3. Deret Baku Kerja & Pasangan Kurva Kalibrasi (X, Y)
            var pts = [];
            var kerjaInputs = pane.querySelectorAll('input[name*="[tabel_baku_kerja]"]');
            if (kerjaInputs.length > 0) {
                var tblKerja = kerjaInputs[0].closest('table');
                var trsKerja = tblKerja ? Array.from(tblKerja.querySelectorAll('tbody tr')) : [];
                trsKerja.forEach(function(tr) {
                    var inpFP = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                    var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                    var inpY = tr.querySelector('input[name*="[respon_puncak]"]');
                    var fp = evalSafeExpr(inpFP ? inpFP.value : '');
                    var cVal = NaN;
                    if (isFinite(concAntara) && concAntara > 0 && isFinite(fp) && fp > 0) {
                        cVal = concAntara / fp;
                        if (inpC) inpC.value = cVal.toFixed(4);
                    } else if (inpC) {
                        cVal = evalSafeExpr(inpC.value);
                    }
                    var yVal = evalSafeExpr(inpY ? inpY.value : '');
                    if (isFinite(cVal) && isFinite(yVal)) {
                        pts.push({ x: cVal, y: yVal });
                    }
                });
            }

            // 4. Regresi Linear (Slope b, Intercept a, r, R2)
            var slope = NaN, intercept = NaN, rVal = NaN, r2Val = NaN;
            if (pts.length >= 2) {
                var n = pts.length;
                var sumX = 0, sumY = 0;
                pts.forEach(function(p) { sumX += p.x; sumY += p.y; });
                var meanX = sumX / n, meanY = sumY / n;
                var sxx = 0, syy = 0, sxy = 0;
                pts.forEach(function(p) {
                    var dx = p.x - meanX;
                    var dy = p.y - meanY;
                    sxx += dx * dx;
                    syy += dy * dy;
                    sxy += dx * dy;
                });
                if (sxx > 0) {
                    slope = sxy / sxx;
                    intercept = meanY - slope * meanX;
                    rVal = syy > 0 ? (sxy / Math.sqrt(sxx * syy)) : NaN;
                    r2Val = isFinite(rVal) ? (rVal * rVal) : NaN;
                    var sign = intercept >= 0 ? ' + ' : ' - ';
                    setVal('persamaan_regresi', 'y = ' + slope.toFixed(4) + 'x' + sign + Math.abs(intercept).toFixed(4));
                    setVal('slope', slope, 6);
                    setVal('intercept', intercept, 6);
                    setVal('koefisien_korelasi', rVal, 6);
                    setVal('koefisien_determinasi', r2Val, 6);
                }
            } else {
                setVal('persamaan_regresi', '');
                setVal('slope', '');
                setVal('intercept', '');
                setVal('koefisien_korelasi', '');
                setVal('koefisien_determinasi', '');
            }
            renderKafeinRegressionSVG(pane, pts, slope, intercept, rVal, r2Val);

            // 5. Zat Uji Duplo (Kadar 1, Kadar 2, Rata-rata, RPD, 1/2 CV Horwitz)
            var kadars = [];
            var ujiInputs = pane.querySelectorAll('input[name*="[tabel_zat_uji]"]');
            if (ujiInputs.length > 0) {
                var tblUji = ujiInputs[0].closest('table');
                var trsUji = tblUji ? Array.from(tblUji.querySelectorAll('tbody tr')) : [];
                trsUji.forEach(function(tr, idx) {
                    var inpWZ = tr.querySelector('input[name*="[wadah_zat]"]');
                    var inpWS = tr.querySelector('input[name*="[wadah_sisa]"]');
                    var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                    var inpFP = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                    var inpX = tr.querySelector('input[name*="[konsentrasi_terukur]"]');
                    var inpY = tr.querySelector('input[name*="[respon_puncak]"]');

                    var wz = evalSafeExpr(inpWZ ? inpWZ.value : '');
                    var ws = evalSafeExpr(inpWS ? inpWS.value : '');
                    var w = (isFinite(wz) && isFinite(ws)) ? (wz - ws) : evalSafeExpr(inpBB ? inpBB.value : '');
                    if (isFinite(wz) && isFinite(ws) && inpBB) {
                        inpBB.value = w.toFixed(4);
                    }

                    var fp = evalSafeExpr(inpFP ? inpFP.value : '');
                    var yVal = evalSafeExpr(inpY ? inpY.value : '');
                    var xVal = NaN;
                    if (isFinite(yVal) && isFinite(slope) && slope !== 0 && isFinite(intercept)) {
                        xVal = (yVal - intercept) / slope;
                        if (inpX) inpX.value = xVal.toFixed(4);
                    } else if (inpX) {
                        xVal = evalSafeExpr(inpX.value);
                    }

                    if (isFinite(xVal) && isFinite(fp) && fp > 0 && isFinite(w) && w > 0) {
                        var k = (xVal * fp) / w;
                        kadars[idx] = k;
                    }
                });
            }

            var k1 = isFinite(kadars[0]) ? kadars[0] : NaN;
            var k2 = isFinite(kadars[1]) ? kadars[1] : NaN;
            setVal('kadar_replikasi_1', k1, 2);
            setVal('kadar_replikasi_2', k2, 2);

            var kRata = NaN;
            if (isFinite(k1) && isFinite(k2)) {
                kRata = (k1 + k2) / 2;
            } else if (isFinite(k1)) {
                kRata = k1;
            } else if (isFinite(k2)) {
                kRata = k2;
            }

            setVal('kadar_rata_mg', kRata, 2);
            setVal('kadar_rata_persen', isFinite(kRata) ? (kRata / 10000) : NaN, 4);

            if (isFinite(k1) && isFinite(k2) && isFinite(kRata) && kRata > 0) {
                var rpd = (Math.abs(k1 - k2) / kRata) * 100;
                var cFrac = kRata / 1000000;
                var horwitz = cFrac > 0 ? (0.5 * Math.pow(2, 1 - 0.5 * Math.log10(cFrac))) : NaN;
                setVal('rpd', rpd, 2);
                setVal('syarat_horwitz', horwitz, 2);
            } else {
                setVal('rpd', '');
                setVal('syarat_horwitz', '');
            }

            // 6. Kadar Air & Kadar Kafein Anhidrat
            var ka1 = evalSafeExpr((pane.querySelector('input[name*="[kadar_air_1]"]') || {}).value);
            var ka2 = evalSafeExpr((pane.querySelector('input[name*="[kadar_air_2]"]') || {}).value);
            var kaRata = NaN;
            if (isFinite(ka1) && isFinite(ka2)) {
                kaRata = (ka1 + ka2) / 2;
            } else if (isFinite(ka1)) {
                kaRata = ka1;
            } else if (isFinite(ka2)) {
                kaRata = ka2;
            }
            setVal('kadar_air_rata', kaRata, 2);

            if (isFinite(kRata) && isFinite(kaRata) && kaRata < 100) {
                var kAnhidrat = (kRata / (100 - kaRata)) * 100;
                setVal('kadar_anhidrat_mg', kAnhidrat, 2);
                setVal('kadar_anhidrat_persen', kAnhidrat / 10000, 4);
            } else {
                setVal('kadar_anhidrat_mg', '');
                setVal('kadar_anhidrat_persen', '');
            }

            // 7. Recovery / Spiked Sample (khusus PANG-KIM-06 Pewarna Simultan, opsional)
            var volSpike = evalSafeExpr((pane.querySelector('input[name*="[spike_vol_baku_ml]"]') || {}).value);
            var wSpike = evalSafeExpr((pane.querySelector('input[name*="[spike_bobot_sampel_g]"]') || {}).value);
            var kTanpaSpike = evalSafeExpr((pane.querySelector('input[name*="[spike_kadar_tanpa_spike]"]') || {}).value);
            if (!isFinite(kTanpaSpike)) kTanpaSpike = 0;

            if (isFinite(concAntara) && concAntara > 0 && isFinite(volSpike) && volSpike > 0 && isFinite(wSpike) && wSpike > 0) {
                var kTambah = (concAntara * volSpike) / wSpike;
                setVal('spike_kadar_ditambahkan', kTambah, 2);
                if (isFinite(k1) && kTambah > 0) {
                    setVal('recovery_1', ((k1 - kTanpaSpike) / kTambah) * 100, 2);
                } else {
                    setVal('recovery_1', '');
                }
                if (isFinite(k2) && kTambah > 0) {
                    setVal('recovery_2', ((k2 - kTanpaSpike) / kTambah) * 100, 2);
                } else {
                    setVal('recovery_2', '');
                }
            } else {
                setVal('spike_kadar_ditambahkan', '');
                setVal('recovery_1', '');
                setVal('recovery_2', '');
            }
        }

        function hitungIcpMsPanganPane(pane) {
            if (!pane) return;

            var setVal = function(namePart, val, dec) {
                var el = pane.querySelector('input[name*="[' + namePart + ']"]');
                if (!el) return;
                if (val === '' || val === null || val === undefined || (typeof val === 'number' && !isFinite(val))) {
                    el.value = '';
                } else if (typeof val === 'number') {
                    el.value = (typeof dec === 'number') ? val.toFixed(dec) : String(val);
                } else {
                    el.value = val;
                }
            };

            var bakuMgl = evalSafeExpr((pane.querySelector('input[name*="[baku_kadar_mgl]"]') || {}).value);
            var concIndukNg = isFinite(bakuMgl) ? (bakuMgl * 1000) : 1000000;
            var concAntara1 = NaN, concAntara2 = NaN;

            // 1. Baku Pembanding, Antara I & Antara II (ng/mL)
            var indukInputs = pane.querySelectorAll('input[name*="[tabel_baku_induk_antara]"]');
            if (indukInputs.length > 0) {
                var tblInduk = indukInputs[0].closest('table');
                var trsInduk = tblInduk ? Array.from(tblInduk.querySelectorAll('tbody tr')) : [];
                trsInduk.forEach(function(tr, idx) {
                    var vp = evalSafeExpr((tr.querySelector('input[name*="[vol_pipet]"]') || {}).value);
                    var vl = evalSafeExpr((tr.querySelector('input[name*="[vol_labu]"]') || {}).value);
                    var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                    if (idx === 0) {
                        if (inpC) inpC.value = concIndukNg.toFixed(2);
                    } else if (idx === 1) {
                        if (isFinite(vp) && isFinite(vl) && vl > 0) {
                            concAntara1 = (concIndukNg * vp) / vl;
                            if (inpC) inpC.value = concAntara1.toFixed(4);
                        } else if (inpC) {
                            concAntara1 = evalSafeExpr(inpC.value);
                        }
                    } else if (idx === 2) {
                        if (isFinite(concAntara1) && isFinite(vp) && isFinite(vl) && vl > 0) {
                            concAntara2 = (concAntara1 * vp) / vl;
                            if (inpC) inpC.value = concAntara2.toFixed(4);
                        } else if (inpC) {
                            concAntara2 = evalSafeExpr(inpC.value);
                        }
                    }
                });
            }

            // 2. Deret Baku Kerja (ng/mL) & Intensitas Analit (CPS)
            var pts = [];
            var kerjaInputs = pane.querySelectorAll('input[name*="[tabel_baku_kerja]"]');
            if (kerjaInputs.length > 0) {
                var tblKerja = kerjaInputs[0].closest('table');
                var trsKerja = tblKerja ? Array.from(tblKerja.querySelectorAll('tbody tr')) : [];
                trsKerja.forEach(function(tr) {
                    var vp = evalSafeExpr((tr.querySelector('input[name*="[vol_pipet]"]') || {}).value);
                    var vl = evalSafeExpr((tr.querySelector('input[name*="[vol_labu]"]') || {}).value);
                    var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                    var inpY = tr.querySelector('input[name*="[intensitas_analit]"]');
                    var inpSI = tr.querySelector('input[name*="[intensitas_internal]"]');
                    var inpRasio = tr.querySelector('input[name*="[rasio_intensitas]"]');

                    var cVal = NaN;
                    if (isFinite(concAntara2) && isFinite(vp) && isFinite(vl) && vl > 0) {
                        cVal = (concAntara2 * vp) / vl;
                        if (inpC) inpC.value = cVal.toFixed(4);
                    } else if (inpC) {
                        cVal = evalSafeExpr(inpC.value);
                    }

                    var yVal = evalSafeExpr(inpY ? inpY.value : '');
                    var siVal = evalSafeExpr(inpSI ? inpSI.value : '');
                    if (isFinite(yVal) && isFinite(siVal) && siVal > 0 && inpRasio) {
                        inpRasio.value = (yVal / siVal).toFixed(4);
                    }
                    if (isFinite(cVal) && isFinite(yVal)) {
                        pts.push({ x: cVal, y: yVal });
                    }
                });
            }

            // 3. Regresi Linear + Sy/x + Vx0 + LOD & LOQ
            var slope = NaN, intercept = NaN, rVal = NaN, r2Val = NaN, syx = NaN, vx0 = NaN;
            if (pts.length >= 3) {
                var n = pts.length;
                var sumX = 0, sumY = 0;
                pts.forEach(function(p) { sumX += p.x; sumY += p.y; });
                var meanX = sumX / n, meanY = sumY / n;
                var sxx = 0, syy = 0, sxy = 0;
                pts.forEach(function(p) {
                    var dx = p.x - meanX, dy = p.y - meanY;
                    sxx += dx * dx; syy += dy * dy; sxy += dx * dy;
                });
                if (sxx > 0) {
                    slope = sxy / sxx;
                    intercept = meanY - slope * meanX;
                    rVal = syy > 0 ? (sxy / Math.sqrt(sxx * syy)) : NaN;
                    r2Val = isFinite(rVal) ? (rVal * rVal) : NaN;

                    var sumRes2 = 0;
                    pts.forEach(function(p) {
                        var yHat = slope * p.x + intercept;
                        sumRes2 += Math.pow(yHat - p.y, 2);
                    });
                    syx = Math.sqrt(sumRes2 / (n - 2));
                    vx0 = (meanX > 0 && slope !== 0) ? (syx / (meanX * slope)) : NaN;

                    var sign = intercept >= 0 ? ' + ' : ' - ';
                    setVal('persamaan_regresi', 'y = ' + slope.toFixed(4) + 'x' + sign + Math.abs(intercept).toFixed(4));
                    setVal('slope', slope, 6);
                    setVal('intercept', intercept, 6);
                    setVal('koefisien_korelasi', rVal, 6);
                    setVal('sy_x', syx, 4);
                    setVal('vx0', vx0, 6);

                    var wAcuan = evalSafeExpr((pane.querySelector('input[name*="[spike_bobot_sampel_g]"]') || {}).value);
                    if (!isFinite(wAcuan) || wAcuan <= 0) wAcuan = 0.3;
                    var lodVal = ((((3.3 * syx) / slope) / 1000)) * (50 / wAcuan);
                    var loqVal = ((((10 * syx) / slope) / 1000)) * (50 / wAcuan);
                    setVal('lod_nilai', lodVal, 4);
                    setVal('loq_nilai', loqVal, 4);
                }
            }
            renderKafeinRegressionSVG(pane, pts, slope, intercept, rVal, r2Val);

            // 4. Blanko Sampel & Zat Uji Duplo
            var blankoCps = evalSafeExpr((pane.querySelector('input[name*="[blanko_sampel_cps]"]') || {}).value);
            if (!isFinite(blankoCps)) blankoCps = 0;

            var calcSampleTable = function(tblSelector) {
                var res = [];
                var inps = pane.querySelectorAll(tblSelector);
                if (inps.length === 0) return res;
                var tbl = inps[0].closest('table');
                var trs = tbl ? Array.from(tbl.querySelectorAll('tbody tr')) : [];
                trs.forEach(function(tr, idx) {
                    var wz = evalSafeExpr((tr.querySelector('input[name*="[wadah_zat]"]') || {}).value);
                    var ws = evalSafeExpr((tr.querySelector('input[name*="[wadah_sisa]"]') || {}).value);
                    var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                    var w = (isFinite(wz) && isFinite(ws)) ? (wz - ws) : evalSafeExpr(inpBB ? inpBB.value : '');
                    if (isFinite(wz) && isFinite(ws) && inpBB) inpBB.value = w.toFixed(4);

                    var vl = evalSafeExpr((tr.querySelector('input[name*="[vol_labu]"]') || {}).value);
                    var cps = evalSafeExpr((tr.querySelector('input[name*="[intensitas_analit]"]') || {}).value);
                    var inpX = tr.querySelector('input[name*="[konsentrasi_terukur]"]');
                    var xVal = NaN;
                    if (isFinite(cps) && isFinite(slope) && slope !== 0 && isFinite(intercept)) {
                        xVal = ((cps - blankoCps) - intercept) / slope;
                        if (inpX) inpX.value = xVal.toFixed(4);
                    } else if (inpX) {
                        xVal = evalSafeExpr(inpX.value);
                    }
                    if (isFinite(xVal) && isFinite(vl) && vl > 0 && isFinite(w) && w > 0) {
                        res[idx] = (xVal * vl * 0.001) / w;
                    }
                });
                return res;
            };

            var kadarsUji = calcSampleTable('input[name*="[tabel_zat_uji]"]');
            var k1 = isFinite(kadarsUji[0]) ? kadarsUji[0] : NaN;
            var k2 = isFinite(kadarsUji[1]) ? kadarsUji[1] : NaN;
            setVal('kadar_replikasi_1', k1, 4);
            setVal('kadar_replikasi_2', k2, 4);
            var kRata = (isFinite(k1) && isFinite(k2)) ? ((k1 + k2) / 2) : (isFinite(k1) ? k1 : k2);
            setVal('kadar_rata_mg', kRata, 4);

            // 5. Spiked Sample & Recovery
            var kadarsSp = calcSampleTable('input[name*="[tabel_spiked_sample]"]');
            var sp1 = isFinite(kadarsSp[0]) ? kadarsSp[0] : NaN;
            var sp2 = isFinite(kadarsSp[1]) ? kadarsSp[1] : NaN;
            setVal('kadar_sp_1', sp1, 4);
            setVal('kadar_sp_2', sp2, 4);

            var volSp = evalSafeExpr((pane.querySelector('input[name*="[spike_vol_baku_ml]"]') || {}).value);
            var wSp = evalSafeExpr((pane.querySelector('input[name*="[spike_bobot_sampel_g]"]') || {}).value);
            var k0 = evalSafeExpr((pane.querySelector('input[name*="[spike_kadar_tanpa_spike]"]') || {}).value);
            if (!isFinite(k0)) k0 = 0;

            if (isFinite(concAntara1) && isFinite(volSp) && volSp > 0 && isFinite(wSp) && wSp > 0) {
                var cAdd = ((concAntara1 * volSp) / wSp) * 0.001;
                setVal('spike_kadar_ditambahkan', cAdd, 4);
                if (cAdd > 0) {
                    var rec1 = isFinite(sp1) ? ((sp1 - k0) / cAdd) * 100 : NaN;
                    var rec2 = isFinite(sp2) ? ((sp2 - k0) / cAdd) * 100 : NaN;
                    setVal('recovery_1', rec1, 2);
                    setVal('recovery_2', rec2, 2);
                    var recRata = (isFinite(rec1) && isFinite(rec2)) ? ((rec1 + rec2) / 2) : (isFinite(rec1) ? rec1 : rec2);
                    setVal('recovery_rata', recRata, 2);
                }
            }

            // 6. RPD & 1/2 CV Horwitz
            var p1 = isFinite(sp1) && isFinite(sp2) ? sp1 : k1;
            var p2 = isFinite(sp1) && isFinite(sp2) ? sp2 : k2;
            var pRata = (isFinite(p1) && isFinite(p2)) ? ((p1 + p2) / 2) : NaN;
            if (isFinite(p1) && isFinite(p2) && isFinite(pRata) && pRata > 0) {
                setVal('rpd', (Math.abs(p1 - p2) / pRata) * 100, 2);
                var cFrac = pRata / 1000000;
                if (cFrac > 0) {
                    setVal('syarat_horwitz', 0.5 * Math.pow(2, 1 - 0.5 * Math.log10(cFrac)), 2);
                }
            }
        }

        function hitungAasKosmetikPane(pane) {
            if (!pane) return;
            var setVal = function(namePart, val, dec) {
                var el = pane.querySelector('input[name*="[' + namePart + ']"]');
                if (!el) return;
                if (val === '' || val === null || val === undefined || (typeof val === 'number' && !isFinite(val))) {
                    el.value = '';
                } else if (typeof val === 'number') {
                    el.value = (typeof dec === 'number') ? val.toFixed(dec) : String(val);
                } else {
                    el.value = val;
                }
            };

            var cInduk = evalSafeExpr((pane.querySelector('input[name*="[baku_induk_ugl]"]') || {}).value);
            if (!isFinite(cInduk)) cInduk = 1000000;

            var pts = [];
            var kerjaInps = pane.querySelectorAll('input[name*="[tabel_baku_kerja]"]');
            if (kerjaInps.length > 0) {
                var tbl = kerjaInps[0].closest('table');
                Array.from(tbl.querySelectorAll('tbody tr')).forEach(function(tr) {
                    var fp = evalSafeExpr((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                    var inpC = tr.querySelector('input[name*="[konsentrasi]"]');
                    var cVal = NaN;
                    if (isFinite(fp) && fp > 0) {
                        cVal = cInduk / fp;
                        if (inpC) inpC.value = cVal.toFixed(4);
                    } else if (inpC) {
                        cVal = evalSafeExpr(inpC.value);
                    }
                    var absVal = evalSafeExpr((tr.querySelector('input[name*="[serapan]"]') || {}).value);
                    if (isFinite(cVal) && isFinite(absVal)) pts.push({ x: cVal, y: absVal });
                });
            }

            var slope = NaN, intercept = NaN, rVal = NaN, r2Val = NaN;
            if (pts.length >= 2) {
                var n = pts.length, sx = 0, sy = 0;
                pts.forEach(function(p) { sx += p.x; sy += p.y; });
                var mx = sx / n, my = sy / n, sxx = 0, syy = 0, sxy = 0;
                pts.forEach(function(p) { var dx = p.x - mx, dy = p.y - my; sxx += dx * dx; syy += dy * dy; sxy += dx * dy; });
                if (sxx > 0) {
                    slope = sxy / sxx;
                    intercept = my - slope * mx;
                    rVal = syy > 0 ? (sxy / Math.sqrt(sxx * syy)) : NaN;
                    r2Val = isFinite(rVal) ? (rVal * rVal) : NaN;
                    var sign = slope >= 0 ? ' + ' : ' - ';
                    setVal('persamaan_regresi', 'y = ' + intercept.toFixed(6) + sign + Math.abs(slope).toFixed(6) + 'x');
                    setVal('intercept', intercept, 6);
                    setVal('slope', slope, 6);
                    setVal('koefisien_korelasi', rVal, 6);
                }
            }
            renderKafeinRegressionSVG(pane, pts, slope, intercept, rVal, r2Val);

            var kadars = [];
            var ujiInps = pane.querySelectorAll('input[name*="[tabel_zat_uji]"]');
            if (ujiInps.length > 0) {
                var tblU = ujiInps[0].closest('table');
                Array.from(tblU.querySelectorAll('tbody tr')).forEach(function(tr, idx) {
                    var wz = evalSafeExpr((tr.querySelector('input[name*="[wadah_zat]"]') || {}).value);
                    var ws = evalSafeExpr((tr.querySelector('input[name*="[wadah_sisa]"]') || {}).value);
                    var inpBB = tr.querySelector('input[name*="[bobot_bersih]"]');
                    var w = (isFinite(wz) && isFinite(ws)) ? (wz - ws) : evalSafeExpr(inpBB ? inpBB.value : '');
                    if (isFinite(wz) && isFinite(ws) && inpBB) inpBB.value = w.toFixed(4);

                    var fu = evalSafeExpr((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                    var au = evalSafeExpr((tr.querySelector('input[name*="[serapan]"]') || {}).value);
                    if (isFinite(au) && isFinite(slope) && slope !== 0 && isFinite(intercept) && isFinite(fu) && isFinite(w) && w > 0) {
                        kadars[idx] = (((au - intercept) / slope) * fu * 0.001) / w;
                    }
                });
            }
            var k1 = isFinite(kadars[0]) ? kadars[0] : NaN;
            var k2 = isFinite(kadars[1]) ? kadars[1] : NaN;
            setVal('kadar_replikasi_1', k1, 4);
            setVal('kadar_replikasi_2', k2, 4);
            var kRata = (isFinite(k1) && isFinite(k2)) ? ((k1 + k2) / 2) : (isFinite(k1) ? k1 : k2);
            setVal('kadar_rata_mg', kRata, 4);
            if (isFinite(k1) && isFinite(k2) && isFinite(kRata) && kRata !== 0) {
                setVal('rpd', (Math.abs(k1 - k2) / Math.abs(kRata)) * 100, 2);
                var cFrac = Math.abs(kRata) / 1000000;
                if (cFrac > 0) setVal('syarat_horwitz', 0.5 * Math.pow(2, 1 - 0.5 * Math.log10(cFrac)), 2);
            }
        }

        function hitungGcKosmetikPane(pane) {
            if (!pane) return;
            var setVal = function(namePart, val) {
                var el = pane.querySelector('input[name*="[' + namePart + ']"]');
                if (el) el.value = val;
            };
            var stats = function(arr) {
                var n = arr.length;
                if (n < 2) return null;
                var mean = arr.reduce(function(a, b) { return a + b; }, 0) / n;
                var variance = arr.reduce(function(a, b) { return a + Math.pow(b - mean, 2); }, 0) / (n - 1);
                var sd = Math.sqrt(variance);
                return { mean: mean, sd: sd, rsd: mean !== 0 ? (sd / mean) * 100 : 0 };
            };

            // 1. UKS RSD & LoD = 3 * SD
            var uksInps = pane.querySelectorAll('input[name*="[tabel_uks_gc]"]');
            if (uksInps.length > 0) {
                var tblUks = uksInps[0].closest('table');
                var trsUks = Array.from(tblUks.querySelectorAll('tbody tr'));
                var biVals = [1,2,3,4,5,6].map(function(i) {
                    return evalSafeExpr((trsUks[3] && trsUks[3].querySelector('input[name*="[u' + i + ']"]') || {}).value);
                });
                for (var r = 0; r < 3; r++) {
                    if (!trsUks[r]) continue;
                    var ratios = [];
                    for (var i = 1; i <= 6; i++) {
                        var av = evalSafeExpr((trsUks[r].querySelector('input[name*="[u' + i + ']"]') || {}).value);
                        var bv = biVals[i - 1];
                        if (isFinite(av) && isFinite(bv) && bv > 0) ratios.push(av / bv);
                    }
                    var st = stats(ratios);
                    var inpRsd = trsUks[r].querySelector('input[name*="[rsd]"]');
                    var inpLod = trsUks[r].querySelector('input[name*="[lod_uks]"]');
                    if (st) {
                        if (inpRsd) inpRsd.value = st.rsd.toFixed(4);
                        if (inpLod) inpLod.value = (3 * st.sd).toFixed(6);
                    }
                }
            }

            // 2. Kurva Kalibrasi (Metanol, Etanol, Isopropanol)
            var kurvaInps = pane.querySelectorAll('input[name*="[tabel_kurva_gc]"]');
            var reg = { metanol: null, etanol: null, isopropanol: null };
            if (kurvaInps.length > 0) {
                var tblK = kurvaInps[0].closest('table');
                var trsK = Array.from(tblK.querySelectorAll('tbody tr'));
                var getRowVals = function(rowIdx) {
                    return [1,2,3,4,5].map(function(i) {
                        return evalSafeExpr((trsK[rowIdx] && trsK[rowIdx].querySelector('input[name*="[t' + i + ']"]') || {}).value);
                    });
                };
                var biKurva = getRowVals(6);
                var mapAnalit = [
                    { key: 'metanol', cRow: 0, aRow: 1 },
                    { key: 'etanol', cRow: 2, aRow: 3 },
                    { key: 'isopropanol', cRow: 4, aRow: 5 }
                ];
                mapAnalit.forEach(function(m) {
                    var cs = getRowVals(m.cRow);
                    var areas = getRowVals(m.aRow);
                    var pts = [];
                    for (var i = 0; i < 5; i++) {
                        if (isFinite(cs[i]) && isFinite(areas[i]) && isFinite(biKurva[i]) && biKurva[i] > 0) {
                            pts.push({ x: cs[i], y: areas[i] / biKurva[i] });
                        }
                    }
                    if (pts.length >= 2) {
                        var n = pts.length, sx = 0, sy = 0;
                        pts.forEach(function(p) { sx += p.x; sy += p.y; });
                        var mx = sx / n, my = sy / n, sxx = 0, syy = 0, sxy = 0;
                        pts.forEach(function(p) { var dx = p.x - mx, dy = p.y - my; sxx += dx*dx; syy += dy*dy; sxy += dx*dy; });
                        if (sxx > 0) {
                            var b = sxy / sxx, a = my - b * mx, rV = syy > 0 ? (sxy / Math.sqrt(sxx * syy)) : NaN;
                            reg[m.key] = { b: b, a: a, r: rV };
                            var trA = trsK[m.aRow];
                            if (trA) {
                                var ib = trA.querySelector('input[name*="[slope_b]"]');
                                var ia = trA.querySelector('input[name*="[intercept_a]"]');
                                var ir = trA.querySelector('input[name*="[r_val]"]');
                                if (ib) ib.value = b.toFixed(6);
                                if (ia) ia.value = a.toFixed(6);
                                if (ir) ir.value = isFinite(rV) ? rV.toFixed(6) : '';
                            }
                        }
                    }
                });
            }

            // 3. Zat Uji Duplo & Ratio Metanol
            var ujiInps = pane.querySelectorAll('input[name*="[tabel_zat_uji]"]');
            if (ujiInps.length > 0) {
                var tblU = ujiInps[0].closest('table');
                var trsU = Array.from(tblU.querySelectorAll('tbody tr'));
                var resK = { metanol: [], etanol: [], isopropanol: [] };
                trsU.forEach(function(tr, idx) {
                    var w = evalSafeExpr((tr.querySelector('input[name*="[bobot_g]"]') || {}).value);
                    var fu = evalSafeExpr((tr.querySelector('input[name*="[fu]"]') || {}).value);
                    var bi = evalSafeExpr((tr.querySelector('input[name*="[area_bi]"]') || {}).value);
                    ['metanol', 'etanol', 'isopropanol'].forEach(function(key) {
                        var area = evalSafeExpr((tr.querySelector('input[name*="[area_' + key + ']"]') || {}).value);
                        var rg = reg[key];
                        if (rg && rg.b !== 0 && isFinite(area) && isFinite(bi) && bi > 0 && isFinite(w) && w > 0 && isFinite(fu)) {
                            var ratioY = area / bi;
                            if (ratioY > 0) {
                                var xi = (ratioY - rg.a) / rg.b;
                                resK[key][idx] = (xi * fu) / (w * 100);
                            }
                        }
                    });
                });
                var avgMap = {};
                ['metanol', 'etanol', 'isopropanol'].forEach(function(key) {
                    var k1 = resK[key][0], k2 = resK[key][1];
                    if (isFinite(k1) && isFinite(k2)) {
                        var avg = (k1 + k2) / 2;
                        avgMap[key] = avg;
                        setVal('kadar_' + key + '_rata', avg.toFixed(4));
                        setVal('rpd_' + key, avg !== 0 ? (Math.abs(k1 - k2) / Math.abs(avg) * 100).toFixed(2) : '-');
                    } else if (isFinite(k1)) {
                        avgMap[key] = k1;
                        setVal('kadar_' + key + '_rata', k1.toFixed(4));
                        setVal('rpd_' + key, '-');
                    } else {
                        setVal('kadar_' + key + '_rata', 'negatif (di bawah LoD)');
                        setVal('rpd_' + key, '-');
                    }
                });
                setVal('ratio_metanol_etanol', (isFinite(avgMap.metanol) && isFinite(avgMap.etanol) && avgMap.etanol > 0) ? ((avgMap.metanol / avgMap.etanol) * 100).toFixed(4) + ' %' : '-');
                setVal('ratio_metanol_isopropanol', (isFinite(avgMap.metanol) && isFinite(avgMap.isopropanol) && avgMap.isopropanol > 0) ? ((avgMap.metanol / avgMap.isopropanol) * 100).toFixed(4) + ' %' : '-');
            }
        }
        <?php
            $lod_loq_map = array();
            if ($this->db->table_exists('master_lod_loq_logam')) {
                $lod_rows = $this->db->where('instrumen', 'AAS')->get('master_lod_loq_logam')->result_array();
                foreach ($lod_rows as $lr) {
                    $lod_loq_map[$lr['elemen']] = $lr;
                }
            }
        ?>
        window.MASTER_LOD_LOQ_LOGAM = <?php echo json_encode($lod_loq_map, JSON_UNESCAPED_UNICODE); ?>;

        // Bind perubahan dropdown elemen_logam agar mengisi referensi AAS & LOD/LOQ otomatis
        document.addEventListener('change', function(e) {
            if (e.target && e.target.name && e.target.name.indexOf('[elemen_logam]') !== -1) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) hitungPanganAASPane(pane, true);
            }
        });

        function hitungPanganAASPane(pane, elementChanged) {
            if (!pane) return;
            var formId = pane.id ? pane.id.replace('pane-form-', '') : '0';

            // 1. Auto-pull LOD, LOQ & referensi dari master_lod_loq_logam
            var elSelect = pane.querySelector('select[name*="[elemen_logam]"]');
            var elemen   = elSelect ? elSelect.value : 'Pb';
            var ref      = (window.MASTER_LOD_LOQ_LOGAM && window.MASTER_LOD_LOQ_LOGAM[elemen]) ? window.MASTER_LOD_LOQ_LOGAM[elemen] : null;
            if (ref) {
                setFieldVal(pane, 'lod_nilai', parseFloat(ref.lod_nilai), 6);
                setFieldVal(pane, 'loq_nilai', parseFloat(ref.loq_nilai), 6);
                var lodSat = pane.querySelector('input[name*="[lod_satuan]"]');
                var loqSat = pane.querySelector('input[name*="[loq_satuan]"]');
                if (lodSat) lodSat.value = ref.satuan || 'mg/kg';
                if (loqSat) loqSat.value = ref.satuan || 'mg/kg';

                if (elementChanged) {
                    var setTxt = function(fid, v) {
                        var inp = pane.querySelector('input[name*="[' + fid + ']"], select[name*="[' + fid + ']"]');
                        if (inp) inp.value = v || '';
                    };
                    setTxt('wavelength', ref.wavelength);
                    setTxt('metode_aas', ref.metode_aas);
                    setTxt('baku_nama', ref.baku_pembanding);
                    setTxt('pelarut', ref.pelarut);
                    setTxt('larutan_pereduksi', ref.larutan_pereduksi);
                    setTxt('pustaka_metode', ref.pustaka_metode);
                }
            }

            // 2. Regresi Linier 6 titik Baku Kerja AAS
            var tblBaku = pane.querySelector('input[name*="[tabel_baku_kurva]"]');
            var bakuRows = tblBaku ? Array.from(tblBaku.closest('table').querySelectorAll('tbody tr')) : [];
            var pts = [];
            bakuRows.forEach(function(tr) {
                var cVal = parseNum((tr.querySelector('input[name*="[konsentrasi]"]') || {}).value);
                var rVal = parseNum((tr.querySelector('input[name*="[respon_puncak]"]') || {}).value);
                if (cVal > 0 && rVal !== 0) {
                    pts.push({ x: cVal, y: rVal });
                }
            });

            var slope = 0, intercept = 0, rVal = 0, syx = 0, vx0 = 0;
            if (pts.length >= 2) {
                var n = pts.length, sx = 0, sy = 0, sxy = 0, sx2 = 0, sy2 = 0;
                pts.forEach(function(p) { sx += p.x; sy += p.y; sxy += p.x * p.y; sx2 += p.x * p.x; sy2 += p.y * p.y; });
                var denom  = (n * sx2) - (sx * sx);
                var denomY = (n * sy2) - (sy * sy);
                if (denom !== 0) {
                    slope = ((n * sxy) - (sx * sy)) / denom;
                    intercept = (sy - slope * sx) / n;
                }
                if (denom > 0 && denomY > 0) {
                    rVal = ((n * sxy) - (sx * sy)) / Math.sqrt(denom * denomY);
                }
                if (n > 2 && slope !== 0) {
                    var ssRes = 0;
                    pts.forEach(function(p) {
                        var yh = slope * p.x + intercept;
                        ssRes += Math.pow(yh - p.y, 2);
                    });
                    syx = Math.sqrt(ssRes / (n - 2));
                    var xMean = sx / n;
                    vx0 = xMean > 0 ? ((syx / Math.abs(slope)) / xMean) : 0;
                }
                setFieldVal(pane, 'regresi_slope', slope, 6);
                setFieldVal(pane, 'regresi_intercept', intercept, 6);
                setFieldVal(pane, 'regresi_r', rVal, 6);
                setFieldVal(pane, 'sy_x', syx, 6);
                setFieldVal(pane, 'vx0', vx0, 6);
            }

            var infoEl  = document.getElementById('info_regresi_' + formId);
            var badgeEl = document.getElementById('badge_regresi_' + formId);
            if (infoEl && badgeEl) {
                if (pts.length >= 2) {
                    var okR = (rVal >= 0.99);
                    badgeEl.className = 'badge ' + (okR ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle');
                    badgeEl.textContent = okR ? 'Memenuhi (r ≥ 0,99)' : 'Cek (r < 0,99)';
                    infoEl.innerHTML =
                        '<div><strong>Regresi:</strong> <code>y = ' + slope.toFixed(5) + 'x ' + (intercept >= 0 ? '+ ' : '- ') + Math.abs(intercept).toFixed(5) + '</code></div>' +
                        '<div><strong>r:</strong> <code>' + rVal.toFixed(6) + '</code> | <strong>Vx0:</strong> <code>' + vx0.toFixed(5) + '</code></div>';
                }
            }

            var canvas = document.getElementById('chart_kurva_baku_' + formId);
            if (canvas && typeof Chart !== 'undefined') {
                var trendPts = [];
                if (pts.length >= 2) {
                    var minX = Math.min.apply(null, pts.map(function(p){ return p.x; }));
                    var maxX = Math.max.apply(null, pts.map(function(p){ return p.x; }));
                    trendPts = [{ x: minX, y: slope * minX + intercept }, { x: maxX, y: slope * maxX + intercept }];
                }
                if (panganCharts[formId]) {
                    panganCharts[formId].data.datasets[0].data = pts;
                    panganCharts[formId].data.datasets[1].data = trendPts;
                    panganCharts[formId].update('none');
                } else {
                    panganCharts[formId] = new Chart(canvas.getContext('2d'), {
                        type: 'scatter',
                        data: {
                            datasets: [
                                { label: 'Baku Kerja AAS', data: pts, backgroundColor: '#0d6efd', pointRadius: 5 },
                                { label: 'Garis Regresi', data: trendPts, type: 'line', borderColor: '#198754', borderWidth: 2, fill: false, pointRadius: 0 }
                            ]
                        },
                        options: { responsive: true, animation: false, scales: { x: { title: { display: true, text: 'Konsentrasi (ppb)' } }, y: { title: { display: true, text: 'Absorbansi' } } } }
                    });
                }
            }

            // 3. Zat Uji AAS: Kadar (mg/kg) = (x * Fp * 1e-3) / W(g)
            var tblZat = pane.querySelector('input[name*="[tabel_zat_uji]"]');
            var zatRows = tblZat ? Array.from(tblZat.closest('table').querySelectorAll('tbody tr')) : [];
            var kSampel = [0, 0];
            zatRows.forEach(function(tr, idx) {
                if (idx > 1) return;
                var w = calcBobotBersihRow(tr);
                var F = evalZatFaktor((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                var yEl = tr.querySelector('input[name*="[respon_puncak]"]');
                var hasY = yEl && yEl.value.trim() !== '';
                var y = parseNum(yEl ? yEl.value : 0);
                var xVal = 0, kad = 0;
                if (hasY && slope !== 0 && w > 0) {
                    xVal = (y - intercept) / slope;
                    kad  = (xVal * F * 0.001) / w;
                }
                kSampel[idx] = kad;
                setFieldVal(pane, 'x' + (idx + 1) + '_sampel', xVal, 4);
                setFieldVal(pane, 'kadar' + (idx + 1) + '_sampel', kad, 4);
            });
            var rataSampel = (kSampel[0] + kSampel[1]) / 2.0;
            setFieldVal(pane, 'rata_kadar_sampel', rataSampel, 4);

            // Auto-status < LOD jika rata-rata di bawah LOD referensi
            var lodVal = ref ? parseFloat(ref.lod_nilai) : parseNum((pane.querySelector('input[name*="[lod_nilai]"]') || {}).value);
            var ketEl = pane.querySelector('input[name*="[ketidakpastian_teks]"]');
            if (ketEl && lodVal > 0 && rataSampel < lodVal && (ketEl.value === '' || ketEl.value.indexOf('tidak terdeteksi <LOD') !== -1)) {
                ketEl.value = 'Cemaran Logam ' + elemen + ' tidak terdeteksi <LOD';
            }

            // 4. Spiked Sample & RPD/Horwitz
            var spVol = parseNum((pane.querySelector('input[name*="[spike_vol_ml]"]') || {}).value);
            var spSrc = parseNum((pane.querySelector('input[name*="[spike_sumber_konsentrasi]"]') || {}).value);
            var spW   = parseNum((pane.querySelector('input[name*="[spike_berat_sampel]"]') || {}).value);
            var kadarBakuTambah = (spW > 0 && spVol > 0 && spSrc > 0) ? ((spVol * spSrc) / spW) : 0;
            setFieldVal(pane, 'kadar_baku_ditambahkan', kadarBakuTambah, 4);

            var tblSpike = pane.querySelector('input[name*="[tabel_spiked_sample]"]');
            var spikeRows = tblSpike ? Array.from(tblSpike.closest('table').querySelectorAll('tbody tr')) : [];
            var kSpike = [0, 0];
            spikeRows.forEach(function(tr, idx) {
                if (idx > 1) return;
                var w = calcBobotBersihRow(tr);
                var F = evalZatFaktor((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                var yEl = tr.querySelector('input[name*="[respon_puncak]"]');
                var hasY = yEl && yEl.value.trim() !== '';
                var y = parseNum(yEl ? yEl.value : 0);
                if (hasY && slope !== 0 && w > 0) {
                    var xSp = (y - intercept) / slope;
                    kSpike[idx] = (xSp * F * 0.001) / w;
                }
            });
            if (kadarBakuTambah > 0 && (kSpike[0] !== 0 || kSpike[1] !== 0)) {
                setFieldVal(pane, 'recovery_1', ((kSpike[0] - rataSampel) / kadarBakuTambah) * 100.0, 2);
                setFieldVal(pane, 'recovery_2', ((kSpike[1] - rataSampel) / kadarBakuTambah) * 100.0, 2);
            }
            if (rataSampel > 0 && rataSampel >= lodVal) {
                var rpd = (Math.abs(kSampel[0] - kSampel[1]) / rataSampel) * 100.0;
                var horwitz = 0.5 * Math.pow(2, 1.0 - 0.5 * Math.log10(rataSampel * 1e-6));
                setFieldVal(pane, 'nilai_rpd', rpd, 4);
                setFieldVal(pane, 'syarat_horwitz', horwitz, 4);
            }
        }

        var panganCharts = {};

        function evalFaktorPengenceranPangan(str) {
            var s = String(str || '').trim().replace(',', '.');
            if (!s) return { mode: 'div', val: 1 };
            if (s.indexOf('/') !== -1) {
                var pts = s.split('/');
                var a = parseFloat(pts[0]);
                var b = parseFloat(pts[1]);
                if (!isNaN(a) && !isNaN(b) && b !== 0) {
                    return { mode: 'mul', val: a / b };
                }
            }
            var v = parseFloat(s);
            return { mode: 'div', val: (!isNaN(v) && v !== 0) ? v : 1 };
        }

        function setFieldVal(pane, fieldId, val, decimals) {
            var el = pane.querySelector('input[name*="[' + fieldId + ']"]');
            if (!el) return;
            if (val === null || val === undefined || isNaN(val)) {
                el.value = '';
                return;
            }
            el.value = (typeof decimals === 'number') ? Number(val).toFixed(decimals) : parseFloat(val.toPrecision(10)).toString();
        }

        function calcBobotBersihRow(tr) {
            var wz = tr.querySelector('input[name*="[wadah_zat]"]');
            var ws = tr.querySelector('input[name*="[wadah_sisa]"]');
            var bb = tr.querySelector('input[name*="[bobot_bersih]"]');
            if (wz && ws && bb) {
                var vWz = parseNum(wz.value);
                var vWs = parseNum(ws.value);
                if (vWz > 0 && vWs >= 0 && wz.value !== '' && ws.value !== '') {
                    var diff = vWz - vWs;
                    if (diff >= 0) {
                        bb.value = parseFloat(diff.toFixed(6)).toString();
                    }
                }
            }
            return bb ? parseNum(bb.value) : 0;
        }

        function evalZatFaktor(str) {
            var s = String(str || '').trim().replace(/,/g, '.').replace(/[xX×]/g, '*');
            if (!s) return 1;
            if (/^[0-9.\s+\-*/()]+$/.test(s)) {
                try {
                    var res = Function('"use strict"; return (' + s + ');')();
                    if (typeof res === 'number' && !isNaN(res) && isFinite(res)) return res;
                } catch (e) {}
            }
            var v = parseFloat(s);
            return (!isNaN(v) && isFinite(v)) ? v : 1;
        }

        function hitungPanganHPLCPane(pane) {
            if (!pane) return;
            var formId = pane.id ? pane.id.replace('pane-form-', '') : '0';

            // 1. Kadar, Susut Pengeringan Baku Pembanding & Faktor Konversi BM (mis. 122.12/144.1)
            var kadarRaw = parseNum((pane.querySelector('input[name*="[baku_kadar]"]') || {}).value);
            var spRaw    = parseNum((pane.querySelector('input[name*="[baku_sp]"]') || {}).value);
            var kadarDec = (kadarRaw > 2) ? (kadarRaw / 100.0) : (kadarRaw > 0 ? kadarRaw : 1.0);
            var Kb       = kadarDec * (1.0 - (spRaw / 100.0));
            var bmEl     = pane.querySelector('input[name*="[faktor_konversi_bm]"]');
            var fBM      = bmEl ? evalZatFaktor(bmEl.value || '1') : 1.0;
            if (!(fBM > 0)) fBM = 1.0;

            // 2. Tabel Baku Pembanding & Kurva Baku (mendukung Baku Induk, Baku Antara 1, Baku Antara 2, dan Bk Kerja)
            var tblBaku = pane.querySelector('input[name*="[tabel_baku_kurva]"]');
            var bakuRows = tblBaku ? Array.from(tblBaku.closest('table').querySelectorAll('tbody tr')) : [];
            var concInduk = 0;
            var concAntara1 = 0;
            var concAntara2 = 0;
            var pts = [];

            bakuRows.forEach(function(tr) {
                var tahapEl = tr.querySelector('input[name*="[tahap]"]');
                var tahap   = (tahapEl ? tahapEl.value : '').toLowerCase();
                var bobot   = calcBobotBersihRow(tr);
                var fpEl    = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                var fpHas   = fpEl && fpEl.value.trim() !== '';
                var fpInfo  = evalFaktorPengenceranPangan(fpEl ? fpEl.value : '');
                var concEl  = tr.querySelector('input[name*="[konsentrasi]"]');
                var respEl  = tr.querySelector('input[name*="[respon_puncak]"]');

                if (tahap.indexOf('induk') !== -1) {
                    if (bobot > 0 && fpInfo.val > 0) {
                        concInduk = (fpInfo.mode === 'mul')
                            ? (bobot * 1000.0 * Kb * fpInfo.val)
                            : ((bobot * 1000.0 * Kb) / fpInfo.val);
                        if (concEl) concEl.value = parseFloat(concInduk.toPrecision(10)).toString();
                    } else if (concEl && parseNum(concEl.value) > 0) {
                        concInduk = parseNum(concEl.value);
                    }
                } else if (tahap.indexOf('antara 2') !== -1 || tahap.indexOf('antara2') !== -1) {
                    var srcA2 = concAntara1 > 0 ? concAntara1 : concInduk;
                    if (srcA2 > 0 && fpHas && fpInfo.val > 0) {
                        concAntara2 = (fpInfo.mode === 'mul') ? (srcA2 * fpInfo.val) : (srcA2 / fpInfo.val);
                        if (concEl) concEl.value = parseFloat(concAntara2.toPrecision(10)).toString();
                    } else if (concEl && parseNum(concEl.value) > 0) {
                        concAntara2 = parseNum(concEl.value);
                    }
                } else if (tahap.indexOf('antara') !== -1) {
                    if (concInduk > 0 && fpHas && fpInfo.val > 0) {
                        concAntara1 = (fpInfo.mode === 'mul') ? (concInduk * fpInfo.val) : (concInduk / fpInfo.val);
                        if (concEl) concEl.value = parseFloat(concAntara1.toPrecision(10)).toString();
                    } else if (concEl && parseNum(concEl.value) > 0) {
                        concAntara1 = parseNum(concEl.value);
                    }
                } else {
                    var baseConc = concAntara2 > 0 ? concAntara2 : (concAntara1 > 0 ? concAntara1 : concInduk);
                    var cVal = parseNum(concEl ? concEl.value : 0);
                    if (baseConc > 0 && fpHas && fpInfo.val > 0) {
                        cVal = (fpInfo.mode === 'mul') ? (baseConc * fpInfo.val) : (baseConc / fpInfo.val);
                        if (concEl) concEl.value = parseFloat(cVal.toPrecision(10)).toString();
                    }
                    var hasResp = respEl && respEl.value.trim() !== '';
                    var rVal = parseNum(respEl ? respEl.value : 0);
                    if (cVal > 0 && hasResp) {
                        pts.push({ x: cVal, y: rVal });
                    }
                }
            });

            // Auto-isi sumber konsentrasi spike jika masih kosong dan concAntara ada
            var concAntaraLast = concAntara2 > 0 ? concAntara2 : concAntara1;
            var spikeSrcEl = pane.querySelector('input[name*="[spike_sumber_konsentrasi]"]');
            if (spikeSrcEl && spikeSrcEl.value.trim() === '' && concAntaraLast > 0) {
                spikeSrcEl.value = parseFloat(concAntaraLast.toPrecision(10)).toString();
            }

            // 3. Regresi Linier y = bx + a & r
            var slope = 0, intercept = 0, rVal = 0;
            if (pts.length >= 2) {
                var n = pts.length, sx = 0, sy = 0, sxy = 0, sx2 = 0, sy2 = 0;
                pts.forEach(function(p) {
                    sx += p.x; sy += p.y; sxy += p.x * p.y; sx2 += p.x * p.x; sy2 += p.y * p.y;
                });
                var denom = (n * sx2) - (sx * sx);
                var denomY = (n * sy2) - (sy * sy);
                if (denom !== 0) {
                    slope = ((n * sxy) - (sx * sy)) / denom;
                    intercept = (sy - slope * sx) / n;
                }
                if (denom > 0 && denomY > 0) {
                    rVal = ((n * sxy) - (sx * sy)) / Math.sqrt(denom * denomY);
                }
                setFieldVal(pane, 'regresi_slope', slope);
                setFieldVal(pane, 'regresi_intercept', intercept);
                setFieldVal(pane, 'regresi_r', rVal, 6);
            } else {
                setFieldVal(pane, 'regresi_slope', NaN);
                setFieldVal(pane, 'regresi_intercept', NaN);
                setFieldVal(pane, 'regresi_r', NaN);
            }

            // Update info box & Chart.js Kurva Baku
            var infoEl  = document.getElementById('info_regresi_' + formId);
            var badgeEl = document.getElementById('badge_regresi_' + formId);
            if (infoEl && badgeEl) {
                if (pts.length >= 2) {
                    var okR = (rVal >= 0.998);
                    badgeEl.className = 'badge ' + (okR ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle');
                    badgeEl.textContent = okR ? 'Linearitas Memenuhi (r ≥ 0,998)' : 'Cek Linearitas (r < 0,998)';
                    infoEl.innerHTML =
                        '<div class="mb-1"><strong>Persamaan Regresi:</strong><br><code>y = ' + slope.toFixed(4) + 'x ' + (intercept >= 0 ? '+ ' : '- ') + Math.abs(intercept).toFixed(4) + '</code></div>' +
                        '<div class="mb-1"><strong>Koefisien Korelasi (r):</strong> <code>' + rVal.toFixed(6) + '</code></div>' +
                        '<div class="text-muted">Jumlah titik kurva: ' + pts.length + ' titik</div>';
                } else {
                    badgeEl.className = 'badge bg-light text-dark border';
                    badgeEl.textContent = 'Menunggu data titik baku';
                    infoEl.innerHTML = 'Minimal 2 titik <strong>Bk Kerja</strong> (Konsentrasi &amp; Respon Puncak) diperlukan untuk menghitung regresi dan menggambar kurva.';
                }
            }

            var canvas = document.getElementById('chart_kurva_baku_' + formId);
            if (canvas && typeof Chart !== 'undefined') {
                var trendPts = [];
                if (pts.length >= 2) {
                    var minX = Math.min.apply(null, pts.map(function(p){ return p.x; }));
                    var maxX = Math.max.apply(null, pts.map(function(p){ return p.x; }));
                    trendPts = [
                        { x: minX, y: slope * minX + intercept },
                        { x: maxX, y: slope * maxX + intercept }
                    ];
                }
                if (panganCharts[formId]) {
                    panganCharts[formId].data.datasets[0].data = pts;
                    panganCharts[formId].data.datasets[1].data = trendPts;
                    panganCharts[formId].update('none');
                } else {
                    panganCharts[formId] = new Chart(canvas.getContext('2d'), {
                        type: 'scatter',
                        data: {
                            datasets: [
                                {
                                    label: 'Titik Baku Kerja',
                                    data: pts,
                                    backgroundColor: '#0d6efd',
                                    pointRadius: 5
                                },
                                {
                                    label: 'Garis Regresi Linier',
                                    data: trendPts,
                                    type: 'line',
                                    borderColor: '#198754',
                                    borderWidth: 2,
                                    fill: false,
                                    pointRadius: 0
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            animation: false,
                            scales: {
                                x: { title: { display: true, text: 'Konsentrasi (µg/mL)' } },
                                y: { title: { display: true, text: 'Respon Puncak' } }
                            }
                        }
                    });
                }
            }

            // 4. Zat Uji (Sampel Tanpa Spike 1 & 2)
            var tblZat = pane.querySelector('input[name*="[tabel_zat_uji]"]');
            var zatRows = tblZat ? Array.from(tblZat.closest('table').querySelectorAll('tbody tr')) : [];
            var kSampel = [0, 0];
            zatRows.forEach(function(tr, idx) {
                if (idx > 1) return;
                var w = calcBobotBersihRow(tr);
                var F = evalZatFaktor((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                var y = parseNum((tr.querySelector('input[name*="[respon_puncak]"]') || {}).value);
                var xVal = 0, kad = 0;
                if (y > 0 && slope !== 0 && w > 0) {
                    xVal = (y - intercept) / slope;
                    kad  = ((xVal * F) / w) * fBM;
                }
                kSampel[idx] = kad;
                setFieldVal(pane, 'x' + (idx + 1) + '_sampel', xVal, 4);
                setFieldVal(pane, 'kadar' + (idx + 1) + '_sampel', kad, 4);
            });
            var rataSampel = (kSampel[0] + kSampel[1]) / 2.0;
            setFieldVal(pane, 'rata_kadar_sampel', rataSampel, 4);
            setFieldVal(pane, 'kadar_tanpa_spike', rataSampel, 4);

            // 5. Spiked Sample Duplo
            var spVol = parseNum((pane.querySelector('input[name*="[spike_vol_ml]"]') || {}).value);
            var spSrc = parseNum((pane.querySelector('input[name*="[spike_sumber_konsentrasi]"]') || {}).value);
            var spW   = parseNum((pane.querySelector('input[name*="[spike_berat_sampel]"]') || {}).value);
            var kadarBakuTambah = (spW > 0 && spVol > 0 && spSrc > 0) ? (((spVol * spSrc) / spW) * fBM) : 0;
            setFieldVal(pane, 'kadar_baku_ditambahkan', kadarBakuTambah, 4);

            var tblSpike = pane.querySelector('input[name*="[tabel_spiked_sample]"]');
            var spikeRows = tblSpike ? Array.from(tblSpike.closest('table').querySelectorAll('tbody tr')) : [];
            var kSpike = [0, 0];
            spikeRows.forEach(function(tr, idx) {
                if (idx > 1) return;
                var w = calcBobotBersihRow(tr);
                var F = evalZatFaktor((tr.querySelector('input[name*="[faktor_pengenceran]"]') || {}).value);
                var y = parseNum((tr.querySelector('input[name*="[respon_puncak]"]') || {}).value);
                var xVal = 0, kad = 0;
                if (y > 0 && slope !== 0 && w > 0) {
                    xVal = (y - intercept) / slope;
                    kad  = ((xVal * F) / w) * fBM;
                }
                kSpike[idx] = kad;
                setFieldVal(pane, 'x' + (idx + 1) + '_spike', xVal, 4);
                setFieldVal(pane, 'kadar' + (idx + 1) + '_spike', kad, 4);
            });
            var rataSpike = (kSpike[0] + kSpike[1]) / 2.0;
            setFieldVal(pane, 'rata_kadar_spike', rataSpike, 4);

            if (kadarBakuTambah > 0) {
                var rec1 = ((kSpike[0] - rataSampel) / kadarBakuTambah) * 100.0;
                var rec2 = ((kSpike[1] - rataSampel) / kadarBakuTambah) * 100.0;
                setFieldVal(pane, 'recovery_1', rec1, 2);
                setFieldVal(pane, 'recovery_2', rec2, 2);
            } else {
                setFieldVal(pane, 'recovery_1', NaN);
                setFieldVal(pane, 'recovery_2', NaN);
            }

            // 6. RPD/RSD & 1/2 CV Horwitz (Sampel & Spike)
            if (rataSampel > 0) {
                var rpdSampel = (Math.abs(kSampel[0] - kSampel[1]) / rataSampel) * 100.0;
                var horwitzSampel = 0.5 * Math.pow(2, 1.0 - 0.5 * Math.log10(rataSampel * 1e-6));
                setFieldVal(pane, 'nilai_rpd', rpdSampel, 4);
                setFieldVal(pane, 'syarat_horwitz', horwitzSampel, 4);
            } else {
                setFieldVal(pane, 'nilai_rpd', NaN);
                setFieldVal(pane, 'syarat_horwitz', NaN);
            }
            if (rataSpike > 0) {
                var rpdSpike = (Math.abs(kSpike[0] - kSpike[1]) / rataSpike) * 100.0;
                var horwitzSpike = 0.5 * Math.pow(2, 1.0 - 0.5 * Math.log10(rataSpike * 1e-6));
                setFieldVal(pane, 'nilai_rpd_spike', rpdSpike, 4);
                setFieldVal(pane, 'syarat_horwitz_spike', horwitzSpike, 4);
            } else {
                setFieldVal(pane, 'nilai_rpd_spike', NaN);
                setFieldVal(pane, 'syarat_horwitz_spike', NaN);
            }
        }

        function hitungHPLCPane(pane) {
        if (!pane) return;

            // Koreksi Kadar Kemurnian Baku (selalu dihitung termasuk untuk Identifikasi)
            var bakuKadarInput = pane.querySelector('input[name*="[baku_kadar]"]');
            var bakuSpInput = pane.querySelector('input[name*="[baku_sp]"]');
            var bakuTerkoreksiInput = pane.querySelector('input[name*="[baku_kadar_terkoreksi]"]');

            var Kb = 100.0;
            if (bakuKadarInput && parseNum(bakuKadarInput.value) > 0) {
                var rawKadar = parseNum(bakuKadarInput.value);
                var sp = bakuSpInput ? parseNum(bakuSpInput.value) : 0;
                Kb = (100 - sp) * (rawKadar / 100);
                if (bakuTerkoreksiInput) {
                    bakuTerkoreksiInput.value = parseFloat(Kb.toPrecision(8)).toString();
                }
            } else if (bakuTerkoreksiInput && parseNum(bakuTerkoreksiInput.value) > 0) {
                Kb = parseNum(bakuTerkoreksiInput.value);
            }

            var pName = (pane.getAttribute('data-parameter') || '').toLowerCase();
            var tName = (pane.getAttribute('data-nama-template') || '').toLowerCase();
            var isIdent = (pane.getAttribute('data-is-identifikasi') === '1' || pName.indexOf('identifikasi') !== -1 || tName.indexOf('identifikasi') !== -1);

            // 1. Tipe Metode Kadar (Tablet BR / Tablet Cemplung / Sirup)
            var metodeKadar = isIdent ? 'tablet_br' : getMetodeKadar(pane);
            var volEtiketInput = pane.querySelector('input[name*="[volume_takaran_etiket]"]');
            var Vetiket = (volEtiketInput && parseFloat(volEtiketInput.value) > 0) ? parseFloat(volEtiketInput.value) : 5.0;

            // 2b. Koreksi Kadar Kemurnian Baku Internal (jika diisi)
            var internalKadarInput = pane.querySelector('input[name*="[internal_kadar]"]');
            var internalSpInput = pane.querySelector('input[name*="[internal_sp]"]');
            var internalTerkoreksiInput = pane.querySelector('input[name*="[internal_kadar_terkoreksi]"]');
            if (internalKadarInput && parseNum(internalKadarInput.value) > 0) {
                var rawIntKadar = parseNum(internalKadarInput.value);
                var intSp = internalSpInput ? parseNum(internalSpInput.value) : 0;
                var KbInt = (100 - intSp) * (rawIntKadar / 100);
                if (internalTerkoreksiInput) {
                    internalTerkoreksiInput.value = parseFloat(KbInt.toPrecision(8)).toString();
                }
            }

            // 3. Faktor Koreksi BM / BR (BM1 / BM2)
            var bmInput = pane.querySelector('input[name*="[faktor_konversi_bm]"]');
            var bmFactor = evalMathExpression(bmInput ? bmInput.value : 1.0);
            updateBMPreviewInContainer(pane);

            // 4. Hitung Bobot Bersih & Konsentrasi Tiap Baris Tabel HPLC (termasuk Identifikasi KCKT)
            var hplcInput = pane.querySelector('input[name*="[tabel_hplc]"], input[name*="[respon_puncak]"]');
            var hplcTable = hplcInput ? hplcInput.closest('table') : null;
            var rows = hplcTable ? Array.from(hplcTable.querySelectorAll('tbody tr')) : [];
            if (rows.length === 0) {
                rows = Array.from(pane.querySelectorAll('tr:has(input[name*="[respon_puncak]"]), tr:has(input[name*="[bobot_bersih]"])'));
            }

            rows.forEach(function(tr) {
                hitungBarisHPLC(tr, metodeKadar);
            });

            if (isIdent) {
                return; // Skip hitung kadar untuk LCP Identifikasi (bobot bersih & konsentrasi tetap terhitung di atas)
            }

            // 5. Parameter Tambahan: Br (Bobot rata tablet), Ke (Klaim etiket), & BJ (Bobot Jenis g/mL)
            var brInput = pane.querySelector('input[name*="[bobot_rata_tablet]"], input[name*="[bobot_rata_rata_tablet]"]');
            var keInput = pane.querySelector('input[name*="[klaim_etiket]"]');
            var bjInput = pane.querySelector('input[name*="[bobot_jenis]"]');
            var Br = parseNum(brInput ? brInput.value : 0);
            var Ke = parseNum(keInput ? keInput.value : 0);
            var BJ = (bjInput && parseNum(bjInput.value) > 0) ? parseNum(bjInput.value) : 1.0;

            // 6. Ambil Data Baku Pembanding & Zat Uji Replikasi 1 & 2 secara dinamis dari tabel HPLC
            var bakuRow = null;
            var uji1Row = null;
            var uji2Row = null;

            rows.forEach(function(tr) {
                var katInput = tr.querySelector('input[name*="[kategori]"], td:first-child input, td:first-child');
                var katText = (katInput ? (katInput.value || katInput.textContent || '') : '').toLowerCase();
                if (katText.indexOf('baku pembanding') !== -1 || (katText.indexOf('baku') !== -1 && katText.indexOf('internal') === -1)) {
                    if (!bakuRow) bakuRow = tr;
                } else if (katText.indexOf('uji 1') !== -1 || katText.indexOf('replikasi 1') !== -1) {
                    uji1Row = tr;
                } else if (katText.indexOf('uji 2') !== -1 || katText.indexOf('replikasi 2') !== -1) {
                    uji2Row = tr;
                }
            });

            // Fallback berdasarkan index tabel HPLC jika teks kategori belum/tidak cocok
            if (!bakuRow && rows.length > 0) bakuRow = rows[0];
            if (!uji1Row) {
                if (rows.length >= 4) uji1Row = rows[2];
                else if (rows.length >= 2) uji1Row = rows[1];
            }
            if (!uji2Row) {
                if (rows.length >= 4) uji2Row = rows[3];
                else if (rows.length >= 3) uji2Row = rows[2];
            }

            var bbFieldInput = pane.querySelector('input[name*="[bobot_baku_mg]"]');
            var Bb = 0, Fb = 1, Lb = 0, BbInMg = false;
            if (bakuRow) {
                var bbEl = bakuRow.querySelector('input[name*="[bobot_bersih]"]');
                var fbEl = bakuRow.querySelector('input[name*="[faktor_pengenceran]"]');
                var lbEl = bakuRow.querySelector('input[name*="[respon_puncak]"]');
                Bb = parseNum(bbEl ? bbEl.value : 0);
                Fb = parseNum(fbEl ? fbEl.value : 1) || 1;
                Lb = parseNum(lbEl ? lbEl.value : 0);
            }
            if (Bb > 0 && bbFieldInput && document.activeElement !== bbFieldInput) {
                var autoBbMg = (Bb < 2.0) ? (Bb * 1000) : Bb;
                bbFieldInput.value = parseFloat(autoBbMg.toPrecision(8)).toString();
            } else if (Bb <= 0 && bbFieldInput && parseNum(bbFieldInput.value) > 0) {
                Bb = parseNum(bbFieldInput.value);
                BbInMg = true;
            }

            // 7. Hitung Kadar Uji 1 dan Uji 2 (Presisi unrounded sebenar-benarnya)
            var BbCalc = BbInMg ? (Bb / 1000) : Bb;
            var k1 = hitungKadarSatuBaris(uji1Row, Lb, BbCalc, Fb, Br, Ke, Kb, bmFactor, metodeKadar, Vetiket, BJ);
            var k2 = hitungKadarSatuBaris(uji2Row, Lb, BbCalc, Fb, Br, Ke, Kb, bmFactor, metodeKadar, Vetiket, BJ);

            var k1Input = pane.querySelector('input[name*="[kadar_replikasi_1]"], input[name*="[kadar_uji_1]"]');
            var k2Input = pane.querySelector('input[name*="[kadar_replikasi_2]"], input[name*="[kadar_uji_2]"]');

            if (k1Input) k1Input.value = (k1 > 0) ? parseFloat(k1.toPrecision(12)).toString() : '';
            if (k2Input) k2Input.value = (k2 > 0) ? parseFloat(k2.toPrecision(12)).toString() : '';

            // 8. Rata-rata Kadar, RPD & Horwitz (Presisi unrounded sebenar-benarnya)
            var rataPersenInput = pane.querySelector('input[name*="[kadar_rata_persen]"], input[name*="[kadar_rata_rata_persen]"]');
            var rataMgInput = pane.querySelector('input[name*="[kadar_rata_mg]"], input[name*="[kadar_rata_rata_mg]"]');
            var rpdInput = pane.querySelector('input[name*="[nilai_rpd]"], input[name*="[rpd_hitung]"]');
            var horwitzInput = pane.querySelector('input[name*="[syarat_horwitz]"], input[name*="[syarat_rpd_horwitz]"]');

            if (k1 > 0 || k2 > 0) {
                var rataPersen = (k1 > 0 && k2 > 0) ? (k1 + k2) / 2 : (k1 || k2);
                var rataMg = Ke > 0 ? (rataPersen / 100) * Ke : 0;
                var rpd = (k1 > 0 && k2 > 0 && rataPersen > 0) ? (Math.abs(k1 - k2) / rataPersen) * 100 : 0;

                var C = rataPersen / 100;
                var horwitz = 0;
                if (C > 0) {
                    horwitz = 0.5 * Math.pow(2, (1 - (0.5 * (Math.log(C) / Math.LN10))));
                }

                if (rataPersenInput) rataPersenInput.value = parseFloat(rataPersen.toPrecision(12)).toString();
                if (rataMgInput) rataMgInput.value = (rataMg > 0) ? parseFloat(rataMg.toPrecision(12)).toString() : '';
                if (rpdInput) rpdInput.value = (rpd > 0) ? parseFloat(rpd.toPrecision(12)).toString() : '0';
                if (horwitzInput) horwitzInput.value = (horwitz > 0) ? parseFloat(horwitz.toPrecision(12)).toString() : '0';

                evaluasiKesimpulanPane(pane);
            } else {
                if (rataPersenInput && !rataPersenInput.dataset.manualEdited) rataPersenInput.value = '';
                if (rataMgInput && !rataMgInput.dataset.manualEdited) rataMgInput.value = '';
                if (rpdInput && !rpdInput.dataset.manualEdited) rpdInput.value = '';
                if (horwitzInput && !horwitzInput.dataset.manualEdited) horwitzInput.value = '';
            }
        }

        function isNonNumericText(val) {
            var s = (val || '').toString().trim();
            if (!s || s === '-') return false;
            return !/^-?\d*([.,]\d*)?$/.test(s);
        }

        function syncHPLCBobotMergeRow(tr, activeInput) {
            if (!tr) return false;
            var pane = tr.closest('.form-tab-pane-uji');
            if (!pane || pane.getAttribute('data-is-identifikasi') !== '1') return false;

            var wzTd = tr.querySelector('td[data-col-id="wadah_zat"]');
            var wsTd = tr.querySelector('td[data-col-id="wadah_sisa"]');
            var bbTd = tr.querySelector('td[data-col-id="bobot_bersih"]');
            if (!wzTd || !wsTd || !bbTd) return false;

            var wzInp = wzTd.querySelector('input');
            var wsInp = wsTd.querySelector('input');
            var bbInp = bbTd.querySelector('input');
            if (!wzInp || !wsInp || !bbInp) return false;

            var wzVal = wzInp.value || '';
            var wsVal = wsInp.value || '';
            var bbVal = bbInp.value || '';

            var textSource = null;
            if (isNonNumericText(wzVal)) textSource = wzVal;
            else if (isNonNumericText(wsVal)) textSource = wsVal;
            else if (isNonNumericText(bbVal)) textSource = bbVal;

            if (textSource !== null) {
                if (activeInput && activeInput !== wzInp && (activeInput === wsInp || activeInput === bbInp)) {
                    wzInp.value = textSource;
                    wsInp.value = '';
                    bbInp.value = '';
                    wzTd.colSpan = 3;
                    wsTd.style.display = 'none';
                    bbTd.style.display = 'none';
                    wzInp.focus();
                    var len = wzInp.value.length;
                    try { wzInp.setSelectionRange(len, len); } catch (err) {}
                } else {
                    wzTd.colSpan = 3;
                    wsTd.style.display = 'none';
                    bbTd.style.display = 'none';
                    if (wsInp.value && isNonNumericText(wsInp.value)) wsInp.value = '';
                    if (bbInp.value && isNonNumericText(bbInp.value)) bbInp.value = '';
                }
                return true;
            } else {
                wzTd.colSpan = 1;
                wsTd.style.display = '';
                bbTd.style.display = '';
                return false;
            }
        }

        function hitungBarisHPLC(tr, metodeKadar) {
            if (!tr) return;
            if (syncHPLCBobotMergeRow(tr)) return;

            var wZatInput = tr.querySelector('input[name*="[wadah_zat]"]');
            var wSisaInput = tr.querySelector('input[name*="[wadah_sisa]"]');
            var bBersihInput = tr.querySelector('input[name*="[bobot_bersih]"]');
            var fpInput = tr.querySelector('input[name*="[faktor_pengenceran]"]');
            var cInput = tr.querySelector('input[name*="[konsentrasi]"]');

            var katInput = tr.querySelector('input[name*="[kategori]"], td:first-child input, td:first-child');
            var katText = (katInput ? (katInput.value || katInput.textContent || '') : '').toLowerCase();
            var isUjiRow = (katText.indexOf('uji') !== -1 || katText.indexOf('sampel') !== -1);

            var mode = metodeKadar || 'tablet_br';

            // Penanganan khusus untuk Tablet Cemplung dan Sirup pada baris Zat Uji:
            if (isUjiRow && mode === 'tablet_cemplung') {
                if (wZatInput) wZatInput.placeholder = "1 Tab Utuh";
                if (wSisaInput) wSisaInput.placeholder = "(Digabung)";
                if (bBersihInput && (!bBersihInput.value || bBersihInput.value === '0')) {
                    bBersihInput.value = "1";
                }
            } else if (isUjiRow && mode === 'sirup') {
                if (wSisaInput) wSisaInput.placeholder = "(Digabung)";
                if (wZatInput && !isNonNumericText(wZatInput.value) && parseNum(wZatInput.value) > 0) {
                    if (bBersihInput && !bBersihInput.dataset.manualEdited && (document.activeElement !== bBersihInput || !bBersihInput.value)) {
                        bBersihInput.value = wZatInput.value;
                    }
                }
            } else {
                // Mode standar / Baku Pembanding: Wadah + Zat - Wadah + Sisa
                if (wZatInput && bBersihInput) {
                    var wZatStr = (wZatInput.value || '').trim();
                    var wSisaStr = wSisaInput ? (wSisaInput.value || '').trim() : '';
                    if (wZatStr !== '') {
                        var wZat = parseNum(wZatStr);
                        var wSisa = (wSisaStr !== '') ? parseNum(wSisaStr) : 0;
                        if (wZat >= wSisa) {
                            var diff = wZat - wSisa;
                            var cleanVal = parseFloat(diff.toPrecision(12)).toString();
                            // Update otomatis saat user mengetik wadah_zat / wadah_sisa tanpa perlu refresh
                            if (document.activeElement !== bBersihInput) {
                                bBersihInput.value = cleanVal;
                            }
                        }
                    }
                }
            }

            var bBersih = parseNum(bBersihInput ? bBersihInput.value : 0);

            // Hitung dan tampilkan nilai konsentrasi secara otomatis (kecuali jika diedit manual penguji)
            if (cInput && !cInput.dataset.manualEdited && fpInput && bBersih > 0) {
                var fpVal = parseNum(fpInput.value);
                if (fpVal > 0 && document.activeElement !== cInput) {
                    var bMg = (bBersih < 2.0) ? (bBersih * 1000) : bBersih;
                    var cVal = bMg / fpVal; // mg/mL
                    cInput.value = parseFloat(cVal.toPrecision(12)).toString();
                }
            }
        }

        function hitungKadarSatuBaris(tr, Lb, Bb, Fb, Br, Ke, Kb, bmFactor, metodeKadar, Vetiket, bobotJenis) {
            if (!tr || Lb <= 0 || Bb <= 0 || Fb <= 0 || Ke <= 0 || Kb <= 0) return 0;
            var fBM = (typeof bmFactor === 'number' && bmFactor > 0) ? bmFactor : 1.0;
            var mode = metodeKadar || 'tablet_br';
            var V_et = (typeof Vetiket === 'number' && Vetiket > 0) ? Vetiket : 5.0;
            var BJ_val = (typeof bobotJenis === 'number' && bobotJenis > 0) ? bobotJenis : 1.0;

            var buEl = tr.querySelector('input[name*="[bobot_bersih]"]');
            var fuEl = tr.querySelector('input[name*="[faktor_pengenceran]"]');
            var luEl = tr.querySelector('input[name*="[respon_puncak]"], input[name*="[serapan]"]');

            var Bu = parseNum(buEl ? buEl.value : 0);
            var Fu = parseNum(fuEl ? fuEl.value : 1) || 1;
            var Lu = parseNum(luEl ? luEl.value : 0);

            if (Lu <= 0) return 0;

            // Pastikan satuan bobot baku dalam mg jika penimbangan dalam gram (< 2.0 g)
            var Bb_mg = (Bb < 2.0) ? (Bb * 1000) : Bb;

            var kadar = 0;
            if (mode === 'tablet_cemplung') {
                // Rumus 2: Tablet Cemplung (n tablet utuh direct dissolution)
                // Kadar = (Lu / Lb) * Bb_mg * (Fu / Fb) * (1 / Ke) * ((Kb / n) / 100) * FactorBM * 100%
                var nCemplung = parseNum((pane.querySelector('input[name*="[jumlah_tablet_cemplung]"]') || {}).value) || 1;
                if (nCemplung <= 0) nCemplung = 1;
                kadar = (Lu / Lb) * Bb_mg * (Fu / Fb) * (1.0 / Ke) * ((Kb / nCemplung) / 100) * fBM * 100;
            } else if (mode === 'sirup') {
                // Rumus 3: Sirup / Suspensi / Cairan Oral (Vu mL atau Bu gram dengan Bobot Jenis BJ g/mL)
                if (Bu <= 0) return 0;
                kadar = (Lu / Lb) * (Bb_mg / Bu) * (Fu / Fb) * ((V_et * BJ_val) / Ke) * (Kb / 100) * fBM * 100;
            } else {
                // Rumus 1: Tablet / Kapsul BR (Metode 20 Tablet Digerus / Default)
                if (Bu <= 0 || Br <= 0) return 0;
                var Bu_mg = (Bu < 2.0) ? (Bu * 1000) : Bu;
                kadar = (Lu / Lb) * (Bb_mg / Bu_mg) * (Fu / Fb) * (Br / Ke) * (Kb / 100) * fBM * 100;
            }

            return isNaN(kadar) ? 0 : kadar;
        }

        // Listener reaktif HPLC & Penetapan Kadar: Real-time Live calculation tanpa perlu refresh!
        document.addEventListener('input', function(e) {
            if (!e.target || !e.target.name) return;
            var targetName = e.target.name;

            // Jika pengguna mengetik wadah_zat atau wadah_sisa, hitung instan bobot_bersih pada baris tersebut (atau merge 3 kolom jika teks)
            if (targetName.indexOf('[wadah_zat]') !== -1 || targetName.indexOf('[wadah_sisa]') !== -1) {
                var tr = e.target.closest('tr');
                if (tr) {
                    if (syncHPLCBobotMergeRow(tr, e.target)) {
                        hitungHPLC();
                        return;
                    }
                    var bbEl = tr.querySelector('input[name*="[bobot_bersih]"], input[name*="[bobot_zat]"]');
                    var cEl = tr.querySelector('input[name*="[konsentrasi]"]');
                    var fpEl = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                    var wzEl = tr.querySelector('input[name*="[wadah_zat]"]');
                    var wsEl = tr.querySelector('input[name*="[wadah_sisa]"]');

                    var paneRow = tr.closest('.form-tab-pane-uji');
                    var katTr = (tr.querySelector('input[name*="[kategori]"], td:first-child input, td:first-child')?.value || tr.querySelector('td:first-child')?.textContent || '').toLowerCase();
                    var isUjiSirup = paneRow && getMetodeKadar(paneRow) === 'sirup' && (katTr.indexOf('uji') !== -1 || katTr.indexOf('sampel') !== -1);
                    if (isUjiSirup) {
                        if (bbEl && wzEl && !isNonNumericText(wzEl.value) && parseNum(wzEl.value) > 0 && !bbEl.dataset.manualEdited) {
                            bbEl.value = wzEl.value;
                        }
                    } else if (bbEl) {
                        delete bbEl.dataset.manualEdited;
                        var wzVal = (wzEl && wzEl.value !== '') ? parseNum(wzEl.value) : 0;
                        var wsVal = (wsEl && wsEl.value !== '') ? parseNum(wsEl.value) : 0;
                        if (wzVal >= wsVal && wzVal > 0) {
                            var bDiff = wzVal - wsVal;
                            bbEl.value = parseFloat(bDiff.toPrecision(12)).toString();
                        } else if (wzVal > 0 && (!wsEl || wsEl.value.trim() === '')) {
                            // Belum input wadah sisa, default selisih wadah zat
                            bbEl.value = parseFloat(wzVal.toPrecision(12)).toString();
                        }
                    }

                    if (cEl && fpEl && bbEl && parseNum(bbEl.value) > 0) {
                        delete cEl.dataset.manualEdited;
                        var fpV = parseNum(fpEl.value);
                        if (fpV > 0) {
                            var bVal = parseNum(bbEl.value);
                            var bMg = (bVal < 2.0) ? (bVal * 1000) : bVal;
                            cEl.value = parseFloat((bMg / fpV).toPrecision(12)).toString();
                        }
                    }
                }
                hitungHPLC();
                hitungSpektrofotometri();
                return;
            }

            // Jika pengguna mengedit bobot_bersih secara manual (atau mengetik teks untuk auto-merge 3 kolom bobot)
            if (targetName.indexOf('[bobot_bersih]') !== -1 || targetName.indexOf('[bobot_zat]') !== -1) {
                var tr = e.target.closest('tr');
                if (tr && syncHPLCBobotMergeRow(tr, e.target)) {
                    hitungHPLC();
                    return;
                }
                e.target.dataset.manualEdited = "true";
                if (tr) {
                    var cEl = tr.querySelector('input[name*="[konsentrasi]"]');
                    if (cEl) delete cEl.dataset.manualEdited;
                }
                hitungHPLC();
                hitungSpektrofotometri();
                return;
            }

            // Jika pengguna mengedit konsentrasi secara manual
            if (targetName.indexOf('[konsentrasi]') !== -1) {
                if (e.target.value.trim() === '') {
                    delete e.target.dataset.manualEdited;
                } else {
                    e.target.dataset.manualEdited = "true";
                }
                return;
            }

            // Jika pengguna memasukkan rumus faktor pengenceran, evaluasi langsung ke kolom Faktor Pengenceran
            if (targetName.indexOf('[rumus_faktor_pengenceran]') !== -1) {
                var tr = e.target.closest('tr');
                if (tr) {
                    var fpEl = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                    var cEl = tr.querySelector('input[name*="[konsentrasi]"]');
                    var fpVal = evalFPFormulaStrict(e.target.value);
                    if (fpEl && fpVal !== null) {
                        fpEl.value = fpVal.toString();
                    } else if (fpEl && e.target.value.trim() === '') {
                        fpEl.value = '';
                    }
                    if (cEl) delete cEl.dataset.manualEdited;
                }
                hitungHPLC();
                hitungSpektrofotometri();
                return;
            }

            // Sinkronisasi otomatis Syarat -> Syarat Persyaratan Kadar jika syarat diubah
            if (targetName.indexOf('[syarat]') !== -1 || targetName.indexOf('[persyaratan]') !== -1) {
                var paneSyr = e.target.closest('.form-tab-pane-uji');
                if (paneSyr) {
                    var syrKadarInp = paneSyr.querySelector('input[name*="[syarat_kadar]"]');
                    if (syrKadarInp && !syrKadarInp.dataset.manualEdited) {
                        syrKadarInp.value = e.target.value;
                    }
                }
            }

            if (targetName.indexOf('[syarat_kadar]') !== -1) {
                if (e.target.value.trim() === '') {
                    delete e.target.dataset.manualEdited;
                } else {
                    e.target.dataset.manualEdited = 'true';
                }
            }

            // Jika pengguna mengedit faktor pengenceran
            if (targetName.indexOf('[faktor_pengenceran]') !== -1) {
                var tr = e.target.closest('tr');
                if (tr) {
                    var cEl = tr.querySelector('input[name*="[konsentrasi]"]');
                    if (cEl) delete cEl.dataset.manualEdited;
                }
                hitungHPLC();
                hitungSpektrofotometri();
                return;
            }

            // Semua field terkait penetapan kadar (baku, baku internal, respon puncak, serapan, tablet BR, klaim etiket, BM, volume)
            if (targetName.indexOf('[respon_puncak]') !== -1 ||
                targetName.indexOf('[serapan]') !== -1 ||
                targetName.indexOf('[baku_kadar]') !== -1 ||
                targetName.indexOf('[baku_sp]') !== -1 ||
                targetName.indexOf('[bobot_baku_mg]') !== -1 ||
                targetName.indexOf('[internal_kadar]') !== -1 ||
                targetName.indexOf('[internal_sp]') !== -1 ||
                targetName.indexOf('[kadar_baku_persen]') !== -1 ||
                targetName.indexOf('[bobot_rata_tablet]') !== -1 ||
                targetName.indexOf('[bobot_rata_rata_tablet]') !== -1 ||
                targetName.indexOf('[klaim_etiket]') !== -1 ||
                targetName.indexOf('[faktor_konversi_bm]') !== -1 ||
                targetName.indexOf('[bobot_jenis]') !== -1 ||
                targetName.indexOf('[volume_takaran_etiket]') !== -1 ||
                targetName.indexOf('[tabel_hplc]') !== -1 ||
                targetName.indexOf('[tabel_preparasi]') !== -1 ||
                targetName.indexOf('[baku_kadar]') !== -1 ||
                targetName.indexOf('[baku_sp]') !== -1 ||
                targetName.indexOf('[bobot_baku_mg]') !== -1 ||
                targetName.indexOf('[tabel_baku_induk_antara]') !== -1 ||
                targetName.indexOf('[tabel_baku_kerja]') !== -1 ||
                targetName.indexOf('[tabel_baku_kurva]') !== -1 ||
                targetName.indexOf('[tabel_zat_uji]') !== -1 ||
                targetName.indexOf('[spike_vol_ml]') !== -1 ||
                targetName.indexOf('[spike_sumber_konsentrasi]') !== -1 ||
                targetName.indexOf('[spike_berat_sampel]') !== -1 ||
                targetName.indexOf('[kadar_air_1]') !== -1 ||
                targetName.indexOf('[kadar_air_2]') !== -1 ||
                targetName.indexOf('[spike_vol_baku_ml]') !== -1 ||
                targetName.indexOf('[spike_bobot_sampel_g]') !== -1 ||
                targetName.indexOf('[spike_kadar_tanpa_spike]') !== -1 ||
                targetName.indexOf('[baku_kadar_mgl]') !== -1 ||
                targetName.indexOf('[blanko_sampel_cps]') !== -1 ||
                targetName.indexOf('[tabel_spiked_sample]') !== -1 ||
                targetName.indexOf('[baku_induk_ugl]') !== -1 ||
                targetName.indexOf('[tabel_uks_gc]') !== -1 ||
                targetName.indexOf('[tabel_kurva_gc]') !== -1 ||
                targetName.indexOf('[tabel_baku_tabir_surya]') !== -1 ||
                targetName.indexOf('[tabel_baku_pewarna]') !== -1 ||
                targetName.indexOf('[tabel_reaksi_warna]') !== -1 ||
                targetName.indexOf('[tabel_klt]') !== -1 ||
                targetName.indexOf('[tabel_gcms_uji]') !== -1 ||
                targetName.indexOf('[tabel_kalibrasi_gcms]') !== -1 ||
                targetName.indexOf('[volume_titran]') !== -1 ||
                targetName.indexOf('[hasil_pembakuan_n]') !== -1 ||
                targetName.indexOf('[kesetaraan_mg]') !== -1 ||
                targetName.indexOf('[kesetaraan_n_acuan]') !== -1 ||
                targetName.indexOf('[jarak_rambat]') !== -1 ||
                targetName.indexOf('[baku_bobot_induk]') !== -1 ||
                targetName.indexOf('[baku_vol_induk]') !== -1 ||
                targetName.indexOf('[baku_kadar_fraksi]') !== -1 ||
                targetName.indexOf('[baku_sp_fraksi]') !== -1) {
                if (targetName.indexOf('[bobot_jenis]') !== -1 || targetName.indexOf('[volume_takaran_etiket]') !== -1) {
                    var pUji = e.target.closest('.form-tab-pane-uji');
                    if (pUji && typeof updateMetodeKadarUI === 'function') updateMetodeKadarUI(pUji);
                }
                if (e.target && e.target.classList && e.target.classList.contains('sync-merged-lambda-source')) {
                    var tbl = e.target.closest('table');
                    if (tbl) {
                        var tblId = e.target.getAttribute('data-tbl');
                        tbl.querySelectorAll('.sync-merged-lambda-target[data-tbl="' + tblId + '"]').forEach(function(hid) {
                            hid.value = e.target.value;
                        });
                    }
                }
                hitungHPLC();
                hitungSpektrofotometri();
            }
        });

        document.addEventListener('click', function(e) {
            var addBtn = e.target.closest('.btn-tambah-baris-kafein');
            if (addBtn) {
                var wrap = addBtn.closest('.col-12');
                var tbody = wrap ? wrap.querySelector('tbody') : null;
                if (!tbody) return;
                var rows = tbody.querySelectorAll('tr');
                if (rows.length === 0) return;
                var lastRow = rows[rows.length - 1];
                var newRow = lastRow.cloneNode(true);
                var newIdx = rows.length;
                newRow.querySelectorAll('input').forEach(function(inp) {
                    var nm = inp.getAttribute('name') || '';
                    inp.setAttribute('name', nm.replace(/\[\d+\]\[([^\]]+)\]$/, '[' + newIdx + '][$1]'));
                    if (nm.indexOf('[tahap]') !== -1 && addBtn.getAttribute('data-field-id') === 'tabel_baku_kerja') {
                        inp.value = 'Baku Kerja ' + (newIdx + 1);
                    } else if (nm.indexOf('[vol_suntik]') === -1 && nm.indexOf('[lambda_nm]') === -1) {
                        inp.value = '';
                    }
                });
                tbody.appendChild(newRow);
                hitungHPLC();
                return;
            }
            var delBtn = e.target.closest('.btn-hapus-baris-kafein');
            if (delBtn) {
                var wrapDel = delBtn.closest('.col-12');
                var tbodyDel = wrapDel ? wrapDel.querySelector('tbody') : null;
                if (!tbodyDel) return;
                var rowsDel = tbodyDel.querySelectorAll('tr');
                if (rowsDel.length > 2 || (delBtn.getAttribute('data-field-id') !== 'tabel_baku_kerja' && rowsDel.length > 1)) {
                    tbodyDel.removeChild(rowsDel[rowsDel.length - 1]);
                    hitungHPLC();
                }
            }
        });

        document.addEventListener('change', function(e) {
            if (!e.target) return;
            var targetName = e.target.name || '';
            if (targetName.indexOf('[tabel_hplc]') !== -1 ||
                targetName.indexOf('[tabel_preparasi]') !== -1 ||
                targetName.indexOf('[metode_perhitungan_kadar]') !== -1 ||
                e.target.matches('select[name*="[metode_perhitungan_kadar]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    updateMetodeKadarUI(pane);
                }
                hitungHPLC();
                hitungSpektrofotometri();
            }
        });

        // Auto-Calculator Engine untuk Formulir GC-MS (OB-KIM-09)
        // Mendukung:
        // 1. Kadar Terkoreksi Baku (Kb) & Baris Baku Terkoreksi (Zat Baku * Kb / 100)
        // 2. Tabel Regresi Kurva Baku (kadar_ug_ml otomatis dari bobot baku & pengenceran)
        // 3. Bobot Bersih, Konsentrasi (auto & editable), Rasio Ion 1 & 2 (Qualifier Ion 1 & 2 / Intensitas A)
        // 4. Spike: default merged text 3 kolom bobot (opsional toggle ke 3 kolom angka) & merge vertikal FP..Rasio Area
        // 5. Evaluasi Rasio Ion 1 Etilen Glikol & Rasio Ion 1/2/3 otomatis ambil dari tabel atasnya
        // =========================================================================
        function syncGCMSBobotMergeRow(tr, activeInput) {
            if (!tr || tr.getAttribute('data-gcms-row') !== '1') return false;
            var wzTd = tr.querySelector('td[data-col-id="wadah_zat"]');
            var wsTd = tr.querySelector('td[data-col-id="wadah_sisa"]');
            var bbTd = tr.querySelector('td[data-col-id="bobot_bersih"]');
            if (!wzTd || !wsTd || !bbTd) return false;

            var wzInp = wzTd.querySelector('input');
            var wsInp = wsTd.querySelector('input');
            var bbInp = bbTd.querySelector('input');
            if (!wzInp || !wsInp || !bbInp) return false;

            var isSpike = tr.getAttribute('data-gcms-spike') === '1';
            var wzVal = wzInp.value || '';
            var wsVal = wsInp.value || '';
            var bbVal = bbInp.value || '';

            var textSource = null;
            if (isNonNumericText(wzVal)) textSource = wzVal;
            else if (isNonNumericText(wsVal)) textSource = wsVal;
            else if (isNonNumericText(bbVal)) textSource = bbVal;

            var hasNumericInSplit = (!isNonNumericText(wsVal) && wsVal.trim() !== '') || (!isNonNumericText(bbVal) && bbVal.trim() !== '');
            if (isSpike && hasNumericInSplit && textSource === null && tr.dataset.gcmsTextMode !== '1') {
                tr.dataset.gcmsNumericMode = '1';
            }

            var shouldMerge = (textSource !== null) || (isSpike && tr.dataset.gcmsNumericMode !== '1');
            var toggleBtn = wzTd.querySelector('.btn-toggle-gcms-spike-mode');

            if (shouldMerge) {
                if (activeInput && activeInput !== wzInp && (activeInput === wsInp || activeInput === bbInp) && textSource !== null) {
                    wzInp.value = textSource;
                    wsInp.value = '';
                    bbInp.value = '';
                    wzTd.colSpan = 3;
                    wsTd.style.display = 'none';
                    bbTd.style.display = 'none';
                    wzInp.focus();
                    try { wzInp.setSelectionRange(wzInp.value.length, wzInp.value.length); } catch (err) {}
                } else {
                    wzTd.colSpan = 3;
                    wsTd.style.display = 'none';
                    bbTd.style.display = 'none';
                    if (wsInp.value && isNonNumericText(wsInp.value)) wsInp.value = '';
                    if (bbInp.value && isNonNumericText(bbInp.value)) bbInp.value = '';
                }
                if (toggleBtn) toggleBtn.textContent = '3 Kolom';
                return true;
            } else {
                wzTd.colSpan = 1;
                wsTd.style.display = '';
                bbTd.style.display = '';
                if (toggleBtn) toggleBtn.textContent = 'Merge Teks';
                return false;
            }
        }

        function hitungGCMS() {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            panes.forEach(function(pane) {
                if (pane.querySelector('input[name*="[tabel_gcms]"]') || pane.querySelector('input[name*="[tabel_regresi_kurva_baku]"]')) {
                    hitungGCMSPane(pane);
                }
            });
        }

        function hitungGCMSPane(pane) {
            if (!pane) return;

            // 1. Koreksi Kadar Baku (Kb)
            var bakuKadarInput = pane.querySelector('input[name*="[baku_kadar]"]');
            var bakuSpInput = pane.querySelector('input[name*="[baku_sp]"]');
            var bakuTerkoreksiInput = pane.querySelector('input[name*="[baku_kadar_terkoreksi]"]');
            var Kb = 100.0;
            if (bakuKadarInput && parseNum(bakuKadarInput.value) > 0) {
                var rawK = parseNum(bakuKadarInput.value);
                var spV = bakuSpInput ? parseNum(bakuSpInput.value) : 0;
                Kb = (100 - spV) * (rawK / 100);
                if (bakuTerkoreksiInput) {
                    bakuTerkoreksiInput.value = parseFloat(Kb.toPrecision(8)).toString();
                }
            } else if (bakuTerkoreksiInput && parseNum(bakuTerkoreksiInput.value) > 0) {
                Kb = parseNum(bakuTerkoreksiInput.value);
            }

            // 2. Hitung tiap baris tabel_gcms
            var gcmsTblInput = pane.querySelector('input[name*="[tabel_gcms]"]');
            var gcmsTbl = gcmsTblInput ? gcmsTblInput.closest('table') : null;
            var gcmsRows = gcmsTbl ? Array.from(gcmsTbl.querySelectorAll('tbody tr')) : [];

            var bakuRow = null, bakuTerkoreksiRow = null, uji1Row = null, uji2Row = null;
            gcmsRows.forEach(function(tr) {
                var katEl = tr.querySelector('input[name*="[kategori]"], td:first-child input, td:first-child');
                var kat = (katEl ? (katEl.value || katEl.textContent || '') : '').toLowerCase();
                if (kat.indexOf('baku pembanding') !== -1 && !bakuRow) bakuRow = tr;
                else if (kat.indexOf('baku terkoreksi') !== -1 && !bakuTerkoreksiRow) bakuTerkoreksiRow = tr;
                else if (kat.indexOf('1. zat uji') !== -1) uji1Row = tr;
                else if (kat.indexOf('2. zat uji') !== -1) uji2Row = tr;

                hitungBarisGCMS(tr);
            });

            // 2b. Baris Baku Terkoreksi = Zat Baku Pembanding * Kadar Terkoreksi / 100
            var bBaku = 0;
            if (bakuRow) {
                var bBakuEl = bakuRow.querySelector('input[name*="[bobot_bersih]"]');
                bBaku = parseNum(bBakuEl ? bBakuEl.value : 0);
            }
            if (bakuTerkoreksiRow && bBaku > 0 && Kb > 0) {
                var btBobotEl = bakuTerkoreksiRow.querySelector('input[name*="[bobot_bersih]"]');
                if (btBobotEl && document.activeElement !== btBobotEl) {
                    var bTerkoreksi = bBaku * (Kb / 100);
                    btBobotEl.value = parseFloat(bTerkoreksi.toPrecision(8)).toString();
                }
                hitungBarisGCMS(bakuTerkoreksiRow);
            }

            // 3. Tabel Regresi Kurva Baku: kolom Kadar (ug/mL) otomatis
            var regInput = pane.querySelector('input[name*="[tabel_regresi_kurva_baku]"]');
            var regTbl = regInput ? regInput.closest('table') : null;
            if (regTbl && bBaku > 0) {
                var bBakuMg = (bBaku < 2.0) ? (bBaku * 1000) : bBaku;
                regTbl.querySelectorAll('tbody tr').forEach(function(rTr) {
                    var vPengEl = rTr.querySelector('input[name*="[vol_pengenceran]"]');
                    var vPipEl  = rTr.querySelector('input[name*="[vol_pemipetan]"]');
                    var vLabuEl = rTr.querySelector('input[name*="[vol_labu]"]');
                    var kUgEl   = rTr.querySelector('input[name*="[kadar_ug_ml]"]');
                    if (!kUgEl || kUgEl.dataset.manualEdited) return;

                    var vPeng = vPengEl ? parseNum(vPengEl.value) : 50;
                    var vPip  = vPipEl ? parseNum(vPipEl.value) : 0;
                    var vLabu = vLabuEl ? parseNum(vLabuEl.value) : 25;
                    if (vPeng > 0 && vPip > 0 && vLabu > 0 && document.activeElement !== kUgEl) {
                        var kUg = ((bBakuMg / vPeng) * (vPip / vLabu)) * 1000 * (Kb / 100);
                        kUgEl.value = parseFloat(kUg.toPrecision(7)).toString();
                    }
                });
            }

            // 4. Evaluasi Keberterimaan Rasio Ion otomatis ambil dari tabel atasnya
            var getRowRasio = function(tr, field) {
                if (!tr) return 0;
                var el = tr.querySelector('input[name*="[' + field + ']"]');
                return el ? parseNum(el.value) : 0;
            };
            var syncRasioBlock = function(prefix, rasioField, tolFrac) {
                var bVal = getRowRasio(bakuRow, rasioField);
                var u1Val = getRowRasio(uji1Row, rasioField);
                var u2Val = getRowRasio(uji2Row, rasioField);

                var bInp = pane.querySelector('input[name*="[' + prefix + '_baku]"]');
                var u1Inp = pane.querySelector('input[name*="[' + prefix + '_uji1]"]');
                var u2Inp = pane.querySelector('input[name*="[' + prefix + '_uji2]"]');
                var rngInp = pane.querySelector('input[name*="[' + prefix + '_rentang_baku]"]');
                var kesSel = pane.querySelector('select[name*="[' + prefix + '_kesimpulan]"]');

                if (bInp && bVal > 0 && document.activeElement !== bInp) bInp.value = bVal.toFixed(3);
                if (u1Inp && u1Val > 0 && document.activeElement !== u1Inp) u1Inp.value = u1Val.toFixed(3);
                if (u2Inp && u2Val > 0 && document.activeElement !== u2Inp) u2Inp.value = u2Val.toFixed(3);

                if (bVal > 0) {
                    var low = bVal * (1 - tolFrac);
                    var high = bVal * (1 + tolFrac);
                    if (rngInp && document.activeElement !== rngInp) {
                        rngInp.value = low.toFixed(3) + ' - ' + high.toFixed(3);
                    }
                    if (kesSel && (u1Val > 0 || u2Val > 0)) {
                        var ok1 = (u1Val <= 0) || (u1Val >= low && u1Val <= high);
                        var ok2 = (u2Val <= 0) || (u2Val >= low && u2Val <= high);
                        kesSel.value = (ok1 && ok2) ? 'MS' : 'TMS';
                    }
                }
            };

            syncRasioBlock('rasio_ion_1_eg', 'rasio_ion_1', 0.15);
            syncRasioBlock('rasio_ion_1', 'rasio_ion_1', 0.15);
            syncRasioBlock('rasio_ion_2', 'rasio_ion_2', 0.20);
            syncRasioBlock('rasio_ion_3', 'rasio_ion_3', 0.20);

            // Auto-hitung Kadar Seri 1..5 pada GC (OB-KIM-09): konsentrasi_pengukuran * [0.03..0.07] / 5 * 1000
            var cPengukuran = NaN;
            var bakuRow = pane.querySelector('table tbody tr');
            if (bakuRow) {
                var cBakuInp = bakuRow.querySelector('input[name*="[konsentrasi]"]');
                if (cBakuInp) cPengukuran = evalSafeExpr(cBakuInp.value);
            }
            if (isFinite(cPengukuran) && cPengukuran > 0) {
                var seriFactors = [0.03, 0.04, 0.05, 0.06, 0.07];
                pane.querySelectorAll('table tbody tr').forEach(function(tr) {
                    var labelTxt = ((tr.querySelector('input, td:first-child') || {}).value || (tr.querySelector('td:first-child') || {}).textContent || '').toLowerCase();
                    for (var si = 0; si < 5; si++) {
                        if (labelTxt.indexOf('seri ' + (si + 1)) !== -1 || labelTxt === String(si + 1)) {
                            var kInp = tr.querySelector('input[name*="[kadar]"], input[name*="[konsentrasi]"]');
                            if (kInp) kInp.value = (cPengukuran * seriFactors[si] / 5 * 1000).toFixed(4);
                        }
                    }
                });
            }
        }

        function hitungBarisGCMS(tr) {
            if (!tr) return;
            var isMergedText = syncGCMSBobotMergeRow(tr);

            // Bobot Bersih & Konsentrasi (hanya jika bukan mode teks ter-merge)
            var wZatInput = tr.querySelector('input[name*="[wadah_zat]"]');
            var wSisaInput = tr.querySelector('input[name*="[wadah_sisa]"]');
            var bBersihInput = tr.querySelector('input[name*="[bobot_bersih]"]');
            var fpInput = tr.querySelector('input[name*="[faktor_pengenceran]"]');
            var cInput = tr.querySelector('input[name*="[konsentrasi]"]');

            if (!isMergedText && wZatInput && wSisaInput && bBersihInput) {
                var wzStr = (wZatInput.value || '').trim();
                var wsStr = (wSisaInput.value || '').trim();
                if (wzStr !== '' && !isNonNumericText(wzStr) && !isNonNumericText(wsStr)) {
                    var wZat = parseNum(wzStr);
                    var wSisa = wsStr !== '' ? parseNum(wsStr) : 0;
                    if (wZat > 0 && wZat >= wSisa && document.activeElement !== bBersihInput) {
                        bBersihInput.value = (wZat - wSisa).toFixed(4);
                    }
                }
            }

            if (cInput && !cInput.dataset.manualEdited && fpInput && bBersihInput && !isMergedText) {
                var bB = parseNum(bBersihInput.value);
                var fpV = parseNum(fpInput.value);
                if (bB > 0 && fpV > 0 && document.activeElement !== cInput) {
                    var bMg = (bB < 2.0) ? (bB * 1000) : bB;
                    cInput.value = parseFloat((bMg / fpV).toPrecision(8)).toString();
                }
            }

            // Rasio Ion Sesuai Rumus Penguji:
            // Intensitas (A) = area_qualifier_1
            // Qualifier Ion 1 (B) = area_qualifier_2
            // Qualifier Ion 2 (C) = area_qualifier_3
            // Rasio 1 (B/A) = Qualifier Ion 1 (B) / Intensitas (A) * 100
            // Rasio 2 (C/A) = Qualifier Ion 2 (C) / Intensitas (A) * 100
            var intAInput = tr.querySelector('input[name*="[area_qualifier_1]"]');
            var qualBInput = tr.querySelector('input[name*="[area_qualifier_2]"]');
            var qualCInput = tr.querySelector('input[name*="[area_qualifier_3]"]');

            var r1Input = tr.querySelector('input[name*="[rasio_ion_1]"]');
            var r2Input = tr.querySelector('input[name*="[rasio_ion_2]"]');

            var intA = parseNum(intAInput ? intAInput.value : 0);
            var qualB = parseNum(qualBInput ? qualBInput.value : 0);
            var qualC = parseNum(qualCInput ? qualCInput.value : 0);

            if (intA > 0) {
                if (r1Input && qualB > 0 && document.activeElement !== r1Input) r1Input.value = ((qualB / intA) * 100).toFixed(3);
                if (r2Input && qualC > 0 && document.activeElement !== r2Input) r2Input.value = ((qualC / intA) * 100).toFixed(3);
            }
        }

        // Listener GC-MS input, change & toggle mode Spike
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.btn-toggle-gcms-spike-mode');
            if (!btn) return;
            var tr = btn.closest('tr');
            if (!tr) return;
            if (tr.dataset.gcmsNumericMode === '1') {
                tr.dataset.gcmsNumericMode = '0';
                tr.dataset.gcmsTextMode = '1';
            } else {
                tr.dataset.gcmsNumericMode = '1';
                tr.dataset.gcmsTextMode = '0';
            }
            syncGCMSBobotMergeRow(tr);
        });

        document.addEventListener('input', function(e) {
            if (!e.target || !e.target.name) return;
            var nm = e.target.name;
            if (nm.indexOf('[tabel_regresi_kurva_baku]') !== -1 && nm.indexOf('[kadar_ug_ml]') !== -1) {
                if (e.target.value.trim() === '') delete e.target.dataset.manualEdited;
                else e.target.dataset.manualEdited = 'true';
                return;
            }
            if (nm.indexOf('[tabel_gcms]') !== -1 || nm.indexOf('[tabel_regresi_kurva_baku]') !== -1 || nm.indexOf('[baku_kadar]') !== -1 || nm.indexOf('[baku_sp]') !== -1) {
                var tr = e.target.closest('tr');
                if (tr && nm.indexOf('[tabel_gcms]') !== -1 && (nm.indexOf('[wadah_zat]') !== -1 || nm.indexOf('[wadah_sisa]') !== -1 || nm.indexOf('[bobot_bersih]') !== -1)) {
                    syncGCMSBobotMergeRow(tr, e.target);
                }
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) hitungGCMSPane(pane);
                else hitungGCMS();
            }
        });
        document.addEventListener('change', function(e) {
            if (!e.target || !e.target.name) return;
            var nm = e.target.name;
            if (nm.indexOf('[tabel_gcms]') !== -1 || nm.indexOf('[tabel_regresi_kurva_baku]') !== -1 || nm.indexOf('[baku_kadar]') !== -1 || nm.indexOf('[baku_sp]') !== -1) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) hitungGCMSPane(pane);
                else hitungGCMS();
            }
        });

        // =========================================================================
        // Auto-Calculator Engine untuk Formulir Penetapan pH (OB-KIM-11)
        // Rata-rata = (pH 1 + pH 2) / 2
        // =========================================================================
        function hitungPH() {
            var ph1Input = document.querySelector('input[name*="[ph_uji_1]"]');
            var ph2Input = document.querySelector('input[name*="[ph_uji_2]"]');
            var phRataInput = document.querySelector('input[name*="[ph_rata_rata]"]');

            if (ph1Input && ph2Input && phRataInput) {
                var p1 = parseFloat(ph1Input.value);
                var p2 = parseFloat(ph2Input.value);
                if (!isNaN(p1) && !isNaN(p2)) {
                    phRataInput.value = ((p1 + p2) / 2).toFixed(2);
                    var pPh = ph1Input ? ph1Input.closest('.form-tab-pane-uji') : null;
                    if (pPh) evaluasiKesimpulanPane(pPh);
                }
            }
        }

        // Listener pH input
        document.addEventListener('input', function(e) {
            if (e.target && (e.target.name && (e.target.name.indexOf('[ph_uji_1]') !== -1 || e.target.name.indexOf('[ph_uji_2]') !== -1))) {
                hitungPH();
            }
        });

        // =========================================================================
        // Auto-Calculator Engine untuk Formulir Penetapan Bobot Jenis (OB-KIM-12)
        // Bobot Zat = W1 - W0, Bobot Air = W2 - W0, BJ = (W1 - W0) / (W2 - W0)
        // =========================================================================
        function hitungBobotJenis() {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            panes.forEach(function(pane) {
                var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
                var namaTpl = (pane.getAttribute('data-nama-template') || '').toLowerCase();
                var paramTpl = (pane.getAttribute('data-parameter') || '').toLowerCase();
                if (kodeTpl === 'OB-KIM-12' || namaTpl.indexOf('bobot jenis') !== -1 || paramTpl.indexOf('bobot jenis') !== -1 || pane.querySelector('input[name*="[tabel_penimbangan]"]')) {
                    hitungBobotJenisPane(pane);
                }
            });
        }

        function hitungBobotJenisPane(pane) {
            var w = [null, null, null]; // W0, W1, W2

            for (var i = 0; i < 3; i++) {
                var b1Input = pane.querySelector('input[name*="[tabel_penimbangan][' + i + '][bobot_1]"]');
                var b2Input = pane.querySelector('input[name*="[tabel_penimbangan][' + i + '][bobot_2]"]');
                var rataInput = pane.querySelector('input[name*="[tabel_penimbangan][' + i + '][rata_rata]"]');

                if (b1Input) {
                    var v1 = parseNum(b1Input.value);
                    var v2 = (b2Input && b2Input.value.trim() !== '') ? parseNum(b2Input.value) : NaN;

                    // Hitung rata-rata otomatis jika kedua bobot atau salah satunya diisi
                    if (!isNaN(v1) && !isNaN(v2) && (b1Input.value.trim() !== '' && b2Input.value.trim() !== '')) {
                        var mean = (v1 + v2) / 2;
                        if (rataInput && document.activeElement !== rataInput) {
                            rataInput.value = parseFloat(mean.toPrecision(12)).toString();
                        }
                        w[i] = parseNum(rataInput ? rataInput.value : mean);
                    } else if (b1Input.value.trim() !== '' && (!b2Input || b2Input.value.trim() === '')) {
                        if (rataInput && document.activeElement !== rataInput) {
                            rataInput.value = parseFloat(v1.toPrecision(12)).toString();
                        }
                        w[i] = parseNum(rataInput ? rataInput.value : v1);
                    } else if (rataInput && rataInput.value.trim() !== '') {
                        w[i] = parseNum(rataInput.value);
                    }
                } else if (rataInput && rataInput.value.trim() !== '') {
                    w[i] = parseNum(rataInput.value);
                }
            }

            var w0 = w[0];
            var w1 = w[1];
            var w2 = w[2];

            var zatEl = pane.querySelector('input[name*="[bobot_zat_bersih]"]');
            var airEl = pane.querySelector('input[name*="[bobot_air_bersih]"]');
            var bjEl = pane.querySelector('input[name*="[nilai_bobot_jenis]"]');

            if (w0 !== null && w1 !== null) {
                var bZat = w1 - w0;
                if (zatEl) zatEl.value = parseFloat(bZat.toPrecision(12)).toString();
            }

            if (w0 !== null && w2 !== null) {
                var bAir = w2 - w0;
                if (airEl) airEl.value = parseFloat(bAir.toPrecision(12)).toString();
            }

            if (w0 !== null && w1 !== null && w2 !== null) {
                var bZatFinal = w1 - w0;
                var bAirFinal = w2 - w0;
                // Rumus Bobot Jenis (BJ) = (W2 - W0) / (W1 - W0)
                if (bZatFinal > 0 && bjEl) {
                    var bjCalculated = bAirFinal / bZatFinal;
                    bjEl.value = parseFloat(bjCalculated.toPrecision(12)).toString();
                    evaluasiKesimpulanPane(pane);
                }
            }
        }

        // Listener Bobot Jenis input & change secara live real-time
        document.addEventListener('input', function(e) {
            if (e.target && e.target.matches('input[name*="[tabel_penimbangan]"], input[name*="[bobot_zat_bersih]"], input[name*="[bobot_air_bersih]"], input[name*="[nilai_bobot_jenis]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    hitungBobotJenisPane(pane);
                } else {
                    hitungBobotJenis();
                }
            }
        });
        document.addEventListener('change', function(e) {
            if (e.target && e.target.matches('input[name*="[tabel_penimbangan]"]')) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    hitungBobotJenisPane(pane);
                } else {
                    hitungBobotJenis();
                }
            }
        });

                // =========================================================================
        // Auto-Calculator Engine untuk Formulir Mikrobiologi (OB-MIK-01 s/d OB-MIK-06)
        // Replikasi presisi 100% SOP & Template Resmi BPOM
        // =========================================================================

        // --- 1. OB-MIK-01: Uji Angka Lempeng Total (ALT) Sediaan Farmasi ---
        function hitungMikroALT(pane) {
            if (!pane) return;
            var rows = pane.querySelectorAll('tr:has(input[name*="[cawan_a]"])');
            var validRow = null;

            rows.forEach(function(tr) {
                var cA = tr.querySelector('input[name*="[cawan_a]"]');
                var cB = tr.querySelector('input[name*="[cawan_b]"]');
                var cTot = tr.querySelector('input[name*="[total_koloni]"]');
                var cPeng = tr.querySelector('input[name*="[pengenceran]"]');

                if (cA && cB) {
                    var vA = parseFloat(cA.value);
                    var vB = parseFloat(cB.value);
                    if (!isNaN(vA) && !isNaN(vB)) {
                        var tot = vA + vB;
                        if (cTot) cTot.value = tot;
                        if (tot > 0 && !validRow) {
                            validRow = { vA: vA, vB: vB, tot: tot, peng: cPeng ? cPeng.value : '' };
                        }
                    } else if (!isNaN(vA)) {
                        if (cTot) cTot.value = vA;
                        if (!validRow) validRow = { vA: vA, vB: 0, tot: vA, peng: cPeng ? cPeng.value : '' };
                    }
                }
            });

            var rAtas = pane.querySelector('input[name*="[perhitungan_alt_rumus_atas]"]');
            var rBawah = pane.querySelector('input[name*="[perhitungan_alt_rumus_bawah]"]');
            var hAngka = pane.querySelector('input[name*="[hasil_alt_angka]"]');

            if (validRow) {
                var pengStr = validRow.peng || '10^-2';
                var match = pengStr.match(/10\^?-?(\d+)/);
                var exp = match ? parseInt(match[1]) : 2;
                var factor = Math.pow(10, exp);
                var avg = validRow.tot / 2;
                var cfu = avg * factor;

                if (rAtas) rAtas.value = '(' + validRow.vA + ' + ' + validRow.vB + ') x 10^' + exp;
                if (rBawah) rBawah.value = '2';
                if (hAngka) {
                    var sc = cfu.toExponential(1);
                    var parts = sc.split('e+');
                    var formatted = parts.length === 2 ? parts[0].replace('.', ',') + ' x 10^' + parts[1] : cfu;
                    hAngka.value = formatted;
                }
            }
        }

        // --- 2. OB-MIK-02: Uji Angka Kapang Khamir (AKK) Sediaan Farmasi ---
        function hitungMikroAKK(pane) {
            if (!pane) return;
            var rows = pane.querySelectorAll('tr:has(input[name*="[cawan_a]"])');
            var validRow = null;

            rows.forEach(function(tr) {
                var cA = tr.querySelector('input[name*="[cawan_a]"]');
                var cB = tr.querySelector('input[name*="[cawan_b]"]');
                var cTot = tr.querySelector('input[name*="[total_koloni]"]');
                var cPeng = tr.querySelector('input[name*="[pengenceran]"]');

                if (cA && cB) {
                    var vA = parseFloat(cA.value);
                    var vB = parseFloat(cB.value);
                    if (!isNaN(vA) && !isNaN(vB)) {
                        var tot = vA + vB;
                        if (cTot) cTot.value = tot;
                        if (tot > 0 && !validRow) {
                            validRow = { vA: vA, vB: vB, tot: tot, peng: cPeng ? cPeng.value : '' };
                        }
                    } else if (!isNaN(vA)) {
                        if (cTot) cTot.value = vA;
                        if (!validRow) validRow = { vA: vA, vB: 0, tot: vA, peng: cPeng ? cPeng.value : '' };
                    }
                }
            });

            var rAtas = pane.querySelector('input[name*="[perhitungan_akk_rumus_atas]"]');
            var rBawah = pane.querySelector('input[name*="[perhitungan_akk_rumus_bawah]"]');
            var hAngka = pane.querySelector('input[name*="[hasil_akk_angka]"]');

            if (validRow) {
                var pengStr = validRow.peng || '10^-1';
                var match = pengStr.match(/10\^?-?(\d+)/);
                var exp = match ? parseInt(match[1]) : 1;
                var factor = Math.pow(10, exp);
                var avg = validRow.tot / 2;
                var cfu = avg * factor;

                if (rAtas) rAtas.value = '(' + validRow.vA + ' + ' + validRow.vB + ') x 10^' + exp;
                if (rBawah) rBawah.value = '2';
                if (hAngka) {
                    var sc = cfu.toExponential(1);
                    var parts = sc.split('e+');
                    var formatted = parts.length === 2 ? parts[0].replace('.', ',') + ' x 10^' + parts[1] : cfu;
                    hAngka.value = formatted;
                }
            }
        }

        // --- 3. OB-MIK-03: Potensi Antibiotika 5 Dosis ---
        function hitungMikroPotensi(pane) {
            if (!pane) return;
            var calcRsdField = function(sdId, avgId, rsdId, statusId) {
                var sdInp = pane.querySelector('input[name*="[' + sdId + ']"]');
                var avgInp = pane.querySelector('input[name*="[' + avgId + ']"]');
                var rsdInp = pane.querySelector('input[name*="[' + rsdId + ']"]');
                var statSel = pane.querySelector('select[name*="[' + statusId + ']"]');

                if (sdInp && avgInp && rsdInp) {
                    var sd = parseFloat(sdInp.value);
                    var avg = parseFloat(avgInp.value);
                    if (!isNaN(sd) && !isNaN(avg) && avg > 0) {
                        var rsd = (sd / avg) * 100;
                        rsdInp.value = rsd.toFixed(2);
                        if (statSel) {
                            statSel.value = rsd <= 10.0 ? 'Memenuhi' : 'Tidak Memenuhi';
                        }
                    }
                }
            };

            calcRsdField('sd_s1', 'avg_s1', 'rsd_s1_nilai', 'rsd_s1_status');
            calcRsdField('sd_s2', 'avg_s2', 'rsd_s2_nilai', 'rsd_s2_status');
            calcRsdField('sd_s4', 'avg_s4', 'rsd_s4_nilai', 'rsd_s4_status');
            calcRsdField('sd_s5', 'avg_s5', 'rsd_s5_nilai', 'rsd_s5_status');
            calcRsdField('sd_uji', 'avg_uji', 'rsd_uji_nilai', 'rsd_uji_status');

            calcRsdField('sd_tengah_s1', 'avg_tengah_s1', 'rsd_tengah_s1_nilai');
            calcRsdField('sd_tengah_s2', 'avg_tengah_s2', 'rsd_tengah_s2_nilai');
            calcRsdField('sd_tengah_s4', 'avg_tengah_s4', 'rsd_tengah_s4_nilai');
            calcRsdField('sd_tengah_s5', 'avg_tengah_s5', 'rsd_tengah_s5_nilai');
            calcRsdField('sd_tengah_uji', 'avg_tengah_uji', 'rsd_tengah_uji_nilai');

            var rInp = pane.querySelector('input[name*="[kurva_r]"]');
            var r2Inp = pane.querySelector('input[name*="[kurva_r2]"]');
            var pr2Inp = pane.querySelector('input[name*="[kurva_persen_r2]"]');
            var kurvaStat = pane.querySelector('select[name*="[kurva_status]"]');

            var r = parseFloat(rInp ? rInp.value : NaN);
            var r2 = parseFloat(r2Inp ? r2Inp.value : NaN);

            if (!isNaN(r) && isNaN(r2)) {
                r2 = Math.pow(r, 2);
                if (r2Inp) r2Inp.value = r2.toFixed(4);
            }
            if (!isNaN(r2)) {
                var pr2 = r2 * 100;
                if (pr2Inp) pr2Inp.value = pr2.toFixed(2);
                if (kurvaStat) {
                    kurvaStat.value = pr2 >= 95.0 ? 'Memenuhi' : 'Tidak Memenuhi';
                }
            }
        }

        // --- 4. OB-MIK-05: Uji Endotoksin Bakteri Semi Kuantitatif ---
        function hitungMikroEndotoksin(pane) {
            if (!pane) return;
            var potCse = parseFloat((pane.querySelector('input[name*="[potensi_cse]"]') || {}).value);
            var lam = parseFloat((pane.querySelector('input[name*="[kepekaan_lambda]"]') || {}).value);
            var konvCse = pane.querySelector('input[name*="[konversi_potensi_cse]"]');

            if (!isNaN(potCse) && !isNaN(lam) && lam > 0 && konvCse) {
                konvCse.value = (potCse / lam).toFixed(2) + ' λ';
            }

            var batas = parseFloat((pane.querySelector('input[name*="[batas_endotoksin]"]') || {}).value);
            var kons = parseFloat((pane.querySelector('input[name*="[konsentrasi_larutan_sampel]"]') || {}).value);
            if (isNaN(kons) || kons <= 0) kons = 1;
            var pmaInp = pane.querySelector('input[name*="[nilai_pma]"]');

            if (!isNaN(batas) && !isNaN(lam) && lam > 0 && pmaInp) {
                var pma = (batas * kons) / lam;
                pmaInp.value = pma.toFixed(2);
            }

            var f1 = parseFloat((pane.querySelector('input[name*="[kadar_endotoksin_f1]"]') || {}).value);
            var f2 = parseFloat((pane.querySelector('input[name*="[kadar_endotoksin_f2]"]') || {}).value);
            var rataInp = pane.querySelector('input[name*="[kadar_endotoksin_rata]"]');
            var euMlInp = pane.querySelector('input[name*="[kadar_endotoksin_eu_ml]"]');
            var konvEInp = pane.querySelector('input[name*="[konversi_e_val]"]');

            var rata = null;
            if (!isNaN(f1) && !isNaN(f2)) {
                rata = (f1 + f2) / 2;
            } else if (!isNaN(f1)) {
                rata = f1;
            }

            if (rata !== null) {
                if (rataInp) rataInp.value = rata.toFixed(4);
                if (euMlInp && !euMlInp.value) euMlInp.value = '< ' + rata.toFixed(4);
                if (konvEInp && !konvEInp.value) konvEInp.value = rata.toFixed(4);
            }

            var eVal = parseFloat((konvEInp ? konvEInp.value : '') || (rataInp ? rataInp.value : ''));
            var potVal = parseFloat((pane.querySelector('input[name*="[konversi_potensi_val]"]') || {}).value);
            var konvHasilInp = pane.querySelector('input[name*="[konversi_hasil_angka]"]');
            var konvKadarInp = pane.querySelector('input[name*="[kadar_endotoksin_konversi]"]');

            if (!isNaN(eVal) && !isNaN(potVal) && potVal > 0) {
                var hasilKonv = (eVal / potVal).toFixed(4);
                if (konvHasilInp) konvHasilInp.value = hasilKonv;
                if (konvKadarInp) konvKadarInp.value = '< ' + hasilKonv;
            }
        }

        // --- 5. OB-MIK-06: Konfirmasi Kepekaan LAL Semi Kuantitatif ---
        function hitungMikroKepekaanLAL(pane) {
            if (!pane) return;
            var lam = parseFloat((pane.querySelector('input[name*="[kepekaan_etiket_lambda]"]') || {}).value);
            var logE = [];

            for (var i = 1; i <= 4; i++) {
                var taInp = pane.querySelector('input[name*="[titik_akhir_' + i + ']"]');
                var leInp = pane.querySelector('input[name*="[log_e_' + i + ']"]');

                if (taInp && (!taInp.value || isNaN(parseFloat(taInp.value))) && !isNaN(lam) && lam > 0) {
                    var r2 = (pane.querySelector('select[name*="[cse_2lambda_' + i + ']"]') || {}).value;
                    var r1 = (pane.querySelector('select[name*="[cse_lambda_' + i + ']"]') || {}).value;
                    var rh = (pane.querySelector('select[name*="[cse_half_lambda_' + i + ']"]') || {}).value;
                    var rq = (pane.querySelector('select[name*="[cse_quarter_lambda_' + i + ']"]') || {}).value;

                    if (rq === '+') taInp.value = (0.25 * lam).toFixed(4);
                    else if (rh === '+') taInp.value = (0.5 * lam).toFixed(4);
                    else if (r1 === '+') taInp.value = (1.0 * lam).toFixed(4);
                    else if (r2 === '+') taInp.value = (2.0 * lam).toFixed(4);
                }

                if (taInp) {
                    var ta = parseFloat(taInp.value);
                    if (!isNaN(ta) && ta > 0) {
                        var eVal = Math.log10(ta);
                        if (leInp) leInp.value = eVal.toFixed(4);
                        logE.push(eVal);
                    }
                }
            }

            var rataEInp = pane.querySelector('input[name*="[rata_rata_e]"]');
            var gmInp = pane.querySelector('input[name*="[nilai_gm]"]');
            var rentangInp = pane.querySelector('input[name*="[rentang_syarat_angka]"]');

            if (logE.length === 4) {
                var sum = logE.reduce(function(a, b) { return a + b; }, 0);
                var avgE = sum / 4;
                var gm = Math.pow(10, avgE);

                if (rataEInp) rataEInp.value = avgE.toFixed(4);
                if (gmInp) gmInp.value = gm.toFixed(4);

                if (!isNaN(lam) && lam > 0 && rentangInp) {
                    var minL = (0.5 * lam).toFixed(4);
                    var maxL = (2.0 * lam).toFixed(4);
                    rentangInp.value = minL + ' ≤ ' + gm.toFixed(4) + ' ≤ ' + maxL;
                }
            }
        }

        // Global Event Listeners untuk Formulir Mikrobiologi
        document.addEventListener('input', function(e) {
            var pane = e.target.closest('.form-tab-pane-uji');
            if (!pane) return;
            var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
            var targetName = e.target.name || '';

            if (kodeTpl === 'OB-MIK-01' || targetName.indexOf('[perhitungan_alt') !== -1 || targetName.indexOf('[cawan_') !== -1) {
                hitungMikroALT(pane);
            }
            if (kodeTpl === 'OB-MIK-02' || targetName.indexOf('[perhitungan_akk') !== -1 || targetName.indexOf('[cawan_') !== -1) {
                hitungMikroAKK(pane);
            }
            if (kodeTpl === 'OB-MIK-03' || targetName.indexOf('[rsd_') !== -1 || targetName.indexOf('[kurva_') !== -1 || targetName.indexOf('[sd_') !== -1 || targetName.indexOf('[avg_') !== -1) {
                hitungMikroPotensi(pane);
            }
            if (kodeTpl === 'OB-MIK-05' || targetName.indexOf('[kadar_endotoksin') !== -1 || targetName.indexOf('[konversi_') !== -1 || targetName.indexOf('[batas_endotoksin]') !== -1 || targetName.indexOf('[potensi_cse]') !== -1) {
                hitungMikroEndotoksin(pane);
            }
            if (kodeTpl === 'OB-MIK-06' || targetName.indexOf('[titik_akhir') !== -1 || targetName.indexOf('[kepekaan_etiket') !== -1) {
                hitungMikroKepekaanLAL(pane);
            }
        });

        document.addEventListener('change', function(e) {
            var pane = e.target.closest('.form-tab-pane-uji');
            if (!pane) return;
            var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
            var targetName = e.target.name || '';

            if (kodeTpl === 'OB-MIK-06' || targetName.indexOf('[cse_') !== -1) {
                hitungMikroKepekaanLAL(pane);
            }
            if (kodeTpl === 'OB-MIK-05') {
                hitungMikroEndotoksin(pane);
            }
            if (kodeTpl === 'OB-MIK-03') {
                hitungMikroPotensi(pane);
            }
        });

        // Inisialisasi awal saat halaman dimuat
        document.querySelectorAll('.form-tab-pane-uji').forEach(function(pane) {
            var kodeTpl = (pane.getAttribute('data-kode-template') || '').toUpperCase();
            if (kodeTpl === 'OB-MIK-01') hitungMikroALT(pane);
            if (kodeTpl === 'OB-MIK-02') hitungMikroAKK(pane);
            if (kodeTpl === 'OB-MIK-03') hitungMikroPotensi(pane);
            if (kodeTpl === 'OB-MIK-05') hitungMikroEndotoksin(pane);
            if (kodeTpl === 'OB-MIK-06') hitungMikroKepekaanLAL(pane);
        });

        // =========================================================================
        // Auto-Calculator Engine untuk Tabel Pengamatan Koloni (ALT & AKK)
        // Menghitung Total Koloni = 1 ml (A) + 1 ml (B)
        // Dan Rata-rata Spike Mikroba (A + B) / 2
        // =========================================================================
        function hitungRumusAKK(pane) {
            if (!pane) return;
            // Pastikan ini formulir AKK (OB-MIK-02)
            var pembilangInput = pane.querySelector('input[name*="[perhitungan_akk_rumus_atas]"]');
            var penyebutInput  = pane.querySelector('input[name*="[perhitungan_akk_rumus_bawah]"]');
            var hasilInput     = pane.querySelector('input[name*="[hasil_akk_angka]"]');

            if (!pembilangInput) return; // Bukan form AKK

            // Cari semua baris tabel koloni pada pane ini
            var rows = pane.querySelectorAll('table tbody tr');
            var selectedDilution = null;
            var selectedA = null;
            var selectedB = null;
            var selectedFactor = null;

            // Aturan AKK: cari baris pengenceran di mana nilai per cawannya (A dan B) masing-masing < 50
            // Urut dari 10^-1, 10^-2, 10^-3, dst.
            rows.forEach(function(row) {
                if (selectedDilution !== null) return; // sudah ketemu baris yang memenuhi syarat

                var pengenceranInput = row.querySelector('input[name*="[pengenceran]"]');
                var inputA = row.querySelector('input[name*="[cawan_a]"]');
                var inputB = row.querySelector('input[name*="[cawan_b]"]');

                if (pengenceranInput && inputA && inputB) {
                    var pengenceranStr = pengenceranInput.value.trim();
                    var valAStr = inputA.value.trim().replace(',', '.');
                    var valBStr = inputB.value.trim().replace(',', '.');

                    if (valAStr !== '' && valBStr !== '') {
                        var numA = parseFloat(valAStr);
                        var numB = parseFloat(valBStr);

                        if (!isNaN(numA) && !isNaN(numB)) {
                            // Cek syarat AKK: masing-masing nilai A < 50 dan B < 50
                            if (numA < 50 && numB < 50) {
                                selectedA = numA;
                                selectedB = numB;
                                selectedDilution = pengenceranStr;

                                // Cari faktor eksponen pengenceran, misal 10^-1 -> 10^1, 10^-2 -> 10^2
                                var matchExp = pengenceranStr.match(/10\^[-–]?(\d+)/);
                                if (matchExp) {
                                    selectedFactor = matchExp[1]; // misal '1', '2', '3'
                                } else {
                                    selectedFactor = '1';
                                }
                            }
                        }
                    }
                }
            });

            if (selectedDilution !== null && selectedA !== null && selectedB !== null) {
                // Susun Rumus Pembilang: (A+B) x 10^n
                var strPembilang = '(' + selectedA + '+' + selectedB + ') x 10^' + selectedFactor;
                pembilangInput.value = strPembilang;

                if (penyebutInput && (!penyebutInput.value || penyebutInput.value === '')) {
                    penyebutInput.value = '2';
                }

                // Hitung Hasil AKK: nilai total koloni sebenarnya = rata * 10^factor
                var rata = (selectedA + selectedB) / 2;
                var totalAktual = rata * Math.pow(10, parseInt(selectedFactor, 10));
                
                // Format selalu dinormalisasi ke pangkat 10^2: nilai / 100
                var nilaiBasis102 = totalAktual / 100;
                
                // Rapikan tampilan desimal (maksimal 2 angka di belakang koma tanpa trailing zero berlebih)
                var rounded102 = Math.round(nilaiBasis102 * 100) / 100;
                var strHasil102 = String(rounded102).replace('.', ',');
                
                var strHasil = strHasil102 + ' x 10^2';
                if (hasilInput) {
                    hasilInput.value = strHasil;
                    hasilInput.dispatchEvent(new Event('change', { bubbles: true }));
                }

                pembilangInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        function hitungBarisKoloni(tr) {
            if (!tr) return;
            var inputA = tr.querySelector('input[name*="[cawan_a]"]');
            var inputB = tr.querySelector('input[name*="[cawan_b]"]');
            var inputTotal = tr.querySelector('input[name*="[total_koloni]"]');

            if (inputA && inputB && inputTotal) {
                var valA = inputA.value.trim();
                var valB = inputB.value.trim();

                if (valA !== '' && valB !== '') {
                    var numA = parseFloat(valA.replace(',', '.'));
                    var numB = parseFloat(valB.replace(',', '.'));

                    if (!isNaN(numA) && !isNaN(numB)) {
                        inputTotal.value = (numA + numB);
                        // Trigger input event pada inputTotal agar terdeteksi autosave
                        inputTotal.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                } else if (valA !== '' && valB === '') {
                    var numA = parseFloat(valA.replace(',', '.'));
                    if (!isNaN(numA)) {
                        inputTotal.value = numA;
                    }
                } else if (valA === '' && valB !== '') {
                    var numB = parseFloat(valB.replace(',', '.'));
                    if (!isNaN(numB)) {
                        inputTotal.value = numB;
                    }
                }
            }
        }

        // Auto hitung rata-rata spike mikroba kesesuaian metode (Candida, Aspergillus, dll)
        function hitungSpikeRata(inputElem) {
            var name = inputElem.name || '';
            var pane = inputElem.closest('.form-tab-pane-uji') || document;
            
            // Cek apakah Candida
            if (name.indexOf('[spike_candida_a]') !== -1 || name.indexOf('[spike_candida_b]') !== -1) {
                var a = pane.querySelector('input[name*="[spike_candida_a]"]');
                var b = pane.querySelector('input[name*="[spike_candida_b]"]');
                var r = pane.querySelector('input[name*="[spike_candida_rata]"]');
                if (a && b && r) {
                    var na = parseFloat(a.value.replace(',', '.'));
                    var nb = parseFloat(b.value.replace(',', '.'));
                    if (!isNaN(na) && !isNaN(nb)) r.value = ((na + nb) / 2);
                }
            }
            // Cek apakah Aspergillus
            if (name.indexOf('[spike_aspergillus_a]') !== -1 || name.indexOf('[spike_aspergillus_b]') !== -1) {
                var a = pane.querySelector('input[name*="[spike_aspergillus_a]"]');
                var b = pane.querySelector('input[name*="[spike_aspergillus_b]"]');
                var r = pane.querySelector('input[name*="[spike_aspergillus_rata]"]');
                if (a && b && r) {
                    var na = parseFloat(a.value.replace(',', '.'));
                    var nb = parseFloat(b.value.replace(',', '.'));
                    if (!isNaN(na) && !isNaN(nb)) r.value = ((na + nb) / 2);
                }
            }
            // Cek ALT: S. aureus
            if (name.indexOf('[spike_saureus_a]') !== -1 || name.indexOf('[spike_saureus_b]') !== -1) {
                var a = pane.querySelector('input[name*="[spike_saureus_a]"]');
                var b = pane.querySelector('input[name*="[spike_saureus_b]"]');
                var r = pane.querySelector('input[name*="[spike_saureus_rata]"]');
                if (a && b && r) {
                    var na = parseFloat(a.value.replace(',', '.'));
                    var nb = parseFloat(b.value.replace(',', '.'));
                    if (!isNaN(na) && !isNaN(nb)) r.value = ((na + nb) / 2);
                }
            }
            // Cek ALT: P. aeruginosa
            if (name.indexOf('[spike_paeruginosa_a]') !== -1 || name.indexOf('[spike_paeruginosa_b]') !== -1) {
                var a = pane.querySelector('input[name*="[spike_paeruginosa_a]"]');
                var b = pane.querySelector('input[name*="[spike_paeruginosa_b]"]');
                var r = pane.querySelector('input[name*="[spike_paeruginosa_rata]"]');
                if (a && b && r) {
                    var na = parseFloat(a.value.replace(',', '.'));
                    var nb = parseFloat(b.value.replace(',', '.'));
                    if (!isNaN(na) && !isNaN(nb)) r.value = ((na + nb) / 2);
                }
            }
            // Cek ALT: E. coli
            if (name.indexOf('[spike_ecoli_a]') !== -1 || name.indexOf('[spike_ecoli_b]') !== -1) {
                var a = pane.querySelector('input[name*="[spike_ecoli_a]"]');
                var b = pane.querySelector('input[name*="[spike_ecoli_b]"]');
                var r = pane.querySelector('input[name*="[spike_ecoli_rata]"]');
                if (a && b && r) {
                    var na = parseFloat(a.value.replace(',', '.'));
                    var nb = parseFloat(b.value.replace(',', '.'));
                    if (!isNaN(na) && !isNaN(nb)) r.value = ((na + nb) / 2);
                }
            }
        }

        // Listener otomatis untuk input tabel koloni dan spike
        document.addEventListener('input', function(e) {
            if (!e.target || !e.target.name) return;
            var name = e.target.name;
            if (name.indexOf('[cawan_a]') !== -1 || name.indexOf('[cawan_b]') !== -1) {
                var tr = e.target.closest('tr');
                if (tr) {
                    hitungBarisKoloni(tr);
                    var pane = tr.closest('.form-tab-pane-uji') || document;
                    hitungRumusAKK(pane);
                }
            }
            if (name.indexOf('[spike_') !== -1) {
                hitungSpikeRata(e.target);
            }
        });

        // =========================================================================
        // FITUR SIMPAN SEMENTARA (DRAFT) & AUTO-SAVE PROGRES PENGUJIAN
        // Menjaga data tidak hilang saat gangguan sinyal, timeout, atau jeda kerja
        // =========================================================================
        var formProses = document.getElementById('formProsesSesi');
        var btnSimpanSementara = document.getElementById('btnSimpanSementara');
        var btnDraftText = document.getElementById('btnDraftText');
        var inputAksiSimpan = document.getElementById('inputAksiSimpan');
        var headerDraftIndicator = document.getElementById('headerDraftIndicator');
        var headerDraftText = document.getElementById('headerDraftText');
        var autoSaveTimer = null;
        var isSavingDraft = false;

        function updateDraftIndicator(status, message) {
            if (!headerDraftIndicator) return;
            headerDraftIndicator.classList.remove('saving', 'saved');
            if (status === 'saving') {
                headerDraftIndicator.classList.add('saving');
                headerDraftIndicator.innerHTML = '<span class="spinner-border spinner-border-sm text-primary" style="width:0.75rem;height:0.75rem;"></span> Menyimpan draft...';
            } else if (status === 'saved') {
                headerDraftIndicator.classList.add('saved');
                headerDraftIndicator.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i> ' + (message || 'Tersimpan sementara');
            } else if (status === 'error') {
                headerDraftIndicator.innerHTML = '<i class="bi bi-exclamation-triangle text-danger"></i> Gagal simpan draft';
            }
        }

        function lakukanSimpanSementara(isAutoSave) {
            if (isSavingDraft || !formProses) return;
            isSavingDraft = true;

            if (btnSimpanSementara && !isAutoSave) {
                btnSimpanSementara.disabled = true;
                btnDraftText.innerHTML = '<span class="spinner-border spinner-border-sm me-1" style="width:0.8rem;height:0.8rem;"></span> Menyimpan...';
            }
            updateDraftIndicator('saving');

            function getCookie(name) {
                var value = "; " + document.cookie;
                var parts = value.split("; " + name + "=");
                if (parts.length === 2) return parts.pop().split(";").shift();
                return null;
            }

            var csrfCookieName = '<?php echo $this->config->item("csrf_cookie_name"); ?>';
            var currentCsrf = getCookie(csrfCookieName);
            var csrfInput = document.getElementById('limskuCsrfToken');
            if (currentCsrf && csrfInput) {
                csrfInput.value = currentCsrf;
            }

            var formData = new FormData(formProses);
            formData.set('aksi_simpan', 'draft');
            if (currentCsrf) {
                formData.set('<?php echo $this->security->get_csrf_token_name(); ?>', currentCsrf);
            }

            fetch(formProses.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(function(res) {
                if (!res.ok && res.status === 403) {
                    throw new Error('CSRF_ERROR');
                }
                return res.json().catch(function() {
                    return { status: res.ok ? 'success' : 'error' };
                });
            })
            .then(function(data) {
                isSavingDraft = false;
                if (btnSimpanSementara && !isAutoSave) {
                    btnSimpanSementara.disabled = false;
                    btnDraftText.innerHTML = 'Simpan Sementara (Draft)';
                }

                if (data.csrf_hash && csrfInput) {
                    csrfInput.value = data.csrf_hash;
                }

                if (data.status === 'success') {
                    var waktuStr = data.waktu ? ('Tersimpan (' + data.waktu.split(' ')[1] + ' WIB)') : 'Tersimpan sementara';
                    updateDraftIndicator('saved', waktuStr);
                    if (data.lampiran_files && typeof data.lampiran_files === 'object') {
                        Object.keys(data.lampiran_files).forEach(function(fid) {
                            var hid = formProses.querySelector('input[type="hidden"][name="forms[' + fid + '][hasil][lampiran_alat]"]');
                            if (hid) hid.value = data.lampiran_files[fid];
                        });
                    }
                    if (!isAutoSave) {
                        alert('Progres seluruh form pengujian berhasil disimpan sementara.\nData Anda aman dan dapat dilanjutkan kembali kapan saja di menu Antrean Pengujian.');
                    }
                } else {
                    updateDraftIndicator('error');
                    if (!isAutoSave) {
                        alert('Gagal menyimpan sementara: ' + (data.message || 'Terjadi kesalahan sistem.'));
                    }
                }
            })
            .catch(function(err) {
                isSavingDraft = false;
                if (btnSimpanSementara && !isAutoSave) {
                    btnSimpanSementara.disabled = false;
                    btnDraftText.innerHTML = 'Simpan Sementara (Draft)';
                }
                updateDraftIndicator('error');
                if (!isAutoSave) {
                    if (err.message === 'CSRF_ERROR') {
                        alert('Sesi keamanan CSRF kedaluwarsa. Halaman akan dimuat ulang untuk memperbarui token keamanan.');
                        location.reload();
                    } else {
                        alert('Gagal menyimpan sementara. Periksa koneksi internet Anda atau coba beberapa saat lagi.');
                    }
                }
            });
        }

        if (btnSimpanSementara) {
            btnSimpanSementara.addEventListener('click', function(e) {
                e.preventDefault();
                lakukanSimpanSementara(false);
            });
        }

        // Auto-save debounced saat penguji mengetik input form (setelah 2.5 detik idle)
        formProses.addEventListener('input', function(e) {
            if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT')) {
                if (headerDraftText) {
                    headerDraftText.textContent = 'Ada perubahan belum disimpan...';
                    if (headerDraftIndicator) headerDraftIndicator.classList.remove('saved');
                }
                clearTimeout(autoSaveTimer);
                autoSaveTimer = setTimeout(function() {
                    lakukanSimpanSementara(true);
                }, 2500);
            }
        });

        // Trigger change pada instrumen alat / reagen juga memicu auto-save
        formProses.addEventListener('change', function(e) {
            if (e.target && (e.target.tagName === 'SELECT')) {
                clearTimeout(autoSaveTimer);
                autoSaveTimer = setTimeout(function() {
                    lakukanSimpanSementara(true);
                }, 1500);
            }
        });

        // Listener ketika analis langsung mengganti Form LCP pada kartu parameter
        document.querySelectorAll('.select-ganti-lcp-direct').forEach(function(selectEl) {
            selectEl.addEventListener('change', function() {
                var newTplText = selectEl.options[selectEl.selectedIndex].text;
                if (confirm('Anda memilih untuk mengganti Form LCP parameter ini ke "' + newTplText + '".\nSistem akan menyimpan sementara progres inputan Anda saat ini dan memuat formulir LCP yang baru. Lanjutkan?')) {
                    // Simpan draft terlebih dahulu, lalu reload form untuk memuat skema template yang baru
                    updateDraftIndicator('saving');
                    var formData = new FormData(formProses);
                    formData.set('aksi_simpan', 'draft');

                    fetch(formProses.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData
                    })
                    .then(function() {
                        location.reload();
                    })
                    .catch(function() {
                        // Fallback submit form draft biasa
                        inputAksiSimpan.value = 'draft';
                        formProses.submit();
                    });
                } else {
                    location.reload();
                }
            });
        });

        // =========================================================================
        // EXCEL-LIKE KEYBOARD NAVIGATION & VALUE STEPPING PADA TABEL PENGUJIAN
        // Memungkinkan analis navigasi Panah Atas/Bawah/Kiri/Kanan & Enter
        // serta Shift+Panah Atas/Bawah untuk menaikkan/menurunkan angka secara cepat
        // =========================================================================
        function initExcelTableNavigation() {
            document.addEventListener('keydown', function(e) {
                var input = e.target;
                if (!input || input.tagName !== 'INPUT') return;

                // Hanya berlaku untuk input yang berada di dalam tabel (subtabel LCP)
                var cell = input.closest('td, th');
                var row = input.closest('tr');
                var table = input.closest('table');
                if (!cell || !row || !table) return;

                var key = e.key;
                var isArrowUp = (key === 'ArrowUp');
                var isArrowDown = (key === 'ArrowDown');
                var isArrowLeft = (key === 'ArrowLeft');
                var isArrowRight = (key === 'ArrowRight');
                var isEnter = (key === 'Enter');

                if (!isArrowUp && !isArrowDown && !isArrowLeft && !isArrowRight && !isEnter) {
                    return;
                }

                // 1. FITUR MENAIKKAN / MENURUNKAN NILAI ANGKA (Jika menekan Shift + Panah Atas/Bawah, ATAU input bertipe number)
                var isNumericInput = input.type === 'number' || (!isNaN(parseFloat(input.value)) && isFinite(input.value)) || input.name.indexOf('[bobot') !== -1 || input.name.indexOf('[kadar') !== -1 || input.name.indexOf('[hasil') !== -1 || input.name.indexOf('[area') !== -1 || input.name.indexOf('[netto') !== -1 || input.name.indexOf('[bruto') !== -1;

                if (e.shiftKey && (isArrowUp || isArrowDown) && isNumericInput) {
                    e.preventDefault();
                    var curVal = parseFloat(input.value.replace(',', '.')) || 0;
                    var step = input.step ? parseFloat(input.step) : 1;
                    if (input.value.indexOf('.') !== -1) {
                        var decimals = input.value.split('.')[1].length;
                        step = Math.pow(10, -decimals);
                    }
                    var newVal = isArrowUp ? (curVal + step) : (curVal - step);
                    if (input.min && newVal < parseFloat(input.min)) newVal = parseFloat(input.min);
                    if (input.max && newVal > parseFloat(input.max)) newVal = parseFloat(input.max);
                    
                    var decCount = (step.toString().split('.')[1] || '').length;
                    input.value = newVal.toFixed(decCount > 0 ? decCount : 0);
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    return;
                }

                // 2. NAVIGASI EXCEL DENGAN PANAH KEYBOARD (Atas, Bawah, Kiri, Kanan, Enter)
                // Cek posisi kursor untuk Kiri / Kanan agar tidak mengganggu pengeditan teks di tengah string
                var atStart = (input.selectionStart === 0 && input.selectionEnd === 0);
                var atEnd = (input.selectionStart === input.value.length && input.selectionEnd === input.value.length);

                if (isArrowLeft && !atStart && input.type !== 'number') return;
                if (isArrowRight && !atEnd && input.type !== 'number') return;

                var allInputsInTable = Array.from(table.querySelectorAll('input:not([type="hidden"]):not([disabled]):not([readonly])'));
                var curIndex = allInputsInTable.indexOf(input);
                if (curIndex === -1) return;

                // Cari baris dan kolom sel saat ini
                var allRows = Array.from(table.querySelectorAll('tbody tr'));
                var rowIndex = allRows.indexOf(row);
                var cellsInRow = Array.from(row.querySelectorAll('td'));
                var colIndex = cellsInRow.indexOf(cell);

                var targetInput = null;

                if (isArrowDown || isEnter) {
                    e.preventDefault();
                    // Pindah ke baris persis di bawahnya pada kolom yang sama (Excel style)
                    if (rowIndex !== -1 && rowIndex + 1 < allRows.length) {
                        var nextRow = allRows[rowIndex + 1];
                        var nextCells = Array.from(nextRow.querySelectorAll('td'));
                        if (nextCells[colIndex]) {
                // Pre-fill search box jika input saat ini sudah ada isian teksnya
                var curInput = document.getElementById('f_' + currentTargetFormId + '_' + currentTargetFieldId);
                if (curInput && curInput.value.trim() !== '') {
                    // Ambil kata pertama untuk search
                    var firstWord = curInput.value.trim().split(' ')[0];
                    if (inputCariModalBaku) inputCariModalBaku.value = firstWord;
                } else {
                    if (inputCariModalBaku) inputCariModalBaku.value = '';
                }
                filterBakuModal();
                bsModalBaku.show();
                setTimeout(function() {
                    if (inputCariModalBaku) inputCariModalBaku.focus();
                }, 350);
            }
        });

        // Live filter pencarian di dalam modal baku
        function filterBakuModal() {
            if (!inputCariModalBaku || !tbodyModalBaku) return;
            var q = inputCariModalBaku.value.toLowerCase().trim();
            var rows = tbodyModalBaku.querySelectorAll('.item-baris-baku');
            var emptyNotice = document.getElementById('emptyNoticeBaku');
            var visibleCount = 0;
            rows.forEach(function(row) {
                var searchData = row.getAttribute('data-search') || '';
                if (q === '' || searchData.indexOf(q) !== -1) {
                    row.classList.remove('d-none');
                    visibleCount++;
                } else {
                    row.classList.add('d-none');
                }
            });
            if (emptyNotice) {
                if (visibleCount === 0 && rows.length > 0) {
                    emptyNotice.classList.remove('d-none');
                } else {
                    emptyNotice.classList.add('d-none');
                }
            }
            if (modalBakuCounter) {
                modalBakuCounter.textContent = 'Menampilkan ' + visibleCount + ' dari ' + rows.length + ' data baku pembanding';
            }
        }

        if (inputCariModalBaku) {
            inputCariModalBaku.addEventListener('input', filterBakuModal);
        }
        if (btnResetSearchBaku) {
            btnResetSearchBaku.addEventListener('click', function() {
                if (inputCariModalBaku) {
                    inputCariModalBaku.value = '';
                    filterBakuModal();
                    inputCariModalBaku.focus();
                }
            });
        }

        // Terapkan pilihan baku ke formulir pengujian aktif
        document.addEventListener('click', function(e) {
            var btnPilih = e.target.closest('.btn-pilih-baku-item');
            if (!btnPilih) return;

            var card = btnPilih.closest('.item-baris-baku');
            if (!card || !currentTargetFormId) return;

            var bNama = card.getAttribute('data-nama') || '';
            var bKontrol = card.getAttribute('data-kontrol') || '';
            var bKadar = card.getAttribute('data-kadar') || '';
            var bAir = card.getAttribute('data-air') || '';

            terapkanDataBakuKeForm(currentTargetFormId, bNama, bKontrol, bKadar, bAir);

            if (bsModalBaku) {
                bsModalBaku.hide();
            }
        });

        // Listener jika analis mengetik langsung atau memilih via native datalist
        document.addEventListener('change', function(e) {
            var input = e.target;
            if (input && input.classList.contains('input-baku-field')) {
                var fId = input.getAttribute('data-form-id');
                var val = input.value.trim();
                if (!fId || val === '') return;

                // Cari kecocokan di datalist atau row modal
                var matchedRow = null;
                var rows = tbodyModalBaku ? tbodyModalBaku.querySelectorAll('.item-baris-baku') : [];
                for (var i = 0; i < rows.length; i++) {
                    var r = rows[i];
                    var rNama = r.getAttribute('data-nama') || '';
                    var rKontrol = r.getAttribute('data-kontrol') || '';
                    var combo1 = (rNama + ' No. Kontrol: ' + rKontrol).trim().toLowerCase();
                    var combo2 = (rNama + ' [No: ' + rKontrol + ']').trim().toLowerCase();
                    var vLow = val.toLowerCase();
                    if (vLow === combo1 || vLow === combo2 || (rKontrol && vLow.indexOf(rKontrol.toLowerCase()) !== -1)) {
                        matchedRow = r;
                        break;
                    }
                }

                if (matchedRow) {
                    var bNama = matchedRow.getAttribute('data-nama') || '';
                    var bKontrol = matchedRow.getAttribute('data-kontrol') || '';
                    var bKadar = matchedRow.getAttribute('data-kadar') || '';
                    var bAir = matchedRow.getAttribute('data-air') || '';
                    terapkanDataBakuKeForm(fId, bNama, bKontrol, bKadar, bAir);
                }
            }
        });

        // Fungsi pusat mengisi otomatis data baku ke form terkait
        function terapkanDataBakuKeForm(formId, nama, noKontrol, kadarBaku, kadarAir) {
            var pane = document.getElementById('tab-pane-' + formId);
            if (!pane) return;

            // 1. Set field Nama & No Kontrol Baku
            var formatLengkap = nama + (noKontrol ? ' No. Kontrol: ' + noKontrol : '');

            // Target input utama yang memanggil
            var inputUtama = pane.querySelector('#f_' + formId + '_' + currentTargetFieldId);
            if (inputUtama) {
                if (currentTargetFieldId === 'baku_no_kontrol' || currentTargetFieldId === 'no_kontrol_baku') {
                    inputUtama.value = noKontrol;
                } else if (currentTargetFieldId === 'baku_nama' || currentTargetFieldId === 'nama_baku') {
                    inputUtama.value = nama;
                } else {
                    inputUtama.value = formatLengkap;
                }
                inputUtama.dispatchEvent(new Event('input', { bubbles: true }));
                inputUtama.dispatchEvent(new Event('change', { bubbles: true }));
            }

            // Field pendukung lainnya jika ada di form yang sama:
            // a. Field Nama Baku terpisah
            var inputNama = pane.querySelector('input[name*="[baku_nama]"], input[name*="[nama_baku]"]');
            if (inputNama && inputNama !== inputUtama) {
                inputNama.value = nama;
                inputNama.dispatchEvent(new Event('input', { bubbles: true }));
            }

            // b. Field No Kontrol terpisah
            var inputKontrol = pane.querySelector('input[name*="[baku_no_kontrol]"], input[name*="[no_kontrol_baku]"], input[name*="[no_kontrol]"]');
            if (inputKontrol && inputKontrol !== inputUtama) {
                inputKontrol.value = noKontrol;
                inputKontrol.dispatchEvent(new Event('input', { bubbles: true }));
            }

            // c. Field Gabungan (baku_pembanding)
            var inputGabung = pane.querySelector('input[name*="[baku_pembanding]"]');
            if (inputGabung && inputGabung !== inputUtama) {
                inputGabung.value = formatLengkap;
                inputGabung.dispatchEvent(new Event('input', { bubbles: true }));
            }

            // 2. Set Kadar Baku (%)
            if (kadarBaku !== '' && kadarBaku !== null && !isNaN(parseFloat(kadarBaku))) {
                var inputKb = pane.querySelector('input[name*="[kadar_baku]"], input[name*="[kadar_baku_persen]"], input[name*="[kemurnian_baku]"], input[name*="[baku_kadar]"]');
                if (inputKb) {
                    inputKb.value = parseFloat(kadarBaku);
                    inputKb.dispatchEvent(new Event('input', { bubbles: true }));
                    inputKb.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            // 3. Set Kadar Air / Susut Pengeringan (%)
            if (kadarAir !== '' && kadarAir !== null && !isNaN(parseFloat(kadarAir))) {
                var inputAir = pane.querySelector('input[name*="[susut_pengeringan]"], input[name*="[kadar_air]"], input[name*="[baku_sp]"], input[name*="[baku_susut_pengeringan]"]');
                if (inputAir) {
                    inputAir.value = parseFloat(kadarAir);
                    inputAir.dispatchEvent(new Event('input', { bubbles: true }));
                    inputAir.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            // 4. Trigger mesin kalkulator otomatis jika ada di form ini (Disolusi OB-KIM-06, Spektro OB-KIM-05, dll)
            if (typeof hitungDisolusi === 'function') hitungDisolusi();
            if (typeof hitungSpektrofotometri === 'function') hitungSpektrofotometri();
        }

        // Inisialisasi awal visibilitas tahap opsional & UI multi-metode kadar
        document.querySelectorAll('.form-tab-pane-uji').forEach(function(pane) {
            updateTahapVisibility(pane);
            if (typeof updateMetodeKadarUI === 'function') updateMetodeKadarUI(pane);
        });

        // Pertahankan nilai konsentrasi yang sebelumnya diedit manual & sinkronkan merge baris teks Identifikasi KCKT sebelum kalkulasi awal
        document.querySelectorAll('.form-tab-pane-uji input[name*="[tabel_hplc]"][name*="[rumus_faktor_pengenceran]"]').forEach(function(rfpEl) {
            var tr = rfpEl.closest('tr');
            if (!tr) return;
            var fpEl = tr.querySelector('input[name*="[faktor_pengenceran]"]');
            if (fpEl && rfpEl.value.trim() !== '') {
                var evaluated = evalFPFormulaStrict(rfpEl.value);
                if (evaluated !== null) {
                    fpEl.value = evaluated.toString();
                }
            }
        });
        document.querySelectorAll('.form-tab-pane-uji input[name*="[tabel_hplc]"][name*="[konsentrasi]"]').forEach(function(cEl) {
            var tr = cEl.closest('tr');
            if (!tr) return;
            syncHPLCBobotMergeRow(tr);
            var cValStr = cEl.value.trim();
            if (cValStr !== '') {
                var bBersihEl = tr.querySelector('input[name*="[bobot_bersih]"]');
                var fpEl = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                var bVal = parseNum(bBersihEl ? bBersihEl.value : 0);
                var fpVal = parseNum(fpEl ? fpEl.value : 0);
                if (bVal > 0 && fpVal > 0) {
                    var bMg = (bVal < 2.0) ? (bVal * 1000) : bVal;
                    var autoC = bMg / fpVal;
                    if (Math.abs(parseNum(cValStr) - autoC) > 1e-6) {
                        cEl.dataset.manualEdited = "true";
                    }
                } else {
                    cEl.dataset.manualEdited = "true";
                }
            }
        });

        // Pertahankan nilai konsentrasi / kadar_ug_ml yang sebelumnya diedit manual pada GC-MS sebelum kalkulasi awal
        document.querySelectorAll('.form-tab-pane-uji input[name*="[tabel_gcms]"][name*="[konsentrasi]"]').forEach(function(cEl) {
            var tr = cEl.closest('tr');
            if (!tr) return;
            syncGCMSBobotMergeRow(tr);
            var cValStr = cEl.value.trim();
            if (cValStr !== '') {
                var bEl = tr.querySelector('input[name*="[bobot_bersih]"]');
                var fpEl = tr.querySelector('input[name*="[faktor_pengenceran]"]');
                var bVal = parseNum(bEl ? bEl.value : 0);
                var fpVal = parseNum(fpEl ? fpEl.value : 0);
                if (bVal > 0 && fpVal > 0) {
                    var bMg = (bVal < 2.0) ? (bVal * 1000) : bVal;
                    if (Math.abs(parseNum(cValStr) - (bMg / fpVal)) > 1e-5) {
                        cEl.dataset.manualEdited = "true";
                    }
                } else {
                    cEl.dataset.manualEdited = "true";
                }
            }
        });

        // Inisialisasi awal kalkulator otomatis & evaluasi kesimpulan
        if (typeof hitungDisolusi === 'function') hitungDisolusi();
        if (typeof hitungSpektrofotometri === 'function') hitungSpektrofotometri();
        if (typeof hitungHPLC === 'function') hitungHPLC();
        if (typeof hitungBobotJenis === 'function') hitungBobotJenis();
        if (typeof hitungGCMS === 'function') hitungGCMS();

        document.querySelectorAll('.form-tab-pane-uji').forEach(function(pane) {
            evaluasiKesimpulanPane(pane);
        });

        // Event listener delegasi input & change untuk memicu evaluasi kesimpulan otomatis secara real-time
        if (formProses) {
            formProses.addEventListener('input', function(e) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    clearTimeout(pane._evalTimer);
                    pane._evalTimer = setTimeout(function() {
                        evaluasiKesimpulanPane(pane);
                    }, 300);
                }
            });

            formProses.addEventListener('change', function(e) {
                var pane = e.target.closest('.form-tab-pane-uji');
                if (pane) {
                    if (e.target && e.target.classList.contains('select-tahap-trigger')) {
                        updateTahapVisibility(pane);
                        if (typeof hitungDisolusiPane === 'function') hitungDisolusiPane(pane);
                        if (typeof hitungKeragamanBobot === 'function') hitungKeragamanBobot();
                    }
                    evaluasiKesimpulanPane(pane);
                }
            });
        }

        // Peringatkan penguji sebelum menutup tab jika masih ada perubahan belum tersimpan
        window.addEventListener('beforeunload', function(e) {
            if (isSavingDraft) {
                e.preventDefault();
                e.returnValue = 'Data pengujian sedang disimpan sementara, mohon tunggu beberapa detik.';
            }
        });
    });

    function konfirmasiKirimVerifikasi() {
        var formProsesMain = document.getElementById('formProsesSesi');
        if (formProsesMain && typeof window.validasiFieldWajibLIMSKU === 'function' && !window.validasiFieldWajibLIMSKU(formProsesMain)) {
            return false;
        }
        var inputAksiSimpan = document.getElementById('inputAksiSimpan');
        if (inputAksiSimpan) inputAksiSimpan.value = 'submit';

        // Deteksi apakah ada parameter uji yang Tidak Memenuhi Syarat (TMS)
        var tmsList = [];
        var selects = document.querySelectorAll('.select-kesimpulan-auto');
        selects.forEach(function(sel) {
            var val = (sel.value || '').trim();
            if (val === 'Tidak Memenuhi Syarat (TMS)' || val === 'TMS' || val.toLowerCase().indexOf('tidak memenuhi') !== -1) {
                var formId = sel.getAttribute('data-form-id');
                var tabBtn = document.getElementById('tab-btn-' + formId);
                var paramTitle = 'Form #' + formId;
                if (tabBtn) {
                    var rawTxt = tabBtn.textContent.replace(/\s+/g, ' ').trim();
                    paramTitle = rawTxt.replace(/^Form #\d+:\s*/i, '');
                }
                tmsList.push(paramTitle);
            }
        });

        if (window.__confirmedSubmitSesi) {
            window.__confirmedSubmitSesi = false;
            return true;
        }

        var modalEl = document.getElementById('modalKonfirmasiSubmit');
        var msgEl = document.getElementById('modalKonfirmasiSubmitMsg');
        var btnOk = document.getElementById('btnKonfirmasiSubmitOk');
        if (modalEl && msgEl && btnOk && window.bootstrap && bootstrap.Modal) {
            if (tmsList.length > 0) {
                msgEl.textContent = 'PERHATIAN - VALIDASI KESIMPULAN SAMPEL:\n\n' +
                          'Terdapat parameter uji yang dinyatakan TIDAK MEMENUHI SYARAT (TMS):\n' +
                          '• ' + tmsList.join('\n• ') + '\n\n' +
                          'Sesuai ketentuan, status sampel pada Catatan Pengujian (CP) akan dinyatakan:\n' +
                          '"Tidak Memenuhi Syarat (TMS) pada hasil pengujian ' + tmsList.join(', ') + '"\n\n' +
                          'Apakah Anda yakin ingin menyimpan dan meneruskannya ke Verifikasi Penyelia?';
            } else {
                msgEl.textContent = 'Apakah Anda yakin ingin menyimpan seluruh hasil pengujian sesi ini dan meneruskannya ke Verifikasi Penyelia?';
            }
            btnOk.onclick = function() {
                bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                window.__confirmedSubmitSesi = true;
                var form = document.getElementById('formProsesSesi');
                if (form) {
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                }
            };
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
            return false;
        }

        if (tmsList.length > 0) {
            var msg = 'PERHATIAN - VALIDASI KESIMPULAN SAMPEL:\n\n' +
                      'Terdapat parameter uji yang dinyatakan TIDAK MEMENUHI SYARAT (TMS):\n' +
                      '• ' + tmsList.join('\n• ') + '\n\n' +
                      'Sesuai ketentuan, status sampel pada Catatan Pengujian (CP) akan dinyatakan:\n' +
                      '"Tidak Memenuhi Syarat (TMS) pada hasil pengujian ' + tmsList.join(', ') + '"\n\n' +
                      'Apakah Anda yakin ingin menyimpan dan meneruskannya ke Verifikasi Penyelia?';
            return confirm(msg);
        }

        return confirm('Apakah Anda yakin ingin menyimpan seluruh hasil pengujian sesi ini dan meneruskannya ke Verifikasi Penyelia?');
    }

    function konfirmasiGantiZatAktif(targetUrl) {
        return confirm('Apakah Anda ingin mengganti pilihan Zat Aktif atau parameter pengujian untuk sesi ini?\n\nSemua data yang telah Anda isi pada parameter yang tetap dipilih akan tersimpan aman dan tidak akan hilang.');
    }

    // Sinkronisasi PK KCKT -> Identifikasi KCKT (khusus OB-KIM-08 / KCKT)
    (function() {
        var commonKCKTFields = [
            'merk_alat', 'tipe_seri', 'detektor', 'kondisi_analisis', 'kondisi_adjusment',
            'pelarut', 'suhu_opt', 'suhu_custom', 'kolom_dimensi', 'tipe_elusi',
            'fase_gerak_isokratik', 'laju_aliran', 'panjang_gelombang',
            'baku_nama', 'baku_no_kontrol', 'baku_kadar', 'baku_sp', 'baku_kadar_terkoreksi',
            'bobot_baku_mg', 'status_kromatogram_uks', 'status_kromatogram_sampel', 'status_regresi',
            'pustaka_metode', 'pustaka_persyaratan', 'lampiran_alat'
        ];

        function isKCKTPane(pane) {
            if (!pane) return false;
            var kt = (pane.getAttribute('data-kode-template') || '').toUpperCase();
            var nt = (pane.getAttribute('data-nama-template') || '').toLowerCase();
            return (kt === 'OB-KIM-08' || kt === 'KIM-08' || nt.indexOf('kromatografi cair') !== -1 || nt.indexOf('kckt') !== -1 || nt.indexOf('hplc') !== -1);
        }

        function findSameSessionPKKCKTPane(excludePane) {
            var panes = document.querySelectorAll('.form-tab-pane-uji');
            for (var i = 0; i < panes.length; i++) {
                var p = panes[i];
                if (p === excludePane) continue;
                if (p.getAttribute('data-is-identifikasi') !== '1' && isKCKTPane(p)) {
                    return p;
                }
            }
            return null;
        }

        function extractFromPKPane(pkPane) {
            var alatIds = [];
            var selAlat = pkPane.querySelector('.select-alat-instrument');
            if (selAlat) {
                Array.from(selAlat.selectedOptions || []).forEach(function(o) {
                    if (o.value) alatIds.push(parseInt(o.value, 10));
                });
            }
            var reagenIds = [];
            var selReag = pkPane.querySelector('.select-reagen-material');
            if (selReag) {
                Array.from(selReag.selectedOptions || []).forEach(function(o) {
                    if (o.value) reagenIds.push(parseInt(o.value, 10));
                });
            }
            var pv = {};
            commonKCKTFields.forEach(function(fid) {
                var el = pkPane.querySelector('[name*="[hasil][' + fid + ']"]');
                if (el) pv[fid] = el.value;
            });

            var gradRows = [];
            var gradInp = pkPane.querySelector('input[name*="[tabel_gradient]"]');
            if (gradInp) {
                gradInp.closest('table').querySelectorAll('tbody tr').forEach(function(tr) {
                    var rowObj = {};
                    tr.querySelectorAll('input').forEach(function(inp) {
                        var m = (inp.name || '').match(/\[([^\]]+)\]$/);
                        if (m) rowObj[m[1]] = inp.value;
                    });
                    gradRows.push(rowObj);
                });
            }
            if (gradRows.length > 0) pv.tabel_gradient = gradRows;

            var hplcRows = [];
            var hplcInp = pkPane.querySelector('input[name*="[tabel_hplc]"]');
            if (hplcInp) {
                hplcInp.closest('table').querySelectorAll('tbody tr').forEach(function(tr) {
                    var rowObj = {};
                    tr.querySelectorAll('input').forEach(function(inp) {
                        var m = (inp.name || '').match(/\[([^\]]+)\]$/);
                        if (m) rowObj[m[1]] = inp.value;
                    });
                    hplcRows.push(rowObj);
                });
            }
            if (hplcRows.length > 0) pv.tabel_hplc = hplcRows;

            return { alat_ids: alatIds, reagen_ids: reagenIds, parameter_values: pv };
        }

        function applyPKDataToIdenPane(idenPane, payload, overwriteEmptyOnly) {
            if (!idenPane || !payload) return false;
            var pv = payload.parameter_values || {};
            var changed = false;

            if (Array.isArray(payload.alat_ids) && payload.alat_ids.length > 0) {
                var selAlat = idenPane.querySelector('.select-alat-instrument');
                if (selAlat && (!overwriteEmptyOnly || selAlat.selectedOptions.length === 0)) {
                    Array.from(selAlat.options).forEach(function(o) {
                        o.selected = payload.alat_ids.indexOf(parseInt(o.value, 10)) !== -1;
                    });
                    selAlat.dispatchEvent(new Event('change', { bubbles: true }));
                    changed = true;
                }
            }
            if (Array.isArray(payload.reagen_ids) && payload.reagen_ids.length > 0) {
                var selReag = idenPane.querySelector('.select-reagen-material');
                if (selReag && (!overwriteEmptyOnly || selReag.selectedOptions.length === 0)) {
                    Array.from(selReag.options).forEach(function(o) {
                        o.selected = payload.reagen_ids.indexOf(parseInt(o.value, 10)) !== -1;
                    });
                    selReag.dispatchEvent(new Event('change', { bubbles: true }));
                    changed = true;
                }
            }

            commonKCKTFields.forEach(function(fid) {
                if (pv[fid] === undefined || pv[fid] === null || String(pv[fid]).trim() === '') return;
                var el = idenPane.querySelector('[name*="[hasil][' + fid + ']"]');
                if (!el) return;
                if (overwriteEmptyOnly && String(el.value || '').trim() !== '') return;
                el.value = pv[fid];
                el.dispatchEvent(new Event('input', { bubbles: true }));
                el.dispatchEvent(new Event('change', { bubbles: true }));
                changed = true;
            });

            if (Array.isArray(pv.tabel_gradient) && pv.tabel_gradient.length > 0) {
                var gradInp = idenPane.querySelector('input[name*="[tabel_gradient]"]');
                if (gradInp) {
                    var gRows = gradInp.closest('table').querySelectorAll('tbody tr');
                    pv.tabel_gradient.forEach(function(srcRow, idx) {
                        if (!gRows[idx]) return;
                        Object.keys(srcRow).forEach(function(colId) {
                            var targetInp = gRows[idx].querySelector('input[name*="[' + colId + ']"]');
                            if (targetInp && (!overwriteEmptyOnly || targetInp.value.trim() === '') && srcRow[colId] !== '') {
                                targetInp.value = srcRow[colId];
                                changed = true;
                            }
                        });
                    });
                }
            }

            if (Array.isArray(pv.tabel_hplc) && pv.tabel_hplc.length > 0) {
                var pkBakuRow = null;
                var pkUji1Row = null;
                pv.tabel_hplc.forEach(function(r, idx) {
                    var kt = String(r.kategori || r.nama_zat || '').toLowerCase();
                    if ((kt.indexOf('baku pembanding') !== -1 || idx === 0) && !pkBakuRow) pkBakuRow = r;
                    else if ((kt.indexOf('uji 1') !== -1 || kt.indexOf('replikasi 1') !== -1 || idx === 2) && !pkUji1Row) pkUji1Row = r;
                });

                var idenHplcInp = idenPane.querySelector('input[name*="[tabel_hplc]"]');
                if (idenHplcInp) {
                    var iRows = idenHplcInp.closest('table').querySelectorAll('tbody tr');
                    iRows.forEach(function(tr) {
                        var katEl = tr.querySelector('input[name*="[kategori]"], td:first-child input');
                        var kat = (katEl ? katEl.value : '').toLowerCase();
                        var src = null;
                        if (kat.indexOf('baku pembanding') !== -1) src = pkBakuRow;
                        else if (kat.indexOf('zat uji') !== -1 || kat === 'uji') src = pkUji1Row;
                        if (!src) return;

                        ['wadah_zat', 'wadah_sisa', 'bobot_bersih', 'faktor_pengenceran', 'rumus_faktor_pengenceran', 'konsentrasi', 'vol_injeksi', 'waktu_retensi', 'respon_puncak', 'lambda_nm'].forEach(function(colId) {
                            if (src[colId] === undefined || src[colId] === null || String(src[colId]).trim() === '') return;
                            var targetInp = tr.querySelector('input[name*="[' + colId + ']"]');
                            if (!targetInp) return;
                            if (overwriteEmptyOnly && targetInp.value.trim() !== '' && colId !== 'vol_injeksi') return;
                            targetInp.value = src[colId];
                            if (colId === 'konsentrasi') targetInp.dataset.manualEdited = 'true';
                            changed = true;
                        });
                    });
                }
            }

            if (changed && typeof hitungHPLC === 'function') {
                hitungHPLC();
            }
            return changed;
        }

        function hasMeaningfulPKData(payload) {
            if (!payload || !payload.parameter_values) return false;
            var pv = payload.parameter_values;
            if ((pv.merk_alat && pv.merk_alat.trim() !== '') || (pv.baku_nama && pv.baku_nama.trim() !== '') || (pv.panjang_gelombang && pv.panjang_gelombang.trim() !== '')) return true;
            if (Array.isArray(pv.tabel_hplc)) {
                return pv.tabel_hplc.some(function(r) {
                    return (r.wadah_zat && r.wadah_zat !== '') || (r.respon_puncak && r.respon_puncak !== '') || (r.waktu_retensi && r.waktu_retensi !== '');
                });
            }
            return false;
        }

        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.btn-ambil-pk-kckt');
            if (!btn) return;
            var formId = btn.getAttribute('data-form-id');
            var idenPane = document.getElementById('tab-pane-' + formId);
            if (!idenPane) return;

            var pkPane = findSameSessionPKKCKTPane(idenPane);
            var localPayload = pkPane ? extractFromPKPane(pkPane) : null;
            if (localPayload && hasMeaningfulPKData(localPayload)) {
                applyPKDataToIdenPane(idenPane, localPayload, false);
                if (typeof tampilkanToastDraft === 'function') {
                    tampilkanToastDraft('Berhasil mengambil data alat, kondisi KCKT, baku, dan tabel dari PK KCKT.');
                } else {
                    alert('Berhasil mengambil data dari PK KCKT.');
                }
                return;
            }

            var origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengambil...';
            fetch('<?php echo site_url("pengujian/ajax_ambil_pk_kckt/" . (int)$sesi["sample_id"]); ?>')
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                    if (res && res.status === 'success' && res.data) {
                        applyPKDataToIdenPane(idenPane, res.data, false);
                        if (typeof tampilkanToastDraft === 'function') {
                            tampilkanToastDraft('Berhasil mengambil data PK KCKT dari sesi pengujian sampel ini.');
                        } else {
                            alert('Berhasil mengambil data PK KCKT.');
                        }
                    } else {
                        alert((res && res.message) ? res.message : 'Data PK KCKT yang sudah diisi belum ditemukan.');
                    }
                })
                .catch(function() {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                    alert('Gagal mengambil data PK KCKT.');
                });
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-tab-pane-uji[data-is-identifikasi="1"]').forEach(function(idenPane) {
                if (!isKCKTPane(idenPane)) return;
                var pkPane = findSameSessionPKKCKTPane(idenPane);
                if (pkPane) {
                    var payload = extractFromPKPane(pkPane);
                    if (hasMeaningfulPKData(payload)) {
                        applyPKDataToIdenPane(idenPane, payload, true);
                    }
                }
            });
        });
    })();
</script>

<div class="modal fade" id="modalKonfirmasiSubmit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg rounded-4 p-4 text-center">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width: 56px; height: 56px;">
                <i class="bi bi-send-check-fill fs-3"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Konfirmasi Pengiriman</h5>
            <p id="modalKonfirmasiSubmitMsg" class="text-muted small mb-4" style="white-space: pre-line;"></p>
            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-light border rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnKonfirmasiSubmitOk" class="btn btn-primary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Ya, Simpan &amp; Kirim
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalValidasiWajib" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg rounded-4 p-4 text-center">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 text-warning" style="width: 56px; height: 56px;">
                <i class="bi bi-exclamation-triangle-fill fs-3"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Belum Bisa Dikirim ke Penyelia</h5>
            <p class="text-muted small mb-2">Field wajib berikut belum diisi:</p>
            <ul id="modalValidasiWajibList" class="text-start small text-dark bg-light rounded-3 p-3 ps-4 mb-4"></ul>
            <div class="d-flex justify-content-center">
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">OK, Lengkapi</button>
            </div>
        </div>
    </div>
</div>

<script>
window.validasiFieldWajibLIMSKU = function(form) {
    if (!form) return true;
    var missing = [];
    var firstEl = null;
    var reqs = form.querySelectorAll('[required]');
    reqs.forEach(function(el) {
        var condParent = el.closest('.tahap-conditional-item');
        if (condParent && condParent.style.display === 'none') return;
        var val = (el.type === 'checkbox' || el.type === 'radio')
            ? (form.querySelector('input[name="' + el.name + '"]:checked') ? '1' : '')
            : (el.tagName === 'SELECT' && el.multiple
                ? (el.selectedOptions && el.selectedOptions.length > 0 ? '1' : '')
                : (el.value || '').trim());
        if (!val) {
            if (!firstEl) firstEl = el;
            var lbl = el.id ? form.querySelector('label[for="' + el.id + '"]') : null;
            var text = el.getAttribute('data-wajib-label') || (lbl ? lbl.textContent.replace(/\*/g, '').trim() : (el.getAttribute('placeholder') || el.name));
            if (missing.indexOf(text) === -1) missing.push(text);
        }
    });
    if (missing.length > 0) {
        if (firstEl) {
            var pane = firstEl.closest('.tab-pane');
            if (pane && pane.id) {
                var tabBtn = document.querySelector('[data-bs-target="#' + pane.id + '"]');
                if (tabBtn && window.bootstrap && bootstrap.Tab) {
                    bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                } else if (tabBtn) {
                    tabBtn.click();
                }
            }
            setTimeout(function() {
                firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstEl.focus();
            }, 200);
        }
        var modalEl = document.getElementById('modalValidasiWajib');
        var listEl = document.getElementById('modalValidasiWajibList');
        if (modalEl && listEl && window.bootstrap && bootstrap.Modal) {
            listEl.innerHTML = '';
            missing.slice(0, 6).forEach(function(item) {
                var li = document.createElement('li');
                li.textContent = item;
                listEl.appendChild(li);
            });
            if (missing.length > 6) {
                var liMore = document.createElement('li');
                liMore.className = 'text-muted fst-italic';
                liMore.textContent = '...dan ' + (missing.length - 6) + ' lainnya';
                listEl.appendChild(liMore);
            }
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        } else {
            var msg = 'Field wajib berikut belum diisi:\n- ' + missing.slice(0, 6).join('\n- ') + (missing.length > 6 ? '\n...dan ' + (missing.length - 6) + ' lainnya' : '');
            alert('Belum Bisa Dikirim ke Penyelia\n\n' + msg);
        }
        return false;
    }
    return true;
};

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('formProsesSesi');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        if (!window.validasiFieldWajibLIMSKU(form)) {
            e.preventDefault();
        }
    });
});
</script>
