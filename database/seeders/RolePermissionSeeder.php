<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //создаём роли
        $admin = Role::create(['name' => 'admin']);
        $manager = Role::create(['name' => 'manager']);
        $client = Role::findOrCreate('client', 'web');

        //создаём права
        Permission::create(['name' =>'manage games']);
        Permission::create(['name' =>'view games']);
        Permission::create(['name' =>'manage places']);
        Permission::create(['name' =>'view places']);
        Permission::create(['name' =>'manage tariffs']);
        Permission::create(['name' =>'view tariffs']);
        Permission::create(['name' =>'manage bookings']);
        Permission::create(['name' =>'view bookings']);
        Permission::create(['name' =>'manage users']);
        Permission::create(['name' =>'view users']);
        Permission::create(['name' =>'manage placeBlocks']);
        Permission::create(['name' =>'view placeBlocks']);


        // назначение прав ролям
        $admin->givePermissionTo([
            'manage games', 'manage places', 'manage tariffs', 'manage bookings', 'manage users', 'view bookings',
            'view games', 'view places', 'view tariffs', 'view users', 'view placeBlocks', 'manage placeBlocks',
        ]);
        $manager->givePermissionTo([
            'view users', 'view games', 'manage games', 'view places', 'view tariffs', 'view bookings', 'manage bookings',
            'view placeBlocks',
        ]);

        $client->givePermissionTo([
            'view games', 'view places', 'view tariffs', 'view bookings',
        ]);

        $user = User::create([
            'name' => 'admin',
            'email' => 'admin@example.ru',
            'password' => Hash::make('password'),
        ]);
        $user->syncRoles(['admin']);


        $clientUser = User::create([
            'name' => 'client',
            'email' => 'client@example.ru',
            'password' => Hash::make('password'),
        ]);
        $clientUser->depositFloat(1000);

        $user = User::create([
            'name' => 'manager',
            'email' => 'manager@example.ru',
            'password' => Hash::make('password'),
        ]);
        $user->syncRoles(['manager']);
    }
}
