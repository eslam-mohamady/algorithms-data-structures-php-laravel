<?php
// الدرس 8: البحث — الملف 2
// البحث المركب (AND/OR) بالتقاطع والاتحاد على قوائم مرتبة + ترتيب النتايج بـ TF-IDF
// شغّل: php 02-boolean-and-tfidf.php

$articles = [
    1 => 'Laravel is a PHP framework for web artisans',
    2 => 'PHP powers most of the web and Laravel is the most popular PHP framework',
    3 => 'Caching in Laravel is easy with Redis and the cache facade',
    4 => 'Redis is an in-memory data store used for caching and queues',
    5 => 'Web queues and background jobs in Laravel with Horizon and Redis',
];

// فهرس مع عدّ التكرار (TF) جوا كل مقال
function buildIndexWithTF(array $articles): array
{
    $index = [];
    foreach ($articles as $id => $text) {
        $words = preg_split('/[^a-z]+/', strtolower($text), -1, PREG_SPLIT_NO_EMPTY);
        foreach (array_count_values($words) as $word => $count) {
            $index[$word][$id] = $count; // TF: كام مرة ظهرت الكلمة في المقال ده
        }
    }
    return $index;
}

$index = buildIndexWithTF($articles);

// AND: تقاطع القائمتين — المقالات اللي فيها الكلمتين
function searchAnd(array $index, string $w1, string $w2): array
{
    return array_keys(array_intersect_key($index[$w1] ?? [], $index[$w2] ?? []));
}

// OR: اتحاد القائمتين
function searchOr(array $index, string $w1, string $w2): array
{
    return array_keys(($index[$w1] ?? []) + ($index[$w2] ?? []));
}

echo "=== بحث مركب ===\n";
echo "laravel AND redis: [" . implode(', ', searchAnd($index, 'laravel', 'redis')) . "]\n";
echo "laravel OR redis:  [" . implode(', ', searchOr($index, 'laravel', 'redis')) . "]\n\n";

// === TF-IDF: الترتيب بالأهمية ===
// TF: الكلمة ظهرت كام مرة في المقال. IDF: الكلمة نادرة قد إيه في كل المستندات
function tfidfSearch(array $index, array $articles, string $query): array
{
    $totalDocs = count($articles);
    $scores = [];
    foreach (preg_split('/\s+/', strtolower($query)) as $word) {
        $postings = $index[$word] ?? [];
        $docsWithWord = count($postings);
        if ($docsWithWord === 0) {
            continue;
        }
        $idf = log($totalDocs / $docsWithWord); // كلمة نادرة = قيمة أعلى
        foreach ($postings as $docId => $tf) {
            $scores[$docId] = ($scores[$docId] ?? 0) + $tf * $idf;
        }
    }
    arsort($scores);
    return $scores;
}

echo "=== ترتيب TF-IDF لكلمة 'php framework' ===\n";
foreach (tfidfSearch($index, $articles, 'php framework') as $docId => $score) {
    printf("  مقال %d: درجة %.2f — %s\n", $docId, $score, $articles[$docId]);
}

echo "\nمقال 2 بيكسب لأن 'php' اتكررت فيه مرتين (TF أعلى).\n";
echo "وكلمة نادرة زي 'meilisearch' كان IDF بتاعها هيبقى عالي جدًا لو موجودة.\n";
echo "المحركات الحديثة بتستخدم BM25 — نفس الفكرة بنسخة أدق. وده اللي Scout بيوفره جاهز.\n";
