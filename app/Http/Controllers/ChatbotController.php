<?php

namespace App\Http\Controllers;

use App\Models\Chatbot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function index()
    {
        $chatbots = Auth::user()->chatbots;
        return view('chatbots.index', compact('chatbots'));
    }

    public function create()
    {
        return view('chatbots.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|in:openai,gemini,groq',
        ]);

        $chatbot = Auth::user()->chatbots()->create($validated);

        return redirect()->route('chatbots.edit', $chatbot)
                         ->with('success', 'Chatbot created successfully!');
    }

    public function edit(Chatbot $chatbot)
    {
        return view('chatbots.edit', compact('chatbot'));
    }

    public function update(Request $request, Chatbot $chatbot)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'temperature' => 'numeric|min:0|max:2',
            'max_tokens' => 'integer|min:1',
            'persona' => 'nullable|string',
            'task' => 'nullable|string',
            'context' => 'nullable|string',
            'format' => 'nullable|string',
            'title' => 'string',
            'primary_color' => 'string',
            // Add other style/config validations here
        ]);

        $chatbot->update($validated);

        return back()->with('success', 'Settings updated.');
    }

    // Add this for the Playground/Preview view
    public function show(Chatbot $chatbot)
    {
        return view('chatbots.show', compact('chatbot'));
    }

    // Add this to allow deleting bots
    public function destroy(Chatbot $chatbot)
    {
        $chatbot->delete();

        return redirect()->route('chatbots.index')->with('success', 'Chatbot deleted.');
    }
}
