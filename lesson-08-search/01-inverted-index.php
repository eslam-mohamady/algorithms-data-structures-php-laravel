<?php
// الدرس 8: البحث — الملف 1
// بناء Inverted Index كامل: فهرس آخر الكتاب + معالجة النص (lowercase + stop words + stemming)
// شغّل: php 01-inverted-index.php

$articles = [
    1 => 'Laravel is a PHP framework for web artisans',
    2 => 'PHP powers most of the web and Laravel is the most popular PHP framework',
    3 => 'Caching in Laravel is easy with Redis and the cache facade',
    4 => 'Redis is an in-memory data store used for caching and queues',
    5 => 'Web queues and background jobs in Laravel with Horizon and Redis',
];

// المعالجة (analysis): lowercase + شيل stop words + stemming بسيط
const STOP_WORDS = ['is', 'a', 'the', 'for', 'of', 'in', 'and', 'with', 'an', 'most'];

function analyze(string $text): array
{
    $text = strtolower($text);
    $words = preg_split('/[^a-z]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
    $words = array_diff($words, STOP_WORDS);       // كلمات بتتكرر في كل مكان = بلا قيمة
    return array_map(fn ($w) => stem($w), $words);
}

// stemming بسيط: framework/frameworks -> framework, caches/caching/cached -> cach
function stem(string $word): string
{
    foreach (['ing', 'ies', 'es', 's'] as $suffix) {
        if (strlen($word) > strlen($suffix) + 2 && str_ends_with($word, $suffix)) {
            return substr($word, 0, -strlen($suffix));
        }
    }
    return $word;
}

// بناء الفهرس: كل كلمة -> قائمة المقالات اللي فيها
function buildIndex(array $articles): array
{
    $index = [];
    foreach ($articles as $id => $text) {
        foreach (analyze($text) as $word) {
            $index[$word][$id] = true; // مجموعة — مش قائمة مكررة
        }
    }
    ksort($index);
    return $index;
}

$index = buildIndex($articles);

echo "جزء من الـ inverted index:\n\n";
foreach (['laravel', 'php', 'cach', 'redis', 'web'] as $word) {
    $docs = array_keys($index[$word] ?? []);
    printf("  %-10s -> مقالات [%s]\n", $word, implode(', ', $docs));
}

// البحث: روح للقاموس على طول — O(1) تقريبًا، من غير ما تقرا ولا مقال
function search(array $index, string $word): array
{
    $stemmed = stem(strtolower($word));
    return array_keys($index[$stemmed] ?? []);
}

echo "\nنتايج البحث:\n";
foreach (['Laravel', 'caching', 'frameworks', 'queues'] as $query) {
    $hits = search($index, $query);
    printf("  '%s' -> [%s]\n", $query, $hits ? implode(', ', $hits) : 'لاشيء');
}

echo "\nلاحظ: 'caching' و'frameworks' لقوهم رغم إن الكلمة في النص بصيغة تانية — ده الـ stemming.\n";
echo "وجوجل بيرد في أجزاء من الثانية بالفكرة دي بالظبط، بس على مليارات المستندات.\n";
