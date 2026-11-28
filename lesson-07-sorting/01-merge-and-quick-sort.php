<?php
// الدرس 7: الـ Sorting — الملف 1
// Merge Sort وQuick Sort بإيدينا + إثبات الـ stable sorting
// شغّل: php 01-merge-and-quick-sort.php

// Merge Sort: قسّم نصين، رتّب كل نص، ادمج — O(n log n) دايمًا + stable
function mergeSort(array $arr): array
{
    if (count($arr) <= 1) {
        return $arr;
    }
    $mid = intdiv(count($arr), 2);
    $left = mergeSort(array_slice($arr, 0, $mid));
    $right = mergeSort(array_slice($arr, $mid));
    $merged = [];
    $i = $j = 0;
    while ($i < count($left) && $j < count($right)) {
        // <= مش <: ده اللي بيخليها stable — المتساوي يفضل بنفس ترتيبه
        $merged[] = ($left[$i][1] <= $right[$j][1]) ? $left[$i++] : $right[$j++];
    }
    return array_merge($merged, array_slice($left, $i), array_slice($right, $j));
}

// Quick Sort: pivot عشوائي، قسّم أصغر/أكبر، رتّب كل جزء — O(n log n) في المتوسط
function quickSort(array $arr): array
{
    if (count($arr) <= 1) {
        return $arr;
    }
    $pivot = $arr[array_rand($arr)]; // pivot عشوائي عشان نتجنب أسوأ حالة O(n²)
    $less = $greater = $equal = [];
    foreach ($arr as $item) {
        if ($item[1] < $pivot[1]) {
            $less[] = $item;
        } elseif ($item[1] > $pivot[1]) {
            $greater[] = $item;
        } else {
            $equal[] = $item;
        }
    }
    return array_merge(quickSort($less), $equal, quickSort($greater));
}

// منتجات: [الاسم، السعر] — هنرتب بالسعر
$products = [
    ['ماوس', 300], ['كيبورد', 800], ['شاشة', 4500], ['سماعة', 800],
    ['لابتوب', 25000], ['كاميرا', 4500], ['شاحن', 300],
];

echo "=== Merge Sort بالسعر ===\n";
foreach (mergeSort($products) as [$name, $price]) {
    echo "  $name: $price\n";
}

echo "\n=== Quick Sort بالسعر ===\n";
foreach (quickSort($products) as [$name, $price]) {
    echo "  $name: $price\n";
}

echo "\n=== إثبات الـ stable sorting ===\n";
echo "اللي سعرهم 300: ماوس جه الأول، وبعدين شاحن — نفس ترتيبهم الأصلي.\n";
echo "ودالة sort في PHP من إصدار 8 بقت stable هي كمان، وده مهم للترتيب بمفتاحين.\n";

// قياس على داتا أكبر
$big = [];
for ($i = 0; $i < 100_000; $i++) {
    $big[] = ["item$i", random_int(1, 100_000)];
}
$t1 = hrtime(true);
mergeSort($big);
$m = (hrtime(true) - $t1) / 1e6;
$t2 = hrtime(true);
quickSort($big);
$q = (hrtime(true) - $t2) / 1e6;
printf("\n100 ألف عنصر: merge sort %.0f ms | quick sort %.0f ms — الاتنين O(n log n)\n", $m, $q);
