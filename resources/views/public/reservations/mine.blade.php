@extends('layouts.public')

@section('title', 'Les meves reserves · '.config('restaurant.name'))

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">Les meves reserves</h1>
        <a href="{{ route('reservations.create') }}" class="rounded-md bg-amber-700 px-4 py-2 text-white hover:bg-amber-800">Nova reserva</a>
    </div>

    @if ($reservations->isEmpty())
        <p class="mt-8 rounded-lg bg-white p-6 shadow-sm">Encara no has fet cap reserva.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-sm">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-left text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Localitzador</th>
                        <th class="px-4 py-3">Data</th>
                        <th class="px-4 py-3">Hora</th>
                        <th class="px-4 py-3">Comensals</th>
                        <th class="px-4 py-3">Taula</th>
                        <th class="px-4 py-3">Estat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($reservations as $reservation)
                        <tr class="{{ $reservation->ends_at->isPast() ? 'text-stone-400' : '' }}">
                            <td class="px-4 py-3 font-mono">{{ $reservation->locator }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $reservation->starts_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $reservation->starts_at->format('H:i') }} – {{ $reservation->ends_at->format('H:i') }}</td>
                            <td class="px-4 py-3">{{ $reservation->party_size }}</td>
                            <td class="px-4 py-3">{{ $reservation->table_name }}</td>
                            <td class="px-4 py-3">{{ $reservation->statusLabel() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-stone-500">Per cancel·lar o canviar una reserva, truca'ns al {{ config('restaurant.phone') }}.</p>
    @endif

@endsection
