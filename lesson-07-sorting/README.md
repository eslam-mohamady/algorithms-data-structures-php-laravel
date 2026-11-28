# الدرس 7: الـ Sorting على نطاق كبير

```bash
php 01-merge-and-quick-sort.php
php 02-index-vs-filesort.php
php 03-offset-vs-cursor.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-merge-and-quick-sort.php` | Merge Sort (stable دايمًا) وQuick Sort (pivot عشوائي) بإيدينا + قياس على 100 ألف عنصر |
| `02-index-vs-filesort.php` | ليه `orderBy` مع index بيكسب: الـ index مرتب أصلًا، والـ filesort بيرتب كل مرة |
| `03-offset-vs-cursor.php` | offset pagination بتقرا 50 مليون صف في الصفحات البعيدة، والـ cursor بيقرا 20 بس في أي عمق |

## في لارافيل الحقيقي

```php
// الترتيب الكبير في قاعدة البيانات (الـ index شغال) مش في PHP
Product::orderBy('price')->get();        // صح
Product::all()->sortBy('price');         // غلط: مليون صف في الرامات

// pagination حسب الحجم
Product::paginate(20);         // offset + count — لوحات تحكم صغيرة
Product::simplePaginate(20);   // من غير count
Product::cursorPaginate(20);   // cursor — feeds وجداول كبيرة

// معالجة ملايين الصفوف في job
Product::chunkById(1000, fn ($products) => /* معالجة */);
Product::lazy();                        // generator: صف صف بذاكرة ثابتة
```

## في MySQL

```sql
EXPLAIN SELECT * FROM products ORDER BY price;  -- شوف "Using filesort"
CREATE INDEX idx_category_price ON products (category_id, price);  -- index مركب مع where
```
