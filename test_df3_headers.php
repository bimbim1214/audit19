<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

$out = [];
for ($c = 'A'; $c !== 'G'; $c++) {
    $out[$c] = $df3Sheet->getCell($c . '5')->getCalculatedValue();
}

file_put_contents('test_df3_headers.json', json_encode($out, JSON_PRETTY_PRINT));
