<?php
// الدرس 11: الخوارزميات الاحتمالية — الملف 2
// Count-Min Sketch: أكتر الهاشتاجات تكرارًا بجدول عدادات صغير ثابت الحجم
// شغّل: php 02-count-min-sketch.php

class CountMinSketch
{
    private array $table;   // صفوف × أعمدة من العدادات
    private int $rows;
    private int $cols;

    public function __construct(int $rows = 5, int $cols = 1_000)
    {
        $this->rows = $rows;
        $this->cols = $cols;
        $this->table = array_fill(0, $rows, array_fill(0, $cols, 0));
    }

    private function position(string $item, int $row): int
    {
        return abs(crc32("$row:$item")) % $this->cols; // كل صف ليه hash مختلفة (abs عشان 32-bit)
    }

    public function add(string $item): void
    {
        for ($r = 0; $r < $this->rows; $r++) {
            $this->table[$r][$this->position($item, $r)]++;
        }
    }

    /** التقدير: أقل قيمة من العدادات — بيبالغ أبدًا ما بيقلل */
    public function estimate(string $item): int
    {
        $min = PHP_INT_MAX;
        for ($r = 0; $r < $this->rows; $r++) {
            $min = min($min, $this->table[$r][$this->position($item, $r)]);
        }
        return $min;
    }

    public function memoryKb(): float
    {
        return $this->rows * $this->cols * 4 / 1024; // int per counter
    }
}

$cms = new CountMinSketch();
$exact = [];

// سيناريو تويتر: 100 ألف تويتة بهاشتاجات — كام هاشتاج مشهور وكام عابر
for ($i = 0; $i < 100_000; $i++) {
    $r = random_int(1, 100);
    $tag = match (true) {
        $r <= 30 => '#لارافيل',          // ترند قوي
        $r <= 50 => '#الدوري',           // ترند متوسط
        $r <= 60 => '#بي_إتش_بي',        // متوسط برضه
        default  => '#موضوع_' . random_int(1, 5_000), // آلاف العابرة
    };
    $cms->add($tag);
    $exact[$tag] = ($exact[$tag] ?? 0) + 1;
}

echo "الهاشتاج    | الحقيقي | تقدير CMS\n";
echo str_repeat('-', 42) . "\n";
foreach (['#لارافيل', '#الدوري', '#بي_إتش_بي', '#موضوع_42'] as $tag) {
    printf("%-11s | %7s | %9s\n", $tag, number_format($exact[$tag] ?? 0), number_format($cms->estimate($tag)));
}

echo "\nذاكرة الجدول: " . round($cms->memoryKb()) . " KB ثابتة — مهما زاد عدد الهاشتاجات المختلفة.\n";
echo "لاحظ: التقدير دايمًا >= الحقيقي (بيبالغ ولا بيقلل أبدًا)، والخطأ بيقل لما الجدول يكبر.\n";
echo "استخدامات: الترند، كشف الـ IPs اللي بتهاجم، الأكثر مشاهدة — كلها بذاكرة ثابتة.\n";
