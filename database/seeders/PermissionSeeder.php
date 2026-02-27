<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view_dashboard',
            'manage_categories',
            'manage_restaurants',
            'manage_menu',
            'manage_orders',
            'manage_roles',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission],
                ['name' => ucwords(str_replace('_', ' ', $permission))]
            );
        }
    }
}
