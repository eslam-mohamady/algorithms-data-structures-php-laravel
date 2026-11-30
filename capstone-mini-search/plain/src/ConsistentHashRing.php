<?php
declare(strict_types=1);

namespace Capstone;

/**
 * Consistent hashing: servers and keys live on a ring (0 .. 2^32-1).
 * A key belongs to the first server clockwise from it. Adding/removing a server moves only a few keys.
 * Each server gets many virtual nodes so the load is even.
 */
final class ConsistentHashRing
{
    /** @var array<int,string> ring position => server, kept sorted */
    private array $ring = [];

    public function __construct(private int $virtualNodes = 100)
    {
    }

    public function addServer(string $server): void
    {
        for ($i = 0; $i < $this->virtualNodes; $i++) {
            $this->ring[self::hash("$server#$i")] = $server;
        }
        ksort($this->ring);
    }

    public function removeServer(string $server): void
    {
        $this->ring = array_filter($this->ring, fn (string $s) => $s !== $server);
    }

    public function getServer(string $key): ?string
    {
        if ($this->ring === []) {
            return null;
        }
        $h = self::hash($key);
        foreach ($this->ring as $position => $server) { // sorted, so the first >= h is the next clockwise
            if ($position >= $h) {
                return $server;
            }
        }
        return $this->ring[array_key_first($this->ring)]; // wrapped around the ring
    }

    /** @return string[] */
    public function servers(): array
    {
        return array_values(array_unique($this->ring));
    }

    private static function hash(string $value): int
    {
        return (int) sprintf('%u', crc32($value));
    }
}
