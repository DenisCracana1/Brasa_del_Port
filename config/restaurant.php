<?php

/*
|--------------------------------------------------------------------------
| Identitat i informació general del restaurant
|--------------------------------------------------------------------------
| Totes les dades són FICTÍCIES. A les vistes s'hi accedeix amb
| config('restaurant.name'), config('restaurant.address'), etc.
*/

return [

    'name' => 'La Brasa del Port',

    'cuisine' => 'Cuina mediterrània a la brasa',

    'description' => "Restaurant familiar a primera línia de mar. Cuinem producte de proximitat "
        ."a la brasa de carbó d'alzina: peix de la llotja, carns de la comarca i arrossos de tota la vida.",

    // Ubicació i contacte (fictícis)
    'address' => 'Passeig del Moll, 12',
    'city' => '08999 Port de Sant Fictici (Barcelona)',
    'phone' => '930 000 000',
    'email' => 'hola@labrasa.test',

    // Horari que es mostra a la web (text informatiu)
    'opening_hours' => [
        'Dimarts a divendres: 13:00 – 16:00 i 20:00 – 23:30',
        'Dissabte i diumenge: 13:00 – 16:30 i 20:00 – 00:30',
    ],

    /*
    | Dia de tancament setmanal
    | 0 = diumenge, 1 = dilluns, 2 = dimarts ... 6 = dissabte (com Carbon::dayOfWeek)
    | Es pot canviar al .env amb RESTAURANT_CLOSED_DAY=1
    */
    'closed_day' => (int) env('RESTAURANT_CLOSED_DAY', 1),

    'day_names' => ['Diumenge', 'Dilluns', 'Dimarts', 'Dimecres', 'Dijous', 'Divendres', 'Dissabte'],

];
