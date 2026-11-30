<?php
declare(strict_types=1);

namespace Capstone\Tests;

use Capstone\{BloomFilter, ConsistentHashRing, Corpus, Crawler, LruCache, PageRank, Trie};
use PHPUnit\Framework\TestCase;

final class AlgorithmsTest extends TestCase
{
    public function test_trie_suggests_by_prefix_and_weight(): void
    {
        $t = new Trie();
        $t->insert('cache', 5);
        $t->insert('caching', 9);
        $t->insert('cat', 1);
        $t->insert('dog');
        $this->assertSame(['caching', 'cache', 'cat'], $t->suggest('ca'));
        $this->assertSame(['caching'], $t->suggest('ca', 1));
        $this->assertSame([], $t->suggest('x'));
        $this->assertTrue($t->contains('cat'));
        $this->assertFalse($t->contains('ca'));
    }

    public function test_lru_evicts_least_recently_used(): void
    {
        $c = new LruCache(2);
        $c->put('a', 1);
        $c->put('b', 2);
        $c->get('a');          // a is now newest
        $c->put('c', 3);       // b is evicted
        $this->assertFalse($c->has('b'));
        $this->assertSame(['a', 'c'], $c->keys());
        $this->assertNull($c->get('b'));
        $this->assertSame(['hits' => 1, 'misses' => 1, 'size' => 2], $c->stats());
    }

    public function test_lru_put_existing_key_updates_and_refreshes(): void
    {
        $c = new LruCache(2);
        $c->put('a', 1);
        $c->put('b', 2);
        $c->put('a', 10);
        $c->put('c', 3);
        $this->assertSame(10, $c->get('a'));
        $this->assertFalse($c->has('b'));
    }

    public function test_consistent_hash_is_stable_and_moves_few_keys(): void
    {
        $ring = new ConsistentHashRing();
        foreach (['s1', 's2', 's3'] as $s) {
            $ring->addServer($s);
        }
        $before = [];
        for ($i = 0; $i < 1000; $i++) {
            $before["key$i"] = $ring->getServer("key$i");
        }
        $this->assertSame($before['key7'], $ring->getServer('key7'));

        $ring->addServer('s4');
        $moved = 0;
        foreach ($before as $k => $server) {
            $now = $ring->getServer($k);
            if ($now !== $server) {
                $moved++;
                $this->assertSame('s4', $now, 'keys only move to the new server');
            }
        }
        // ideal is 25%; plain "hash % servers" would move about 75%
        $this->assertLessThan(400, $moved);
        $this->assertGreaterThan(100, $moved);
    }

    public function test_consistent_hash_spreads_load_and_handles_removal(): void
    {
        $ring = new ConsistentHashRing();
        foreach (['s1', 's2', 's3'] as $s) {
            $ring->addServer($s);
        }
        $count = ['s1' => 0, 's2' => 0, 's3' => 0];
        for ($i = 0; $i < 3000; $i++) {
            $count[$ring->getServer("k$i")]++;
        }
        foreach ($count as $n) {
            $this->assertGreaterThan(600, $n);
        }
        $ring->removeServer('s2');
        $this->assertNotContains('s2', $ring->servers());
        $this->assertNotNull($ring->getServer('anything'));
        $this->assertNull((new ConsistentHashRing())->getServer('x'));
    }

    public function test_bloom_filter_never_forgets_and_has_few_false_positives(): void
    {
        $b = new BloomFilter(1000, 0.01);
        for ($i = 0; $i < 1000; $i++) {
            $b->add("url$i");
        }
        for ($i = 0; $i < 1000; $i++) {
            $this->assertTrue($b->mightContain("url$i"));
        }
        $false = 0;
        for ($i = 0; $i < 2000; $i++) {
            $false += $b->mightContain("other$i") ? 1 : 0;
        }
        $this->assertLessThan(100, $false); // under 5% (target is about 1%)
    }

    public function test_pagerank_sums_to_one_and_favours_linked_pages(): void
    {
        $rank = (new PageRank())->compute([
            'a' => ['c'], 'b' => ['c'], 'c' => ['a'], 'd' => ['c'],
        ]);
        $this->assertEqualsWithDelta(1.0, array_sum($rank), 1e-6);
        $this->assertSame('c', array_key_first($rank));
        $this->assertGreaterThan($rank['d'], $rank['a']);
    }

    public function test_pagerank_handles_dangling_pages_and_empty_graph(): void
    {
        $rank = (new PageRank())->compute(['a' => ['b'], 'b' => []]);
        $this->assertEqualsWithDelta(1.0, array_sum($rank), 1e-6);
        $this->assertSame([], (new PageRank())->compute([]));
    }

    public function test_crawler_visits_breadth_first_without_repeats(): void
    {
        $corpus = [
            'home' => ['links' => ['a', 'b']],
            'a' => ['links' => ['c', 'home']],
            'b' => ['links' => ['c', 'missing']],
            'c' => ['links' => ['home']],
            'island' => ['links' => []],
        ];
        $order = (new Crawler())->crawl($corpus, 'home');
        $this->assertSame(['home', 'a', 'b', 'c'], $order);
    }

    public function test_crawler_reaches_pages_from_the_bundled_corpus(): void
    {
        $order = (new Crawler())->crawl(Corpus::load(), 'search-engine');
        $this->assertSame('search-engine', $order[0]);
        $this->assertSame(count($order), count(array_unique($order)));
        $this->assertContains('inverted-index', $order);
        $this->assertLessThanOrEqual(30, count($order));
    }
}
