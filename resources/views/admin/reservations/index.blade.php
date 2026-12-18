<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reserves</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('admin.reservations.index') }}" class="mb-4 flex items-center gap-3">
                <x-text-input name="date" type="date" class="text-sm" :value="$date" />
                <button type="submit" class="rounded-md bg-white px-3 py-2 text-sm shadow-sm ring-1 ring-gray-300 hover:bg-gray-50">Filtrar per data</button>
                @if ($date)
                    <a href="{{ route('admin.reservations.index') }}" class="text-sm text-gray-600 underline">Totes</a>
                @endif
            </form>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Localitzador</th>
                            <th class="px-4 py-3">Data i hora</th>
                            <th class="px-4 py-3">Torn</th>
                            <th class="px-4 py-3">Pers.</th>
                            <th class="px-4 py-3">Taula</th>
                            <th class="px-4 py-3">Client</th>
                            <th class="px-4 py-3">Estat</th>
                            <th class="px-4 py-3">Origen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($reservations as $reservation)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $reservation->locator }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $reservation->starts_at->format('d/m/Y H:i') }} – {{ $reservation->ends_at->format('H:i') }}
                                </td>
                                <td class="px-4 py-3">{{ $reservation->shift_name }}</td>
                                <td class="px-4 py-3">{{ $reservation->party_size }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $reservation->tableLabel() }}</td>
                                <td class="px-4 py-3">
                                    {{ $reservation->customerFullName() }}
                                    <span class="block text-xs text-gray-500">{{ $reservation->customer_phone }} · {{ $reservation->user_id ? 'registrat' : 'visitant' }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $reservation->statusLabel() }}</td>
                                <td class="px-4 py-3">{{ $reservation->source }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-500">No hi ha reserves.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $reservations->links() }}</div>
        </div>
    </div>
</x-app-layout>
