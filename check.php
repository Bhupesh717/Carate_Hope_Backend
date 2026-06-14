<?php
$p = App\Models\Product::first();
echo "Count: " . count(App\Models\Product::all()) . "\n";
echo "Local prices of first product:\n";
var_dump($p->local_prices);
