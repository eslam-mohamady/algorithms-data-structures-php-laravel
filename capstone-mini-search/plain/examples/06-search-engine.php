<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\{Corpus, SearchEngine};

$engine = SearchEngine::fromCorpus(Corpus::load());
foreach ($engine->search('cache', 3) as $r) {
    printf("%s  %.3f  %s\n", $r['id'], $r['score'], $r['title']);
}
