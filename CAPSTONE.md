# المشروع الختامي: SocialEngine — محرك سوشيال ميديا

محرك توصيات صغير بيجمع **كل دروس الكورس** في تطبيق واحد، بنسختين:

- `capstone-php/` — PHP خام: كل الخوارزميات معمولة بإيدينا من الصفر (شغّل: `php social-engine.php`)
- `capstone-laravel/` — نفس المحرك في لارافيل: بنستبدل كل مكعب بالأداة الجاهزة اللي بتنوب عنه

## الخريطة: كل درس فين في المحرك

| الميزة | الخوارزمية (PHP خام) | في لارافيل الإنتاج |
|---|---|---|
| اقتراح الأصحاب | BFS عمق 2 على adjacency list (الدرس 6) | كويري JOIN واحدة على friendships |
| الترند | Count-Min Sketch (الدرس 11) | Redis Sorted Set `ZINCRBY` |
| الزوار الفريدين | HyperLogLog مبسطة (الدرس 11) | Redis `PFADD`/`PFCOUNT` (~12KB) |
| Autocomplete | Trie (الدرس 5) | Trie من الكاش أو Meilisearch |
| كاش الفيد | LRU بإيدينا (الدرس 10) | `Cache::tags()->remember()` |
| ترتيب الفيد | usort + score function (الدرس 7) | `ORDER BY` محسوب في SQL |
| هاش البيانات | hash tables في كل حتة (الدرس 2) | Collections + Redis |

## اللي بيثبته المشروع

- اختيار البنية الصح بيغيّر الأداء من غير ما يغيّر الفكرة
- مفيش بنية أحسن على طول — ليها trade-offs (الاحتمالية سريعة بس تقريبية)
- لارافيل وRedis بيعملوا نفس الخوارزميات اللي اتعلمناها — بس جاهزة ومجرّبة

## التشغيل

```bash
# النسخة الخام
cd capstone-php && php social-engine.php

# نسخة لارافيل: انسخ الملفات لمشروع جديد
composer create-project laravel/laravel social-engine
# انسخ routes-api.php لـ routes/api.php
# انسخ SocialEngineService.php لـ app/Services/
# انسخ SocialEngineController.php لـ app/Http/Controllers/
# (يحتاج Redis شغال للترند والزوار)
```
