# الدرس 4: الأشجار Trees والبيانات المتداخلة

```bash
php 01-build-tree-and-traversal.php
php 02-three-storage-ways.php
php 03-threaded-comments.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-build-tree-and-traversal.php` | بناء الشجرة من صفوف flat بلفة واحدة O(n) + المشي DFS وBFS |
| `02-three-storage-ways.php` | الطرق التلاتة بالعدّاد: adjacency (استعلام لكل مستوى) ضد nested sets وmaterialized path (استعلام واحد) |
| `03-threaded-comments.php` | كومنتات متداخلة زي ريديت من استعلام واحد، بدون N+1 |

## في لارافيل الحقيقي

```php
// adjacency list: علاقة على نفس الموديل
class Category extends Model {
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }
    public function parent()   { return $this->belongsTo(Category::class, 'parent_id'); }
}

// recursive CTE: استعلام واحد يمشي على الشجرة كلها (MySQL 8+)
// أو الباكدج الجاهز: staudenmeir/laravel-adjacency-list
Category::tree()->get();

// nested sets: الأسرع قراءة للكتالوجات
// الباكدج: kalnoy/nestedset
Category::descendantsOf($id);

// materialized path
Category::where('path', 'like', "1/2/%")->get();
```

## قاعدة الاختيار

كتالوج بيتقرأ كتير ويتعدل نادرًا → nested sets.
كومنتات بتتضاف كل ثانية → adjacency list أو materialized path.
شجرة بتتغير كتير → adjacency + recursive CTE.
