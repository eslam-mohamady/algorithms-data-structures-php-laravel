<?php
// الدرس 9: الـ Queues — الملف 3
// الـ job الـ idempotent: لو اتنفذ مرتين النتيجة تبقى زي ما هي
// + retry بمحاولات محددة وفشل نهائي يروح failed jobs
// شغّل: php 03-idempotent-jobs.php

// === غلط: job مش idempotent — لو اتعاد بيخصم الفلوس مرتين! ===
class BadChargeJob
{
    public static function handle(array &$wallet, int $amount): void
    {
        $wallet['balance'] -= $amount; // كل تنفيذ بيخصم من جديد
    }
}

// === صح: idempotent — بنشيك إن الشغلانة اتعملت قبل كده ===
class GoodChargeJob
{
    public static function handle(array &$wallet, int $amount, string $jobId): void
    {
        if (in_array($jobId, $wallet['processed_jobs'], true)) {
            return; // اتنفذت قبل كده — سيبها
        }
        $wallet['balance'] -= $amount;
        $wallet['processed_jobs'][] = $jobId;
    }
}

echo "=== job مش idempotent (كارثة لو اتعاد) ===\n";
$wallet = ['balance' => 1000, 'processed_jobs' => []];
BadChargeJob::handle($wallet, 250);
BadChargeJob::handle($wallet, 250); // retry بعد فشل وهمي
echo "الرصيد: {$wallet['balance']} (اتخصم 500 بدل 250!)\n\n";

echo "=== job idempotent (آمن مهما اتعاد) ===\n";
$wallet = ['balance' => 1000, 'processed_jobs' => []];
GoodChargeJob::handle($wallet, 250, 'job-abc');
GoodChargeJob::handle($wallet, 250, 'job-abc'); // نفس الـ jobId = مفيش أثر
echo "الرصيد: {$wallet['balance']} (اتخصم 250 مرة واحدة بس)\n\n";

// === محاكاة retry + failed jobs ===
function runWithRetry(callable $job, string $name, int $maxTries = 3): void
{
    for ($try = 1; $try <= $maxTries; $try++) {
        try {
            $job();
            echo "  '$name' نجحت من المحاولة $try\n";
            return;
        } catch (Throwable $e) {
            echo "  '$name' فشلت (محاولة $try): {$e->getMessage()}\n";
            // في لارافيل: backoff بين المحاولات + تسجيل في failed_jobs
        }
    }
    echo "  '$name' راحت جدول failed_jobs — تقدر تراجعها وتعيد تشغيلها بعد الإصلاح\n";
}

echo "=== retry مع failed jobs ===\n";
runWithRetry(fn () => print(''), 'إرسال إيميل'); // بينجح
$flaky = 0;
runWithRetry(function () use (&$flaky) {
    $flaky++;
    if ($flaky < 3) {
        throw new RuntimeException('الـ API الخارجي وقع');
    }
}, 'تصدير تقرير');
runWithRetry(fn () => throw new RuntimeException('API ميتة خالص'), 'مزامنة مخزون');

echo "\nوفي الإنتاج: timeout لكل job، rate limiting للـ APIs الخارجية، وHorizon للمراقبة.\n";
