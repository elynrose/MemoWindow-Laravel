<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            Log::warning('Unauthenticated admin access attempt', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl()
            ]);
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user has admin privileges
        if (!$user->is_admin) {
            Log::warning('Non-admin user attempted admin access', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'ip' => $request->ip(),
                'url' => $request->fullUrl()
            ]);
            abort(403, 'Access denied. Admin privileges required.');
        }

        // Check if user account is active
        if ($user->is_suspended ?? false) {
            Log::warning('Suspended admin user attempted access', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'ip' => $request->ip()
            ]);
            abort(403, 'Account suspended. Contact support.');
        }

        // Log admin access
        Log::info('Admin access granted', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'ip' => $request->ip(),
            'url' => $request->fullUrl(),
            'timestamp' => now()
        ]);

        return $next($request);
    }
}

