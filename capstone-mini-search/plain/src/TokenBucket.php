<?php
declare(strict_types=1);

namespace Capstone;

/**
 * Token bucket rate limiter. The bucket holds up to $capacity tokens and refills $refillPerSecond tokens each second.
 * Every request takes one token. No token = rejected. Bursts are allowed up to the capacity.
 * The clock is a function so tests can control time.
 */
final class TokenBucket
{
    /** @var \Closure():float */
    private \Closure $clock;
    private float $tokens;
    private float $last;

    public function __construct(
        private int $capacity,
        private float $refillPerSecond,
        ?callable $clock = null,
        ?array $state = null,
    ) {
        $this->clock = $clock ? \Closure::fromCallable($clock) : fn () => microtime(true);
        $this->tokens = $state['tokens'] ?? (float) $capacity;
        $this->last = $state['last'] ?? ($this->clock)();
    }

    public function allow(int $cost = 1): bool
    {
        $this->refill();
        if ($this->tokens >= $cost) {
            $this->tokens -= $cost;
            return true;
        }
        return false;
    }

    public function remaining(): int
    {
        $this->refill();
        return (int) floor($this->tokens);
    }

    /** Save this to a cache and pass it back as $state next request. */
    public function state(): array
    {
        return ['tokens' => $this->tokens, 'last' => $this->last];
    }

    private function refill(): void
    {
        $now = ($this->clock)();
        $elapsed = max(0.0, $now - $this->last);
        $this->tokens = min((float) $this->capacity, $this->tokens + $elapsed * $this->refillPerSecond);
        $this->last = $now;
    }
}
