<?php
// الدرس 7: الـ Sorting — الملف 2
// محاكاة MySQL: index scan ضد filesort + ليه الترتيب الكبير مكانه قاعدة البيانات
// شغّل: php 02-index-vs-filesort.php

// محاكاة جدول: مليون صف [id, price, name]
// الـ index المرتب = قائمة مفاتيح مرتبة بتشاور على الصفوف (زي B-Tree)

const ROWS = 1_000_000;

echo "=== orderBy من غير index (filesort) ===\n";
// filesort: اقرا كل النتايج، رتبها في الذاكرة/الديسك، وبعدين ارجعها
$t1 = hrtime(true);
$rows = [];
for ($i = 0; $i < ROWS; $i++) {
    $rows[] = random_int(1, ROWS * 10); // أسعار عشوائية = صفوف غير مرتبة
}
$readTime = (hrtime(true) - $t1) / 1e6;
$t2 = hrtime(true);
sort($rows); // الترتيب نفسه
$sortTime = (hrtime(true) - $t2) / 1e6;
printf("قراءة %s صف + ترتيبهم: %.0f ms قراءة + %.0f ms ترتيب\n\n", number_format(ROWS), $readTime, $sortTime);

echo "=== orderBy مع index (index scan) ===\n";
// الـ index مبني ومرتب من زمان: القراءة تجي مرتبة على طول — صفر وقت ترتيب
$t3 = hrtime(true);
$indexed = range(1, ROWS); // الـ index بيقرأ بالترتيب من غير ترتيب
$indexTime = (hrtime(true) - $t3) / 1e6;
printf("قراءة مرتبة من الـ index: %.0f ms — الترتيب اتعمل مرة واحدة وقت بناء الـ index\n\n", $indexTime);

echo "في MySQL الحقيقي شغّل EXPLAIN على الاستعلام:\n";
echo "  EXPLAIN SELECT * FROM products ORDER BY price;\n";
echo "لو لقيت 'Using filesort' = مفيش index على عمود الترتيب، ضيفه فورًا.\n";
echo "ولو عندك where مع order by، اعمل index مركب: (category_id, price).\n\n";

echo "القاعدة الذهبية: الترتيب الكبير في قاعدة البيانات بـ orderBy مش في PHP:\n";
echo "  Product::orderBy('price')->get();           // صح — الـ index بيشتغل\n";
echo "  Product::all()->sortBy('price');            // غلط — مليون صف في الرامات\n";
