<?php

namespace App\Contracts;

use App\Services\Sms\SmsResult;

interface SmsProviderInterface
{
    public function send(string $phoneNumber, string $message): SmsResult;
    public function getDeliveryStatus(string $messageId): string;
    public function getProviderName(): string;
}
