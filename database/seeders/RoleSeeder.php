<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure permissions exist first (in case PermissionSeeder wasn't run or we need more)
        $this->call(PermissionSeeder::class);

        // Create Admin Role
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrator']
        );

        // Assign ALL permissions to Admin
        $permissions = Permission::all();
        $adminRole->permissions()->sync($permissions);

        // Create Restaurant Owner Role
        $ownerRole = Role::updateOrCreate(
            ['slug' => 'restaurant-owner'],
            ['name' => 'Restaurant Owner']
        );

        // Assign specific permissions to Owner (example)
        $ownerPermissions = Permission::whereIn('slug', [
            'view_dashboard',
            'manage_menu',
            'manage_orders',
        ])->get();
        $ownerRole->permissions()->sync($ownerPermissions);

        // Create Customer Role
        Role::updateOrCreate(
            ['slug' => 'customer'],
            ['name' => 'Customer']
        );
    }
}
