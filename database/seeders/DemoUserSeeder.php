<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing users (optional - remove if you want to keep existing data)
        // User::truncate();

        // Create demo accounts
        $demoUsers = [
            [
                'name' => 'Patient User',
                'email' => 'patient@example.com',
                'password' => Hash::make('password'),
                'role' => 'patient',
            ],
            [
                'name' => 'Doctor User',
                'email' => 'doctor@example.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
            ],
            [
                'name' => 'Receptionist User',
                'email' => 'receptionist@example.com',
                'password' => Hash::make('password'),
                'role' => 'receptionist',
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        ];

        foreach ($demoUsers as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }

        $this->command->info('✅ Demo users created successfully!');
        $this->command->info('');
        $this->command->info('Available Demo Accounts:');
        $this->command->info('  👤 Patient:      patient@example.com / password');
        $this->command->info('  👨‍⚕️  Doctor:      doctor@example.com / password');
        $this->command->info('  👨‍💼 Receptionist: receptionist@example.com / password');
        $this->command->info('  🔐 Admin:        admin@example.com / password');
    }
}
