<?php
declare(strict_types=1);

namespace Capstone;

/**
 * Bloom filter: "have I seen this?" using a bit array and k hash functions.
 * "No" is always right. "Yes" can be wrong (false positive) but it is rare if the size is chosen well.
 */
final class BloomFilter
{
    private string $bits;
    private int $size;
    private int $hashes;

    public function __construct(int $expectedItems, float $falsePositiveRate = 0.01)
    {
        // m = -n ln(p) / (ln 2)^2 ,  k = (m/n) ln 2
        $this->size = max(8, (int) ceil(-$expectedItems * log($falsePositiveRate) / (log(2) ** 2)));
        $this->hashes = max(1, (int) round(($this->size / $expectedItems) * log(2)));
        $this->bits = str_repeat("\0", (int) ceil($this->size / 8));
    }

    public function add(string $item): void
    {
        foreach ($this->positions($item) as $pos) {
            $this->bits[$pos >> 3] = chr(ord($this->bits[$pos >> 3]) | (1 << ($pos & 7)));
        }
    }

    public function mightContain(string $item): bool
    {
        foreach ($this->positions($item) as $pos) {
            if ((ord($this->bits[$pos >> 3]) & (1 << ($pos & 7))) === 0) {
                return false;
            }
        }
        return true;
    }

    public function sizeInBits(): int
    {
        return $this->size;
    }

    public function hashCount(): int
    {
        return $this->hashes;
    }

    /** Double hashing: two real hashes make k positions: h1 + i*h2 */
    private function positions(string $item): array
    {
        $h1 = (int) sprintf('%u', crc32($item));
        $h2 = (int) sprintf('%u', crc32('salt' . $item)) | 1;
        $out = [];
        for ($i = 0; $i < $this->hashes; $i++) {
            $out[] = ($h1 + $i * $h2) % $this->size;
        }
        return $out;
    }
}
