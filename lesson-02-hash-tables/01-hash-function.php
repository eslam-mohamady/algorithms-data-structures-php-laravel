<?php
// الدرس 2: Hash Tables — الملف 1
// الهاش فانكشن: أي إدخال -> رقم ثابت الطول -> عنوان في مصفوفة
// شغّل: php 01-hash-function.php

const TABLE_SIZE = 16; // حجم مصفوفة التخزين

// هاش فانكشن بسيطة: بناخد crc32 (رقم ثابت الطول) ونحوّله لعنوان داخل المصفوفة
function address(string $key): int
{
    return abs(crc32($key)) % TABLE_SIZE; // abs: على 32-bit crc32 ممكن ترجع رقم سالب — نفس المفتاح = نفس العنوان دايمًا
}

$keys = ['eslam', 'instagram', 'user:5', 'config:app.name', 'netflix', 'google'];

echo "المفتاح              -> crc32        -> العنوان في مصفوفة من " . TABLE_SIZE . " خانة\n";
echo str_repeat('-', 62) . "\n";
foreach ($keys as $key) {
    printf("%-20s -> %10u -> خانة %d\n", $key, crc32($key), address($key));
}

// الحتمية: نفس المفتاح مرة تانية لازم يطلع نفس العنوان
echo "\nالحتمية: address('eslam') = " . address('eslam') . " في كل مرة بنشغل السكريبت.\n";

// التوزيع: 10000 مفتاح عشوائي على 16 خانة — المفروض توزيع متساوي تقريبًا
$bins = array_fill(0, TABLE_SIZE, 0);
for ($i = 0; $i < 10_000; $i++) {
    $bins[address("user:$i")]++;
}
echo "\nتوزيع 10,000 مفتاح على " . TABLE_SIZE . " خانة (المتوقع ~625 لكل خانة):\n";
foreach ($bins as $i => $count) {
    printf("خانة %2d: %4d %s\n", $i, $count, str_repeat('█', intdiv($count, 50)));
}

echo "\nدي الفكرة كلها: فانكشن سريعة وحتمية وموزعة بالتساوي = وصول O(1).\n";
