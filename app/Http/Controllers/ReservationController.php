<?php

namespace App\Http\Controllers;

use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\Shift;
use App\Services\ReservationService;
use Illuminate\Http\Request;

/**
 * Reserves des de la web: visitants (introdueixen les dades) i clients registrats
 * (fan servir les dades del perfil).
 */
class ReservationController extends Controller
{
    /**
     * Formulari de reserva (01 Cercar: data, torn i comensals).
     */
    public function create(Request $request)
    {
        return view('public.reservations.create', [
            'shifts' => Shift::enabled()->orderBy('start_time')->get(),
            'maxPartySize' => (int) DiningTable::enabled()->max('max_capacity'),
            'user' => $request->user(),
        ]);
    }

    /**
     * 02 Validar · 03 Identificar · 04 Confirmar
     */
    public function store(Request $request, ReservationService $reservations)
    {
        $rules = [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'shift_id' => ['required', 'integer', 'exists:shifts,id'],
            'party_size' => ['required', 'integer', 'min:1', 'max:50'],
        ];

        // Visitant: les dades de contacte són obligatòries.
        // Client registrat: es recuperen del seu perfil dins del servei.
        if (! $request->user()) {
            $rules += [
                'name' => ['required', 'string', 'max:255'],
                'surname' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255'],
                'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9 +]{9,20}$/'],
            ];
        }

        $data = $request->validate($rules);

        // Si no es pot reservar, el servei llança una ValidationException
        // i Laravel torna al formulari amb l'error i les dades introduïdes.
        $reservation = $reservations->create($data, $request->user());

        // Recordem a la sessió que aquest navegador pot veure la confirmació
        $request->session()->push('my_locators', $reservation->locator);

        return redirect()->route('reservations.confirmation', $reservation->locator);
    }

    /**
     * Pàgina de confirmació amb el localitzador.
     */
    public function confirmation(Request $request, string $locator)
    {
        $reservation = Reservation::where('locator', $locator)->firstOrFail();

        // Només la pot veure qui l'ha feta (sessió), el seu client o un administrador
        $user = $request->user();
        $allowed = in_array($locator, $request->session()->get('my_locators', []), true)
            || ($user && $reservation->user_id === $user->id)
            || ($user && $user->isAdmin());

        abort_unless($allowed, 404);

        return view('public.reservations.confirmation', compact('reservation'));
    }

    /**
     * Les meves reserves (client registrat).
     */
    public function mine(Request $request)
    {
        $reservations = $request->user()->reservations()->orderByDesc('starts_at')->get();

        return view('public.reservations.mine', compact('reservations'));
    }
}
