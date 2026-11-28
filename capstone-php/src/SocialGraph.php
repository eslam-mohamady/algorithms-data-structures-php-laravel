<?php
// SocialGraph (من الدرس 6): adjacency list + BFS عمق 2 لاقتراح الأصحاب

class SocialGraph
{
    /** @var array<string, string[]> */
    private array $friends = [];

    public function addFriendship(string $a, string $b): void
    {
        $this->friends[$a][] = $b;
        $this->friends[$b][] = $a; // الصداقة undirected
    }

    public function friendsOf(string $user): array
    {
        return $this->friends[$user] ?? [];
    }

    /** People You May Know: أصحاب الأصحاب مرتبين بعدد المشتركين */
    public function suggestFriends(string $user): array
    {
        $direct = $this->friendsOf($user);
        $mutual = [];
        foreach ($direct as $friend) {
            foreach ($this->friendsOf($friend) as $candidate) {
                if ($candidate === $user || in_array($candidate, $direct, true)) {
                    continue;
                }
                $mutual[$candidate] = ($mutual[$candidate] ?? 0) + 1;
            }
        }
        arsort($mutual);
        return $mutual;
    }
}
