<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Sends SMS messages through the sms.ir API (simple "send" endpoint).
 * Credentials are read from config/services.php (smsir.username/password/line).
 */
class SmsService
{
    public function __construct(
        private ?string $username,
        private ?string $password,
        private ?string $line,
    ) {
    }

    /**
     * Send a plain-text SMS to a mobile number.
     *
     * @return bool true when the provider reports a successful send
     */
    public function send(string $mobile, string $text): bool
    {
        if (! $this->username) {
            // Not configured: nothing can be sent. The caller may fall back to log.
            return false;
        }

        $response = Http::get('https://api.sms.ir/v1/send', [
            'username' => $this->username,
            'password' => $this->password,
            'line' => $this->line,
            'mobile' => $mobile,
            'text' => $text,
        ]);

        $payload = $response->json();

        return (bool) ($payload['status'] ?? 0) === 1;
    }
}
