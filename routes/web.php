<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// routes/web.php
Route::get('/test-broadcast-debug', function () {
    $messageData = [
        'user' => 'TestUser',
        'text' => 'Test message at ' . now()->format('H:i:s'),
        'time' => now()->format('H:i:s')
    ];

    \Log::info('TEST: Broadcasting message', $messageData);

    event(new App\Events\MessageSent($messageData));

    return response()->json([
        'status' => 'event_fired',
        'data_sent' => $messageData
    ]);
});


// Authenticated routes
Route::middleware(['auth',\App\Http\Middleware\TrackUserActivity::class])->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chat routes
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
    Route::post('/chat/presence-auth', [ChatController::class, 'authPresence']);
});

// Auth routes (from Breeze / Jetstream)
require __DIR__.'/auth.php';
