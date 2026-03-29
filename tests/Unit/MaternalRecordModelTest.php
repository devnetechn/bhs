<?php

namespace Tests\Unit;

use App\Models\MaternalRecord;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaternalRecordModelTest extends TestCase
{
    use RefreshDatabase;

    protected Patient $patient;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'nurse'], ['display_name' => 'Nurse']);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'nurse')->first());

        $this->patient = Patient::create([
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'date_of_birth' => '1995-03-20',
            'sex' => 'female',
            'civil_status' => 'married',
            'address' => '456 Test Ave',
            'barangay' => 'Poblacion',
            'municipality' => 'Test City',
            'province' => 'Test Province',
            'registered_by' => $user->id,
        ]);
    }

    public function test_edd_auto_calculates_as_lmp_plus_280_days(): void
    {
        $lmp = Carbon::parse('2026-01-15');

        $record = MaternalRecord::create([
            'patient_id' => $this->patient->id,
            'last_menstrual_period' => $lmp->format('Y-m-d'),
            'gravida' => 1,
            'para' => 0,
            'abortion' => 0,
            'status' => 'prenatal',
        ]);

        $expectedEdd = $lmp->copy()->addDays(280)->format('Y-m-d');

        $this->assertNotNull($record->expected_delivery_date);
        $this->assertEquals($expectedEdd, $record->expected_delivery_date->format('Y-m-d'));
    }

    public function test_edd_calculation_with_different_lmp(): void
    {
        $lmp = Carbon::parse('2025-06-01');

        $record = MaternalRecord::create([
            'patient_id' => $this->patient->id,
            'last_menstrual_period' => $lmp->format('Y-m-d'),
            'gravida' => 2,
            'para' => 1,
            'abortion' => 0,
            'status' => 'prenatal',
        ]);

        $expectedEdd = $lmp->copy()->addDays(280)->format('Y-m-d');

        $this->assertEquals($expectedEdd, $record->expected_delivery_date->format('Y-m-d'));
    }

    public function test_edd_not_overwritten_if_already_set(): void
    {
        $lmp = Carbon::parse('2026-01-15');
        $manualEdd = Carbon::parse('2026-10-30');

        $record = MaternalRecord::create([
            'patient_id' => $this->patient->id,
            'last_menstrual_period' => $lmp->format('Y-m-d'),
            'expected_delivery_date' => $manualEdd->format('Y-m-d'),
            'gravida' => 1,
            'para' => 0,
            'abortion' => 0,
            'status' => 'prenatal',
        ]);

        // The manually set EDD should remain, not be overwritten by auto-calculation
        $this->assertEquals($manualEdd->format('Y-m-d'), $record->expected_delivery_date->format('Y-m-d'));
    }

    public function test_edd_is_null_when_lmp_not_provided(): void
    {
        $record = MaternalRecord::create([
            'patient_id' => $this->patient->id,
            'last_menstrual_period' => null,
            'gravida' => 1,
            'para' => 0,
            'abortion' => 0,
            'status' => 'prenatal',
        ]);

        $this->assertNull($record->expected_delivery_date);
    }

    public function test_edd_auto_calculates_on_update_when_lmp_changes(): void
    {
        $record = MaternalRecord::create([
            'patient_id' => $this->patient->id,
            'last_menstrual_period' => null,
            'gravida' => 1,
            'para' => 0,
            'abortion' => 0,
            'status' => 'prenatal',
        ]);

        $this->assertNull($record->expected_delivery_date);

        // Update with LMP and clear EDD so auto-calculation triggers
        $newLmp = Carbon::parse('2026-02-01');
        $record->last_menstrual_period = $newLmp->format('Y-m-d');
        $record->expected_delivery_date = null;
        $record->save();

        $expectedEdd = $newLmp->copy()->addDays(280)->format('Y-m-d');
        $this->assertEquals($expectedEdd, $record->expected_delivery_date->format('Y-m-d'));
    }
}
