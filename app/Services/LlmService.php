<?php

namespace App\Services;

use App\Models\Chatbot;
use App\Models\DocumentChunk;
use Illuminate\Support\Facades\Http;

class LlmService
{
    public function getAiResponse(Chatbot $bot, Conversation $conversation, string $userMessage)
    {
        // 1. Quick Check: Is this an explicit request for a human?
        if ($this->isExplicitHandoverRequest($userMessage)) {
            return $this->triggerHandover($conversation, "User requested a human representative.");
        }

        // 2. Standard RAG flow
        $queryVector = $this->generateEmbedding($userMessage, $bot);
        $context = $this->getRelevantContext($bot, $queryVector);

        // 3. Fallback: If no context is found for a specific question
        if (empty($context) && strlen($userMessage) > 20) {
            return $this->triggerHandover($conversation, "I couldn't find specific info in my records. Connecting you to a human...");
        }

        // 4. LLM call with a "Self-Correction" instruction
        $systemPrompt = $this->buildHandoverAwarePrompt($bot, $context);
        $reply = $this->callProvider($bot, $systemPrompt, $userMessage);

        // 5. Check if the AI itself decided to hand over
        if (str_contains($reply, '[HANDOVER]')) {
            return $this->triggerHandover($conversation, str_replace('[HANDOVER]', '', $reply));
        }

        return $reply;
    }

    protected function buildSystemPrompt(Chatbot $bot, string $context): string
    {
        return "
            Persona: {$bot->persona}
            Task: {$bot->task}
            Context: {$bot->context}
            Format: {$bot->format}

            Knowledge Base Data:
            \"\"\"
            {$context}
            \"\"\"

            Rules: Use the Knowledge Base Data to answer. If it's not there, say you don't know.
        ";
    }

    protected function callGroq(Chatbot $bot, $system, $user)
    {
        $apiKey = $bot->provider_api_key ?? config('services.groq.key');

        $response = Http::withToken($apiKey)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $bot->model_name,
                'temperature' => (float) $bot->temperature,
                'max_tokens' => (int) $bot->max_tokens,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
            ]);

        return $response->json('choices.0.message.content') ?? 'Groq API Error: ' . $response->body();
    }

    protected function callGemini(Chatbot $bot, $system, $user)
    {
        $apiKey = $bot->provider_api_key ?? config('services.gemini.key');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$bot->model_name}:generateContent?key=" . $apiKey;

        $response = Http::post($url, [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => "$system\n\nUser Question: $user"]]]
            ],
            'generationConfig' => [
                'temperature' => (float) $bot->temperature,
                'maxOutputTokens' => (int) $bot->max_tokens,
            ]
        ]);

        return $response->json('candidates.0.content.parts.0.text') ?? 'Gemini API Error: ' . $response->body();
    }

    protected function callOpenAI(Chatbot $bot, $system, $user)
    {
        $apiKey = $bot->provider_api_key ?? config('services.openai.key');

        $response = Http::withToken($apiKey)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $bot->model_name,
                'temperature' => (float) $bot->temperature,
                'max_tokens' => (int) $bot->max_tokens,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
            ]);

        return $response->json('choices.0.message.content') ?? 'OpenAI API Error: ' . $response->body();
    }

    protected function generateEmbedding(string $text, Chatbot $bot): array
    {
        // This should also use the bot's API key to generate vectors
        // for consistent RAG results across different providers.
        return [];
    }

    protected function getRelevantContext(Chatbot $bot, array $vector): string
    {
        // Vector search logic as previously discussed
        return "Sample context from RAG...";
    }

    protected function isExplicitHandoverRequest($text): bool
    {
        $keywords = ['human', 'person', 'staff', 'representative', 'agent', 'support', 'manager'];
        return \Illuminate\Support\Str::contains(strtolower($text), $keywords);
    }

    protected function triggerHandover(Conversation $conversation, string $message)
    {
        $conversation->update(['status' => 'human_takeover']);

        // Notify the Admin Dashboard via WebSocket
        broadcast(new HandoverTriggered($conversation))->toOthers();

        return $message;
    }

    protected function buildHandoverAwarePrompt(Chatbot $bot, string $context): string
    {
        return "
            Persona: {$bot->persona}
            Context: {$context}

            CRITICAL INSTRUCTION:
            If you cannot answer the question using the provided context, or if the user seems
            angry/frustrated, respond with: '[HANDOVER] I'm sorry, I'm having trouble assisting with that.
            I am connecting you to a human team member right now.'
        ";
    }
}

