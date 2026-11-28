<?php
// الدرس 12: Recursion وDynamic Programming وGreedy — الملف 2
// recursion عملية في لارافيل: المشي على شجرة التصنيفات + مجلدات الملفات
// شغّل: php 02-recursion-in-practice.php

// === 1) شجرة تصنيفات (من درس الأشجار): العرض المتداخل بـ recursion ===
$categories = [
    'name' => 'المتجر',
    'children' => [
        ['name' => 'إلكترونيات', 'children' => [
            ['name' => 'موبايلات', 'children' => [
                ['name' => 'أندرويد', 'children' => []],
                ['name' => 'آيفون', 'children' => []],
            ]],
            ['name' => 'لابتوبات', 'children' => []],
        ]],
        ['name' => 'ملابس', 'children' => [
            ['name' => 'رجالي', 'children' => []],
            ['name' => 'حريمي', 'children' => []],
        ]],
    ],
];

// كل مستوى بيتعامل مع نفسه بنفس الطريقة = recursion
function printTree(array $node, int $depth = 0): void
{
    echo str_repeat('  ', $depth) . ($depth ? '└─ ' : '') . $node['name'] . "\n";
    foreach ($node['children'] as $child) {
        printTree($child, $depth + 1); // recursive case
    }
    // base case ضمني: children فاضية = مفيش نداءات = توقف
}

echo "=== شجرة التصنيفات ===\n";
printTree($categories);

// === 2) عدّاد: كام تصنيف في الشجرة كلها؟ ===
function countNodes(array $node): int
{
    $count = 1;
    foreach ($node['children'] as $child) {
        $count += countNodes($child);
    }
    return $count;
}
echo "\nعدد التصنيفات: " . countNodes($categories) . "\n";

// === 3) المشي على مجلدات حقيقية (زي scandir recursion) ===
function listPhpFiles(string $dir, int $maxDepth = 3): array
{
    $files = [];
    if ($maxDepth <= 0 || !is_dir($dir)) {
        return $files;
    }
    foreach (scandir($dir) ?: [] as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $path = "$dir/$entry";
        if (is_dir($path)) {
            $files = array_merge($files, listPhpFiles($path, $maxDepth - 1));
        } elseif (str_ends_with($entry, '.php')) {
            $files[] = $path;
        }
    }
    return $files;
}

echo "\n=== ملفات PHP في كود الكورس نفسه ===\n";
$found = listPhpFiles(dirname(__DIR__));
echo 'عدد الملفات: ' . count($found) . "\n";
foreach (array_slice($found, 0, 5) as $f) {
    echo "  $f\n";
}
echo "  ...\n";

echo "\nتحذير: عمق كبير جدًا (آلاف المستويات) = stack overflow.\n";
echo "ساعتها حوّل الحل لـ loop مع SplStack — نفس المنطق بدون استدعاءات متداخلة.\n";
