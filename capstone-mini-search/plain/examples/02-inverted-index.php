<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\InvertedIndex;

$index = new InvertedIndex();
$index->add('d1', 'cat dog cat');
$index->add('d2', 'dog bird');

echo "docs with dog: ";
print_r($index->postings('dog'));
echo "cat appears in d1: " . $index->postings('cat')['d1'] . " times\n";
echo "docs containing dog: " . $index->docFrequency('dog') . "\n";
echo "average length: " . $index->averageDocLength() . "\n";
