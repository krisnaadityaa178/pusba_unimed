<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@pusatbahasa.ac.id',
            'password' => Hash::make('pusb4Unimed?17'),
            'phone' => '+62813-6263-6058',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        $this->command->info('Admin users created successfully!');
        $this->command->info('Admin: admin@pusatbahasa.com / password');
    }
}