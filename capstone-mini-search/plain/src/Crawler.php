<?php
declare(strict_types=1);

namespace Capstone;

/**
 * Breadth first crawler over the bundled corpus (no internet).
 * Queue = pages to visit, BloomFilter = pages already seen.
 * Because the bloom filter can give a false positive, a page might be skipped by mistake; that is the trade-off.
 */
final class Crawler
{
    /**
     * @param array<string,array{links:string[]}> $corpus
     * @return string[] page ids in the order they were visited
     */
    public function crawl(array $corpus, string $seed, int $maxPages = 1000): array
    {
        $seen = new BloomFilter(max(10, count($corpus)), 0.001);
        $queue = new \SplQueue();
        $queue->enqueue($seed);
        $seen->add($seed);
        $order = [];

        while (!$queue->isEmpty() && count($order) < $maxPages) {
            $page = $queue->dequeue();
            if (!isset($corpus[$page])) {
                continue; // broken link
            }
            $order[] = $page;
            foreach ($corpus[$page]['links'] as $link) {
                if (!$seen->mightContain($link)) {
                    $seen->add($link);
                    $queue->enqueue($link);
                }
            }
        }
        return $order;
    }
}
