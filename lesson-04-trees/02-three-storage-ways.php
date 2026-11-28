<?php
// الدرس 4: الأشجار Trees — الملف 2
// الطرق التلاتة لتخزين الشجرة في قاعدة بيانات: adjacency / nested sets / materialized path
// محاكاة كاملة بعدّاد استعلامات يبين فرق القراءة والكتابة
// شغّل: php 02-three-storage-ways.php

// نفس الشجرة: إلكترونيات > موبايلات > أندرويد > سامسونج/شاومي
// adjacency: كل صف له parent_id
$adjacency = [
    1 => ['name' => 'إلكترونيات', 'parent' => null],
    2 => ['name' => 'موبايلات',   'parent' => 1],
    3 => ['name' => 'أندرويد',    'parent' => 2],
    4 => ['name' => 'سامسونج',    'parent' => 3],
    5 => ['name' => 'شاومي',      'parent' => 3],
];

// nested sets: كل عقدة ليها left/right بالمشي على الشجرة
$nestedSets = [
    1 => ['name' => 'إلكترونيات', 'lft' => 1,  'rgt' => 10],
    2 => ['name' => 'موبايلات',   'lft' => 2,  'rgt' => 9],
    3 => ['name' => 'أندرويد',    'lft' => 3,  'rgt' => 8],
    4 => ['name' => 'سامسونج',    'lft' => 4,  'rgt' => 5],
    5 => ['name' => 'شاومي',      'lft' => 6,  'rgt' => 7],
];

// materialized path: المسار كله كنص في كل صف
$paths = [
    1 => ['name' => 'إلكترونيات', 'path' => '1/'],
    2 => ['name' => 'موبايلات',   'path' => '1/2/'],
    3 => ['name' => 'أندرويد',    'path' => '1/2/3/'],
    4 => ['name' => 'سامسونج',    'path' => '1/2/3/4/'],
    5 => ['name' => 'شاومي',      'path' => '1/2/3/5/'],
];

$queries = 0;

// 1) adjacency list: كل أحفاد "إلكترونيات" = استعلام لكل مستوى
echo "=== adjacency list ===\n";
$descendants = [];
$frontier = [1];
while ($frontier) {
    $queries++; // SELECT * FROM categories WHERE parent_id IN (...)
    $next = [];
    foreach ($frontier as $pid) {
        foreach ($adjacency as $id => $row) {
            if ($row['parent'] === $pid) {
                $descendants[$id] = $row['name'];
                $next[] = $id;
            }
        }
    }
    $frontier = $next;
}
echo "كل أحفاد إلكترونيات: " . implode('، ', $descendants) . "\n";
echo "عدد الاستعلامات: $queries (استعلام لكل مستوى — عمق الشجرة)\n\n";

// 2) nested sets: استعلام واحد where lft between
$queries = 1;
$root = $nestedSets[1];
$desc = [];
foreach ($nestedSets as $row) {
    if ($row['lft'] > $root['lft'] && $row['rgt'] < $root['rgt']) {
        $desc[] = $row['name'];
    }
}
echo "=== nested sets ===\n";
echo "كل أحفاد إلكترونيات: " . implode('، ', $desc) . "\n";
echo "عدد الاستعلامات: $queries (where lft BETWEEN {$root['lft']} AND {$root['rgt']})\n\n";

// 3) materialized path: استعلام واحد where path like
$queries = 1;
$desc = [];
foreach ($paths as $row) {
    if (str_starts_with($row['path'], '1/') && $row['path'] !== '1/') {
        $desc[] = $row['name'];
    }
}
echo "=== materialized path ===\n";
echo "كل أحفاد إلكترونيات: " . implode('، ', $desc) . "\n";
echo "عدد الاستعلامات: $queries (where path LIKE '1/%')\n\n";

echo "المقايضة: nested sets الأسرع قراءة بس التعديل غالي (تحديث أرقام كل العقد)،\n";
echo "adjacency الأسهل كتابة (غيّر parent_id وخلاص)، والمسار المادي وسط بينهم.\n";
echo "في لارافيل: باكدج laravel-nestedset أو laravel-adjacency-list (recursive CTE).\n";
