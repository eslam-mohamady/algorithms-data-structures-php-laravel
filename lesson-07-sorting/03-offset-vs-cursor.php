<?php
// الدرس 7: الـ Sorting — الملف 3
// الـ pagination: offset الغالي ضد cursor — محاكاة بعدّاد صفوف مقروءة
// شغّل: php 03-offset-vs-cursor.php

// جدول وهمي: مليون صف بمعرفات متتالية
const TOTAL = 1_000_000;
const PAGE_SIZE = 20;

// offset pagination (زي paginate في لارافيل):
// MySQL بتقرا offset + limit صف وترمي الـ offset
function offsetPage(int $page): array
{
    $offset = ($page - 1) * PAGE_SIZE;
    $rowsRead = $offset + PAGE_SIZE; // الصفوف اللي قاعدة البيانات لامستها
    return ['page' => $page, 'rows_read' => $rowsRead];
}

// cursor pagination (زي cursorPaginate):
// where id > آخر id شفته — الـ index بينقلك على طول
function cursorPage(int $lastSeenId): array
{
    $rowsRead = PAGE_SIZE; // عشرين صف بس مهما رحت بعيد
    return ['after_id' => $lastSeenId, 'rows_read' => $rowsRead];
}

echo "=== offset (paginate) ===\n";
foreach ([1, 100, 10_000, 50_000] as $page) {
    $r = offsetPage($page);
    printf(
        "صفحة %7s: قاعدة البيانات قريت %12s صف عشان ترجع 20\n",
        number_format($r['page']),
        number_format($r['rows_read'])
    );
}

echo "\n=== cursor (cursorPaginate) ===\n";
foreach ([20, 2_000, 200_000, 999_980] as $lastId) {
    $r = cursorPage($lastId);
    printf(
        "بعد id = %-9s: قاعدة البيانات قريت %s صف بس — في أي عمق\n",
        number_format($r['after_id']),
        $r['rows_read']
    );
}

echo "\nوفي paginate كمان فيه استعلام count على الجدول كله (غالي) — simplePaginate بيشيله.\n";
echo "تويتر وفيسبوك بيستخدموا cursor في الـ infinite scroll: مفيش قفز لصفحة رقم معينة،\n";
echo "بس في الـ feed ده مش مهم أصلًا.\n\n";

echo "في لارافيل:\n";
echo "  Product::paginate(20);        // offset + count — للوحات التحكم الصغيرة\n";
echo "  Product::simplePaginate(20);  // offset من غير count\n";
echo "  Product::cursorPaginate(20);  // cursor — للـ feeds والجداول الكبيرة\n";
echo "  Product::chunkById(1000, ...);// لمعالجة الملايين في الـ jobs (آمن مع التعديل)\n";
