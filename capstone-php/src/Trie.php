<?php
// Trie: شجرة البدايات للـ autocomplete (من الدرس 5)

class TrieNode
{
    public array $children = [];
    public bool $isEnd = false;
}

class Trie
{
    private TrieNode $root;

    public function __construct()
    {
        $this->root = new TrieNode();
    }

    public function insert(string $word): void
    {
        $node = $this->root;
        foreach (str_split($word) as $char) {
            $node = $node->children[$char] ??= new TrieNode();
        }
        $node->isEnd = true;
    }

    public function suggest(string $prefix, int $limit = 10): array
    {
        $node = $this->root;
        foreach (str_split($prefix) as $char) {
            if (!isset($node->children[$char])) {
                return [];
            }
            $node = $node->children[$char];
        }
        $results = [];
        $this->collect($node, $prefix, $results, $limit);
        return $results;
    }

    private function collect(TrieNode $node, string $word, array &$results, int $limit): void
    {
        if (count($results) >= $limit) {
            return;
        }
        if ($node->isEnd) {
            $results[] = $word;
        }
        foreach ($node->children as $char => $child) {
            $this->collect($child, $word . $char, $results, $limit);
        }
    }
}
