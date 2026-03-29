<?php

namespace Tests\Unit;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Models\VitalSign;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VitalSignModelTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Patient $patient;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'nurse'], ['display_name' => 'Nurse']);
        $this->user = User::factory()->create();
        $this->user->roles()->attach(Role::where('name', 'nurse')->first());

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
            'registered_by' => $this->user->id,
        ]);
    }

    public function test_bmi_auto_calculates_when_weight_and_height_provided(): void
    {
        $vitalSign = VitalSign::create([
            'patient_id' => $this->patient->id,
            'recorded_by' => $this->user->id,
            'weight_kg' => 70,
            'height_cm' => 170,
            'recorded_at' => now(),
        ]);

        // BMI = weight_kg / (height_m^2) = 70 / (1.7^2) = 70 / 2.89 = 24.2
        $expectedBmi = round(70 / (1.70 * 1.70), 1);

        $this->assertNotNull($vitalSign->bmi);
        $this->assertEquals($expectedBmi, (float) $vitalSign->bmi);
    }

    public function test_bmi_calculation_with_different_values(): void
    {
        $vitalSign = VitalSign::create([
            'patient_id' => $this->patient->id,
            'recorded_by' => $this->user->id,
            'weight_kg' => 55,
            'height_cm' => 160,
            'recorded_at' => now(),
        ]);

        // BMI = 55 / (1.6^2) = 55 / 2.56 = 21.5
        $expectedBmi = round(55 / (1.60 * 1.60), 1);

        $this->assertEquals($expectedBmi, (float) $vitalSign->bmi);
    }

    public function test_bmi_is_null_when_weight_missing(): void
    {
        $vitalSign = VitalSign::create([
            'patient_id' => $this->patient->id,
            'recorded_by' => $this->user->id,
            'weight_kg' => null,
            'height_cm' => 170,
            'recorded_at' => now(),
        ]);

        $this->assertNull($vitalSign->bmi);
    }

    public function test_bmi_is_null_when_height_missing(): void
    {
        $vitalSign = VitalSign::create([
            'patient_id' => $this->patient->id,
            'recorded_by' => $this->user->id,
            'weight_kg' => 70,
            'height_cm' => null,
            'recorded_at' => now(),
        ]);

        $this->assertNull($vitalSign->bmi);
    }

    public function test_bmi_is_null_when_both_weight_and_height_missing(): void
    {
        $vitalSign = VitalSign::create([
            'patient_id' => $this->patient->id,
            'recorded_by' => $this->user->id,
            'weight_kg' => null,
            'height_cm' => null,
            'temperature' => 37.0,
            'recorded_at' => now(),
        ]);

        $this->assertNull($vitalSign->bmi);
    }

    public function test_bmi_recalculates_on_update(): void
    {
        $vitalSign = VitalSign::create([
            'patient_id' => $this->patient->id,
            'recorded_by' => $this->user->id,
            'weight_kg' => 70,
            'height_cm' => 170,
            'recorded_at' => now(),
        ]);

        $originalBmi = (float) $vitalSign->bmi;

        // Update weight
        $vitalSign->weight_kg = 80;
        $vitalSign->save();

        $newExpectedBmi = round(80 / (1.70 * 1.70), 1);

        $this->assertNotEquals($originalBmi, (float) $vitalSign->bmi);
        $this->assertEquals($newExpectedBmi, (float) $vitalSign->bmi);
    }
}
