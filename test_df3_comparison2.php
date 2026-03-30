<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');

$inputs = json_decode(file_get_contents('test_user_inputs.json'), true);

$df3Sheet = $spreadsheet->getSheetByName('DF3');

for ($i = 1; $i <= 19; $i++) {
    $key = 'RS' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 17 + $i;
    if (isset($inputs['DF3'][$key])) {
        $df3Sheet->setCellValue('D' . $row, $inputs['DF3'][$key]['impact']);
        $df3Sheet->setCellValue('E' . $row, $inputs['DF3'][$key]['likelihood']);
    }
}

$out = [];
// Find where EDM01 is in the sheet
for ($r = 10; $r <= 100; $r++) {
    for ($c = 'A'; $c !== 'K'; $c++) {
        $val = $df3Sheet->getCell($c . $r)->getCalculatedValue();
        if (is_string($val) && str_starts_with($val, 'EDM01')) {
            echo "Found EDM01 at $c$r\n";
            // dump the next few cols
            $score = $df3Sheet->getCell(chr(ord($c) + 1) . $r)->getCalculatedValue();
            $base = $df3Sheet->getCell(chr(ord($c) + 2) . $r)->getCalculatedValue();
            $ri = $df3Sheet->getCell(chr(ord($c) + 3) . $r)->getCalculatedValue();
            echo "Score=$score, Base=$base, RI=$ri\n";
            break 2;
        }
    }
}
