<?php
// الدرس 10: استراتيجيات الـ Cache — الملف 2
// مقارنة FIFO وLFU وLRU على نفس نمط الاستخدام: مين بيحقق أعلى hit ratio؟
// شغّل: php 02-eviction-policies.php

// نمط استخدام واقعي: عناصر مشهورة بتتطلب كتير + زحمة مؤقتة لعناصر عابرة
function requestStream(): array
{
    $stream = [];
    // عناصر مشهورة دائمة (زي صفحات المشاهير في فيسبوك)
    $popular = ['A', 'B', 'C'];
    for ($i = 0; $i < 2_000; $i++) {
        if (random_int(1, 100) <= 70) {
            $stream[] = $popular[array_rand($popular)]; // 70% مشهورة
        } else {
            $stream[] = 'tmp' . random_int(1, 100);     // 30% عابرة
        }
    }
    return $stream;
}

function simulate(string $policy, array $stream, int $capacity = 20): float
{
    $store = [];   // key => metadata
    $hits = 0;

    foreach ($stream as $key) {
        if (isset($store[$key])) {
            $hits++;
            $store[$key]['freq']++;
            $store[$key]['time'] = microtime(true) + hrtime(true) / 1e9;
            continue;
        }
        if (count($store) >= $capacity) {
            // نشيل مين؟ حسب الاستراتيجية
            $victim = match ($policy) {
                'FIFO' => array_key_first($store), // أقدم دخول
                'LFU'  => array_reduce(array_keys($store), fn ($a, $b) => $store[$a]['freq'] <= $store[$b]['freq'] ? $a : $b, array_key_first($store)),
                'LRU'  => array_reduce(array_keys($store), fn ($a, $b) => $store[$a]['time'] <= $store[$b]['time'] ? $a : $b, array_key_first($store)),
            };
            unset($store[$victim]);
        }
        $store[$key] = ['freq' => 1, 'time' => microtime(true) + hrtime(true) / 1e9];
    }

    return $hits / count($stream) * 100;
}

$stream = requestStream();

echo "نفس نمط الطلبات (2000 طلب، كاش سعته 20) على الاستراتيجيات التلاتة:\n\n";
foreach (['FIFO', 'LFU', 'LRU'] as $policy) {
    printf("  %-5s hit ratio: %.1f%%\n", $policy, simulate($policy, $stream));
}

echo "\nالـ hit ratio هو المقياس الأهم: كل نقطة زيادة = استعلامات أقل على قاعدة البيانات.\n\n";

echo "في Redis بتحدد السياسة في الإعدادات:\n";
echo "  maxmemory 256mb\n";
echo "  maxmemory-policy allkeys-lru    # أو allkeys-lfu أو volatile-lru\n\n";
echo "Redis بيستخدم LRU تقريبي (عينة مفاتيح مش مسح كامل) — أسرع والنتيجة قريبة جدًا.\n";
