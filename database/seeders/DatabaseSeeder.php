<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan migrate:fresh --seed
     * L'ordre importa: les reserves necessiten usuaris, taules i torns.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MenuSeeder::class,
            DiningTableSeeder::class,
            ShiftSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}
