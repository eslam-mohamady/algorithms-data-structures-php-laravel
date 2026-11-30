<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\TokenBucket;

$now = 0.0;
$bucket = new TokenBucket(3, 1.0, function () use (&$now) { return $now; });
for ($i = 1; $i <= 4; $i++) {
    echo "request $i: " . ($bucket->allow() ? 'allowed' : 'blocked') . "\n";
}
$now = 2.0;
echo "after 2 seconds: " . ($bucket->allow() ? 'allowed' : 'blocked') . ", left " . $bucket->remaining() . "\n";
