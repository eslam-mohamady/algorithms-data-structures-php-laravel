# الدرس 8: البحث والـ Inverted Index و Laravel Scout

```bash
php 01-inverted-index.php
php 02-boolean-and-tfidf.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-inverted-index.php` | بناء inverted index كامل: فهرس آخر الكتاب + معالجة نص (lowercase + stop words + stemming) |
| `02-boolean-and-tfidf.php` | بحث مركب AND/OR بالتقاطع والاتحاد + ترتيب النتايج بـ TF-IDF مع مثال واضح |

## في لارافيل الحقيقي

```php
// Scout: الفهرسة تلقائية مع كل save
use Laravel\Scout\Searchable;

class Article extends Model
{
    use Searchable;

    public function toSearchableArray(): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'body' => $this->body];
    }
}

Article::search('laravel cache')->get(); // نتايج مرتبة بالأهمية

// الفهرسة في الخلفية عشان الـ request ما يبطأش
// config/scout.php: 'queue' => true
```

## خريطة القرار

- بحث بسيط في نصوص قليلة → `LIKE` (بالبداية + index)
- بحث نصي جاد وترتيب بالأهمية → Scout + Meilisearch/Typesense/Algolia
- `LIKE '%كلمة%'` من الجهتين = مسح كامل، ممنوع على الجداول الكبيرة
