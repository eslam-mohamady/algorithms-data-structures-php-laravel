<?php

namespace App\Console\Commands;

use App\Search\SearchService;
use Illuminate\Console\Command;

class SearchDemo extends Command
{
    protected $signature = 'search:demo {query=inverted index ranking}';
    protected $description = 'Search the bundled corpus from the terminal';

    public function handle(SearchService $search): int
    {
        $out = $search->search($this->argument('query'), 5);
        $this->info('Query: ' . $out['query']);
        $this->table(['#', 'Title', 'Score'], collect($out['results'])->map(
            fn ($r, $i) => [$i + 1, $r['title'], $r['score']]
        )->all());
        return self::SUCCESS;
    }
}
