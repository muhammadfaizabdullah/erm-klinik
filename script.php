<?php
$files = [
    'c:/laragon/www/erm/pages/datapasien.php',
    'c:/laragon/www/erm/pages/data_pasien_asuransi.php',
    'c:/laragon/www/erm/pages/js/datatransaksi.php',
    'c:/laragon/www/erm/pages/datasupplier.php',
    'c:/laragon/www/erm/pages/js/datatindakan.php',
    'c:/laragon/www/erm/pages/riwayat/riwayatmedis.php',
    'c:/laragon/www/erm/pages/perawatan_pasien.php',
    'c:/laragon/www/erm/pages/farmasi/farmasi.php',
    'c:/laragon/www/erm/pages/datalaborat.php',
    'c:/laragon/www/erm/pages/dataobat.php',
    'c:/laragon/www/erm/pages/aturan_pakai/aturan_pakai.php',
    'c:/laragon/www/erm/pages/datadiagnosa/diagnosa.php',
    'c:/laragon/www/erm/pages/kasir/kasir.php'
];

foreach ($files as $f) {
    if (file_exists($f)) {
        $content = file_get_contents($f);
        
        // This regex looks for: div -> First -> Prev -> PageInfo -> Next -> Last
        $pattern = '/(<div class="[^"]*-pagination-row[^"]*">)\s*<button class="([^"]*)" id="([^"]*)BtnFirst">.*?<button class="\2" id="\3BtnPrev">.*?<span class="([^"]*)" id="([^"]*)PageInfo">.*?<button class="\2" id="\3BtnNext">.*?<button class="\2" id="\3BtnLast">.*?<\/button>\s*<\/div>/s';
        
        if (preg_match($pattern, $content, $matches)) {
            $divTag = $matches[1];
            $btnClass = $matches[2];
            $btnIdPrefix = $matches[3];
            $spanClass = $matches[4];
            $spanIdPrefix = $matches[5];
            
            // New order: PageInfo -> Prev -> First -> Next -> Last
            $newBlock = $divTag . "\n        <span class=\"$spanClass\" id=\"{$spanIdPrefix}PageInfo\">Page 1 of 1</span>\n        <button class=\"$btnClass\" id=\"{$btnIdPrefix}BtnPrev\">&#8249;</button>\n        <button class=\"$btnClass\" id=\"{$btnIdPrefix}BtnFirst\">&#171;</button>\n        <button class=\"$btnClass\" id=\"{$btnIdPrefix}BtnNext\">&#8250;</button>\n        <button class=\"$btnClass\" id=\"{$btnIdPrefix}BtnLast\">&#187;</button>\n    </div>";
            
            $content = preg_replace($pattern, $newBlock, $content);
            file_put_contents($f, $content);
            echo "Fixed $f\n";
        } else {
            echo "Pattern not found in $f\n";
        }
    }
}
