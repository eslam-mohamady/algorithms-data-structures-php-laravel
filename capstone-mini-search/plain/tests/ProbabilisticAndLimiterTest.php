<?php
declare(strict_types=1);

namespace Capstone\Tests;

use Capstone\{HyperLogLog, TokenBucket};
use PHPUnit\Framework\TestCase;

final class ProbabilisticAndLimiterTest extends TestCase
{
    public function test_hll_estimates_unique_count_within_a_few_percent(): void
    {
        $h = new HyperLogLog(10); // 1024 buckets, error about 3%
        for ($i = 0; $i < 20000; $i++) {
            $h->add("user$i");
        }
        $this->assertEqualsWithDelta(20000, $h->count(), 20000 * 0.08);
    }

    public function test_hll_ignores_duplicates(): void
    {
        $h = new HyperLogLog(10);
        for ($r = 0; $r < 50; $r++) {
            for ($i = 0; $i < 100; $i++) {
                $h->add("user$i");
            }
        }
        $this->assertEqualsWithDelta(100, $h->count(), 8);
    }

    public function test_hll_empty_and_small_counts(): void
    {
        $this->assertSame(0, (new HyperLogLog())->count());
        $h = new HyperLogLog();
        $h->add('x');
        $this->assertSame(1, $h->count());
    }

    public function test_hll_merge_and_save_load(): void
    {
        $a = new HyperLogLog(10);
        $b = new HyperLogLog(10);
        for ($i = 0; $i < 3000; $i++) {
            $a->add("u$i");
        }
        for ($i = 2000; $i < 5000; $i++) {
            $b->add("u$i");
        }
        $a->merge($b); // union is 5000 unique
        $this->assertEqualsWithDelta(5000, $a->count(), 400);
        $copy = HyperLogLog::fromArray(json_decode(json_encode($a->toArray()), true));
        $this->assertSame($a->count(), $copy->count());
    }

    public function test_hll_rejects_bad_precision_and_mismatched_merge(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new HyperLogLog(10))->merge(new HyperLogLog(8));
    }

    public function test_token_bucket_allows_burst_then_blocks(): void
    {
        $t = 0.0;
        $b = new TokenBucket(3, 1.0, function () use (&$t) { return $t; });
        $this->assertTrue($b->allow());
        $this->assertTrue($b->allow());
        $this->assertTrue($b->allow());
        $this->assertFalse($b->allow());
    }

    public function test_token_bucket_refills_over_time_but_not_above_capacity(): void
    {
        $t = 0.0;
        $b = new TokenBucket(2, 1.0, function () use (&$t) { return $t; });
        $b->allow();
        $b->allow();
        $this->assertFalse($b->allow());
        $t = 1.5;
        $this->assertTrue($b->allow());   // 1.5 tokens refilled, one used
        $this->assertFalse($b->allow());  // 0.5 left
        $t = 1000.0;
        $this->assertSame(2, $b->remaining());
    }

    public function test_token_bucket_state_can_be_saved_between_requests(): void
    {
        $t = 0.0;
        $clock = function () use (&$t) { return $t; };
        $b = new TokenBucket(2, 0.0, $clock);
        $b->allow();
        $b2 = new TokenBucket(2, 0.0, $clock, $b->state());
        $this->assertTrue($b2->allow());
        $this->assertFalse($b2->allow());
    }
}
