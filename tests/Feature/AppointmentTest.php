<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    protected function createRoles(): void
    {
        foreach (['admin', 'doctor', 'nurse', 'bhw'] as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName],
                ['display_name' => ucfirst($roleName)]
            );
        }
    }

    protected function createAuthenticatedUser(string $roleName = 'doctor'): User
    {
        $this->createRoles();
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $roleName)->first());

        return $user;
    }

    protected function createPatient(User $user): Patient
    {
        return Patient::create([
            'first_name' => 'Test',
            'middle_name' => 'M',
            'last_name' => 'Patient',
            'date_of_birth' => '1990-01-01',
            'sex' => 'female',
            'civil_status' => 'single',
            'address' => '123 Test Street',
            'barangay' => 'Poblacion',
            'municipality' => 'Test City',
            'province' => 'Test Province',
            'registered_by' => $user->id,
        ]);
    }

    protected function validAppointmentData(Patient $patient, ?User $provider = null): array
    {
        return [
            'patient_id' => $patient->id,
            'assigned_to' => $provider?->id,
            'appointment_date' => now()->addDays(1)->format('Y-m-d'),
            'appointment_time' => '09:00',
            'duration_minutes' => 30,
            'type' => 'consultation',
            'source' => 'walk_in',
            'reason' => 'General checkup',
            'notes' => 'First visit',
        ];
    }

    public function test_authenticated_user_can_view_appointments(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('appointments.index'));

        $response->assertStatus(200);
    }

    public function test_user_can_create_an_appointment(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $data = $this->validAppointmentData($patient, $user);

        $response = $this->actingAs($user)->post(route('appointments.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'type' => 'consultation',
            'status' => 'scheduled',
            'created_by' => $user->id,
        ]);
    }

    public function test_user_can_update_appointment_status(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'assigned_to' => $user->id,
            'created_by' => $user->id,
            'appointment_date' => now()->addDays(1),
            'appointment_time' => '09:00',
            'duration_minutes' => 30,
            'type' => 'consultation',
            'source' => 'walk_in',
            'status' => 'scheduled',
        ]);

        $response = $this->actingAs($user)->patch(
            route('appointments.update-status', $appointment),
            ['status' => 'confirmed']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_user_can_view_calendar(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('appointments.calendar'));

        $response->assertStatus(200);
    }

    public function test_available_slots_endpoint_returns_json(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('appointments.available-slots', [
            'user_id' => $user->id,
            'date' => now()->addDays(1)->format('Y-m-d'),
            'duration' => 30,
        ]));

        $response->assertStatus(200);
        $response->assertJsonIsArray();
    }

    public function test_guest_cannot_access_appointments(): void
    {
        $response = $this->get(route('appointments.index'));

        $response->assertRedirect('/login');
    }

    public function test_appointment_creation_requires_valid_data(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('appointments.store'), []);

        $response->assertSessionHasErrors(['patient_id', 'appointment_date', 'appointment_time', 'type', 'source']);
    }

    public function test_user_can_update_an_appointment(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'assigned_to' => $user->id,
            'created_by' => $user->id,
            'appointment_date' => now()->addDays(1),
            'appointment_time' => '09:00',
            'duration_minutes' => 30,
            'type' => 'consultation',
            'source' => 'walk_in',
            'status' => 'scheduled',
        ]);

        $response = $this->actingAs($user)->put(route('appointments.update', $appointment), [
            'patient_id' => $patient->id,
            'assigned_to' => $user->id,
            'appointment_date' => now()->addDays(2)->format('Y-m-d'),
            'appointment_time' => '10:00',
            'duration_minutes' => 45,
            'type' => 'follow_up',
            'source' => 'phone',
            'reason' => 'Follow-up visit',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'type' => 'follow_up',
            'duration_minutes' => 45,
        ]);
    }

    public function test_invalid_status_update_is_rejected(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'assigned_to' => $user->id,
            'created_by' => $user->id,
            'appointment_date' => now()->addDays(1),
            'appointment_time' => '09:00',
            'duration_minutes' => 30,
            'type' => 'consultation',
            'source' => 'walk_in',
            'status' => 'scheduled',
        ]);

        $response = $this->actingAs($user)->patch(
            route('appointments.update-status', $appointment),
            ['status' => 'invalid_status']
        );

        $response->assertSessionHasErrors('status');
    }
}
