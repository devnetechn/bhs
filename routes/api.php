<?php

use App\Http\Controllers\Api\SmsWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/sms/webhook', [SmsWebhookController::class, 'handle'])->name('api.sms.webhook');
