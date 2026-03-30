<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df1Sheet = $spreadsheet->getSheetByName('DF1');

$out = [];
for ($i = 22; $i <= 30; $i++) {
    // Score column:
    $formula = $df1Sheet->getCell('C' . $i)->getValue(); // Column C for score?
    $calc = $df1Sheet->getCell('C' . $i)->getCalculatedValue();
    $out[$i] = [
        'formula' => $formula,
        'calculated' => $calc
    ];
}

file_put_contents('test_df1_formulas.json', json_encode($out, JSON_PRETTY_PRINT));
