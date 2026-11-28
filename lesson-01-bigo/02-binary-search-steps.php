<?php
// الدرس 1: Big-O — الملف 2
// O(log n): البحث الثنائي — 20 خطوة وسط مليون عنصر
// شغّل: php 02-binary-search-steps.php

// بحث ثنائي على مصفوفة مرتبة + عدّاد خطوات
function binarySearch(array $sorted, int $target, int &$steps): bool
{
    $low = 0;
    $high = count($sorted) - 1;
    $steps = 0;

    while ($low <= $high) {
        $steps++;
        $mid = intdiv($low + $high, 2);   // بنفتح في النص
        if ($sorted[$mid] === $target) {
            return true;
        }
        if ($sorted[$mid] < $target) {
            $low = $mid + 1;              // نشيل النص الشمال
        } else {
            $high = $mid - 1;             // نشيل النص اليمين
        }
    }
    return false;
}

// بحث خطي للمقارنة: بيقلب صفحة صفحة (O(n))
function linearSearch(array $sorted, int $target, int &$steps): bool
{
    $steps = 0;
    foreach ($sorted as $value) {
        $steps++;
        if ($value === $target) {
            return true;
        }
    }
    return false;
}

$size = 1_000_000;
$sorted = range(1, $size);       // "قاموس" فيه مليون كلمة مرتبة
$target = 837_221;               // كلمة عشوائية وسط المليون

$binSteps = 0; // عدّاد الخطوات (بيتحدث بالمرجع جوه الدالة)
$linSteps = 0;
binarySearch($sorted, $target, $binSteps);
linearSearch($sorted, $target, $linSteps);

echo "بندور على الرقم $target وسط " . number_format($size) . " عنصر مرتبين\n\n";
echo "البحث الثنائي O(log n): لقاه في $binSteps خطوة بس\n";
echo "البحث الخطي   O(n):     لقاه في " . number_format($linSteps) . " خطوة\n\n";

// إثبات النظرية: log2(1,000,000) ≈ 19.9
echo "log2($size) = " . round(log($size, 2), 1) . " — وده سقف خطوات البحث الثنائي فعلًا\n\n";
echo "ده بالظبط اللي بيحصل لما تعمل index على عمود في MySQL:\n";
echo "قاعدة البيانات بتنزل في شجرة بحث (B-Tree) في خطوات معدودة بدل مسح المليون صف.\n";
