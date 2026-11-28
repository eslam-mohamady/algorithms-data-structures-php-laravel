<?php
// routes/api.php — المشروع الختامي (نسخة لارافيل)
// ضع الملف ده في routes/ والكلاسات في app/Services وapp/Http/Controllers

use App\Http\Controllers\SocialEngineController;
use Illuminate\Support\Facades\Route;

Route::get('friends/suggest/{user}', [SocialEngineController::class, 'suggestFriends']);
Route::get('trending', [SocialEngineController::class, 'trending']);
Route::get('search/suggest', [SocialEngineController::class, 'autocomplete']);
Route::get('feed', [SocialEngineController::class, 'feed']);
Route::post('visits', [SocialEngineController::class, 'trackVisit']);
