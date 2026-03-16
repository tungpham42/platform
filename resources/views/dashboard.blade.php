@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-stone-900 dark:text-white">Welcome back, {{ auth()->user()->name }}! 👋</h1>
    <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">Here's a cozy overview of your AI Chatbot performance.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-2xl border border-stone-100 dark:border-slate-700">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-rose-100 dark:bg-rose-500/20 rounded-xl p-3">
                    <span class="text-2xl">🤖</span>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-stone-500 dark:text-stone-400 truncate">Total Chatbots</dt>
                        <dd class="text-2xl font-bold text-stone-900 dark:text-white">{{ auth()->user()->chatbots()->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="bg-stone-50 dark:bg-slate-800/50 px-6 py-3 border-t border-stone-100 dark:border-slate-700">
            <div class="text-sm text-rose-600 dark:text-rose-400 hover:text-rose-500 font-medium">
                <a href="{{ route('chatbots.index') }}">View all &rarr;</a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-2xl border border-stone-100 dark:border-slate-700">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-emerald-100 dark:bg-emerald-500/20 rounded-xl p-3">
                    <span class="text-2xl">💬</span>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-stone-500 dark:text-stone-400 truncate">Active Conversations</dt>
                        <dd class="text-2xl font-bold text-stone-900 dark:text-white">
                            {{ \App\Models\Conversation::whereIn('chatbot_id', auth()->user()->chatbots->pluck('id'))->count() }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="bg-stone-50 dark:bg-slate-800/50 px-6 py-3 border-t border-stone-100 dark:border-slate-700">
            <div class="text-sm text-emerald-600 dark:text-emerald-400 hover:text-emerald-500 font-medium">
                <a href="{{ route('live-chat.index') }}">Manage Live Chat &rarr;</a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-2xl border border-stone-100 dark:border-slate-700">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-amber-100 dark:bg-amber-500/20 rounded-xl p-3">
                    <span class="text-2xl">📚</span>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-stone-500 dark:text-stone-400 truncate">Knowledge Sources</dt>
                        <dd class="text-2xl font-bold text-stone-900 dark:text-white">
                            {{ \App\Models\KnowledgeBase::whereIn('chatbot_id', auth()->user()->chatbots->pluck('id'))->count() }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="bg-stone-50 dark:bg-slate-800/50 px-6 py-3 border-t border-stone-100 dark:border-slate-700 text-sm text-stone-500 dark:text-stone-400">
            Across all your friendly bots
        </div>
    </div>
</div>
@endsection
