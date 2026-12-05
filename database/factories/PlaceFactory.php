<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Place>
 */
class PlaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numberBetween(1, 50),
            'zone' => fake()->randomElement(['main', 'vip']),
            'cpu' => fake()->randomElement(['Ryzen 5 5600', 'Ryzen 7 7800X3D', 'Intel i5-13400F']),
            'gpu' => fake()->randomElement(['RTX 3060', 'RTX 4060', 'RTX 4070']),
            'ram_gb' => fake()->randomElement([16, 32, 64]),
            'status' => 'available',
        ];
    }
}
