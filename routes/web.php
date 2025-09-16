<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\FirebaseAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MemoWindow Web Routes
|--------------------------------------------------------------------------
|
| Here are the web routes for the MemoWindow application. These routes
| are loaded by the RouteServiceProvider and assigned to the "web"
| middleware group. Enjoy building something amazing!
|
*/

// Welcome page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Dashboard - main app interface
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Google OAuth routes
Route::prefix('auth/google')->group(function () {
    Route::get('/', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

// Firebase Auth API routes (for frontend integration)
Route::prefix('api/auth/firebase')->group(function () {
    Route::post('/login', [FirebaseAuthController::class, 'login'])->name('api.auth.firebase.login');
    Route::post('/refresh', [FirebaseAuthController::class, 'refresh'])->name('api.auth.firebase.refresh');
    Route::get('/me', [FirebaseAuthController::class, 'me'])->middleware('firebase.auth')->name('api.auth.firebase.me');
    Route::post('/logout', [FirebaseAuthController::class, 'logout'])->name('api.auth.firebase.logout');
});

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Memory creation and management routes (to be implemented)
    Route::get('/memories', function () {
        return view('memories.index');
    })->name('memories.index');
    
    Route::get('/memories/create', function () {
        return view('memories.create');
    })->name('memories.create');
});

// Public memory playback (no auth required)
Route::get('/play/{memory:unique_id}', function () {
    return view('memories.play');
})->name('memories.play');

// Include Laravel Breeze auth routes
require __DIR__.'/auth.php';
