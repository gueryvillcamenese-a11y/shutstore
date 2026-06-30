<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@antigravity.com'],
            [
                'name' => 'Admin Antigravity',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create Client User
        User::updateOrCreate(
            ['email' => 'client@antigravity.com'],
            [
                'name' => 'Cliente Antigravity',
                'password' => Hash::make('password'),
                'role' => 'client',
            ]
        );
    }
}
