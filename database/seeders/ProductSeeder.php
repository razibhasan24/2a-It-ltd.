<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            // Clothing Products
            [
                'name' => 'Men\'s Cotton T-Shirt',
                'brand' => 'Artisan',
                'category' => 'Clothing',
                'description' => 'Premium quality cotton t-shirt for men',
                'price' => 350.00,
                'stock' => 100,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Women\'s Silk Saree',
                'brand' => 'SilkStyle',
                'category' => 'Clothing',
                'description' => 'Traditional silk saree with embroidery',
                'price' => 2500.00,
                'stock' => 50,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Denim Jeans',
                'brand' => 'BlueDenim',
                'category' => 'Clothing',
                'description' => 'Comfortable denim jeans for all seasons',
                'price' => 1200.00,
                'stock' => 75,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Formal Shirt',
                'brand' => 'Executive',
                'category' => 'Clothing',
                'description' => 'Office wear formal shirt',
                'price' => 800.00,
                'stock' => 60,
                'unit' => 'Pcs',
                'image' => null,
            ],

            // Electronics Products
            [
                'name' => 'Smartphone X1',
                'brand' => 'TechGadget',
                'category' => 'Electronics',
                'description' => 'Latest smartphone with 128GB storage',
                'price' => 25000.00,
                'stock' => 25,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Laptop Pro',
                'brand' => 'Computex',
                'category' => 'Electronics',
                'description' => 'High performance laptop for professionals',
                'price' => 75000.00,
                'stock' => 15,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Wireless Headphones',
                'brand' => 'SoundMax',
                'category' => 'Electronics',
                'description' => 'Noise cancelling wireless headphones',
                'price' => 2500.00,
                'stock' => 40,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Smart Watch',
                'brand' => 'FitTech',
                'category' => 'Electronics',
                'description' => 'Fitness tracking smart watch',
                'price' => 4500.00,
                'stock' => 30,
                'unit' => 'Pcs',
                'image' => null,
            ],

            // Furniture Products
            [
                'name' => 'Office Chair',
                'brand' => 'ComfortSeat',
                'category' => 'Furniture',
                'description' => 'Ergonomic office chair with lumbar support',
                'price' => 4500.00,
                'stock' => 20,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Wooden Desk',
                'brand' => 'WoodCraft',
                'category' => 'Furniture',
                'description' => 'Solid wooden study desk',
                'price' => 8500.00,
                'stock' => 12,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Bookshelf',
                'brand' => 'HomeDecor',
                'category' => 'Furniture',
                'description' => '5-tier wooden bookshelf',
                'price' => 6500.00,
                'stock' => 8,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'Dining Table Set',
                'brand' => 'RoyalFurniture',
                'category' => 'Furniture',
                'description' => '6-seater dining table with chairs',
                'price' => 22000.00,
                'stock' => 5,
                'unit' => 'Set',
                'image' => null,
            ],

            // Stationery Products
            [
                'name' => 'Executive Pen',
                'brand' => 'WriteWell',
                'category' => 'Stationery',
                'description' => 'Premium executive pen',
                'price' => 250.00,
                'stock' => 200,
                'unit' => 'Pcs',
                'image' => null,
            ],
            [
                'name' => 'A4 Paper Bundle',
                'brand' => 'OfficePro',
                'category' => 'Stationery',
                'description' => '500 sheets A4 printing paper',
                'price' => 450.00,
                'stock' => 100,
                'unit' => 'Bundle',
                'image' => null,
            ],
            [
                'name' => 'Notebook Set',
                'brand' => 'StudyMate',
                'category' => 'Stationery',
                'description' => 'Set of 5 ruled notebooks',
                'price' => 300.00,
                'stock' => 150,
                'unit' => 'Set',
                'image' => null,
            ],
            [
                'name' => 'File Folder Pack',
                'brand' => 'OrganizePro',
                'category' => 'Stationery',
                'description' => 'Pack of 10 file folders',
                'price' => 150.00,
                'stock' => 300,
                'unit' => 'Pack',
                'image' => null,
            ],

            // Grocery Products
            [
                'name' => 'Basmati Rice',
                'brand' => 'PremiumFoods',
                'category' => 'Grocery',
                'description' => '5kg pack of basmati rice',
                'price' => 550.00,
                'stock' => 80,
                'unit' => 'Kg',
                'image' => null,
            ],
            [
                'name' => 'Olive Oil',
                'brand' => 'HealthyLife',
                'category' => 'Grocery',
                'description' => '1 liter extra virgin olive oil',
                'price' => 1200.00,
                'stock' => 60,
                'unit' => 'Liter',
                'image' => null,
            ],
            [
                'name' => 'Sugar',
                'brand' => 'SweetCane',
                'category' => 'Grocery',
                'description' => '2kg pack of refined sugar',
                'price' => 120.00,
                'stock' => 120,
                'unit' => 'Kg',
                'image' => null,
            ],
            [
                'name' => 'Tea Leaves',
                'brand' => 'TeaTime',
                'category' => 'Grocery',
                'description' => '500g premium tea leaves',
                'price' => 280.00,
                'stock' => 90,
                'unit' => 'Gm',
                'image' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create 10 more random products
        Product::factory(10)->create();
        
        echo "Products seeded successfully!\n";
    }
}