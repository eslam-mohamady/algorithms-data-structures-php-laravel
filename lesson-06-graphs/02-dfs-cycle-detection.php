<?php
// الدرس 6: الـ Graphs — الملف 2
// DFS: اكتشاف الدوائر في الـ dependencies (زي Composer) + الترتيب الطوبولوجي (زي migrations)
// شغّل: php 02-dfs-cycle-detection.php

// جراف directed: كل package بيعتمد على مين
$dependencies = [
    'app'       => ['framework', 'payments'],
    'framework' => ['http', 'database'],
    'http'      => ['json'],
    'database'  => ['json'],
    'json'      => [],
    'payments'  => ['http'],
];

// DFS بتلت ألوان: أبيض (ما اتزارش)، رمادي (في الطريق الحالي)، أسود (خلص)
function hasCycle(array $graph): bool
{
    $color = array_fill_keys(array_keys($graph), 'white');

    $visit = function (string $node) use (&$visit, &$color, $graph): bool {
        $color[$node] = 'gray';
        foreach ($graph[$node] ?? [] as $dep) {
            if (($color[$dep] ?? 'white') === 'gray') {
                return true; // رجعنا لعقدة في الطريق الحالي = دايرة!
            }
            if (($color[$dep] ?? 'white') === 'white' && $visit($dep)) {
                return true;
            }
        }
        $color[$node] = 'black';
        return false;
    };

    foreach (array_keys($graph) as $node) {
        if ($color[$node] === 'white' && $visit($node)) {
            return true;
        }
    }
    return false;
}

// الترتيب الطوبولوجي: الترتيب الصح للتثبيت/التشغيل (DFS + عكس النتيجة)
function topoSort(array $graph): array
{
    $visited = [];
    $order = [];
    $visit = function (string $node) use (&$visit, &$visited, &$order, $graph): void {
        $visited[$node] = true;
        foreach ($graph[$node] ?? [] as $dep) {
            if (!isset($visited[$dep])) {
                $visit($dep);
            }
        }
        array_unshift($order, $node); // ضيف في الأول بعد الأبناء
    };
    foreach (array_keys($graph) as $node) {
        if (!isset($visited[$node])) {
            $visit($node);
        }
    }
    return $order;
}

echo "=== الباكدجات السليمة ===\n";
echo 'فيه دايرة؟ ' . (hasCycle($dependencies) ? 'أيوه' : 'لا') . "\n";
echo 'ترتيب التثبيت الصح: ' . implode(' <- ', topoSort($dependencies)) . "\n\n";

// نضيف دايرة بالعمد: json بيعتمد على app
$broken = $dependencies;
$broken['json'] = ['app'];

echo "=== بعد ما json بقى بيعتمد على app ===\n";
echo 'فيه دايرة؟ ' . (hasCycle($broken) ? 'أيوه — app -> payments -> http -> json -> app' : 'لا') . "\n\n";

echo "ده بالظبط اللي Composer بيعمله قبل ما ينزل أي package،\n";
echo "ولارافيل بيعمله في ترتيب الـ migrations والـ jobs اللي بتعتمد على بعض.\n";
