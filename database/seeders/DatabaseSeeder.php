<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed            → omple la BD
     * php artisan migrate:fresh --seed → esborra-ho tot, torna a crear les taules i omple
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MenuSeeder::class,
        ]);
    }
}
