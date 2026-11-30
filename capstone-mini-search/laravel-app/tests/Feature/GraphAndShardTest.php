<?php

namespace Tests\Feature;

use Tests\TestCase;

class GraphAndShardTest extends TestCase
{
    public function test_pagerank_endpoint_lists_top_pages(): void
    {
        $res = $this->getJson('/pagerank')->assertOk();
        $this->assertCount(10, $res->json());
        $values = array_values($res->json());
        $this->assertGreaterThanOrEqual($values[1], $values[0]);
    }

    public function test_crawl_endpoint_returns_bfs_order_from_seed(): void
    {
        $res = $this->getJson('/crawl?seed=search-engine')->assertOk();
        $order = $res->json('order');
        $this->assertSame('search-engine', $order[0]);
        $this->assertSame(count($order), count(array_unique($order)));
        $this->getJson('/crawl')->assertStatus(422);
    }

    public function test_shard_endpoint_is_stable_and_uses_configured_servers(): void
    {
        $a = $this->getJson('/shard?key=user:42')->json('server');
        $b = $this->getJson('/shard?key=user:42')->json('server');
        $this->assertSame($a, $b);
        $this->assertContains($a, config('search.cache_servers'));
    }
}
