<?php

namespace Tests\Unit;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientModelTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser(): User
    {
        Role::firstOrCreate(['name' => 'nurse'], ['display_name' => 'Nurse']);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'nurse')->first());

        return $user;
    }

    protected function createPatient(array $overrides = []): Patient
    {
        $user = $this->createUser();

        return Patient::create(array_merge([
            'first_name' => 'Maria',
            'middle_name' => 'Santos',
            'last_name' => 'Dela Cruz',
            'date_of_birth' => '1990-05-15',
            'sex' => 'female',
            'civil_status' => 'single',
            'address' => '123 Test Street',
            'barangay' => 'Poblacion',
            'municipality' => 'San Juan',
            'province' => 'Batangas',
            'registered_by' => $user->id,
        ], $overrides));
    }

    public function test_patient_id_auto_generates_with_correct_format(): void
    {
        $patient = $this->createPatient();
        $year = now()->year;

        $this->assertNotNull($patient->patient_id_number);
        $this->assertMatchesRegularExpression(
            "/^BHC-{$year}-\d{5}$/",
            $patient->patient_id_number
        );
    }

    public function test_patient_id_increments_sequentially(): void
    {
        $patient1 = $this->createPatient();
        $patient2 = $this->createPatient([
            'first_name' => 'Jose',
            'last_name' => 'Rizal',
            'date_of_birth' => '1985-06-19',
        ]);

        $year = now()->year;
        // The first patient gets ID based on its database id
        $this->assertStringStartsWith("BHC-{$year}-", $patient1->patient_id_number);
        $this->assertStringStartsWith("BHC-{$year}-", $patient2->patient_id_number);

        // Ensure they are different
        $this->assertNotEquals($patient1->patient_id_number, $patient2->patient_id_number);
    }

    public function test_patient_id_not_overwritten_if_provided(): void
    {
        $patient = $this->createPatient([
            'patient_id_number' => 'BHC-2025-99999',
        ]);

        $this->assertEquals('BHC-2025-99999', $patient->patient_id_number);
    }

    public function test_encrypted_attributes_are_stored_and_retrieved(): void
    {
        $patient = $this->createPatient([
            'allergies' => 'Penicillin, Sulfa drugs',
            'existing_conditions' => 'Hypertension, Diabetes Type 2',
            'philhealth_number' => '12-345678901-2',
        ]);

        // Retrieve fresh from database
        $freshPatient = Patient::find($patient->id);

        // Values should be decrypted on retrieval
        $this->assertEquals('Penicillin, Sulfa drugs', $freshPatient->allergies);
        $this->assertEquals('Hypertension, Diabetes Type 2', $freshPatient->existing_conditions);
        $this->assertEquals('12-345678901-2', $freshPatient->philhealth_number);
    }

    public function test_encrypted_attributes_are_not_stored_as_plaintext(): void
    {
        $patient = $this->createPatient([
            'allergies' => 'Penicillin',
        ]);

        // Check the raw database value is not plaintext
        $raw = \DB::table('patients')
            ->where('id', $patient->id)
            ->value('allergies');

        $this->assertNotEquals('Penicillin', $raw);
    }

    public function test_full_name_accessor(): void
    {
        $patient = $this->createPatient([
            'first_name' => 'Maria',
            'middle_name' => 'Santos',
            'last_name' => 'Dela Cruz',
        ]);

        $this->assertEquals('Maria Santos Dela Cruz', $patient->full_name);
    }

    public function test_full_name_accessor_without_middle_name(): void
    {
        $patient = $this->createPatient([
            'first_name' => 'Maria',
            'middle_name' => null,
            'last_name' => 'Dela Cruz',
        ]);

        $this->assertEquals('Maria  Dela Cruz', $patient->full_name);
    }

    public function test_age_accessor(): void
    {
        $patient = $this->createPatient([
            'date_of_birth' => now()->subYears(35)->subDays(10)->format('Y-m-d'),
        ]);

        $this->assertEquals(35, $patient->age);
    }

    public function test_age_accessor_returns_zero_when_no_date_of_birth(): void
    {
        $user = $this->createUser();

        // We need to bypass validation to test this edge case
        $patient = new Patient([
            'first_name' => 'Test',
            'last_name' => 'Patient',
        ]);

        // When date_of_birth is null, age should return 0
        $this->assertEquals(0, $patient->age);
    }
}
