<?php
// الدرس 10: استراتيجيات الـ Cache — الملف 3
// مشاكل الكاش الحقيقية: invalidation + cache stampede والحل بالـ lock
// شغّل: php 03-invalidation-stampede.php

// === 1) الـ invalidation: الكاش القديم لازم يتمسح لما البيانات تتغير ===
$cache = ['product:5:price' => 1000];

echo "=== مشكلة الـ invalidation ===\n";
echo "سعر المنتج في الكاش: {$cache['product:5:price']}\n";
echo "الأدمن غيّر السعر لـ 850 في قاعدة البيانات...\n";

// الحل 1: امسح المفتاح لما البيانات تتغير (في لارافيل: observer على الموديل)
$cache = [];
echo "مسحنا المفتاح — أول طلب جاي هيحسب السعر الجديد ويخزنه.\n";
// في لارافيل: Cache::tags(['products'])->flush() بتمسح مجموعة مفاتيح مرة واحدة
echo "\n";

// === 2) الـ cache stampede: مفتاح مشهور انتهى = آلاف الطلبات على قاعدة البيانات ===
echo "=== مشكلة الـ cache stampede ===\n";
$dbQueries = 0;

// بدون lock: 1000 طلب وصلوا لما المفتاح انتهى — كلهم هيحسبوا
function requestWithoutLock(): void
{
    global $dbQueries;
    $cacheValue = null; // المفتاح منتهي
    if ($cacheValue === null) {
        $dbQueries++; // كل طلب بيضرب قاعدة البيانات!
        // compute expensive value...
    }
}
for ($i = 0; $i < 1_000; $i++) {
    requestWithoutLock();
}
echo "من غير lock: 1000 طلب = $dbQueries استعلام تقيل على قاعدة البيانات\n\n";

// مع lock: طلب واحد بس يعيد الحساب والباقي يستنى النتيجة
$dbQueries = 0;
$lockHolder = null;
function requestWithLock(): void
{
    global $dbQueries, $lockHolder;
    $cacheValue = null;
    if ($cacheValue === null) {
        if ($lockHolder === null) {
            $lockHolder = true;   // أول طلب بياخد الـ lock
            $dbQueries++;         // هو بس اللي بيحسب
            $cacheValue = 'القيمة الجديدة'; // ويخزنها
            $lockHolder = null;
        }
        // الباقي استنى ولقى القيمة جاهزة في الكاش
    }
}
for ($i = 0; $i < 1_000; $i++) {
    requestWithLock();
}
echo "مع lock: 1000 طلب = $dbQueries استعلام واحد بس\n\n";

echo "في لارافيل جاهزة: Cache::lock('key', 10)->get(fn () => /* احسب */)\n";
echo "واختيار TTL حسب أهمية الدقة: الكاش بتاعك مسموح يبقى قديم شوية ولا لأ؟\n";
