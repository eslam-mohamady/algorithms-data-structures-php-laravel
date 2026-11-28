<?php
// الدرس 3: Arrays و Linked Lists — الملف 3
// cache locality: اللف على مصفوفة متصلة أسرع من المشي على عقد مبعثرة
// ومحاكاة chunk/cursor في لارافيل: الذاكرة تفضل ثابتة مهما كبر "الجدول"
// شغّل: php 03-locality-and-chunking.php

const N = 1_000_000;

// === 1) الترتيب الطبيعي ضد الترتيب العشوائي في الوصول ===
$data = range(1, N);

$sequential = array_keys($data);
$random = $sequential;
shuffle($random);

$t1 = hrtime(true);
$sum = 0;
foreach ($sequential as $i) {
    $sum += $data[$i]; // وصول متتالي: المعالج بيجيب دفعات جاهزة
}
$seqTime = (hrtime(true) - $t1) / 1e6;

$t2 = hrtime(true);
$sum = 0;
foreach ($random as $i) {
    $sum += $data[$i]; // وصول عشوائي: كل خطوة رحلة جديدة للرامات
}
$randTime = (hrtime(true) - $t2) / 1e6;

echo "=== cache locality ===\n";
printf("لف على مليون عنصر بالترتيب:  %6.1f ms\n", $seqTime);
printf("نفس اللف بترتيب عشوائي:      %6.1f ms (أبطأ %.1f مرة)\n\n", $randTime, $randTime / max($seqTime, 0.001));

// === 2) تحميل الكل مرة واحدة ضد chunk (زي User::all ضد User::chunk) ===
function fakeTable(int $rows): array
{
    $table = [];
    for ($i = 1; $i <= $rows; $i++) {
        $table[$i] = "صف رقم $i — بيانات كتير هنا عشان الصف يبقى ليه وزن";
    }
    return $table;
}

$table = fakeTable(100_000);

// User::all: كل الصفوف في الذاكرة مرة واحدة
$before = memory_get_usage();
$all = array_values($table);
$peakAll = memory_get_usage() - $before;
unset($all);

// chunk: قطعة صغيرة في المرة — الذاكرة ثابتة
$before = memory_get_usage();
$processed = 0;
foreach (array_chunk($table, 1_000, true) as $chunk) {
    foreach ($chunk as $row) {
        $processed++; // اعمل اللي عايزه بالصف
    }
}
$peakChunk = memory_get_usage() - $before;

echo "=== chunk ضد all (زي Laravel بالظبط) ===\n";
printf("تحميل الكل (User::all):    %6.1f MB\n", $peakAll / 1e6);
printf("قطعة قطعة (chunk 1000):    %6.1f MB — معالجة %s صف\n\n", $peakChunk / 1e6, number_format($processed));

echo "ده الفرق بين job بيخلص في ثواني وjob بيوقع السيرفر بخطأ نفاد الذاكرة.\n";
echo "في لارافيل: User::chunk(1000, ...) أو cursor() أو lazy collections.\n";
