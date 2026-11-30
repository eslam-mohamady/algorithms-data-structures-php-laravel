<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\{Corpus, Crawler};

$order = (new Crawler())->crawl(Corpus::load(), 'laravel', 8);
echo implode(' -> ', $order) . "\n";
