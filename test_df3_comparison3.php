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
for ($r = 35; $r <= 74; $r++) {
    $code = $df3Sheet->getCell('A' . $r)->getCalculatedValue();
    if (!empty($code)) {
        $objCode = substr($code, 0, 5);
        if (in_array(substr($objCode, 0, 3), ['EDM', 'APO', 'BAI', 'DSS', 'MEA'])) {
            $excelScore = floatval($df3Sheet->getCell('B' . $r)->getCalculatedValue());
            $excelBase = floatval($df3Sheet->getCell('C' . $r)->getCalculatedValue());
            $excelRi = floatval($df3Sheet->getCell('D' . $r)->getCalculatedValue());
            $out[$objCode] = [
                'excel' => ['score' => $excelScore, 'base' => $excelBase, 'ri' => $excelRi]
            ];
        }
    }
}

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(2);

$df3_items = \App\Models\DesignFactorItem::whereHas('designFactor', function ($q) use ($user) {
    $q->where('user_id', $user->id)->where('factor_type', 'DF3');
})->get();

foreach ($df3_items as $item) {
    if (isset($out[$item->code])) {
        $out[$item->code]['php'] = [
            'score' => floatval($item->score),
            'base' => floatval($item->baseline_score),
            'ri' => floatval($item->relative_importance)
        ];
    }
}

file_put_contents('test_df3_comparison.json', json_encode($out, JSON_PRETTY_PRINT));
