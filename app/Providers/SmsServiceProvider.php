<?php

namespace App\Providers;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsProviderInterface::class, function ($app) {
            $providerClass = config('sms.provider');
            return new $providerClass();
        });
    }
}
