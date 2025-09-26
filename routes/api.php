<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\AuthController; // Commented out - controller doesn't exist
use App\Http\Controllers\Api\MemoryController as ApiMemoryController;
use App\Http\Controllers\Api\InvitationController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\VoiceCloneController;
use App\Http\Controllers\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes - Commented out due to missing AuthController
// Route::post('/auth/login', [AuthController::class, 'login']);
// Route::post('/auth/register', [AuthController::class, 'register']);
// Route::post('/auth/verify-token', [AuthController::class, 'verifyToken']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Auth routes - Commented out due to missing AuthController
    // Route::post('/auth/logout', [AuthController::class, 'logout']);
    // Route::get('/auth/user', [AuthController::class, 'user']);
    // Route::put('/auth/update-profile', [AuthController::class, 'updateProfile']);
    
    // Memory routes
    Route::get('/memories', [ApiMemoryController::class, 'index']);
    Route::post('/memories', [ApiMemoryController::class, 'store']);
    Route::get('/memories/{id}', [ApiMemoryController::class, 'show']);
    Route::put('/memories/{id}', [ApiMemoryController::class, 'update']);
    Route::delete('/memories/{id}', [ApiMemoryController::class, 'destroy']);
    Route::post('/memories/{id}/play', [ApiMemoryController::class, 'play']);
    
    // Invitation routes
    Route::get('/invitations', [InvitationController::class, 'index']);
    Route::post('/invitations', [InvitationController::class, 'store']);
    Route::get('/invitations/{token}', [InvitationController::class, 'show']);
    Route::post('/invitations/{token}/submit', [InvitationController::class, 'submit']);
    
    // User routes
    Route::get('/user/subscription', [UserController::class, 'subscription']);
    Route::get('/user/orders', [UserController::class, 'orders']);
    Route::get('/user/affiliate', [UserController::class, 'affiliate']);
    Route::post('/user/affiliate/apply', [UserController::class, 'applyAffiliate']);
    
    // Upload routes
    Route::post('/upload/audio', [UploadController::class, 'audio']);
    Route::post('/upload/image', [UploadController::class, 'image']);
    Route::post('/upload/process-memory', [UploadController::class, 'processMemory']);
});

// Voice Clone routes moved to web.php for better web authentication

// Public invitation routes (no auth required)
Route::get('/invitations/public/{token}', [InvitationController::class, 'publicShow']);
Route::post('/invitations/public/{token}/submit', [InvitationController::class, 'publicSubmit']);

// Webhook routes (no auth required - external services call these)
Route::post('/webhooks/printful', [WebhookController::class, 'printful']);
