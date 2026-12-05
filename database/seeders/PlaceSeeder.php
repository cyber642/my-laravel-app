<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Place;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = Game::all();
        Place::factory(20)->create()
        ->each(function (Place $place) use ($games) {
            $place->games()->attach(
                $games->random(rand(2, 5))->pluck('id')->toArray()
            );
        });
    }
}
