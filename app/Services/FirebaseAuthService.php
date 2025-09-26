<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Class FirebaseAuthService
 *
 * Handles Firebase authentication integration for MemoWindow.
 * Provides methods to verify Firebase ID tokens and manage user sessions.
 *
 * @package App\Services
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 */
class FirebaseAuthService
{
    /**
     * The Firebase project ID.
     *
     * @var string
     */
    private string $projectId;

    /**
     * The Firebase API key.
     *
     * @var string
     */
    private string $apiKey;

    /**
     * Create a new Firebase Auth Service instance.
     */
    public function __construct()
    {
        $this->projectId = config('services.firebase.project_id');
        $this->apiKey = config('services.firebase.api_key');
    }

    /**
     * Verify a Firebase ID token and return user data.
     *
     * @param string $idToken
     * @return array|null
     */
    public function verifyIdToken(string $idToken): ?array
    {
        try {
            // For development, we'll use a simplified approach
            // In production, use proper JWT verification with firebase/jwt package
            
            // Decode the JWT payload (simplified - add proper verification for production)
            $tokenParts = explode('.', $idToken);
            if (count($tokenParts) !== 3) {
                Log::error('Invalid Firebase token format');
                return null;
            }

            // Add padding if needed for base64 decode
            $payloadEncoded = $tokenParts[1];
            $payloadEncoded .= str_repeat('=', (4 - strlen($payloadEncoded) % 4) % 4);
            
            $payload = json_decode(base64_decode($payloadEncoded), true);
            
            if (!$payload || !isset($payload['sub'])) {
                Log::error('Invalid Firebase token payload', ['payload' => $payload]);
                return null;
            }

            // Validate the token is for our project
            if (!isset($payload['aud']) || $payload['aud'] !== $this->projectId) {
                Log::error('Firebase token audience mismatch', ['expected' => $this->projectId, 'actual' => $payload['aud'] ?? 'none']);
                return null;
            }

            return [
                'uid' => $payload['sub'],
                'email' => $payload['email'] ?? null,
                'name' => $payload['name'] ?? $payload['email'] ?? 'Firebase User',
                'picture' => $payload['picture'] ?? null,
                'email_verified' => $payload['email_verified'] ?? false,
            ];

        } catch (Exception $e) {
            Log::error('Firebase token verification failed: ' . $e->getMessage(), ['token_length' => strlen($idToken)]);
            return null;
        }
    }

    /**
     * Find or create a user based on Firebase user data.
     *
     * @param array $firebaseUser
     * @return User|null
     */
    public function findOrCreateUser(array $firebaseUser): ?User
    {
        try {
            Log::info('Finding or creating Firebase user', ['uid' => $firebaseUser['uid'], 'email' => $firebaseUser['email']]);
            
            // Check if user exists with Firebase UID
            $user = User::where('firebase_uid', $firebaseUser['uid'])->first();

            if ($user) {
                Log::info('Found existing user with Firebase UID', ['user_id' => $user->id]);
                
                // Update existing user info
                $user->update([
                    'name' => $firebaseUser['name'] ?? $user->name,
                    'email' => $firebaseUser['email'] ?? $user->email,
                    'avatar_url' => $firebaseUser['picture'] ?? $user->avatar_url,
                    'last_login_at' => now(),
                ]);

                return $user;
            }

            // Check if user exists with same email
            if ($firebaseUser['email']) {
                $existingUser = User::where('email', $firebaseUser['email'])->first();
                
                if ($existingUser) {
                    Log::info('Found existing user with email, linking Firebase UID', ['user_id' => $existingUser->id]);
                    
                    // Link Firebase UID to existing user
                    $existingUser->update([
                        'firebase_uid' => $firebaseUser['uid'],
                        'auth_provider' => 'firebase',
                        'avatar_url' => $firebaseUser['picture'] ?? $existingUser->avatar_url,
                        'last_login_at' => now(),
                    ]);

                    return $existingUser;
                }
            }

            // Create new user
            Log::info('Creating new Firebase user');
            
            $userData = [
                'name' => $firebaseUser['name'] ?? 'Firebase User',
                'email' => $firebaseUser['email'],
                'firebase_uid' => $firebaseUser['uid'],
                'avatar_url' => $firebaseUser['picture'],
                'auth_provider' => 'firebase',
                'email_verified_at' => $firebaseUser['email_verified'] ? now() : null,
                'password' => bcrypt(\Illuminate\Support\Str::random(32)),
                'last_login_at' => now(),
            ];
            
            $newUser = User::create($userData);
            Log::info('Created new user', ['user_id' => $newUser->id]);

            // Create default subscription for new user
            try {
                $subscription = $newUser->subscription()->create([
                    'firebase_uid' => $newUser->firebase_uid,
                    'plan_type' => 'basic',
                    'plan_name' => 'Basic Plan',
                    'max_audio_length_seconds' => 100,
                    'status' => 'active',
                    'current_period_start' => now(),
                    'current_period_end' => now()->addMonth(),
                ]);
                Log::info('Created default subscription', ['subscription_id' => $subscription->id]);
            } catch (Exception $subError) {
                Log::error('Failed to create subscription, continuing anyway: ' . $subError->getMessage());
                // Continue without subscription
            }

            return $newUser;

        } catch (Exception $e) {
            Log::error('Failed to find or create Firebase user: ' . $e->getMessage(), [
                'firebase_user' => $firebaseUser,
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Refresh a Firebase user's access token.
     *
     * @param string $refreshToken
     * @return array|null
     */
    public function refreshToken(string $refreshToken): ?array
    {
        try {
            $response = Http::post('https://securetoken.googleapis.com/v1/token?key=' . $this->apiKey, [
                'grant_type' => 'refresh_token',
                'refresh_token' => $refreshToken,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Firebase token refresh failed: ' . $response->body());
            return null;

        } catch (Exception $e) {
            Log::error('Firebase token refresh error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Sign out a user from Firebase.
     *
     * @param string $idToken
     * @return bool
     */
    public function signOut(string $idToken): bool
    {
        try {
            // Firebase doesn't have a server-side sign out endpoint
            // The client should handle token revocation
            Log::info('Firebase user signed out');
            return true;

        } catch (Exception $e) {
            Log::error('Firebase sign out error: ' . $e->getMessage());
            return false;
        }
    }
}
