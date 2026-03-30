<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('excel/Project-COBIT-2019-Design-Toolkit.xlsx');
$df3Sheet = $spreadsheet->getSheetByName('DF3');

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$mapping = \App\Utils\CobitData::getDF3Mapping();

$out = [];
foreach ($mapping as $code => $mapRow) {
    if ($code !== 'EDM01')
        continue;

    // Excel mapping for EDM01 (Row 43 in DF3 sheet usually)
    // Actually, mapping in DF3 happens by looking up the "Mapping Risk Scenarios" table
    // Let's find EDM01 mapping in excel
    // Usually it's in sheet 'Mapping Design Factors' or computed
    $mapSheet = $spreadsheet->getSheetByName('Map DF3');
    if (!$mapSheet)
        $mapSheet = $spreadsheet->getSheetByName('Mapping Risk Scenarios');
    if (!$mapSheet)
        $mapSheet = $spreadsheet->getSheetByName('DF3 Mapping'); // check actual name

    $out['php_edm01'] = $mapRow;
    break;
}

$sheetNames = $spreadsheet->getSheetNames();
$out['sheets'] = $sheetNames;

file_put_contents('test_df3_mapping.json', json_encode($out, JSON_PRETTY_PRINT));
