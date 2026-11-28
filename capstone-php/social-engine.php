<?php
// المشروع الختامي (نسخة PHP خام): SocialEngine
// محرك سوشيال ميديا صغير بيجمع كل دروس الكورس في تطبيق واحد:
//   BFS (اقتراح أصحاب) + Trie (autocomplete) + Count-Min Sketch (الترند)
//   + HyperLogLog (الزوار الفريدين) + LRU Cache (الفيد) + ترتيب بالأهمية
// شغّل: php social-engine.php

require __DIR__ . '/src/Trie.php';
require __DIR__ . '/src/LRUCache.php';
require __DIR__ . '/src/CountMinSketch.php';
require __DIR__ . '/src/SimpleHyperLogLog.php';
require __DIR__ . '/src/SocialGraph.php';

// ================= البيانات =================
$graph = new SocialGraph();
foreach ([
    ['إسلام', 'أحمد'], ['إسلام', 'سارة'], ['إسلام', 'محمود'],
    ['أحمد', 'خالد'], ['سارة', 'منى'], ['سارة', 'خالد'],
    ['محمود', 'طارق'], ['محمود', 'خالد'], ['خالد', 'ياسمين'],
    ['منى', 'ياسمين'], ['طارق', 'ياسمين'], ['ياسمين', 'عمر'],
] as [$a, $b]) {
    $graph->addFriendship($a, $b); // جدول friendships في الذاكرة
}

$posts = [
    ['id' => 1, 'author' => 'أحمد',  'likes' => 42,  'hours_ago' => 2,  'body' => 'شرح Big-O الجديد نزل'],
    ['id' => 2, 'author' => 'سارة',  'likes' => 150, 'hours_ago' => 30, 'body' => 'جربتوا cursor pagination؟'],
    ['id' => 3, 'author' => 'خالد',  'likes' => 12,  'hours_ago' => 1,  'body' => 'بنيت LRU cache بإيدي'],
    ['id' => 4, 'author' => 'محمود', 'likes' => 88,  'hours_ago' => 5,  'body' => 'الترند النهارده #لارافيل'],
];

$trie = new Trie();
foreach (['laravel', 'lumen', 'livewire', 'redis', 'react', 'queue', 'quick sort'] as $term) {
    $trie->insert($term);
}

$trending = new CountMinSketch(rows: 5, cols: 500);
$visitors = new SimpleHyperLogLog();
$feedCache = new LRUCache(capacity: 2);

// ================= 1) اقتراح الأصحاب (BFS عمق 2) =================
echo "=== اقتراح أصحاب لإسلام ===\n";
foreach ($graph->suggestFriends('إسلام') as $who => $mutual) {
    echo "  $who — $mutual أصحاب مشتركين\n";
}

// ================= 2) الترند (Count-Min Sketch) =================
echo "\n=== الترند ===\n";
$tags = array_merge(
    array_fill(0, 300, '#لارافيل'),
    array_fill(0, 180, '#الدوري'),
    array_fill(0, 90, '#بي_إتش_بي')
);
shuffle($tags);
foreach ($tags as $tag) {
    $trending->add($tag);
}
foreach (['#لارافيل', '#الدوري', '#بي_إتش_بي'] as $tag) {
    echo "  $tag: ~" . $trending->estimate($tag) . " تويتة\n";
}

// ================= 3) الزوار الفريدين (HyperLogLog) =================
echo "\n=== زوار البوست رقم 1 ===\n";
for ($i = 0; $i < 5_000; $i++) {
    $visitors->add('user_' . random_int(1, 2_000)); // فيهم تكرار
}
echo "  فريدين تقريبًا: " . number_format($visitors->count()) . " (بذاكرة ~1KB بدل قائمة IDs)\n";

// ================= 4) Autocomplete (Trie) =================
echo "\n=== بحث: 'la' ===\n";
echo '  اقتراحات: ' . implode('، ', $trie->suggest('la')) . "\n";

// ================= 5) الفيد مرتب بالأهمية + LRU Cache =================
echo "\n=== الفيد ===\n";

function buildFeed(array $posts, array $friends): array
{
    // score = لايكات / (عمر البوست بالساعات + 1) — الأحدث والأكثر تفاعلًا يكسب
    // وبوستات الأصحاب ليها أولوية (×3)
    $scored = array_map(function ($post) use ($friends) {
        $friendBoost = in_array($post['author'], $friends, true) ? 3 : 1;
        $post['score'] = $friendBoost * $post['likes'] / ($post['hours_ago'] + 1);
        return $post;
    }, $posts);
    usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']); // O(n log n)
    return $scored;
}

// أول طلب: miss — بنحسب ونخزن
$cached = $feedCache->get('feed:إسلام');
if ($cached === null) {
    $cached = buildFeed($posts, $graph->friendsOf('إسلام'));
    $feedCache->put('feed:إسلام', $cached);
    echo "  (miss: الفيد اتحسب واتخزن في الكاش)\n";
}
// تاني طلب: hit — رد فوري من الكاش
$feedCache->get('feed:إسلام') !== null && print("  (hit: الفيد اترجع من الكاش فورًا)\n");

foreach ($cached as $post) {
    printf("  [score %5.1f] %s: %s (❤ %d)\n", $post['score'], $post['author'], $post['body'], $post['likes']);
}

echo "\nكل درس من الكورس شغال جوه المحرك ده. ده اللي بتعمله فيسبوك وتويتر بمقياس أكبر.\n";
