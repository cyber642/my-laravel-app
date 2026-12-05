<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tariff>
 */
class TariffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Ночной', 'Стандарт', 'Комфорт', 'VIP', 'Хеллоуин', 'Новогодний'
            ]),
            'description' => fake()->sentence(),
            'zone' => fake()->randomElement(['main', 'vip', '']),
            'price' => fake()->randomElement([150, 250, 350, 500, 1000]),
        ];
    }
}
