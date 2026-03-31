# WAHA (WhatsApp HTTP API) - Setup & Integration Guide

## Table of Contents
- [Overview](#overview)
- [Prerequisites](#prerequisites)
- [WAHA Installation](#waha-installation)
- [Laravel Configuration](#laravel-configuration)
- [Database Setup](#database-setup)
- [Testing](#testing)
- [Integration with Auth](#integration-with-auth)
- [Flutter Integration](#flutter-integration)
- [Troubleshooting](#troubleshooting)
- [Security Best Practices](#security-best-practices)

---

## Overview

WAHA (WhatsApp HTTP API) is a self-hosted WhatsApp HTTP API service that allows sending WhatsApp messages programmatically. This project uses WAHA for phone number verification via OTP (One-Time Password).

**Key Features:**
- ✅ Dynamic OTP sent via WhatsApp when WAHA is online
- ✅ Static OTP fallback when WAHA is offline (configurable)
- ✅ Rate limiting (daily send limit, max verification attempts)
- ✅ Redis-based cache for OTP storage (secure)
- ✅ Phone verification tracking in database
- ✅ Middleware for protecting routes requiring verified phone

**Official Documentation:** https://waha.devlike.pro/docs/overview/quick-start/

---

## Prerequisites

Before starting, ensure you have:

1. **Docker** installed on your system
   - Download: https://www.docker.com/get-started

2. **WhatsApp Account** for WAHA
   - A phone number for WhatsApp (can be personal or dedicated)
   - WhatsApp must NOT be currently active on another device

3. **Laravel Requirements**
   - PHP 8.1 or higher
   - Composer
   - Redis (recommended for cache)

---

## WAHA Installation

### Step 1: Initialize WAHA

Run the following command to initialize WAHA and generate API key:

```bash
docker run -it -p 3000:3000 devlikeapro/waha init-waha
```

This will:
- Start WAHA on port 3000
- Generate a random API key
- Create `.waha/.env` file with configuration

### Step 2: Get API Key

After initialization, check the generated `.env` file:

```bash
cat .waha/.env
```

Look for the `WAHA_API_KEY` value. Example:
```
WAHA_API_KEY=waha_2024_abcd1234efgh5678ijkl
```

**Important:** Copy this API key - you'll need it for Laravel configuration.

### Step 3: Start WAHA Server

Start WAHA server with environment file:

```bash
docker run -d \
  --name waha \
  -p 3000:3000 \
  --env-file .waha/.env \
  -v $(pwd)/.waha:/app/.waha \
  devlikeapro/waha
```

For Windows (PowerShell):
```powershell
docker run -d `
  --name waha `
  -p 3000:3000 `
  --env-file .waha/.env `
  -v ${PWD}/.waha:/app/.waha `
  devlikeapro/waha
```

### Step 4: Connect WhatsApp

1. Open WAHA dashboard in browser:
   ```
   http://localhost:3000
   ```

2. Enter your API key to access dashboard

3. Create a new session (default: `default`)

4. Scan QR code with WhatsApp on your phone:
   - Open WhatsApp → Settings → Linked Devices → Link a Device
   - Scan the QR code shown on WAHA dashboard

5. Wait for connection status to show "WORKING" (green)

### Step 5: Verify WAHA is Working

Test WAHA API:

```bash
curl -X GET http://localhost:3000/api/sessions \
  -H "X-Api-Key: your-waha-api-key-here"
```

Expected response:
```json
[
  {
    "name": "default",
    "status": "WORKING"
  }
]
```

---

## Laravel Configuration

### Step 1: Update .env File

Add WAHA configuration to your `.env` file:

```env
# WAHA (WhatsApp HTTP API) Configuration
WAHA_URL=http://localhost:3000
WAHA_API_KEY=waha_2024_abcd1234efgh5678ijkl  # Replace with your key
WAHA_SESSION=default

# OTP Configuration
OTP_EXPIRE_MINUTES=5
OTP_DAILY_LIMIT=5
OTP_MAX_ATTEMPTS=5
STATIC_OTP_DEFAULT=9876

# Cache Configuration (Redis recommended)
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

**Important Notes:**
- Replace `WAHA_API_KEY` with the key from Step 2 of WAHA Installation
- If deploying to production, use HTTPS URL for `WAHA_URL`
- Change `STATIC_OTP_DEFAULT` to a secure value in production

### Step 2: Install Redis (Optional but Recommended)

**Why Redis?**
- Secure OTP storage with automatic expiration
- Better performance for rate limiting
- Prevents OTP from being stored in database logs

**Installation:**

**Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install redis-server
sudo systemctl start redis
sudo systemctl enable redis
```

**macOS:**
```bash
brew install redis
brew services start redis
```

**Windows:**
Use Docker:
```bash
docker run -d --name redis -p 6379:6379 redis:alpine
```

**Configure Laravel to use Redis:**
```env
CACHE_STORE=redis
```

### Step 3: Install PHP Redis Extension

```bash
# Ubuntu/Debian
sudo apt install php-redis

# macOS
pecl install redis

# Or use predis package (no extension needed)
composer require predis/predis
```

---

## Database Setup

### Step 1: Run Migrations

```bash
php artisan migrate
```

This will create:
1. `phone_otps` table - For OTP metadata and static OTP storage
2. Add `phone_verified_at` column to `users` table - For tracking verification status

### Step 2: Verify Tables

Check if tables were created:

```bash
php artisan tinker
```

```php
// Check phone_otps table
Schema::hasTable('phone_otps'); // Should return true

// Check users table has phone_verified_at
Schema::hasColumn('users', 'phone_verified_at'); // Should return true
```

---

## Testing

### Using Postman

1. **Import Collection**
   - Import `postman/WAHA_OTP_API.postman_collection.json`
   - Set environment variable `base_url` to your API URL (e.g., `http://localhost:8000/api`)

2. **Test Scenarios**

   **Scenario 1: Send OTP (WAHA Online)**
   ```
   POST /api/otp/send
   {
     "phone": "628123456789",
     "mode": "auto"
   }
   ```
   Expected: OTP sent via WhatsApp, `used_static: false`

   **Scenario 2: Verify OTP**
   ```
   POST /api/otp/verify
   {
     "phone": "628123456789",
     "otp": "1234"
   }
   ```
   Expected: `verified: true` if OTP is correct

   **Scenario 3: WAHA Offline Fallback**
   - Stop WAHA: `docker stop waha`
   - Send OTP request
   - Expected: `used_static: true`, OTP will be static (default: 9876)
   - Verify with static OTP: `"otp": "9876"`

   **Scenario 4: Rate Limiting**
   - Send OTP 6 times in a row
   - Expected: 6th request returns 429 error (daily limit reached)

### Using cURL

**Send OTP:**
```bash
curl -X POST http://localhost:8000/api/otp/send \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"phone":"628123456789","mode":"auto"}'
```

**Verify OTP:**
```bash
curl -X POST http://localhost:8000/api/otp/verify \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"phone":"628123456789","otp":"1234"}'
```

**Check WhatsApp Number:**
```bash
curl -X GET "http://localhost:8000/api/otp/check-number?phone=628123456789" \
  -H "Accept: application/json"
```

### Manual Testing Checklist

- [ ] WAHA server is running and connected
- [ ] Send OTP request returns success
- [ ] OTP received on WhatsApp
- [ ] Verify OTP with correct code succeeds
- [ ] Verify OTP with wrong code fails
- [ ] Verify OTP after expiration fails
- [ ] Rate limiting works (daily limit)
- [ ] Attempt limiting works (max 5 tries)
- [ ] Static OTP fallback works when WAHA offline
- [ ] Phone verification updates `users.phone_verified_at`

---

## Integration with Auth

### Option 1: Verify Before Registration (Recommended)

**Flow:**
1. User enters phone number on registration form
2. User clicks "Send OTP" → calls `/api/otp/send`
3. User receives OTP on WhatsApp
4. User enters OTP → calls `/api/otp/verify`
5. If verified, allow user to complete registration → calls `/api/register/user`
6. Backend checks `phone_verified_at` is set before allowing critical actions

**Frontend Code (Pseudo):**
```javascript
// Step 1 & 2: Send OTP
const sendOtp = async (phone) => {
  const response = await fetch('/api/otp/send', {
    method: 'POST',
    body: JSON.stringify({ phone }),
  });
  const data = await response.json();

  if (data.success) {
    // Show OTP input form
    showOtpInput();
  }
};

// Step 3 & 4: Verify OTP
const verifyOtp = async (phone, otp) => {
  const response = await fetch('/api/otp/verify', {
    method: 'POST',
    body: JSON.stringify({ phone, otp }),
  });
  const data = await response.json();

  if (data.verified) {
    // Allow registration
    allowRegistration();
  }
};

// Step 5: Register
const register = async (userData) => {
  // userData includes verified phone
  const response = await fetch('/api/register/user', {
    method: 'POST',
    body: JSON.stringify(userData),
  });
  // ...
};
```

### Option 2: Verify After Registration

**Flow:**
1. User completes registration normally → calls `/api/register/user`
2. User created with `phone_verified_at = null`
3. Redirect user to OTP verification page
4. User verifies phone via OTP
5. After verification, `phone_verified_at` is set automatically by `OtpController::verifyOtp()`

**Update User Model:**

Add to `app/Models/User.php`:

```php
protected $fillable = [
    // ... existing fields
    'phone_verified_at',
];

protected $casts = [
    // ... existing casts
    'phone_verified_at' => 'datetime',
];

/**
 * Check if user has verified phone
 */
public function hasVerifiedPhone(): bool
{
    return !is_null($this->phone_verified_at);
}
```

### Protecting Routes with Middleware

Add `phone.verified` middleware to routes that require verified phone:

**Example in `routes/api.php`:**

```php
// Require phone verification for disaster reports
Route::middleware(['auth:sanctum', 'phone.verified'])->group(function () {
    Route::post('/disaster-report', [DisasterReportController::class, 'createReport']);
    Route::get('/disaster-report/history', [DisasterReportController::class, 'reportHistory']);
});

// Or single route
Route::post('/sensitive-action', [Controller::class, 'method'])
    ->middleware(['auth:sanctum', 'phone.verified']);
```

**Response when phone not verified (403):**
```json
{
    "success": false,
    "message": "Phone verification required. Please verify your phone number first.",
    "phone_verified": false
}
```

---

## Flutter Integration

### Step 1: Add Dependencies

Add to `pubspec.yaml`:

```yaml
dependencies:
  http: ^1.1.0
```

### Step 2: Copy Sample Files

Copy these files to your Flutter project:

1. `flutter_samples/otp_service.dart` → `lib/services/otp_service.dart`
2. `flutter_samples/otp_verification_page.dart` → `lib/pages/otp_verification_page.dart`

### Step 3: Initialize OTP Service

In your app initialization or dependency injection:

```dart
final otpService = OtpService(
  baseUrl: 'https://your-api-url.com/api', // Your Laravel API URL
);
```

### Step 4: Use in Registration Flow

**Before Registration:**

```dart
// In your registration screen
ElevatedButton(
  onPressed: () async {
    // Navigate to OTP verification
    final verified = await Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => OtpVerificationPage(
          otpService: otpService,
          initialPhone: phoneController.text,
          onVerified: (phone) {
            // Store verified phone for registration
            setState(() {
              verifiedPhone = phone;
            });
          },
        ),
      ),
    );

    if (verified == true) {
      // Proceed with registration
      await registerUser();
    }
  },
  child: Text('Verify Phone'),
);
```

**After Registration:**

```dart
// After successful registration
if (user.phoneVerifiedAt == null) {
  // Redirect to OTP verification
  Navigator.pushReplacement(
    context,
    MaterialPageRoute(
      builder: (context) => OtpVerificationPage(
        otpService: otpService,
        initialPhone: user.phone,
        onVerified: (phone) {
          // Reload user data
          loadUserData();
        },
      ),
    ),
  );
}
```

### Step 5: Handle API Responses

**Checking verification status:**

```dart
// Check if user needs to verify phone
if (user.phoneVerifiedAt == null) {
  showDialog(
    context: context,
    builder: (context) => AlertDialog(
      title: Text('Phone Verification Required'),
      content: Text('Please verify your phone number to continue.'),
      actions: [
        TextButton(
          onPressed: () {
            Navigator.pop(context);
            // Navigate to OTP verification
            navigateToOtpVerification();
          },
          child: Text('Verify Now'),
        ),
      ],
    ),
  );
}
```

---

## Troubleshooting

### WAHA Not Starting

**Problem:** Docker container exits immediately

**Solution:**
```bash
# Check logs
docker logs waha

# Common issues:
# 1. Port 3000 already in use
docker ps -a  # Check for other containers
lsof -i :3000  # Check what's using port 3000

# 2. Permission issues
sudo chown -R $USER:$USER .waha/
```

### WhatsApp Not Connecting

**Problem:** QR code not scanning or connection fails

**Solutions:**
1. **Phone already linked elsewhere:**
   - Go to WhatsApp → Settings → Linked Devices
   - Unlink all devices
   - Try again

2. **QR code expired:**
   - Refresh WAHA dashboard
   - Get new QR code

3. **Network issues:**
   - Check Docker network: `docker network ls`
   - Restart container: `docker restart waha`

### OTP Not Received

**Problem:** OTP sent successfully but not received on WhatsApp

**Debugging Steps:**

1. **Check WAHA logs:**
   ```bash
   docker logs waha -f
   ```

2. **Check Laravel logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Verify WAHA status:**
   ```bash
   curl http://localhost:3000/api/sessions \
     -H "X-Api-Key: your-api-key"
   ```

4. **Test with static OTP:**
   - Use `"mode": "static"` in send request
   - Verify with default static OTP (9876)

### Rate Limiting Issues

**Problem:** Rate limit reached unexpectedly

**Solutions:**

1. **Clear cache manually:**
   ```bash
   php artisan cache:clear

   # Or specific keys
   php artisan tinker
   Cache::forget('otp_daily_limit_628123456789');
   Cache::forget('otp_attempts_628123456789');
   ```

2. **Adjust limits in `.env`:**
   ```env
   OTP_DAILY_LIMIT=10  # Increase daily limit
   OTP_MAX_ATTEMPTS=10  # Increase max attempts
   ```

### Cache Not Working

**Problem:** OTP always using database instead of cache

**Solutions:**

1. **Check cache driver:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

2. **Verify Redis connection:**
   ```bash
   php artisan tinker
   Cache::put('test', 'value', 60);
   Cache::get('test');  // Should return 'value'
   ```

3. **Install Redis dependencies:**
   ```bash
   composer require predis/predis
   ```

### Static OTP Not Working

**Problem:** Static OTP verification fails when WAHA offline

**Solutions:**

1. **Check phone_otps record:**
   ```bash
   php artisan tinker
   $phoneOtp = \App\Models\PhoneOtp::where('phone', '628123456789')->first();
   dd($phoneOtp->static_otp, $phoneOtp->use_static_when_offline);
   ```

2. **Set static OTP manually:**
   ```bash
   php artisan tinker
   $phoneOtp = \App\Models\PhoneOtp::updateOrCreate(
       ['phone' => '628123456789'],
       ['static_otp' => '9876', 'use_static_when_offline' => true]
   );
   ```

3. **Check environment variable:**
   ```env
   STATIC_OTP_DEFAULT=9876
   ```

---

## Security Best Practices

### Production Deployment

1. **Use HTTPS:**
   ```env
   WAHA_URL=https://waha.your-domain.com
   APP_URL=https://api.your-domain.com
   ```

2. **Secure API Key:**
   - Never commit `.env` to version control
   - Use strong, random API keys
   - Rotate keys periodically

3. **Rate Limiting:**
   ```env
   OTP_DAILY_LIMIT=3  # Strict limit for production
   OTP_MAX_ATTEMPTS=3  # Prevent brute force
   ```

4. **Disable Static OTP in Production:**
   ```env
   # Only enable for testing
   # STATIC_OTP_DEFAULT=
   ```

5. **Use Redis:**
   - Never store OTP in database logs
   - Use Redis for all OTP caching

6. **WAHA Security:**
   - Deploy WAHA on private network
   - Use firewall to restrict access
   - Enable WAHA authentication

### Logging Best Practices

**DO:**
- Log OTP send attempts (without OTP value)
- Log verification attempts (without OTP value)
- Log rate limit violations
- Log WAHA connection failures

**DON'T:**
- Log OTP plaintext values
- Log user phone numbers in plain text
- Log API keys
- Store OTP in database

**Example:**
```php
// Good ✅
Log::info('OTP sent', ['phone' => substr($phone, 0, 3) . 'xxxxx']);

// Bad ❌
Log::info('OTP sent', ['phone' => $phone, 'otp' => $otp]);
```

### Environment Security

**Development `.env`:**
```env
WAHA_URL=http://localhost:3000
STATIC_OTP_DEFAULT=9876  # OK for development
```

**Production `.env`:**
```env
WAHA_URL=https://waha.your-domain.com
# STATIC_OTP_DEFAULT=  # Disabled in production
OTP_DAILY_LIMIT=3
OTP_MAX_ATTEMPTS=3
```

---

## API Reference

### POST /api/otp/send

Send OTP to phone number.

**Request:**
```json
{
  "phone": "628123456789",
  "mode": "auto"  // optional: auto|dynamic|static
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "OTP sent successfully via WhatsApp",
  "used_static": false,
  "expires_at": "2025-11-04 09:42:00",
  "waha_online": true
}
```

**Response (Rate Limited):**
```json
{
  "success": false,
  "message": "Daily OTP limit reached. Please try again tomorrow.",
  "daily_limit": 5
}
```

### POST /api/otp/verify

Verify OTP code.

**Request:**
```json
{
  "phone": "628123456789",
  "otp": "1234"
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Phone verified successfully",
  "verified": true,
  "used_static": false
}
```

**Response (Invalid):**
```json
{
  "success": false,
  "message": "Invalid or expired OTP",
  "verified": false,
  "attempts_remaining": 4
}
```

### GET /api/otp/check-number

Check if phone is on WhatsApp.

**Request:**
```
GET /api/otp/check-number?phone=628123456789
```

**Response:**
```json
{
  "success": true,
  "data": {
    "numberExists": true,
    "chatId": "628123456789@c.us"
  }
}
```

### POST /api/otp/set-static

Set static OTP for phone (Admin only).

**Request:**
```json
{
  "phone": "628123456789",
  "static_otp": "9876",
  "use_static_when_offline": true
}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Static OTP configured successfully",
  "data": {
    "phone": "628123456789",
    "use_static_when_offline": true
  }
}
```

---

## Support & Resources

- **WAHA Documentation:** https://waha.devlike.pro/docs/overview/quick-start/
- **WAHA GitHub:** https://github.com/devlikeapro/waha
- **Laravel Documentation:** https://laravel.com/docs
- **Redis Documentation:** https://redis.io/docs/

---

## License

This integration guide is part of the BPBD Disaster Report Application project.
