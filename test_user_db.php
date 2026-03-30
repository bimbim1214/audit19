<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::first(); // get the first user

$rawSums = \App\Models\DesignFactor::getRawPhase1Sums($user->id);
$scaledSums = \App\Models\DesignFactor::getScaledPhase1($user->id);

$output = [
    'raw' => $rawSums,
    'scaled' => $scaledSums,
    'dfs' => []
];

foreach (['DF1', 'DF2', 'DF3', 'DF4'] as $type) {
    $df = \App\Models\DesignFactor::where('user_id', $user->id)->where('factor_type', $type)->first();
    if ($df) {
        $output['dfs'][$type] = [
            'inputs' => $df->inputs,
            'items' => $df->items->map(function ($i) {
                return ['code' => $i->code, 'ri' => $i->relative_importance]; })->toArray()
        ];
    }
}

file_put_contents('test_user_db.json', json_encode($output, JSON_PRETTY_PRINT));
