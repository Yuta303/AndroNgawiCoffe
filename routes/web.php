<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\GoogleMailOAuthController;
use App\Http\Controllers\BeanController;
use App\Http\Controllers\BrewLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->middleware('throttle:20,1')
    ->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/{brewLog}', [ForumController::class, 'show'])->name('forum.show');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/auth/google-mail/redirect', [GoogleMailOAuthController::class, 'redirect'])
        ->middleware('throttle:10,1')
        ->name('google-mail.redirect');
    Route::get('/auth/google-mail/callback', [GoogleMailOAuthController::class, 'callback'])
        ->middleware('throttle:10,1')
        ->name('google-mail.callback');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('beans', BeanController::class);

    Route::resource('brew-logs', BrewLogController::class)
        ->parameters(['brew-logs' => 'brewLog']);
    Route::patch('/brew-logs/{brewLog}/favorite', [BrewLogController::class, 'toggleFavorite'])
        ->name('brew-logs.favorite');
    Route::patch('/brew-logs/{brewLog}/share', [BrewLogController::class, 'toggleSharing'])
        ->middleware('google.login')
        ->name('brew-logs.share');
    Route::post('/forum/{brewLog}/reaction', [ForumController::class, 'react'])
        ->middleware('throttle:30,1')
        ->name('forum.reaction');
});
