<?php
declare(strict_types=1);

namespace Capstone;

/** Trie: a tree where each step is one letter. Words with the same start share the same path. */
final class Trie
{
    /** @var array{children: array<string,array>, end: bool, weight: int} */
    private array $root = ['children' => [], 'end' => false, 'weight' => 0];

    public function insert(string $word, int $weight = 1): void
    {
        $node = &$this->root;
        foreach (mb_str_split(mb_strtolower($word)) as $ch) {
            if (!isset($node['children'][$ch])) {
                $node['children'][$ch] = ['children' => [], 'end' => false, 'weight' => 0];
            }
            $node = &$node['children'][$ch];
        }
        $node['end'] = true;
        $node['weight'] += $weight;
        unset($node);
    }

    public function contains(string $word): bool
    {
        $node = $this->find($word);
        return $node !== null && $node['end'];
    }

    /** @return string[] words starting with $prefix, heaviest first, then alphabetical */
    public function suggest(string $prefix, int $limit = 5): array
    {
        $prefix = mb_strtolower($prefix);
        $node = $this->find($prefix);
        if ($node === null) {
            return [];
        }
        $found = [];
        $this->collect($node, $prefix, $found);
        uksort($found, fn ($a, $b) => [$found[$b], $a] <=> [$found[$a], $b]);
        return array_slice(array_keys($found), 0, $limit);
    }

    private function find(string $prefix): ?array
    {
        $node = $this->root;
        foreach (mb_str_split(mb_strtolower($prefix)) as $ch) {
            if (!isset($node['children'][$ch])) {
                return null;
            }
            $node = $node['children'][$ch];
        }
        return $node;
    }

    private function collect(array $node, string $path, array &$found): void
    {
        if ($node['end']) {
            $found[$path] = $node['weight'];
        }
        foreach ($node['children'] as $ch => $child) {
            $this->collect($child, $path . $ch, $found);
        }
    }
}
