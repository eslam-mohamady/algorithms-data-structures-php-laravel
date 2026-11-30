<?php

namespace App\Providers;

use App\Search\SearchService;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\ServiceProvider;

class SearchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // singleton: one service (and one LRU) per app instance
        $this->app->singleton(SearchService::class, fn ($app) => new SearchService(
            $app->make(Repository::class),
            $app['config']['search'],
        ));
    }
}
