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

// Columns for objectives starts at G (1) probably?? No, let's just read D43 onwards: Table "Calculated Results"
// D43 is EDM01, E43 is score, F43 is baseline, G43 is RI
$out = [];
for ($r = 43; $r <= 82; $r++) {
    $code = $df3Sheet->getCell('D' . $r)->getCalculatedValue();
    if (!empty($code)) {
        $objCode = substr($code, 0, 5);
        if (in_array(substr($objCode, 0, 3), ['EDM', 'APO', 'BAI', 'DSS', 'MEA'])) {
            $excelScore = $df3Sheet->getCell('E' . $r)->getCalculatedValue();
            $excelBase = $df3Sheet->getCell('F' . $r)->getCalculatedValue();
            $excelRi = $df3Sheet->getCell('G' . $r)->getCalculatedValue();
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
            'score' => $item->score,
            'base' => $item->baseline_score,
            'ri' => $item->relative_importance
        ];
    }
}

file_put_contents('test_df3_comparison.json', json_encode($out, JSON_PRETTY_PRINT));
