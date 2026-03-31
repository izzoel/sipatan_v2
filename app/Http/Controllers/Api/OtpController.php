<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PhoneOtp;
use App\Models\User;
use App\Services\WahaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

/**
 * OtpController
 *
 * Handles OTP (One-Time Password) operations for phone verification via WhatsApp (WAHA).
 * Supports both dynamic OTP (sent via WAHA when online) and static OTP (fallback when offline).
 */
class OtpController extends Controller
{
    /**
     * WAHA service instance
     *
     * @var WahaService
     */
    protected WahaService $wahaService;

    /**
     * Constructor
     */
    public function __construct(WahaService $wahaService)
    {
        $this->wahaService = $wahaService;
    }

    /**
     * Send OTP to phone number via WhatsApp.
     *
     * Request example:
     * POST /api/otp/send
     * Headers: Authorization: Bearer {token}
     * {
     *   "mode": "auto"  // optional: auto|dynamic|static
     * }
     *
     * Response example (success):
     * {
     *   "success": true,
     *   "message": "OTP sent successfully",
     *   "used_static": false,
     *   "expires_at": "2025-11-04 09:12:00"
     * }
     *
     * Response example (WAHA offline, using static):
     * {
     *   "success": true,
     *   "message": "OTP sent using static fallback",
     *   "used_static": true,
     *   "expires_at": "2025-11-04 09:12:00"
     * }
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function sendOtp(Request $request): JsonResponse
    {
        // Get authenticated user
        $user = auth()->user();

        if (!$user || !$user->phone) {
            return response()->json([
                'success' => false,
                'message' => 'User phone number not found. Please update your profile with a valid phone number.',
            ], 400);
        }

        // Validate request
        $validator = Validator::make($request->all(), [
            'mode' => 'nullable|string|in:auto,dynamic,static',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Use phone from authenticated user
        $phone = $user->phone;
        $mode = $request->input('mode', 'auto');

        // Remove + prefix if present
        $phone = ltrim($phone, '+');

        // Check daily rate limit
        $dailyLimitKey = "otp_daily_limit_{$phone}";
        $dailyCount = Cache::get($dailyLimitKey, 0);
        $dailyLimit = config('services.otp.daily_limit', 5);

        if ($dailyCount >= $dailyLimit) {
            return response()->json([
                'success' => false,
                'message' => 'Daily OTP limit reached. Please try again tomorrow.',
                'daily_limit' => $dailyLimit,
            ], 429);
        }

        // Get or create phone OTP record
        $phoneOtp = PhoneOtp::firstOrCreate(
            ['phone' => $phone],
            [
                'use_static_when_offline' => true,
                'static_otp' => config('services.otp.static_default'),
            ]
        );

        // Determine if we should use static OTP
        $useStatic = $mode === 'static';
        $wahaOnline = false;

        // Check WAHA status if not forcing static mode
        if ($mode !== 'static') {
            $wahaOnline = $this->wahaService->isOnline();

            // Use static if WAHA is offline and fallback is enabled
            if (!$wahaOnline && $phoneOtp->use_static_when_offline) {
                $useStatic = true;
            }
        }

        $otp = null;
        $usedStatic = false;
        $expiresAt = now()->addMinutes(config('services.otp.expire_minutes', 5));

        try {
            if ($useStatic) {
                // Use static OTP
                $otp = $phoneOtp->static_otp ?? config('services.otp.static_default');
                $usedStatic = true;

                Log::info('Using static OTP for phone verification', [
                    'user_id' => $user->id,
                    'phone' => $phone,
                    'reason' => !$wahaOnline ? 'WAHA offline' : 'Mode static',
                ]);

                $message = 'OTP sent using static fallback (WAHA offline)';
            } else {
                // Generate dynamic OTP
                $otp = $this->generateOtp();

                // Send via WAHA
                $wahaResponse = $this->wahaService->sendText(
                    $phone,
                    "Kode OTP BPBD SIPATAN: *{$otp}*\n\nGunakan kode ini untuk verifikasi nomor telepon Anda. Kode berlaku selama " . config('services.otp.expire_minutes', 5) . " menit.\n\nJangan bagikan kode ini kepada siapa pun."
                );

                Log::info('Dynamic OTP sent via WAHA', [
                    'user_id' => $user->id,
                    'phone' => $phone,
                    // DO NOT log OTP in production
                ]);

                $message = 'OTP sent successfully via WhatsApp';
            }

            // Store OTP in cache (primary storage for security)
            $cacheKey = "otp_{$phone}";
            $cacheData = [
                'otp' => $otp,
                'is_static' => $usedStatic,
            ];
            Cache::put($cacheKey, $cacheData, now()->addMinutes(config('services.otp.expire_minutes', 5)));

            // Update phone OTP metadata
            $phoneOtp->update([
                'expires_at' => $expiresAt,
                'last_sent_at' => now(),
            ]);
            $phoneOtp->incrementSendCount();

            // Increment daily counter
            Cache::put($dailyLimitKey, $dailyCount + 1, now()->endOfDay());

            // Reset attempt counter
            Cache::forget("otp_attempts_{$phone}");

            $response = [
                'success' => true,
                'message' => $message,
                'used_static' => $usedStatic,
                'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
                'waha_online' => $wahaOnline,
            ];

            // Return OTP in response if static mode AND show_otp_in_response is enabled
            // This can be enabled in production for emergency situations
            if ($usedStatic && (config('app.debug') || config('services.otp.show_otp_in_response'))) {
                $response['otp'] = $otp;

                if (config('app.debug')) {
                    $response['note'] = 'OTP shown because app is in debug mode.';
                } else {
                    $response['note'] = 'Emergency mode: OTP shown because WAHA is offline. Please contact support team.';

                    // Log untuk monitoring (emergency mode di production)
                    Log::warning('Static OTP shown in production response (emergency mode)', [
                        'phone' => $phone,
                        'reason' => 'WAHA offline',
                    ]);
                }
            }

            return response()->json($response, 200);
        } catch (Exception $e) {
            Log::error('Failed to send OTP', [
                'user_id' => $user->id,
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            // Fallback to static OTP if WAHA fails
            if (!$usedStatic && $phoneOtp->use_static_when_offline) {
                $otp = $phoneOtp->static_otp ?? config('services.otp.static_default');

                // Store in cache with static flag
                $cacheKey = "otp_{$phone}";
                $cacheData = [
                    'otp' => $otp,
                    'is_static' => true,
                ];
                Cache::put($cacheKey, $cacheData, now()->addMinutes(config('services.otp.expire_minutes', 5)));

                // Update metadata
                $phoneOtp->update([
                    'expires_at' => $expiresAt,
                    'last_sent_at' => now(),
                ]);
                $phoneOtp->incrementSendCount();

                // Increment daily counter
                Cache::put($dailyLimitKey, $dailyCount + 1, now()->endOfDay());

                $fallbackResponse = [
                    'success' => true,
                    'message' => 'OTP sent using static fallback (WAHA error)',
                    'used_static' => true,
                    'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
                    'waha_online' => false,
                ];

                // Return OTP in response if enabled
                if (config('app.debug') || config('services.otp.show_otp_in_response')) {
                    $fallbackResponse['otp'] = $otp;

                    if (config('app.debug')) {
                        $fallbackResponse['note'] = 'OTP shown because app is in debug mode.';
                    } else {
                        $fallbackResponse['note'] = 'Emergency mode: OTP shown because WAHA is offline. Please contact support team.';

                        // Log untuk monitoring
                        Log::warning('Static OTP shown in production response (emergency fallback)', [
                            'user_id' => $user->id,
                            'phone' => $phone,
                            'reason' => 'WAHA exception',
                            'error' => $e->getMessage(),
                        ]);
                    }
                }

                return response()->json($fallbackResponse, 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP',
                'error' => 'Service temporarily unavailable',
            ], 500);
        }
    }

    /**
     * Verify OTP for phone number.
     *
     * Request example:
     * POST /api/otp/verify
     * Headers: Authorization: Bearer {token}
     * {
     *   "otp": "1234"
     * }
     *
     * Response example (success):
     * {
     *   "success": true,
     *   "message": "Phone verified successfully",
     *   "verified": true
     * }
     *
     * Response example (failure):
     * {
     *   "success": false,
     *   "message": "Invalid or expired OTP",
     *   "verified": false
     * }
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        // Get authenticated user
        $user = auth()->user();

        if (!$user || !$user->phone) {
            return response()->json([
                'success' => false,
                'message' => 'User phone number not found.',
            ], 400);
        }

        // Validate request
        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Use phone from authenticated user
        $phone = ltrim($user->phone, '+');
        $inputOtp = $request->input('otp');

        // Check attempt limit (prevent brute force)
        $attemptKey = "otp_attempts_{$phone}";
        $attempts = Cache::get($attemptKey, 0);
        $maxAttempts = config('services.otp.max_attempts', 5);

        if ($attempts >= $maxAttempts) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum verification attempts exceeded. Please request a new OTP.',
                'verified' => false,
            ], 429);
        }

        // Increment attempt counter
        Cache::put($attemptKey, $attempts + 1, now()->addHour());

        // Get phone OTP record
        $phoneOtp = PhoneOtp::where('phone', $phone)->first();

        if (!$phoneOtp) {
            return response()->json([
                'success' => false,
                'message' => 'No OTP request found for this phone number',
                'verified' => false,
            ], 404);
        }

        // Check cache first (primary storage)
        $cacheKey = "otp_{$phone}";
        $cachedData = Cache::get($cacheKey);

        $isValid = false;
        $usedStatic = false;

        // Handle both old format (string) and new format (array)
        if ($cachedData) {
            if (is_array($cachedData)) {
                // New format: array with 'otp' and 'is_static'
                if ($cachedData['otp'] === $inputOtp) {
                    $isValid = true;
                    $usedStatic = $cachedData['is_static'] ?? false;
                }
            } else {
                // Old format: direct string (backward compatibility)
                if ($cachedData === $inputOtp) {
                    $isValid = true;
                    // Check if it matches static OTP to determine used_static
                    $usedStatic = ($phoneOtp->static_otp === $inputOtp);
                }
            }
        }

        // Fallback: check static OTP directly
        if (!$isValid && $phoneOtp->use_static_when_offline && $phoneOtp->static_otp === $inputOtp) {
            $isValid = true;
            $usedStatic = true;
        }

        // Fallback: check DB OTP (legacy)
        if (!$isValid && $phoneOtp->otp === $inputOtp && $phoneOtp->expires_at && !$phoneOtp->isExpired()) {
            $isValid = true;
            $usedStatic = false;
        }

        if ($isValid) {
            // OTP is valid - mark as verified
            $phoneOtp->update([
                'verified' => true,
                'otp' => null, // Clear OTP after verification
            ]);

            // Clear cache
            Cache::forget($cacheKey);
            Cache::forget($attemptKey);

            // Update authenticated user's phone_verified_at
            // Always update to reflect the latest verification time
            $user->update(['phone_verified_at' => now()]);

            Log::info('Phone verified successfully', [
                'user_id' => $user->id,
                'phone' => $phone,
                'used_static' => $usedStatic,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Phone verified successfully',
                'verified' => true,
                'used_static' => $usedStatic,
            ], 200);
        }

        // Invalid OTP
        Log::warning('Invalid OTP attempt', [
            'user_id' => $user->id,
            'phone' => $phone,
            'attempts' => $attempts + 1,
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired OTP',
            'verified' => false,
            'attempts_remaining' => max(0, $maxAttempts - ($attempts + 1)),
        ], 400);
    }

    /**
     * Set static OTP for a phone number (Admin only).
     *
     * Request example:
     * POST /api/otp/set-static
     * {
     *   "phone": "628123456789",
     *   "static_otp": "9876",
     *   "use_static_when_offline": true
     * }
     *
     * Response example:
     * {
     *   "success": true,
     *   "message": "Static OTP configured successfully"
     * }
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function setStaticOtp(Request $request): JsonResponse
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|regex:/^[0-9]{10,15}$/',
            'static_otp' => 'required|string|size:4',
            'use_static_when_offline' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $phone = ltrim($request->input('phone'), '+');
        $staticOtp = $request->input('static_otp');
        $useStaticWhenOffline = $request->input('use_static_when_offline');

        // Get or create phone OTP record
        $phoneOtp = PhoneOtp::updateOrCreate(
            ['phone' => $phone],
            [
                'static_otp' => $staticOtp,
                'use_static_when_offline' => $useStaticWhenOffline,
            ]
        );

        Log::info('Static OTP configured', [
            'phone' => $phone,
            'use_static_when_offline' => $useStaticWhenOffline,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Static OTP configured successfully',
            'data' => [
                'phone' => $phone,
                'use_static_when_offline' => $useStaticWhenOffline,
            ],
        ], 200);
    }

    /**
     * Check WAHA service status and WhatsApp session status.
     *
     * This endpoint checks:
     * 1. Whether WAHA service is online and reachable
     * 2. Whether WhatsApp session exists and its current status
     * 3. Whether the session is ready to send/receive messages
     *
     * Request example:
     * GET /api/otp/check-waha-status
     * Headers: Authorization: Bearer {token} (optional, can be public)
     *
     * Response example (WAHA online and session working):
     * {
     *   "success": true,
     *   "data": {
     *     "waha_online": true,
     *     "session_exists": true,
     *     "session_status": "WORKING",
     *     "session_ready": true,
     *     "message": "WAHA is ready to send messages",
     *     "whatsapp_number": "628123456789@c.us",
     *     "whatsapp_name": "Admin BPBD"
     *   }
     * }
     *
     * Response example (WAHA offline):
     * {
     *   "success": true,
     *   "data": {
     *     "waha_online": false,
     *     "session_exists": false,
     *     "session_status": null,
     *     "session_ready": false,
     *     "message": "WAHA service is not reachable"
     *   }
     * }
     *
     * Response example (Session stopped/logout):
     * {
     *   "success": true,
     *   "data": {
     *     "waha_online": true,
     *     "session_exists": true,
     *     "session_status": "STOPPED",
     *     "session_ready": false,
     *     "message": "WhatsApp session is stopped. Please start the session."
     *   }
     * }
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function checkWahaStatus(Request $request): JsonResponse
    {
        try {
            $status = $this->wahaService->getWahaStatus();

            return response()->json([
                'success' => true,
                'data' => $status,
            ], 200);
        } catch (Exception $e) {
            Log::error('Failed to check WAHA status', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to check WAHA status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check if a phone number is registered on WhatsApp.
     *
     * This endpoint now includes WAHA status information to help
     * Flutter app decide whether to use dynamic or static OTP.
     *
     * Request example:
     * GET /api/otp/check-number
     * Headers: Authorization: Bearer {token}
     *
     * Response example (success):
     * {
     *   "success": true,
     *   "waha_status": {
     *     "waha_online": true,
     *     "session_ready": true,
     *     "session_status": "WORKING"
     *   },
     *   "data": {
     *     "numberExists": true,
     *     "chatId": "628123456789@c.us"
     *   }
     * }
     *
     * Response example (WAHA offline):
     * {
     *   "success": false,
     *   "waha_status": {
     *     "waha_online": false,
     *     "session_ready": false,
     *     "session_status": null,
     *     "message": "WAHA service is not reachable"
     *   },
     *   "message": "WAHA service is not available. Please use static OTP.",
     *   "suggestion": "use_static_otp"
     * }
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function checkNumber(Request $request): JsonResponse
    {
        // Get authenticated user
        $user = auth()->user();

        if (!$user || !$user->phone) {
            return response()->json([
                'success' => false,
                'message' => 'User phone number not found.',
            ], 400);
        }

        // Use phone from authenticated user
        $phone = ltrim($user->phone, '+');

        try {
            // First, check WAHA status
            $wahaStatus = $this->wahaService->getWahaStatus();

            // If WAHA is not ready, return early with status info
            if (!$wahaStatus['waha_online'] || !$wahaStatus['session_ready']) {
                return response()->json([
                    'success' => false,
                    'waha_status' => $wahaStatus,
                    'message' => 'WAHA service is not available. Please use static OTP.',
                    'suggestion' => 'use_static_otp',
                ], 200); // Return 200 because it's expected behavior, not server error
            }

            // WAHA is ready, proceed to check number
            $result = $this->wahaService->checkNumber($phone);

            return response()->json([
                'success' => true,
                'waha_status' => [
                    'waha_online' => $wahaStatus['waha_online'],
                    'session_ready' => $wahaStatus['session_ready'],
                    'session_status' => $wahaStatus['session_status'],
                ],
                'data' => $result['data'] ?? [],
            ], 200);
        } catch (Exception $e) {
            Log::error('Failed to check WhatsApp number', [
                'user_id' => $user->id,
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            // Get WAHA status for error response
            $wahaStatus = $this->wahaService->getWahaStatus();

            return response()->json([
                'success' => false,
                'waha_status' => $wahaStatus,
                'message' => 'Failed to check phone number',
                'error' => 'Service temporarily unavailable',
                'suggestion' => !$wahaStatus['session_ready'] ? 'use_static_otp' : 'retry',
            ], 500);
        }
    }

    /**
     * Get current OTP for a phone number (Admin/Support only).
     *
     * This endpoint is for emergency support situations where admin needs to
     * help user verify their phone number when they didn't receive OTP.
     *
     * Request example:
     * GET /api/otp/get-otp?phone=628123456789
     *
     * Headers:
     * Authorization: Bearer {admin_token}
     *
     * Response example:
     * {
     *   "success": true,
     *   "data": {
     *     "phone": "628123456789",
     *     "otp": "1234",
     *     "expires_at": "2025-11-04 19:15:00",
     *     "source": "cache"
     *   }
     * }
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getOtp(Request $request): JsonResponse
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|regex:/^[0-9]{10,15}$/',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $phone = ltrim($request->input('phone'), '+');

        // Get OTP from cache
        $cacheKey = "otp_{$phone}";
        $cachedData = Cache::get($cacheKey);

        if ($cachedData) {
            // Get phone OTP record for metadata
            $phoneOtp = PhoneOtp::where('phone', $phone)->first();

            // Handle both old format (string) and new format (array)
            $otpValue = is_array($cachedData) ? $cachedData['otp'] : $cachedData;
            $isStatic = is_array($cachedData) ? ($cachedData['is_static'] ?? false) : false;

            Log::info('OTP retrieved by admin/support', [
                'phone' => $phone,
                'admin_user' => auth()->user()->email ?? 'unknown',
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'phone' => $phone,
                    'otp' => $otpValue,
                    'expires_at' => $phoneOtp ? $phoneOtp->expires_at->format('Y-m-d H:i:s') : null,
                    'source' => 'cache',
                    'is_static' => $isStatic,
                ],
            ], 200);
        }

        // If not in cache, check if static OTP is available
        $phoneOtp = PhoneOtp::where('phone', $phone)->first();

        if ($phoneOtp && $phoneOtp->use_static_when_offline && $phoneOtp->static_otp) {
            Log::info('Static OTP retrieved by admin/support', [
                'phone' => $phone,
                'admin_user' => auth()->user()->email ?? 'unknown',
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'phone' => $phone,
                    'otp' => $phoneOtp->static_otp,
                    'expires_at' => null,
                    'source' => 'static',
                    'note' => 'This is a static OTP configured for this number',
                ],
            ], 200);
        }

        // No OTP found
        return response()->json([
            'success' => false,
            'message' => 'No active OTP found for this phone number',
            'suggestion' => 'Ask user to request a new OTP first',
        ], 404);
    }

    /**
     * Generate random 4-digit OTP.
     *
     * @return string
     */
    protected function generateOtp(): string
    {
        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }
}
