<?php
declare(strict_types=1);

namespace Capstone;

/**
 * LRU cache: when full, throw away the item that was used longest ago.
 * A PHP array remembers insertion order, so "move to the end" = unset + set again.
 * (The classic version uses a hash map + doubly linked list; same idea, O(1) get/put.)
 */
final class LruCache
{
    /** @var array<string,mixed> oldest first, newest last */
    private array $items = [];
    private int $hits = 0;
    private int $misses = 0;

    public function __construct(private int $capacity)
    {
        if ($capacity < 1) {
            throw new \InvalidArgumentException('capacity must be at least 1');
        }
    }

    public function get(string $key): mixed
    {
        if (!array_key_exists($key, $this->items)) {
            $this->misses++;
            return null;
        }
        $this->hits++;
        $value = $this->items[$key];
        unset($this->items[$key]);
        $this->items[$key] = $value; // now the newest
        return $value;
    }

    public function put(string $key, mixed $value): void
    {
        unset($this->items[$key]);
        $this->items[$key] = $value;
        if (count($this->items) > $this->capacity) {
            unset($this->items[array_key_first($this->items)]); // evict the oldest
        }
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->items);
    }

    /** @return string[] oldest first */
    public function keys(): array
    {
        return array_keys($this->items);
    }

    public function stats(): array
    {
        return ['hits' => $this->hits, 'misses' => $this->misses, 'size' => count($this->items)];
    }
}
