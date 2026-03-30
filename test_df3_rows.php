<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

$out = [];
for ($i = 5; $i <= 40; $i++) {
    $a = $df3Sheet->getCell('A' . $i)->getCalculatedValue();
    $b = $df3Sheet->getCell('B' . $i)->getCalculatedValue();
    $c = $df3Sheet->getCell('C' . $i)->getCalculatedValue();
    $d = $df3Sheet->getCell('D' . $i)->getCalculatedValue();

    // Find where texts reside
    $label = is_string($a) ? $a : (is_string($b) ? $b : (is_string($c) ? $c : ''));
    if (!empty($label)) {
        $out[$i] = $label;
    }
}

file_put_contents('test_df3_rows.json', json_encode($out, JSON_PRETTY_PRINT));
