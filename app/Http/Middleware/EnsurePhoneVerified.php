<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsurePhoneVerified Middleware
 *
 * Ensures that the authenticated user has verified their phone number via OTP.
 * Returns 403 Forbidden if phone is not verified.
 *
 * Usage in routes:
 * Route::get('/protected', [Controller::class, 'method'])->middleware(['auth:sanctum', 'phone.verified']);
 */
class EnsurePhoneVerified
{
    /**
     * Handle an incoming request.
     *
     * Checks if the authenticated user's phone_verified_at is not null.
     * If null, returns 403 Forbidden response.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get authenticated user
        $user = $request->user();

        // Check if user is authenticated
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        // Check if user has verified phone
        if (!$user->phone_verified_at) {
            return response()->json([
                'success' => false,
                'message' => 'Phone verification required. Please verify your phone number first.',
                'phone_verified' => false,
            ], 403);
        }

        return $next($request);
    }
}
