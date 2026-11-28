# الدرس 12: Recursion وDynamic Programming وGreedy (ختام الكورس)

```bash
php 01-fibonacci-dp.php
php 02-recursion-in-practice.php
php 03-greedy-and-edit-distance.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-fibonacci-dp.php` | فيبوناتشي بالعدّاد والوقت: recursion ساذجة (>مليون استدعاء) ضد memoization ضد bottom-up (30 بس) |
| `02-recursion-in-practice.php` | recursion حقيقية: شجرة تصنيفات + المشي على مجلدات الملفات + تحذير الـ stack overflow |
| `03-greedy-and-edit-distance.php` | Greedy الفكة (بتنجح وبتفشل)، وDP بيصلح الفشل، وlevenshtein الجاهزة |

## في لارافيل الحقيقي

```php
// memoization على مستوى التطبيق = الكاش اللي اتعلمناه في درس 10
$result = Cache::remember("report:$userId", 3600, fn () => $this->buildReport($userId));

// recursion: التصنيفات المتداخلة، الـ JSON المتداخل، سكربتات الملفات
// levenshtein: اقتراح تصحيح في البحث
$correction = collect($dictionary)->sortBy(fn ($w) => levenshtein($query, $w))->first();
```

## إزاي تختار

- بنية متداخلة (شجرة، مجلدات، JSON) → recursion
- نفس الحسابات بتتكرر → DP مع memoization (أو bottom-up للعمق الكبير)
- كل خطوة ليها اختيار محلي مضمون → Greedy
- وقبل كل ده: هل فيه حل بسيط يكفي؟ الكود الواضح أهم من الخوارزمية الذكية.
