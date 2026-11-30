<?php
declare(strict_types=1);

namespace Capstone;

/**
 * PageRank by power iteration. A page is important if important pages link to it.
 * rank(p) = (1-d)/N + d * sum( rank(q) / outLinks(q) ) for every q linking to p.
 */
final class PageRank
{
    public function __construct(
        private float $damping = 0.85,
        private int $maxIterations = 100,
        private float $tolerance = 1e-9,
    ) {
    }

    /**
     * @param array<string,string[]> $graph node => nodes it links to
     * @return array<string,float> node => rank (all ranks sum to 1)
     */
    public function compute(array $graph): array
    {
        $nodes = array_keys($graph);
        foreach ($graph as $targets) {
            foreach ($targets as $t) {
                if (!isset($graph[$t])) {
                    $nodes[] = $t;
                }
            }
        }
        $nodes = array_values(array_unique($nodes));
        $n = count($nodes);
        if ($n === 0) {
            return [];
        }

        $rank = array_fill_keys($nodes, 1 / $n);

        for ($i = 0; $i < $this->maxIterations; $i++) {
            $new = array_fill_keys($nodes, (1 - $this->damping) / $n);
            $dangling = 0.0; // pages with no links share their rank with everyone

            foreach ($nodes as $node) {
                $out = $graph[$node] ?? [];
                if ($out === []) {
                    $dangling += $rank[$node];
                    continue;
                }
                $share = $rank[$node] / count($out);
                foreach ($out as $target) {
                    $new[$target] += $this->damping * $share;
                }
            }
            foreach ($nodes as $node) {
                $new[$node] += $this->damping * $dangling / $n;
            }

            $diff = 0.0;
            foreach ($nodes as $node) {
                $diff += abs($new[$node] - $rank[$node]);
            }
            $rank = $new;
            if ($diff < $this->tolerance) {
                break;
            }
        }
        arsort($rank);
        return $rank;
    }
}
