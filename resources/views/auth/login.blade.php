@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-stone-900 dark:text-white tracking-tight">Welcome back! 👋</h2>
        <p class="mt-2 text-center text-sm text-stone-600 dark:text-stone-400">
            Sign in to your account to manage your friendly bots.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white dark:bg-slate-800 py-8 px-4 shadow-sm sm:rounded-2xl sm:px-10 border-t-4 border-amber-500 border border-stone-100 dark:border-slate-700">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700 dark:text-stone-300"> Email address </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none block w-full px-4 py-3 border border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white rounded-xl shadow-sm placeholder-stone-400 focus:outline-none focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-colors">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700 dark:text-stone-300"> Password </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none block w-full px-4 py-3 border border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white rounded-xl shadow-sm placeholder-stone-400 focus:outline-none focus:ring-amber-500 focus:border-amber-500 sm:text-sm transition-colors">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-amber-500 focus:ring-amber-500 border-stone-300 dark:border-slate-600 rounded bg-stone-50 dark:bg-slate-900">
                        <label for="remember_me" class="ml-2 block text-sm text-stone-900 dark:text-stone-300"> Remember me </label>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-all transform hover:-translate-y-0.5">
                        Sign in
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-stone-200 dark:border-slate-700"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white dark:bg-slate-800 text-stone-500 dark:text-stone-400"> Or continue with </span>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="/auth/google" class="w-full flex justify-center py-3 px-4 border border-stone-200 dark:border-slate-600 rounded-full shadow-sm text-sm font-medium text-stone-700 dark:text-stone-300 bg-white dark:bg-slate-700 hover:bg-stone-50 dark:hover:bg-slate-600 transition-colors">
                        <img class="h-5 w-5" src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
                        <span class="ml-2">Google</span>
                    </a>
                </div>
            </div>
        </div>
        <p class="mt-4 text-center text-sm text-stone-600 dark:text-stone-400">
            Don't have an account? <a href="{{ route('register') }}" class="font-medium text-amber-600 dark:text-amber-400 hover:text-amber-500 transition-colors">Sign up</a>
        </p>
    </div>
</div>
@endsection
