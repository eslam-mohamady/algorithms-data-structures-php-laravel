<?php
// الدرس 2: Hash Tables — الملف 4
// بناء Bloom Filter بإيدينا: إزاي إنستجرام بتشيك اليوزرنيم في أجزاء من الثانية
// شغّل: php 04-bloom-filter.php

class BloomFilter
{
    private string $bits;        // مصفوفة البتات (نص من 0/1 عشان التبسيط)
    private int $size;
    private int $numHashes;

    public function __construct(int $size = 65_536, int $numHashes = 3)
    {
        $this->size = $size;
        $this->numHashes = $numHashes;
        $this->bits = str_repeat('0', $size);
    }

    /** تلات هاش فانكشنز مختلفين (في لارافيل هتستخدم Redis setbit/getbit) */
    private function positions(string $item): array
    {
        $positions = [];
        for ($i = 0; $i < $this->numHashes; $i++) {
            $positions[] = abs(crc32("$i:$item")) % $this->size;
        }
        return $positions;
    }

    public function add(string $item): void
    {
        foreach ($this->positions($item) as $pos) {
            $this->bits[$pos] = '1'; // ارفع البتات التلاتة
        }
    }

    /** true = غالبًا محجوز (روح اتأكد من قاعدة البيانات)، false = أكيد مش محجوز */
    public function mightExist(string $item): bool
    {
        foreach ($this->positions($item) as $pos) {
            if ($this->bits[$pos] === '0') {
                return false; // بت صفر واحد = أكيد مش موجود، مية في المية
            }
        }
        return true;
    }
}

$filter = new BloomFilter();

// سيناريو إنستجرام: مليون يوزر محجوزين... هنجرب بـ 1000 عشان السرعة
$taken = [];
for ($i = 1; $i <= 1_000; $i++) {
    $username = "user$i";
    $filter->add($username);
    $taken[$username] = true;
}

// 1) مفيش false negatives أبدًا: كل يوزر محجوز لازم الفلتر يقول "غالبًا محجوز"
$missed = 0;
foreach ($taken as $name => $_) {
    if (!$filter->mightExist($name)) {
        $missed++;
    }
}
echo "false negatives (مستحيل يحصل): $missed من أصل " . count($taken) . "\n";

// 2) false positives: نسأل عن يوزرنيمات جديدة مش محجوزة
$checked = 10_000;
$falsePositives = 0;
for ($i = 1; $i <= $checked; $i++) {
    $candidate = "new_user_$i";
    if (!isset($taken[$candidate]) && $filter->mightExist($candidate)) {
        $falsePositives++;
    }
}
$rate = $falsePositives / $checked * 100;
echo "false positives: $falsePositives من أصل " . number_format($checked) . " ({$rate}%)\n\n";

echo "النتيجة: حوالي " . (100 - round($rate)) . "% من الأسئلة اتردّت فورًا من الفلتر\n";
echo "من غير ما قاعدة البيانات تشتغل خالص — والباقي بس هو اللي بيتحقق منها.\n";
echo "في الإنتاج: Redis setbit/getbit، أو باكدج RedisBloom بأمر واحد BF.ADD / BF.EXISTS.\n";
