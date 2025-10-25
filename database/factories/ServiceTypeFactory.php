<?php

namespace Database\Factories;

use App\Models\ServiceType;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceTypeFactory extends Factory
{
    protected $model = ServiceType::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Wash & Fold', 'Dry Cleaning', 'Ironing']),
            'description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 50, 200),
        ];
    }
}