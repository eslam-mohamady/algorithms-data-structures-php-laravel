<?php
// الدرس 3: Arrays و Linked Lists — الملف 1
// الذاكرة: مصفوفة PHP العادية ضد SplFixedArray — القياس الحقيقي بـ memory_get_usage
// شغّل: php 01-array-memory.php

const N = 200_000; // 200 ألف عنصر يكفوا يبان الفرق

// 1) مصفوفة PHP العادية: في الحقيقة hash table مرتبة — مرنة بس تقيلة
$before = memory_get_usage();
$plain = [];
for ($i = 0; $i < N; $i++) {
    $plain[$i] = $i;
}
$plainMem = memory_get_usage() - $before;

// 2) SplFixedArray: حجم ثابت وتخزين متصل زي C — ذاكرة أقل بكتير
$before = memory_get_usage();
$fixed = new SplFixedArray(N);
for ($i = 0; $i < N; $i++) {
    $fixed[$i] = $i;
}
$fixedMem = memory_get_usage() - $before;

printf("عدد العناصر: %s\n\n", number_format(N));
printf("مصفوفة عادية:  %8.2f MB (%.0f بايت لكل عنصر)\n", $plainMem / 1e6, $plainMem / N);
printf("SplFixedArray: %8.2f MB (%.0f بايت لكل عنصر)\n", $fixedMem / 1e6, $fixedMem / N);
printf("التوفير: %.1f مرة أقل ذاكرة\n\n", $plainMem / max($fixedMem, 1));

echo "العنصر الواحد في مصفوفة PHP بياخد عشرات البايتات حتى لو رقم صغير،\n";
echo "لأنها hash table مرتبة مش كتلة متصلة. المرونة مش ببلاش.\n";
echo "المقابل في SplFixedArray: لازم تعرف الحجم مقدمًا ومفيهاش مفاتيح نصية.\n";
