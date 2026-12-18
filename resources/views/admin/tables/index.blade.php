<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Taules del restaurant</h2>
            <a href="{{ route('admin.tables.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">+ Nova taula</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Ubicació</th>
                            <th class="px-4 py-3">Capacitat</th>
                            <th class="px-4 py-3">Estat</th>
                            <th class="px-4 py-3">Reserves pendents</th>
                            <th class="px-4 py-3 text-right">Accions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tables as $table)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $table->name }}</td>
                                <td class="px-4 py-3">{{ $table->location ?? '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $table->capacityLabel() }} pers.</td>
                                <td class="px-4 py-3">
                                    @if ($table->is_enabled)
                                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-800">Habilitada</span>
                                    @else
                                        <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs text-gray-700">Deshabilitada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $table->active_reservations_count }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.tables.edit', $table) }}" class="text-indigo-600 hover:underline">Editar</a>

                                    <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" class="inline ms-3"
                                          onsubmit="return confirm('Segur que vols eliminar la taula {{ $table->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Encara no hi ha taules.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
