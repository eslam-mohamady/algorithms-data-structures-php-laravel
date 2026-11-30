<?php

namespace App\Http\Middleware;

use Capstone\TokenBucket;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/** Rate limiting with our own TokenBucket. The bucket state lives in the Laravel cache, one bucket per IP. */
class TokenBucketLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'bucket:' . $request->ip();
        $bucket = new TokenBucket(
            config('search.rate_capacity'),
            config('search.rate_refill_per_second'),
            null,
            Cache::get($key),
        );
        $allowed = $bucket->allow();
        Cache::put($key, $bucket->state(), 3600);

        if (!$allowed) {
            return response()->json(['message' => 'Too many requests'], 429, ['Retry-After' => 1]);
        }
        $response = $next($request);
        $response->headers->set('X-RateLimit-Remaining', (string) $bucket->remaining());
        return $response;
    }
}
