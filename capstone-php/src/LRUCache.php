<?php
// LRU Cache (من الدرس 10): hash table + ترتيب استخدام — كل العمليات O(1)

class LRUCache
{
    private array $store = [];

    public function __construct(private int $capacity)
    {
    }

    public function get(string $key): mixed
    {
        if (!array_key_exists($key, $this->store)) {
            return null;
        }
        $value = $this->store[$key];
        unset($this->store[$key]);
        $this->store[$key] = $value; // الأحدث استخدامًا
        return $value;
    }

    public function put(string $key, mixed $value): void
    {
        unset($this->store[$key]);
        $this->store[$key] = $value;
        if (count($this->store) > $this->capacity) {
            unset($this->store[array_key_first($this->store)]);
        }
    }
}
