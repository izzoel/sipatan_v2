# OTP Authentication Update

## Summary
Updated OTP system to require authentication (bearer token) for all OTP operations. This ensures that OTP verification updates the correct user's `phone_verified_at` field securely.

## Changes Made

### 1. Routes Update (routes/api.php)
**Before:**
```php
Route::post('/otp/send', [OtpController::class, 'sendOtp']);
Route::post('/otp/verify', [OtpController::class, 'verifyOtp']);
Route::get('/otp/check-number', [OtpController::class, 'checkNumber']);
```

**After:**
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/otp/send', [OtpController::class, 'sendOtp']);
    Route::post('/otp/verify', [OtpController::class, 'verifyOtp']);
    Route::get('/otp/check-number', [OtpController::class, 'checkNumber']);
});
```

### 2. OtpController Updates

#### sendOtp() Method
**Changes:**
- ✅ Now requires authentication token
- ✅ Phone number is automatically taken from authenticated user
- ✅ No longer accepts `phone` parameter in request body
- ✅ Added user_id to all logs for better tracking
- ✅ Validates that user has a phone number

**New Request Format:**
```json
POST /api/otp/send
Headers: {
  "Authorization": "Bearer {token}"
}
Body: {
  "mode": "auto" // optional: auto|dynamic|static
}
```

#### verifyOtp() Method
**Changes:**
- ✅ Now requires authentication token
- ✅ Phone number is automatically taken from authenticated user
- ✅ No longer accepts `phone` parameter in request body
- ✅ Directly updates authenticated user's `phone_verified_at` (no database lookup needed)
- ✅ Always updates `phone_verified_at` to latest verification time
- ✅ Added user_id to all logs

**New Request Format:**
```json
POST /api/otp/verify
Headers: {
  "Authorization": "Bearer {token}"
}
Body: {
  "otp": "1234"
}
```

#### checkNumber() Method
**Changes:**
- ✅ Now requires authentication token
- ✅ Phone number is automatically taken from authenticated user
- ✅ No longer accepts `phone` parameter in query string

**New Request Format:**
```json
GET /api/otp/check-number
Headers: {
  "Authorization": "Bearer {token}"
}
```

## Flow Diagram

### Registration Flow
```
1. User registers
   POST /api/register/user
   → Returns: token

2. User sends OTP (with token)
   POST /api/otp/send
   Headers: Authorization: Bearer {token}
   → OTP sent to user's phone via WhatsApp

3. User verifies OTP (with token)
   POST /api/otp/verify
   Headers: Authorization: Bearer {token}
   Body: { "otp": "1234" }
   → Updates phone_verified_at for authenticated user
```

### Login with Unverified Phone Flow
```
1. User logs in
   POST /api/login
   → Returns: token, user data (phone_verified_at: null)

2. Frontend checks if phone_verified_at is null
   → If null, prompt user to verify phone

3. User sends OTP (with token)
   POST /api/otp/send
   Headers: Authorization: Bearer {token}
   → OTP sent to user's phone

4. User verifies OTP (with token)
   POST /api/otp/verify
   Headers: Authorization: Bearer {token}
   Body: { "otp": "1234" }
   → Updates phone_verified_at for authenticated user
```

## Security Improvements

### Before (❌ Security Issues)
- Anyone could send OTP to any phone number
- Anyone with OTP could verify any phone number
- Risk of unauthorized phone verification
- User lookup based on phone number (could be ambiguous)

### After (✅ Secure)
- Only authenticated users can request OTP
- OTP is sent to authenticated user's phone only
- Verification updates authenticated user's record only
- No risk of cross-user verification
- Clear audit trail with user_id in logs

## Database Changes
**No migration needed!** The `phone_verified_at` column already exists in the `users` table (from previous migration).

## Breaking Changes

### API Clients Must Update

#### Before:
```javascript
// Send OTP (no auth needed)
fetch('/api/otp/send', {
  method: 'POST',
  body: JSON.stringify({ phone: '628123456789', mode: 'auto' })
})

// Verify OTP (no auth needed)
fetch('/api/otp/verify', {
  method: 'POST',
  body: JSON.stringify({ phone: '628123456789', otp: '1234' })
})
```

#### After:
```javascript
// Send OTP (auth required)
fetch('/api/otp/send', {
  method: 'POST',
  headers: {
    'Authorization': 'Bearer ' + token
  },
  body: JSON.stringify({ mode: 'auto' }) // phone removed
})

// Verify OTP (auth required)
fetch('/api/otp/verify', {
  method: 'POST',
  headers: {
    'Authorization': 'Bearer ' + token
  },
  body: JSON.stringify({ otp: '1234' }) // phone removed
})
```

## Testing Checklist

- [ ] Test registration flow → send OTP → verify OTP
- [ ] Test login flow → check phone_verified_at → send OTP → verify OTP
- [ ] Test that OTP endpoints return 401 without token
- [ ] Test that phone_verified_at is updated correctly
- [ ] Test dynamic OTP (WAHA online)
- [ ] Test static OTP fallback (WAHA offline)
- [ ] Test rate limiting (5 OTP per day)
- [ ] Test attempt limiting (5 attempts per OTP)
- [ ] Test with user who has no phone number
- [ ] Verify logs include user_id for tracking

## Admin Endpoints (Unchanged)
These endpoints still require authentication and work as before:
- `POST /api/otp/set-static` - Set custom static OTP
- `GET /api/otp/get-otp` - Get current OTP for support purposes

## Logging Enhancements
All OTP-related logs now include `user_id` for better tracking and debugging:
```php
Log::info('Phone verified successfully', [
    'user_id' => $user->id,
    'phone' => $phone,
    'used_static' => $usedStatic,
]);
```

## Backward Compatibility
**⚠️ This is a BREAKING CHANGE**

Frontend/mobile apps MUST be updated to:
1. Include authentication token in all OTP requests
2. Remove `phone` parameter from request bodies
3. Handle 401 Unauthorized responses

## Support for Both OTP Types
The system still supports both OTP types with authentication:
- ✅ **Dynamic OTP**: Generated and sent via WAHA (WhatsApp) when online
- ✅ **Static OTP**: Fallback when WAHA is offline (configurable per phone)

Both types now require authentication and update the authenticated user's `phone_verified_at` field.
