<?php
/**
 * Test WAHA Connection Script
 *
 * Run this script to test if Laravel can connect to WAHA:
 * php test-waha-connection.php
 */

require __DIR__.'/vendor/autoload.php';

use Illuminate\Support\Facades\Http;

// Load environment
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$wahaUrl = env('WAHA_URL', 'http://localhost:3000');
$wahaApiKey = env('WAHA_API_KEY', '');
$wahaSession = env('WAHA_SESSION', 'default');

echo "===========================================\n";
echo "WAHA Connection Test\n";
echo "===========================================\n\n";

echo "Testing WAHA at: {$wahaUrl}\n";
echo "Session: {$wahaSession}\n\n";

// Test 1: Check WAHA health
echo "[1] Testing WAHA Health Endpoint...\n";
try {
    $response = file_get_contents("{$wahaUrl}/health", false, stream_context_create([
        'http' => [
            'timeout' => 5,
            'ignore_errors' => true
        ]
    ]));

    if ($response !== false) {
        echo "✅ WAHA is reachable!\n";
        echo "Response: {$response}\n\n";
    } else {
        echo "❌ WAHA is not reachable at {$wahaUrl}\n\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
}

// Test 2: Check session status
echo "[2] Testing WAHA Session Status...\n";
try {
    $ch = curl_init("{$wahaUrl}/api/sessions/{$wahaSession}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    if ($wahaApiKey) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-Api-Key: ' . $wahaApiKey
        ]);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        echo "✅ Session '{$wahaSession}' is active!\n";
        $data = json_decode($response, true);
        if ($data) {
            echo "Status: " . ($data['status'] ?? 'unknown') . "\n";
            if (isset($data['me'])) {
                echo "Connected WhatsApp: " . ($data['me']['number'] ?? 'N/A') . "\n";
            }
        }
        echo "\n";
    } else if ($httpCode === 404) {
        echo "⚠️  Session '{$wahaSession}' not found. Please create session first.\n\n";
    } else {
        echo "❌ Failed to get session status (HTTP {$httpCode})\n";
        echo "Response: {$response}\n\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
}

// Test 3: Check if Laravel can reach WAHA from its perspective
echo "[3] Testing from Laravel's Perspective...\n";
echo "Your Laravel server will try to connect to WAHA from its own network.\n";
echo "If Laravel runs at http://10.128.250.259:8000 and WAHA at http://localhost:3000,\n";
echo "Laravel will try to reach 'localhost' from its own machine (NOT from Flutter's machine).\n\n";

// Recommendations
echo "===========================================\n";
echo "Recommendations\n";
echo "===========================================\n\n";

echo "📱 Flutter App Configuration:\n";
echo "   baseUrl: 'http://10.128.250.259:8000/api'\n\n";

echo "🖥️  Laravel .env Configuration:\n";
echo "   If WAHA is on SAME machine as Laravel:\n";
echo "   WAHA_URL=http://localhost:3000 (or http://127.0.0.1:3000)\n\n";

echo "   If WAHA is on DIFFERENT machine:\n";
echo "   WAHA_URL=http://{WAHA_MACHINE_IP}:3000\n\n";

echo "   If WAHA is in Docker with host network:\n";
echo "   WAHA_URL=http://localhost:3000\n\n";

echo "   If WAHA is in Docker with bridge network:\n";
echo "   WAHA_URL=http://host.docker.internal:3000 (Windows/Mac)\n";
echo "   WAHA_URL=http://172.17.0.1:3000 (Linux)\n\n";

echo "===========================================\n";
echo "Test completed!\n";
echo "===========================================\n";
