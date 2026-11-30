<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\PageRank;

$graph = ['a' => ['c'], 'b' => ['c'], 'c' => ['a'], 'd' => ['c']];
$ranks = (new PageRank())->compute($graph);
arsort($ranks);
foreach ($ranks as $page => $rank) {
    printf("%s  %.3f\n", $page, $rank);
}
