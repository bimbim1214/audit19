<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$inputs = json_decode(file_get_contents('test_user_inputs.json'), true);

$df1Sheet = $spreadsheet->getSheetByName('DF1');
$df1Sheet->setCellValue('D7', $inputs['DF1']['growth']['importance']);
$df1Sheet->setCellValue('D8', $inputs['DF1']['innovation']['importance']);
$df1Sheet->setCellValue('D9', $inputs['DF1']['cost']['importance']);
$df1Sheet->setCellValue('D10', $inputs['DF1']['stability']['importance']);

$df2Sheet = $spreadsheet->getSheetByName('DF2');
for ($i = 1; $i <= 13; $i++) {
    $key = 'EG' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 5 + $i;
    if (isset($inputs['DF2'][$key])) {
        $df2Sheet->setCellValue('D' . $row, $inputs['DF2'][$key]['importance']);
    }
}

$df3Sheet = $spreadsheet->getSheetByName('DF3');
for ($i = 1; $i <= 19; $i++) {
    $key = 'RS' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 5 + $i;
    if (isset($inputs['DF3'][$key])) {
        $df3Sheet->setCellValue('E' . $row, $inputs['DF3'][$key]['impact']); // Changed from D to E
        $df3Sheet->setCellValue('F' . $row, $inputs['DF3'][$key]['likelihood']); // Changed from E to F
    }
}

$df4Sheet = $spreadsheet->getSheetByName('DF4');
for ($i = 1; $i <= 20; $i++) {
    $key = 'IT' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 5 + $i;
    if (isset($inputs['DF4'][$key])) {
        $df4Sheet->setCellValue('E' . $row, $inputs['DF4'][$key]['importance']);
    }
}

$canvasSheet = $spreadsheet->getSheetByName('Canvas');

$output = [];
for ($row = 10; $row <= 49; $row++) {
    $code = $canvasSheet->getCell('A' . $row)->getCalculatedValue();
    if (empty($code))
        continue;
    $objCode = substr($code, 0, 5);
    if (!in_array(substr($objCode, 0, 3), ['EDM', 'APO', 'BAI', 'DSS', 'MEA'])) {
        continue;
    }

    $raw = round($canvasSheet->getCell('F' . $row)->getCalculatedValue(), 2);
    $scaled = round($canvasSheet->getCell('G' . $row)->getCalculatedValue(), 2);
    $output[$objCode] = ['raw' => $raw, 'scaled' => $scaled];
}

$users = json_decode(file_get_contents('test_all_users.json'), true);
$webRaw = $users[0]['raw'];
$webScaled = $users[0]['scaled'];

$mismatches = [];
$matchCount = 0;
foreach ($output as $code => $excel) {
    if ($excel['raw'] != $webRaw[$code] || $excel['scaled'] != $webScaled[$code]) {
        $mismatches[$code] = [
            'excel_raw' => $excel['raw'],
            'web_raw' => $webRaw[$code],
            'excel_scaled' => $excel['scaled'],
            'web_scaled' => $webScaled[$code],
        ];
    } else {
        $matchCount++;
    }
}

$final = [
    'matches' => $matchCount,
    'mismatches' => $mismatches
];

file_put_contents('test_user_excel_mismatch_final.json', json_encode($final, JSON_PRETTY_PRINT));
