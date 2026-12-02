<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Facades\Log;

/**
 * Generates and verifies OTP codes for phone-based customer authentication.
 *
 * Codes are stored (hashed) in the otp_codes table. Delivery uses the sms.ir
 * SmsService; when no credentials are configured the code is logged so local
 * flows can still be exercised.
 */
class OtpService
{
    public const TTL_MINUTES = 5;

    public const MAX_ATTEMPTS = 5;

    /**
     * Generate and persist a fresh OTP for the given phone number.
     */
    public function send(string $phone): string
    {
        OtpCode::query()
            ->where('phone', $phone)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $plain = (string) random_int(100000, 999999);

        OtpCode::create([
            'phone' => $phone,
            'code' => bcrypt($plain),
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
            'attempts' => 0,
        ]);

        $this->deliver($phone, $plain);

        return $plain;
    }

    /**
     * Verify a submitted code.
     */
    public function verify(string $phone, string $submitted): bool
    {
        $otp = OtpCode::query()
            ->where('phone', $phone)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otp || ! $otp->isValid()) {
            return false;
        }

        if (! password_verify($submitted, $otp->code)) {
            $otp->increment('attempts');
            if ($otp->attempts >= self::MAX_ATTEMPTS) {
                $otp->update(['used_at' => now()]);
            }

            return false;
        }

        $otp->update(['used_at' => now()]);

        return true;
    }

    /**
     * Deliver the code via sms.ir; fall back to logging when not configured.
     */
    protected function deliver(string $phone, string $plain): void
    {
        $sms = new SmsService(
            config('services.smsir.username', ''),
            config('services.smsir.password', ''),
            config('services.smsir.line', ''),
        );

        if (! $sms->send($phone, 'کد ورود شما: '.$plain)) {
            Log::info('OTP for '.$phone.' => '.$plain);
        }
    }
}
