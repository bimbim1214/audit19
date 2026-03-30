<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

$out = [];
for ($c = 'A'; $c !== 'AA'; $c++) {
    $val = $df3Sheet->getCell($c . '18')->getValue();
    $calc = $df3Sheet->getCell($c . '18')->getCalculatedValue();
    $out[$c] = [
        'formula' => $val,
        'calculated' => $calc
    ];
}

file_put_contents('test_df3_row18.json', json_encode($out, JSON_PRETTY_PRINT));
