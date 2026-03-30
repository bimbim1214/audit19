<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

$out = [];
for ($i = 1; $i <= 5; $i++) {
    $row = 17 + $i;
    $formula = $df3Sheet->getCell('F' . $row)->getValue();
    $out['RS' . str_pad($i, 2, '0', STR_PAD_LEFT)] = $formula;
}

file_put_contents('test_df3_riskrating_clean.json', json_encode($out, JSON_PRETTY_PRINT));
