<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates phone_otps table for managing WhatsApp OTP verification
     * via WAHA with support for both dynamic and static OTP fallback.
     */
    public function up(): void
    {
        Schema::create('phone_otps', function (Blueprint $table) {
            $table->id();

            // Phone number in E.164 format without + prefix (e.g., 628123456789)
            $table->string('phone', 20)->unique()->index();

            // Dynamic OTP - nullable, prefer Cache storage for security
            // This is metadata only, actual OTP should be stored in Cache
            $table->string('otp', 10)->nullable();

            // Static OTP fallback when WAHA is offline
            $table->string('static_otp', 10)->nullable();

            // Whether to use static OTP when WAHA is offline/unavailable
            $table->boolean('use_static_when_offline')->default(false);

            // Phone verification status
            $table->boolean('verified')->default(false);

            // OTP expiration timestamp
            $table->timestamp('expires_at')->nullable();

            // Last time OTP was sent
            $table->timestamp('last_sent_at')->nullable();

            // Counter for OTP send attempts (rate limiting)
            $table->integer('send_count')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phone_otps');
    }
};
