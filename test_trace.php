<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');

$inputs = json_decode(file_get_contents('test_user_inputs.json'), true);

$df1Sheet = $spreadsheet->getSheetByName('DF1');
$df1Sheet->setCellValue('D18', $inputs['DF1']['growth']['importance']);
$df1Sheet->setCellValue('D19', $inputs['DF1']['innovation']['importance']);
$df1Sheet->setCellValue('D20', $inputs['DF1']['cost']['importance']);
$df1Sheet->setCellValue('D21', $inputs['DF1']['stability']['importance']);

$df2Sheet = $spreadsheet->getSheetByName('DF2');
for ($i = 1; $i <= 13; $i++) {
    $key = 'EG' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 17 + $i;
    if (isset($inputs['DF2'][$key])) {
        $df2Sheet->setCellValue('D' . $row, $inputs['DF2'][$key]['importance']);
    }
}

$df3Sheet = $spreadsheet->getSheetByName('DF3');
for ($i = 1; $i <= 19; $i++) {
    $key = 'RS' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 17 + $i;
    if (isset($inputs['DF3'][$key])) {
        $df3Sheet->setCellValue('D' . $row, $inputs['DF3'][$key]['impact']);
        $df3Sheet->setCellValue('E' . $row, $inputs['DF3'][$key]['likelihood']);
    }
}

$df4Sheet = $spreadsheet->getSheetByName('DF4');
for ($i = 1; $i <= 20; $i++) {
    $key = 'IT' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $row = 19 + $i;
    if (isset($inputs['DF4'][$key])) {
        $df4Sheet->setCellValue('E' . $row, $inputs['DF4'][$key]['importance']);
    }
}

$canvasSheet = $spreadsheet->getSheetByName('Canvas');

$targetRow = 15;
for ($r = 10; $r <= 50; $r++) {
    if (str_starts_with($canvasSheet->getCell('A' . $r)->getCalculatedValue() ?? '', 'APO06')) {
        $targetRow = $r;
        break;
    }
}

$df1_excel = $canvasSheet->getCell('B' . $targetRow)->getCalculatedValue();
$df2_excel = $canvasSheet->getCell('C' . $targetRow)->getCalculatedValue();
$df3_excel = $canvasSheet->getCell('D' . $targetRow)->getCalculatedValue();
$df4_excel = $canvasSheet->getCell('E' . $targetRow)->getCalculatedValue();

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(2);

$df1_php = \App\Models\DesignFactorItem::whereHas('designFactor', function ($q) use ($user) {
    $q->where('user_id', $user->id)->where('factor_type', 'DF1');
})->where('code', 'APO06')->first()->relative_importance ?? 0;

$df2_php = \App\Models\DesignFactorItem::whereHas('designFactor', function ($q) use ($user) {
    $q->where('user_id', $user->id)->where('factor_type', 'DF2');
})->where('code', 'APO06')->first()->relative_importance ?? 0;

$df3_php = \App\Models\DesignFactorItem::whereHas('designFactor', function ($q) use ($user) {
    $q->where('user_id', $user->id)->where('factor_type', 'DF3');
})->where('code', 'APO06')->first()->relative_importance ?? 0;

$df4_php = \App\Models\DesignFactorItem::whereHas('designFactor', function ($q) use ($user) {
    $q->where('user_id', $user->id)->where('factor_type', 'DF4');
})->where('code', 'APO06')->first()->relative_importance ?? 0;

$out = [
    'APO06_excel' => [
        'DF1' => $df1_excel,
        'DF2' => $df2_excel,
        'DF3' => $df3_excel,
        'DF4' => $df4_excel,
        'sum' => $df1_excel + $df2_excel + $df3_excel + $df4_excel
    ],
    'APO06_php' => [
        'DF1' => $df1_php,
        'DF2' => $df2_php,
        'DF3' => $df3_php,
        'DF4' => $df4_php,
        'sum' => $df1_php + $df2_php + $df3_php + $df4_php
    ]
];

file_put_contents('test_trace.json', json_encode($out, JSON_PRETTY_PRINT));
