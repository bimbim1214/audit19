<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(2);

foreach (['DF1', 'DF2', 'DF3', 'DF4'] as $type) {
    $df = \App\Models\DesignFactor::where('user_id', $user->id)->where('factor_type', $type)->first();
    if ($df) {
        $df->recalculateResults();
        echo "Recalculated $type\n";
    }
}

// Now check if there are mismatches
$rawSums = \App\Models\DesignFactor::getRawPhase1Sums($user->id);
$scaledSums = \App\Models\DesignFactor::getScaledPhase1($user->id);

$output = json_decode(file_get_contents('test_user_excel_mismatch_final.json'), true); // I didn't save the parsed array, let me just run test_user_excel_calc.php again
