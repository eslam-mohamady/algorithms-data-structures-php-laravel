<?php
// الدرس 6: الـ Graphs — الملف 1
// BFS بـ SplQueue: أقصر طريق + عدد الخطوات بين شخصين (زي لينكدإن: درجة تانية/تالتة)
// شغّل: php 01-bfs-shortest-path.php

// الشبكة الاجتماعية: adjacency list — جدول friendships (user_id, friend_id) في الذاكرة
$friends = [
    'إسلام'  => ['أحمد', 'سارة', 'محمود'],
    'أحمد'   => ['إسلام', 'خالد'],
    'سارة'   => ['إسلام', 'منى', 'خالد'],
    'محمود'  => ['إسلام', 'طارق'],
    'خالد'   => ['أحمد', 'سارة', 'ياسمين'],
    'منى'    => ['سارة', 'ياسمين'],
    'طارق'   => ['محمود', 'ياسمين'],
    'ياسمين' => ['خالد', 'منى', 'طارق', 'عمر'],
    'عمر'    => ['ياسمين'],
];

// BFS: بيزور الجيران مستوى بعد مستوى — بيلاقي أقصر طريق لما كل الأوزان متساوية
function bfsShortestPath(array $graph, string $start, string $target): ?array
{
    $queue = new SplQueue();
    $queue->enqueue([$start, [$start]]); // [العقدة، الطريق لحدها]
    $visited = [$start => true];         // عشان ما ندورش في دايرة للأبد

    while (!$queue->isEmpty()) {
        [$node, $path] = $queue->dequeue();
        if ($node === $target) {
            return $path;
        }
        foreach ($graph[$node] ?? [] as $neighbor) {
            if (!isset($visited[$neighbor])) {
                $visited[$neighbor] = true;
                $queue->enqueue([$neighbor, [...$path, $neighbor]]);
            }
        }
    }
    return null;
}

$path = bfsShortestPath($friends, 'إسلام', 'عمر');
echo "أقصر طريق من إسلام لعمر: " . implode(' -> ', $path) . "\n";
echo 'عدد الخطوات: ' . (count($path) - 1) . " — يعني عمر \"درجة تالتة\" بالنسبة لإسلام\n\n";

// درجة البعد لكل الناس (زي لينكدإن بالظبط)
function degrees(array $graph, string $start): array
{
    $queue = new SplQueue();
    $queue->enqueue([$start, 0]);
    $visited = [$start => true];
    $degrees = [];
    while (!$queue->isEmpty()) {
        [$node, $depth] = $queue->dequeue();
        $degrees[$node] = $depth;
        foreach ($graph[$node] ?? [] as $neighbor) {
            if (!isset($visited[$neighbor])) {
                $visited[$neighbor] = true;
                $queue->enqueue([$neighbor, $depth + 1]);
            }
        }
    }
    return $degrees;
}

echo "درجة البعد من إسلام:\n";
foreach (degrees($friends, 'إسلام') as $person => $degree) {
    echo "  $person: " . ($degree === 0 ? 'أنا' : "درجة $degree") . "\n";
}

echo "\nالتعقيد O(V + E): كل node وكل edge بيتزاروا مرة واحدة بس.\n";
echo "ولما تجيب الجيران من قاعدة البيانات استخدم eager loading عشان ما تقعش في N+1.\n";
