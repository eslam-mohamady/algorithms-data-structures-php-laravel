<?php
// الدرس 5: الـ Trie — الملف 2
// قياس السرعة: Trie ضد LIKE في قاعدة البيانات + قاعدة الـ index
// شغّل: php 02-trie-vs-like.php

// قاموس كبير: 50 ألف منتج
$dictionary = [];
$brands = ['apple', 'samsung', 'sony', 'lg', 'huawei', 'xiaomi', 'lenovo', 'dell'];
foreach ($brands as $brand) {
    for ($i = 1; $i <= 6_250; $i++) {
        $dictionary[] = "$brand product $i";
    }
}

// === 1) Trie ===
class QNode
{
    public array $children = [];
    public bool $isEnd = false;
}

$root = new QNode();
foreach ($dictionary as $word) {
    $node = $root;
    foreach (str_split($word) as $c) {
        $node = $node->children[$c] ??= new QNode();
    }
    $node->isEnd = true;
}

function trieSuggest(QNode $root, string $prefix): array
{
    $node = $root;
    foreach (str_split($prefix) as $c) {
        if (!isset($node->children[$c])) {
            return [];
        }
        $node = $node->children[$c];
    }
    $out = [];
    $stack = [[$node, $prefix]];
    while ($stack && count($out) < 10) {
        [$n, $w] = array_pop($stack);
        if ($n->isEnd) {
            $out[] = $w;
        }
        foreach ($n->children as $c => $child) {
            $stack[] = [$child, $w . $c];
        }
    }
    return $out;
}

// === 2) دوران خطي (زي LIKE '%...%' من غير index) ===
function linearSuggest(array $dictionary, string $prefix): array
{
    $out = [];
    foreach ($dictionary as $word) {
        if (str_starts_with($word, $prefix)) {
            $out[] = $word;
            if (count($out) >= 10) {
                break;
            }
        }
    }
    return $out;
}

$prefix = 'apple product 12';

$t1 = hrtime(true);
$r1 = trieSuggest($root, $prefix);
$trieTime = (hrtime(true) - $t1) / 1e3;

$t2 = hrtime(true);
$r2 = linearSuggest($dictionary, $prefix);
$likeTime = (hrtime(true) - $t2) / 1e3;

printf("القاموس: %s منتج | البادئة: '%s'\n\n", number_format(count($dictionary)), $prefix);
printf("Trie:       %8.1f µs — O(L) طول الكلمة بس\n", $trieTime);
printf("دوران خطي:  %8.1f µs — O(n) كل الكلمات\n\n", $likeTime);
echo "أول 3 اقتراحات: " . implode('، ', array_slice($r1, 0, 3)) . "\n\n";

echo "في MySQL: where name LIKE 'prefix%' بيستخدم الـ index (بداية بس!).\n";
echo "أما LIKE '%prefix%' بيبطل الـ index = مسح كامل للجدول. الاقتراحات دايمًا بالبداية.\n";
echo "ولما تكبر: Laravel Scout مع Meilisearch/Typesense بيبنوا هياكل شبه الـ Trie جاهزة.\n";
