<?php

namespace Database\Factories;

use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PlaceBlock>
 */
class PlaceBlockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startAt = now()->addDays(fake()->numberBetween(7, 14))->startOfHour();

        return [
            'place_id' => Place::factory(),
            'start_at' => $startAt,
            'end_at' => $startAt->copy()->addHours(2),
            'reason' => fake()->randomElement([
                'Плановое обслуживание',
                'Замена комплектующих',
                'Обновление ПО',
            ]),
        ];
    }
}
