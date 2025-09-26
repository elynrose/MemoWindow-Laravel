<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

/**
 * Class SocialAuthController
 *
 * Handles social authentication via Google OAuth.
 * Integrates with Laravel Socialite to provide seamless
 * Google sign-in functionality for MemoWindow users.
 *
 * @package App\Http\Controllers\Auth
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 */
class SocialAuthController extends Controller
{
    /**
     * Redirect to Google for authentication.
     *
     * @return RedirectResponse
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    /**
     * Handle Google authentication callback.
     *
     * @return RedirectResponse
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Check if user already exists with this Google ID
            $existingUser = User::where('google_id', $googleUser->getId())->first();

            if ($existingUser) {
                // Update user information
                $existingUser->update([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'avatar_url' => $googleUser->getAvatar(),
                    'last_login_at' => now(),
                ]);

                Auth::login($existingUser, true);
                return redirect()->intended(route('dashboard'));
            }

            // Check if user exists with same email but different auth provider
            $existingEmailUser = User::where('email', $googleUser->getEmail())->first();

            if ($existingEmailUser) {
                // Link Google account to existing user
                $existingEmailUser->update([
                    'google_id' => $googleUser->getId(),
                    'avatar_url' => $googleUser->getAvatar(),
                    'auth_provider' => 'google',
                    'last_login_at' => now(),
                ]);

                Auth::login($existingEmailUser, true);
                return redirect()->intended(route('dashboard'));
            }

            // Create new user
            $newUser = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar_url' => $googleUser->getAvatar(),
                'auth_provider' => 'google',
                'password' => Hash::make(Str::random(32)), // Random password for security
                'email_verified_at' => now(), // Google accounts are pre-verified
                'last_login_at' => now(),
            ]);

            // Create default subscription for new user
            if (!$newUser->firebase_uid) {
                $newUser->update(['firebase_uid' => 'google_' . $newUser->id]); // Temporary UID for Google users
            }
            
            $newUser->subscription()->create([
                'firebase_uid' => $newUser->firebase_uid,
                'plan_type' => 'basic',
                'plan_name' => 'Basic Plan',
                'max_audio_length_seconds' => 100,
                'status' => 'active',
            ]);

            Auth::login($newUser, true);
            return redirect()->intended(route('dashboard'));

        } catch (Exception $e) {
            \Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect()->route('login')
                ->withErrors(['email' => 'Unable to login with Google. Please try again.']);
        }
    }

    /**
     * Handle logout and revoke social tokens if needed.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}
