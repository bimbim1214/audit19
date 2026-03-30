<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

$inputs = json_decode(file_get_contents('test_user_inputs.json'), true);
for ($i = 1; $i <= 19; $i++) {
    $key = 'RS' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 17 + $i;
    if (isset($inputs['DF3'][$key])) {
        $df3Sheet->setCellValue('D' . $row, $inputs['DF3'][$key]['impact']);
        $df3Sheet->setCellValue('E' . $row, $inputs['DF3'][$key]['likelihood']);
    }
}

$out = [];
for ($i = 1; $i <= 19; $i++) {
    $row = 17 + $i;
    $impact = $df3Sheet->getCell('D' . $row)->getCalculatedValue();
    $likelihood = $df3Sheet->getCell('E' . $row)->getCalculatedValue();
    $riskRating = $df3Sheet->getCell('F' . $row)->getCalculatedValue(); // is it F?

    $out['RS' . str_pad($i, 2, '0', STR_PAD_LEFT)] = [
        'impact' => $impact,
        'likelihood' => $likelihood,
        'calculated_risk_rating' => $riskRating,
    ];
}

file_put_contents('test_df3_riskrating.json', json_encode($out, JSON_PRETTY_PRINT));
