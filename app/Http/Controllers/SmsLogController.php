<?php

namespace App\Http\Controllers;

use App\Models\SmsLog;
use Illuminate\Http\Request;

class SmsLogController extends Controller
{
    public function index(Request $request)
    {
        $query = SmsLog::with(['patient', 'triggeredBy']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('direction')) {
            $query->where('direction', $request->direction);
        }

        $logs = $query->latest()->paginate(20)->withQueryString();

        return view('sms.index', compact('logs'));
    }

    public function show(SmsLog $smsLog)
    {
        $smsLog->load(['patient', 'triggeredBy']);
        return view('sms.show', compact('smsLog'));
    }
}
