<?php
// الدرس 1: Big-O — الملف 3
// O(n²) ضد O(n log n): الفرق بين الترتيب الساذج والترتيب الذكي
// شغّل: php 03-on2-vs-onlogn.php

// ترتيب ساذج (selection sort): كل عنصر بيتقارن بكل عنصر — O(n²)
function selectionSortCount(array $arr, int &$ops): array
{
    $ops = 0;
    $n = count($arr);
    for ($i = 0; $i < $n; $i++) {
        $min = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            $ops++;                       // مقارنة
            if ($arr[$j] < $arr[$min]) {
                $min = $j;
            }
        }
        [$arr[$i], $arr[$min]] = [$arr[$min], $arr[$i]];
    }
    return $arr;
}

// merge sort: قسّم وادمج — O(n log n) زي sortBy في لارافيل وfilesort في MySQL
function mergeSortCount(array $arr, int &$ops): array
{
    if (count($arr) <= 1) {
        return $arr;
    }
    $mid = intdiv(count($arr), 2);
    $left = mergeSortCount(array_slice($arr, 0, $mid), $ops);
    $right = mergeSortCount(array_slice($arr, $mid), $ops);

    $merged = [];
    $i = $j = 0;
    while ($i < count($left) && $j < count($right)) {
        $ops++;                           // مقارنة أثناء الدمج
        $merged[] = ($left[$i] <= $right[$j]) ? $left[$i++] : $right[$j++];
    }
    return array_merge($merged, array_slice($left, $i), array_slice($right, $j));
}

foreach ([1_000, 10_000] as $n) {
    $data = [];
    for ($k = 0; $k < $n; $k++) {
        $data[] = random_int(1, $n * 10);
    }

    $quad = 0;
    selectionSortCount($data, $quad);

    $smart = 0;
    mergeSortCount($data, $smart);

    printf(
        "n = %-7s | ساذج O(n²): %12s عملية | merge sort O(n log n): %9s عملية | الفرق: %.0f مرة\n",
        number_format($n),
        number_format($quad),
        number_format($smart),
        $quad / max($smart, 1)
    );
}

echo "\nعلى مليون عنصر: n² يعني تريليون عملية، وn log n يعني حوالي عشرين مليون —\n";
echo "أبطأ خمسين ألف مرة. عشان كده يوتيوب بيقسم ويدمج، مش بيقارن كل فيديو بكل فيديو.\n";
