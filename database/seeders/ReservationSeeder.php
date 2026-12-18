<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\Shift;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Reserves de prova. Les futures es creen amb el mateix servei que la web,
     * així també es comprova que l'assignació automàtica funciona.
     */
    public function run(ReservationService $service): void
    {
        // Proper dia d'obertura a partir de demà
        $date = now()->addDay()->startOfDay();
        while (! $service->isOpenOn($date)) {
            $date->addDay();
        }
        $day = $date->format('Y-m-d');

        $client = User::where('email', 'client@labrasa.test')->first();
        $dinar = Shift::where('name', 'Dinar')->first();
        $sopar1 = Shift::where('name', 'Sopar 1')->first();
        $sopar2 = Shift::where('name', 'Sopar 2')->first();

        // Client registrat: les dades surten del perfil
        $service->create(['date' => $day, 'shift_id' => $sopar1->id, 'party_size' => 2], $client);

        // Visitants
        $service->create([
            'date' => $day, 'shift_id' => $sopar1->id, 'party_size' => 4,
            'name' => 'Marta', 'surname' => 'Puig Serra', 'email' => 'marta@example.test', 'phone' => '611 111 111',
        ]);
        $service->create([
            'date' => $day, 'shift_id' => $dinar->id, 'party_size' => 6,
            'name' => 'Pau', 'surname' => 'Vidal Roca', 'email' => 'pau@example.test', 'phone' => '622 222 222',
        ]);
        $service->create([
            'date' => $day, 'shift_id' => $sopar2->id, 'party_size' => 3,
            'name' => 'Laia', 'surname' => 'Ferrer Mas', 'email' => 'laia@example.test', 'phone' => '633 333 333',
        ]);

        // Una reserva passada (històric). Es crea directament perquè el servei
        // no deixa reservar dates passades.
        $past = now()->subDays(7)->setTime(20, 30);
        $table = DiningTable::where('name', 'T02')->first();
        Reservation::create([
            'locator' => $service->generateLocator(),
            'user_id' => $client?->id,
            'dining_table_id' => $table->id,
            'shift_id' => $sopar1->id,
            'starts_at' => $past,
            'ends_at' => $past->copy()->addMinutes(90),
            'duration_minutes' => 90,
            'party_size' => 2,
            'customer_name' => $client->name,
            'customer_surname' => $client->surname,
            'customer_email' => $client->email,
            'customer_phone' => $client->phone,
            'table_name' => $table->name,
            'table_min_capacity' => $table->min_capacity,
            'table_max_capacity' => $table->max_capacity,
            'shift_name' => $sopar1->label(),
            'status' => Reservation::STATUS_CONFIRMED,
            'source' => Reservation::SOURCE_WEB,
        ]);
    }
}
