@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto pb-16 pt-10 sm:pb-24 sm:pt-24 lg:pb-32 lg:pt-40 px-6">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-stone-900 dark:text-white sm:text-6xl">
                Build your own <span class="text-amber-500">AI Support Agent</span> in seconds.
            </h1>
            <p class="mt-6 text-lg leading-8 text-stone-600 dark:text-stone-300 max-w-2xl mx-auto">
                Upload your PDFs, text files, or link your Google Drive. We'll train a friendly, custom chatbot that knows your business inside and out.
            </p>
            <div class="mt-10 flex items-center justify-center gap-x-6">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-amber-500 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-amber-500/30 hover:bg-amber-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600 transition-all transform hover:-translate-y-1">
                        Go to Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-full bg-amber-500 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-amber-500/30 hover:bg-amber-400 transition-all transform hover:-translate-y-1">
                        Get Started for Free
                    </a>
                    <a href="{{ route('login') }}" class="text-sm font-semibold leading-6 text-stone-900 dark:text-stone-200 hover:text-amber-500 transition-colors">
                        Log in <span aria-hidden="true">→</span>
                    </a>
                @endauth
            </div>
        </div>

        <div class="mt-16 flow-root sm:mt-24">
            <div class="-m-2 rounded-3xl bg-stone-900/5 dark:bg-white/5 p-2 ring-1 ring-inset ring-stone-900/10 dark:ring-white/10 lg:-m-4 lg:rounded-[2rem] lg:p-4">
                <div class="rounded-2xl shadow-2xl ring-1 ring-stone-900/10 dark:ring-white/10 bg-white dark:bg-slate-800 p-8">
                    <div class="flex items-center space-x-4 border-b border-stone-100 dark:border-slate-700 pb-4 mb-4">
                        <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                        <div class="h-4 w-64 bg-stone-100 dark:bg-slate-700 rounded-full"></div>
                    </div>
                    <div class="space-y-4">
                        <div class="h-4 w-3/4 bg-stone-50 dark:bg-slate-700/50 rounded-full"></div>
                        <div class="h-4 w-1/2 bg-stone-50 dark:bg-slate-700/50 rounded-full"></div>
                        <div class="flex justify-end">
                            <div class="inline-block bg-amber-100 dark:bg-amber-900/30 rounded-2xl rounded-tr-none p-4 text-sm text-amber-800 dark:text-amber-200 font-medium shadow-sm">
                                "How do I reset my password?"
                            </div>
                        </div>
                        <div class="flex justify-start">
                            <div class="inline-block bg-stone-100 dark:bg-slate-700 rounded-2xl rounded-tl-none p-4 text-sm text-stone-700 dark:text-stone-200 shadow-sm">
                                🤖 Based on your **Knowledge Base**, you can reset your password by clicking the 'Forgot Password' link on the login page...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
