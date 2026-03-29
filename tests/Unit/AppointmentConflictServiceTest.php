<?php

namespace Tests\Unit;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Services\AppointmentConflictService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for AppointmentConflictService.
 *
 * IMPORTANT: This service uses PostgreSQL-specific interval syntax:
 *   (appointment_time + (duration_minutes || ' minutes')::interval)
 *
 * These tests require a real PostgreSQL database connection.
 * To run these tests, either:
 *   1. Set DB_CONNECTION=pgsql in phpunit.xml (and remove the sqlite overrides), or
 *   2. Create a .env.testing file with PostgreSQL credentials, or
 *   3. Run with: php artisan test --env=testing (where .env.testing points to PostgreSQL)
 *
 * If running against SQLite (the default phpunit.xml config), these tests will be skipped.
 */
class AppointmentConflictServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AppointmentConflictService $service;
    protected User $provider;
    protected Patient $patient;
    protected string $testDate;

    protected function setUp(): void
    {
        parent::setUp();

        // Skip if not using PostgreSQL, since the service uses PG-specific interval syntax
        if (config('database.default') !== 'pgsql') {
            $this->markTestSkipped(
                'AppointmentConflictService uses PostgreSQL interval syntax. '
                . 'These tests require DB_CONNECTION=pgsql. '
                . 'Current connection: ' . config('database.default')
            );
        }

        $this->service = new AppointmentConflictService();

        Role::firstOrCreate(['name' => 'doctor'], ['display_name' => 'Doctor']);
        $this->provider = User::factory()->create();
        $this->provider->roles()->attach(Role::where('name', 'doctor')->first());

        $this->patient = Patient::create([
            'first_name' => 'Test',
            'last_name' => 'Patient',
            'date_of_birth' => '1990-01-01',
            'sex' => 'female',
            'civil_status' => 'single',
            'address' => '123 Test St',
            'barangay' => 'Poblacion',
            'municipality' => 'Test City',
            'province' => 'Test Province',
            'registered_by' => $this->provider->id,
        ]);

        $this->testDate = now()->addDays(7)->format('Y-m-d');
    }

    /**
     * Helper to create an appointment for the provider.
     */
    protected function createAppointment(string $time, int $duration = 30, string $status = 'scheduled'): Appointment
    {
        return Appointment::create([
            'patient_id' => $this->patient->id,
            'assigned_to' => $this->provider->id,
            'created_by' => $this->provider->id,
            'appointment_date' => $this->testDate,
            'appointment_time' => $time,
            'duration_minutes' => $duration,
            'type' => 'consultation',
            'source' => 'walk_in',
            'status' => $status,
        ]);
    }

    public function test_detects_overlapping_appointments_exact_same_time(): void
    {
        // Existing appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Trying to book at 09:00 - 09:30 (exact overlap)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '09:00',
            30
        );

        $this->assertTrue($hasConflict);
    }

    public function test_detects_overlapping_appointments_partial_overlap_start(): void
    {
        // Existing appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Trying to book at 09:15 - 09:45 (overlaps the tail end)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '09:15',
            30
        );

        $this->assertTrue($hasConflict);
    }

    public function test_detects_overlapping_appointments_partial_overlap_end(): void
    {
        // Existing appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Trying to book at 08:45 - 09:15 (overlaps the beginning)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '08:45',
            30
        );

        $this->assertTrue($hasConflict);
    }

    public function test_detects_overlapping_when_new_appointment_engulfs_existing(): void
    {
        // Existing appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Trying to book at 08:30 - 10:00 (completely engulfs existing)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '08:30',
            90
        );

        $this->assertTrue($hasConflict);
    }

    public function test_allows_non_overlapping_appointments_adjacent(): void
    {
        // Existing appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Trying to book at 09:30 - 10:00 (starts exactly when previous ends)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '09:30',
            30
        );

        $this->assertFalse($hasConflict);
    }

    public function test_allows_non_overlapping_appointments_with_gap(): void
    {
        // Existing appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Trying to book at 10:00 - 10:30 (30-minute gap)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '10:00',
            30
        );

        $this->assertFalse($hasConflict);
    }

    public function test_allows_non_overlapping_appointments_before(): void
    {
        // Existing appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Trying to book at 08:00 - 08:30 (completely before)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '08:00',
            30
        );

        $this->assertFalse($hasConflict);
    }

    public function test_excludes_cancelled_appointments_from_conflicts(): void
    {
        // Existing cancelled appointment: 09:00 - 09:30
        $this->createAppointment('09:00', 30, 'cancelled');

        // Trying to book at same time should succeed (cancelled appointments are ignored)
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '09:00',
            30
        );

        $this->assertFalse($hasConflict);
    }

    public function test_excludes_specific_appointment_when_updating(): void
    {
        // Existing appointment: 09:00 - 09:30
        $appointment = $this->createAppointment('09:00', 30);

        // When updating the same appointment, exclude it from conflict check
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $this->testDate,
            '09:00',
            30,
            $appointment->id  // Exclude this appointment
        );

        $this->assertFalse($hasConflict);
    }

    public function test_no_conflict_for_different_provider(): void
    {
        // Existing appointment for this provider: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        // Create a different provider
        $otherProvider = User::factory()->create();
        $otherProvider->roles()->attach(Role::where('name', 'doctor')->first());

        // Same time but different provider should have no conflict
        $hasConflict = $this->service->hasConflict(
            $otherProvider->id,
            $this->testDate,
            '09:00',
            30
        );

        $this->assertFalse($hasConflict);
    }

    public function test_no_conflict_for_different_date(): void
    {
        // Existing appointment for today: 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        $differentDate = now()->addDays(8)->format('Y-m-d');

        // Same time but different date should have no conflict
        $hasConflict = $this->service->hasConflict(
            $this->provider->id,
            $differentDate,
            '09:00',
            30
        );

        $this->assertFalse($hasConflict);
    }

    public function test_get_available_slots_returns_correct_slots(): void
    {
        // Book 09:00 - 09:30
        $this->createAppointment('09:00', 30);

        $slots = $this->service->getAvailableSlots(
            $this->provider->id,
            $this->testDate,
            30
        );

        // 09:00 should NOT be in available slots
        $this->assertNotContains('09:00', $slots);

        // 08:00, 08:30, 09:30, 10:00, etc. should be available
        $this->assertContains('08:00', $slots);
        $this->assertContains('08:30', $slots);
        $this->assertContains('09:30', $slots);
        $this->assertContains('10:00', $slots);
    }
}
