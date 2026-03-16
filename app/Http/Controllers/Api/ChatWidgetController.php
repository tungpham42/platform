<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chatbot;
use Illuminate\Http\Request;
use App\Services\LlmService;

class ChatWidgetController extends Controller
{
    // Fetches settings for the widget UI
    public function settings(Request $request)
    {
        $bot = Chatbot::where('api_key', $request->api_key)->firstOrFail();

        return response()->json([
            'title' => $bot->title,
            'placeholder' => $bot->placeholder_text,
            'button_text' => $bot->button_text,
            'primary_color' => $bot->primary_color,
            'background_color' => $bot->background_color,
        ]);
    }

    // Handles the actual chat message
    public function chat(Request $request, LlmService $llm)
    {
        $bot = Chatbot::where('api_key', $request->api_key)->firstOrFail();

        $reply = $llm->getAiResponse($bot, $request->message);

        return response()->json(['reply' => $reply]);
    }
}
