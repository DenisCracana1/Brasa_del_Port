<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Dish;

/**
 * Pàgines públiques: les pot veure qualsevol visitant sense iniciar sessió.
 */
class PublicController extends Controller
{
    /**
     * Pàgina d'inici: identitat i informació del restaurant.
     */
    public function home()
    {
        // 3 plats a l'atzar per mostrar-ne alguns a la portada
        $featured = Dish::with('category')->inRandomOrder()->take(3)->get();

        return view('public.home', compact('featured'));
    }

    /**
     * Carta pública: plats agrupats per categories.
     */
    public function menu()
    {
        $categories = Category::query()
            ->whereHas('dishes')                                    // només categories amb plats
            ->with(['dishes' => fn ($query) => $query->orderBy('name')])
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        return view('public.menu', compact('categories'));
    }

    /**
     * Reserves: de moment només informativa (la reserva en línia encara no està disponible).
     */
    public function reservations()
    {
        return view('public.reservations');
    }
}
