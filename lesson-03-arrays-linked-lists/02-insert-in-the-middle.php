<?php
// الدرس 3: Arrays و Linked Lists — الملف 2
// الإدراج في النص: المصفوفة بتزحزح كل اللي بعدها (O(n)) — القائمة المرتبطة بتغير مؤشرين (O(1))
// شغّل: php 02-insert-in-the-middle.php

const N = 50_000;
const INSERTS = 2_000;

// --- المصفوفة: الإضافة في الأول بتحرك كل العناصر خطوة ---
$arr = range(1, N);
$t1 = hrtime(true);
for ($i = 0; $i < INSERTS; $i++) {
    array_unshift($arr, -$i); // كل مرة بيزحزح المصفوفة كلها
}
$arrTime = (hrtime(true) - $t1) / 1e6;

// --- القائمة المرتبطة المزدوجة: الإضافة من الأول بتغير مؤشرين بس ---
$list = new SplDoublyLinkedList();
for ($i = 1; $i <= N; $i++) {
    $list->push($i);
}
$t2 = hrtime(true);
for ($i = 0; $i < INSERTS; $i++) {
    $list->unshift(-$i); // O(1) مهما كبرت القائمة
}
$listTime = (hrtime(true) - $t2) / 1e6;

printf("إدخال %s عنصر في الأول على هيكل فيه %s عنصر:\n\n", number_format(INSERTS), number_format(N));
printf("array_unshift:          %8.1f ms — كل إدخال بيزحزح المصفوفة كلها O(n)\n", $arrTime);
printf("SplDoublyLinkedList:    %8.1f ms — كل إدخال بيغير مؤشرين بس O(1)\n", $listTime);
printf("الفرق: %.0f مرة أسرع\n\n", $arrTime / max($listTime, 0.001));

echo "عشان كده فيسبوك مش بتخزن قوائم الأصدقاء والـ timeline في مصفوفة عادية:\n";
echo "الإدراج والحذف بيحصل كل ثانية، ومحدش يقدر يزحزح مليون عنصر مع كل عملية.\n";
