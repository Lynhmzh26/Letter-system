<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin account
        User::create([
            'name'       => 'System Administrator',
            'email'      => 'admin@lettersystem.com',
            'password'   => Hash::make('Admin@1234'),
            'role'       => 'admin',
            'department' => 'Administration',
            'phone'      => '+60-1234567890',
            'is_active'  => true,
        ]);

        // Create sample Secretary accounts
        $secretaries = [
            ['name' => 'Siti Aminah', 'email' => 'siti@lettersystem.com', 'department' => 'Human Resources'],
            ['name' => 'Ahmad Firdaus', 'email' => 'ahmad@lettersystem.com', 'department' => 'Finance'],
            ['name' => 'Nurul Ain', 'email' => 'nurul@lettersystem.com', 'department' => 'Operations'],
        ];

        foreach ($secretaries as $sec) {
            User::create(array_merge($sec, [
                'password'  => Hash::make('Secretary@1234'),
                'role'      => 'secretary',
                'phone'     => '+60-198765432',
                'is_active' => true,
            ]));
        }

        $this->command->info('✅ Default accounts created:');
        $this->command->info('   Admin    → admin@lettersystem.com / Admin@1234');
        $this->command->info('   Secretary→ siti@lettersystem.com / Secretary@1234');
    }
}
