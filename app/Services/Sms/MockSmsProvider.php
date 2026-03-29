<?php

namespace App\Services\Sms;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MockSmsProvider implements SmsProviderInterface
{
    public function send(string $phoneNumber, string $message): SmsResult
    {
        Log::channel('sms')->info("MOCK SMS to {$phoneNumber}: {$message}");
        return new SmsResult(success: true, messageId: 'mock-' . Str::uuid());
    }

    public function getDeliveryStatus(string $messageId): string
    {
        return 'delivered';
    }

    public function getProviderName(): string
    {
        return 'mock';
    }
}
