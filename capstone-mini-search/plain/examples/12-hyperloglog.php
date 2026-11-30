<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\HyperLogLog;

$hll = new HyperLogLog();
for ($i = 1; $i <= 5000; $i++) {
    $hll->add("visitor-$i");
    $hll->add("visitor-$i");
}
echo "real: 5000, estimate: " . $hll->count() . "\n";
