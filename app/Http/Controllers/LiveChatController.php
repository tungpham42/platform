<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Events\MessageSent;

class LiveChatController extends Controller
{
    public function index() {
        // Show conversations for the logged-in user's bots
        $conversations = Conversation::whereIn('chatbot_id', auth()->user()->chatbots->pluck('id'))
            ->with(['messages', 'chatbot'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        return view('live-chat.index', compact('conversations'));
    }

    public function reply(Request $request, Conversation $conversation) {
        $message = $conversation->messages()->create([
            'sender_type' => 'human',
            'user_id' => auth()->id(),
            'message' => $request->message
        ]);

        // Change status so AI stops auto-responding to this guest
        $conversation->update(['status' => 'human_takeover']);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message);
    }
}
