<?php
// الدرس 11: الخوارزميات الاحتمالية — الملف 1
// HyperLogLog مبسطة: عدّ الزوار الفريدين بذاكرة ثابتة صغيرة + مقارنة بالـ Set الدقيق
// شغّل: php 01-hyperloglog.php

// فكرة HLL: اعمل hash لكل عنصر وشوف أطول سلسلة أصفار في البداية
// سلسلة أصفار طويلة = حظ نادر = عدد عناصر كبير
class SimpleHyperLogLog
{
    /** @var int[] كل bucket بيحتفظ بأطول سلسلة أصفار شافها */
    private array $buckets;
    private int $numBuckets;

    public function __construct(int $numBuckets = 1_024)
    {
        $this->numBuckets = $numBuckets;
        $this->buckets = array_fill(0, $numBuckets, 0);
    }

    public function add(string $item): void
    {
        // 64-bit hash: أول bits بتختار الـ bucket، الباقي بنعد أصفاره
        $hash = md5($item, true); // 16 بايت = 128 bit
        $bits = '';
        foreach (str_split($hash) as $byte) {
            $bits .= str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT);
        }
        $bucketBits = 10; // 2^10 = 1024 bucket
        $bucket = bindec(substr($bits, 0, $bucketBits));
        $rest = substr($bits, $bucketBits);
        $leadingZeros = strspn($rest, '0') + 1; // أطول سلسلة أصفار
        $this->buckets[$bucket] = max($this->buckets[$bucket], $leadingZeros);
    }

    /** التقدير التقريبي لعدد العناصر المختلفة */
    public function count(): int
    {
        $m = $this->numBuckets;
        $sum = 0.0;
        foreach ($this->buckets as $maxZeros) {
            $sum += 2 ** (-$maxZeros);
        }
        $estimate = 0.794 * $m * $m / $sum; // الصيغة التقريبية (مبسطة)
        return (int) round($estimate);
    }

    public function memoryBytes(): int
    {
        return $this->numBuckets; // بايت واحد لكل bucket = 1KB تقريبًا
    }
}

$hll = new SimpleHyperLogLog();
$exact = [];

// 200 ألف زيارة — فيهم تكرار كتير، الفريدين أقل
$totalVisits = 200_000;
for ($i = 0; $i < $totalVisits; $i++) {
    $userId = 'user_' . random_int(1, 50_000);
    $hll->add($userId);
    $exact[$userId] = true;
}

$exactCount = count($exact);
$estimate = $hll->count();
$error = abs($estimate - $exactCount) / $exactCount * 100;

echo "زيارات: " . number_format($totalVisits) . "\n";
echo "العدد الحقيقي للفريدين (Set): " . number_format($exactCount) . "\n";
echo "تقدير HyperLogLog: " . number_format($estimate) . " (خطأ " . round($error, 2) . "%)\n\n";
echo "ذاكرة الـ Set: ميجابايتات | ذاكرة HLL: ~" . number_format($hll->memoryBytes()) . " بايت بس\n\n";

echo "في Redis جاهزة بدقة معيارية (12KB وخطأ ~1%):\n";
echo "  Redis::pfadd('visitors:2026-11-28', \$userId);\n";
echo "  Redis::pfcount('visitors:2026-11-28');\n";
echo "  Redis::pfmerge('visitors:week', 'visitors:day1', 'visitors:day2', ...);\n";
echo "ودمج الأيام بـ pfmerge بيشتغل من غير إعادة حساب — دي أقوى ميزة.\n";
