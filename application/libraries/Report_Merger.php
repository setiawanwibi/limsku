<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Report_Merger
 *
 * Menggabungkan beberapa dokumen cetak HTML (CP Kimia, CP Mikrobiologi, dan seluruh LCP parameter)
 * menjadi satu kesatuan dokumen A4 print-ready dengan isolasi CSS per dokumen (#slot_id)
 * sehingga tidak terjadi tabrakan style antar template maupun pemotongan margin halaman.
 */
class Report_Merger
{
    /**
     * Ekstrak dan scope satu dokumen HTML cetak menjadi slot terisolasi.
     *
     * @param string $raw_html Output HTML utuh dari $this->load->view(..., ..., TRUE)
     * @param string $slot_id  ID unik HTML untuk slot (mis. 'doc-slot-1')
     * @return array ['css' => string, 'body' => string, 'page_margin' => string, 'has_container' => bool, 'needs_pdfjs' => bool]
     */
    public function scope_document($raw_html, $slot_id)
    {
        $slot_id = preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)$slot_id);

        if (trim((string)$raw_html) === '') {
            return array(
                'css'           => '',
                'body'          => '',
                'page_margin'   => '10mm',
                'has_container' => FALSE,
                'needs_pdfjs'   => FALSE,
            );
        }

        $prev_err = libxml_use_internal_errors(TRUE);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $raw_html, LIBXML_NOBLANKS);
        libxml_clear_errors();
        libxml_use_internal_errors($prev_err);

        // Hapus XML processing instruction agar tidak ikut ter-render
        foreach ($dom->childNodes as $node) {
            if ($node->nodeType === XML_PI_NODE) {
                $dom->removeChild($node);
                break;
            }
        }

        // Kumpulkan semua CSS dari seluruh tag <style> (baik di <head> maupun di <body> seperti partials_lampiran_lcp)
        // lalu hapus tag <style> dari DOM agar tidak bocor ke slot lain
        $raw_css_parts = array();
        $styles = $dom->getElementsByTagName('style');
        for ($i = $styles->length - 1; $i >= 0; $i--) {
            $style_el = $styles->item($i);
            if ($style_el) {
                array_unshift($raw_css_parts, $style_el->textContent);
                if ($style_el->parentNode) {
                    $style_el->parentNode->removeChild($style_el);
                }
            }
        }
        $raw_css = implode("\n", $raw_css_parts);

        // Hapus blok .no-print agar toolbar masing-masing view tidak muncul di dokumen gabungan
        $xpath = new DOMXPath($dom);
        $no_print_nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' no-print ')]");
        if ($no_print_nodes) {
            foreach ($no_print_nodes as $np) {
                if ($np->parentNode) {
                    $np->parentNode->removeChild($np);
                }
            }
        }

        // Tangani tag <script>: pertahankan script PDF.js inline (untuk partials_lampiran_lcp),
        // hapus tag <script src="...pdf.min.js"> agar tidak dimuat berulang kali
        $needs_pdfjs = FALSE;
        $scripts = $dom->getElementsByTagName('script');
        for ($i = $scripts->length - 1; $i >= 0; $i--) {
            $sc = $scripts->item($i);
            if (!$sc) {
                continue;
            }
            $src = $sc->getAttribute('src');
            if ($src !== '') {
                if (stripos($src, 'pdf.min.js') !== FALSE) {
                    $needs_pdfjs = TRUE;
                }
                if ($sc->parentNode) {
                    $sc->parentNode->removeChild($sc);
                }
            } elseif (stripos($sc->textContent, 'pdfjsLib') !== FALSE) {
                $needs_pdfjs = TRUE;
            } else {
                if ($sc->parentNode) {
                    $sc->parentNode->removeChild($sc);
                }
            }
        }

        // Ambil inner HTML dari <body>
        $body_html = '';
        $body_nodes = $dom->getElementsByTagName('body');
        if ($body_nodes && $body_nodes->length > 0) {
            $body_el = $body_nodes->item(0);
            foreach ($body_el->childNodes as $child) {
                $body_html .= $dom->saveHTML($child);
            }
        } else {
            $body_html = $raw_html;
        }

        // Isolasi ID unik pada partials_lampiran_lcp agar multi-lampiran PDF tidak bentrok
        if ($needs_pdfjs || strpos($body_html, 'lampiranWrapper') !== FALSE) {
            $body_html = str_replace(
                array(
                    'id="lampiranWrapper"',
                    'id="pdf-render-container"',
                    'id="pdf-loading-msg"',
                    "getElementById('pdf-render-container')",
                    "getElementById('pdf-loading-msg')",
                    'getElementById("pdf-render-container")',
                    'getElementById("pdf-loading-msg")',
                ),
                array(
                    'id="lampiranWrapper_' . $slot_id . '"',
                    'id="pdf-render-container_' . $slot_id . '"',
                    'id="pdf-loading-msg_' . $slot_id . '"',
                    "getElementById('pdf-render-container_" . $slot_id . "')",
                    "getElementById('pdf-loading-msg_" . $slot_id . "')",
                    'getElementById("pdf-render-container_' . $slot_id . '")',
                    'getElementById("pdf-loading-msg_' . $slot_id . '")',
                ),
                $body_html
            );
        }

        $has_container = (bool)preg_match('/class\s*=\s*["\'][^"\']*\b(page-container|document-wrapper|lhu-wrapper|sheet|page)\b/i', $body_html);

        $page_margin = '';
        $scoped_css  = $this->scope_css($raw_css, '#' . $slot_id, $page_margin);

        return array(
            'css'           => $scoped_css,
            'body'          => $body_html,
            'page_margin'   => $page_margin,
            'has_container' => $has_container,
            'needs_pdfjs'   => $needs_pdfjs,
        );
    }

    /**
     * Mem-parse CSS mentah dan mengisolasi seluruh selector di bawah $scope_prefix.
     */
    public function scope_css($css, $scope_prefix, &$page_margin = '')
    {
        $css = preg_replace('!/\*.*?\*/!s', '', (string)$css);
        return $this->parse_css_block($css, $scope_prefix, $page_margin);
    }

    private function parse_css_block($css, $scope_prefix, &$page_margin)
    {
        $len = strlen($css);
        $i   = 0;
        $out = '';

        while ($i < $len) {
            while ($i < $len && ctype_space($css[$i])) {
                $i++;
            }
            if ($i >= $len) {
                break;
            }

            $header_start = $i;
            $in_quote     = NULL;
            while ($i < $len) {
                $ch = $css[$i];
                if ($in_quote !== NULL) {
                    if ($ch === $in_quote && ($i === 0 || $css[$i - 1] !== '\\')) {
                        $in_quote = NULL;
                    }
                    $i++;
                    continue;
                }
                if ($ch === '"' || $ch === "'") {
                    $in_quote = $ch;
                    $i++;
                    continue;
                }
                if ($ch === '{' || $ch === ';') {
                    break;
                }
                $i++;
            }

            if ($i >= $len) {
                break;
            }

            $header = trim(substr($css, $header_start, $i - $header_start));

            if ($css[$i] === ';') {
                $i++;
                continue;
            }

            $i++;
            $depth      = 1;
            $body_start = $i;
            $in_quote   = NULL;
            while ($i < $len && $depth > 0) {
                $ch = $css[$i];
                if ($in_quote !== NULL) {
                    if ($ch === $in_quote && ($i === 0 || $css[$i - 1] !== '\\')) {
                        $in_quote = NULL;
                    }
                    $i++;
                    continue;
                }
                if ($ch === '"' || $ch === "'") {
                    $in_quote = $ch;
                    $i++;
                    continue;
                }
                if ($ch === '{') {
                    $depth++;
                } elseif ($ch === '}') {
                    $depth--;
                    if ($depth === 0) {
                        break;
                    }
                }
                $i++;
            }

            $block_body = substr($css, $body_start, $i - $body_start);
            if ($i < $len && $css[$i] === '}') {
                $i++;
            }

            if ($header === '') {
                continue;
            }

            $lower_hdr = strtolower($header);

            if (strpos($lower_hdr, '@page') === 0) {
                if (preg_match('/margin\s*:\s*([^;!}]+)/i', $block_body, $m)) {
                    $page_margin = trim($m[1]);
                }
                continue;
            }

            if ($header[0] === '@') {
                if (
                    strpos($lower_hdr, '@keyframes') === 0 ||
                    strpos($lower_hdr, '@-webkit-keyframes') === 0 ||
                    strpos($lower_hdr, '@font-face') === 0
                ) {
                    $out .= $header . ' {' . $block_body . "}\n";
                } else {
                    $inner_scoped = $this->parse_css_block($block_body, $scope_prefix, $page_margin);
                    $out .= $header . " {\n" . $inner_scoped . "}\n";
                }
                continue;
            }

            $scoped_selector = $this->prefix_selectors($header, $scope_prefix);
            if ($scoped_selector !== '') {
                $out .= $scoped_selector . ' { ' . trim($block_body) . " }\n";
            }
        }

        return $out;
    }

    private function prefix_selectors($selector_list, $scope_prefix)
    {
        $selectors = array();
        $len       = strlen($selector_list);
        $cur       = '';
        $paren     = 0;
        $bracket   = 0;
        $quote     = NULL;

        for ($i = 0; $i < $len; $i++) {
            $ch = $selector_list[$i];
            if ($quote !== NULL) {
                $cur .= $ch;
                if ($ch === $quote && ($i === 0 || $selector_list[$i - 1] !== '\\')) {
                    $quote = NULL;
                }
                continue;
            }
            if ($ch === '"' || $ch === "'") {
                $quote = $ch;
                $cur .= $ch;
            } elseif ($ch === '(') {
                $paren++;
                $cur .= $ch;
            } elseif ($ch === ')' && $paren > 0) {
                $paren--;
                $cur .= $ch;
            } elseif ($ch === '[') {
                $bracket++;
                $cur .= $ch;
            } elseif ($ch === ']' && $bracket > 0) {
                $bracket--;
                $cur .= $ch;
            } elseif ($ch === ',' && $paren === 0 && $bracket === 0) {
                $selectors[] = trim($cur);
                $cur = '';
            } else {
                $cur .= $ch;
            }
        }
        if (trim($cur) !== '') {
            $selectors[] = trim($cur);
        }

        $scoped = array();
        foreach ($selectors as $sel) {
            if ($sel === '') {
                continue;
            }
            if (preg_match('/^(html|body|:root)$/i', $sel)) {
                $scoped[] = $scope_prefix . ' .merged-doc-body';
            } elseif (preg_match('/^(html|body|:root)(\s+|>|\+|~)(.+)$/is', $sel, $m)) {
                $scoped[] = $scope_prefix . ' .merged-doc-body' . $m[2] . $m[3];
            } else {
                $scoped[] = $scope_prefix . ' .merged-doc-body ' . $sel;
            }
        }

        return implode(', ', $scoped);
    }
}
