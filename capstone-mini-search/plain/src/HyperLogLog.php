<?php
declare(strict_types=1);

namespace Capstone;

/**
 * HyperLogLog: estimate how many DIFFERENT items you saw, using a few KB instead of a huge set.
 * Idea: hash each item. Rare hashes with many leading zeros ("many coin flips of heads") only appear
 * if you saw lots of items. We keep the longest run of zeros per bucket and average them.
 */
final class HyperLogLog
{
    private int $m;
    /** @var int[] */
    private array $registers;

    public function __construct(private int $precision = 10)
    {
        if ($precision < 4 || $precision > 16) {
            throw new \InvalidArgumentException('precision must be 4..16');
        }
        $this->m = 1 << $precision;            // number of buckets
        $this->registers = array_fill(0, $this->m, 0);
    }

    public function add(string $item): void
    {
        $hash = (int) hexdec(substr(md5($item), 0, 8));   // 32 bit hash
        $bucket = $hash >> (32 - $this->precision);        // first bits choose the bucket
        $rest = ($hash << $this->precision) & 0xFFFFFFFF;  // remaining bits
        $rank = $this->leadingZeros($rest, 32 - $this->precision) + 1;
        if ($rank > $this->registers[$bucket]) {
            $this->registers[$bucket] = $rank;
        }
    }

    public function count(): int
    {
        $sum = 0.0;
        $zeros = 0;
        foreach ($this->registers as $r) {
            $sum += 2 ** -$r;
            $zeros += $r === 0 ? 1 : 0;
        }
        $alpha = match (true) {
            $this->m === 16 => 0.673,
            $this->m === 32 => 0.697,
            $this->m === 64 => 0.709,
            default => 0.7213 / (1 + 1.079 / $this->m),
        };
        $estimate = $alpha * $this->m * $this->m / $sum;
        if ($estimate <= 2.5 * $this->m && $zeros > 0) {
            $estimate = $this->m * log($this->m / $zeros); // small range correction
        }
        return (int) round($estimate);
    }

    /** Combine two counters (unique visitors of two servers). */
    public function merge(self $other): void
    {
        if ($other->precision !== $this->precision) {
            throw new \InvalidArgumentException('different precision');
        }
        foreach ($other->registers as $i => $r) {
            $this->registers[$i] = max($this->registers[$i], $r);
        }
    }

    public function toArray(): array
    {
        return ['precision' => $this->precision, 'registers' => $this->registers];
    }

    public static function fromArray(array $d): self
    {
        $h = new self($d['precision']);
        $h->registers = $d['registers'];
        return $h;
    }

    private function leadingZeros(int $value, int $bits): int
    {
        $n = 0;
        for ($i = $bits - 1 + (32 - $bits); $i >= 32 - $bits; $i--) {
            if (($value >> $i) & 1) {
                break;
            }
            $n++;
        }
        return $n;
    }
}
