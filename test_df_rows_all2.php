<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');

$out = [];

foreach (['DF1', 'DF2', 'DF4'] as $sheetName) {
    $sheet = $spreadsheet->getSheetByName($sheetName);
    for ($i = 6; $i <= 30; $i++) {
        $a = $sheet->getCell('A' . $i)->getCalculatedValue();
        $b = $sheet->getCell('B' . $i)->getCalculatedValue();
        $c = $sheet->getCell('C' . $i)->getCalculatedValue();

        $label = is_string($a) ? $a : (is_string($b) ? $b : (is_string($c) ? $c : ''));
        if (!empty($label)) {
            $out[$sheetName][$i] = $label;
        }
    }
}

file_put_contents('test_df_rows_all2.json', json_encode($out, JSON_PRETTY_PRINT));
