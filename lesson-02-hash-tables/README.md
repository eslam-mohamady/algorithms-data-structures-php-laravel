# الدرس 2: Hashing و Hash Tables و Bloom Filters

كل ملف بيتشغل لوحده (PHP 8.3+):

```bash
php 01-hash-function.php
php 02-chaining-and-rehashing.php
php 03-password-hashing.php
php 04-bloom-filter.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-hash-function.php` | الهاش فانكشن: حتمية، سريعة، وتوزيع متساوي على الخانات |
| `02-chaining-and-rehashing.php` | بناء hash table كامل: chaining للـ collisions وتوسّع تلقائي (rehashing) |
| `03-password-hashing.php` | bcrypt بطيء بالعمد، salt عشوائي، `password_verify` ثابتة الوقت، و`needsRehash` |
| `04-bloom-filter.php` | Bloom Filter بإيدينا: لا false negatives أبدًا، وfalse positives أقل من 1% |

## في لارافيل الحقيقي

```php
// الكاش = أضخم hash table (Redis / Memcached)
Cache::put('user:5', $user, 600);
Cache::remember('stats', 600, fn () => DB::table('orders')->count());

// تشفير الباسوردات
Hash::make($password);              // bcrypt + salt عشوائي
Hash::check($password, $user->password);
Hash::needsRehash($user->password); // حدّث التشفير القديم عند أول دخول

// Bloom Filter على Redis (زي اللي بنيناه بالظبط)
Redis::setbit('usernames-filter', $pos, 1);
Redis::getbit('usernames-filter', $pos);
// أو الباكدج الجاهز: BF.ADD / BF.EXISTS في RedisBloom
```
