<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

/**
 * CRUD de torns. Regles:
 *  - L'hora d'inici i la durada NO es poden modificar: per canviar horaris,
 *    es deshabilita el torn antic i se'n crea un de nou.
 *  - Els torns habilitats no es poden solapar (tampoc entre dies).
 *  - Un torn deshabilitat no admet reserves noves però manté les existents.
 */
class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::withCount('activeReservations')->orderBy('start_time')->get();

        return view('admin.shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shifts.form', ['shift' => new Shift(['is_enabled' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:50'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:720'], // màxim 12 hores
        ]);
        $data['is_enabled'] = $request->boolean('is_enabled');

        if ($data['is_enabled']) {
            $conflict = Shift::firstConflict(Shift::timeToMinutes($data['start_time']), (int) $data['duration_minutes']);

            if ($conflict) {
                return back()->withInput()->withErrors([
                    'start_time' => "Se solapa amb el torn habilitat «{$conflict->label()}».",
                ]);
            }
        }

        Shift::create($data);

        return redirect()->route('admin.shifts.index')->with('success', 'Torn creat correctament.');
    }

    public function edit(Shift $shift)
    {
        return view('admin.shifts.form', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        // Només el nom i l'estat són modificables
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:50'],
        ]);
        $data['is_enabled'] = $request->boolean('is_enabled');

        // En reactivar-lo, ha de ser compatible amb els altres torns habilitats
        if ($data['is_enabled'] && ! $shift->is_enabled) {
            $conflict = Shift::firstConflict($shift->startMinutes(), $shift->duration_minutes, $shift->id);

            if ($conflict) {
                return back()->withInput()->withErrors([
                    'is_enabled' => "No es pot habilitar: se solapa amb el torn «{$conflict->label()}».",
                ]);
            }
        }

        $shift->update($data);

        return redirect()->route('admin.shifts.index')->with('success', 'Torn actualitzat.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->activeReservations()->exists()) {
            return back()->with('error', 'Aquest torn té reserves confirmades pendents. Deshabilita\'l en lloc d\'eliminar-lo.');
        }

        $shift->delete(); // les reserves antigues es conserven amb shift_id = null

        return redirect()->route('admin.shifts.index')->with('success', 'Torn eliminat.');
    }
}
