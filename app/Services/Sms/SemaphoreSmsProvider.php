<?php

namespace App\Services\Sms;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SemaphoreSmsProvider implements SmsProviderInterface
{
    public function send(string $phoneNumber, string $message): SmsResult
    {
        try {
            $response = Http::post('https://api.semaphore.co/api/v4/messages', [
                'apikey' => config('sms.semaphore.api_key'),
                'number' => $phoneNumber,
                'message' => $message,
                'sendername' => config('sms.semaphore.sender_name', 'BHC'),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return new SmsResult(
                    success: true,
                    messageId: $data[0]['message_id'] ?? null,
                );
            }

            return new SmsResult(success: false, errorMessage: $response->body());
        } catch (\Exception $e) {
            Log::error('Semaphore SMS error: ' . $e->getMessage());
            return new SmsResult(success: false, errorMessage: $e->getMessage());
        }
    }

    public function getDeliveryStatus(string $messageId): string
    {
        return 'unknown';
    }

    public function getProviderName(): string
    {
        return 'semaphore';
    }
}
