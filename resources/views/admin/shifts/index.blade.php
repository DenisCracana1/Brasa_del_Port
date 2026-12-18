<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Torns de reserva</h2>
            <a href="{{ route('admin.shifts.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">+ Nou torn</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            <p class="mb-4 text-sm text-gray-600">
                Els torns es repeteixen cada dia d'obertura. El restaurant tanca els
                <strong>{{ strtolower(config('restaurant.day_names')[config('restaurant.closed_day')]) }}</strong>.
            </p>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Inici</th>
                            <th class="px-4 py-3">Durada</th>
                            <th class="px-4 py-3">Final</th>
                            <th class="px-4 py-3">Estat</th>
                            <th class="px-4 py-3">Reserves pendents</th>
                            <th class="px-4 py-3 text-right">Accions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($shifts as $shift)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $shift->name ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $shift->startLabel() }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $shift->duration_minutes }} min</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $shift->endLabel() }}</td>
                                <td class="px-4 py-3">
                                    @if ($shift->is_enabled)
                                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-800">Habilitat</span>
                                    @else
                                        <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs text-gray-700">Deshabilitat</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $shift->active_reservations_count }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.shifts.edit', $shift) }}" class="text-indigo-600 hover:underline">Editar</a>

                                    <form method="POST" action="{{ route('admin.shifts.destroy', $shift) }}" class="inline ms-3"
                                          onsubmit="return confirm('Segur que vols eliminar aquest torn?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">Encara no hi ha torns.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-gray-500">(+1) = acaba l'endemà.</p>
        </div>
    </div>
</x-app-layout>
