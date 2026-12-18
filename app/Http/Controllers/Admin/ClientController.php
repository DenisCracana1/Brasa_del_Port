<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Administració dels clients registrats: consultar, modificar i eliminar.
 */
class ClientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $clients = User::clients()
            ->when($search !== '', function ($query) use ($search) {
                // Agrupem els OR dins d'un where() perquè no es "mengin" el filtre de rol
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('surname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('surname')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.clients.index', compact('clients', 'search'));
    }

    // La ruta és /admin/clients/{client}; Laravel carrega el User amb aquest id
    public function edit(User $client)
    {
        $this->ensureIsClient($client);

        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, User $client)
    {
        $this->ensureIsClient($client);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($client->id)],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9 +]{9,20}$/'],
        ]);

        $client->update($data);

        return redirect()->route('admin.clients.index')
            ->with('success', "Dades de {$client->fullName()} actualitzades.");
    }

    public function destroy(User $client)
    {
        $this->ensureIsClient($client);

        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client eliminat.');
    }

    /**
     * Des d'aquí només es gestionen comptes de client, mai d'administradors.
     */
    private function ensureIsClient(User $user): void
    {
        abort_unless($user->isClient(), 404);
    }
}
