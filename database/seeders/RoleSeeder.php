<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administrator', 'description' => 'Full system access and user management'],
            ['name' => 'doctor', 'display_name' => 'Doctor', 'description' => 'Medical records, diagnoses, prescriptions'],
            ['name' => 'nurse', 'display_name' => 'Nurse', 'description' => 'Patient care, vital signs, immunizations'],
            ['name' => 'bhw', 'display_name' => 'Barangay Health Worker', 'description' => 'Patient registration, appointments, basic records'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
