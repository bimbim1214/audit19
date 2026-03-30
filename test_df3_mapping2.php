<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$mapSheet = $spreadsheet->getSheetByName('DF3map');

// In DF3map, rows usually start around 6 or 7 for GMOs. Let's find EDM01.
// The columns for RS01 to RS19 are usually C to U (or similar).
$out = [];
for ($r = 5; $r <= 50; $r++) {
    $code = $mapSheet->getCell('A' . $r)->getCalculatedValue() ?? $mapSheet->getCell('B' . $r)->getCalculatedValue();
    if (is_string($code) && str_starts_with($code, 'EDM01')) {
        // Read the next 19 columns
        $startCol = 'C';
        // find where RS01 starts in row 4 or 5
        for ($c = 'B'; $c !== 'Z'; $c++) {
            $hdr = $mapSheet->getCell($c . '5')->getCalculatedValue();
            if ($hdr === 1 || str_starts_with((string) $hdr, 'RS01')) {
                $startCol = $c;
                break;
            }
        }

        $rowMap = [];
        $currCol = $startCol;
        for ($i = 0; $i < 19; $i++) {
            $rowMap[] = $mapSheet->getCell($currCol . $r)->getCalculatedValue() ?: 0;
            $currCol++;
        }
        $out['excel_edm01'] = $rowMap;
        break;
    }
}

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$mapping = \App\Utils\CobitData::getDF3Mapping();
foreach ($mapping as $code => $mapRow) {
    if ($code === 'EDM01') {
        $out['php_edm01'] = $mapRow;
        break;
    }
}

file_put_contents('test_df3_mapping.json', json_encode($out, JSON_PRETTY_PRINT));
