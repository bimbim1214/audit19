<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use PhpOffice\PhpSpreadsheet\IOFactory;

$user = \App\Models\User::find(2);

// Let's get the user's exact inputs for DF1, DF2, DF3, DF4
$df1 = \App\Models\DesignFactor::where('user_id', 2)->where('factor_type', 'DF1')->first();
$df2 = \App\Models\DesignFactor::where('user_id', 2)->where('factor_type', 'DF2')->first();
$df3 = \App\Models\DesignFactor::where('user_id', 2)->where('factor_type', 'DF3')->first();
$df4 = \App\Models\DesignFactor::where('user_id', 2)->where('factor_type', 'DF4')->first();

file_put_contents('test_user_inputs.json', json_encode([
    'DF1' => $df1 ? $df1->inputs : null,
    'DF2' => $df2 ? $df2->inputs : null,
    'DF3' => $df3 ? $df3->inputs : null,
    'DF4' => $df4 ? $df4->inputs : null,
], JSON_PRETTY_PRINT));
echo "Saved inputs.";
