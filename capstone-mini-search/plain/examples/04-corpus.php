<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\Corpus;

$docs = Corpus::load();
echo count($docs) . " documents\n";
foreach (array_slice($docs, 0, 3) as $id => $doc) {
    echo $id . ' | ' . $doc['title'] . ' | links: ' . implode(',', $doc['links']) . "\n";
}
