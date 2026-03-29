<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentConflictService
{
    /**
     * Check if a provider has a scheduling conflict at the given date/time.
     *
     * @param int      $userId          The provider (assigned_to) user ID.
     * @param string   $date            Appointment date (Y-m-d).
     * @param string   $time            Appointment start time (H:i or H:i:s).
     * @param int      $durationMinutes Duration of the new appointment in minutes.
     * @param int|null $excludeId       Appointment ID to exclude (for updates).
     * @return bool
     */
    public function hasConflict(int $userId, string $date, string $time, int $durationMinutes = 30, ?int $excludeId = null): bool
    {
        $startTime = Carbon::parse($time);
        $endTime = $startTime->copy()->addMinutes($durationMinutes);

        $newStart = $startTime->format('H:i:s');
        $newEnd = $endTime->format('H:i:s');

        return Appointment::where('assigned_to', $userId)
            ->where('appointment_date', $date)
            ->where('status', '!=', 'cancelled')
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where(function ($query) use ($newStart, $newEnd) {
                // Overlap detection: two time ranges overlap when
                // existingStart < newEnd AND existingEnd > newStart
                $query->whereRaw('appointment_time < ?', [$newEnd])
                      ->whereRaw("(appointment_time + (duration_minutes || ' minutes')::interval) > ?", [$newStart]);
            })
            ->exists();
    }

    /**
     * Get all available time slots for a provider on a given date.
     *
     * @param int    $userId          The provider user ID.
     * @param string $date            The date to check (Y-m-d).
     * @param int    $durationMinutes Slot duration in minutes.
     * @return array List of available time strings (H:i).
     */
    public function getAvailableSlots(int $userId, string $date, int $durationMinutes = 30): array
    {
        $slots = [];
        $start = Carbon::parse('08:00');
        $end = Carbon::parse('17:00');

        while ($start->copy()->addMinutes($durationMinutes)->lte($end)) {
            $timeStr = $start->format('H:i');
            if (!$this->hasConflict($userId, $date, $timeStr, $durationMinutes)) {
                $slots[] = $timeStr;
            }
            $start->addMinutes($durationMinutes);
        }

        return $slots;
    }
}
