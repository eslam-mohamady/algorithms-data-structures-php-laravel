<?php
// Count-Min Sketch (من الدرس 11): عدّ التكرار بذاكرة ثابتة

class CountMinSketch
{
    private array $table;

    public function __construct(private int $rows = 5, private int $cols = 1_000)
    {
        $this->table = array_fill(0, $rows, array_fill(0, $cols, 0));
    }

    public function add(string $item): void
    {
        for ($r = 0; $r < $this->rows; $r++) {
            $this->table[$r][abs(crc32("$r:$item")) % $this->cols]++;
        }
    }

    public function estimate(string $item): int
    {
        $min = PHP_INT_MAX;
        for ($r = 0; $r < $this->rows; $r++) {
            $min = min($min, $this->table[$r][abs(crc32("$r:$item")) % $this->cols]);
        }
        return $min;
    }
}
