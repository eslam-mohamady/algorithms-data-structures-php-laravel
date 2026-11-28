<?php
// الدرس 9: الـ Queues — الملف 1
// FIFO queue ضد stack + محاكاة worker بيسحب jobs في الخلفية
// شغّل: php 01-fifo-queue.php

// === Queue: الأول يدخل الأول يخرج (FIFO) — زي طابور الشباك ===
$queue = new SplQueue();
$queue->enqueue('إيميل تأكيد الحجز');   // enqueue: ضيف في الآخر O(1)
$queue->enqueue('معالجة صورة');
$queue->enqueue('توليد تقرير');

echo "=== Queue (FIFO): أول واحد وصل هو أول واحد يتخدم ===\n";
while (!$queue->isEmpty()) {
    echo '  dequeue: ' . $queue->dequeue() . "\n"; // اسحب من الأول O(1)
}

// === Stack: آخر واحد دخل هو أول واحد يخرج (LIFO) — زي طبق فوق طبق ===
$stack = new SplStack();
$stack->push('صفحة الرئيسية');
$stack->push('صفحة المنتج');
$stack->push('صفحة الدفع');

echo "\n=== Stack (LIFO): زرار الرجوع في المتصفح ===\n";
while (!$stack->isEmpty()) {
    echo '  رجوع من: ' . $stack->pop() . "\n";
}

// === محاكاة الـ asynchronous processing زي لارافيل بالظبط ===
echo "\n=== الرد الفوري + الشغل في الخلفية ===\n";

$jobs = new SplQueue();

// الريكويست: حط الشغلانة في الـ queue ورد على طول
function requestBookTicket(SplQueue $jobs, string $user): string
{
    $jobs->enqueue(['send-confirmation-email', $user]); // dispatch()
    return "تم الحجز يا $user! (الرد رجع في أجزاء من الثانية)";
}

echo requestBookTicket($jobs, 'إسلام') . "\n";
echo requestBookTicket($jobs, 'سارة') . "\n\n";

// الـ worker: process منفصل بيسحب وينفذ (queue:work)
echo "الـ worker شغال في الخلفية:\n";
while (!$jobs->isEmpty()) {
    [$job, $user] = $jobs->dequeue();
    echo "  ينفذ $job للمستخدم $user ... تم (الإيميل وصل بعدها بثواني)\n";
}

echo "\nلو جالك ألف طلب فجأة: الشغلانات بتستنى في الطابور بدل ما السيرفر يقع.\n";
