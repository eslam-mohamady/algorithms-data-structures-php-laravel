# الدرس 1: Big-O وتحليل التعقيد في كود Laravel الحقيقي

كل ملف هنا بيتشغل لوحده من الترمينال (PHP 8.3+):

```bash
php 01-o1-direct-access.php
php 02-binary-search-steps.php
php 03-on2-vs-onlogn.php
php 04-n-plus-one.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-o1-direct-access.php` | الوصول بمفتاح ثابت O(1) ثابت مهما كبرت البيانات، والدوران O(n) بيكبر معاها |
| `02-binary-search-steps.php` | البحث الثنائي بيلاقي عنصر وسط مليون في ~20 خطوة (سر الـ indexes في MySQL) |
| `03-on2-vs-onlogn.php` | الفرق الحقيقي بالأرقام بين الترتيب التربيعي وmerge sort |
| `04-n-plus-one.php` | مشكلة N+1 بعدّاد استعلامات: 101 استعلام بتنزل لـ 2 بسطر `with` |

## في لارافيل الحقيقي

```php
// O(1): وصول مباشر
config('app.name');
Cache::get("user:$id");

// O(log n): عمود عليه index
User::where('email', $email)->first();

// O(n log n): ترتيب ذكي
$collection->sortBy('price');

// N+1 (غلط): استعلام لكل بوست
foreach (Post::all() as $post) { echo $post->user->name; }

// الحل (صح): استعلامين بس
foreach (Post::with('user')->get() as $post) { echo $post->user->name; }
```

## أدوات القياس اللي اتكلمنا عنها في الدرس

- **Laravel Telescope** و **Laravel Debugbar**: عدد الاستعلامات والذاكرة في كل ريكويست
- **k6** أو **ab**: load testing قبل ما الفيتشر توصل الإنتاج
