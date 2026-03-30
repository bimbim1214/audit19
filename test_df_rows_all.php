<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');

$out = [];

$df1Sheet = $spreadsheet->getSheetByName('DF1');
for ($i = 15; $i <= 25; $i++) {
    $out['DF1'][$i] = $df1Sheet->getCell('B' . $i)->getCalculatedValue();
}

$df2Sheet = $spreadsheet->getSheetByName('DF2');
for ($i = 15; $i <= 35; $i++) {
    $out['DF2'][$i] = $df2Sheet->getCell('B' . $i)->getCalculatedValue();
}

$df4Sheet = $spreadsheet->getSheetByName('DF4');
for ($i = 15; $i <= 40; $i++) {
    $out['DF4'][$i] = $df4Sheet->getCell('B' . $i)->getCalculatedValue();
}

file_put_contents('test_df_rows_all.json', json_encode($out, JSON_PRETTY_PRINT));
