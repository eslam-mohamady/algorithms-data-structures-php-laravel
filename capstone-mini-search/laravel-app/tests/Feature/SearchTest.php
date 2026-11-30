<?php

namespace Tests\Feature;

use App\Search\SearchService;
use Tests\TestCase;

class SearchTest extends TestCase
{
    public function test_search_returns_ranked_json_results(): void
    {
        $res = $this->getJson('/search?q=inverted index');
        $res->assertOk()
            ->assertJsonPath('results.0.id', 'inverted-index')
            ->assertJsonPath('cached', false)
            ->assertJsonStructure(['query', 'cached', 'results' => [['id', 'title', 'score', 'snippet']]]);
    }

    public function test_limit_is_respected(): void
    {
        $this->getJson('/search?q=cache&limit=2')->assertOk()->assertJsonCount(2, 'results');
    }

    public function test_search_validates_input(): void
    {
        $this->getJson('/search')->assertStatus(422)->assertJsonValidationErrors('q');
        $this->getJson('/search?q=a')->assertStatus(422);
        $this->getJson('/search?q=cache&limit=99')->assertStatus(422);
    }

    public function test_unknown_words_give_empty_results(): void
    {
        $this->getJson('/search?q=xyzzyplugh')->assertOk()->assertJsonCount(0, 'results');
    }

    public function test_repeated_query_comes_from_the_lru_cache(): void
    {
        $this->getJson('/search?q=bloom filter')->assertJsonPath('cached', false);
        $this->getJson('/search?q=Bloom  Filter')->assertOk(); // different text, different cache key
        $this->getJson('/search?q=bloom filter')->assertJsonPath('cached', true);
        $stats = app(SearchService::class)->cacheStats();
        $this->assertSame(1, $stats['hits']);
    }

    public function test_lru_evicts_old_queries_when_capacity_is_small(): void
    {
        config(['search.lru_capacity' => 2]);
        $this->app->forgetInstance(SearchService::class);
        $s = app(SearchService::class);
        $s->search('cache');
        $s->search('redis');
        $s->search('trie');           // 'cache' is evicted
        $this->assertFalse($s->search('cache')['cached']);
    }

    public function test_corpus_is_loaded_once_and_kept_in_laravel_cache(): void
    {
        $s = app(SearchService::class);
        $s->search('cache');
        $s->search('redis');
        $this->assertSame(1, $s->indexBuilds);
        $this->assertTrue(cache()->has('search.docs'));
    }

    public function test_suggest_uses_the_trie(): void
    {
        $this->getJson('/suggest?q=inv')->assertOk()->assertJsonPath('suggestions.0', 'inverted index');
        $this->getJson('/suggest?q=qqq')->assertOk()->assertJsonPath('suggestions', []);
    }

    public function test_artisan_demo_command_runs(): void
    {
        $this->artisan('search:demo', ['query' => 'pagerank'])
            ->expectsOutputToContain('PageRank')
            ->assertSuccessful();
    }
}
