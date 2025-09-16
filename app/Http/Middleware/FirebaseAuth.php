<?php

namespace App\Http\Middleware;

use App\Services\FirebaseAuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class FirebaseAuth
 *
 * Middleware to authenticate requests using Firebase ID tokens.
 * Verifies the Firebase token and sets the authenticated user.
 *
 * @package App\Http\Middleware
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 */
class FirebaseAuth
{
    /**
     * The Firebase authentication service.
     *
     * @var FirebaseAuthService
     */
    private FirebaseAuthService $firebaseService;

    /**
     * Create a new Firebase Auth Middleware instance.
     *
     * @param FirebaseAuthService $firebaseService
     */
    public function __construct(FirebaseAuthService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is already authenticated via session
        if (Auth::check()) {
            return $next($request);
        }

        // Check for Firebase token in Authorization header
        $authHeader = $request->header('Authorization');
        
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return response()->json([
                'success' => false,
                'message' => 'Authorization header missing or invalid',
            ], 401);
        }

        $idToken = substr($authHeader, 7); // Remove 'Bearer ' prefix

        $firebaseUser = $this->firebaseService->verifyIdToken($idToken);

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
                'message' => 'Unable to authenticate user',
            ], 401);
        }

        // Set the authenticated user
        Auth::setUser($user);

        return $next($request);
    }
}
