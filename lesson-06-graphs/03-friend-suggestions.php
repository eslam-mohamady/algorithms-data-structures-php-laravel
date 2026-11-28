<?php
// الدرس 6: الـ Graphs — الملف 3
// اقتراح الأصحاب (People You May Know): BFS بعمق 2 + عدّ الأصحاب المشتركين
// شغّل: php 03-friend-suggestions.php

$friends = [
    'إسلام'  => ['أحمد', 'سارة', 'محمود'],
    'أحمد'   => ['إسلام', 'خالد'],
    'سارة'   => ['إسلام', 'منى', 'خالد'],
    'محمود'  => ['إسلام', 'طارق', 'خالد'],
    'خالد'   => ['أحمد', 'سارة', 'محمود', 'ياسمين'],
    'منى'    => ['سارة', 'ياسمين'],
    'طارق'   => ['محمود', 'ياسمين'],
    'ياسمين' => ['خالد', 'منى', 'طارق', 'عمر'],
    'عمر'    => ['ياسمين'],
];

// أصحاب أصحابك أقرب ناس ليك: BFS عمق 2 وعدّ المشتركين
function suggestFriends(array $graph, string $user): array
{
    $direct = $graph[$user] ?? [];
    $mutualCount = [];

    foreach ($direct as $friend) {
        foreach ($graph[$friend] ?? [] as $candidate) {
            // شيل نفسك واللي إنت أصلًا صاحبهم
            if ($candidate === $user || in_array($candidate, $direct, true)) {
                continue;
            }
            $mutualCount[$candidate] = ($mutualCount[$candidate] ?? 0) + 1;
        }
    }

    arsort($mutualCount); // اللي بينكم مشتركين أكتر يطلع الأول
    return $mutualCount;
}

echo "اقتراحات الأصحاب لإسلام (People You May Know):\n\n";
foreach (suggestFriends($friends, 'إسلام') as $candidate => $mutual) {
    echo "  $candidate — $mutual " . ($mutual === 1 ? 'صاحب مشترك' : 'أصحاب مشتركين') . "\n";
}

echo "\nاللي بينكم عشرين صاحب مشترك أولى من اللي بينكم واحد — دي قاعدة الترتيب.\n\n";

echo "في لارافيل بجدول friendships: نفس الفكرة بـ self join واحد:\n\n";
echo "  SELECT f2.friend_id AS candidate, COUNT(*) AS mutual\n";
echo "  FROM friendships f1\n";
echo "  JOIN friendships f2 ON f1.friend_id = f2.user_id\n";
echo "  WHERE f1.user_id = ? AND f2.friend_id != ?\n";
echo "    AND f2.friend_id NOT IN (SELECT friend_id FROM friendships WHERE user_id = ?)\n";
echo "  GROUP BY f2.friend_id ORDER BY mutual DESC;\n\n";
echo "ومع الداتا الكبيرة: احسبها في job بالليل وخزنها في الكاش.\n";
