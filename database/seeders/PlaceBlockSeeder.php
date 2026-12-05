<?php

namespace Database\Seeders;

use App\Models\PlaceBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlaceBlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PlaceBlock::factory(3)->create();
    }
}
