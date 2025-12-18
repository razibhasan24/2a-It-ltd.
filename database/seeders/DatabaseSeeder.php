<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@pms.com',
            'password' => Hash::make('password123'),
            'phone' => '01712345678',
            'company' => 'Purchase Management System',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert test suppliers
        DB::table('suppliers')->insert([
            [
                'name' => 'ABC Corporation',
                'mobile_no' => '01711223344',
                'email' => 'abc@corporation.com',
                'address' => '123 Business Street, Dhaka',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'XYZ Enterprises',
                'mobile_no' => '01876543210',
                'email' => 'xyz@enterprises.com',
                'address' => '456 Commercial Road, Chittagong',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Insert test products
        DB::table('products')->insert([
            [
                'name' => 'Men\'s T-Shirt',
                'brand' => 'Artisan',
                'category' => 'Clothing',
                'description' => 'Premium cotton t-shirt',
                'price' => 500.00,
                'stock' => 100,
                'unit' => 'Pcs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Laptop',
                'brand' => 'Dell',
                'category' => 'Electronics',
                'description' => 'High performance laptop',
                'price' => 75000.00,
                'stock' => 20,
                'unit' => 'Pcs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        echo "Database seeded successfully!\n";
        echo "Admin Login: admin@pms.com / password123\n";
    }
}