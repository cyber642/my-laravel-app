<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'CS2', 'Dota 2', 'Cyberpunk 2077', 'Valorant',
                'Apex Legends', 'Fortnite', 'Minecraft', 'GTA VI'
            ]),
            'genre' => fake()->randomElement(['Шутер', 'MOBA', 'RPG', 'Королевская битва', 'Песочница']),
            'description' => fake()->text(100),
        ];
    }
}
