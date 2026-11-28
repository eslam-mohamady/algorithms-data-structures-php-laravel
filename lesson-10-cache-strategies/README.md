# الدرس 10: استراتيجيات الـ Cache (LRU وLFU وRedis)

```bash
php 01-lru-cache.php
php 02-eviction-policies.php
php 03-invalidation-stampede.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-lru-cache.php` | بناء LRU cache كامل في ~20 سطر، كل العمليات O(1) — سؤال الانترفيوهات الأشهر |
| `02-eviction-policies.php` | مقارنة FIFO وLFU وLRU على نفس نمط الطلبات: مين أعلى hit ratio |
| `03-invalidation-stampede.php` | مشكلتين حقيقيتين: الكاش القديم بعد التعديل، والـ stampede وحلها بالـ lock |

## في لارافيل الحقيقي

```php
// سطر واحد: موجود؟ هاته. مش موجود؟ احسبه وخزنه
$stats = Cache::remember('stats', 600, fn () => DB::table('orders')->count());

// invalidation عند التعديل (observer على الموديل)
Cache::forget("product:{$product->id}:price");
Cache::tags(['products'])->flush();       // امسح مجموعة مرة واحدة

// stampede protection: طلب واحد بس يعيد الحساب
$value = Cache::lock('expensive-key', 10)->get(fn () => expensiveComputation());
```

## في Redis

```
maxmemory 256mb
maxmemory-policy allkeys-lru     # شيل الأقدم استخدامًا من أي مفتاح
# بدائل: allkeys-lfu (الأقل تكرارًا) / volatile-lru (بس اللي ليها TTL)
```
