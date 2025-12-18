<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition()
    {
        return [
            'name' => $this->faker->company(),
            'mobile_no' => '01' . $this->faker->numberBetween(300000000, 999999999),
            'email' => $this->faker->unique()->companyEmail(),
            'address' => $this->faker->address(),
            'status' => $this->faker->randomElement(['Active', 'Inactive']),
        ];
    }
}