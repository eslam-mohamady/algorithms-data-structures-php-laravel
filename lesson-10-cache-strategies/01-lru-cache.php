<?php
// الدرس 10: استراتيجيات الـ Cache — الملف 1
// بناء LRU Cache بإيدينا في ~20 سطر: hash table + ترتيب استخدام — كل العمليات O(1)
// شغّل: php 01-lru-cache.php

class LRUCache
{
    // مصفوفة PHP بتحافظ على ترتيب الإدخال:
    // فبنستخدمها كـ hash table (وصول O(1)) وقايمة استخدام في نفس الوقت
    private array $store = [];

    public function __construct(private int $capacity)
    {
    }

    public function get(string $key): mixed
    {
        if (!array_key_exists($key, $this->store)) {
            return null; // miss
        }
        $value = $this->store[$key];
        // انقله للآخر = بقى الأحدث استخدامًا
        unset($this->store[$key]);
        $this->store[$key] = $value;
        return $value; // hit
    }

    public function put(string $key, mixed $value): void
    {
        unset($this->store[$key]);      // شيل القديم لو موجود
        $this->store[$key] = $value;    // ضيفه في الآخر (الأحدث)
        if (count($this->store) > $this->capacity) {
            $oldest = array_key_first($this->store); // الأقدم استخدامًا في الأول
            unset($this->store[$oldest]);            // الإزالة O(1)
        }
    }

    public function contents(): string
    {
        return '[' . implode(', ', array_keys($this->store)) . '] (الأقدم <- -> الأحدث)';
    }
}

$cache = new LRUCache(3); // سعة 3 بس

$cache->put('فيد:إسلام', 'بيانات الفيد');
$cache->put('فيد:سارة', 'بيانات الفيد');
$cache->put('فيد:أحمد', 'بيانات الفيد');
echo "بعد 3 إضافات:      {$cache->contents()}\n";

$cache->get('فيد:إسلام'); // إسلام اتستخدم — بقى الأحدث
echo "بعد get إسلام:     {$cache->contents()}\n";

$cache->put('فيد:منى', 'بيانات الفيد'); // الكاش مليان — نشيل مين؟
echo "بعد إضافة منى:     {$cache->contents()}\n";

echo "\nسارة طارت لأنها الأقدم استخدامًا، مش أقدم إضافة — إسلام نجا لأنه اتطلب قريب.\n";
echo "دي الفكرة: اللي استخدمته قريب غالبًا هتحتاجه تاني قريب.\n";
echo "وفي الانترفيوهات دي من أشهر الأسئلة: hash table + doubly linked list في هيكل واحد.\n";
