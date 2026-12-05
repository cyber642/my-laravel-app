<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\PlaceBlock;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         $this->call([
             RolePermissionSeeder::class,
             TariffSeeder::class,
             GameSeeder::class,
             PlaceSeeder::class,
             PlaceBlockSeeder::class,
             UserSeeder::class,
             BookindSeeder::class,
             //сюда допиши сидеры
         ]);
    }
}
