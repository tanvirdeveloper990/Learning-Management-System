<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * BulkSMSBD API দিয়ে SMS পাঠায়। Success হলে true, fail হলে false।
     */
    public static function send(string $phone, string $message): bool
    {
        $apiKey   = config('services.bulksms.api_key');
        $senderId = config('services.bulksms.sender_id');

        $formattedPhone = self::formatPhone($phone);

        try {
            $response = Http::timeout(15)
                // ✅ FIX: connect_timeout আলাদা করে কম রাখা হলো, যাতে DNS/connect আটকে গেলে
                // পুরো ১৫ সেকেন্ড wait না করে দ্রুত fail করে retry এ যায়
                ->connectTimeout(5)
                // ✅ FIX: IPv6 DNS lookup hang হওয়া ঠেকাতে জোর করে IPv4 ব্যবহার করানো হচ্ছে —
                // "cURL error 28: Resolving timed out" এর সবচেয়ে কমন কারণ এটাই
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ],
                ])
                // ✅ FIX: transient network glitch হলে ২ বার retry করবে (৫০০ms gap দিয়ে)
                ->retry(2, 500, function ($exception) {
                    return $exception instanceof \Illuminate\Http\Client\ConnectionException;
                })
                ->get('http://bulksmsbd.net/api/smsapi', [
                    'api_key'  => $apiKey,
                    'type'     => 'text',
                    'number'   => $formattedPhone,
                    'senderid' => $senderId,
                    'message'  => $message,
                ]);

            $data = $response->json();

            if (isset($data['response_code']) && (int) $data['response_code'] === 202) {
                return true;
            }

            Log::warning('SMS send failed', ['phone' => $formattedPhone, 'response' => $data]);
            return false;
        } catch (\Exception $e) {
            Log::error('SMS send exception: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendOtp(string $phone, string $otp): bool
    {
        $brandName = config('app.name', 'YourBrand');
        $message   = "Your {$brandName} OTP is {$otp}";

        return self::send($phone, $message);
    }

    public static function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '880')) {
            return $phone;
        }

        if (str_starts_with($phone, '01')) {
            return '88' . $phone;
        }

        return $phone;
    }
}