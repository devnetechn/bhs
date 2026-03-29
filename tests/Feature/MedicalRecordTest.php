<?php

namespace Tests\Feature;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicalRecordTest extends TestCase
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
            'first_name' => 'Maria',
            'middle_name' => 'Santos',
            'last_name' => 'Dela Cruz',
            'date_of_birth' => '1990-05-15',
            'sex' => 'female',
            'civil_status' => 'single',
            'address' => '123 Rizal Street',
            'barangay' => 'Poblacion',
            'municipality' => 'San Juan',
            'province' => 'Batangas',
            'registered_by' => $user->id,
        ]);
    }

    protected function validRecordData(array $overrides = []): array
    {
        return array_merge([
            'visit_date' => now()->format('Y-m-d'),
            'chief_complaint' => 'Fever and cough for 3 days',
            'history_of_present_illness' => 'Patient reports intermittent fever with dry cough.',
            'physical_examination' => 'T: 38.5C, BP: 120/80, lungs clear.',
            'assessment' => 'Upper respiratory tract infection',
            'plan' => 'Paracetamol 500mg TID, increase fluid intake, follow up in 3 days.',
            'record_type' => 'consultation',
        ], $overrides);
    }

    public function test_user_can_view_patient_records(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $response = $this->actingAs($user)->get(route('records.index', $patient));

        $response->assertStatus(200);
    }

    public function test_user_can_create_a_record_with_diagnoses_and_prescriptions(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $data = array_merge($this->validRecordData(), [
            'diagnoses' => [
                [
                    'diagnosis_name' => 'Upper Respiratory Tract Infection',
                    'icd_code' => 'J06.9',
                    'type' => 'primary',
                    'description' => 'Acute URTI',
                ],
            ],
            'prescriptions' => [
                [
                    'medication_name' => 'Paracetamol',
                    'dosage' => '500mg',
                    'frequency' => 'Three times a day',
                    'route' => 'oral',
                    'duration_days' => 5,
                    'instructions' => 'Take after meals',
                    'quantity' => 15,
                ],
            ],
        ]);

        $response = $this->actingAs($user)->post(route('records.store', $patient), $data);

        $response->assertRedirect();

        $this->assertDatabaseHas('medical_records', [
            'patient_id' => $patient->id,
            'attending_user_id' => $user->id,
            'chief_complaint' => 'Fever and cough for 3 days',
            'record_type' => 'consultation',
        ]);

        $record = MedicalRecord::where('patient_id', $patient->id)->first();

        $this->assertDatabaseHas('diagnoses', [
            'medical_record_id' => $record->id,
            'diagnosis_name' => 'Upper Respiratory Tract Infection',
            'icd_code' => 'J06.9',
            'type' => 'primary',
        ]);

        $this->assertDatabaseHas('prescriptions', [
            'medical_record_id' => $record->id,
            'medication_name' => 'Paracetamol',
            'dosage' => '500mg',
        ]);
    }

    public function test_user_can_view_all_medical_records(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('medical-records.index'));

        $response->assertStatus(200);
    }

    public function test_user_can_edit_a_record(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $record = MedicalRecord::create([
            'patient_id' => $patient->id,
            'attending_user_id' => $user->id,
            'visit_date' => now()->format('Y-m-d'),
            'chief_complaint' => 'Original complaint',
            'record_type' => 'consultation',
        ]);

        $updatedData = $this->validRecordData([
            'chief_complaint' => 'Updated complaint with additional symptoms',
            'plan' => 'Updated treatment plan',
        ]);

        $response = $this->actingAs($user)->put(route('records.update', $record), $updatedData);

        $response->assertRedirect(route('records.show', $record));
        $this->assertDatabaseHas('medical_records', [
            'id' => $record->id,
            'chief_complaint' => 'Updated complaint with additional symptoms',
            'plan' => 'Updated treatment plan',
        ]);
    }

    public function test_user_can_view_a_single_record(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $record = MedicalRecord::create([
            'patient_id' => $patient->id,
            'attending_user_id' => $user->id,
            'visit_date' => now()->format('Y-m-d'),
            'chief_complaint' => 'Headache',
            'record_type' => 'consultation',
        ]);

        $response = $this->actingAs($user)->get(route('records.show', $record));

        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_medical_records(): void
    {
        $response = $this->get(route('medical-records.index'));

        $response->assertRedirect('/login');
    }

    public function test_record_creation_requires_mandatory_fields(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = $this->createPatient($user);

        $response = $this->actingAs($user)->post(route('records.store', $patient), []);

        $response->assertSessionHasErrors(['visit_date', 'chief_complaint', 'record_type']);
    }
}
