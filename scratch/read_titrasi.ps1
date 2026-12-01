$xl = New-Object -ComObject Excel.Application
$xl.Visible = $false
$xl.DisplayAlerts = $false
$wb = $xl.Workbooks.Open('C:\Users\ASUS\OneDrive\Dokumen\Magang BPOM\Data BPOM\Format Parameter Pengujian\Kosmetik\Kimia\Titrasi.xls')
foreach ($ws in $wb.Worksheets) {
    Write-Output "=== SHEET: $($ws.Name) ==="
    $used = $ws.UsedRange
    $rows = [Math]::Min($used.Rows.Count, 120)
    $cols = [Math]::Min($used.Columns.Count, 20)
    for ($r = 1; $r -le $rows; $r++) {
        $line = @()
        for ($c = 1; $c -le $cols; $c++) {
            $cell = $ws.Cells.Item($r, $c)
            $val = $cell.Text
            $frm = $cell.Formula
            if ($val -ne "" -or ($frm -is [string] -and $frm.StartsWith("="))) {
                if ($frm -is [string] -and $frm.StartsWith("=")) {
                    $line += "R${r}C${c}:$frm [val:$val]"
                } else {
                    $line += "R${r}C${c}:$val"
                }
            }
        }
        if ($line.Count -gt 0) {
            Write-Output ("  " + ($line -join " | "))
        }
    }
}
$wb.Close($false)
$xl.Quit()
[System.Runtime.Interopservices.Marshal]::ReleaseComObject($xl) | Out-Null
