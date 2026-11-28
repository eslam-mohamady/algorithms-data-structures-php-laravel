<?php
// الدرس 12: Recursion وDynamic Programming وGreedy — الملف 1
// فيبوناتشي: recursion ساذجة (أسية) ضد memoization (خطية) ضد bottom-up — بالعدّاد والوقت
// شغّل: php 01-fibonacci-dp.php

// 1) recursion ساذجة: O(2^n) — نفس القيم بتتحسب مرات ومرات
function fibNaive(int $n, int &$calls): int
{
    $calls++;
    if ($n <= 1) {
        return $n; // base case: إمتى أقف
    }
    return fibNaive($n - 1, $calls) + fibNaive($n - 2, $calls);
}

// 2) top-down: recursion + memoization — O(n)
function fibMemo(int $n, array &$memo, int &$calls): int
{
    $calls++;
    if ($n <= 1) {
        return $n;
    }
    if (isset($memo[$n])) {
        return $memo[$n]; // محسوبة قبل كده — رجّعها من الحفظ
    }
    return $memo[$n] = fibMemo($n - 1, $memo, $calls) + fibMemo($n - 2, $memo, $calls);
}

// 3) bottom-up: جدول بـ loop من غير recursion خالص — O(n) ومفيش stack overflow
function fibBottomUp(int $n): int
{
    $table = [0, 1];
    for ($i = 2; $i <= $n; $i++) {
        $table[$i] = $table[$i - 1] + $table[$i - 2];
    }
    return $table[$n];
}

$n = 30;

$calls1 = 0;
$t1 = hrtime(true);
$result = fibNaive($n, $calls1);
$time1 = (hrtime(true) - $t1) / 1e6;

$calls2 = 0;
$memo = [];
$t2 = hrtime(true);
fibMemo($n, $memo, $calls2);
$time2 = (hrtime(true) - $t2) / 1e6;

$t3 = hrtime(true);
$result3 = fibBottomUp($n);
$time3 = (hrtime(true) - $t3) / 1e6;

echo "fib($n) = $result\n\n";
printf("recursion ساذجة:  %12s استدعاء | %8.1f ms — O(2^n) كارثة\n", number_format($calls1), $time1);
printf("memoization:      %12s استدعاء | %8.1f ms — O(n)\n", number_format($calls2), $time2);
printf("bottom-up:        %12s عملية   | %8.1f ms — O(n) وبدون stack\n", number_format($n), $time3);

echo "\nمن أكتر من مليون استدعاء لـ 30 بس — دي قوة الـ memoization.\n";
echo "وهي نفس فكرة الكاش: Cache::remember جوه الخوارزمية.\n";
echo "في لارافيل: static variable أو Cache::remember للدوال التقيلة اللي بتتنادى بنفس المدخلات.\n";
