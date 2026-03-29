<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientTest extends TestCase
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

    protected function createAuthenticatedUser(string $roleName = 'nurse'): User
    {
        $this->createRoles();
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $roleName)->first());

        return $user;
    }

    protected function validPatientData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Maria',
            'middle_name' => 'Santos',
            'last_name' => 'Dela Cruz',
            'date_of_birth' => '1990-05-15',
            'sex' => 'female',
            'civil_status' => 'married',
            'address' => '123 Rizal Street',
            'barangay' => 'Poblacion',
            'municipality' => 'San Juan',
            'province' => 'Batangas',
            'phone' => '09171234567',
        ], $overrides);
    }

    public function test_authenticated_user_can_view_patient_list(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('patients.index'));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_create_a_patient(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('patients.store'), $this->validPatientData());

        $response->assertRedirect();
        $this->assertDatabaseHas('patients', [
            'first_name' => 'Maria',
            'last_name' => 'Dela Cruz',
            'registered_by' => $user->id,
        ]);
    }

    public function test_patient_id_auto_generates_in_bhc_format(): void
    {
        $user = $this->createAuthenticatedUser();

        $this->actingAs($user)->post(route('patients.store'), $this->validPatientData());

        $patient = Patient::first();
        $year = now()->year;
        $this->assertMatchesRegularExpression(
            "/^BHC-{$year}-\d{5}$/",
            $patient->patient_id_number
        );
    }

    public function test_authenticated_user_can_update_a_patient(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = Patient::create(array_merge(
            $this->validPatientData(),
            ['registered_by' => $user->id]
        ));

        $response = $this->actingAs($user)->put(route('patients.update', $patient), array_merge(
            $this->validPatientData(),
            ['first_name' => 'Maria Updated', 'phone' => '09189876543']
        ));

        $response->assertRedirect(route('patients.show', $patient));
        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'first_name' => 'Maria Updated',
            'phone' => '09189876543',
        ]);
    }

    public function test_authenticated_user_can_soft_delete_a_patient(): void
    {
        $user = $this->createAuthenticatedUser();
        $patient = Patient::create(array_merge(
            $this->validPatientData(),
            ['registered_by' => $user->id]
        ));

        $response = $this->actingAs($user)->delete(route('patients.destroy', $patient));

        $response->assertRedirect(route('patients.index'));
        $this->assertSoftDeleted('patients', ['id' => $patient->id]);
    }

    public function test_search_by_name_works(): void
    {
        $user = $this->createAuthenticatedUser();

        Patient::create(array_merge(
            $this->validPatientData(['first_name' => 'Maria', 'last_name' => 'Dela Cruz']),
            ['registered_by' => $user->id]
        ));
        Patient::create(array_merge(
            $this->validPatientData(['first_name' => 'Jose', 'last_name' => 'Rizal', 'date_of_birth' => '1985-06-19']),
            ['registered_by' => $user->id]
        ));

        $response = $this->actingAs($user)->get(route('patients.index', ['search' => 'Maria']));

        $response->assertStatus(200);
        $response->assertSee('Maria');
    }

    public function test_guest_cannot_access_patients(): void
    {
        $response = $this->get(route('patients.index'));

        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_create_patient(): void
    {
        $response = $this->post(route('patients.store'), $this->validPatientData());

        $response->assertRedirect('/login');
    }

    public function test_patient_creation_requires_mandatory_fields(): void
    {
        $user = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('patients.store'), []);

        $response->assertSessionHasErrors([
            'first_name', 'last_name', 'date_of_birth', 'sex',
            'civil_status', 'address', 'barangay', 'municipality', 'province',
        ]);
    }
}
