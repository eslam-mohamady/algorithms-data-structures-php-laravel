# الدرس 5: الـ Trie ومحركات الاقتراح Autocomplete

```bash
php 01-trie-autocomplete.php
php 02-trie-vs-like.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-trie-autocomplete.php` | بناء Trie كامل في ~30 سطر: إدراج O(L)، اقتراحات بحد أقصى، وترتيب بالشعبية زي جوجل |
| `02-trie-vs-like.php` | قياس حقيقي: Trie ضد الدوران الخطي على قاموس 50 ألف منتج + قاعدة الـ LIKE مع الـ index |

## في لارافيل الحقيقي

```php
// الحل البسيط الأول: LIKE بالبداية + index (بيشتغل بنفس فكرة البدايات)
Product::where('name', 'like', $q . '%')->limit(10)->get(); // الـ index شغال
Product::where('name', 'like', '%' . $q . '%')->get();      // الـ index اتبطل!

// لما المشروع يكبر: Scout + Meilisearch / Typesense / Algolia
use Laravel\Scout\Searchable;
class Product extends Model { use Searchable; }
Product::search($q)->take(10)->get(); // فهارس متخصصة + تصحيح إملائي
```

## تحسينات الأنظمة الكبيرة

- خزّن عداد شعبية في كل عقدة ورتّب الاقتراحات بيه (جوجل بتعمل كده)
- خزّن الـ Trie في Redis بدل ما يتبني في كل ريكويست
- compressed trie / radix tree بيدمج العقد اللي ليها ابن واحد (لارافيل بيستخدم الفكرة في الراوتر)
