<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $users = \App\Models\User::all();
    $out = [];
    foreach ($users as $u) {
        $dfs = \App\Models\DesignFactor::where('user_id', $u->id)->get();
        if ($dfs->count() > 0) {
            $rawSums = \App\Models\DesignFactor::getRawPhase1Sums($u->id);
            $scaledSums = \App\Models\DesignFactor::getScaledPhase1($u->id);

            $firstDF1 = \App\Models\DesignFactor::where('user_id', $u->id)->where('factor_type', 'DF1')->first();
            $items = $firstDF1 ? $firstDF1->items->count() : 0;

            $out[] = [
                'id' => $u->id,
                'email' => $u->email,
                'df_count' => $dfs->count(),
                'df1_items' => $items,
                'raw' => $rawSums,
                'scaled' => $scaledSums,
            ];
        }
    }
    file_put_contents('test_all_users.json', json_encode($out, JSON_PRETTY_PRINT));
    echo "Success.";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
