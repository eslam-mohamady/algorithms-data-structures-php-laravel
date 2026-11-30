<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\ConsistentHashRing;

$keys = [];
for ($i = 1; $i <= 100; $i++) {
    $keys[] = "page-$i";
}
$ring = new ConsistentHashRing();
foreach (['cache-a', 'cache-b', 'cache-c'] as $s) {
    $ring->addServer($s);
}
$before = [];
foreach ($keys as $k) {
    $before[$k] = $ring->getServer($k);
}
$ring->addServer('cache-d');
$moved = 0;
foreach ($keys as $k) {
    if ($ring->getServer($k) !== $before[$k]) {
        $moved++;
    }
}
echo "moved $moved of 100 keys after adding a 4th server\n";
