<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage branches',
            'manage zones',
            'manage customers',
            'manage couriers',
            'create shipments',
            'view shipments',
            'edit shipments',
            'assign shipments',
            'update shipment status',
            'view reports',
            'manage complaints',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and assign permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $managerRole = Role::create(['name' => 'branch_manager']);
        $managerRole->givePermissionTo([
            'manage customers',
            'manage couriers',
            'create shipments',
            'view shipments',
            'edit shipments',
            'assign shipments',
            'update shipment status',
        ]);

        $courierRole = Role::create(['name' => 'courier']);
        $courierRole->givePermissionTo([
            'view shipments',
            'update shipment status',
        ]);

        $customerRole = Role::create(['name' => 'customer']);
        $customerRole->givePermissionTo([
            'create shipments',
            'view shipments',
        ]);

        // Create Super Admin User
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@courier.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $admin->assignRole($adminRole);

        // Create a Test Branch Manager
        $manager = User::create([
            'name' => 'Branch Manager',
            'email' => 'manager@courier.com',
            'password' => Hash::make('password'),
            'role' => 'branch_manager',
            'is_active' => true,
        ]);
        $manager->assignRole($managerRole);
    }
}
