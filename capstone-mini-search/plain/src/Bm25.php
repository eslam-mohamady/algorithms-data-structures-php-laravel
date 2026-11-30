<?php
declare(strict_types=1);

namespace Capstone;

/**
 * BM25 ranking (the idea behind Lucene / Elasticsearch scoring).
 * score(doc, query) = sum over query words of  IDF(word) * tf*(k1+1) / (tf + k1*(1 - b + b*len/avgLen))
 */
final class Bm25
{
    public function __construct(private float $k1 = 1.5, private float $b = 0.75)
    {
    }

    /** @return array<string,float> docId => score, best first, zero scores removed */
    public function score(InvertedIndex $index, string $query): array
    {
        $n = $index->docCount();
        $avg = $index->averageDocLength();
        $scores = [];

        foreach (array_unique(Tokenizer::tokenize($query)) as $term) {
            $df = $index->docFrequency($term);
            if ($df === 0) {
                continue;
            }
            // rare word => bigger idf. The +1 keeps it positive.
            $idf = log(1 + ($n - $df + 0.5) / ($df + 0.5));
            foreach ($index->postings($term) as $docId => $tf) {
                $len = $index->docLength($docId);
                $norm = $tf + $this->k1 * (1 - $this->b + $this->b * ($len / $avg));
                $scores[$docId] = ($scores[$docId] ?? 0.0) + $idf * ($tf * ($this->k1 + 1)) / $norm;
            }
        }
        arsort($scores);
        return $scores;
    }
}
