<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@smc-trading.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Create demo user
        User::updateOrCreate(
            ['email' => 'trader@smc-trading.com'],
            [
                'name' => 'Demo Trader',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}