<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

/**
 * Consulta de reserves per a l'administrador (la gestió completa arribarà en una versió posterior).
 */
class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date');

        $reservations = Reservation::query()
            ->when($date, fn ($query) => $query->whereDate('starts_at', $date))
            ->orderBy('starts_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations', 'date'));
    }
}
