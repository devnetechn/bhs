<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsLog;
use Illuminate\Http\Request;

class SmsWebhookController extends Controller
{
    public function handle(Request $request)
    {
        if ($request->header('X-Webhook-Secret') !== config('sms.webhook_secret')) {
            abort(401, 'Invalid webhook secret.');
        }

        SmsLog::create([
            'recipient_phone' => $request->input('from', 'unknown'),
            'message' => $request->input('message', ''),
            'type' => 'booking_request',
            'direction' => 'inbound',
            'status' => 'received',
            'provider' => $request->input('provider', 'unknown'),
        ]);

        return response()->json(['status' => 'received']);
    }
}
