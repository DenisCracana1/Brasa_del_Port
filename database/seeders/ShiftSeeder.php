<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    /**
     * Torns de la presentació. "Sopar 1" acaba a les 22:00 i "Sopar 2" comença
     * a les 22:00: només es toquen, per tant són compatibles. "Sopar 2" acaba
     * a les 00:30 de l'endemà.
     */
    public function run(): void
    {
        $shifts = [
            // [nom, inici, durada en minuts, habilitat]
            ['Dinar', '13:00', 90, true],
            ['Sopar 1', '20:30', 90, true],
            ['Sopar 2', '22:00', 150, true],
            ['Sopar antic', '20:00', 120, false],   // torn antic deshabilitat (es conserva)
        ];

        foreach ($shifts as [$name, $start, $duration, $enabled]) {
            Shift::updateOrCreate(
                ['name' => $name],
                ['start_time' => $start, 'duration_minutes' => $duration, 'is_enabled' => $enabled]
            );
        }
    }
}
