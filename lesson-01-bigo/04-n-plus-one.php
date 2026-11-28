<?php
// الدرس 1: Big-O — الملف 4
// مشكلة N+1: أشهر كارثة أداء في لارافيل (محاكاة كاملة بعدّاد استعلامات)
// شغّل: php 04-n-plus-one.php

// قاعدة بيانات وهمية بتحسب كل استعلام — زي Laravel Debugbar بالظبط
class FakeDB
{
    public static int $queries = 0;

    /** جدول البوستات: id => ['title' => ..., 'user_id' => ...] */
    public static function posts(): array
    {
        self::$queries++; // SELECT * FROM posts
        $posts = [];
        for ($i = 1; $i <= 100; $i++) {
            $posts[$i] = ['title' => "بوست رقم $i", 'user_id' => ($i % 10) + 1];
        }
        return $posts;
    }

    public static function user(int $id): string
    {
        self::$queries++; // SELECT * FROM users WHERE id = ?
        return "مستخدم$id";
    }

    /** جيب كل اليوزرز دفعة واحدة بقائمة IDs — ده اللي بيعمله with() */
    public static function usersWhereIn(array $ids): array
    {
        self::$queries++; // SELECT * FROM users WHERE id IN (...)
        $users = [];
        foreach (array_unique($ids) as $id) {
            $users[$id] = "مستخدم$id";
        }
        return $users;
    }
}

echo "=== الطريقة الغلط: Lazy Loading (مشكلة N+1) ===\n";
FakeDB::$queries = 0;
$posts = FakeDB::posts();                 // استعلام واحد
foreach ($posts as $post) {
    $name = FakeDB::user($post['user_id']); // استعلام جديد لكل بوست!
    // echo $post['title'] . ' — ' . $name . "\n";
}
echo "عدد البوستات: 100 | عدد الاستعلامات: " . FakeDB::$queries . " (1 + 100)\n\n";

echo "=== الطريقة الصح: Eager Loading — Post::with('user') ===\n";
FakeDB::$queries = 0;
$posts = FakeDB::posts();                                   // استعلام 1: البوستات
$users = FakeDB::usersWhereIn(array_column($posts, 'user_id')); // استعلام 2: كل اليوزرز
foreach ($posts as $post) {
    $name = $users[$post['user_id']];
    // echo $post['title'] . ' — ' . $name . "\n";
}
echo "عدد البوستات: 100 | عدد الاستعلامات: " . FakeDB::$queries . " (مهما كبر العدد)\n\n";

echo "الخلاصة: مية بوست كانوا 101 استعلام، بقوا 2 بسطر with واحد.\n";
echo "شغّل Telescope أو Debugbar في مشروعك وشوف عداد الاستعلامات بنفسك.\n";
