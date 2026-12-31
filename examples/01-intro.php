<?php
$cart = [
    ['name' => 'Coffee', 'price' => 120, 'count' => 2],
    ['name' => 'Tea', 'price' => 80, 'count' => 0],
    ['name' => 'Cocoa', 'price' => 95, 'count' => 3],
];

$total = 0;
foreach ($cart as $i => $item) {
    if ($item['count'] === 0) {
        continue; // skip
    }
    $sum = $item['price'] * $item['count'];
    $total += $sum;
    echo $i + 1, ". {$item['name']}: $sum\n";
}

$discount = match (true) {
    $total >= 1000 => 15,
    $total >= 500 => 10,
    default => 0,
};
echo "Total: $total, discount: $discount%\n";
