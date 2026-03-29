<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendAppointmentReminders implements ShouldQueue
{
    use Queueable;

    public function handle(SmsService $smsService): void
    {
        $tomorrow = now()->addDay()->toDateString();

        $appointments = Appointment::with('patient')
            ->where('appointment_date', $tomorrow)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->get();

        foreach ($appointments as $appointment) {
            $smsService->sendAppointmentReminder($appointment);
        }
    }
}
