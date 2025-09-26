<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VoiceCloneController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AffiliateApplicationController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\FirebaseAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

// Order success page (no auth required - accessible after Stripe redirect)
// Using a different path to avoid conflicts with /orders route
Route::get('/order-success', [OrderController::class, 'success'])->name('orders.success');

// Alternative success route to test
Route::get('/stripe-success', [OrderController::class, 'success'])->name('stripe.success');

// Test route that calls the same method
Route::get('/test-controller', function() {
    \Illuminate\Support\Facades\Log::info('TEST CONTROLLER ROUTE CALLED');
    $controller = new \App\Http\Controllers\OrderController(new \App\Services\PrintfulService());
    $request = request();
    $request->merge(['session_id' => 'cs_test_a1IaC9kc3qNKi8xn4QzPxwL9hC8NQmyamXd44F5Ci3Taec8kFyekNDr22A']);
    return $controller->success($request);
});

// Test route to see if the issue is with the controller
Route::get('/test-success', function() {
    file_put_contents(storage_path('logs/test.log'), date('Y-m-d H:i:s') . " - Test route called\n", FILE_APPEND);
    return 'Success page works!';
});

// Simple success route that bypasses all middleware
Route::get('/simple-success', function() {
    return view('orders.success', ['order' => null]);
});

// Welcome page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Dashboard - main app interface
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Google OAuth routes (disabled - using Firebase Auth instead)
// Social authentication is handled by Firebase on the frontend
// Route::prefix('auth/google')->group(function () {
//     Route::get('/', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
//     Route::get('/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
// });

// Firebase Auth API routes (for frontend integration)
Route::prefix('api/auth/firebase')->group(function () {
    Route::post('/login', [FirebaseAuthController::class, 'login'])->name('api.auth.firebase.login');
    Route::post('/refresh', [FirebaseAuthController::class, 'refresh'])->name('api.auth.firebase.refresh');
    Route::get('/me', [FirebaseAuthController::class, 'me'])->middleware('firebase.auth')->name('api.auth.firebase.me');
    Route::post('/logout', [FirebaseAuthController::class, 'logout'])->name('api.auth.firebase.logout');
});

// Session-based auth check
Route::get('/api/auth/status', function () {
    return response()->json([
        'authenticated' => Auth::check(),
        'user' => Auth::check() ? [
            'id' => Auth::user()->id,
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
        ] : null
    ]);
})->name('api.auth.status');

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Additional memory routes (must be before resource routes)
    Route::get('/memories/{memory:unique_id}/download', [MemoryController::class, 'download'])->name('memories.download');
    Route::get('/record', [MemoryController::class, 'record'])->name('memories.record');
    Route::post('/memories/upload-audio', [MemoryController::class, 'uploadAudio'])->name('memories.upload-audio');
    
    // Memory management routes
    Route::resource('memories', MemoryController::class)->except(['play']);
    
    // Order management routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::get('/memory/{memory}/catalog', [OrderController::class, 'catalog'])->name('catalog');
        Route::post('/memory/{memory}/checkout', [OrderController::class, 'checkout'])->name('checkout');
    });
    
    // Orders index (must be after success route)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
    // Order cancellation (user-facing)
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');
    
    // Subscription management routes
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [SubscriptionController::class, 'index'])->name('index');
        Route::post('/checkout', [SubscriptionController::class, 'checkout'])->name('checkout');
        Route::post('/cancel', [SubscriptionController::class, 'cancel'])->name('cancel');
    });
    
    // Test route for debugging
    Route::get('/test-subscription', function() {
        return 'Subscription route test works!';
    });
});

// Public memory playback (no auth required)
Route::get('/play/{memory:unique_id}', [MemoryController::class, 'play'])->name('memories.play');
Route::get('/play/{custom_url}', [MemoryController::class, 'playByCustomUrl'])->name('memories.play.custom');

// Subscription success (no auth required - accessible after Stripe redirect)
Route::get('/subscriptions/success', [SubscriptionController::class, 'success'])->name('subscriptions.success');

// Test route outside auth middleware
Route::get('/test-route', function() {
    return 'Test route works!';
});

// Simple subscription route for testing
Route::get('/subscriptions-simple', function() {
    return 'Subscription page works!';
});

// Admin routes (protected by admin middleware)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin.access'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/memories', [AdminController::class, 'memories'])->name('memories');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/subscriptions', [AdminController::class, 'subscriptions'])->name('subscriptions');
    Route::get('/affiliates', [AdminController::class, 'affiliates'])->name('affiliates');
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/data', [AnalyticsController::class, 'getData'])->name('analytics.data');
    
    // Admin actions
    Route::post('/users/{user}/toggle-admin', [AdminController::class, 'toggleUserAdmin'])->name('users.toggle-admin');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/memories/{memoryId}/toggle-public', [AdminController::class, 'toggleMemoryPublic'])->name('memories.toggle-public');
    Route::post('/memories/{memoryId}/restore', [AdminController::class, 'restoreMemory'])->name('memories.restore');
    Route::delete('/memories/{memoryId}', [AdminController::class, 'deleteMemory'])->name('memories.delete');
    
    // Email Templates
    Route::get('/email-templates', [EmailTemplateController::class, 'index'])->name('email-templates');
    Route::get('/email-templates/{emailTemplate}', [EmailTemplateController::class, 'show'])->name('email-templates.show');
    Route::post('/email-templates', [EmailTemplateController::class, 'store'])->name('email-templates.store');
    Route::put('/email-templates/{emailTemplate}', [EmailTemplateController::class, 'update'])->name('email-templates.update');
    Route::delete('/email-templates/{emailTemplate}', [EmailTemplateController::class, 'destroy'])->name('email-templates.destroy');
    Route::post('/email-templates/{emailTemplate}/toggle-active', [EmailTemplateController::class, 'toggleActive'])->name('email-templates.toggle-active');
    Route::get('/email-templates/{emailTemplate}/preview', [EmailTemplateController::class, 'preview'])->name('email-templates.preview');
    Route::post('/email-templates/{emailTemplate}/duplicate', [EmailTemplateController::class, 'duplicate'])->name('email-templates.duplicate');
    
    // Affiliate Applications
    Route::get('/affiliate-applications', [AffiliateApplicationController::class, 'index'])->name('affiliate-applications');
    Route::get('/affiliate-applications/{application}', [AffiliateApplicationController::class, 'show'])->name('affiliate-applications.show');
    Route::post('/affiliate-applications/{application}/approve', [AffiliateApplicationController::class, 'approve'])->name('affiliate-applications.approve');
    Route::post('/affiliate-applications/{application}/reject', [AffiliateApplicationController::class, 'reject'])->name('affiliate-applications.reject');
    
    // Backups
    Route::get('/backups', [BackupController::class, 'index'])->name('backups');
    Route::post('/backups', [BackupController::class, 'create'])->name('backups.create');
    Route::get('/backups/{backupName}/download', [BackupController::class, 'download'])->name('backups.download');
    Route::delete('/backups/{backupName}', [BackupController::class, 'destroy'])->name('backups.destroy');
    
    
    // Voice Clone Settings
    Route::get('/voice-clone-settings', [VoiceCloneController::class, 'adminSettings'])->name('voice-clone-settings');
    Route::post('/voice-clone-settings', [VoiceCloneController::class, 'updateSettings'])->name('voice-clone-settings.update');
});

// Voice Clone routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/voice-clones', function() {
        return view('voice-clones.index');
    })->name('voice-clones.index');
    Route::post('/voice-clones', [VoiceCloneController::class, 'store'])->name('voice-clones.store');
    Route::get('/voice-clones/{voiceClone}', [VoiceCloneController::class, 'show'])->name('voice-clones.show');
    Route::post('/voice-clones/{voiceClone}/generate-speech', [VoiceCloneController::class, 'generateSpeech'])->name('voice-clones.generate-speech');
    Route::delete('/voice-clones/{voiceClone}', [VoiceCloneController::class, 'destroy'])->name('voice-clones.destroy');
    Route::get('/voice-clones-settings', [VoiceCloneController::class, 'settings'])->name('voice-clones.settings');
    
    // Voice Clone API routes for AJAX (using web auth)
    Route::get('/api/voice-clones', [VoiceCloneController::class, 'index']);
    Route::post('/api/voice-clones', [VoiceCloneController::class, 'store']);
    Route::get('/api/voice-clones/{voiceClone}', [VoiceCloneController::class, 'show']);
    Route::post('/api/voice-clones/generate-speech', [VoiceCloneController::class, 'generateSpeechById']);
    Route::delete('/api/voice-clones/{voiceClone}', [VoiceCloneController::class, 'destroy']);
});

// Affiliate Application routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/affiliate/application', [AffiliateApplicationController::class, 'create'])->name('affiliate.application.create');
    Route::post('/affiliate/application', [AffiliateApplicationController::class, 'store'])->name('affiliate.application.store');
    Route::get('/affiliate/application/status', [AffiliateApplicationController::class, 'status'])->name('affiliate.application.status');
    Route::get('/affiliate/application/{application}', [AffiliateApplicationController::class, 'show'])->name('affiliate.application.show');
});

// Debug route to test if the success page works
Route::get('/orders/success-debug', function() {
    return view('orders.success', ['order' => null]);
})->name('orders.success.debug');

// Include Laravel Breeze auth routes
require __DIR__.'/auth.php';