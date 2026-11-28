<?php
// HyperLogLog مبسطة (من الدرس 11): عدّ العناصر المختلفة بذاكرة ~1KB

class SimpleHyperLogLog
{
    private array $buckets;

    public function __construct(private int $numBuckets = 1_024)
    {
        $this->buckets = array_fill(0, $numBuckets, 0);
    }

    public function add(string $item): void
    {
        $bits = '';
        foreach (str_split(md5($item, true)) as $byte) {
            $bits .= str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT);
        }
        $bucket = bindec(substr($bits, 0, 10));
        $leadingZeros = strspn(substr($bits, 10), '0') + 1;
        $this->buckets[$bucket] = max($this->buckets[$bucket], $leadingZeros);
    }

    public function count(): int
    {
        $m = $this->numBuckets;
        $sum = 0.0;
        foreach ($this->buckets as $maxZeros) {
            $sum += 2 ** (-$maxZeros);
        }
        return (int) round(0.794 * $m * $m / $sum);
    }
}
