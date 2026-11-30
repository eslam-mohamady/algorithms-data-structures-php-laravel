<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\LruCache;

$cache = new LruCache(2);
$cache->put('a', 1);
$cache->put('b', 2);
$cache->get('a');
$cache->put('c', 3);
echo implode(', ', $cache->keys()) . "\n";
var_dump($cache->has('b'));
echo json_encode($cache->stats()) . "\n";
