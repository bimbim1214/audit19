<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\DesignFactor;
use App\Models\DesignFactorItem;
use App\Models\User;

ob_start();

$userId = DesignFactor::selectRaw('user_id, COUNT(*) as cnt')
    ->groupBy('user_id')->orderByDesc('cnt')->value('user_id');
echo "user_id=$userId\n\n";

// RI per DF for EDM01
$codes = ['EDM01','EDM02','EDM03','EDM04','EDM05','APO04'];
echo str_pad("Code",8).str_pad("DF1_RI",10).str_pad("DF2_RI",10).str_pad("DF3_RI",10).str_pad("DF4_RI",10)."RawSum\n";
echo str_repeat("-",55)."\n";

$rawSums = DesignFactor::getRawPhase1Sums($userId);
$scaled  = DesignFactor::getScaledPhase1($userId);
$f50   = !empty($rawSums) ? max(array_values($rawSums)) : 0;
$f51   = !empty($rawSums) ? abs(min(array_values($rawSums))) : 0;
$denom = max($f50, $f51);

foreach ($codes as $code) {
    $ri = [];
    foreach (['DF1','DF2','DF3','DF4'] as $type) {
        $item = DesignFactorItem::whereHas('designFactor', fn($q) =>
            $q->where('user_id',$userId)->where('factor_type',$type)
        )->where('code',$code)->first();
        $ri[$type] = $item ? round((float)$item->relative_importance, 1) : 'N/A';
    }
    $rawF  = $rawSums[$code]  ?? 'N/A';
    $scoreG = $scaled[$code] ?? 'N/A';
    printf("%-8s %8s  %8s  %8s  %8s  rawF=%-8s G=%s\n",
        $code, $ri['DF1'],$ri['DF2'],$ri['DF3'],$ri['DF4'], $rawF, $scoreG);
}

echo "\nF50=$f50  F51=$f51  Denominator=$denom\n";

// DF inputs (just importance values)
echo "\n=== DF Inputs ===\n";
foreach (['DF1','DF2','DF3','DF4'] as $type) {
    $df = DesignFactor::where('user_id',$userId)->where('factor_type',$type)->first();
    if (!$df) { echo "$type: NOT FOUND\n"; continue; }
    echo "$type factor=".round($df->getWeightedFactor(),4)." avg_imp=".round($df->getAverageImportance(),3)."\n";
    foreach ($df->inputs as $key => $inp) {
        $imp = $inp['importance'] ?? $inp['impact'] ?? '?';
        $lik = $inp['likelihood'] ?? '';
        echo "  $key: imp=$imp" . ($lik ? " lik=$lik" : '') . "\n";
    }
}

$out = ob_get_clean();
file_put_contents(__DIR__.'/debug_out.txt', $out);
echo $out;
