# الدرس 3: Arrays و Linked Lists والذاكرة

```bash
php 01-array-memory.php
php 02-insert-in-the-middle.php
php 03-locality-and-chunking.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-array-memory.php` | مصفوفة PHP العادية (hash table مرتبة) ضد `SplFixedArray` بالميجابايت الحقيقية |
| `02-insert-in-the-middle.php` | الإدراج في الأول: `array_unshift` بيزحزح كل حاجة O(n)، و`SplDoublyLinkedList` بيغير مؤشرين O(1) |
| `03-locality-and-chunking.php` | cache locality بالأرقام + محاكاة `User::all` ضد `chunk` (الذاكرة ثابتة) |

## في لارافيل الحقيقي

```php
// غلط على جدول كبير: كل الصفوف في الرامات
User::all();

// صح: الذاكرة ثابتة مهما كبر الجدول
User::chunk(1000, fn ($users) => /* معالجة */);
User::cursor();        // generator: صف صف
User::lazy();          // lazy collection

// قائمة مزدوجة: إدراج وحذف سريع من الأطراف (undo stack, سجل تنقل)
$list = new SplDoublyLinkedList();
$list->push($x); $list->unshift($y);

// مصفوفة بحجم معروف وداتا ضخمة (صور، إحصائيات)
$fixed = new SplFixedArray(1_000_000);
```

## قاعدة الاختيار

قراءة بالرقم وبحث → مصفوفة. إدراج/حذف من الأطراف → قائمة أو queue.
داتا ضخمة بحجم معروف → `SplFixedArray`. جدول قاعدة بيانات كبير → `cursor` أو `lazy`.
