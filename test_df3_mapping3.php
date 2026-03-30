<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');

$mapSheet = $spreadsheet->getSheetByName('DF3map');
if (!$mapSheet) {
    echo "NO MAP SHEET DF3map\n";
    $names = $spreadsheet->getSheetNames();
    echo "Sheets: " . implode(", ", $names) . "\n";
    $mapSheet = $spreadsheet->getSheetByName('Mapping Risk Scenarios');
}

if ($mapSheet) {
    $out = [];
    for ($r = 1; $r <= 60; $r++) {
        $rowStr = [];
        for ($c = 'A'; $c !== 'U'; $c++) {
            $val = $mapSheet->getCell($c . $r)->getCalculatedValue();
            $rowStr[] = $val;
        }
        $out[] = $rowStr;
    }
    file_put_contents('test_df3_mapping.json', json_encode($out, JSON_PRETTY_PRINT));
}
