<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminUserSeeder::class,
            SettingSeeder::class,
            // SampleDataSeeder::class,
            // Uncomment below for sample data
            // ServiceSeeder::class,
            // TestScheduleSeeder::class,
        ]);
    }
}