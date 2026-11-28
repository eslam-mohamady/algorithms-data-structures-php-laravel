# الدرس 9: الـ Queues والـ Priority Queues و Laravel Horizon

```bash
php 01-fifo-queue.php
php 02-priority-queue.php
php 03-idempotent-jobs.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-fifo-queue.php` | FIFO ضد LIFO + محاكاة dispatch/worker: رد فوري وتنفيذ في الخلفية |
| `02-priority-queue.php` | `SplPriorityQueue` (heap، O(log n)) + أولويات لارافيل بأسماء الـ queues وتحذير الـ starvation |
| `03-idempotent-jobs.php` | الفرق بين job آمن وخطير لو اتعاد + retry وfailed jobs |

## في لارافيل الحقيقي

```php
// job جديد: php artisan make:job SendConfirmationEmail
class SendConfirmationEmail implements ShouldQueue
{
    use Queueable;
    public function handle(): void { /* الكود هنا */ }
}

SendConfirmationEmail::dispatch($order);                    // على الـ queue الافتراضية
SendConfirmationEmail::dispatch($order)->onQueue('high');   // أولوية عالية
SendConfirmationEmail::dispatch($order)->delay(600);        // بعد 10 دقايق

// الـ worker (الأولوية بالترتيب):
// php artisan queue:work redis --queue=high,default,low --tries=3 --timeout=60

// Horizon: لوحة تحكم للـ Redis queues — مراقبة + auto scaling من config واحد
```

## قواعد الإنتاج

- الـ job لازم يكون idempotent (ممكن يتعاد بعد فشل)
- timeout لكل job + rate limiting للـ APIs الخارجية
- راقب failed_jobs بشكل دوري
