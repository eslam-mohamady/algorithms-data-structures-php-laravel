<?php

namespace App\Search;

use Capstone\Corpus;
use Capstone\LruCache;
use Capstone\SearchEngine;
use Capstone\Trie;
use Illuminate\Contracts\Cache\Repository as Cache;

/**
 * Laravel side of the project. The algorithms live in the plain PHP library (capstone/algorithms);
 * this class connects them to Laravel: config, the Cache store, and a per-worker LRU for repeated queries.
 */
class SearchService
{
    private ?SearchEngine $engine = null;
    private ?Trie $trie = null;
    private LruCache $queryCache;
    public int $indexBuilds = 0;

    public function __construct(private Cache $cache, private array $config)
    {
        $this->queryCache = new LruCache($config['lru_capacity']);
    }

    /** @return array{query:string,cached:bool,results:array} */
    public function search(string $query, int $limit = 10): array
    {
        $key = $limit . '|' . mb_strtolower(trim($query));
        $hit = $this->queryCache->get($key);
        if ($hit !== null) {
            return ['query' => $query, 'cached' => true, 'results' => $hit];
        }
        $results = $this->engine()->search($query, $limit);
        $this->queryCache->put($key, $results);
        return ['query' => $query, 'cached' => false, 'results' => $results];
    }

    /** @return string[] */
    public function suggest(string $prefix, int $limit = 5): array
    {
        return $this->trie()->suggest($prefix, $limit);
    }

    public function cacheStats(): array
    {
        return $this->queryCache->stats();
    }

    private function docs(): array
    {
        // the corpus file is read once, then kept in the Laravel cache so the next request skips the work
        return $this->cache->remember('search.docs', $this->config['index_ttl'], function () {
            $this->indexBuilds++;
            return Corpus::load($this->config['corpus_path']);
        });
    }

    private function engine(): SearchEngine
    {
        return $this->engine ??= SearchEngine::fromCorpus($this->docs());
    }

    private function trie(): Trie
    {
        if ($this->trie === null) {
            $this->trie = new Trie();
            // suggestions: every title word and every word of the title as a phrase start
            foreach ($this->docs() as $doc) {
                $this->trie->insert($doc['title'], 3);
                foreach (\Capstone\Tokenizer::tokenize($doc['title']) as $word) {
                    $this->trie->insert($word, 1);
                }
            }
        }
        return $this->trie;
    }

    /** @return array<string,float> page id => PageRank */
    public function pageRank(): array
    {
        $graph = [];
        foreach ($this->docs() as $id => $d) {
            $graph[$id] = $d['links'];
        }
        return (new \Capstone\PageRank())->compute($graph);
    }

    /** @return string[] page ids in BFS order (bundled corpus only, no internet) */
    public function crawl(string $seed): array
    {
        return (new \Capstone\Crawler())->crawl($this->docs(), $seed);
    }

    /** Which cache server would hold this key? Uses consistent hashing over the configured servers. */
    public function shardFor(string $key): ?string
    {
        $ring = new \Capstone\ConsistentHashRing();
        foreach ($this->config['cache_servers'] as $server) {
            $ring->addServer($server);
        }
        return $ring->getServer($key);
    }
}
