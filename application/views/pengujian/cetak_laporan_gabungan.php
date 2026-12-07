<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$kode_sampel = !empty($sampel['kode_sampel_manual'])
    ? $sampel['kode_sampel_manual']
    : (!empty($sampel['no']) ? 'NO-' . $sampel['no'] : 'SMP-' . ($sampel['id'] ?? '-'));
$nama_sampel = !empty($sampel['nama_sampel']) ? $sampel['nama_sampel'] : 'Sampel Pengujian';
$doc_title   = 'Laporan_Gabungan_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $kode_sampel);
$needs_pdfjs = FALSE;
foreach ($dokumen_list as $doc) {
    if (!empty($doc['needs_pdfjs'])) {
        $needs_pdfjs = TRUE;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo html_escape($doc_title); ?> - Laporan</title>
    <?php if ($needs_pdfjs): ?>
        <script src="<?php echo base_url('assets/js/pdf.min.js'); ?>"></script>
    <?php endif; ?>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        html, body.merged-master-body {
            margin: 0;
            padding: 0;
            background: #475569;
            font-family: Arial, Helvetica, sans-serif;
            color: #0f172a;
        }

        /* Toolbar Kontrol Melayang (Tidak Ikut Tercetak) */
        .merged-toolbar {
            position: sticky;
            top: 0;
            z-index: 10000;
            background: #0f172a;
            color: #f8fafc;
            border-bottom: 1px solid #334155;
            padding: 10px 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        }

        .merged-toolbar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .merged-toolbar-title {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .merged-badge {
            display: inline-block;
            background: #1d4ed8;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            letter-spacing: 0.3px;
        }

        .merged-badge-sub {
            background: #0f766e;
        }

        .merged-title-text {
            font-size: 13px;
            font-weight: 700;
        }

        .merged-subtitle-text {
            font-size: 11.5px;
            color: #cbd5e1;
        }

        .merged-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .merged-btn {
            border: none;
            border-radius: 6px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: opacity 0.15s ease;
        }

        .merged-btn:hover {
            opacity: 0.92;
        }

        .merged-btn-download {
            background: #16a34a;
            color: #fff;
        }

        .merged-btn-print {
            background: #2563eb;
            color: #fff;
        }

        .merged-btn-close {
            background: #475569;
            color: #fff;
        }

        .merged-nav-pills {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid rgba(148, 163, 184, 0.25);
        }

        .merged-nav-label {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 600;
            margin-right: 4px;
        }

        .merged-nav-pill {
            font-size: 11px;
            color: #e2e8f0;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(148,163,184,0.3);
            border-radius: 5px;
            padding: 3px 9px;
            text-decoration: none;
            white-space: nowrap;
        }

        .merged-nav-pill:hover {
            background: rgba(59, 130, 246, 0.35);
            border-color: #60a5fa;
            color: #fff;
        }

        .merged-nav-pill.is-lhu {
            background: rgba(180, 83, 9, 0.45);
            border-color: #fbbf24;
            color: #fef3c7;
            font-weight: 700;
        }

        .merged-nav-pill.is-cp {
            background: rgba(14, 116, 144, 0.35);
            border-color: #22d3ee;
            color: #ecfeff;
            font-weight: 700;
        }

        /* Kanvas Dokumen */
        .merged-canvas {
            padding: 18px 0 36px 0;
        }

        .merged-slot-divider {
            width: 210mm;
            margin: 18px auto 6px auto;
            padding: 6px 12px;
            background: #1e293b;
            color: #f1f5f9;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .merged-slot-divider:first-child {
            margin-top: 0;
        }

        .merged-slot-tag {
            font-size: 10.5px;
            padding: 2px 8px;
            border-radius: 4px;
            background: #334155;
            color: #e2e8f0;
        }

        .merged-slot-tag.is-lhu {
            background: #b45309;
            color: #fff;
        }

        .merged-slot-tag.is-cp {
            background: #0e7490;
            color: #fff;
        }

        .merged-doc-slot {
            width: 210mm;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 6px 20px rgba(0,0,0,0.38);
            position: relative;
        }

        .merged-doc-slot.no-inner-container {
            padding: 10mm 12mm;
            min-height: 297mm;
        }

        @media print {
            html, body.merged-master-body {
                background: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .merged-canvas {
                padding: 0 !important;
                margin: 0 !important;
            }
            .merged-doc-slot {
                width: 100% !important;
                margin: 0 !important;
                box-shadow: none !important;
                break-after: page;
                page-break-after: always;
            }
            .merged-doc-slot:last-child {
                break-after: auto;
                page-break-after: auto;
            }
        }
    </style>

    <!-- CSS Terisolasi per Dokumen -->
    <?php foreach ($dokumen_list as $doc): ?>
        <?php if (!empty($doc['css'])): ?>
            <style data-doc-slot="<?php echo html_escape($doc['slot_id']); ?>">
<?php echo $doc['css']; ?>
            </style>
        <?php endif; ?>
    <?php endforeach; ?>

    <!-- Normalisasi Container & Margin @page per Dokumen agar Presisi -->
    <style>
        .merged-doc-slot .merged-doc-body {
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            min-height: 0 !important;
            height: auto !important;
            width: 100% !important;
        }

        .merged-doc-slot .merged-doc-body > .page-container,
        .merged-doc-slot .merged-doc-body > .document-wrapper,
        .merged-doc-slot .merged-doc-body > .lhu-wrapper,
        .merged-doc-slot .merged-doc-body > .sheet,
        .merged-doc-slot .merged-doc-body > .page {
            box-shadow: none !important;
            margin: 0 auto !important;
        }

        @media print {
            <?php foreach ($dokumen_list as $doc): ?>
                <?php
                $pm = trim((string)($doc['page_margin'] ?? ''));
                $is_zero = ($pm === '' || preg_match('/^0(?:mm|px|pt|cm|in)?(?:\s+0(?:mm|px|pt|cm|in)?)*$/i', $pm));
                ?>
                <?php if (!$is_zero): ?>
                    #<?php echo html_escape($doc['slot_id']); ?> {
                        padding: <?php echo $pm; ?> !important;
                    }
                <?php elseif (empty($doc['has_container'])): ?>
                    #<?php echo html_escape($doc['slot_id']); ?> {
                        padding: 10mm 12mm !important;
                    }
                <?php endif; ?>
            <?php endforeach; ?>
        }
    </style>
</head>
<body class="merged-master-body">

    <div class="merged-toolbar no-print">
        <div class="merged-toolbar-top">
            <div class="merged-toolbar-title">
                <span class="merged-badge">LAPORAN GABUNGAN</span>
                <span class="merged-badge merged-badge-sub"><?php echo count($dokumen_list); ?> Dokumen</span>
                <div>
                    <div class="merged-title-text">
                        <?php echo html_escape($kode_sampel); ?> &mdash; <?php echo html_escape($nama_sampel); ?>
                    </div>
                    <div class="merged-subtitle-text">
                        <?php echo html_escape($keterangan_urutan ?? 'Urutan dokumen sesuai status verifikasi'); ?>
                    </div>
                </div>
            </div>

            <div class="merged-toolbar-actions">
                <button type="button" class="merged-btn merged-btn-download" onclick="window.print()" title="Pilih 'Simpan sebagai PDF / Save as PDF' untuk mengunduh seluruh dokumen dalam 1 file PDF gabungan">
                    <span>&#11015;</span> Download / Simpan PDF Gabungan
                </button>
                <button type="button" class="merged-btn merged-btn-print" onclick="window.print()">
                    <span>&#128424;</span> Cetak
                </button>
                <button type="button" class="merged-btn merged-btn-close" onclick="window.close()">
                    &times; Tutup
                </button>
            </div>
        </div>

        <div class="merged-nav-pills">
            <span class="merged-nav-label">Urutan Isi:</span>
            <?php foreach ($dokumen_list as $idx => $doc): ?>
                <?php
                $pill_cls = '';
                if ($doc['jenis_doc'] === 'LHU') {
                    $pill_cls = 'is-lhu';
                } elseif ($doc['jenis_doc'] === 'CP') {
                    $pill_cls = 'is-cp';
                }
                ?>
                <a href="#<?php echo html_escape($doc['slot_id']); ?>" class="merged-nav-pill <?php echo $pill_cls; ?>">
                    <?php echo ($idx + 1) . '. ' . html_escape($doc['label_singkat']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="merged-canvas">
        <?php $total_docs = count($dokumen_list); ?>
        <?php foreach ($dokumen_list as $idx => $doc): ?>
            <?php
            $tag_cls = '';
            $tag_lbl = 'Lembar Catatan Pengujian (LCP)';
            if ($doc['jenis_doc'] === 'LHU') {
                $tag_cls = 'is-lhu';
                $tag_lbl = 'Laporan Hasil Uji (LHU)';
            } elseif ($doc['jenis_doc'] === 'CP') {
                $tag_cls = 'is-cp';
                $tag_lbl = 'Catatan Pengujian (CP)';
            }
            ?>
            <div class="merged-slot-divider no-print">
                <span>Dokumen <?php echo ($idx + 1); ?> / <?php echo $total_docs; ?>: <?php echo html_escape($doc['judul']); ?></span>
                <span class="merged-slot-tag <?php echo $tag_cls; ?>">
                    <?php echo html_escape($tag_lbl); ?>
                </span>
            </div>

            <section id="<?php echo html_escape($doc['slot_id']); ?>"
                     class="merged-doc-slot <?php echo empty($doc['has_container']) ? 'no-inner-container' : ''; ?>">
                <div class="merged-doc-body">
                    <?php echo $doc['body']; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

</body>
</html>
