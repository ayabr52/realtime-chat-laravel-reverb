<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    redirect()->route('login');
});

Auth::routes();
Broadcast::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function(){
 Route::get('/users',[ChatController::class,'index'])->name('users');
 Route::get('/chat/{receiverId}',[ChatController::class,'chat'])->name('chat');
 Route::post('/chat/{receiverId}/send',[ChatController::class,'sendMessage'])->name('sendMessage');
 Route::post('/chat/typing',[ChatController::class,'typing']);
 Route::post('/online',[ChatController::class,'setOnline']);
 Route::post('/offline',[ChatController::class,'setOffline']);
});

