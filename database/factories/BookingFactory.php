<?php

namespace Database\Factories;

use App\Models\Place;
use App\Models\Tariff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $startAt = now()->addDays(fake()->numberBetween(1, 6))->startOfHour();

        return [
            'user_id' => User::factory(),
            'place_id' => Place::factory(),
            'tariff_id'=> Tariff::factory(),
            'starts_at' => $startAt,
            'ends_at' => $startAt->copy()->addHours(2),
            'status' => 'confirmed',
        ];
    }
}
