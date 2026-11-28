# الدرس 6: الـ Graphs — BFS وDFS وأقصر طريق واقتراح الأصحاب

```bash
php 01-bfs-shortest-path.php
php 02-dfs-cycle-detection.php
php 03-friend-suggestions.php
php 04-dijkstra.php
```

## الملفات

| الملف | بيثبت إيه |
|---|---|
| `01-bfs-shortest-path.php` | BFS بـ SplQueue: أقصر طريق بأوزان متساوية + درجة البعد لكل شخص (درجة تانية/تالتة زي لينكدإن) |
| `02-dfs-cycle-detection.php` | DFS بالألوان التلاتة: اكتشاف الدوائر في dependencies (زي Composer) + الترتيب الطوبولوجي (زي migrations) |
| `03-friend-suggestions.php` | People You May Know: BFS عمق 2 + عدّ المشتركين، ونفس الفكرة بـ self join واحد في SQL |
| `04-dijkstra.php` | Dijkstra بـ SplPriorityQueue على خريطة مدن مصرية بأوزان حقيقية |

## في لارافيل الحقيقي

```php
// التخزين: جدول friendships (user_id, friend_id) = adjacency list
// اقتراح الأصحاب باستعلام واحد (self join + group by):
DB::select('SELECT f2.friend_id AS candidate, COUNT(*) AS mutual
            FROM friendships f1
            JOIN friendships f2 ON f1.friend_id = f2.user_id
            WHERE f1.user_id = ? AND f2.friend_id != ?
              AND f2.friend_id NOT IN (SELECT friend_id FROM friendships WHERE user_id = ?)
            GROUP BY f2.friend_id ORDER BY mutual DESC', [$id, $id, $id]);

// وإنت بتمشي على الجراف من قاعدة البيانات: eager loading عشان ما تقعش في N+1
User::with('friends')->get();
```

## قواعد الاختيار

- أقصر طريق بأوزان متساوية → BFS. بأوزان مختلفة → Dijkstra (بدون أوزان سالبة).
- هل فيه طريق أصلًا؟ هل فيه دايرة؟ ترتيب dependencies → DFS.
- مع الداتا الكبيرة: احسب النتايج في job بالليل وخزنها في الكاش.
