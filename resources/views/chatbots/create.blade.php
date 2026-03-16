@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-stone-100 dark:border-slate-700">
    <h1 class="text-2xl font-bold mb-6 text-stone-800 dark:text-white">Create a New Chatbot 🤖</h1>

    <form action="{{ route('chatbots.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Chatbot Name</label>
            <input type="text" name="name" required class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">AI Provider</label>
            <select name="provider" required class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                <option value="openai">OpenAI</option>
                <option value="gemini">Google Gemini</option>
                <option value="groq">Groq</option>
            </select>
        </div>

        <div class="flex justify-end pt-4 border-t border-stone-100 dark:border-slate-700 mt-6">
            <button type="submit" class="bg-amber-500 text-white font-medium px-6 py-3 rounded-full shadow-md hover:bg-amber-600 transition-colors">
                Save & Continue
            </button>
        </div>
    </form>
</div>
@endsection
