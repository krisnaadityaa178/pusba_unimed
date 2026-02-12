<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // Content Management
            'view_services',
            'create_services',
            'edit_services',
            'delete_services',
            
            'view_news',
            'create_news',
            'edit_news',
            'delete_news',
            
            'view_galleries',
            'create_galleries',
            'edit_galleries',
            'delete_galleries',
            
            'view_about_us',
            'create_about_us',
            'edit_about_us',
            'delete_about_us',
            
            // Test Management
            'view_test_schedules',
            'create_test_schedules',
            'edit_test_schedules',
            'delete_test_schedules',
            
            'view_registrations',
            'create_registrations',
            'edit_registrations',
            'delete_registrations',
            'approve_registrations',
            'reject_registrations',
            
            'view_payments',
            'create_payments',
            'edit_payments',
            'delete_payments',
            'verify_payments',
            'reject_payments',
            'print_receipts',
            
            'view_documents',
            'create_documents',
            'edit_documents',
            'delete_documents',
            'verify_documents',
            
            'view_testimonials',
            'create_testimonials',
            'edit_testimonials',
            'delete_testimonials',
            'approve_testimonials',
            
            'view_test_cards',
            'create_test_cards',
            'edit_test_cards',
            'delete_test_cards',
            'print_test_cards',
            
            // System
            'view_settings',
            'edit_settings',
            
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            
            // Reports
            'view_reports',
            'export_reports',
            'print_attendance_list',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and Assign Permissions

        // Admin Role - Full Access
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Participant Role - Limited Access
        $participantRole = Role::create(['name' => 'participant']);
        $participantRole->givePermissionTo([
            'view_services',
            'view_news',
            'view_galleries',
            'view_about_us',
            'create_testimonials',
        ]);

        // Optional: Create Super Admin Role
        $superAdminRole = Role::create(['name' => 'super_admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        // Optional: Create Staff Role (can manage but not delete critical data)
        $staffRole = Role::create(['name' => 'staff']);
        $staffRole->givePermissionTo([
            'view_services',
            'view_news',
            'view_galleries',
            'view_about_us',
            'view_test_schedules',
            'view_registrations',
            'edit_registrations',
            'view_payments',
            'verify_payments',
            'view_documents',
            'verify_documents',
            'view_testimonials',
            'approve_testimonials',
            'view_test_cards',
            'print_test_cards',
            'view_reports',
            'print_attendance_list',
        ]);

        $this->command->info('Roles and Permissions created successfully!');
    }
}