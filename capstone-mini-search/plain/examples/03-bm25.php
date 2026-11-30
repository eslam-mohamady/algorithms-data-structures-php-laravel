<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\{Bm25, InvertedIndex};

$index = new InvertedIndex();
$index->add('a', 'cache cache server');
$index->add('b', 'server server server');
$index->add('c', 'server database');

foreach ((new Bm25())->score($index, 'cache server') as $doc => $score) {
    printf("%s  %.3f\n", $doc, $score);
}
