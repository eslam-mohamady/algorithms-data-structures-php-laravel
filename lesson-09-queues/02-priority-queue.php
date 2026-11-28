<?php
// الدرس 9: الـ Queues — الملف 2
// Priority queue بـ SplPriorityQueue (heap جواه): الأهم يتنفذ الأول
// + محاكاة أولويات لارافيل بأسماء الـ queues (high/default/low)
// شغّل: php 02-priority-queue.php

// إيميل إعادة كلمة السر لازم يوصل في ثانية — النشرة الأسبوعية ممكن تستنى ساعة
$pq = new SplPriorityQueue();
$pq->insert('إيميل: نشرة أسبوعية', 1);        // أولوية قليلة
$pq->insert('إيميل: إعادة كلمة السر', 100);   // أولوية قصوى
$pq->insert('معالجة: ضغط صورة', 5);
$pq->insert('إيميل: تأكيد طلب', 50);
$pq->insert('تقرير: نهاية الشهر', 2);

echo "=== Priority Queue: الأهم الأول بغض النظر عن وقت الدخول ===\n";
while (!$pq->isEmpty()) {
    echo '  extract: ' . $pq->extract() . "\n";
}

echo "\nالإضافة والسحب O(log n) بس، لأن الـ heap بيعدل مسار واحد في الشجرة،\n";
echo "بدل ما ترتب القايمة كلها كل مرة O(n log n).\n\n";

// === طريقة لارافيل: queues مسمّاة ===
// worker بيتشغل: php artisan queue:work --queue=high,default,low
$queues = [
    'high'    => new SplQueue(),
    'default' => new SplQueue(),
    'low'     => new SplQueue(),
];

// dispatch(...)->onQueue('high')
$queues['default']->enqueue('إيميل نشرة');
$queues['high']->enqueue('إيميل إعادة كلمة سر');
$queues['low']->enqueue('تنضيف لوجز قديمة');
$queues['default']->enqueue('معالجة صورة');
$queues['high']->enqueue('إشعار دفع ناجح');

echo "=== الـ worker بيمشي بالترتيب high ثم default ثم low ===\n";
foreach (['high', 'default', 'low'] as $name) {
    while (!$queues[$name]->isEmpty()) {
        echo "  [$name] " . $queues[$name]->dequeue() . "\n";
    }
}

echo "\nتحذير: لو high مليانة دايمًا، low عمرها ما هتتنفذ (starvation) —\n";
echo "خصص workers مستقلة لكل queue، أو راقبها بـ Horizon.\n";
