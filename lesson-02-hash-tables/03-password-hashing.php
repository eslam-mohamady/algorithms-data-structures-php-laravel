<?php
// الدرس 2: Hash Tables — الملف 3
// تشفير الباسوردات: ليه bcrypt وMD5 لأ — زي Hash::make و Hash::check في لارافيل
// شغّل: php 03-password-hashing.php

$password = 'MySecret123';

echo "=== bcrypt (اللي بتستخدمه لارافيل في Hash::make) ===\n";

// salt عشوائي لكل باسورد: نفس الباسورد يطلع هاش مختلف كل مرة
$hash1 = password_hash($password, PASSWORD_BCRYPT);
$hash2 = password_hash($password, PASSWORD_BCRYPT);
echo "هاش 1: $hash1\n";
echo "هاش 2: $hash2\n";
echo "نفس الباسورد، هاشين مختلفين تمامًا (الـ salt العشوائي) — حماية من rainbow tables.\n\n";

// المقارنة الصح: password_verify (بتقارن بطريقة ثابتة الوقت ضد هجمات التوقيت)
var_dump(password_verify($password, $hash1));           // bool(true)
var_dump(password_verify('wrong-password', $hash1));    // bool(false)

echo "\n=== قياس السرعة: البطء هنا ميزة أمنية ===\n";

$t = hrtime(true);
md5($password);
$md5Time = (hrtime(true) - $t) / 1e3;

$t = hrtime(true);
password_hash($password, PASSWORD_BCRYPT);
$bcryptTime = (hrtime(true) - $t) / 1e3;

printf("MD5:    %8.1f µs — سريع جدًا = المخترق يجرب مليارات التخمينات في الثانية\n", $md5Time);
printf("bcrypt: %8.1f µs — بطيء بالعمد = يكسّر التخمين الجماعي (brute force)\n", $bcryptTime);

echo "\n=== needsRehash: تحديث الباسوردات القديمة عند أول تسجيل دخول ===\n";
$oldHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
if (password_needs_rehash($oldHash, PASSWORD_BCRYPT, ['cost' => 12])) {
    echo "الهاش ده بمعايير قديمة — أول ما اليوزر يسجل دخول، أعد تشفيره بـ cost أعلى.\n";
}

echo "\nفي لارافيل: Hash::make(\$password) للتخزين، Hash::check(\$password, \$hash) للمقارنة.\n";
echo "وممنوع MD5 أو SHA1 للباسوردات — مكسورين من زمان.\n";
