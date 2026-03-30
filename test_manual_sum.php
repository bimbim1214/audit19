<?php
$inputs = json_decode(file_get_contents('test_user_inputs.json'), true);
$map = [3, 2, 3, 0, 0, 0, 2, 0, 0, 0, 0, 0, 3, 2, 0, 0, 2, 2, 2];

$sum = 0;
foreach ($map as $idx => $weight) {
    if ($weight == 0)
        continue;

    $rs_num = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
    $key = 'RS' . $rs_num;

    $imp = $inputs['DF3'][$key]['impact'] ?? 3;
    $lik = $inputs['DF3'][$key]['likelihood'] ?? 3;
    $score = $imp * $lik;

    $product = $weight * $score;
    $sum += $product;

    echo "$key: w=$weight, imp=$imp, lik=$lik, score=$score, prod=$product | running_sum=$sum\n";
}
echo "TOTAL: $sum\n";
