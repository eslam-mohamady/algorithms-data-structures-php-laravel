<?php
// الدرس 4: الأشجار Trees — الملف 1
// بناء الشجرة في الذاكرة من استعلام واحد + المشي depth-first وbreadth-first
// شغّل: php 01-build-tree-and-traversal.php

// جدول تصنيفات (adjacency list): زي أمازون — كل صف فيه parent_id
$rows = [
    ['id' => 1,  'name' => 'إلكترونيات',  'parent_id' => null],
    ['id' => 2,  'name' => 'ملابس',       'parent_id' => null],
    ['id' => 3,  'name' => 'موبايلات',    'parent_id' => 1],
    ['id' => 4,  'name' => 'لابتوبات',    'parent_id' => 1],
    ['id' => 5,  'name' => 'أندرويد',     'parent_id' => 3],
    ['id' => 6,  'name' => 'آيفون',       'parent_id' => 3],
    ['id' => 7,  'name' => 'سامسونج',     'parent_id' => 5],
    ['id' => 8,  'name' => 'شاومي',       'parent_id' => 5],
    ['id' => 9,  'name' => 'رجالي',       'parent_id' => 2],
    ['id' => 10, 'name' => 'حريمي',       'parent_id' => 2],
];

// بناء الشجرة في الذاكرة بلفة واحدة O(n) — استعلام واحد بدل N+1
function buildTree(array $rows): array
{
    $byId = [];
    foreach ($rows as $row) {
        $byId[$row['id']] = $row + ['children' => []];
    }
    $roots = [];
    foreach ($byId as $id => &$node) {
        if ($node['parent_id'] === null) {
            $roots[] = &$node;
        } else {
            $byId[$node['parent_id']]['children'][] = &$node;
        }
    }
    return $roots;
}

// depth-first: انزل لأعمق نقطة الأول — الترتيب الطبيعي للعرض المتداخل
function printDFS(array $nodes, int $depth = 0): void
{
    foreach ($nodes as $node) {
        echo str_repeat('  ', $depth) . '- ' . $node['name'] . "\n";
        printDFS($node['children'], $depth + 1);
    }
}

// breadth-first: مستوى بعد مستوى — بطابور (queue)
function printBFS(array $roots): void
{
    $queue = new SplQueue();
    foreach ($roots as $root) {
        $queue->enqueue($root);
    }
    $level = 1;
    while (!$queue->isEmpty()) {
        $levelSize = $queue->count();
        echo "المستوى $level: ";
        $names = [];
        for ($i = 0; $i < $levelSize; $i++) {
            $node = $queue->dequeue();
            $names[] = $node['name'];
            foreach ($node['children'] as $child) {
                $queue->enqueue($child);
            }
        }
        echo implode('، ', $names) . "\n";
        $level++;
    }
}

$tree = buildTree($rows);

echo "=== depth-first (عرض الكومنتات والتصنيفات المتداخلة) ===\n";
printDFS($tree);

echo "\n=== breadth-first (مستوى بعد مستوى) ===\n";
printBFS($tree);

echo "\nالشجرة المتوازنة عمقها صغير: مليون عقدة ممكن توصلها في ~20 مستوى بس.\n";
