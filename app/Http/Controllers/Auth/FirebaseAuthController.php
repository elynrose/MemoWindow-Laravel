<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\FirebaseAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Class FirebaseAuthController
 *
 * Handles Firebase authentication for MemoWindow API endpoints.
 * Provides methods to authenticate users via Firebase ID tokens.
 *
 * @package App\Http\Controllers\Auth
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 */
class FirebaseAuthController extends Controller
{
    /**
     * The Firebase authentication service.
     *
     * @var FirebaseAuthService
     */
    private FirebaseAuthService $firebaseService;

    /**
     * Create a new Firebase Auth Controller instance.
     *
     * @param FirebaseAuthService $firebaseService
     */
    public function __construct(FirebaseAuthService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    /**
     * Authenticate user with Firebase ID token.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data',
                'errors' => $validator->errors(),
            ], 422);
        }

        $firebaseUser = $this->firebaseService->verifyIdToken($request->id_token);

        if (!$firebaseUser) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Firebase token',
            ], 401);
        }

        $user = $this->firebaseService->findOrCreateUser($firebaseUser);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to create or find user',
            ], 500);
        }

        // Log the user in
        Auth::login($user, true);

        return response()->json([
            'success' => true,
            'message' => 'Authentication successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'auth_provider' => $user->auth_provider,
                'is_admin' => $user->is_admin,
            ],
        ]);
    }

    /**
     * Refresh Firebase access token.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function refresh(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'refresh_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data',
                'errors' => $validator->errors(),
            ], 422);
        }

        $tokenData = $this->firebaseService->refreshToken($request->refresh_token);

        if (!$tokenData) {
            return response()->json([
                'success' => false,
                'message' => 'Token refresh failed',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Token refreshed successfully',
            'token_data' => $tokenData,
        ]);
    }

    /**
     * Get current authenticated user information.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'auth_provider' => $user->auth_provider,
                'is_admin' => $user->is_admin,
                'last_login_at' => $user->last_login_at,
                'max_audio_length' => $user->max_audio_length,
                'subscription' => $user->subscription ? [
                    'plan_type' => $user->subscription->plan_type,
                    'plan_name' => $user->subscription->plan_name,
                    'status' => $user->subscription->status,
                ] : null,
            ],
        ]);
    }

    /**
     * Sign out the authenticated user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $idToken = $request->header('Authorization');
        
        if ($idToken) {
            $idToken = str_replace('Bearer ', '', $idToken);
            $this->firebaseService->signOut($idToken);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);
    }
}
