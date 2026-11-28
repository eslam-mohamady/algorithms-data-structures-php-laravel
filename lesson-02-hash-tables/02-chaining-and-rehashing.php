<?php
// الدرس 2: Hash Tables — الملف 2
// بناء Hash Table بإيدينا: chaining للـ collisions + rehashing تلقائي
// شغّل: php 02-chaining-and-rehashing.php

class MiniHashTable
{
    private array $buckets;
    private int $size = 8;      // عدد الخانات الحالي
    private int $count = 0;     // عدد العناصر
    public int $rehashes = 0;   // كام مرة وسّعنا المصفوفة

    public function __construct()
    {
        $this->buckets = array_fill(0, $this->size, []);
    }

    private function address(string $key, int $size): int
    {
        return abs(crc32($key)) % $size; // abs: crc32 ممكن ترجع سالب على 32-bit
    }

    public function put(string $key, mixed $value): void
    {
        // rehashing: لو امتلأنا فوق 75%، بنضاعف الحجم ونعيد توزيع كل العناصر
        if ($this->count >= $this->size * 0.75) {
            $this->rehash();
        }
        $addr = $this->address($key, $this->size);
        // chaining: كل خانة قائمة صغيرة من أزواج [مفتاح, قيمة]
        foreach ($this->buckets[$addr] as &$pair) {
            if ($pair[0] === $key) {
                $pair[1] = $value; // تحديث مفتاح موجود
                return;
            }
        }
        $this->buckets[$addr][] = [$key, $value];
        $this->count++;
    }

    public function get(string $key): mixed
    {
        $addr = $this->address($key, $this->size);
        foreach ($this->buckets[$addr] as $pair) {
            if ($pair[0] === $key) {
                return $pair[1];
            }
        }
        return null;
    }

    private function rehash(): void
    {
        $old = $this->buckets;
        $this->size *= 2;
        $this->rehashes++;
        $this->buckets = array_fill(0, $this->size, []);
        $this->count = 0;
        foreach ($old as $bucket) {
            foreach ($bucket as [$k, $v]) {
                $this->put($k, $v); // إعادة توزيع على الحجم الجديد
            }
        }
    }

    public function stats(): string
    {
        $lengths = array_map('count', $this->buckets);
        return "خانات: {$this->size} | عناصر: {$this->count} | أطول سلسلة: " . max($lengths);
    }
}

$table = new MiniHashTable();

// بنحط ألف مفتاح ونشوف التوسّع التلقائي شغال
for ($i = 1; $i <= 1_000; $i++) {
    $table->put("user:$i", "بيانات $i");
}

echo "بعد إدخال 1000 عنصر:\n";
echo $table->stats() . "\n";
echo "عدد مرات الـ rehashing: {$table->rehashes}\n\n";

// الاسترجاع O(1): حتى بعد التوسعات، الوصول مباشر
echo "get('user:999') = " . $table->get('user:999') . "\n";
echo "get('user:9999') = " . var_export($table->get('user:9999'), true) . " (مش موجود)\n\n";

echo "نفس الفكرة بالظبط شغالة جوه PHP نفسه: كل مصفوفة بتكتبها هي hash table تحت الغطاء.\n";
