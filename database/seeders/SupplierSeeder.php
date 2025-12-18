<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use Illuminate\Support\Str;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $suppliers = [
            [
                'name' => 'ABC Corporation',
                'mobile_no' => '01711223344',
                'email' => 'abc@corporation.com',
                'address' => '123 Business Street, Dhaka-1205',
                'status' => 'Active',
            ],
            [
                'name' => 'XYZ Enterprises',
                'mobile_no' => '01876543210',
                'email' => 'xyz@enterprises.com',
                'address' => '456 Commercial Road, Chittagong',
                'status' => 'Active',
            ],
            [
                'name' => 'Global Traders Ltd',
                'mobile_no' => '01987654321',
                'email' => 'info@globaltraders.com',
                'address' => '789 Market Avenue, Sylhet',
                'status' => 'Active',
            ],
            [
                'name' => 'Premium Suppliers',
                'mobile_no' => '01611223344',
                'email' => 'contact@premiumsuppliers.com',
                'address' => '321 Trade Center, Khulna',
                'status' => 'Active',
            ],
            [
                'name' => 'Quality Goods Co.',
                'mobile_no' => '01512345678',
                'email' => 'sales@qualitygoods.com',
                'address' => '654 Industrial Zone, Rajshahi',
                'status' => 'Active',
            ],
            [
                'name' => 'Metro Trading',
                'mobile_no' => '01398765432',
                'email' => 'metro@trading.com',
                'address' => '987 Business Plaza, Barisal',
                'status' => 'Active',
            ],
            [
                'name' => 'Sunrise Imports',
                'mobile_no' => '01456789012',
                'email' => 'imports@sunrise.com',
                'address' => '147 Import Road, Rangpur',
                'status' => 'Inactive',
            ],
            [
                'name' => 'City Wholesalers',
                'mobile_no' => '01755556666',
                'email' => 'wholesale@city.com',
                'address' => '258 Wholesale Market, Comilla',
                'status' => 'Active',
            ],
            [
                'name' => 'Best Deal Suppliers',
                'mobile_no' => '01899998888',
                'email' => 'deals@best.com',
                'address' => '369 Deal Street, Narayanganj',
                'status' => 'Active',
            ],
            [
                'name' => 'Trustworthy Traders',
                'mobile_no' => '01944445555',
                'email' => 'trust@traders.com',
                'address' => '741 Trust Road, Gazipur',
                'status' => 'Active',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create 5 more random suppliers
        Supplier::factory(5)->create();
        
        echo "Suppliers seeded successfully!\n";
    }
}