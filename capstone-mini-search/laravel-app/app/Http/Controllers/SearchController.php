<?php

namespace App\Http\Controllers;

use App\Search\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request, SearchService $search): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
            'limit' => ['sometimes', 'integer', 'between:1,20'],
        ]);
        return response()->json($search->search($data['q'], (int) ($data['limit'] ?? 10)));
    }

    public function suggest(Request $request, SearchService $search): JsonResponse
    {
        $data = $request->validate(['q' => ['required', 'string', 'max:50']]);
        return response()->json(['prefix' => $data['q'], 'suggestions' => $search->suggest($data['q'])]);
    }

    public function pagerank(SearchService $search): JsonResponse
    {
        return response()->json(array_map(fn ($v) => round($v, 5), array_slice($search->pageRank(), 0, 10, true)));
    }

    public function crawl(Request $request, SearchService $search): JsonResponse
    {
        $seed = $request->validate(['seed' => ['required', 'string']])['seed'];
        return response()->json(['seed' => $seed, 'order' => $search->crawl($seed)]);
    }

    public function shard(Request $request, SearchService $search): JsonResponse
    {
        $key = $request->validate(['key' => ['required', 'string']])['key'];
        return response()->json(['key' => $key, 'server' => $search->shardFor($key)]);
    }

    public function stats(SearchService $search): JsonResponse
    {
        $hll = \Illuminate\Support\Facades\Cache::get(\App\Http\Middleware\CountVisitor::KEY);
        return response()->json([
            'unique_visitors_estimate' => $hll ? \Capstone\HyperLogLog::fromArray($hll)->count() : 0,
            'query_cache' => $search->cacheStats(),
        ]);
    }
}
