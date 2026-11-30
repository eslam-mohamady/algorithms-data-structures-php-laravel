<?php

use App\Http\Controllers\SearchController;
use App\Http\Middleware\CountVisitor;
use App\Http\Middleware\TokenBucketLimit;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('search'))->middleware(CountVisitor::class);

Route::middleware([TokenBucketLimit::class, CountVisitor::class])->group(function () {
    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/suggest', [SearchController::class, 'suggest']);
});

Route::get('/pagerank', [SearchController::class, 'pagerank']);
Route::get('/crawl', [SearchController::class, 'crawl']);
Route::get('/shard', [SearchController::class, 'shard']);
Route::get('/stats', [SearchController::class, 'stats']);
