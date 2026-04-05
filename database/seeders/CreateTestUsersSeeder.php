<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Canteen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateTestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $siswaRole = Role::where('name', 'siswa')->first();
        $adminRole = Role::where('name', 'admin_kantin')->first();
        $superAdminRole = Role::where('name', 'super_admin')->first();

        // Canteen slots for canteen-based roles
        $canteen1 = Canteen::firstOrCreate(
            ['name' => 'Kantin 1'],
            [
                'address' => 'Area Kantin 1',
                'status' => 'active',
            ]
        );

        Canteen::firstOrCreate(
            ['name' => 'Kantin 2'],
            [
                'address' => 'Area Kantin 2',
                'status' => 'active',
            ]
        );

        Canteen::firstOrCreate(
            ['name' => 'Kantin 3'],
            [
                'address' => 'Area Kantin 3',
                'status' => 'active',
            ]
        );

        // Create Siswa (User) account
        User::firstOrCreate(
            ['email' => 'siswa@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'nisn' => '1234567890',
                'phone' => '081234567890',
                'address' => 'Jl. Pendidikan No. 123',
                'role_id' => $siswaRole?->id,
                'status' => 'active',
            ]
        );

        // Create Admin Kantin account
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Ibu Siti (Admin Kantin)',
                'password' => Hash::make('password123'),
                'canteen_id' => $canteen1->id,
                'phone' => '082345678901',
                'address' => 'Jl. Kantin No. 45',
                'role_id' => $adminRole?->id,
                'status' => 'active',
            ]
        );

        // Create Super Admin account
        User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Pak Admin (Super Admin)',
                'password' => Hash::make('password123'),
                'phone' => '083456789012',
                'address' => 'Jl. Sekolah No. 1',
                'role_id' => $superAdminRole?->id,
                'status' => 'active',
            ]
        );

        $this->command->info('Test users created successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('==================');
        $this->command->info('Siswa (User):');
        $this->command->info('  Email: siswa@example.com');
        $this->command->info('  Password: password123');
        $this->command->info('');
        $this->command->info('Admin Kantin:');
        $this->command->info('  Email: admin@example.com');
        $this->command->info('  Password: password123');
        $this->command->info('');
        $this->command->info('Super Admin:');
        $this->command->info('  Email: superadmin@example.com');
        $this->command->info('  Password: password123');
    }
}
