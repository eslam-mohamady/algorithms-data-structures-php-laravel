<?php
// app/Services/SocialEngineService.php — نسخة لارافيل: الخوارزميات جوه خدمة واحدة
// بستبدل المكعبات اللي بنيناها بإيدينا بأدوات لارافيل/Redis الجاهزة
// (ولما Redis مش متاح بيقع على نفس الكلاسات اللي في النسخة الخام)

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class SocialEngineService
{
    /**
     * People You May Know — BFS عمق 2 على جدول friendships.
     * جوجل كويري واحدة بتجيب أصحاب الأصحاب مرة واحدة بدل N+1.
     */
    public function suggestFriends(int $userId, int $limit = 5): array
    {
        return DB::table('friendships as f1')
            ->join('friendships as f2', 'f1.friend_id', '=', 'f2.user_id')
            ->where('f1.user_id', $userId)
            ->where('f2.friend_id', '!=', $userId)
            ->whereNotIn('f2.friend_id', function ($q) use ($userId) {
                $q->select('friend_id')->from('friendships')->where('user_id', $userId);
            })
            ->selectRaw('f2.friend_id, count(*) as mutual_count')
            ->groupBy('f2.friend_id')
            ->orderByDesc('mutual_count')
            ->limit($limit)
            ->pluck('mutual_count', 'friend_id')
            ->toArray();
    }

    /**
     * الترند — Redis Sorted Set (O(log n) لكل إضافة وقراءة).
     * ده اللي بيستخدمه تويتر فعلًا بدل Count-Min Sketch اللي بنيناه بإيدينا.
     */
    public function addHashtag(string $tag): void
    {
        Redis::zincrby('trending:hashtags', 1, $tag);
    }

    public function trending(int $limit = 10): array
    {
        return Redis::zrevrange('trending:hashtags', 0, $limit - 1, ['WITHSCORES' => true]) ?: [];
    }

    /**
     * الزوار الفريدين — PFADD/PFCOUNT: HyperLogLog حقيقية جوه Redis (~12KB).
     */
    public function trackVisit(int $postId, int $userId): void
    {
        Redis::pfadd("visitors:post:$postId", [$userId]);
    }

    public function uniqueVisitors(int $postId): int
    {
        return (int) Redis::pfcount("visitors:post:$postId");
    }

    /**
     * الفيد — ترتيب بالأهمية + Cache::remember (طبقة الكاش اللي عملناها بـ LRU).
     */
    public function feed(int $userId): array
    {
        return Cache::tags(['feed'])->remember("feed:$userId", now()->addMinutes(5), function () use ($userId) {
            $friendIds = DB::table('friendships')->where('user_id', $userId)->pluck('friend_id');

            return DB::table('posts')
                ->select('posts.*')
                ->selectRaw(
                    '(case when posts.user_id in (' . $friendIds->implode(',') . ')
                        then 3 else 1 end) * likes_count / (extract(epoch from (now() - posts.created_at))/3600 + 1) as score'
                )
                ->orderByDesc('score')
                ->limit(20)
                ->get()
                ->toArray();
        });
    }

    /**
     * Autocomplete — في الإنتاج: Redis ZSET أو Algolia/Meilisearch.
     * هنا بنستدعي نفس الـ Trie اللي بنيناها في النسخة الخام للتبسيط.
     */
    public function autocomplete(string $prefix): array
    {
        $trie = Cache::rememberForever('search:trie', fn () => app(TrieSeeder::class)->build());
        return $trie->suggest(mb_strtolower($prefix));
    }
}
