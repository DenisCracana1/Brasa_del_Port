<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use Illuminate\Database\Seeder;

class DiningTableSeeder extends Seeder
{
    /**
     * Taules de prova (inclou l'exemple de la presentació: T01–T04).
     */
    public function run(): void
    {
        $tables = [
            // [nom, ubicació, mínim, màxim, habilitada]
            ['T01', 'Sala', 1, 2, true],
            ['T02', 'Sala', 2, 4, true],
            ['T03', 'Sala', 2, 4, false],      // deshabilitada: no s'assigna automàticament
            ['T04', 'Sala', 4, 6, true],
            ['T05', 'Terrassa', 2, 4, true],
            ['T06', 'Terrassa', 6, 10, true],
        ];

        foreach ($tables as [$name, $location, $min, $max, $enabled]) {
            DiningTable::updateOrCreate(
                ['name' => $name],
                ['location' => $location, 'min_capacity' => $min, 'max_capacity' => $max, 'is_enabled' => $enabled]
            );
        }
    }
}
