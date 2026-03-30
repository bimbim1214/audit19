<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

$out = [];
for ($i = 18; $i <= 36; $i++) {
    $out[$i] = $df3Sheet->getCell('A' . $i)->getCalculatedValue();
}

file_put_contents('test_df3_labels.json', json_encode($out, JSON_PRETTY_PRINT));
