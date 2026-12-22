<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Partial View Halaman Lampiran Hasil Alat Laboratorium (LCP BPOM)
 * Tampilan full 1 halaman penuh untuk berkas PDF atau gambar hasil alat laboratorium.
 * 
 * Menggunakan PDF.js untuk rendering halaman PDF ke Canvas HTML5
 * agar 100% kompatibel saat dicetak / disimpan via browser (window.print).
 */

if (empty($lampiran_alat)) {
    return;
}

$file_ext = strtolower(pathinfo($lampiran_alat, PATHINFO_EXTENSION));
$is_pdf   = ($file_ext === 'pdf');
$is_image = in_array($file_ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'));

$file_url  = base_url($lampiran_alat);
$file_name = basename($lampiran_alat);
?>

<!-- STYLE KHUSUS HALAMAN LAMPIRAN ALAT FULL HALAMAN -->
<style>
    .lampiran-wrapper-full {
        width: 210mm;
        min-height: 297mm;
        margin: 24px auto 0 auto;
        padding: 8mm;
        background: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
        box-sizing: border-box;
        position: relative;
        display: block;
        clear: both;
        page-break-before: always !important;
        break-before: page !important;
    }

    .lampiran-pdf-slot {
        display: block;
        width: 100%;
        text-align: center;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .lampiran-pdf-slot.lampiran-next-page {
        margin-top: 16px;
        page-break-before: always !important;
        break-before: page !important;
    }

    .lampiran-full-img {
        max-width: 100%;
        max-height: 277mm;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .lampiran-canvas-page {
        max-width: 100% !important;
        max-height: 277mm !important;
        width: auto !important;
        height: auto !important;
        display: block !important;
        margin: 0 auto !important;
    }

    @media print {
        .lampiran-wrapper-full {
            display: block !important;
            clear: both !important;
            page-break-before: always !important;
            break-before: page !important;
            page-break-after: auto !important;
            break-after: auto !important;
            margin: 0 !important;
            padding: 6mm !important;
            box-shadow: none !important;
            width: 100% !important;
            min-height: 0 !important;
            height: auto !important;
            overflow: visible !important;
            float: none !important;
        }

        .lampiran-pdf-slot {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            margin: 0 !important;
        }

        .lampiran-pdf-slot.lampiran-next-page {
            margin-top: 0 !important;
            page-break-before: always !important;
            break-before: page !important;
        }

        .lampiran-full-img {
            max-width: 194mm !important;
            max-height: 280mm !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
        }

        .lampiran-canvas-page {
            max-width: 194mm !important;
            max-height: 280mm !important;
            width: auto !important;
            height: auto !important;
            display: block !important;
            page-break-inside: avoid !important;
        }
    }
</style>

<!-- HALAMAN LAMPIRAN HASIL ALAT LABORATORIUM PENUH (HALAMAN BARU) -->
<div class="lampiran-wrapper-full" id="lampiranWrapper">
    <?php if ($is_image): ?>
        <img src="<?php echo $file_url; ?>" alt="Lampiran Hasil Alat" class="lampiran-full-img">
    <?php elseif ($is_pdf): ?>
        <div id="pdf-render-container" style="width: 100%; text-align: center;">
            <div id="pdf-loading-msg" class="p-4 text-muted small">
                <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                Memuat pratinjau lampiran PDF alat...
            </div>
        </div>

        <script src="<?php echo base_url('assets/js/pdf.min.js'); ?>"></script>
        <script>
        (function() {
            if (typeof pdfjsLib === 'undefined') return;
            pdfjsLib.GlobalWorkerOptions.workerSrc = '<?php echo base_url('assets/js/pdf.worker.min.js'); ?>';

            var url = '<?php echo $file_url; ?>';
            var container = document.getElementById('pdf-render-container');
            var loadingMsg = document.getElementById('pdf-loading-msg');

            pdfjsLib.getDocument(url).promise.then(function(pdfDoc) {
                if (loadingMsg) loadingMsg.remove();

                // Buat slot berurutan 1..N terlebih dahulu agar urutan halaman PDF kromatogram tidak tertukar saat render async
                var pageSlots = {};
                for (var pIdx = 1; pIdx <= pdfDoc.numPages; pIdx++) {
                    var slot = document.createElement('div');
                    slot.className = 'lampiran-pdf-slot' + (pIdx > 1 ? ' lampiran-next-page' : '');
                    slot.setAttribute('data-pdf-page', String(pIdx));
                    container.appendChild(slot);
                    pageSlots[pIdx] = slot;
                }

                // Render setiap halaman PDF sebagai canvas gambar murni yang siap print
                for (var pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                    (function(num) {
                        pdfDoc.getPage(num).then(function(page) {
                            var scale = 2.0; // Kualitas tinggi
                            var viewport = page.getViewport({ scale: scale });

                            var canvas = document.createElement('canvas');
                            canvas.className = 'lampiran-canvas-page';
                            var context = canvas.getContext('2d');
                            canvas.height = viewport.height;
                            canvas.width = viewport.width;

                            var renderContext = {
                                canvasContext: context,
                                viewport: viewport
                            };
                            page.render(renderContext);
                            pageSlots[num].appendChild(canvas);
                        });
                    })(pageNum);
                }
            }).catch(function(err) {
                if (loadingMsg) {
                    loadingMsg.innerHTML = '<span class="text-danger">Gagal memuat pratinjau lampiran PDF. <a href="' + url + '" target="_blank">Klik untuk buka file</a></span>';
                }
            });
        })();
        </script>
    <?php else: ?>
        <div style="padding: 20px; text-align: center; font-family: Arial, sans-serif;">
            <p>Berkas lampiran: <strong><?php echo html_escape($file_name); ?></strong></p>
            <a href="<?php echo $file_url; ?>" target="_blank">Buka Berkas &rarr;</a>
        </div>
    <?php endif; ?>
</div>
