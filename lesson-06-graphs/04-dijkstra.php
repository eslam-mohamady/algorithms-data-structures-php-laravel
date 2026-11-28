<?php
// الدرس 6: الـ Graphs — الملف 4
// Dijkstra: أقصر طريق في graph بأوزان (زي جوجل مابس) بـ SplPriorityQueue
// شغّل: php 04-dijkstra.php

// خريطة مدن: كل طريق ليه وزن (دقائق السواقة) — weighted graph
$roads = [
    'القاهرة'   => ['الجيزة' => 30, 'طنطا' => 90, 'الإسماعيلية' => 120],
    'الجيزة'    => ['القاهرة' => 30, 'الفيوم' => 100],
    'طنطا'      => ['القاهرة' => 90, 'الإسكندرية' => 120, 'المنصورة' => 60],
    'الإسماعيلية' => ['القاهرة' => 120, 'المنصورة' => 150],
    'الفيوم'    => ['الجيزة' => 100],
    'الإسكندرية' => ['طنطا' => 120],
    'المنصورة'  => ['طنطا' => 60, 'الإسماعيلية' => 150, 'الإسكندرية' => 180],
];
// الإسكندرية -> المنصورة طريق مباشر 180، بس في طريق أقصر عن طريق طنطا!

function dijkstra(array $graph, string $start): array
{
    $dist = [$start => 0];
    $prev = [];
    // priority queue: الأقرب مسافة يطلع الأول (الأولوية الأعلى = القيمة الأصغر)
    $pq = new SplPriorityQueue();
    $pq->insert($start, 0);

    while (!$pq->isEmpty()) {
        $city = $pq->extract();
        $current = $dist[$city];
        foreach ($graph[$city] ?? [] as $neighbor => $weight) {
            $newDist = $current + $weight; // لقيت طريق أقصر؟
            if (!isset($dist[$neighbor]) || $newDist < $dist[$neighbor]) {
                $dist[$neighbor] = $newDist;
                $prev[$neighbor] = $city;
                $pq->insert($neighbor, -$newDist); // سالب عشان الأصغر يطلع الأول
            }
        }
    }
    return [$dist, $prev];
}

[$dist, $prev] = dijkstra($roads, 'القاهرة');

echo "أقصر وقت من القاهرة لكل مدينة:\n\n";
foreach ($dist as $city => $minutes) {
    // ركّب الطريق من الخريطة العكسية
    $path = [$city];
    while (isset($prev[$path[0]])) {
        array_unshift($path, $prev[$path[0]]);
    }
    printf("  %-12s %4d دقيقة   (%s)\n", $city, $minutes, implode(' -> ', $path));
}

echo "\nلاحظ الإسكندرية: عن طريق طنطا (90 + 120 = 210 دقيقة) أسرع من طنطا->المنصورة->الإسكندرية (330).\n";
echo "Dijkstra بيجرب الاحتمالات وبيختار الأقل مجموع — مش أقرب مدينة جغرافيًا.\n";
echo "الشرط الوحيد: الأوزان ما تبقاش سالبة، وإلا الخوارزمية بتدي نتيجة غلط.\n";
echo "جوجل مابس وأوبر مبنيين على الفكرة دي + تحسينات زي حالة الزحمة.\n";
