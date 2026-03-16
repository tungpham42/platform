@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-stone-900 dark:text-white tracking-tight">My Chatbots</h1>
        <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Manage and configure your AI agents.</p>
    </div>
    <a href="{{ route('chatbots.create') }}" class="bg-amber-500 text-white font-medium px-5 py-2.5 rounded-full shadow-md hover:bg-amber-600 transition-all transform hover:-translate-y-0.5 flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
        </svg>
        Create Chatbot
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($chatbots as $bot)
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm hover:shadow-lg transition-all border-t-4 border-amber-500 border border-stone-100 dark:border-slate-700 flex flex-col h-full">
            <div class="p-6 flex-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-full bg-amber-100 dark:bg-amber-500/20 flex items-center justify-center text-xl shadow-inner">
                        🤖
                    </div>
                </div>
                <h2 class="text-xl font-bold text-stone-900 dark:text-white mb-2">{{ $bot->name }}</h2>
                <div class="flex items-center mt-2">
                    <span class="text-xs text-stone-500 dark:text-stone-400 mr-2">Powered by:</span>
                    <span class="bg-stone-100 dark:bg-slate-700 text-amber-600 dark:text-amber-400 text-xs px-2.5 py-1 rounded-full uppercase font-bold tracking-wider">{{ $bot->provider }}</span>
                </div>
            </div>

            <div class="bg-stone-50 dark:bg-slate-800/50 px-6 py-4 border-t border-stone-100 dark:border-slate-700 rounded-b-2xl flex justify-end space-x-4">
                <a href="{{ route('chatbots.show', $bot) }}" class="text-stone-500 dark:text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 text-sm font-medium transition-colors">Preview</a>
                <a href="{{ route('chatbots.edit', $bot) }}" class="text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 text-sm font-medium flex items-center transition-colors">
                    Configure
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-16 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-stone-100 dark:border-slate-700 border-dashed">
            <div class="text-5xl mb-4 opacity-50">🌱</div>
            <h3 class="text-lg font-bold text-stone-900 dark:text-white mb-1">No chatbots yet</h3>
            <p class="text-stone-500 dark:text-stone-400 mb-6 max-w-sm mx-auto">Get started by building your first AI support agent to help your users.</p>
            <a href="{{ route('chatbots.create') }}" class="inline-flex items-center bg-amber-500 text-white font-medium px-5 py-2.5 rounded-full shadow-md hover:bg-amber-600 transition-all transform hover:-translate-y-0.5">
                Create your first Chatbot
            </a>
        </div>
    @endforelse
</div>
@endsection
