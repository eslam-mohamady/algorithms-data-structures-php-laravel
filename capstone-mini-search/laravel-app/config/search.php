<?php

return [
    // The small bundled corpus. No internet, no crawling needed.
    'corpus_path' => env('SEARCH_CORPUS', database_path('data/corpus.json')),
    // How many query results the in-memory LRU cache keeps per request lifetime/worker.
    'lru_capacity' => (int) env('SEARCH_LRU_CAPACITY', 100),
    // Built index is stored in the Laravel cache (file/redis/...) for this many seconds.
    'index_ttl' => (int) env('SEARCH_INDEX_TTL', 3600),
    // Pretend cache servers for the consistent hashing demo.
    'cache_servers' => ['cache-1', 'cache-2', 'cache-3'],
    // Rate limiter (token bucket) per client IP for /search and /suggest.
    'rate_capacity' => (int) env('SEARCH_RATE_CAPACITY', 10),
    'rate_refill_per_second' => (float) env('SEARCH_RATE_REFILL', 1),
];
