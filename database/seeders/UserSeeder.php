<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pms.com',
            'password' => Hash::make('password123'),
            'phone' => '01712345678',
            'company' => 'Purchase Management System',
            'avatar' => null,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Create Manager User
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@pms.com',
            'password' => Hash::make('password123'),
            'phone' => '01787654321',
            'company' => 'Purchase Management System',
            'avatar' => null,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Create Staff User
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@pms.com',
            'password' => Hash::make('password123'),
            'phone' => '01876543210',
            'company' => 'Purchase Management System',
            'avatar' => null,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Create 5 more dummy users
        User::factory(5)->create();
        
        echo "Users seeded successfully!\n";
    }
}