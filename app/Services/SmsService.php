<?php

namespace App\Services;

use App\Contracts\SmsProviderInterface;
use App\Models\Appointment;
use App\Models\Immunization;
use App\Models\SmsLog;

class SmsService
{
    public function __construct(private SmsProviderInterface $provider) {}

    public function send(string $phone, string $message, array $meta = []): SmsLog
    {
        $result = $this->provider->send($phone, $message);

        return SmsLog::create([
            'recipient_phone' => $phone,
            'message' => $message,
            'type' => $meta['type'] ?? 'general',
            'direction' => 'outbound',
            'status' => $result->success ? 'sent' : 'failed',
            'provider' => $this->provider->getProviderName(),
            'provider_message_id' => $result->messageId,
            'error_message' => $result->errorMessage,
            'patient_id' => $meta['patient_id'] ?? null,
            'triggered_by' => $meta['triggered_by'] ?? auth()->id(),
            'sent_at' => $result->success ? now() : null,
        ]);
    }

    public function sendAppointmentReminder(Appointment $appointment): ?SmsLog
    {
        if (!$appointment->patient->phone) return null;

        $message = sprintf(
            'Reminder: You have an appointment at Barangay Health Center on %s at %s for %s. Please arrive 10 minutes early.',
            $appointment->appointment_date->format('M d, Y'),
            \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A'),
            ucfirst(str_replace('_', ' ', $appointment->type))
        );

        return $this->send($appointment->patient->phone, $message, [
            'type' => 'appointment_reminder',
            'patient_id' => $appointment->patient_id,
        ]);
    }

    public function sendAppointmentConfirmation(Appointment $appointment): ?SmsLog
    {
        if (!$appointment->patient->phone) return null;

        $message = sprintf(
            'Your appointment at Barangay Health Center has been confirmed for %s at %s. Type: %s.',
            $appointment->appointment_date->format('M d, Y'),
            \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A'),
            ucfirst(str_replace('_', ' ', $appointment->type))
        );

        return $this->send($appointment->patient->phone, $message, [
            'type' => 'appointment_confirmation',
            'patient_id' => $appointment->patient_id,
        ]);
    }

    public function sendImmunizationReminder(Immunization $immunization): ?SmsLog
    {
        if (!$immunization->patient->phone) return null;

        $message = sprintf(
            'Reminder: %s is due for %s (%s dose) on %s at Barangay Health Center.',
            $immunization->patient->first_name,
            $immunization->vaccine_name,
            $immunization->dose_number,
            $immunization->next_dose_due->format('M d, Y')
        );

        return $this->send($immunization->patient->phone, $message, [
            'type' => 'immunization_reminder',
            'patient_id' => $immunization->patient_id,
        ]);
    }
}
