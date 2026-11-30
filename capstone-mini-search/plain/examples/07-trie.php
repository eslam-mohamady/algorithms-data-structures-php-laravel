<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\Trie;

$trie = new Trie();
foreach (['cache' => 5, 'cat' => 2, 'car' => 3, 'dog' => 1] as $word => $weight) {
    $trie->insert($word, $weight);
}
echo implode(', ', $trie->suggest('ca', 5)) . "\n";
var_dump($trie->contains('cat'), $trie->contains('ca'));
