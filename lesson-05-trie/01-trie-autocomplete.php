<?php
// الدرس 5: الـ Trie — الملف 1
// بناء Trie كامل في ~30 سطر: insert + suggest (autocomplete)
// شغّل: php 01-trie-autocomplete.php

class TrieNode
{
    /** @var array<string, TrieNode> الأبناء: hash table بمفتاح الحرف = وصول O(1) */
    public array $children = [];
    public bool $isEnd = false; // علامة نهاية كلمة
    public int $popularity = 0; // عداد الشعبية: زي جوجل بالظبط
}

class Trie
{
    private TrieNode $root;

    public function __construct()
    {
        $this->root = new TrieNode();
    }

    // إدراج كلمة: O(L) حيث L طول الكلمة — مش عدد الكلمات في القاموس
    public function insert(string $word, int $popularity = 1): void
    {
        $node = $this->root;
        foreach (str_split($word) as $char) {
            if (!isset($node->children[$char])) {
                $node->children[$char] = new TrieNode();
            }
            $node = $node->children[$char];
        }
        $node->isEnd = true;
        $node->popularity = $popularity;
    }

    // اقتراحات: انزل لآخر حرف O(L) وبعدين اجمع اللي تحته depth-first
    public function suggest(string $prefix, int $limit = 10): array
    {
        $node = $this->root;
        foreach (str_split($prefix) as $char) {
            if (!isset($node->children[$char])) {
                return []; // البادئة مش موجودة خالص
            }
            $node = $node->children[$char];
        }
        $results = [];
        $this->collect($node, $prefix, $results, $limit * 4);
        // رتّب بالشعبية: الاقتراح الشاطر مش أبجدي بس
        usort($results, fn ($a, $b) => $b[1] <=> $a[1]);
        return array_map(fn ($r) => $r[0], array_slice($results, 0, $limit));
    }

    private function collect(TrieNode $node, string $word, array &$results, int $max): void
    {
        if (count($results) >= $max) {
            return; // حد أقصى عشان ما نجمعش آلاف النتائج
        }
        if ($node->isEnd) {
            $results[] = [$word, $node->popularity];
        }
        foreach ($node->children as $char => $child) {
            $this->collect($child, $word . $char, $results, $max);
        }
    }
}

$trie = new Trie();

// قاموس منتجات زي أمازون: كلمات بتتشارك البدايات
$products = [
    'apple iphone 15' => 9000, 'apple iphone 14' => 7000, 'apple watch' => 5000,
    'apple airpods' => 8500, 'apple macbook' => 6000, 'apricot' => 100,
    'samsung galaxy' => 8000, 'samsung tablet' => 2000, 'samsung charger' => 1500,
    'app' => 3000, 'apply' => 400, 'appliance' => 250,
];
foreach ($products as $word => $pop) {
    $trie->insert($word, $pop);
}

foreach (['app', 'appl', 'sams', 'x'] as $prefix) {
    echo "اقتراحات '$prefix': " . (implode('، ', $trie->suggest($prefix, 5)) ?: '(لاشيء)') . "\n";
}

echo "\nالبحث O(L): نفس السرعة لو القاموس فيه 10 كلمات أو مليون كلمة.\n";
echo "والترتيب بالشعبية بيخلي أشهر نتيجة تطلع الأولى، زي جوجل.\n";
