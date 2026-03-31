<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * WahaService
 *
 * Service class for interacting with WAHA (WhatsApp HTTP API).
 * Documentation: https://waha.devlike.pro/docs/overview/quick-start/
 *
 * All requests to WAHA must include X-Api-Key header for authentication.
 */
class WahaService
{
    /**
     * WAHA API base URL
     *
     * @var string
     */
    protected string $baseUrl;

    /**
     * WAHA API key
     *
     * @var string|null
     */
    protected ?string $apiKey;

    /**
     * WAHA session name
     *
     * @var string
     */
    protected string $session;

    /**
     * Request timeout in seconds
     *
     * @var int
     */
    protected int $timeout;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->baseUrl = config('services.waha.url');
        $this->apiKey = config('services.waha.api_key');
        $this->session = config('services.waha.session');
        $this->timeout = 10; // 10 seconds timeout
    }

    /**
     * Check if WAHA is online and accessible.
     *
     * Attempts to call WAHA API to determine if service is available.
     *
     * @return bool True if WAHA is online, false otherwise
     */
    public function isOnline(): bool
    {
        try {
            // Try to call a simple endpoint to check if WAHA is online
            $response = Http::timeout($this->timeout)
                ->withHeaders($this->getHeaders())
                ->get($this->baseUrl . '/api/sessions');

            // If we get a successful response (2xx), WAHA is online
            return $response->successful();
        } catch (Exception $e) {
            // Log error but don't expose details
            Log::warning('WAHA health check failed', [
                'error' => $e->getMessage(),
                'url' => $this->baseUrl,
            ]);

            return false;
        }
    }

    /**
     * Send WhatsApp text message via WAHA.
     *
     * Example request:
     * {
     *   "chatId": "628123456789@c.us",
     *   "text": "Kode OTP Anda: 1234",
     *   "session": "default"
     * }
     *
     * Example response (success):
     * {
     *   "id": "message_id_here",
     *   "timestamp": 1234567890
     * }
     *
     * @param string $phone Phone number in E.164 format without + (e.g., 628123456789)
     * @param string $message Message text to send
     * @return array Response from WAHA API
     * @throws Exception If sending fails
     */
    public function sendText(string $phone, string $message): array
    {
        try {
            // Normalize phone number to E.164 format
            $phone = $this->normalizePhoneNumber($phone);

            // Format phone number to WhatsApp chat ID format
            $chatId = $this->formatChatId($phone);

            $payload = [
                'chatId' => $chatId,
                'text' => $message,
                'session' => $this->session,
            ];

            Log::info('Sending WhatsApp message via WAHA', [
                'phone' => $phone,
                'chatId' => $chatId,
                // DO NOT log message content in production to avoid logging OTP
            ]);

            $response = Http::timeout($this->timeout)
                ->withHeaders($this->getHeaders())
                ->post($this->baseUrl . '/api/sendText', $payload);

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully via WAHA', [
                    'phone' => $phone,
                    'response' => $response->json(),
                ]);

                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status' => $response->status(),
                ];
            }

            // Log error without exposing sensitive data
            Log::error('WAHA sendText failed', [
                'phone' => $phone,
                'status' => $response->status(),
                'error' => $response->body(),
            ]);

            throw new Exception('Failed to send WhatsApp message: ' . $response->body());
        } catch (Exception $e) {
            Log::error('WAHA sendText exception', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Check if a phone number is registered on WhatsApp.
     *
     * Example request: GET /api/contacts/check-exists?phone=628123456789&session=default
     *
     * Example response:
     * {
     *   "numberExists": true,
     *   "chatId": "628123456789@c.us"
     * }
     *
     * @param string $phone Phone number in E.164 format without + (e.g., 628123456789)
     * @return array Response from WAHA API
     * @throws Exception If check fails
     */
    public function checkNumber(string $phone): array
    {
        try {
            // Normalize phone number to E.164 format
            $phone = $this->normalizePhoneNumber($phone);

            Log::info('Checking WhatsApp number via WAHA', [
                'phone' => $phone,
            ]);

            // WAHA API endpoint: GET /api/contacts/check-exists
            $response = Http::timeout($this->timeout)
                ->withHeaders($this->getHeaders())
                ->get($this->baseUrl . '/api/contacts/check-exists', [
                    'phone' => $phone,
                    'session' => $this->session,
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status' => $response->status(),
                ];
            }

            Log::error('WAHA checkNumber failed', [
                'phone' => $phone,
                'status' => $response->status(),
                'error' => $response->body(),
            ]);

            throw new Exception('Failed to check WhatsApp number: ' . $response->body());
        } catch (Exception $e) {
            Log::error('WAHA checkNumber exception', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Get headers for WAHA API requests.
     *
     * All WAHA requests require X-Api-Key header for authentication.
     *
     * @return array Headers array
     */
    protected function getHeaders(): array
    {
        return [
            'X-Api-Key' => $this->apiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    /**
     * Format phone number to WhatsApp chat ID format.
     *
     * Converts E.164 phone number (e.g., 628123456789) to
     * WhatsApp chat ID format (e.g., 628123456789@c.us).
     *
     * @param string $phone Phone number in E.164 format without +
     * @return string Formatted chat ID
     */
    protected function formatChatId(string $phone): string
    {
        // Remove + if present
        $phone = ltrim($phone, '+');

        // WhatsApp chat ID format for individual users
        return $phone . '@c.us';
    }

    /**
     * Get session information from WAHA.
     *
     * @return array|null Session data or null if failed
     */
    public function getSession(): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders($this->getHeaders())
                ->get($this->baseUrl . '/api/sessions/' . $this->session);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (Exception $e) {
            Log::warning('Failed to get WAHA session info', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Get detailed WAHA status including service availability and session status.
     *
     * Returns comprehensive information about WAHA service and WhatsApp session:
     * - waha_online: Whether WAHA service is reachable
     * - session_exists: Whether the configured session exists
     * - session_status: WORKING, STOPPED, STARTING, SCAN_QR_CODE, FAILED, etc.
     * - ready: Whether session is ready to send/receive messages
     *
     * Possible session statuses:
     * - STOPPED: Session stopped, need to start
     * - STARTING: Session is starting
     * - SCAN_QR_CODE: Need to scan QR code
     * - WORKING: Session is working and ready
     * - FAILED: Session failed to start
     *
     * @return array Status information
     */
    public function getWahaStatus(): array
    {
        $status = [
            'waha_online' => false,
            'session_exists' => false,
            'session_status' => null,
            'session_ready' => false,
            'message' => null,
        ];

        try {
            // First, check if WAHA service is online
            $isOnline = $this->isOnline();

            if (!$isOnline) {
                $status['message'] = 'WAHA service is not reachable';
                return $status;
            }

            $status['waha_online'] = true;

            // Get session details
            $sessionData = $this->getSession();

            if (!$sessionData) {
                $status['message'] = 'Session does not exist or failed to retrieve';
                return $status;
            }

            $status['session_exists'] = true;

            // Extract session status
            // WAHA returns: { "name": "default", "status": "WORKING", ... }
            $sessionStatus = $sessionData['status'] ?? 'UNKNOWN';
            $status['session_status'] = $sessionStatus;

            // Determine if session is ready to use
            $status['session_ready'] = ($sessionStatus === 'WORKING');

            // Set appropriate message
            switch ($sessionStatus) {
                case 'WORKING':
                    $status['message'] = 'WAHA is ready to send messages';
                    break;
                case 'STOPPED':
                    $status['message'] = 'WhatsApp session is stopped. Please start the session.';
                    break;
                case 'STARTING':
                    $status['message'] = 'WhatsApp session is starting. Please wait.';
                    break;
                case 'SCAN_QR_CODE':
                    $status['message'] = 'Please scan QR code to authenticate WhatsApp.';
                    break;
                case 'FAILED':
                    $status['message'] = 'WhatsApp session failed to start.';
                    break;
                default:
                    $status['message'] = "WhatsApp session status: {$sessionStatus}";
            }

            // Include additional session info if available
            if (isset($sessionData['me'])) {
                $status['whatsapp_number'] = $sessionData['me']['id'] ?? null;
                $status['whatsapp_name'] = $sessionData['me']['pushName'] ?? null;
            }

            return $status;
        } catch (Exception $e) {
            Log::error('Failed to get WAHA status', [
                'error' => $e->getMessage(),
            ]);

            $status['message'] = 'Error checking WAHA status: ' . $e->getMessage();
            return $status;
        }
    }

    /**
     * Normalize phone number to E.164 format without + sign.
     *
     * Converts Indonesian phone numbers to international format:
     * - 08123456789 -> 628123456789
     * - +628123456789 -> 628123456789
     * - 628123456789 -> 628123456789 (already correct)
     *
     * @param string $phone Phone number to normalize
     * @return string Normalized phone number in E.164 format
     */
    protected function normalizePhoneNumber(string $phone): string
    {
        // Remove all spaces, dashes, and parentheses
        $phone = preg_replace('/[\s\-\(\)]/', '', $phone);

        // Remove + prefix if present
        $phone = ltrim($phone, '+');

        // If number starts with 0 (Indonesian local format), replace with 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
