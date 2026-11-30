<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\BloomFilter;

$bloom = new BloomFilter(1000, 0.01);
$bloom->add('https://site.test/laravel');
var_dump($bloom->mightContain('https://site.test/laravel'));
var_dump($bloom->mightContain('https://site.test/never-added'));
echo $bloom->sizeInBits() . ' bits, ' . $bloom->hashCount() . " hash functions\n";
