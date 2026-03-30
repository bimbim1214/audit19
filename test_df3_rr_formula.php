<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

// Write some crazy values to test if F changes
$df3Sheet->setCellValue('D6', 5);
$df3Sheet->setCellValue('E6', 5);

// recalculate
$calc = PhpOffice\PhpSpreadsheet\Calculation\Calculation::getInstance($spreadsheet);
$calc->clearCalculationCache();

$f6 = $df3Sheet->getCell('F6')->getCalculatedValue();

// Check if F6 has a formula
$formula = $df3Sheet->getCell('F6')->getValue();

$out = [
    'formula' => $formula,
    'calculated' => $f6
];

file_put_contents('test_df3_rr_formula.json', json_encode($out, JSON_PRETTY_PRINT));
