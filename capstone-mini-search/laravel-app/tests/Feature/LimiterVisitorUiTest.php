<?php

namespace Tests\Feature;

use Tests\TestCase;

class LimiterVisitorUiTest extends TestCase
{
    public function test_home_page_shows_the_search_ui(): void
    {
        $this->get('/')->assertOk()->assertSee('Mini Search Engine')->assertSee('id="box"', false)
            ->assertSee('id="suggestions"', false);
    }

    public function test_rate_limiter_blocks_after_the_burst(): void
    {
        config(['search.rate_capacity' => 3, 'search.rate_refill_per_second' => 0]);
        for ($i = 0; $i < 3; $i++) {
            $this->getJson('/search?q=cache')->assertOk();
        }
        $this->getJson('/search?q=cache')->assertStatus(429)->assertJson(['message' => 'Too many requests']);
    }

    public function test_rate_limit_header_shows_tokens_left(): void
    {
        config(['search.rate_capacity' => 5, 'search.rate_refill_per_second' => 0]);
        $this->getJson('/search?q=cache')->assertHeader('X-RateLimit-Remaining', '4');
    }

    public function test_each_ip_has_its_own_bucket(): void
    {
        config(['search.rate_capacity' => 1, 'search.rate_refill_per_second' => 0]);
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])->getJson('/search?q=cache')->assertOk();
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])->getJson('/search?q=cache')->assertStatus(429);
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])->getJson('/search?q=cache')->assertOk();
    }

    public function test_stats_counts_unique_visitors_with_hyperloglog(): void
    {
        foreach (['1.1.1.1', '2.2.2.2', '1.1.1.1', '3.3.3.3', '2.2.2.2'] as $ip) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])->get('/')->assertOk();
        }
        $this->getJson('/stats')->assertOk()->assertJsonPath('unique_visitors_estimate', 3);
    }
}
