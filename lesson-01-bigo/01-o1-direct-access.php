<?php
// الدرس 1: Big-O — الملف 1
// O(1): الوصول المباشر بمفتاح ثابت، مهما كبرت البيانات
// شغّل: php 01-o1-direct-access.php

ini_set('memory_limit', '512M'); // الديمو بيبني مليون مدخل — المليون هو درس الدرس

// بنبني "كاش" بسيط: مصفوفة مفاتيحها جاهزة (زي Redis بالظبط)
function buildCache(int $size): array
{
    $cache = [];
    for ($i = 1; $i <= $size; $i++) {
        $cache["user:$i"] = "بيانات المستخدم رقم $i";
    }
    return $cache;
}

// وصول مباشر بمفتاح: خطوة واحدة دايمًا (O(1))
function directGet(array $cache, string $key): ?string
{
    return $cache[$key] ?? null; // الهاش تيبل بيوصل على طول
}

// الطريقة الغلط: الدوران على كل القيم (O(n)) — للمقارنة بس
function searchGet(array $cache, string $key): ?string
{
    foreach ($cache as $k => $v) {   // بيلف على كل العناصر واحد واحد
        if ($k === $key) {
            return $v;
        }
    }
    return null;
}

foreach ([10, 100_000, 1_000_000] as $size) {
    $cache = buildCache($size);
    $key = "user:" . ($size - 7); // مفتاح قريب من الآخر

    $t1 = hrtime(true);
    directGet($cache, $key);
    $direct = (hrtime(true) - $t1) / 1e3; // ميكروثانية

    $t2 = hrtime(true);
    searchGet($cache, $key);
    $search = (hrtime(true) - $t2) / 1e3;

    printf(
        "حجم البيانات: %-9s | وصول مباشر O(1): %8.1f µs | دوران O(n): %10.1f µs\n",
        number_format($size),
        $direct,
        $search
    );
}

echo "\nالخلاصة: الوصول المباشر ثابت مهما كبرت البيانات، والدوران بيكبر معاها خطيًا.\n";
echo "ده سر الكاش والجلسات والإعدادات في لارافيل: مفتاح ثابت = O(1).\n";
