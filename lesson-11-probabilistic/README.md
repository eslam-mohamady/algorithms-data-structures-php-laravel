# الدرس 11: الخوارزميات الاحتمالية (HyperLogLog وCount-Min Sketch)

```bash
php 01-hyperloglog.php
php 02-count-min-sketch.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-hyperloglog.php` | HLL مبسطة من الصفر: عدّ فريدين بذاكرة ~1KB مع خطأ معروف، مقارنة بالـ Set الدقيق |
| `02-count-min-sketch.php` | CMS من الصفر: أكثر الهاشتاجات تكرارًا بجدول ثابت، التقدير بيبالغ ولا بيقلل |

## في لارافيل + Redis الحقيقي

```php
// عدّ الزوار الفريدين: 12KB وخطأ ~1% بدل جيجابايتات
Redis::pfadd('visitors:2026-11-28', $userId);
Redis::pfcount('visitors:2026-11-28');
Redis::pfmerge('visitors:week', 'visitors:day1', 'visitors:day2'); // دمج بدون إعادة حساب

// Bloom Filter (من درس 2): هل العنصر موجود؟ نعم ممكن / لا أكيد
Redis::executeRaw(['BF.ADD', 'usernames', $name]);
Redis::executeRaw(['BF.EXISTS', 'usernames', $name]);
```

## صندوق الأدوات الاحتمالي

| الأداة | السؤال | الضمان |
|---|---|---|
| Bloom Filter | موجود؟ | "لأ" أكيد، "أيوه" محتمل |
| HyperLogLog | كام عنصر مختلف؟ | خطأ ~1% بذاكرة 12KB |
| Count-Min Sketch | اتكرر كام مرة؟ | بيبالغ ولا بيقلل |

القاعدة المشتركة: مقايضة دقة بسيطة معروفة بذاكرة صغيرة ثابتة.
