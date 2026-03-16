@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8" x-data="{ password: '', confirm: '' }">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-stone-900 dark:text-white tracking-tight">Create your account</h2>
        <p class="mt-2 text-center text-sm text-stone-600 dark:text-stone-400">
            Join ChatSaaS and build your first AI assistant in minutes. ✨
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white dark:bg-slate-800 py-8 px-4 shadow-sm sm:rounded-2xl sm:px-10 border-t-4 border-amber-500 border border-stone-100 dark:border-slate-700">
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700 dark:text-stone-300">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" class="mt-1 block w-full px-4 py-3 border border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-colors">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700 dark:text-stone-300">Email address</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" class="mt-1 block w-full px-4 py-3 border border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-colors">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700 dark:text-stone-300">Password</label>
                    <input id="password" x-model="password" name="password" type="password" required class="mt-1 block w-full px-4 py-3 border border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-colors">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-stone-700 dark:text-stone-300">Confirm Password</label>
                    <input id="password_confirmation" x-model="confirm" name="password_confirmation" type="password" required class="mt-1 block w-full px-4 py-3 border border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white rounded-xl shadow-sm focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-colors">
                    <p x-show="password && confirm && password !== confirm" class="text-rose-500 dark:text-rose-400 text-xs mt-2 font-medium">Passwords do not match.</p>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-all transform hover:-translate-y-0.5">
                        Register
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-stone-200 dark:border-slate-700"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white dark:bg-slate-800 text-stone-500 dark:text-stone-400">Already have an account?</span>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="font-medium text-amber-600 dark:text-amber-400 hover:text-amber-500 transition-colors">Sign in &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
