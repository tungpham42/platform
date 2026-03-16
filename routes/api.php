<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ChatWidgetController;
use App\Http\Controllers\Auth\GoogleOneTapController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Google One Tap Authentication
Route::post('/auth/google/verify', [GoogleOneTapController::class, 'verify']);

// Chat Widget Endpoints (Accessed by the embeddable script)
Route::prefix('widget')->group(function () {

    // Fetch widget configuration (colors, title, etc.)
    // URL: /api/widget/settings?api_key=bot_abc123
    Route::get('/settings', [ChatWidgetController::class, 'settings']);

    // Send a message and get AI response
    // URL: /api/widget/chat
    Route::post('/chat', [ChatWidgetController::class, 'chat']);

});

// Standard User API (Optional)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
