<?php
// الدرس 4: الأشجار Trees — الملف 3
// كومنتات متداخلة زي ريديت من غير N+1: استعلام واحد + بناء الشجرة في الذاكرة O(n)
// شغّل: php 03-threaded-comments.php

// استعلام واحد بس: SELECT * FROM comments WHERE post_id = 1
$flatComments = [
    ['id' => 1, 'parent_id' => null, 'body' => 'الباقة دي غيرت شغلي خالص'],
    ['id' => 2, 'parent_id' => null, 'body' => 'شرح الـ nested sets كان ممتاز'],
    ['id' => 3, 'parent_id' => 1,    'body' => 'أكيد، أنا كمان استفدت'],
    ['id' => 4, 'parent_id' => 1,    'body' => 'جربتها في مشروعي فعلًا'],
    ['id' => 5, 'parent_id' => 3,    'body' => 'عندك مثال على recursive CTE؟'],
    ['id' => 6, 'parent_id' => 5,    'body' => 'في الدرس الرابع، راجعه'],
    ['id' => 7, 'parent_id' => 2,    'body' => 'وأنا استخدمت materialized path'],
];

// بناء الشجرة بلفة واحدة: مصفوفة بالمعرف، وكل كومنت يتحط تحت أبوه
function buildCommentTree(array $comments): array
{
    $byId = [];
    foreach ($comments as $comment) {
        $byId[$comment['id']] = $comment + ['replies' => []];
    }
    $tree = [];
    foreach ($byId as $id => &$comment) {
        if ($comment['parent_id'] === null) {
            $tree[] = &$comment;
        } else {
            $byId[$comment['parent_id']]['replies'][] = &$comment;
        }
    }
    return $tree;
}

function printThread(array $comments, int $depth = 0): void
{
    foreach ($comments as $comment) {
        echo str_repeat('│   ', $depth) . ($depth ? '↳ ' : '💬 ') . $comment['body'] . "\n";
        printThread($comment['replies'], $depth + 1);
    }
}

$thread = buildCommentTree($flatComments);

echo "شجرة النقاش (استعلام واحد + لفة واحدة = O(n) كله على بعضه):\n\n";
printThread($thread);

echo "\nبدل 7 استعلامات (واحد لكل كومنت له ردود) — استعلام واحد بس.\n";
echo "ولو الشجرة عملاقة: حدد العمق وحمل الباقي مع زر عرض المزيد، زي ريديت بالظبط.\n";
