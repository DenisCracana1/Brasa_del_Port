<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD de taules. Regles:
 *  - Les capacitats mínima i màxima NO es poden modificar (cal crear una altra taula).
 *  - El nom i la ubicació sí que es poden modificar.
 *  - Una taula deshabilitada no s'assigna automàticament.
 */
class DiningTableController extends Controller
{
    public function index()
    {
        $tables = DiningTable::withCount('activeReservations')->orderBy('name')->get();

        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.form', ['table' => new DiningTable(['is_enabled' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', 'unique:dining_tables,name'],
            'location' => ['nullable', 'string', 'max:50'],
            'min_capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'max_capacity' => ['required', 'integer', 'gte:min_capacity', 'max:50'],
        ]);
        $data['is_enabled'] = $request->boolean('is_enabled');

        DiningTable::create($data);

        return redirect()->route('admin.tables.index')->with('success', 'Taula creada correctament.');
    }

    public function edit(DiningTable $table)
    {
        return view('admin.tables.form', compact('table'));
    }

    public function update(Request $request, DiningTable $table)
    {
        // Només validem i guardem els camps modificables: les capacitats no es toquen
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', Rule::unique('dining_tables', 'name')->ignore($table->id)],
            'location' => ['nullable', 'string', 'max:50'],
        ]);
        $data['is_enabled'] = $request->boolean('is_enabled');

        $table->update($data);

        return redirect()->route('admin.tables.index')->with('success', "Taula {$table->name} actualitzada.");
    }

    public function destroy(DiningTable $table)
    {
        // No eliminem una taula amb reserves confirmades futures o en curs.
        // (Més endavant es podran reassignar o cancel·lar.)
        if ($table->activeReservations()->exists()) {
            return back()->with('error', "La taula {$table->name} té reserves confirmades pendents. Deshabilita-la en lloc d'eliminar-la.");
        }

        $table->delete(); // les reserves antigues es conserven amb dining_table_id = null

        return redirect()->route('admin.tables.index')->with('success', 'Taula eliminada.');
    }
}
