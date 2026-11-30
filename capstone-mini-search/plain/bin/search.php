<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Capstone\{Corpus, SearchEngine};

$query = implode(' ', array_slice($argv, 1)) ?: 'inverted index ranking';
$engine = SearchEngine::fromCorpus(Corpus::load());

echo "Query: $query\n\n";
foreach ($engine->search($query, 5) as $i => $r) {
    printf("%d. %-24s score=%.3f\n   %s\n", $i + 1, $r['title'], $r['score'], $r['snippet']);
}
