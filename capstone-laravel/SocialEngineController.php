<?php
// app/Http/Controllers/SocialEngineController.php — واجهة الـ API للمحرك

namespace App\Http\Controllers;

use App\Services\SocialEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SocialEngineController extends Controller
{
    public function __construct(private SocialEngineService $engine)
    {
    }

    public function suggestFriends(int $user): JsonResponse
    {
        return response()->json([
            'user_id' => $user,
            'suggestions' => $this->engine->suggestFriends($user),
        ]);
    }

    public function trending(): JsonResponse
    {
        return response()->json($this->engine->trending());
    }

    public function autocomplete(Request $request): JsonResponse
    {
        $validated = $request->validate(['q' => 'required|string|max:50']);

        return response()->json([
            'suggestions' => $this->engine->autocomplete($validated['q']),
        ]);
    }

    public function feed(Request $request): JsonResponse
    {
        return response()->json($this->engine->feed((int) $request->user()->id));
    }

    public function trackVisit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'post_id' => 'required|integer',
            'user_id' => 'required|integer',
        ]);

        $this->engine->trackVisit($validated['post_id'], $validated['user_id']);

        return response()->json(['tracked' => true]);
    }
}
