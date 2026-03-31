<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * SmsService
 *
 * Service for sending SMS messages via SMS Gateway.
 * Can be used as fallback when WhatsApp (WAHA) is offline.
 *
 * Supported Gateways:
 * - Twilio
 * - Vonage (Nexmo)
 * - AWS SNS
 * - Indonesian SMS Gateways (Zenziva, WablasPro, dll)
 */
class SmsService
{
    /**
     * SMS Gateway provider
     * Options: twilio, vonage, zenziva, custom
     */
    protected string $provider;

    /**
     * Gateway configuration
     */
    protected array $config;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->provider = config('services.sms.provider', 'twilio');
        $this->config = config('services.sms');
    }

    /**
     * Send SMS message
     *
     * @param string $phone Phone number in E.164 format (e.g., 628123456789)
     * @param string $message Message to send
     * @return array Response
     * @throws Exception
     */
    public function sendSms(string $phone, string $message): array
    {
        try {
            switch ($this->provider) {
                case 'twilio':
                    return $this->sendViaTwilio($phone, $message);
                case 'vonage':
                    return $this->sendViaVonage($phone, $message);
                case 'zenziva':
                    return $this->sendViaZenziva($phone, $message);
                default:
                    throw new Exception("Unsupported SMS provider: {$this->provider}");
            }
        } catch (Exception $e) {
            Log::error('SMS send failed', [
                'provider' => $this->provider,
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Send SMS via Twilio
     *
     * @param string $phone
     * @param string $message
     * @return array
     * @throws Exception
     */
    protected function sendViaTwilio(string $phone, string $message): array
    {
        $accountSid = $this->config['twilio_account_sid'] ?? null;
        $authToken = $this->config['twilio_auth_token'] ?? null;
        $fromNumber = $this->config['twilio_from_number'] ?? null;

        if (!$accountSid || !$authToken || !$fromNumber) {
            throw new Exception('Twilio credentials not configured');
        }

        $response = Http::withBasicAuth($accountSid, $authToken)
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json", [
                'From' => $fromNumber,
                'To' => '+' . $phone,
                'Body' => $message,
            ]);

        if ($response->successful()) {
            return [
                'success' => true,
                'provider' => 'twilio',
                'data' => $response->json(),
            ];
        }

        throw new Exception('Twilio SMS failed: ' . $response->body());
    }

    /**
     * Send SMS via Vonage (Nexmo)
     *
     * @param string $phone
     * @param string $message
     * @return array
     * @throws Exception
     */
    protected function sendViaVonage(string $phone, string $message): array
    {
        $apiKey = $this->config['vonage_api_key'] ?? null;
        $apiSecret = $this->config['vonage_api_secret'] ?? null;
        $fromNumber = $this->config['vonage_from_number'] ?? 'BPBD';

        if (!$apiKey || !$apiSecret) {
            throw new Exception('Vonage credentials not configured');
        }

        $response = Http::post('https://rest.nexmo.com/sms/json', [
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
            'from' => $fromNumber,
            'to' => $phone,
            'text' => $message,
        ]);

        if ($response->successful()) {
            return [
                'success' => true,
                'provider' => 'vonage',
                'data' => $response->json(),
            ];
        }

        throw new Exception('Vonage SMS failed: ' . $response->body());
    }

    /**
     * Send SMS via Zenziva (Indonesian SMS Gateway)
     *
     * @param string $phone
     * @param string $message
     * @return array
     * @throws Exception
     */
    protected function sendViaZenziva(string $phone, string $message): array
    {
        $userKey = $this->config['zenziva_user_key'] ?? null;
        $passKey = $this->config['zenziva_pass_key'] ?? null;

        if (!$userKey || !$passKey) {
            throw new Exception('Zenziva credentials not configured');
        }

        $response = Http::post('https://console.zenziva.net/reguler/api/sendsms/', [
            'userkey' => $userKey,
            'passkey' => $passKey,
            'to' => $phone,
            'message' => $message,
        ]);

        if ($response->successful()) {
            return [
                'success' => true,
                'provider' => 'zenziva',
                'data' => $response->json(),
            ];
        }

        throw new Exception('Zenziva SMS failed: ' . $response->body());
    }

    /**
     * Check if SMS service is configured and available
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        try {
            switch ($this->provider) {
                case 'twilio':
                    return !empty($this->config['twilio_account_sid']) &&
                           !empty($this->config['twilio_auth_token']);
                case 'vonage':
                    return !empty($this->config['vonage_api_key']) &&
                           !empty($this->config['vonage_api_secret']);
                case 'zenziva':
                    return !empty($this->config['zenziva_user_key']) &&
                           !empty($this->config['zenziva_pass_key']);
                default:
                    return false;
            }
        } catch (Exception $e) {
            return false;
        }
    }
}
