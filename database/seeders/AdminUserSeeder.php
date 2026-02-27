<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@em.com'],
            [
                'name' => 'admin',
                'password' => Hash::make('123456789'),
                'role' => 'admin',
                'phone' => '+201000000000',
                'phone_verified_at' => now(),
            ]
        );
    }
}
