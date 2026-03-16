<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\KnowledgeBaseController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\Auth\GoogleOneTapController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\WidgetController;

// Public Routes
Route::get('/', function () {
    return view('welcome'); // Or redirect to login
});

// Authentication Routes (Manual or Laravel Breeze/Jetstream equivalent)
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

Route::post('logout', [GoogleOneTapController::class, 'logout'])->name('logout');

// Authenticated Dashboard Routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Chatbot Management
    Route::resource('chatbots', ChatbotController::class);
    // Note: resource includes index, create, store, show, edit, update, destroy

    // Knowledge Base Management (Nested under Chatbot)
    Route::post('chatbots/{chatbot}/knowledge-base', [KnowledgeBaseController::class, 'store'])
        ->name('knowledge-base.store');

    // Live Chat Dashboard
    Route::get('live-chat', [LiveChatController::class, 'index'])->name('live-chat.index');
    Route::post('live-chat/{conversation}/reply', [LiveChatController::class, 'reply'])->name('live-chat.reply');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Widget Preview (Used in the Chatbot Playground)
    Route::get('/widget-preview', function() {
        return view('widget.chat', ['apiKey' => request('api_key')]);
    })->name('widget.preview');
});

Route::get('/widget/js', [WidgetController::class, 'getScript'])->name('widget.js');
Route::get('/widget/chat', [WidgetController::class, 'getChat'])->name('widget.chat');
