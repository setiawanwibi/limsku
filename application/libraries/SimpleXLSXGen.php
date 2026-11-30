<?php
/**
 * SimpleXLSXGen - Simple XLSX Generator in PHP
 * Generates valid Microsoft Excel (.xlsx) files without external dependencies.
 * Supports custom fonts, merged title rows, formal yellow/teal headers, black/gray borders, and PNG logos.
 */
class SimpleXLSXGen
{
    protected $sheets = [];
    protected $defaultFont = 'Calibri';
    protected $defaultFontSize = 11;
    protected $headerRow = 0;
    protected $mergeRanges = [];
    protected $centerTitleRows = [];
    protected $headerTheme = 'teal'; // 'teal' | 'yellow'
    protected $logos = []; // [['path' => ..., 'col' => 0, 'row' => 0, 'colOffPx' => 4, 'rowOffPx' => 2, 'heightPx' => 48]]

    public function __construct()
    {
        $this->sheets[] = [
            'name' => 'Sheet1',
            'rows' => []
        ];
    }

    public function setHeaderRow($rowIndex)
    {
        $this->headerRow = (int)$rowIndex;
        return $this;
    }

    public function setFont($fontName, $fontSize = 11)
    {
        $this->defaultFont = (string)$fontName;
        $this->defaultFontSize = (int)$fontSize;
        return $this;
    }

    public function setHeaderTheme($theme)
    {
        $this->headerTheme = ($theme === 'yellow') ? 'yellow' : 'teal';
        return $this;
    }

    public function addMergeCell($range)
    {
        $this->mergeRanges[] = (string)$range;
        return $this;
    }

    public function setCenterTitleRows(array $rowIndices)
    {
        $this->centerTitleRows = array_map('intval', $rowIndices);
        return $this;
    }

    public function addLogo($path, $col = 0, $row = 0, $colOffPx = 4, $rowOffPx = 2, $heightPx = 48)
    {
        if (is_string($path) && file_exists($path)) {
            $this->logos[] = [
                'path'     => $path,
                'col'      => (int)$col,
                'row'      => (int)$row,
                'colOffPx' => (int)$colOffPx,
                'rowOffPx' => (int)$rowOffPx,
                'heightPx' => (int)$heightPx
            ];
        }
        return $this;
    }

    public static function fromArray(array $rows, $sheetName = null)
    {
        $xlsx = new self();
        if ($sheetName) {
            $xlsx->sheets[0]['name'] = $sheetName;
        }
        $xlsx->sheets[0]['rows'] = $rows;
        return $xlsx;
    }

    public function addSheet(array $rows, $name = null)
    {
        $this->sheets[] = [
            'name' => $name ?: 'Sheet' . (count($this->sheets) + 1),
            'rows' => $rows
        ];
        return $this;
    }

    public function downloadAs($filename)
    {
        $content = (string) $this;
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: ' . strlen($content));
        header('Cache-Control: max-age=0');
        header('Pragma: public');
        echo $content;
        exit;
    }

    public function __toString()
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        if ($zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return '';
        }

        $sharedStrings = [];
        $hasLogos = !empty($this->logos);
        $isYellow = ($this->headerTheme === 'yellow');

        // 1. Process Sheets
        foreach ($this->sheets as $sheetIndex => $sheet) {
            $colWidths = [];
            foreach ($sheet['rows'] as $rIdx => $row) {
                if ($this->headerRow > 0 && $rIdx < $this->headerRow) {
                    continue;
                }
                $cIdx = 0;
                foreach ($row as $cellVal) {
                    $len = mb_strlen((string)$cellVal, 'UTF-8');
                    if (!isset($colWidths[$cIdx]) || $len > $colWidths[$cIdx]) {
                        $colWidths[$cIdx] = $len;
                    }
                    $cIdx++;
                }
            }

            $sheetXML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
            $sheetXML .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' . "\n";

            $sheetXML .= '<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>' . "\n";

            if (!empty($colWidths)) {
                $sheetXML .= '<cols>' . "\n";
                foreach ($colWidths as $cIdx => $maxLen) {
                    $width = min(max($maxLen + 5, 10), 44);
                    $colNum = $cIdx + 1;
                    $sheetXML .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>' . "\n";
                }
                $sheetXML .= '</cols>' . "\n";
            }

            $sheetXML .= '<sheetData>' . "\n";

            foreach ($sheet['rows'] as $rIdx => $row) {
                $rowNum = $rIdx + 1;
                $rowAttr = '';
                if ($rIdx === $this->headerRow) {
                    $rowAttr = ' ht="30" customHeight="1"';
                } elseif (in_array($rIdx, $this->centerTitleRows, true)) {
                    $rowAttr = ' ht="22" customHeight="1"';
                }
                $sheetXML .= '<row r="' . $rowNum . '"' . $rowAttr . '>' . "\n";

                $cIdx = 0;
                foreach ($row as $cellVal) {
                    $colLetter = $this->num2col($cIdx);
                    $cellRef = $colLetter . $rowNum;

                    $styleIdx = 0;
                    if ($rIdx === $this->headerRow) {
                        $styleIdx = 1; // Table header
                    } elseif ($rIdx > $this->headerRow) {
                        $styleIdx = 2; // Table body cell
                    } elseif (in_array($rIdx, $this->centerTitleRows, true)) {
                        $styleIdx = 5; // Centered bold title row
                    } elseif ($rIdx === 0 && $this->headerRow > 0) {
                        $styleIdx = 3; // Left-aligned bold title row
                    } elseif ($this->headerRow > 0 && trim((string)$cellVal) !== '' && ($cIdx === 0 || $cIdx === 2)) {
                        // Label metadata (kolom 0 / kolom 2 pada baris info)
                        $styleIdx = ($cIdx === 0) ? 4 : 0;
                    }

                    if (is_int($cellVal) || is_float($cellVal)) {
                        $sheetXML .= '<c r="' . $cellRef . '" s="' . $styleIdx . '"><v>' . $cellVal . '</v></c>';
                    } else {
                        $strVal = (string) $cellVal;
                        $sIdx = array_search($strVal, $sharedStrings, true);
                        if ($sIdx === false) {
                            $sharedStrings[] = $strVal;
                            $sIdx = count($sharedStrings) - 1;
                        }
                        $sheetXML .= '<c r="' . $cellRef . '" t="s" s="' . $styleIdx . '"><v>' . $sIdx . '</v></c>';
                    }
                    $cIdx++;
                }

                $sheetXML .= '</row>' . "\n";
            }

            $sheetXML .= '</sheetData>' . "\n";

            if ($sheetIndex === 0 && !empty($this->mergeRanges)) {
                $sheetXML .= '<mergeCells count="' . count($this->mergeRanges) . '">' . "\n";
                foreach ($this->mergeRanges as $mr) {
                    $sheetXML .= '  <mergeCell ref="' . htmlspecialchars($mr, ENT_XML1, 'UTF-8') . '"/>' . "\n";
                }
                $sheetXML .= '</mergeCells>' . "\n";
            }

            $sheetXML .= '<pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/>' . "\n";

            if ($sheetIndex === 0 && $hasLogos) {
                $sheetXML .= '<drawing r:id="rId1"/>' . "\n";
            }

            $sheetXML .= '</worksheet>';
            $zip->addFromString('xl/worksheets/sheet' . ($sheetIndex + 1) . '.xml', $sheetXML);
        }

        // 2. Shared Strings XML
        $ssXML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $ssXML .= '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($sharedStrings) . '" uniqueCount="' . count($sharedStrings) . '">' . "\n";
        foreach ($sharedStrings as $str) {
            $clean = htmlspecialchars($str, ENT_XML1, 'UTF-8');
            $ssXML .= '<si><t>' . $clean . '</t></si>' . "\n";
        }
        $ssXML .= '</sst>';
        $zip->addFromString('xl/sharedStrings.xml', $ssXML);

        // 3. Styles XML
        $fontName = htmlspecialchars($this->defaultFont, ENT_XML1, 'UTF-8');
        $fontSz   = (int)$this->defaultFontSize;
        $hdrFontColor = $isYellow ? 'FF000000' : 'FFFFFFFF';
        $hdrFillColor = $isYellow ? 'FFFFFF00' : 'FF159B98';
        $borderColor  = $isYellow ? 'FF000000' : 'FFD0D7DE';

        $styleXML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $styleXML .= '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . "\n";
        $styleXML .= '  <fonts count="4">' . "\n";
        $styleXML .= '    <font><sz val="' . $fontSz . '"/><name val="' . $fontName . '"/></font>' . "\n";
        $styleXML .= '    <font><b/><sz val="' . $fontSz . '"/><color rgb="' . $hdrFontColor . '"/><name val="' . $fontName . '"/></font>' . "\n";
        $styleXML .= '    <font><b/><sz val="12"/><color rgb="FF000000"/><name val="' . $fontName . '"/></font>' . "\n";
        $styleXML .= '    <font><b/><sz val="' . $fontSz . '"/><color rgb="FF000000"/><name val="' . $fontName . '"/></font>' . "\n";
        $styleXML .= '  </fonts>' . "\n";
        $styleXML .= '  <fills count="3">' . "\n";
        $styleXML .= '    <fill><patternFill patternType="none"/></fill>' . "\n";
        $styleXML .= '    <fill><patternFill patternType="gray125"/></fill>' . "\n";
        $styleXML .= '    <fill><patternFill patternType="solid"><fgColor rgb="' . $hdrFillColor . '"/></patternFill></fill>' . "\n";
        $styleXML .= '  </fills>' . "\n";
        $styleXML .= '  <borders count="2">' . "\n";
        $styleXML .= '    <border><left/><right/><top/><bottom/></border>' . "\n";
        $styleXML .= '    <border>' . "\n";
        $styleXML .= '      <left style="thin"><color rgb="' . $borderColor . '"/></left>' . "\n";
        $styleXML .= '      <right style="thin"><color rgb="' . $borderColor . '"/></right>' . "\n";
        $styleXML .= '      <top style="thin"><color rgb="' . $borderColor . '"/></top>' . "\n";
        $styleXML .= '      <bottom style="thin"><color rgb="' . $borderColor . '"/></bottom>' . "\n";
        $styleXML .= '    </border>' . "\n";
        $styleXML .= '  </borders>' . "\n";
        $styleXML .= '  <cellXfs count="6">' . "\n";
        $styleXML .= '    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" applyFont="1"/>' . "\n";
        $styleXML .= '    <xf numFmtId="0" fontId="1" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' . "\n";
        $styleXML .= '    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>' . "\n";
        $styleXML .= '    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" applyFont="1"/>' . "\n";
        $styleXML .= '    <xf numFmtId="0" fontId="3" fillId="0" borderId="0" applyFont="1"/>' . "\n";
        $styleXML .= '    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' . "\n";
        $styleXML .= '  </cellXfs>' . "\n";
        $styleXML .= '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styleXML);

        // 4. Optional Drawings / Logos on sheet1
        if ($hasLogos) {
            $drawXML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
            $drawXML .= '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">' . "\n";
            $drawRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
            $drawRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n";

            $picId = 1;
            foreach ($this->logos as $logo) {
                $imgInfo = @getimagesize($logo['path']);
                $wPx = $imgInfo ? (int)$imgInfo[0] : 100;
                $hPx = $imgInfo ? (int)$imgInfo[1] : 100;
                $targetH = max(16, (int)$logo['heightPx']);
                $targetW = (int)round(($wPx / max(1, $hPx)) * $targetH);

                $cx = $targetW * 9525;
                $cy = $targetH * 9525;
                $colOff = (int)$logo['colOffPx'] * 9525;
                $rowOff = (int)$logo['rowOffPx'] * 9525;
                $mediaName = 'image' . $picId . '.png';

                $zip->addFile($logo['path'], 'xl/media/' . $mediaName);

                $drawRels .= '  <Relationship Id="rId' . $picId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/' . $mediaName . '"/>' . "\n";

                $drawXML .= '  <xdr:oneCellAnchor>' . "\n";
                $drawXML .= '    <xdr:from><xdr:col>' . $logo['col'] . '</xdr:col><xdr:colOff>' . $colOff . '</xdr:colOff><xdr:row>' . $logo['row'] . '</xdr:row><xdr:rowOff>' . $rowOff . '</xdr:rowOff></xdr:from>' . "\n";
                $drawXML .= '    <xdr:ext cx="' . $cx . '" cy="' . $cy . '"/>' . "\n";
                $drawXML .= '    <xdr:pic>' . "\n";
                $drawXML .= '      <xdr:nvPicPr><xdr:cNvPr id="' . ($picId + 1) . '" name="Logo ' . $picId . '"/><xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr></xdr:nvPicPr>' . "\n";
                $drawXML .= '      <xdr:blipFill><a:blip xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:embed="rId' . $picId . '"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>' . "\n";
                $drawXML .= '      <xdr:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cx . '" cy="' . $cy . '"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr>' . "\n";
                $drawXML .= '    </xdr:pic>' . "\n";
                $drawXML .= '    <xdr:clientData/>' . "\n";
                $drawXML .= '  </xdr:oneCellAnchor>' . "\n";

                $picId++;
            }

            $drawXML .= '</xdr:wsDr>';
            $drawRels .= '</Relationships>';

            $zip->addFromString('xl/drawings/drawing1.xml', $drawXML);
            $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', $drawRels);

            $sheet1Rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
            $sheet1Rels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n";
            $sheet1Rels .= '  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>' . "\n";
            $sheet1Rels .= '</Relationships>';
            $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $sheet1Rels);
        }

        // 5. Workbook XML
        $wbXML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $wbXML .= '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' . "\n";
        $wbXML .= '  <sheets>' . "\n";
        foreach ($this->sheets as $idx => $s) {
            $wbXML .= '    <sheet name="' . htmlspecialchars($s['name'], ENT_XML1, 'UTF-8') . '" sheetId="' . ($idx + 1) . '" r:id="rId' . ($idx + 1) . '"/>' . "\n";
        }
        $wbXML .= '  </sheets>' . "\n";
        $wbXML .= '</workbook>';
        $zip->addFromString('xl/workbook.xml', $wbXML);

        // 6. Workbook Rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $wbRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n";
        foreach ($this->sheets as $idx => $s) {
            $wbRels .= '  <Relationship Id="rId' . ($idx + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . ($idx + 1) . '.xml"/>' . "\n";
        }
        $wbRels .= '  <Relationship Id="rId' . (count($this->sheets) + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' . "\n";
        $wbRels .= '  <Relationship Id="rId' . (count($this->sheets) + 2) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>' . "\n";
        $wbRels .= '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 7. Root Rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $rels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n";
        $rels .= '  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' . "\n";
        $rels .= '</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 8. [Content_Types].xml
        $ctXML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $ctXML .= '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' . "\n";
        $ctXML .= '  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' . "\n";
        $ctXML .= '  <Default Extension="xml" ContentType="application/xml"/>' . "\n";
        if ($hasLogos) {
            $ctXML .= '  <Default Extension="png" ContentType="image/png"/>' . "\n";
            $ctXML .= '  <Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' . "\n";
        }
        $ctXML .= '  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' . "\n";
        $ctXML .= '  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' . "\n";
        $ctXML .= '  <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>' . "\n";
        foreach ($this->sheets as $idx => $s) {
            $ctXML .= '  <Override PartName="/xl/worksheets/sheet' . ($idx + 1) . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' . "\n";
        }
        $ctXML .= '</Types>';
        $zip->addFromString('[Content_Types].xml', $ctXML);

        $zip->close();
        $content = file_get_contents($tempFile);
        @unlink($tempFile);
        return $content;
    }

    protected function num2col($num)
    {
        $num = (int)$num;
        $col = '';
        while ($num >= 0) {
            $col = chr(($num % 26) + 65) . $col;
            $num = intdiv($num, 26) - 1;
        }
        return $col;
    }
}
