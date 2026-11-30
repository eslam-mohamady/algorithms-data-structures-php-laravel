<?php

namespace App\Http\Middleware;

use Capstone\HyperLogLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/** Counts unique visitors (by IP) with HyperLogLog: a fixed small array, no matter how many visitors. */
class CountVisitor
{
    public const KEY = 'stats.unique_visitors';

    public function handle(Request $request, Closure $next): Response
    {
        $hll = Cache::has(self::KEY) ? HyperLogLog::fromArray(Cache::get(self::KEY)) : new HyperLogLog(10);
        $hll->add((string) $request->ip());
        Cache::forever(self::KEY, $hll->toArray());
        return $next($request);
    }
}
