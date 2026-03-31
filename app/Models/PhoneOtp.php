<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * PhoneOtp Model
 *
 * Manages OTP verification for phone numbers via WhatsApp (WAHA).
 * Supports dynamic OTP (sent via WAHA) and static OTP (fallback when WAHA offline).
 *
 * @property int $id
 * @property string $phone E.164 format without + prefix
 * @property string|null $otp Dynamic OTP (prefer Cache storage)
 * @property string|null $static_otp Static OTP for offline fallback
 * @property bool $use_static_when_offline Enable static OTP fallback
 * @property bool $verified Phone verification status
 * @property \Carbon\Carbon|null $expires_at OTP expiration timestamp
 * @property \Carbon\Carbon|null $last_sent_at Last OTP send timestamp
 * @property int $send_count OTP send counter for rate limiting
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class PhoneOtp extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'phone_otps';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'phone',
        'otp',
        'static_otp',
        'use_static_when_offline',
        'verified',
        'expires_at',
        'last_sent_at',
        'send_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'use_static_when_offline' => 'boolean',
        'verified' => 'boolean',
        'expires_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'send_count' => 'integer',
    ];

    /**
     * Get the user associated with this phone number.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'phone', 'phone');
    }

    /**
     * Check if OTP is expired.
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Increment send count and update last sent timestamp.
     *
     * @return void
     */
    public function incrementSendCount(): void
    {
        $this->increment('send_count');
        $this->update(['last_sent_at' => now()]);
    }
}
