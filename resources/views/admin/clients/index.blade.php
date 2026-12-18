<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clients registrats</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            {{-- Cercador --}}
            <form method="GET" action="{{ route('admin.clients.index') }}" class="mb-4 flex items-center gap-3">
                <x-text-input name="search" type="search" class="w-72 text-sm" :value="$search" placeholder="Nom, cognoms, correu o telèfon" />
                <button type="submit" class="rounded-md bg-white px-3 py-2 text-sm shadow-sm ring-1 ring-gray-300 hover:bg-gray-50">Cercar</button>
                @if ($search !== '')
                    <a href="{{ route('admin.clients.index') }}" class="text-sm text-gray-600 underline">Netejar</a>
                @endif
            </form>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Nom i cognoms</th>
                            <th class="px-4 py-3">Correu</th>
                            <th class="px-4 py-3">Telèfon</th>
                            <th class="px-4 py-3">Alta</th>
                            <th class="px-4 py-3 text-right">Accions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($clients as $client)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $client->fullName() }}</td>
                                <td class="px-4 py-3">{{ $client->email }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $client->phone }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $client->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.clients.edit', $client) }}" class="text-indigo-600 hover:underline">Editar</a>

                                    <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" class="inline ms-3"
                                          onsubmit="return confirm('Segur que vols eliminar aquest client?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">No s'ha trobat cap client.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $clients->links() }}</div>
        </div>
    </div>
</x-app-layout>
