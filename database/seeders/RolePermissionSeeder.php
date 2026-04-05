<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $siswaRole = Role::create([
            'name' => 'siswa',
            'display_name' => 'Siswa',
            'description' => 'Student who can place orders',
        ]);

        $adminRole = Role::create([
            'name' => 'admin_kantin',
            'display_name' => 'Admin Kantin',
            'description' => 'Canteen administrator',
        ]);

        $superAdminRole = Role::create([
            'name' => 'super_admin',
            'display_name' => 'Super Admin',
            'description' => 'System super administrator',
        ]);

        // Create Permissions for Siswa
        $siswaPermissions = [
            'view_menu' => 'View menu',
            'create_order' => 'Create order',
            'view_order' => 'View own order',
            'cancel_order' => 'Cancel order',
            'view_balance' => 'View balance',
            'topup_balance' => 'Top up balance',
            'view_notifications' => 'View notifications',
            'view_transaction_history' => 'View transaction history',
        ];

        foreach ($siswaPermissions as $name => $display) {
            $permission = Permission::create([
                'name' => $name,
                'display_name' => $display,
            ]);
            $siswaRole->permissions()->attach($permission);
        }

        // Create Permissions for Admin Kantin
        $adminPermissions = [
            'view_menu' => 'View menu',
            'create_menu' => 'Create menu',
            'edit_menu' => 'Edit menu',
            'delete_menu' => 'Delete menu',
            'manage_stock' => 'Manage stock',
            'view_order' => 'View all orders',
            'confirm_order' => 'Confirm order',
            'process_order' => 'Process order',
            'update_order_status' => 'Update order status',
            'view_sales_report' => 'View sales report',
            'view_dashboard' => 'View admin dashboard',
        ];

        foreach ($adminPermissions as $name => $display) {
            $permission = Permission::firstOrCreate(
                ['name' => $name],
                ['display_name' => $display]
            );
            $adminRole->permissions()->attach($permission);
        }

        // Super Admin gets all permissions
        $allPermissions = Permission::all();
        foreach ($allPermissions as $permission) {
            $superAdminRole->permissions()->attach($permission);
        }

        // Create Super Admin additional permissions
        $superAdminOnlyPermissions = [
            'manage_users' => 'Manage users',
            'manage_admins' => 'Manage admin users',
            'manage_canteens' => 'Manage canteens',
            'view_global_report' => 'View global report',
            'system_settings' => 'Manage system settings',
            'backup_database' => 'Backup database',
            'export_data' => 'Export data',
        ];

        foreach ($superAdminOnlyPermissions as $name => $display) {
            $permission = Permission::create([
                'name' => $name,
                'display_name' => $display,
            ]);
            $superAdminRole->permissions()->attach($permission);
        }
    }
}
