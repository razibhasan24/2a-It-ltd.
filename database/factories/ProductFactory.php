<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $categories = ['Clothing', 'Electronics', 'Furniture', 'Stationery', 'Grocery', 'Sports', 'Books', 'Toys'];
        $brands = ['Artisan', 'TechPro', 'HomeStyle', 'OfficePlus', 'Premium', 'Standard', 'Elite', 'Basic'];
        $units = ['Pcs', 'Kg', 'Liter', 'Box', 'Set', 'Pack', 'Bundle', 'Pair'];
        
        return [
            'name' => $this->faker->words(3, true),
            'brand' => $this->faker->randomElement($brands),
            'category' => $this->faker->randomElement($categories),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(100, 10000),
            'stock' => $this->faker->numberBetween(0, 200),
            'unit' => $this->faker->randomElement($units),
            'image' => null,
        ];
    }
}