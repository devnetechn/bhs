<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@bhc.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'phone' => '09171234567',
                'position' => 'System Administrator',
                'is_active' => true,
            ]
        );
        $admin->roles()->syncWithoutDetaching(Role::where('name', 'admin')->first()->id);

        // Create doctor user
        $doctor = User::firstOrCreate(
            ['email' => 'doctor@bhc.com'],
            [
                'name' => 'Dr. Maria Santos',
                'password' => Hash::make('password'),
                'phone' => '09171234568',
                'license_number' => 'PRC-0012345',
                'position' => 'Municipal Health Officer',
                'is_active' => true,
            ]
        );
        $doctor->roles()->syncWithoutDetaching(Role::where('name', 'doctor')->first()->id);

        // Create nurse user
        $nurse = User::firstOrCreate(
            ['email' => 'nurse@bhc.com'],
            [
                'name' => 'Nurse Ana Reyes',
                'password' => Hash::make('password'),
                'phone' => '09171234569',
                'license_number' => 'PRC-0067890',
                'position' => 'Public Health Nurse',
                'is_active' => true,
            ]
        );
        $nurse->roles()->syncWithoutDetaching(Role::where('name', 'nurse')->first()->id);

        // Create BHW user
        $bhw = User::firstOrCreate(
            ['email' => 'bhw@bhc.com'],
            [
                'name' => 'Rosa Cruz',
                'password' => Hash::make('password'),
                'phone' => '09171234570',
                'position' => 'Barangay Health Worker',
                'is_active' => true,
            ]
        );
        $bhw->roles()->syncWithoutDetaching(Role::where('name', 'bhw')->first()->id);
    }
}
