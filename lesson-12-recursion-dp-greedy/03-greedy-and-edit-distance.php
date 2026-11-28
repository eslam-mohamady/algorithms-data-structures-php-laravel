<?php
// الدرس 12: Recursion وDynamic Programming وGreedy — الملف 3
// Greedy: الفكة بأقل عدد عملات + إثبات إنها ممكن تغلط مع عملات غريبة
// + levenshtein الجاهزة (edit distance = DP جوا PHP نفسها)
// شغّل: php 03-greedy-and-edit-distance.php

// === Greedy: الفكة بأقل عدد عملات ===
function makeChange(int $amount, array $coins): array
{
    rsort($coins); // ابدأ بأكبر عملة
    $result = [];
    foreach ($coins as $coin) {
        while ($amount >= $coin) {
            $result[] = $coin; // الطمّاع: خد أكبر عملة تنفع دلوقتي
            $amount -= $coin;
        }
    }
    return $result;
}

echo "=== Greedy مع العملات المصرية (نظام أمثل) ===\n";
$egp = [200, 100, 50, 20, 10, 5, 1];
$change = makeChange(376, $egp);
echo 'فكة 376 جنيه: ' . implode(' + ', $change) . ' = ' . count($change) . " ورقة/عملة (الأمثل)\n\n";

// === نفس الخوارزمية مع عملات غريبة: Greedy بتغلط! ===
echo "=== عملات غريبة [10, 6, 1] ومبلغ 12 ===\n";
$greedy = makeChange(12, [10, 6, 1]);
echo 'Greedy: ' . implode(' + ', $greedy) . ' = ' . count($greedy) . " عملات\n";
echo "الأمثل الحقيقي: 6 + 6 = عملتين بس! (اختيار حلو دلوقتي طلع وحش بعدين)\n\n";

// الحل الأمثل مع العملات الغريبة = Dynamic Programming (bottom-up)
function minCoins(int $amount, array $coins): int
{
    $dp = array_fill(0, $amount + 1, PHP_INT_MAX);
    $dp[0] = 0;
    for ($i = 1; $i <= $amount; $i++) {
        foreach ($coins as $coin) {
            if ($coin <= $i && $dp[$i - $coin] !== PHP_INT_MAX) {
                $dp[$i] = min($dp[$i], $dp[$i - $coin] + 1); // ابنِ من الحالات الصغيرة
            }
        }
    }
    return $dp[$amount];
}
echo 'DP بيثبتها: أقل عدد عملات لفكة 12 بـ [10, 6, 1] = ' . minCoins(12, [10, 6, 1]) . "\n\n";

// === edit distance: DP جاهزة جوه PHP — زي "هل تقصد كذا؟" في جوجل ===
echo "=== levenshtein (اقتراح تصحيح البحث) ===\n";
$dictionary = ['laravel', 'cache', 'redis', 'queue', 'framework'];
$typo = 'laravle';

$best = null;
$bestDist = PHP_INT_MAX;
foreach ($dictionary as $word) {
    $dist = levenshtein($typo, $word);
    if ($dist < $bestDist) {
        $bestDist = $dist;
        $best = $word;
    }
}
echo "كتبت '$typo' — هل تقصد '$best'؟ (مسافة التعديل: $bestDist)\n\n";

echo "القاعدة: Greedy أسرع وأبسط لما الاختيار المحلي مضمون، وDP لما القرار محتاج نظرة للمستقبل.\n";
echo "ومن أمثلة Greedy المضمونة: Dijkstra في درس الـ Graphs وجدولة المهام.\n";
