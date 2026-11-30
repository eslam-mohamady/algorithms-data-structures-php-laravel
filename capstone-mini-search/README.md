# Mini Search Engine: algorithms big companies use

Two parts, same algorithms:

- `plain/` : pure PHP library, no framework. Run `composer install && vendor/bin/phpunit` (25 tests), or `php bin/search.php inverted index ranking`.
- `laravel-app/` : Laravel 13 app that uses the library (path repository `../plain`). Keep both folders side by side.

## Run the Laravel part
```
cd laravel-app
composer install
cp .env.example .env && php artisan key:generate
php artisan test                 # 19 feature tests
php artisan search:demo "bloom filter"
php artisan serve                # then open:
  /                              web page: search box, suggestions, ranked results
  /stats                         unique visitors (HyperLogLog) + query cache stats
  /search?q=inverted index       ranked results (BM25 x PageRank), cached by an LRU
  /suggest?q=inv                 Trie autocomplete
  /pagerank                      top pages by PageRank
  /crawl?seed=search-engine      BFS crawl order over the bundled corpus
  /shard?key=user:42             which cache server owns a key (consistent hashing)
```
No internet and no accounts needed. The corpus is 30 small pages in `plain/data/corpus.json` (copy in `laravel-app/database/data/`).

## Algorithms (plain/src, one file each)
| File | Algorithm | Where Google-scale systems use it |
|---|---|---|
| Tokenizer.php | text to words | every search pipeline |
| InvertedIndex.php | word -> documents | Lucene, Elasticsearch, Google |
| Bm25.php | relevance ranking | Elasticsearch default |
| PageRank.php | link importance, power iteration | Google |
| Trie.php | prefix autocomplete | search boxes |
| LruCache.php | evict least recently used | Redis, CPU/page caches |
| ConsistentHashRing.php | spread keys over servers | Dynamo, Cassandra, CDNs |
| BloomFilter.php | "seen before?" in tiny memory | crawlers, databases |
| HyperLogLog.php | count unique items with tiny memory | Redis PFCOUNT, BigQuery |
| TokenBucket.php | rate limiting with bursts | API gateways, Stripe |
| Crawler.php | BFS with queue + Bloom visited set | web crawlers |
| SearchEngine.php | glue: index + BM25 + PageRank | |

## Laravel side (laravel-app)
- `app/Search/SearchService.php` connects the library to config, Laravel Cache, and a per-worker LRU for repeated queries.
- `SearchController`, `search:demo` command, `config/search.php`, `SearchServiceProvider`.
- Middleware `TokenBucketLimit` (rate limit per IP) and `CountVisitor` (HyperLogLog); web page `resources/views/search.blade.php`.
- Tests: `tests/Feature/` (SearchTest, GraphAndShardTest, LimiterVisitorUiTest).

## Not done yet (honest list)
Eloquent/DB-stored index, real crawling. Videos come after.
