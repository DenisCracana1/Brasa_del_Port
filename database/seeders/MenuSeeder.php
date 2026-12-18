<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Carta de prova: categories amb els seus plats.
     * Format de cada plat: [nom, descripció, preu, al·lèrgens / info alimentària]
     */
    public function run(): void
    {
        $menu = [
            [
                'name' => 'Entrants',
                'description' => 'Per obrir la gana i compartir.',
                'dishes' => [
                    ['Pa amb tomàquet', "Pa de pagès torrat amb tomàquet i oli d'oliva verge extra.", 3.50, 'Gluten. Apte per a vegans.'],
                    ['Croquetes de pernil', 'Sis croquetes casolanes de pernil ibèric.', 8.50, 'Gluten, lactis, ous.'],
                    ['Amanida de burrata', 'Burrata, tomàquet de temporada, alfàbrega i pesto.', 11.00, 'Lactis, fruits secs (pinyons). Vegetariana.'],
                    ['Calamars a la romana', 'Calamars frescos arrebossats amb allioli suau.', 12.50, 'Gluten, ous, mol·luscs.'],
                ],
            ],
            [
                'name' => 'Arrossos',
                'description' => 'Mínim 2 persones. Preu per persona.',
                'dishes' => [
                    ['Arròs negre', 'Arròs amb sípia i la seva tinta, servit amb allioli.', 17.00, 'Mol·luscs, ous, peix.'],
                    ['Arròs de verdures', 'Arròs sec amb verdures de temporada a la brasa.', 15.00, 'Apte per a vegans. Sense gluten.'],
                ],
            ],
            [
                'name' => 'Brasa',
                'description' => "Carns i peixos fets a la brasa de carbó d'alzina.",
                'dishes' => [
                    ['Entrecot de vedella', '300 g de vedella de la comarca amb patates i pebrots.', 22.00, 'Sense gluten.'],
                    ['Llobarro a la brasa', 'Llobarro sencer amb verdures i oli de llimona.', 19.50, 'Peix. Sense gluten.'],
                    ['Botifarra amb mongetes', 'Botifarra artesana amb mongetes del ganxet.', 13.00, 'Pot contenir sulfits.'],
                ],
            ],
            [
                'name' => 'Postres',
                'description' => 'Fetes cada dia a casa.',
                'dishes' => [
                    ['Crema catalana', 'Crema cremada al moment.', 5.50, 'Lactis, ous.'],
                    ['Coulant de xocolata', 'Amb gelat de vainilla.', 6.50, 'Gluten, lactis, ous, soja.'],
                    ['Fruita de temporada', 'Fruita fresca tallada.', 4.00, 'Apte per a vegans. Sense gluten.'],
                ],
            ],
            [
                'name' => 'Begudes',
                'description' => null,
                'dishes' => [
                    ['Aigua mineral (50 cl)', null, 2.00, null],
                    ['Refresc', 'Cola, llimona o taronja.', 2.80, null],
                    ['Copa de vi negre DO Empordà', null, 3.80, 'Conté sulfits.'],
                ],
            ],
        ];

        foreach ($menu as $index => $categoryData) {
            $category = Category::updateOrCreate(
                ['name' => $categoryData['name']],
                ['description' => $categoryData['description'], 'position' => $index + 1]
            );

            foreach ($categoryData['dishes'] as [$name, $description, $price, $allergens]) {
                Dish::updateOrCreate(
                    ['category_id' => $category->id, 'name' => $name],
                    ['description' => $description, 'price' => $price, 'allergens' => $allergens]
                );
            }
        }
    }
}
